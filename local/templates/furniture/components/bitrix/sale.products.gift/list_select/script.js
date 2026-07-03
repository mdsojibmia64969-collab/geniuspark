(function() {
	'use strict';

	if (!!window.JCSaleProductsGiftComponent)
		return;

	var BasketButton = function(params)
	{
		BasketButton.superclass.constructor.apply(this, arguments);
		this.buttonNode = BX.create('SPAN', {
			props: {className: 'btn btn-primary btn-buy btn-sm '+params.class, id: this.id},
			style: typeof params.style === 'object' ? params.style : {},
			text: params.text,
			events: this.contextEvents
		});

		if (BX.browser.IsIE())
		{
			this.buttonNode.setAttribute('hideFocus', 'hidefocus');
		}
	};
	BX.extend(BasketButton, BX.PopupWindowButton);

	window.JCSaleProductsGiftComponent = function(params) {

		this.formPosting = false;
		this.siteId = params.siteId || '';
		this.template = params.template || '';
		this.componentPath = params.componentPath || '';
		this.parameters = params.parameters || '';
		this.detailUrl = null;
		this.container = document.querySelector('[data-entity="' + params.container + '"]');
		this.giftWrpBtn = null;
		this.selectProductId = 0;
		this.IDWrp = null;
		this.basketUrlPage = null;
		if(params.giftWrpBtn)
		{
			this.giftWrpBtn = BX(params.giftWrpBtn);
			this.IDWrp = params.giftWrpBtn;
		}
		this.selecGiftProduct = {
			name:null,
			img:null
		};
		this.currentProductId = params.currentProductId;

		if (params.initiallyShowHeader)
		{
			BX.ready(BX.delegate(this.showHeader, this));
		}
		if(params.detailUrl)
		{
			this.detailUrl = params.detailUrl;
		}
		if(params.basketRedirect)
		{
			this.basketUrlPage = params.basketRedirect;
		}
		if (params.deferredLoad)
		{
			BX.ready(BX.delegate(this.deferredLoad, this));
		}

		BX.addCustomEvent(
			'onCatalogStoreProductChange',
			BX.delegate(function(offerId){
				offerId = parseInt(offerId);

				if (this.currentProductId === offerId)
				{
					return;
				}

				this.currentProductId = offerId;
				this.offerChangedEvent();
			}, this)
		);

		BX.bindDelegate(
			this.container,
			'click',
			{
				tagName: 'div',
				class:'gift-item'
			},
			BX.delegate(this.selectGift, this)
		);
		this.initPopupWindow();
	};

	window.JCSaleProductsGiftComponent.prototype =
	{
		offerChangedEvent: function()
		{
			this.sendRequest({action: 'deferredLoad', offerId: this.currentProductId});
		},

		deferredLoad: function()
		{
			this.sendRequest({action: 'deferredLoad'});
		},

		sendRequest: function(data)
		{
			var defaultData = {
				siteId: this.siteId,
				template: this.template,
				parameters: this.parameters
			};

			BX.ajax({
				url: this.componentPath + '/ajax.php' + (document.location.href.indexOf('clear_cache=Y') !== -1 ? '?clear_cache=Y' : ''),
				method: 'POST',
				dataType: 'json',
				timeout: 60,
				data: BX.merge(defaultData, data),
				onsuccess: BX.delegate(function(result){
					if (!result || !result.JS)
					{
						this.hideHeader();
						BX.cleanNode(this.container);
						return;
					}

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
				case 'deferredLoad':
					this.processDeferredLoadAction(result);
					break;
			}
		},

		processDeferredLoadAction: function(result)
		{
			if (!result)
				return;

			this.processItems(result.items);
		},

		processItems: function(itemsHtml)
		{

			if (!itemsHtml)
				return;



			var processed = BX.processHTML(itemsHtml, false),
				temporaryNode = BX.create('DIV');

			var items, k, origRows;

			temporaryNode.innerHTML = processed.HTML;

			origRows = this.container.querySelectorAll('[data-entity="items-row"]');
			if (origRows.length)
			{
				BX.cleanNode(this.container);
				this.showHeader(false);
			}
			else
			{
				this.showHeader(true);
			}

			items = temporaryNode.querySelectorAll('[data-entity="items-row"]');
			for (k in items)
			{
				if (items.hasOwnProperty(k))
				{
					items[k].style.opacity = 0;
					this.container.appendChild(items[k]);
				}
			}

			new BX.easing({
				duration: 2000,
				start: {opacity: 0},
				finish: {opacity: 100},
				transition: BX.easing.makeEaseOut(BX.easing.transitions.quad),
				step: function(state){
					for (var k in items)
					{
						if (items.hasOwnProperty(k))
						{
							items[k].style.opacity = state.opacity / 100;
						}
					}
				},
				complete: function(){
					for (var k in items)
					{
						if (items.hasOwnProperty(k))
						{
							items[k].removeAttribute('style');
						}
					}
				}
			}).animate();

			BX.ajax.processScripts(processed.SCRIPT);

			if(this.giftWrpBtn)
			{
				BX.adjust(this.giftWrpBtn,{
					style:{
						display:""
					}
				});
			}
		},

		showHeader: function(animate)
		{
			var parentNode = BX.findParent(this.container, {attr: {'data-entity': 'parent-container'}}),
				header;

			if (parentNode && BX.type.isDomNode(parentNode))
			{
				header = parentNode.querySelector('[data-entity="header"]');

				if (header && header.getAttribute('data-showed') === 'false')
				{
					header.style.display = '';

					if (animate)
					{
						this.animation = new BX.easing({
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
						});
						this.animation.animate()
					}
					else
					{
						header.style.opacity = 100;
					}
				}
			}
		},

		hideHeader: function()
		{
			var parentNode = BX.findParent(this.container, {attr: {'data-entity': 'parent-container'}}),
				header;

			if (parentNode && BX.type.isDomNode(parentNode))
			{
				header = parentNode.querySelector('[data-entity="header"]');

				if (header)
				{
					if (this.animation)
					{
						this.animation.stop();
					}

					header.style.display = 'none';
					header.style.opacity = 0;
					header.setAttribute('data-showed', 'false');
				}
			}
		},
		selectGift:function (id)
		{
			if(BX.proxy_context)
			{
				this.selectProductId = BX.proxy_context.getAttribute('data-id');
				var img =  BX.proxy_context.querySelector('img');

				this.selecGiftProduct = {
					name: BX.proxy_context.innerText,
					img: img?img.getAttribute('src'):''
				};


				this.sendToBasket();
			}
		},
		initBasketUrl: function()
		{
			this.basketUrl = this.detailUrl+'?action=ADD2BASKET&id=#ID#';
			this.basketUrl = this.basketUrl.replace('#ID#', this.selectProductId);

			this.basketParams = {
				'ajax_basket': 'Y'
			};

		},
		sendToBasket: function()
		{
			this.initBasketUrl();
			$("#exampleModal_content").html($('#loader-modal').html());
			$("#exampleModal").modal();
			$("body").addClass("loader_active");
			BX.ajax({
				method: 'POST',
				dataType: 'json',
				url: this.basketUrl,
				data: this.basketParams,
				onsuccess: BX.proxy(this.basketResult, this)
			});
		},
		basketResult: function(arResult)
		{
			BX.adjust(this.giftWrpBtn,{
				style:{
					display:"none"
				}
			});
			$("#exampleModal").modal('hide');
			$("body").removeClass("loader_active");
			this.showPopup(arResult);
			BX.onCustomEvent('OnBasketChange');
		},
		showPopup:function (arResult){
			var popupContent, popupButtons, productPict;

			popupContent = '<div style="width: 100%; margin: 0; text-align: center;">'
				+ '<img src="' + this.selecGiftProduct.img + '" height="130" style="max-height:130px"><p>'
				+ this.selecGiftProduct.name + '</p></div>';

			popupButtons = [
				new BasketButton({
					text: BX.message('BTN_MESSAGE_BASKET_REDIRECT'),
					events: {
						click: BX.delegate(this.basketRedirect, this)
					},
					style: {marginRight: '10px'},
					class: 'btn-outline-primary'
				}),
				new BasketButton({
					text: BX.message('BTN_MESSAGE_CLOSE_POPUP'),
					events: {
						click: BX.delegate(this.obPopupWin.close, this.obPopupWin)
					}
				})
			];

			this.obPopupWin.setTitleBar(arResult.STATUS === 'OK' ? BX.message('TITLE_SUCCESSFUL_GIFT') : BX.message('TITLE_ERROR'));
			this.obPopupWin.setContent(popupContent);
			this.obPopupWin.setButtons(popupButtons);
			this.obPopupWin.show();
		},
		initPopupWindow: function()
		{
			if (this.obPopupWin)
				return;

			this.obPopupWin = BX.PopupWindowManager.create('CatalogElementGift_' + this.IDWrp, null, {
				autoHide: false,
				offsetLeft: 0,
				offsetTop: 0,
				overlay: true,
				closeByEsc: true,
				titleBar: true,
				closeIcon: true,
				contentColor: 'white',
				className: 'modal-furniture'
			});
		},
		basketRedirect: function()
		{
			location.href = (this.basketUrlPage ? this.basketUrlPage : BX.message('BASKET_URL'));
		},
	}

})();

