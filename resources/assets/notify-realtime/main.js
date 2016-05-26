// Include notiftication dependencies for client side
var config = require('../config/config');
require('html5-desktop-notifications/desktop-notify');

// socket.io client
var ioNotify = require('socket.io-client').connect( config.host +':'+ config.port +'/nsp-notify', { 'forceNew': true });

// Initialize attributes
var permissionLevel = notify.permissionLevel();
var userid = window.Misc.getCookie('_user_id');
notify.config( {autoClose:10000} );

// Listen connect client
ioNotify.on('connect', function () {
	ioNotify.emit('checkuser', {id: userid});
});

// ------------------
// Send notifications

// Listen predis brotcasting of laravel for notifications
ioNotify.on("notification-channel:App\\Events\\Notification", function(message){
    // increase the power everytime we load test route

    console.log( 'notificación enviada::', message );

    sendNotification(message);
});

// Get notifications
ioNotify.on("getNotifications", function (nots, countNot) {

	render({notifications: nots, count: countNot});
});

// Render html notification
function render (data) {

	// console.log( data );

	$('.notify-quantity').append( _.template(($('#count-notify-tpl').html() || ''))(data) );
	// $('.content-notifications').html( _.template(($('#notifications-tpl').html() || ''))(data) );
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

		var notifyEl = notify.createNotification(msgAttr.title, {
			body: msgAttr.content,
			icon: 'http://static.tuproyecto.com/images/2015/06/21051128.jpg'//msgAttr.icon
		});

		console.log('notification::', notifyEl );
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
