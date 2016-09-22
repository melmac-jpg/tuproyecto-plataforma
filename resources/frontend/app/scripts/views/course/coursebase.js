/**
* Class BaseCourseView extends of Backbone View
* @author TuProyecto || Desarrolladora : @xindykatalina
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function  ($, window, document, undefined) {

    app.BaseCourseView = Backbone.View.extend({

        el: '#course-content',
        template: _.template( ($('#course-main-tpl').html() || '') ),
        events: {
            'click .get-list-courses': 'onGetCourses'
        },
        parameters: {
            type: 'default',
            action: '',
            dataFilter: {}
        },

        /**
        * Constructor Method
        */
        initialize: function ( opts ) {
            _.bindAll(this, 'beforeRender', 'render', 'afterRender');

            // extends parameters
            if( opts !== undefined && _.isObject(opts.parameters) )
                _.extend(this.parameters, opts.parameters);

            // Init Attributes
            this.callListCourse = new app.CourseList();
            this.callListWebinar = new app.CourseList();
            this.callListLecture = new app.CourseList();

            var _this = this;
            this.render = _.wrap(this.render, function(render) {

                _this.trigger('beforeRender');

                render();

                _this.trigger('afterRender');

                return _this;
            });

            // Events Listeners
            this.on('beforeRender', this.beforeRender);
            this.on('afterRender', this.afterRender);
        },

        /*
        * Render View Element
        */
        render: function () {

            // Initialize Attributes
            var attributes = {};
            attributes.type = this.parameters.type;
            attributes.action = this.parameters.action;

            this.$el.html( this.template(attributes) );

            this.$wrapperCourse = this.$('#contentnav-course-list');
            this.$wrapperWebinar = this.$('#contentnav-webinar-list');
            this.$wrapperLecture = this.$('#contentnav-lecture-list');
            this.$el.html( this.template(attributes) );

            $( window ).off("scroll");
        },

        /**
        * Fires before of run render function
        */
        beforeRender: function() {
            // code goes here
        },

        /**
        * Fires before of run render function
        */
        afterRender: function() {

            this.ready();

            // get section
            if( this.parameters.type.length ){
                this.stuffTab(this.parameters.type);
            }
        },

        /**
        * fires libraries js
        */
        ready: function () {
            // trigger libraries
            if( _.has($.fn, 'foundation') ){
                $(document).foundation('tab', 'reflow');
            }
        },

        /**
        * switch type section
        * @param String type
        */
        stuffTab: function ( type ) {

            var _this = this,
                stuffTab = {
                    'principal' : function() {
                        _this.onGetBrowse();
                    },
                    'cursos' : function() {
                        _this.onGetCourses();
                    },
                    'webinars' : function() {
                        _this.onGetWebinars();
                    },
                    'conferencias' : function() {
                        _this.onGetLectures();
                    },
                    'micontenido' : function() {
                        _this.onGetMyContent();
                    },
                    'default': function () {
                        _this.onGetBrowse();
                    }
                };

            if (stuffTab[type]) {
                stuffTab[type]();
                this.isDefault = false;

            } else {
                stuffTab['default']();
                this.isDefault = true;
            }
        },

        /**
        * get results of course browse
        */
        onGetBrowse: function () {

            // Collection Browse filter for course

            if( this.courseBrowseListView instanceof Backbone.View ) {
                this.courseBrowseListView.stopListening();
                this.courseBrowseListView.undelegateEvents();
            }

            // Intance and get Data of Course list view
            this.courseBrowseListView = new app.CourseBrowseListView( {
                el: this.$wrapperCourse,
                collection: this.callListCourse,
                parameters: {
                    dataFilter: { typeCourse: 'course' },
                    'ul-view': this.$('#course-content-list')
               }
            } );
            this.courseBrowseListView.render();
            this.courseBrowseListView.trigger('getdata');


            // Collection Browse filter for webinar

            if( this.webinarBrowseListView instanceof Backbone.View ) {
                this.webinarBrowseListView.stopListening();
                this.webinarBrowseListView.undelegateEvents(); 
            }

            // Intance and get Data of webinar list view
            this.webinarBrowseListView = new app.CourseBrowseListView( {
                el: this.$wrapperWebinar,
                collection: this.callListWebinar,
                parameters: {
                    dataFilter: { typeCourse: 'webinar' },
                    'ul-view': this.$('#webinar-content-list')
               }
            } );

            this.webinarBrowseListView.render();
            this.webinarBrowseListView.trigger('getdata');


            // Collection Browse filter for lecture

            if( this.lectureBrowseListView instanceof Backbone.View ) {
                this.lectureBrowseListView.stopListening();
                this.lectureBrowseListView.undelegateEvents(); 
            }

            // Intance and get Data of lecture list view
            this.lectureBrowseListView = new app.CourseBrowseListView( {
                el: this.$wrapperLecture,
                collection: this.callListLecture,
                parameters: {
                    dataFilter: { typeCourse: 'lecture' },
                    'ul-view': this.$('#lecture-content-list')
               }
            } );

            this.lectureBrowseListView.render();
            this.lectureBrowseListView.trigger('getdata');

        },

        /**
        * get results of courses
        */
        onGetCourses: function () {

            $('#lecture-course').html('');

            if( this.courseListView instanceof Backbone.View ) {
                this.courseListView.stopListening();
                this.courseListView.undelegateEvents();
            }

            this.courseListView = new app.CourseListView( {
                el: this.$('#content-section-courses'),
            	collection: this.callListCourse, 
            	attributes:{type: 'cursos'}
            } );

            var parameters = {
                type: 'cursos',
                action: '',
                dataFilter: { typeCourse: 'course' },
                'ul-view': this.$('#browse-list-courses')
            };

			// Render view courseListView base
			this.courseListView.parameters = parameters;
			this.courseListView.render();
			this.courseListView.trigger('getData');
        },

        /**
        * get results of webinars
        */
        onGetWebinars: function () {

            if( this.courseListView instanceof Backbone.View ) {
                this.courseListView.stopListening();
                this.courseListView.undelegateEvents();
            }

            this.courseListView = new app.CourseListView( {
                el: this.$('#content-section-webinars'),
                collection: this.callListCourse, 
                attributes:{type: 'webinars'}
            } );

            var parameters = {
                type: 'webinars',
                action: '',
                dataFilter: { typeCourse: 'webinar' },
                'ul-view': this.$('#browse-list-webinars')
            };

            // Render view courseListView base
            this.courseListView.parameters = parameters;
            this.courseListView.render();
            this.courseListView.trigger('getData');
        },

        /**
        * get results of lectures
        */
        onGetLectures: function () {

            if( this.courseListView instanceof Backbone.View ) {
                this.courseListView.stopListening();
                this.courseListView.undelegateEvents();
            }

            this.courseListView = new app.CourseListView( {
                el: this.$('#content-section-lectures'),
                collection: this.callListCourse, 
                attributes:{type: 'conferencias'}
            } );

            var parameters = {
                type: 'conferencias',
                action: '',
                dataFilter: { typeCourse: 'lecture' },
                'ul-view': this.$('#browse-list-conferencias')
            };

            // Render view courseListView base
            this.courseListView.parameters = parameters;
            this.courseListView.render();
            this.courseListView.trigger('getData');
        },

        /**
        * get results of lectures
        */
        onGetMyContent: function () {

            if( this.courseListView instanceof Backbone.View ) {
                this.courseListView.stopListening();
                this.courseListView.undelegateEvents();
            }

            this.courseListView = new app.CourseListView( {
                el:this.$('#content-section-mycourses'),
                collection: this.callListCourse, 
                attributes:{type: 'micontenido'}
            } );

            var parameters = {
                type: 'micontenido',
                action: '',
                dataFilter: { type: 'micontenido'  },
                'ul-view': this.$('#browse-list-mycourses')
            };

            // Render view courseListView base
            this.courseListView.parameters = parameters;
            this.courseListView.render();
            this.courseListView.trigger('getData');
        }

    });

})(jQuery, this, this.document);
