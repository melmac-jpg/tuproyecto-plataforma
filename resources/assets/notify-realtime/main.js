// Include notiftication dependencies for client side
var config = require('../config/config');
require('html5-desktop-notifications/desktop-notify');

// socket.io client
var ioNotify = require('socket.io-client').connect('http://localhost:'+ config.port +'/nsp-notify', { 'forceNew': true });
// var ioNotify = require('socket.io-client').connect('http://192.168.1.25:3000/nsp-notify', { 'forceNew': true });

// Initialize attributes
var permissionLevel = notify.permissionLevel();
var userid = window.Misc.getCookie('_user_id');

// Listen connect client
ioNotify.on('connect', function () {
	ioNotify.emit('checkuser', {id: userid});
});

// ------------------
// Send notifications

// Listen predis brotcasting of laravel for notifications
ioNotify.on("test-channel:App\\Events\\Notification", function(message){
    // increase the power everytime we load test route

    console.log( 'notificación enviada::', message );

    sendNotification(message);
});

// Get notifications
ioNotify.on("getNotifications", function (nots) {

	render(nots);
});

// Render html notification
function render (data) {

	console.log( data );
}

// Listener for notification click event
function sendNotification(msgAttr) {

	// check for notifications support
	// you can omit the 'window' keyword
	if( !notify.isSupported ){

		// window.alert( "Notifications are not supported for this Browser/OS version yet." );
		console.log("Notifications are not supported for this Browser/OS version yet.");

		return false;
	}

	// To throw notification
	if( permissionLevel == notify.PERMISSION_GRANTED ) {

		notify.createNotification(msgAttr.title, {
			body: msgAttr.content,
			icon: msgAttr.icon
		});
	}
}

// When load already DOM
window.addEventListener('load', function() {

	if( permissionLevel == notify.PERMISSION_DENIED || permissionLevel == notify.PERMISSION_DEFAULT ){

		notify.requestPermission(function () {
			console.log( 'Permitio' );
		});
	}

}, false);
