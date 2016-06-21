//File: controllers/notifications.js
var mongoose = require('mongoose'),
	Notification = mongoose.model('Notification'),
	User = mongoose.model('User'),
	_ = require('underscore');

/**
* Save new notification
* @param notify Object
* @param done Function
*/
exports.saveOne = function (notify, done) {

	// check out, whether the user that receives to exists
	User.findOne({cod: notify.receivedBy }, function (err, user) {
		if(err) console.log('saving notifications::', err);

		if(!err && user) {
			notify.receivedBy = user;

			var notification = new Notification(notify);

			notification.save(done);
		}else {
			// notify.receivedBy = parseInt(notify.receivedBy);

			var newUser = new User({cod: notify.receivedBy});

			// if user that recive doesn't exists, to create the user
			newUser.save(function (err) {
				if(err) return err;

				notify.receivedBy = newUser;

				var notification = new Notification(notify);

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

		return getNotsNCount(user, settings, done);
	}else {
		var queryOne = User.findOne({cod: parseInt(user)}, function (err, user) {
			if(err) err;
		});

		return ( queryOne.then(function (user) {
			return getNotsNCount(user, settings, done);
		}) );
	}

};
function getNotsNCount(user, settings, done) {
	// Query notifications
	var notificationsUser = {},
		notifyCount = 0,
		notifyQuery = Notification.aggregate(
			{ $match: { $or: [{"receivedBy": user}, {isGlobal:true}], deletedBy: { $nin: [user] } } }
		).append([{ $match: settings.where} ]).exec(function (err, nots) {
			console.log( err );
		});

		// notifyQuery = Notification.find({
		// 	$or: [{"receivedBy": user}, {isGlobal:true}],
		// 	deletedBy: { $nin: [user] }
		// }, 'title content image deliveredBy isGlobal created readBy institution url type').where(settings.where);

	// Get notifications quantity
	// _.clone(notifyQuery).count(function (err, count) {

	// 	if(!err) notifyCount = count;

	// 	// Get notifications
	// 	notifyQuery.sort( {created:-1} ).limit(settings.limit)
	// 		.populate('receivedBy deliveredBy', settings.fields)
	// 		.populate({
	// 			path: 'readBy',
	// 			match: { '_id': user._id },
	// 			select: 'cod _id',
	// 			options: { limit: 1 }
	// 		})
	// 		.exec(function (err, nots) {
	// 			if(err) return done(notificationsUser, notifyCount, err);

	// 			notificationsUser = nots;

	// 		}).then(function (nots) {

	// 			done(notificationsUser, notifyCount);
	// 		});
	// });

	return ( notifyQuery.then(function () {
		return [notificationsUser, notifyCount];
	}) );
}
