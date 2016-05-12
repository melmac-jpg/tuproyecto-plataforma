(function e(t,n,r){function s(o,u){if(!n[o]){if(!t[o]){var a=typeof require=="function"&&require;if(!u&&a)return a(o,!0);if(i)return i(o,!0);var f=new Error("Cannot find module '"+o+"'");throw f.code="MODULE_NOT_FOUND",f}var l=n[o]={exports:{}};t[o][0].call(l.exports,function(e){var n=t[o][1][e];return s(n?n:e)},l,l.exports,e,t,n,r)}return n[o].exports}var i=typeof require=="function"&&require;for(var o=0;o<r.length;o++)s(r[o]);return s})({1:[function(require,module,exports){
/**
 * Copyright 2012 Tsvetan Tsvetkov
 *
 * Licensed under the Apache License, Version 2.0 (the "License");
 * you may not use this file except in compliance with the License.
 * You may obtain a copy of the License at
 *
 *     http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS,
 * WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
 * See the License for the specific language governing permissions and
 * limitations under the License.
 *
 * Author: Tsvetan Tsvetkov (tsekach@gmail.com)
 */
(function (win) {
    /*
     Safari native methods required for Notifications do NOT run in strict mode.
     */
    //"use strict";
    var PERMISSION_DEFAULT = "default",
        PERMISSION_GRANTED = "granted",
        PERMISSION_DENIED = "denied",
        PERMISSION = [PERMISSION_GRANTED, PERMISSION_DEFAULT, PERMISSION_DENIED],
        defaultSetting = {
            pageVisibility: false,
            autoClose: 0
        },
        empty = {},
        emptyString = "",
        isSupported = (function () {
            var isSupported = false;
            /*
             * Use try {} catch() {} because the check for IE may throws an exception
             * if the code is run on browser that is not Safar/Chrome/IE or
             * Firefox with html5notifications plugin.
             *
             * Also, we canNOT detect if msIsSiteMode method exists, as it is
             * a method of host object. In IE check for existing method of host
             * object returns undefined. So, we try to run it - if it runs
             * successfully - then it is IE9+, if not - an exceptions is thrown.
             */
            try {
                isSupported = !!(/* Safari, Chrome */win.Notification || /* Chrome & ff-html5notifications plugin */win.webkitNotifications || /* Firefox Mobile */navigator.mozNotification || /* IE9+ */(win.external && win.external.msIsSiteMode() !== undefined));
            } catch (e) {}
            return isSupported;
        }()),
        ieVerification = Math.floor((Math.random() * 10) + 1),
        isFunction = function (value) { return (value && (value).constructor === Function); },
        isString = function (value) {return (value && (value).constructor === String); },
        isObject = function (value) {return (value && (value).constructor === Object); },
        /**
         * Dojo Mixin
         */
        mixin = function (target, source) {
            var name, s;
            for (name in source) {
                s = source[name];
                if (!(name in target) || (target[name] !== s && (!(name in empty) || empty[name] !== s))) {
                    target[name] = s;
                }
            }
            return target; // Object
        },
        noop = function () {},
        settings = defaultSetting;
    function getNotification(title, options) {
        var notification;
        if (win.Notification) { /* Safari 6, Chrome (23+) */
            notification =  new win.Notification(title, {
                /* The notification's icon - For Chrome in Windows, Linux & Chrome OS */
                icon: isString(options.icon) ? options.icon : options.icon.x32,
                /* The notification’s subtitle. */
                body: options.body || emptyString,
                /*
                    The notification’s unique identifier.
                    This prevents duplicate entries from appearing if the user has multiple instances of your website open at once.
                */
                tag: options.tag || emptyString
            });
        } else if (win.webkitNotifications) { /* FF with html5Notifications plugin installed */
            notification = win.webkitNotifications.createNotification(options.icon, title, options.body);
            notification.show();
        } else if (navigator.mozNotification) { /* Firefox Mobile */
            notification = navigator.mozNotification.createNotification(title, options.body, options.icon);
            notification.show();
        } else if (win.external && win.external.msIsSiteMode()) { /* IE9+ */
            //Clear any previous notifications
            win.external.msSiteModeClearIconOverlay();
            win.external.msSiteModeSetIconOverlay((isString(options.icon) ? options.icon : options.icon.x16), title);
            win.external.msSiteModeActivate();
            notification = {
                "ieVerification": ieVerification + 1
            };
        }
        return notification;
    }
    function getWrapper(notification) {
        return {
            close: function () {
                if (notification) {
                    if (notification.close) {
                        //http://code.google.com/p/ff-html5notifications/issues/detail?id=58
                        notification.close();
                    }
                    else if (notification.cancel) {
                        notification.cancel();
                    } else if (win.external && win.external.msIsSiteMode()) {
                        if (notification.ieVerification === ieVerification) {
                            win.external.msSiteModeClearIconOverlay();
                        }
                    }
                }
            }
        };
    }
    function requestPermission(callback) {
        if (!isSupported) { return; }
        var callbackFunction = isFunction(callback) ? callback : noop;
        if (win.webkitNotifications && win.webkitNotifications.checkPermission) {
            /*
             * Chrome 23 supports win.Notification.requestPermission, but it
             * breaks the browsers, so use the old-webkit-prefixed
             * win.webkitNotifications.checkPermission instead.
             *
             * Firefox with html5notifications plugin supports this method
             * for requesting permissions.
             */
            win.webkitNotifications.requestPermission(callbackFunction);
        } else if (win.Notification && win.Notification.requestPermission) {
            win.Notification.requestPermission(callbackFunction);
        }
    }
    function permissionLevel() {
        var permission;
        if (!isSupported) { return; }
        if (win.Notification && win.Notification.permissionLevel) {
            //Safari 6
            permission = win.Notification.permissionLevel();
        } else if (win.webkitNotifications && win.webkitNotifications.checkPermission) {
            //Chrome & Firefox with html5-notifications plugin installed
            permission = PERMISSION[win.webkitNotifications.checkPermission()];
        } else if (win.Notification && win.Notification.permission) {
            // Firefox 23+
            permission = win.Notification.permission;
        } else if (navigator.mozNotification) {
            //Firefox Mobile
            permission = PERMISSION_GRANTED;
        } else if (win.external && (win.external.msIsSiteMode() !== undefined)) { /* keep last */
            //IE9+
            permission = win.external.msIsSiteMode() ? PERMISSION_GRANTED : PERMISSION_DEFAULT;
        }
        return permission;
    }
    /**
     *
     */
    function config(params) {
        if (params && isObject(params)) {
            mixin(settings, params);
        }
        return settings;
    }
    
    function createNotification(title, options) {
        var notification,
            notificationWrapper;
        /*
            Return undefined if notifications are not supported.

            Return undefined if no permissions for displaying notifications.

            Title and icons are required. Return undefined if not set.
         */
        if (isSupported && isString(title) && (options && (isString(options.icon) || isObject(options.icon))) && (permissionLevel() === PERMISSION_GRANTED)) {
            notification = getNotification(title, options);
        }
        notificationWrapper = getWrapper(notification);
        //Auto-close notification
        if (settings.autoClose && notification && !notification.ieVerification && notification.addEventListener) {
            notification.addEventListener("show", function () {
                var notification = notificationWrapper;
                win.setTimeout(function () {
                    notification.close();
                }, settings.autoClose);
            });
        }
        return notificationWrapper;
    }
    win.notify = {
        PERMISSION_DEFAULT: PERMISSION_DEFAULT,
        PERMISSION_GRANTED: PERMISSION_GRANTED,
        PERMISSION_DENIED: PERMISSION_DENIED,
        isSupported: isSupported,
        config: config,
        createNotification: createNotification,
        permissionLevel: permissionLevel,
        requestPermission: requestPermission
    };
    if (isFunction(Object.seal)) {
        Object.seal(win.notify);
    }
}(window));

},{}],2:[function(require,module,exports){
// include notify dependence
require('html5-desktop-notifications/desktop-notify');

// socket.io client
var socket = io.connect('http://192.168.1.49:8080', { 'forceNew': true });
var permissionLevel = notify.permissionLevel();

socket.on('messages', function (result) {

	console.log(result);

	if (result) sendNotification();

	// render(data);
});

function render(data) {

	console.log(data);
}

// listener for notification click event
function sendNotification() {

	// check for notifications support
	// you can omit the 'window' keyword
	if (!notify.isSupported) {

		window.alert("Notifications are not supported for this Browser/OS version yet.");
		console.log("Notifications are not supported for this Browser/OS version yet.");

		return false;
	}

	// throw notification
	if (permissionLevel == notify.PERMISSION_GRANTED) {

		notify.createNotification('Titulo de prueba', {
			body: "Body",
			icon: "alert.ico"
		});
	}
}

window.addEventListener('load', function () {

	var btnNotify = document.getElementById('send-notification');

	if (permissionLevel == notify.PERMISSION_DENIED || permissionLevel == notify.PERMISSION_DEFAULT) {

		notify.requestPermission(function () {
			console.log('Permitio');
		});
	}

	btnNotify.addEventListener('click', function (e) {
		e.preventDefault();

		socket.emit('new-message', true);
	}, false);
}, false);

},{"html5-desktop-notifications/desktop-notify":1}]},{},[2])
//# sourceMappingURL=data:application/json;charset=utf-8;base64,eyJ2ZXJzaW9uIjozLCJzb3VyY2VzIjpbIm5vZGVfbW9kdWxlcy9icm93c2VyaWZ5L25vZGVfbW9kdWxlcy9icm93c2VyLXBhY2svX3ByZWx1ZGUuanMiLCJub2RlX21vZHVsZXMvaHRtbDUtZGVza3RvcC1ub3RpZmljYXRpb25zL2Rlc2t0b3Atbm90aWZ5LmpzIiwicmVzb3VyY2VzL2Fzc2V0cy9ub3RpZnktcmVhbHRpbWUvbWFpbi5qcyJdLCJuYW1lcyI6W10sIm1hcHBpbmdzIjoiQUFBQTtBQ0FBO0FBQ0E7QUFDQTtBQUNBO0FBQ0E7QUFDQTtBQUNBO0FBQ0E7QUFDQTtBQUNBO0FBQ0E7QUFDQTtBQUNBO0FBQ0E7QUFDQTtBQUNBO0FBQ0E7QUFDQTtBQUNBO0FBQ0E7QUFDQTtBQUNBO0FBQ0E7QUFDQTtBQUNBO0FBQ0E7QUFDQTtBQUNBO0FBQ0E7QUFDQTtBQUNBO0FBQ0E7QUFDQTtBQUNBO0FBQ0E7QUFDQTtBQUNBO0FBQ0E7QUFDQTtBQUNBO0FBQ0E7QUFDQTtBQUNBO0FBQ0E7QUFDQTtBQUNBO0FBQ0E7QUFDQTtBQUNBO0FBQ0E7QUFDQTtBQUNBO0FBQ0E7QUFDQTtBQUNBO0FBQ0E7QUFDQTtBQUNBO0FBQ0E7QUFDQTtBQUNBO0FBQ0E7QUFDQTtBQUNBO0FBQ0E7QUFDQTtBQUNBO0FBQ0E7QUFDQTtBQUNBO0FBQ0E7QUFDQTtBQUNBO0FBQ0E7QUFDQTtBQUNBO0FBQ0E7QUFDQTtBQUNBO0FBQ0E7QUFDQTtBQUNBO0FBQ0E7QUFDQTtBQUNBO0FBQ0E7QUFDQTtBQUNBO0FBQ0E7QUFDQTtBQUNBO0FBQ0E7QUFDQTtBQUNBO0FBQ0E7QUFDQTtBQUNBO0FBQ0E7QUFDQTtBQUNBO0FBQ0E7QUFDQTtBQUNBO0FBQ0E7QUFDQTtBQUNBO0FBQ0E7QUFDQTtBQUNBO0FBQ0E7QUFDQTtBQUNBO0FBQ0E7QUFDQTtBQUNBO0FBQ0E7QUFDQTtBQUNBO0FBQ0E7QUFDQTtBQUNBO0FBQ0E7QUFDQTtBQUNBO0FBQ0E7QUFDQTtBQUNBO0FBQ0E7QUFDQTtBQUNBO0FBQ0E7QUFDQTtBQUNBO0FBQ0E7QUFDQTtBQUNBO0FBQ0E7QUFDQTtBQUNBO0FBQ0E7QUFDQTtBQUNBO0FBQ0E7QUFDQTtBQUNBO0FBQ0E7QUFDQTtBQUNBO0FBQ0E7QUFDQTtBQUNBO0FBQ0E7QUFDQTtBQUNBO0FBQ0E7QUFDQTtBQUNBO0FBQ0E7QUFDQTtBQUNBO0FBQ0E7QUFDQTtBQUNBO0FBQ0E7QUFDQTtBQUNBO0FBQ0E7QUFDQTtBQUNBO0FBQ0E7QUFDQTtBQUNBO0FBQ0E7QUFDQTtBQUNBO0FBQ0E7QUFDQTtBQUNBO0FBQ0E7QUFDQTtBQUNBO0FBQ0E7QUFDQTtBQUNBO0FBQ0E7QUFDQTtBQUNBO0FBQ0E7QUFDQTtBQUNBO0FBQ0E7QUFDQTtBQUNBO0FBQ0E7QUFDQTtBQUNBO0FBQ0E7QUFDQTtBQUNBO0FBQ0E7QUFDQTtBQUNBO0FBQ0E7QUFDQTtBQUNBO0FBQ0E7OztBQzVNQSxRQUFRLDRDQUFSOzs7QUFHQSxJQUFJLFNBQVMsR0FBRyxPQUFILENBQVcsMEJBQVgsRUFBdUMsRUFBRSxZQUFZLElBQWQsRUFBdkMsQ0FBYjtBQUNBLElBQUksa0JBQWtCLE9BQU8sZUFBUCxFQUF0Qjs7QUFFQSxPQUFPLEVBQVAsQ0FBVSxVQUFWLEVBQXNCLFVBQVUsTUFBVixFQUFrQjs7QUFFdkMsU0FBUSxHQUFSLENBQWEsTUFBYjs7QUFFQSxLQUFHLE1BQUgsRUFDQzs7O0FBR0QsQ0FSRDs7QUFVQSxTQUFTLE1BQVQsQ0FBaUIsSUFBakIsRUFBdUI7O0FBRXRCLFNBQVEsR0FBUixDQUFhLElBQWI7QUFDQTs7O0FBR0QsU0FBUyxnQkFBVCxHQUE0Qjs7OztBQUkzQixLQUFJLENBQUMsT0FBTyxXQUFaLEVBQXlCOztBQUV4QixTQUFPLEtBQVAsQ0FBYyxrRUFBZDtBQUNBLFVBQVEsR0FBUixDQUFZLGtFQUFaOztBQUVBLFNBQU8sS0FBUDtBQUNBOzs7QUFHRCxLQUFJLG1CQUFtQixPQUFPLGtCQUE5QixFQUFtRDs7QUFFbEQsU0FBTyxrQkFBUCxDQUEwQixrQkFBMUIsRUFBOEM7QUFDN0MsU0FBTSxNQUR1QztBQUU3QyxTQUFNO0FBRnVDLEdBQTlDO0FBSUE7QUFDRDs7QUFFRCxPQUFPLGdCQUFQLENBQXdCLE1BQXhCLEVBQWdDLFlBQVc7O0FBRTFDLEtBQUksWUFBWSxTQUFTLGNBQVQsQ0FBd0IsbUJBQXhCLENBQWhCOztBQUVBLEtBQUksbUJBQW1CLE9BQU8saUJBQTFCLElBQStDLG1CQUFtQixPQUFPLGtCQUE3RSxFQUFpRzs7QUFFaEcsU0FBTyxpQkFBUCxDQUF5QixZQUFZO0FBQ3BDLFdBQVEsR0FBUixDQUFhLFVBQWI7QUFDQSxHQUZEO0FBR0E7O0FBRUQsV0FBVSxnQkFBVixDQUEyQixPQUEzQixFQUFvQyxVQUFVLENBQVYsRUFBYTtBQUNoRCxJQUFFLGNBQUY7O0FBRUEsU0FBTyxJQUFQLENBQVksYUFBWixFQUEyQixJQUEzQjtBQUVBLEVBTEQsRUFLRyxLQUxIO0FBT0EsQ0FsQkQsRUFrQkcsS0FsQkgiLCJmaWxlIjoiZ2VuZXJhdGVkLmpzIiwic291cmNlUm9vdCI6IiIsInNvdXJjZXNDb250ZW50IjpbIihmdW5jdGlvbiBlKHQsbixyKXtmdW5jdGlvbiBzKG8sdSl7aWYoIW5bb10pe2lmKCF0W29dKXt2YXIgYT10eXBlb2YgcmVxdWlyZT09XCJmdW5jdGlvblwiJiZyZXF1aXJlO2lmKCF1JiZhKXJldHVybiBhKG8sITApO2lmKGkpcmV0dXJuIGkobywhMCk7dmFyIGY9bmV3IEVycm9yKFwiQ2Fubm90IGZpbmQgbW9kdWxlICdcIitvK1wiJ1wiKTt0aHJvdyBmLmNvZGU9XCJNT0RVTEVfTk9UX0ZPVU5EXCIsZn12YXIgbD1uW29dPXtleHBvcnRzOnt9fTt0W29dWzBdLmNhbGwobC5leHBvcnRzLGZ1bmN0aW9uKGUpe3ZhciBuPXRbb11bMV1bZV07cmV0dXJuIHMobj9uOmUpfSxsLGwuZXhwb3J0cyxlLHQsbixyKX1yZXR1cm4gbltvXS5leHBvcnRzfXZhciBpPXR5cGVvZiByZXF1aXJlPT1cImZ1bmN0aW9uXCImJnJlcXVpcmU7Zm9yKHZhciBvPTA7bzxyLmxlbmd0aDtvKyspcyhyW29dKTtyZXR1cm4gc30pIiwiLyoqXG4gKiBDb3B5cmlnaHQgMjAxMiBUc3ZldGFuIFRzdmV0a292XG4gKlxuICogTGljZW5zZWQgdW5kZXIgdGhlIEFwYWNoZSBMaWNlbnNlLCBWZXJzaW9uIDIuMCAodGhlIFwiTGljZW5zZVwiKTtcbiAqIHlvdSBtYXkgbm90IHVzZSB0aGlzIGZpbGUgZXhjZXB0IGluIGNvbXBsaWFuY2Ugd2l0aCB0aGUgTGljZW5zZS5cbiAqIFlvdSBtYXkgb2J0YWluIGEgY29weSBvZiB0aGUgTGljZW5zZSBhdFxuICpcbiAqICAgICBodHRwOi8vd3d3LmFwYWNoZS5vcmcvbGljZW5zZXMvTElDRU5TRS0yLjBcbiAqXG4gKiBVbmxlc3MgcmVxdWlyZWQgYnkgYXBwbGljYWJsZSBsYXcgb3IgYWdyZWVkIHRvIGluIHdyaXRpbmcsIHNvZnR3YXJlXG4gKiBkaXN0cmlidXRlZCB1bmRlciB0aGUgTGljZW5zZSBpcyBkaXN0cmlidXRlZCBvbiBhbiBcIkFTIElTXCIgQkFTSVMsXG4gKiBXSVRIT1VUIFdBUlJBTlRJRVMgT1IgQ09ORElUSU9OUyBPRiBBTlkgS0lORCwgZWl0aGVyIGV4cHJlc3Mgb3IgaW1wbGllZC5cbiAqIFNlZSB0aGUgTGljZW5zZSBmb3IgdGhlIHNwZWNpZmljIGxhbmd1YWdlIGdvdmVybmluZyBwZXJtaXNzaW9ucyBhbmRcbiAqIGxpbWl0YXRpb25zIHVuZGVyIHRoZSBMaWNlbnNlLlxuICpcbiAqIEF1dGhvcjogVHN2ZXRhbiBUc3ZldGtvdiAodHNla2FjaEBnbWFpbC5jb20pXG4gKi9cbihmdW5jdGlvbiAod2luKSB7XG4gICAgLypcbiAgICAgU2FmYXJpIG5hdGl2ZSBtZXRob2RzIHJlcXVpcmVkIGZvciBOb3RpZmljYXRpb25zIGRvIE5PVCBydW4gaW4gc3RyaWN0IG1vZGUuXG4gICAgICovXG4gICAgLy9cInVzZSBzdHJpY3RcIjtcbiAgICB2YXIgUEVSTUlTU0lPTl9ERUZBVUxUID0gXCJkZWZhdWx0XCIsXG4gICAgICAgIFBFUk1JU1NJT05fR1JBTlRFRCA9IFwiZ3JhbnRlZFwiLFxuICAgICAgICBQRVJNSVNTSU9OX0RFTklFRCA9IFwiZGVuaWVkXCIsXG4gICAgICAgIFBFUk1JU1NJT04gPSBbUEVSTUlTU0lPTl9HUkFOVEVELCBQRVJNSVNTSU9OX0RFRkFVTFQsIFBFUk1JU1NJT05fREVOSUVEXSxcbiAgICAgICAgZGVmYXVsdFNldHRpbmcgPSB7XG4gICAgICAgICAgICBwYWdlVmlzaWJpbGl0eTogZmFsc2UsXG4gICAgICAgICAgICBhdXRvQ2xvc2U6IDBcbiAgICAgICAgfSxcbiAgICAgICAgZW1wdHkgPSB7fSxcbiAgICAgICAgZW1wdHlTdHJpbmcgPSBcIlwiLFxuICAgICAgICBpc1N1cHBvcnRlZCA9IChmdW5jdGlvbiAoKSB7XG4gICAgICAgICAgICB2YXIgaXNTdXBwb3J0ZWQgPSBmYWxzZTtcbiAgICAgICAgICAgIC8qXG4gICAgICAgICAgICAgKiBVc2UgdHJ5IHt9IGNhdGNoKCkge30gYmVjYXVzZSB0aGUgY2hlY2sgZm9yIElFIG1heSB0aHJvd3MgYW4gZXhjZXB0aW9uXG4gICAgICAgICAgICAgKiBpZiB0aGUgY29kZSBpcyBydW4gb24gYnJvd3NlciB0aGF0IGlzIG5vdCBTYWZhci9DaHJvbWUvSUUgb3JcbiAgICAgICAgICAgICAqIEZpcmVmb3ggd2l0aCBodG1sNW5vdGlmaWNhdGlvbnMgcGx1Z2luLlxuICAgICAgICAgICAgICpcbiAgICAgICAgICAgICAqIEFsc28sIHdlIGNhbk5PVCBkZXRlY3QgaWYgbXNJc1NpdGVNb2RlIG1ldGhvZCBleGlzdHMsIGFzIGl0IGlzXG4gICAgICAgICAgICAgKiBhIG1ldGhvZCBvZiBob3N0IG9iamVjdC4gSW4gSUUgY2hlY2sgZm9yIGV4aXN0aW5nIG1ldGhvZCBvZiBob3N0XG4gICAgICAgICAgICAgKiBvYmplY3QgcmV0dXJucyB1bmRlZmluZWQuIFNvLCB3ZSB0cnkgdG8gcnVuIGl0IC0gaWYgaXQgcnVuc1xuICAgICAgICAgICAgICogc3VjY2Vzc2Z1bGx5IC0gdGhlbiBpdCBpcyBJRTkrLCBpZiBub3QgLSBhbiBleGNlcHRpb25zIGlzIHRocm93bi5cbiAgICAgICAgICAgICAqL1xuICAgICAgICAgICAgdHJ5IHtcbiAgICAgICAgICAgICAgICBpc1N1cHBvcnRlZCA9ICEhKC8qIFNhZmFyaSwgQ2hyb21lICovd2luLk5vdGlmaWNhdGlvbiB8fCAvKiBDaHJvbWUgJiBmZi1odG1sNW5vdGlmaWNhdGlvbnMgcGx1Z2luICovd2luLndlYmtpdE5vdGlmaWNhdGlvbnMgfHwgLyogRmlyZWZveCBNb2JpbGUgKi9uYXZpZ2F0b3IubW96Tm90aWZpY2F0aW9uIHx8IC8qIElFOSsgKi8od2luLmV4dGVybmFsICYmIHdpbi5leHRlcm5hbC5tc0lzU2l0ZU1vZGUoKSAhPT0gdW5kZWZpbmVkKSk7XG4gICAgICAgICAgICB9IGNhdGNoIChlKSB7fVxuICAgICAgICAgICAgcmV0dXJuIGlzU3VwcG9ydGVkO1xuICAgICAgICB9KCkpLFxuICAgICAgICBpZVZlcmlmaWNhdGlvbiA9IE1hdGguZmxvb3IoKE1hdGgucmFuZG9tKCkgKiAxMCkgKyAxKSxcbiAgICAgICAgaXNGdW5jdGlvbiA9IGZ1bmN0aW9uICh2YWx1ZSkgeyByZXR1cm4gKHZhbHVlICYmICh2YWx1ZSkuY29uc3RydWN0b3IgPT09IEZ1bmN0aW9uKTsgfSxcbiAgICAgICAgaXNTdHJpbmcgPSBmdW5jdGlvbiAodmFsdWUpIHtyZXR1cm4gKHZhbHVlICYmICh2YWx1ZSkuY29uc3RydWN0b3IgPT09IFN0cmluZyk7IH0sXG4gICAgICAgIGlzT2JqZWN0ID0gZnVuY3Rpb24gKHZhbHVlKSB7cmV0dXJuICh2YWx1ZSAmJiAodmFsdWUpLmNvbnN0cnVjdG9yID09PSBPYmplY3QpOyB9LFxuICAgICAgICAvKipcbiAgICAgICAgICogRG9qbyBNaXhpblxuICAgICAgICAgKi9cbiAgICAgICAgbWl4aW4gPSBmdW5jdGlvbiAodGFyZ2V0LCBzb3VyY2UpIHtcbiAgICAgICAgICAgIHZhciBuYW1lLCBzO1xuICAgICAgICAgICAgZm9yIChuYW1lIGluIHNvdXJjZSkge1xuICAgICAgICAgICAgICAgIHMgPSBzb3VyY2VbbmFtZV07XG4gICAgICAgICAgICAgICAgaWYgKCEobmFtZSBpbiB0YXJnZXQpIHx8ICh0YXJnZXRbbmFtZV0gIT09IHMgJiYgKCEobmFtZSBpbiBlbXB0eSkgfHwgZW1wdHlbbmFtZV0gIT09IHMpKSkge1xuICAgICAgICAgICAgICAgICAgICB0YXJnZXRbbmFtZV0gPSBzO1xuICAgICAgICAgICAgICAgIH1cbiAgICAgICAgICAgIH1cbiAgICAgICAgICAgIHJldHVybiB0YXJnZXQ7IC8vIE9iamVjdFxuICAgICAgICB9LFxuICAgICAgICBub29wID0gZnVuY3Rpb24gKCkge30sXG4gICAgICAgIHNldHRpbmdzID0gZGVmYXVsdFNldHRpbmc7XG4gICAgZnVuY3Rpb24gZ2V0Tm90aWZpY2F0aW9uKHRpdGxlLCBvcHRpb25zKSB7XG4gICAgICAgIHZhciBub3RpZmljYXRpb247XG4gICAgICAgIGlmICh3aW4uTm90aWZpY2F0aW9uKSB7IC8qIFNhZmFyaSA2LCBDaHJvbWUgKDIzKykgKi9cbiAgICAgICAgICAgIG5vdGlmaWNhdGlvbiA9ICBuZXcgd2luLk5vdGlmaWNhdGlvbih0aXRsZSwge1xuICAgICAgICAgICAgICAgIC8qIFRoZSBub3RpZmljYXRpb24ncyBpY29uIC0gRm9yIENocm9tZSBpbiBXaW5kb3dzLCBMaW51eCAmIENocm9tZSBPUyAqL1xuICAgICAgICAgICAgICAgIGljb246IGlzU3RyaW5nKG9wdGlvbnMuaWNvbikgPyBvcHRpb25zLmljb24gOiBvcHRpb25zLmljb24ueDMyLFxuICAgICAgICAgICAgICAgIC8qIFRoZSBub3RpZmljYXRpb27igJlzIHN1YnRpdGxlLiAqL1xuICAgICAgICAgICAgICAgIGJvZHk6IG9wdGlvbnMuYm9keSB8fCBlbXB0eVN0cmluZyxcbiAgICAgICAgICAgICAgICAvKlxuICAgICAgICAgICAgICAgICAgICBUaGUgbm90aWZpY2F0aW9u4oCZcyB1bmlxdWUgaWRlbnRpZmllci5cbiAgICAgICAgICAgICAgICAgICAgVGhpcyBwcmV2ZW50cyBkdXBsaWNhdGUgZW50cmllcyBmcm9tIGFwcGVhcmluZyBpZiB0aGUgdXNlciBoYXMgbXVsdGlwbGUgaW5zdGFuY2VzIG9mIHlvdXIgd2Vic2l0ZSBvcGVuIGF0IG9uY2UuXG4gICAgICAgICAgICAgICAgKi9cbiAgICAgICAgICAgICAgICB0YWc6IG9wdGlvbnMudGFnIHx8IGVtcHR5U3RyaW5nXG4gICAgICAgICAgICB9KTtcbiAgICAgICAgfSBlbHNlIGlmICh3aW4ud2Via2l0Tm90aWZpY2F0aW9ucykgeyAvKiBGRiB3aXRoIGh0bWw1Tm90aWZpY2F0aW9ucyBwbHVnaW4gaW5zdGFsbGVkICovXG4gICAgICAgICAgICBub3RpZmljYXRpb24gPSB3aW4ud2Via2l0Tm90aWZpY2F0aW9ucy5jcmVhdGVOb3RpZmljYXRpb24ob3B0aW9ucy5pY29uLCB0aXRsZSwgb3B0aW9ucy5ib2R5KTtcbiAgICAgICAgICAgIG5vdGlmaWNhdGlvbi5zaG93KCk7XG4gICAgICAgIH0gZWxzZSBpZiAobmF2aWdhdG9yLm1vek5vdGlmaWNhdGlvbikgeyAvKiBGaXJlZm94IE1vYmlsZSAqL1xuICAgICAgICAgICAgbm90aWZpY2F0aW9uID0gbmF2aWdhdG9yLm1vek5vdGlmaWNhdGlvbi5jcmVhdGVOb3RpZmljYXRpb24odGl0bGUsIG9wdGlvbnMuYm9keSwgb3B0aW9ucy5pY29uKTtcbiAgICAgICAgICAgIG5vdGlmaWNhdGlvbi5zaG93KCk7XG4gICAgICAgIH0gZWxzZSBpZiAod2luLmV4dGVybmFsICYmIHdpbi5leHRlcm5hbC5tc0lzU2l0ZU1vZGUoKSkgeyAvKiBJRTkrICovXG4gICAgICAgICAgICAvL0NsZWFyIGFueSBwcmV2aW91cyBub3RpZmljYXRpb25zXG4gICAgICAgICAgICB3aW4uZXh0ZXJuYWwubXNTaXRlTW9kZUNsZWFySWNvbk92ZXJsYXkoKTtcbiAgICAgICAgICAgIHdpbi5leHRlcm5hbC5tc1NpdGVNb2RlU2V0SWNvbk92ZXJsYXkoKGlzU3RyaW5nKG9wdGlvbnMuaWNvbikgPyBvcHRpb25zLmljb24gOiBvcHRpb25zLmljb24ueDE2KSwgdGl0bGUpO1xuICAgICAgICAgICAgd2luLmV4dGVybmFsLm1zU2l0ZU1vZGVBY3RpdmF0ZSgpO1xuICAgICAgICAgICAgbm90aWZpY2F0aW9uID0ge1xuICAgICAgICAgICAgICAgIFwiaWVWZXJpZmljYXRpb25cIjogaWVWZXJpZmljYXRpb24gKyAxXG4gICAgICAgICAgICB9O1xuICAgICAgICB9XG4gICAgICAgIHJldHVybiBub3RpZmljYXRpb247XG4gICAgfVxuICAgIGZ1bmN0aW9uIGdldFdyYXBwZXIobm90aWZpY2F0aW9uKSB7XG4gICAgICAgIHJldHVybiB7XG4gICAgICAgICAgICBjbG9zZTogZnVuY3Rpb24gKCkge1xuICAgICAgICAgICAgICAgIGlmIChub3RpZmljYXRpb24pIHtcbiAgICAgICAgICAgICAgICAgICAgaWYgKG5vdGlmaWNhdGlvbi5jbG9zZSkge1xuICAgICAgICAgICAgICAgICAgICAgICAgLy9odHRwOi8vY29kZS5nb29nbGUuY29tL3AvZmYtaHRtbDVub3RpZmljYXRpb25zL2lzc3Vlcy9kZXRhaWw/aWQ9NThcbiAgICAgICAgICAgICAgICAgICAgICAgIG5vdGlmaWNhdGlvbi5jbG9zZSgpO1xuICAgICAgICAgICAgICAgICAgICB9XG4gICAgICAgICAgICAgICAgICAgIGVsc2UgaWYgKG5vdGlmaWNhdGlvbi5jYW5jZWwpIHtcbiAgICAgICAgICAgICAgICAgICAgICAgIG5vdGlmaWNhdGlvbi5jYW5jZWwoKTtcbiAgICAgICAgICAgICAgICAgICAgfSBlbHNlIGlmICh3aW4uZXh0ZXJuYWwgJiYgd2luLmV4dGVybmFsLm1zSXNTaXRlTW9kZSgpKSB7XG4gICAgICAgICAgICAgICAgICAgICAgICBpZiAobm90aWZpY2F0aW9uLmllVmVyaWZpY2F0aW9uID09PSBpZVZlcmlmaWNhdGlvbikge1xuICAgICAgICAgICAgICAgICAgICAgICAgICAgIHdpbi5leHRlcm5hbC5tc1NpdGVNb2RlQ2xlYXJJY29uT3ZlcmxheSgpO1xuICAgICAgICAgICAgICAgICAgICAgICAgfVxuICAgICAgICAgICAgICAgICAgICB9XG4gICAgICAgICAgICAgICAgfVxuICAgICAgICAgICAgfVxuICAgICAgICB9O1xuICAgIH1cbiAgICBmdW5jdGlvbiByZXF1ZXN0UGVybWlzc2lvbihjYWxsYmFjaykge1xuICAgICAgICBpZiAoIWlzU3VwcG9ydGVkKSB7IHJldHVybjsgfVxuICAgICAgICB2YXIgY2FsbGJhY2tGdW5jdGlvbiA9IGlzRnVuY3Rpb24oY2FsbGJhY2spID8gY2FsbGJhY2sgOiBub29wO1xuICAgICAgICBpZiAod2luLndlYmtpdE5vdGlmaWNhdGlvbnMgJiYgd2luLndlYmtpdE5vdGlmaWNhdGlvbnMuY2hlY2tQZXJtaXNzaW9uKSB7XG4gICAgICAgICAgICAvKlxuICAgICAgICAgICAgICogQ2hyb21lIDIzIHN1cHBvcnRzIHdpbi5Ob3RpZmljYXRpb24ucmVxdWVzdFBlcm1pc3Npb24sIGJ1dCBpdFxuICAgICAgICAgICAgICogYnJlYWtzIHRoZSBicm93c2Vycywgc28gdXNlIHRoZSBvbGQtd2Via2l0LXByZWZpeGVkXG4gICAgICAgICAgICAgKiB3aW4ud2Via2l0Tm90aWZpY2F0aW9ucy5jaGVja1Blcm1pc3Npb24gaW5zdGVhZC5cbiAgICAgICAgICAgICAqXG4gICAgICAgICAgICAgKiBGaXJlZm94IHdpdGggaHRtbDVub3RpZmljYXRpb25zIHBsdWdpbiBzdXBwb3J0cyB0aGlzIG1ldGhvZFxuICAgICAgICAgICAgICogZm9yIHJlcXVlc3RpbmcgcGVybWlzc2lvbnMuXG4gICAgICAgICAgICAgKi9cbiAgICAgICAgICAgIHdpbi53ZWJraXROb3RpZmljYXRpb25zLnJlcXVlc3RQZXJtaXNzaW9uKGNhbGxiYWNrRnVuY3Rpb24pO1xuICAgICAgICB9IGVsc2UgaWYgKHdpbi5Ob3RpZmljYXRpb24gJiYgd2luLk5vdGlmaWNhdGlvbi5yZXF1ZXN0UGVybWlzc2lvbikge1xuICAgICAgICAgICAgd2luLk5vdGlmaWNhdGlvbi5yZXF1ZXN0UGVybWlzc2lvbihjYWxsYmFja0Z1bmN0aW9uKTtcbiAgICAgICAgfVxuICAgIH1cbiAgICBmdW5jdGlvbiBwZXJtaXNzaW9uTGV2ZWwoKSB7XG4gICAgICAgIHZhciBwZXJtaXNzaW9uO1xuICAgICAgICBpZiAoIWlzU3VwcG9ydGVkKSB7IHJldHVybjsgfVxuICAgICAgICBpZiAod2luLk5vdGlmaWNhdGlvbiAmJiB3aW4uTm90aWZpY2F0aW9uLnBlcm1pc3Npb25MZXZlbCkge1xuICAgICAgICAgICAgLy9TYWZhcmkgNlxuICAgICAgICAgICAgcGVybWlzc2lvbiA9IHdpbi5Ob3RpZmljYXRpb24ucGVybWlzc2lvbkxldmVsKCk7XG4gICAgICAgIH0gZWxzZSBpZiAod2luLndlYmtpdE5vdGlmaWNhdGlvbnMgJiYgd2luLndlYmtpdE5vdGlmaWNhdGlvbnMuY2hlY2tQZXJtaXNzaW9uKSB7XG4gICAgICAgICAgICAvL0Nocm9tZSAmIEZpcmVmb3ggd2l0aCBodG1sNS1ub3RpZmljYXRpb25zIHBsdWdpbiBpbnN0YWxsZWRcbiAgICAgICAgICAgIHBlcm1pc3Npb24gPSBQRVJNSVNTSU9OW3dpbi53ZWJraXROb3RpZmljYXRpb25zLmNoZWNrUGVybWlzc2lvbigpXTtcbiAgICAgICAgfSBlbHNlIGlmICh3aW4uTm90aWZpY2F0aW9uICYmIHdpbi5Ob3RpZmljYXRpb24ucGVybWlzc2lvbikge1xuICAgICAgICAgICAgLy8gRmlyZWZveCAyMytcbiAgICAgICAgICAgIHBlcm1pc3Npb24gPSB3aW4uTm90aWZpY2F0aW9uLnBlcm1pc3Npb247XG4gICAgICAgIH0gZWxzZSBpZiAobmF2aWdhdG9yLm1vek5vdGlmaWNhdGlvbikge1xuICAgICAgICAgICAgLy9GaXJlZm94IE1vYmlsZVxuICAgICAgICAgICAgcGVybWlzc2lvbiA9IFBFUk1JU1NJT05fR1JBTlRFRDtcbiAgICAgICAgfSBlbHNlIGlmICh3aW4uZXh0ZXJuYWwgJiYgKHdpbi5leHRlcm5hbC5tc0lzU2l0ZU1vZGUoKSAhPT0gdW5kZWZpbmVkKSkgeyAvKiBrZWVwIGxhc3QgKi9cbiAgICAgICAgICAgIC8vSUU5K1xuICAgICAgICAgICAgcGVybWlzc2lvbiA9IHdpbi5leHRlcm5hbC5tc0lzU2l0ZU1vZGUoKSA/IFBFUk1JU1NJT05fR1JBTlRFRCA6IFBFUk1JU1NJT05fREVGQVVMVDtcbiAgICAgICAgfVxuICAgICAgICByZXR1cm4gcGVybWlzc2lvbjtcbiAgICB9XG4gICAgLyoqXG4gICAgICpcbiAgICAgKi9cbiAgICBmdW5jdGlvbiBjb25maWcocGFyYW1zKSB7XG4gICAgICAgIGlmIChwYXJhbXMgJiYgaXNPYmplY3QocGFyYW1zKSkge1xuICAgICAgICAgICAgbWl4aW4oc2V0dGluZ3MsIHBhcmFtcyk7XG4gICAgICAgIH1cbiAgICAgICAgcmV0dXJuIHNldHRpbmdzO1xuICAgIH1cbiAgICBcbiAgICBmdW5jdGlvbiBjcmVhdGVOb3RpZmljYXRpb24odGl0bGUsIG9wdGlvbnMpIHtcbiAgICAgICAgdmFyIG5vdGlmaWNhdGlvbixcbiAgICAgICAgICAgIG5vdGlmaWNhdGlvbldyYXBwZXI7XG4gICAgICAgIC8qXG4gICAgICAgICAgICBSZXR1cm4gdW5kZWZpbmVkIGlmIG5vdGlmaWNhdGlvbnMgYXJlIG5vdCBzdXBwb3J0ZWQuXG5cbiAgICAgICAgICAgIFJldHVybiB1bmRlZmluZWQgaWYgbm8gcGVybWlzc2lvbnMgZm9yIGRpc3BsYXlpbmcgbm90aWZpY2F0aW9ucy5cblxuICAgICAgICAgICAgVGl0bGUgYW5kIGljb25zIGFyZSByZXF1aXJlZC4gUmV0dXJuIHVuZGVmaW5lZCBpZiBub3Qgc2V0LlxuICAgICAgICAgKi9cbiAgICAgICAgaWYgKGlzU3VwcG9ydGVkICYmIGlzU3RyaW5nKHRpdGxlKSAmJiAob3B0aW9ucyAmJiAoaXNTdHJpbmcob3B0aW9ucy5pY29uKSB8fCBpc09iamVjdChvcHRpb25zLmljb24pKSkgJiYgKHBlcm1pc3Npb25MZXZlbCgpID09PSBQRVJNSVNTSU9OX0dSQU5URUQpKSB7XG4gICAgICAgICAgICBub3RpZmljYXRpb24gPSBnZXROb3RpZmljYXRpb24odGl0bGUsIG9wdGlvbnMpO1xuICAgICAgICB9XG4gICAgICAgIG5vdGlmaWNhdGlvbldyYXBwZXIgPSBnZXRXcmFwcGVyKG5vdGlmaWNhdGlvbik7XG4gICAgICAgIC8vQXV0by1jbG9zZSBub3RpZmljYXRpb25cbiAgICAgICAgaWYgKHNldHRpbmdzLmF1dG9DbG9zZSAmJiBub3RpZmljYXRpb24gJiYgIW5vdGlmaWNhdGlvbi5pZVZlcmlmaWNhdGlvbiAmJiBub3RpZmljYXRpb24uYWRkRXZlbnRMaXN0ZW5lcikge1xuICAgICAgICAgICAgbm90aWZpY2F0aW9uLmFkZEV2ZW50TGlzdGVuZXIoXCJzaG93XCIsIGZ1bmN0aW9uICgpIHtcbiAgICAgICAgICAgICAgICB2YXIgbm90aWZpY2F0aW9uID0gbm90aWZpY2F0aW9uV3JhcHBlcjtcbiAgICAgICAgICAgICAgICB3aW4uc2V0VGltZW91dChmdW5jdGlvbiAoKSB7XG4gICAgICAgICAgICAgICAgICAgIG5vdGlmaWNhdGlvbi5jbG9zZSgpO1xuICAgICAgICAgICAgICAgIH0sIHNldHRpbmdzLmF1dG9DbG9zZSk7XG4gICAgICAgICAgICB9KTtcbiAgICAgICAgfVxuICAgICAgICByZXR1cm4gbm90aWZpY2F0aW9uV3JhcHBlcjtcbiAgICB9XG4gICAgd2luLm5vdGlmeSA9IHtcbiAgICAgICAgUEVSTUlTU0lPTl9ERUZBVUxUOiBQRVJNSVNTSU9OX0RFRkFVTFQsXG4gICAgICAgIFBFUk1JU1NJT05fR1JBTlRFRDogUEVSTUlTU0lPTl9HUkFOVEVELFxuICAgICAgICBQRVJNSVNTSU9OX0RFTklFRDogUEVSTUlTU0lPTl9ERU5JRUQsXG4gICAgICAgIGlzU3VwcG9ydGVkOiBpc1N1cHBvcnRlZCxcbiAgICAgICAgY29uZmlnOiBjb25maWcsXG4gICAgICAgIGNyZWF0ZU5vdGlmaWNhdGlvbjogY3JlYXRlTm90aWZpY2F0aW9uLFxuICAgICAgICBwZXJtaXNzaW9uTGV2ZWw6IHBlcm1pc3Npb25MZXZlbCxcbiAgICAgICAgcmVxdWVzdFBlcm1pc3Npb246IHJlcXVlc3RQZXJtaXNzaW9uXG4gICAgfTtcbiAgICBpZiAoaXNGdW5jdGlvbihPYmplY3Quc2VhbCkpIHtcbiAgICAgICAgT2JqZWN0LnNlYWwod2luLm5vdGlmeSk7XG4gICAgfVxufSh3aW5kb3cpKTtcbiIsIi8vIGluY2x1ZGUgbm90aWZ5IGRlcGVuZGVuY2VcbnJlcXVpcmUoJ2h0bWw1LWRlc2t0b3Atbm90aWZpY2F0aW9ucy9kZXNrdG9wLW5vdGlmeScpO1xuXG4vLyBzb2NrZXQuaW8gY2xpZW50XG52YXIgc29ja2V0ID0gaW8uY29ubmVjdCgnaHR0cDovLzE5Mi4xNjguMS40OTo4MDgwJywgeyAnZm9yY2VOZXcnOiB0cnVlIH0pO1xudmFyIHBlcm1pc3Npb25MZXZlbCA9IG5vdGlmeS5wZXJtaXNzaW9uTGV2ZWwoKTtcblxuc29ja2V0Lm9uKCdtZXNzYWdlcycsIGZ1bmN0aW9uIChyZXN1bHQpIHtcblxuXHRjb25zb2xlLmxvZyggcmVzdWx0ICk7XG5cblx0aWYocmVzdWx0KVxuXHRcdHNlbmROb3RpZmljYXRpb24oKTtcblxuXHQvLyByZW5kZXIoZGF0YSk7XG59KTtcblxuZnVuY3Rpb24gcmVuZGVyIChkYXRhKSB7XG5cblx0Y29uc29sZS5sb2coIGRhdGEgKTtcbn1cblxuLy8gbGlzdGVuZXIgZm9yIG5vdGlmaWNhdGlvbiBjbGljayBldmVudFxuZnVuY3Rpb24gc2VuZE5vdGlmaWNhdGlvbigpIHtcblxuXHQvLyBjaGVjayBmb3Igbm90aWZpY2F0aW9ucyBzdXBwb3J0XG5cdC8vIHlvdSBjYW4gb21pdCB0aGUgJ3dpbmRvdycga2V5d29yZFxuXHRpZiggIW5vdGlmeS5pc1N1cHBvcnRlZCApe1xuXG5cdFx0d2luZG93LmFsZXJ0KCBcIk5vdGlmaWNhdGlvbnMgYXJlIG5vdCBzdXBwb3J0ZWQgZm9yIHRoaXMgQnJvd3Nlci9PUyB2ZXJzaW9uIHlldC5cIiApO1xuXHRcdGNvbnNvbGUubG9nKFwiTm90aWZpY2F0aW9ucyBhcmUgbm90IHN1cHBvcnRlZCBmb3IgdGhpcyBCcm93c2VyL09TIHZlcnNpb24geWV0LlwiKTtcblxuXHRcdHJldHVybiBmYWxzZTtcblx0fVxuXG5cdC8vIHRocm93IG5vdGlmaWNhdGlvblxuXHRpZiggcGVybWlzc2lvbkxldmVsID09IG5vdGlmeS5QRVJNSVNTSU9OX0dSQU5URUQgKSB7XG5cblx0XHRub3RpZnkuY3JlYXRlTm90aWZpY2F0aW9uKCdUaXR1bG8gZGUgcHJ1ZWJhJywge1xuXHRcdFx0Ym9keTogXCJCb2R5XCIsXG5cdFx0XHRpY29uOiBcImFsZXJ0Lmljb1wiXG5cdFx0fSk7XG5cdH1cbn1cblxud2luZG93LmFkZEV2ZW50TGlzdGVuZXIoJ2xvYWQnLCBmdW5jdGlvbigpIHtcblxuXHR2YXIgYnRuTm90aWZ5ID0gZG9jdW1lbnQuZ2V0RWxlbWVudEJ5SWQoJ3NlbmQtbm90aWZpY2F0aW9uJyk7XG5cblx0aWYoIHBlcm1pc3Npb25MZXZlbCA9PSBub3RpZnkuUEVSTUlTU0lPTl9ERU5JRUQgfHwgcGVybWlzc2lvbkxldmVsID09IG5vdGlmeS5QRVJNSVNTSU9OX0RFRkFVTFQgKXtcblxuXHRcdG5vdGlmeS5yZXF1ZXN0UGVybWlzc2lvbihmdW5jdGlvbiAoKSB7XG5cdFx0XHRjb25zb2xlLmxvZyggJ1Blcm1pdGlvJyApO1xuXHRcdH0pO1xuXHR9XG5cblx0YnRuTm90aWZ5LmFkZEV2ZW50TGlzdGVuZXIoJ2NsaWNrJywgZnVuY3Rpb24gKGUpIHtcblx0XHRlLnByZXZlbnREZWZhdWx0KCk7XG5cblx0XHRzb2NrZXQuZW1pdCgnbmV3LW1lc3NhZ2UnLCB0cnVlKTtcblxuXHR9LCBmYWxzZSk7XG5cbn0sIGZhbHNlKTtcbiJdfQ==
