/**
* Class ArticleView extend of Backbone View
* @author TuProyecto || Desarrollador : @xindykatalina
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.ArticleView = Backbone.View.extend({

        el: '#blog-content',
        template: _.template( ($('#article-detail-tpl').html() || '') ),
        events: {
            'submit #form-comment-article': 'onStore',
            'click .article-shared-list .show-user-likes': 'onShowUserLikes'
        },

        /**
        * Constructor Method
        */
        initialize : function() {
            //Init Attribute
            this.commentsList = new app.BlogArticleCommentList();
            this.mostViewedArticlesList = new app.MostViewedArticlesList();
            this.likeList = new window.app.LikeList();
            this.$modalBase = $('#modal-base-material');
            // Events Listener
            this.listenTo( this.model, 'change', this.render );
            this.listenTo( this.model, 'request', this.loadSpinner );
            this.listenTo( this.model, 'sync', this.responseServer );
        },

        /*
        * Render View Element
        */
        render: function() {

            var attributes = this.model.toJSON();

            if( _.isObject(this.attributes) && this.attributes.category !== undefined ){
                attributes.category = this.attributes.category;
            }

            this.$el.html( this.template(attributes) );
            this.$wysiwygComment = this.$('.wysiwyg-single');

            //Initialize Reference to elements
            this.$likeLink = this.$('.data-post-share.TPlikelink');
            this.$countLikes = this.$('.data-count-likes');
            this.$wrapperMostviewed = this.$('#content-mostviewed-list');

             // overwrite attribute id of the model
            if( this.model.changed.codigo_contenido ){
                this.model.idAttribute = 'codigo_contenido';
                this.model.set({'codigo_contenido':this.model.get('codigo_contenido')}, {'silent':true});

               $(window).scrollTop(0);
            }

            //set wysiwyg
            this.wysiwygTrigger();

            //get comments of article
            this.getComments();

            if(window.Misc.checkSession(false)) {

                //to render like link for post
                this.likeLinkView = new window.app.LikeView({
                    el: this.$likeLink,
                    collection: this.likeList,
                    attributes: {
                        'data-srcparams': this.model.get('srcparams')
                    }
                });
                this.likeLinkView.$countLikes = this.$countLikes;
            }

            // Trigger plugins
            if( _.has($.fn, 'foundation') ){
                this.$el.foundation('abide');
                $(document).foundation('tab', 'reflow');
                $(document).foundation('dropdown', 'reflow');
            }

            // Run functions plugins
            if( typeof window.initComponent.configSticky == 'function' )
                window.initComponent.configSticky();

            // reload social share buttons
            window.Misc.renderSocialBtns();

            // intance of most view
            this.mostViewedArticleListView = new app.MostViewedArticleListView( {
                el: this.$wrapperMostviewed,
                collection: this.mostViewedArticlesList,
                parameters: {
                    'mostView': 'MostViewInternalArticleView',
                    'category': this.model.get('url_tipo_contenido')
                }
            } );
            this.mostViewedArticleListView.render();
            this.mostViewedArticleListView.trigger('getdata');

            return this;
        },

        /**
        * Load spinner on the request
        */
        loadSpinner: function () {
             window.Misc.setSpinner( this.$el );
        },

        /**
        * response of the server
        */
        responseServer: function ( model, resp, opts ) {
            window.Misc.removeSpinner({
                'wrap': this.$el,
                'direct': true
            });
        },

        /**
        *  Get comments from article
        */
        getComments: function () {
            var commentsView = new app.ArticleCommentListView({
                collection: this.commentsList,
                attributes: {
                     'article': this.model.get('codigo_contenido')
                }
            });
        },

        /**
        * Event Create Article Comment
        */
        onStore: function (e) {
            e.preventDefault();
            this.commentsList.trigger( 'store', this.$(e.target) );
        },

        /**
        * show user likes
        */
        onShowUserLikes: function (e) {

            e.preventDefault();

            // to render view user likes
            this.viewUserLikes = new window.app.UserLikesListView({
                parameters: {
                    'data-srcparams': this.model.get('srcparams')
                }
            });
            this.$modalBase.find('.content-modal').html( this.viewUserLikes.render().el );
            this.$modalBase.find('.content-modal').append( this.viewUserLikes.$wrapViewMore );

            this.$modalBase.foundation('reveal','open');
        },

        /**
        * Trigger wysiwyg
        */
        wysiwygTrigger:  function () {
            this.$wysiwygComment.wysiwyg({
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
                        bold: {
                            title: 'Negrita (Ctrl+B)', //Bold
                            image: '\uf032',
                            hotkey: 'b'
                        },
                        italic: {
                            title: 'Italica (Ctrl+I)', //Italic
                            image: '\uf033',
                            hotkey: 'i'
                        },
                        underline: {
                            title: 'Subrayar (Ctrl+U)', //Underline
                            image: '\uf0cd',
                            hotkey: 'u'
                        },
                        strikethrough: {
                            title: 'Tachado (Ctrl+S)', //Strikethrough
                            image: '\uf0cc',
                            hotkey: 's'
                        },
                        // forecolor: {
                        //     title: 'Color de texto', //Text color
                        //     image: '\uf1fc'
                        // },
                        // highlight: {
                        //     title: 'Color de fondo', //Background color
                        //     image: '\uf043'
                        // },
                        alignleft: {
                            title: 'Alinear a la izquierda', //Left
                            image: '\uf036',
                            //showstatic: true,    // wanted on the toolbar
                            showselection: false    // wanted on selection
                        },
                        aligncenter: {
                            title: 'Alinear al centro', //Center
                            image: '\uf037',
                            //showstatic: true,    // wanted on the toolbar
                            showselection: false    // wanted on selection
                        },
                        alignright: {
                            title: 'Alinear a la derecha', //Right
                            image: '\uf038',
                            //showstatic: true,    // wanted on the toolbar
                            showselection: false    // wanted on selection
                        },
                        alignjustify: {
                            title: 'Justificar', //Justify
                            image: '\uf039',
                            //showstatic: true,    // wanted on the toolbar
                            showselection: false    // wanted on selection
                        },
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
                        indent: {
                            title: 'Indentar', // Indent
                            image: '\uf03c',
                            //showstatic: true,    // wanted on the toolbar
                            showselection: false    // wanted on selection
                        },
                        outdent: {
                            title: 'Sin Indentar', //Outdent
                            image: '\uf03b',
                            //showstatic: true,    // wanted on the toolbar
                            showselection: false    // wanted on selection
                        },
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
                    var currentEditor = $(e.target).data('wysiwyg').wysiwygeditor.getElement();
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
        }
   });

})(jQuery, this, this.document);
