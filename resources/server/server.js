// dependencies require
var express = require('express'),
	app = express(),
	server = require('http').Server(app),
	config = require('../assets/config/config'),
	path = require('path');

// define paths of application
process.env.NODE_PATH = __dirname;
global.__base = __dirname +'/../assets/';
global.getAssetPath = function (currentPath, topath) {
	return path.relative(currentPath, path.resolve(__base, topath) );
}

app.use( express.static('../../public') );

// app.get('*', function (req, res) {
//  	res.send('Hello World!');
// });

// Get notification application
var notification = require( getAssetPath(__dirname, 'notify-realtime/notification') )(app, config);

// Import io notification
require('./io')(server, config, notification.sessionStore);

// Server listening on port 3000
server.listen(config.port, function () {
	console.log( 'Servidor corriendo en '+ config.host +':'+ config.port );
});
