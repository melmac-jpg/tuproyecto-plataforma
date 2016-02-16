/**
* Class ProjectEditName extends of Backbone View
* @author TuProyecto || Desarrollador : @xindykatalina
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.ProjectEditName = Backbone.View.extend({

        tagName: 'div',
        id: 'container-form-name',
        className: 'edit-form',
        template: _.template( ($('#edit-project-name-form-tpl').html() || '') ),
        events: {
            'submit #form-edit-project-name': 'onEditForm'
        },

        /**
        * Constructor Method
        */
        initialize : function(opts) {

            // Init Attributes

            // Events Listener
            this.listenTo( this.model, 'request', this.loadSpinner);

        },

        /*
        * Render View Element
        */
        render: function() {
            var attributes = this.model.toJSON();
            this.$el.html( this.template(attributes) );
            // Initialize references
            this.$tags_proyecto = this.$('#tags_proyecto');

            return this;
        },

        onEditForm: function (e) {
            e.preventDefault();

            var data = window.Misc.formToJson( e.target );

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