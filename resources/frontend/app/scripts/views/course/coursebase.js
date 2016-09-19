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

            this.$wrapperCourse = this.$('#contentnav-course-list');
            this.$wrapperWebinar = this.$('#contentnav-marketplace-list');
            this.$wrapperLecture = this.$('#contentnav-lecture-list');
            this.$sectionCourse = this.$('#section-course-list');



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

            console.log( 'principal' );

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

            console.log( 'cursos' );

            $('#lecture-course').html('');

            if( this.courseListView instanceof Backbone.View ) {
                this.courseListView.stopListening();
                this.courseListView.undelegateEvents();
            }

            this.courseListView = new app.CourseListView( {
                el:this.$sectionCourse,
            	collection: this.callListCourse, 
            	attributes:{type: 'cursos'}
            } );

            var parameters = {
                type: 'cursos',
                action: '',
                dataFilter: {}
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
            console.log( 'webinar' );


            // if( this.salesListView instanceof Backbone.View ) {
            //     this.salesListView.stopListening();
            //     this.salesListView.undelegateEvents();
            // }

            // // Intance and get Data of Sales list view
            // this.salesListView = new app.SalesListView( {collection: this.salesList} );
            // this.salesListView.render();
            // this.salesList.getFirstPage( {reset: true, data: this.parameters.dataFilter } );
        },

        /**
        * get results of lectures
        */
        onGetLectures: function () {

            console.log( 'lecture' );

            // if( this.salesListView instanceof Backbone.View ) {
            //     this.salesListView.stopListening();
            //     this.salesListView.undelegateEvents();
            // }

            // // Intance and get Data of Sales list view
            // this.salesListView = new app.SalesListView( {collection: this.salesList} );
            // this.salesListView.render();
            // this.salesList.getFirstPage( {reset: true, data: this.parameters.dataFilter } );
        },

        /**
        * get results of lectures
        */
        onGetMyContent: function () {

            console.log( 'my contect' );

            // if( this.salesListView instanceof Backbone.View ) {
            //     this.salesListView.stopListening();
            //     this.salesListView.undelegateEvents();
            // }

            // // Intance and get Data of Sales list view
            // this.salesListView = new app.SalesListView( {collection: this.salesList} );
            // this.salesListView.render();
            // this.salesList.getFirstPage( {reset: true, data: this.parameters.dataFilter } );
        }

    });

})(jQuery, this, this.document);
