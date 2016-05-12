// include notify dependence
require('html5-desktop-notifications/desktop-notify');

// socket.io client
// var socket = require('socket.io-client').connect('http://localhost:8080', { 'forceNew': true });
var socket = require('socket.io-client').connect('http://192.168.1.49:8080', { 'forceNew': true });
var permissionLevel = notify.permissionLevel();

// listen brotcasting predis
socket.on("test-channel:App\\Events\\Friendship", function(message){
    // increase the power everytime we load test route

    console.log( 'test-channel::', message );
    // $('#power').text(parseInt($('#power').text()) + parseInt(message.data.power));
});

socket.on('messages', function (result) {

	console.log( 'send message::', result );

	if(result)
		sendNotification();

	// render(data);
});

function render (data) {

	console.log( data );
}

// listener for notification click event
function sendNotification() {

	// check for notifications support
	// you can omit the 'window' keyword
	if( !notify.isSupported ){

		window.alert( "Notifications are not supported for this Browser/OS version yet." );
		console.log("Notifications are not supported for this Browser/OS version yet.");

		return false;
	}

	// throw notification
	if( permissionLevel == notify.PERMISSION_GRANTED ) {

		notify.createNotification('Titulo de prueba', {
			body: "Body",
			icon: "alert.ico"
		});
	}
}

window.addEventListener('load', function() {

	var btnNotify = document.getElementById('send-notification');

	if( permissionLevel == notify.PERMISSION_DENIED || permissionLevel == notify.PERMISSION_DEFAULT ){

		notify.requestPermission(function () {
			console.log( 'Permitio' );
		});
	}

	btnNotify.addEventListener('click', function (e) {
		e.preventDefault();

		socket.emit('new-message', true);

	}, false);

}, false);
