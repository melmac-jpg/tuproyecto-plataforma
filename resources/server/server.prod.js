// resources/server/server.prod.js

var fs = require('fs'),
	config = require('../assets/config/config.json'),
	https = require('https');

module.exports = function (app) {
	// Secure options server
	var credentials = {
		key: fs.readFileSync('/usr/local/apache/ssl/redcoomeva/redcoomeva.key'),
		cert: fs.readFileSync('/usr/local/apache/ssl/redcoomeva/STAR_redcoomeva_com.crt')
	};

	// include dependencies
	var serverssl = https.Server(credentials, app);

	// get notifications application
	var notification = require( getAssetsPath('notify-realtime/notification', __dirname) )(app, config);

	// use websokect with socket.io
	require('./io')(serverssl, config, notification.sessionStore);

	// Server ssl listening on port 8443
	serverssl.listen(config.portssl, function (err) {
		if (err) throw err;

		console.log( 'Servidor SSL corriendo en '+ config.host +':'+ config.portssl );
	});
}