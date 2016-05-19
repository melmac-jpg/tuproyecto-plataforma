// dependencies require
var express = require('express'),
	app = express(),
	server = require('http').Server(app),
	mongoose = require('mongoose'),
	Misc = require('../assets/js/helpers/misc.js'),
	config = require('../assets/config/config');

app.use( express.static('../../public') );

// Connection to DB
mongoose.connect('mongodb://localhost/'+ config.db.name);

var db = mongoose.connection;
db.on('error', console.error.bind(console, 'connection error:'));
db.once('open', function() {
  // we're connected!
});

// Import io
require('./io')(server);

// server listening on port 3000
server.listen(config.port, function () {
	console.log( 'Servidor corriendo en http://localhost:'+ config.port );
});
