// require dependencies for realtime
var Misc = require('../assets/js/helpers/misc.js'),
	config = require('../assets/config/config');

module.exports = function (server) {

	//
	var io = require('socket.io')(server);

	// socket authorization config
	io.use(function (socket, next) {

		if(socket.handshake.headers['cookie']) {
			var cookies = Misc.parseCookies(socket.handshake.headers['cookie']);

			return next();
		}

		next(new Error('Authorization error'));
	});

	require('../assets/notify-realtime/controllers/io')(io, process);
};
