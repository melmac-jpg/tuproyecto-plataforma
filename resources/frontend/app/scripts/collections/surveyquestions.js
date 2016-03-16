/**
* Class surveyQuestionsList extends of Backbone Collection
* @author TuProyecto || Desarrollador : @krobing
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function (window, document, undefined) {

    app.surveyQuestionsList = Backbone.PageableCollection.extend({

        mode: 'client',
        url: null,

        state: {
            firstPage: 0,
            pageSize: 15//number of records to show by page
        },

        queryParams: {
            totalPages: null,
            totalRecords: null,
            pageSize: "limit",
            currentPage: null,
            offset: function () { return this.state.currentPage * this.state.pageSize; }
        },

        /**
        * Constructor Method
        */
        initialize : function(){
        },

        /**
        * order by
        */
        comparator: function(question){

            // ordenamos por el atributo position
            if( question.get('posicion') )
                return question.get('posicion');
        }
   });

})(this, this.document);
