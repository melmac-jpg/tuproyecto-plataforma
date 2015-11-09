/**
* Class CourseThemeItemView extend of Backbone View
* @author TuProyecto || Desarrollador : @xindykatalina
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) { 

    app.CourseThemeItemView = app.CourseThemeBase.extend({

        tagName: 'dd',
        className: 'accordion-navigation-theme',
        template: _.template( ($('#course-theme-item-list-tpl').html() || '') )
    });

})(jQuery, this, this.document);