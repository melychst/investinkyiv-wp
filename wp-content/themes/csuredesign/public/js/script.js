(function($){

    console.log('Loaded...')
    partnersSlider();
    mobileNavigation();

    function partnersSlider() {
        var partnersSlider= jQuery('#partners-slider');
        if (partnersSlider.length > 0) {
            partnersSlider.owlCarousel({
                items: 1,
                loop: true,
                nav: true,
                navText: ['<span class="slide-nav left-arrow">', '<span class="slide-nav right-arrow">'],
                dots: false,
                margin: 0,
                responsive : {
                    768 : {
                        items: 2,
                        margin: 25,
                    },
                    1200 : {
                        items: 5,
                        margin: 45,
                    }
                }
            });
        }
    } 

    document.querySelector('.has-child').addEventListener('mouseover', ()=>{
        console.log('Hover');
    })

    function mobileNavigation(){
        $('.burger-navigation').on('click', function(){
            $(this).toggleClass('active');
            $('.mobile-navigation').toggleClass('active');


            $('.has-child span').on('click', function(){
                $(this).toggleClass('active');

                let content = $(this).next();
                if (content.height() === 0) {
                    content.css("max-height", content.prop("scrollHeight") + "px");
                } else {
                    content.css("max-height", "0");
                }
            });

            $('.sub-navigation', parent).toggleClass('active');
        })
    }
})(jQuery)