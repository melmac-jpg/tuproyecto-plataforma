/**
* Class ProjectView extend of Backbone View
* @author TuProyecto || Desarrollador : @dropecamargo
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.ProjectView = Backbone.View.extend({

        el: '#project-content',
        template: _.template( ($('#project-detail-tpl').html() || '') ),
        templateTopDetail: _.template( ($('#info-basic-project-tpl').html() || '') ),
        templateLocation: _.template( ($('#info-location-project-tpl').html() || '') ),
        events: {
            'click .program-shared-list .show-user-likes': 'onShowUserLikes',
            'click .get-product-project': 'onGetProduct',
            'click .get-program-project': 'onGetProgram'
            // 'submit #form-comment-project': 'onStore',
            // 'click #business-submenu-filter a.linkto-businessmodel': 'onChangeBusiness',
            // 'change select#codigo_modelo_negocio': 'onChangeBusiness',
            // 'click .detail-edit-project': 'onShowEditProject',
        },
        parameters: {
            tab: 'productos'
        },
        isDefault: true,

        /**
        * Constructor Method
        */
        initialize : function(opts) {

            // extends parameters
            if( opts.parameters !== undefined && _.isObject(opts.parameters) )
                _.extend(this.parameters, opts.parameters);

            _.bindAll(this, 'beforeRender', 'render', 'afterRender');

            var _this = this;

            this.render = _.wrap(this.render, function(render) {

                _this.trigger('beforeRender');

                render();

                _this.trigger('afterRender');

                return _this;
            });

            //Init Attribute
            this.businessResModel = new window.app.ProjectBusinessResModel();
            this.businessModelView = new window.app.ProjectBusinessModelView({model:this.businessResModel});
            this.commentsList = new app.ProjectCommentList();
            this.likeList = new window.app.LikeList();
            this.marketPlaceList = new app.MarketPlaceList();
            this.callList = new app.CallList();

            this.$modalBase = $('#modal-base-tp');
            this.projectEditView = app.AppRouter.projectEditView;

            // Events Listener
            this.listenTo( this.model, 'change:id', this.render );
            this.listenTo( this.model, 'change:nombre_proyecto change:resumen_proyecto', this.renderInfoBasic );
            this.listenTo( this.model, 'change:codigo_ciudad', this.renderInfoLocation );
            this.listenTo( this.model, 'request', this.loadSpinner );
            this.listenTo( this.model, 'sync', this.responseServer );

            // Events Listener custome
            this.on( 'beforeRender', this.beforeRender );
            this.on( 'afterRender', this.afterRender );
            
        },

        /*
        * Render View Element
        */
        render: function() {


            console.log( this.$el );

            var attributes = this.model.toJSON();

            attributes.tab = this.parameters.tab;
            this.$el.html( this.template(attributes) );
    
            this.$wysiwygComment = this.$('.wysiwyg-single');

            //Initialize Reference to elements
            this.$contentBusinessPrj = this.$('#content-business-project');
            this.$likeLink = this.$('.data-post-share.TPlikelink');
            this.$countLikes = this.$('.data-count-likes');
            this.$selectBusiness = this.$('select#codigo_modelo_negocio');
            this.$wrapperProduct = this.$('#project-product');

             // overwrite model id attribute
            if( this.model.changed.id !== undefined ) {

                // Overwrite id attribute of the model
                this.model.idAttribute = 'url_proyecto';
                this.model.set( {'url_proyecto': this.model.get('url_proyecto')}, {'silent':true} );
            }

            // Render view business model response
            this.$contentBusinessPrj.append( this.businessModelView.render().el );

            //set wysiwyg
            this.wysiwygTrigger();

            // reference to views
            this.referenceViews();
        },

        /**
        * Fires before of run render function
        */
        beforeRender: function () {
            //
        },

        /**
        * Fires before of run render function
        */
        afterRender: function () {

            this.ready();
        },

        /**
        * fires libraries js
        */
        ready: function () {

            var _this = this;

            // trigger libraries
            if( _.has($.fn, 'foundation') ){
                this.$el.foundation('abide');
                $(document).foundation('tab', 'reflow');
            } 

            // reload plugins
            if( typeof(window.initComponent.spinnerTrigger) == 'function' && _.has($.fn, 'spinner') ){
                window.initComponent.spinnerTrigger();
            }       
        },

        /**
        *  Get comments from project
        */
        getComments: function () {
            var commentsView = new app.ProjectCommentListView({
                collection: this.commentsList,
                attributes: {
                    'project': this.model.get('codigo_proyecto')
                }
            });
        },

        /**
        * Event Create Project Comment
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
                attributes: {
                    'data-srcparams': this.model.get('srcparams')
                }
            });
            this.$modalBase.find('.content-modal').html( this.viewUserLikes.render().el );
            this.$modalBase.find('.content-modal').append( this.viewUserLikes.$wrapViewMore );

            this.$modalBase.foundation('reveal','open');
        },

        referenceViews: function(){

            var _this = this;

            if(window.Misc.checkSession(false)) {
                if( this.model.hasChanged('id') ){

                    // Instance edit profile view
                    this.editProject = new app.EditProject({
                        el: this.$el,
                        model: this.model,
                        parameters: {
                            // 
                        }
                    });
                }

                if( this.editProject )
                    this.editProject.render();

                //get comments of project
                this.getComments(); 

                //to render like link for post
                this.likeLinkView = new window.app.LikeView({
                    el: this.$likeLink,
                    collection: this.likeList,
                    attributes: {
                        'data-srcparams': this.model.get('srcparams')
                    }
                });
                this.likeLinkView.$countLikes = this.$countLikes;

                this.projectProductListView = new app.ProjectProductListView( {
                    el: this.$wrapperProduct,
                    collection: this.marketPlaceList,
                    parameters: {
                        dataFilter: {type: 'owner'}
                   } 
                } );

                this.projectProgramListView = new app.ProjectProgramListView( {
                    collection: this.callList,
                    parameters: {
                        dataFilter: {}
                   }

                } );

                // to check profile tabs
                if( this.parameters.tab.length ){
                    this.stuffTab( this.parameters.tab );
                }
            }
        },

        stuffTab: function ( tab ) {
            var _this = this,
                stuffTab = {
                    'productos' : function() {
                        _this.onGetProduct();
                    },
                    'convocatorias' : function() {
                        _this.onGetProgram();
                    },
                    'default': function () {
                        _this.onGetProduct();
                    }
                };

            if (stuffTab[tab]) {
                stuffTab[tab]();
                this.isDefault = false;

            } else {
                stuffTab['default']();
                this.isDefault = true;
            }
        },

        onGetProduct: function (e) {

            console.log( 'entro product' );

            // Render product list view
            this.projectProductListView.render();
            this.projectProductListView.trigger('getdata');

            // set route
            if(!this.isDefault){
                app.AppRouter.navigate( Route.route('proyecto.proyecto.tab', {proyecto: this.model.get('url_proyecto'), tab: 'productos'}), {trigger: false} );
            }

            this.parameters.tab = 'productos';
        },

        onGetProgram: function (e) {

            console.log( 'entro program' );

            // Render list program
            this.projectProgramListView.render();
            this.projectProgramListView.trigger('getdata');

            // set route
            if(!this.isDefault){
                app.AppRouter.navigate( Route.route('proyecto.proyecto.tab', {proyecto: this.model.get('url_proyecto'), tab: 'convocatorias'}), {trigger: false} );
            }
 
            this.parameters.tab = 'convocatorias';
            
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
        * 
        */
        onChangeBusiness: function (e) {
            e.preventDefault();

            var codigo_modelo_negocio = this.$selectBusiness.find('option:selected').val();

            this.businessResModel.fetch({data:{
                'codigo_proyecto': this.model.get('codigo_proyecto'),
                'codigo_modelo_negocio': codigo_modelo_negocio
            }});
        },

        /**
        * Trigger wysiwyg
        */
        wysiwygTrigger:  function () {
            this.$wysiwygComment.wysiwyg({
                    classes: 'some-more-classes',
                    toolbar: 'top-selection',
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
        },

        /**
        * show form edit project
        */
        onShowEditProject: function (e) {
            e.preventDefault();

            this.projectEditView.model.set(this.model.toJSON(), {silent:true});
            this.projectEditView.render();
        },

        /**
        * render info basic
        */
        renderInfoBasic: function (model, value, opts) {
            this.$('#project-name-container').html( this.templateTopDetail(this.model.toJSON()) );
            this.ready();
        },

        /**
        * render info Location
        */
        renderInfoLocation: function (model, value, opts) {
            this.$('#project-location-container').html( this.templateLocation(this.model.toJSON()) );
            this.ready();
        }
   });

})(jQuery, this, this.document);
