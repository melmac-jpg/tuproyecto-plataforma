/**
* Class GroupButtonActionsView extends of Backbone View
* @author TuProyecto || Desarrollador : @xindykatalina
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.GroupButtonActionsView = Backbone.View.extend({
        className: 'icons-connect',
        template: _.template( ($('#buttons-group-tpl').html() || '') ),
        events: {
            'click #link-join-group': 'onToJoin',
            'click .cancel-request-group': 'onToCancel'
        },
        parameters: {
            'statejoin': '',
            'url_proyecto': '',
            'codigo_proyecto': '',
            'wrapperTeamGroup': '',
            'projectTeamList': ''
        },
        
        /**
        * Constructor Method
        */
        initialize : function(opts) {

            if ( opts !== undefined && _.isObject(opts.parameters) ) {
                this.parameters = $.extend({},this.parameters, opts.parameters);
            };

            // this.projectTeamList = new app.ProjectTeamList();

            // Init Attributes
            this.configAlert = {
                'wrapper': '#main-wrap',
                'closeTime': 6000,
                'speedOpen': 500,
                'speedClose': 500
            };
       
            this.$modalBase = $('#modal-base-tp');

            // Events Listener
            this.listenTo( this.model, 'change', this.render );
            this.listenTo( this.model, 'request', this.loadSpinner );
            this.listenTo( this.model, 'sync', this.responseServer );

            this.render();
        },

        /*
        * Render View Element
        */
        render: function() {

            var attributes = this.model.toJSON();

            attributes.url_proyecto = this.parameters['url_proyecto'];
            attributes.nombre_categoria_clase_espacio = this.parameters['nombre_categoria_clase_espacio'];

            this.$el.html( this.template(attributes) );
            
            if( _.has($.fn, 'foundation') ) {
                $(document).foundation('dropdown', 'reflow');
            }

            this.$modalBase.find('.inner-title-modal').html( this.$('#link-join-call').attr('area-title') );

            return this;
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
        * Load spinner on the request
        */
        loadSpinner: function ( target, xhr, opts ) {
            window.Misc.setSpinner( this.$el );
        },

        /**
        * response of the server
        */
        responseServer: function ( model, resp, opts ) {
            // response success or error
            var text = resp.success ? '' : resp.errors,
            type = resp.success ? 'success' : 'alert';

            if( _.isObject( resp.errors ) ){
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
                'wrap': this.$el,
                'direct': true,
                'callback': (function (conf, re, _this) {
                    return function () {
                        if(!_.isUndefined(re.success)) {
                            if( !re.success ){
                                window.Misc.showAlertBox( conf );
                            }
                        }
                        if(re.success){
                            _this.groupTeamListView = new app.GroupTeamListView( {
                                    el: _this.parameters['wrapperTeamGroup'],
                                    collection: _this.parameters['projectTeamList'],
                                    parameters: {
                                        dataFilter: {
                                            type: 'project',
                                            'codigo_proyecto': _this.parameters['codigo_proyecto']
                                        }
                                   } 
                            } );
                            _this.groupTeamListView.render();
                            _this.groupTeamListView.trigger('getdata');
                        }
                    }
                })(this.configAlert, resp, this)
            });
        },

        /**
        * Event join to group
        */
        onToJoin: function (e) {

            e.preventDefault();

            if( window.Misc.checkSession(false) ) {
                var _this = this,
                    typeApply = _this.parameters['orientacion_clase_espacio'],
                    stuffToDo = {
                        1 : function() {
                            var data = { 
				                'codigo_proyecto': _this.parameters['codigo_proyecto'],
				                'statejoin': _this.model.get('statejoin'),
				                '_token': $('meta[name="csrf-token"]').attr('content') 
				            };
				            _this.model.save( data, {patch: true, wait:true} );
                        },

                        2 : function() {

                            // var joinToCompany = new app.JoinToCompanyGroupView( {model:_this.model} );
                            // joinToCompany.codigo_proyecto = _this.model.get('codigo_proyecto');

                            // _this.$modalBase.addClass('small');
                            // _this.$modalBase.find('.inner-title-modal').html( '¡Deseas unirte a este grupo!' );

                            // _this.$modalBase.find('.content-modal').html( joinToCompany.render().el );
                            // joinToCompany.ready();

                            // _this.$modalBase.foundation('reveal', 'open');
                        },

                        'default' : function() {
                        }
                    };

                if (stuffToDo[typeApply]) {
                    stuffToDo[typeApply]();
                } else {
                    stuffToDo['default']();
                }
            }else{
                this.$modalLogin.foundation('reveal','open');
            }

        },

        /**
        * Cancel group project
        */
        onToCancel: function (e) {

            e.preventDefault();

            var data = { 
                'codigo_proyecto': this.parameters['codigo_proyecto'],
                'statejoin': this.model.get('statejoin'), 
                'cancel_request': true, 
                '_token': $('meta[name="csrf-token"]').attr('content') 
            };

            this.model.save( data, {patch: true, wait:true} );
        }
        
    });

})(jQuery, this, this.document);