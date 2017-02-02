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
			'click #add-agreement-activity': 'onAddActivity',
			'click #add-agreement-adviser': 'onAddAdviser',
			'click #add-agreement-deliverable': 'onAddDeliverable',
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
            	model: Backbone.Model.extend({})
            }) );
            this.advisorsList = new ( Backbone.Collection.extend({
            	model: Backbone.Model.extend({})
            }) );
            this.deliverablesList = new ( Backbone.Collection.extend({
            	model: Backbone.Model.extend({})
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
            this.listenTo( this.advisorsList, 'add', this.addOneAdviser );
            this.listenTo( this.deliverablesList, 'add', this.addOneDeliverable );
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
        	this.$wrapperActivities = this.$('#sale-agreement-activities');
        	this.$wrapperAdvisors = this.$('#sale-agreement-advisors');
        	this.$wrapperDeliverables = this.$('#sale-agreement-deliverables');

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

			var view = new app.SaleAgreementCarView({
				model: activity,
				parameters: {
					template: 'templateActivity'
				}
			});

			this.$wrapperActivities.append( view.render().el );

			// reset fieldset inputs
			this.resetFields( this.$formCreate.find('[name="fields_agreement_activities"]') );
		},

		/**
		* add new development activity
		*/
		onAddActivity: function (e) {
			e.preventDefault();

			var data = window.Misc.formToJson(this.$formCreate),
				newData = _.pick(data, 'desc_actividad_acuerdo', 'sesiones_presencial', 'sesiones_virtual', 'resp_actividad_acuerdo');

			// validate fieldset inputs
			if( this.validateFields('[name="fields_agreement_activities"]') )
				this.activitiesList.add(newData);
		},

		/**
		* add one adviser
		* @param Object advider model
		*/
		addOneAdviser: function (adviser) {

			var view = new app.SaleAgreementCarView({
				model: adviser,
				parameters: {
					template: 'templateAdviser'
				}
			});

			this.$wrapperAdvisors.append( view.render().el );

			// reset fieldset inputs
			this.resetFields( this.$formCreate.find('[name="fields_agreement_advisors"]') );
		},

		/**
		* add new development adviser
		*/
		onAddAdviser: function (e) {
			e.preventDefault();

			var data = window.Misc.formToJson(this.$formCreate),
				newData = _.pick(data, 'nombre_usuario_acuerdo', 'cargo_usuario_acuerdo', 'correo_usuario_acuerdo');

			// validate fieldset inputs
			if( this.validateFields('[name="fields_agreement_advisors"]') )
				this.advisorsList.add(newData);
		},

		/**
		* add one deliverable
		* @param Object deliverable model
		*/
		addOneDeliverable: function (deliverable) {
			var view = new app.SaleAgreementCarView({
				model: deliverable,
				parameters: {
					template: 'templateDeliverable'
				}
			});

			this.$wrapperDeliverables.append( view.render().el );

			// reset fieldset inputs
			this.resetFields( this.$formCreate.find('[name="fields_agreement_deliverables"]') );
		},

		/**
		* add new development deliverable
		*/
		onAddDeliverable: function (e) {
			e.preventDefault();

			var data = window.Misc.formToJson(this.$formCreate),
				newData = _.pick(data, 'descripcion_entregable');

			// validate fieldset inputs
			if( this.validateFields('[name="fields_agreement_deliverables"]') )
				this.deliverablesList.add(newData);
		},

		/**
		* reset form fields
		* @param parentForm Element
		*/
		resetFields: function (parentForm) {
			// reset inputs
			$(document).foundation('abide', 'reset', parentForm);
			$(':input', parentForm).not(':button, :submit, :reset, :hidden, :checkbox, :radio').val('').removeAttr(Foundation.libs.abide.invalid_attr);

			// reload plugins
			this.ready();
		},

		/**
		* @param fieldSet String|Element
		* @param e Event|Object with property type
		*/
		validateFields: function (fieldSet, e) {
			return Foundation.libs.abide.validate($(fieldSet, this.$formCreate).find('input, textarea, select').get(), {type:'submit'}, false);
		},

		/**
		* store sale agreement
		*/
		onStore: function (e) {
			e.preventDefault();

			var data = window.Misc.formToJson(this.$formCreate),
				storeData = _.pick(data, 'alcance_acuerdo_compra', 'resultados_acuerdo_compra');

			storeData['actividad_acuerdo'] = this.activitiesList.toJSON();
			storeData['asesor_acuerdo'] = this.advisorsList.toJSON();
			storeData['entregable_acuerdo'] = this.deliverablesList.toJSON();

			this.model.save(storeData, {patch: true, wait:true});
		}
	});

})(jQuery, this, this.document)
