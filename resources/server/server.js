// dependencies require
var express = require('express'),
	app = express(),
	server = require('http').Server(app),
	config = require('../assets/config/config');

app.use( express.static('../../public') );

// app.get('*', function (req, res) {
//  	res.send('Hello World!');
// });

// Get notification application
var notification = require('../assets/notify-realtime/notification')(app, config);

// Import io notification
require('./io')(server, config, notification.sessionStore);

// Server listening on port 3000
server.listen(config.port, function () {
	console.log( 'Servidor corriendo en '+ config.host +':'+ config.port );
});
