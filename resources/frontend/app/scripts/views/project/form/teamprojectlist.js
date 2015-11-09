/**
* Class TeamProjectListView extend of Backbone View
* @author TuProyecto || Desarrolladora : @xindykatalina
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.TeamProjectListView = Backbone.View.extend({

        el: '#users-team-project',
        events: {
        },
        parameters: {
            'modal-form': null,
            'carousel-form':null,
        },

        /**
        * Constructor Method
        */  
        initialize: function(opts){
            //Initialize Attributes

            _.extend(this.parameters, opts.parameters);
            
            this.$carouselForm = this.parameters['carousel-form'];
            this.$modalInvite = $('#modal-inside-form-base');
            this.$formCreate = null;
            this.configAlert = {
                'wrapper': this.parameters['modal-form']+' .content-modal',
                'closeTime': 15000,
                'speedOpen': 500,
                'speedClose': 500
            };

            // Events Listener
            this.listenTo( this.collection, 'add', this.addOne );
            this.listenTo( this.collection, 'reset', this.addAll );
            this.listenTo( this.collection, 'request', this.loadSpinner );
            this.listenTo( this.collection, 'sync', this.responseServer );
            this.on( 'onCreate', this.onCreate );
        },

        /*
        * Render View Element
        */
        render: function () {

            var attributes = {}, 
                _this = this;

            return this;
        },

        /**
        * Render view article by model
        * @param Object projectTeamModel Model instance
        */
        addOne: function (projectTeamModel) {

            if( !projectTeamModel.isNew() ){
              	var view = new app.TeamProjectItemView( {model: projectTeamModel} );
                this.$el.append( view.render().el );
            }

            // refresh form slick
            this.$carouselForm.slick('setPosition');
        },

        /**
        * Render all view theme of the collection
        */
        addAll: function () { 
            this.$el.html('');
            this.collection.forEach( this.addOne, this );
        },

        /**
        * Load spinner on the request
        */
        loadSpinner: function ( target, xhr, opts ) {
            window.Misc.setSpinner(this.$el);
        },

        /**
        * response of the server
        */
        responseServer: function ( target, resp, opts ) {
            window.Misc.removeSpinner({
                'wrap': this.$el,
                'direct': false
            });

            if(resp.requestPost) {
                // response success or error
                var type = resp.success ? 'success' : 'alert',
                    text = resp.success ? 
                        (resp.message !== undefined ? resp.message : '...')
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
                if( resp.success !== undefined ){
                    if( resp.success ){
                        
                        this.$formCreate[0].reset();
                        this.$modalInvite.dialog('close');
                    }
                }

                this.$formCreate.find(':submit').removeClass('disabled');
                window.Misc.showAlertBox( this.configAlert );
            }  
        },

        /**
        * create new user to the project team
        * @param Object form
        */
        onCreate: function (form, opts) {
            opts || ( opts = {} );
            
            this.$formCreate = $(form);
            
            var data = window.Misc.formToJson(form);
            _.extend(data, opts);

            this.collection.create(data, {patch:true});
            this.$formCreate.find(':submit').addClass('disabled');
        }
    });

})(jQuery, this, this.document);
