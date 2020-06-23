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
        templateSessionContent: _.template( ($('#session-content-tpl').html() || '') ),
        templateNotResultSessions: _.template( ($('#not-result-sessions-calendar-tpl').html() || '') ),
        events: {
            'click .modify__Session': 'onModifySession',
            'click .cancel__Session': 'onCancelSesion',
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
            this.$noResults = this.$('.no-results-filter');

            this.discussionList = new app.DiscussionList();

            this.mentoringSessionList = new app.MentoringSessionList();

            this.listenTo( this.model, 'change', this.render );
            this.listenTo( this.model, 'request', this.loadSpinner );
            this.listenTo( this.model, 'sync', this.responseServer );
            this.listenTo( this.mentoringSessionList, 'add', this.addOneSession );
            this.listenTo( this.mentoringSessionList, 'reset', this.addAllSession );
            this.listenTo( this.mentoringSessionList, 'request', this.loadSpinner );
            this.listenTo( this.mentoringSessionList, 'sync', this.responseServer );
            this.listenTo( this.mentoringSessionList, 'remove', this.responseItemDelete );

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
            console.log('processmentorData', attributes);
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
                    //
                }
            });

            this.mentoringSessions.render();

            // Instance of Discucion component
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

            if (attributes.sessions.total_entries > 0) {
                // Instance of Documents of Advice
                this.mentoringQuestionDocuments = new app.MentoringQuestionDocuments({
                    el: this.$wrapperRenderSession.find('#wrap-documents'),
                    model: this.model,
                    parameters: {
                        //
                    }
                });

                this.mentoringQuestionDocuments.render();
            } else {
                this.noResultsAttached();
            }
        },

        noResultsAttached: function() {
            var attributes = this.model.toJSON();

            this.$wrapperRenderSession.find('#wrap-documents').html( this.templateNotResultSessions(attributes) );
        },

        onConclude: function(e) {
            e.preventDefault();

            var _this = this,
                data = {
                    action: 'conclude'
                };

            this.acceptSendConfirm = new app.ConfirmWindow({
                model: _this.model,
                parameters: {
                    template: _.template($("#mentoring-end-confirm-tpl").html() || ""),
                    titleConfirm: "¿ Está seguro de finalizar la mentoría ?",
                    onConfirm: function () {
                        _this.model.save(data, {patch: true, wait: true,
                            success: function (model, resp) {
                                // response success or error
                                var text = resp.success ? resp.message : resp.errors,
                                    type = resp.success ? 'success' : 'alert';

                                if( _.isObject(resp.errors) ){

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
                                _.extend( _this.configAlert, config );

                                Backbone.history.navigate(Route.route('mentoria.preguntas.evaluacion.mentor.create', {
                                    user: _this.model.get('codigo_asesoria') } ), { trigger:true });
                            }
                        });
                    }
                }
            });

            this.acceptSendConfirm.render();
        },

        onAccept: function(e) {
            e.preventDefault();

            var _this = this,
                data = {
                    action: 'accept'
                };

            this.acceptSendConfirm = new app.ConfirmWindow({
                model: _this.model,
                parameters: {
                    template: _.template($("#mentoring-accept-confirm-tpl").html() || ""),
                    titleConfirm: "¿ Está seguro de aceptar la mentoría ?",
                    onConfirm: function () {
                        _this.model.save(data, {patch: true, wait: true,
                            success: function (model, resp) {
                                // response success or error
                                var text = resp.success ? resp.message : resp.errors,
                                    type = resp.success ? 'success' : 'alert';

                                if( _.isObject(resp.errors) ){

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
                                _.extend( _this.configAlert, config );

                                Backbone.history.navigate(Route.route('mentoria.preguntas.evaluacion.mentor.create', {
                                    user: _this.model.get('codigo_asesoria') } ), { trigger:true });
                            }
                        });
                    }
                }
            });

            this.acceptSendConfirm.render();
        },

        onRefuse: function(e) {
            e.preventDefault();

            var _this = this,
                data = {
                    action: 'refuse'
                };

            this.acceptSendConfirm = new app.ConfirmWindow({
                model: _this.model,
                parameters: {
                    template: _.template($("#mentoring-refuse-confirm-tpl").html() || ""),
                    titleConfirm: "¿ Está seguro de rechazar la mentoría ?",
                    onConfirm: function () {
                        _this.model.save(data, {patch: true, wait: true,
                            success: function (model, resp) {
                                // response success or error
                                var text = resp.success ? resp.message : resp.errors,
                                    type = resp.success ? 'success' : 'alert';

                                if( _.isObject(resp.errors) ){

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
                                _.extend( _this.configAlert, config );

                                Backbone.history.navigate(Route.route('mentoria.preguntas.evaluacion.mentor.create', {
                                    user: _this.model.get('codigo_asesoria') } ), { trigger:true });
                            }
                        });
                    }
                }
            });

            this.acceptSendConfirm.render();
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

        onModifySession: function(e) {
            e.preventDefault();
            e.stopPropagation();
            var id = $(e.currentTarget).data('id') || null;
            var mentoringSessionModel = this.mentoringSessionList.findWhere({id_mentoria: id});
            var attributes = mentoringSessionModel.toJSON() || {};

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
            var mentoringSessionModel = this.mentoringSessionList.findWhere({id_mentoria: id});

            if(typeof mentoringSessionModel !== 'undefined' &&  mentoringSessionModel instanceof Backbone.Model )
            {
                console.log("onCancel", mentoringSessionModel.toJSON());
                this.confirmRemove = new app.ConfirmRemoveMentoringView({
                    model:  mentoringSessionModel ,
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
