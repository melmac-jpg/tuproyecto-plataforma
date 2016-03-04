/**
* Class TeamFormProjectView extends of Backbone View
* @author TuProyecto || Desarrolladora : @xindykatalina
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function  ($, window, document, undefined) {

    app.TeamFormProjectView = window.app.StepFormBaseView.extend({

        id: '#step-item-team-project',
        template: _.template( ($('#team-formproject-tpl').html() || '') ),
        templateInviteUser: _.template( ($('#invite-user-to-project-tpl').html() || '') ),
        formCreate: '#form-project-team-user',
        events: {
            'click .add-user-to-team': 'addUserToTeam'
        },
        parameters: {
            'modal-form': null,
            'carousel-form':null,
        },

        /**
        * Constructor Method
        */
        initialize: function (opts) {
            _.bindAll(this, 'beforeRender', 'render', 'afterRender', 'onInviteUser');
            // this.events[ 'submit '+ this.formCreate ] = 'onStore';
            _.extend(this.parameters, opts.parameters);

            //Initialize Attributes
            this.projectTeamList = new app.ProjectTeamList();
            this.$carouselForm = this.parameters['carousel-form'];
            this.$modalInvite = $('#modal-inside-form-base');
            this.configAlert = {
                'wrapper': this.parameters['modal-form'],
                'closeTime': 7000,
                'speedOpen': 500,
                'speedClose': 500
            };

            var _this = this; 
            this.render = _.wrap(this.render, function(render) { 

                _this.trigger('beforeRender');

                render(); 

                // _this.trigger('afterRender');

                return _this; 
            }); 

            //Events Listener
            this.listenTo( this.model, 'change', this.render );
            this.listenTo( this.model, 'request', this.loadSpinner );
            this.listenTo( this.model, 'sync', this.responseServer );
            this.on( 'beforeRender', this.beforeRender );
            this.on( 'afterRender', this.afterRender );

            $(document).off('submit', this.formCreate);
            $(document).on('submit', this.formCreate, this.onInviteUser);
        },

        /*
        * Render View Element
        */
        render: function() {

            var attributes = this.model.toJSON();

            this.$el.html( this.template(attributes) );

            //Init Attributes
            this.$listUsersTeam = this.$('#users-team-project');

            // Instance team project list
            this.teamProjectListView = new app.TeamProjectListView({
                el: this.$listUsersTeam,
                collection: this.projectTeamList,
                parameters: {
                    'modal-form': this.parameters['modal-form'],
                    'carousel-form': this.parameters['carousel-form']
                }
            });
            this.teamProjectListView.render();

            this.projectTeamList.fetch( {data: {codigo_proyecto: this.model.get('codigo_proyecto')}, reset:true} );
            return this;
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
        * fires libraries js and functions
        */
        ready: function  () {
            
            // trigger libraries

            // // trigger functions
            if( _.has($.fn, 'chosen') && typeof window.initComponent.chosenTrigger == 'function' )
                window.initComponent.chosenTrigger();

            if( typeof window.initComponent.initConfigForm == 'function' )
                window.initComponent.initConfigForm();
        },

        /**
        * add new user to the project team
        */
        addUserToTeam: function (e) {
            e.preventDefault();

            this.$modalInvite.dialog( "option", "title", "Invitar usuario" );
            this.$modalInvite.find('.content-modal').html( this.templateInviteUser({}) );
            this.$modalInvite.dialog('open');

            $( this.formCreate ).foundation('abide');

            if( typeof window.initComponent.initConfigForm == 'function' )
                window.initComponent.initConfigForm();
        },

        /**
        * event invite user
        */
        onInviteUser: function (e) {
            e.preventDefault();

            this.teamProjectListView.trigger('onCreate', e.target, { codigo_proyecto: this.model.get('id_proyecto')});
        }
    });
    
})(jQuery, this, this.document);