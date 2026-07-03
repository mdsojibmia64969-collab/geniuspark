// $(function() {
//
//     if($(window).width() > 991) {
//         $('#storesTab li:first-child button').tab('show');
//
//         $("#storesTabList").niceScroll({
//             cursorcolor: "#FEE001",
//             cursorborder: 0,
//             cursorborderradius: 2,
//             zindex: 999,
//             cursoropacitymax: 1
//         });
//     } else {
//
//         $('#storesTabContent .tab_box').addClass('collapse');
//
//     }
//
// });

// $(function () {
//   if($(window).width() > 991) {
//       $('#storesTab li:first-child button').tab('show');
//         $('#storesTabList').mCustomScrollbar({
//             scrollInertia: 100,
//             advanced: {autoScrollOnFocus: false},
//             updateOnContentResize: true,
//             mouseWheel: {
//                 scrollAmount: 100
//             }
//         });
//       } else {
//
//           $('#storesTabContent .tab_box').addClass('collapse');
//
//       }
// });
//
//
// $('.toggle').click(function(e) {
//     e.preventDefault();
//
//     var $this = $(this);
//
//     if ($this.next().hasClass('show')) {
//         $this.next().removeClass('show');
//         $this.next().slideUp(350);
//     } else {
//         $this.parent().parent().find('li .inner').removeClass('show');
//         $this.parent().parent().find('li .inner').slideUp(350);
//         $this.next().toggleClass('show');
//         $this.next().slideToggle(350);
//     }
// });


$(document).ready(function () {
    $('.accordion_tabs .nav_accordion').click(function () {
        $(this).toggleClass('in active').next().slideToggle();
        $('.accordion_tabs .nav_accordion').not(this).removeClass('in').removeClass('active').next().slideUp();
    });
});

// $(document).ready(function () {
//     $('.accordion_tabs .nav-item_accord').click(function () {
//         $(this).toggleClass('active');
//         $('.nav-link_accord').toggleClass('in active').next().sldieToggle();
//         $('.accordion_tabs .nav-item_accord').not(this).removeClass('in active').next().slideUp();
//     });
// });
