/**
* Class ProductProjectListView extends of Backbone View
* @author TuProyecto || Desarrollador : @krobing
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.ProductProjectListView = Backbone.View.extend({

        el: '#products-project-list',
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
            this.$modalProduct = $('#modal-inside-form-base');
            this.$formCreate = null;
            this.added = null;
            this.modelEdit = {};
            this.configAlert = {
                'wrapper': this.parameters['modal-form']+' .content-modal',
                'closeTime': 10000,
                'speedOpen': 500,
                'speedClose': 500
            };

            // Events Listener
            this.listenTo( this.collection, 'add', this.addOne );
            this.listenTo( this.collection, 'reset', this.addAll );
            this.listenTo( this.collection, 'request', this.loadSpinner );
            this.listenTo( this.collection, 'sync', this.responseServer );
            this.listenTo( this.collection, 'editOne', this.onEditOne );
            this.on( 'onCreate', this.onCreate );
        },

        /*
        * Render View Element
        */
        render: function () {

            return this;
        },

        /**
        * Render view article by model
        * @param Object projectTeamModel Model instance
        */
        addOne: function (projectProductModel) {

            var view = new app.ProductProjectItemView( {model: projectProductModel} );

            if( projectProductModel.isNew() ){
                this.$el.prepend( view.render().el );
                this.added = view.render().el;
            }else{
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

            if( this.added !== null ){
                window.Misc.setSpinner( $(this.added) );
                this.added = null;
            }else{
                window.Misc.setSpinner(this.$el);
            }
        },

        /**
        * response of the server
        */
        responseServer: function ( target, resp, opts ) {
            window.Misc.removeSpinner({
                'wrap': this.$el,
                'direct': false
            });

            if( target instanceof Backbone.Model ) {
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
                        this.$formCreate.find('.chosen-select')
                                      .trigger("chosen:updated");

                        this.$modalProduct.dialog('close');
                    }else{
                        window.Misc.showAlertBox( this.configAlert );
                    }
                }

                if( this.$formCreate !== null )
                    this.$formCreate.find(':submit').removeClass('disabled');
            }  
        },

        /**
        * create new product to the project
        * @param Object form
        * @param Object opts
        */
        onCreate: function (form, opts) {
            opts || ( opts = {} );
            
            this.$formCreate = $(form);
            
            var data = window.Misc.formToJson(form);
            _.extend(data, opts);

            if( this.modelEdit instanceof Backbone.Model ){
                data.codigo_producto = this.modelEdit.get('codigo_producto');
                this.modelEdit.save(data, {patch:true});
                this.modelEdit = {};
            }else{
                this.collection.create(data, {patch:true});
            }
        },

        /**
        * trigger event that open modal
        * @param Object model
        */
        onEditOne: function (model) {
            var opts = {
                editable: true,
                title: 'Editar producto'
            };
            _.extend(opts, model.attributes);
            this.modelEdit = model;
            
            this.productProjectView.trigger('openform', opts)
        }
    });

})(jQuery, this, this.document);
