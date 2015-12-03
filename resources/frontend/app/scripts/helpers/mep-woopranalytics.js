/**
* @author TuProyecto | Desarrollador: @dropecamargo
* Events mediaElementPlayer woopra analytics
*/
(function($, window, document, undefined) {
	
	$.extend(MediaElementPlayer.prototype, {
		buildwoopraanalytics: function(player, controls, layers, media) {
			var timeInterval = 5, 
				counter = 1, 
				time, currentInterval = 0;

            _.extend(player, Backbone.Events);

			
			media.addEventListener('timeupdate', function(e) {
	            console.log('Event ', e)

				if (typeof woopra != 'undefined') {
					time = parseInt(player.getCurrentTime());
	                currentInterval = timeInterval * counter;
	                if (time > currentInterval) {
	                    counter += 1;	                   
                        player.trigger('trackViewed', timeInterval, 
                        	window.Misc.formatTime(currentInterval - timeInterval) + " - " + window.Misc.formatTime(currentInterval)
                       	);
	                }
	           	}
			}, false);
			
		}
	});

})(jQuery, this, this.document);