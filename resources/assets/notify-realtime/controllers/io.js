// require dependencies for realtime notifications
var Redis = require('ioredis'),
	redis = new Redis(),
	Misc = require('../../js/helpers/misc.js'),
	config = require('../../config/config');

module.exports = function (io, process) {

	// initialize attributes
	var users = {};

	// redis brotcasting
	redis.subscribe('notification-channel', 'user-channel', function(err, count) {});

	// listen message broatcast
	redis.on('message', function(channel, message) {
		// console.log('Message Recieved: ' + message);

		message = JSON.parse(message);

		// strimg with channel
		var toChannel = {
			'notification-channel': function () {
				notifyio.emit(channel + ':' + message.event, message.data);
			},

			'user-channel': function () {
				console.log( 'Login:: channel: %s, Event: %s', channel, message.event );
			}
		};

		// switch channel
		if (toChannel[channel]) {
			toChannel[channel]();
		} else {
			toChannel['default']();
		}
	});

	// namespace for notifications
	var notifyio = io.of('nsp-notify');

	// listen socket connection
	notifyio.on('connection', function (socket) {
		console.log( 'Un cliente se conecto a notificaciones' );

		socket.on('checkuser', function (user) {

			var cookies = Misc.parseCookies(socket.handshake.headers['cookie']);

			user.id || (user.id = cookies._user_id );

			users[user.id] = socket.id;
		});
	});
}
