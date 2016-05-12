var express = require('express'),
	app = express(),
	server = require('http').Server(app),
	io = require('socket.io')(server);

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

console.log( __dirname );
app.use( express.static('./') );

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

// server listening on port 8080
server.listen(8080, function () {
	console.log( 'Servidor corriendo en http://localhost:8080' );
});
