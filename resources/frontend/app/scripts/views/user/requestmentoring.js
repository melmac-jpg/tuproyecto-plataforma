/**
* Class RequestMentoringView extend of Backbone View
* @author TuProyecto || Desarrollador : @krobing
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.RequestMentoringView = Backbone.View.extend({
        
        template: _.template( ($('#request-mentoring-tpl').html() || '') ),
        events: {
            'submit #form-request-mentoring': 'onStore'
        },
        parameters: {
            listComments: {}
        },

        /**
        * Constructor Method
        */
        initialize: function(opts){

            _.extend(this.parameters, opts.parameters);
            //Init Attributes
            this.$modalBase = $('#modal-base-tp');

            this.configAlert = {
                'wrapper': '#modal-base-tp',
                'closeTime': 7000,
                'speedOpen': 500,
                'speedClose': 500
            };

            this.adviceModel = new app.AdviceModel();

            // Events Listener
            this.listenTo( this.model, "request", this.loadSpinner );
            this.listenTo( this.model, "sync", this.responseServer );
            this.listenTo( this.adviceModel, "sync", this.responseServer );
        },

        /*
        * Render View Element
        */
        render: function(){

            var attributes = this.model.toJSON();

            this.$el.html( this.template(attributes) );
            this.$tags_asesoria = this.$('#tags_asesoria');

            //Init Attributes
            this.$formCreate = this.$('#form-request-mentoring');

            if( _.has($.fn, 'foundation') )
                this.$el.foundation('abide');

            
            return this;
        },

        /**
        * fires libraries js
        */
        ready: function () {
            // trigger libraries
            if( _.has($.fn, 'foundation') ){
                this.$el.foundation('abide');
            }

            // reload plugins
            if( _.has($.fn, 'chosen') && typeof window.initComponent.chosenTrigger == 'function' )
                window.initComponent.chosenTrigger();

            if( _.has($.fn, 'select2') && typeof window.initComponent.select2Trigger == 'function' )
                window.initComponent.select2Trigger();
            
            if( typeof window.initComponent.initConfigForm == 'function' )
                window.initComponent.initConfigForm(); 

        },

        /**
        * Event for create request mentory
        */
        onStore: function (e) {
            e.preventDefault();

            var data = window.Misc.formToJson( e.target );

            this.adviceModel.save( data, {patch: true} );

            this.$formCreate.find(':submit').addClass('disabled');
        },

        /**
        * Load spinner on the request
        */
        loadSpinner: function ( target, xhr, opts ) {
            // window.Misc.setSpinner( this.$el );
        },

        /**
        * response of the server
        */
        responseServer: function (model, resp, opts) {

            // response success or error
            var type = resp.success ? 'success' : 'alert',
                text = resp.success ? 
                    (resp.message !== undefined ? resp.message : '')
                    : resp.errors;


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
                'wrap': this.$el,
                'direct': false,
                'callback': (function (conf, re, $formReset) {
                    return function () {
                        $formReset.find(':submit').removeClass('disabled');

                        if( re.success && re.success !== undefined ){

                            $formReset[0].reset();
                            $formReset.find('.chosen-select')
                                      .trigger("chosen:updated");

                        }else if( !re.success && re.success !== undefined ){

                            window.Misc.showAlertBox( conf );
                        }
                    };
                })(this.configAlert, resp, this.$formCreate)
            });

            if( resp.success ){
                this.$modalBase.foundation('reveal', 'close');

                if( this.parameters['listComments'].length ) {
                    this.parameters['listComments'].each(function(commentMentoringModel) {

                        if(commentMentoringModel.get('user_comment') == this.model.get('codigo_usuario')  ){
                            commentMentoringModel.set('estado_solicitud', this.model.get('codigo_estado'));    
                        }

                    }, this);
                }
            }
        },

        /**
        * Init Tags Input
        */
        renderTagsPost: function () { 

            this.$tags_asesoria.tagsInput({
                'autocomplete_url': document.url + Route.route('tag.index'),
                'autocomplete': { selectFirst:true, width:'300px', autoFill:true },
                'height': 'auto',
                'width': '100%',
                'interactive': true,
                'defaultText': 'Agrega una etiqueta',
                'removeWithBackspace' : true,
                'minChars' : 1,
                'placeholderColor' : '#666666'
            });
        }
    });

})(jQuery, this, this.document);