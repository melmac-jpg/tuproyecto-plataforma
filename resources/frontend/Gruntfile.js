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
				// 	except: ['moment']
				// }
			},
			landing: {
				files: {
						'../../public/js/vendor/vendor-landing.min.js': [
							'./app/libs/jquery/dist/jquery.js',
					 		'./app/libs/jquery-ui/ui/core.js',
					 		'./app/libs/jquery-ui/ui/widget.js',
					 		'./app/libs/jquery-ui/ui/menu.js',
					 		'./app/libs/jquery-ui/ui/button.js',
					 		'./app/libs/jquery-ui/ui/mouse.js',
					 		'./app/libs/jquery-ui/ui/draggable.js',
						 	'./app/libs/jquery-ui/ui/resizable.js',
					 		'./app/libs/jquery-ui/ui/position.js',
					 		'./app/libs/jquery-ui/ui/effect.js',
					 		'./app/libs/jquery-ui/ui/autocomplete.js',
						 	'./app/libs/jquery-ui/ui/dialog.js',
							'./app/libs/Materialize/js/initial.js',
						 	'./app/libs/Materialize/js/global.js',
						 	'./app/libs/Materialize/js/animation.js',
						 	'./app/libs/Materialize/js/dropdown.js',
						 	'./app/libs/Materialize/js/character_counter.js',
						 	'./app/libs/Materialize/js/forms.js',
							'./app/libs/foundation/js/foundation.js',
						 	'./app/libs/underscore/underscore.js',
						 	'./app/libs/backbone/backbone.js',
						 	'./app/libs/backbone.paginator/lib/backbone.paginator.js',
						 	'./app/libs/slick.js/slick/slick.js',
						 	'./app/libs/perfect-scrollbar/js/perfect-scrollbar.jquery.js',
						 	'./app/libs/sticky/jquery.sticky.js',
						 	'./app/libs/swfobject/swfobject/src/swfobject.js',
						 	'./app/libs/froogaloop/froogaloop.js',
						 	'./app/libs/mediaelement/build/mediaelement-and-player.js',
						 	'./app/libs/jQuery.dotdotdot/src/jquery.dotdotdot.js',
						 	'./app/scripts/helpers/routes.min.js',
						 	'./app/libs/moment/moment.js',
						 	'./app/libs/moment/locale/es.js',
						 	'./app/libs/moment-duration-format/lib/moment-duration-format.js',
						 	'./app/libs/chosen/chosen.jquery.js',
							'./app/libs/select2/dist/js/select2.js',
						 	'./app/libs/select2/dist/js/i18n/es.js',
						 	'./app/libs/stellar/src/jquery.stellar.js'
						],
						'../../public/js/landing.min.js': [
							'./app/scripts/helpers/states.js',
							'./app/scripts/helpers/misc.js',
							'./app/scripts/models/sociallogin.js',
							'./app/scripts/models/callstageuser.js',
							'./app/scripts/models/project.js',
							'./app/scripts/views/login/usersignup.js',
							'./app/scripts/views/login/sociallogin.js',
							'./app/scripts/views/project/form/projectcreate.js',
							'./app/scripts/routers/routeslanding.js',
							'./app/scripts/initlanding.js',
							'./app/scripts/animated.js'
						]
					}
			},
			app: {
				files: {
					 '../../public/js/vendor/modernizr.min.js': ['./app/libs/foundation/js/vendor/modernizr.js'],
					 '../../public/js/vendor/vendor.min.js': [
					 		'./app/libs/jquery/dist/jquery.js',
					 		'./app/libs/jquery-ui/ui/core.js',
					 		'./app/libs/jquery-ui/ui/widget.js',
					 		'./app/libs/jquery-ui/ui/menu.js',
					 		'./app/libs/jquery-ui/ui/button.js',
					 		'./app/libs/jquery-ui/ui/mouse.js',
					 		'./app/libs/jquery-ui/ui/draggable.js',
						 	'./app/libs/jquery-ui/ui/resizable.js',
					 		'./app/libs/jquery-ui/ui/position.js',
					 		'./app/libs/jquery-ui/ui/effect.js',
					 		'./app/libs/jquery-ui/ui/autocomplete.js',
						 	'./app/libs/jquery-ui/ui/dialog.js',
						 	'./app/libs/jquery-ui/ui/spinner.js',
						 	'./app/libs/Materialize/js/initial.js',
						 	'./app/libs/Materialize/js/global.js',
						 	'./app/libs/Materialize/js/animation.js',
						 	'./app/libs/Materialize/js/waves.js',
						 	'./app/libs/Materialize/js/buttons.js',
						 	'./app/libs/Materialize/js/dropdown.js',
						 	'./app/libs/Materialize/js/character_counter.js',
						 	'./app/libs/Materialize/js/velocity.min.js',
						 	'./app/libs/Materialize/js/forms.js',
						 	'./app/libs/Materialize/js/cards.js',
						 	'./app/libs/Materialize/js/scrollspy.js',
						 	'./app/libs/Materialize/js/hammer.min.js',
						 	'./app/libs/Materialize/js/jquery.hammer.js',
						 	'./app/libs/Materialize/js/slider.js',
						 	'./app/libs/Materialize/js/collapsible.js',
						 	'./app/libs/Materialize/js/sideNav.js',
						 	'./app/libs/Materialize/extras/noUiSlider/nouislider.js',
						 	'./app/libs/foundation/js/foundation.js',
						 	'./app/libs/underscore/underscore.js',
						 	'./app/libs/backbone/backbone.js',
						 	'./app/libs/backbone.paginator/lib/backbone.paginator.js',
						 	'./app/libs/jquery.tagsinput/src/jquery.tagsinput.js',
						 	'./app/libs/chosen/chosen.jquery.js',
						 	'./app/libs/wysiwyg.js/src/wysiwyg.js',
						 	'./app/libs/wysiwyg.js/src/wysiwyg-editor.js',
						 	'./app/libs/jqcloud2/dist/jqcloud.js',
						 	'./app/libs/swfobject/swfobject/src/swfobject.js',
						 	'./app/libs/foundation-datepicker/js/foundation-datepicker.js',
						 	'./app/libs/slick.js/slick/slick.js',
						 	'./app/libs/fineuploader-dist/dist/all.fine-uploader.js',
						 	'./app/libs/fineuploader-dist/dist/jquery.fine-uploader.js',
						 	'./app/libs/jcrop/js/jquery.Jcrop.js',
						 	'./app/libs/moment/moment.js',
						 	'./app/libs/moment/locale/es.js',
						 	'./app/libs/moment-duration-format/lib/moment-duration-format.js',
						 	'./app/libs/fullcalendar/dist/fullcalendar.js',
						 	'./app/libs/fullcalendar/dist/lang/es.js',
						 	'./app/libs/datetimepicker/build/jquery.datetimepicker.full.js',
						 	'./app/libs/sticky/jquery.sticky.js',
						 	'./app/libs/perfect-scrollbar/js/perfect-scrollbar.jquery.js',
						 	'./app/libs/alertify.js/lib/alertify.js',
						 	'./app/libs/stellar/src/jquery.stellar.js',
						 	'./app/libs/froogaloop/froogaloop.js',
						 	'./app/libs/mediaelement/build/mediaelement-and-player.js',
						 	'./app/libs/imagelightbox/src/imagelightbox.js',
						 	'./app/libs/HTML5-Desktop-Notifications/desktop-notify.js',
						 	'./app/libs/select2/dist/js/select2.js',
						 	'./app/libs/select2/dist/js/i18n/es.js',
						 	'./app/libs/cldrjs/dist/cldr.js',
						 	'./app/libs/cldrjs/dist/cldr/event.js',
						 	'./app/libs/cldrjs/dist/cldr/supplemental.js',
						 	'./app/libs/globalize/dist/globalize.js',
						 	'./app/libs/globalize/dist/globalize/number.js',
						 	'./app/libs/globalize/dist/globalize/plural.js',
						 	'./app/libs/globalize/dist/globalize/currency.js',
						 	'./app/libs/jQuery.dotdotdot/src/jquery.dotdotdot.js',
						 	'./app/libs/jquery.inputmask/dist/inputmask/inputmask.js',
						 	'./app/libs/jquery.inputmask/dist/inputmask/inputmask.extensions.js',
						 	'./app/libs/jquery.inputmask/dist/inputmask/inputmask.numeric.extensions.js',
						 	'./app/libs/jquery.inputmask/dist/inputmask/inputmask.phone.extensions.js',
						 	'./app/libs/jquery.inputmask/dist/inputmask/jquery.inputmask.js',
						 	'./app/libs/chart.js/dist/Chart.js',
						 	'./app/scripts/helpers/events-priority.js',
						 	'./app/scripts/helpers/routes.min.js'
						],
						'../../public/js/app.min.js': [
							'./app/scripts/helpers/states.js',
							'./app/scripts/helpers/misc.js',
							'./app/scripts/helpers/wysiwyg-config.js',
							'./app/scripts/helpers/mep-woopranalytics.js',
							'./app/scripts/helpers/image-uploader-crop.js',
							'./app/scripts/views/login/usersignup.js',
							'./app/scripts/views/login/sociallogin.js',
							'./app/scripts/models/sociallogin.js',
							'./app/scripts/models/breadcrumb.js',
							'./app/scripts/models/forumtagcloud.js',
							'./app/scripts/models/forum.js',
							'./app/scripts/models/forumcategory.js',
							'./app/scripts/models/forumcomment.js',
							'./app/scripts/models/wallpost.js',
							'./app/scripts/models/urlmetadata.js',
							'./app/scripts/models/wallcomment.js',
							'./app/scripts/models/user.js',
							'./app/scripts/models/advice.js',
							'./app/scripts/models/mentoring.js',
							'./app/scripts/models/event.js',
							'./app/scripts/models/like.js',
							'./app/scripts/models/project.js',
							'./app/scripts/models/projectbusinessmodel.js',
							'./app/scripts/models/call.js',
							'./app/scripts/models/callstageuser.js',
							'./app/scripts/models/team.js',
							'./app/scripts/models/survey.js',
							'./app/scripts/models/course.js',
							'./app/scripts/models/coursetheme.js',
							'./app/scripts/models/coursethemeattached.js',
							'./app/scripts/models/courseattachment.js',
							'./app/scripts/models/registrationcourse.js',
							'./app/scripts/models/blogarticle.js',
							'./app/scripts/models/discussionblog.js',
							'./app/scripts/models/mentoringevaluation.js',
							'./app/scripts/models/projectteam.js',
							'./app/scripts/models/mentor.js',
							'./app/scripts/models/mentoringtask.js',
							'./app/scripts/models/mentoringcalificationtask.js',
							'./app/scripts/models/mentoringitem.js',
							'./app/scripts/models/marketplace.js',
							'./app/scripts/models/marketplaceagreement.js',
							'./app/scripts/models/purchase.js',
							'./app/scripts/models/purchasedetail.js',
							'./app/scripts/models/mentorentrepreneur.js',
							'./app/scripts/models/calendar.js',
							'./app/scripts/models/userreason.js',
							'./app/scripts/models/usereducation.js',
							'./app/scripts/models/userspeciality.js',
							'./app/scripts/models/userinterest.js',
							'./app/scripts/models/usernetwork.js',
							'./app/scripts/models/discussionpost.js',
							'./app/scripts/models/discussioncomment.js',
							'./app/scripts/models/usernote.js',
							'./app/scripts/models/userdiscussion.js',
							'./app/scripts/models/discussionproduct.js',
							'./app/scripts/models/attachment.js',
							'./app/scripts/models/evaluationpurchase.js',
							'./app/scripts/models/discussionprogram.js',
							'./app/scripts/models/faq.js',
							'./app/scripts/models/projectinterest.js',
							'./app/scripts/models/projectsponsor.js',
							'./app/scripts/models/group.js',
							'./app/scripts/models/groupproject.js',
							'./app/scripts/models/groupcluster.js',
							'./app/scripts/models/notification.js',
							'./app/scripts/models/personeconomicsector.js',
							'./app/scripts/models/recommendation.js',
							'./app/scripts/models/mentorevaluation.js',
							'./app/scripts/models/discussionadvice.js',
							'./app/scripts/models/discussion.js',
							'./app/scripts/models/discussionparticipant.js',
							'./app/scripts/models/projectevaluation.js',
							'./app/scripts/models/itemevaluation.js',
							'./app/scripts/models/evaluationitementrepreneur.js',
							'./app/scripts/models/favorite.js',
							'./app/scripts/models/offer.js',
							'./app/scripts/models/discussionsaleagreement.js',
							'./app/scripts/collections/forums.js',
							'./app/scripts/collections/forumcategories.js',
							'./app/scripts/collections/forumcomments.js',
							'./app/scripts/collections/wallposts.js',
							'./app/scripts/collections/wallcomments.js',
							'./app/scripts/collections/likes.js',
							'./app/scripts/collections/userlikes.js',
							'./app/scripts/collections/projects.js',
							'./app/scripts/collections/projectsuser.js',
							'./app/scripts/collections/calls.js',
							'./app/scripts/collections/teams.js',
							'./app/scripts/collections/surveys.js',
							'./app/scripts/collections/surveyquestions.js',
							'./app/scripts/collections/course.js',
							'./app/scripts/collections/coursethemes.js',
							'./app/scripts/collections/courseattachments.js',
							'./app/scripts/collections/blogarticles.js',
							'./app/scripts/collections/coursethemeattachments.js',
							'./app/scripts/collections/discussionblogs.js',
							'./app/scripts/collections/events.js',
							'./app/scripts/collections/projectteams.js',
							'./app/scripts/collections/mostviewedarticles.js',
							'./app/scripts/collections/mentoringquestions.js',
							'./app/scripts/collections/mentoringsessions.js',
							'./app/scripts/collections/mentoringtasks.js',
							'./app/scripts/collections/mentoringcalificationtasks.js',
							'./app/scripts/collections/mentoringitems.js',
							'./app/scripts/collections/marketplaces.js',
							'./app/scripts/collections/projectproducts.js',
							'./app/scripts/collections/userreasons.js',
							'./app/scripts/collections/usereducation.js',
							'./app/scripts/collections/userspecialities.js',
							'./app/scripts/collections/userinterests.js',
							'./app/scripts/collections/discussionposts.js',
							'./app/scripts/collections/discussioncomments.js',
							'./app/scripts/collections/usernotes.js',
							'./app/scripts/collections/registrationcourses.js',
							'./app/scripts/collections/usernetworks.js',
							'./app/scripts/collections/users.js',
							'./app/scripts/collections/userdiscussions.js',
							'./app/scripts/collections/discussionproducts.js',
							'./app/scripts/collections/buys.js',
							'./app/scripts/collections/productattachments.js',
							'./app/scripts/collections/purchasedetails.js',
							'./app/scripts/collections/sales.js',
							'./app/scripts/collections/saledetails.js',
							'./app/scripts/collections/discussionprograms.js',
							'./app/scripts/collections/faqprograms.js',
							'./app/scripts/collections/participantsprogramuser.js',
							'./app/scripts/collections/projectinterests.js',
							'./app/scripts/collections/projectsponsors.js',
							'./app/scripts/collections/projectattachments.js',
							'./app/scripts/collections/groups.js',
							'./app/scripts/collections/groupclusters.js',
							'./app/scripts/collections/notifications.js',
							'./app/scripts/collections/personeconomicsectors.js',
							'./app/scripts/collections/mentors.js',
							'./app/scripts/collections/mentorevaluations.js',
							'./app/scripts/collections/discussionadvices.js',
							'./app/scripts/collections/discussionparticipants.js',
							'./app/scripts/collections/projectevaluations.js',
							'./app/scripts/collections/itemevaluations.js',
							'./app/scripts/collections/discussionsaleagreement.js',
							'./app/scripts/views/breadcrumb.js',
							'./app/scripts/views/menufilter.js',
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
							'./app/scripts/views/wall/wallpostconfirmhide.js',
							'./app/scripts/views/wall/wallpostlist.js',
							'./app/scripts/views/wall/wallcomment.js',
							'./app/scripts/views/wall/wallcommentlist.js',
							'./app/scripts/views/mentoring/mentoringswitchroles.js',
							'./app/scripts/views/mentoring/mentoringquestionitem.js',
							'./app/scripts/views/mentoring/mentoringquestionitemgrid.js',
							'./app/scripts/views/mentoring/mentoringquestionlist.js',
							'./app/scripts/views/mentoring/mentoringsessionlist.js',
							'./app/scripts/views/mentoring/mentoringquestion.js',
							'./app/scripts/views/mentoring/mentoringconfirmclose.js',
							'./app/scripts/views/mentoring/mentoringcalendar.js',
							'./app/scripts/views/mentoring/mentoringevalsession.js',
							'./app/scripts/views/mentoring/mentoringevalsessionitem.js',
							'./app/scripts/views/mentoring/mentoringevalsessionlist.js',
							'./app/scripts/views/mentoring/mentoringsessionitem.js',
							'./app/scripts/views/mentoring/mentoringsession.js',
							'./app/scripts/views/mentoring/scheduleadviser.js',
							'./app/scripts/views/mentoring/mentoringtask.js',
							'./app/scripts/views/mentoring/mentoringtasklist.js',
							'./app/scripts/views/mentoring/mentoringtaskconfirmremove.js',
							'./app/scripts/views/mentoring/mentoringcalificationtask.js',
							'./app/scripts/views/mentoring/mentoringcalificationtaskitem.js',
							'./app/scripts/views/mentoring/mentoringcalificationtasklist.js',
							'./app/scripts/views/mentoring/form/editmentor.js',
							'./app/scripts/views/mentoring/form/mentoreditassistance.js',
							'./app/scripts/views/mentoring/form/mentoreditexperience.js',
							'./app/scripts/views/mentoring/form/mentoreditexpertise.js',
							'./app/scripts/views/mentoring/form/creatementor.js',
							'./app/scripts/views/mentoring/form/mentorleveldevelopment.js',
							'./app/scripts/views/mentoring/form/mentoreditsocials.js',
							'./app/scripts/views/mentoring/form/mentorattachments.js',
							'./app/scripts/views/mentoring/editmentorspecialities.js',
							'./app/scripts/views/mentoring/mentorspecialitiesitem.js',
							'./app/scripts/views/mentoring/editpersoneconomicsectorlist.js',
							'./app/scripts/views/mentoring/personeconomicsectoritem.js',
							'./app/scripts/views/mentoring/mentorlist.js',
							'./app/scripts/views/mentoring/mentoritem.js',
							'./app/scripts/views/mentoring/profilementor.js',
							'./app/scripts/views/mentoring/mentoringavailability.js',
							'./app/scripts/views/mentoring/confirmremovementoring.js',
							'./app/scripts/views/mentoring/mentorevaluation.js',
							'./app/scripts/views/mentoring/mentoringquestiondocument.js',
							'./app/scripts/views/mentoring/discussionadvicelist.js',
							'./app/scripts/views/mentoring/discussionadviceitem.js',
							'./app/scripts/views/like.js',
							'./app/scripts/views/vote.js',
							'./app/scripts/views/userlikes.js',
							'./app/scripts/views/userlikeslist.js',
							'./app/scripts/views/project/project.js',
							'./app/scripts/views/project/projectlist.js',
							'./app/scripts/views/project/projectitem.js',
							'./app/scripts/views/project/projectbusinessmodel.js',
							'./app/scripts/views/project/confirmremoveproject.js',
							'./app/scripts/views/project/projectproductlist.js',
							'./app/scripts/views/project/projectproductitem.js',
							'./app/scripts/views/project/projectprogramlist.js',
							'./app/scripts/views/project/projectprogramitem.js',
							'./app/scripts/views/project/discussionprojecthide.js',
							'./app/scripts/views/project/projectprivacyactions.js',
							'./app/scripts/views/project/projectinterestitem.js',
							'./app/scripts/views/project/projectitemroster.js',
							'./app/scripts/views/project/projectmembersitem.js',
							'./app/scripts/views/project/projectsponsoritem.js',
							'./app/scripts/views/project/projectsurveylist.js',
							'./app/scripts/views/project/projectsurveyitem.js',
							'./app/scripts/views/project/form/projectcreate.js',
							'./app/scripts/views/project/form/projectstepbase.js',
							'./app/scripts/views/project/form/editproject.js',
							'./app/scripts/views/project/form/projecteditname.js',
							'./app/scripts/views/project/form/projecteditlocation.js',
							'./app/scripts/views/project/form/projecteditindustry.js',
							'./app/scripts/views/project/form/projectedittag.js',
							'./app/scripts/views/project/form/projecteditvideo.js',
							'./app/scripts/views/project/form/projecteditsocials.js',
							'./app/scripts/views/project/form/projecteditinterests.js',
							'./app/scripts/views/project/form/projecteditdescription.js',
							'./app/scripts/views/project/form/projecteditmembers.js',
							'./app/scripts/views/project/form/projecteditsponsors.js',
							'./app/scripts/views/project/form/projecteditsummary.js',
							'./app/scripts/views/project/form/projecteditdocuments.js',
							'./app/scripts/views/call/call.js',
							'./app/scripts/views/call/calllist.js',
							'./app/scripts/views/call/callitem.js',
							'./app/scripts/views/call/applytouser.js',
							'./app/scripts/views/call/discussionprogramlist.js',
							'./app/scripts/views/call/discussionprogramitem.js',
							'./app/scripts/views/call/discussionprogramhide.js',
							'./app/scripts/views/call/faqprogramlist.js',
							'./app/scripts/views/call/faqprogramitem.js',
							'./app/scripts/views/call/participantsprogramuserlist.js',
							'./app/scripts/views/call/participantsprogramusertitem.js',
							'./app/scripts/views/call/apply/applyprogram.js',
							'./app/scripts/views/call/apply/applytermsprogram.js',
							'./app/scripts/views/call/apply/applyentityprogram.js',
							'./app/scripts/views/call/apply/applyuserprogram.js',
							'./app/scripts/views/call/apply/applyformprogram.js',
							'./app/scripts/views/call/apply/applyeditentityprogram.js',
							'./app/scripts/views/call/apply/applyedituserprogram.js',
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
							'./app/scripts/views/user/userreasonitem.js',
							'./app/scripts/views/user/usereducationitem.js',
							'./app/scripts/views/user/userspecialityitem.js',
							'./app/scripts/views/user/userinterestitem.js',
							'./app/scripts/views/user/confirmremovementoring.js',
							'./app/scripts/views/user/usernetworklist.js',
							'./app/scripts/views/user/usernetworkitem.js',
							'./app/scripts/views/user/usercontactconfirmhide.js',
							'./app/scripts/views/user/userlist.js',
							'./app/scripts/views/user/useritem.js',
							'./app/scripts/views/user/pendingfriendshiplist.js',
							'./app/scripts/views/user/pendingfriendshipitem.js',
							'./app/scripts/views/user/usermessagecontact.js',
							'./app/scripts/views/user/userdiscussionlist.js',
							'./app/scripts/views/user/userdiscussionitem.js',
							'./app/scripts/views/user/usermessage.js',
							'./app/scripts/views/user/usermessagelist.js',
							'./app/scripts/views/user/usermessageitem.js',
							'./app/scripts/views/user/confirmremovediscussion.js',
							'./app/scripts/views/user/userproductlist.js',
							'./app/scripts/views/user/userproductitem.js',
							'./app/scripts/views/user/form/editprofile.js',
							'./app/scripts/views/user/form/usereditname.js',
							'./app/scripts/views/user/form/usereditlocation.js',
							'./app/scripts/views/user/form/usereditbiography.js',
							'./app/scripts/views/user/form/usereditsocials.js',
							'./app/scripts/views/user/form/usereditbasicdata.js',
							'./app/scripts/views/user/form/usereditexperience.js',
							'./app/scripts/views/user/form/usereditreasons.js',
							'./app/scripts/views/user/form/userediteducation.js',
							'./app/scripts/views/user/form/usereditspecialities.js',
							'./app/scripts/views/user/form/usereditinterests.js',
							'./app/scripts/views/user/form/buttonsfriendly.js',
							'./app/scripts/views/course/coursebrowselist.js',
							'./app/scripts/views/course/coursebrowseitem.js',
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
							'./app/scripts/views/course/discussionlist.js',
							'./app/scripts/views/course/discussionpost.js',
							'./app/scripts/views/course/coursediscussioncommentlist.js',
							'./app/scripts/views/course/coursediscussioncomment.js',
							'./app/scripts/views/course/discussionconfirmhide.js',
							'./app/scripts/views/course/discussionpostclass.js',
							'./app/scripts/views/course/discussioncommentclass.js',
							'./app/scripts/views/course/courseattachedlist.js',
							'./app/scripts/views/course/courseattacheditem.js',
							'./app/scripts/views/course/usernotelist.js',
							'./app/scripts/views/course/usernoteitem.js',
							'./app/scripts/views/course/userregistrationlist.js',
							'./app/scripts/views/course/userregistrationitem.js',
							'./app/scripts/views/course/coursebase.js',
							'./app/scripts/views/blog/articleitem.js',
							'./app/scripts/views/blog/articlelist.js',
							'./app/scripts/views/blog/article.js',
							'./app/scripts/views/blog/mostviewedarticlelist.js',
							'./app/scripts/views/blog/mostviewedarticleitem.js',
							'./app/scripts/views/blog/articlebase.js',
							'./app/scripts/views/blog/mostviewedinternalarticle.js',
							'./app/scripts/views/blog/articlediscussionitem.js',
							'./app/scripts/views/blog/articlediscussionlist.js',
							'./app/scripts/views/marketplace/marketplacebase.js',
							'./app/scripts/views/marketplace/marketplacebrowse.js',
							'./app/scripts/views/marketplace/marketplacedetail.js',
							'./app/scripts/views/marketplace/marketplaceproductitem.js',
							'./app/scripts/views/marketplace/marketplacetrendingitem.js',
							'./app/scripts/views/marketplace/marketplacetrendinglist.js',
							'./app/scripts/views/marketplace/discussionproductlist.js',
							'./app/scripts/views/marketplace/discussionproductitem.js',
							'./app/scripts/views/marketplace/marketplacepurchase.js',
							'./app/scripts/views/marketplace/discussionhide.js',
							'./app/scripts/views/marketplace/mybuylist.js',
							'./app/scripts/views/marketplace/mybuyitem.js',
							'./app/scripts/views/marketplace/saleslist.js',
							'./app/scripts/views/marketplace/salesitem.js',
							'./app/scripts/views/marketplace/saledetaillist.js',
							'./app/scripts/views/marketplace/saledetailitem.js',
							'./app/scripts/views/marketplace/marketplaceproductactions.js',
							'./app/scripts/views/marketplace/marketplacesaleactions.js',
							'./app/scripts/views/marketplace/marketplacepurchaseevaluation.js',
							'./app/scripts/views/marketplace/form/createseller.js',
							'./app/scripts/views/marketplace/form/createproduct.js',
							'./app/scripts/views/marketplace/form/marketplaceedit.js',
							'./app/scripts/views/marketplace/form/marketplaceeditbasic.js',
							'./app/scripts/views/marketplace/form/marketplaceeditsummary.js',
							'./app/scripts/views/marketplace/form/marketplaceeditclassification.js',
							'./app/scripts/views/marketplace/form/marketplaceeditdescription.js',
							'./app/scripts/views/marketplace/form/marketplaceeditlocation.js',
							'./app/scripts/views/marketplace/form/createsaleagreement.js',
							'./app/scripts/views/marketplace/form/marketplaceagreementcar.js',
							'./app/scripts/views/marketplace/productdetailgalleryimage.js',
							'./app/scripts/views/marketplace/productgalleryimage.js',
							'./app/scripts/views/marketplace/productgallery.js',
							'./app/scripts/views/marketplace/marketplacepurchaseactions.js',
							'./app/scripts/views/marketplace/marketplacepayment.js',
							'./app/scripts/views/calendar/eventitem.js',
							'./app/scripts/views/calendar/eventlist.js',
							'./app/scripts/views/calendar/event.js',
							'./app/scripts/views/middleware/verifyaccount.js',
							'./app/scripts/views/middleware/stepprofile.js',
							'./app/scripts/views/middleware/confirmprofileentity.js',
							'./app/scripts/views/filterdata.js',
							'./app/scripts/views/recommendation.js',
							'./app/scripts/views/group/groupbuttonaction.js',
							'./app/scripts/views/group/groupitem.js',
							'./app/scripts/views/group/groupitemroster.js',
							'./app/scripts/views/group/grouplist.js',
							'./app/scripts/views/group/group.js',
							'./app/scripts/views/group/groupteamitem.js',
							'./app/scripts/views/group/groupteamlist.js',
							'./app/scripts/views/group/jointocompanygroup.js',
							'./app/scripts/views/group/groupclusteritem.js',
							'./app/scripts/views/group/groupclusterlist.js',
							'./app/scripts/views/group/form/editgroup.js',
							'./app/scripts/views/survey/survey.js',
							'./app/scripts/views/survey/surveyquestion.js',
							'./app/scripts/views/survey/surveyreview.js',
							'./app/scripts/views/confirmwindow.js',
							'./app/scripts/views/notification/friendshipnotify.js',
							'./app/scripts/views/notification/generalnotify.js',
							'./app/scripts/views/notification/notificationlist.js',
							'./app/scripts/views/discussion/discussion.js',
							'./app/scripts/views/discussion/discussionlist.js',
							'./app/scripts/views/discussion/discussionitem.js',
							'./app/scripts/views/discussion/discussioncommentlist.js',
							'./app/scripts/views/discussion/discussioncommentitem.js',
							'./app/scripts/views/discussion/discussionparticipantslist.js',
							'./app/scripts/views/discussion/discussionparticipantsitem.js',
							'./app/scripts/views/evaluator/evaluationprojectbase.js',
							'./app/scripts/views/evaluator/evaluationprojectitem.js',
							'./app/scripts/views/evaluator/evaluationprojectlist.js',
							'./app/scripts/views/evaluator/evaluationprojectdetail.js',
							'./app/scripts/views/evaluator/evaluationitemlist.js',
							'./app/scripts/views/evaluator/evaluationitem.js',
							'./app/scripts/views/favorite.js',
							'./app/scripts/routers/routes.js',
							'./app/scripts/init.js',
							'./app/scripts/animated.js'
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
				update: false
			},

			// app: {
			// 	options: {
			// 		loadPath: [
			// 			'./app/libs/foundation/scss',
			// 			'./app/libs/Materialize/sass',
			// 			'./app/libs/fontawesome/scss',
			// 			'./app/libs/slick.js/slick',
			// 			'./app/libs/'
			// 		],
			// 	},
			// 	files: {
			// 		// '../../public/css/app.css': './app/scss/app.scss',
			// 		'../../public/css/application.css': './app/scss/application.scss'
			// 	}
			// },

			landing: {
				options: {
					loadPath: [
						'./app/libs/foundation/scss',
						'./app/libs/Materialize/sass',
						'./app/libs/fontawesome/scss',
						'./app/libs/slick.js/slick',
						'./app/libs/'
					],
				},
				files: {
					'../../public/css/landing.css': './app/scss/landing.scss'
				}
			}
		},

		//Minify css files
		cssmin: {
			target: {
			  files: {
			    '../../public/css/vendor.min.css': [
			    		'./app/libs/jquery-ui/themes/base/all.css',
			    		'./app/libs/chosen/chosen.css',
			    		'./app/libs/wysiwyg.js/src/wysiwyg-editor.css',
			    		'./app/libs/jqcloud2/dist/jqcloud.css',
			    		'./app/libs/foundation-datepicker/stylesheets/foundation-datepicker.css',
			    		'./app/libs/fineuploader-dist/dist/fine-uploader-new.css',
			    		'./app/libs/jcrop/css/jquery.Jcrop.css',
			    		'./app/libs/fullcalendar/dist/fullcalendar.css',
			    		'./app/libs/datetimepicker/jquery.datetimepicker.css',
			    		'./app/libs/perfect-scrollbar/css/perfect-scrollbar.css',
			    		'./app/libs/alertify.js/themes/alertify.core.css',
			    		'./app/libs/alertify.js/themes/alertify.default.css',
			    		'./app/libs/mediaelement/build/mediaelementplayer.css',
			    		'./app/libs/imagelightbox/src/imagelightbox.css',
			    		'./app/libs/select2/dist/css/select2.css',
			    		'./app/libs/nouislider/distribute/nouislider.css',
			    		'./app/libs/Materialize/extras/noUiSlider/nouislider.css'
			    	],
			    	'../../public/css/vendor-landing.min.css': [
			    		'./app/libs/jquery-ui/themes/base/all.css',
			    		'./app/libs/perfect-scrollbar/css/perfect-scrollbar.css',
			    		'./app/libs/mediaelement/build/mediaelementplayer.css',
			    		'./app/libs/chosen/chosen.css',
			    		'./app/libs/select2/dist/css/select2.css'
			    	]
			  }
			}
		},

		// copiying files
		copy: {
			main: {
				files: [
  				// move awesome fonts to public/css/ directory
					{expand: true, cwd: './app/libs/fontawesome/', src: ['fonts/**'], dest: '../../public/css/'},

					// move slick fonts to public/css/ directory
					{expand: true, cwd: './app/libs/slick.js/slick/', src: ['fonts/**'], dest: '../../public/css/'},

					// move material design icons fonts to public/css/ directory
					{expand: true, cwd: './app/libs/mdi/fonts/', src: ['**'], dest: '../../public/css/fonts/'},

					// player flashmediaelement.js and silverlightmediaelement.js for swf
					{expand: true, cwd: './app/libs/mediaelement/build/', src: ['flashmediaelement.swf'], dest: '../../public/js/vendor/', filter: 'isFile'},
					{expand: true, cwd: './app/libs/mediaelement/build/', src: ['silverlightmediaelement.xap'], dest: '../../public/js/vendor/', filter: 'isFile'}

  				//move GUI file to public dir
  				// {expand: true, cwd: './app/', src: ['gui.php'], dest: '../../public/', filter: 'isFile'}
				]
			},
			img: {
				files: [
					//move chosen's images to public/img
  				{expand: true, cwd: './app/libs/chosen/', src: ['**.png'], dest: '../../public/img/', filter: 'isFile'},

  				//move slick's images to public/img
  				{expand: true, cwd: './app/libs/slick.js/slick/', src: ['**.png','**.gif'], dest: '../../public/img/', filter: 'isFile'},

  				//move fine-uploader images to public/img
  				{expand: true, cwd: './app/libs/fineuploader-dist/dist/placeholders/', src: ['**.png','**.gif'], dest: '../../public/img/', filter: 'isFile'},

  				//move mediaelement images to public/img/mediaelement
  				{expand: true, cwd: './app/libs/mediaelement/build/', src: ['*.png','*.svg'], dest: '../../public/img/mediaelement/', filter: 'isFile'},

  				//move jQuery ui images to public/img/jquery-ui/ directory
  				{expand: true, cwd: './app/libs/jquery-ui/themes/base/images/', src: ['**.png'], dest: '../../public/img/jquery.ui/', filter: 'isFile'}
				]
			},
			js: {
				files: [
					// move extra for jquery.inputmask
					{expand: true, cwd: './app/libs/jquery.inputmask/extra/', src: ['phone-codes/**.js'], dest: '../../public/js/vendor/'}
				]
			},
			cldr: {
				files: [
					// move cldr data JSON for
					{expand: true, cwd: './app/libs/cldr-data/', src: [
						'main/es-CO/**',
						'segments/es/**',
						'supplemental/likelySubtags.json',
						'supplemental/currencyData.json',
						'supplemental/numberingSystems.json',
						'supplemental/plurals.json',
						'supplemental/ordinals.json'
					],
					dest: '../../public/cldr/'}
				]
			}
		},

		// Bust cache of the files
		cacheBust: {
			options: {
				algorithm: 'md5',
				assets: [
					'css/app.css',
					'css/application.css',
					'css/vendor.min.css',
					'css/landing.css',
					'css/vendor-landing.min.css',
					'js/app.min.js',
					'js/landing.min.js',
					'js/realtime.app.js',
					'js/vendor/vendor.min.js',
					'js/vendor/vendor-landing.min.js'
				],
				baseDir: '../../public/',
				deleteOriginals: false,
				deleteOldHashFiles: true,
				jsonOutput: true
			},

			original: {
				options: {
					hash: '',
					length: 0
				},

				files: [{
					expand: true,
					cwd: '../views/layout/',
					src: [
						'core/layout.blade.php',
						'landing/layout.blade.php'
					]
				}]
			},

			production: {
				files: [{
					expand: true,
					cwd: '../views/layout/',
					src: [
						'core/layout.blade.php',
						'landing/layout.blade.php'
					]
				}]
			}
		},

		// watch tasks
		watch: {
			cssApp: {
				files: [
					'./app/scss/*.scss',
					'./app/scss/material/**/**.scss',
					'./app/scss/site/**/**.scss',
					'!./app/scss/site/_landing.scss',
					'!./app/scss/site/_settingsland.scss',
					'!./app/scss/institution_landing.scss',
					'!./app/scss/landing.scss',
					'./Gruntfile.js'
				],
				tasks: ['sass:app'],
				options: { livereload: true }
			},

			cssLanding: {
				files: [
					'./app/scss/site/_base.scss',
					'./app/scss/material/base/*.scss',
					'./app/scss/material/module/**/**.scss',
					'./app/scss/material/state/*.scss',
					'./app/scss/landing/**/**.scss',
					'./app/scss/institution_landing.scss',
					'./app/scss/landing.scss'
				],
				tasks: ['sass:landing'],
				options: { livereload: true }
			},

			src: {
				files: ['./app/**/*.html'],
				options: { livereload: true }
			},

			jsApp: {
				files: [
					'./app/scripts/**/**.js',
					'!./app/scripts/initlanding.js',
					'!./app/scripts/routes/routeslanding.js',
					'./Gruntfile.js'
				],
				tasks: ['uglify:app'],
				options: { livereload: true }
			},

			jsLanding: {
				files: [
					'./app/scripts/helpers/**/**.js',
					'./app/scripts/views/login/**.js',
					'./app/scripts/routers/routeslanding.js',
					'./app/scripts/initlanding.js',
					'./app/scripts/animated.js',
					'./Gruntfile.js'
				],
				tasks: ['uglify:landing'],
				options: { livereload: true }
			}
		}
	});

	// Load the plugin that provides the "uglify" and "watch" task.
	grunt.loadNpmTasks('grunt-cache-bust');

	// Default task(s).
	grunt.registerTask('default', ['cssmin', 'sass', 'uglify', 'copy', 'cacheBust:production', 'watch']);
};