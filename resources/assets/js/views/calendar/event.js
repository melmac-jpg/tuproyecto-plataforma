/**
* Class EventView extends of Backbone View
* @author TuProyecto || Desarrollador : @krobing
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.EventView = Backbone.View.extend({

        el: '#calendar-content',
        templateDate: _.template( ($('#event-date-tpl').html() || '') ),
        templateCity: _.template( ($('#event-city-tpl').html() || '') ),
		templateTitle: _.template( ($('#event-title-tpl').html() || '') ),
        template: _.template( ($('#calendar-event-detail-tpl').html() || '') ),
        templateInscribed: _.template( ($('#inscribed-event-tpl').html() || '') ),
		templateDescription: _.template( ($('#info-description-event-tpl').html() || '') ),
        events: {
            'click .all-participants': 'onAllParticipants'
        },

        /**
        * Constructor Method
        */
        initialize: function(){
            _.bindAll(this, 'beforeRender', 'render', 'afterRender');

            var _this = this;

			this.render = _.wrap(this.render, function(render) {

				_this.trigger('beforeRender');

				render();

				_this.trigger('afterRender');

				return _this;
			});

            // Init attributes
            this.$modalBaseMaterial = $('#modal-base-material');

            // Init model
            this.modelEventUser = new app.UserEventModel();

            // Init collection
            this.usersEventList = new app.UsersEventList();

            // Events Listener
            this.listenTo( this.model, 'change', this.render );
            this.listenTo( this.model, 'request', this.loadSpinner );
            this.listenTo( this.model, 'sync', this.responseServer );
            this.listenTo( this.model, 'change:nombre_evento', this.renderEventTitle );
            this.listenTo( this.model, 'change:codigo_ciudad', this.renderEventCity );
            this.listenTo( this.model, 'change:fecha_evento', this.renderEventDate );
			this.listenTo( this.model, 'change:descripcion_evento', this.renderInfoDescription );

            // Events Listener custome
			this.on( 'beforeRender', this.beforeRender );
			this.on( 'afterRender', this.afterRender );
        },

        /*
        * Render View Element
        */
        render: function () {

            var attributes = this.model.toJSON();
            this.$el.html( this.template(attributes) );

            // init wrapper
            this.$wrapEventUser = this.$('#participate-event');
            this.$wrapEventUserList = this.$('#event-participants-list');

            // edit fields
            this.referenceViews();
            this.renderEventCity();
            this.renderEventDate();
            this.renderEventTitle();
            this.renderUsersEvent();
            this.renderInfoDescription();
            return this;
        },

        /**
		* Fires before of run render function
		*/
		beforeRender: function () {
			//
		},

		/**
		* Fires before of run render function
		*/
		afterRender: function () {

			// call image uploader crop
            this.toggleEditForm();
			this.ready();
		},

        /**
		* fires libraries js
		*/
		ready: function () {
			var _this = this;

			// trigger libraries
			if( _.has($.fn, 'foundation') ){
				$(document).foundation('dropdown', 'reflow');
				$(document).foundation('abide', 'reflow');
			}

			if( typeof(window.initComponent.select2Trigger) == 'function' && _.has($.fn, 'select2') ) {
				window.initComponent.select2Trigger();
            }

			if( typeof(window.initComponent.configSlick) == 'function' && _.has($.fn, 'slick') ) {
				window.initComponent.configSlick();
            }

			if( typeof(window.initComponent.initLightBox) == 'function' && _.has($.fn, 'imageLightbox') ) {
				window.initComponent.initLightBox();
            }

            if( typeof(window.initComponent.datepickerTrigger) == 'function' ) {
                window.initComponent.datepickerTrigger();
            }

            if( typeof(window.initComponent.configInputMask) == 'function' && _.has($.fn, 'inputmask') ) {
                window.initComponent.configInputMask();
            }

			if( typeof window.initComponent.initConfigForm == 'function' ) {
				window.initComponent.initConfigForm();
            }

			if( typeof window.initComponent.configEllipsis == 'function' && _.has($.fn, 'dotdotdot') ) {
                window.initComponent.configEllipsis();
            }
		},

        /**
		* reference to views
		*/
		referenceViews: function () {
            var _this = this;

			// instance of edit view
			this.eventEdit = new app.EventEdit({
				model: this.model,
				parameters: {
				   //
				}
			});

            if ( this.eventUser instanceof Backbone.View ){
                this.eventUser.stopListening();
                this.eventUser.undelegateEvents();
            }

            // Instance view button register
			this.eventUser = new app.UserEventView({
                el: this.$wrapEventUser,
				model: this.modelEventUser,
                collection: this.usersEventList,
				parameters: {
				    data: {
                       codigo_evento: this.model.get('codigo_evento'),
                       wrapper: this.$wrapEventUserList
                    }
				}
			});

            if(!_.isUndefined(this.model.get('register')) && this.model.get('register')){
                this.modelEventUser.set({codigo_usuario_evento: this.model.get('codigo_usuario_evento')});
                this.modelEventUser.fetch();
            }else{
                this.eventUser.render();
            }

            // button participants view all
            this.eventParticipantsCallView = new app.EventParticipantsCallView({
                model: this.model
            });
		},

        /**
		* render info toggleEditForm
		*/
		toggleEditForm: function (model, value, opts) {
			var validate = this.model.get('owner') ? true : false;

			this.$('#content-detail-event').toggleClass('editable', validate);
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
                'direct': false
            });
        },

        /*
        * Render title
        */
        renderEventTitle: function (model, value, opts) {
            this.$('#event-title-main').html( this.templateTitle( this.model.toJSON() ) );
        },

        /*
        * Render city
        */
        renderEventCity: function (model, value, opts) {
            this.$('#event-city-main').html( this.templateCity( this.model.toJSON() ) );
        },

        /*
        * Render date
        */
        renderEventDate: function (model, value, opts) {
            this.$('#event-date-main').html( this.templateDate( this.model.toJSON() ) );
        },

        /**
		* render info description
		*/
		renderInfoDescription: function (model, value, opts) {
			this.$('#event-infodescription-container').removeClass('editing').html( this.templateDescription(this.model.toJSON()) );
		},

        // render users event
        renderUsersEvent: function () {
            var view = new app.UsersEventListView({
                el: this.$wrapEventUserList,
                collection: this.usersEventList
            });

            this.usersEventList.fetch({data: {codigo_evento: this.model.get('codigo_evento'), limit: 5}, reset: true});
        }
    });

})(jQuery, this, this.document);
