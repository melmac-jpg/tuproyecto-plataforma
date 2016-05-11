/**
* Init Class
*/

/*global*/
var app = app || {};

(function ($, window, document, undefined) {

    var InitLanding = function(){
        var csrf = window.Misc.getCsrf();

        //Init Attributes
        $.ajaxSetup({
            cache: false,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
    }

    InitLanding.prototype = {

        /**
        * Constructor or Initialize Method
        */
        initialize: function () {
            //Initialize
            this.initLanding();
            this.initAnchor();
            this.configEllipsis();
            this.configSlick();
            this.autoOpenModal();
            this.configScrollbar();
            this.configSticky();
            this.initModalVideo();
            // this.initVideoPlayer();
            // this.startParallaxScroll();
        },

        /**
        * Init Landing Backbone Application
        */
        initLanding: function () {
            window.app.LandingRouter.start();
        },

        /**
        *  Init interactive anchor
        */
        initAnchor: function () {
            var config = {
              'anchor-topage' : {
                    'parentDelegate': 'body',//'#wrapper-land',
                    'anchorLink': '.anchor-topage',
                    'duration': 1000,
                    'gutter': -84
                }
            };

            for (var selector in config)
                window.Misc.anchorJumpTo( config[selector] );
        },

        /**
        * Trigger Ellipsis plugin config
        */
        configEllipsis: function () {
            var config = {
                '.ellipsis': {}
            };

            for (var selector in config){
                 $(selector).each(function(index, el) {
                    var $el = $(el);

                    if( $el.data('dotdotdot') == undefined ){
                        $el.dotdotdot(config[selector]);
                    }else {
                        $el.trigger("update.dot");
                    }
                });
            }
        },

        /**
        * Trigger Slick plugin config
        */
        configSlick: function () {
            var _this = this,
                config = {
                '.slick-autoslide': {
                    dots: false,
                    slidesToShow: 5,
                    slidesToScroll: 1,
                    centerMode: false,
                    autoplay: true,
                    autoplaySpeed: 1000,
                    infinite: true,
                    speed: 12000,
                    cssEase: 'linear',
                    arrows: false,
                    pauseOnHover: true,
                    responsive: [
                        {
                            breakpoint: 1441,
                            settings: {
                                slidesToShow: 4
                            }
                        },
                        {
                            breakpoint: 1025,
                            settings: {
                                slidesToShow: 3
                            }
                        },
                        {
                            breakpoint: 641,
                            settings: {
                                slidesToShow: 2,
                                speed: 10000
                            }
                        },
                        {
                            breakpoint: 481,
                            settings: {
                                slidesToShow: 1,
                                speed: 8000
                            }
                        }
                        // You can unslick at a given breakpoint now by adding:
                        // settings: "unslick"
                        // instead of a settings object
                    ]
                    // pauseOnDotsHover: true
                },
                '.slick-autoslide-md': {
                    dots: true,
                    slidesToShow: 3,
                    slidesToScroll: 1,
                    centerMode: false,
                    infinite: true,
                    speed: 350,
                    cssEase: 'ease',
                    arrows: true,
                    centerPadding: '15px',
                    adaptiveHeight: true,
                    responsive: [
                        {
                            breakpoint: 1025,
                            settings: {
                                slidesToShow: 3
                            }
                        },
                        {
                            breakpoint: 641,
                            settings: {
                                slidesToShow: 2,
                                centerPadding: '0px',
                                arrows: false
                            }
                        },
                        {
                            breakpoint: 481,
                            settings: {
                                slidesToShow: 1,
                                centerPadding: '0px',
                                arrows: false
                            }
                        }
                        // You can unslick at a given breakpoint now by adding:
                        // settings: "unslick"
                        // instead of a settings object
                    ]
                    // pauseOnDotsHover: true
                },
                '.slick-news': {
                    dots: true,
                    slidesToShow: 4,
                    slidesToScroll: 1,
                    centerMode: true,
                    infinite: true,
                    speed: 350,
                    cssEase: 'ease',
                    arrows: true,
                    centerPadding: '150px',
                    adaptiveHeight: true,
                    verticalSwiping: false,
                    prevArrow: '<button type="button" class="slick-prev">Previous</button>',
                    nextArrow: '<button type="button" class="slick-next">Next</button>',
                    responsive: [
                        {
                            breakpoint: 1440,
                            settings: {
                                slidesToShow: 3
                            }
                        },
                        {
                            breakpoint: 1200,
                            settings: {
                                slidesToShow: 2
                            }
                        },
                        {
                            breakpoint: 980,
                            settings: {
                                slidesToShow: 2,
                                centerPadding: '0px'
                            }
                        },
                        {
                            breakpoint: 640,
                            settings: {
                                slidesToShow: 1,
                                centerPadding: '0px',
                                arrows: false
                            }
                        }
                        // You can unslick at a given breakpoint now by adding:
                        // settings: "unslick"
                        // instead of a settings object
                    ]
                    // pauseOnDotsHover: true
                },
                '.slick-events': {
                    dots: true,
                    slidesToShow: 6,
                    slidesToScroll: 1,
                    centerMode: false,
                    infinite: true,
                    speed: 350,
                    cssEase: 'ease',
                    arrows: true,
                    centerPadding: '40px',
                    adaptiveHeight: true,
                    verticalSwiping: false,
                    prevArrow: '<button type="button" class="slick-prev">Previous</button>',
                    nextArrow: '<button type="button" class="slick-next">Next</button>',
                    responsive: [
                        {
                            breakpoint: 1025,
                            settings: {
                                slidesToShow: 3
                            }
                        },
                        {
                            breakpoint: 641,
                            settings: {
                                slidesToShow: 2,
                                centerPadding: '0px',
                                arrows: false
                            }
                        },
                        {
                            breakpoint: 481,
                            settings: {
                                slidesToShow: 1,
                                centerPadding: '0px',
                                arrows: false
                            }
                        }
                        // You can unslick at a given breakpoint now by adding:
                        // settings: "unslick"
                        // instead of a settings object
                    ]
                    // pauseOnDotsHover: true
                }
            };

            for (var selector in config) {
                $(selector).each(function(index, el) {
                    var $el = $(el);

                    if( !$el.hasClass('slick-initialized') ){
                        $el.slick(config[selector]);
                        $el.on('setPosition', function(event, slick) {

                            // trigger ellipsis
                            _this.configEllipsis();
                        });
                    }
                });
            }
        },

        /**
        *  auto open modal
        */
        autoOpenModal: function () {
            $('.modal-land[data-openauto]').each(function(index, el) {
                var $el = $(el);
                $el.foundation('reveal','open');
            });
        },

        /**
        * Init Scrollbar plugin
        */
        configScrollbar: function () {
            var config = {
                '.scroll-general-h': {
                    suppressScrollY: true,
                    minScrollbarLength: 25
                },
                '.scroll-general-v': {
                    suppressScrollX: true,
                    minScrollbarLength: 25
                },
                '.scroll-chosen': {
                    suppressScrollX: false,
                    minScrollbarLength: 25
                },
                '.scroll-aside': {
                    suppressScrollX: false
                },
                '.scroll-user-likes': {
                    suppressScrollX: true
                }
            }
            for (var selector in config){
                $(selector).each(function(index, el) {
                    var $el = $(el);

                    if( !$el.hasClass('ps-container') )
                        $el.perfectScrollbar( config[selector] );
                });
            }
        },

        /**
        * Init sticky plugin
        */
        configSticky: function () {
            var config = {
                '.sticky-top-menu': {
                    wrapperClassName: 'sticky-wrapper-topmenu',
                    getWidthFrom: $('#header-land'),
                    topSpacing: 0,
                }
            }

            for (var selector in config){
                $(selector).each(function(index, el) {
                    var $el = $(el),
                        defaults = {},
                        settings = {};

                    // set limit scroll
                    if( $el.is('[data-limitscroll]') ){
                        defaults['bottomSpacing'] = $el.data('limitscroll');
                    }

                    // defaults parent
                    if( !config[selector]['getWidthFrom'] || config[selector]['getWidthFrom'].length <= 0 ){
                        defaults['getWidthFrom'] = $el.parent();
                    }

                    settings = $.extend({}, config[selector], defaults);

                    if( !$el.parent('[class*="sticky-wrapper"]').length ){
                        $el.sticky( settings );

                        // handler events
                        if(selector == '.sticky-top-menu') {
                            $( window ).scroll(function() {
                                if( $el.offset().top > 300 ) {
                                    $el.addClass('sticky-menu-limit');
                                }else {
                                    $el.removeClass('sticky-menu-limit');
                                }
                            });
                        }
                    }
                });
            }
        },

        /**
        * init event handlers for modal video
        */
        initModalVideo: function () {
            var _this = this;

            $(document).on('opened.fndtn.reveal', '[data-reveal]#modal-video-landing', function (event) {

                if(event.namespace != 'fndtn.reveal') return;

                var $modal = $(this);
                _this.initVideoPlayer();

                if( $modal.hasClass('full') ){
                    $('body').css('overflow', 'hidden');
                }
            });

            $(document).on('close.fndtn.reveal', '[data-reveal]#modal-video-landing', function (event) {

                if(event.namespace != 'fndtn.reveal') return;

                var $modal = $(this);

                _this.playerVideoLand.pause();
                _this.playerVideoLand.remove();

                $('body').css('overflow', 'auto');
            });
        },

        /**
        * init video player
        */
        initVideoPlayer: function () {

            this.playerVideoLand = new MediaElementPlayer('#player-video-landing', {
                pluginPath: window.Misc.urlFull('js/vendor/'),
                plugins: ['flash','silverlight','youtube','vimeo'],
                enablePluginDebug: true,
                alwaysShowControls: true,
                videoVolume: 'horizontal',
                features: ['playpause','volume','current','duration','progress','fullscreen'],
                success: function (media, element) {
                    media.play();
                }
            });
        },

        /**
        * Parallax scrolling
        */
        startParallaxScroll: function () {

        }
    };

    //Init Foundation Plugins
    //-----------------------
    $(document).foundation({
        abide: {
            timeout: 100,
            error_labels: false,
            patterns: {
                'max_char_textarea': /[^\s](.[\n\r]*?){10,}/,
                'min_char_textarea': /[^\s](.[\n\r]*?){10,}/,
                'alpha_numeric_esp': /^[\s\wá-źÁ-Ź]+$/,
                'alpha_dash': /^[a-zA-Z_-]+$/,
                'alpha_num_dash': /^[a-zA-Z0-9_-]+$/,
                'greater_than_zero': /^[1-9]\d*(\.?\d+)?$/,
                'number_positive': /^[0-9]\d*(\.?\d+)?$/,
                'full_year': /[1-9][0-9]{3}/,
                'url_simple': /^(http[s]?:\/\/(www\.)?|ftp:\/\/(www\.)?|www\.){1}([0-9A-Za-z-\.@:%_\+~#=]+)+(\/(.)*)?(\?(.)*)?/i,
                'nickname': /^[a-zA-Z0-9\._-]{0,15}$/,
                'singleText': /[^\s](.|[\n\r])*/i,
                'longText': /[^\s](.[\n\r]*?)*/i
            },
            validators: {
                maxLength: function(el, required, parent) {
                    var $el = $(el),
                        textFld = $el.val(),
                        maxLength = parseInt( $el.data('maxlen') ),
                        $counter = $el.next('span.count-field-char').length ? $el.next('span.count-field-char') : $('<span>').addClass('count-field-char');

                    $counter.text( maxLength-textFld.length +' Caracteres' );
                    $counter.insertAfter($el);

                    return  textFld.length > maxLength ? false : true;
                },
                maxWords: function  (el, required, parent) {
                    var $el = $(el),
                        textFld = $el.val(),
                        maxLength = parseInt( $el.data('maxlen') ),
                        hasLength = 0,
                        $counter = $el.next('span.count-field-char').length ? $el.next('span.count-field-char') : $('<span>').addClass('count-field-char');

                    hasLength = textFld.length ? window.Misc.trim(textFld.replace(/\s{2,}|\t/g,' ')).split(' ').length : 0;
                    $counter.text( (maxLength-hasLength) +' Palabras' );
                    $counter.insertAfter($el);

                    return  hasLength > maxLength ? false : true;
                },
                onChecked: function(el, required, parent) {
                    var $el = $(el);
                    var checked = 0;

                    if ( $el.is( ":checkbox" ) ) {

                        $( 'input[type="checkbox"].'+ $el.attr('class') +':checked, input[type="checkbox"][data-relchecks="'+ $el.data('relchecks') +'"]:checked' ).each(function(index, el) {
                            checked++;
                        });

                        // validate associated checks
                        if( checked ){
                            $( 'input[type="checkbox"].'+ $el.attr('class') +', input[type="checkbox"][data-relchecks="'+ $el.data('relchecks') +'"]' ).parent().removeClass('error');
                        }else {
                            $( 'input[type="checkbox"].'+ $el.attr('class') +', input[type="checkbox"][data-relchecks="'+ $el.data('relchecks') +'"]' ).parent().addClass('error');
                        }
                    }

                    return checked;
                },
                requiredOf: function(el, required, parent) {
                    var from  = document.getElementById( el.getAttribute(this.add_namespace('data-requiredof')) ).value,
                        to    = el.value,
                        valid = (from.length ? !!(to.length) : true);

                    return valid;
                }
            }
        }
    });

    //Init App Components
    //-----------------------
    $(function() {
        window.initLanding = new InitLanding();
        window.initLanding.initialize();
    });

})(jQuery, this, this.document);
