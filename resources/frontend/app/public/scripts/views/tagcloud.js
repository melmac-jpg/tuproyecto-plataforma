/**
* Class TagCloudView of Backbone View
* @author TuProyecto || Desarrollador : @krobing
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.TagCloudView = Backbone.View.extend({

        el: '.tagcloud-forum',
        events: {
            'click a': 'filterTag'
        },

        /**
        * Constructor Method
        */
        initialize : function() {
            //Initialize Attributes

            //Events Listener
            this.listenTo( this.model, 'change', this.render );
        },

        /*
        * Render View Element
        */
        render: function(){

            var words = this.model.get('tags');

            this.$el.jQCloud('update', words);

            return this;
        },

        /**
        * Filter Forum for tags
        */
        filterTag: function (e) {
            e.preventDefault();

            var $tagEl = $( e.currentTarget );
            var tagFilter = $tagEl.attr('href').replace(/^#/,'');
            tagFilter = decodeURIComponent(tagFilter);

            app.AppRouter.forumList.trigger( 'filter', {filter: tagFilter} );
        }
    });


})(jQuery, this, this.document);
