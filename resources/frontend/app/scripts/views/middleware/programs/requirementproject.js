/**
* Class RequirementProjectView extend of Backbone View
* @author TuProyecto || Desarrollador : @xindykatalina
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.RequirementProjectView = Backbone.View.extend({

        template: _.template( ($('#requirement-project').html() || '') ),
        events: {
        },

        /**
        * Constructor Method
        */
        initialize: function(){
            //Init Attributes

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
            if( this.model.changed.url_proyecto !== undefined ) { 
                // Overwrite id attribute of the model
                this.model.idAttribute = 'url_proyecto';
                this.model.set({'url_proyecto': this.model.get('url_proyecto')},{'silent':true});
            }

            // Instance views tabs content
            this.referenceToViews();

            return this;
        },

        referenceToViews: function(){

            var _this = this;

            if(window.Misc.checkSession(false)) {
             

                // if id attribute has changed
                // if( this.model.hasChanged('id') ){

                     // Instance edit profile view
                    this.editProject = new app.EditProject({
                        el: '#calls-content',
                        model: this.model,
                        parameters: {
                            // 
                        }
                    });
                // }

                if( this.editProject )
                    this.editProject.render();
            }
        }
    });

})(jQuery, this, this.document);