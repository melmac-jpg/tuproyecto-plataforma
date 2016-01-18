/**
* Class PurchaseDetailModel of Backbone Model
* @author TuProyecto || Desarrolladora : @xindykatalina
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function (window, document, undefined) {

    app.PurchaseDetailModel = Backbone.Model.extend({

        urlRoot: function () {
            return window.Misc.urlFull( Route.route('marketplace.compras.detalle.index') );
        },
        idAttribute: 'codigo_detalle_compra',
        defaults: {
            'codigo_compra': 0,
            'valor_total': 0,
            'codigo_producto': 0,
            'puntos_compra_producto': 0,
            'precio_compra_producto': 0,
            'codigo_compra': 0,
            'iva_detalle_compra': 0,
            'unidades_detalle_compra': 0,
            'nombre_producto': '',
            'resumen_producto': '',
            'nombre_clase_producto': '',
            'imagen_producto': '',
            'url_producto': ''
        },

        /**
        * Constructor Method
        * @param Object attrs, model attributes
        * @param Object opts, model Options
        */
        initialize: function(attrs, opts){
           //
        },

        /**
        * validate attributes model in the change
        * @param Object. modified attributes model
        */
        validate: function (attrs) {
            
        }
    });

})(this, this.document);
