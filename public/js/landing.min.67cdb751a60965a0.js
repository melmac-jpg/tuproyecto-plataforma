/*! tuproyecto-frontend - v1.0.0 - 2017-01-13 */
(function() {
    var _tp = function() {
        return {
            getState: {
                progress: 1,
                review: 2,
                cancelled: 3,
                live: 4,
                correction: 5,
                confirm: 6,
                confirmed: 7,
                active: 8,
                inactive: 9,
                feedback: 10,
                complete: 11,
                qualified: 12,
                removed: 13,
                pending: 14,
                evaluated: 15,
                closed: 16
            },
            typeEvent: {
                mentoring: 1,
                call: 2,
                meeting: 3
            },
            thumbs: {
                avatar: function() {
                    return "http://static.tuproyecto.com/images/svg/no-user-image.svg";
                },
                global: function() {
                    return "http://static.tuproyecto.com/images/svg/no-image.svg";
                }
            },
            product: {
                "class": {
                    product: 1,
                    reward: 2
                }
            },
            getClassEntrepreneurship: {
                idea: 1,
                entrepreneurship: 2,
                group: 3,
                company: 4,
                grouptwo: 5
            },
            getTypeAttached: {
                pdf: 1,
                youtube: 2,
                flash: 3,
                vimeo: 4,
                html: 5,
                curriculum: 10
            },
            typePart: {
                seller: 1,
                purchaser: 2
            },
            typeUser: {
                person: 1,
                entity: 2
            },
            typeProgram: {
                internal: 1,
                external: 2
            },
            orientationProgram: {
                entity: 1,
                user: 2
            },
            getOrientationSpace: {
                user: 1,
                project: 2
            },
            inDocs: [ "pdf", "doc", "docx", "xls", "xlsx", "ppt", "pptx" ],
            inVideos: [ "swf", "flash", "youtube", "vimeo", "html", "mp4", "webm", "ogg", "3gp", "flv" ],
            typeQuestionSurvey: {
                open: 1,
                single: 2,
                multiple: 3,
                upload: 4,
                matriz: 5
            },
            classQuestionSurvey: {
                visible: 1,
                hidden: 2
            },
            typeQuestionField: {
                singleText: 1,
                longText: 2,
                number_format: 3,
                full_year: 4,
                cities: 5,
                pass_confirm: 6,
                agree_terms: 7,
                email: 8,
                url: 9,
                url_simple: 10,
                image: 11,
                image_multiple: 12,
                attachment: 13,
                date: 14,
                select: 15,
                ciiu: 16,
                education_level: 17,
                economic_sector: 18,
                currency: 19,
                single_check: 20,
                multiple_check: 21,
                phone: 22,
                percentage: 23,
                integer: 24,
                identification: 25,
                before_date: 26,
                negative_currency: 27
            },
            getInstitution: {
                terpel: 37,
                ecopetrol: 53
            },
            typeNotify: {
                general: 1,
                friendship: 2
            },
            getTypePayment: {
                voucher: 2
            },
            currencyMasks: {
                cop: "currency-mask-cop",
                usd: "currency-mask-usd"
            },
            ncurrencyMasks: {
                cop: "ncurrency-mask-cop",
                usd: "ncurrency-mask-usd"
            },
            typeItemMentoring: {
                mentor: 1,
                entrepreneurship: 2
            },
            typeItemEvaluation: {
                select: 1,
                "boolean": 2,
                stars: 3
            },
            typePrivacy: {
                "private": 1,
                "public": 2
            }
        };
    }.call(this);
    "function" == typeof define && define.amd ? define(function() {
        return _tp;
    }) : "object" == typeof module && module.exports ? module.exports = _tp : window._tp = _tp;
}).call(this), function($, window, document, undefined) {
    var Misc = function(a) {};
    Misc.prototype = {
        initialize: function() {},
        formToJson: function(selector) {
            var o = {}, a = [];
            return a = $.prototype.isPrototypeOf(selector) ? selector.serializeArray() : $(selector).serializeArray(), 
            $.each(a, function() {
                o[this.name] !== undefined ? (o[this.name].push || (o[this.name] = [ o[this.name] ]), 
                o[this.name].push(this.value || "")) : o[this.name] = this.value || "";
            }), o;
        },
        ajaxHandler: function(options, data) {
            var result, defaults = {
                type: "post",
                url: "index.php",
                data: data,
                async: !1,
                success: function(data) {
                    result = data;
                },
                error: function(XMLHttpRequest, textStatus, errorThrown) {
                    console.log("error :" + XMLHttpRequest.responseText);
                }
            };
            return options = $.extend({}, defaults, options), $.ajax(options), result;
        },
        validateEmptyFields: function(required, objectData, errors) {
            return $.each(required, function(key, value) {
                null != objectData[value] && "" != objectData[value] || errors.push(value);
            }), errors;
        },
        validateEmptyObjectAttrs: function(_object, errors) {
            return $.each(_object, function(key, value) {
                null != value && "" != value || errors.push(key);
            }), errors;
        },
        justNumbers: function(value) {
            var pattern = /^\d+$/, exp = new RegExp(pattern);
            return "undefined" == typeof value ? !1 : exp.test(value);
        },
        justLetters: function(value) {
            var pattern = /^[ñA-Za-z _]*[ñA-Za-z][ñA-Za-z _]*$/, exp = new RegExp(pattern);
            return "undefined" == typeof value ? !1 : exp.test(value);
        },
        latinToAnglo: function(value, allowNumbers, allowSpecial, allowSpaces, replace) {
            return "undefined" != typeof replace && null != replace || (replace = ""), value = value.replace(/[ÀÁÂÃÄÅ]/, "A"), 
            value = value.replace(/[àáâãäå]/, "a"), value = value.replace(/[ÈÉÊË]/, "E"), value = value.replace(/[èéêë]/, "e"), 
            value = value.replace(/[íìîï]/, "i"), value = value.replace(/[ÍÌÎÏ]/, "I"), value = value.replace(/[óòôö]/, "o"), 
            value = value.replace(/[ÒÓÔÖ]/, "O"), value = value.replace(/[úùûü]/, "u"), value = value.replace(/[ÚÙÛÜ]/, "U"), 
            value = value.replace(/[çÇ]/, "c"), value = value.replace(/[ñ]/, "n"), value = value.replace(/[Ñ]/, "N"), 
            allowNumbers || (value = value.replace(/[1234567890]/g, "")), allowSpecial || (value = value.replace(/[&\/\\#,+()$~%.'":*?<>{}]/g, "")), 
            allowSpaces || (value = value.replace(/[  ]/g, replace)), value;
        },
        isEmail: function(string) {
            var emailExpression = /^([a-zA-Z0-9_\.\-])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;
            return emailExpression.test(string);
        },
        setCountdown: function(args) {
            function reverse() {
                return args.count = args.count - 1, args.count <= args.limit ? (clearInterval(counter), 
                void (null !== args.callback && args.callback.call())) : void $(args.selector).text(args.count);
            }
            var counter = setInterval(reverse, 1e3);
        },
        humanCountDown: function(args) {
            function humanReverse() {
                args.duration = args.duration - args.interval;
                var mom = moment(args.duration).format("mm:ss");
                return args.duration < args.limit ? (clearInterval(counter), void (null !== args.callback && args.callback.call())) : void $(args.selector).text(mom);
            }
            var counter = setInterval(humanReverse, 1e3);
        },
        showNotification: function(type, message, time) {
            var div = $("<div>"), span = $("<span>"), elmIcon = $("<i>");
            return span.html(message), div.addClass("global-notification"), div.addClass(type), 
            div.css("display", "none"), div.append(elmIcon), div.append(span), $("body").append(div), 
            $(".global-notification").fadeIn(), this.closeOnClickOut(div[0], !0), 0 != time ? void setTimeout(function() {
                $(".global-notification").fadeOut("normal", function() {
                    $(this).remove();
                });
            }, time) : void 0;
        },
        isEmptyObject: function(obj) {
            var hasOwnProperty = Object.prototype.hasOwnProperty;
            if (null == obj) return !0;
            if (obj.length && obj.length > 0) return !1;
            if (0 === obj.length) return !0;
            for (var key in obj) if (hasOwnProperty.call(obj, key)) return !1;
            return !0;
        },
        closeOnClickOut: function(selector, remove, callback) {
            remove = !1, $(document).mouseup(function(e) {
                $(selector).is(":visible") && 0 === $(selector).has(e.target).length && (remove ? $(selector).fadeOut("normal", function() {
                    $(this).remove();
                }) : $(selector).fadeOut(), null != callback && callback.call());
            });
        },
        numberDots: function(num) {
            for (var number = new String(num), result = ""; number.length > 3; ) result = "." + number.substr(number.length - 3) + result, 
            number = number.substring(0, number.length - 3);
            return result = number + result;
        },
        clearAllIntervals: function() {
            for (var interval_id = window.setInterval("", 9999), i = 1; interval_id > i; i++) window.clearInterval(i);
        },
        showModalWindow: function(config) {
            if ("Object" !== !{}.toString.call(config).slice(8, -1)) {
                var modalHtml = '<div class="modal-over-screen"></div><div class="box-modal-single">';
                modalHtml += '<a href="../images" class="close-modal-button"></a>', typeof config.title != undefined && (modalHtml += '<h4 class="title-modal-single">' + config.title + "</h4>"), 
                modalHtml += '<div class="content-modal-single">' + config.content + "</div>", modalHtml += "</div>", 
                $("body ").append(modalHtml), $(".box-modal-pqr").css({
                    display: "none",
                    position: "fixed",
                    "z-index": "99999",
                    left: "50%",
                    top: "50%",
                    width: config.width - 28,
                    height: config.height - 28,
                    "margin-left": "-" + config.width / 2 + "px",
                    "margin-top": "-" + config.height / 2 + "px"
                }), $(".modal-over-screen").css({
                    display: "none",
                    position: "fixed",
                    top: "0",
                    left: "0",
                    width: "100%",
                    height: "100%",
                    "z-index": "9999",
                    "background-color": "rgba(0, 0, 0, 0.5)",
                    color: "#FFF"
                }), $(".content-modal-pqr").css({
                    width: "100%",
                    height: "100%"
                }), $(".titulo-modal-pqr").css({
                    "text-align": "left",
                    margin: "0px",
                    padding: "0px",
                    "font-family": "Open Sans",
                    "font-style": "italic",
                    "font-weight": "bold",
                    "font-size": "16px",
                    color: "#E02229"
                }), $(".modal-over-screen").fadeIn(), $(".box-modal-pqr").fadeIn(), this.closeModalWindow(), 
                "undefined" != typeof callback && callback.call();
            }
        },
        closeModalWindow: function() {
            var callback_remove = function() {
                $(this).remove();
            };
            $(document).ready(function() {
                $("body").delegate(".close-modal-button", "click", function(e) {
                    e.preventDefault(), $(".content-modal-pqr").html(""), $(".modal-over-screen").fadeOut("normal", callback_remove), 
                    $(".box-modal-pqr").fadeOut("normal", callback_remove);
                }), $("body").delegate(".modal-over-screen", "click", function(e) {
                    $(".content-modal-pqr").html(""), $(".modal-over-screen").fadeOut("normal", callback_remove), 
                    $(".box-modal-pqr").fadeOut("normal", callback_remove);
                });
            }), $(document).keyup(function(e) {
                var keyCode = e.which || e.keyCode;
                27 == keyCode && ($(".content-modal-pqr").html(""), $(".modal-over-screen").fadeOut("normal", callback_remove), 
                $(".box-modal-pqr").fadeOut("normal", callback_remove));
            });
        },
        _closeModalWindow: function() {
            $(".box-modal-pqr .body").html(""), $(".modal-over-screen").fadeOut(), $(".box-modal-pqr").fadeOut();
        },
        htmlEntities: function(str) {
            return String(str).replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;").replace(/"/g, "&quot;");
        },
        jsonToObject: function(text) {
            text = text.replace(/'/g, '"');
            var object = JSON.parse(text, function(key, value) {
                var type;
                return value && "object" == typeof value && (type = value.type, "string" == typeof type && "function" == typeof window[type]) ? new window[type](value) : value;
            });
            return object;
        },
        randomFrom: function(array, n) {
            var tmp, current, at = 0, top = array.length;
            if (top) for (;--top && at++ < n; ) current = Math.floor(Math.random() * (top - 1)), 
            tmp = array[current], array[current] = array[top], array[top] = tmp;
            return array.slice(-n);
        },
        customizeDate: function() {
            Date.prototype.getHoursTwoDigits = function() {
                var retval = this.getHours();
                return 10 > retval ? "0" + retval.toString() : retval.toString();
            }, Date.prototype.getMinutesTwoDigits = function() {
                var retval = this.getMinutes();
                return 10 > retval ? "0" + retval.toString() : retval.toString();
            };
        },
        redirect: function(url) {
            url != undefined && "" != url && this.isUrl(url) ? window.location = url : window.location.reload();
        },
        shuffle: function(array) {
            for (var j, temp, i = array.length - 1; i > 0; i--) j = Math.floor(Math.random() * (i + 1)), 
            temp = array[i], array[i] = array[j], array[j] = temp;
            return array;
        },
        rtrim: function(str, filter) {
            if (null === str || str === undefined) return str;
            filter || (filter = "\\s|\\&nbsp;");
            var pattern = new RegExp("(" + filter + ")*$", "g");
            return str.toString().replace(pattern, "");
        },
        ltrim: function(str, filter) {
            if (null === str || str === undefined) return str;
            filter || (filter = "\\s|\\&nbsp;");
            var pattern = new RegExp("^(" + filter + ")*", "g");
            return str.toString().replace(pattern, "");
        },
        trim: function(str, filter) {
            return filter || (filter = "\\s|\\&nbsp;"), this.ltrim(this.rtrim(str, filter), filter);
        },
        isUrl: function(str) {
            var patt = /^(http[s]?:\/\/(www\.)?|ftp:\/\/(www\.)?|www\.){1}([0-9A-Za-z-\.@:%_\+~#=]+)+(\/(.)*)?(\?(.)*)?/i;
            return patt.test(str);
        },
        pullUrl: function(str) {
            var patt = /((http[s]?:\/\/(www\.)?|ftp:\/\/(www\.)?|www\.){1}([0-9A-Za-z-\.@:%_\+~#=]+)+\.[a-zA-Z]{2,3}(\/([^\n\r\s])*)?(\?([^\n\r\s])*)?)/gi, _return = patt.exec(str);
            return "Array" === {}.toString.call(_return).slice(8, -1) ? _return[0] : _return;
        },
        urlWrapLink: function(str) {
            var patt = /((http[s]?:\/\/(www\.)?|ftp:\/\/(www\.)?|www\.){1}([0-9A-Za-z-\.@:%_\+~#=]+)+\.[a-zA-Z]{2,3}(\/([^\n\r\s])*)?(\?([^\n\r\s])*)?)/gi;
            return str.replace(patt, '<a href="$&" target="_blank">$&</a>');
        },
        setSpinner: function(selector, text) {
            if (text || (text = ""), selector) {
                var $spinner = $(selector).find(".wrapper-spinner").length ? $(selector).find(".wrapper-spinner") : $('<div class="wrapper-spinner">');
                $spinner.html('<div class="inner-spinner"><div class="loader">Loading...</div></div>'), 
                text.length && $spinner.find("> .inner-spinner").prepend("<p>" + text + "</p>"), 
                $spinner.appendTo(selector), $spinner.each(function(index, elm) {
                    $parent = $(elm).parent();
                    var parentWidth = $parent.outerWidth(!0);
                    $parent.outerHeight(!0);
                    $(elm).css({
                        display: "block",
                        position: "absolute",
                        top: "0px",
                        left: "0px",
                        width: parentWidth,
                        "min-height": "30px",
                        height: "100%",
                        "z-index": "1006"
                    }).find(".inner-spinner").css({
                        display: "block",
                        position: "absolute",
                        top: "50%",
                        left: "50%",
                        "margin-left": function(dim) {
                            return "-" + $(this).outerWidth(!0) / 2 + "px";
                        },
                        "margin-top": function(dim) {
                            return "-" + $(this).outerHeight(!0) / 2 + "px";
                        }
                    }).end().parent().css({
                        position: function(indx, pos) {
                            var posUp = pos;
                            return "static" == posUp && (posUp = "relative"), posUp;
                        },
                        "min-height": function(dim) {
                            return $(elm).css("min-height");
                        }
                    });
                });
            }
        },
        removeSpinner: function(options) {
            options || (options = {});
            var defaults = {
                time: 0,
                callback: null,
                wrap: "body",
                direct: !1
            }, settings = {};
            settings = $.extend({}, defaults, options);
            var selector = settings.direct && settings.wrap ? "> .wrapper-spinner" : ".wrapper-spinner", $selector = null;
            $selector = $.prototype.isPrototypeOf(settings.wrap) ? settings.wrap.find(selector) : settings.wrap ? $(settings.wrap).find(selector) : $(selector), 
            setTimeout(function() {
                $selector.remove(), "Function" === {}.toString.call(settings.callback).slice(8, -1) && settings.callback.call();
            }, settings.time);
        },
        convertVideoEmbed: function(urlVideo, type) {
            urlVideo = this.trim(urlVideo), type || (type = "default");
            var isVideo = !1;
            if (!this.isUrl(urlVideo)) return "";
            var patt = null, convertVideo = {
                youtube: function(type) {
                    switch (patt = /watch\?v\=/gi, type.toLowerCase()) {
                      case "videoid":
                        patt = /^(http[s]?:\/\/(www\.)?|ftp:\/\/(www\.)?|www\.){1}youtube\.com\/(watch\?v=|v\/|embed\/)/i;
                        break;

                      case "watch":
                        patt = /(v\/|u\/\w\/|embed\/|\&v=)/gi;
                        break;

                      case "embed":
                        patt || (patt = patt);
                        break;

                      default:
                        patt = "";
                    }
                    var typeEmbed = {
                        embed: "embed/",
                        swfobject: "v/",
                        videoid: "",
                        "default": "embed/",
                        watch: "watch?v="
                    };
                    urlVideo = urlVideo.replace(patt, typeEmbed[type]);
                },
                "youtu.be": function(type) {
                    switch (patt = /^http[s]?:\/\/youtu\.be\/([\w]+)/gi, type.toLowerCase()) {
                      case "videoid":
                        patt = /^(http[s]?:\/\/youtu\.be\/)/gi;
                        break;

                      case "embed":
                        patt || (patt = patt);
                        break;

                      default:
                        patt = "";
                    }
                    var typeEmbed = {
                        embed: "https://www.youtube.com/embed/$1",
                        swfobject: "https://www.youtube.com/v/$1",
                        videoid: "",
                        "default": "https://www.youtube.com/embed/$1",
                        watch: "https://www.youtube.com/watch?v=$1"
                    };
                    urlVideo = urlVideo.replace(patt, typeEmbed[type]);
                },
                vimeo: function(type) {},
                "default": function(type) {}
            };
            return $.each(convertVideo, function(index, value) {
                -1 !== urlVideo.search(index) && (convertVideo[index](type), isVideo = !0);
            }), isVideo || convertVideo["default"](type), urlVideo;
        },
        formatDateSpanish: function(fecha, mark) {
            "undefined" == typeof mark && (mark = !1);
            var monthNames = [ "Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre" ];
            if (!fecha instanceof Date) return !1;
            var curr_date = fecha.getDate(), curr_month = fecha.getMonth(), curr_year = fecha.getFullYear(), strReturn = monthNames[curr_month] + " " + curr_date + " de " + curr_year;
            if (mark) {
                var date_day = curr_date, date_month = curr_month + 1, date_year = curr_year;
                1 == date_day.length && (date_day = "0" + date_day), 1 == date_month.length && (date_month = "0" + date_month), 
                strReturn = date_year + "-" + date_month + "-" + date_day;
            }
            return strReturn;
        },
        urlFull: function(route) {
            if (!this.isUrl(document.url) || this.isUrl(route)) return route;
            route || (route = "");
            var patt = /^\//;
            return patt.test(route) || (route = "/" + route), document.url + route;
        },
        showAlertBox: function(options) {
            options || (options = {});
            var defaults = {
                text: "",
                wrapper: "body",
                type: "",
                close: !0,
                closeTime: 0,
                speedOpen: "slow",
                speedClose: "slow"
            }, settings = {};
            settings = $.extend({}, defaults, options);
            var $alertBox = $("<div>"), contentHtml = '<i class="fa icon-alert"></i><span>' + settings.text + "</span>";
            $alertBox.attr({
                "class": "alert-box-tp",
                tabindex: 0,
                "data-alert": ""
            }).css({
                display: "none"
            }).addClass(settings.type), settings.close && (contentHtml += '<a href="#" class="close">&times;</a>'), 
            $alertBox.html(contentHtml), $(settings.wrapper).find("> .alert-box-tp").length ? ($alertBox = $(settings.wrapper).find("> .alert-box-tp"), 
            $alertBox.find("> span").html(settings.text).end().addClass(settings.type).slideDown(settings.speedOpen)) : ($(settings.wrapper).prepend($alertBox), 
            $alertBox.slideDown(settings.speedOpen)), settings.closeTime > 0 && $.isNumeric(settings.closeTime) && $alertBox.delay(settings.closeTime).slideUp(settings.speedClose), 
            $alertBox.foundation("alert", "reflow");
        },
        anchorJumpTo: function(options) {
            options || (options = {});
            var defaults = {
                parentDelegate: "body",
                anchorLink: "",
                duration: 500,
                easing: "swing",
                complete: null,
                gutter: 0,
                activation: !1
            }, settings = {};
            settings = $.extend({}, defaults, options);
            var $parentDeleg = "";
            $parentDeleg = $.prototype.isPrototypeOf(settings.parentDelegate) ? settings.parentDelegate : $(settings.parentDelegate), 
            $parentDeleg.on("click", settings.anchorLink, function(event) {
                event.preventDefault(), $target = $($(this).attr("href")), navigator.userAgent.match(/(iPod|iPhone|iPad|Android)/) ? window.scrollTo(0, $target.offset().top + settings.gutter) : $("html, body").animate({
                    scrollTop: $target.offset().top + settings.gutter + "px"
                }, {
                    duration: settings.duration,
                    easing: settings.easing,
                    complete: settings.complete
                }), settings.activation && ($parentDeleg.find(settings.anchorLink).parent().removeClass("active"), 
                $(this).parent().addClass("active"));
            });
        },
        strToBool: function(str) {
            return /^(true|1)$/i.test(str.toString());
        },
        stripTags: function(str, tags) {
            if (tags || (tags = "a-z0-9"), null === str || str === undefined) return str;
            var pattern = new RegExp("(<\\?[" + tags + "]*(\\s[^>]*)?\\?(>|$)|<!\\[[" + tags + "]*\\[|\\]\\]>|<!DOCTYPE[^>]*?(>|$)|<\\!\\-\\-[\\s\\S]*?(\\-\\->|$)|<[" + tags + "\\?\\!\\/]([" + tags + "\\_\\:\\.])*(\\s[^>]*)?(>|$))", "gi");
            return str.replace(pattern, "");
        },
        strToNickname: function(str, prefix) {
            return prefix || (prefix = "@"), prefix + str;
        },
        showMore: function(options) {
            options || (options = {});
            var defaults = {
                parentDelegate: document,
                container: ".container-more",
                maxlen: 150,
                toggle: !1
            }, settings = {};
            settings = $.extend({}, defaults, options);
            var $container = "", $wrapperMore = "", fullContent = "", trunk = "";
            if ($container = $.prototype.isPrototypeOf(settings.container) ? settings.container : $(settings.container), 
            !$container.find(".wrapper-more").length) {
                $container.wrapInner('<div class="wrapper-more"></div>'), $wrapperMore = $container.find(".wrapper-more");
                var $moreLink = $('<a href="#" class="link-more">').text("Ver más"), $lessLink = $('<a href="#" class="link-less">').text("Ver menos");
                if ($moreLink.appendTo($container), $lessLink.appendTo($container), fullContent = $wrapperMore.html(), 
                $wrapperMore.text().length > settings.maxlen && (trunk = $wrapperMore.text().slice(0, settings.maxlen) + "...", 
                $wrapperMore.text(trunk)), $moreLink.click(function(event) {
                    event.stopPropagation(), event.preventDefault(), $wrapperMore.html(fullContent), 
                    $moreLink.hide(), $lessLink.show();
                }), $lessLink.click(function(event) {
                    event.stopPropagation(), event.preventDefault(), $wrapperMore.text(trunk), $moreLink.show(), 
                    $lessLink.hide();
                }), $wrapperMore.text().length < settings.maxlen) return $moreLink.hide(), void $lessLink.hide();
                $moreLink.show(), $lessLink.hide();
            }
        },
        getCsrf: function() {
            var csrf = {};
            return csrf = {
                getCookie: function(name) {
                    var cookieValue = null;
                    if (document.cookie && "" != document.cookie) for (var cookies = document.cookie.split(";"), i = 0; i < cookies.length; i++) {
                        var cookie = jQuery.trim(cookies[i]);
                        if (cookie.substring(0, name.length + 1) == name + "=") {
                            cookieValue = decodeURIComponent(cookie.substring(name.length + 1));
                            break;
                        }
                    }
                    return cookieValue;
                },
                sameOrigin: function(url) {
                    var host = document.location.host, protocol = document.location.protocol, sr_origin = "//" + host, origin = protocol + sr_origin;
                    return url == origin || url.slice(0, origin.length + 1) == origin + "/" || url == sr_origin || url.slice(0, sr_origin.length + 1) == sr_origin + "/" || !/^(\/\/|http:|https:).*/.test(url);
                },
                safeMethod: function(method) {
                    return /^(GET|HEAD|OPTIONS|TRACE)$/.test(method);
                }
            };
        },
        checkSession: function(redirect) {
            redirect = redirect === undefined ? !0 : redirect;
            var login_tp = $('meta[name="login-tp"]').attr("content");
            return 1 === parseInt(login_tp) ? !0 : (redirect === !0 && this.redirect(), !1);
        },
        getState: function(state) {
            switch (state) {
              case "progress":
                return 1;

              case "review":
                return 2;

              case "cancelled":
                return 3;

              case "live":
                return 4;

              case "correction":
                return 5;

              case "confirm":
                return 6;

              case "confirmed":
                return 7;

              case "active":
                return 8;

              case "inactive":
                return 9;

              case "feedback":
                return 10;

              case "complete":
                return 11;

              case "qualified":
                return 12;

              case "removed":
                return 13;

              case "pending":
                return 14;

              case "evaluated":
                return 15;

              case "closed":
                return 16;

              default:
                return "Not state identified";
            }
        },
        getOrientation: function(orientation) {
            switch (orientation) {
              case "internal":
                return 1;

              case "external":
                return 2;

              default:
                return "Not orientation identified";
            }
        },
        dv: function() {
            return {
                avatar: "http://static.tuproyecto.com/images/svg/no-user-image.svg"
            };
        },
        renderSocialBtns: function() {
            window.twttr && window.twttr.widgets && window.twttr.widgets.load(), window.FB && window.FB.XFBML && window.FB.XFBML.parse(), 
            window.IN && "function" == typeof window.IN.parse && window.IN.parse();
        },
        maxLen: function(str, maxlength, strCont) {
            if ("String" !== {}.toString.call(str).slice(8, -1)) return !1;
            maxlength || (maxlength = str.length), strCont || (strCont = "...");
            var strTrunk = str.slice(0, maxlength);
            return str.length != strTrunk.length && (strTrunk += "..."), strTrunk;
        },
        codInDoc: function(cod_type_attached) {
            var inDoc = _.findIndex(window._tp.inDocs, function(value, index, list) {
                var typeFile = _.findKey(window._tp.getTypeAttached, function(v, k, o) {
                    return v == cod_type_attached;
                });
                return typeFile == value;
            });
            return inDoc;
        },
        formatTime: function(timeInSeconds) {
            var sec_numb = parseInt(timeInSeconds), hours = Math.floor(sec_numb / 3600), minutes = Math.floor((sec_numb - 3600 * hours) / 60) + 60 * hours, seconds = sec_numb - 3600 * hours - 60 * minutes;
            return 10 > seconds && (seconds = "0" + seconds), minutes + ":" + seconds;
        },
        getCookie: function(name) {
            var cookieValue = null;
            if (document.cookie && "" != document.cookie) for (var cookies = document.cookie.split(";"), i = 0; i < cookies.length; i++) {
                var cookie = jQuery.trim(cookies[i]);
                if (cookie.substring(0, name.length + 1) == name + "=") {
                    cookieValue = decodeURIComponent(cookie.substring(name.length + 1));
                    break;
                }
            }
            return cookieValue;
        },
        parseCookies: function(cookies) {
            cookies || (cookies = document.cookie);
            var list = {};
            return cookies && cookies.split(";").forEach(function(cookie) {
                var parts = cookie.split("=");
                list[parts.shift().trim()] = decodeURI(parts.join("="));
            }), list;
        },
        validateMathExpressions: function(optsFun) {
            var patt = /((p\d+)?[xy]?\d+)|(\s*[\+\-\*\/]\s*)|(\((\(?(p\d+)?[xy]?\d+(\s*[\+\-\*\/]\s*(p\d+)?([xy]?\d+)?)+\)?)+\))/g, pattValid = /\(?(\(?(p\d+)?([xy]?\d+)?((\s*[\+\-\*\/]\s*)(p\d+)?([xy]?\d+)?)+\)?)+\)?/g, matchesFun = [];
            return pattValid.test(optsFun) && (matchesFun = optsFun.match(patt), _.each(matchesFun, function(matchCal, index) {
                /^\(.+\)$/.test(matchCal) && (matchesFun[index] = this.validateMathExpressions(matchCal.replace(/^\(|\)$/, "")));
            }.bind(this))), matchesFun;
        }
    }, window.Misc = new Misc(), window.Misc.initialize();
}(jQuery, this, this.document), app || (app = {}), function(window, document, undefined) {
    app.SocialLoginModel = Backbone.Model.extend({
        urlRoot: function() {
            return window.Misc.urlFull(Route.route("auth.social"));
        },
        idAttribute: "codigo_credencial",
        defaults: {
            credencial: "",
            correo_electronico: "",
            tipo_credencial: "",
            nombre_usuario: "",
            primer_apellido_persona: "",
            biografia_usuario: "",
            imagen_usuario: ""
        },
        initialize: function(attrs, opts) {}
    });
}(this, this.document), app || (app = {}), function(window, document, undefined) {
    app.CallStageUserModel = Backbone.Model.extend({
        urlRoot: function() {
            return window.Misc.urlFull(Route.route("convocatoria.usuario.index"));
        },
        idAttribute: "codigo_usuario",
        defaults: {
            nombre_usuario: "",
            imagen_usuario: "",
            nickname_usuario: "",
            profesion_usuario: "",
            nombre_ciudad: "",
            nombre_pais: "",
            contador_inscritos: 0,
            srcparams: "",
            state_friendship: "",
            url_profile: "",
            codigo_convocatoria: 0,
            codigo_orientacion_convocatoria: 0
        },
        initialize: function(attrs, opts) {}
    });
}(this, this.document), app || (app = {}), function(window, document, undefined) {
    app.ProjectModel = Backbone.Model.extend({
        urlRoot: function() {
            return window.Misc.urlFull(Route.route("proyecto.index"));
        },
        idAttribute: "codigo_entidad",
        defaults: {
            id_entidad: 0,
            url_nickname: "",
            nickname_usuario: "",
            nombre_usuario: "",
            biografia_usuario: "",
            descripcion_entidad: null,
            codigo_etapa_proyecto: 0,
            codigo_categoria_proyecto: 0,
            codigo_clase_emprendimiento: 0,
            codigo_ciudad: "",
            nombre_ciudad: "",
            nombre_pais: "",
            codigo_privacidad_contenido: 0,
            imagen_usuario: "",
            tags: null,
            video_entidad: null,
            facebook_usuario: null,
            twitter_usuario: null,
            linkedin_usuario: null,
            pagina_web_usuario: null,
            contador_comentario: 0,
            contador_like: 0,
            srcparams: "",
            updated_at: "",
            nombre_clase_emprendimiento: "",
            identificacion_usuario: "",
            codigo_categoria_clase_espacio: 0,
            owner: !1,
            creator: !1,
            codigo_usuario: 0,
            nombre_privacidad_contenido: "",
            icono_privacidad_contenido: "",
            nombre_categoria_proyecto: "",
            institution: 0,
            nickname_founder: "",
            imagen_founder: "",
            nombre_founder: "",
            ciudad_founder: "",
            pais_founder: ""
        },
        initialize: function(attrs, opts) {},
        validate: function(attrs) {},
        resetAttrs: function(opts) {
            opts || (opts = {});
            var setAttrs = {};
            setAttrs[this.idAttribute] = null, this.clear({
                silent: !0
            }), _.extend(setAttrs, this.defaults), this.set(setAttrs, opts);
        }
    });
}(this, this.document), app || (app = {}), function($, window, document, undefined) {
    app.UserSingUpView = Backbone.View.extend({
        el: "body",
        events: {
            "submit #form-new-account": "onValidateRegister",
            "blur #fld-email-register": "onValidateEmailRegister",
            "blur #correo_electronico": "onValidateEmailLogin",
            "focus #fld-email-register, #correo_electronico": "onResetValidate"
        },
        templateTermsLogin: _.template($("#terms-policy-login-tpl").html() || ""),
        templateTermsCheck: _.template($("#terms-policy-login-check-tpl").html() || ""),
        initialize: function() {
            _.bindAll(this, "onValidateEmailLogin");
            var _this = this;
            this.$modalLogin = $("#modal-login"), this.$loginForm = $("#form-login-email"), 
            this.$registerForm = $("#form-new-account"), this.$termsPolicy = this.$("#terms-policy-login"), 
            this.$fldEmailLogin = this.$("#correo_electronico:not([data-reveal] input)"), this.configAlert = {
                wrapper: this.$el,
                closeTime: 8e3,
                speedOpen: 500,
                speedClose: 500
            }, this.$termsPolicy.length && this.$termsPolicy.html(this.templateTermsLogin({})), 
            $(this.$modalLogin).on("opened.fndtn.reveal", this.onValidateEmailLogin), $(window).one("load", function() {
                _this.onValidateEmailLogin();
            });
        },
        render: function() {},
        onValidateRegister: function(event) {
            event.preventDefault();
            var _this = this, sendData = {
                correo_electronico: ""
            }, data = window.Misc.formToJson(event.target);
            _.isObject(data) && _.extend(sendData, data), this.validateEmail(sendData, function(respState, respMessage, resp) {
                _this.$loginForm.find(":submit").val(resp.labelbtn), respState ? (_this.$el.find("input#fecha_nacimiento_usuario").val([ data.year, data.month, data.day ].join("-")), 
                event.target.submit()) : (_this.$modalLogin.find("input#correo_electronico").val(data.correo_electronico), 
                _this.$modalLogin.foundation("reveal", "open"), window.Misc.showAlertBox(respMessage));
            });
        },
        onValidateEmailRegister: function(e) {
            var _this = this, email = $(e.currentTarget).val(), sendData = {
                correo_electronico: email
            };
            this.validateEmail(sendData, function(respState, respAlert, resp) {
                _this.$loginForm.find(":submit").val(resp.labelbtn), _this.$termsPolicy.html(_this.templateTermsLogin({})), 
                respState || (_this.$termsPolicy.html(_this.templateTermsCheck({})), _.has($.fn, "foundation") && _this.$loginForm.foundation("abide"), 
                _this.$modalLogin.find("input#correo_electronico").val(email), _this.$modalLogin.foundation("reveal", "open"), 
                _.extend(respAlert, {
                    closeTime: 15e3
                }), window.Misc.showAlertBox(respAlert));
            });
        },
        onValidateEmailLogin: function(e) {
            if (e === undefined || "opened" != e.type || "fndtn.reveal" === e.namespace) {
                var _this = this, email = e !== undefined && "opened" != e.type && $(e.currentTarget).length ? $(e.currentTarget).val() : this.$fldEmailLogin.length || e === undefined ? this.$fldEmailLogin.val() : this.$("#correo_electronico").val(), sendData = {
                    correo_electronico: email
                };
                this.validateEmail(sendData, function(respState, respAlert, resp) {
                    _this.$loginForm.find(":submit").val(resp.labelbtn), _this.$termsPolicy.html(_this.templateTermsLogin({})), 
                    respState || (_this.$termsPolicy.html(_this.templateTermsCheck({})), _.has($.fn, "foundation") && _this.$loginForm.foundation("abide"), 
                    _.extend(respAlert, {
                        closeTime: 15e3
                    }), window.Misc.showAlertBox(respAlert));
                });
            }
        },
        onResetValidate: function() {
            this.$el.find("[data-alert]").remove();
        },
        validateEmail: function(sendData, callback) {
            var respReturn = !0, configAlert = this.configAlert, _data = {
                correo_electronico: ""
            };
            _.isObject(sendData) && _.extend(_data, sendData), window.Misc.isEmail(_data.correo_electronico) && $.get(document.url + Route.route("auth.valid.exist"), _data, function(resp) {
                if (resp.success !== undefined) {
                    var type = resp.success ? "success" : "alert", text = resp.success ? resp.message !== undefined ? resp.message : "" : resp.errors;
                    if (_.isObject(resp.errors)) {
                        var listError = "<ul>";
                        $.each(resp.errors, function(field, item) {
                            listError += "<li>" + item[0] + "</li>";
                        }), listError += "</ul>", text = listError;
                    }
                    var conf = {
                        text: text,
                        type: type
                    };
                    _.extend(configAlert, conf), resp.success ? resp.isvalid && !resp.isjoin && (respReturn = !1) : respReturn = !1;
                }
                "function" == typeof callback && callback.call(null, respReturn, configAlert, resp);
            });
        }
    });
}(jQuery, this, this.document), app || (app = {}), function($, window, document, undefined) {
    app.SocialLoginView = Backbone.View.extend({
        el: ".social-login",
        events: {
            "click .login_facebook": "onLoginFacebook",
            "click .login_linkedin": "onLoginLinkedin",
            "click .login_twitter": "onLoginTwitter"
        },
        initialize: function() {
            this.configAlert = {
                wrapper: ".login-alert-display",
                closeTime: 6e3,
                speedOpen: 500,
                speedClose: 500
            }, this.listenTo(this.model, "request", this.loadSpinner), this.listenTo(this.model, "sync", this.responseServer), 
            this.listenTo(this.model, "invalid", this.validate);
        },
        render: function() {},
        validateTerms: function() {
            var $checkTerms = null;
            return $checkTerms = $(this.el).parents(".wrapper-signin").find("#aceptacion_terminos, #aceptacion_terminos_login"), 
            $checkTerms.is(":checkbox") && !$checkTerms.is(":checked") ? ($checkTerms.attr("data-invalid", "").parent().addClass("error"), 
            !1) : !0;
        },
        onLoginFacebook: function(e) {
            e.preventDefault();
            var _this = this;
            this.validateTerms() && FB.login(function(response) {
                "connected" === response.status ? FB.api("/me", {
                    fields: "id,email,first_name,last_name"
                }, function(response) {
                    !response || response.error ? (_.extend(_this.configAlert, {
                        text: response.error,
                        type: "alert"
                    }), window.Misc.showAlertBox(_this.configAlert)) : _this.buildDataFacebook(response, "facebook");
                }) : "not_authorized" === response.status && (_.extend(_this.configAlert, {
                    text: "not_authorized API",
                    type: "alert"
                }), window.Misc.showAlertBox(_this.configAlert));
            }, {
                scope: "email,public_profile"
            });
        },
        onLoginLinkedin: function(e) {
            e.preventDefault();
            var _this = this;
            this.validateTerms() && IN.User.authorize(function() {
                IN.API.Profile("me").fields("id", "firstName", "lastName", "industry", "picture-url", "headline", "summary", "num-connections", "public-profile-url", "distance", "positions", "email-address", "educations", "date-of-birth").result(function(me) {
                    member = me.values[0], _this.buildDataLinkedin(member, "linkedin");
                }).error(function(error) {
                    _.extend(_this.configAlert, {
                        text: error.message,
                        type: "alert"
                    }), window.Misc.showAlertBox(_this.configAlert);
                });
            });
        },
        onLoginTwitter: function(e) {
            e.preventDefault(), this.validateTerms() && (window.location = $(e.currentTarget).attr("href"));
        },
        buildDataFacebook: function(data, credencial) {
            var obj = {};
            obj.tipo_credencial = credencial, obj.credencial = data.id, obj.correo_electronico = data.email, 
            obj.nombre_usuario = data.first_name, obj.primer_apellido_persona = data.last_name || "", 
            obj.imagen_usuario = "http://graph.facebook.com/" + data.id + "/picture?type=large", 
            obj.biografia_usuario = "", obj.typeuser = $(this.el).parents(".wrapper-signin").find("#typeuser").val(), 
            this.sendUser(obj);
        },
        buildDataLinkedin: function(data, credencial) {
            var obj = {};
            obj.tipo_credencial = credencial, obj.credencial = data.id, obj.correo_electronico = data.emailAddress, 
            obj.nombre_usuario = data.firstName, obj.primer_apellido_persona = data.lastName || "", 
            obj.imagen_usuario = data.pictureUrl || "", obj.biografia_usuario = data.summary || "", 
            obj.typeuser = $(this.el).parents(".wrapper-signin").find("#typeuser").val(), this.sendUser(obj);
        },
        sendUser: function(data) {
            this.model.save(data);
        },
        loadSpinner: function() {
            window.Misc.setSpinner(this.$el);
        },
        validate: function(model, error, opts) {
            _.extend(this.configAlert, {
                text: error.message,
                type: "alert"
            }), window.Misc.showAlertBox(this.configAlert);
        },
        responseServer: function(model, resp, opts) {
            var text = resp.success ? "" : resp.errors, type = resp.success ? "success" : "alert";
            if (_.isObject(resp.errors)) {
                var listError = "<ul>";
                $.each(resp.errors, function(field, item) {
                    listError += "<li>" + item[0] + "</li>";
                }), listError += "</ul>", text = listError;
            }
            var config = {
                text: text,
                type: type
            };
            _.extend(this.configAlert, config), window.Misc.removeSpinner({
                wrap: this.$el,
                direct: !1,
                callback: function(conf, re) {
                    return function() {
                        re.success ? window.location.href = re.redirect : window.Misc.showAlertBox(conf);
                    };
                }(this.configAlert, resp)
            });
        }
    });
}(jQuery, this, this.document), app || (app = {}), function($, window, document, undefined) {
    app.ProjectCreateView = Backbone.View.extend({
        el: "#content-modal-create-entity",
        templateFormCompany: _.template($("#form-create-company-tpl").html() || ""),
        templateFormEntrepreneurship: _.template($("#form-create-entrepreneurship-tpl").html() || ""),
        templateFormGroup: _.template($("#form-create-group-tpl").html() || ""),
        events: {
            "change #codigo_clase_empre_insti": "onChangeClass",
            "submit #form-create-entity": "onStore"
        },
        initialize: function() {
            _.bindAll(this, "beforeRender", "render", "afterRender", "openModalCreate"), this.$modalLogin = $("#modal-login"), 
            this.$formCreate = this.$("#form-create-entity"), this.$modalCreateProject = $("#modal-base-create-entity"), 
            this.configAlert = {
                wrapper: this.$formCreate,
                closeTime: 8e3,
                speedOpen: 500,
                speedClose: 500
            };
            var _this = this;
            this.render = _.wrap(this.render, function(render) {
                return _this.trigger("beforeRender"), render(), _this.trigger("afterRender"), _this;
            }), this.listenTo(this.model, "change", this.render), this.listenTo(this.model, "request", this.loadSpinner), 
            this.listenTo(this.model, "sync", this.responseServer), this.on("beforeRender", this.beforeRender), 
            this.on("afterRender", this.afterRender), $(".create-entity").off(), $(".create-entity").on("click", this.openModalCreate);
        },
        render: function() {
            return this;
        },
        beforeRender: function() {},
        afterRender: function() {
            this.ready();
        },
        ready: function() {
            _.has($.fn, "foundation") && this.$formCreate.foundation("abide"), "function" == typeof window.initComponent.chosenTrigger && _.has($.fn, "chosen") && window.initComponent.chosenTrigger(), 
            "function" == typeof window.initComponent.select2Trigger && _.has($.fn, "select2") && window.initComponent.select2Trigger(), 
            "function" == typeof window.initComponent.configScrollbar && _.has($.fn, "perfectScrollbar") && window.initComponent.configScrollbar(), 
            "function" == typeof window.initComponent.initConfigForm && window.initComponent.initConfigForm();
        },
        onStore: function(e) {
            e.preventDefault();
            var data = window.Misc.formToJson(e.target);
            this.model.resetAttrs({
                silent: !0
            }), this.model.save(data, {
                patch: !0,
                wait: !0
            });
        },
        onChangeClass: function(e) {
            e.preventDefault();
            var _this = this, projectEmpty = new app.ProjectModel();
            this.validateClass($(e.currentTarget).val(), function(respState, respAlert, resp) {
                if (window.Misc.removeSpinner({
                    wrap: _this.$("#class-complementary-container"),
                    direct: !0
                }), respState) {
                    switch (parseInt(resp.codigo_clase_emprendimiento)) {
                      case window._tp.getClassEntrepreneurship.company:
                        _this.$("#class-complementary-container").html(_this.templateFormCompany(projectEmpty.toJSON()));
                        break;

                      case window._tp.getClassEntrepreneurship.entrepreneurship:
                        _this.$("#class-complementary-container").html(_this.templateFormEntrepreneurship(projectEmpty.toJSON()));
                        break;

                      case window._tp.getClassEntrepreneurship.group:
                        _this.$("#class-complementary-container").html(_this.templateFormGroup(projectEmpty.toJSON()));
                        break;

                      default:
                        _this.$("#class-complementary-container").html(""), $("#form-purchase-payment").find(":submit").removeClass("disabled");
                    }
                    _this.ready();
                }
            });
        },
        validateClass: function(classEntity, callback) {
            var _this = this, respReturn = !0, configAlert = this.configAlert;
            window.Misc.setSpinner(_this.$("#class-complementary-container")), $.get(window.Misc.urlFull(Route.route("proyecto.categoriaclase.show", {
                categoriaclase: classEntity
            })), function(resp) {
                if (resp.success !== undefined) {
                    var type = resp.success ? "success" : "alert", text = resp.success ? resp.message !== undefined ? resp.message : "" : resp.errors;
                    if (_.isObject(resp.errors)) {
                        var listError = "<ul>";
                        $.each(resp.errors, function(field, item) {
                            listError += "<li>" + item[0] + "</li>";
                        }), listError += "</ul>", text = listError;
                    }
                    var conf = {
                        text: text,
                        type: type
                    };
                    _.extend(configAlert, conf), resp.success || (respReturn = !1);
                }
                "function" == typeof callback && callback.call(null, respReturn, configAlert, resp);
            });
        },
        loadSpinner: function(model, xhr, opts) {
            window.Misc.setSpinner(this.$el);
        },
        responseServer: function(model, resp, opts) {
            var type = resp.success ? "success" : "alert", text = resp.success ? resp.message !== undefined ? resp.message : "El proyecto se creo." : resp.errors;
            if (_.isObject(resp.errors)) {
                var listError = "<ul>";
                $.each(resp.errors, function(field, item) {
                    listError += "<li>" + item[0] + "</li>";
                }), listError += "</ul>", text = listError;
            }
            var config = {
                text: text,
                type: type
            };
            _.extend(this.configAlert, config), window.Misc.removeSpinner({
                wrap: this.$el,
                direct: !1,
                callback: function(conf, re, _this, $formReset) {
                    return function() {
                        $formReset.find(":submit").removeClass("disabled"), re.success !== undefined && (re.success ? ($formReset[0].reset(), 
                        $formReset.find(".chosen-select").trigger("chosen:updated"), "program" == $formReset.data("type") ? $formReset.trigger("saved", _this.model) : window.location = window.Misc.urlFull(Route.route("proyecto.proyecto.tab", {
                            proyecto: _this.model.get("url_nickname"),
                            tab: "basico"
                        }))) : window.Misc.showAlertBox(conf));
                    };
                }(this.configAlert, resp, this, this.$formCreate)
            });
        },
        openModalCreate: function(e) {
            e.preventDefault(), window.Misc.checkSession(!1) ? this.$modalCreateProject.foundation("reveal", "open") : this.$modalLogin.foundation("reveal", "open");
        }
    });
}(jQuery, this, this.document), app || (app = {}), function($, window, document, undefined) {
    app.LandingRouter = new (Backbone.Router.extend({
        routes: {
            "": "index",
            ":institution": "getInstitution"
        },
        initialize: function(opts) {
            this.socialLoginView = new app.SocialLoginView({
                el: $("#login-section").find(".social-login"),
                model: new app.SocialLoginModel()
            }), this.userSingUpView = new app.UserSingUpView({}), this.projectCreateView = new app.ProjectCreateView({
                model: new app.ProjectModel()
            });
        },
        start: function() {
            var config = {
                pushState: !0,
                hashChange: !1
            };
            "-1" != document.domain.search("localhost") && (config.root = "/plataforma/public/"), 
            Backbone.history.start(config);
        },
        index: function(institution) {},
        getInstitution: function(institution) {}
    }))();
}(jQuery, this, this.document);

var app = app || {};

!function($, window, document, undefined) {
    var InitComponent = function() {
        window.Misc.getCsrf();
        $.ajaxSetup({
            cache: !1,
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content")
            }
        });
    };
    InitComponent.prototype = {
        initialize: function() {
            this.initLanding(), this.initConfigForm(), this.initAnchor(), this.configEllipsis(), 
            this.configSlick(), this.initModalForm(), this.autoOpenModal(), this.configScrollbar(), 
            this.configSticky(), this.initModalVideo(), this.initTabs(), this.validateFormWithEditor(), 
            this.chosenTrigger(), this.select2Trigger();
        },
        initLanding: function() {
            window.app.LandingRouter.start();
        },
        initAnchor: function() {
            var config = {
                "anchor-topage": {
                    parentDelegate: "body",
                    anchorLink: ".anchor-topage",
                    duration: 1e3,
                    gutter: -84
                },
                "anchor-tosection": {
                    parentDelegate: ".anchors-sub-nav",
                    anchorLink: ".anchor-tosection",
                    activation: !0,
                    duration: 1e3,
                    gutter: 0
                }
            };
            for (var selector in config) window.Misc.anchorJumpTo(config[selector]);
        },
        configEllipsis: function() {
            var config = {
                ".ellipsis": {}
            };
            for (var selector in config) $(selector).each(function(index, el) {
                var $el = $(el);
                $el.data("dotdotdot") == undefined ? $el.dotdotdot(config[selector]) : $el.trigger("update.dot");
            });
        },
        configSlick: function() {
            var _this = this, config = {
                ".slick-autoslide": {
                    dots: !1,
                    slidesToShow: 5,
                    slidesToScroll: 1,
                    centerMode: !1,
                    autoplay: !0,
                    autoplaySpeed: 1e3,
                    infinite: !0,
                    speed: 12e3,
                    cssEase: "linear",
                    arrows: !1,
                    pauseOnHover: !0,
                    responsive: [ {
                        breakpoint: 1441,
                        settings: {
                            slidesToShow: 4
                        }
                    }, {
                        breakpoint: 1025,
                        settings: {
                            slidesToShow: 3
                        }
                    }, {
                        breakpoint: 641,
                        settings: {
                            slidesToShow: 2,
                            speed: 1e4
                        }
                    }, {
                        breakpoint: 481,
                        settings: {
                            slidesToShow: 1,
                            speed: 8e3
                        }
                    } ]
                },
                ".slick-autoslide-md": {
                    dots: !0,
                    slidesToShow: 3,
                    slidesToScroll: 1,
                    centerMode: !1,
                    infinite: !0,
                    speed: 350,
                    cssEase: "ease",
                    arrows: !0,
                    centerPadding: "15px",
                    adaptiveHeight: !0,
                    responsive: [ {
                        breakpoint: 1025,
                        settings: {
                            slidesToShow: 3
                        }
                    }, {
                        breakpoint: 641,
                        settings: {
                            slidesToShow: 2,
                            centerPadding: "0px",
                            arrows: !1
                        }
                    }, {
                        breakpoint: 481,
                        settings: {
                            slidesToShow: 1,
                            centerPadding: "0px",
                            arrows: !1
                        }
                    } ]
                },
                ".slick-news": {
                    dots: !1,
                    slidesToShow: 4,
                    slidesToScroll: 1,
                    centerMode: !1,
                    infinite: !0,
                    speed: 350,
                    cssEase: "ease",
                    arrows: !0,
                    centerPadding: "0px",
                    adaptiveHeight: !0,
                    verticalSwiping: !1,
                    prevArrow: '<button type="button" class="slick-prev">Previous</button>',
                    nextArrow: '<button type="button" class="slick-next">Next</button>',
                    responsive: [ {
                        breakpoint: 1440,
                        settings: {
                            slidesToShow: 4
                        }
                    }, {
                        breakpoint: 1200,
                        settings: {
                            slidesToShow: 3
                        }
                    }, {
                        breakpoint: 980,
                        settings: {
                            slidesToShow: 2,
                            centerPadding: "0px"
                        }
                    }, {
                        breakpoint: 640,
                        settings: {
                            slidesToShow: 1,
                            centerPadding: "0px",
                            arrows: !1
                        }
                    } ]
                },
                ".slick-programs": {
                    dots: !1,
                    slidesToShow: 3,
                    slidesToScroll: 1,
                    centerMode: !1,
                    infinite: !0,
                    speed: 350,
                    cssEase: "ease",
                    arrows: !0,
                    centerPadding: "0px",
                    adaptiveHeight: !0,
                    verticalSwiping: !1,
                    prevArrow: '<button type="button" class="slick-prev">Previous</button>',
                    nextArrow: '<button type="button" class="slick-next">Next</button>',
                    responsive: [ {
                        breakpoint: 1440,
                        settings: {
                            slidesToShow: 3
                        }
                    }, {
                        breakpoint: 1200,
                        settings: {
                            slidesToShow: 2
                        }
                    }, {
                        breakpoint: 980,
                        settings: {
                            slidesToShow: 2,
                            centerPadding: "0px"
                        }
                    }, {
                        breakpoint: 640,
                        settings: {
                            slidesToShow: 1,
                            centerPadding: "0px",
                            arrows: !1
                        }
                    } ]
                },
                ".slick-events": {
                    dots: !1,
                    slidesToShow: 6,
                    slidesToScroll: 1,
                    centerMode: !1,
                    infinite: !0,
                    speed: 350,
                    cssEase: "ease",
                    arrows: !0,
                    centerPadding: "40px",
                    adaptiveHeight: !0,
                    verticalSwiping: !1,
                    prevArrow: '<button type="button" class="slick-prev">Previous</button>',
                    nextArrow: '<button type="button" class="slick-next">Next</button>',
                    responsive: [ {
                        breakpoint: 1025,
                        settings: {
                            slidesToShow: 3
                        }
                    }, {
                        breakpoint: 641,
                        settings: {
                            slidesToShow: 2,
                            centerPadding: "0px",
                            arrows: !1
                        }
                    }, {
                        breakpoint: 481,
                        settings: {
                            slidesToShow: 1,
                            centerPadding: "0px",
                            arrows: !1
                        }
                    } ]
                },
                ".slick-feature-projects": {
                    dots: !1,
                    slidesToShow: 3,
                    slidesToScroll: 1,
                    centerMode: !1,
                    infinite: !0,
                    speed: 350,
                    cssEase: "ease",
                    arrows: !0,
                    centerPadding: "40px",
                    adaptiveHeight: !0,
                    verticalSwiping: !1,
                    prevArrow: '<button type="button" class="slick-prev">Previous</button>',
                    nextArrow: '<button type="button" class="slick-next">Next</button>',
                    responsive: [ {
                        breakpoint: 1025,
                        settings: {
                            slidesToShow: 3
                        }
                    }, {
                        breakpoint: 641,
                        settings: {
                            slidesToShow: 2,
                            centerPadding: "0px",
                            arrows: !1
                        }
                    }, {
                        breakpoint: 481,
                        settings: {
                            slidesToShow: 1,
                            centerPadding: "0px",
                            arrows: !1
                        }
                    } ]
                },
                ".slick-content": {
                    slidesToShow: 1,
                    slidesToScroll: 1,
                    arrows: !1,
                    fade: !0,
                    adaptiveHeight: !1,
                    asNavFor: ".slick-tabs"
                },
                ".slick-tabs": {
                    dots: !1,
                    slidesToShow: 7,
                    slidesToScroll: 1,
                    centerMode: !0,
                    autoplay: !1,
                    autoplaySpeed: 6e3,
                    infinite: !0,
                    speed: 350,
                    cssEase: "ease",
                    arrows: !0,
                    centerPadding: "30px",
                    adaptiveHeight: !1,
                    variableWidth: !1,
                    verticalSwiping: !0,
                    asNavFor: ".slick-content",
                    focusOnSelect: !0,
                    responsive: [ {
                        breakpoint: 1200,
                        settings: {
                            slidesToShow: 6,
                            arrows: !1
                        }
                    }, {
                        breakpoint: 980,
                        settings: {
                            slidesToShow: 3,
                            centerPadding: "20px",
                            arrows: !1
                        }
                    }, {
                        breakpoint: 640,
                        settings: {
                            slidesToShow: 2,
                            centerPadding: "20px",
                            arrows: !1
                        }
                    }, {
                        breakpoint: 480,
                        settings: {
                            slidesToShow: 1,
                            centerPadding: "20px",
                            arrows: !1
                        }
                    } ]
                }
            };
            for (var selector in config) $(selector).each(function(index, el) {
                var $el = $(el);
                $el.hasClass("slick-initialized") || ($el.slick(config[selector]), $el.on("setPosition", function(event, slick) {
                    _this.configEllipsis();
                }), $el.data("tab") !== undefined && ($el.on(".focus.fndtn.tab click.fndtn.tab", ".tab-title > a", function(event) {
                    var settingsTab = Foundation.libs.tab.S(this).closest("[data-tab]").data("tab-init");
                    settingsTab.is_hover && !Modernizr.touch || (event.preventDefault(), event.stopPropagation(), 
                    $(document).foundation("tab", "toggle_active_tab", Foundation.libs.tab.S(this).parent()));
                }), $el.on("mouseenter.fndtn.tab", ".tab-title > a", function(event) {
                    var settingsTab = Foundation.libs.tab.S(this).closest("[data-tab]").data("tab-init");
                    settingsTab.is_hover && $(document).foundation("tab", "toggle_active_tab", Foundation.libs.tab.S(this).parent());
                })));
            });
        },
        autoOpenModal: function() {
            $(".modal-land[data-openauto]").each(function(index, el) {
                var $el = $(el);
                $el.foundation("reveal", "open");
            });
        },
        configScrollbar: function() {
            var config = {
                ".scroll-general-h": {
                    suppressScrollY: !0,
                    minScrollbarLength: 25
                },
                ".scroll-general-v": {
                    suppressScrollX: !0,
                    minScrollbarLength: 25
                },
                ".scroll-chosen": {
                    suppressScrollX: !1,
                    minScrollbarLength: 25
                },
                ".scroll-aside": {
                    suppressScrollX: !1
                },
                ".scroll-user-likes": {
                    suppressScrollX: !0
                }
            };
            for (var selector in config) $(selector).each(function(index, el) {
                var $el = $(el);
                $el.hasClass("ps-container") || $el.perfectScrollbar(config[selector]);
            });
        },
        configSticky: function() {
            var config = {
                ".sticky-top-menu": {
                    wrapperClassName: "sticky-wrapper-topmenu",
                    getWidthFrom: $("#header-land"),
                    topSpacing: 0
                },
                ".sticky-sub-nav": {
                    wrapperClassName: "sticky-wrapper-subnav",
                    getWidthFrom: $("#destapafuturo-navmenu"),
                    responsiveWidth: !0,
                    topSpacing: 0
                }
            };
            for (var selector in config) $(selector).each(function(index, el) {
                var $el = $(el), defaults = {}, settings = {};
                $el.is("[data-limitscroll]") && (defaults.bottomSpacing = $el.data("limitscroll")), 
                (!config[selector].getWidthFrom || config[selector].getWidthFrom.length <= 0) && (defaults.getWidthFrom = $el.parent()), 
                settings = $.extend({}, config[selector], defaults), $el.parent().hasClass("is-sticky") || ($el.sticky(settings), 
                ".sticky-top-menu" == selector && $(window).scroll(function() {
                    $el.offset().top > 100 ? $el.addClass("sticky-menu-limit") : $el.removeClass("sticky-menu-limit");
                }), $el.hasClass("sticky-sub-nav") && ($el.off("sticky-start"), $el.off("sticky-end"), 
                $el.on("sticky-start", function() {
                    $el.find(".opts-action-subnav").removeClass("hidedark");
                }), $el.on("sticky-end", function() {
                    $el.find(".opts-action-subnav").addClass("hidedark");
                })));
            });
        },
        initModalVideo: function() {
            var _this = this;
            $(document).on("opened.fndtn.reveal", "[data-reveal]#modal-video-landing", function(event) {
                if ("fndtn.reveal" == event.namespace) {
                    var $modal = $(this);
                    _this.initVideoPlayer(), $modal.hasClass("full") && $("body").css("overflow", "hidden");
                }
            }), $(document).on("close.fndtn.reveal", "[data-reveal]#modal-video-landing", function(event) {
                if ("fndtn.reveal" == event.namespace) {
                    $(this);
                    _this.playerVideoLand.pause(), _this.playerVideoLand.remove(), $("body").css("overflow", "auto");
                }
            });
        },
        initTabs: function() {
            $("[data-tab].tabs-route, [data-tab].tabs-progress-bar").off("toggled"), $("[data-tab].tabs-route").on("toggled", function(event, tab) {
                var $elTab = $(event.currentTarget), $linkActive = $elTab.find("dd.active a, .tab-title.active a"), refTab = $linkActive.attr("aria-controls");
                window.Misc.isUrl($linkActive.attr("href")) && $elTab.hasClass("tabs-redirect") ? window.Misc.redirect($linkActive.attr("href")) : "" != refTab && $("#" + refTab).addClass("active").siblings(".content").removeClass("active");
            }), $(document).on("click", ".tabs-content .content > .close", function(event) {
                event.preventDefault();
                var idContent = $(event.currentTarget).parents(".content").removeClass("active").attr("id");
                $('[aria-controls="' + idContent + '"]').attr("aria-selected", !1).parent().removeClass("active");
            }), $("[data-tab].tabs-progress-bar").on("toggled", function(event, tab) {
                var $elTab = $(event.currentTarget), $tabChildren = $elTab.find("dd, .tab-title"), $barProgress = $elTab.find(".bar__fill"), percentageBar = $tabChildren.index($tabChildren.filter(".active")) / ($tabChildren.length - 1) * 100;
                $barProgress.css({
                    width: percentageBar + "%"
                });
            }), window.setTimeout(function() {
                $("[data-tab].tabs-progress-bar").trigger("toggled");
            }, 1500);
        },
        initVideoPlayer: function() {
            this.playerVideoLand = new MediaElementPlayer("#player-video-landing", {
                pluginPath: window.Misc.urlFull("js/vendor/"),
                plugins: [ "flash", "silverlight", "youtube", "vimeo" ],
                enablePluginDebug: !0,
                alwaysShowControls: !0,
                videoVolume: "horizontal",
                features: [ "playpause", "volume", "current", "duration", "progress", "fullscreen" ],
                success: function(media, element) {
                    media.play();
                }
            });
        },
        initConfigForm: function() {
            $("[data-maxlen]").each(function(index, el) {
                var $el = $(el), textFld = $el.val(), maxLength = parseInt($el.data("maxlen")), typeLength = $el.data("abide-validator"), hasLength = 0, textLen = "", $elCounter = $el.next("span.count-field-char").length ? $el.next("span.count-field-char") : $("<span>").addClass("count-field-char");
                switch (typeLength) {
                  case "maxLength":
                    hasLength = textFld.length, textLen = " Caracteres";
                    break;

                  case "maxWords":
                    hasLength = textFld.length ? window.Misc.trim(textFld.replace(/\s{2,}|\t/g, " ")).split(" ").length : 0, 
                    textLen = " Palabras";
                    break;

                  default:
                    hasLength = textFld.length, textLen = " Caracteres";
                }
                $elCounter.text(maxLength - hasLength + textLen), $elCounter.insertAfter($el);
            }), Materialize.updateTextFields(), $("select").material_select(), $("input[data-abide-validator*=maxLength], textarea[data-abide-validator*=maxLength], input[length], textarea[length]").characterCounter();
        },
        validateFieldOne: function(form, originalSelf, e) {
            var settings = form.data(Foundation.libs.abide.attr_name(!0) + "-init") || {};
            clearTimeout(Foundation.libs.abide.timer), Foundation.libs.abide.timer = setTimeout(function() {
                Foundation.libs.abide.validate([ originalSelf ], e);
            }.bind(originalSelf), settings.timeout);
        },
        validateFormWithEditor: function() {
            var _this = this;
            $("form[data-abide]").on("submit.fndtn.abide", function(e) {
                var is_ajax = /ajax/i.test(Foundation.libs.abide.S(e.target).attr(Foundation.libs.abide.attr_name()));
                return Foundation.libs.abide.validate(Foundation.libs.abide.S(e.target).find("input, textarea, select").not("[data-abide-ignore]").get(), e, is_ajax);
            }), $(document).on("invalid.fndtn.abide valid.fndtn.abide", "form[data-abide]", function(e) {
                var $invalid_fields = $(this).find('[data-invalid]:not([type="submit"])');
                _this.validateFields($invalid_fields);
            }).on("blur.fndtn.abide change.fndtn.abide", 'input:not([data-abide-ignore],[type="submit"]), textarea:not([data-abide-ignore]), select:not([data-abide-ignore])', function(e) {
                var form = Foundation.libs.abide.S($(e.target).closest("form[data-abide]")[0]).attr("novalidate", "novalidate"), settings = form.data(Foundation.libs.abide.attr_name(!0) + "-init") || {}, id = this.getAttribute("id"), eqTo = form.find('[data-equalto="' + id + '"]');
                settings.validate_on_blur && settings.validate_on_blur === !0 && _this.validateFieldOne(form, this, e), 
                "undefined" != typeof eqTo.get(0) && eqTo.val().length && _this.validateFieldOne(form, eqTo.get(0), e), 
                "change" === settings.validate_on && _this.validateFieldOne(form, this, e), _this.validateFields(this);
            }).on("keydown.fndtn.abide", 'input:not(:radio,:checkbox,[data-abide-ignore],[type="submit"]), textarea:not([data-abide-ignore]), select:not([data-abide-ignore])', function(e) {
                var form = Foundation.libs.abide.S($(e.target).closest("form[data-abide]")[0]).attr("novalidate", "novalidate"), settings = form.data(Foundation.libs.abide.attr_name(!0) + "-init") || {}, id = this.getAttribute("id"), eqTo = form.find('[data-equalto="' + id + '"]');
                settings.live_validate && settings.live_validate === !0 && 9 != e.which && _this.validateFieldOne(form, this, e), 
                "undefined" != typeof eqTo.get(0) && eqTo.val().length && _this.validateFieldOne(form, eqTo.get(0), e), 
                "tab" === settings.validate_on && 9 === e.which ? _this.validateFieldOne(form, this, e) : "change" === settings.validate_on && _this.validateFieldOne(form, this, e), 
                _this.validateFields(this);
            });
        },
        validateFields: function($invalid_fields) {
            if ($invalid_fields = $($invalid_fields), $invalid_fields && $invalid_fields.length) {
                var _return = !0;
                return $invalid_fields.each(function(index, el) {
                    var $fieldValid = $(el), invalidClass = $fieldValid.attr("data-invalid") !== undefined;
                    $fieldValid.parents(".textarea-post").toggleClass("error", invalidClass), $fieldValid.is(":checkbox,:radio") || ($fieldValid.toggleClass("valid", !invalidClass), 
                    $fieldValid.toggleClass("invalid", invalidClass)), invalidClass || (_return = invalidClass);
                }), _return;
            }
        },
        initModalForm: function() {
            $(document).on("open.fndtn.reveal", "[data-reveal].reveal-modal-form", function(event) {
                if ("fndtn.reveal" == event.namespace) {
                    var $modal = $(this);
                    $modal.foundation("reveal", {
                        bg_class: "reveal-modal-bgform",
                        bg: $(".reveal-modal-bgform")
                    }), $modal.hasClass("full") && $("body").css("overflow", "hidden");
                }
            }), $(document).on("closed.fndtn.reveal", "[data-reveal].reveal-modal-form", function(event) {
                if ("fndtn.reveal" == event.namespace) {
                    var $modal = $(this);
                    $(".reveal-modal-bgform").css("display", "none"), $modal.foundation("reveal", {
                        bg_class: "reveal-modal-bg",
                        bg: $(".reveal-modal-bg")
                    }), $modal.hasClass("full") && $("body").css("overflow", "auto");
                }
            });
        },
        chosenTrigger: function() {
            var _this = this, config = {
                "select.chosen-select": {
                    width: "100%",
                    no_results_text: "No se encontrarón resultados",
                    placeholder_text_single: " "
                },
                "select.chosen-select-nosearch": {
                    width: "100%",
                    no_results_text: "No se encontrarón resultados",
                    placeholder_text_single: " ",
                    disable_search: !0
                },
                "select.chosen-select-deselect": {
                    width: "100%",
                    no_results_text: "No se encontrarón resultados",
                    placeholder_text_single: " ",
                    allow_single_deselect: !0
                },
                "select.chosen-select-deselect-nosearch": {
                    width: "100%",
                    no_results_text: "No se encontrarón resultados",
                    placeholder_text_single: " ",
                    allow_single_deselect: !0,
                    disable_search: !0
                },
                "select.chosen-select-no-single": {
                    disable_search_threshold: 10
                },
                "select.chosen-select-multiple": {
                    max_selected_options: 6,
                    display_selected_options: !1,
                    no_results_text: "¡No se encontrarón resultados! de:"
                }
            };
            $(document).off("chosen:ready", "select[data-chosenopts]", this.getItemsChosen), 
            $(document).on("chosen:ready", "select[data-chosenopts]", this.getItemsChosen), 
            $(document).on("chosen:ready", "select[class*=chosen-select]", function(event, params) {
                var chosen = params.chosen, $chosenResults = chosen.search_results;
                $chosenResults.addClass("scroll-chosen"), _this.configScrollbar();
            });
            for (var selector in config) $(selector).each(function(index, el) {
                var $el = $(el);
                $el.data("chosen") == undefined && $el.chosen(config[selector]);
            });
        },
        select2Trigger: function() {
            var config = {
                ".choice-select": {
                    language: "es",
                    placeholder: "Seleccione una opción"
                },
                ".choice-select-deselect": {
                    language: "es",
                    placeholder: "Seleccione una opción",
                    allowClear: !0
                },
                ".choice-select-no-single": {},
                ".choice-select-multiple": {},
                ".choice-select-autocomplete": {
                    language: "es",
                    placeholder: "Seleccione una opción",
                    ajax: {
                        delay: 250,
                        data: function(params) {
                            return {
                                q: params.term,
                                page: params.page
                            };
                        },
                        processResults: function(data, params) {
                            return params.page = params.page || 1, {
                                results: data.items,
                                pagination: {
                                    more: 30 * params.page < data.total_count
                                }
                            };
                        },
                        escapeMarkup: function(markup) {
                            return markup;
                        },
                        cache: !0,
                        minimumInputLength: 1
                    }
                }
            };
            for (var selector in config) $(selector).each(function(index, el) {
                var $el = $(el);
                $el.data("select2") == undefined && $el.select2(config[selector]);
            });
        },
        startParallaxScroll: function() {}
    }, $(document).foundation({
        abide: {
            timeout: 100,
            error_labels: !1,
            patterns: {
                max_char_textarea: /[^\s](.[\n\r]*?){10,}/,
                min_char_textarea: /[^\s](.[\n\r]*?){10,}/,
                alpha_numeric_esp: /^[\s\wá-źÁ-Ź]+$/,
                alpha_dash: /^[a-zA-Z_-]+$/,
                alpha_num_dash: /^[a-zA-Z0-9_-]+$/,
                greater_than_zero: /^[1-9]\d*(\.?\d+)?$/,
                number_positive: /^[0-9]\d*(\.?\d+)?$/,
                full_year: /[1-9][0-9]{3}/,
                url_simple: /^(http[s]?:\/\/(www\.)?|ftp:\/\/(www\.)?|www\.){1}([0-9A-Za-z-\.@:%_\+~#=]+)+(\/(.)*)?(\?(.)*)?/i,
                nickname: /^[a-zA-Z0-9\._-]{0,15}$/,
                singleText: /[^\s](.|[\n\r])*/i,
                longText: /[^\s](.[\n\r]*?)*/i
            },
            validators: {
                maxLength: function(el, required, parent) {
                    var el_patterns = this.pattern(el), value = el.value.trim(), valid_length = required ? el.value.length > 0 : !0, el_validation = !0;
                    el_validation = !!(el_patterns[1].test(value) && valid_length || !required && el.value.length < 1 || $(el).attr("disabled"));
                    var $el = $(el), textFld = $el.val(), maxLength = parseInt($el.data("maxlen")) || parseInt($el.attr("length")), $counter = $el.next("span.count-field-char").length ? $el.next("span.count-field-char") : $("<span>").addClass("count-field-char");
                    return $el.data("maxlen") != undefined && ($counter.text(maxLength - textFld.length + " Caracteres"), 
                    $counter.insertAfter($el)), !(textFld.length > maxLength) && el_validation;
                },
                maxWords: function(el, required, parent) {
                    var el_patterns = this.pattern(el), value = el.value.trim(), valid_length = required ? el.value.length > 0 : !0, el_validation = !0;
                    el_validation = !!(el_patterns[1].test(value) && valid_length || !required && el.value.length < 1 || $(el).attr("disabled"));
                    var $el = $(el), textFld = $el.val(), maxLength = parseInt($el.data("maxlen")), hasLength = 0, $counter = $el.next("span.count-field-char").length ? $el.next("span.count-field-char") : $("<span>").addClass("count-field-char");
                    return hasLength = textFld.length ? window.Misc.trim(textFld.replace(/\s{2,}|\t/g, " ")).split(" ").length : 0, 
                    $counter.text(maxLength - hasLength + " Palabras"), $counter.insertAfter($el), !(hasLength > maxLength) && el_validation;
                },
                onChecked: function(el, required, parent) {
                    var $el = $(el), checked = 0;
                    return $el.is(":checkbox") && ($('input[type="checkbox"].' + $el.attr("class") + ':checked, input[type="checkbox"][data-relchecks="' + $el.data("relchecks") + '"]:checked').each(function(index, el) {
                        checked++;
                    }), checked ? $('input[type="checkbox"].' + $el.attr("class") + ', input[type="checkbox"][data-relchecks="' + $el.data("relchecks") + '"]').parent().removeClass("error") : $('input[type="checkbox"].' + $el.attr("class") + ', input[type="checkbox"][data-relchecks="' + $el.data("relchecks") + '"]').parent().addClass("error")), 
                    checked;
                },
                oneDataMinimun: function(el, required, parent) {
                    var $el = $(el), quantity = 0;
                    return $('input[data-reldata="' + $el.data("reldata") + '"]').each(function(index, el) {
                        $(el).val().length && $(el).data("invalid") == undefined && quantity++;
                    }), quantity ? $('input[data-reldata="' + $el.data("reldata") + '"]').parent().removeClass("error") : $('input[data-reldata="' + $el.data("reldata") + '"]').parent().addClass("error"), 
                    quantity;
                },
                requiredOf: function(el, required, parent) {
                    var $el = $(el), from = $("#" + $el.data("requiredof")).val(), to = $el.val(), valid = from.length ? !!to.length : !0;
                    return valid;
                }
            }
        },
        accordion: {
            multi_expand: !1,
            toggleable: !0
        },
        dropdown: {
            opened: function() {
                var $dropdown = $(this), targetEl = Foundation.libs.dropdown.S(this).data("target"), gutterTop = $dropdown.hasClass("drop-top") ? parseFloat($dropdown.css("margin-top")) - $dropdown.outerHeight() : parseFloat($dropdown.css("margin-top")), gutterLeft = $dropdown.hasClass("drop-left") ? parseFloat($dropdown.css("margin-left")) - $dropdown.outerWidth() : parseFloat($dropdown.css("margin-left")), offsetTop = $dropdown.offset().top, offsetLeft = $dropdown.offset().left, posAtHorizontal = $dropdown.hasClass("drop-right") ? "right" : "left", posAtVertical = $dropdown.hasClass("drop-right") || $dropdown.hasClass("drop-top") ? "top" : "bottom";
                $dropdown.hasClass("drop-right") || $dropdown.hasClass("drop-left") ? offsetLeft < $(targetEl).offset().left ? $dropdown.removeClass("drop-top drop-right drop-bottom").addClass("drop-left") : $dropdown.removeClass("drop-left drop-right drop-top").addClass("drop-right") : offsetTop < $(targetEl).offset().top ? $dropdown.removeClass("drop-left drop-right drop-bottom").addClass("drop-top") : $dropdown.removeClass("drop-left drop-right drop-top").addClass("drop-bottom"), 
                $dropdown.position({
                    of: targetEl || $dropdown.offsetParent(),
                    my: "left+" + gutterLeft + " top+" + gutterTop,
                    at: posAtHorizontal + " " + posAtVertical,
                    collision: "flip"
                });
            },
            closed: function() {
                var $dropdown = $(this);
                $dropdown.css("top", "0px");
            }
        },
        "magellan-expedition": {
            destination_threshold: 0
        }
    }), $(function() {
        window.initComponent = new InitComponent(), window.initComponent.initialize();
    });
}(jQuery, this, this.document), function($, window, document, undefined) {
    var InitAnimated = function() {};
    InitAnimated.prototype = {
        defaults: {},
        initialize: function(opts) {
            this.settings = $.extend({}, this.defaults, opts), this.slidingMenuSide(), this.configOffCanvas(), 
            this.focusTo(), this.toggleMainMenu(), this.slidingDropdown(), this.toggleSignUp();
        },
        slidingMenuSide: function() {
            $(document).on("click", ".hide-fx-left-btn, .hide-fx-right-btn", function(event) {
                event.preventDefault();
                var $btnShow = $(event.currentTarget), $colLeft = $(".fx-main-content .fx-col-left"), $colRight = $(".fx-main-content .fx-col-right");
                $btnShow.hasClass("hide-fx-left-btn") ? ($colLeft.hasClass("is-hide") ? ($colLeft.css({
                    "margin-left": "0px"
                }).removeClass("is-hide"), $(".hide-fx-left-btn").removeClass("on")) : ($colLeft.css({
                    "margin-left": function(dim) {
                        return "-" + ($(this).outerWidth(!0) + 5) + "px";
                    }
                }).addClass("is-hide"), $(".hide-fx-left-btn").addClass("on")), $('.is-sticky > [class*="sticky-"]').sticky("update")) : $btnShow.hasClass("hide-fx-right-btn") && ($colRight.hasClass("is-hide") ? ($colRight.css({
                    "margin-right": "0px"
                }).removeClass("is-hide"), $(".hide-fx-right-btn").removeClass("on")) : ($colRight.css({
                    "margin-right": function(dim) {
                        return "-" + ($(this).outerWidth(!0) + 5) + "px";
                    }
                }).addClass("is-hide"), $(".hide-fx-right-btn").addClass("on")), $('.is-sticky > [class*="sticky-"]').sticky("update"));
            });
        },
        slidingDropdown: function() {
            var _this = this;
            $(document).on("click", ".toggle-slide-drop", function(event) {
                event.preventDefault(), $(window).width() <= 1024 && ($(".content-filters-sidemenu").hasClass("dd") ? ($(".content-filters-sidemenu").removeClass("dd").addClass("dropdown-transition-md"), 
                $(event.currentTarget).addClass("on")) : ($(".content-filters-sidemenu").removeClass("dropdown-transition-md").addClass("dd"), 
                $(event.currentTarget).removeClass("on")));
            }), this.breakpointsDropdown(), $(window).on("resize load", function(event) {
                _this.breakpointsDropdown();
            });
        },
        breakpointsDropdown: function() {
            $(window).width() <= 1024 ? ($(".content-filters-sidemenu").removeClass("dropdown-transition-md").addClass("dd"), 
            $(".toggle-slide-drop").removeClass("on")) : $(".content-filters-sidemenu").addClass("dropdown-transition-md").removeClass("dd");
        },
        dropdownsMotion: function() {
            $(document).on("click.fndtn.dropdown", ".btn-plus-create", function(event) {
                event.preventDefault(), event.stopPropagation();
                var $linkDrop = $(event.currentTarget);
                if ($linkDrop.data("dropdown")) {
                    var $dropdown = $("#" + $linkDrop.data("dropdown"));
                    $dropdown.foundation("dropdown", "toggle", $linkDrop);
                }
            });
        },
        configOffCanvas: function() {
            $(document).on("open.fndtn.offcanvas", "[data-offcanvas]", function(event) {
                var $btnToggle = $(".left-off-canvas-toggle.md-animated-icon.md-hamburger__icon");
                $(event.target).data("offcanvas") !== undefined && ($(".left-off-canvas-menu").addClass("show-right-off-canvas"), 
                $(".bottom-off-canvas-menu").addClass("show-top-off-canvas"), $btnToggle.addClass("active"), 
                $btnToggle.removeClass("no-active"));
            }), $(document).on("close.fndtn.offcanvas", "[data-offcanvas]", function(event) {
                var $btnToggle = $(".left-off-canvas-toggle.md-animated-icon.md-hamburger__icon");
                $(".left-off-canvas-menu").removeClass("show-right-off-canvas"), $(".bottom-off-canvas-menu").removeClass("show-top-off-canvas"), 
                $btnToggle.removeClass("active"), $btnToggle.addClass("no-active");
            });
        },
        focusTo: function() {
            $(document).on("click", "[data-focuses]", function(event) {
                event.preventDefault();
                var $el = $(this);
                $el.data("focuses") && $("#" + $el.data("focuses")).focus();
            });
        },
        toggleMainMenu: function() {
            $(document).off("click", ".md-hamburger-close__icon"), $(document).on("click", ".md-hamburger-close__icon", function(event) {
                event.preventDefault();
                var $toggleMenu = $(this), $topMenuOpts = $("#topmenu-main-options");
                isActive = $toggleMenu.hasClass("active"), $toggleMenu.toggleClass("active", !isActive), 
                $toggleMenu.toggleClass("no-active", isActive), $toggleMenu.hasClass("main-menu-toggle") && ($topMenuOpts.toggleClass("show-topmenu-options", !isActive), 
                $("body").css("overflow", isActive ? "auto" : "hidden"));
            });
        },
        toggleSignUp: function() {
            $(document).on("click", ".show-strip-signup", function(event) {
                event.preventDefault(), $(".strip-sign-up-mobile").slideToggle("fast");
            });
        }
    }, $(function() {
        window.initAnimated = new InitAnimated(), window.initAnimated.initialize();
    });
}(jQuery, this, this.document);