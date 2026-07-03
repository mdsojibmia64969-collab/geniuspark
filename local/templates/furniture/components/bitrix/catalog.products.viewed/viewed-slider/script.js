(function() {
	'use strict';

	if (!!window.JCCatalogProductsViewedComponent)
		return;

	window.JCCatalogProductsViewedComponent = function(params) {
		this.container = document.querySelector('[data-entity="' + params.container + '"]');

		if (params.initiallyShowHeader)
		{
			BX.ready(BX.delegate(this.showHeader, this));
		}
	};

	window.JCCatalogProductsViewedComponent.prototype =
	{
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
	}
})();

$(function () {
    $('#viewed-slider-element .owl-carousel').owlCarousel({
        items: 5,
        margin: 0,
        dots: false,
        nav: true,
        navSpeed: 1000,
        lazyContent: true,
		onInitialized:function (event){
			let self = event.target
			let selfH = $('.owl-stage-outer',self);
			let hDef = selfH.height();
			if (window.innerWidth > 1025) {
				self.classList.add('overflowFix')
				self.style.height = `${hDef}px`
				self.children[0].style.width = `${self.offsetWidth + 20}px`
				//owl-height
				$('.owl-item',self).hover(
					function (){
						selfH.height($(this).height() + 150);
					},
					function (){
						selfH.height(hDef);
					}
				)
			}
			/*autoheight слайдера*/
			if (window.innerWidth < 576) {
				let height = event.currentTarget.querySelector('.owl-item.active .product_item.product-item').offsetHeight;
				self.children[0].style.height = `${height + 30}px`
			}


		},
		onTranslated: function (e) {
			/*autoheight слайдера*/
			if (window.innerWidth < 576) {
				let self = e.target
				let height = e.currentTarget.querySelector('.owl-item.active .product_item.product-item').offsetHeight;
				self.children[0].style.height = `${height + 30}px`
			}
		},
        responsive: {
					0:{
							items:1,
							mouseDrag: false,
							touchDrag: true
					},
					576:{
							items:2,
							mouseDrag: false,
							touchDrag: true
					},
					768: {
							items: 2,
							mouseDrag: false,
							touchDrag: true,
					},
					1024: {
							items: 2,
							mouseDrag: false,
							touchDrag: true,
					},
					1025:{
							items:3,
							mouseDrag: false,
							touchDrag: true,
					},
					1366:{
						items:3,
						mouseDrag: false,
						touchDrag: true,
					},
					1440:{
						items:4,
						mouseDrag: false,
						touchDrag: true,
					}
        }
    });


});
