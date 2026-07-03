(function() {
	'use strict';

	if (!!window.JCCatalogSectionComponentModal)
		return;

	window.JCCatalogSectionComponentModal = function(params) {
		this.formPosting = false;
		this.siteId = params.siteId || '';
		this.ajaxId = params.ajaxId || '';
		this.template = params.template || '';
		this.componentPath = params.componentPath || '';
		this.parameters = params.parameters || '';
		this.obPopupWin = null;
		this.isLoadData = false;
		this.obPopupWin = BX.PopupWindowManager.create('Modal_' + this.ajaxId, null, {
			autoHide: true,
			offsetLeft: 0,
			offsetTop: 0,
			overlay: true,
			closeByEsc: true,
			titleBar: true,
			closeIcon: true,
			width: 1200,
			contentColor: 'white',
			className: 'modal-slider-items modal-furniture'
		});
		this.owlPrams = {
			items: 4,
			nav: true,
			dots: false,
			navSpeed: 1000,
			responsiveClass: true,
			lazyLoad: true,
			responsive: {
				0:{
					items:1,
					autoHeight:true,
					mouseDrag: false,
					touchDrag: true
				},
				576:{
					items:2,
					autoHeight:true,
					mouseDrag: false,
					touchDrag: true
				},
				768: {
					items: 2,
					mouseDrag: false,
					touchDrag: true
				},
				1024: {
					items: 2,
					mouseDrag: false,
					touchDrag: true
				},
				1200: {
					items: 3,
					mouseDrag: false,
					touchDrag: true
				},
				1201: {
					items: 4,
					mouseDrag: false,
					touchDrag: true
				}
			}
		};

		if (params.navParams)
		{
			this.navParams = {
				NavNum: params.navParams.NavNum || 1,
				NavPageNomer: parseInt(params.navParams.NavPageNomer) || 1,
				NavPageCount: parseInt(params.navParams.NavPageCount) || 1
			};
		}

		this.container = document.querySelector('[data-entity="' + params.container + '"]');

		this.showMoreButton = null;
		this.showMoreButtonMessage = null;

		if (params.initiallyShowHeader)
		{
			BX.ready(BX.delegate(this.showHeader, this));
		}


		BX.addCustomEvent('onLoadModalItemModal', BX.proxy(this.showModalItem, this));
	};

	window.JCCatalogSectionComponentModal.prototype =
	{
		showModalItem:function ()
		{
			if(this.isLoadData)
			{
				this.obPopupWin.show();
				return false;
			}

			if (window.innerWidth < 576) {
				var loaderItems = BX.create('DIV',{
					props:{
						className:'loader-items'
					},
					children:[
						BX.create('DIV',{
							props:{
								className:'loader-item'
							},
							children: [
								BX.create('DIV', {
									props: {
										className: 'wrapper_loader'
									},
									children: [
										BX.create('DIV', {
											props: {
												className: 'preloader'
											},
										})
									]
								})
							]
						}),
					]
				});
			} else {
				var loaderItems = BX.create('DIV',{
					props:{
						className:'loader-items'
					},
					children:[
						BX.create('DIV',{
							props:{
								className:'loader-item'
							},
							children: [
								BX.create('DIV', {
									props: {
										className: 'wrapper_loader'
									},
									children: [
										BX.create('DIV', {
											props: {
												className: 'preloader'
											},
										})
									]
								})
							]
						}),
						BX.create('DIV',{
							props:{
								className:'loader-item'
							},
							children: [
								BX.create('DIV', {
									props: {
										className: 'wrapper_loader'
									},
									children: [
										BX.create('DIV', {
											props: {
												className: 'preloader'
											},
										})
									]
								})
							]
						}),
						BX.create('DIV',{
							props:{
								className:'loader-item'
							},
							children: [
								BX.create('DIV', {
									props: {
										className: 'wrapper_loader'
									},
									children: [
										BX.create('DIV', {
											props: {
												className: 'preloader'
											},
										})
									]
								})
							]
						}),
						BX.create('DIV',{
							props:{
								className:'loader-item'
							},
							children: [
								BX.create('DIV', {
									props: {
										className: 'wrapper_loader'
									},
									children: [
										BX.create('DIV', {
											props: {
												className: 'preloader'
											},
										})
									]
								})
							]
						})
					]
				});
			}




			this.obPopupWin.setTitleBar(BX.message('K_TITLE_MODAL'));
			this.obPopupWin.setContent(loaderItems);
			this.obPopupWin.show();

			var data = {};
			data['action'] = 'showMore';
			data['PAGEN_' + this.navParams.NavNum] = 1;

			this.sendRequest(data);
		},

		sendRequest: function(data)
		{
			var defaultData = {
				siteId: this.siteId,
				template: this.template,
				parameters: this.parameters
			};

			if (this.ajaxId)
			{
				defaultData.AJAX_ID = this.ajaxId;
			}

			BX.ajax({
				url: this.componentPath + '/ajax.php' + (document.location.href.indexOf('clear_cache=Y') !== -1 ? '?clear_cache=Y' : ''),
				method: 'POST',
				dataType: 'json',
				timeout: 60,
				data: BX.merge(defaultData, data),
				onsuccess: BX.delegate(function(result){
					if (!result || !result.JS)
						return;

					BX.ajax.processScripts(
						BX.processHTML(result.JS).SCRIPT,
						false,
						BX.delegate(function(){this.showAction(result, data);}, this)
					);
				}, this)
			});
		},

		showAction: function(result, data)
		{
			if (!data)
				return;

			switch (data.action)
			{
				case 'showMore':
					this.processShowMoreAction(result);
					break;
				case 'deferredLoad':
					this.processDeferredLoadAction(result, data.bigData === 'Y');
					break;
			}
		},

		processShowMoreAction: function(result)
		{
			if (result)
			{
				this.processItems(result.items);
			//	this.processPagination(result.pagination);

			}
		},

		processDeferredLoadAction: function(result, bigData)
		{
			if (!result)
				return;

			var position = bigData ? this.bigData.rows : {};

			this.processItems(result.items, BX.util.array_keys(position));
		},

		processItems: function(itemsHtml, position)
		{

			if (!itemsHtml)
				return;


			var processed = BX.processHTML(itemsHtml, false),
				temporaryNode = BX.create('DIV',{
					props:{
						className:'owl-carousel owl-modal-slider'
					}
				});

			var items, k, origRows;

			temporaryNode.innerHTML = processed.HTML;
			//items = temporaryNode.querySelectorAll('[data-entity="items-row"]');
			this.obPopupWin.setContent(temporaryNode);
			this.obPopupWin.show();
			this.isLoadData = true;
			BX.ajax.processScripts(processed.SCRIPT);
			//owl-modal-slider
			$('.owl-modal-slider').owlCarousel(this.owlPrams);
			this.zacladaInit(this.obPopupWin.getId());
			this.compareInit(this.obPopupWin.getId());

			if(window['observerLazyImg'])
			{
				const arr = document.querySelectorAll('.lazy-bg,.lazy-img')
				arr.forEach(i => {
					observerLazyImg.observe(i)
				});
			}

		},
		zacladaInit:function (id){
			$("#"+id).on('click', '.to_favorites', function() { // работа с закладками

				var name = 'FOREVER';
				var cookie_zac = $.cookie(name);

				if ($(this).hasClass('active')) {
					$(this).removeClass('active');
					var znach = $(this).attr('data-cookieid') + "|";
					var new_zac = cookie_zac.replace(znach, "");

					$('.favorit_icon_box .circle-num').html(
						+($('.favorit_icon_box .circle-num').html()) - 1
					);

					if (($('.favorit_icon_box .circle-num').html()) == 0)
						$('.favorit_icon_box .circle-num').addClass('d-none');

					$.cookie(name, new_zac, {
						expires: 5,
						path: '/'
					});

				} else {
					$(this).addClass('active');

					$('.favorit_icon_box .circle-num').removeClass('d-none');
					$('.favorit_icon_box .circle-num').html(
						+($('.favorit_icon_box .circle-num').html()) + 1
					);

					if (cookie_zac == undefined) {
						var znach = "|" + $(this).attr('data-cookieid') + "|";
						$.cookie(name, znach, {
							expires: 5,
							path: '/'
						});
					} else {
						var znach = cookie_zac + $(this).attr('data-cookieid') + "|";
						$.cookie(name, znach, {
							expires: 5,
							path: '/'
						});
					}
				}
				$(document).trigger('onReloadActivZacladca');
				return false;
			});
			$(document).trigger('onReloadActivZacladca');
		},
		compareInit:function (id){

			$('#'+id).on('click','.add_compare',function(e) {
				e.preventDefault();
				var this_is = $(this),
					this_list = "CATALOG_COMPARE_LIST",
					this_id = parseInt(this_is.attr('data-id')),
					this_type;

				if(this_is.hasClass("active"))
				{
					this_type = 'DELETE_FROM_COMPARE_LIST';
					this_is.removeClass('active');
				}else
				{
					this_type = 'ADD_TO_COMPARE_LIST';
					this_is.addClass('active');
				}

				if(index_xhr && index_xhr.readyState != 4)
					index_xhr.abort();

				index_xhr = $.ajax({
					type: "POST",
					url: BX.message("SITE_DIR")+"ajax/get_compare.php",
					data: {
						id:this_id,
						type:this_type,
						list:this_list,
						action_compare:this_type,
						product_compare:this_id
					},
					beforeSend: function(){this_is.parent('.compare-control').children('.load').fadeIn(300);},
					success: function(html){

						$(".emarket-compare-list").replaceWith(html);

						this_is.parent('.compare-control').children('.load').fadeOut(300);
					}
				});
			});

			if(BX.message('COMPARE_DATA') && Array.isArray(BX.message('COMPARE_DATA')))
			{
				setCompareProd(BX.message('COMPARE_DATA'));
			}
		},
		showHeader: function(animate)
		{
			var parentNode = BX.findParent(this.container, {attr: {'data-entity': 'parent-container'}}),
				header;

			if (parentNode && BX.type.isDomNode(parentNode))
			{
				header = parentNode.querySelector('[data-entity="header"]');

				if (header && header.getAttribute('data-showed') != 'true')
				{
					header.style.display = '';

					if (animate)
					{
						new BX.easing({
							duration: 2000,
							start: {opacity: 0},
							finish: {opacity: 100},
							transition: BX.easing.makeEaseOut(BX.easing.transitions.quad),
							step: function(state){
								header.style.opacity = state.opacity / 100;
							},
							complete: function(){
								header.removeAttribute('style');
								header.setAttribute('data-showed', 'true');
							}
						}).animate();
					}
					else
					{
						header.style.opacity = 100;
					}
				}
			}
		}
	};
})();

