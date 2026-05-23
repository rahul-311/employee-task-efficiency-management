import './bootstrap';

import 'slick-carousel';
// import $ from 'jquery';

window.$ = window.jQuery = $;

$(document).ready(function () {
    $('.carousel').slick({
        autoplay: true,
        dots: true,
        arrows: true,
    });
});


  