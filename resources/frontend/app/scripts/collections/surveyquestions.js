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
        url: function () {
            return window.Misc.urlFull( Route.route('encuesta.index') );
        },

        state: {
            firstPage: 1,
            pageSize: 5 //number of records to show by page
        },

        /**
        * Constructor Method
        */
        initialize : function(){
        },

        /**
        * order by
        */
        // comparator: function(question){

        //     // ordenamos por el atributo position
        //     if( question.get('posicion') )
        //         return question.get('posicion');
        // }
   });

})(this, this.document);
