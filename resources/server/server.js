// resources/server/server.js
// dependencies require
var express = require('express'),
	app = express(),
	server = require('http').Server(app),
	config = require('../assets/config/config'),
	path = require('path');

// define assets paths of application
process.env.NODE_PATH = __dirname;
global._baseDir = __dirname +'/../assets/';
global.getAssetsPath = function (topath, currentPath) {
	currentPath || (currentPath = __dirname);
	return path.relative(currentPath, path.resolve(_baseDir, topath) );
}

// set static directory for express
app.use( express.static('../../public') );

// include server side render to components
require('./ssrender')(app);

// get notifications application
var notification = require( getAssetsPath('notify-realtime/notification', __dirname) )(app, config);

// use websokect with socket.io
require('./io')(server, config, notification.sessionStore);

// Server listening on port 3000
server.listen(config.port, function (err) {
	if (err) throw err;

	console.log( 'Servidor corriendo en '+ config.host +':'+ config.port );
});

