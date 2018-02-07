// resources/server/server.prod.js

// include dependencies
var http = require('http'),
	config = require('../assets/config/config.json');

module.exports = function (app) {

	var server = http.Server(app);
	
	// get notifications application
	var notification = require( getAssetsPath('notify-realtime/notification', __dirname) )(app, config);

	// use websokect with socket.io
	require('./io')(server, config, notification.sessionStore);

	// Server ssl listening on port 8443
	server.listen(config.port, function (err) {
		if (err) throw err;

		console.log( 'Servidor corriendo en '+ config.host +':' + config.port );
	});
}

