/**
* Class RequirementUserProfileView extend of Backbone View
* @author TuProyecto || Desarrollador : @xindykatalina
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.RequirementUserProfileView = Backbone.View.extend({

        // tagName: 'li',
        template: _.template( ($('#requirement-profile-user').html() || '') ),
        events: {
        },

        /**
        * Constructor Method
        */
        initialize: function(){
            
            //Init Attributes
            this.reasonList = new app.UserReasonList();
            this.educationList = new app.UserEducationList();
            this.specialitiesList = new app.UserSpecialitiesList();
            this.interestsList = new app.UserInterestsList();

            // Events Listener
            this.listenTo( this.model, "change", this.render );

        },

        /*
        * Render View Element 
        */
        render: function(){

            var attributes = this.model.toJSON();
            this.$el.html( this.template(attributes) );
            
            // overwrite model id attribute
            if( this.model.changed.codigo_usuario !== undefined ) { 
                // Overwrite id attribute of the model
                this.model.idAttribute = 'codigo_usuario';
                this.model.set({'codigo_usuario': this.model.get('codigo_usuario')},{'silent':true});
            }

            // Instance views tabs content
            this.referenceToViews();
            return this;
        },

        /**
        * reference to instande views
        */
        referenceToViews: function () {

            var _this = this;

            if(window.Misc.checkSession(false)) {

                // if id attribute has changed
                if( this.model.hasChanged('id') ){
                     // Instance edit profile view
                    this.editProfile = new app.UserEditProfile({
                        el: '#calls-content',
                        model: this.model,
                        parameters: {
                            'reasonsList': this.reasonList,
                            'educationList': this.educationList,
                            'specialitiesList': this.specialitiesList,
                            'interestsList': this.interestsList
                        }
                    });

                    // Education
                    this.educationList.fetch({
                        data: {codigo_usuario: this.model.get('codigo_usuario')},
                        reset: true
                    });

                    // Reason
                    this.reasonList.fetch({
                        data: {codigo_usuario: this.model.get('codigo_usuario')},
                        reset: true
                    });


                    // Specialities
                    this.specialitiesList.fetch({
                        data: {codigo_usuario: this.model.get('codigo_usuario')},
                        reset: true
                    });

                    // Interests
                    this.interestsList.fetch({
                        data: {codigo_usuario: this.model.get('codigo_usuario')},
                        reset: true
                    });
                }

                if( this.editProfile )
                    this.editProfile.render();
            }
        }
    });

})(jQuery, this, this.document);