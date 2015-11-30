/**
* Class DiscussionCommentClasstView extend of Backbone View
* @author TuProyecto || Desarrollador : @xindykatalina
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function  ($, window, document, undefined) {

    app.DiscussionCommentClasstView = window.app.DiscussionCommentView.extend({

        template: _.template( ($('#comment-discussion-class-tpl').html() || ''))

    });
    
})(jQuery, this, this.document);