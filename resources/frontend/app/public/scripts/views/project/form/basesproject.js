/**
* Class BasesFormProjectView extend of Backbone View
* @author TuProyecto || Desarrollador : @krobing
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function  ($, window, document, undefined) {

    app.BasesFormProjectView = window.app.StepFormBaseView.extend({

        template: _.template( ($('#bases-formproject-tpl').html() || '') ),
        formCreate: '#form-project-bases',

        // /**
        // * Constructor Method
        // */
        // initialize: function () {
        //     //Initialize Attributes

        //     //Events Listener
        // },

        /*
        * Render View Element
        */
        render: function () {

            var attributes = this.model.toJSON();
            // console.log( attributes );
            this.$el.html( this.template(attributes) );

            //Init Attributes
            this.$formCreate = this.$( this.formCreate );
            this.$tags_project = this.$('#tags_project');

            return this.el;
        },

        /**
        * fires libraries js
        */
        ready: function () {
            // trigger libraries
            if( _.has($.fn, 'foundation') ){
                this.$el.foundation('abide');
            }

            if( _.has($.fn, 'chosen') && typeof window.initComponent.chosenTrigger == 'function' )
                window.initComponent.chosenTrigger();

            // trigger functions
            // this.renderTagsPost();
            if( typeof window.initComponent.initConfigForm == 'function' )
                window.initComponent.initConfigForm();
        },

        /**
        * Init Tags Input
        */
        renderTagsPost: function () {
            this.$tags_project.tagsInput({

                'autocomplete_url': document.url + Route.route('tag.index'),
                'autocomplete': { selectFirst:true, width:'300px', autoFill:true },
                'height': 'auto',
                'width': '100%',
                'interactive': true,
                'defaultText': 'Seleccione tags',
                // 'onAddTag':callback_function,
                // 'onRemoveTag':callback_function,
                // 'onChange' : callback_function,
                'removeWithBackspace' : true,
                'minChars' : 1,
                // 'maxChars' : 0, //if not provided there is no limit,
                'placeholderColor' : '#666666'
            });
        }
    });
    
})(jQuery, this, this.document);