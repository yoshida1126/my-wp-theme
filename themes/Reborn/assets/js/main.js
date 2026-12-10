jQuery(function ($) {
    $('.hamburger').click(function () {
        $(this).toggleClass('active');
        $('.nav-sp').toggleClass('active');
    });
});

jQuery(function ($) {
    $('.nav-sp').click(function () {
        $('.hamburger').toggleClass('active');
        $('.nav-sp').toggleClass('active');
    });
});

jQuery(function ($) {
    var isThrottled = false;

    $(window).scroll(function () {
        if (isThrottled) return;

        isThrottled = true;

        setTimeout(function () {
            isThrottled = false;
        }, 100);

        $('.js-fade').each(function () {
            var pos = $(this).offset().top;
            var scroll = $(window).scrollTop();
            var windowHeight = $(window).height();
            if (scroll > pos - windowHeight + 100) {
                $(this).addClass('scroll');
            }
        });
    });
});