//File: controllers/io.js
// require dependencies for realtime notifications
var sharedsession = require("express-socket.io-session"),
	Redis = require('ioredis'),
	redis = new Redis(),
	Misc = require('../../js/helpers/misc.js'),
	config = require('../../config/config'),
	mongoose = require('mongoose'),
	User = mongoose.model('User'),
	notifications = require('./notifications');

// Get user fron io handshake;
function getUserFromHS(hs, callback) {
	if(hs && hs.session && hs.session.user) {
		User.findById(hs.session.user, callback);
	} else {
		callback(true, null);
	}
}

module.exports = function (io, process, sessionStore) {

	// initialize attributes
	var ioUsers = {},
		hs = null;

	// namespace for notifications
	var notifyio = io.of('nsp-notify').use( sharedsession(sessionStore, { autoSave: false }) );

	// redis brotcasting
	redis.subscribe('user-channel', 'notification-channel', function(err, count) {});

	// listen message broatcast
	redis.on('message', function(channel, message) {
		// console.log('Message Recieved: ' + message);

		message = JSON.parse(message);

		// strimg with channel
		var toChannel = {
			'notification-channel': function () {
				// notifyio.emit(channel + ':' + message.event, message.data);
				// console.log( 'Login:: channel: %s, Event: %s', channel, message.event );

				getUserFromHS(hs, function (err, user) {
					if(err) return err;


					var notify = message.data;

					notify.deliveredBy = user;

					notifications.saveOne(notify, function (err) {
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

		// switch channel
		if (toChannel[channel]) {
			toChannel[channel]();
		} else {
			toChannel['default']();
		}
	});

	// listen socket connection
	notifyio.on('connection', function (socket) {
		console.log( 'Un cliente se conecto a notificaciones');

		socket.on('checkuser', function (addUser) {

			var cookies = Misc.parseCookies(socket.handshake.headers['cookie']);

			addUser.id || (addUser.id = cookies._user_id);

			ioUsers[addUser.id] = socket.id;

			User.findOne({cod: addUser.id}, function (err, user) {
				if(err) return err;

				socket.handshake.session.user = user.id;

				hs = socket.handshake;
			});

		});
	});
}
