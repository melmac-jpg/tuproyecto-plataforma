// File: controllers/io.js
// Require dependencies for realtime notifications
var sharedsession = require("express-socket.io-session"),
	Redis = require('ioredis'),
	redis = new Redis(6379, '172.31.44.90'),
	_ = require('underscore'),
	config = require( getAssetsPath('config/config.json', __dirname) ),
	Misc = require( getAssetsPath('js/helpers/misc.js', __dirname) ),
	laroute = require( getAssetsPath('js/helpers/laroute.js', __dirname) ),
	tpStates = require( getAssetsPath('js/helpers/states', __dirname) ),
	mongoose = require('mongoose'),
	User = mongoose.model('User'),
	Notifications = require('./notifications');

//
// Methods and attributes
//

/**
* Get user from io handshake
* @param Object hs
* @param Function callback
*/
function getUserFromHS(hs, callback) {
	// console.log( 'handshake::', hs );
	if(hs && hs.session && hs.session.user) {
		User.findById(hs.session.user, callback);
	} else {
		callback(true, null);
	}
}

// Switch notification url type
var urlNotify = {
	'default': function (url) {
		return url;
	}
};
urlNotify[ tpStates.typeNotify['general'] ] = function (url) {
	return url;
};
urlNotify[ tpStates.typeNotify['friendship'] ] = function (nickname) {
	return laroute.route('usuario.nickname', {nickname: nickname});
};

/**
*
*/
module.exports = function (io, sessionStore) {

	// Initialize attributes
	var ioUsers = {},
		hs = {},
		host = null;

	var whereTypes = _.chain(tpStates.typeNotify)
						.values()
						.without(tpStates.typeNotify['friendship']).value();

	// Namespace for notifications and share session with io sockets
	var notifyio = io.of('/nsp-notify').use( sharedsession(sessionStore, { autoSave: false }) );

	// Redis broadcasting | subscribe channels
	redis.subscribe('user-channel', 'notification-channel', function(err, count) {});

	// ------------------------
	// Listen message broadcast
	// ------------------------
	redis.on('message', function(channel, message) {
		// console.log('Message Recieved: ' + message);

		message = JSON.parse(message);
		console.log( 'broadcast:: channel: %s, Event: %s', channel, message.event );

		// Streams of channel
		var toChannel = {
			// Store user notification
			'notification-channel': function () {
				// Save user notification
				if( message.event == 'App\\Events\\Notification' ){

					getUserFromHS(hs[message.data.deliveredBy], function (err, user) {
						if(err) return console.log('Notification getUserFromHS::', err);

						// message.data.receivedBy = 180;
						var notify = message.data || {};

						notify.deliveredBy = user;

						Notifications.saveOne(_.clone(notify), function (err, savedNotify) {
							if(err) console.log('Notification save::', err);

							// Emit notifications
							if( message.data.receivedBy && notifyio.to(host).connected[ioUsers[message.data.receivedBy]] && notify.deliveredBy ) {
								// console.log( 'send socket::', notifyio.to(host).connected[ioUsers[message.data.receivedBy]] );
								var paramNotify = {
									title: savedNotify.title,
									content: message.data['content'],
									icon: notify.type == tpStates.typeNotify['general'] ? message.data['image'] : notify.deliveredBy.avatar,
									url: notify.type == tpStates.typeNotify['friendship'] ? urlNotify[notify.type](notify.deliveredBy.nickname)
											: ( typeof(urlNotify[notify.type]) == 'function' ? urlNotify[notify.type](message.data['url'])
												: urlNotify['default'](message.data['url']) )
								};
								notifyio.to(host).connected[ioUsers[message.data.receivedBy]].emit(channel + ':' + message.event, paramNotify);

								// get user that receive from handshake
								getUserFromHS( notifyio.to(host).connected[ioUsers[message.data.receivedBy]].handshake, function (err, user) {
									if(err) console.log('getUserFromHS::', err);

									if(user) {

										// Get last 15 general notifications and count them
										Notifications.getNotsNCountOfUser(user, { limit:15, fields:'name nickname avatar cod -_id', where:{'type': {$in:whereTypes}, 'institution': hs[user.cod].session['inst_id']} }, function (notificationsUser, notifyCount, err) {
											if(err) console.log( 'general notifications::', err );

											// Send notifications for user
											notifyio.to(host).connected[ioUsers[user.cod]].emit('sendNotifications', notificationsUser, notifyCount, tpStates.typeNotify['general']);
										});

										// Get last 15 friendship notifications and count them
										Notifications.getNotsNCountOfUser(user, { limit:15, fields:'name nickname avatar cod -_id', where:{'type': tpStates.typeNotify['friendship'], 'institution': hs[user.cod].session['inst_id']} }, function (notificationsUser, notifyCount, err) {
											if(err) console.log( 'friendship notifications::', err );

											// Send notifications for user
											notifyio.to(host).connected[ioUsers[user.cod]].emit('sendNotifications', notificationsUser, notifyCount, tpStates.typeNotify['friendship']);
										});
									}
								});
							}
						});
					});

				} else if(message.event == 'App\\Events\\LeaveNotification') {

					getUserFromHS(hs[message.data.user], function (err, user) {
						if(err) return console.log('Leave notification getUserFromHS::', err);

						var leaveNotify = message.data || {};
						leaveNotify.user = user;

						// remove user from the notification
						Notifications.removeNotificationUser(leaveNotify, function (err, removedNotify) {
							if(err) return console.log('Leave Notification::', err);

							// get user that receive from handshake
							getUserFromHS( notifyio.to(host).connected[ioUsers[removedNotify.receivedBy[0].cod]].handshake, function (err, user) {
								if(err) console.log('getUserFromHS::', err);

								if(user) {

									// Get last 15 general notifications and count them
									Notifications.getNotsNCountOfUser(user, { limit:15, fields:'name nickname avatar cod -_id', where:{'type': {$in:whereTypes}, 'institution': hs[user.cod].session['inst_id']} }, function (notificationsUser, notifyCount, err) {
										if(err) console.log( 'general notifications::', err );

										// Send notifications for user
										notifyio.to(host).connected[ioUsers[user.cod]].emit('sendNotifications', notificationsUser, notifyCount, tpStates.typeNotify['general']);
									});

									// Get last 15 friendship notifications and count them
									Notifications.getNotsNCountOfUser(user, { limit:15, fields:'name nickname avatar cod -_id', where:{'type': tpStates.typeNotify['friendship'], 'institution': hs[user.cod].session['inst_id']} }, function (notificationsUser, notifyCount, err) {
										if(err) console.log( 'friendship notifications::', err );

										// Send notifications for user
										notifyio.to(host).connected[ioUsers[user.cod]].emit('sendNotifications', notificationsUser, notifyCount, tpStates.typeNotify['friendship']);
									});
								}
							});
						});

					});

				} else {
					console.log( 'El evento broadcast no esta registrado a los canales de stream de Redis' );
				}
			},
			// Save new user in mongodb
			'user-channel': function () {
				User.saveOne( message.data, function (err, user) {
					if(err) console.log('user-channel', err);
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

	// ------------------------
	// Listen socket connection
	// ------------------------
	notifyio.on('connection', function (socket) {

		host = socket.handshake.headers.host.split(":").shift();
		// Join to room
		socket.join(host);

		console.log( 'Un cliente se conecto a las notificaciones por::', host);

		// When client was connected
		socket.on('checkuser', function (addUser) {

			var cookies = Misc.parseCookies(socket.handshake.headers['cookie']);

			addUser.id || (addUser.id = cookies._user_id);

			ioUsers[addUser.id] = socket.id;

			// console.log( 'connected users::', ioUsers, socket.handshake );

			// console.log( 'socket.cookies::', cookies);

			if(socket.handshake.session) {
				socket.handshake.session['inst_id'] = cookies._inst_id;
			}

			// Add user id to the session handshake io
			User.findOne({cod: addUser.id}, function (err, user) {
				if(err) console.log('check user::', err);

				if(user) {

					if(socket.handshake.session) {
						socket.handshake.session['user'] = user.id;
						socket.handshake.session.save(function(err){
						 	if(err) console.log( 'Error session save::', err );
						});
					}

					hs[user.cod] = socket.handshake;

					// Get last 15 general notifications and count them
					Notifications.getNotsNCountOfUser(user, { limit:15, fields:'name nickname avatar cod -_id', where:{'type': {$in:whereTypes}, 'institution': socket.handshake.session['inst_id']} }, function (notificationsUser, notifyCount, err) {
						if(err) console.log( 'general notifications::', err );

						// Send notifications for user
						socket.emit('sendNotifications', notificationsUser, notifyCount, tpStates.typeNotify['general']);
					});

					// Get last 15 friendship notifications and count them
					Notifications.getNotsNCountOfUser(user, { limit:15, fields:'name nickname avatar cod -_id', where:{'type': tpStates.typeNotify['friendship'], 'institution': socket.handshake.session['inst_id']} }, function (notificationsUser, notifyCount, err) {
						if(err) console.log( 'friendship notifications::', err );

						// Send notifications for user
						socket.emit('sendNotifications', notificationsUser, notifyCount, tpStates.typeNotify['friendship']);
					});
				}
			});
		});

		// When client was disconnected
		socket.on('disconnect', function() {

			// if session is enabled, then it will be disabled
			if(socket.handshake.session) {
				socket.handshake.session.destroy();
			}
		});
	});
}
