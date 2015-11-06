module.exports = function(grunt) {

	var matchdep = require('matchdep');

	// Filter devDependencies (with config string indicating file to be required)
	matchdep.filterDev('grunt-contrib-*', './package.json').forEach(grunt.loadNpmTasks);

	// Project configuration.
	grunt.initConfig({

		pkg: grunt.file.readJSON('package.json'),

		// uglify
		uglify: {
			options: {
				banner: '/*! <%= pkg.name %> - v<%= pkg.version %> - <%= grunt.template.today("yyyy-mm-dd") %> */\n',
				compress: {
					drop_console: true
				},
				beautify: false,
				mangle: true
				// mangle: {
				// 	except: ['jQuery, Foundation', 'Backbone', '_', 'Route', 'tagsInput']
				// }
			},
			landing: {
				files: {
						'../public/js/vendor/vendor-landing.min.js': [
							'./app/libs/foundation/js/foundation.js',
						 	'./app/libs/underscore/underscore.js',
						 	'./app/libs/backbone/backbone.js',
						 	'./app/libs/slick.js/slick/slick.js',
						 	'./app/libs/perfect-scrollbar/js/perfect-scrollbar.jquery.js',
						 	'./app/public/scripts/helpers/routes.min.js'
						 	// './app/libs/stellar/jquery.stellar.js'
						],
						'../public/js/landing.min.js': [
							'./app/public/scripts/helpers/misc.js',
							'./app/public/scripts/models/sociallogin.js',
							'./app/public/scripts/views/login/usersignup.js',
							'./app/public/scripts/views/login/sociallogin.js',
							'./app/public/scripts/routers/routeslanding.js',
							'./app/public/scripts/initlanding.js'
						],
				}
			},
			app: {
				files: {
					 '../public/js/vendor/modernizr.min.js': ['./app/libs/modernizr/modernizr.js'],
					 '../public/js/vendor/jquery.ui.min.js' : [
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
						],
					 '../public/js/vendor/vendor.min.js': [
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
						 	'./app/libs/stellar/src/jquery.stellar.js',
						 	'./app/public/scripts/helpers/events-priority.js',
						 	'./app/public/scripts/helpers/routes.min.js'
						],
						'../public/js/app.min.js': [
							'./app/public/scripts/helpers/states.js',
							'./app/public/scripts/helpers/misc.js',
							'./app/public/scripts/helpers/wysiwyg-config.js',
							'./app/public/scripts/views/login/usersignup.js',
							'./app/public/scripts/views/login/sociallogin.js',
							'./app/public/scripts/models/sociallogin.js',
							'./app/public/scripts/models/breadcrumb.js',
							'./app/public/scripts/models/forumtagcloud.js',
							'./app/public/scripts/models/forum.js',
							'./app/public/scripts/models/forumcategory.js',
							'./app/public/scripts/models/forumcomment.js',
							'./app/public/scripts/models/wallpost.js',
							'./app/public/scripts/models/urlmetadata.js',
							'./app/public/scripts/models/wallcomment.js',
							'./app/public/scripts/models/user.js',
							'./app/public/scripts/models/advice.js',
							'./app/public/scripts/models/mentoring.js',
							'./app/public/scripts/models/mentoringcomment.js',
							'./app/public/scripts/models/event.js',
							'./app/public/scripts/models/like.js',
							'./app/public/scripts/models/project.js',
							'./app/public/scripts/models/projectcomment.js',
							'./app/public/scripts/models/projectbusinessmodel.js',
							'./app/public/scripts/models/call.js',
							'./app/public/scripts/models/callstageproject.js',
							'./app/public/scripts/models/callstageteam.js',
							'./app/public/scripts/models/callstageuser.js',
							'./app/public/scripts/models/team.js',
							'./app/public/scripts/models/survey.js',
							'./app/public/scripts/models/course.js',
							'./app/public/scripts/models/coursetheme.js',
							'./app/public/scripts/models/coursethemeattached.js',
							'./app/public/scripts/models/registrationcourse.js',
							'./app/public/scripts/models/blogarticle.js',
							'./app/public/scripts/models/blogarticlecomment.js',
							'./app/public/scripts/models/mentoringevaluation.js',
							'./app/public/scripts/models/projectteam.js',
							'./app/public/scripts/models/mentoringtask.js',
							'./app/public/scripts/models/mentoringcalificationtask.js',
							'./app/public/scripts/models/mentoringitem.js',
							'./app/public/scripts/models/marketplace.js',
							'./app/public/scripts/models/projectproduct.js',
							'./app/public/scripts/models/mentorentrepreneur.js',
							'./app/public/scripts/models/calendar.js',
							'./app/public/scripts/models/userreason.js',
							'./app/public/scripts/models/usereducation.js',
							'./app/public/scripts/models/userspeciality.js',
							'./app/public/scripts/models/userinterest.js',
							'./app/public/scripts/models/usernetwork.js',
							'./app/public/scripts/collections/forums.js',
							'./app/public/scripts/collections/forumcategories.js',
							'./app/public/scripts/collections/forumcomments.js',
							'./app/public/scripts/collections/wallposts.js',
							'./app/public/scripts/collections/wallcomments.js',
							'./app/public/scripts/collections/likes.js',
							'./app/public/scripts/collections/userlikes.js',
							'./app/public/scripts/collections/projects.js',
							'./app/public/scripts/collections/projectsuser.js',
							'./app/public/scripts/collections/projectcomments.js',
							'./app/public/scripts/collections/calls.js',
							'./app/public/scripts/collections/teams.js',
							'./app/public/scripts/collections/surveys.js',
							'./app/public/scripts/collections/course.js',
							'./app/public/scripts/collections/coursethemes.js',
							'./app/public/scripts/collections/blogarticles.js',
							'./app/public/scripts/collections/coursethemeattachments.js',
							'./app/public/scripts/collections/blogarticlecomments.js',
							'./app/public/scripts/collections/events.js',
							'./app/public/scripts/collections/projectteams.js',
							'./app/public/scripts/collections/mostviewedarticles.js',
							'./app/public/scripts/collections/mentoringquestions.js',
							'./app/public/scripts/collections/mentoringsessions.js',
							'./app/public/scripts/collections/mentoringcomments.js',
							'./app/public/scripts/collections/mentoringtasks.js',
							'./app/public/scripts/collections/mentoringcalificationtasks.js',
							'./app/public/scripts/collections/mentoringitems.js',
							'./app/public/scripts/collections/marketplaces.js',
							'./app/public/scripts/collections/projectproducts.js',
							'./app/public/scripts/collections/userreasons.js',
							'./app/public/scripts/collections/usereducation.js',
							'./app/public/scripts/collections/userspecialities.js',
							'./app/public/scripts/collections/userinterests.js',
							'./app/public/scripts/views/breadcrumb.js',
							'./app/public/scripts/views/paginator.js',
							'./app/public/scripts/views/tagcloud.js',
							'./app/public/scripts/views/previewpost.js',
							'./app/public/scripts/views/sectiontitle.js',
							'./app/public/scripts/views/eventmodal.js',
							'./app/public/scripts/views/forum/forumtitle.js',
							'./app/public/scripts/views/forum/forumthemeresult.js',
							'./app/public/scripts/views/forum/forumsearchresults.js',
							'./app/public/scripts/views/forum/forumcommentform.js',
							'./app/public/scripts/views/forum/forumcreate.js',
							'./app/public/scripts/views/forum/forumcategory.js',
							'./app/public/scripts/views/forum/forumlistcategory.js',
							'./app/public/scripts/views/forum/forumview.js',
							'./app/public/scripts/views/forum/forumcomment.js',
							'./app/public/scripts/views/forum/forumcommentlist.js',
							'./app/public/scripts/views/wall/postcreate.js',
							'./app/public/scripts/views/wall/wallpost.js',
							'./app/public/scripts/views/wall/wallpostconfirmhide.js',
							'./app/public/scripts/views/wall/wallpostlist.js',
							'./app/public/scripts/views/wall/wallcomment.js',
							'./app/public/scripts/views/wall/wallcommentlist.js',
							'./app/public/scripts/views/mentoring/mentoringswitchroles.js',
							'./app/public/scripts/views/mentoring/mentoringquestionitem.js',
							'./app/public/scripts/views/mentoring/mentoringquestionitemgrid.js',
							'./app/public/scripts/views/mentoring/mentoringquestionlist.js',
							'./app/public/scripts/views/mentoring/mentoringsessionlist.js',
							'./app/public/scripts/views/mentoring/mentoringquestion.js',
							'./app/public/scripts/views/mentoring/mentoringconfirmclose.js',
							'./app/public/scripts/views/mentoring/mentoringcomment.js',
							'./app/public/scripts/views/mentoring/mentoringcommentlist.js',
							'./app/public/scripts/views/mentoring/mentoringcalendar.js',
							'./app/public/scripts/views/mentoring/mentoringevalsession.js',
							'./app/public/scripts/views/mentoring/mentoringevalsessionitem.js',
							'./app/public/scripts/views/mentoring/mentoringevalsessionlist.js',
							'./app/public/scripts/views/mentoring/mentoringsessionitem.js',
							'./app/public/scripts/views/mentoring/mentoringsession.js',
							'./app/public/scripts/views/mentoring/scheduleadviser.js',
							'./app/public/scripts/views/mentoring/mentoringtask.js',
							'./app/public/scripts/views/mentoring/mentoringtasklist.js',
							'./app/public/scripts/views/mentoring/mentoringtaskconfirmremove.js',
							'./app/public/scripts/views/mentoring/mentoringcalificationtask.js',
							'./app/public/scripts/views/mentoring/mentoringcalificationtaskitem.js',
							'./app/public/scripts/views/mentoring/mentoringcalificationtasklist.js',
							'./app/public/scripts/views/mentoring/form/createquestion.js',
							'./app/public/scripts/views/mentoring/mentoringavailability.js',
							'./app/public/scripts/views/mentoring/confirmremovementoring.js',
							'./app/public/scripts/views/verifyaccount.js',
							'./app/public/scripts/views/like.js',
							'./app/public/scripts/views/userlikes.js',
							'./app/public/scripts/views/userlikeslist.js',
							'./app/public/scripts/views/project/project.js',
							'./app/public/scripts/views/project/projectlist.js',
							'./app/public/scripts/views/project/projectitem.js',
							'./app/public/scripts/views/project/projectcomment.js',
							'./app/public/scripts/views/project/projectcommentlist.js',
							'./app/public/scripts/views/project/projectbusinessmodel.js',
							'./app/public/scripts/views/project/confirmremoveproject.js',
							'./app/public/scripts/views/project/form/projectcreate.js',
							'./app/public/scripts/views/project/form/projectedit.js',
							'./app/public/scripts/views/project/form/ideaedit.js',
							'./app/public/scripts/views/project/form/groupedit.js',
							'./app/public/scripts/views/project/form/companyedit.js',
							'./app/public/scripts/views/project/form/projectstepbase.js',
							'./app/public/scripts/views/project/form/basesproject.js',
							'./app/public/scripts/views/project/form/additionalproject.js',
							'./app/public/scripts/views/project/form/stagesproject.js',
							'./app/public/scripts/views/project/form/financingproject.js',
							'./app/public/scripts/views/project/form/businessproject.js',
							'./app/public/scripts/views/project/form/businessmodel.js',
							'./app/public/scripts/views/project/form/audiovisualproject.js',
							'./app/public/scripts/views/project/form/projectionsproject.js',
							'./app/public/scripts/views/project/form/attachmentsproject.js',
							'./app/public/scripts/views/project/form/teamproject.js',
							'./app/public/scripts/views/project/form/teamprojectitem.js',
							'./app/public/scripts/views/project/form/teamprojectlist.js',
							'./app/public/scripts/views/project/form/productsproject.js',
							'./app/public/scripts/views/project/form/productprojectitem.js',
							'./app/public/scripts/views/project/form/productprojectlist.js',
							'./app/public/scripts/views/project/form/companycreate.js',
							'./app/public/scripts/views/project/form/groupcreate.js',
							'./app/public/scripts/views/project/form/ideacreate.js',
							'./app/public/scripts/views/call/call.js',
							'./app/public/scripts/views/call/calllist.js',
							'./app/public/scripts/views/call/callitem.js',
							'./app/public/scripts/views/call/applytoproject.js',
							'./app/public/scripts/views/call/applytoteam.js',
							'./app/public/scripts/views/call/applytouser.js',
							'./app/public/scripts/views/user/profile.js',
							'./app/public/scripts/views/user/userprojectlist.js',
							'./app/public/scripts/views/user/userteamitem.js',
							'./app/public/scripts/views/user/userteamlist.js',
							'./app/public/scripts/views/user/usersurveyitem.js',
							'./app/public/scripts/views/user/usersurveylist.js',
							'./app/public/scripts/views/user/userwallpost.js',
							'./app/public/scripts/views/user/userwallpostlist.js',
							'./app/public/scripts/views/user/userwallcomment.js',
							'./app/public/scripts/views/user/userwallcommentlist.js',
							'./app/public/scripts/views/user/usercalendar.js',
							'./app/public/scripts/views/user/confirmmentoring.js',
							'./app/public/scripts/views/user/usercreateevent.js',
							'./app/public/scripts/views/user/confirmremoveevent.js',
							'./app/public/scripts/views/user/requestmentoring.js',
							'./app/public/scripts/views/user/userreasonitem.js',
							'./app/public/scripts/views/user/usereducationitem.js',
							'./app/public/scripts/views/user/userspecialityitem.js',
							'./app/public/scripts/views/user/userinterestitem.js',
							'./app/public/scripts/views/user/confirmremovementoring.js',
							'./app/public/scripts/views/user/form/editprofile.js',
							'./app/public/scripts/views/user/form/usereditname.js',
							'./app/public/scripts/views/user/form/usereditlocation.js',
							'./app/public/scripts/views/user/form/usereditbiography.js',
							'./app/public/scripts/views/user/form/usereditsocials.js',
							'./app/public/scripts/views/user/form/usereditrol.js',
							'./app/public/scripts/views/user/form/usereditbasicdata.js',
							'./app/public/scripts/views/user/form/usereditexperience.js',
							'./app/public/scripts/views/user/form/usereditreasons.js',
							'./app/public/scripts/views/user/form/userediteducation.js',
							'./app/public/scripts/views/user/form/usereditspecialities.js',
							'./app/public/scripts/views/user/form/usereditinterests.js',
							'./app/public/scripts/views/user/form/buttonsfriendly.js',
							'./app/public/scripts/views/course/courseitem.js',
							'./app/public/scripts/views/course/courselist.js',
							'./app/public/scripts/views/course/course.js',
							'./app/public/scripts/views/course/coursethemebase.js',
							'./app/public/scripts/views/course/coursecontent.js',
							'./app/public/scripts/views/course/coursethemelist.js',
							'./app/public/scripts/views/course/courseclass.js',
							'./app/public/scripts/views/course/coursethemeitem.js',
							'./app/public/scripts/views/course/coursethemeclassitem.js',
							'./app/public/scripts/views/course/coursethemes.js',
							'./app/public/scripts/views/course/coursethemeattached.js',
							'./app/public/scripts/views/course/courseconfirmunsubscribe.js',
							'./app/public/scripts/views/blog/articleitem.js',
							'./app/public/scripts/views/blog/articlelist.js',
							'./app/public/scripts/views/blog/article.js',
							'./app/public/scripts/views/blog/articlecomment.js',
							'./app/public/scripts/views/blog/articlecommentlist.js',
							'./app/public/scripts/views/blog/mostviewedarticlelist.js',
							'./app/public/scripts/views/blog/mostviewedarticleitem.js',
							'./app/public/scripts/views/blog/articlebase.js',
							'./app/public/scripts/views/marketplace/marketplacebase.js',
							'./app/public/scripts/views/marketplace/marketplacebrowse.js',
							'./app/public/scripts/views/marketplace/marketplacedetail.js',
							'./app/public/scripts/views/marketplace/marketplaceproductitem.js',
							'./app/public/scripts/views/marketplace/marketplacetrendingitem.js',
							'./app/public/scripts/views/marketplace/marketplacetrendinglist.js',
							'./app/public/scripts/views/calendar/eventitem.js',
							'./app/public/scripts/views/calendar/eventlist.js',
							'./app/public/scripts/views/calendar/event.js',
							'./app/public/scripts/views/filterdata.js',
							'./app/public/scripts/routers/routes.js',
							'./app/public/scripts/init.js',
							'./app/public/scripts/animated.js'
						],
				}
			}
		},

		// jshint
		// jshint: {
		// 	options: {
		// 		reporter: require('jshint-stylish')
		// 	},
		// 	all: ['./Gruntfile.js', '.app/**/*.js']
		// },

		// sass - scss compile
		sass: {
			options: {
				style: 'compressed',
				sourcemap: 'none',
				compass: true,
				update: true
			},
			dist: {
				options: {
					loadPath: [
						'./app/libs/foundation/scss',
						'./app/libs/fontawesome/scss',
						'./app/libs/',
						// './app/libs/chosen/sass',
						'./app/libs/slick.js/slick'
					],
				},
				files: {
					'../public/css/app.css': './app/scss/app.scss',
					'../public/css/application.css': './app/scss/application.scss',
					'../public/css/landing.css': './app/scss/landing.scss'
				}
			}
		},

		//Minify css files
		cssmin: {
			target: {
			  files: {
			    '../public/css/jquery.ui.min.css': [
			    		'./app/libs/jquery.ui/themes/base/all.css'
			    	],
			    '../public/css/vendor.min.css': [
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
			    	],
			    	'../public/css/vendor-landing.min.css': [
			    		'./app/libs/perfect-scrollbar/css/perfect-scrollbar.css'
			    	]
			  }
			}
		},

		// copiying files
		copy: {
			main: {
				files: [
  				//move jQuery file to public/js/vendor/ directory
  				{expand: true, cwd: './app/libs/jquery/dist/', src: ['jquery.min.js'], dest: '../public/js/vendor/', filter: 'isFile'},

  				// move awesome fonts to public/css/ directory
					{expand: true, cwd: './app/libs/fontawesome/', src: ['fonts/**'], dest: '../public/css/'},

					// move slick fonts to public/css/ directory
					{expand: true, cwd: './app/libs/slick.js/slick/', src: ['fonts/**'], dest: '../public/css/'},

					// move material design icons fonts to public/css/ directory
					{expand: true, cwd: './app/libs/mdi/fonts/', src: ['**'], dest: '../public/css/fonts/'}

  				//move GUI file to public dir
  				// {expand: true, cwd: './app/', src: ['gui.php'], dest: '../public/', filter: 'isFile'}
				]
			},
			img: {
				files: [
					//move chosen's images to public/img
  				{expand: true, cwd: './app/libs/chosen/', src: ['**.png'], dest: '../public/img/', filter: 'isFile'},

  				//move slick's images to public/img
  				{expand: true, cwd: './app/libs/slick.js/slick/', src: ['**.png','**.gif'], dest: '../public/img/', filter: 'isFile'},

  				//move fine-uploader images to public/img
  				{expand: true, cwd: './app/libs/fine-uploader/client/placeholders/', src: ['**.png','**.gif'], dest: '../public/img/', filter: 'isFile'}
				]
			},
			js: {
				files: [
					// move template directories to public/js
					// {expand: true, cwd: './app/public/scripts/', src: ['templates/**.js'], dest: '../public/js/'}
				]
			}
		},

		// compile coffescripts
		/*coffee: {
			compile: {
				options: {
					join: true,
					bare: true
				},
				files: {
					'../public/js/vendor/chosen.jquery.js': [
						'./app/libs/chosen/coffee/lib/abstract-chosen.coffee',
						'./app/libs/chosen/coffee/lib/select-parser.coffee',
						'./app/libs/chosen/coffee/chosen.jquery.coffee'
					]
				}
			}
		},*/

		// watch tasks
		watch: {
			css: {
				files: ['./app/**/**.scss'],
				tasks: ['sass:dist'],
				options: { livereload: true }
			},

			src: {
				files: ['./app/**.html'],
				options: { livereload: true }
			},

			js: {
				files: ['./app/**/**.js', './Gruntfile.js'],
				tasks: ['uglify:app'],
				options: { livereload: true }
			},

			landing: {
				files: ['./app/**/**.js'],
				tasks: ['uglify:landing'],
				options: { livereload: true }
			}
		}
	});

	// Load the plugin that provides the "uglify" and "watch" task.
	// grunt.loadNpmTasks('grunt-contrib-uglify');
	// grunt.loadNpmTasks('grunt-contrib-watch');

	// Default task(s).
	grunt.registerTask('default', ['cssmin', 'sass', 'uglify', 'copy', 'watch']);

};