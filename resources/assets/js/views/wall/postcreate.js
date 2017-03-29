/**
* Class PostCreateView extend of Backbone View
* @author TuProyecto || Desarrollador : @krobing
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.PostCreateView = Backbone.View.extend({

        el: '#wall-wrapper',
        events: {
            'submit #form-post-wall': 'onStore'
        },
        attributes: {
            'formCreate': '#form-post-wall',
            'srcparams-user': ''
        },

        /**
        * Constructor Method
        */
        initialize : function(){
            _.bindAll( this, 'onParseContent' );

            //Init Attributes
            this.$formPostWall = this.$( this.attributes.formCreate );
            this.$wysiwyg = this.$('.wysiwyg-postwall');
            this.wysiwygTrigger();

            //Events Listener
        },

        /*
        * Render View Element
        */
        render: function(){

            return this;
        },

        /**
        * get data in url
        * @param Object $editor wysiwyg
        */
        getDataUrl: function ($editor) {

            var parseUrl = window.Misc.pullUrl( $editor.html() );
            parseUrl = window.Misc.stripTags( window.Misc.trim(parseUrl, '\\&nbsp;|\\&nbsp;(.)*|<br>(.)*|<br><\\/br>(.)*||\\&quot;||\\"' ) );

            // console.log( parseUrl );

            if( ! /^http(s)?/.test(parseUrl) && parseUrl !== null )
                parseUrl = 'http://'+ parseUrl;

            var previewPostView = window.app.AppRouter.previewPost;

            if( parseUrl !== null )
                previewPostView.trigger('preview', parseUrl);
        },

        /**
        * Event to parse content wysiwyg
        */
        onParseContent: function (e) {

            var wysiwygeditor = $(e.target).data('wysiwyg').wysiwygeditor;
            var currentEditor = wysiwygeditor.getElement();
            var $currentEditor = $( currentEditor );

            // wysiwygeditor.setHTML( window.Misc.stripTags(wysiwygeditor.getHTML(), 'a') );

            this.getDataUrl( $currentEditor );
        },

        /**
        * Event Create a Post on wall
        */
        onStore: function (e) {
            e.preventDefault();

            var urlMetaDataModel = window.app.AppRouter.urlMetaDataModel;
            var data = window.Misc.formToJson( e.target );

            data['srcparams-user'] = this.attributes['srcparams-user'];
            data.texto_muro = window.Misc.stripTags( data.texto_muro, 'a' );
            data.texto_muro = data.texto_muro.replace(/(\&nbsp;|<[a-z\?\!\/]([a-z0-9\_\:\.])*(\s[^>]*)?(>|$))/gi, ' $&');
            data.texto_muro = window.Misc.urlWrapLink( data.texto_muro );

            data.metadatos_muro = urlMetaDataModel.toStrJSON();
            this.collection.trigger('store', data);
        },

        /**
        * Trigger wysiwyg
        */
        wysiwygTrigger: function () {

            var _this = this;
            this.$wysiwyg.each(function(index, element) {

                $(element).wysiwyg({
                    classes: 'wrap-wysiwyg-postwall',
                    toolbar: 'bottom',
                    dropfileclick: 'Drop image or click',
                    // placeholderUrl: 'www.example.com',
                    maxImageSize: [600,200],
                    // Submit-Button
                    submit: {
                        title: 'Confirmar',
                        image: '\uf00c' // <img src="path/to/image.png" width="16" height="16" alt="" />
                    },
                    buttons: {
                        // otroBoton: {
                        //     title: 'Nombrar a alguien',
                        //     image: '\uf007',
                        //     click: function( $button ) {
                        //         alert('Do something');
                        //     },
                        //     showselection: false  // wanted on selection
                        // },
                        // insertimage: {
                        //     title: 'Insertar imagen', //Insert image
                        //     image: '\uf03e',
                        //     //showstatic: true,    // wanted on the toolbar
                        //     showselection: false    // wanted on selection
                        // }
                    },
                    onKeyEnter: function() {
                        var currentEditor = $(element).data('wysiwyg').wysiwygeditor.getElement();
                        var $currentEditor = $( currentEditor );

                        _this.getDataUrl( $currentEditor );
                    }

                }).change( _this.onParseContent );
            });
        }
    });

})(jQuery, this, this.document);
