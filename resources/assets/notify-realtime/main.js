// include notify dependence
require('html5-desktop-notifications/desktop-notify');

// socket.io client
var socket = require('socket.io-client').connect('http://localhost:3000/nsp-notify', { 'forceNew': true });
// var socket = require('socket.io-client').connect('http://192.168.1.23:3000/nsp-notify', { 'forceNew': true });

// var permissionLevel = notify.permissionLevel();

var userid = window.Misc.getCookie('_user_id');

// listen connect client
socket.on('connect', function () {
	socket.emit('checkuser', {id: userid});
});

// ---------------

// listen brotcasting predis
socket.on("test-channel:App\\Events\\Friendship", function(message){
    // increase the power everytime we load test route
    $('#power').text(parseInt($('#power').text()) + parseInt(message.data.power));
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
