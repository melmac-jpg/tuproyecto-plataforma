/**
* Class MentoringCommentView extend of Backbone View
* @author TuProyecto || Desarrollador : @krobing
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.MentoringCommentView = Backbone.View.extend({

        tagName: 'article',
        className: 'comment-post-box no-shadow',
        template: _.template( ($('#mentoring-comment-tpl').html() || '') ),
        events: {
            'click #request-mentoring': 'onRequestMentoring'
        },
        parameters: {
            'codigo_proyecto': null,
            'codigo_usuario': null,
            'nombre_proyecto': null,
            'owner': false   
        },

        /**
        * Constructor Method
        */
        initialize : function(opts){

            _.extend(this.parameters, opts.parameters);

            //Init Attributes
            this.$modalBase = $('#modal-base-tp');
            this.$modalBase.find('.content-modal').addClass('reset-content');
            this.mentorEntrepreneurModel = new app.MentorEntrepreneurModel();
            this.$commentForm = $('#comment-mentoring-form');
            this.configAlert = {
                'wrapper': '#main-wrap',
                'closeTime': 6000,
                'speedOpen': 500,
                'speedClose': 500
            };

            // Events Listener
            this.listenTo( this.model, "change", this.render );
            this.listenTo( this.model, 'destroy', this.remove );
            this.listenTo( this.model, 'request', this.loadSpinner );
            this.listenTo( this.model, 'sync', this.responseServer );
        },

        /*
        * Render View Element
        */
        render: function(){

            var attributes = this.model.toJSON();
            attributes.codigo_usuario = this.parameters['codigo_usuario'];
            attributes.owner = this.parameters['owner'];

            this.$el.html( this.template(attributes) )
                    .fadeIn('slow');
                    
            return this;
        },

        /*
        * Remove View Element
        */
        remove: function(){
            this.$el.fadeOut('slow', function (){
                this.$el.remove();
            });
        },

        /**
        * Load spinner on the request
        */
        loadSpinner: function () {
            
            window.Misc.setSpinner( this.$commentForm );
            window.Misc.setSpinner( this.$el );
        },

        /**
        * response of the server
        */
        responseServer: function ( model, resp, opts ) {

            // response success or error
            var text = resp.success ? '' : resp.errors,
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
            window.Misc.removeSpinner({
                'wrap': '#mentoring-content',
                'direct': false,
                'callback': (function (conf, re) {
                    return function () {

                        if( re.success ){
                            $( '#form-comment-mentoring [name="retroalimentacion"]' ).val('')
                                .end().find( '.wysiwyg-editor' ).html('');
                            return;
                        }
                        window.Misc.showAlertBox( conf );
                    }
                })(this.configAlert, resp)
            });
        },

         /**
        * Event request mentoring
        */
        onRequestMentoring: function (e) {

            if( e !== undefined)
                e.preventDefault();

            var type = 'mentoring',
                requestMentoring = new app.RequestMentoringView({
                    model:this.mentorEntrepreneurModel, 
                    parameters: {
                        listComments : this.model.collection
                    }
                });

            requestMentoring.codigo_usuario = this.model.get('codigo_usuario');
            requestMentoring.type = type;
            requestMentoring.codigo_proyecto =this.parameters['codigo_proyecto'];
            requestMentoring.nombre_proyecto =this.parameters['nombre_proyecto'];

            this.$modalBase.find('.content-modal').html( requestMentoring.render().el );
            requestMentoring.ready();

            this.$modalBase.foundation('reveal', 'open');
        }
   });

})(jQuery, this, this.document);
