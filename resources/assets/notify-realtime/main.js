// Include notiftication dependencies for client side
require('notification-polyfill/notification');
var config = require('../config/config'),
	NotifyViewList = require('../../frontend/app/scripts/views/notification/notifylist'),
	FriendshipNotifyView =  require('../../frontend/app/scripts/views/notification/friendshipnotify'),
	GeneralNotifyView =  require('../../frontend/app/scripts/views/notification/generalnotify'),
	NotificationList = require('../../frontend/app/scripts/collections/notifications');

// socket.io client
var ioNotify = require('socket.io-client').connect( config.host +':'+ config.port +'/nsp-notify', { 'forceNew': true });

// Initialize attributes
var PERMISSION_GRANTED = 'granted',
	PERMISSION_DENIED = 'denied',
	PERMISSION_UNKNOWN = 'unknown',
	permissionLevel = Notification.permission;

var userid = window.Misc.getCookie('_user_id');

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
ioNotify.on("sendNotifications", function (nots, countNot, typeNot) {

	switch(typeNot) {
		case 1: renderGeneralNotify({notifications: nots, count: countNot});
			break;
		case 2: renderFriendshipNotify({notifications: nots, count: countNot});
			break;
		default : renderGeneralNotify({notifications: nots, count: countNot});
	}
});

/**
* Render friendship notifications
* @param data Object
*/
function renderFriendshipNotify (data) {

	console.log( 'renderFriendshipNotify::', data );

	// Render notifications quantity
	if( data.count ) {
		$('.friendship-notify-quantity').append( _.template(($('#count-notify-tpl').html() || ''))( {count: data.count} ) );
	}

	// Render notifications collection
	if( data.notifications ){

		$('.friendship-opt-notify').each(function(index, el) {
			if ( friendshipNotifyList instanceof Backbone.View ){
				friendshipNotifyList.stopListening();
				friendshipNotifyList.undelegateEvents();
			}

			var friendshipNotifyList = new NotifyViewList({
				el: el,
				collection: new NotificationList(data.notifications),
				parameters: {
					NotifyView : FriendshipNotifyView
				}
			});
		});

	}
}

/**
* Render general notifications
* @param data Object
*/
function renderGeneralNotify (data) {
	console.log( 'renderGeneralNotify::', data );

	// Render notifications quantity
	if( data.count ) {
		$('.general-notify-quantity').append( _.template(($('#count-notify-tpl').html() || ''))( {count: data.count} ) );
	}

	// Render notifications collection
	if( data.notifications ){

		$('.notification-opt-notify').each(function(index, el) {
			if ( generalNotifyList instanceof Backbone.View ){
				generalNotifyList.stopListening();
				generalNotifyList.undelegateEvents();
			}

			var generalNotifyList = new NotifyViewList({
				el: el,
				collection: new NotificationList(data.notifications),
				parameters: {
					NotifyView : GeneralNotifyView
				}
			});
		});
	}
}

// Listener for notification click event
function sendNotification(msgAttr) {

	// check for notifications support
	// you can omit the 'window' keyword
	if( permissionLevel === PERMISSION_UNKNOWN ){

		// window.alert( "Notifications are not supported for this Browser/OS version yet." );
		console.log("Notifications are not supported for this Browser/OS version yet.");

		return false;
	}

	// To throw notification
	if( permissionLevel === PERMISSION_GRANTED ) {

		var notifyEl = new Notification(msgAttr.title, {
			body: msgAttr.content,
			icon: msgAttr.icon,
			onShow: function () {
				// body...
			}
		});

		console.log('notification::', notifyEl);

		notifyEl.onclick = function () {
			console.log( 'clicked', msgAttr.url );

			if( msgAttr.url ) window.Misc.redirect( window.Misc.urlFull(msgAttr.url) );

			notifyEl.close();
		}

		// notifyEl.removeEventListener('click');
		// notifyEl.addEventListener('click', function (event) {
		// 	event.preventDefault();

		// 	console.log( 'clicked', msgAttr.url );
		// 	window.Misc.redirect( window.Misc.urlFull(msgAttr.url) );

		// }, false);
	}
}

// When load already DOM
window.addEventListener('load', function() {

	if( permissionLevel !== PERMISSION_GRANTED ){

		Notification.requestPermission(function (result) {
			console.log( 'Permitio Notificaciones' );
		});
	}

}, false);
