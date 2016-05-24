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

	// check out, whether the user that receives exist
	User.findOne({cod: notify.receivedBy }, function (err, user) {
		if(err) new Error(err.message);

		if(!err && user) {
			notify.receivedBy = user;
		}else {
			notify.receivedBy = parseInt(notify.receivedBy);
		}

		var notification = new Notification(notify);

		notification.save(done);
	});
};
