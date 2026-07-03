BX.namespace("BX.Catalog.SetConstructor");
var arSilder = {};
BX.Catalog.SetConstructor = (function()
{
	var SetConstructor = function(params)
	{
		$(function () {
			function swiperInit() {
			arSilder[params.jsId]  = new Swiper('#bx-set-const-'+params.jsId+' .catalog-set-constructor-slider-container', {
				slidesPerColumn:1,
				slidesPerView: 6,
				simulateTouch: false,
				navigation: {
					nextEl: '.button-next_'+params.jsId,
					prevEl: '.button-prev_'+params.jsId
				},
				breakpoints: {
					1400: {slidesPerView: 6},
					1366: {slidesPerView: 5},
					1024: {slidesPerView: 3},
					767: {slidesPerView: 2},
				},
				on: {
					slidesLengthChange: function () {
						if (window.innerWidth > 1366) {
							if (this.slides.length < 6) {
								$('.catalog-set-constructor-slider .swiper-wrapper').css('justifyContent', 'center');
							} else {
								$('.catalog-set-constructor-slider .swiper-wrapper').css('justifyContent', 'unset');
							}
						}
						if (window.innerWidth > 1024 && window.innerWidth < 1367) {
							if (this.slides.length < 5) {
								$('.catalog-set-constructor-slider .swiper-wrapper').css('justifyContent', 'center');
							} else {
								$('.catalog-set-constructor-slider .swiper-wrapper').css('justifyContent', 'unset');
							}
						}
						if (window.innerWidth > 767 && window.innerWidth < 1025) {
							if (this.slides.length < 3) {
								$('.catalog-set-constructor-slider .swiper-wrapper').css('justifyContent', 'center');
							} else {
								$('.catalog-set-constructor-slider .swiper-wrapper').css('justifyContent', 'unset');
							}
						}
						if (window.innerWidth < 768) {
							if (this.slides.length < 2) {
								$('.catalog-set-constructor-slider .swiper-wrapper').css('justifyContent', 'center');
							} else {
								$('.catalog-set-constructor-slider .swiper-wrapper').css('justifyContent', 'unset');
							}
						}
					}
				}
			});
			}
			swiperInit()
			BX.addCustomEvent("OnInitSwiper", function () {
				swiperInit()
			})
		});





		this.numSliderItems = params.numSliderItems || 0;
		this.numSetItems = params.numSetItems || 0;
		this.jsId = params.jsId || "";
		this.ajaxPath = params.ajaxPath || "";
		this.currency = params.currency || "";
		this.lid = params.lid || "";
		this.iblockId = params.iblockId || "";
		this.basketUrl = params.basketUrl || "";
		this.setIds = params.setIds || null;
		this.offersCartProps = params.offersCartProps || null;
		this.itemsRatio = params.itemsRatio || null;
		this.noFotoSrc = params.noFotoSrc || "";
		this.messages = params.messages;

		this.canBuy = params.canBuy;
		this.mainElementPrice = params.mainElementPrice || 0;
		this.mainElementOldPrice = params.mainElementOldPrice || 0;
		this.mainElementDiffPrice = params.mainElementDiffPrice || 0;
		this.mainElementBasketQuantity = params.mainElementBasketQuantity || 1;

		this.parentCont = BX(params.parentContId) || null;
		this.sliderParentCont = this.parentCont.querySelector("[data-role='slider-parent-container']");
		this.sliderItemsCont = this.parentCont.querySelector("[data-role='set-other-items']");
		this.setItemsCont = this.parentCont.querySelector("[data-role='set-items']");

		this.setPriceCont = this.parentCont.querySelector("[data-role='set-price']");
		this.setPriceDuplicateCont = this.parentCont.querySelector("[data-role='set-price-duplicate']");
		this.setOldPriceCont = this.parentCont.querySelector("[data-role='set-old-price']");
		this.setOldPriceRow = this.setOldPriceCont.parentNode.parentNode;
		this.setDiffPriceCont = this.parentCont.querySelector("[data-role='set-diff-price']");
		this.setDiffPriceRow = this.setDiffPriceCont.parentNode.parentNode;

		this.notAvailProduct = this.sliderItemsCont.querySelector("[data-not-avail='yes']");

		this.emptySetMessage = this.parentCont.querySelector("[data-set-message='empty-set']");

		BX.bindDelegate(this.setItemsCont, 'click', { 'attribute': 'data-role' }, BX.proxy(this.deleteFromSet, this));
		BX.bindDelegate(this.sliderItemsCont, 'click', { 'attribute': 'data-role' }, BX.proxy(this.addToSet, this));
		$(function () {

		})



		var buyButton = this.parentCont.querySelector("[data-role='set-buy-btn']");

		if (this.canBuy)
		{
			BX.show(buyButton);
			BX.bind(buyButton, "click", BX.proxy(this.addToBasket, this));
		}
		else
		{
			BX.addClass(buyButton,'disabled');
			//BX.hide(buyButton);
		}

		this.generateSliderStyles();
	};


	SetConstructor.prototype.generateSliderStyles = function()
	{


        var styleNode = BX.create("style", {
            html:	".catalog-set-constructor-slider-slide-"+this.jsId+"{width:  auto; }"+
            ".catalog-set-constructor-slider-item-container-"+this.jsId+"{width: " + (100/this.numSliderItems) + "%;}"+
            "@media (max-width:1024px){"+
            ".catalog-set-constructor-slider-slide-"+this.jsId+"{width:  auto; }" +
            "@media (max-width:767px){"+
            ".catalog-set-constructor-slider-slide-"+this.jsId+"{width:  auto; }" +
            ".catalog-set-constructor-slider-item-container-"+this.jsId+"{width: " + (100/this.numSliderItems) + "%;}}",

            attrs: {
                id: "bx-set-const-style-" + this.jsId
            }});

		if (BX("bx-set-const-style-" + this.jsId))
		{
			BX.remove(BX("bx-set-const-style-" + this.jsId));
		}

		this.parentCont.appendChild(styleNode);
	};

	SetConstructor.prototype.deleteFromSet = function()
	{
		var target = BX.proxy_context,
			item,
			itemId,
			itemName,
			itemUrl,
			itemImg,
			itemPrintPrice,
			itemPrice,
			itemPrintOldPrice,
			itemOldPrice,
			itemDiffPrice,
			itemMeasure,
			itemBasketQuantity,
			i,
			l,
			newSliderNode;




		if (target && target.hasAttribute('data-role') && target.getAttribute('data-role') == 'set-delete-btn')
		{
			item = target.parentNode.parentNode;

			itemId = item.getAttribute("data-id");
			itemName = item.getAttribute("data-name");
			itemUrl = item.getAttribute("data-url");
			itemImg = item.getAttribute("data-img");
			itemPrintPrice = item.getAttribute("data-print-price");
			itemPrice = item.getAttribute("data-price");
			itemPrintOldPrice = item.getAttribute("data-print-old-price");
			itemOldPrice = item.getAttribute("data-old-price");
			itemDiffPrice = item.getAttribute("data-diff-price");
			itemMeasure = item.getAttribute("data-measure");
			itemBasketQuantity = item.getAttribute("data-quantity");

			var OldPriceObj = BX.create("span", {
				attrs: {
					className: "catalog-set-constructor-product-old-price "+(itemPrice != itemOldPrice ? "" : "hidden")
				},
				html: itemPrice != itemOldPrice ? itemPrintOldPrice : ""
			});


			newSliderNode = BX.create("div", {
				attrs: {
					className: " swiper-slide catalog-set-constructor-slider-item-container catalog-set-constructor-slider-item-container-" + this.jsId,
					"data-id": itemId,
					"data-img": itemImg ? itemImg : "",
					"data-url": itemUrl,
					"data-name": itemName,
					"data-print-price": itemPrintPrice,
					"data-print-old-price": itemPrintOldPrice,
					"data-price": itemPrice,
					"data-old-price": itemOldPrice,
					"data-diff-price": itemDiffPrice,
					"data-measure": itemMeasure,
					"data-quantity": itemBasketQuantity
				},
				children: [
					BX.create("div", {
							attrs: {
								className: "catalog-set-constructor-slider-item"
							},
							children: [
								BX.create("div", {
									attrs: {
										className: "catalog-set-constructor-slider-item-img"
									},
									children: [
										BX.create("div", {
											attrs: {
												className: "catalog-set-constructor-slider-item-img-container"
											},
											children: [
												BX.create("img", {
													attrs: {
														src: itemImg ? itemImg : this.noFotoSrc,
														className: "img-responsive"
													}
												})
											]
										})
									]
								}),
								BX.create("div", {
									attrs: {
										className: "catalog-set-constructor-slider-item-title"
									},
									children: [
										BX.create("a", {
											attrs: {
												href: itemUrl
											},
											html: itemName
										})
									]
								}),

								BX.create("div", {
									attrs: {
										className: "wrap-price-detail-card"
									},
									children: [
										BX.create("div", {
											attrs: {
												className: "catalog-set-constructor-slider-item-price"
											},
											children: [
												BX.create("div", {
													attrs: {
														className: "catalog-set-constructor-slider-item-price-new"
													},
													html: '<span>' + itemPrintPrice + '</span>' + OldPriceObj.outerHTML
												})
											]
										}),
										BX.create("div", {
											attrs: {
												className: "catalog-set-constructor-slider-item-add-btn"
											},
											children: [
												BX.create("a", {
													attrs: {
														className: "btn-primary",
														"data-role": "set-add-btn"
													},
													html: '<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 14 14"><path fill="#fff" d="M7.667 14V7.667H14V6.333H7.667V0H6.333v6.333H0v1.334h6.333V14h1.334z"/></svg>'
												})
											]
										})
									]
								}),

							]
						}
					)]
			});

			if (!!this.notAvailProduct)
				this.sliderItemsCont.insertBefore(newSliderNode, this.notAvailProduct);
			else
				this.sliderItemsCont.appendChild(newSliderNode);

			this.numSliderItems++;
			this.numSetItems--;
			this.generateSliderStyles();
			BX.remove(item);

			for (i = 0, l = this.setIds.length; i < l; i++)
			{
				if (this.setIds[i] == itemId)
					this.setIds.splice(i, 1);
			}

			this.recountPrice();

			if (this.numSetItems <= 0 && !!this.emptySetMessage)
				BX.adjust(this.emptySetMessage, { style: { display: 'block' }, html: this.messages.EMPTY_SET });

			if (this.numSliderItems > 0 && this.sliderParentCont)
			{
				this.sliderParentCont.style.display = '';
			}

			if(arSilder[this.jsId])
			{
				arSilder[this.jsId].update();
			}
		}
	};

	SetConstructor.prototype.addToSet = function()
	{
		var target = BX.proxy_context,
			item,
			itemId,
			itemName,
			itemUrl,
			itemImg,
			itemPrintPrice,
			itemPrice,
			itemPrintOldPrice,
			itemOldPrice,
			itemDiffPrice,
			itemMeasure,
			itemBasketQuantity,
			newSetNode;
		

		if (!!target && target.hasAttribute('data-role') && target.getAttribute('data-role') == 'set-add-btn')
		{
			item = target.parentNode.parentNode.parentNode.parentNode;


			itemId = item.getAttribute("data-id");
			itemName = item.getAttribute("data-name");
			itemUrl = item.getAttribute("data-url");
			itemImg = item.getAttribute("data-img");
			itemPrintPrice = item.getAttribute("data-print-price");
			itemPrice = item.getAttribute("data-price");
			itemPrintOldPrice = item.getAttribute("data-print-old-price");
			itemOldPrice = item.getAttribute("data-old-price");
			itemDiffPrice = item.getAttribute("data-diff-price");
			itemMeasure = item.getAttribute("data-measure");
			itemBasketQuantity = item.getAttribute("data-quantity");

			var oldPrice = BX.create("span", {
				attrs: {
					className: "catalog-set-constructor-product-old-price"+(itemPrice != itemOldPrice ? "" : "hidden")
				},
				html: itemPrice != itemOldPrice ? itemPrintOldPrice : ""
			});


			newSetNode = BX.create("tr", {
					attrs: {
						"data-id": itemId,
						"data-img": itemImg ? itemImg : "",
						"data-url": itemUrl,
						"data-name": itemName,
						"data-print-price": itemPrintPrice,
						"data-print-old-price": itemPrintOldPrice,
						"data-price": itemPrice,
						"data-old-price": itemOldPrice,
						"data-diff-price": itemDiffPrice,
						"data-measure": itemMeasure,
						"data-quantity": itemBasketQuantity
					},
					children: [
						BX.create("td", {
							attrs: {
								className: "catalog-set-constructor-items-list-table-cell-img"
							},
							children: [
								BX.create("img", {
									attrs: {
										src: itemImg ? itemImg : this.noFotoSrc,
										className: "img-responsive"
									}
								})
							]
						}),
						BX.create("td", {
							attrs: {
								className: "catalog-set-constructor-items-list-table-cell-name"
							},
							children: [
								BX.create("a", {
									attrs: {
										href: itemUrl
									},
									html: itemName
								})
							]
						}),
						BX.create("td", {
							attrs: {
								className: "catalog-set-constructor-items-list-table-cell-price"
							},
							children: [
								BX.create("span", {
									attrs: {
										className: "catalog-set-constructor-product-new-price"
									},
									html: '<span class="catalog-set-constructor-product-new-price_price">' + oldPrice.outerHTML + itemPrintPrice  + '</span>' + ' x ' + '<span class="kol_items">' + itemBasketQuantity + ' ' + itemMeasure + '</span>'
								})
							]
						}),
						BX.create("td", {
							attrs: {
								className: "catalog-set-constructor-items-list-table-cell-del"
							},
							children: [
								BX.create("div", {
									attrs: {
										className: "catalog-set-constructor-items-list-table-cell-delete-btn",
										"data-role": "set-delete-btn"
									}
								})
							]
						})
					]
				}
			);
			this.setItemsCont.appendChild(newSetNode);

			this.numSliderItems--;
			this.numSetItems++;
			this.generateSliderStyles();

            if ($(window).width() <= 575.98) {

              //  slider_set.removeSlide(slider_set.activeIndex);
            } else {
               // slider_set.removeSlide(item);
            }

			BX.remove(item);
			this.setIds.push(itemId);
			this.recountPrice();

			if (this.numSetItems > 0 && !!this.emptySetMessage)
				BX.adjust(this.emptySetMessage, { style: { display: 'none' }, html: '' });

			if (this.numSliderItems <= 0 && this.sliderParentCont)
			{
				this.sliderParentCont.style.display = 'none';
			}

			if(arSilder[this.jsId])
			{
				if ($(window).width() <= 575.98) {

					arSilder[this.jsId].removeSlide(arSilder[this.jsId].activeIndex);
				} else {
					arSilder[this.jsId].removeSlide(item);
				}
				arSilder[this.jsId].update();
			}
		}
	};

	SetConstructor.prototype.recountPrice = function()
	{
		var sumPrice = this.mainElementPrice*this.mainElementBasketQuantity,
			sumOldPrice = this.mainElementOldPrice*this.mainElementBasketQuantity,
			sumDiffDiscountPrice = this.mainElementDiffPrice*this.mainElementBasketQuantity,
			setItems = BX.findChildren(this.setItemsCont, {tagName: "tr"}, true),
			i,
			l,
			ratio;
		if (setItems)
		{
			for(i = 0, l = setItems.length; i<l; i++)
			{
				ratio = Number(setItems[i].getAttribute("data-quantity")) || 1;
				sumPrice += Number(setItems[i].getAttribute("data-price"))*ratio;
				sumOldPrice += Number(setItems[i].getAttribute("data-old-price"))*ratio;
				sumDiffDiscountPrice += Number(setItems[i].getAttribute("data-diff-price"))*ratio;
			}
		}

		this.setPriceCont.innerHTML = BX.Currency.currencyFormat(sumPrice, this.currency, true);
		this.setPriceDuplicateCont.innerHTML = BX.Currency.currencyFormat(sumPrice, this.currency, true);
		if (Math.floor(sumDiffDiscountPrice*100) > 0)
		{
			this.setOldPriceCont.innerHTML = BX.Currency.currencyFormat(sumOldPrice, this.currency, true);
			this.setDiffPriceCont.innerHTML = BX.Currency.currencyFormat(sumDiffDiscountPrice, this.currency, true);
			BX.style(this.setOldPriceRow, 'display', 'block');
			BX.style(this.setDiffPriceRow, 'display', 'block');
		}
		else
		{
			// BX.style(this.setOldPriceRow, 'display', 'none');
			BX.style(this.setDiffPriceRow, 'display', 'none');
			this.setOldPriceCont.innerHTML = '';
			this.setDiffPriceCont.innerHTML = '';
		}
        if(this.canBuy)
		{
			$('.add_to_basket').show();
		}

        $('.btn-loader').hide();
        $('.path_to_basket').hide();
	};

	SetConstructor.prototype.addToBasket = function()
	{
		var target = BX.proxy_context;

        $('.add_to_basket').hide();
        $('.btn-loader').show();

		// BX.showWait(target.parentNode);

		BX.ajax.post(
			this.ajaxPath,
			{
				sessid: BX.bitrix_sessid(),
				action: 'catalogSetAdd2Basket',
				set_ids: this.setIds,
				lid: this.lid,
				iblockId: this.iblockId,
				setOffersCartProps: this.offersCartProps,
				itemsRatio: this.itemsRatio
			},
			BX.proxy(function(result)
			{

                BX.onCustomEvent('OnBasketChange');
                $('.add_to_basket').hide();
                $('.btn-loader').hide();
                $('.path_to_basket').show();

				//BX.closeWait();
				//document.location.href = this.basketUrl;
			}, this)
		);
	};

	return SetConstructor;
})();



