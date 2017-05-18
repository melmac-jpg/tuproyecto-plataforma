//File: controllers/notifications.js
var mongoose = require('mongoose'),
	Notification = mongoose.model('Notification'),
	User = mongoose.model('User'),
	_ = require('underscore'),
	Globalize = require( getAssetPath(__dirname, 'libs/globalize/dist/globalize') );

// include globalize dependencies required
require( getAssetPath(__dirname, 'libs/globalize/dist/globalize/message') );
require( getAssetPath(__dirname, 'libs/globalize/dist/globalize/plural') );

// load required CLDR JSON
Globalize.load(
	require( getAssetPath(__dirname, "libs/cldr-data/supplemental/likelySubtags") ),
	require( getAssetPath(__dirname, "libs/cldr-data/supplemental/plurals") ),
	require( getAssetPath(__dirname, "libs/cldr-data/supplemental/ordinals") )
);

Globalize.loadMessages({
	"en": {
		"like": [
				"{0, plural, offset:1",
				"     =0 {Be the first to like this}",
				"     =1 {You liked this}",
				"    one {You and someone else liked this}",
				"  other {You and # others liked this}",
				"}"
			]
	},
	"es-CO": {
		"likedBy": [
			"A {count, plural, offset:2",
			"	 =1   {{firstLikedName} le}",
			"	 =2   {{firstLikedName} y a {secondLikedName} les}",
			"	other {{firstLikedName}, {secondLikedName} y a # más les}",
			"} {lastConcat}"
		]
	}
});

var locale = 'es-CO';

Globalize.locale( locale );

// Use Globalize to format a message with plural inflection.
var likedBy = Globalize.messageFormatter( "likedBy" );

/**
* Save new notification
* @param notify Object
* @param done Function
*/
exports.saveOne = function (notify, done) {

	var notification = null;

	// check out, whether the user that receives to exists
	User.findOne({cod: notify.receivedBy }, function (err, user) {
		if(err) console.log("Finding user to notify::", err);

		if(!err && user) { // save the notification for the current user

			var notifyPromise = Notification.findResource(notify, user);

			notifyPromise.then(function (notifyExists) {

				// if notification already exists then overwrite it
				if(notifyExists) {
					notification = notifyExists;

					// check out if the user already liked
					if( _.findWhere(notification.deliveredBy, { id: notify.deliveredBy.id }) === undefined ) {
						notification.deliveredBy.push( notify.deliveredBy );

						notification.title = likedBy({
							count : notification.deliveredBy.length,
							firstLikedName : _.last(notification.deliveredBy).name,
							secondLikedName : !_.isEmpty(_.initial(notification.deliveredBy)) ? _.chain(notification.deliveredBy).initial().sample().value().name : null,
							lastConcat : notify.title || null
						});

						notification.save(done);
					}

				}else {
					notify.receivedBy = user;
					notify.title = likedBy({
						count : _.isArray(notify.deliveredBy) ? notify.deliveredBy.length : 1,
						firstLikedName : _.isArray(notify.deliveredBy) ? _.last(notify.deliveredBy).name : notify.deliveredBy.name,
						secondLikedName : _.isArray(notify.deliveredBy) ? _.sample(notify.deliveredBy).name : notify.deliveredBy.name,
						lastConcat : notify.title || null
					});

					notification = new Notification(notify);

					notification.save(done);
				}

			}, function (err) {
				notify.receivedBy = user;
				notify.title = likedBy({
					count : _.isArray(notify.deliveredBy) ? notify.deliveredBy.length : 1,
					firstLikedName : _.isArray(notify.deliveredBy) ? _.last(notify.deliveredBy).name : notify.deliveredBy.name,
					secondLikedName : _.isArray(notify.deliveredBy) ? _.sample(notify.deliveredBy).name : notify.deliveredBy.name,
					lastConcat : notify.title || null
				});

				notification = new Notification(notify);

				notification.save(done);
			});

		}else {
			// notify.receivedBy = parseInt(notify.receivedBy);

			var newUser = new User({cod: notify.receivedBy});

			// if user that recive doesn't exists, to create the user
			newUser.save(function (err) {
				if(err) return err;

				notify.receivedBy = newUser;
				notify.title = likedBy({
					count : _.isArray(notify.deliveredBy) ? notify.deliveredBy.length : 1,
					firstLikedName : _.isArray(notify.deliveredBy) ? _.last(notify.deliveredBy).name : notify.deliveredBy.name,
					secondLikedName : _.isArray(notify.deliveredBy) ? _.sample(notify.deliveredBy).name : notify.deliveredBy.name,
					lastConcat : notify.title || null
				});

				notification = new Notification(notify);

				notification.save(done);
			});
		}
	});
};

/**
* Get user's notifications and count to all
* @param user Object
* @param limit Number
* @param done Function
*/
exports.getNotsNCountOfUser = function (user, options, done) {

	if( typeof arguments[1] === 'function' ) done = arguments[1];

	var defaults = {
			limit : 0,
			fields : null,
			where : null
		},
		settings = _.extend({}, defaults, _.isObject(options) ? options : {});

	if(!user) return;

	if(user instanceof mongoose.Document) {

		return Notification.getNotsNCount(user, settings, done);
	}else {
		var queryOne = User.findOne({cod: parseInt(user)}, function (err, user) {
			if(err) err;
		});

		return ( queryOne.then(function (user) {
			return Notification.getNotsNCount(user, settings, done);
		}) );
	}
};

/**
* remove user from the notification
* @param leaveNotify Object
* @param done Function
*/
exports.removeNotificationUser = function (leaveNotify, done) {

	Notification.findOne({ module: leaveNotify.module, resource: leaveNotify.resource, type: leaveNotify.type }, function (err, notification) {
		if (err) return console.log("Removing user from the notification::", err);

		if(notification) {

			notification
			.populate('receivedBy')
			.populate({
				path: 'deliveredBy',
				select: 'name nickname avatar cod'
			}, function (errIn, notify) {
				if(errIn) return console.log( "didn't could remove user from the notification::", errIn );

				// remove user from the collection of delivered by
				notify.deliveredBy.pull(leaveNotify.user._id);

				// If deliveredBy array is empty the notification will removing, else the notification will updating
				if( notify.deliveredBy.length <= 0 ) {

					notify.remove(done);
				} else {

					notify.title = likedBy({
						count : notify.deliveredBy.length,
						firstLikedName : !_.isEmpty(notify.deliveredBy) ? _.last(notify.deliveredBy).name : null,
						secondLikedName : !_.isEmpty(notify.deliveredBy) && !_.isEmpty(_.initial(notify.deliveredBy))  ? _.chain(notify.deliveredBy).initial().sample().value().name : null,
						lastConcat : leaveNotify.title || null
					});

					notify.save(done);
				}
			});
		}
	});
};
