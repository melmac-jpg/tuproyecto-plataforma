// require dependencies for realtime
var sharedsession = require("express-socket.io-session"),
	Misc = require( getAssetsPath('js/helpers/misc.js', __dirname) );

module.exports = function (server, config, sessionStore) {

	// Initialize io server
	var io = require('socket.io')(server);

	// socket authorization config
	io.use(function (socket, next) {

		var dataHandshake = socket.request;

		if(dataHandshake.headers['cookie']) {
			var cookies = Misc.parseCookies(dataHandshake.headers['cookie']);

			return next();
		}

		next(new Error('Authorization error'));
	});

	// Import notification io controller
	require( getAssetsPath('notify-realtime/controllers/io', __dirname) )(server, io, sessionStore);
};
