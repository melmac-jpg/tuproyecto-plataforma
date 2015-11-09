/**
* Class TeamProjectItemView extend of Backbone View
* @author TuProyecto || Desarrolladora : @xindykatalina
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.TeamProjectItemView = Backbone.View.extend({
        // el: '#modal-confirm-remove-user-team',
        tagName: 'li',
        template: _.template( ($('#team-project-item-list-tpl').html() || '') ),
        events: {
            'click .close-chip-info': 'onHide'
        },

        /**
        * Constructor Method
        */
        initialize: function(){
            //Init Attributes
            this.$wrapperUsersTeam = $('#users-team-project');
            // Events Listener
            this.listenTo( this.model, "change", this.render );
            this.listenTo( this.model, 'destroy', this.remove );
            this.listenTo( this.model, 'sync', this.responseServer );
        },

        /*
        * Render View Element
        */
        render: function(){
            
            var attributes = this.model.toJSON();
            this.$el.html( this.template(attributes) );
            // this.$el.find('.content-modal').html( this.template(attributes) );
            
            return this;
        },

        /**
        * hides wall post
        */
        onHide: function (e) {
            e.preventDefault();
            this.model.destroy({data: { 'codigo_usuario': this.model.get('codigo_usuario'), 
                'codigo_proyecto': this.model.get('codigo_proyecto'), 
                '_token': $('meta[name="csrf-token"]').attr('content') }, processData: true, wait: true });
        },

        /*
        * Remove View Element
        */
        remove: function(){

            var _this = this;
            this.$el.fadeOut('normal', function (){
                _this.$el.remove();
            });
        },

        /**
        * response of the server
        */
        responseServer: function (target, resp, opts) {
            // response success or error
            var text = !resp.success ? resp.errors: '',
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
            _.extend( this.configAlert, config );

            //complete proccess
            window.Misc.removeSpinner({
                'wrap': this.$wrapperUsersTeam,
                'direct': false,
                'callback': (function (conf, re, $wrap) {
                    return function () {
                        
                        if( !re.success )
                            window.Misc.showAlertBox( conf );

                        if( re.success ){
                            window.app.AppRouter.urlMetaDataModel.destroy();
                        }
                    }
                })(this.configAlert, resp, this.$wrapperUsersTeam)
            });
        }
    });

})(jQuery, this, this.document);