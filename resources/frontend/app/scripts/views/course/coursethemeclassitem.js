/**
* Class CourseThemeClassItemView extend of Backbone View
* @author TuProyecto || Desarrollador : @xindykatalina
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.CourseThemeClassItemView = app.CourseThemeBase.extend({

        tagName: 'dd',
        className: 'accordion-navigation-theme',
        template: _.template( ($('#course-theme-class-item-list-tpl').html() || '') )
    });

})(jQuery, this, this.document);
