/**
* Class CreateSaleAgreementView extends of Backbone View
* @author TuProyecto || Desarrollador : @krobing
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

	app.CreateSaleAgreementView = Backbone.View.extend({

		el: '#marketplace-content',
		template: _.template( ($('#marketplace-sale-agreement-tpl').html() || '') ),
		events: {
			'click #add-dev-activity': 'onAddActivity',
            'submit #form-create-sale-agreement': 'onStore'
        },
        parameters: {
           tab: ''
        },

        /**
        * Constructor Method
        */
        initialize : function(opts) {
        	_.bindAll(this, 'beforeRender', 'render', 'afterRender');

            // extend parameters
            if(!_.isUndefined(opts) && _.isObject(opts.parameters))
            	this.parameters = $.extend({}, this.parameters, opts.parameters);

            //Init attributes
            this.model = new app.MarketPlaceAgreementModel();
            this.activitiesList = new ( Backbone.Collection.extend({
            	model: Backbone.Model.extend({
            		validate: function (attrs, opts) {
            			var err = new Error();

            			console.log( attrs, err );
            		}
            	})
            }) );
            this.configAlert = {
                'wrapper': '#main-wrap',
                'closeTime': 6000,
                'speedOpen': 500,
                'speedClose': 500
            };

            var _this = this;
			this.render = _.wrap(this.render, function(render) {

				_this.trigger('beforeRender');

				render();

				_this.trigger('afterRender');

				return _this;
			});

            // Events Listener
            this.listenTo( this.model, 'change', this.render );
            this.listenTo( this.activitiesList, 'add', this.addOneActivity );
            // this.listenTo( this.model, 'request', this.loadSpinner );
            // this.listenTo( this.model, 'sync', this.responseServer );

            // Events customize
            this.on( 'beforeRender', this.beforeRender );
			this.on( 'afterRender', this.afterRender );
        },

        /**
		* view render
        */
        render: function () {
        	var attributes = {};

        	this.$el.html( this.template(attributes) );

        	// Reference to elements
        	this.$formCreate = this.$('#form-create-sale-agreement');
        	this.$wrapperActivities = this.$('#sale-agreement-activity');

        	return this;
        },

        /**
		* Fires before of run render function
		*/
		beforeRender: function() {
			//
		},

		/**
		* Fires after of run render function
		*/
		afterRender: function() {

			this.ready();
		},

		/**
		* fires libraries js
		*/
		ready: function () {

			var _this = this;

			// trigger libraries
			if( _.has($.fn, 'foundation') ){
				$(document).foundation('abide', 'reflow');
			}

			// reload plugins
			if( typeof window.initComponent.initConfigForm == 'function' )
				window.initComponent.initConfigForm();

			if( typeof window.initComponent.spinnerTrigger == 'function' && _.has($.fn, 'sspinner') )
				window.initComponent.spinnerTrigger();

			if( typeof window.initComponent.configInputMask == 'function' && _.has($.fn, 'inputmask') )
				window.initComponent.configInputMask();
		},

		/**
		* add one activity
		* @param Object activity model
		*/
		addOneActivity: function (activity) {

			var view = new app.SaleAgreementActivityView({
				model: activity
			});

			this.$wrapperActivities.append( view.render().el );
		},

		/**
		* add new development activity
		*/
		onAddActivity: function (e) {
			e.preventDefault();

			var data = window.Misc.formToJson(this.$formCreate);

			this.buildActivity(data)
		},

		/**
		* build activity data for add to car
		*/
		buildActivity: function (data) {

			var newData = _.pick(data, 'desc_actividad_acuerdo', 'sesiones_presencial', 'resp_comprador_actividad', 'resp_proveedor_actividad', 'sesiones_virtual' );

			this.activitiesList.create(newData);
		}
	});

})(jQuery, this, this.document)
