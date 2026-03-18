jQuery(document).ready(function($) {
    $(window).scroll(() => {
        const windowScroll = $(window).scrollTop();
        const toc = $('.sticky-left-panel')
         if(windowScroll > 325 && $(window).width() > 999) {
            $('.sticky-left-panel').addClass("sticky");
            $(".well.signup-box").addClass("sticky");
            $(".well.follow-us").addClass("sticky");
        }
        else {
            $('.sticky-left-panel').removeClass("sticky");
            $(".well.signup-box").removeClass("sticky");
            $(".well.follow-us").removeClass("sticky");
        }
    });

    $('.back-link-sidebar a').click(function() {
        $("html, body").animate({scrollTop: 0}, 'slow');
    });

    $(".toc-panel ul li").on("click","a", function (event) {
        event.preventDefault();
        var id  = $(this).attr('href'),
            top = $(id).offset().top - 30;
        ntop = top-70;
        if($(window).width() > 999){
            $('body,html').animate({scrollTop: top}, 1500);
        }
        else {
            $('body,html').animate({scrollTop: ntop}, 1500);
        }
    });

    if($(window).width() < 1000){
        $(function($){
            $(".sticky-left-panel .toc-panel .widget-title").click(function() {
                $(".toc-panel ul").toggle();
            });

            $(".toc-panel ul li a").click(function() {
                $(".toc-panel ul").toggle();
            })

            $(document).mouseup(function (e){
                var block = $(".sticky-left-panel .toc-panel");
                if (!block.is(e.target)
                    && block.has(e.target).length === 0) {
                    $(".toc-panel ul").hide();
                }
            });
        })
    }
    else {
        $(".toc-panel .toc_widget_list").show();
    }
})