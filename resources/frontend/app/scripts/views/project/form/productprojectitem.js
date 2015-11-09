/**
* Class ProductProjectItemView extends of Backbone View
* @author TuProyecto || Desarrollador : @krobing
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.ProductProjectItemView = Backbone.View.extend({

        tagName: 'li',
        template: _.template( ($('#product-project-item-list-tpl').html() || '') ),
        events: {
            'click .on-remove-product': 'onClose',
            'click .on-edit-product': 'onEdit'
        },
        parameters: {
            'modal-form': null,
        },

        /**
        * Constructor Method
        */
        initialize: function(opts){
            //Init Attributes

            _.extend(this.parameters, opts.parameters);
            
            this.$wrapperProducts = $('#products-project-list');
            this.configAlert = {
                'wrapper': this.parameters['modal-form']+' .content-modal',
                'closeTime': 7000,
                'speedOpen': 500,
                'speedClose': 500
            };

            // Events Listener
            this.listenTo( this.model, "change", this.render );
            this.listenTo( this.model, 'destroy', this.remove );
            this.listenTo( this.model, 'sync', this.responseServer );
        },

        /*
        * Render View Element
        */
        render: function(){
            
            var attributes = this.model.toJSON();
            this.$el.html( this.template(attributes) );
            
            return this;
        },

        /*
        * Remove View Element
        */
        remove: function(){

            var _this = this;

            this.$el.fadeOut('normal', function (){
                _this.$el.remove();
            });
        },

        /**
        * response of the server
        */
        responseServer: function (target, resp, opts) {

            // response success or error
            var text = !resp.success ? resp.errors: '',
                type = resp.success ? 'success' : 'alert';

            if( _.isObject(resp.errors) ){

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

            // complete proccess
            window.Misc.removeSpinner({
                'wrap': this.$wrapperProducts,
                'direct': false,
                'callback': (function (conf, re, $wrap) {
                    return function () {
                        
                        if( re.success !== undefined ){
                            if( !re.success )
                                window.Misc.showAlertBox( conf );
                        }
                    }
                })(this.configAlert, resp)
            });
        },

        /**
        *
        */
        onEdit: function  (e) {
            e.preventDefault();
            
            this.model.collection.trigger('editOne', this.model);
        },

        /**
        * destroy produtc
        */
        onClose: function (e) {
            e.preventDefault();

            this.model.destroy({data: { 
                'codigo_producto': this.model.get('codigo_producto'), 
                '_token': $('meta[name="csrf-token"]').attr('content') }, 
                processData: true, 
                wait: true 
            });
        }
    });

})(jQuery, this, this.document);