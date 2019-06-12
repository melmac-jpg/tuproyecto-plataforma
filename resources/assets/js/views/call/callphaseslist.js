/**
 * Class CallPhasesListView extends of Backbone View
 * @author TuProyecto || Desarrollador : @dortegon
 * @link http://TuProyecto.com
 */

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.CallPhasesListView = Backbone.View.extend({
        el:'content-resources-call',
        template: _.template( ($('#item-phases-tpl').html() || '') ),
        events: {
            //
        },
        parameters: {
            dataFilter: {}
        },

        /**
         * Constructor Method
         */
        initialize : function(opts) {
            console.log('Intitialize callphaselist!');
            // extends parameters
            if( opts.parameters !== undefined && _.isObject(opts.parameters) )
                this.parameters = $.extend({}, this.parameters, opts.parameters);

            this.configAlert = {
                'wrapper': '#main-wrap',
                'closeTime': 20000,
                'speedOpen': 500,
                'speedClose': 500
            };

            // Collection phases
            // this.collection.comparator = 'orden_fase';

            // Events Listener
            this.listenTo( this.collection, 'change', this.render );
            this.listenTo( this.collection, 'add', this.addPhase );
            this.listenTo( this.collection, 'reset', this.addAll );
            this.listenTo( this.collection, 'request', this.loadSpinner );
            this.listenTo( this.collection, 'sync', this.responseServer);

            // Events Listener custome
            this.on( 'beforeRender', this.beforeRender );
            this.on( 'afterRender', this.afterRender );

        },

        /*
        * Render View Element
        */
        render: function() {
            // Reference to elements
            this.$wrapperPhases = this.$('#nestable');
        },

        /**
         * fires libraries js and functions
         */
        ready: function () {
            if( typeof window.initComponent.configNestable == 'function' ){
                window.initComponent.configNestable();
            }

            if( typeof window.initComponent.validateForm == 'function' ){
                window.initComponent.validateForm();
            }

            if( typeof window.initComponent.configEllipsis == 'function' ){
                window.initComponent.configEllipsis();
            }
        },

        /**
         * Render view comment by model
         * @param Object phase Model instance
         */
        addPhase: function (phase) {

            var view = new app.CallPhasesItemView({
                model: phase,
                parameters: _.extend(this.parameters, {
                    template: 'templatePhases',
                    data: {
                        action: false
                    }
                })
            });

            this.$wrapperPhases.find('ol').append( view.render().el );

        },

        /**
         * Render view comment by model
         * @param Object phase Model instance
         */
        addPhaseResource: function (phaseResource) {

            var view = new app.CallPhasesItemView({
                model: phase,
                parameters: _.extend(this.parameters, {
                    template: 'templatePhases',
                    data: {
                        action: false
                    }
                })
            });

            this.$wrapperPhases.find('ol').append( view.render().el );

        },

        /**
         * Render all view Course of the collection
         */
        addAll: function () {
            this.$wrapperPhases.html('');
            this.collection.forEach( this.addPhase, this );
        },

        /**
         * Load spinner on the request
         */
        loadSpinner: function () {
            window.Misc.setSpinner( this.$wrapperPhases );
        },

        /**
         * response of the server
         */
        responseServer: function ( model, resp, opts ) {

            //complete proccess
            window.Misc.removeSpinner({
                'wrap': this.$el,
                'direct': false
            });
        },

        /*
        * Change position
        */
        onGetNestable: function (e) {
            var _this = this,
                sortedItems = $(e.target).nestable('serialize');

            _.each(sortedItems, function (sortItem, indx) {
                sortItem.orden_fase = indx + 1;
            });

            $.post( window.Misc.urlFull( Route.route('convocatoria.fase.orden') ), {
                '_token': $('meta[name=csrf-token]').attr('content'),
                data: sortedItems
            }).success( function (resp){

                window.Misc.removeSpinner({
                    wrap: _this.$el,
                    direct: false
                });

                //complete proccess
                if( resp.success !== undefined ) {
                    if( resp.success ){
                        window.Misc.showAlertBox({
                            text: resp.message,
                            type: 'success',
                            closeTime: 5000
                        });

                        // Sort new collection
                        _this.collection.set(sortedItems, {merge:true, add:false, remove:false});
                    }else {
                        window.Misc.showAlertBox({
                            text: resp.errors,
                            type: 'alert',
                            closeTime: 5000
                        });

                        // Sort initial collection
                        _this.addAll();
                    }
                }
            });
        },

    });

})(jQuery, this, this.document);
