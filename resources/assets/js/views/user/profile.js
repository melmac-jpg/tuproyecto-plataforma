/**
* Class UserProfileView extends of Backbone View
* @author TuProyecto || Desarrollador : @krobing
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.UserProfileView = Backbone.View.extend({

        el: '#user-content',
        template: _.template( ($('#user-profile-tpl').html() || '') ),
        templateDeskNotify: _.template( ($('#desktop-notify-permission-tpl').html() || '') ),
        events: {
            'click .get-databasic-user': 'onGetDataBasic',
            'click .get-wall-user': 'onGetWall',
            'click .get-projects-user': 'onGetProjects',
            'click .get-calendar-user': 'onGetCalendar',
            'click .get-preferences-user': 'onGetPreferences',
            'click .get-contacts-user': 'onGetContacts',
            'click .get-messages-user': 'onGetMessages',
            'click .get-product-user': 'onGetProducts',
            // 'click .get-surveys-user': 'onGetSurveys',
            'click #change-photo-user': 'onChangeAvatar',
            'click #request-mentoring': 'onRequestMentoring',
            'click .request-permission-notify': 'onPermissionNotify'
        },
        parameters: {
            tab: 'comunidad',
            dataFilter: {}
        },
        isDefault: true,

        /**
        * Constructor Method
        */
        initialize : function(opts) {
            _.bindAll(this, 'beforeRender', 'render', 'afterRender', 'setCoords', 'submitCropAvatar', 'onSuccessCrop', 'onErrorCrop', 'onLoadAvatar', 'onCompleteLoadAvatar', 'openModalAvatar');

            // extends parameters
            if( opts.parameters !== undefined && _.isObject(opts.parameters) )
                _.extend(this.parameters, opts.parameters);

            //Init Attributes
            this.$modalBase = $('#modal-base-tp');
            this.$modalBase.find('.content-modal').addClass('reset-content');
            this.$modalAvatarCrop = $('#modal-chage-avatar');
            this.$formAvatarCrop = $('#form-avatar-crop');
            this.$imgCropUser = $('#image-user-tocrop');
            this.$uploaderAvatar = $('#fineuploader-image-avatar');
            this.$previewAvatar = $('#avatar-preview-tocrop');
            this.jcrop_avatar = null;
            this.wallPostList = new app.WallPostList();
            this.projectList = new app.ProjectUserList();
            this.teamList = new app.TeamList();
            // this.surveysList = new app.SurveysList();
            this.reasonList = new app.UserReasonList();
            this.educationList = new app.UserEducationList();
            this.specialitiesList = new app.UserSpecialitiesList();
            this.interestsList = new app.UserInterestsList();
            this.mentorEntrepreneurModel = new app.MentorEntrepreneurModel();

            this.userNetworkModel = new app.UserNetworkModel();
            this.userDiscussionModel = new app.UserDiscussionModel();
            this.userNetworkList = new app.UserNetworkList();
            this.pendingFriendshipList = new app.UserNetworkList();
            this.marketPlaceList = new app.MarketPlaceList();
            this.notifyPermissionLevel = Notification.permission;


            this.configAvatar = {
                maxWidthImg : 240 * 2,
                maxHeightImg : 240 * 2,
                minWidthImg : 240,
                minHeightImg : 240
            };

            this.configAlert = {
                'wrapper': this.$el,
                'closeTime': 7000,
                'speedOpen': 500,
                'speedClose': 500
            };

            var _this = this;
            this.render = _.wrap(this.render, function(render) {

                _this.trigger('beforeRender');

                render();

                _this.trigger('afterRender');

                return _this;
            });

            // Events Listener
            this.listenTo( this.model, 'change', this.render );
            this.listenTo( this.model, 'request', this.loadSpinner );
            this.listenTo( this.model, 'sync', this.responseServer );
            this.on( 'beforeRender', this.beforeRender );
            this.on( 'afterRender', this.afterRender );

            // Events customize
            this.$formAvatarCrop.off('submit');
            this.$formAvatarCrop.on('submit', this.submitCropAvatar);
            $(document).off('opened.fndtn.reveal', this.$modalAvatarCrop[0]);
            $(document).on('opened.fndtn.reveal', this.$modalAvatarCrop[0], this.openModalAvatar);

            // Change modal title
            this.$modalBase.find('.inner-title-modal').html('Solicitud Mentoria').attr('area-title');

        },

        /*
        * Render View Element
        */
        render: function() {

            var attributes = this.model.toJSON(),
                _this = this;

            attributes.tab = this.parameters.tab;
            this.$el.html( this.template(attributes) );

            //Initialize reference to elements
            this.$calendarUser = this.$('#calendar-user');
            this.$buttonsConnect = this.$('#buttons-connect-user');
            this.$wrapperUserNetwork = this.$('#contacts-users-friendship');
            this.$wrapperPendingFriendship = this.$('#pending-users-confirm');
            this.$wrapperUserMessage = this.$('#user-messages');
            this.$wrapperProduct = this.$('#user-product');
            this.$wrapperPermissionNotify = this.$('#stage-permission-notification');

            // overwrite model id attribute
            if( this.model.changed.codigo_usuario !== undefined ) {
                // Overwrite id attribute of the model
                this.model.idAttribute = 'codigo_usuario';
                this.model.set({'codigo_usuario': this.model.get('codigo_usuario')},{'silent':true});
            }

            // Instance views tabs content
            this.referenceToViews();

            // render template permission notification
            this.$wrapperPermissionNotify.html( this.templateDeskNotify({permissionLevel : this.notifyPermissionLevel}) );
        },

        /**
        * reference to instande views
        */
        referenceToViews: function () {

            var _this = this;

            // Instance user sections
            if( this.model.attributes.codigo_usuario != false && this.model.attributes.codigo_usuario !== undefined && this.model.hasChanged('codigo_usuario') ) {
                if(window.Misc.checkSession(false)) {
                    // ---------------------------
                    // Instance user section views
                    // ---------------------------

                    // projects list
                    this.projectListView = new app.UserProjectListView( {
                        collection: this.projectList,
                        attributes:{
                            viewShow: 'user',
                            'srcparams-user': this.model.get('srcparams')
                        }
                    });

                    // teams list
                    // this.teamListView = new app.UserTeamListView({
                    //     collection:this.teamList,
                    //     attributes: {
                    //         'srcparams-user': this.model.get('srcparams')
                    //     }
                    // });
                    // surveys list
                    // this.surveyListView = new app.UserSurveyListView({
                    //     collection:this.surveysList,
                    //     attributes: {
                    //         'srcparams-user': this.model.get('srcparams')
                    //     }
                    // });
                    // user wall
                    this.wallPostCreate = new app.PostCreateView({
                        el: this.el,
                        collection: this.wallPostList,
                        events: {
                            'submit #form-post-wall-user': 'onStore'
                        },
                        attributes: {
                            'srcparams-user': this.model.get('srcparams'),
                            'formCreate': '#form-post-wall-user'
                        }
                    });
                    window.app.AppRouter.previewPost.trigger('reassign');
                    // user wall post list
                    this.wallPostListView = new app.UserWallPostListView({
                        collection: this.wallPostList,
                        attributes: {
                            'srcparams-user': this.model.get('srcparams')
                        }
                    });
                    this.wallPostListView['wallPostCreate'] = this.wallPostCreate;

                    // user calendar
                    this.calendar = new app.UserCalendarView();
                    this.calendar.codigo_usuario = this.model.get('codigo_usuario');


                    // instance of user Network view
                    this.userNetworkListView = new app.UserNetworkListView({
                        el: this.$wrapperUserNetwork,
                        collection: this.userNetworkList,
                        parameters: {
                            'userprofile': this.model.get('codigo_usuario')
                        }
                    });

                    if( this.model.get('owner') ) {
                        this.$wrapperPendingFriendship.css('display', 'none');

                        // instance of Pending Friendship view
                        this.pendingFriendshipListView = new app.PendingFriendshipListView({
                            el: this.$wrapperPendingFriendship,
                            collection: this.pendingFriendshipList,
                            parameters: {
                                'userprofile': this.model.get('codigo_usuario')
                            }
                        });
                    }
                    this.userProductListView = new app.UserProductListView( {
                        el: this.$wrapperProduct,
                        collection: this.marketPlaceList,
                        parameters: {
                            dataFilter: {
                                type: 'user',
                                'srcparams-user': this.model.get('codigo_usuario')
                            }
                       }
                    });
                }
            }

            if(window.Misc.checkSession(false)) {

                // if id attribute has changed
                if( this.model.hasChanged('id') ){
                     // Instance edit profile view
                    this.editProfile = new app.UserEditProfile({
                        model: this.model,
                        parameters: {
                            'reasonsList': this.reasonList,
                            'educationList': this.educationList,
                            'specialitiesList': this.specialitiesList,
                            'interestsList': this.interestsList,
                            'user': this.model.get('codigo_usuario')
                        }
                    });

                    // Only show if not owner profile
                    if( !this.model.get('owner') ) {

                        this.userNetworkModel.set({'seg_codigo_usuario': this.model.get('srcparams'), 'state_friendship' : this.model.get('state_friendship'), 'owner': true });
                        this.buttonsFriendly = new app.UserButtonsFriendlyView({
                            el: this.$buttonsConnect,
                            model: this.userNetworkModel,
                            parameters: {
                                'type_action': '',
                                'userprofile': this.model.get('codigo_usuario')
                            }
                        });
                    }
                }

                if( this.editProfile )
                    this.editProfile.render();

                // to check profile tabs
                if( this.parameters.tab.length ){
                    this.stuffTab( this.parameters.tab );
                }

                // Education
                this.educationList.fetch({
                    data: {codigo_persona: this.model.get('codigo_persona')},
                    reset: true
                });

                // Reason
                this.reasonList.fetch({
                    data: {codigo_usuario: this.model.get('codigo_usuario')},
                    reset: true
                });

                // Specialities
                this.specialitiesList.fetch({
                    data: {codigo_usuario: this.model.get('codigo_usuario')},
                    reset: true
                });

                // Interests
                this.interestsList.fetch({
                    data: {codigo_usuario: this.model.get('codigo_usuario')},
                    reset: true
                });
            }
        },

        stuffTab: function ( tab ) {
            var _this = this,
                stuffTab = {
                    'comunidad' : function() {
                        _this.onGetWall();
                    },
                    'basico' : function() {
                        _this.onGetDataBasic();
                    },
                    'proyectos' : function() {
                        _this.onGetProjects();
                    },
                    'grupos' : function() {
                        _this.onGetTeams();
                    },
                    // 'encuestas' : function() {
                    //     _this.onGetSurveys();
                    // }
                    'calendario': function(){
                        _this.onGetCalendar();
                    },
                    'preferencias': function(){
                        _this.onGetPreferences();
                    },
                    'contactos': function(){
                        _this.onGetContacts();
                    },
                    'mensajes': function(){
                        _this.onGetMessages();
                    },
                    'productos': function(){
                        _this.onGetProducts();
                    },
                    'default': function () {
                        _this.onGetWall();
                    }
                };

            if (stuffTab[tab]) {
                stuffTab[tab]();
                this.isDefault = false;

            } else {
                stuffTab['default']();
                this.isDefault = true;
            }
        },

        /**
        * Fires before of run render function
        */
        beforeRender: function() {

            // check out if already was assigned the jcrop library
            if( this.$imgCropUser.data('Jcrop') !== undefined ){
                this.jcrop_avatar = this.$imgCropUser.data('Jcrop');
                this.jcrop_avatar.destroy();
            }
        },

        /**
        * Fires before of run render function
        */
        afterRender: function() {

            this.ready();
        },

        /**
        * fires libraries js
        */
        ready: function () {
            // trigger libraries
            if( _.has($.fn, 'foundation') ){
                this.$el.foundation('abide');
                $(document).foundation('tab', 'reflow');
                $(document).foundation('equalizer', 'reflow');
                $(document).foundation('dropdown', 'reflow');
            }

            if( typeof window.initComponent.configSlick == 'function' )
                window.initComponent.configSlick();

            if( typeof window.initComponent.calendarTrigger == 'function' )
                window.initComponent.calendarTrigger();

            if( typeof window.initComponent.configScrollbar == 'function' )
                window.initComponent.configScrollbar();


            //trigger functions
            this.renderUploaderAvatar();
        },

        /**
        * Event associate with Linkedin
        */
        onAssociateLinkedin: function (e) {
            e.preventDefault();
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
        responseServer: function ( target, resp, opts ) {
            window.Misc.removeSpinner({
                'wrap': this.$el,
                'direct': true
            });
        },

        //---------Event handler for tabs content-------------------
        /**
        * Event to show basic data
        */
        onGetDataBasic: function (e) {
            // if( e !== undefined )
            //     e.preventDefault();

            // set route
            if(!this.isDefault){
                app.AppRouter.navigate( Route.route('usuario.nickname.tab', {nickname: this.model.get('nickname_usuario'), tab: 'basico'}), {trigger: false, replace: true} );
            }

            this.parameters.tab = 'basico';
        },

        /**
        * Event to show user calendar
        */
        onGetCalendar: function (e) {
            // if( e !== undefined )
            //     e.preventDefault();

            this.calendar.render();

            // set route
            if(!this.isDefault){
                app.AppRouter.navigate( Route.route('usuario.nickname.tab', {nickname: this.model.get('nickname_usuario'), tab: 'calendario'}), {trigger: false, replace: true} );
            }

            this.parameters.tab = 'calendario';
        },

        /**
        * Event to show user Preferences
        */
        onGetPreferences: function (e) {
            if( e !== undefined ){
                e.preventDefault();
                this.switchContent( e.currentTarget );
            }

            // set route
            if(!this.isDefault){
                app.AppRouter.navigate( Route.route('usuario.nickname.tab', {nickname: this.model.get('nickname_usuario'), tab: 'preferencias'}), {trigger: false, replace: true} );
            }


            this.parameters.tab = 'preferencias';
        },

        /**
        * Event to show user contacts
        */
        onGetContacts: function (e) {
            // if( e !== undefined )
            //     e.preventDefault();

            // set route
            if(!this.isDefault){
                app.AppRouter.navigate( Route.route('usuario.nickname.tab', {nickname: this.model.get('nickname_usuario'), tab: 'contactos'}), {trigger: false, replace: true} );
            }

            this.parameters.tab = 'contactos';
        },

        /**
        * Event to show user messages
        */
        onGetMessages: function (e) {
            // if( e !== undefined )
            //     e.preventDefault();

            dataFilter = this.parameters.dataFilter;
            // set route
            if(!this.isDefault){
                app.AppRouter.navigate( Route.route('usuario.nickname.tab', {nickname: this.model.get('nickname_usuario'), tab: 'mensajes'}), {trigger: false, replace: true} );
            }

            this.parameters.tab = 'mensajes';


        },

        /**
        * Event to show user projects
        */
        onGetProjects: function (e) {

            // if( e !== undefined )
                // e.preventDefault();

            var data = {'srcparams-user': this.model.get('srcparams')};

            data.type = 'user';
            this.projectListView.attributes.data = data;

            // Render project list view
            this.projectListView.render();

            // Fetch data
            this.projectListView.trigger('getData',data);

            // set route
            if(!this.isDefault){
                app.AppRouter.navigate( Route.route('usuario.nickname.tab', {nickname: this.model.get('nickname_usuario'), tab: 'proyectos'}), {trigger: false, replace: true} );
            }

            this.parameters.tab = 'proyectos';
        },

        /**
        * Event to show user teams
        */
        onGetTeams: function (e) {
            // if( e !== undefined )
            //     e.preventDefault();


            // Render project list view
            this.teamListView.render();

            // Fetch data
            this.teamList.getFirstPage( {reset: true, data:{'srcparams-user':this.model.get('srcparams')}} );

            // set route
            if(!this.isDefault){
                app.AppRouter.navigate( Route.route('usuario.nickname.tab', {nickname: this.model.get('nickname_usuario'), tab: 'grupos'}), {trigger: false, replace: true} );
            }

            this.parameters.tab = 'grupos';
        },

        /**
        * Event to show user product
        */
        onGetProducts: function (e) {
             // Render product list view
            this.userProductListView.render();
            this.userProductListView.trigger('getdata');

            // set route
            if(!this.isDefault){
                app.AppRouter.navigate( Route.route('usuario.nickname.tab', {nickname: this.model.get('nickname_usuario'), tab: 'productos'}), {trigger: false, replace: true} );
            }

            this.parameters.tab = 'productos';
        },

        /**
        * Event to show user surveys
        */
        // onGetSurveys: function (e) {
        //     if( e !== undefined )
        //         e.preventDefault();

        //     // Render project list view
        //     this.surveyListView.render();

        //     // Fetch data
        //     this.surveysList.getFirstPage( {reset: true, data:{'srcparams-user':this.model.get('srcparams')}} );

        //     // set route
        //     app.AppRouter.navigate( Route.route('usuario.nickname.tab', {nickname: this.model.get('nickname_usuario'), tab: 'encuestas'}), {trigger: false, replace: true} );

        //     this.parameters.tab = 'encuestas';
        // },

        /**
        * Event to show user wall
        */
        onGetWall: function (e) {
            // if( e !== undefined )
            //     e.preventDefault();

            this.wallPostListView.trigger('getdata');

            // set route
            if(!this.isDefault){
                app.AppRouter.navigate( Route.route('usuario.nickname.tab', {nickname: this.model.get('nickname_usuario'), tab: 'comunidad'}), {trigger: false, replace: true} );
            }

            this.parameters.tab = 'comunidad';
        },

        /**
        * switch content on tabs with another action
        * @param String content
        */
        switchContent: function (link) {

            var $link = this.$(link),
                content = '';

            this.$('#user-tabs-filter').find('> dd, .tab-title').removeClass('active');

            if( /^\#/.test($link.attr('href')) ) {
                content = $link.attr('href');
            }else {
                content = '#'+ $link.attr('aria-controls');
            }

            $(content).addClass('active')
                      .siblings('.content').removeClass('active');
        },
        // ---------End of event handler for tabs content------------------

        //-----------------------------------------------------------------

        //---------Functions and event handler for user profile image------
        /**
        * open modal for edit or change avatar
        */
        onChangeAvatar: function (e) {
            e.preventDefault();

            var _this = this;
            this.$modalAvatarCrop.foundation('reveal', 'open');

            if( _.isObject(this.jcrop_avatar) ){

                this.jcrop_avatar.setImage( this.model.get('imagen_usuario'), function () {

                    var dimImg = this.getBounds();

                    _this.changeImageCrop({
                        imgSet: _this.model.get('imagen_usuario'),
                        minWidth: _this.configAvatar.minWidthImg,
                        minHeight: _this.configAvatar.minHeightImg,
                        imgWidth: dimImg[0],
                        imgHeight: dimImg[1]
                    });

                    // Add values to the crop form
                    _this.$formAvatarCrop.find('input#crop_type').val( 'url' );
                    _this.$formAvatarCrop.find('input#file_name').val( _this.model.get('imagen_usuario') );
                    _this.$formAvatarCrop.find('input#file_type').val( (_this.model.get('imagen_usuario').split('.').slice(-1)) );
                });
            }
        },

        /**
        * handler event with avatar modal is opened
        */
        openModalAvatar: function (e) {

            var _this = this;

            if( e.namespace != 'fndtn.reveal') return;

            if( _.isObject(this.jcrop_avatar) ){
                // resize crop element
                this.jcrop_avatar.setOptions({
                    boxWidth: $('#image-crop-avatar').width(),
                    boxHeight: 0
                });
            }else {
                // create crop if does not exist
                this.setAvatarCrop(function () {
                    // settings image crop
                    _this.jcrop_avatar.setImage( _this.model.get('imagen_usuario'), function () {

                        var dimImg = this.getBounds();

                        _this.changeImageCrop({
                            imgSet: _this.model.get('imagen_usuario'),
                            minWidth: _this.configAvatar.minWidthImg,
                            minHeight: _this.configAvatar.minHeightImg,
                            imgWidth: dimImg[0],
                            imgHeight: dimImg[1]
                        });

                        // Add values to the crop form
                        _this.$formAvatarCrop.find('input#crop_type').val( 'url' );
                        _this.$formAvatarCrop.find('input#file_name').val( _this.model.get('imagen_usuario') );
                        _this.$formAvatarCrop.find('input#file_type').val( (_this.model.get('imagen_usuario').split('.').slice(-1)) );
                    });
                });
            }
        },

        /**
        * Set select on image crop
        * @param Number imgWidth
        * @param Number imgHeight
        */
        setSquare: function (imgWidth, imgHeight) {
            var minDim = Math.min(imgWidth, imgHeight);

            if( imgWidth == imgHeight ){
                return [imgWidth, imgHeight];
            }

            return [minDim, minDim];
        },

        /**
        * Set select on image crop
        * @param Number imgWidth
        * @param Number imgHeight
        */
        changeImageCrop: function (options, callback) {
            var settings = {
                imgSet: '',
                minWidth: 0,
                minHeight: 0,
                imgWidth: 0,
                imgHeight: 0,
                dimSelect: [0,0],
                ix: 0,
                iy: 0
            };

            _.extend(settings, options);

            // set properties
            settings.dimSelect = this.setSquare(settings.imgWidth, settings.imgHeight);
            settings.ix = (settings.imgWidth - settings.dimSelect[0])/2;

            // refresh options crop
            this.jcrop_avatar.setOptions({
                trueSize: [ Math.floor(settings.imgWidth), Math.floor(settings.imgHeight) ]
            });
            this.jcrop_avatar.setSelect( [settings.ix, settings.iy, settings.dimSelect[0], settings.dimSelect[1]] );

            this.$previewAvatar.attr('src', settings.imgSet);

            //run callback
            if (typeof(callback) === 'function') {
              callback.call();
            }
        },

        /**
        * Render FineUploader plugin for user avatar
        */
        renderUploaderAvatar: function () {

            var _this = this;

            this.$uploaderAvatar.fineUploader({
                debug: false,
                template: 'qq-avatar-template',
                // session: {
                //     endpoint: document.url + Route.route('file.temp'),
                //     params: {
                //         'codigo_proyecto': 0
                //     }
                // },
                request: {
                    inputName: 'file',
                    endpoint: document.url + Route.route('file.temp'),
                    customHeaders: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                        'X-XSRF-TOKEN': window.Misc.getCsrf().getCookie('XSRF-TOKEN')
                    },
                    params: {
                        '_token': $('meta[name="csrf-token"]').attr('content')
                    }
                },
                thumbnails: {
                    placeholders: {
                        waitingPath: 'img/waiting-generic.png',
                        notAvailablePath: 'img/not_available-generic.png'
                    }
                },
                autoUpload: true,
                multiple: false,
                validation: {
                    // image: {
                    //     // minWidth: _this.configAvatar.minWidthImg,
                    //     // minHeight: _this.configAvatar.minHeightImg,
                    //     maxWidth: _this.configAvatar.maxWidthImg,
                    //     maxHeight: _this.configAvatar.maxHeightImg
                    // },
                    allowedExtensions: ['jpeg', 'jpg', 'png'],
                    itemLimit: 0
                    // sizeLimit: 51200 // 50 kB = 50 * 1024 bytes
                },
                scaling: {
                    sendOriginal: true, //send images original in true
                    defaultQuality: 100 //quality of the image, range( 1 - 100 )
                },
                // Events handlers
                callbacks: {
                    onUpload: _this.onLoadAvatar,
                    onComplete: _this.onCompleteLoadAvatar
                },
                dragAndDrop: {
                    extraDropzones: [_this.$('#profile-picture-avatar')[0], $('#image-crop-avatar')]
                }
            });
        },

        /**
        * will upload image
        * @param Number id
        * @param String name
        */
        onLoadAvatar: function (id, name) {
            var $areaDrop = this.$uploaderAvatar.fineUploader('getDropTarget', id);

            if( $areaDrop !== undefined && $areaDrop.length ){
                if( $areaDrop.attr('id') == 'profile-picture-avatar' ){
                    this.$modalAvatarCrop.foundation('reveal', 'open');
                }
            }

            window.Misc.setSpinner( this.$modalAvatarCrop.find('.content-modal') );
        },

        /**
        * complete event for upload image
        * @param Number id
        * @param String name
        * @param Object res
        * @param Object xhr
        */
        onCompleteLoadAvatar: function (id, name, res, xhr) {

            var _this = this;
            if( !res.success )
                return;

            this.$uploaderAvatar.find('.qq-uploader').css( {'border': 'none'} );

            // settings image crop
            if( _this.jcrop_avatar !== null ){
                this.jcrop_avatar.setImage(res.file_path, function () {

                    var dimImg = [res.file_width, res.file_height];

                    _this.changeImageCrop({
                        imgSet: res.file_path,
                        minWidth: _this.configAvatar.minWidthImg,
                        minHeight: _this.configAvatar.minHeightImg,
                        imgWidth: res.file_width,
                        imgHeight: res.file_height
                    }, function () {
                        window.Misc.removeSpinner({
                            'wrap': _this.$modalAvatarCrop,
                            'direct': false
                        });
                    });
                });
            } else {
                this.$imgCropUser.attr('src', res.file_path);

                this.setAvatarCrop(function () {

                    _this.changeImageCrop({
                        imgSet: res.file_path,
                        minWidth: _this.configAvatar.minWidthImg,
                        minHeight: _this.configAvatar.minHeightImg,
                        imgWidth: res.file_width,
                        imgHeight: res.file_height
                    });

                    window.Misc.removeSpinner({
                        'wrap': _this.$modalAvatarCrop,
                        'direct': false
                    });
                });
            }

            // Add values to the crop form
            this.$formAvatarCrop.find('input#crop_type').val( 'name' );
            this.$formAvatarCrop.find('input#file_name').val( res.file_name );
            this.$formAvatarCrop.find('input#file_type').val( res.file_type );
        },

        /**
        * set image crop plugin
        */
        setAvatarCrop: function (callback) {
            //images crop
            var _this = this;

            this.$imgCropUser.Jcrop({
                onSelect: this.setCoords,
                onChange: this.setCoords,
                onRelease: function () {
                },
                // minSize: [this.configAvatar.minWidthImg, this.configAvatar.minHeightImg],
                // maxSize: [this.configAvatar.maxWidthImg, this.configAvatar.maxHeightImg],
                bgColor: 'black',
                bgOpacity: .4,
                setSelect: [ 0, 0, this.configAvatar.minWidthImg, this.configAvatar.minHeightImg ],
                aspectRatio:  this.configAvatar.minWidthImg / this.configAvatar.minHeightImg,
                boxWidth: $('#image-crop-avatar').width(),
                boxHeight: 0,
                allowSelect: false,
                allowResize: true
            },function(){
                _this.jcrop_avatar = this;

                if (typeof(callback) === 'function')
                    callback.call();
            });
        },

        /**
        * handler for set to coords of image crop
        * @param Object coords
        */
        setCoords: function (coords){

            var ratioLesser = this.configAvatar.minHeightImg / this.configAvatar.minWidthImg;
            var dimImg = this.jcrop_avatar !== null ? this.jcrop_avatar.getBounds() : false,
                rx = $('#preview-user-avatar').width() / coords.w,
                ry = (ratioLesser * $('#preview-user-avatar').width()) / coords.h;

            // set content height of content preview
            $('#preview-user-avatar').height( ratioLesser * $('#preview-user-avatar').width() );

            this.$formAvatarCrop.find('input.crop-x').val( coords.x );
            this.$formAvatarCrop.find('input.crop-y').val( coords.y );
            this.$formAvatarCrop.find('input.crop-w').val( coords.w );
            this.$formAvatarCrop.find('input.crop-h').val( coords.h );

            if( dimImg ){
                this.$previewAvatar.css({
                    width: Math.round(rx * dimImg[0]) + 'px',
                    height: Math.round(ry * dimImg[1]) + 'px',
                    minWidth: Math.round(rx * dimImg[0]) + 'px',
                    minHeight: Math.round(ry * dimImg[1]) + 'px',
                    marginLeft: '-' + Math.round(rx * coords.x) + 'px',
                    marginTop: '-' + Math.round(ry * coords.y) + 'px'
                });
            }
        },

        /**
        * submit event for image crop
        */
        submitCropAvatar: function(e) {
            e.preventDefault();

            var _this = this;

            var data = window.Misc.formToJson( e.target );
            data.targ_w = this.configAvatar.minWidthImg;
            data.targ_h = this.configAvatar.minHeightImg;

            window.Misc.setSpinner( this.$modalAvatarCrop.find('.content-modal') );
            this.$formAvatarCrop.find(':submit').addClass('disabled');

            $.post(document.url + Route.route('file.crop'), data, this.onSuccessCrop)
             .fail(this.onErrorCrop);
        },

        /**
        * success event for crop image
        * @param Object res
        */
        onSuccessCrop: function (resp) {

            // response success or error
            var confCrop = {},
                type = resp.success ? 'success' : 'alert',
                text = resp.success ?
                    (resp.message !== undefined ? resp.message : '')
                    : resp.errors;


            if( _.isObject( resp.errors ) ){

                var listError = '<ul>';

                $.each(resp.errors, function(field, item) {
                     listError += '<li>'+ item[0] +'</li>';
                });
                listError += '</ul>';

                text = listError;
            }

            var conf = {
                wrapper: this.$modalAvatarCrop.find('.content-modal'),
                text: text,
                type: type
            };
            confCrop = $.extend({}, this.configAlert, conf);

            if( resp.success ){
                this.$modalAvatarCrop.foundation('reveal', 'close');
                this.model.save({'imagen_usuario': resp.file_path}, {patch:true, wait:true});
            }else{
                window.Misc.showAlertBox( confCrop );
            }

            this.$formAvatarCrop.find(':submit').removeClass('disabled');
            window.Misc.removeSpinner({
                'wrap': this.$modalAvatarCrop,
                'direct': false
            });
        },

        /**
        * error event for crop image
        * @param Object jqXHR
        * @param String status
        * @param String error
        */
        onErrorCrop: function(jqXHR, status, error) {
            var confCrop = {},
                conf = {
                    wrapper: this.$modalAvatarCrop.find('.content-modal'),
                    text: 'La imagen no puede ser ajustada.',
                    type: 'alert',
                    close: true
                };

            confCrop = $.extend({}, this.configAlert, conf);

            this.$formAvatarCrop.find(':submit').removeClass('disabled');
            window.Misc.removeSpinner({
                'wrap': this.$modalAvatarCrop,
                'direct': false
            });
            window.Misc.showAlertBox( confCrop );
         },

        /**
        * Event request mentoring
        */
        onRequestMentoring: function (e) {

            if( e !== undefined)
                e.preventDefault();

            var requestMentoring = new app.RequestMentoringView( {model:this.model} );

            requestMentoring.codigo_usuario = this.model.get('codigo_usuario');

            this.$modalBase.find('.content-modal').html( requestMentoring.render().el );
            requestMentoring.ready();

            this.$modalBase.foundation('reveal', 'open');
        },

        /**
		* request permission for desktop notification
        */
        onPermissionNotify: function (e) {
        	e.preventDefault();

        	var _this = this;

        	if( this.notifyPermissionLevel !== 'granted' ) {

        		// render template permission notification
            	this.$wrapperPermissionNotify.html( this.templateDeskNotify({permissionLevel : 'waiting'}) );

				Notification.requestPermission(function (permission) {
					_this.$wrapperPermissionNotify.html( _this.templateDeskNotify({permissionLevel : permission}) );
				});
			}
        }
   });

})(jQuery, this, this.document);
