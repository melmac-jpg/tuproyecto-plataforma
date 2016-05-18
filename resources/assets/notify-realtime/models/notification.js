//File: models/notification.js
var mongoose = require('mongoose'),
	Schema = mongoose.Schema;


var notificationSchema = new Schema({
	title: String
});

var notification = mongoose.model('Notification', notificationSchema);
