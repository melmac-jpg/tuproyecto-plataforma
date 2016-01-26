/**
* Class MarketPlaceEditDescription extends of Backbone View
* @author TuProyecto || Desarrollador : @xindykatalina
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.MarketPlaceEditDescription = Backbone.View.extend({

        tagName: 'div',
        id: 'container-form-infobasic',
        className: 'edit-form',
        template: _.template( ($('#edit-product-description-form-tpl').html() || '') ),
        events: {
            'submit #form-edit-description-product': 'onEditForm'
        },
        parameters: {
        	'dropdown': false
        },

        /**
        * Constructor Method
        */
        initialize : function(opts) {

        	if( opts !== undefined && _.isObject(opts.parameters) )
        		this.parameters = $.extend({}, this.parameters, opts.parameters);

            // Init Attributes

            this.$spinnerPosts = $('<div>').attr('id','spinner-load-posts');

            // Events Listener
            this.listenTo( this.model, 'request', this.loadSpinner);
            this.listenTo( this.model, 'sync', this.responseServer );
        },

        /*
        * Render View Element
        */
        render: function() {
            var attributes = this.model.toJSON();

            this.$el.html( this.template(attributes) );

            this.$wysiwygDiscussion = this.$('.wysiwyg-single');

            this.wysiwygTrigger();

            return this;
        },

        onEditForm: function (e) {
            e.preventDefault();

            var data = window.Misc.formToJson( e.target );

            this.model.save(data, {patch:true, wait:true});
        },

        /**
        * Load spinner on the request
        */
        loadSpinner: function ( target, xhr, opts ) {
            window.Misc.setSpinner( this.$el );
        },

        /**
        * response of the server
        */
        responseServer: function ( model, resp, opts ) { 

            window.Misc.removeSpinner({
                'wrap': this.$el,
                'direct': false,
                'callback': (function ($elSpinner) {
                    return function () {
                        $( '#form-edit-description-product [name="descripcion_producto"]' ).val('')
                            .end().find( '.wysiwyg-editor' ).html('');
                        $elSpinner.remove();
                    };
                })(this.$spinnerPosts)
            });

            if( this.parameters['dropdown'] !== false )           
            	$(document).foundation( 'dropdown', 'close', $(this.parameters['dropdown']) );
        },

        /**
        * Trigger wysiwyg
        */
        wysiwygTrigger:  function () {

            this.$wysiwygDiscussion.wysiwyg({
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