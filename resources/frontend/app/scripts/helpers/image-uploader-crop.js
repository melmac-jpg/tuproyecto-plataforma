// image-uploader-crop v1.0 for jQuery, fine-uploader, jcrop
// =======================
// Dependencies: jQuery, fine-uploader, jcrop
// Author: TuProyecto.co
// Developer: @krobing
// Created: 04/03/2016
// Website: tuproyecto.co
// Description: cropping and uploader of images

(function (factory) {
    if (typeof define === 'function' && define.amd) {
        // AMD. Register as an anonymous module.
        define(['jquery'], factory);
    } else if (typeof module === 'object' && module.exports) {
        // Node/CommonJS
        module.exports = factory(require('jquery'));
    } else {
        // Browser globals
        factory(jQuery);
    }
}(function ($) {

    $.imageUploaderCrop = function (element, options) {
        options || (options = {});

        var defaults = {
                formCrop: null,
                imgCrop: null,
                previewImg: null,
                uploaderImg: null,
                configImg: {
                    maxWidthImg : 0, // 646 * 2
                    maxHeightImg : 0, // 374 * 2
                    minWidthImg : 0,
                    minHeightImg : 0
                }
            },
            jcrop_img = null;

        var plugin = this;

        plugin.settings = {}

        var $element = $(element),
             element = element;

        plugin.init = function() {
            plugin.settings = $.extend({}, defaults, options)
            // code goes here
        }

        plugin.foo_public_method = function() {
            // code goes here
        }

        var foo_private_method = function() {
            // code goes here
        }

        plugin.init();
    }

    $.fn.imageUploaderCrop = function(options) {

        return this.each(function() {

            if (undefined == $(this).data('imageUploaderCrop')) {

                var plugin = new $.imageUploaderCrop(this, options);
                $(this).data('imageUploaderCrop', plugin);
            }
        });
    }

}));
