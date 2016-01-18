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
            'nombre_usuario_vendedor': '',
            'primer_apellido_vendedor': '',
            'segundo_apellido_vendedor': '',
            'imagen_usuario_vendedor': '',
            'nickname_usuario_vendedor': '',
            'profesion_usuario_vendedor': '',
            'nombre_ciudad_vendedor': '',
            'nombre_pais_vendedor': '',
            'rol_vendedor': '',
            'codigo_estado': 0
        }
    });

})(this, this.document);
