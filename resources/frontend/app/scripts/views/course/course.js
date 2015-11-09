/**
* Class CourseView extend of Backbone View
* @author TuProyecto || Desarrollador : @xindykatalina
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.CourseView = Backbone.View.extend({

        el: '#course-content',
        template: _.template( ($('#course-detail-tpl').html() || '') ),
        events: {
            'click .register-course': 'onStore',
            'click .on-unsubscribe-course': 'onUnsubscribe'
        },

        /**
        * Constructor Method
        */
        initialize : function() {

            _.bindAll(this, 'beforeRender', 'render', 'afterRender');
            //Init Attributes
            this.confirmUnsubscribe = new app.CourseUnsubscribeConfirmView({
                model:this.model,
                parameters: {
                   'titleConfirm' : '¿Estás seguro que quieres abandonar este curso?'
                }
            });
            this.$modalConfirm = $('#modal-base-confirm-tp');

            var _this = this; 
            this.render = _.wrap(this.render, function(render) { 

                _this.trigger('beforeRender');

                render(); 

                _this.trigger('afterRender');

                return _this; 
            });

            // Init Attribute
            this.courseThemeList = new app.CourseThemeList();
            this.courseThemeListView = new app.CourseThemeListView( { 
                collection: this.courseThemeList, 
                attributes: {
                    'type': this.attributes.type, 
                    'viewTheme': 'CourseThemesView',
                } 
            });

            this.registrationcourseModel = new app.RegistrationCourseModel();
            this.configAlert = {
                'wrapper': this.$el,
                'closeTime': 7000,
                'speedOpen': 500,
                'speedClose': 500
            };

            // Events Listener
            this.listenTo( this.model, 'change', this.render );
            this.listenTo( this.model, 'request', this.loadSpinner );
            this.listenTo( this.model, 'sync', this.responseServer );
            this.listenTo( this.registrationcourseModel, 'sync', this.responseServerRegistration );
            this.on( 'beforeRender', this.beforeRender );
            this.on( 'afterRender', this.afterRender );
            
            this.model.fetch();
        },

        /*
        * Render View Element
        */
        render: function() {

            var attributes = this.model.toJSON();

            if( _.isObject(this.attributes) && this.attributes.type !== undefined ){
                attributes.type = this.attributes.type;
            }

            this.$el.html( this.template(attributes) );

            // overwrite attribute id of the model
            if( this.model.changed.codigo_curso ){
                this.model.idAttribute = 'codigo_curso';
                this.model.set({'codigo_curso':this.model.get('codigo_curso')}, {'silent':true});
            }
            
            if( _.has($.fn, 'foundation') ){
                this.$el.foundation('abide');
                $(document).foundation('tab', 'reflow');
            }

            // Init Attributes
            this.$buttonRegistration = this.$('.register-course');
            this.courseThemeList.fetch( {data: {'course': this.model.get('url_curso') }, reset:true} );

            return this;
        },

        /**
        * Fires before of run render function
        */
        beforeRender: function () {
            // body...
        },

        /**
        * Fires after of run render function
        */
        afterRender: function () {

            var _this = this;
            // reflow foundation plugins
            if( _.has($.fn, 'foundation') ){
                this.$el.foundation('abide');
                $(document).foundation('dropdown', 'reflow');
            }
        },

        /**
        * destroy event
        */
        onUnsubscribe: function (e) {
            e.preventDefault();
            this.confirmUnsubscribe.render();
        },

        /**
        * Load spinner on the request
        */
        loadSpinner: function () {
            window.Misc.setSpinner( this.$el );
        },

        /**
        * response of the server
        */
        responseServer: function ( model, resp, opts ) {
            window.Misc.removeSpinner({
                'wrap': this.$el,
                'direct': true
            });
        },

        /**
        * Event for register course
        */
        onStore: function (e) {
            e.preventDefault();

            var data = { 'codigo_curso': this.model.get('codigo_curso'), '_token': $('meta[name="csrf-token"]').attr('content') };

            this.registrationcourseModel.save( data, {patch: true, wait:true} );
            this.$buttonRegistration.addClass('disabled');
        },

        /**
        * response of the server model registrationCourse
        */
        responseServerRegistration: function ( model, resp, opts ) {

            // response success or error
            var type = resp.success ? 'success' : 'alert',
                text = resp.success ? 
                    (resp.message !== undefined ? resp.message : '...')
                    : resp.errors;

            if( _.isObject( resp.errors ) ){

                var listError = '<ul>';

                $.each(resp.errors, function(field, item) {
                     listError += '<li>'+ item[0] +'</li>';
                });
                listError += '</ul>';

                text = listError;
            } 
             
            var config = {
                'text': text,
                'type': type
            };
            _.extend( this.configAlert, config );
            
            this.$buttonRegistration.removeClass('disabled');
            if( resp.success ){
                // Redirect to Content Course
                url = Route.route('aprende.contenido', {type: this.attributes.type, category: this.model.get('url_categoria_curso'), course: this.model.get('url_curso') }) ;
                Backbone.history.navigate(url, { trigger:true })
            }else{
                window.Misc.showAlertBox( this.configAlert );
            }
        }
   });

})(jQuery, this, this.document);
