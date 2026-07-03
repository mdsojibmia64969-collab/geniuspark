
$(window).on('load', function() {
  if ($(window).width() < 1023) {
    $('.buy_info').appendTo('.detail_card_main_info');
  }
});

$('.catalog-nav-box').on('click', function() {
  $('body').toggleClass('menu-in');
  $('.left_panel').toggleClass('open');
});

$(window).on('load', function() {
  $('.hamburger').css('display', 'block');
  $('.store_list').styler();

});
$(document).ready(function() {
  let searchBackground = document.createElement('div');
  searchBackground.classList.add('black-wrapper');
  $('.header-icon-search').on('click', function() {
    $('body').toggleClass('menu_active');
    document.body.prepend(searchBackground)
  });

  return searchBackground
});

$(document).ready(function() {

  if ($('#bx-panel').length) {
    var h = $('#bx-panel').outerHeight();
    $('.catalog-wrapper').css('top', h);
  }
  $('.main-user-consent-request-popup-text').mCustomScrollbar({
    scrollInertia: 100,
    advanced: {
      autoScrollOnFocus: false
    },
    updateOnContentResize: true
  });

  // region main banner -----------------------------------

  Number.prototype.pad = function(size) {
    var s = String(this);
    while (s.length < (size || 2)) {
      s = "0" + s;
    }
    return s;
  }

  // endregion
  $('.search_input-box .where_search').styler();

  if ($(window).width() <= 1023) {

    $('.catalog-nav-box').click(function(e) {

      $('.left_panel').addClass('open');
      $('.overflow').addClass('open');
      $('body').addClass('menu-in');

      e.preventDefault();
    });


    $('i.close-btn, .overflow').click(function() {
      $('.left_panel').removeClass('open');
      $('.overflow').removeClass('open');
      $('body').removeClass('menu-in');
    });

  }

  $(".city-change select").styler();

});


$(document).ready(function() {
  $(document).on('onReloadActivZacladca',function (){
    activZacladca();
  });
  $(document).on('click', '.to_favorites', function() { // работа с закладками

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
    activZacladca();
    return false;
  });

  function activZacladca() { // проверка есть ли товар в закладках
    var name = 'FOREVER';
    var cookie_zac = $.cookie(name);

    if (cookie_zac !== undefined) {
      var mas = cookie_zac.split('|');

      $('.to_favorites').each(function() {
        var id = $(this).attr('data-cookieid');
        var per = $(this);
        mas.forEach(function(item, i, mas) {
          if (item != "" && item == id) {
            per.addClass('active');
          }
        });
      });
    }
  }

  activZacladca();
});

function DropDown(el) {
  this.dd = el;
  this.placeholder = this.dd.children('span');
  this.opts = this.dd.find('ul.select-block > li');
  //this.val = '';

  this.val = this.dd.find('ul.select-block > li.selected .product-item-scu-item').html();
  if (this.val == undefined){
    this.val = this.dd.find('ul.select-block > li .product-item-scu-item').html();
  }

  this.placeholder.html(this.val);
  this.index = -1;
  this.initEvents();
}
DropDown.prototype = {
  initEvents: function() {
    var obj = this;

    obj.dd.on('click', function(event) {
      $(this).toggleClass('active');
      //console.log();
      $(this).find('ul.select-block').mCustomScrollbar("update");
      return false;
    });

    obj.opts.on('click', function() {

      var opt = $(this);
      obj.val = opt.children().html();
      obj.index = opt.index();
      obj.placeholder.html(obj.val);
    });
  },
  getValue: function() {
    return this.val;
  },
  getIndex: function() {
    return this.index;
  }
}

$(document).ready(function() {
  $('.catalog_section_option_block .per_option').click(function() {
    document.cookie = "catalog_secton_sort=" + $(this).attr('data-percatalog');
    location.reload();
  });

  $('.catalog_section_option_block .per_count').click(function() {
    document.cookie = "catalog_secton_count=" + $(this).attr('data-percatalog');
    location.reload();
  });

  let footerTitle = document.querySelectorAll('.footer-title');
  let footerMenu = document.querySelectorAll('.footer-menu');
  footerTitle.forEach(function (element, index) {
      element.addEventListener('click', function () {
        footerMenu[index].classList.toggle('active-footer')
        element.classList.toggle('active-footer')
      })
  })

});
var observerLazyImg;
BX.ready(function(){
  // устанавливаем настройки
  const options = {
    // родитель целевого элемента - область просмотра
    root: null,
    // без отступов
    rootMargin: '0px',
    // процент пересечения - половина изображения
    threshold: 0.5
  }
  // создаем наблюдатель
  observerLazyImg = new IntersectionObserver((entries, observer) => {
    // для каждой записи-целевого элемента
    entries.forEach(entry => {
      // если элемент является наблюдаемым
      if (entry.isIntersecting) {
        const lazyImg = entry.target

        if(lazyImg.getAttribute('data-bg-src'))
        {
          lazyImg.style.backgroundImage = "url("+lazyImg.getAttribute('data-bg-src')+")"
        }
        if(lazyImg.getAttribute('data-srcset'))
        {
          lazyImg.srcset = lazyImg.getAttribute('data-srcset');
        }
        if(lazyImg.getAttribute('data-src'))
        {
          lazyImg.src = lazyImg.getAttribute('data-src');
        }
        observer.unobserve(lazyImg)
      }
    })
  }, options)
  // с помощью цикла следим за всеми img на странице
  const arr = document.querySelectorAll('.lazy-bg,.lazy-img')
  arr.forEach(i => {
    observerLazyImg.observe(i)
  })
});

/**
 * Fix вёрстки из-за marginTop .shop-detal__slider, чтобы не переделывать вёрстку
 */
document.addEventListener("DOMContentLoaded", () => {
  let titleBox = document.querySelector('main .stores .w1200 div.title_box');
  const shopDetal = document.querySelector('main .stores .w1200 div.shop-detal');

  if (titleBox && shopDetal) {
    const newTitleBox = document.createElement("div");

    titleBox = titleBox.parentNode.removeChild(titleBox);
    newTitleBox.appendChild(titleBox);

    const firstChild = shopDetal.firstChild;
    shopDetal.insertBefore(newTitleBox, firstChild);
  }
});

/**
 * Tooltip для звездочки
 */
document.addEventListener("DOMContentLoaded", () => {
  const shopIconTooltip = document.querySelectorAll('.shop-item__image-tooltip');

  if (shopIconTooltip) {
    shopIconTooltip.forEach((item, index) => {
      const icon = item.querySelector('.shop-icon');
      const tooltip = item.querySelector('.shop-tooltip');

      if (icon && tooltip) {
        let popperInstance = undefined;

        const togglePopperHandler = () => {
          if (popperInstance === undefined) {
            popperInstance = Popper2.createPopper(icon, tooltip, {
              placement: 'top-start',
              modifiers: [
                {
                  name: 'offset',
                  options: {
                    offset: [icon.offsetWidth, 0],
                  },
                },
                {
                  name: 'onUpdate',
                  enabled: true,
                  phase: 'afterWrite',
                  fn: ({ state }) => {
                    const { placement } = state;
                    switch (placement) {
                      case 'top-start':
                        popperInstance.setOptions({
                          modifiers: [
                            {
                              name: 'offset',
                              options: {
                                offset: [icon.offsetWidth, 0],
                              },
                            },
                          ],
                        });
                        break;
                      case 'top-end':
                        popperInstance.setOptions({
                          modifiers: [
                            {
                              name: 'offset',
                              options: {
                                offset: [-icon.offsetWidth, 0],
                              },
                            },
                          ],
                        });
                        break;
                    }
                  },
                },
              ],
            });
          }

          if (tooltip.classList.contains('active')) {
            tooltip.classList.remove('active');
          } else {
            tooltip.classList.add('active');
            const event = new Event('resize');
            window.dispatchEvent(event);
          }
        }

        /**
         * Клик открыть/закрыть
         */
        icon.addEventListener('click', togglePopperHandler);

        /**
         * Клик вне области
         */
        document.addEventListener('click', (event) => {
          if (popperInstance) {
            const tooltipOuter = tooltip.closest('.shop-item__image-tooltip');

            if (!tooltipOuter.contains(event.target) && !event.target.classList.contains('shop-tooltip')) {
              tooltip.classList.remove('active');
            }
          }
        });

        /**
         * Ресайз
         */
        let resizeTimeout;
        window.addEventListener('resize', function() {
          clearTimeout(resizeTimeout);

          resizeTimeout = setTimeout(function() {
            if (popperInstance) {
              let {state: {placement}} = popperInstance;

              if (window.matchMedia("(max-width: 416px)").matches) {
                popperInstance.setOptions({
                  placement: 'top',
                });
              } else {

                if (placement === 'top') {
                  popperInstance.setOptions({
                    placement: 'top-start',
                  });
                }

                switch (placement) {
                  case 'top-start':
                    popperInstance.setOptions({
                      modifiers: [
                        {
                          name: 'offset',
                          options: {
                            offset: [icon.offsetWidth, 0],
                          },
                        },
                      ],
                    });
                    break;
                  case 'top-end':
                    popperInstance.setOptions({
                      modifiers: [
                        {
                          name: 'offset',
                          options: {
                            offset: [-icon.offsetWidth, 0],
                          },
                        },
                      ],
                    });
                    break;
                }
              }

              popperInstance.update();
            }
          }, 10);
        });

      }
    })
  }
});