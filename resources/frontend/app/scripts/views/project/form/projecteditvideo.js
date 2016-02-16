/**
* Class ProjectEditVideo extends of Backbone View
* @author TuProyecto || Desarrollador : @xindykatalina
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.ProjectEditVideo = Backbone.View.extend({

        tagName: 'div',
        className: 'edit-form',
        id: 'container-form-videodata',
        template: _.template( ($('#edit-project-video-form-tpl').html() || '') ),
        events: {
            'submit #form-video-project': 'onEditForm',
            'keyup #video-project-txt': 'onPreviewVideo'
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

            this.$videoPreview = this.$('#video-project-preview');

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
        },

        /**
        * Event preview video
        */
        onPreviewVideo: function (e) {

            var $fldVideo = $(e.target),
                urlVideo = $fldVideo.val();

            if( window.Misc.isUrl(urlVideo) ){
                
                urlVideo = window.Misc.convertVideoEmbed(urlVideo, 'embed');
                if( urlVideo ){
                    this.$videoPreview.attr('src', urlVideo);
                }
            }
        }
    });

})(jQuery, this, this.document);