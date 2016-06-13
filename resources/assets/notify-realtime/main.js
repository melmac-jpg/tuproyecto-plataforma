// Include notiftication dependencies for client side
require('html5-desktop-notifications/desktop-notify');
var config = require('../config/config'),
	NotifyViewList = require('../../frontend/app/scripts/views/notification/notifylist'),
	FriendshipNotifyView =  require('../../frontend/app/scripts/views/notification/friendshipnotify'),
	GeneralNotifyView =  require('../../frontend/app/scripts/views/notification/generalnotify');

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
				collection: new ( Backbone.PageableCollection.extend({
					mode: 'client',
					state: {
			            firstPage: 1,
			            pageSize: 15 //number of records to show by page
			        }
				}) )(data.notifications),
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
				collection: new ( Backbone.PageableCollection.extend({
					mode: 'client',
					state: {
			            firstPage: 1,
			            pageSize: 15 //number of records to show by page
			        }
				}) )(data.notifications),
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
	if( !notify.isSupported ){

		// window.alert( "Notifications are not supported for this Browser/OS version yet." );
		console.log("Notifications are not supported for this Browser/OS version yet.");

		return false;
	}

	// To throw notification
	if( permissionLevel == notify.PERMISSION_GRANTED ) {

		var notifyEl = notify.createNotification(msgAttr.title, {
			body: msgAttr.content,
			icon: msgAttr.icon
		});

		console.log('notification::', notifyEl );
	}
}

// When load already DOM
window.addEventListener('load', function() {

	if( permissionLevel == notify.PERMISSION_DENIED || permissionLevel == notify.PERMISSION_DEFAULT ){

		notify.requestPermission(function () {
			console.log( 'Permitio Notificaciones' );
		});
	}

}, false);
