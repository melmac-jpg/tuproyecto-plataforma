/**
* Class ProcessMentor extends of Backbone View
* @author TuProyecto || Desarrollador : @rfigueredo 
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
        templateSessionProcessList: _.template( ($('#mentoring-sessions-process-list-tpl').html() || '') ),
        templateTaskItem: _.template( ($('#mentoring-task-session-item-tpl').html() || '') ),
        templateSessionContent: _.template( ($('#session-content-tpl').html() || '') ),
        events: {
            'click .modify__Session': 'onModifySession',
            'click .cancel__Session': 'onCancelSesion',
            'click .back__Tosession': 'onBackSession',
            'click .conclude__Mentoring' : 'onConclude',
            'click .accept__Mentoring': 'onAccept',
            'click .refuse__Mentoring': 'onRefuse',
            'click .add-mentoring-task-session': 'onAddTask',
            'keypress #mentoring-task-session': 'onAddTask',
            'click .remove-agreement': 'onRemoveTask',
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
            _.bindAll(this, 'beforeRender', 'render', 'afterRender', 
            'onBackSession', 'addAllSession', 'addOneSession', 'onCancelSesion',
            'responseItemDelete', 'responseServer', 'loadSpinner');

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

            
           
            this.$wrapperData = this.$('.body-session-content');

            this.discussionList = new app.DiscussionList();
            
            this.mentoringSessionList = new app.MentoringSessionList();

            this.mentoringSessionModel =   new app.MentoringModel
          
            
            this.listenTo( this.model, 'change', this.render );
            this.listenTo( this.model, 'request', this.loadSpinner );
            this.listenTo( this.model, 'sync', this.responseServer );
            this.listenTo( this.mentoringSessionList, 'add', this.addOneSession );
            this.listenTo( this.mentoringSessionList, 'reset', this.addAllSession );
            this.listenTo( this.mentoringSessionList, 'request', this.loadSpinner );
            this.listenTo( this.mentoringSessionList, 'sync', this.responseServer );
            this.listenTo( this.mentoringSessionList, 'remove', this.responseItemDelete );
          
            
            console.log("initList",  this.mentoringSessionList);
        },

        /*
        * Render View Element
        */
        render: function() {
            var attributes = {};
            // attributes['tab'] = 'process';
           
            var attributes = this.model.toJSON();
            this.$wrapperRenderSession = this.$('#mentoring-session');

            console.log('processmentorData', attributes);
            console.log('sessionslist', this.mentoringSessionList.toJSON());
            console.log('parameters',this.parameters);
            
            this.$wrapperRenderSession.html( this.template(attributes) );
            this.$wrapperBodySesion = this.$('.body-session-content');
            
            this.mentoringSessionList.fetch({reset:true});
            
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
       
    
           
             // Reference to view mentoring sessions
            if ( this.mentoringSessions instanceof Backbone.View ){
                this.mentoringSessions.stopListening();
                this.mentoringSessions.undelegateEvents();
                this.mentoringSessions.remove();
            }

            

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

            var attributes = {
                action: 'accept'
            }

            this.model.save(attributes, { wait: true, success: function(model, resp) {
               console.log('Accept success');
            } });
        },

        onRefuse: function(e) {
            e.preventDefault();

            var attributes = {
                action: 'refuse'
            }

            this.model.save(attributes, { wait: true, success: function(model, resp) {
               console.log('Refuse success');
            } });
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



        addOneSession: function (mentoringModel) {
            console.log("addSession");

            console.log("mentoringModel", mentoringModel);
            var view = new app.MentoringSessionListItemView({
                model: mentoringModel,
                parameters: {
                    //rol: this.parameters['rol']
                }
            });
            this.$('.body-session-content').append( view.render().el );

           // this.$wrapperData.append( view.render().el );

            // // refresh plugins
            // this.ready();
        },

        addOneTask: function (taskModel) {
            console.log("addTask", taskModel);

       
        
            var listTaskWrapper = this.$('.body-session-content').find('#mentoring-task-session-list');
            listTaskWrapper.append(this.templateTaskItem(data));

        },

        onModifySession: function(e) {
            e.preventDefault(); 
            e.stopPropagation();
            var id = $(e.currentTarget).data('id') || null;
            this.mentoringSessionModel.resetAttrs();
            this.mentoringSessionModel = this.mentoringSessionList.findWhere({id_mentoria: id});     
            var attributes =  this.mentoringSessionModel.toJSON() || {};
        
            this.$('.body-session-content').html(this.templateDevelopmentSession(attributes));
            this.$el.find('.title-session').html(this.templateTitleSession({ list: true }));
        },

        /**
        * destroy Mentoring
        */
        onCancelSesion: function (e) {

            e.preventDefault(); 
            e.stopPropagation();
            var id = $(e.currentTarget).data('id') || null;
            console.log('id', id);
            this.mentoringSessionModel = this.mentoringSessionList.findWhere({id_mentoria: id});     
            
            if(typeof  this.mentoringSessionModel !== 'undefined' &&   this.mentoringSessionModel instanceof Backbone.Model )
            {
                console.log("onCancel",  this.mentoringSessionModel.toJSON());
                this.confirmRemove = new app.ConfirmRemoveMentoringView({
                    model:   this.mentoringSessionModel ,
                    parameters: {
                    'titleConfirm' : '¿Estás seguro que quieres cancelar esta mentoría?'
                    }
                });
                
                this.confirmRemove.render();
            }
            
         },

        onBackSession: function(e) {
            e.preventDefault();
            console.log("onBackSession");  
            this.$('.body-session-content').html("");
            this.$el.find('.title-session').html(this.templateTitleSession({ list: false }));
            console.log('beforeReset',this.mentoringSessionList.toJSON() );
            this.mentoringSessionList.reset(this.mentoringSessionList.toJSON());
            this.mentoringSessionModel.resetAttrs();
            console.log('afterReset',this.mentoringSessionList.toJSON() );
           
        },

        /**
         * Render all view of Sessions
         */

        addAllSession: function() {
            //this.$wrapperData.html('');
            this.$('.body-session-content').html('');
            
            this.mentoringSessionList.forEach( this.addOneSession, this );
            this.$el.find('.title-session').html(this.templateTitleSession({ list: false }));
            
     
        },

          /**
        * add a new target to the adviser schedule 
        */
       onAddTask: function (e) {
        var codeKey = e.keyCode || e.which;

        if( e.type == 'keypress' ){
            if( codeKey !== 13 )
                return;
        }else{
            e.preventDefault();
        }

        var listTaskWrapper = this.$('.body-session-content').find('#mentoring-task-session-list');
        var $fieldTaskInput =  this.$('.body-session-content').find('#mentoring-task-session'); 
       
        var fieldTask = $fieldTaskInput.val() || '';
            fieldTask = fieldTask.trim();
        
        if( fieldTask.length ){
         
                
            var taskModel = new app.MentoringTaskModel({
                descripcion_tarea_mentoria: fieldTask,
                codigo_mentoria: this.mentoringSessionModel.get('codigo_mentoria')
            }); 
            taskModel.save();
            listTaskWrapper.append(this.templateTaskItem(taskModel.toJSON()));
            $fieldTaskInput.val('');
        }



        if( codeKey === 13 ) return false;
    },

    /**
    * add a new target to the adviser schedule 
    */
    onRemoveTask: function (e) {
        e.preventDefault();

        $(e.target).parents('li').remove();
    },


        loadSpinner: function(target, xhr, opts) {
            window.Misc.setSpinner( this.$el );
        },

         /**
        * response of the server item delete
        */
       responseItemDelete: function (model, resp, opts) {
            //complete proccess
            window.Misc.removeSpinner({
                'wrap': this.$el,
                'direct': false
            });
        },

        responseServer: function(target, resp, opts) {

            if( !target.length && target instanceof Backbone.Collection )
                this.$noResults.fadeIn('fast');

  
            window.Misc.removeSpinner({
                'wrap': this.$el,
                'direct': false
            });
        }

   });

})(jQuery, this, this.document);
