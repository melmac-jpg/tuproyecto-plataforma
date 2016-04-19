/**
* Class UserEditBasicData extends of Backbone View
* @author TuProyecto || Desarrollador : @dropecamargo
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.UserEditBasicData = Backbone.View.extend({

        tagName: 'div',
        className: 'edit-form',
        id: 'container-form-basicdata',
        template: _.template( ($('#edit-user-basic-data-form-tpl').html() || '') ),
        events: {
            'submit #form-edit-user-basic-data': 'onEditForm'
        },

        /**
        * Constructor Method
        */
        initialize : function(opts) {

            // Init Attributes

            // Events Listener
            this.listenTo( this.model, 'request', this.loadSpinner );
        },

        /*
        * Render View Element
        */
        render: function() {
            var attributes = this.model.toJSON();

            this.$el.html( this.template(attributes) );

            return this;
        },

        onEditForm: function (e) {
            e.preventDefault();

            var data = window.Misc.formToJson( e.target );
            data.fecha_nacimiento_usuario = [data.year, data.month, data.day].join('-');
            this.model.save(data, {patch:true, wait:true});
        },

        /**
        * Load spinner on the request
        */
        loadSpinner: function ( target, xhr, opts ) {
            window.Misc.setSpinner( this.$el );
        }
    });

})(jQuery, this, this.document);
