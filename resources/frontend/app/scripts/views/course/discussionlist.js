/**
* Class DiscussionListView of Backbone View
* @author TuProyecto || Desarrollador : @xindykatalina
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.DiscussionListView = Backbone.View.extend({

        el: '#wrapper-posts-discussion',
        events: {
            'submit #form-discussion-course': 'onStore',
            'click .load-posts': 'onLoadMore',
        },
        parameters: {
            course: '',
            'viewDiscussion': '',
            'viewDiscussionComment': ''
        },

        /**
        * Constructor Method
        */
        initialize : function(opts){
            _.bindAll(this, 'onLoadMore');

            // Extend options parameters
            if( opts !== undefined && _.isObject(opts.parameters) ){
                this.parameters = _.extend({}, this.parameters, opts.parameters);
            }

            //Init Attributes
            this.$postsWrap = this.$('#discussion-posts-wrap');
            this.$textDiscussion = this.$('#texto_discucion');

            this.$wysiwygDiscussion = this.$('.wysiwyg-single');
            this.$noResults = this.$('.no-results-filter');
            this.$spinnerPosts = $('<div>').attr('id','spinner-load-posts');
            this.pageOld = this.collection.state.currentPage;

            this.dataFilter = {'course': this.parameters['course']};

            // Events Listener
            this.listenTo( this.collection, 'add', this.addOne );
            this.listenTo( this.collection, 'reset', this.addAll );
            this.listenTo( this.collection, 'store', this.storeOne );
            this.listenTo( this.collection, 'request', this.loadSpinner);
            this.listenTo( this.collection, 'sync', this.responseServer);
            this.listenTo( this.collection, 'all', this.render);
            this.on('getdata', this.getFirstData);

            $( window ).off("scroll", this.onLoadMore);
            $( window ).on("scroll", this.onLoadMore);

            this.trigger('getdata');
            this.wysiwygTrigger();
        },

        /**
        * get reset data
        *
        */
        getFirstData: function  () {
            this.collection.getFirstPage( {reset:true, data: this.dataFilter} );
        },

        /*
        * Render View Element
        */
        render: function(){
            if( this.collection.length )
                this.$noResults.css('display', 'none');
        },

        /**
        * Render view comment by model
        * @param Object discussionModel Model instance
        */
        addOne: function (discussionModel) {

            var view = new app[this.parameters['viewDiscussion']]({
                model: discussionModel,
                parameters: {
                	'viewDiscussionComment': this.parameters['viewDiscussionComment']
                }
            });
            this.$postsWrap.prepend( view.render().el );
        },

        /**
        * Render all view comment of the collection
        */
        addAll: function () {

            this.$postsWrap.html('');
            this.collection.forEach( this.addOne, this );
        },

        /**
        * stores a forum comment
        * @param form element
        */
        storeOne: function ( data ) {

            this.collection.create( data, {patch:true, wait:true} );
            window.Misc.setSpinner( '#form-discussion-course' );
        },

        /**
        * Store posts
        */
        onStore: function (e) {

            e.preventDefault();
            var data = window.Misc.formToJson( e.target );

            data.texto_discucion = window.Misc.stripTags( data.texto_discucion, 'a' );
            data.texto_discucion = data.texto_discucion.replace(/(\&nbsp;|<[a-z\?\!\/]([a-z0-9\_\:\.])*(\s[^>]*)?(>|$))/gi, ' $&');
            data.texto_discucion = window.Misc.urlWrapLink( data.texto_discucion );

            this.collection.trigger('store', data);
        },

        /**
        * Load spinner on the request
        */
        loadSpinner: function ( target, xhr, opts ) {

            this.$noResults.css('display', 'none');

            if( Backbone.Collection.prototype.isPrototypeOf(target) ){
                this.$spinnerPosts.appendTo( this.$postsWrap );
            }else{
                this.$spinnerPosts.prependTo( this.$postsWrap );
            }
            window.Misc.setSpinner( this.$spinnerPosts );
        },

        /**
        * response of the server
        */
        responseServer: function ( target, resp, opts ) {

            if( !target.length )
                this.$noResults.fadeIn('fast');

            window.Misc.removeSpinner({
                'wrap': this.$el,
                'direct': false,
                'callback': (function ($elSpinner) {
                    return function () {
                        $( '#form-discussion-course [name="texto_discucion"]' ).val('')
                            .end().find( '.wysiwyg-editor' ).html('');
                        $elSpinner.remove();
                    };
                })(this.$spinnerPosts)
            });

            window.Misc.removeSpinner({'wrap': '#form-discussion-course'})
        },

        /**
        * load more posts
        */
        onLoadMore: function (e) {

            e.preventDefault();
            var _this = this;

            var scrollHeight = $(document).height();
            var scrollPosition = $(window).height() + $(window).scrollTop();

            if ((scrollHeight - scrollPosition) / scrollHeight <= 0.001) {
                // when scroll to bottom of the page
                if( this.collection.state.currentPage < this.collection.state.lastPage && this.pageOld == this.collection.state.currentPage ){

                    this.collection.getNextPage({
                        data: this.dataFilter,
                        wait: true,
                        success: function (collection) {
                            _this.pageOld = collection.state.currentPage;
                        }
                    });
                }
            }
        },

        /**
        * Trigger wysiwyg
        */
        wysiwygTrigger:  function () {

        	this.$wysiwygDiscussion.each(function(index, element) {

        		$(element).wysiwyg({
                    classes: 'some-more-classes',
                    toolbar: 'bottom-selection',
                    dropfileclick: 'Drop image or click',
                    placeholderUrl: 'www.example.com',
                    maxImageSize: [600,200],
                     // Submit-Button
                    submit: {
                        title: 'Submit',
                        image: '\uf00c' // <img src="path/to/image.png" width="16" height="16" alt="" />
                    },
                    buttons: {
                        // insertimage: {
                        //     title: 'Insertar imagen', //Insert image
                        //     image: '\uf030',
                        //     //showstatic: true,    // wanted on the toolbar
                        //     showselection: false    // wanted on selection
                        // },
                        insertlink: {
                            title: 'Insertar link', //Insert Link
                            image: '\uf08e'
                        },
                         // Fontname plugin
                        // fontname: {
                        //     title: 'Fuente', //Font
                        //     image: '\uf031',
                        //     popup: popupFontName,
                        //     //showstatic: true,    // wanted on the toolbar
                        //     showselection: false // wanted on selection
                        // },
                        // Fontsize plugin
                        // fontsize: {
                        //     title: 'Tamaño', //Size
                        //     image: '\uf034',
                        //     popup: function( $popup, $button ) {
                        //         var list_fontsizes = {
                        //             // Name : Size
                        //             'Enorme'       : 7, //Huge
                        //             'Más Grande'   : 6, //Larger
                        //             'Grande'       : 5, //Large
                        //             'Normal'       : 4,
                        //             'Pequeño'      : 3, //Small
                        //             'Más pequeñas' : 2, //Smaller
                        //             'Diminuto'     : 1  //Tiny
                        //         };
                        //         var $list = $('<div/>').addClass('wysiwyg-toolbar-list')
                        //                                .attr('unselectable','on');
                        //         $.each( list_fontsizes, function( name, size ){
                        //             var $link = $('<a/>').attr('href','#')
                        //                                 .css( 'font-size', (8 + (size * 3)) + 'px' )
                        //                                 .html( name )
                        //                                 .click(function(event){
                        //                                     $(element).wysiwyg('shell').fontSize(size).closePopup();
                        //                                     // prevent link-href-#
                        //                                     event.stopPropagation();
                        //                                     event.preventDefault();
                        //                                     return false;
                        //                                 });
                        //             $list.append( $link );
                        //         });
                        //         $popup.append( $list );
                        //    }
                        //     //showstatic: true,    // wanted on the toolbar
                        //     //showselection: true    // wanted on selection
                        // },
                        // Header plugin
                        // header: {
                        //     title: 'Titular', //Header
                        //     image: '\uf1dc',
                        //     popup: function( $popup, $button ) {
                        //         var list_headers = {
                        //                 // Name : Font
                        //                 'Titular 1'    : '<h1>', //Header
                        //                 'Titular 1'    : '<h2>',
                        //                 'Titular 3'    : '<h3>',
                        //                 'Titular 4'    : '<h4>',
                        //                 'Titular 5'    : '<h5>',
                        //                 'Titular 6'    : '<h6>',
                        //                 'Preformateada' : '<pre>' //Preformatted
                        //             };
                        //         var $list = $('<div/>').addClass('wysiwyg-toolbar-list')
                        //                                .attr('unselectable','on');
                        //         $.each( list_headers, function( name, format ){
                        //             var $link = $('<a/>').attr('href','#')
                        //                                  .css( 'font-family', format )
                        //                                  .html( name )
                        //                                  .click(function(event){
                        //                                     $(element).css({'color': '#000'})
                        //                                             .wysiwyg('shell').format(format).closePopup();
                        //                                     // prevent link-href-#
                        //                                     event.stopPropagation();
                        //                                     event.preventDefault();
                        //                                     return false;
                        //                                 });
                        //             $list.append( $link );
                        //         });
                        //         $popup.append( $list );
                        //    }
                        //     //showstatic: true,    // wanted on the toolbar
                        //     //showselection: false    // wanted on selection
                        // },
                        // bold: {
                        //     title: 'Negrita (Ctrl+B)', //Bold
                        //     image: '\uf032',
                        //     hotkey: 'b'
                        // },
                        // italic: {
                        //     title: 'Italica (Ctrl+I)', //Italic
                        //     image: '\uf033',
                        //     hotkey: 'i'
                        // },
                        // underline: {
                        //     title: 'Subrayar (Ctrl+U)', //Underline
                        //     image: '\uf0cd',
                        //     hotkey: 'u'
                        // },
                        // strikethrough: {
                        //     title: 'Tachado (Ctrl+S)', //Strikethrough
                        //     image: '\uf0cc',
                        //     hotkey: 's'
                        // },
                        // forecolor: {
                        //     title: 'Color de texto', //Text color
                        //     image: '\uf1fc'
                        // },
                        // highlight: {
                        //     title: 'Color de fondo', //Background color
                        //     image: '\uf043'
                        // },
                        // alignleft: {
                        //     title: 'Alinear a la izquierda', //Left
                        //     image: '\uf036',
                        //     //showstatic: true,    // wanted on the toolbar
                        //     showselection: false    // wanted on selection
                        // },
                        // aligncenter: {
                        //     title: 'Alinear al centro', //Center
                        //     image: '\uf037',
                        //     //showstatic: true,    // wanted on the toolbar
                        //     showselection: false    // wanted on selection
                        // },
                        // alignright: {
                        //     title: 'Alinear a la derecha', //Right
                        //     image: '\uf038',
                        //     //showstatic: true,    // wanted on the toolbar
                        //     showselection: false    // wanted on selection
                        // },
                        // alignjustify: {
                        //     title: 'Justificar', //Justify
                        //     image: '\uf039',
                        //     //showstatic: true,    // wanted on the toolbar
                        //     showselection: false    // wanted on selection
                        // },
                        // subscript: {
                        //     title: 'Subíndice', //Subscript
                        //     image: '\uf12c',
                        //     //showstatic: true,    // wanted on the toolbar
                        //     showselection: true    // wanted on selection
                        // },
                        // superscript: {
                        //     title: 'Superíndice', //Superscript
                        //     image: '\uf12b',
                        //     //showstatic: true,    // wanted on the toolbar
                        //     showselection: true    // wanted on selection
                        // },
                        // indent: {
                        //     title: 'Indentar', // Indent
                        //     image: '\uf03c',
                        //     //showstatic: true,    // wanted on the toolbar
                        //     showselection: false    // wanted on selection
                        // },
                        // outdent: {
                        //     title: 'Sin Indentar', //Outdent
                        //     image: '\uf03b',
                        //     //showstatic: true,    // wanted on the toolbar
                        //     showselection: false    // wanted on selection
                        // },
                        orderedList: {
                            title: 'Lista Ordenada', //Ordered list
                            image: '\uf0cb',
                            //showstatic: true,    // wanted on the toolbar
                            showselection: false    // wanted on selection
                        },
                        unorderedList: {
                            title: 'Lista Desordenada', //Unordered list
                            image: '\uf0ca',
                            //showstatic: true,    // wanted on the toolbar
                            showselection: false    // wanted on selection
                        },
                        removeformat: {
                            title: 'Retirar Formato', //Remove format
                            image: '\uf12d'
                        }
                    }
                    // onImageUpload: this.onImageUpload,
                    // onKeyEnter: function (argument) {
                    //     console.log('llega', argument);
                    // }
                })
                .change(function(e){
                    var currentEditor = $(e.target).data('wysiwygjs').wysiwygeditor.getElement();
                    var linksEditor = $( currentEditor ).find('a');

                    linksEditor.each(function(index, el) {
                        var hrefLink = $(el).attr('href');

                        if( ! /^http(s)?/.test(hrefLink) )
                            hrefLink = 'http://'+ hrefLink;

                        $(el).attr({
                            'href': hrefLink,
                            'target': '_blank'
                        });
                    });
                });
        	});
        }
   });

})(jQuery, this, this.document);
