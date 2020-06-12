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
            'click .modify__Session': 'onModifySession',
            'click .back__Tosession': 'onBackSession',
            'click .conclude__Mentoring' : 'onConclude',
            'click .accept__Mentoring': 'onAccept',
            'click .refuse__Mentoring': 'onRefuse'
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
            _.bindAll(this, 'beforeRender', 'render', 'afterRender', 'onBackSession');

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
            // this.$wrapperBodySesion = this.$('.body-session-content');
           
            this.$wrapperData = this.$('#mentoring-process-main');

            this.discussionList = new app.DiscussionList();
            
            this.mentoringSessionList = new app.MentoringSessionList();
          
            
            this.listenTo( this.model, 'change', this.render );
            this.listenTo( this.model, 'request', this.loadSpinner );
            this.listenTo( this.model, 'sync', this.responseServer );
          
            this.mentoringSessionList.getFirstPage();
            //this.mentoringSessionList.trigger('getDataSessions');
            // console.log("initList",  this.mentoringSessionList);
        },

        /*
        * Render View Element
        */
        render: function() {
            var attributes = {};
            // attributes['tab'] = 'process';

            this.$wrapperDocuments = this.$('#wrap-documents');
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
            // console.log('processmentorData', attributes);
            // console.log('sessionslist', this.mentoringSessionList.toJSON());
            // console.log('parameters',this.parameters);
            this.$wrapperRenderSession.html( this.template(attributes) );
           // this.$wrapperSessions = this.$wrapperRenderSession.find('#container-sessions-proccess-list');
           
             // Reference to view mentoring sessions
            if ( this.mentoringSessions instanceof Backbone.View ){
                this.mentoringSessions.stopListening();
                this.mentoringSessions.undelegateEvents();
                this.mentoringSessions.remove();
            }

            this.mentoringSessions = new app.MentoringSessionListView({
                el:'#container-swrapperDocumentsessions-proccess-list', 
                collection: this.mentoringSessionList,
                parameters: {
                    
                }
            });

            this.mentoringSessions.render();
           
         
            

            // // Reference to view availability
            // if ( this.mentoringAvailability instanceof Backbone.View ){
            //     this.mentoringAvailability.stopListening();
            //     this.mentoringAvailability.undelegateEvents();
            //     this.mentoringAvailability.remove();
            // }
            // this.mentoringAvailability = new app.MentoringAvailabilityView({
            //     // collection: this.mentoringSessionList,
            //     // parameters: {
            //     //     rol: this.parameters['rol'],
            //     //     dataFilter: _.extend({
            //     //         'rol': this.parameters['rol']
            //     //     }, this.parameters['dataFilter'])
            //     // }
            // });


            // Instance of Documents of Advice
            this.mentoringQuestionDocuments = new app.MentoringQuestionDocuments({
                el: this.$wrapperRenderSession.find('#wrap-documents'),
                model: this.model,
                parameters: {
                    //
                }
            });

            this.mentoringQuestionDocuments.render();
            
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

        // getFirstDataSessions: function(dataFilter, replace) {
        //     dataFilter || (dataFilter = {});
        //     replace || (replace = false);
        //     console.log('dataFilter',dataFilter);
        //     if(replace) {
        //         this.parameters.dataFilter = dataFilter;
        //     }else{
        //         _.extend( this.parameters.dataFilter, dataFilter );
        //     }

        //     this.mentoringSessionList.getFirstPage( {reset:true, data:_.clone(this.parameters.dataFilter)} );
        //     this.pageOld = this.mentoringSessionList.state.currentPage;
        // },



        // addOneSession: function (mentoringModel) {
        //     console.log("addSession");
        //     var view = new app.MentoringItemSessionList({
        //         model: mentoringModel,
        //         parameters: {
        //             //
        //         }
        //     });

        //     this.$wrapperData.append( view.render().el );

        //     // refresh plugins
        //     this.ready();
        // },

        onModifySession: function(e) {
            e.preventDefault(); 
            console.log("onModifySession");                         
            this.$('.body-session-content').html(this.templateDevelopmentSession(attributes));
            this.$el.find('.title-session').html(this.templateTitleSession({ list: true }));
        },

        onBackSession: function(e) {
            e.preventDefault();
            console.log("onBackSession");  
            this.$('#mentoring-process-main').html("");
            this.referenceView();
           
        },

        /**
         * Render all view of Sessions
         */

        addAllSession: function() {
            //this.$wrapperData.html('');
            //this.mentoringSessionList.forEach( this.addOneSession, this );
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
