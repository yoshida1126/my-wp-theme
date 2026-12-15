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

    function checkFade() {
        var scroll = $(window).scrollTop();
        var windowHeight = $(window).height();

        $('.js-fade').each(function () {
            if ($(this).is(':hidden') || $(this).hasClass('scroll')) return;

            var pos = $(this).offset().top;
            if (scroll > pos - windowHeight + 100) {
                $(this).addClass('scroll');
            }
        });
    }

    $(window).on('scroll', function () {
        if (isThrottled) return;
        isThrottled = true;

        setTimeout(function () {
            isThrottled = false;
        }, 100);

        checkFade();
    });

    $(window).on('load', checkFade);
    
    requestAnimationFrame(function () {
        requestAnimationFrame(checkFade);
    });

    $('.reform-area-tabs a').on('click', function (e) {
        e.preventDefault();

        if ($(this).hasClass('active')) return;

        $('.reform-area-tabs a').removeClass('active');
        $('.renovation-cards').removeClass('active');
        $('.renovation-cards .js-fade').removeClass('scroll');

        $(this).addClass('active');
        var targetClass = $(this).data('tab');
        var $targetContent = $('.renovation-cards.' + targetClass);
        $targetContent.addClass('active');

        setTimeout(function () {
            checkFade();
        }, 50);
    });
});