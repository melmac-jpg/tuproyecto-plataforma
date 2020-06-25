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
            'click .remove-mentoring-task-session': 'onRemoveTask',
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

            this.confCollection = { reset: true, data: {} };
           
            this.$wrapperData = this.$('.body-session-content');
            this.listTaskWrapper = this.$('.body-session-content').find('#mentoring-task-session-list');

            this.discussionList = new app.DiscussionList();
            
            this.mentoringSessionList = new app.MentoringSessionList();
            this.mentoringTaskList = new app.MentoringTaskList();



            this.mentoringSessionModel =   new app.MentoringModel
          
            
            this.listenTo( this.model, 'change', this.render );
            this.listenTo( this.model, 'request', this.loadSpinner );
            this.listenTo( this.model, 'sync', this.responseServer );
            this.listenTo( this.mentoringSessionList, 'add', this.addOneSession );
            this.listenTo( this.mentoringSessionList, 'reset', this.addAllSession );
            this.listenTo( this.mentoringSessionList, 'request', this.loadSpinner );
            this.listenTo( this.mentoringSessionList, 'sync', this.responseServer );
            this.listenTo( this.mentoringSessionList, 'remove', this.responseItemDelete );
            this.listenTo( this.mentoringTaskList, 'add', this.addOneTask );
            this.listenTo( this.mentoringTaskList, 'reset', this.addAllTask );
            this.listenTo( this.mentoringTaskList, 'request', this.loadSpinner );
            this.listenTo( this.mentoringTaskList, 'sync', this.responseServer );
            this.listenTo( this.mentoringTaskList, 'remove', this.responseItemDelete );
          
            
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

            
            
        },

        onConclude: function(e) {
            e.preventDefault();
            
                var conf = {
                    text: 'La solicitud de asesoría no se ha aprobado.',
                    type: 'alert'
                };
                confAlert = $.extend({}, this.configAlert, conf);
                window.Misc.showAlertBox( confAlert );

            var attributes = {
                action: 'conclude'
            }

            this.model.save(attributes, { wait: true, success: function(model, resp) {
               console.log('Conclude success');
            } });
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



        addOneSession: function (mentoringModel) {
            console.log("addSession");

            console.log("mentoringModel", mentoringModel);
            
            if ( view instanceof Backbone.View ){
                view.stopListening();
                view.undelegateEvents();
                view.remove();
            }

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
            
            this.listTaskWrapper = this.$('.body-session-content').find('#mentoring-task-session-list');
            this.listTaskWrapper.append(this.templateTaskItem(taskModel.toJSON()));

        },

        onModifySession: function(e) {
            e.preventDefault(); 
            e.stopPropagation();
            _this = this;
            this.mentoringTaskList.reset();
            this.listTaskWrapper.html("");
            var id = $(e.target).data('id') || null;
            this.mentoringSessionModel.clear({silent:true});
            this.mentoringSessionModel = this.mentoringSessionList.findWhere({id_mentoria: id});     
            
            var attributes =  this.mentoringSessionModel.toJSON() || {};

            /* if was passed mentoring code */
            if( !_.isUndefined(attributes.codigo_mentoria) && !_.isNull(attributes.codigo_mentoria) )
            {
                this.confCollection.data.codigo_mentoria = attributes.codigo_mentoria;
                this.mentoringTaskList.fetch( this.confCollection,{success: function(model, response) {
                    attributes.tareas = _this.mentoringTaskList.toJSON();
                    console.log("onModifySession2", attributes);
                    _this.$('.body-session-content').html(_this.templateDevelopmentSession(attributes));
                    _this.$el.find('.title-session').html(_this.templateTitleSession({ list: true }));
                } } );
                
            }
                

            console.log("onModifySession", attributes);
                this.$('.body-session-content').html(this.templateDevelopmentSession(attributes));
                this.$el.find('.title-session').html(this.templateTitleSession({ list: true }));
        },

        /**
        * destroy Mentoring
        */
        onCancelSesion: function (e) {

            e.preventDefault(); 
            e.stopImmediatePropagation();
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
            e.stopImmediatePropagation();
            console.log("onBackSession");  
            this.$('.body-session-content').html("");
            this.$el.find('.title-session').html(this.templateTitleSession({ list: false }));
            console.log('beforeReset',this.mentoringSessionList.toJSON() );
            this.mentoringSessionList.reset(this.mentoringSessionList.toJSON());
          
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
         * Render all view of Sessions
         */

        addAllTask: function() {
            this.listTaskWrapper.html("");
            this.mentoringTaskList.forEach( this.addOneTask, this ); 
     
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

        this.listTaskWrapper = this.$('.body-session-content').find('#mentoring-task-session-list');
        var $fieldTaskInput =  this.$('.body-session-content').find('#mentoring-task-session'); 
       
        var fieldTask = $fieldTaskInput.val() || '';
            fieldTask = fieldTask.trim();
        
        if( fieldTask.length ){
         
                
            var taskModel = new app.MentoringTaskModel({
                descripcion_tarea_mentoria: fieldTask,
                codigo_mentoria: this.mentoringSessionModel.get('codigo_mentoria')
            }); 
            taskModel.save();
            this.listTaskWrapper.append(this.templateTaskItem(taskModel.toJSON()));
            $fieldTaskInput.val('');
        }



        if( codeKey === 13 ) return false;
    },

    /**
    * add a new target to the adviser schedule 
    */
    onRemoveTask: function (e) {
            e.preventDefault();
            e.stopImmediatePropagation();
            var id = $(e.currentTarget).data('id') || null;
            var li =   $(e.target).parents('li');
            console.log('onRemoveTask', this.mentoringTaskList.toJSON());

            var taskModel = this.mentoringTaskList.findWhere({item: id});    
            
           
            
            if(typeof taskModel !== 'undefined' &&  taskModel instanceof Backbone.Model )
            {
                console.log("onRemoveTask",  taskModel.toJSON());

                taskModel.destroy({
                    processData: true,
                    wait: true,
                    data: {
                        '_token': $('meta[name="csrf-token"]').attr('content'),
                        'codigo_tarea_mentoria': taskModel.get('codigo_tarea_mentoria')
                    }
                   });
                   
                   li.remove();

            } else {
                    li.remove();
                }
        },
         

    loadSpinner: function(target, xhr, opts) {
        window.Misc.setSpinner( this.$el );
    },

        /**
    * response of the server item delete
    */
    responseItemDelete: function (model, resp, opts) {
        //complete proccess
        console.log();
        window.Misc.removeSpinner({
            'wrap': this.$el,
            'direct': false
        });
    },

    responseServer: function(target, resp, opts) {

        if( !target.length && target instanceof Backbone.Collection && ! _.isUndefined(this.$noResults) )
            this.$noResults.fadeIn('fast');


        window.Misc.removeSpinner({
            'wrap': this.$el,
            'direct': false
        });
    }

   });

})(jQuery, this, this.document);
