var express = require('express'),
	app = express(),
	server = require('http').Server(app),
	io = require('socket.io')(server),
	Redis = require('ioredis'),
	redis = new Redis();

app.use( express.static('../../public') );

// redis brotcasting
redis.subscribe('test-channel', function(err, count) {
	console.log( 'subscribe::', err, count );
});

redis.on('message', function(channel, message) {
	console.log('Message Recieved: ' + message);
	message = JSON.parse(message);
	io.emit(channel + ':' + message.event, message.data);
});

// test array for send messages
var messages = [{
    author: "Carlos",
    text: "Hola! que tal?"
},{
    author: "Pepe",
    text: "Muy bien! y tu??"
},{
    author: "Paco",
    text: "Genial!"
}];

app.get('/', function (req, res) {
	res.status(200).send('Hello World!');
});

// listening socket connection
io.on('connection', function (socket) {
	console.log( 'Un cliente se ha conectado' );

	socket.on('new-message', function (result) {

		io.sockets.emit('messages', result);
	});
});

// server listening on port 3000
server.listen(3000, function () {
	console.log( 'Servidor corriendo en http://localhost:3000' );
});
