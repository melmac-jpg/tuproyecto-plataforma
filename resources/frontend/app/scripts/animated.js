/**
* Animation for application elements
* @author TuPoryecto
* @author Desarrollador: @krobing
* @link tuproyecto.com
*/

(function ($, window, document, undefined) {

    var InitAnimated = function () {
        //
    };

    InitAnimated.prototype = {

        defaults: {

        },

        /**
        * Constructor or Initialize Method
        */
        initialize: function (opts) {

            // Extends default config
            this.settings = $.extend({}, this.defaults, opts);

            // Initialize Methods
            this.slidingMenuSide();
            // this.dropdownsMotion();
            this.configOffCanvas();
            this.focusTo();
            this.toggleMainMenu();
        },

        /**
        * slide of side menu
        */
        slidingMenuSide: function () {

            $(document).on('click', '.hide-fx-left-btn, .hide-fx-right-btn', function (event) {
                event.preventDefault();

                var $btnShow = $(event.currentTarget),
                    $colLeft = $('.fx-main-content .fx-col-left'),
                    $colRight = $('.fx-main-content .fx-col-right');

                if( $btnShow.hasClass('hide-fx-left-btn') ){

                    if( $colLeft.hasClass('is-hide') ){
                        $colLeft.css({
                            'margin-left': '0px'
                        }).removeClass('is-hide');

                        $('.hide-fx-left-btn').removeClass('on');

                    }else {
                        $colLeft.css({
                            'margin-left': function (dim) {
                                return '-'+ ( $(this).outerWidth(true) + 5 ) +'px';
                            }
                        }).addClass('is-hide');

                        $('.hide-fx-left-btn').addClass('on');
                    }

                    $('.is-sticky > [class*="sticky-"]').sticky('update');
                    // $('.is-sticky > [class*="sticky-"]').each(function(index, el) {
                    //     $(el).sticky('update');
                    // });

                }else if( $btnShow.hasClass('hide-fx-right-btn')){

                    if( $colRight.hasClass('is-hide') ){
                        $colRight.css({
                            'margin-right': '0px'
                        }).removeClass('is-hide');

                        $('.hide-fx-right-btn').removeClass('on');

                    }else {
                        $colRight.css({
                            'margin-right': function (dim) {
                                return '-'+ ( $(this).outerWidth(true) + 5 ) +'px';
                            }
                        }).addClass('is-hide');

                        $('.hide-fx-right-btn').addClass('on');
                    }

                    $('.is-sticky > [class*="sticky-"]').sticky('update');
                }
            });
        },

        /**
        *
        */
        dropdownsMotion: function () {
            $(document).on('click.fndtn.dropdown', '.btn-plus-create', function (event) {
                event.preventDefault();
                event.stopPropagation();

                var $linkDrop = $(event.currentTarget);

                if( $linkDrop.data('dropdown') ){
                    var $dropdown = $( '#'+ $linkDrop.data('dropdown') );
                    $dropdown.foundation('dropdown', 'toggle', $linkDrop);
                }
            });
        },

        /**
        * configuring show and hide of offCanvas menu
        */
        configOffCanvas: function  () {
            $(document).on('open.fndtn.offcanvas', '[data-offcanvas]', function (event) {

                var $btnToggle = $('.left-off-canvas-toggle.md-animated-icon.md-hamburger__icon');

                if( $(event.target).data('offcanvas') !== undefined ){
                    $('.left-off-canvas-menu').addClass('show-right-off-canvas');

                    $btnToggle.addClass('active');
                    $btnToggle.removeClass('no-active');
                }
            });

            $(document).on('close.fndtn.offcanvas', '[data-offcanvas]', function (event) {

                var $btnToggle = $('.left-off-canvas-toggle.md-animated-icon.md-hamburger__icon');

                $('.left-off-canvas-menu').removeClass('show-right-off-canvas');

                $btnToggle.removeClass('active');
                $btnToggle.addClass('no-active');
            });
        },

        /**
        * focus to
        */
        focusTo: function () {
            $(document).on('click', '[data-focuses]', function (event) {
                event.preventDefault();

                var $el = $(this);

                if( $el.data('focuses') ) {
                    $('#'+$el.data('focuses')).focus();
                }
            })
        },

        /**
		* toggle main menu
        */
        toggleMainMenu: function () {
        	$(document).off('click', '.main-menu-toggle');
        	$(document).on('click', '.main-menu-toggle', function (event) {
        		event.preventDefault();

        		var $toggleMenu = $(this),
        			$topMenuOpts = $('#topmenu-main-options');

        		if( $toggleMenu.hasClass('active') ) {

        			$toggleMenu.removeClass('active');
        			$toggleMenu.addClass('no-active');
        			$topMenuOpts.removeClass('show-topmenu-options');
        			$('body').css('overflow', 'auto');

        		}else {
        			$toggleMenu.addClass('active');
        			$toggleMenu.removeClass('no-active');
        			$topMenuOpts.addClass('show-topmenu-options');
        			$('body').css('overflow', 'hidden');
        		}
        	});
        }
    };

    //Initialize animated components
    //-----------------------
    $(function() {
        window.initAnimated = new InitAnimated();
        window.initAnimated.initialize();
    });

})(jQuery, this, this.document);
