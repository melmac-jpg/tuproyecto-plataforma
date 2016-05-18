//File: controllers/notifications.js
var mongoose = require('mongoose'),
	Notification = mongoose.model('Notification');

// GET - Return all notifications ib the DB
exports.fetchAll = function (req, res) {
	Notification.find(function (err, notifications) {

		if(err) res.send(500, err.message);

		res.status(200).jsonp(notifications);
	});
};

// GET - Return a Notification with specified ID
exports.fetchOne = function (req, res) {

	Notification.findById(req.params.id, function (err, notification) {
		if(err) return res.send(500, err.message);

		res.status(200).jsonp(notification);
	});
};

// POST - Insert a new notification in the DB
exports.create = function (req, res) {

	var notification = new Notification({
		title: 'Notification nueva'
	});

	notification.save(function (err, notif) {
		if(err) return res.send(500, err.message);

		res.status(200).jsonp(notif);
	});
};

// PUT - Update a register already exits
exports.update = function (req, res) {

};
