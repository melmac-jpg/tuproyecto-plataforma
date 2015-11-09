/**
* Class ForumCreate of Backbone View
* @author TuProyecto || Desarrollador : @krobing
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.ForumCreateView = Backbone.View.extend({

        el: '#foro-wrapper',
        events:{
            'submit #form-create-forum': 'onStore',
            'click .create-theme': 'onShowCreate',
            'click .show-forum-rules': 'onShowRules',
            'click .on-content': 'handleClick'
        },

        /**
        * Constructor Method
        */
        initialize : function(){
            //Init Attributes
            this.$tags_foro = this.$('#tags_foro');
            this.$create_post = this.$('.create-post-forum');
            this.$content_rules = this.$('.forum-content-rules');
            this.model = new app.ForumModel();
            this.renderTagsPost();

            this.configAlert = {
                'wrapper': '#main-wrap',
                'closeTime': 6000,
                'speedOpen': 500,
                'speedClose': 500
            };

            //Events Listener
            this.listenTo( this.model, 'change', this.fetchOne );
            this.listenTo( this.model, 'sync', this.responseServer );
            this.listenTo( this.model, 'request', this.loadSpinner );
        },

        /*
        * Render View Element
        */
        render: function(){
            // var attributes = this.model.toJSON();
            // this.$el.html( this.template(attributes) );

            return this;
        },

        /**
        * fetch category of the foro theme and reload on collection view
        * @param Object forumModel model instance
        * @param Object options object hash 
        */
        fetchOne: function (forumModel, options) {
            
            if (this.model.changed.codigo_foro === undefined)
                return;
            
            var modelCategory = this.collection.get( this.model.get('codigo_categoria_foro') );

            if( !_.isUndefined(modelCategory) ) modelCategory.fetch();
        },

        /**
        * Event Create Forum Post
        */
        onStore: function (e) {
            e.preventDefault();

            var data = window.Misc.formToJson( e.target );

            this.model.save( data, {patch: true} );
        },

        /**
        * Event Show Create Form
        */
        onShowCreate: function (e) {
            e.preventDefault();

            this.$content_rules.slideUp('slow');
            this.$create_post.slideToggle('slow');
        },

        /**
        * Event Show Forum Rules
        */
        onShowRules: function (e) {
            e.preventDefault();

            this.$create_post.slideUp('slow');
            this.$content_rules.slideToggle('slow');
        },

        /**
        * Load spinner on the request
        */
        loadSpinner: function (model, xhr, opts) {
            
            window.Misc.setSpinner( this.$create_post );
        },

        /**
        * response of the server
        */
        responseServer: function ( model, resp, opts ) {

            // response success or error
            var text = resp.success ? 'La pregunta se creo en el foro.' : resp.errors,
                type = resp.success ? 'success' : 'alert';


            if( _.isObject( resp.errors ) ){

                var listError = '<ul>';

                $.each(resp.errors, function(field, item) {
                     listError += '<li>'+ item[0] +'</li>';
                });
                listError += '</ul>';

                text = listError;
            }
             
            var config = {
                'text': text,
                'type': type
            };
            _.extend( this.configAlert, config );

            //complete proccess
            window.Misc.removeSpinner((function (conf, re, wrap) {
                return {
                    'callback': function (){
                                window.Misc.showAlertBox( conf );
                                if( re.success ){
                                    var $formReset = $( '#form-create-forum' );

                                    $formReset[0].reset()
                                    $formReset.find('.chosen-select')
                                              .trigger("chosen:updated");

                                    $('.create-post-forum').slideUp('slow');
                                }
                            },
                    'wrap': wrap
                }
            })(this.configAlert, resp, this.$create_post));

            //if success response is true, the model is clean
            if( resp.success ) this.model.clear( {silent: true} );
        },

        /**
        * Init Tags Input
        */
        renderTagsPost: function () {

            this.$tags_foro.tagsInput({

                'autocomplete_url': document.url + Route.route('tag.index'),
                'autocomplete': { selectFirst:true, width:'300px', autoFill:true },
                'height': 'auto',
                'width': '100%',
                'interactive': true,
                'defaultText': 'Agrege una etiqueta',
                // 'onAddTag':callback_function,
                // 'onRemoveTag':callback_function,
                // 'onChange' : callback_function,
                'removeWithBackspace' : true,
                'minChars' : 1,
                // 'maxChars' : 0, //if not provided there is no limit,
                'placeholderColor' : '#666666'
            });
        },

        /**
        * prevents event click on element's links
        */
        handleClick: function (e) {
            e.preventDefault();

            this.$create_post.slideUp('slow');
            this.$content_rules.slideUp('slow');
        }
   });

})(jQuery, this, this.document);
