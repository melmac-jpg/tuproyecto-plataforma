/**
* Class GroupModel of Backbone Model
* @author TuProyecto || Desarrollador : @xindykatalina
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function (window, document, undefined) {

     app.GroupModel = Backbone.Model.extend({

        urlRoot: function () {
            return window.Misc.urlFull( Route.route('grupo.index') );
        },
        idAttribute: 'codigo_proyecto',
        defaults: {
            'id_proyecto': 0,
            'url_proyecto': '',
            'url_edit_proyecto': '',
            'nombre_proyecto': '',
            'resumen_proyecto': '',
            'descripcion_proyecto': null,
            'codigo_tipo_asesoria': 0,
            'codigo_etapa_proyecto': 0,
            'codigo_categoria_proyecto': 0,
            'codigo_clase_emprendimiento': 0,
            'codigo_ciudad': '',
            'nombre_ciudad': '',
            'nombre_pais': '',
            'proyecto_grupo': 0,
            'codigo_privacidad_contenido': 0,
            'nickname_usuario': '',
            'imagen_usuario': '',
            'nombre_usuario': '',
            'nombre_institucion': '',
            'slug_institucion': '',
            'background_body': null,
            'tags': null,
            'imagen_proyecto': null,
            'video_proyecto': null,
            'facebook_proyecto': null,
            'twitter_proyecto': null,
            'linkedin_proyecto': null,
            'pagina_web_proyecto': null,
            'contador_comentario': 0,
            'contador_like': 0,
            'srcparams': '',
            'updated_at': '', 
            'nombre_clase_emprendimiento': '', 
            'identificacion_proyecto': '', 
            'codigo_categoria_clase_espacio': 0, 
            'owner': false,
            'codigo_usuario': 0,
            'nombre_privacidad_contenido': '',
            'icono_privacidad_contenido':'',
            'nombre_categoria_proyecto': '',
            'orientacion_clase_espacio':0,
            'statejoin': '',
            'nombre_categoria_clase_espacio': ''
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
