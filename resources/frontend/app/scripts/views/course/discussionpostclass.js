/**
* Class DiscussionPostClassView extend of Backbone View
* @author TuProyecto || Desarrollador : @xindykatalina
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function  ($, window, document, undefined) {

    app.DiscussionPostClassView = window.app.DiscussionPostView.extend({

        template: _.template( ($('#discussion-post-class-tpl').html() || ''))

    });
    
})(jQuery, this, this.document);