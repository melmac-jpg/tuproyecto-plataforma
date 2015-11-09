/**
* Class CourseThemeAttachedView extends of Backbone View
* @author TuProyecto || Desarrollador : @xindykatalina
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) { 

    app.CourseThemeAttachedView = Backbone.View.extend({
        tagName: 'li',
        className: '',
        events: {
            'click .state-attached-theme': 'onChangeStateAttached'
        },

        initialize: function () {
            //Init Attributes
            this.stateAttachedTheme = this.$('.state-attached-theme');
            
            // Events Listener
            this.listenTo( this.model, 'sync', this.responseServer );
        },

        /**
        *
        */
        onChangeStateAttached: function (e) {
            this.model.changeStateReview();
        },

        responseServer: function (target, resp, opts) {

            if( resp.success ){

                // whenever change the review state
                if( this.model.changed['state_review'] ){
                    this.stateAttachedTheme.removeClass('secondary')
                                           .addClass('success');
                }else{
                    this.stateAttachedTheme.removeClass('success')
                                           .addClass('secondary');
                }
            }
        }
    });

})(jQuery, this, this.document);