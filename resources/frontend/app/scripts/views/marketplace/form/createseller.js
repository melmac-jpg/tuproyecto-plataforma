/**
* Class MarketPlaceCreateSellerView extends of Backbone View
* @author TuProyecto || Desarrollador : @xindykatalina
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.MarketPlaceCreateSellerView = Backbone.View.extend({

        el: '#content-create-seller',
        template: _.template( ($('#marketplace-create-seller-tpl').html() || '') ),
        events:{
            'click .add-seller': 'onStoreQuery'
        },

        /**
        * Constructor Method
        */
        initialize : function(){

            //Init Attributes
            this.configAlert = {
                'wrapper': this.$el,
                'closeTime': 6000,
                'speedOpen': 500,
                'speedClose': 500
            };
        },

        /*
        * Render View Element
        */
        render: function(){

            var attributes = {};

            this.$el.html( this.template(attributes) );

            // Initialize attributes
            this.$formCreate = this.$('#form-create-seller');

            return this;
        },

        /**
        * Load spinner on the request
        */
        loadSpinner: function (model, xhr, opts) {

            window.Misc.setSpinner( this.$el );
        },

        /*
        * Post seller with Jquery
        */
        onStoreQuery: function(){
            
            var _this = this; 
            $.ajax({
                type: "POST",
                url: window.Misc.urlFull( Route.route('marketplace.vendedor.store') ),
                data: $('#form-create-seller').serialize(),
                dataType: "html",
                success: function (resp ) {

                    var data = JSON.parse(resp);
                    // response success or error
                    var text = data.success ? 'Ahora eres un vendedor de la plataforma' : data.errors,
                    type = data.success ? 'success' : 'alert';

                    if( _.isObject( data.errors ) ){

                        var listError = '<ul>';

                        $.each(data.errors, function(field, item) {
                             listError += '<li>'+ item[0] +'</li>';
                        });
                        listError += '</ul>';

                        text = listError;
                    }

                    var config = {
                        'text': text,
                        'type': type 
                    };
                    _.extend( _this.configAlert, config );

                    // complete proccess
                    window.Misc.removeSpinner({
                        'wrap': _this.$el,
                        'direct': false,
                        'callback': (function (conf, resp, $formReset) {
                            return function () {
                                window.Misc.showAlertBox( conf );
                                if( resp.success ){
                                    url = document.url + Route.route("marketplace.create");
                                    return window.Misc.redirect(url);
                                }
                            }
                        })(_this.configAlert, data, _this.$formCreate)
                    });
                }
            });  
        }
   });

})(jQuery, this, this.document);
