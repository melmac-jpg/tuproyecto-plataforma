/**
* Class ProjectModel of Backbone Model
* @author TuProyecto || Desarrollador : @dropecamargo
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function (window, document, undefined) {

     app.ProjectModel = Backbone.Model.extend({

        urlRoot: function () {
            return window.Misc.urlFull( Route.route('proyecto.index') );
        },
        idAttribute: 'codigo_entidad',
        defaults: {
            'id_entidad': 0,
            'url_nickname': '',
            'nickname_usuario': '',
            'nombre_usuario': '',
            'biografia_usuario': '',
            'descripcion_entidad': null,
            'codigo_etapa_proyecto': 0,
            'codigo_categoria_proyecto': 0,
            'cor_codigo_categoria_proyecto': null,
            'codigo_clase_emprendimiento': 0,
            'codigo_ciudad': '',
            'nombre_ciudad': '',
            'nombre_pais': '',
            'codigo_privacidad_contenido': 0,
            'imagen_usuario': '',
            'tags': null,
            'video_entidad': null,
            'facebook_usuario': null,
            'twitter_usuario': null,
            'linkedin_usuario': null,
            'pagina_web_usuario': null,
            'contador_comentario': 0,
            'contador_like': 0,
            'srcparams': '',
            'updated_at': '',
            'nombre_clase_emprendimiento': '',
            'identificacion_usuario': '',
            'codigo_categoria_clase_espacio': 0,
            'owner': false,
            'creator': false,
            'codigo_usuario': 0,
            'nombre_privacidad_contenido': '',
            'icono_privacidad_contenido':'',
            'nombre_categoria_proyecto': '',
            'institution': 0,
			'nickname_founder': '',
			'imagen_founder': '',
			'nombre_founder': '',
			'ciudad_founder': '',
			'pais_founder': ''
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
            // var err = new Error();
            // err.message = "Complete los campos obligatorios";

            // if( !attrs.resumen_proyecto.length || attrs.codigo_categoria_proyecto < 1 ){
            //     return err;
            // }
        },

        /**
        * reset attributes in default
        */
        resetAttrs: function (opts) {
            opts || (opts = {});

            var setAttrs = {};
            setAttrs[this.idAttribute] = null;

            this.clear({silent:true});
            _.extend(setAttrs, this.defaults);
            this.set( setAttrs, opts );
        }
    });

})(this, this.document);
