// include dependencies
var express = require('express'),
	app = express(),
	server = require('http').Server(app),
	io = require('socket.io')(server),
	Redis = require('ioredis'),
	redis = new Redis();

app.use( express.static('../../public') );

// initialize attributes
var users = {};

// namespace for notifications
var notifyio = io.of('nsp-notify');

// redis brotcasting
redis.subscribe('test-channel', function(err, count) {});

redis.on('message', function(channel, message) {
	console.log('Message Recieved: ' + message);
	message = JSON.parse(message);
	notifyio.emit(channel + ':' + message.event, message.data);
});

// listening socket connection
notifyio.on('connection', function (socket) {
	console.log( 'Un cliente se ha conectado' );

	socket.on('checkuser', function (user) {
		users[user.id] = socket.id;
	})
});

// server listening on port 3000
server.listen(3000, function () {
	console.log( 'Servidor corriendo en http://localhost:3000' );
});
