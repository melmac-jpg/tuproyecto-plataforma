// Include notiftication dependencies for client side
require('notification-polyfill/notification');
var config = require('../config/config'),
	FriendshipNotifyView =  require('../../frontend/app/scripts/views/notification/friendshipnotify'),
	GeneralNotifyView =  require('../../frontend/app/scripts/views/notification/generalnotify'),
	NotifyViewList = require('../../frontend/app/scripts/views/notification/notifylist'),
	NotificationModel = require('../../frontend/app/scripts/models/notification'),
	NotificationList = require('../../frontend/app/scripts/collections/notifications');

// socket.io client
console.log( window.location.host );
var ioNotify = require('socket.io-client').connect( window.location.host +':'+ config.port +'/nsp-notify', { 'forceNew': true });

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
		case window._tp.typeNotify['general']: renderGeneralNotify({notifications: nots, count: countNot});
			break;
		case window._tp.typeNotify['friendship']: renderFriendshipNotify({notifications: nots, count: countNot});
			break;
		default : renderGeneralNotify({notifications: nots, count: countNot});
			break;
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
			icon: msgAttr.icon
		});

		notifyEl.onshow = function () {

			window.setTimeout( function () { notifyEl.close(); }, 10000 );
		}

		notifyEl.onclick = function () {

			if( msgAttr.url ) window.Misc.redirect( window.Misc.urlFull(msgAttr.url) );

			notifyEl.close();
		}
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
