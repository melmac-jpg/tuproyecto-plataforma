/**
* Class FilterData extends of Backbone View
* @author TuProyecto || Desarrollador : @krobing
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.FilterData = Backbone.View.extend({

        className: 'block-filters-choice',
        events: {
            // 'change select.change-choice': 'onChoice',
            // 'change .check-filter': 'onChecked',
            // 'keyup .keyup-search': 'onSearchName',
            // 'click .clean-filters': 'onCleanFilters'
        },
        parameters: {
            nameForm: '',
            dataFilter: {},
            callBackFilter: null
        },

        /**
        * Constructor Method
        */
        initialize: function(opts){

            if(opts !== undefined && _.isObject(opts.parameters)){
                _.extend(this.parameters, opts.parameters);
            }

            //Init Attributes
            this.$formFilter = this.$( this.nameForm );

            // Events Listener
            // this.listenTo( this.collection, 'add', this.addOne );
            this.listenTo( this.collection, 'reset', this.render );
            this.listenTo( this.collection, 'sync', this.responseServer );
        },

        /*
        * Render View Element
        */
        render: function () {

            $(this.el).off();
            this.delegateEvents({
                'change select.change-choice': 'onChoice',
                'change .check-filter': 'onChecked',
                'keyup .keyup-search': 'onSearchName',
                'click .clean-filters': 'onCleanFilters'
            });

            return this;
        },

        // response server
        responseServer: function (target, resp, opts) {

            this.$formFilter.find(':submit').removeClass('disabled');
        },

        /**
        * change options on selects
        */
        onChoice: function (e) {

           var $formFilter = $(e.currentTarget).parents('form');

            this.filter( $formFilter );
        },

        /**
        * change checked option filters
        */
        onChecked: function (e) {

            var $formFilter = $(e.currentTarget).parents('form'),
                $check = $(e.target);
                replaces = {};

            replaces[ $check.attr('name') ] = $check.prop('checked');

            this.filter( $formFilter, replaces);
        },

        /**
        * with each key up filter
        */
        onSearchName: function (e) {

            var $formFilter = $(e.currentTarget).parents('form');

            this.filter( $formFilter );
        },

        /**
        * clean data filters
        */
        onCleanFilters: function (e){

            e.preventDefault();
            var $formFilter = $(e.currentTarget).parents('form');

            $formFilter[0].reset();

            this.filter( $formFilter, 'reset' );
        }
        ,

        /**
        * filter form data
        * @param Object|jQuery $formFilter
        */
        filter: function ($formFilter, replaces) {

            replaces || (replaces = {});

            var _this = this,
                data = window.Misc.formToJson( $formFilter );

            // replace data attributes
            if( _.isObject(replaces) ) {
                _.each(replaces, function (value, key) {
                    if( value == false )
                        data[ key ] = '';
                });
            }else if( replaces.toLowerCase() == 'reset' ) {
                this.parameters.dataFilter = {};
            }

            // extend dataFilter
            _.extend(this.parameters.dataFilter, data);

            // delete form token
            if( ({}).hasOwnProperty.call(this.parameters.dataFilter, '_token') ) {
                delete this.parameters.dataFilter['_token'];
            }

            // detele empty params
            _.each(_this.parameters.dataFilter, function (value, key) {

                if( value == '' || value === null || value === undefined ) {
                    delete _this.parameters.dataFilter[key];
                }
            });


            $formFilter.find(':submit').addClass('disabled');

            if( typeof this.parameters.callBackFilter == 'function' ) {
                this.parameters.callBackFilter.call(null, this.parameters.dataFilter );

            }else {

                if( Backbone.PageableCollection !== undefined && this.collection instanceof Backbone.PageableCollection ) {
                    this.collection.getFirstPage( {reset:true, data:this.parameters.dataFilter} );
                    return;
                }

                this.collection.fetch(this.parameters.dataFilter, {reset:true, wait:true});
            }
        }
    });

})(jQuery, this, this.document);
