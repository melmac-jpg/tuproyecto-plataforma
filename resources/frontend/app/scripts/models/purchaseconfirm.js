/**
* Class PurchaseConfirm extend of Backbone Model
* @author TuProyecto || Desarrollador : @dropecamargo
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function (window, document, undefined) {

    app.PurchaseConfirmModel = Backbone.Model.extend({

        urlRoot: function () {
            return window.Misc.urlFull( Route.route('marketplace.compras.confirmar.index') );
        },
        idAttribute: 'codigo_compra',
        defaults: {
        	'codigo_tipo_pago' : 0,
        	'codigo_tipo_envio' : 0
        }
    });

})(this, this.document);
