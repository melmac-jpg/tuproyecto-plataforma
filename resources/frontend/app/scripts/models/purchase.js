/**
* Class PurchaseModel extend of Backbone Model
* @author TuProyecto || Desarrollador : @dropecamargo
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function (window, document, undefined) {

    app.PurchaseModel = Backbone.Model.extend({

        urlRoot: function () {
            return window.Misc.urlFull( Route.route('marketplace.compras.index') );
        },
        idAttribute: 'codigo_compra',
        defaults: {
        	'valor_total_compra' : 0,
            'valor_total_iva' : 0,
            'valor_total_puntos': 0,
            'fecha_compra' : '',
        	'hora_compra' : '',
            'nickname_usuario': '',
            'nombre_usuario': '',
            'primer_apellido': '',
            'segundo_apellido': '',
            'imagen_usuario': '',
            'telefono_usuario': 0,
            'movil_usuario': 0,
            'correo_electronico': '',
            'nombre_ciudad': '',
            'nombre_pais': '',
            'id': 0,
            'state_purchase': '',
            'nombre_tipo_pago': '',
            'nombre_tipo_envio': '',
            'unidad_producto': 0,
            'url_proyecto': '',
            'nombre_proyecto': '',
            'imagen_proyecto': '',
            'imagen_producto': '',
            'url_producto': 0,
            'nombre_producto': '',
            'resumen_producto': '',
            'evaluation_purchase': false
        }
    });

})(this, this.document);
