/**
* Class CourseView extend of Backbone View
* @author TuProyecto || Desarrollador : @xindykatalina
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.VoteUserView = Backbone.View.extend({

        el: '.content-form-login',
        events: {
            'submit #form-user-vote': 'onSendUserVote'
        },
        parameters: {

        },

        /**
        * Constructor Method
        */
        initialize : function(opts) {

            // extends parameters
			if( opts.parameters !== undefined && _.isObject(opts.parameters) )
            this.parameters = $.extend({}, this.parameters, opts.parameters);

            _.bindAll(this, 'beforeRender', 'render', 'afterRender');

            var _this = this;
            this.render = _.wrap(this.render, function(render) {

                _this.trigger('beforeRender');

                render();

                _this.trigger('afterRender');

                return _this;
            });

            // Init Attribute
            this.$modalUserVote = $('#modal-user-vote');

            // Events Listener
            
            this.on( 'beforeRender', this.beforeRender );
            this.on( 'afterRender', this.afterRender );
        },

        /*
        * Render View Element
        */
        render: function() {
           this.$modalUserVote.foundation('reveal','open');
        },

        /**
        * Fires before of run render function
        */
        beforeRender: function () {
            // body...
        },

        /**
        * Fires after of run render function
        */
        afterRender: function () {
            
        },

        onSendUserVote: function(e) {
            e.preventDefault();
            data = window.Misc.formToJson(event.target);
            data.entity = this.parameters.entity;
            
            $.post(document.url + Route.route('api.voto.store'), data, function() {
                console.log('Enviado');
            });
        }
   });
})(jQuery, this, this.document);
