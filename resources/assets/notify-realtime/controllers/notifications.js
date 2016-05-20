//File: controllers/notifications.js
var mongoose = require('mongoose'),
	Notification = mongoose.model('Notification'),
	User = mongoose.model('User');

/**
* Save new notification
* @param notify Object
* @param done Function
*/
exports.saveOne = function (notify, done) {

	var notification = new Notification(notify);

	notification.save(done);
};
