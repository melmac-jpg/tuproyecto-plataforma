/**
* Class ConfirmRemoveMentoringView extends of Backbone View
* @author TuProyecto || Desarrollador : @cindykatalina
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.ProcessMentor = Backbone.View.extend({

        el: '#mentoring-content',
        template: _.template( ($('#mentoring-feedback-tpl').html() || '') ),
        templateDevelopmentSession: _.template( ($('#form-session-development').html() || '') ),
        templateTitleSession: _.template( ($('#title-session-tpl').html() || '') ),
        templateSessionContent: _.template( ($('#session-content-tpl').html() || '') ),
        events: {
            'click .conclude__Mentoring' : 'onConclude',
            'click .accept__Mentoring': 'onAccept',
            'click .refuse__Mentoring': 'onRefuse',
            'click .modify__Session': 'onModifySession',
            'click .back__Tosession': 'onBackSession'
        },
        parameters: {
        	//
        },

        /**
        * Constructor Method
        */
        initialize : function(opts) {	
        	// extends attributtes
            _.extend( this.parameters, opts.parameters );
            _.bindAll(this, 'beforeRender', 'render', 'afterRender');

        	//Init Attributes
            this.configAlert = {
                'wrapper': '#modal-base-material',
                'closeTime': 7000,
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

            // Wrapper
            this.$wrapperBodySesion = this.$('.body-session-content');

            this.discussionList = new app.DiscussionList();
            
            this.listenTo( this.model, 'change', this.render );
            this.listenTo( this.model, 'request', this.loadSpinner );
            this.listenTo( this.model, 'sync', this.responseServer );
        },

        /*
        * Render View Element
        */
        render: function() {
            var attributes = {};
            // attributes['tab'] = 'process';

            this.$wrapperRenderSession = this.$('#mentoring-session');

            this.referenceView();            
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
            // this.ready();
        },

        referenceView: function() {
            var attributes = this.model.toJSON();
            
            this.$wrapperRenderSession.html( this.template(attributes) );
           
            this.discussionListView = new app.DiscussionListView({
                collection: this.discussionList,
                parameters: {
                    'formDiscussion': '#form-discussion-advice',
                    dataFilter: {
                        'codigo_recurso_modulo': this.model.get('codigo_mentoria'),
                        'codigo_modulo': window._tp.getModule('mentoring')
                    }
                }
            });
        },

        onConclude: function(e) {
            e.preventDefault();
            
                // var conf = {
                //     text: 'La solicitud de asesoría no se ha aprobado.',
                //     type: 'alert'
                // };
                // confAlert = $.extend({}, this.configAlert, conf);
                // window.Misc.showAlertBox( confAlert );

            // var attributes = {
            //     action: 'conclude'
            // }

            // this.model.save(attributes, { wait: true, success: function(model, resp) {
            //    console.log('Conclude success');
            // } });
        },

        onAccept: function(e) {
            e.preventDefault();

            // var attributes = {
            //     action: 'accept'
            // }

            // this.model.save(attributes, { wait: true, success: function(model, resp) {
            //    console.log('Accept success');
            // } });
        },

        onRefuse: function(e) {
            e.preventDefault();

            // var attributes = {
            //     action: 'refuse'
            // }

            // this.model.save(attributes, { wait: true, success: function(model, resp) {
            //    console.log('Refuse success');
            // } });
        },

        onModifySession: function(e) {
            e.preventDefault();

            this.$el.find('.body-session-content').html(this.templateDevelopmentSession());
            this.$el.find('.title-session').html(this.templateTitleSession({ list: true }));
        },

        onBackSession: function(e) {
            e.preventDefault();

            this.$el.find('.body-session-content').html(this.templateSessionContent());
            this.$el.find('.title-session').html(this.templateTitleSession({ list: false }));
        },

        loadSpinner: function(target, xhr, opts) {
            window.Misc.setSpinner( this.$el );
        },

        responseServer: function(target, resp, opts) {
            window.Misc.removeSpinner({
                'wrap': this.$el,
                'direct': false
            });
        }

   });

})(jQuery, this, this.document);
