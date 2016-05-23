//File: controllers/io.js
// Require dependencies for realtime notifications
var sharedsession = require("express-socket.io-session"),
	Redis = require('ioredis'),
	redis = new Redis(),
	Misc = require('../../js/helpers/misc.js'),
	config = require('../../config/config'),
	mongoose = require('mongoose'),
	User = mongoose.model('User'),
	Notification = mongoose.model('Notification');
	Notifications = require('./notifications');

// Get user from io handshake;
function getUserFromHS(hs, callback) {
	if(hs && hs.session && hs.session.user) {
		User.findById(hs.session.user, callback);
	} else {
		callback(true, null);
	}
}

/**
*
*/
module.exports = function (io, process, sessionStore) {

	// Initialize attributes
	var ioUsers = {},
		hs = null;

	// Namespace for notifications
	var notifyio = io.of('nsp-notify').use( sharedsession(sessionStore, { autoSave: false }) );

	// Redis broadcasting
	redis.subscribe('user-channel', 'notification-channel', function(err, count) {});

	// Listen message broadcast
	redis.on('message', function(channel, message) {
		// console.log('Message Recieved: ' + message);

		message = JSON.parse(message);
		console.log( 'Login:: channel: %s, Event: %s', channel, message.event );

		// Streams of channel
		var toChannel = {
			'notification-channel': function () {

				if( message.data.receivedBy && notifyio.connected[message.data.receivedBy] ){
					var paramNotify = {
						title: message.data['title'],
						content: message.data['content'],
						icon: message.data['image']
					};
					notifyio.connected[message.data.receivedBy].emit(channel + ':' + message.event, paramNotify);
				}

				getUserFromHS(hs, function (err, user) {
					if(err) return err;

					var notify = message.data;

					notify.deliveredBy = user;

					Notifications.saveOne(notify, function (err) {
						if(err) return err;
					});
				});
			},

			'user-channel': function () {
				User.saveOne( message.data, function (err, user) {
					if(err) return new Error(err.message);
				});
			}
		};

		// Switch channel
		if (toChannel[channel]) {
			toChannel[channel]();
		} else {
			toChannel['default']();
		}
	});

	// Listen socket connection
	notifyio.on('connection', function (socket) {
		console.log( 'Un cliente se conecto a notificaciones');

		// When client was connected
		socket.on('checkuser', function (addUser) {

			var cookies = Misc.parseCookies(socket.handshake.headers['cookie']);

			addUser.id || (addUser.id = cookies._user_id);

			ioUsers[addUser.id] = socket.id;

			// Add user id to the session handshake io
			User.findOne({cod: addUser.id}, function (err, user) {
				if(err) return err;

				socket.handshake.session.user = user.id;

				hs = socket.handshake;

				// Query noptifications
				var notificationsUser = {},
					notifyQuery = Notification.find({ $or: [{"receivedBy": user}, {"receivedBy": user.cod}], read:false })
													.sort({created:-1})
													.exec(function (err, nots) {
														if(err) return new Error(err.message);

														notificationsUser = nots;
													});

				// Send notifications for user
				socket.emit('getNotifications', notificationsUser);
			});
		});
	});
}
