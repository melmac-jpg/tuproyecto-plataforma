/**
* Class CourseAttachmentModel extend of Backbone Model
* @author TuProyecto || Desarrollador : @xindykatalina
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function (window, document, undefined) {

    app.CourseAttachmentModel = Backbone.Model.extend({

        urlRoot: function () {
            return window.Misc.urlFull( Route.route('aprende.curso.adjunto.index') );
        },
        idAttribute: 'url_adjunto',
        defaults: {
        	'codigo_adjunto': '',
        	'codigo_curso': '',
            'codigo_estado': 0,
            'direccion_adjunto': '',
            'nombre_adjunto': ''
        }
    });

})(this, this.document);