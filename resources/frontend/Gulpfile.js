/*
* dependencies
*/
var gulp = require('gulp'),
		jshint = require('gulp-jshint'),
		coffee = require('gulp-coffee'),
		uglify = require('gulp-uglify'),
		concat = require('gulp-concat'),
		copy = require('gulp-copy'),
		minifyCss = require('gulp-minify-css'),
		sass = require('gulp-ruby-sass'),
		compass = require('gulp-compass'),
		livereload = require('gulp-livereload'),
		path = require('path');


// compress landing libraries
gulp.task('compress:vendorlanding', function () {
	return gulp.src([
							'./app/libs/foundation/js/foundation.js',
							'./app/libs/underscore/underscore.js',
							'./app/libs/backbone/backbone.js',
							'./app/libs/slick.js/slick/slick.js',
							'./app/scripts/helpers/routes.min.js'
							// './app/libs/stellar/jquery.stellar.js'
						])
				.pipe( concat('vendor-landing.min.js') )
				.pipe( uglify() )
				.pipe( gulp.dest('../../public/js/vendor') );
});
// compress javascript landing
gulp.task('compress:landing', ['compress:vendorlanding'], function () {
	return gulp.src([
							'./app/scripts/helpers/misc.js',
							'./app/scripts/models/sociallogin.js',
							'./app/scripts/views/landing/*.js',
							'./app/scripts/routers/routeslanding.js',
							'./app/scripts/initlanding.js'
						])
				.pipe( concat('landing.min.js') )
				.pipe(uglify({
					mangle: true,
					compress: false
				}))
				.pipe( gulp.dest('../../public/js') )
				.pipe( livereload() );
});

// compress modernizr
gulp.task('modernizr', function () {
	return gulp.src('./app/libs/modernizr/modernizr.js')
				.pipe( uglify() )
				.pipe( gulp.dest('../../public/js/vendor') );
});
// compress jquery-ui
gulp.task('compress:jqueryui', function () {
	return gulp.src([
							'./app/libs/jquery.ui/ui/core.js',
							'./app/libs/jquery.ui/ui/widget.js',
							'./app/libs/jquery.ui/ui/menu.js',
							'./app/libs/jquery.ui/ui/button.js',
							'./app/libs/jquery.ui/ui/mouse.js',
							'./app/libs/jquery.ui/ui/draggable.js',
							'./app/libs/jquery.ui/ui/resizable.js',
							'./app/libs/jquery.ui/ui/position.js',
							'./app/libs/jquery.ui/ui/effect.js',
							'./app/libs/jquery.ui/ui/autocomplete.js',
							'./app/libs/jquery.ui/ui/dialog.js'
						])
				.pipe( concat('jquery.ui.min.js') )
				.pipe( uglify() )
				.pipe( gulp.dest('../../public/js/vendor') );
});
// compress javascript libraries
gulp.task('compress:vendor', function() {
	return gulp.src([
							'./app/libs/foundation/js/foundation.js',
							'./app/libs/underscore/underscore.js',
							'./app/libs/backbone/backbone.js',
							'./app/libs/backbone.paginator/lib/backbone.paginator.js',
							'./app/libs/jquery.tagsinput/src/jquery.tagsinput.js',
							'./app/libs/chosen/chosen.jquery.min.js',
							'./app/libs/wysiwyg.js/src/wysiwyg.js',
							'./app/libs/wysiwyg.js/src/wysiwyg-editor.js',
							'./app/libs/jqcloud2/dist/jqcloud.js',
							'./app/libs/swfobject/swfobject/src/swfobject.js',
							'./app/libs/foundation-datepicker/js/foundation-datepicker.js',
							'./app/libs/slick.js/slick/slick.js',
							'./app/libs/fine-uploader/_build/all.fine-uploader.js',
							'./app/libs/jcrop/js/jquery.Jcrop.js',
							'./app/libs/moment/moment.js',
							'./app/libs/moment/locale/es.js',
							'./app/libs/fullcalendar/dist/fullcalendar.js',
							'./app/libs/fullcalendar/dist/lang/es.js',
							'./app/libs/datetimepicker/jquery.datetimepicker.js',
							'./app/libs/sticky/jquery.sticky.js',
							'./app/libs/perfect-scrollbar/js/perfect-scrollbar.jquery.js',
							'./app/libs/alertify.js/lib/alertify.js',
							'./app/scripts/helpers/events-priority.js',
							'./app/scripts/helpers/routes.min.js'
						])
				.pipe( concat('vendor.min.js') )
				.pipe( uglify({mangle: false}) )
				.pipe( gulp.dest('../../public/js/vendor') );
});
// compress javascript application
gulp.task('compress:app', ['modernizr','compress:jqueryui','compress:vendor'], function() {
	return gulp.src([
							'./app/scripts/helpers/states.js',
							'./app/scripts/helpers/misc.js',
							'./app/scripts/helpers/wysiwyg-config.js',
							'./app/scripts/models/breadcrumb.js',
							'./app/scripts/models/forumtagcloud.js',
							'./app/scripts/models/forum.js',
							'./app/scripts/models/forumcategory.js',
							'./app/scripts/models/forumcomment.js',
							'./app/scripts/models/wallpost.js',
							'./app/scripts/models/urlmetadata.js',
							'./app/scripts/models/wallcomment.js',
							'./app/scripts/models/user.js',
							'./app/scripts/models/mentoringtheme.js',
							'./app/scripts/models/mentoringquestion.js',
							'./app/scripts/models/mentoringproject.js',
							'./app/scripts/models/advice.js',
							'./app/scripts/models/mentoring.js',
							'./app/scripts/models/mentoringcomment.js',
							'./app/scripts/models/event.js',
							'./app/scripts/models/like.js',
							'./app/scripts/models/project.js',
							'./app/scripts/models/projectcomment.js',
							'./app/scripts/models/projectbusinessmodel.js',
							'./app/scripts/models/call.js',
							'./app/scripts/models/callstageproject.js',
							'./app/scripts/models/callstageteam.js',
							'./app/scripts/models/callstageuser.js',
							'./app/scripts/models/team.js',
							'./app/scripts/models/survey.js',
							'./app/scripts/models/course.js',
							'./app/scripts/models/coursetheme.js',
							'./app/scripts/models/coursethemeattached.js',
							'./app/scripts/models/registrationcourse.js',
							'./app/scripts/models/blogarticle.js',
							'./app/scripts/models/blogarticlecomment.js',
							'./app/scripts/models/mentoringevaluation.js',
							'./app/scripts/models/projectteam.js',
							'./app/scripts/models/mentoringtask.js',
							'./app/scripts/models/mentoringcalificationtask.js',
							'./app/scripts/models/mentoringitem.js',
							'./app/scripts/models/marketplace.js',
							'./app/scripts/models/projectproduct.js',
							'./app/scripts/models/mentorentrepreneur.js',
							'./app/scripts/models/calendar.js',
							'./app/scripts/collections/forums.js',
							'./app/scripts/collections/forumcategories.js',
							'./app/scripts/collections/forumcomments.js',
							'./app/scripts/collections/wallposts.js',
							'./app/scripts/collections/wallcomments.js',
							'./app/scripts/collections/mentoringthemes.js',
							'./app/scripts/collections/mentoringquestions.js',
							'./app/scripts/collections/mentoringprojects.js',
							'./app/scripts/collections/mentoring.js',
							'./app/scripts/collections/mentoringcomments.js',
							'./app/scripts/collections/likes.js',
							'./app/scripts/collections/userlikes.js',
							'./app/scripts/collections/projects.js',
							'./app/scripts/collections/projectsuser.js',
							'./app/scripts/collections/projectcomments.js',
							'./app/scripts/collections/calls.js',
							'./app/scripts/collections/teams.js',
							'./app/scripts/collections/surveys.js',
							'./app/scripts/collections/course.js',
							'./app/scripts/collections/coursethemes.js',
							'./app/scripts/collections/blogarticles.js',
							'./app/scripts/collections/coursethemeattachments.js',
							'./app/scripts/collections/blogarticlecomments.js',
							'./app/scripts/collections/events.js',
							'./app/scripts/collections/mentoringevaluations.js',
							'./app/scripts/collections/projectteams.js',
							'./app/scripts/collections/mostviewedarticles.js',
							'./app/scripts/collections/mentoringtasks.js',
							'./app/scripts/collections/mentoringcalificationtasks.js',
							'./app/scripts/collections/mentoringitems.js',
							'./app/scripts/collections/marketplaces.js',
							'./app/scripts/collections/projectproducts.js',
							'./app/scripts/views/breadcrumb.js',
							'./app/scripts/views/paginator.js',
							'./app/scripts/views/tagcloud.js',
							'./app/scripts/views/previewpost.js',
							'./app/scripts/views/sectiontitle.js',
							'./app/scripts/views/eventmodal.js',
							'./app/scripts/views/forum/forumtitle.js',
							'./app/scripts/views/forum/forumthemeresult.js',
							'./app/scripts/views/forum/forumsearchresults.js',
							'./app/scripts/views/forum/forumcommentform.js',
							'./app/scripts/views/forum/forumcreate.js',
							'./app/scripts/views/forum/forumcategory.js',
							'./app/scripts/views/forum/forumlistcategory.js',
							'./app/scripts/views/forum/forumview.js',
							'./app/scripts/views/forum/forumcomment.js',
							'./app/scripts/views/forum/forumcommentlist.js',
							'./app/scripts/views/wall/postcreate.js',
							'./app/scripts/views/wall/wallpost.js',
							'./app/scripts/views/wall/wallpostlist.js',
							'./app/scripts/views/wall/wallcomment.js',
							'./app/scripts/views/wall/wallcommentlist.js',
							'./app/scripts/views/mentoring/mentoringtheme.js',
							'./app/scripts/views/mentoring/mentoringthemelist.js',
							'./app/scripts/views/mentoring/mentoringmentoring.js',
							'./app/scripts/views/mentoring/mentoringquestion.js',
							'./app/scripts/views/mentoring/mentoringquestionlist.js',
							'./app/scripts/views/mentoring/mentoringproject.js',
							'./app/scripts/views/mentoring/mentoringprojectlist.js',
							'./app/scripts/views/mentoring/mentoring.js',
							'./app/scripts/views/mentoring/mentoringconfirmclose.js',
							'./app/scripts/views/mentoring/mentoringcomment.js',
							'./app/scripts/views/mentoring/mentoringcommentlist.js',
							'./app/scripts/views/mentoring/mentoringcreate.js',
							'./app/scripts/views/mentoring/mentoringcalendar.js',
							'./app/scripts/views/mentoring/mentoringevalsession.js',
							'./app/scripts/views/mentoring/mentoringevalsessionitem.js',
							'./app/scripts/views/mentoring/mentoringevalsessionlist.js',
							'./app/scripts/views/mentoring/scheduleadviser.js',
							'./app/scripts/views/mentoring/mentoringevaluationlist.js',
							'./app/scripts/views/mentoring/mentoringevaluationitem.js',
							'./app/scripts/views/mentoring/mentoringsession.js',
							'./app/scripts/views/mentoring/mentoringtask.js',
							'./app/scripts/views/mentoring/mentoringtasklist.js',
							'./app/scripts/views/mentoring/mentoringtaskconfirmremove.js',
							'./app/scripts/views/mentoring/mentoringcalificationtask.js',
							'./app/scripts/views/mentoring/mentoringcalificationtaskitem.js',
							'./app/scripts/views/mentoring/mentoringcalificationtasklist.js',
							'./app/scripts/views/verifyaccount.js',
							'./app/scripts/views/like.js',
							'./app/scripts/views/userlikes.js',
							'./app/scripts/views/userlikeslist.js',
							'./app/scripts/views/project/project.js',
							'./app/scripts/views/project/projectlist.js',
							'./app/scripts/views/project/projectitem.js',
							'./app/scripts/views/project/projectcomment.js',
							'./app/scripts/views/project/projectcommentlist.js',
							'./app/scripts/views/project/projectbusinessmodel.js',
							'./app/scripts/views/project/confirmremoveproject.js',
							'./app/scripts/views/project/form/projectcreate.js',
							'./app/scripts/views/project/form/projectedit.js',
							'./app/scripts/views/project/form/projectstepbase.js',
							'./app/scripts/views/project/form/basesproject.js',
							'./app/scripts/views/project/form/additionalproject.js',
							'./app/scripts/views/project/form/stagesproject.js',
							'./app/scripts/views/project/form/financingproject.js',
							'./app/scripts/views/project/form/businessproject.js',
							'./app/scripts/views/project/form/businessmodel.js',
							'./app/scripts/views/project/form/audiovisualproject.js',
							'./app/scripts/views/project/form/projectionsproject.js',
							'./app/scripts/views/project/form/attachmentsproject.js',
							'./app/scripts/views/project/form/teamproject.js',
							'./app/scripts/views/project/form/teamprojectitem.js',
							'./app/scripts/views/project/form/teamprojectlist.js',
							'./app/scripts/views/project/form/productsproject.js',
							'./app/scripts/views/project/form/productprojectitem.js',
							'./app/scripts/views/project/form/productprojectlist.js',
							'./app/scripts/views/call/call.js',
							'./app/scripts/views/call/calllist.js',
							'./app/scripts/views/call/callitem.js',
							'./app/scripts/views/call/applytoproject.js',
							'./app/scripts/views/call/applytoteam.js',
							'./app/scripts/views/call/applytouser.js',
							'./app/scripts/views/user/profile.js',
							'./app/scripts/views/user/userprojectlist.js',
							'./app/scripts/views/user/userteamitem.js',
							'./app/scripts/views/user/userteamlist.js',
							'./app/scripts/views/user/usersurveyitem.js',
							'./app/scripts/views/user/usersurveylist.js',
							'./app/scripts/views/user/userwallpost.js',
							'./app/scripts/views/user/userwallpostlist.js',
							'./app/scripts/views/user/userwallcomment.js',
							'./app/scripts/views/user/userwallcommentlist.js',
							'./app/scripts/views/user/usercalendar.js',
							'./app/scripts/views/user/confirmmentoring.js',
							'./app/scripts/views/user/usercreateevent.js',
							'./app/scripts/views/user/confirmremoveevent.js',
							'./app/scripts/views/user/requestmentoring.js',
							'./app/scripts/views/course/courseitem.js',
							'./app/scripts/views/course/courselist.js',
							'./app/scripts/views/course/course.js',
							'./app/scripts/views/course/coursethemebase.js',
							'./app/scripts/views/course/coursecontent.js',
							'./app/scripts/views/course/coursethemelist.js',
							'./app/scripts/views/course/courseclass.js',
							'./app/scripts/views/course/coursethemeitem.js',
							'./app/scripts/views/course/coursethemeclassitem.js',
							'./app/scripts/views/course/coursethemes.js',
							'./app/scripts/views/course/coursethemeattached.js',
							'./app/scripts/views/course/courseconfirmunsubscribe.js',
							'./app/scripts/views/blog/articleitem.js',
							'./app/scripts/views/blog/articlelist.js',
							'./app/scripts/views/blog/article.js',
							'./app/scripts/views/blog/articlecomment.js',
							'./app/scripts/views/blog/articlecommentlist.js',
							'./app/scripts/views/blog/mostviewedarticlelist.js',
							'./app/scripts/views/blog/mostviewedarticleitem.js',
							'./app/scripts/views/blog/articlebase.js',
							'./app/scripts/views/marketplace/marketplacebase.js',
							'./app/scripts/views/marketplace/marketplacebrowse.js',
							'./app/scripts/views/marketplace/marketplacedetail.js',
							'./app/scripts/views/marketplace/marketplaceproductitem.js',
							'./app/scripts/views/marketplace/marketplacetrendingitem.js',
							'./app/scripts/views/marketplace/marketplacetrendinglist.js',
							'./app/scripts/views/calendar/eventitem.js',
							'./app/scripts/views/calendar/eventlist.js',
							'./app/scripts/views/calendar/event.js',
							'./app/scripts/routers/routes.js',
							'./app/scripts/init.js',
							'./app/scripts/animated.js'
						])
				.pipe( concat('app.min.js') )
				.pipe(uglify({
					mangle: false,
					compress: false
				}))
				.pipe( gulp.dest('../../public/js') )
				.pipe( livereload() );
});

// sass - scss compile
gulp.task('compass', function () {

	// Use compass for sass
	gulp.src([
						'./app/scss/app.scss',
						'./app/scss/application.scss',
						'./app/scss/landing.scss'
					])
			.pipe(compass({
				style: 'compressed',
				// config_file: './config.rb',
				project: __dirname,
				css: '../../public/css',
				font: 'fonts',
				sass: './app/scss',
				javascript: '../../public/js',
				import_path: [ './app/libs/foundation/scss', './app/libs/fontawesome/scss', './app/libs/', /*'./app/libs/chosen/sass',*/ './app/libs/slick.js/slick' ]
			}))
			.on('error', function(error) {
				// Would like to catch the error here 
				console.log(error);
				this.emit('end');
			})
			.pipe( minifyCss() )
			.pipe( gulp.dest('../../public/css') )
			.pipe( livereload() );
});

// Minify css jquery-ui
gulp.task('css-jqueryui', function() {
	return gulp.src([
								'./app/libs/jquery.ui/themes/base/all.css'
							])
				.pipe( minifyCss({compatibility: 'ie8'}) )
				.pipe( concat('jquery.ui.min.css') )
				.pipe( gulp.dest('../../public/css') );
});
// Minify css files
gulp.task('minify-css', function() {

	gulp.start('css-jqueryui');

	return gulp.src([
								'./app/libs/chosen/chosen.min.css',
								'./app/libs/wysiwyg.js/src/wysiwyg-editor.css',
								'./app/libs/jqcloud2/dist/jqcloud.css',
								'./app/libs/foundation-datepicker/stylesheets/foundation-datepicker.css',
								// './app/libs/fine-uploader/client/fineuploader-gallery.css',
								'./app/libs/fine-uploader/client/fineuploader-new.css',
								'./app/libs/jcrop/css/jquery.Jcrop.css',
								'./app/libs/fullcalendar/dist/fullcalendar.css',
								'./app/libs/datetimepicker/jquery.datetimepicker.css',
								'./app/libs/perfect-scrollbar/css/perfect-scrollbar.css',
								'./app/libs/alertify.js/themes/alertify.core.css',
								'./app/libs/alertify.js/themes/alertify.default.css'
							])
				.pipe( minifyCss({compatibility: 'ie8'}) )
				.pipe( concat('vendor.min.css') )
				.pipe( gulp.dest('../../public/css') );
});

// copying
gulp.task('copy', function () {
	//move jQuery file to public/js/vendor/ directory
	gulp.src( ['./app/libs/jquery/dist/jquery.min.js'] )
			.pipe( gulp.dest('../../public/js/vendor/') );

	// move awesome fonts to public/css/ directory
	gulp.src( ['./app/libs/fontawesome/fonts/**'] )
			.pipe( gulp.dest('../../public/css/') );

	// move slick fonts to public/css/ directory
	gulp.src( ['./app/libs/slick.js/slick/fonts/**'] )
			.pipe( gulp.dest('../../public/css/') );

	// move slick fonts to public/css/ directory
	gulp.src( ['./app/libs/mdi/fonts/**'] )
			.pipe( gulp.dest('../../public/css/fonts/') );

	// move slick fonts to public/css/ directory
	gulp.src( ['./app/libs/chosen/**.png'] )
			.pipe( gulp.dest('../../public/img/') );

	// move slick fonts to public/css/ directory
	gulp.src( ['./app/libs/slick.js/slick/**.+(png|gif)'] )
			.pipe( gulp.dest('../../public/img/') );

	// move slick fonts to public/css/ directory
	gulp.src( ['./app/libs/fine-uploader/client/placeholders/**.+(png|gif)'] )
			.pipe( gulp.dest('../../public/img/') );
});

// compiler coffee script on chosen
gulp.task('coffee:chosen', function() {
	gulp.src([
						'./app/libs/chosen/coffee/lib/abstract-chosen.coffee',
						'./app/libs/chosen/coffee/lib/select-parser.coffee',
						'./app/libs/chosen/coffee/chosen.jquery.coffee'
					])
			.pipe( coffee({bare: true}) )
			.pipe( concat('chosen.jquery.js') )
			.pipe( gulp.dest('../../public/js/vendor') )
});

// watcher task of other tasks
gulp.task('watch', function () {

	livereload.listen();
	gulp.watch(['./app/**/**.js', './Gulpfile.js'], ['compress:app', 'compress:landing']);
	gulp.watch(['./app/**/**.scss'], ['compass']);

});

// Register default task
gulp.task('default', ['minify-css', 'coffee:chosen', 'compass', 'compress:app', 'compress:landing', 'copy', 'watch']);

