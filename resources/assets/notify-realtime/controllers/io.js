//File: controllers/io.js
// Require dependencies for realtime notifications
var sharedsession = require("express-socket.io-session"),
	Redis = require('ioredis'),
	redis = new Redis(),
	_ = require('underscore'),
	Misc = require('../../js/helpers/misc.js'),
	config = require('../../config/config'),
	mongoose = require('mongoose'),
	User = mongoose.model('User'),
	// Notification = mongoose.model('Notification'),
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
module.exports = function (server, io, sessionStore) {

	// Initialize attributes
	var ioUsers = {},
		hs = null,
		host = null;

	// Namespace for notifications
	var notifyio = io.of('nsp-notify').use( sharedsession(sessionStore, { autoSave: false }) );


	// Redis broadcasting
	redis.subscribe('user-channel', 'notification-channel', function(err, count) {});

	// Listen message broadcast
	redis.on('message', function(channel, message) {
		// console.log('Message Recieved: ' + message);

		message = JSON.parse(message);
		console.log( 'broadcast:: channel: %s, Event: %s', channel, message.event );

		// Streams of channel
		var toChannel = {
			'notification-channel': function () {

				// Save user notification
				getUserFromHS(hs, function (err, user) {
					if(err) console.log('getUserFromHS', err);

					var notify = message.data;

					notify.deliveredBy = user;

					Notifications.saveOne(notify, function (err) {
						if(err) console.log('Notification save', err);
					});
				});

				// Emit notifications
				if( message.data.receivedBy && notifyio.to(host).connected[ioUsers[message.data.receivedBy]] ) {
					// console.log( 'send socket::', notifyio.to(host).connected[ioUsers[message.data.receivedBy]] );
					var paramNotify = {
						title: message.data['title'],
						content: message.data['content'],
						icon: message.data['image'],

					};
					notifyio.to(host).connected[ioUsers[message.data.receivedBy]].emit(channel + ':' + message.event, paramNotify);

					getUserFromHS( notifyio.to(host).connected[ioUsers[message.data.receivedBy]].handshake, function (err, user) {
						if(err) console.log('getUserFromHS', err);

						if(user) {
							// Get last 5 notification and count to all
							Notifications.getNotsNCountOfUser(user, 5, 'name nickname avatar -_id', function (notificationsUser, notifyCount) {

								// Send notifications for user
								notifyio.to(host).connected[ioUsers[user.cod]].emit('getNotifications', notificationsUser, notifyCount);
							});
						}
					});
				}
			},

			'user-channel': function () {
				User.saveOne( message.data, function (err, user) {
					if(err) console.log('getUserFromHS', err);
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

		host = socket.handshake.headers.host.split(":").shift();
		socket.join(host);

		console.log( 'Un cliente se conecto a notificaciones', host);

		// When client was connected
		socket.on('checkuser', function (addUser) {

			var cookies = Misc.parseCookies(socket.handshake.headers['cookie']);

			addUser.id || (addUser.id = cookies._user_id);

			ioUsers[addUser.id] = socket.id;

			// Add user id to the session handshake io
			User.findOne({cod: addUser.id}, function (err, user) {
				if(err) console.log('check user', err);

				if(user) {

					if(socket.handshake.session) socket.handshake.session.user = user.id;

					hs = socket.handshake;

					// Get last 5 notification and count to all
					Notifications.getNotsNCountOfUser(user, 5, 'name nickname avatar cod -_id', function (notificationsUser, notifyCount) {

						// Send notifications for user
						socket.emit('getNotifications', notificationsUser, notifyCount);
					});
				}
			});
		});
	});
}
