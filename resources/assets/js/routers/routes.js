/**
* Class AppRouter  of Backbone Router
* @author TuProyecto || Desarrollador : @krobing
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

<<<<<<< HEAD
    app.AppRouter = new( Backbone.Router.extend({
        routes : {
            'foro(/)': 'getForumMain',
            'foro/:category': 'getPostsCategory',
            'foro/:category/:forum': 'getForum',
            // 'comunidad(/)': 'getWallMain',
            'mentoria/preguntas/evaluacion/mentor/create/:user': 'toEvaluationMentor',
            'mentoria/preguntas/:question(?*queryString)': 'getMentoringQuestion',
            'mentoria/preguntas(?*queryString)': 'getQuestionsMain',
            'mentoria/mentores/create': 'getMentoringCreateMentor',
            'mentoria/mentores/:mentor': 'getMentorProfile',
            'mentoria/mentores(?*queryString)': 'getMentorsMain',
            'mentoria(?*queryString)': 'getMentorsMain',
            'proyecto/:proyecto(/:tab)': 'getProject',
            'proyecto(/:type)(?*queryString)': 'getProjectMain',
            'convocatoria(/)(?*queryString)': 'getCallMain',
            'convocatoria/:convocatoria': 'getCall',
            'convocatoria/:convocatoria/aplicar/:step(?*queryString)': 'applyToProgram',
            'usuario(/)(?*queryString)': 'getUserMain',
            'usuario/:nickname(/:tab)(?*queryString)': 'getUser',
            'aprende/:type/:category/:course/contenido/:theme/:clase': 'getCourseClass',
            'aprende/:type/:category/:course/contenido': 'getCourseContent',
            'aprende/:type/:category/:course': 'getCourse',
            'aprende/:type/:category': 'getLearnCategory',
            'aprende(/:type)(?*queryString)': 'getLearnMain',
            'blog/:category/:article': 'getArticle',
            'blog(/:category)': 'getBlogMain',
            'marketplace/compras/payment/:payment/edit': 'getPayment',
            'marketplace/compras/acuerdo/:purchase': 'getPurchaseAgreement',
            'marketplace/compras/create(?*queryString)': 'getPurchaseOrder',
            'marketplace/compras': 'getMarketPlaceBuyer',
            'marketplace/ventas/acuerdo/:agreement/edit': 'getMarketPlaceSaleAgrement',
            'marketplace/ventas/acuerdo/create/:sale': 'getMarketPlaceAgreement',
            'marketplace/ventas/create': 'getMarketPlaceSeller',
            'marketplace/ventas': 'getMarketPlaceSale',
            'marketplace/misproductos(/)(?*queryString)': 'getMarketPlaceMyProducts',
            'marketplace/favoritos(/)(?*queryString)': 'getMarketPlaceMyFavorites',
            'marketplace/:tab/evaluacion/:evaluacion': 'getPurchaseEvaluation',
            'marketplace/create': 'getMarketPlaceCreateProduct',
            'marketplace/:product': 'getMarketPlaceProduct',
            'marketplace(/)(?*queryString)': 'getMarketPlaceMain',
            'calendario/event8o/:event': 'getEvent',
            'calendario(/evento)': 'getCalendarMain',
            'search(/)(?*queryString)': 'getSearchMain',
            'grupo/:grupo(/:tab)': 'getGroup',
            'grupo(/)(?*queryString)': 'getGroupMain',
            'encuesta/:survey(?*queryString)': 'getSurvey',
            'encuesta/revision/:survey/:usersurvey': 'getSurveyReview',
            'confirmar/persona/:user': 'getStepProfile',
            'confirmar/entidad/:user': 'getConfirmProfileEntity',
            'register(/)': 'initRegister',
            'notificaciones(/)': 'getNotificationMain',
            'discusion/:discusion': 'getDiscussion',
            'evaluacion/:evaluacion': 'getEvaluationProject',
            'evaluacion(/)(?*queryString)': 'getEvaluationProjectsMain',
            'step/compromiso/:compromiso/edit': 'getCommitmentMiddleware'
        },

        /**
        * Constructor Method
        */
        initialize : function ( opts ){
            // Initialize resources
            // Matches route proyecto
            this.route(/^proyecto\/(empresas|proyectos|grupos|micontenido)\??(.*)?/, 'getProjectMain');

            /*Login Resources*/
            this.socialLoginView = new app.SocialLoginView({
                el: $('#login-section').find('.social-login'),
                model: new app.SocialLoginModel()
            });
            this.socialRegisterView = new app.SocialLoginView({
                el: $('#register-section').find('.social-login'),
                model: new app.SocialLoginModel()
            });
            this.userSingUpView = new app.UserSingUpView({});

            /*Global Resources*/
            this.sectionTitleView = new app.SectionTitleView();

            this.breadcrumbModel = new app.BreadcrumbModel();
            this.breadcrumbView = new app.BreadcrumbView( {model: this.breadcrumbModel} );
            $( '.navegation-bc' ).html( this.breadcrumbView.render().el );

            this.forumTagCloud = new app.ForumTagCloudModel();
            this.tagCloudView = new app.TagCloudView( {model: this.forumTagCloud} );

            /*Middleware Resources*/
            this.userModel = new app.UserModel();
            this.verifyAccount = new app.VerifyAccountView( );

            this.eventModel = new app.EventModel();
            this.eventModal = new app.EventModalView( {model: this.eventModel} );
            $('#main-wrap').prepend( this.eventModal.render().el );

            /*Forum Resources*/
            // this.forumTitleView = new app.ForumTitleView();

            this.forumCategoryList = new app.ForumCategoryList();
            this.forumCreate = new app.ForumCreateView( {collection: this.forumCategoryList} );
            this.forumListCategory = new app.ForumListCategoryView({
                collection: this.forumCategoryList,
                attributes: {
                }
            });
            this.forumList = new app.ForumList();
            this.forumResultsList = new app.ForumResultsView( {collection: this.forumList} );

            /*Wall Resources*/
            this.urlMetaDataModel = new app.UrlMetaDataModel();
            this.previewPost = new app.PreviewPostView( {model: this.urlMetaDataModel} );

            this.wallPostList = new app.WallPostList();
            this.wallPostCreate = new app.PostCreateView( {collection: this.wallPostList} );

            /*Mentoring Resources*/
            this.metoringSwitchRoles = new app.MentoringSwitchRolesView();

            this.adviceModel = new app.AdviceModel();
            this.mentorModel = new app.MentorModel();

            // this.mentoringView = new app.MentoringView({ model:this.adviceModel });

            /*Mentoring Evaluation Resources*/
            this.mentoringEvaluationModel = new app.MentoringEvaluationModel();
            this.mentoringModel = new app.MentoringModel();
            this.mentoringCalificationTaskModel = new app.MentoringCalificationTaskModel();

            /*Project Resources*/
            this.projectList = new app.ProjectList();
            this.groupList = new app.GroupList();
            this.projectCreateView = new app.ProjectCreateView( {model:new app.ProjectModel()} );

            /*Call Resources*/
            this.callList = new app.CallList();

            /*Course Resources*/
            this.courseList = new app.CourseList();
            this.courseListView = new app.CourseBrowseListView( {collection: this.courseList, attributes:{type: 'cursos'}} );
            this.baseCourseView = new app.BaseCourseView();

            /*Blog Resources*/
            this.blogArticleModel = new app.BlogArticleModel();
            this.blogArticleList = new app.BlogArticlesList();
            this.basesArticleView = new app.BasesArticleView();

            /*MarketPlace Resources*/
            this.baseMarketPlaceView = new app.BaseMarketPlaceView();

            /*Calendar events Resources*/
            this.calendarEventList = new app.EventList();
            this.calendarEventsView = new app.EventListView( {collection: this.calendarEventList} );

            /*User Resources*/
            this.usersList = new app.UsersList();

            /*Evaluator projects resources*/
            this.evaluationProjectBase = new app.EvaluationProjectBaseView();

            /*Notification Resources*/
            this.notificationList = new app.NotificationList();

            //Events handlers
            this.on('route', this.checkSection );
            this.on('route:getForumMain route:getPostsCategory route:getForum route:getMentoringMain route:getMentoringQuestion route:getMentoringSession route:getProjectMain route:getProject route:getCallMain route:getCall route:getUser route:getLearnMain route:getLearnCategory route:getCourse route:getCourseContent route:getBlogMain route:getArticleCategory route:getArticle route:getMentoringCalificationTask route:toMentoringEvalSession route:getMarketPlaceMain  route:getMarketPlaceProduct route:getCalendarMain route:getEvent route:getUserMain route:getMarketPlaceSeller route:getMarketPlaceCreateProduct route:getMarketPlaceBuyer route:getMarketPlaceSale route:getMarketPlaceMyProducts route:getMarketPlaceMyFavorites route:getSearchMain route:getGroupMain route:getGroup route:getNotificationMain route:applyToProgram route:getMentoringCreateMentor route:getMentorsMain route:getMentorProfile route:toEvaluationMentor route:getQuestionsMain route:getDiscussion route:getEvaluationProjectsMain route:getEvaluationProject', this.buildBreadcrumb );
            /*handlers*/
            this.on('route:getForumMain route:getPostsCategory route:getForum', this.fetchTags );
            this.on('route:getForumMain route:getProject route:getGroup route:getProjectMain route:getCallMain route:getCall', this.triggerTitle );
            this.on('route:getMarketPlaceMain route:getMarketPlaceMyProducts route:getMarketPlaceMyFavorites route:getLearnMain route:getLearnCategory route:getCourse route:getBlogMain route:getArticle route:getSearchMain route:getCallMain route:getProjectMain route:getGroupMain route:getEvaluationProjectsMain', this.filterMenu);
        },

        isOpenedMenu: false,

        /**
        * execute before a route
        */
        execute: function (callback, args, name) {
            // clean breadcrumb
            // $('.navegation-bc .breadcrumbs').html('');

            if (callback) callback.apply(this, args);

            // clean menu filter
            this.isOpenedMenu = $('.fx-col-left, .fx-col-right').hasClass('is-hide');
            $('#side-menu-filter').html('');
            $('.fx-col-left, .fx-col-right').addClass('is-hide');
        },

        /**
        * Start Backbone history
        */
        start: function () {
            var config = { pushState: true };

            if( document.domain.search(/(192.168.0.13|localhost)/gi) != '-1' )
                config.root = '/plataforma/public/';

            Backbone.history.start( config );

            this.handleClick();
        },

        /**
        * to handle the Route of the links
        */
        handleClick: function () {

            var _this = this;
            $( document ).on('click', 'a[href^="/"]', function (e){

                var toRoute = $( e.currentTarget ).attr('href');
                // console.log( toRoute );

                //if Route begins with hash does not continue
                if( (/^\#/).test(toRoute) )
                    return;

                //if the Route is URL does not prevent event
                if( !window.Misc.isUrl(toRoute) ){
                    e.preventDefault();
                }else{
                    return false;
                }

                _this.navigate(toRoute, {trigger: true});
            });
        },

        /**
        * Parse queryString to object
        */
        parseQueryString : function(queryString) {
            var params = {};
            if(queryString) {
                _.each(
                    _.map(decodeURI(queryString).split(/&/g),function(el,i){
                        var aux = el.split('='), o = {};
                        if(aux.length >= 1){
                            var val = undefined;
                            if(aux.length == 2)
                                val = aux[1];
                            o[aux[0]] = val;
                        }
                        return o;
                    }),
                    function(o){
                        _.extend(params,o);
                    }
                );
            }
            return params;
        },

        /**
        * get posts most recent
        */
        buildBreadcrumb : function () {
            this.breadcrumbModel.fetch( {data: {'path': Backbone.history.fragment}} );
        },

        /**
        * get filter menu
        */
        filterMenu : function () {

            $('.fx-col-left, .fx-col-right').toggleClass('is-hide', this.isOpenedMenu);

            var section = Backbone.history.fragment.split('?')[0],
                queries = this.parseQueryString( Backbone.history.location.search.split('?')[1] );

            var parameters = {
                'section': section,
                'dataFilter': queries,
                'params': _.toArray(arguments)
            };

            // Instance view Filter Menu for marketplace
            if ( this.menuFilterView instanceof Backbone.View ){
                this.menuFilterView.stopListening();
                this.menuFilterView.undelegateEvents();
            }

            this.menuFilterView = new app.MenuFilterView( {parameters:parameters} );

            // Render view filter menu
            this.menuFilterView.render();

            $('.hide-fx-left-btn, .hide-fx-right-btn').toggleClass('on', this.isOpenedMenu);
        },

        /*
        * Fetch Tags of model
        */
        fetchTags: function () {
            this.forumTagCloud.fetch();
        },

        /**
        * Trigger Title
        */
        triggerTitle: function () {
            // this.forumTitleView.trigger('title:category', undefined);
            this.sectionTitleView.trigger('title:subtitle', undefined);
        },

        // Routes on App
        // --------------------
        /**
        * check the browser url section
        */
        checkSection: function (route, params) {

            var section = Backbone.history.fragment.split('/')[0];

            if( section != '' && ({}).toString.call(section).slice(8,-1) === 'String' ){

                $('[data-section]').removeClass('active')
                                   .filter('[data-section*="'+ section.toLowerCase() +'"]')
                                   .addClass('active');

                $('[data-section]').parents('.has-dropdown')
                                       .find('> a').removeClass('active')
                                   .end()
                                   .end().filter('[data-section*="'+ section.toLowerCase() +'"]')
                                   .parents('.has-dropdown')
                                       .find('> a').addClass('active');
            }
        },

        /**
        * get themes most recent
        */
        getForumMain : function() {
            this.forumListCategory.render();
            this.forumCategoryList.fetch( {reset:true} );
        },

        /**
        * get themes Category
        * @param String category
        */
        getPostsCategory: function (category) {
            this.forumListCategory.render();
            this.forumCategoryList.trigger('pull', category);
        },

        /**
        * get Theme Forum
        * @param String category
        * @param String forum
        */
        getForum: function (category, forum) {

            this.modelForum = new app.ForumModel();

            this.modelForum.url = function () {
                return window.Misc.urlFull( Route.route('foro.categoria.tema', {category: category, theme: forum}) );
            };

            if ( this.forumView instanceof Backbone.View ){
                this.forumView.stopListening();
                this.forumView.undelegateEvents();
            }

            this.forumView = new app.ForumView( {model: this.modelForum} );
        },

        /**
        * Init Main Wall
        */
        getWallMain: function () {
            this.wallPostListView = new app.WallPostListView( {collection: this.wallPostList} );
        },

        /**
        * Init Main Mentoring
        * @param String rol
        * @param String tab
        * @param String queryString
        */
        getQuestionsMain: function (queryString) {

            var queries = this.parseQueryString(queryString);

            queries.v || (queries.v = 'list');

            this.metoringSwitchRoles.parameters = {'tab': 'preguntas', 'dataFilter': queries};
            this.metoringSwitchRoles.render();
        },

        /**
        * show view mentoring question
        * @param String rol
        * @param String tab
        * @param String question
        * @param String queryString
        */
        getMentoringQuestion: function (question, queryString) {

            var queries = this.parseQueryString(queryString);
            queries.filter || (queries.filter = 'filtro');

            this.metoringSwitchRoles.parameters = { 'tab': 'preguntas', 'action': question };
            this.metoringSwitchRoles.render();

            // render view question detail
            this.adviceModel.idAttribute = 'url_asesoria';
            this.adviceModel.set({'url_asesoria': question}, {'silent':true});

            if ( this.mentoringQuestion instanceof Backbone.View ){
                this.mentoringQuestion.stopListening();
                this.mentoringQuestion.undelegateEvents();
            }

            this.mentoringQuestion = new app.MentoringQuestionView({ model:this.adviceModel });
            this.adviceModel.fetch();
        },

        /**
        * show view mentoring session
        * @param String rol
        * @param String tab
        * @param String question
        * @param String queryString
        */
        getMentoringSession: function (rol, session, queryString) {
            rol || (rol = 'emprendedor');

            var queries = this.parseQueryString(queryString);
            queries.filter || (queries.filter = 'filtro');

            this.metoringSwitchRoles.parameters = {'rol': rol, 'tab': 'sesiones', 'action': session };
            this.metoringSwitchRoles.render();

            // render view session detail
            this.adviceModel.idAttribute = 'url_mentoria';
            this.mentoringModel.set({'url_mentoria': session}, {'silent':true});

            if ( this.mentoringSessionView instanceof Backbone.View ){
                this.mentoringSessionView.stopListening();
                this.mentoringSessionView.undelegateEvents();
            }

            this.mentoringSessionView = new app.MentoringSessionView({ model: this.mentoringModel });
            this.mentoringModel.fetch();
        },

        /**
        * Init mentoring to evaluation session
        */
        toMentoringEvalSession: function (rol, queryString) {

            rol || (rol = 'emprendedor');

            var queries = this.parseQueryString(queryString);
            queries.filter || (queries.filter = 'filtro');

            this.metoringSwitchRoles.parameters = {'rol': rol, 'tab': 'sesiones', 'action': 'session' };
            this.metoringSwitchRoles.render();

            this.mentoringModel.set({'url_mentoria': queries.m}, {silent: true});

            if ( this.mentoringEvalSessionView instanceof Backbone.View ){
                this.mentoringEvalSessionView.stopListening();
                this.mentoringEvalSessionView.undelegateEvents();
            }

            this.mentoringEvalSessionView = new app.MentoringEvalSessionView( { model: this.mentoringModel} );
            this.mentoringModel.fetch();

        },

        /**
        * show view in Mentoring Calification Task
        * @param String show
        */
        getMentoringCalificationTask: function (rol, queryString) {

            rol || (rol = 'mentor');

            var queries = this.parseQueryString(queryString);
            queries.filter || (queries.filter = 'filtro');

            this.metoringSwitchRoles.parameters = {'rol': rol, 'tab': 'sesiones', 'action': 'session' };
            this.metoringSwitchRoles.render();

            this.mentoringModel.set({'url_mentoria': queries.m}, {silent: true});

            if ( this.mentoringCalificationTaskView instanceof Backbone.View ){
                this.mentoringCalificationTaskView.stopListening();
                this.mentoringCalificationTaskView.undelegateEvents();
            }

            this.mentoringCalificationTaskView = new app.MentoringCalificationTaskView( { model: this.mentoringModel} );
            this.mentoringModel.fetch();
        },

        /**
        * Init Main Project
        */
        getProjectMain: function (type, queryString) {

            type || ( type = 'principal' );

            var queries = this.parseQueryString(queryString);
            queries.v || (queries.v = 'grid');

            var parameters = {
                type: type,
                dataFilter: queries
            };

            if ( this.projectListView instanceof Backbone.View ){
                this.projectListView.stopListening();
                this.projectListView.undelegateEvents();
            }

            this.projectListView = new app.ProjectListView({ collection: this.projectList, parameters: parameters });
            this.projectListView.render();
            this.projectListView.trigger('getdata');
        },

        /**
        * show view in project
        * @param String theme
        * @param String show
        */
        getProject: function (project, tab) {

            tab || (tab = 'basico');

            this.projectModel = new app.ProjectModel();
            this.projectModel.idAttribute = 'url_nickname';
            this.projectModel.set({'url_nickname': project}, {'silent':true});

            if ( this.projectView instanceof Backbone.View ){
                this.projectView.stopListening();
                this.projectView.undelegateEvents();
            }

            this.projectView = new app.ProjectView({ model: this.projectModel, parameters: { tab: tab } });
            this.projectModel.fetch();
        },

        /**
        * Init Main Calls
        */
        getCallMain: function (queryString) {

            var queries = this.parseQueryString(queryString);

            var parameters = {
                dataFilter: queries
            };

            if ( this.callListView instanceof Backbone.View ){
                this.callListView.stopListening();
                this.callListView.undelegateEvents();
            }

            this.callListView = new app.CallListView( {collection:this.callList} );

            // Render list program
            this.callListView.parameters = parameters;
            this.callListView.render();
            this.callListView.trigger('getdata');
        },

        /**
        * show view in call
        * @param String call
        */
        getCall: function (call) {

            this.callModel = new app.CallModel();
            this.callModel.idAttribute = 'url_convocatoria';
            this.callModel.set('url_convocatoria', call, {silent:true});

            if ( this.callView instanceof Backbone.View ){
                this.callView.stopListening();
                this.callView.undelegateEvents();
            }

            this.callView = new app.CallView({ model: this.callModel, parameters: {oldView: this.callView} });
            this.callModel.fetch();

        },

        /**
        * show user profile view
        * @param String nickname
        */
        getUser: function (nickname, tab, queryString) {

            var queries = this.parseQueryString(queryString);

            if(!window.Misc.checkSession(false) && tab != 'basico') {
                this.navigate( Route.route('usuario.nickname.tab', {nickname: nickname, tab: 'basico'}), {trigger: true} );
                return;
            }

            this.userProfileModel = new app.UserModel();
            this.userProfileModel.idAttribute = 'nickname_usuario';
            this.userProfileModel.set({'nickname_usuario': nickname}, {'silent':true});

            if ( this.userProfileView instanceof Backbone.View ){
                this.userProfileView.stopListening();
                this.userProfileView.undelegateEvents();
            }

            tab || (tab = 'muro');
            this.userProfileView = new app.UserProfileView( {model: this.userProfileModel, parameters: { tab: tab, 'dataFilter': queries } } );

            this.userProfileModel.fetch();
        },

        /**
        * Init Main Learn
        */
        getLearnMain: function (type, queryString) {

            type || ( type = 'principal' );

            var queries = this.parseQueryString(queryString);

            var parameters = {
                type: type,
                action: '',
                dataFilter: queries
            };

            // Render view course base
            this.baseCourseView.parameters = parameters;
            this.baseCourseView.render();
        },

        /**
        * show list course by category
        * @param String theme
        * @param String show
        */
        getLearnCategory: function (type, category) {

            type || ( type = 'cursos' );

            var data = { category: category, type: type };
            var parameters = {
                dataFilter: data,
                type: type
            };
            // Render view
            this.courseListView.parameters = parameters;
            this.courseListView.render();
            this.courseListView.trigger('getData');
        },

        /**
        * show view in Course
        * @param String theme
        * @param String show
        */
        getCourse: function (type, category, course) {
            $('#lecture-course').html('');

            this.courseModel = new app.CourseModel();
            this.courseModel.idAttribute = 'url_curso';
            this.courseModel.set({'url_curso': course}, {'silent':true});

            if ( this.courseView instanceof Backbone.View ){
                this.courseView.stopListening();
                this.courseView.undelegateEvents();
            }

            this.courseView = new app.CourseView({ model: this.courseModel, attributes: { type: type } });
        },

        /**
        * show view in ContentCourse
        * @param String theme
        * @param String show
        */
        getCourseContent: function (type, category, course) {
            $('#lecture-course').html('');

            if(window.Misc.checkSession(true)) {

                this.courseModel = new app.CourseModel();
                this.courseModel.idAttribute = 'url_curso';
                this.courseModel.set( {'url_curso': course}, {'silent':true} );

                if ( this.courseContentView instanceof Backbone.View ){
                    this.courseContentView.stopListening();
                    this.courseContentView.undelegateEvents();
                }

                this.courseContentView = new app.CourseContentView({ model: this.courseModel, attributes: { type: type } });

                this.courseModel.fetch();
            }
        },

        /**
        * show view in CourseClass
        * @param String theme
        * @param String show
        */
        getCourseClass: function (type, category, course, theme, lecture) {

            if(window.Misc.checkSession(true)) {

                if ( this.courseClassView instanceof Backbone.View ){
                    // this.courseClassView.stopListening();
                    this.courseClassView.undelegateEvents();
                }

                var parameters = {
                    course: course,
                    theme: theme,
                    lecture: lecture,
                    type: type
                };

                this.courseModel = new app.CourseModel();
                this.courseModel.idAttribute = 'url_curso';
                this.courseModel.set( {'url_curso': course}, {'silent':true} );

                this.courseClassView = new app.CourseClassView({ model: this.courseModel, parameters: parameters });

                this.courseModel.fetch();
            }
        },


        /**
        * Init Main Blog
        */
        getBlogMain: function (category) {

            category || (category = '');
            var data = { category: category };

            this.basesArticleView.dataArticle = data;
=======
	app.AppRouter = new( Backbone.Router.extend({
		routes : {
			'foro(/)': 'getForumMain',
			'foro/:category': 'getPostsCategory',
			'foro/:category/:forum': 'getForum',
			'muro(/)': 'getWallMain',
			'mentoria/preguntas/evaluacion/mentor/create/:user': 'toEvaluationMentor',
			'mentoria/preguntas/:question(?*queryString)': 'getMentoringQuestion',
			'mentoria/preguntas(?*queryString)': 'getQuestionsMain',
			'mentoria/mentores/create': 'getMentoringCreateMentor',
			'mentoria/mentores/:mentor': 'getMentorProfile',
			'mentoria/mentores(?*queryString)': 'getMentorsMain',
			'mentoria(?*queryString)': 'getMentorsMain',
			'proyecto/:proyecto(/:tab)': 'getProject',
			'proyecto(/:type)(?*queryString)': 'getProjectMain',
			'convocatoria(/)(?*queryString)': 'getCallMain',
			'convocatoria/:convocatoria': 'getCall',
			'convocatoria/:convocatoria/aplicar/:step(?*queryString)': 'applyToProgram',
			'usuario(/)(?*queryString)': 'getUserMain',
			'usuario/:nickname(/:tab)(?*queryString)': 'getUser',
			'aprende/:type/:category/:course/contenido/:theme/:clase': 'getCourseClass',
			'aprende/:type/:category/:course/contenido': 'getCourseContent',
			'aprende/:type/:category/:course': 'getCourse',
			'aprende/:type/:category': 'getLearnCategory',
			'aprende(/:type)(?*queryString)': 'getLearnMain',
			'blog/:category/:article': 'getArticle',
			'blog(/:category)': 'getBlogMain',
			'marketplace/compras/payment/:payment/edit': 'getPayment',
			'marketplace/compras/acuerdo/:purchase': 'getPurchaseAgreement',
			'marketplace/compras/create(?*queryString)': 'getPurchaseOrder',
			'marketplace/compras': 'getMarketPlaceBuyer',
			'marketplace/ventas/acuerdo/:agreement/edit': 'getMarketPlaceSaleAgrement',
			'marketplace/ventas/acuerdo/create/:sale': 'getMarketPlaceAgreement',
			'marketplace/ventas/create': 'getMarketPlaceSeller',
			'marketplace/ventas': 'getMarketPlaceSale',
			'marketplace/misproductos(/)(?*queryString)': 'getMarketPlaceMyProducts',
			'marketplace/favoritos(/)(?*queryString)': 'getMarketPlaceMyFavorites',
			'marketplace/:tab/evaluacion/:evaluacion': 'getPurchaseEvaluation',
			'marketplace/create': 'getMarketPlaceCreateProduct',
			'marketplace/:product': 'getMarketPlaceProduct',
			'marketplace(/)(?*queryString)': 'getMarketPlaceMain',
			'calendario/event8o/:event': 'getEvent',
			'calendario(/evento)': 'getCalendarMain',
			'search(/)(?*queryString)': 'getSearchMain',
			'grupo/:grupo(/:tab)': 'getGroup',
			'grupo(/)(?*queryString)': 'getGroupMain',
			'encuesta/:survey(?*queryString)': 'getSurvey',
			'encuesta/revision/:survey/:usersurvey': 'getSurveyReview',
			'confirmar/persona/:user': 'getStepProfile',
			'confirmar/entidad/:user': 'getConfirmProfileEntity',
			'register(/)': 'initRegister',
			'notificaciones(/)': 'getNotificationMain',
			'discusion/:discusion': 'getDiscussion',
			'evaluacion/:evaluacion': 'getEvaluationProject',
			'evaluacion(/)(?*queryString)': 'getEvaluationProjectsMain',
			'step/compromiso/:compromiso/edit': 'getCommitmentMiddleware'
		},

		/**
		* Constructor Method
		*/
		initialize : function ( opts ){
			// Initialize resources
			// Matches route proyecto
  			this.route(/^proyecto\/(empresas|proyectos|grupos|micontenido)\??(.*)?/, 'getProjectMain');

			/*Login Resources*/
			this.socialLoginView = new app.SocialLoginView({
				el: $('#login-section').find('.social-login'),
				model: new app.SocialLoginModel()
			});
			this.socialRegisterView = new app.SocialLoginView({
				el: $('#register-section').find('.social-login'),
				model: new app.SocialLoginModel()
			});
			this.userSingUpView = new app.UserSingUpView({});

			/*Global Resources*/
			this.sectionTitleView = new app.SectionTitleView();

			this.breadcrumbModel = new app.BreadcrumbModel();
			this.breadcrumbView = new app.BreadcrumbView( {model: this.breadcrumbModel} );
			$( '.navegation-bc' ).html( this.breadcrumbView.render().el );

			this.forumTagCloud = new app.ForumTagCloudModel();
			this.tagCloudView = new app.TagCloudView( {model: this.forumTagCloud} );

			/*Middleware Resources*/
			this.userModel = new app.UserModel();
			this.verifyAccount = new app.VerifyAccountView( );

			this.eventModel = new app.EventModel();
			this.eventModal = new app.EventModalView( {model: this.eventModel} );
			$('#main-wrap').prepend( this.eventModal.render().el );

			/*Forum Resources*/
			// this.forumTitleView = new app.ForumTitleView();

			this.forumCategoryList = new app.ForumCategoryList();
			this.forumCreate = new app.ForumCreateView( {collection: this.forumCategoryList} );
			this.forumListCategory = new app.ForumListCategoryView({
				collection: this.forumCategoryList,
				attributes: {
				}
			});
			this.forumList = new app.ForumList();
			this.forumResultsList = new app.ForumResultsView( {collection: this.forumList} );

			/*Wall Resources*/
			this.urlMetaDataModel = new app.UrlMetaDataModel();
			this.previewPost = new app.PreviewPostView( {model: this.urlMetaDataModel} );

			this.wallPostList = new app.WallPostList();
			this.wallPostCreate = new app.PostCreateView( {collection: this.wallPostList} );

			/*Mentoring Resources*/
			this.metoringSwitchRoles = new app.MentoringSwitchRolesView();

			this.adviceModel = new app.AdviceModel();
			this.mentorModel = new app.MentorModel();

			// this.mentoringView = new app.MentoringView({ model:this.adviceModel });

			/*Mentoring Evaluation Resources*/
			this.mentoringEvaluationModel = new app.MentoringEvaluationModel();
			this.mentoringModel = new app.MentoringModel();
			this.mentoringCalificationTaskModel = new app.MentoringCalificationTaskModel();

			/*Project Resources*/
			this.projectList = new app.ProjectList();
			this.groupList = new app.GroupList();
			this.projectCreateView = new app.ProjectCreateView( {model:new app.ProjectModel()} );

			/*Call Resources*/
			this.callList = new app.CallList();

			/*Course Resources*/
			this.courseList = new app.CourseList();
			this.courseListView = new app.CourseBrowseListView( {collection: this.courseList, attributes:{type: 'cursos'}} );
			this.baseCourseView = new app.BaseCourseView();

			/*Blog Resources*/
			this.blogArticleModel = new app.BlogArticleModel();
			this.blogArticleList = new app.BlogArticlesList();
			this.basesArticleView = new app.BasesArticleView();

			/*MarketPlace Resources*/
			this.baseMarketPlaceView = new app.BaseMarketPlaceView();

			/*Calendar events Resources*/
			this.calendarEventList = new app.EventList();
			this.calendarEventsView = new app.EventListView( {collection: this.calendarEventList} );

			/*User Resources*/
			this.usersList = new app.UsersList();

			/*Evaluator projects resources*/
			this.evaluationProjectBase = new app.EvaluationProjectBaseView();

			/*Notification Resources*/
			this.notificationList = new app.NotificationList();

			//Events handlers
			this.on('route', this.checkSection );
			this.on('route:getForumMain route:getPostsCategory route:getForum route:getMentoringMain route:getMentoringQuestion route:getMentoringSession route:getProjectMain route:getProject route:getCallMain route:getCall route:getUser route:getLearnMain route:getLearnCategory route:getCourse route:getCourseContent route:getBlogMain route:getArticleCategory route:getArticle route:getMentoringCalificationTask route:toMentoringEvalSession route:getMarketPlaceMain  route:getMarketPlaceProduct route:getCalendarMain route:getEvent route:getUserMain route:getMarketPlaceSeller route:getMarketPlaceCreateProduct route:getMarketPlaceBuyer route:getMarketPlaceSale route:getMarketPlaceMyProducts route:getMarketPlaceMyFavorites route:getSearchMain route:getGroupMain route:getGroup route:getNotificationMain route:applyToProgram route:getMentoringCreateMentor route:getMentorsMain route:getMentorProfile route:toEvaluationMentor route:getQuestionsMain route:getDiscussion route:getEvaluationProjectsMain route:getEvaluationProject', this.buildBreadcrumb );
			/*handlers*/
			this.on('route:getForumMain route:getPostsCategory route:getForum', this.fetchTags );
			this.on('route:getForumMain route:getProject route:getGroup route:getProjectMain route:getCallMain route:getCall', this.triggerTitle );
			this.on('route:getMarketPlaceMain route:getMarketPlaceMyProducts route:getMarketPlaceMyFavorites route:getLearnMain route:getLearnCategory route:getCourse route:getBlogMain route:getArticle route:getSearchMain route:getCallMain route:getProjectMain route:getGroupMain route:getEvaluationProjectsMain', this.filterMenu);
		},

		isOpenedMenu: false,

		/**
		* execute before a route
		*/
		execute: function (callback, args, name) {
			// clean breadcrumb
			// $('.navegation-bc .breadcrumbs').html('');

			if (callback) callback.apply(this, args);

			// clean menu filter
			this.isOpenedMenu = $('.fx-col-left, .fx-col-right').hasClass('is-hide');
			$('#side-menu-filter').html('');
			$('.fx-col-left, .fx-col-right').addClass('is-hide');
		},

		/**
		* Start Backbone history
		*/
		start: function () {
			var config = { pushState: true };

			if( document.domain.search(/(192.168.0.13|localhost)/gi) != '-1' )
				config.root = '/plataforma/public/';

			Backbone.history.start( config );

			this.handleClick();
		},

		/**
		* to handle the Route of the links
		*/
		handleClick: function () {

			var _this = this;
			$( document ).on('click', 'a[href^="/"]', function (e){

				var toRoute = $( e.currentTarget ).attr('href');
				// console.log( toRoute );

				//if Route begins with hash does not continue
				if( (/^\#/).test(toRoute) )
					return;

				//if the Route is URL does not prevent event
				if( !window.Misc.isUrl(toRoute) ){
					e.preventDefault();
				}else{
					return false;
				}

				_this.navigate(toRoute, {trigger: true});
			});
		},

		/**
		* Parse queryString to object
		*/
		parseQueryString : function(queryString) {
			var params = {};
			if(queryString) {
				_.each(
					_.map(decodeURI(queryString).split(/&/g),function(el,i){
						var aux = el.split('='), o = {};
						if(aux.length >= 1){
							var val = undefined;
							if(aux.length == 2)
								val = aux[1];
							o[aux[0]] = val;
						}
						return o;
					}),
					function(o){
						_.extend(params,o);
					}
				);
			}
			return params;
		},

		/**
		* get posts most recent
		*/
		buildBreadcrumb : function () {
			this.breadcrumbModel.fetch( {data: {'path': Backbone.history.fragment}} );
		},

		/**
		* get filter menu
		*/
		filterMenu : function () {

			$('.fx-col-left, .fx-col-right').toggleClass('is-hide', this.isOpenedMenu);

			var section = Backbone.history.fragment.split('?')[0],
				queries = this.parseQueryString( Backbone.history.location.search.split('?')[1] );

			var parameters = {
				'section': section,
				'dataFilter': queries,
				'params': _.toArray(arguments)
			};

			// Instance view Filter Menu for marketplace
			if ( this.menuFilterView instanceof Backbone.View ){
				this.menuFilterView.stopListening();
				this.menuFilterView.undelegateEvents();
			}

			this.menuFilterView = new app.MenuFilterView( {parameters:parameters} );

			// Render view filter menu
			this.menuFilterView.render();

			$('.hide-fx-left-btn, .hide-fx-right-btn').toggleClass('on', this.isOpenedMenu);
		},

		/*
		* Fetch Tags of model
		*/
		fetchTags: function () {
			this.forumTagCloud.fetch();
		},

		/**
		* Trigger Title
		*/
		triggerTitle: function () {
			// this.forumTitleView.trigger('title:category', undefined);
			this.sectionTitleView.trigger('title:subtitle', undefined);
		},

		// Routes on App
		// --------------------
		/**
		* check the browser url section
		*/
		checkSection: function (route, params) {

			var section = Backbone.history.fragment.split('/')[0];

			if( section != '' && ({}).toString.call(section).slice(8,-1) === 'String' ){

				$('[data-section]').removeClass('active')
								   .filter('[data-section*="'+ section.toLowerCase() +'"]')
								   .addClass('active');

				$('[data-section]').parents('.has-dropdown')
									   .find('> a').removeClass('active')
								   .end()
								   .end().filter('[data-section*="'+ section.toLowerCase() +'"]')
								   .parents('.has-dropdown')
									   .find('> a').addClass('active');
			}
		},

		/**
		* get themes most recent
		*/
		getForumMain : function() {
			this.forumListCategory.render();
			this.forumCategoryList.fetch( {reset:true} );
		},

		/**
		* get themes Category
		* @param String category
		*/
		getPostsCategory: function (category) {
			this.forumListCategory.render();
			this.forumCategoryList.trigger('pull', category);
		},

		/**
		* get Theme Forum
		* @param String category
		* @param String forum
		*/
		getForum: function (category, forum) {

			this.modelForum = new app.ForumModel();

			this.modelForum.url = function () {
				return window.Misc.urlFull( Route.route('foro.categoria.tema', {category: category, theme: forum}) );
			};

			if ( this.forumView instanceof Backbone.View ){
				this.forumView.stopListening();
				this.forumView.undelegateEvents();
			}

			this.forumView = new app.ForumView( {model: this.modelForum} );
		},

		/**
		* Init Main Wall
		*/
		getWallMain: function () {
			this.wallPostListView = new app.WallPostListView( {collection: this.wallPostList} );
		},

		/**
		* Init Main Mentoring
		* @param String rol
		* @param String tab
		* @param String queryString
		*/
		getQuestionsMain: function (queryString) {

			var queries = this.parseQueryString(queryString);

			queries.v || (queries.v = 'list');

			this.metoringSwitchRoles.parameters = {'tab': 'preguntas', 'dataFilter': queries};
			this.metoringSwitchRoles.render();
		},

		/**
		* show view mentoring question
		* @param String rol
		* @param String tab
		* @param String question
		* @param String queryString
		*/
		getMentoringQuestion: function (question, queryString) {

			var queries = this.parseQueryString(queryString);
			queries.filter || (queries.filter = 'filtro');

			this.metoringSwitchRoles.parameters = { 'tab': 'preguntas', 'action': question };
			this.metoringSwitchRoles.render();

			// render view question detail
			this.adviceModel.idAttribute = 'url_asesoria';
			this.adviceModel.set({'url_asesoria': question}, {'silent':true});

			if ( this.mentoringQuestion instanceof Backbone.View ){
				this.mentoringQuestion.stopListening();
				this.mentoringQuestion.undelegateEvents();
			}

			this.mentoringQuestion = new app.MentoringQuestionView({ model:this.adviceModel });
			this.adviceModel.fetch();
		},

		/**
		* show view mentoring session
		* @param String rol
		* @param String tab
		* @param String question
		* @param String queryString
		*/
		getMentoringSession: function (rol, session, queryString) {
			rol || (rol = 'emprendedor');

			var queries = this.parseQueryString(queryString);
			queries.filter || (queries.filter = 'filtro');

			this.metoringSwitchRoles.parameters = {'rol': rol, 'tab': 'sesiones', 'action': session };
			this.metoringSwitchRoles.render();

			// render view session detail
			this.adviceModel.idAttribute = 'url_mentoria';
			this.mentoringModel.set({'url_mentoria': session}, {'silent':true});

			if ( this.mentoringSessionView instanceof Backbone.View ){
				this.mentoringSessionView.stopListening();
				this.mentoringSessionView.undelegateEvents();
			}

			this.mentoringSessionView = new app.MentoringSessionView({ model: this.mentoringModel });
			this.mentoringModel.fetch();
		},

		/**
		* Init mentoring to evaluation session
		*/
		toMentoringEvalSession: function (rol, queryString) {
>>>>>>> 109761fecd7758c65c2e211f18cc63a629b30665

            // Render view
            this.basesArticleView.render();
        },

        /**
        * show view in Article
        * @param String theme
        * @param String show
        */
        getArticle: function (category, article) {

            this.blogArticleModel.idAttribute = 'url_contenido';
            this.blogArticleModel.set({'url_contenido': article}, {'silent':true});
            this.blogArticleModel.url = function () {
                return window.Misc.urlFull( Route.route('blog.categoria.articulo', {category: category, article: article}) );
            };

            if ( this.articleView instanceof Backbone.View ){
                this.articleView.stopListening();
                this.articleView.undelegateEvents();
            }

            this.articleView = new app.ArticleView({ model: this.blogArticleModel, attributes: { category: category, article: article } });

            this.blogArticleModel.fetch();
        },

        /**
        * Init Main MarketPlace
        */
        getMarketPlaceMain: function (queryString) {
            var queries = this.parseQueryString(queryString);

            var parameters = {
                tab: 'browse',
                action: '',
                dataFilter: _.extend({v:'list'}, queries)
            };

            // Render view marketplace base
            this.baseMarketPlaceView.parameters = parameters;
            this.baseMarketPlaceView.render();
        },

        /**
        * show view in DetailProduct
        * @param String theme
        * @param String show
        */
        getMarketPlaceProduct: function (product) {

            var _this = this;

            this.marketPlaceModel = new app.MarketPlaceModel();
            this.marketPlaceModel.idAttribute = 'url_producto';
            this.marketPlaceModel.set( {'url_producto': product}, {'silent':true} );

            if ( this.marketPlaceDetailView instanceof Backbone.View ){
                this.marketPlaceDetailView.stopListening();
                this.marketPlaceDetailView.undelegateEvents();
            }

            this.marketPlaceDetailView = new app.MarketPlaceDetailView({ model: this.marketPlaceModel });
            this.marketPlaceModel.fetch();
        },

        /**
        * show create form seller marketplace
        * @param Strign queryString
        */
        getMarketPlaceSeller: function () {
            var parameters = {
                tab: 'createSeller',
                action: '',
                dataFilter: {v:'list'}
            };

            // Render view marketplace base
            this.baseMarketPlaceView.parameters = parameters;
            this.baseMarketPlaceView.render();
        },

        /**
        * show create form product marketplace
        */
        getMarketPlaceCreateProduct: function () {
            var parameters = {
                tab: 'createProduct',
                action: '',
                dataFilter: {}
            };

            // Render view marketplace base
            this.baseMarketPlaceView.parameters = parameters;
            this.baseMarketPlaceView.render();
        },

        /**
        * show Buys form product marketplace
        */
        getMarketPlaceBuyer: function () {
            var parameters = {
                tab: 'myBuys',
                action: '',
                dataFilter: {}
            };

            // Render view marketplace base
            this.baseMarketPlaceView.parameters = parameters;
            this.baseMarketPlaceView.render();
        },

        /**
        * show Sales form product marketplace
        */
        getMarketPlaceSale: function () {

            var parameters = {
                tab: 'mySales',
                action: '',
                dataFilter: {}
            };

            // Render view marketplace base
            this.baseMarketPlaceView.parameters = parameters;
            this.baseMarketPlaceView.render();
        },

        /**
        * get my marketplace products
        */
        getMarketPlaceMyProducts: function (queryString) {
            var queries = this.parseQueryString(queryString);

            var parameters = {
                tab: 'myProducts',
                action: '',
                dataFilter: _.extend({type:'owner',v:'list'}, queries)
            };

            // Render view marketplace base
            this.baseMarketPlaceView.parameters = parameters;
            this.baseMarketPlaceView.render();
        },

        /**
        * get my marketplace favorites
        */
        getMarketPlaceMyFavorites: function (queryString) {
            var queries = this.parseQueryString(queryString);

            var parameters = {
                tab: 'myFavorites',
                action: '',
                dataFilter: _.extend({type:'favorites',v:'list'}, queries)
            };

            // Render view marketplace base
            this.baseMarketPlaceView.parameters = parameters;
            this.baseMarketPlaceView.render();
        },

        /**
        * render marketplace base
        * show create form product marketplace
        */
        getPurchaseOrder: function (queryString) {
            var queries = this.parseQueryString(queryString);

            if(!window.Misc.checkSession(false)) {
                window.Misc.redirect( window.Misc.urlFull(Route.route( 'marketplace.compras.create', queries)) );
                return;
            }

            this.marketPlaceModel = new app.MarketPlaceModel();
            this.marketPlaceModel.idAttribute = 'url_producto';
            this.marketPlaceModel.set( {'url_producto': queries.product}, {'silent':true} );

            if ( this.marketPlacePurchaseView instanceof Backbone.View ){
                this.marketPlacePurchaseView.stopListening();
                this.marketPlacePurchaseView.undelegateEvents();
            }

            this.marketPlacePurchaseView = new app.MarketPlacePurchaseView({
                model: this.marketPlaceModel,
                parameters: {
                    'dataFilter': queries
                }
            });
            this.marketPlaceModel.fetch();
        },

        /**
        * render marketplace purchase evaluation
        * show create form evaluation purchase marketplace
        */
        getPurchaseEvaluation: function (tab, purchase) {
            this.purchaseModel = new app.PurchaseModel();
            this.purchaseModel.set( {'codigo_compra': purchase}, {'silent':true} );

            if ( this.purchaseEvaluationView instanceof Backbone.View ){
                this.purchaseEvaluationView.stopListening();
                this.purchaseEvaluationView.undelegateEvents();
            }

            this.purchaseEvaluationView = new app.MarketPlacePurchaseEvaluationView({
                model: this.purchaseModel,
                parameters: {
                    'tab': tab
                }
            });
            this.purchaseModel.fetch({data: {type:'attachment'}});
        },

        /**
        * create marketplace sale agreement
        */
        getMarketPlaceAgreement: function (sale) {

            var parameters = {
                'sale': sale,
                'tab': 'ventas'
            };

            if( this.createSaleAgreement instanceof Backbone.View ){
                this.createSaleAgreement.stopListening();
                this.createSaleAgreement.undelegateEvents();
            }

            this.createSaleAgreement = new app.CreateSaleAgreementView( {parameters: parameters} );
            this.createSaleAgreement.render();
        },

        /**
        * editing marketplace sale agreement
        */
        getMarketPlaceSaleAgrement: function (agreement) {

            var parameters = {
                'tab': 'ventas'
            };

            if( this.createSaleAgreement instanceof Backbone.View ){
                this.createSaleAgreement.stopListening();
                this.createSaleAgreement.undelegateEvents();
            }

            this.createSaleAgreement = new app.CreateSaleAgreementView( {parameters: parameters} );
            this.createSaleAgreement.model.set('codigo_acuerdo_compra', agreement, {silent:true});
            this.createSaleAgreement.model.fetch();
        },

        /**
        * get purchase agreement
        */
        getPurchaseAgreement: function (agreement) {
            var parameters = {
                'tab': 'compras'
            };

            if( this.createSaleAgreement instanceof Backbone.View ){
                this.createSaleAgreement.stopListening();
                this.createSaleAgreement.undelegateEvents();
            }

            this.createSaleAgreement = new app.CreateSaleAgreementView( {parameters: parameters} );
            this.createSaleAgreement.model.set('codigo_acuerdo_compra', agreement, {silent:true});
            this.createSaleAgreement.model.fetch();
        },

        /**
        * Init Main Calendar
        */
        getCalendarMain: function () {

            var dataEvents = {
                type: "calendar"
            };

            // Render view
            this.calendarEventsView.render();

            // Fetch data
            this.calendarEventsView.trigger('getData', dataEvents);
        },

        /**
        * show view in Calendar Event
        * @param String show
        */
        getEvent: function (event) {

            this.eventModel.set({'codigo_evento': event }, {'silent':true});

            if ( this.eventView instanceof Backbone.View ){
                this.eventView.stopListening();
                this.eventView.undelegateEvents();
            }

            this.eventView = new app.EventView( { model: this.eventModel} );
            this.eventModel.fetch();
        },

        /**
        * show user profile view
        * @param String queryString
        */
        getUserMain: function (queryString) {
            var queries = this.parseQueryString(queryString);

            this.userListView = new app.UserListView({
                collection: this.usersList,
                parameters: {
                    'dataFilter': queries
                }
            });
            this.userListView.render();
            this.userListView.trigger('getdata');
        },

        /**
        * show search view
        * @param String queryString
        */
        getSearchMain: function (queryString) {
            //
        },

        /**
        * Init Main Group
        */
        getGroupMain: function (queryString) {

            var queries = this.parseQueryString(queryString);
            queries.v || (queries.v = 'list');

            var parameters = { dataFilter: queries };

            if ( this.groupListView instanceof Backbone.View ){
                this.groupListView.stopListening();
                this.groupListView.undelegateEvents();
            }

            this.groupListView = new app.GroupListView({ collection: this.groupList, parameters: parameters });
            this.groupListView.render();
            this.groupListView.trigger('getdata');
        },

        /**
        * show view in group
        * @param String theme
        * @param String show
        */
        getGroup: function (group, tab) {

            tab || (tab = 'basico');

            this.groupModel = new app.GroupModel();
            this.groupModel.idAttribute = 'url_proyecto';
            this.groupModel.set({'url_proyecto': group},{'silent':true});

            if ( this.groupView instanceof Backbone.View ){
                this.groupView.stopListening();
                this.groupView.undelegateEvents();
            }

            this.groupView = new app.GroupView({ model: this.groupModel, parameters: { tab: tab } });
            this.groupModel.fetch();
        },

        /**
        * get survey
        * @param survey
        */
        getSurvey: function (survey, queryString) {

            var queries = this.parseQueryString(queryString);

            this.surveyModel = new app.SurveyModel();
            this.surveyModel.idAttribute = 'url_encuesta';
            this.surveyModel.set({'url_encuesta': survey}, {'silent':true});

            if( this.surveyView instanceof Backbone.View ) {
                this.surveyView.stopListening();
                this.surveyView.undelegateEvents();
            }

            this.surveyView = new app.SurveyView( {model: this.surveyModel, parameters: {'dataFilter': queries} });

            this.surveyModel.fetch();
        },

        /**
        * get survey preview
        * @param survey
        */
        getSurveyReview: function (survey, usersurvey) {

            this.surveyModel = new app.SurveyModel();
            this.surveyModel.idAttribute = 'url_encuesta';
            this.surveyModel.set({'url_encuesta': survey}, {silent:true});

            if( this.surveyPreview instanceof Backbone.View ) {
                this.surveyPreview.stopListening();
                this.surveyPreview.undelegateEvents();
            }

            this.surveyPreview = new app.SurveyReview({ model:this.surveyModel });

            this.surveyModel.fetch({ data:{'codigo_usuario_encuesta' : usersurvey} });
        },

        /**
        * show step user profile view
        * @param String nickname
        */
        getStepProfile: function (user) {

            this.userProfileModel = new app.UserModel();
            this.userProfileModel.idAttribute = 'codigo_usuario';
            this.userProfileModel.set({'codigo_usuario': user}, {'silent':true});

            if ( this.stepProfileView instanceof Backbone.View ){
                this.stepProfileView.stopListening();
                this.stepProfileView.undelegateEvents();
            }

            this.stepProfileView = new app.StepProfileView( {model: this.userProfileModel } );

            this.userProfileModel.fetch({data: {type:'encrypt'}});
        },

        /**
        * show user profile entity view
        * @param String id
        */
        getConfirmProfileEntity: function (user) {

            this.projectModel = new app.ProjectModel();
            this.projectModel.idAttribute = 'codigo_usuario';
            this.projectModel.set({'codigo_usuario': user}, {'silent':true});

            if ( this.confirmProfileEntityView instanceof Backbone.View ){
                this.confirmProfileEntityView.stopListening();
                this.confirmProfileEntityView.undelegateEvents();
            }

            this.confirmProfileEntityView = new app.ConfirmProfileEntityView({ model: this.projectModel });
            this.projectModel.fetch({data: {type:'encrypt'}});
        },

        /**
        * initialize settings of register
        */
        initRegister: function () {

            var modelRegisterSurvey = new app.SurveyModel();
            modelRegisterSurvey.url = function () {
                return window.Misc.urlFull( Route.route('encuesta.register') );
            };

            if( this.surveyView instanceof Backbone.View ) {
                this.surveyView.stopListening();
                this.surveyView.undelegateEvents();
            }

            this.surveyView = new app.SurveyView({
                el: $('#register-section #survey-content'),
                model: modelRegisterSurvey
            });

            if( $('#register-section #survey-content').length )
                modelRegisterSurvey.fetch();
        },

        /**
        * Init Main Notification
        */
        getNotificationMain: function () {

            if ( this.notificationListView instanceof Backbone.View ){
                this.notificationListView.stopListening();
                this.notificationListView.undelegateEvents();
            }

            // Render view notificationListView base
            this.notificationListView = new app.NotificationListView( {collection: this.notificationList} );
            this.notificationListView.render();
            this.notificationListView.trigger('getdata');

        },

        /**
        * Init Main Payment
        */
        getPayment: function (payment) {

            var parameters = { 'purchase': payment };
            this.marketplacePaymentView = new app.MarketplacePaymentView( {parameters:parameters} );
            this.marketplacePaymentView.render();
        },

        /**
        * apply to program
        * @param String convocatoria
        * @param String step
        * @param String queryString
        */
        applyToProgram: function (convocatoria, step, queryString) {

            var queries = this.parseQueryString(queryString);

            var parameters = {
                url_convocatoria: convocatoria,
                step: step,
                dataFilter: queries
            };

            if( this.applyProgramView instanceof Backbone.View ) {
                this.applyProgramView.stopListening();
                this.applyProgramView.undelegateEvents();
            }

            // instance and render apply program view
            this.applyProgramView = new app.ApplyProgramView( {parameters: parameters} );
            this.applyProgramView.trigger('getdata');
        },

        /**
        * show create form mentor
        * @param user
        */
        getMentoringCreateMentor: function () {

            this.metoringSwitchRoles.parameters = {'action': 'mentor' };
            this.metoringSwitchRoles.render();
        },

        /**
        * Init Main Group
        */
        getMentorsMain: function (queryString) {

            var queries = this.parseQueryString(queryString);
            this.metoringSwitchRoles.parameters = {'tab': 'mentores', 'action': 'mentores', 'dataFilter': queries};
            this.metoringSwitchRoles.render();
        },

        /**
        * show view mentor
        * @param user
        */
        getMentorProfile: function (mentor) {

            this.mentorProfileModel = new app.MentorModel();

            this.mentorProfileModel.idAttribute = 'codigo_usuario';
            this.mentorProfileModel.set({'codigo_usuario': mentor}, {'silent':true});

            if ( this.profileMentorView instanceof Backbone.View ){
                this.profileMentorView.stopListening();
                this.profileMentorView.undelegateEvents();
            }

            this.profileMentorView = new app.ProfileMentorView({ model: this.mentorProfileModel });
            this.mentorProfileModel.fetch();
        },

        /**
        * Init mentoring to evaluation mentor
        */
        toEvaluationMentor: function (user) {

            // render view evaluation mentor
            this.adviceEvalModel = new app.AdviceModel();
            this.adviceEvalModel.idAttribute = 'codigo_asesoria';
            this.adviceEvalModel.set({'codigo_asesoria': user}, {'silent':true});

            if ( this.mentorEvaluationView instanceof Backbone.View ){
                this.mentorEvaluationView.stopListening();
                this.mentorEvaluationView.undelegateEvents();
            }

            this.mentorEvaluationView = new app.MentorEvaluationView({ model: this.adviceEvalModel });
            this.adviceEvalModel.fetch({data: {type:'encrypt'}});
        },

        /**
        * show view discussion
        * @param discussion
        */
        getDiscussion: function (discussion) {

            // render view discussion
            this.discussionModel = new app.DiscussionModel();
            this.discussionModel.idAttribute = 'codigo_discucion';
            this.discussionModel.set({'codigo_discucion': discussion}, {'silent':true});

            if ( this.discussionView instanceof Backbone.View ){
                this.discussionView.stopListening();
                this.discussionView.undelegateEvents();
            }

            this.discussionView = new app.DiscussionView({ model: this.discussionModel });
            this.discussionModel.fetch();
        },

        /**
        * show list evaluator
        */
        getEvaluationProjectsMain: function (queryString) {

            var queries = this.parseQueryString(queryString);

            var parameters = {
                section: 'evaluationList',
                dataFilter: queries
            };

            this.evaluationProjectBase.parameters = _.extend({}, this.evaluationProjectBase.parameters, parameters);
            this.evaluationProjectBase.render();
        },

        /**
        * show view evaluator
        */
        getEvaluationProject: function (evaluation) {

            this.projectEvaluationModel = new app.ProjectEvaluationModel();
            this.projectEvaluationModel.set({'url_asignacion_jurado': evaluation}, {'silent':true});


            if ( this.evaluationProjectDetailView instanceof Backbone.View ){
                this.evaluationProjectDetailView.stopListening();
                this.evaluationProjectDetailView.undelegateEvents();
            }

            this.evaluationProjectDetailView = new app.EvaluationProjectDetailView({ model: this.projectEvaluationModel });
            this.projectEvaluationModel.fetch();
        },

        /**
        * show commitment middleware
        */
        getCommitmentMiddleware: function (compromiso) {

            $('#form-commitment-middleware :submit').off('click');
            $('#form-commitment-middleware :submit').on('click', function (event) {
                event.preventDefault();

                var $elForm = $(event.target).closest('form');

                // Confirm commitment
                this.confirmCommitment = new app.ConfirmWindow({
                    // model: this.model,
                    parameters: {
                        template: _.template( ($('#commitment-confirm-tpl').html() || '') ),
                        titleConfirm: '¡Aceptar carta de compromiso!',
                        onConfirm: function () {
                            var _self = this;

                            $elForm.submit();
                        }
                    }
                });
                this.confirmCommitment.render();
            });
        }

    }) );

})(jQuery, this, this.document);
