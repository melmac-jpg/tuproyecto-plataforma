/**
* Class GroupEditView extend of Backbone View
* @author TuProyecto || Desarrollador : @xindykatalina
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function  ($, window, document, undefined) {

    app.CompanyEditView = Backbone.View.extend({

        el: '#carousel-form-company',
        events: {
            'afterChange': 'onAfterChangeStep',
            'beforeChange': 'onBeforeChangeStep'
        },    
        /**
        * Constructor Method
        */
        initialize: function () {

            //Init Attributes
            this.$modalForm = $('#modal-form-company');

            this.configPosSteps = [
                {'nameView': 'stagesForm', 'nameClassView': 'StagesFormProjectView', 'renderTo': '.step-one'},
                {'nameView': 'basesForm', 'nameClassView': 'BasesFormProjectView', 'renderTo': '.step-two'},
                {'nameView': 'businessForm', 'nameClassView': 'BusinessFormProjectView', 'renderTo': '.step-three'},
                {'nameView': 'audiovisualForm', 'nameClassView': 'AudiovisualFormProjectView', 'renderTo': '.step-four'},
                {'nameView': 'teamprojectForm', 'nameClassView': 'TeamFormProjectView', 'renderTo': '.step-five'},
                {'nameView': 'additionalForm', 'nameClassView': 'AdditionalFormProjectView', 'renderTo': '.step-six'},
                {'nameView': 'productsForm', 'nameClassView': 'ProductsFormProjectView', 'renderTo': '.step-seven'},
                {'nameView': 'attachmentsForm', 'nameClassView': 'AttachmentsFormProjectView', 'renderTo': '.step-eight'}
            ];

            //Events Listener
            // this.listenTo( this.model, 'change:codigo_proyecto', this.render ); 
            // this.listenTo( this.model, 'request', this.beforeSend );
            this.listenTo( this.model, 'sync', this.responseServer );
        },

        /*
        * Render View Element
        */
        render: function() {

            this.position = 1; //this.$el.slick('slickCurrentSlide');

            // Initialize Attributes
            this.slickObj = this.$el.slick('getSlick');
                
            if( this.model.attributes.url_proyecto !== undefined ) {
                this.$modalForm.foundation('reveal', 'open');
                this.$el.slick('slickGoTo', this.position);
            }

            // overwrite attribute id of the model and fetch data
            // this.model.idAttribute = 'url_proyecto';
            // this.model.set({'url_proyecto': this.model.get('url_proyecto')},{'silent':true});
            // this.model.fetch( {wait:true} );

            return this;
        },

        /**
        * Event handler step changed
        * @param Object e - Event
        * @param Object slick
        */
        onAfterChangeStep: function (e, slick) {
            this.switchStep( slick.currentSlide );
            // console.log('company ::', e);

        },

        /**
        * Event Fires before step change
        * @param Object e - Event
        * @param Object slick
        */
        onBeforeChangeStep: function (e, slick) {
            //console.log( 'onBeforeChangeStep::', this.model );
            // window.Misc.setSpinner( this.$el );
        },

        /**
        * to switch step slick
        * @param Number pos
        */
        switchStep: function (pos) {

            var _this = this,
                stuffStep = {
                0 : function() {
                    _this.renderStepView( _this.configPosSteps[pos], pos );
                },
                1 : function() {
                    _this.renderStepView( _this.configPosSteps[pos], pos );
                },
                2 : function() {
                    var config = { 
                        model: new window.app.ProjectBusinessResModel(),
                        attributes: {
                            codigo_proyecto: _this.model.get('codigo_proyecto')
                        }
                    };
                    _this.renderStepView( _this.configPosSteps[pos], pos, config );
                },
                3 : function() {
                    _this.renderStepView( _this.configPosSteps[pos], pos );
                },
                4 : function() {
                    _this.renderStepView( _this.configPosSteps[pos], pos );
                },
                5 : function() {
                    _this.renderStepView( _this.configPosSteps[pos], pos );
                },
                6 : function() {
                    _this.renderStepView( _this.configPosSteps[pos], pos );
                },
                7 : function() {
                    _this.renderStepView( _this.configPosSteps[pos], pos );
                },
                'default' : function() {
                    // console.log( 'de forma predeterminada se ejecutará este código' );
                }
            };

            if (stuffStep[pos]) {
                stuffStep[pos]();
            } else {
                stuffStep['default']();
            }
        },

        /**
        * to render step view of form
        * @param Object params
        * @param Number pos
        * @param Object conf
        */
        renderStepView: function ( params, pos, conf ) {
            var _this = this,
                config = {
                    model: this.model,
                    parameters: {
                        'modal-form': this.$modalForm,
                        'carousel-form': this.$el
                    }
                };

            if( _.isObject(conf) && conf !== undefined )
                _.extend(config, conf)

            if( (this[params.nameView] instanceof Backbone.View) ){
                this[params.nameView].remove();
                this[params.nameView].stopListening();
                this[params.nameView].undelegateEvents();
            }

            if( window.app[params.nameClassView] !== undefined ){

                this[params.nameView] = new window.app[params.nameClassView]( config );
                this.$(params.renderTo).html( this[params.nameView].render().el );
                this.listenTo( config.model, 'change:updated_at', this.updatedAt );

                if( !this.$(params.renderTo).is(':empty') ){
                    this[params.nameView].trigger('afterRender');

                    // refresh form slick
                    window.setTimeout(function () {
                        _this.$el.slick('setPosition');
                    }, 100);
                }
            }
        },

        /**
        * listens model's updated-at attribute
        * @param Object model
        * @param String value
        */
        updatedAt: function (model, value) {

            var _this = this;

            _.each( this.configPosSteps, function (step) {

                if( (_this[step.nameView] instanceof Backbone.View) ){
                    _this[step.nameView].updatedAt(value);
                }
            });
        },

        /**
        * response of the server
        */
        responseServer: function (target, resp, opts) {

            var invalid = false;

            if( !_.isString(resp.resumen_proyecto) || !resp.resumen_proyecto.length ){
                invalid = true;
            }
            if( _.isNull(resp.codigo_categoria_proyecto) || _.isUndefined(resp.codigo_categoria_proyecto) || resp.codigo_categoria_proyecto < 1 ){
                invalid = true;
            }
            if( _.isNull(resp.codigo_ciudad) || _.isUndefined(resp.codigo_ciudad) || resp.codigo_ciudad < 1 ){
                invalid = true;
            }
            if( _.isNull(resp.codigo_clase_emprendimiento) || _.isUndefined(resp.codigo_clase_emprendimiento) || resp.codigo_clase_emprendimiento < 1 ){
                invalid = true;
            }

            // Disable navigation buttons
            this.slickObj.$prevArrow.prop('disabled', invalid)
                                    .toggleClass('disabled', invalid);
            this.slickObj.$nextArrow.prop('disabled', invalid)
                                    .toggleClass('disabled', invalid);

            // // icons buttons
            this.$modalForm.find('.to-pos-carousel:not([href*="'+ this.position +'"])').toggleClass('disabled', invalid);

            // check validation
            if( invalid ){
                window.Misc.showAlertBox({
                    'wrapper': this.$modalForm.find('.content-modal'),
                    'text': 'Actualiza los campos requeridos, para activar las otras secciones del proyecto.',
                    'type': 'alert',
                    'close': false
                });
            }else{
                if( this.$modalForm.find('.content-modal .alert-box-tp').length ){ 
                    this.$modalForm.find('.content-modal .alert-box-tp').remove();
                }
            }
        }
    });

})(jQuery, this, this.document);
