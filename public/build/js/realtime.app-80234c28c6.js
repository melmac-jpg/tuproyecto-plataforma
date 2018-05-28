<<<<<<< HEAD
(function e(t,n,r){function s(o,u){if(!n[o]){if(!t[o]){var a=typeof require=="function"&&require;if(!u&&a)return a(o,!0);if(i)return i(o,!0);var f=new Error("Cannot find module '"+o+"'");throw f.code="MODULE_NOT_FOUND",f}var l=n[o]={exports:{}};t[o][0].call(l.exports,function(e){var n=t[o][1][e];return s(n?n:e)},l,l.exports,e,t,n,r)}return n[o].exports}var i=typeof require=="function"&&require;for(var o=0;o<r.length;o++)s(r[o]);return s})({1:[function(require,module,exports){
module.exports = after

function after(count, callback, err_cb) {
    var bail = false
    err_cb = err_cb || noop
    proxy.count = count

    return (count === 0) ? callback() : proxy

    function proxy(err, result) {
        if (proxy.count <= 0) {
            throw new Error('after called too many times')
        }
        --proxy.count

        // after first error, rest are passed to err_cb
        if (err) {
            bail = true
            callback(err)
            // future error callbacks will go to error handler
            callback = err_cb
        } else if (proxy.count === 0 && !bail) {
            callback(null, result)
        }
    }
}

function noop() {}

},{}],2:[function(require,module,exports){
/**
 * An abstraction for slicing an arraybuffer even when
 * ArrayBuffer.prototype.slice is not supported
 *
 * @api public
 */

module.exports = function(arraybuffer, start, end) {
  var bytes = arraybuffer.byteLength;
  start = start || 0;
  end = end || bytes;

  if (arraybuffer.slice) { return arraybuffer.slice(start, end); }

  if (start < 0) { start += bytes; }
  if (end < 0) { end += bytes; }
  if (end > bytes) { end = bytes; }

  if (start >= bytes || start >= end || bytes === 0) {
    return new ArrayBuffer(0);
  }

  var abv = new Uint8Array(arraybuffer);
  var result = new Uint8Array(end - start);
  for (var i = start, ii = 0; i < end; i++, ii++) {
    result[ii] = abv[i];
  }
  return result.buffer;
};

},{}],3:[function(require,module,exports){
/*
  backbone.paginator
  http://github.com/backbone-paginator/backbone.paginator

  Copyright (c) 2016 Jimmy Yuen Ho Wong and contributors

  @module
  @license MIT
*/

(function (factory) {

  // CommonJS
  if (typeof exports == "object" && typeof require == "function") {
    module.exports = factory(require("underscore"), require("backbone"));
  }
  // AMD
  else if (typeof define == "function" && define.amd) {
    define(["underscore", "backbone"], factory);
  }
  // Browser
  else if (typeof _ !== "undefined" && typeof Backbone !== "undefined") {
    var oldPageableCollection = Backbone.PageableCollection;
    var PageableCollection = factory(_, Backbone);

    /**
       __BROWSER ONLY__

       If you already have an object named `PageableCollection` attached to the
       `Backbone` module, you can use this to return a local reference to this
       PageableCollection class and reset the name PageableCollection to its
       previous definition.

           // The left hand side gives you a reference to this
           // PageableCollection implementation, the right hand side
           // resets PageableCollection to your other PageableCollection.
           var PageableCollection = PageableCollection.noConflict();

       @static
       @return {PageableCollection}
    */
    Backbone.PageableCollection.noConflict = function () {
      Backbone.PageableCollection = oldPageableCollection;
      return PageableCollection;
    };
  }

}(function (_, Backbone) {

  "use strict";

  var _extend = _.extend;
  var _omit = _.omit;
  var _clone = _.clone;
  var _each = _.each;
  var _pick = _.pick;
  var _contains = _.includes;
  var _isEmpty = _.isEmpty;
  var _pairs = _.pairs || _.toPairs;
  var _invert = _.invert;
  var _isArray = _.isArray;
  var _isFunction = _.isFunction;
  var _isObject = _.isObject;
  var _keys = _.keys;
  var _isUndefined = _.isUndefined;
  var ceil = Math.ceil;
  var floor = Math.floor;
  var max = Math.max;

  var BBColProto = Backbone.Collection.prototype;

  function finiteInt (val, name) {
    if (!_.isNumber(val) || _.isNaN(val) || !_.isFinite(val) || ~~val !== val) {
      throw new TypeError("`" + name + "` must be a finite integer");
    }
    return val;
  }

  function queryStringToParams (qs) {
    var kvp, k, v, ls, params = {}, decode = decodeURIComponent;
    var kvps = qs.split('&');
    for (var i = 0, l = kvps.length; i < l; i++) {
      var param = kvps[i];
      kvp = param.split('='), k = kvp[0], v = kvp[1];
      if (v == null) v = true;
      k = decode(k), v = decode(v), ls = params[k];
      if (_isArray(ls)) ls.push(v);
      else if (ls) params[k] = [ls, v];
      else params[k] = v;
    }
    return params;
  }

  // hack to make sure the whatever event handlers for this event is run
  // before func is, and the event handlers that func will trigger.
  function runOnceAtLastHandler (col, event, func) {
    var eventHandlers = col._events[event];
    if (eventHandlers && eventHandlers.length) {
      var lastHandler = eventHandlers[eventHandlers.length - 1];
      var oldCallback = lastHandler.callback;
      lastHandler.callback = function () {
        try {
          oldCallback.apply(this, arguments);
          func();
        }
        catch (e) {
          throw e;
        }
        finally {
          lastHandler.callback = oldCallback;
        }
      };
    }
    else func();
  }

  var PARAM_TRIM_RE = /[\s'"]/g;
  var URL_TRIM_RE = /[<>\s'"]/g;


  /**
   * State change event. Fired when PageableCollection#state gets updated
   *
   * @event pageable:state:change
   * @type {object} The PageableCollection#state object of this
   * PageableCollection instance
   */


  /**
     Drop-in replacement for Backbone.Collection. Supports server-side and
     client-side pagination and sorting. Client-side mode also support fully
     multi-directional synchronization of changes between pages.

     @class PageableCollection
     @extends Backbone.Collection
  */
  var PageableCollection = Backbone.PageableCollection = Backbone.Collection.extend({

    /**
       The container object to store all pagination states.

       You can override the default state by extending this class or specifying
       them in an `options` hash to the constructor.

       @property {number} firstPage = 1 - The first page index. Set to 0 if
       your server API uses 0-based indices. You should only override this value
       during extension, initialization or reset by the server after
       fetching. This value should be read only at other times.

       @property {number} lastPage = null - The last page index. This value
       is __read only__ and it's calculated based on whether `firstPage` is 0 or
       1, during bootstrapping, fetching and resetting. Please don't change this
       value under any circumstances.

       @property {number} currentPage = null - The current page index. You
       should only override this value during extension, initialization or reset
       by the server after fetching. This value should be read only at other
       times. Can be a 0-based or 1-based index, depending on whether
       `firstPage` is 0 or 1. If left as default, it will be set to `firstPage`
       on initialization.

       @property {number} pageSize = 25 - How many records to show per
       page. This value is __read only__ after initialization, if you want to
       change the page size after initialization, you must call
       PageableCollection#setPageSize.

       @property {number} totalPages = null - How many pages there are. This
       value is __read only__ and it is calculated from `totalRecords`.

       @property {number} totalRecords = null - How many records there
       are. This value is __required__ under server mode. This value is optional
       for client mode as the number will be the same as the number of models
       during bootstrapping and during fetching, either supplied by the server
       in the metadata, or calculated from the size of the response.

       @property {string} sortKey = null - The model attribute to use for
       sorting.

       @property {number} order = -1 - The order to use for sorting. Specify
       -1 for ascending order or 1 for descending order. If 0, no client side
       sorting will be done and the order query parameter will not be sent to
       the server during a fetch.
    */
    state: {
      firstPage: 1,
      lastPage: null,
      currentPage: null,
      pageSize: 25,
      totalPages: null,
      totalRecords: null,
      sortKey: null,
      order: -1
    },

    /**
       @property {string} mode = "server" The mode of operations for this
       collection. `"server"` paginates on the server-side, `"client"` paginates
       on the client-side and `"infinite"` paginates on the server-side for APIs
       that do not support `totalRecords`.
    */
    mode: "server",

    /**
       A translation map to convert PageableCollection state attributes
       to the query parameters accepted by your server API.

       You can override the default state by extending this class or specifying
       them in `options.queryParams` object hash to the constructor.

       @property {string|function():string} currentPage = "page"
       @property {string|function():string} pageSize = "per_page"
       @property {string|function():string} totalPages = "total_pages"
       @property {string|function():string} totalRecords = "total_entries"
       @property {string|function():string} sortKey = "sort_by"
       @property {string|function():string} order = "order"
       @property {Object} directions = {"-1": "asc", "1": "desc"} - A map for
       translating a PageableCollection#state.order constant to the ones your
       server API accepts.
    */
    queryParams: {
      currentPage: "page",
      pageSize: "per_page",
      totalPages: "total_pages",
      totalRecords: "total_entries",
      sortKey: "sort_by",
      order: "order",
      directions: {
        "-1": "asc",
        "1": "desc"
      }
    },

    /**
       Given a list of models or model attributues, bootstraps the full
       collection in client mode or infinite mode, or just the page you want in
       server mode.

       If you want to initialize a collection to a different state than the
       default, you can specify them in `options.state`. Any state parameters
       supplied will be merged with the default. If you want to change the
       default mapping from PageableCollection#state keys to your server API's
       query parameter names, you can specifiy an object hash in
       `option.queryParams`. Likewise, any mapping provided will be merged with
       the default. Lastly, all Backbone.Collection constructor options are also
       accepted.

       See:

       - PageableCollection#state
       - PageableCollection#queryParams
       - [Backbone.Collection#initialize](http://backbonejs.org/#Collection-constructor)

       @constructor

       @property {Backbone.Collection} fullCollection - __CLIENT MODE ONLY__
       This collection is the internal storage for the bootstrapped or fetched
       models. You can use this if you want to operate on all the pages.

       @param {Array.<Object>} models

       @param {Object} options

       @param {function(*, *): number} options.comparator - If specified, this
       comparator is set to the current page under server mode, or the
       PageableCollection#fullCollection otherwise.

       @param {boolean} options.full 0 If `false` and either a
       `options.comparator` or `sortKey` is defined, the comparator is attached
       to the current page. Default is `true` under client or infinite mode and
       the comparator will be attached to the PageableCollection#fullCollection.

       @param {Object} options.state - The state attributes overriding the defaults.

       @param {string} options.state.sortKey - The model attribute to use for
       sorting. If specified instead of `options.comparator`, a comparator will
       be automatically created using this value, and optionally a sorting order
       specified in `options.state.order`. The comparator is then attached to
       the new collection instance.

       @param {number} options.state.order - The order to use for sorting. Specify
       -1 for ascending order and 1 for descending order.

       @param {Object} options.queryParam
    */
    constructor: function (models, options) {

      BBColProto.constructor.apply(this, arguments);

      options = options || {};

      var mode = this.mode = options.mode || this.mode || PageableProto.mode;

      var queryParams = _extend({}, PageableProto.queryParams, this.queryParams,
                                options.queryParams || {});

      queryParams.directions = _extend({},
                                       PageableProto.queryParams.directions,
                                       this.queryParams.directions,
                                       queryParams.directions);

      this.queryParams = queryParams;

      var state = this.state = _extend({}, PageableProto.state, this.state,
                                       options.state);

      state.currentPage = state.currentPage == null ?
        state.firstPage :
        state.currentPage;

      if (!_isArray(models)) models = models ? [models] : [];
      models = models.slice();

      if (mode != "server" && state.totalRecords == null && !_isEmpty(models)) {
        // Can't use models.length naively here because Backbone.Collection will
        // dedupe by `idAttribute`
        state.totalRecords = this.length;
      }

      this.switchMode(mode, _extend({fetch: false,
                                     resetState: false,
                                     models: models}, options));

      var comparator = options.comparator;

      if (state.sortKey && !comparator) {
        this.setSorting(state.sortKey, state.order, options);
      }

      if (mode != "server") {
        var fullCollection = this.fullCollection;

        if (comparator && options.full) {
          this.comparator = null;
          fullCollection.comparator = comparator;
        }

        if (options.full) fullCollection.sort();

        // make sure the models in the current page and full collection have the
        // same references
        if (!_isEmpty(models)) {
          this.getPage(state.currentPage);
        }
      }

      this._initState = _clone(this.state);
    },

    /**
       Makes a Backbone.Collection that contains all the pages.

       @private
       @param {Array.<Object|Backbone.Model>} models
       @param {Object} options Options for Backbone.Collection constructor.
       @return {Backbone.Collection}
    */
    _makeFullCollection: function (models, options) {

      var properties = ["url", "model", "sync", "comparator"];
      var thisProto = this.constructor.prototype;
      var i, length, prop;

      var proto = {};
      for (i = 0, length = properties.length; i < length; i++) {
        prop = properties[i];
        if (!_isUndefined(thisProto[prop])) {
          proto[prop] = thisProto[prop];
        }
      }

      var fullCollection = new (Backbone.Collection.extend(proto))(models, options);

      for (i = 0, length = properties.length; i < length; i++) {
        prop = properties[i];
        if (this[prop] !== thisProto[prop]) {
          fullCollection[prop] = this[prop];
        }
      }

      return fullCollection;
    },

    /**
       Factory method that returns a Backbone event handler that responses to
       the `add`, `remove`, `reset`, and the `sort` events. The returned event
       handler will synchronize the current page collection and the full
       collection's models.

       @private

       @fires PageableCollection#pageable:state:change when handling an
       `add`, `remove`, or `reset` event

       @param {PageableCollection} pageCol
       @param {Backbone.Collection} fullCol

       @return {function(string, Backbone.Model, Backbone.Collection, Object)}
       Collection event handler
    */
    _makeCollectionEventHandler: function (pageCol, fullCol) {

      return function collectionEventHandler (event, model, collection, options) {

        var handlers = pageCol._handlers;
        _each(_keys(handlers), function (event) {
          var handler = handlers[event];
          pageCol.off(event, handler);
          fullCol.off(event, handler);
        });

        var state = _clone(pageCol.state);
        var firstPage = state.firstPage;
        var currentPage = firstPage === 0 ?
          state.currentPage :
          state.currentPage - 1;
        var pageSize = state.pageSize;
        var pageStart = currentPage * pageSize, pageEnd = pageStart + pageSize;

        if (event == "add") {
          var pageIndex, fullIndex, addAt, colToAdd, options = options || {};
          if (collection == fullCol) {
            fullIndex = fullCol.indexOf(model);
            if (fullIndex >= pageStart && fullIndex < pageEnd) {
              colToAdd = pageCol;
              pageIndex = addAt = fullIndex - pageStart;
            }
          }
          else {
            pageIndex = pageCol.indexOf(model);
            fullIndex = pageStart + pageIndex;
            colToAdd = fullCol;
            var addAt = !_isUndefined(options.at) ?
              options.at + pageStart :
              fullIndex;
          }

          if (!options.onRemove) {
            ++state.totalRecords;
            delete options.onRemove;
          }

          pageCol.state = pageCol._checkState(state);

          if (colToAdd) {
            colToAdd.add(model, _extend({}, options, {at: addAt}));
            var modelToRemove = pageIndex >= pageSize ?
              model :
              !_isUndefined(options.at) && addAt < pageEnd && pageCol.length > pageSize ?
              pageCol.at(pageSize) :
              null;
            if (modelToRemove) {
              runOnceAtLastHandler(collection, event, function () {
                pageCol.remove(modelToRemove, {onAdd: true});
              });
            }
          }

          if (!options.silent) pageCol.trigger("pageable:state:change", pageCol.state);
        }

        // remove the model from the other collection as well
        if (event == "remove") {
          if (!options.onAdd) {
            // decrement totalRecords and update totalPages and lastPage
            if (!--state.totalRecords) {
              state.totalRecords = null;
              state.totalPages = null;
            }
            else {
              var totalPages = state.totalPages = ceil(state.totalRecords / pageSize);
              state.lastPage = firstPage === 0 ? totalPages - 1 : totalPages || firstPage;
              if (state.currentPage > totalPages) state.currentPage = state.lastPage;
            }
            pageCol.state = pageCol._checkState(state);

            var nextModel, removedIndex = options.index;
            if (collection == pageCol) {
              if (nextModel = fullCol.at(pageEnd)) {
                runOnceAtLastHandler(pageCol, event, function () {
                  pageCol.push(nextModel, {onRemove: true});
                });
              }
              else if (!pageCol.length && state.totalRecords) {
                pageCol.reset(fullCol.models.slice(pageStart - pageSize, pageEnd - pageSize),
                              _extend({}, options, {parse: false}));
              }
              fullCol.remove(model);
            }
            else if (removedIndex >= pageStart && removedIndex < pageEnd) {
              if (nextModel = fullCol.at(pageEnd - 1)) {
                runOnceAtLastHandler(pageCol, event, function() {
                  pageCol.push(nextModel, {onRemove: true});
                });
              }
              pageCol.remove(model);
              if (!pageCol.length && state.totalRecords) {
                pageCol.reset(fullCol.models.slice(pageStart - pageSize, pageEnd - pageSize),
                              _extend({}, options, {parse: false}));
              }
            }
          }
          else delete options.onAdd;

          if (!options.silent) pageCol.trigger("pageable:state:change", pageCol.state);
        }

        if (event == "reset") {
          options = collection;
          collection = model;

          // Reset that's not a result of getPage
          if (collection == pageCol && options.from == null &&
              options.to == null) {
            var head = fullCol.models.slice(0, pageStart);
            var tail = fullCol.models.slice(pageStart + pageCol.models.length);
            fullCol.reset(head.concat(pageCol.models).concat(tail), options);
          }
          else if (collection == fullCol) {
            if (!(state.totalRecords = fullCol.models.length)) {
              state.totalRecords = null;
              state.totalPages = null;
            }
            if (pageCol.mode == "client") {
              firstPage = state.lastPage = state.currentPage = state.firstPage;
              currentPage = firstPage === 0 ? state.currentPage : state.currentPage - 1;
              pageStart = currentPage * pageSize;
              pageEnd = pageStart + pageSize;
            }
            pageCol.state = pageCol._checkState(state);
            pageCol.reset(fullCol.models.slice(pageStart, pageEnd),
                          _extend({}, options, {parse: false}));
          }

          if (!options.silent) pageCol.trigger("pageable:state:change", pageCol.state);
        }

        if (event == "sort") {
          options = collection;
          collection = model;
          if (collection === fullCol) {
            pageCol.reset(fullCol.models.slice(pageStart, pageEnd),
                          _extend({}, options, {parse: false}));
          }
        }

        _each(_keys(handlers), function (event) {
          var handler = handlers[event];
          _each([pageCol, fullCol], function (col) {
            col.on(event, handler);
            var callbacks = col._events[event] || [];
            callbacks.unshift(callbacks.pop());
          });
        });
      };
    },

    /**
       Sanity check this collection's pagination states. Only perform checks
       when all the required pagination state values are defined and not null.
       If `totalPages` is undefined or null, it is set to `totalRecords` /
       `pageSize`. `lastPage` is set according to whether `firstPage` is 0 or 1
       when no error occurs.

       @private

       @throws {TypeError} If `totalRecords`, `pageSize`, `currentPage` or
       `firstPage` is not a finite integer.

       @throws {RangeError} If `pageSize`, `currentPage` or `firstPage` is out
       of bounds.

       @return {Object} Returns the `state` object if no error was found.
    */
    _checkState: function (state) {
      var mode = this.mode;
      var links = this.links;
      var totalRecords = state.totalRecords;
      var pageSize = state.pageSize;
      var currentPage = state.currentPage;
      var firstPage = state.firstPage;
      var totalPages = state.totalPages;

      if (totalRecords != null && pageSize != null && currentPage != null &&
          firstPage != null && (mode == "infinite" ? links : true)) {

        totalRecords = finiteInt(totalRecords, "totalRecords");
        pageSize = finiteInt(pageSize, "pageSize");
        currentPage = finiteInt(currentPage, "currentPage");
        firstPage = finiteInt(firstPage, "firstPage");

        if (pageSize < 1) {
          throw new RangeError("`pageSize` must be >= 1");
        }

        totalPages = state.totalPages = ceil(totalRecords / pageSize);

        if (firstPage < 0 || firstPage > 1) {
          throw new RangeError("`firstPage must be 0 or 1`");
        }

        state.lastPage = firstPage === 0 ? max(0, totalPages - 1) : totalPages || firstPage;

        if (mode == "infinite") {
          if (!links[currentPage]) {
            throw new RangeError("No link found for page " + currentPage);
          }
        }
        else if (currentPage < firstPage ||
                 (totalPages > 0 &&
                  (firstPage ? currentPage > totalPages : currentPage >= totalPages))) {
          throw new RangeError("`currentPage` must be firstPage <= currentPage " +
                               (firstPage ? "<" : "<=") +
                               " totalPages if " + firstPage + "-based. Got " +
                               currentPage + '.');
        }
      }

      return state;
    },

    /**
       Change the page size of this collection.

       Under most if not all circumstances, you should call this method to
       change the page size of a pageable collection because it will keep the
       pagination state sane. By default, the method will recalculate the
       current page number to one that will retain the current page's models
       when increasing the page size. When decreasing the page size, this method
       will retain the last models to the current page that will fit into the
       smaller page size.

       If `options.first` is true, changing the page size will also reset the
       current page back to the first page instead of trying to be smart.

       For server mode operations, changing the page size will trigger a
       PageableCollection#fetch and subsequently a `reset` event.

       For client mode operations, changing the page size will `reset` the
       current page by recalculating the current page boundary on the client
       side.

       If `options.fetch` is true, a fetch can be forced if the collection is in
       client mode.

       @param {number} pageSize - The new page size to set to PageableCollection#state.
       @param {Object} options - {@link PageableCollection#fetch} options.
       @param {boolean} options.first = false 0 Reset the current page number to
       the first page if `true`.
       @param {boolean} options.fetch - If `true`, force a fetch in client mode.

       @throws {TypeError} If `pageSize` is not a finite integer.
       @throws {RangeError} If `pageSize` is less than 1.

       @chainable
       @return {XMLHttpRequest|PageableCollection} The XMLHttpRequest
       from fetch or this.
    */
    setPageSize: function (pageSize, options) {
      pageSize = finiteInt(pageSize, "pageSize");

      options = options || {first: false};

      var state = this.state;
      var totalPages = ceil(state.totalRecords / pageSize);
      var currentPage = totalPages ?
          max(state.firstPage, floor(totalPages * state.currentPage / state.totalPages)) :
        state.firstPage;

      state = this.state = this._checkState(_extend({}, state, {
        pageSize: pageSize,
        currentPage: options.first ? state.firstPage : currentPage,
        totalPages: totalPages
      }));

      return this.getPage(state.currentPage, _omit(options, ["first"]));
    },

    /**
       Switching between client, server and infinite mode.

       If switching from client to server mode, the #fullCollection is emptied
       first and then deleted and a fetch is immediately issued for the current
       page from the server. Pass `false` to `options.fetch` to skip fetching.

       If switching to infinite mode, and if `options.models` is given for an
       array of models,PageableCollection#links will be populated with a URL per
       page, using the default URL for this collection.

       If switching from server to client mode, all of the pages are immediately
       refetched. If you have too many pages, you can pass `false` to
       `options.fetch` to skip fetching.

       If switching to any mode from infinite mode, thePageableCollection#links
       will be deleted.

       @fires PageableCollection#pageable:state:change

       @param {"server"|"client"|"infinite"} mode - The mode to switch to.

       @param {Object} options

       @param {boolean} options.fetch = true - If `false`, no fetching is done.

       @param {boolean} options.resetState = true - If 'false', the state is not
       reset, but checked for sanity instead.

       @chainable
       @return {XMLHttpRequest|PageableCollection} The XMLHttpRequest
       from fetch or this if `options.fetch` is `false`.
    */
    switchMode: function (mode, options) {

      if (!_contains(["server", "client", "infinite"], mode)) {
        throw new TypeError('`mode` must be one of "server", "client" or "infinite"');
      }

      options = options || {fetch: true, resetState: true};

      var state = this.state = options.resetState ?
        _clone(this._initState) :
        this._checkState(_extend({}, this.state));

      this.mode = mode;

      var self = this;
      var fullCollection = this.fullCollection;
      var handlers = this._handlers = this._handlers || {}, handler;
      if (mode != "server" && !fullCollection) {
        fullCollection = this._makeFullCollection(options.models || [], options);
        fullCollection.pageableCollection = this;
        this.fullCollection = fullCollection;
        var allHandler = this._makeCollectionEventHandler(this, fullCollection);
        _each(["add", "remove", "reset", "sort"], function (event) {
          handlers[event] = handler = _.bind(allHandler, {}, event);
          self.on(event, handler);
          fullCollection.on(event, handler);
        });
        fullCollection.comparator = this._fullComparator;
      }
      else if (mode == "server" && fullCollection) {
        _each(_keys(handlers), function (event) {
          handler = handlers[event];
          self.off(event, handler);
          fullCollection.off(event, handler);
        });
        delete this._handlers;
        this._fullComparator = fullCollection.comparator;
        delete this.fullCollection;
      }

      if (mode == "infinite") {
        var links = this.links = {};
        var firstPage = state.firstPage;
        var totalPages = ceil(state.totalRecords / state.pageSize);
        var lastPage = firstPage === 0 ? max(0, totalPages - 1) : totalPages || firstPage;
        for (var i = state.firstPage; i <= lastPage; i++) {
          links[i] = this.url;
        }
      }
      else if (this.links) delete this.links;

      if (!options.silent) this.trigger("pageable:state:change", state);

      return options.fetch ?
        this.fetch(_omit(options, "fetch", "resetState")) :
        this;
    },

    /**
       @return {boolean} `true` if this collection can page backward, `false`
       otherwise.
    */
    hasPreviousPage: function () {
      var state = this.state;
      var currentPage = state.currentPage;
      if (this.mode != "infinite") return currentPage > state.firstPage;
      return !!this.links[currentPage - 1];
    },

    /**
       @return {boolean} `true` if this collection can page forward, `false`
       otherwise.
    */
    hasNextPage: function () {
      var state = this.state;
      var currentPage = this.state.currentPage;
      if (this.mode != "infinite") return currentPage < state.lastPage;
      return !!this.links[currentPage + 1];
    },

    /**
       Fetch the first page in server mode, or reset the current page of this
       collection to the first page in client or infinite mode.

       @param {Object} options {@linkPageableCollection#getPage} options.

       @chainable
       @return {XMLHttpRequest|PageableCollection} The XMLHttpRequest
       from fetch or this.
    */
    getFirstPage: function (options) {
      return this.getPage("first", options);
    },

    /**
       Fetch the previous page in server mode, or reset the current page of this
       collection to the previous page in client or infinite mode.

       @param {Object} options {@linkPageableCollection#getPage} options.

       @chainable
       @return {XMLHttpRequest|PageableCollection} The XMLHttpRequest
       from fetch or this.
    */
    getPreviousPage: function (options) {
      return this.getPage("prev", options);
    },

    /**
       Fetch the next page in server mode, or reset the current page of this
       collection to the next page in client mode.

       @param {Object} options {@linkPageableCollection#getPage} options.

       @chainable
       @return {XMLHttpRequest|PageableCollection} The XMLHttpRequest
       from fetch or this.
    */
    getNextPage: function (options) {
      return this.getPage("next", options);
    },

    /**
       Fetch the last page in server mode, or reset the current page of this
       collection to the last page in client mode.

       @param {Object} options {@linkPageableCollection#getPage} options.

       @chainable
       @return {XMLHttpRequest|PageableCollection} The XMLHttpRequest
       from fetch or this.
    */
    getLastPage: function (options) {
      return this.getPage("last", options);
    },

    /**
       Given a page index, set PageableCollection#state.currentPage to that
       index. If this collection is in server mode, fetch the page using the
       updated state, otherwise, reset the current page of this collection to
       the page specified by `index` in client mode. If `options.fetch` is true,
       a fetch can be forced in client mode before resetting the current
       page. Under infinite mode, if the index is less than the current page, a
       reset is done as in client mode. If the index is greater than the current
       page number, a fetch is made with the results **appended**
       toPageableCollection#fullCollection.  The current page will then be reset
       after fetching.

       @fires PageableCollection#pageable:state:change

       @param {number|string} index - The page index to go to, or the page name to
       look up fromPageableCollection#links in infinite mode.
       @param {Object} options - {@linkPageableCollection#fetch} options or
       [reset](http://backbonejs.org/#Collection-reset) options for client mode
       when `options.fetch` is `false`.
       @param {boolean} options.fetch = false - If true, force a
       {@linkPageableCollection#fetch} in client mode.

       @throws {TypeError} If `index` is not a finite integer under server or
       client mode, or does not yield a URL fromPageableCollection#links under
       infinite mode.

       @throws {RangeError} If `index` is out of bounds.

       @chainable
       @return {XMLHttpRequest|PageableCollection} The XMLHttpRequest
       from fetch or this.
    */
    getPage: function (index, options) {

      var mode = this.mode, fullCollection = this.fullCollection;

      options = options || {fetch: false};

      var state = this.state,
      firstPage = state.firstPage,
      currentPage = state.currentPage,
      lastPage = state.lastPage,
      pageSize = state.pageSize;

      var pageNum = index;
      switch (index) {
        case "first": pageNum = firstPage; break;
        case "prev": pageNum = currentPage - 1; break;
        case "next": pageNum = currentPage + 1; break;
        case "last": pageNum = lastPage; break;
        default: pageNum = finiteInt(index, "index");
      }

      this.state = this._checkState(_extend({}, state, {currentPage: pageNum}));
      if (!options.silent) this.trigger("pageable:state:change", this.state);

      options.from = currentPage, options.to = pageNum;

      var pageStart = (firstPage === 0 ? pageNum : pageNum - 1) * pageSize;
      var pageModels = fullCollection && fullCollection.length ?
        fullCollection.models.slice(pageStart, pageStart + pageSize) :
        [];
      if ((mode == "client" || (mode == "infinite" && !_isEmpty(pageModels))) &&
          !options.fetch) {
        this.reset(pageModels, _omit(options, "fetch"));
        return this;
      }

      if (mode == "infinite") options.url = this.links[pageNum];

      return this.fetch(_omit(options, "fetch"));
    },

    /**
       Fetch the page for the provided item offset in server mode, or reset the
       current page of this collection to the page for the provided item offset
       in client mode.

       @param {Object} options {@linkPageableCollection#getPage} options.

       @chainable
       @return {XMLHttpRequest|PageableCollection} The XMLHttpRequest
       from fetch or this.
    */
    getPageByOffset: function (offset, options) {
      if (offset < 0) {
        throw new RangeError("`offset must be > 0`");
      }
      offset = finiteInt(offset, "offset");

      var page = floor(offset / this.state.pageSize);
      if (this.state.firstPage !== 0) page++;
      if (page > this.state.lastPage) page = this.state.lastPage;
      return this.getPage(page, options);
    },

    /**
       Overidden to make `getPage` compatible with Zepto.

       @param {string} method
       @param {Backbone.Model|Backbone.Collection} model
       @param {Object} options

       @return {XMLHttpRequest}
    */
    sync: function (method, model, options) {
      var self = this;
      if (self.mode == "infinite") {
        var success = options.success;
        var currentPage = self.state.currentPage;
        options.success = function (resp, status, xhr) {
          var links = self.links;
          var newLinks = self.parseLinks(resp, _extend({xhr: xhr}, options));
          if (newLinks.first) links[self.state.firstPage] = newLinks.first;
          if (newLinks.prev) links[currentPage - 1] = newLinks.prev;
          if (newLinks.next) links[currentPage + 1] = newLinks.next;
          if (success) success(resp, status, xhr);
        };
      }

      return (BBColProto.sync || Backbone.sync).call(self, method, model, options);
    },

    /**
       Parse pagination links from the server response. Only valid under
       infinite mode.

       Given a response body and a XMLHttpRequest object, extract pagination
       links from them for infinite paging.

       This default implementation parses the RFC 5988 `Link` header and extract
       3 links from it - `first`, `prev`, `next`. Any subclasses overriding this
       method __must__ return an object hash having only the keys
       above. However, simply returning a `next` link or an empty hash if there
       are no more links should be enough for most implementations.

       @param {*} resp The deserialized response body.
       @param {Object} options
       @param {XMLHttpRequest} options.xhr - The XMLHttpRequest object for this
       response.
       @return {Object}
    */
    parseLinks: function (resp, options) {
      var links = {};
      var linkHeader = options.xhr.getResponseHeader("Link");
      if (linkHeader) {
        var relations = ["first", "prev", "next"];
        _each(linkHeader.split(","), function (linkValue) {
          var linkParts = linkValue.split(";");
          var url = linkParts[0].replace(URL_TRIM_RE, '');
          var params = linkParts.slice(1);
          _each(params, function (param) {
            var paramParts = param.split("=");
            var key = paramParts[0].replace(PARAM_TRIM_RE, '');
            var value = paramParts[1].replace(PARAM_TRIM_RE, '');
            if (key == "rel" && _contains(relations, value)) links[value] = url;
          });
        });
      }

      return links;
    },

    /**
       Parse server response data.

       This default implementation assumes the response data is in one of two
       structures:

           [
             {}, // Your new pagination state
             [{}, ...] // An array of JSON objects
           ]

       Or,

           [{}] // An array of JSON objects

       The first structure is the preferred form because the pagination states
       may have been updated on the server side, sending them down again allows
       this collection to update its states. If the response has a pagination
       state object, it is checked for errors.

       The second structure is the
       [Backbone.Collection#parse](http://backbonejs.org/#Collection-parse)
       default.

       **Note:** this method has been further simplified since 1.1.7. While
       existingPageableCollection#parse implementations will continue to work,
       new code is encouraged to overridePageableCollection#parseState
       andPageableCollection#parseRecords instead.

       @fires PageableCollection#pageable:state:change

       @param {Object} resp The deserialized response data from the server.
       @param {Object} the options for the ajax request

       @return {Array.<Object>} An array of model objects
    */
    parse: function (resp, options) {
      var newState = this.parseState(resp, _clone(this.queryParams), _clone(this.state), options);
      if (newState) {
        this.state = this._checkState(_extend({}, this.state, newState));
        if (!(options || {}).silent) this.trigger("pageable:state:change", this.state);
      }
      return this.parseRecords(resp, options);
    },

    /**
       Parse server response for server pagination state updates. Not applicable
       under infinite mode.

       This default implementation first checks whether the response has any
       state object as documented inPageableCollection#parse. If it exists, a
       state object is returned by mapping the server state keys to this
       pageable collection instance's query parameter keys using `queryParams`.

       It is __NOT__ neccessary to return a full state object complete with all
       the mappings defined inPageableCollection#queryParams. Any state object
       resulted is merged with a copy of the current pageable collection state
       and checked for sanity before actually updating. Most of the time, simply
       providing a new `totalRecords` value is enough to trigger a full
       pagination state recalculation.

           parseState: function (resp, queryParams, state, options) {
             return {totalRecords: resp.total_entries};
           }

       If you want to use header fields use:

           parseState: function (resp, queryParams, state, options) {
               return {totalRecords: options.xhr.getResponseHeader("X-total")};
           }

       This method __MUST__ return a new state object instead of directly
       modifying the PageableCollection#state object. The behavior of directly
       modifying PageableCollection#state is undefined.

       @param {Object} resp - The deserialized response data from the server.
       @param {Object} queryParams - A copy of PageableCollection#queryParams.
       @param {Object} state - A copy of PageableCollection#state.
       @param {Object} options - The options passed through from
       `parse`. (backbone >= 0.9.10 only)

       @return {Object} A new (partial) state object.
     */
    parseState: function (resp, queryParams, state, options) {
      if (resp && resp.length === 2 && _isObject(resp[0]) && _isArray(resp[1])) {

        var newState = _clone(state);
        var serverState = resp[0];

        _each(_pairs(_omit(queryParams, "directions")), function (kvp) {
          var k = kvp[0], v = kvp[1];
          var serverVal = serverState[v];
          if (!_isUndefined(serverVal) && !_.isNull(serverVal)) newState[k] = serverState[v];
        });

        if (serverState.order) {
          newState.order = _invert(queryParams.directions)[serverState.order] * 1;
        }

        return newState;
      }
    },

    /**
       Parse server response for an array of model objects.

       This default implementation first checks whether the response has any
       state object as documented inPageableCollection#parse. If it exists, the
       array of model objects is assumed to be the second element, otherwise the
       entire response is returned directly.

       @param {Object} resp - The deserialized response data from the server.
       @param {Object} options - The options passed through from the
       `parse`. (backbone >= 0.9.10 only)

       @return {Array.<Object>} An array of model objects
     */
    parseRecords: function (resp, options) {
      if (resp && resp.length === 2 && _isObject(resp[0]) && _isArray(resp[1])) {
        return resp[1];
      }

      return resp;
    },

    /**
       Fetch a page from the server in server mode, or all the pages in client
       mode. Under infinite mode, the current page is refetched by default and
       then reset.

       The query string is constructed by translating the current pagination
       state to your server API query parameter
       usingPageableCollection#queryParams. The current page will reset after
       fetch.

       @param {Object} options - Accepts all
       [Backbone.Collection#fetch](http://backbonejs.org/#Collection-fetch)
       options.

       @return {XMLHttpRequest}
    */
    fetch: function (options) {

      options = options || {};

      var state = this._checkState(this.state);

      var mode = this.mode;

      if (mode == "infinite" && !options.url) {
        options.url = this.links[state.currentPage];
      }

      var data = options.data || {};

      // dedup query params
      var url = options.url || this.url || "";
      if (_isFunction(url)) url = url.call(this);
      var qsi = url.indexOf('?');
      if (qsi != -1) {
        _extend(data, queryStringToParams(url.slice(qsi + 1)));
        url = url.slice(0, qsi);
      }

      options.url = url;
      options.data = data;

      // pick the appropriate query param keys to map according to the mode
      var queryParams = this.mode == "client" ?
          _pick(this.queryParams, "sortKey") :
          _omit(_pick(this.queryParams, _keys(PageableProto.queryParams)),
                "order", "directions", "totalPages", "totalRecords");

      // map the query params to the data object used by the underlying ajax lib
      // to construct the query string
      _each(queryParams, function (v, k) {
        v = _isFunction(v) ? v.call(this) : v;
        if (state[k] != null && v != null && _.isUndefined(data[v])) {
          data[v] = state[k];
        }
      }, this);

      var sortKey = _isFunction(this.queryParams.sortKey) ?
          this.queryParams.sortKey.call(this) :
          this.queryParams.sortKey;

      var order = _isFunction(this.queryParams.order) ?
          this.queryParams.order.call(this) :
          this.queryParams.order;

      if (sortKey != null && state.sortKey != null &&
          order != null && state.order != null) {
        if (_isArray(state.order)) {
          data[order] = [];
          for (var i = 0; i < state.order.length; i++) {
            data[order].push(this.queryParams.directions[state.order[i]]);
          }
        }
        else {
          data[order] = this.queryParams.directions[state.order + ""];
        }
      }

      // map extra query parameters
      var extraKvps = _pairs(_omit(this.queryParams,
                                   _keys(PageableProto.queryParams)));
      for (var i = 0; i < extraKvps.length; i++) {
        var kvp = extraKvps[i];
        var v = kvp[1];
        v = _isFunction(v) ? v.call(this) : v;
        if (v != null) data[kvp[0]] = v;
      }

      if (mode != "server") {
        var self = this, fullCol = this.fullCollection;
        var success = options.success;
        options.success = function (col, resp, opts) {

          // make sure the caller's intent is obeyed
          opts = opts || {};
          if (_isUndefined(options.silent)) delete opts.silent;
          else opts.silent = options.silent;

          var models = col.models;
          if (mode == "client") fullCol.reset(models, opts);
          else {
            fullCol.add(models, _extend({at: fullCol.length},
                                        _extend(opts, {parse: false})));
            self.trigger("reset", self, opts);
          }

          if (success) success(col, resp, opts);
        };

        // silent the first reset from backbone
        return BBColProto.fetch.call(this, _extend({}, options, {silent: true}));
      }

      return BBColProto.fetch.call(this, options);
    },

    /**
       Convenient method for making a `comparator` sorted by a model attribute
       identified by `sortKey` and ordered by `order`.

       Like a Backbone.Collection, a PageableCollection will maintain the
       __current page__ in sorted order on the client side if a `comparator` is
       attached to it. If the collection is in client mode, you can attach a
       comparator toPageableCollection#fullCollection to have all the pages
       reflect the global sorting order by specifying an option `full` to
       `true`. You __must__ call `sort` manually
       orPageableCollection#fullCollection.sort after calling this method to
       force a resort.

       While you can use this method to sort the current page in server mode,
       the sorting order may not reflect the global sorting order due to the
       additions or removals of the records on the server since the last
       fetch. If you want the most updated page in a global sorting order, it is
       recommended that you set PageableCollection#state.sortKey and optionally
       PageableCollection#state.order, and then callPageableCollection#fetch.

       @protected

       @param {string} sortKey = this.state.sortKey - See `state.sortKey`.
       @param {number} order = this.state.order - See `state.order`.
       @param {(function(Backbone.Model, string): Object) | string} sortValue -
       See PageableCollection#setSorting.

       See [Backbone.Collection.comparator](http://backbonejs.org/#Collection-comparator).
    */
    _makeComparator: function (sortKey, order, sortValue) {
      var state = this.state;

      sortKey = sortKey || state.sortKey;
      order = order || state.order;

      if (!sortKey || !order) return;

      if (!sortValue) sortValue = function (model, attr) {
        return model.get(attr);
      };

      return function (left, right) {
        var l = sortValue(left, sortKey), r = sortValue(right, sortKey), t;
        if (order === 1) t = l, l = r, r = t;
        if (l === r) return 0;
        else if (l < r) return -1;
        return 1;
      };
    },

    /**
       Adjusts the sorting for this pageable collection.

       Given a `sortKey` and an `order`, sets `state.sortKey` and
       `state.order`. A comparator can be applied on the client side to sort in
       the order defined if `options.side` is `"client"`. By default the
       comparator is applied to thePageableCollection#fullCollection. Set
       `options.full` to `false` to apply a comparator to the current page under
       any mode. Setting `sortKey` to `null` removes the comparator from both
       the current page and the full collection.

       If a `sortValue` function is given, it will be passed the `(model,
       sortKey)` arguments and is used to extract a value from the model during
       comparison sorts. If `sortValue` is not given, `model.get(sortKey)` is
       used for sorting.

       @chainable

       @param {string} sortKey - See `state.sortKey`.
       @param {number} order=this.state.order - See `state.order`.
       @param {Object} options
       @param {string} options.side - By default, `"client"` if `mode` is
       `"client"`, `"server"` otherwise.
       @param {boolean} options.full = true
       @param {(function(Backbone.Model, string): Object) | string} options.sortValue
    */
    setSorting: function (sortKey, order, options) {

      var state = this.state;

      state.sortKey = sortKey;
      state.order = order = order || state.order;

      var fullCollection = this.fullCollection;

      var delComp = false, delFullComp = false;

      if (!sortKey) delComp = delFullComp = true;

      var mode = this.mode;
      options = _extend({side: mode == "client" ? mode : "server", full: true},
                        options);

      var comparator = this._makeComparator(sortKey, order, options.sortValue);

      var full = options.full, side = options.side;

      if (side == "client") {
        if (full) {
          if (fullCollection) fullCollection.comparator = comparator;
          delComp = true;
        }
        else {
          this.comparator = comparator;
          delFullComp = true;
        }
      }
      else if (side == "server" && !full) {
        this.comparator = comparator;
      }

      if (delComp) this.comparator = null;
      if (delFullComp && fullCollection) fullCollection.comparator = null;

      return this;
    }

  });

  var PageableProto = PageableCollection.prototype;

  return PageableCollection;

}));

},{"backbone":4,"underscore":47}],4:[function(require,module,exports){
(function (global){
//     Backbone.js 1.3.3

//     (c) 2010-2016 Jeremy Ashkenas, DocumentCloud and Investigative Reporters & Editors
//     Backbone may be freely distributed under the MIT license.
//     For all details and documentation:
//     http://backbonejs.org

(function(factory) {

  // Establish the root object, `window` (`self`) in the browser, or `global` on the server.
  // We use `self` instead of `window` for `WebWorker` support.
  var root = (typeof self == 'object' && self.self === self && self) ||
            (typeof global == 'object' && global.global === global && global);

  // Set up Backbone appropriately for the environment. Start with AMD.
  if (typeof define === 'function' && define.amd) {
    define(['underscore', 'jquery', 'exports'], function(_, $, exports) {
      // Export global even in AMD case in case this script is loaded with
      // others that may still expect a global Backbone.
      root.Backbone = factory(root, exports, _, $);
    });

  // Next for Node.js or CommonJS. jQuery may not be needed as a module.
  } else if (typeof exports !== 'undefined') {
    var _ = require('underscore'), $;
    try { $ = (typeof window !== "undefined" ? window['jQuery'] : typeof global !== "undefined" ? global['jQuery'] : null); } catch (e) {}
    factory(root, exports, _, $);

  // Finally, as a browser global.
  } else {
    root.Backbone = factory(root, {}, root._, (root.jQuery || root.Zepto || root.ender || root.$));
  }

})(function(root, Backbone, _, $) {

  // Initial Setup
  // -------------

  // Save the previous value of the `Backbone` variable, so that it can be
  // restored later on, if `noConflict` is used.
  var previousBackbone = root.Backbone;

  // Create a local reference to a common array method we'll want to use later.
  var slice = Array.prototype.slice;

  // Current version of the library. Keep in sync with `package.json`.
  Backbone.VERSION = '1.3.3';

  // For Backbone's purposes, jQuery, Zepto, Ender, or My Library (kidding) owns
  // the `$` variable.
  Backbone.$ = $;

  // Runs Backbone.js in *noConflict* mode, returning the `Backbone` variable
  // to its previous owner. Returns a reference to this Backbone object.
  Backbone.noConflict = function() {
    root.Backbone = previousBackbone;
    return this;
  };

  // Turn on `emulateHTTP` to support legacy HTTP servers. Setting this option
  // will fake `"PATCH"`, `"PUT"` and `"DELETE"` requests via the `_method` parameter and
  // set a `X-Http-Method-Override` header.
  Backbone.emulateHTTP = false;

  // Turn on `emulateJSON` to support legacy servers that can't deal with direct
  // `application/json` requests ... this will encode the body as
  // `application/x-www-form-urlencoded` instead and will send the model in a
  // form param named `model`.
  Backbone.emulateJSON = false;

  // Proxy Backbone class methods to Underscore functions, wrapping the model's
  // `attributes` object or collection's `models` array behind the scenes.
  //
  // collection.filter(function(model) { return model.get('age') > 10 });
  // collection.each(this.addView);
  //
  // `Function#apply` can be slow so we use the method's arg count, if we know it.
  var addMethod = function(length, method, attribute) {
    switch (length) {
      case 1: return function() {
        return _[method](this[attribute]);
      };
      case 2: return function(value) {
        return _[method](this[attribute], value);
      };
      case 3: return function(iteratee, context) {
        return _[method](this[attribute], cb(iteratee, this), context);
      };
      case 4: return function(iteratee, defaultVal, context) {
        return _[method](this[attribute], cb(iteratee, this), defaultVal, context);
      };
      default: return function() {
        var args = slice.call(arguments);
        args.unshift(this[attribute]);
        return _[method].apply(_, args);
      };
    }
  };
  var addUnderscoreMethods = function(Class, methods, attribute) {
    _.each(methods, function(length, method) {
      if (_[method]) Class.prototype[method] = addMethod(length, method, attribute);
    });
  };

  // Support `collection.sortBy('attr')` and `collection.findWhere({id: 1})`.
  var cb = function(iteratee, instance) {
    if (_.isFunction(iteratee)) return iteratee;
    if (_.isObject(iteratee) && !instance._isModel(iteratee)) return modelMatcher(iteratee);
    if (_.isString(iteratee)) return function(model) { return model.get(iteratee); };
    return iteratee;
  };
  var modelMatcher = function(attrs) {
    var matcher = _.matches(attrs);
    return function(model) {
      return matcher(model.attributes);
    };
  };

  // Backbone.Events
  // ---------------

  // A module that can be mixed in to *any object* in order to provide it with
  // a custom event channel. You may bind a callback to an event with `on` or
  // remove with `off`; `trigger`-ing an event fires all callbacks in
  // succession.
  //
  //     var object = {};
  //     _.extend(object, Backbone.Events);
  //     object.on('expand', function(){ alert('expanded'); });
  //     object.trigger('expand');
  //
  var Events = Backbone.Events = {};

  // Regular expression used to split event strings.
  var eventSplitter = /\s+/;

  // Iterates over the standard `event, callback` (as well as the fancy multiple
  // space-separated events `"change blur", callback` and jQuery-style event
  // maps `{event: callback}`).
  var eventsApi = function(iteratee, events, name, callback, opts) {
    var i = 0, names;
    if (name && typeof name === 'object') {
      // Handle event maps.
      if (callback !== void 0 && 'context' in opts && opts.context === void 0) opts.context = callback;
      for (names = _.keys(name); i < names.length ; i++) {
        events = eventsApi(iteratee, events, names[i], name[names[i]], opts);
      }
    } else if (name && eventSplitter.test(name)) {
      // Handle space-separated event names by delegating them individually.
      for (names = name.split(eventSplitter); i < names.length; i++) {
        events = iteratee(events, names[i], callback, opts);
      }
    } else {
      // Finally, standard events.
      events = iteratee(events, name, callback, opts);
    }
    return events;
  };

  // Bind an event to a `callback` function. Passing `"all"` will bind
  // the callback to all events fired.
  Events.on = function(name, callback, context) {
    return internalOn(this, name, callback, context);
  };

  // Guard the `listening` argument from the public API.
  var internalOn = function(obj, name, callback, context, listening) {
    obj._events = eventsApi(onApi, obj._events || {}, name, callback, {
      context: context,
      ctx: obj,
      listening: listening
    });

    if (listening) {
      var listeners = obj._listeners || (obj._listeners = {});
      listeners[listening.id] = listening;
    }

    return obj;
  };

  // Inversion-of-control versions of `on`. Tell *this* object to listen to
  // an event in another object... keeping track of what it's listening to
  // for easier unbinding later.
  Events.listenTo = function(obj, name, callback) {
    if (!obj) return this;
    var id = obj._listenId || (obj._listenId = _.uniqueId('l'));
    var listeningTo = this._listeningTo || (this._listeningTo = {});
    var listening = listeningTo[id];

    // This object is not listening to any other events on `obj` yet.
    // Setup the necessary references to track the listening callbacks.
    if (!listening) {
      var thisId = this._listenId || (this._listenId = _.uniqueId('l'));
      listening = listeningTo[id] = {obj: obj, objId: id, id: thisId, listeningTo: listeningTo, count: 0};
    }

    // Bind callbacks on obj, and keep track of them on listening.
    internalOn(obj, name, callback, this, listening);
    return this;
  };

  // The reducing API that adds a callback to the `events` object.
  var onApi = function(events, name, callback, options) {
    if (callback) {
      var handlers = events[name] || (events[name] = []);
      var context = options.context, ctx = options.ctx, listening = options.listening;
      if (listening) listening.count++;

      handlers.push({callback: callback, context: context, ctx: context || ctx, listening: listening});
    }
    return events;
  };

  // Remove one or many callbacks. If `context` is null, removes all
  // callbacks with that function. If `callback` is null, removes all
  // callbacks for the event. If `name` is null, removes all bound
  // callbacks for all events.
  Events.off = function(name, callback, context) {
    if (!this._events) return this;
    this._events = eventsApi(offApi, this._events, name, callback, {
      context: context,
      listeners: this._listeners
    });
    return this;
  };

  // Tell this object to stop listening to either specific events ... or
  // to every object it's currently listening to.
  Events.stopListening = function(obj, name, callback) {
    var listeningTo = this._listeningTo;
    if (!listeningTo) return this;

    var ids = obj ? [obj._listenId] : _.keys(listeningTo);

    for (var i = 0; i < ids.length; i++) {
      var listening = listeningTo[ids[i]];

      // If listening doesn't exist, this object is not currently
      // listening to obj. Break out early.
      if (!listening) break;

      listening.obj.off(name, callback, this);
    }

    return this;
  };

  // The reducing API that removes a callback from the `events` object.
  var offApi = function(events, name, callback, options) {
    if (!events) return;

    var i = 0, listening;
    var context = options.context, listeners = options.listeners;

    // Delete all events listeners and "drop" events.
    if (!name && !callback && !context) {
      var ids = _.keys(listeners);
      for (; i < ids.length; i++) {
        listening = listeners[ids[i]];
        delete listeners[listening.id];
        delete listening.listeningTo[listening.objId];
      }
      return;
    }

    var names = name ? [name] : _.keys(events);
    for (; i < names.length; i++) {
      name = names[i];
      var handlers = events[name];

      // Bail out if there are no events stored.
      if (!handlers) break;

      // Replace events if there are any remaining.  Otherwise, clean up.
      var remaining = [];
      for (var j = 0; j < handlers.length; j++) {
        var handler = handlers[j];
        if (
          callback && callback !== handler.callback &&
            callback !== handler.callback._callback ||
              context && context !== handler.context
        ) {
          remaining.push(handler);
        } else {
          listening = handler.listening;
          if (listening && --listening.count === 0) {
            delete listeners[listening.id];
            delete listening.listeningTo[listening.objId];
          }
        }
      }

      // Update tail event if the list has any events.  Otherwise, clean up.
      if (remaining.length) {
        events[name] = remaining;
      } else {
        delete events[name];
      }
    }
    return events;
  };

  // Bind an event to only be triggered a single time. After the first time
  // the callback is invoked, its listener will be removed. If multiple events
  // are passed in using the space-separated syntax, the handler will fire
  // once for each event, not once for a combination of all events.
  Events.once = function(name, callback, context) {
    // Map the event into a `{event: once}` object.
    var events = eventsApi(onceMap, {}, name, callback, _.bind(this.off, this));
    if (typeof name === 'string' && context == null) callback = void 0;
    return this.on(events, callback, context);
  };

  // Inversion-of-control versions of `once`.
  Events.listenToOnce = function(obj, name, callback) {
    // Map the event into a `{event: once}` object.
    var events = eventsApi(onceMap, {}, name, callback, _.bind(this.stopListening, this, obj));
    return this.listenTo(obj, events);
  };

  // Reduces the event callbacks into a map of `{event: onceWrapper}`.
  // `offer` unbinds the `onceWrapper` after it has been called.
  var onceMap = function(map, name, callback, offer) {
    if (callback) {
      var once = map[name] = _.once(function() {
        offer(name, once);
        callback.apply(this, arguments);
      });
      once._callback = callback;
    }
    return map;
  };

  // Trigger one or many events, firing all bound callbacks. Callbacks are
  // passed the same arguments as `trigger` is, apart from the event name
  // (unless you're listening on `"all"`, which will cause your callback to
  // receive the true name of the event as the first argument).
  Events.trigger = function(name) {
    if (!this._events) return this;

    var length = Math.max(0, arguments.length - 1);
    var args = Array(length);
    for (var i = 0; i < length; i++) args[i] = arguments[i + 1];

    eventsApi(triggerApi, this._events, name, void 0, args);
    return this;
  };

  // Handles triggering the appropriate event callbacks.
  var triggerApi = function(objEvents, name, callback, args) {
    if (objEvents) {
      var events = objEvents[name];
      var allEvents = objEvents.all;
      if (events && allEvents) allEvents = allEvents.slice();
      if (events) triggerEvents(events, args);
      if (allEvents) triggerEvents(allEvents, [name].concat(args));
    }
    return objEvents;
  };

  // A difficult-to-believe, but optimized internal dispatch function for
  // triggering events. Tries to keep the usual cases speedy (most internal
  // Backbone events have 3 arguments).
  var triggerEvents = function(events, args) {
    var ev, i = -1, l = events.length, a1 = args[0], a2 = args[1], a3 = args[2];
    switch (args.length) {
      case 0: while (++i < l) (ev = events[i]).callback.call(ev.ctx); return;
      case 1: while (++i < l) (ev = events[i]).callback.call(ev.ctx, a1); return;
      case 2: while (++i < l) (ev = events[i]).callback.call(ev.ctx, a1, a2); return;
      case 3: while (++i < l) (ev = events[i]).callback.call(ev.ctx, a1, a2, a3); return;
      default: while (++i < l) (ev = events[i]).callback.apply(ev.ctx, args); return;
    }
  };

  // Aliases for backwards compatibility.
  Events.bind   = Events.on;
  Events.unbind = Events.off;

  // Allow the `Backbone` object to serve as a global event bus, for folks who
  // want global "pubsub" in a convenient place.
  _.extend(Backbone, Events);

  // Backbone.Model
  // --------------

  // Backbone **Models** are the basic data object in the framework --
  // frequently representing a row in a table in a database on your server.
  // A discrete chunk of data and a bunch of useful, related methods for
  // performing computations and transformations on that data.

  // Create a new model with the specified attributes. A client id (`cid`)
  // is automatically generated and assigned for you.
  var Model = Backbone.Model = function(attributes, options) {
    var attrs = attributes || {};
    options || (options = {});
    this.cid = _.uniqueId(this.cidPrefix);
    this.attributes = {};
    if (options.collection) this.collection = options.collection;
    if (options.parse) attrs = this.parse(attrs, options) || {};
    var defaults = _.result(this, 'defaults');
    attrs = _.defaults(_.extend({}, defaults, attrs), defaults);
    this.set(attrs, options);
    this.changed = {};
    this.initialize.apply(this, arguments);
  };

  // Attach all inheritable methods to the Model prototype.
  _.extend(Model.prototype, Events, {

    // A hash of attributes whose current and previous value differ.
    changed: null,

    // The value returned during the last failed validation.
    validationError: null,

    // The default name for the JSON `id` attribute is `"id"`. MongoDB and
    // CouchDB users may want to set this to `"_id"`.
    idAttribute: 'id',

    // The prefix is used to create the client id which is used to identify models locally.
    // You may want to override this if you're experiencing name clashes with model ids.
    cidPrefix: 'c',

    // Initialize is an empty function by default. Override it with your own
    // initialization logic.
    initialize: function(){},

    // Return a copy of the model's `attributes` object.
    toJSON: function(options) {
      return _.clone(this.attributes);
    },

    // Proxy `Backbone.sync` by default -- but override this if you need
    // custom syncing semantics for *this* particular model.
    sync: function() {
      return Backbone.sync.apply(this, arguments);
    },

    // Get the value of an attribute.
    get: function(attr) {
      return this.attributes[attr];
    },

    // Get the HTML-escaped value of an attribute.
    escape: function(attr) {
      return _.escape(this.get(attr));
    },

    // Returns `true` if the attribute contains a value that is not null
    // or undefined.
    has: function(attr) {
      return this.get(attr) != null;
    },

    // Special-cased proxy to underscore's `_.matches` method.
    matches: function(attrs) {
      return !!_.iteratee(attrs, this)(this.attributes);
    },

    // Set a hash of model attributes on the object, firing `"change"`. This is
    // the core primitive operation of a model, updating the data and notifying
    // anyone who needs to know about the change in state. The heart of the beast.
    set: function(key, val, options) {
      if (key == null) return this;

      // Handle both `"key", value` and `{key: value}` -style arguments.
      var attrs;
      if (typeof key === 'object') {
        attrs = key;
        options = val;
      } else {
        (attrs = {})[key] = val;
      }

      options || (options = {});

      // Run validation.
      if (!this._validate(attrs, options)) return false;

      // Extract attributes and options.
      var unset      = options.unset;
      var silent     = options.silent;
      var changes    = [];
      var changing   = this._changing;
      this._changing = true;

      if (!changing) {
        this._previousAttributes = _.clone(this.attributes);
        this.changed = {};
      }

      var current = this.attributes;
      var changed = this.changed;
      var prev    = this._previousAttributes;

      // For each `set` attribute, update or delete the current value.
      for (var attr in attrs) {
        val = attrs[attr];
        if (!_.isEqual(current[attr], val)) changes.push(attr);
        if (!_.isEqual(prev[attr], val)) {
          changed[attr] = val;
        } else {
          delete changed[attr];
        }
        unset ? delete current[attr] : current[attr] = val;
      }

      // Update the `id`.
      if (this.idAttribute in attrs) this.id = this.get(this.idAttribute);

      // Trigger all relevant attribute changes.
      if (!silent) {
        if (changes.length) this._pending = options;
        for (var i = 0; i < changes.length; i++) {
          this.trigger('change:' + changes[i], this, current[changes[i]], options);
        }
      }

      // You might be wondering why there's a `while` loop here. Changes can
      // be recursively nested within `"change"` events.
      if (changing) return this;
      if (!silent) {
        while (this._pending) {
          options = this._pending;
          this._pending = false;
          this.trigger('change', this, options);
        }
      }
      this._pending = false;
      this._changing = false;
      return this;
    },

    // Remove an attribute from the model, firing `"change"`. `unset` is a noop
    // if the attribute doesn't exist.
    unset: function(attr, options) {
      return this.set(attr, void 0, _.extend({}, options, {unset: true}));
    },

    // Clear all attributes on the model, firing `"change"`.
    clear: function(options) {
      var attrs = {};
      for (var key in this.attributes) attrs[key] = void 0;
      return this.set(attrs, _.extend({}, options, {unset: true}));
    },

    // Determine if the model has changed since the last `"change"` event.
    // If you specify an attribute name, determine if that attribute has changed.
    hasChanged: function(attr) {
      if (attr == null) return !_.isEmpty(this.changed);
      return _.has(this.changed, attr);
    },

    // Return an object containing all the attributes that have changed, or
    // false if there are no changed attributes. Useful for determining what
    // parts of a view need to be updated and/or what attributes need to be
    // persisted to the server. Unset attributes will be set to undefined.
    // You can also pass an attributes object to diff against the model,
    // determining if there *would be* a change.
    changedAttributes: function(diff) {
      if (!diff) return this.hasChanged() ? _.clone(this.changed) : false;
      var old = this._changing ? this._previousAttributes : this.attributes;
      var changed = {};
      for (var attr in diff) {
        var val = diff[attr];
        if (_.isEqual(old[attr], val)) continue;
        changed[attr] = val;
      }
      return _.size(changed) ? changed : false;
    },

    // Get the previous value of an attribute, recorded at the time the last
    // `"change"` event was fired.
    previous: function(attr) {
      if (attr == null || !this._previousAttributes) return null;
      return this._previousAttributes[attr];
    },

    // Get all of the attributes of the model at the time of the previous
    // `"change"` event.
    previousAttributes: function() {
      return _.clone(this._previousAttributes);
    },

    // Fetch the model from the server, merging the response with the model's
    // local attributes. Any changed attributes will trigger a "change" event.
    fetch: function(options) {
      options = _.extend({parse: true}, options);
      var model = this;
      var success = options.success;
      options.success = function(resp) {
        var serverAttrs = options.parse ? model.parse(resp, options) : resp;
        if (!model.set(serverAttrs, options)) return false;
        if (success) success.call(options.context, model, resp, options);
        model.trigger('sync', model, resp, options);
      };
      wrapError(this, options);
      return this.sync('read', this, options);
    },

    // Set a hash of model attributes, and sync the model to the server.
    // If the server returns an attributes hash that differs, the model's
    // state will be `set` again.
    save: function(key, val, options) {
      // Handle both `"key", value` and `{key: value}` -style arguments.
      var attrs;
      if (key == null || typeof key === 'object') {
        attrs = key;
        options = val;
      } else {
        (attrs = {})[key] = val;
      }

      options = _.extend({validate: true, parse: true}, options);
      var wait = options.wait;

      // If we're not waiting and attributes exist, save acts as
      // `set(attr).save(null, opts)` with validation. Otherwise, check if
      // the model will be valid when the attributes, if any, are set.
      if (attrs && !wait) {
        if (!this.set(attrs, options)) return false;
      } else if (!this._validate(attrs, options)) {
        return false;
      }

      // After a successful server-side save, the client is (optionally)
      // updated with the server-side state.
      var model = this;
      var success = options.success;
      var attributes = this.attributes;
      options.success = function(resp) {
        // Ensure attributes are restored during synchronous saves.
        model.attributes = attributes;
        var serverAttrs = options.parse ? model.parse(resp, options) : resp;
        if (wait) serverAttrs = _.extend({}, attrs, serverAttrs);
        if (serverAttrs && !model.set(serverAttrs, options)) return false;
        if (success) success.call(options.context, model, resp, options);
        model.trigger('sync', model, resp, options);
      };
      wrapError(this, options);

      // Set temporary attributes if `{wait: true}` to properly find new ids.
      if (attrs && wait) this.attributes = _.extend({}, attributes, attrs);

      var method = this.isNew() ? 'create' : (options.patch ? 'patch' : 'update');
      if (method === 'patch' && !options.attrs) options.attrs = attrs;
      var xhr = this.sync(method, this, options);

      // Restore attributes.
      this.attributes = attributes;

      return xhr;
    },

    // Destroy this model on the server if it was already persisted.
    // Optimistically removes the model from its collection, if it has one.
    // If `wait: true` is passed, waits for the server to respond before removal.
    destroy: function(options) {
      options = options ? _.clone(options) : {};
      var model = this;
      var success = options.success;
      var wait = options.wait;

      var destroy = function() {
        model.stopListening();
        model.trigger('destroy', model, model.collection, options);
      };

      options.success = function(resp) {
        if (wait) destroy();
        if (success) success.call(options.context, model, resp, options);
        if (!model.isNew()) model.trigger('sync', model, resp, options);
      };

      var xhr = false;
      if (this.isNew()) {
        _.defer(options.success);
      } else {
        wrapError(this, options);
        xhr = this.sync('delete', this, options);
      }
      if (!wait) destroy();
      return xhr;
    },

    // Default URL for the model's representation on the server -- if you're
    // using Backbone's restful methods, override this to change the endpoint
    // that will be called.
    url: function() {
      var base =
        _.result(this, 'urlRoot') ||
        _.result(this.collection, 'url') ||
        urlError();
      if (this.isNew()) return base;
      var id = this.get(this.idAttribute);
      return base.replace(/[^\/]$/, '$&/') + encodeURIComponent(id);
    },

    // **parse** converts a response into the hash of attributes to be `set` on
    // the model. The default implementation is just to pass the response along.
    parse: function(resp, options) {
      return resp;
    },

    // Create a new model with identical attributes to this one.
    clone: function() {
      return new this.constructor(this.attributes);
    },

    // A model is new if it has never been saved to the server, and lacks an id.
    isNew: function() {
      return !this.has(this.idAttribute);
    },

    // Check if the model is currently in a valid state.
    isValid: function(options) {
      return this._validate({}, _.extend({}, options, {validate: true}));
    },

    // Run validation against the next complete set of model attributes,
    // returning `true` if all is well. Otherwise, fire an `"invalid"` event.
    _validate: function(attrs, options) {
      if (!options.validate || !this.validate) return true;
      attrs = _.extend({}, this.attributes, attrs);
      var error = this.validationError = this.validate(attrs, options) || null;
      if (!error) return true;
      this.trigger('invalid', this, error, _.extend(options, {validationError: error}));
      return false;
    }

  });

  // Underscore methods that we want to implement on the Model, mapped to the
  // number of arguments they take.
  var modelMethods = {keys: 1, values: 1, pairs: 1, invert: 1, pick: 0,
      omit: 0, chain: 1, isEmpty: 1};

  // Mix in each Underscore method as a proxy to `Model#attributes`.
  addUnderscoreMethods(Model, modelMethods, 'attributes');

  // Backbone.Collection
  // -------------------

  // If models tend to represent a single row of data, a Backbone Collection is
  // more analogous to a table full of data ... or a small slice or page of that
  // table, or a collection of rows that belong together for a particular reason
  // -- all of the messages in this particular folder, all of the documents
  // belonging to this particular author, and so on. Collections maintain
  // indexes of their models, both in order, and for lookup by `id`.

  // Create a new **Collection**, perhaps to contain a specific type of `model`.
  // If a `comparator` is specified, the Collection will maintain
  // its models in sort order, as they're added and removed.
  var Collection = Backbone.Collection = function(models, options) {
    options || (options = {});
    if (options.model) this.model = options.model;
    if (options.comparator !== void 0) this.comparator = options.comparator;
    this._reset();
    this.initialize.apply(this, arguments);
    if (models) this.reset(models, _.extend({silent: true}, options));
  };

  // Default options for `Collection#set`.
  var setOptions = {add: true, remove: true, merge: true};
  var addOptions = {add: true, remove: false};

  // Splices `insert` into `array` at index `at`.
  var splice = function(array, insert, at) {
    at = Math.min(Math.max(at, 0), array.length);
    var tail = Array(array.length - at);
    var length = insert.length;
    var i;
    for (i = 0; i < tail.length; i++) tail[i] = array[i + at];
    for (i = 0; i < length; i++) array[i + at] = insert[i];
    for (i = 0; i < tail.length; i++) array[i + length + at] = tail[i];
  };

  // Define the Collection's inheritable methods.
  _.extend(Collection.prototype, Events, {

    // The default model for a collection is just a **Backbone.Model**.
    // This should be overridden in most cases.
    model: Model,

    // Initialize is an empty function by default. Override it with your own
    // initialization logic.
    initialize: function(){},

    // The JSON representation of a Collection is an array of the
    // models' attributes.
    toJSON: function(options) {
      return this.map(function(model) { return model.toJSON(options); });
    },

    // Proxy `Backbone.sync` by default.
    sync: function() {
      return Backbone.sync.apply(this, arguments);
    },

    // Add a model, or list of models to the set. `models` may be Backbone
    // Models or raw JavaScript objects to be converted to Models, or any
    // combination of the two.
    add: function(models, options) {
      return this.set(models, _.extend({merge: false}, options, addOptions));
    },

    // Remove a model, or a list of models from the set.
    remove: function(models, options) {
      options = _.extend({}, options);
      var singular = !_.isArray(models);
      models = singular ? [models] : models.slice();
      var removed = this._removeModels(models, options);
      if (!options.silent && removed.length) {
        options.changes = {added: [], merged: [], removed: removed};
        this.trigger('update', this, options);
      }
      return singular ? removed[0] : removed;
    },

    // Update a collection by `set`-ing a new list of models, adding new ones,
    // removing models that are no longer present, and merging models that
    // already exist in the collection, as necessary. Similar to **Model#set**,
    // the core operation for updating the data contained by the collection.
    set: function(models, options) {
      if (models == null) return;

      options = _.extend({}, setOptions, options);
      if (options.parse && !this._isModel(models)) {
        models = this.parse(models, options) || [];
      }

      var singular = !_.isArray(models);
      models = singular ? [models] : models.slice();

      var at = options.at;
      if (at != null) at = +at;
      if (at > this.length) at = this.length;
      if (at < 0) at += this.length + 1;

      var set = [];
      var toAdd = [];
      var toMerge = [];
      var toRemove = [];
      var modelMap = {};

      var add = options.add;
      var merge = options.merge;
      var remove = options.remove;

      var sort = false;
      var sortable = this.comparator && at == null && options.sort !== false;
      var sortAttr = _.isString(this.comparator) ? this.comparator : null;

      // Turn bare objects into model references, and prevent invalid models
      // from being added.
      var model, i;
      for (i = 0; i < models.length; i++) {
        model = models[i];

        // If a duplicate is found, prevent it from being added and
        // optionally merge it into the existing model.
        var existing = this.get(model);
        if (existing) {
          if (merge && model !== existing) {
            var attrs = this._isModel(model) ? model.attributes : model;
            if (options.parse) attrs = existing.parse(attrs, options);
            existing.set(attrs, options);
            toMerge.push(existing);
            if (sortable && !sort) sort = existing.hasChanged(sortAttr);
          }
          if (!modelMap[existing.cid]) {
            modelMap[existing.cid] = true;
            set.push(existing);
          }
          models[i] = existing;

        // If this is a new, valid model, push it to the `toAdd` list.
        } else if (add) {
          model = models[i] = this._prepareModel(model, options);
          if (model) {
            toAdd.push(model);
            this._addReference(model, options);
            modelMap[model.cid] = true;
            set.push(model);
          }
        }
      }

      // Remove stale models.
      if (remove) {
        for (i = 0; i < this.length; i++) {
          model = this.models[i];
          if (!modelMap[model.cid]) toRemove.push(model);
        }
        if (toRemove.length) this._removeModels(toRemove, options);
      }

      // See if sorting is needed, update `length` and splice in new models.
      var orderChanged = false;
      var replace = !sortable && add && remove;
      if (set.length && replace) {
        orderChanged = this.length !== set.length || _.some(this.models, function(m, index) {
          return m !== set[index];
        });
        this.models.length = 0;
        splice(this.models, set, 0);
        this.length = this.models.length;
      } else if (toAdd.length) {
        if (sortable) sort = true;
        splice(this.models, toAdd, at == null ? this.length : at);
        this.length = this.models.length;
      }

      // Silently sort the collection if appropriate.
      if (sort) this.sort({silent: true});

      // Unless silenced, it's time to fire all appropriate add/sort/update events.
      if (!options.silent) {
        for (i = 0; i < toAdd.length; i++) {
          if (at != null) options.index = at + i;
          model = toAdd[i];
          model.trigger('add', model, this, options);
        }
        if (sort || orderChanged) this.trigger('sort', this, options);
        if (toAdd.length || toRemove.length || toMerge.length) {
          options.changes = {
            added: toAdd,
            removed: toRemove,
            merged: toMerge
          };
          this.trigger('update', this, options);
        }
      }

      // Return the added (or merged) model (or models).
      return singular ? models[0] : models;
    },

    // When you have more items than you want to add or remove individually,
    // you can reset the entire set with a new list of models, without firing
    // any granular `add` or `remove` events. Fires `reset` when finished.
    // Useful for bulk operations and optimizations.
    reset: function(models, options) {
      options = options ? _.clone(options) : {};
      for (var i = 0; i < this.models.length; i++) {
        this._removeReference(this.models[i], options);
      }
      options.previousModels = this.models;
      this._reset();
      models = this.add(models, _.extend({silent: true}, options));
      if (!options.silent) this.trigger('reset', this, options);
      return models;
    },

    // Add a model to the end of the collection.
    push: function(model, options) {
      return this.add(model, _.extend({at: this.length}, options));
    },

    // Remove a model from the end of the collection.
    pop: function(options) {
      var model = this.at(this.length - 1);
      return this.remove(model, options);
    },

    // Add a model to the beginning of the collection.
    unshift: function(model, options) {
      return this.add(model, _.extend({at: 0}, options));
    },

    // Remove a model from the beginning of the collection.
    shift: function(options) {
      var model = this.at(0);
      return this.remove(model, options);
    },

    // Slice out a sub-array of models from the collection.
    slice: function() {
      return slice.apply(this.models, arguments);
    },

    // Get a model from the set by id, cid, model object with id or cid
    // properties, or an attributes object that is transformed through modelId.
    get: function(obj) {
      if (obj == null) return void 0;
      return this._byId[obj] ||
        this._byId[this.modelId(obj.attributes || obj)] ||
        obj.cid && this._byId[obj.cid];
    },

    // Returns `true` if the model is in the collection.
    has: function(obj) {
      return this.get(obj) != null;
    },

    // Get the model at the given index.
    at: function(index) {
      if (index < 0) index += this.length;
      return this.models[index];
    },

    // Return models with matching attributes. Useful for simple cases of
    // `filter`.
    where: function(attrs, first) {
      return this[first ? 'find' : 'filter'](attrs);
    },

    // Return the first model with matching attributes. Useful for simple cases
    // of `find`.
    findWhere: function(attrs) {
      return this.where(attrs, true);
    },

    // Force the collection to re-sort itself. You don't need to call this under
    // normal circumstances, as the set will maintain sort order as each item
    // is added.
    sort: function(options) {
      var comparator = this.comparator;
      if (!comparator) throw new Error('Cannot sort a set without a comparator');
      options || (options = {});

      var length = comparator.length;
      if (_.isFunction(comparator)) comparator = _.bind(comparator, this);

      // Run sort based on type of `comparator`.
      if (length === 1 || _.isString(comparator)) {
        this.models = this.sortBy(comparator);
      } else {
        this.models.sort(comparator);
      }
      if (!options.silent) this.trigger('sort', this, options);
      return this;
    },

    // Pluck an attribute from each model in the collection.
    pluck: function(attr) {
      return this.map(attr + '');
    },

    // Fetch the default set of models for this collection, resetting the
    // collection when they arrive. If `reset: true` is passed, the response
    // data will be passed through the `reset` method instead of `set`.
    fetch: function(options) {
      options = _.extend({parse: true}, options);
      var success = options.success;
      var collection = this;
      options.success = function(resp) {
        var method = options.reset ? 'reset' : 'set';
        collection[method](resp, options);
        if (success) success.call(options.context, collection, resp, options);
        collection.trigger('sync', collection, resp, options);
      };
      wrapError(this, options);
      return this.sync('read', this, options);
    },

    // Create a new instance of a model in this collection. Add the model to the
    // collection immediately, unless `wait: true` is passed, in which case we
    // wait for the server to agree.
    create: function(model, options) {
      options = options ? _.clone(options) : {};
      var wait = options.wait;
      model = this._prepareModel(model, options);
      if (!model) return false;
      if (!wait) this.add(model, options);
      var collection = this;
      var success = options.success;
      options.success = function(m, resp, callbackOpts) {
        if (wait) collection.add(m, callbackOpts);
        if (success) success.call(callbackOpts.context, m, resp, callbackOpts);
      };
      model.save(null, options);
      return model;
    },

    // **parse** converts a response into a list of models to be added to the
    // collection. The default implementation is just to pass it through.
    parse: function(resp, options) {
      return resp;
    },

    // Create a new collection with an identical list of models as this one.
    clone: function() {
      return new this.constructor(this.models, {
        model: this.model,
        comparator: this.comparator
      });
    },

    // Define how to uniquely identify models in the collection.
    modelId: function(attrs) {
      return attrs[this.model.prototype.idAttribute || 'id'];
    },

    // Private method to reset all internal state. Called when the collection
    // is first initialized or reset.
    _reset: function() {
      this.length = 0;
      this.models = [];
      this._byId  = {};
    },

    // Prepare a hash of attributes (or other model) to be added to this
    // collection.
    _prepareModel: function(attrs, options) {
      if (this._isModel(attrs)) {
        if (!attrs.collection) attrs.collection = this;
        return attrs;
      }
      options = options ? _.clone(options) : {};
      options.collection = this;
      var model = new this.model(attrs, options);
      if (!model.validationError) return model;
      this.trigger('invalid', this, model.validationError, options);
      return false;
    },

    // Internal method called by both remove and set.
    _removeModels: function(models, options) {
      var removed = [];
      for (var i = 0; i < models.length; i++) {
        var model = this.get(models[i]);
        if (!model) continue;

        var index = this.indexOf(model);
        this.models.splice(index, 1);
        this.length--;

        // Remove references before triggering 'remove' event to prevent an
        // infinite loop. #3693
        delete this._byId[model.cid];
        var id = this.modelId(model.attributes);
        if (id != null) delete this._byId[id];

        if (!options.silent) {
          options.index = index;
          model.trigger('remove', model, this, options);
        }

        removed.push(model);
        this._removeReference(model, options);
      }
      return removed;
    },

    // Method for checking whether an object should be considered a model for
    // the purposes of adding to the collection.
    _isModel: function(model) {
      return model instanceof Model;
    },

    // Internal method to create a model's ties to a collection.
    _addReference: function(model, options) {
      this._byId[model.cid] = model;
      var id = this.modelId(model.attributes);
      if (id != null) this._byId[id] = model;
      model.on('all', this._onModelEvent, this);
    },

    // Internal method to sever a model's ties to a collection.
    _removeReference: function(model, options) {
      delete this._byId[model.cid];
      var id = this.modelId(model.attributes);
      if (id != null) delete this._byId[id];
      if (this === model.collection) delete model.collection;
      model.off('all', this._onModelEvent, this);
    },

    // Internal method called every time a model in the set fires an event.
    // Sets need to update their indexes when models change ids. All other
    // events simply proxy through. "add" and "remove" events that originate
    // in other collections are ignored.
    _onModelEvent: function(event, model, collection, options) {
      if (model) {
        if ((event === 'add' || event === 'remove') && collection !== this) return;
        if (event === 'destroy') this.remove(model, options);
        if (event === 'change') {
          var prevId = this.modelId(model.previousAttributes());
          var id = this.modelId(model.attributes);
          if (prevId !== id) {
            if (prevId != null) delete this._byId[prevId];
            if (id != null) this._byId[id] = model;
          }
        }
      }
      this.trigger.apply(this, arguments);
    }

  });

  // Underscore methods that we want to implement on the Collection.
  // 90% of the core usefulness of Backbone Collections is actually implemented
  // right here:
  var collectionMethods = {forEach: 3, each: 3, map: 3, collect: 3, reduce: 0,
      foldl: 0, inject: 0, reduceRight: 0, foldr: 0, find: 3, detect: 3, filter: 3,
      select: 3, reject: 3, every: 3, all: 3, some: 3, any: 3, include: 3, includes: 3,
      contains: 3, invoke: 0, max: 3, min: 3, toArray: 1, size: 1, first: 3,
      head: 3, take: 3, initial: 3, rest: 3, tail: 3, drop: 3, last: 3,
      without: 0, difference: 0, indexOf: 3, shuffle: 1, lastIndexOf: 3,
      isEmpty: 1, chain: 1, sample: 3, partition: 3, groupBy: 3, countBy: 3,
      sortBy: 3, indexBy: 3, findIndex: 3, findLastIndex: 3};

  // Mix in each Underscore method as a proxy to `Collection#models`.
  addUnderscoreMethods(Collection, collectionMethods, 'models');

  // Backbone.View
  // -------------

  // Backbone Views are almost more convention than they are actual code. A View
  // is simply a JavaScript object that represents a logical chunk of UI in the
  // DOM. This might be a single item, an entire list, a sidebar or panel, or
  // even the surrounding frame which wraps your whole app. Defining a chunk of
  // UI as a **View** allows you to define your DOM events declaratively, without
  // having to worry about render order ... and makes it easy for the view to
  // react to specific changes in the state of your models.

  // Creating a Backbone.View creates its initial element outside of the DOM,
  // if an existing element is not provided...
  var View = Backbone.View = function(options) {
    this.cid = _.uniqueId('view');
    _.extend(this, _.pick(options, viewOptions));
    this._ensureElement();
    this.initialize.apply(this, arguments);
  };

  // Cached regex to split keys for `delegate`.
  var delegateEventSplitter = /^(\S+)\s*(.*)$/;

  // List of view options to be set as properties.
  var viewOptions = ['model', 'collection', 'el', 'id', 'attributes', 'className', 'tagName', 'events'];

  // Set up all inheritable **Backbone.View** properties and methods.
  _.extend(View.prototype, Events, {

    // The default `tagName` of a View's element is `"div"`.
    tagName: 'div',

    // jQuery delegate for element lookup, scoped to DOM elements within the
    // current view. This should be preferred to global lookups where possible.
    $: function(selector) {
      return this.$el.find(selector);
    },

    // Initialize is an empty function by default. Override it with your own
    // initialization logic.
    initialize: function(){},

    // **render** is the core function that your view should override, in order
    // to populate its element (`this.el`), with the appropriate HTML. The
    // convention is for **render** to always return `this`.
    render: function() {
      return this;
    },

    // Remove this view by taking the element out of the DOM, and removing any
    // applicable Backbone.Events listeners.
    remove: function() {
      this._removeElement();
      this.stopListening();
      return this;
    },

    // Remove this view's element from the document and all event listeners
    // attached to it. Exposed for subclasses using an alternative DOM
    // manipulation API.
    _removeElement: function() {
      this.$el.remove();
    },

    // Change the view's element (`this.el` property) and re-delegate the
    // view's events on the new element.
    setElement: function(element) {
      this.undelegateEvents();
      this._setElement(element);
      this.delegateEvents();
      return this;
    },

    // Creates the `this.el` and `this.$el` references for this view using the
    // given `el`. `el` can be a CSS selector or an HTML string, a jQuery
    // context or an element. Subclasses can override this to utilize an
    // alternative DOM manipulation API and are only required to set the
    // `this.el` property.
    _setElement: function(el) {
      this.$el = el instanceof Backbone.$ ? el : Backbone.$(el);
      this.el = this.$el[0];
    },

    // Set callbacks, where `this.events` is a hash of
    //
    // *{"event selector": "callback"}*
    //
    //     {
    //       'mousedown .title':  'edit',
    //       'click .button':     'save',
    //       'click .open':       function(e) { ... }
    //     }
    //
    // pairs. Callbacks will be bound to the view, with `this` set properly.
    // Uses event delegation for efficiency.
    // Omitting the selector binds the event to `this.el`.
    delegateEvents: function(events) {
      events || (events = _.result(this, 'events'));
      if (!events) return this;
      this.undelegateEvents();
      for (var key in events) {
        var method = events[key];
        if (!_.isFunction(method)) method = this[method];
        if (!method) continue;
        var match = key.match(delegateEventSplitter);
        this.delegate(match[1], match[2], _.bind(method, this));
      }
      return this;
    },

    // Add a single event listener to the view's element (or a child element
    // using `selector`). This only works for delegate-able events: not `focus`,
    // `blur`, and not `change`, `submit`, and `reset` in Internet Explorer.
    delegate: function(eventName, selector, listener) {
      this.$el.on(eventName + '.delegateEvents' + this.cid, selector, listener);
      return this;
    },

    // Clears all callbacks previously bound to the view by `delegateEvents`.
    // You usually don't need to use this, but may wish to if you have multiple
    // Backbone views attached to the same DOM element.
    undelegateEvents: function() {
      if (this.$el) this.$el.off('.delegateEvents' + this.cid);
      return this;
    },

    // A finer-grained `undelegateEvents` for removing a single delegated event.
    // `selector` and `listener` are both optional.
    undelegate: function(eventName, selector, listener) {
      this.$el.off(eventName + '.delegateEvents' + this.cid, selector, listener);
      return this;
    },

    // Produces a DOM element to be assigned to your view. Exposed for
    // subclasses using an alternative DOM manipulation API.
    _createElement: function(tagName) {
      return document.createElement(tagName);
    },

    // Ensure that the View has a DOM element to render into.
    // If `this.el` is a string, pass it through `$()`, take the first
    // matching element, and re-assign it to `el`. Otherwise, create
    // an element from the `id`, `className` and `tagName` properties.
    _ensureElement: function() {
      if (!this.el) {
        var attrs = _.extend({}, _.result(this, 'attributes'));
        if (this.id) attrs.id = _.result(this, 'id');
        if (this.className) attrs['class'] = _.result(this, 'className');
        this.setElement(this._createElement(_.result(this, 'tagName')));
        this._setAttributes(attrs);
      } else {
        this.setElement(_.result(this, 'el'));
      }
    },

    // Set attributes from a hash on this view's element.  Exposed for
    // subclasses using an alternative DOM manipulation API.
    _setAttributes: function(attributes) {
      this.$el.attr(attributes);
    }

  });

  // Backbone.sync
  // -------------

  // Override this function to change the manner in which Backbone persists
  // models to the server. You will be passed the type of request, and the
  // model in question. By default, makes a RESTful Ajax request
  // to the model's `url()`. Some possible customizations could be:
  //
  // * Use `setTimeout` to batch rapid-fire updates into a single request.
  // * Send up the models as XML instead of JSON.
  // * Persist models via WebSockets instead of Ajax.
  //
  // Turn on `Backbone.emulateHTTP` in order to send `PUT` and `DELETE` requests
  // as `POST`, with a `_method` parameter containing the true HTTP method,
  // as well as all requests with the body as `application/x-www-form-urlencoded`
  // instead of `application/json` with the model in a param named `model`.
  // Useful when interfacing with server-side languages like **PHP** that make
  // it difficult to read the body of `PUT` requests.
  Backbone.sync = function(method, model, options) {
    var type = methodMap[method];

    // Default options, unless specified.
    _.defaults(options || (options = {}), {
      emulateHTTP: Backbone.emulateHTTP,
      emulateJSON: Backbone.emulateJSON
    });

    // Default JSON-request options.
    var params = {type: type, dataType: 'json'};

    // Ensure that we have a URL.
    if (!options.url) {
      params.url = _.result(model, 'url') || urlError();
    }

    // Ensure that we have the appropriate request data.
    if (options.data == null && model && (method === 'create' || method === 'update' || method === 'patch')) {
      params.contentType = 'application/json';
      params.data = JSON.stringify(options.attrs || model.toJSON(options));
    }

    // For older servers, emulate JSON by encoding the request into an HTML-form.
    if (options.emulateJSON) {
      params.contentType = 'application/x-www-form-urlencoded';
      params.data = params.data ? {model: params.data} : {};
    }

    // For older servers, emulate HTTP by mimicking the HTTP method with `_method`
    // And an `X-HTTP-Method-Override` header.
    if (options.emulateHTTP && (type === 'PUT' || type === 'DELETE' || type === 'PATCH')) {
      params.type = 'POST';
      if (options.emulateJSON) params.data._method = type;
      var beforeSend = options.beforeSend;
      options.beforeSend = function(xhr) {
        xhr.setRequestHeader('X-HTTP-Method-Override', type);
        if (beforeSend) return beforeSend.apply(this, arguments);
      };
    }

    // Don't process data on a non-GET request.
    if (params.type !== 'GET' && !options.emulateJSON) {
      params.processData = false;
    }

    // Pass along `textStatus` and `errorThrown` from jQuery.
    var error = options.error;
    options.error = function(xhr, textStatus, errorThrown) {
      options.textStatus = textStatus;
      options.errorThrown = errorThrown;
      if (error) error.call(options.context, xhr, textStatus, errorThrown);
    };

    // Make the request, allowing the user to override any Ajax options.
    var xhr = options.xhr = Backbone.ajax(_.extend(params, options));
    model.trigger('request', model, xhr, options);
    return xhr;
  };

  // Map from CRUD to HTTP for our default `Backbone.sync` implementation.
  var methodMap = {
    'create': 'POST',
    'update': 'PUT',
    'patch': 'PATCH',
    'delete': 'DELETE',
    'read': 'GET'
  };

  // Set the default implementation of `Backbone.ajax` to proxy through to `$`.
  // Override this if you'd like to use a different library.
  Backbone.ajax = function() {
    return Backbone.$.ajax.apply(Backbone.$, arguments);
  };

  // Backbone.Router
  // ---------------

  // Routers map faux-URLs to actions, and fire events when routes are
  // matched. Creating a new one sets its `routes` hash, if not set statically.
  var Router = Backbone.Router = function(options) {
    options || (options = {});
    if (options.routes) this.routes = options.routes;
    this._bindRoutes();
    this.initialize.apply(this, arguments);
  };

  // Cached regular expressions for matching named param parts and splatted
  // parts of route strings.
  var optionalParam = /\((.*?)\)/g;
  var namedParam    = /(\(\?)?:\w+/g;
  var splatParam    = /\*\w+/g;
  var escapeRegExp  = /[\-{}\[\]+?.,\\\^$|#\s]/g;

  // Set up all inheritable **Backbone.Router** properties and methods.
  _.extend(Router.prototype, Events, {

    // Initialize is an empty function by default. Override it with your own
    // initialization logic.
    initialize: function(){},

    // Manually bind a single named route to a callback. For example:
    //
    //     this.route('search/:query/p:num', 'search', function(query, num) {
    //       ...
    //     });
    //
    route: function(route, name, callback) {
      if (!_.isRegExp(route)) route = this._routeToRegExp(route);
      if (_.isFunction(name)) {
        callback = name;
        name = '';
      }
      if (!callback) callback = this[name];
      var router = this;
      Backbone.history.route(route, function(fragment) {
        var args = router._extractParameters(route, fragment);
        if (router.execute(callback, args, name) !== false) {
          router.trigger.apply(router, ['route:' + name].concat(args));
          router.trigger('route', name, args);
          Backbone.history.trigger('route', router, name, args);
        }
      });
      return this;
    },

    // Execute a route handler with the provided parameters.  This is an
    // excellent place to do pre-route setup or post-route cleanup.
    execute: function(callback, args, name) {
      if (callback) callback.apply(this, args);
    },

    // Simple proxy to `Backbone.history` to save a fragment into the history.
    navigate: function(fragment, options) {
      Backbone.history.navigate(fragment, options);
      return this;
    },

    // Bind all defined routes to `Backbone.history`. We have to reverse the
    // order of the routes here to support behavior where the most general
    // routes can be defined at the bottom of the route map.
    _bindRoutes: function() {
      if (!this.routes) return;
      this.routes = _.result(this, 'routes');
      var route, routes = _.keys(this.routes);
      while ((route = routes.pop()) != null) {
        this.route(route, this.routes[route]);
      }
    },

    // Convert a route string into a regular expression, suitable for matching
    // against the current location hash.
    _routeToRegExp: function(route) {
      route = route.replace(escapeRegExp, '\\$&')
                   .replace(optionalParam, '(?:$1)?')
                   .replace(namedParam, function(match, optional) {
                     return optional ? match : '([^/?]+)';
                   })
                   .replace(splatParam, '([^?]*?)');
      return new RegExp('^' + route + '(?:\\?([\\s\\S]*))?$');
    },

    // Given a route, and a URL fragment that it matches, return the array of
    // extracted decoded parameters. Empty or unmatched parameters will be
    // treated as `null` to normalize cross-browser behavior.
    _extractParameters: function(route, fragment) {
      var params = route.exec(fragment).slice(1);
      return _.map(params, function(param, i) {
        // Don't decode the search params.
        if (i === params.length - 1) return param || null;
        return param ? decodeURIComponent(param) : null;
      });
    }

  });

  // Backbone.History
  // ----------------

  // Handles cross-browser history management, based on either
  // [pushState](http://diveintohtml5.info/history.html) and real URLs, or
  // [onhashchange](https://developer.mozilla.org/en-US/docs/DOM/window.onhashchange)
  // and URL fragments. If the browser supports neither (old IE, natch),
  // falls back to polling.
  var History = Backbone.History = function() {
    this.handlers = [];
    this.checkUrl = _.bind(this.checkUrl, this);

    // Ensure that `History` can be used outside of the browser.
    if (typeof window !== 'undefined') {
      this.location = window.location;
      this.history = window.history;
    }
  };

  // Cached regex for stripping a leading hash/slash and trailing space.
  var routeStripper = /^[#\/]|\s+$/g;

  // Cached regex for stripping leading and trailing slashes.
  var rootStripper = /^\/+|\/+$/g;

  // Cached regex for stripping urls of hash.
  var pathStripper = /#.*$/;

  // Has the history handling already been started?
  History.started = false;

  // Set up all inheritable **Backbone.History** properties and methods.
  _.extend(History.prototype, Events, {

    // The default interval to poll for hash changes, if necessary, is
    // twenty times a second.
    interval: 50,

    // Are we at the app root?
    atRoot: function() {
      var path = this.location.pathname.replace(/[^\/]$/, '$&/');
      return path === this.root && !this.getSearch();
    },

    // Does the pathname match the root?
    matchRoot: function() {
      var path = this.decodeFragment(this.location.pathname);
      var rootPath = path.slice(0, this.root.length - 1) + '/';
      return rootPath === this.root;
    },

    // Unicode characters in `location.pathname` are percent encoded so they're
    // decoded for comparison. `%25` should not be decoded since it may be part
    // of an encoded parameter.
    decodeFragment: function(fragment) {
      return decodeURI(fragment.replace(/%25/g, '%2525'));
    },

    // In IE6, the hash fragment and search params are incorrect if the
    // fragment contains `?`.
    getSearch: function() {
      var match = this.location.href.replace(/#.*/, '').match(/\?.+/);
      return match ? match[0] : '';
    },

    // Gets the true hash value. Cannot use location.hash directly due to bug
    // in Firefox where location.hash will always be decoded.
    getHash: function(window) {
      var match = (window || this).location.href.match(/#(.*)$/);
      return match ? match[1] : '';
    },

    // Get the pathname and search params, without the root.
    getPath: function() {
      var path = this.decodeFragment(
        this.location.pathname + this.getSearch()
      ).slice(this.root.length - 1);
      return path.charAt(0) === '/' ? path.slice(1) : path;
    },

    // Get the cross-browser normalized URL fragment from the path or hash.
    getFragment: function(fragment) {
      if (fragment == null) {
        if (this._usePushState || !this._wantsHashChange) {
          fragment = this.getPath();
        } else {
          fragment = this.getHash();
        }
      }
      return fragment.replace(routeStripper, '');
    },

    // Start the hash change handling, returning `true` if the current URL matches
    // an existing route, and `false` otherwise.
    start: function(options) {
      if (History.started) throw new Error('Backbone.history has already been started');
      History.started = true;

      // Figure out the initial configuration. Do we need an iframe?
      // Is pushState desired ... is it available?
      this.options          = _.extend({root: '/'}, this.options, options);
      this.root             = this.options.root;
      this._wantsHashChange = this.options.hashChange !== false;
      this._hasHashChange   = 'onhashchange' in window && (document.documentMode === void 0 || document.documentMode > 7);
      this._useHashChange   = this._wantsHashChange && this._hasHashChange;
      this._wantsPushState  = !!this.options.pushState;
      this._hasPushState    = !!(this.history && this.history.pushState);
      this._usePushState    = this._wantsPushState && this._hasPushState;
      this.fragment         = this.getFragment();

      // Normalize root to always include a leading and trailing slash.
      this.root = ('/' + this.root + '/').replace(rootStripper, '/');

      // Transition from hashChange to pushState or vice versa if both are
      // requested.
      if (this._wantsHashChange && this._wantsPushState) {

        // If we've started off with a route from a `pushState`-enabled
        // browser, but we're currently in a browser that doesn't support it...
        if (!this._hasPushState && !this.atRoot()) {
          var rootPath = this.root.slice(0, -1) || '/';
          this.location.replace(rootPath + '#' + this.getPath());
          // Return immediately as browser will do redirect to new url
          return true;

        // Or if we've started out with a hash-based route, but we're currently
        // in a browser where it could be `pushState`-based instead...
        } else if (this._hasPushState && this.atRoot()) {
          this.navigate(this.getHash(), {replace: true});
        }

      }

      // Proxy an iframe to handle location events if the browser doesn't
      // support the `hashchange` event, HTML5 history, or the user wants
      // `hashChange` but not `pushState`.
      if (!this._hasHashChange && this._wantsHashChange && !this._usePushState) {
        this.iframe = document.createElement('iframe');
        this.iframe.src = 'javascript:0';
        this.iframe.style.display = 'none';
        this.iframe.tabIndex = -1;
        var body = document.body;
        // Using `appendChild` will throw on IE < 9 if the document is not ready.
        var iWindow = body.insertBefore(this.iframe, body.firstChild).contentWindow;
        iWindow.document.open();
        iWindow.document.close();
        iWindow.location.hash = '#' + this.fragment;
      }

      // Add a cross-platform `addEventListener` shim for older browsers.
      var addEventListener = window.addEventListener || function(eventName, listener) {
        return attachEvent('on' + eventName, listener);
      };

      // Depending on whether we're using pushState or hashes, and whether
      // 'onhashchange' is supported, determine how we check the URL state.
      if (this._usePushState) {
        addEventListener('popstate', this.checkUrl, false);
      } else if (this._useHashChange && !this.iframe) {
        addEventListener('hashchange', this.checkUrl, false);
      } else if (this._wantsHashChange) {
        this._checkUrlInterval = setInterval(this.checkUrl, this.interval);
      }

      if (!this.options.silent) return this.loadUrl();
    },

    // Disable Backbone.history, perhaps temporarily. Not useful in a real app,
    // but possibly useful for unit testing Routers.
    stop: function() {
      // Add a cross-platform `removeEventListener` shim for older browsers.
      var removeEventListener = window.removeEventListener || function(eventName, listener) {
        return detachEvent('on' + eventName, listener);
      };

      // Remove window listeners.
      if (this._usePushState) {
        removeEventListener('popstate', this.checkUrl, false);
      } else if (this._useHashChange && !this.iframe) {
        removeEventListener('hashchange', this.checkUrl, false);
      }

      // Clean up the iframe if necessary.
      if (this.iframe) {
        document.body.removeChild(this.iframe);
        this.iframe = null;
      }

      // Some environments will throw when clearing an undefined interval.
      if (this._checkUrlInterval) clearInterval(this._checkUrlInterval);
      History.started = false;
    },

    // Add a route to be tested when the fragment changes. Routes added later
    // may override previous routes.
    route: function(route, callback) {
      this.handlers.unshift({route: route, callback: callback});
    },

    // Checks the current URL to see if it has changed, and if it has,
    // calls `loadUrl`, normalizing across the hidden iframe.
    checkUrl: function(e) {
      var current = this.getFragment();

      // If the user pressed the back button, the iframe's hash will have
      // changed and we should use that for comparison.
      if (current === this.fragment && this.iframe) {
        current = this.getHash(this.iframe.contentWindow);
      }

      if (current === this.fragment) return false;
      if (this.iframe) this.navigate(current);
      this.loadUrl();
    },

    // Attempt to load the current URL fragment. If a route succeeds with a
    // match, returns `true`. If no defined routes matches the fragment,
    // returns `false`.
    loadUrl: function(fragment) {
      // If the root doesn't match, no routes can match either.
      if (!this.matchRoot()) return false;
      fragment = this.fragment = this.getFragment(fragment);
      return _.some(this.handlers, function(handler) {
        if (handler.route.test(fragment)) {
          handler.callback(fragment);
          return true;
        }
      });
    },

    // Save a fragment into the hash history, or replace the URL state if the
    // 'replace' option is passed. You are responsible for properly URL-encoding
    // the fragment in advance.
    //
    // The options object can contain `trigger: true` if you wish to have the
    // route callback be fired (not usually desirable), or `replace: true`, if
    // you wish to modify the current URL without adding an entry to the history.
    navigate: function(fragment, options) {
      if (!History.started) return false;
      if (!options || options === true) options = {trigger: !!options};

      // Normalize the fragment.
      fragment = this.getFragment(fragment || '');

      // Don't include a trailing slash on the root.
      var rootPath = this.root;
      if (fragment === '' || fragment.charAt(0) === '?') {
        rootPath = rootPath.slice(0, -1) || '/';
      }
      var url = rootPath + fragment;

      // Strip the hash and decode for matching.
      fragment = this.decodeFragment(fragment.replace(pathStripper, ''));

      if (this.fragment === fragment) return;
      this.fragment = fragment;

      // If pushState is available, we use it to set the fragment as a real URL.
      if (this._usePushState) {
        this.history[options.replace ? 'replaceState' : 'pushState']({}, document.title, url);

      // If hash changes haven't been explicitly disabled, update the hash
      // fragment to store history.
      } else if (this._wantsHashChange) {
        this._updateHash(this.location, fragment, options.replace);
        if (this.iframe && fragment !== this.getHash(this.iframe.contentWindow)) {
          var iWindow = this.iframe.contentWindow;

          // Opening and closing the iframe tricks IE7 and earlier to push a
          // history entry on hash-tag change.  When replace is true, we don't
          // want this.
          if (!options.replace) {
            iWindow.document.open();
            iWindow.document.close();
          }

          this._updateHash(iWindow.location, fragment, options.replace);
        }

      // If you've told us that you explicitly don't want fallback hashchange-
      // based history, then `navigate` becomes a page refresh.
      } else {
        return this.location.assign(url);
      }
      if (options.trigger) return this.loadUrl(fragment);
    },

    // Update the hash location, either replacing the current entry, or adding
    // a new one to the browser history.
    _updateHash: function(location, fragment, replace) {
      if (replace) {
        var href = location.href.replace(/(javascript:|#).*$/, '');
        location.replace(href + '#' + fragment);
      } else {
        // Some browsers require that `hash` contains a leading #.
        location.hash = '#' + fragment;
      }
    }

  });

  // Create the default Backbone.history.
  Backbone.history = new History;

  // Helpers
  // -------

  // Helper function to correctly set up the prototype chain for subclasses.
  // Similar to `goog.inherits`, but uses a hash of prototype properties and
  // class properties to be extended.
  var extend = function(protoProps, staticProps) {
    var parent = this;
    var child;

    // The constructor function for the new subclass is either defined by you
    // (the "constructor" property in your `extend` definition), or defaulted
    // by us to simply call the parent constructor.
    if (protoProps && _.has(protoProps, 'constructor')) {
      child = protoProps.constructor;
    } else {
      child = function(){ return parent.apply(this, arguments); };
    }

    // Add static properties to the constructor function, if supplied.
    _.extend(child, parent, staticProps);

    // Set the prototype chain to inherit from `parent`, without calling
    // `parent`'s constructor function and add the prototype properties.
    child.prototype = _.create(parent.prototype, protoProps);
    child.prototype.constructor = child;

    // Set a convenience property in case the parent's prototype is needed
    // later.
    child.__super__ = parent.prototype;

    return child;
  };

  // Set up inheritance for the model, collection, router, view and history.
  Model.extend = Collection.extend = Router.extend = View.extend = History.extend = extend;

  // Throw an error when a URL is needed, and none is supplied.
  var urlError = function() {
    throw new Error('A "url" property or function must be specified');
  };

  // Wrap an optional error callback with a fallback error event.
  var wrapError = function(model, options) {
    var error = options.error;
    options.error = function(resp) {
      if (error) error.call(options.context, model, resp, options);
      model.trigger('error', model, resp, options);
    };
  };

  return Backbone;
});

}).call(this,typeof global !== "undefined" ? global : typeof self !== "undefined" ? self : typeof window !== "undefined" ? window : {})
},{"underscore":47}],5:[function(require,module,exports){

/**
 * Expose `Backoff`.
 */

module.exports = Backoff;

/**
 * Initialize backoff timer with `opts`.
 *
 * - `min` initial timeout in milliseconds [100]
 * - `max` max timeout [10000]
 * - `jitter` [0]
 * - `factor` [2]
 *
 * @param {Object} opts
 * @api public
 */

function Backoff(opts) {
  opts = opts || {};
  this.ms = opts.min || 100;
  this.max = opts.max || 10000;
  this.factor = opts.factor || 2;
  this.jitter = opts.jitter > 0 && opts.jitter <= 1 ? opts.jitter : 0;
  this.attempts = 0;
}

/**
 * Return the backoff duration.
 *
 * @return {Number}
 * @api public
 */

Backoff.prototype.duration = function(){
  var ms = this.ms * Math.pow(this.factor, this.attempts++);
  if (this.jitter) {
    var rand =  Math.random();
    var deviation = Math.floor(rand * this.jitter * ms);
    ms = (Math.floor(rand * 10) & 1) == 0  ? ms - deviation : ms + deviation;
  }
  return Math.min(ms, this.max) | 0;
};

/**
 * Reset the number of attempts.
 *
 * @api public
 */

Backoff.prototype.reset = function(){
  this.attempts = 0;
};

/**
 * Set the minimum duration
 *
 * @api public
 */

Backoff.prototype.setMin = function(min){
  this.ms = min;
};

/**
 * Set the maximum duration
 *
 * @api public
 */

Backoff.prototype.setMax = function(max){
  this.max = max;
};

/**
 * Set the jitter
 *
 * @api public
 */

Backoff.prototype.setJitter = function(jitter){
  this.jitter = jitter;
};


},{}],6:[function(require,module,exports){
/*
 * base64-arraybuffer
 * https://github.com/niklasvh/base64-arraybuffer
 *
 * Copyright (c) 2012 Niklas von Hertzen
 * Licensed under the MIT license.
 */
(function(){
  "use strict";

  var chars = "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789+/";

  // Use a lookup table to find the index.
  var lookup = new Uint8Array(256);
  for (var i = 0; i < chars.length; i++) {
    lookup[chars.charCodeAt(i)] = i;
  }

  exports.encode = function(arraybuffer) {
    var bytes = new Uint8Array(arraybuffer),
    i, len = bytes.length, base64 = "";

    for (i = 0; i < len; i+=3) {
      base64 += chars[bytes[i] >> 2];
      base64 += chars[((bytes[i] & 3) << 4) | (bytes[i + 1] >> 4)];
      base64 += chars[((bytes[i + 1] & 15) << 2) | (bytes[i + 2] >> 6)];
      base64 += chars[bytes[i + 2] & 63];
    }

    if ((len % 3) === 2) {
      base64 = base64.substring(0, base64.length - 1) + "=";
    } else if (len % 3 === 1) {
      base64 = base64.substring(0, base64.length - 2) + "==";
    }

    return base64;
  };

  exports.decode =  function(base64) {
    var bufferLength = base64.length * 0.75,
    len = base64.length, i, p = 0,
    encoded1, encoded2, encoded3, encoded4;

    if (base64[base64.length - 1] === "=") {
      bufferLength--;
      if (base64[base64.length - 2] === "=") {
        bufferLength--;
      }
    }

    var arraybuffer = new ArrayBuffer(bufferLength),
    bytes = new Uint8Array(arraybuffer);

    for (i = 0; i < len; i+=4) {
      encoded1 = lookup[base64.charCodeAt(i)];
      encoded2 = lookup[base64.charCodeAt(i+1)];
      encoded3 = lookup[base64.charCodeAt(i+2)];
      encoded4 = lookup[base64.charCodeAt(i+3)];

      bytes[p++] = (encoded1 << 2) | (encoded2 >> 4);
      bytes[p++] = ((encoded2 & 15) << 4) | (encoded3 >> 2);
      bytes[p++] = ((encoded3 & 3) << 6) | (encoded4 & 63);
    }

    return arraybuffer;
  };
})();

},{}],7:[function(require,module,exports){
(function (global){
/**
 * Create a blob builder even when vendor prefixes exist
 */

var BlobBuilder = global.BlobBuilder
  || global.WebKitBlobBuilder
  || global.MSBlobBuilder
  || global.MozBlobBuilder;

/**
 * Check if Blob constructor is supported
 */

var blobSupported = (function() {
  try {
    var a = new Blob(['hi']);
    return a.size === 2;
  } catch(e) {
    return false;
  }
})();

/**
 * Check if Blob constructor supports ArrayBufferViews
 * Fails in Safari 6, so we need to map to ArrayBuffers there.
 */

var blobSupportsArrayBufferView = blobSupported && (function() {
  try {
    var b = new Blob([new Uint8Array([1,2])]);
    return b.size === 2;
  } catch(e) {
    return false;
  }
})();

/**
 * Check if BlobBuilder is supported
 */

var blobBuilderSupported = BlobBuilder
  && BlobBuilder.prototype.append
  && BlobBuilder.prototype.getBlob;

/**
 * Helper function that maps ArrayBufferViews to ArrayBuffers
 * Used by BlobBuilder constructor and old browsers that didn't
 * support it in the Blob constructor.
 */

function mapArrayBufferViews(ary) {
  for (var i = 0; i < ary.length; i++) {
    var chunk = ary[i];
    if (chunk.buffer instanceof ArrayBuffer) {
      var buf = chunk.buffer;

      // if this is a subarray, make a copy so we only
      // include the subarray region from the underlying buffer
      if (chunk.byteLength !== buf.byteLength) {
        var copy = new Uint8Array(chunk.byteLength);
        copy.set(new Uint8Array(buf, chunk.byteOffset, chunk.byteLength));
        buf = copy.buffer;
      }

      ary[i] = buf;
    }
  }
}

function BlobBuilderConstructor(ary, options) {
  options = options || {};

  var bb = new BlobBuilder();
  mapArrayBufferViews(ary);

  for (var i = 0; i < ary.length; i++) {
    bb.append(ary[i]);
  }

  return (options.type) ? bb.getBlob(options.type) : bb.getBlob();
};

function BlobConstructor(ary, options) {
  mapArrayBufferViews(ary);
  return new Blob(ary, options || {});
};

module.exports = (function() {
  if (blobSupported) {
    return blobSupportsArrayBufferView ? global.Blob : BlobConstructor;
  } else if (blobBuilderSupported) {
    return BlobBuilderConstructor;
  } else {
    return undefined;
  }
})();

}).call(this,typeof global !== "undefined" ? global : typeof self !== "undefined" ? self : typeof window !== "undefined" ? window : {})
},{}],8:[function(require,module,exports){

},{}],9:[function(require,module,exports){
/**
 * Slice reference.
 */

var slice = [].slice;

/**
 * Bind `obj` to `fn`.
 *
 * @param {Object} obj
 * @param {Function|String} fn or string
 * @return {Function}
 * @api public
 */

module.exports = function(obj, fn){
  if ('string' == typeof fn) fn = obj[fn];
  if ('function' != typeof fn) throw new Error('bind() requires a function');
  var args = slice.call(arguments, 2);
  return function(){
    return fn.apply(obj, args.concat(slice.call(arguments)));
  }
};

},{}],10:[function(require,module,exports){

/**
 * Expose `Emitter`.
 */

if (typeof module !== 'undefined') {
  module.exports = Emitter;
}

/**
 * Initialize a new `Emitter`.
 *
 * @api public
 */

function Emitter(obj) {
  if (obj) return mixin(obj);
};

/**
 * Mixin the emitter properties.
 *
 * @param {Object} obj
 * @return {Object}
 * @api private
 */

function mixin(obj) {
  for (var key in Emitter.prototype) {
    obj[key] = Emitter.prototype[key];
  }
  return obj;
}

/**
 * Listen on the given `event` with `fn`.
 *
 * @param {String} event
 * @param {Function} fn
 * @return {Emitter}
 * @api public
 */

Emitter.prototype.on =
Emitter.prototype.addEventListener = function(event, fn){
  this._callbacks = this._callbacks || {};
  (this._callbacks['$' + event] = this._callbacks['$' + event] || [])
    .push(fn);
  return this;
};

/**
 * Adds an `event` listener that will be invoked a single
 * time then automatically removed.
 *
 * @param {String} event
 * @param {Function} fn
 * @return {Emitter}
 * @api public
 */

Emitter.prototype.once = function(event, fn){
  function on() {
    this.off(event, on);
    fn.apply(this, arguments);
  }

  on.fn = fn;
  this.on(event, on);
  return this;
};

/**
 * Remove the given callback for `event` or all
 * registered callbacks.
 *
 * @param {String} event
 * @param {Function} fn
 * @return {Emitter}
 * @api public
 */

Emitter.prototype.off =
Emitter.prototype.removeListener =
Emitter.prototype.removeAllListeners =
Emitter.prototype.removeEventListener = function(event, fn){
  this._callbacks = this._callbacks || {};

  // all
  if (0 == arguments.length) {
    this._callbacks = {};
    return this;
  }

  // specific event
  var callbacks = this._callbacks['$' + event];
  if (!callbacks) return this;

  // remove all handlers
  if (1 == arguments.length) {
    delete this._callbacks['$' + event];
    return this;
  }

  // remove specific handler
  var cb;
  for (var i = 0; i < callbacks.length; i++) {
    cb = callbacks[i];
    if (cb === fn || cb.fn === fn) {
      callbacks.splice(i, 1);
      break;
    }
  }
  return this;
};

/**
 * Emit `event` with the given args.
 *
 * @param {String} event
 * @param {Mixed} ...
 * @return {Emitter}
 */

Emitter.prototype.emit = function(event){
  this._callbacks = this._callbacks || {};
  var args = [].slice.call(arguments, 1)
    , callbacks = this._callbacks['$' + event];

  if (callbacks) {
    callbacks = callbacks.slice(0);
    for (var i = 0, len = callbacks.length; i < len; ++i) {
      callbacks[i].apply(this, args);
    }
  }

  return this;
};

/**
 * Return array of callbacks for `event`.
 *
 * @param {String} event
 * @return {Array}
 * @api public
 */

Emitter.prototype.listeners = function(event){
  this._callbacks = this._callbacks || {};
  return this._callbacks['$' + event] || [];
};

/**
 * Check if this emitter has `event` handlers.
 *
 * @param {String} event
 * @return {Boolean}
 * @api public
 */

Emitter.prototype.hasListeners = function(event){
  return !! this.listeners(event).length;
};

},{}],11:[function(require,module,exports){

module.exports = function(a, b){
  var fn = function(){};
  fn.prototype = b.prototype;
  a.prototype = new fn;
  a.prototype.constructor = a;
};
},{}],12:[function(require,module,exports){
(function (process){
/**
 * This is the web browser implementation of `debug()`.
 *
 * Expose `debug()` as the module.
 */

exports = module.exports = require('./debug');
exports.log = log;
exports.formatArgs = formatArgs;
exports.save = save;
exports.load = load;
exports.useColors = useColors;
exports.storage = 'undefined' != typeof chrome
               && 'undefined' != typeof chrome.storage
                  ? chrome.storage.local
                  : localstorage();

/**
 * Colors.
 */

exports.colors = [
  '#0000CC', '#0000FF', '#0033CC', '#0033FF', '#0066CC', '#0066FF', '#0099CC',
  '#0099FF', '#00CC00', '#00CC33', '#00CC66', '#00CC99', '#00CCCC', '#00CCFF',
  '#3300CC', '#3300FF', '#3333CC', '#3333FF', '#3366CC', '#3366FF', '#3399CC',
  '#3399FF', '#33CC00', '#33CC33', '#33CC66', '#33CC99', '#33CCCC', '#33CCFF',
  '#6600CC', '#6600FF', '#6633CC', '#6633FF', '#66CC00', '#66CC33', '#9900CC',
  '#9900FF', '#9933CC', '#9933FF', '#99CC00', '#99CC33', '#CC0000', '#CC0033',
  '#CC0066', '#CC0099', '#CC00CC', '#CC00FF', '#CC3300', '#CC3333', '#CC3366',
  '#CC3399', '#CC33CC', '#CC33FF', '#CC6600', '#CC6633', '#CC9900', '#CC9933',
  '#CCCC00', '#CCCC33', '#FF0000', '#FF0033', '#FF0066', '#FF0099', '#FF00CC',
  '#FF00FF', '#FF3300', '#FF3333', '#FF3366', '#FF3399', '#FF33CC', '#FF33FF',
  '#FF6600', '#FF6633', '#FF9900', '#FF9933', '#FFCC00', '#FFCC33'
];

/**
 * Currently only WebKit-based Web Inspectors, Firefox >= v31,
 * and the Firebug extension (any Firefox version) are known
 * to support "%c" CSS customizations.
 *
 * TODO: add a `localStorage` variable to explicitly enable/disable colors
 */

function useColors() {
  // NB: In an Electron preload script, document will be defined but not fully
  // initialized. Since we know we're in Chrome, we'll just detect this case
  // explicitly
  if (typeof window !== 'undefined' && window.process && window.process.type === 'renderer') {
    return true;
  }

  // Internet Explorer and Edge do not support colors.
  if (typeof navigator !== 'undefined' && navigator.userAgent && navigator.userAgent.toLowerCase().match(/(edge|trident)\/(\d+)/)) {
    return false;
  }

  // is webkit? http://stackoverflow.com/a/16459606/376773
  // document is undefined in react-native: https://github.com/facebook/react-native/pull/1632
  return (typeof document !== 'undefined' && document.documentElement && document.documentElement.style && document.documentElement.style.WebkitAppearance) ||
    // is firebug? http://stackoverflow.com/a/398120/376773
    (typeof window !== 'undefined' && window.console && (window.console.firebug || (window.console.exception && window.console.table))) ||
    // is firefox >= v31?
    // https://developer.mozilla.org/en-US/docs/Tools/Web_Console#Styling_messages
    (typeof navigator !== 'undefined' && navigator.userAgent && navigator.userAgent.toLowerCase().match(/firefox\/(\d+)/) && parseInt(RegExp.$1, 10) >= 31) ||
    // double check webkit in userAgent just in case we are in a worker
    (typeof navigator !== 'undefined' && navigator.userAgent && navigator.userAgent.toLowerCase().match(/applewebkit\/(\d+)/));
}

/**
 * Map %j to `JSON.stringify()`, since no Web Inspectors do that by default.
 */

exports.formatters.j = function(v) {
  try {
    return JSON.stringify(v);
  } catch (err) {
    return '[UnexpectedJSONParseError]: ' + err.message;
  }
};


/**
 * Colorize log arguments if enabled.
 *
 * @api public
 */

function formatArgs(args) {
  var useColors = this.useColors;

  args[0] = (useColors ? '%c' : '')
    + this.namespace
    + (useColors ? ' %c' : ' ')
    + args[0]
    + (useColors ? '%c ' : ' ')
    + '+' + exports.humanize(this.diff);

  if (!useColors) return;

  var c = 'color: ' + this.color;
  args.splice(1, 0, c, 'color: inherit')

  // the final "%c" is somewhat tricky, because there could be other
  // arguments passed either before or after the %c, so we need to
  // figure out the correct index to insert the CSS into
  var index = 0;
  var lastC = 0;
  args[0].replace(/%[a-zA-Z%]/g, function(match) {
    if ('%%' === match) return;
    index++;
    if ('%c' === match) {
      // we only are interested in the *last* %c
      // (the user may have provided their own)
      lastC = index;
    }
  });

  args.splice(lastC, 0, c);
}

/**
 * Invokes `console.log()` when available.
 * No-op when `console.log` is not a "function".
 *
 * @api public
 */

function log() {
  // this hackery is required for IE8/9, where
  // the `console.log` function doesn't have 'apply'
  return 'object' === typeof console
    && console.log
    && Function.prototype.apply.call(console.log, console, arguments);
}

/**
 * Save `namespaces`.
 *
 * @param {String} namespaces
 * @api private
 */

function save(namespaces) {
  try {
    if (null == namespaces) {
      exports.storage.removeItem('debug');
    } else {
      exports.storage.debug = namespaces;
    }
  } catch(e) {}
}

/**
 * Load `namespaces`.
 *
 * @return {String} returns the previously persisted debug modes
 * @api private
 */

function load() {
  var r;
  try {
    r = exports.storage.debug;
  } catch(e) {}

  // If debug isn't set in LS, and we're in Electron, try to load $DEBUG
  if (!r && typeof process !== 'undefined' && 'env' in process) {
    r = process.env.DEBUG;
  }

  return r;
}

/**
 * Enable namespaces listed in `localStorage.debug` initially.
 */

exports.enable(load());

/**
 * Localstorage attempts to return the localstorage.
 *
 * This is necessary because safari throws
 * when a user disables cookies/localstorage
 * and you attempt to access it.
 *
 * @return {LocalStorage}
 * @api private
 */

function localstorage() {
  try {
    return window.localStorage;
  } catch (e) {}
}

}).call(this,require('_process'))
},{"./debug":13,"_process":36}],13:[function(require,module,exports){

/**
 * This is the common logic for both the Node.js and web browser
 * implementations of `debug()`.
 *
 * Expose `debug()` as the module.
 */

exports = module.exports = createDebug.debug = createDebug['default'] = createDebug;
exports.coerce = coerce;
exports.disable = disable;
exports.enable = enable;
exports.enabled = enabled;
exports.humanize = require('ms');

/**
 * Active `debug` instances.
 */
exports.instances = [];

/**
 * The currently active debug mode names, and names to skip.
 */

exports.names = [];
exports.skips = [];

/**
 * Map of special "%n" handling functions, for the debug "format" argument.
 *
 * Valid key names are a single, lower or upper-case letter, i.e. "n" and "N".
 */

exports.formatters = {};

/**
 * Select a color.
 * @param {String} namespace
 * @return {Number}
 * @api private
 */

function selectColor(namespace) {
  var hash = 0, i;

  for (i in namespace) {
    hash  = ((hash << 5) - hash) + namespace.charCodeAt(i);
    hash |= 0; // Convert to 32bit integer
  }

  return exports.colors[Math.abs(hash) % exports.colors.length];
}

/**
 * Create a debugger with the given `namespace`.
 *
 * @param {String} namespace
 * @return {Function}
 * @api public
 */

function createDebug(namespace) {

  var prevTime;

  function debug() {
    // disabled?
    if (!debug.enabled) return;

    var self = debug;

    // set `diff` timestamp
    var curr = +new Date();
    var ms = curr - (prevTime || curr);
    self.diff = ms;
    self.prev = prevTime;
    self.curr = curr;
    prevTime = curr;

    // turn the `arguments` into a proper Array
    var args = new Array(arguments.length);
    for (var i = 0; i < args.length; i++) {
      args[i] = arguments[i];
    }

    args[0] = exports.coerce(args[0]);

    if ('string' !== typeof args[0]) {
      // anything else let's inspect with %O
      args.unshift('%O');
    }

    // apply any `formatters` transformations
    var index = 0;
    args[0] = args[0].replace(/%([a-zA-Z%])/g, function(match, format) {
      // if we encounter an escaped % then don't increase the array index
      if (match === '%%') return match;
      index++;
      var formatter = exports.formatters[format];
      if ('function' === typeof formatter) {
        var val = args[index];
        match = formatter.call(self, val);

        // now we need to remove `args[index]` since it's inlined in the `format`
        args.splice(index, 1);
        index--;
      }
      return match;
    });

    // apply env-specific formatting (colors, etc.)
    exports.formatArgs.call(self, args);

    var logFn = debug.log || exports.log || console.log.bind(console);
    logFn.apply(self, args);
  }

  debug.namespace = namespace;
  debug.enabled = exports.enabled(namespace);
  debug.useColors = exports.useColors();
  debug.color = selectColor(namespace);
  debug.destroy = destroy;

  // env-specific initialization logic for debug instances
  if ('function' === typeof exports.init) {
    exports.init(debug);
  }

  exports.instances.push(debug);

  return debug;
}

function destroy () {
  var index = exports.instances.indexOf(this);
  if (index !== -1) {
    exports.instances.splice(index, 1);
    return true;
  } else {
    return false;
  }
}

/**
 * Enables a debug mode by namespaces. This can include modes
 * separated by a colon and wildcards.
 *
 * @param {String} namespaces
 * @api public
 */

function enable(namespaces) {
  exports.save(namespaces);

  exports.names = [];
  exports.skips = [];

  var i;
  var split = (typeof namespaces === 'string' ? namespaces : '').split(/[\s,]+/);
  var len = split.length;

  for (i = 0; i < len; i++) {
    if (!split[i]) continue; // ignore empty strings
    namespaces = split[i].replace(/\*/g, '.*?');
    if (namespaces[0] === '-') {
      exports.skips.push(new RegExp('^' + namespaces.substr(1) + '$'));
    } else {
      exports.names.push(new RegExp('^' + namespaces + '$'));
    }
  }

  for (i = 0; i < exports.instances.length; i++) {
    var instance = exports.instances[i];
    instance.enabled = exports.enabled(instance.namespace);
  }
}

/**
 * Disable debug output.
 *
 * @api public
 */

function disable() {
  exports.enable('');
}

/**
 * Returns true if the given mode name is enabled, false otherwise.
 *
 * @param {String} name
 * @return {Boolean}
 * @api public
 */

function enabled(name) {
  if (name[name.length - 1] === '*') {
    return true;
  }
  var i, len;
  for (i = 0, len = exports.skips.length; i < len; i++) {
    if (exports.skips[i].test(name)) {
      return false;
    }
  }
  for (i = 0, len = exports.names.length; i < len; i++) {
    if (exports.names[i].test(name)) {
      return true;
    }
  }
  return false;
}

/**
 * Coerce `val`.
 *
 * @param {Mixed} val
 * @return {Mixed}
 * @api private
 */

function coerce(val) {
  if (val instanceof Error) return val.stack || val.message;
  return val;
}

},{"ms":32}],14:[function(require,module,exports){

module.exports = require('./socket');

/**
 * Exports parser
 *
 * @api public
 *
 */
module.exports.parser = require('engine.io-parser');

},{"./socket":15,"engine.io-parser":23}],15:[function(require,module,exports){
(function (global){
/**
 * Module dependencies.
 */

var transports = require('./transports/index');
var Emitter = require('component-emitter');
var debug = require('debug')('engine.io-client:socket');
var index = require('indexof');
var parser = require('engine.io-parser');
var parseuri = require('parseuri');
var parseqs = require('parseqs');

/**
 * Module exports.
 */

module.exports = Socket;

/**
 * Socket constructor.
 *
 * @param {String|Object} uri or options
 * @param {Object} options
 * @api public
 */

function Socket (uri, opts) {
  if (!(this instanceof Socket)) return new Socket(uri, opts);

  opts = opts || {};

  if (uri && 'object' === typeof uri) {
    opts = uri;
    uri = null;
  }

  if (uri) {
    uri = parseuri(uri);
    opts.hostname = uri.host;
    opts.secure = uri.protocol === 'https' || uri.protocol === 'wss';
    opts.port = uri.port;
    if (uri.query) opts.query = uri.query;
  } else if (opts.host) {
    opts.hostname = parseuri(opts.host).host;
  }

  this.secure = null != opts.secure ? opts.secure
    : (global.location && 'https:' === location.protocol);

  if (opts.hostname && !opts.port) {
    // if no port is specified manually, use the protocol default
    opts.port = this.secure ? '443' : '80';
  }

  this.agent = opts.agent || false;
  this.hostname = opts.hostname ||
    (global.location ? location.hostname : 'localhost');
  this.port = opts.port || (global.location && location.port
      ? location.port
      : (this.secure ? 443 : 80));
  this.query = opts.query || {};
  if ('string' === typeof this.query) this.query = parseqs.decode(this.query);
  this.upgrade = false !== opts.upgrade;
  this.path = (opts.path || '/engine.io').replace(/\/$/, '') + '/';
  this.forceJSONP = !!opts.forceJSONP;
  this.jsonp = false !== opts.jsonp;
  this.forceBase64 = !!opts.forceBase64;
  this.enablesXDR = !!opts.enablesXDR;
  this.timestampParam = opts.timestampParam || 't';
  this.timestampRequests = opts.timestampRequests;
  this.transports = opts.transports || ['polling', 'websocket'];
  this.transportOptions = opts.transportOptions || {};
  this.readyState = '';
  this.writeBuffer = [];
  this.prevBufferLen = 0;
  this.policyPort = opts.policyPort || 843;
  this.rememberUpgrade = opts.rememberUpgrade || false;
  this.binaryType = null;
  this.onlyBinaryUpgrades = opts.onlyBinaryUpgrades;
  this.perMessageDeflate = false !== opts.perMessageDeflate ? (opts.perMessageDeflate || {}) : false;

  if (true === this.perMessageDeflate) this.perMessageDeflate = {};
  if (this.perMessageDeflate && null == this.perMessageDeflate.threshold) {
    this.perMessageDeflate.threshold = 1024;
  }

  // SSL options for Node.js client
  this.pfx = opts.pfx || null;
  this.key = opts.key || null;
  this.passphrase = opts.passphrase || null;
  this.cert = opts.cert || null;
  this.ca = opts.ca || null;
  this.ciphers = opts.ciphers || null;
  this.rejectUnauthorized = opts.rejectUnauthorized === undefined ? true : opts.rejectUnauthorized;
  this.forceNode = !!opts.forceNode;

  // other options for Node.js client
  var freeGlobal = typeof global === 'object' && global;
  if (freeGlobal.global === freeGlobal) {
    if (opts.extraHeaders && Object.keys(opts.extraHeaders).length > 0) {
      this.extraHeaders = opts.extraHeaders;
    }

    if (opts.localAddress) {
      this.localAddress = opts.localAddress;
    }
  }

  // set on handshake
  this.id = null;
  this.upgrades = null;
  this.pingInterval = null;
  this.pingTimeout = null;

  // set on heartbeat
  this.pingIntervalTimer = null;
  this.pingTimeoutTimer = null;

  this.open();
}

Socket.priorWebsocketSuccess = false;

/**
 * Mix in `Emitter`.
 */

Emitter(Socket.prototype);

/**
 * Protocol version.
 *
 * @api public
 */

Socket.protocol = parser.protocol; // this is an int

/**
 * Expose deps for legacy compatibility
 * and standalone browser access.
 */

Socket.Socket = Socket;
Socket.Transport = require('./transport');
Socket.transports = require('./transports/index');
Socket.parser = require('engine.io-parser');

/**
 * Creates transport of the given type.
 *
 * @param {String} transport name
 * @return {Transport}
 * @api private
 */

Socket.prototype.createTransport = function (name) {
  debug('creating transport "%s"', name);
  var query = clone(this.query);

  // append engine.io protocol identifier
  query.EIO = parser.protocol;

  // transport name
  query.transport = name;

  // per-transport options
  var options = this.transportOptions[name] || {};

  // session id if we already have one
  if (this.id) query.sid = this.id;

  var transport = new transports[name]({
    query: query,
    socket: this,
    agent: options.agent || this.agent,
    hostname: options.hostname || this.hostname,
    port: options.port || this.port,
    secure: options.secure || this.secure,
    path: options.path || this.path,
    forceJSONP: options.forceJSONP || this.forceJSONP,
    jsonp: options.jsonp || this.jsonp,
    forceBase64: options.forceBase64 || this.forceBase64,
    enablesXDR: options.enablesXDR || this.enablesXDR,
    timestampRequests: options.timestampRequests || this.timestampRequests,
    timestampParam: options.timestampParam || this.timestampParam,
    policyPort: options.policyPort || this.policyPort,
    pfx: options.pfx || this.pfx,
    key: options.key || this.key,
    passphrase: options.passphrase || this.passphrase,
    cert: options.cert || this.cert,
    ca: options.ca || this.ca,
    ciphers: options.ciphers || this.ciphers,
    rejectUnauthorized: options.rejectUnauthorized || this.rejectUnauthorized,
    perMessageDeflate: options.perMessageDeflate || this.perMessageDeflate,
    extraHeaders: options.extraHeaders || this.extraHeaders,
    forceNode: options.forceNode || this.forceNode,
    localAddress: options.localAddress || this.localAddress,
    requestTimeout: options.requestTimeout || this.requestTimeout,
    protocols: options.protocols || void (0)
  });

  return transport;
};

function clone (obj) {
  var o = {};
  for (var i in obj) {
    if (obj.hasOwnProperty(i)) {
      o[i] = obj[i];
    }
  }
  return o;
}

/**
 * Initializes transport to use and starts probe.
 *
 * @api private
 */
Socket.prototype.open = function () {
  var transport;
  if (this.rememberUpgrade && Socket.priorWebsocketSuccess && this.transports.indexOf('websocket') !== -1) {
    transport = 'websocket';
  } else if (0 === this.transports.length) {
    // Emit error on next tick so it can be listened to
    var self = this;
    setTimeout(function () {
      self.emit('error', 'No transports available');
    }, 0);
    return;
  } else {
    transport = this.transports[0];
  }
  this.readyState = 'opening';

  // Retry with the next transport if the transport is disabled (jsonp: false)
  try {
    transport = this.createTransport(transport);
  } catch (e) {
    this.transports.shift();
    this.open();
    return;
  }

  transport.open();
  this.setTransport(transport);
};

/**
 * Sets the current transport. Disables the existing one (if any).
 *
 * @api private
 */

Socket.prototype.setTransport = function (transport) {
  debug('setting transport %s', transport.name);
  var self = this;

  if (this.transport) {
    debug('clearing existing transport %s', this.transport.name);
    this.transport.removeAllListeners();
  }

  // set up transport
  this.transport = transport;

  // set up transport listeners
  transport
  .on('drain', function () {
    self.onDrain();
  })
  .on('packet', function (packet) {
    self.onPacket(packet);
  })
  .on('error', function (e) {
    self.onError(e);
  })
  .on('close', function () {
    self.onClose('transport close');
  });
};

/**
 * Probes a transport.
 *
 * @param {String} transport name
 * @api private
 */

Socket.prototype.probe = function (name) {
  debug('probing transport "%s"', name);
  var transport = this.createTransport(name, { probe: 1 });
  var failed = false;
  var self = this;

  Socket.priorWebsocketSuccess = false;

  function onTransportOpen () {
    if (self.onlyBinaryUpgrades) {
      var upgradeLosesBinary = !this.supportsBinary && self.transport.supportsBinary;
      failed = failed || upgradeLosesBinary;
    }
    if (failed) return;

    debug('probe transport "%s" opened', name);
    transport.send([{ type: 'ping', data: 'probe' }]);
    transport.once('packet', function (msg) {
      if (failed) return;
      if ('pong' === msg.type && 'probe' === msg.data) {
        debug('probe transport "%s" pong', name);
        self.upgrading = true;
        self.emit('upgrading', transport);
        if (!transport) return;
        Socket.priorWebsocketSuccess = 'websocket' === transport.name;

        debug('pausing current transport "%s"', self.transport.name);
        self.transport.pause(function () {
          if (failed) return;
          if ('closed' === self.readyState) return;
          debug('changing transport and sending upgrade packet');

          cleanup();

          self.setTransport(transport);
          transport.send([{ type: 'upgrade' }]);
          self.emit('upgrade', transport);
          transport = null;
          self.upgrading = false;
          self.flush();
        });
      } else {
        debug('probe transport "%s" failed', name);
        var err = new Error('probe error');
        err.transport = transport.name;
        self.emit('upgradeError', err);
      }
    });
  }

  function freezeTransport () {
    if (failed) return;

    // Any callback called by transport should be ignored since now
    failed = true;

    cleanup();

    transport.close();
    transport = null;
  }

  // Handle any error that happens while probing
  function onerror (err) {
    var error = new Error('probe error: ' + err);
    error.transport = transport.name;

    freezeTransport();

    debug('probe transport "%s" failed because of error: %s', name, err);

    self.emit('upgradeError', error);
  }

  function onTransportClose () {
    onerror('transport closed');
  }

  // When the socket is closed while we're probing
  function onclose () {
    onerror('socket closed');
  }

  // When the socket is upgraded while we're probing
  function onupgrade (to) {
    if (transport && to.name !== transport.name) {
      debug('"%s" works - aborting "%s"', to.name, transport.name);
      freezeTransport();
    }
  }

  // Remove all listeners on the transport and on self
  function cleanup () {
    transport.removeListener('open', onTransportOpen);
    transport.removeListener('error', onerror);
    transport.removeListener('close', onTransportClose);
    self.removeListener('close', onclose);
    self.removeListener('upgrading', onupgrade);
  }

  transport.once('open', onTransportOpen);
  transport.once('error', onerror);
  transport.once('close', onTransportClose);

  this.once('close', onclose);
  this.once('upgrading', onupgrade);

  transport.open();
};

/**
 * Called when connection is deemed open.
 *
 * @api public
 */

Socket.prototype.onOpen = function () {
  debug('socket open');
  this.readyState = 'open';
  Socket.priorWebsocketSuccess = 'websocket' === this.transport.name;
  this.emit('open');
  this.flush();

  // we check for `readyState` in case an `open`
  // listener already closed the socket
  if ('open' === this.readyState && this.upgrade && this.transport.pause) {
    debug('starting upgrade probes');
    for (var i = 0, l = this.upgrades.length; i < l; i++) {
      this.probe(this.upgrades[i]);
    }
  }
};

/**
 * Handles a packet.
 *
 * @api private
 */

Socket.prototype.onPacket = function (packet) {
  if ('opening' === this.readyState || 'open' === this.readyState ||
      'closing' === this.readyState) {
    debug('socket receive: type "%s", data "%s"', packet.type, packet.data);

    this.emit('packet', packet);

    // Socket is live - any packet counts
    this.emit('heartbeat');

    switch (packet.type) {
      case 'open':
        this.onHandshake(JSON.parse(packet.data));
        break;

      case 'pong':
        this.setPing();
        this.emit('pong');
        break;

      case 'error':
        var err = new Error('server error');
        err.code = packet.data;
        this.onError(err);
        break;

      case 'message':
        this.emit('data', packet.data);
        this.emit('message', packet.data);
        break;
    }
  } else {
    debug('packet received with socket readyState "%s"', this.readyState);
  }
};

/**
 * Called upon handshake completion.
 *
 * @param {Object} handshake obj
 * @api private
 */

Socket.prototype.onHandshake = function (data) {
  this.emit('handshake', data);
  this.id = data.sid;
  this.transport.query.sid = data.sid;
  this.upgrades = this.filterUpgrades(data.upgrades);
  this.pingInterval = data.pingInterval;
  this.pingTimeout = data.pingTimeout;
  this.onOpen();
  // In case open handler closes socket
  if ('closed' === this.readyState) return;
  this.setPing();

  // Prolong liveness of socket on heartbeat
  this.removeListener('heartbeat', this.onHeartbeat);
  this.on('heartbeat', this.onHeartbeat);
};

/**
 * Resets ping timeout.
 *
 * @api private
 */

Socket.prototype.onHeartbeat = function (timeout) {
  clearTimeout(this.pingTimeoutTimer);
  var self = this;
  self.pingTimeoutTimer = setTimeout(function () {
    if ('closed' === self.readyState) return;
    self.onClose('ping timeout');
  }, timeout || (self.pingInterval + self.pingTimeout));
};

/**
 * Pings server every `this.pingInterval` and expects response
 * within `this.pingTimeout` or closes connection.
 *
 * @api private
 */

Socket.prototype.setPing = function () {
  var self = this;
  clearTimeout(self.pingIntervalTimer);
  self.pingIntervalTimer = setTimeout(function () {
    debug('writing ping packet - expecting pong within %sms', self.pingTimeout);
    self.ping();
    self.onHeartbeat(self.pingTimeout);
  }, self.pingInterval);
};

/**
* Sends a ping packet.
*
* @api private
*/

Socket.prototype.ping = function () {
  var self = this;
  this.sendPacket('ping', function () {
    self.emit('ping');
  });
};

/**
 * Called on `drain` event
 *
 * @api private
 */

Socket.prototype.onDrain = function () {
  this.writeBuffer.splice(0, this.prevBufferLen);

  // setting prevBufferLen = 0 is very important
  // for example, when upgrading, upgrade packet is sent over,
  // and a nonzero prevBufferLen could cause problems on `drain`
  this.prevBufferLen = 0;

  if (0 === this.writeBuffer.length) {
    this.emit('drain');
  } else {
    this.flush();
  }
};

/**
 * Flush write buffers.
 *
 * @api private
 */

Socket.prototype.flush = function () {
  if ('closed' !== this.readyState && this.transport.writable &&
    !this.upgrading && this.writeBuffer.length) {
    debug('flushing %d packets in socket', this.writeBuffer.length);
    this.transport.send(this.writeBuffer);
    // keep track of current length of writeBuffer
    // splice writeBuffer and callbackBuffer on `drain`
    this.prevBufferLen = this.writeBuffer.length;
    this.emit('flush');
  }
};

/**
 * Sends a message.
 *
 * @param {String} message.
 * @param {Function} callback function.
 * @param {Object} options.
 * @return {Socket} for chaining.
 * @api public
 */

Socket.prototype.write =
Socket.prototype.send = function (msg, options, fn) {
  this.sendPacket('message', msg, options, fn);
  return this;
};

/**
 * Sends a packet.
 *
 * @param {String} packet type.
 * @param {String} data.
 * @param {Object} options.
 * @param {Function} callback function.
 * @api private
 */

Socket.prototype.sendPacket = function (type, data, options, fn) {
  if ('function' === typeof data) {
    fn = data;
    data = undefined;
  }

  if ('function' === typeof options) {
    fn = options;
    options = null;
  }

  if ('closing' === this.readyState || 'closed' === this.readyState) {
    return;
  }

  options = options || {};
  options.compress = false !== options.compress;

  var packet = {
    type: type,
    data: data,
    options: options
  };
  this.emit('packetCreate', packet);
  this.writeBuffer.push(packet);
  if (fn) this.once('flush', fn);
  this.flush();
};

/**
 * Closes the connection.
 *
 * @api private
 */

Socket.prototype.close = function () {
  if ('opening' === this.readyState || 'open' === this.readyState) {
    this.readyState = 'closing';

    var self = this;

    if (this.writeBuffer.length) {
      this.once('drain', function () {
        if (this.upgrading) {
          waitForUpgrade();
        } else {
          close();
        }
      });
    } else if (this.upgrading) {
      waitForUpgrade();
    } else {
      close();
    }
  }

  function close () {
    self.onClose('forced close');
    debug('socket closing - telling transport to close');
    self.transport.close();
  }

  function cleanupAndClose () {
    self.removeListener('upgrade', cleanupAndClose);
    self.removeListener('upgradeError', cleanupAndClose);
    close();
  }

  function waitForUpgrade () {
    // wait for upgrade to finish since we can't send packets while pausing a transport
    self.once('upgrade', cleanupAndClose);
    self.once('upgradeError', cleanupAndClose);
  }

  return this;
};

/**
 * Called upon transport error
 *
 * @api private
 */

Socket.prototype.onError = function (err) {
  debug('socket error %j', err);
  Socket.priorWebsocketSuccess = false;
  this.emit('error', err);
  this.onClose('transport error', err);
};

/**
 * Called upon transport close.
 *
 * @api private
 */

Socket.prototype.onClose = function (reason, desc) {
  if ('opening' === this.readyState || 'open' === this.readyState || 'closing' === this.readyState) {
    debug('socket close with reason: "%s"', reason);
    var self = this;

    // clear timers
    clearTimeout(this.pingIntervalTimer);
    clearTimeout(this.pingTimeoutTimer);

    // stop event from firing again for transport
    this.transport.removeAllListeners('close');

    // ensure transport won't stay open
    this.transport.close();

    // ignore further transport communication
    this.transport.removeAllListeners();

    // set ready state
    this.readyState = 'closed';

    // clear session id
    this.id = null;

    // emit close event
    this.emit('close', reason, desc);

    // clean buffers after, so users can still
    // grab the buffers on `close` event
    self.writeBuffer = [];
    self.prevBufferLen = 0;
  }
};

/**
 * Filters upgrades, returning only those matching client transports.
 *
 * @param {Array} server upgrades
 * @api private
 *
 */

Socket.prototype.filterUpgrades = function (upgrades) {
  var filteredUpgrades = [];
  for (var i = 0, j = upgrades.length; i < j; i++) {
    if (~index(this.transports, upgrades[i])) filteredUpgrades.push(upgrades[i]);
  }
  return filteredUpgrades;
};

}).call(this,typeof global !== "undefined" ? global : typeof self !== "undefined" ? self : typeof window !== "undefined" ? window : {})
},{"./transport":16,"./transports/index":17,"component-emitter":10,"debug":12,"engine.io-parser":23,"indexof":29,"parseqs":34,"parseuri":35}],16:[function(require,module,exports){
/**
 * Module dependencies.
 */

var parser = require('engine.io-parser');
var Emitter = require('component-emitter');

/**
 * Module exports.
 */

module.exports = Transport;

/**
 * Transport abstract constructor.
 *
 * @param {Object} options.
 * @api private
 */

function Transport (opts) {
  this.path = opts.path;
  this.hostname = opts.hostname;
  this.port = opts.port;
  this.secure = opts.secure;
  this.query = opts.query;
  this.timestampParam = opts.timestampParam;
  this.timestampRequests = opts.timestampRequests;
  this.readyState = '';
  this.agent = opts.agent || false;
  this.socket = opts.socket;
  this.enablesXDR = opts.enablesXDR;

  // SSL options for Node.js client
  this.pfx = opts.pfx;
  this.key = opts.key;
  this.passphrase = opts.passphrase;
  this.cert = opts.cert;
  this.ca = opts.ca;
  this.ciphers = opts.ciphers;
  this.rejectUnauthorized = opts.rejectUnauthorized;
  this.forceNode = opts.forceNode;

  // other options for Node.js client
  this.extraHeaders = opts.extraHeaders;
  this.localAddress = opts.localAddress;
}

/**
 * Mix in `Emitter`.
 */

Emitter(Transport.prototype);

/**
 * Emits an error.
 *
 * @param {String} str
 * @return {Transport} for chaining
 * @api public
 */

Transport.prototype.onError = function (msg, desc) {
  var err = new Error(msg);
  err.type = 'TransportError';
  err.description = desc;
  this.emit('error', err);
  return this;
};

/**
 * Opens the transport.
 *
 * @api public
 */

Transport.prototype.open = function () {
  if ('closed' === this.readyState || '' === this.readyState) {
    this.readyState = 'opening';
    this.doOpen();
  }

  return this;
};

/**
 * Closes the transport.
 *
 * @api private
 */

Transport.prototype.close = function () {
  if ('opening' === this.readyState || 'open' === this.readyState) {
    this.doClose();
    this.onClose();
  }

  return this;
};

/**
 * Sends multiple packets.
 *
 * @param {Array} packets
 * @api private
 */

Transport.prototype.send = function (packets) {
  if ('open' === this.readyState) {
    this.write(packets);
  } else {
    throw new Error('Transport not open');
  }
};

/**
 * Called upon open
 *
 * @api private
 */

Transport.prototype.onOpen = function () {
  this.readyState = 'open';
  this.writable = true;
  this.emit('open');
};

/**
 * Called with data.
 *
 * @param {String} data
 * @api private
 */

Transport.prototype.onData = function (data) {
  var packet = parser.decodePacket(data, this.socket.binaryType);
  this.onPacket(packet);
};

/**
 * Called with a decoded packet.
 */

Transport.prototype.onPacket = function (packet) {
  this.emit('packet', packet);
};

/**
 * Called upon close.
 *
 * @api private
 */

Transport.prototype.onClose = function () {
  this.readyState = 'closed';
  this.emit('close');
};

},{"component-emitter":10,"engine.io-parser":23}],17:[function(require,module,exports){
(function (global){
/**
 * Module dependencies
 */

var XMLHttpRequest = require('xmlhttprequest-ssl');
var XHR = require('./polling-xhr');
var JSONP = require('./polling-jsonp');
var websocket = require('./websocket');

/**
 * Export transports.
 */

exports.polling = polling;
exports.websocket = websocket;

/**
 * Polling transport polymorphic constructor.
 * Decides on xhr vs jsonp based on feature detection.
 *
 * @api private
 */

function polling (opts) {
  var xhr;
  var xd = false;
  var xs = false;
  var jsonp = false !== opts.jsonp;

  if (global.location) {
    var isSSL = 'https:' === location.protocol;
    var port = location.port;

    // some user agents have empty `location.port`
    if (!port) {
      port = isSSL ? 443 : 80;
    }

    xd = opts.hostname !== location.hostname || port !== opts.port;
    xs = opts.secure !== isSSL;
  }

  opts.xdomain = xd;
  opts.xscheme = xs;
  xhr = new XMLHttpRequest(opts);

  if ('open' in xhr && !opts.forceJSONP) {
    return new XHR(opts);
  } else {
    if (!jsonp) throw new Error('JSONP disabled');
    return new JSONP(opts);
  }
}

}).call(this,typeof global !== "undefined" ? global : typeof self !== "undefined" ? self : typeof window !== "undefined" ? window : {})
},{"./polling-jsonp":18,"./polling-xhr":19,"./websocket":21,"xmlhttprequest-ssl":22}],18:[function(require,module,exports){
(function (global){

/**
 * Module requirements.
 */

var Polling = require('./polling');
var inherit = require('component-inherit');

/**
 * Module exports.
 */

module.exports = JSONPPolling;

/**
 * Cached regular expressions.
 */

var rNewline = /\n/g;
var rEscapedNewline = /\\n/g;

/**
 * Global JSONP callbacks.
 */

var callbacks;

/**
 * Noop.
 */

function empty () { }

/**
 * JSONP Polling constructor.
 *
 * @param {Object} opts.
 * @api public
 */

function JSONPPolling (opts) {
  Polling.call(this, opts);

  this.query = this.query || {};

  // define global callbacks array if not present
  // we do this here (lazily) to avoid unneeded global pollution
  if (!callbacks) {
    // we need to consider multiple engines in the same page
    if (!global.___eio) global.___eio = [];
    callbacks = global.___eio;
  }

  // callback identifier
  this.index = callbacks.length;

  // add callback to jsonp global
  var self = this;
  callbacks.push(function (msg) {
    self.onData(msg);
  });

  // append to query string
  this.query.j = this.index;

  // prevent spurious errors from being emitted when the window is unloaded
  if (global.document && global.addEventListener) {
    global.addEventListener('beforeunload', function () {
      if (self.script) self.script.onerror = empty;
    }, false);
  }
}

/**
 * Inherits from Polling.
 */

inherit(JSONPPolling, Polling);

/*
 * JSONP only supports binary as base64 encoded strings
 */

JSONPPolling.prototype.supportsBinary = false;

/**
 * Closes the socket.
 *
 * @api private
 */

JSONPPolling.prototype.doClose = function () {
  if (this.script) {
    this.script.parentNode.removeChild(this.script);
    this.script = null;
  }

  if (this.form) {
    this.form.parentNode.removeChild(this.form);
    this.form = null;
    this.iframe = null;
  }

  Polling.prototype.doClose.call(this);
};

/**
 * Starts a poll cycle.
 *
 * @api private
 */

JSONPPolling.prototype.doPoll = function () {
  var self = this;
  var script = document.createElement('script');

  if (this.script) {
    this.script.parentNode.removeChild(this.script);
    this.script = null;
  }

  script.async = true;
  script.src = this.uri();
  script.onerror = function (e) {
    self.onError('jsonp poll error', e);
  };

  var insertAt = document.getElementsByTagName('script')[0];
  if (insertAt) {
    insertAt.parentNode.insertBefore(script, insertAt);
  } else {
    (document.head || document.body).appendChild(script);
  }
  this.script = script;

  var isUAgecko = 'undefined' !== typeof navigator && /gecko/i.test(navigator.userAgent);

  if (isUAgecko) {
    setTimeout(function () {
      var iframe = document.createElement('iframe');
      document.body.appendChild(iframe);
      document.body.removeChild(iframe);
    }, 100);
  }
};

/**
 * Writes with a hidden iframe.
 *
 * @param {String} data to send
 * @param {Function} called upon flush.
 * @api private
 */

JSONPPolling.prototype.doWrite = function (data, fn) {
  var self = this;

  if (!this.form) {
    var form = document.createElement('form');
    var area = document.createElement('textarea');
    var id = this.iframeId = 'eio_iframe_' + this.index;
    var iframe;

    form.className = 'socketio';
    form.style.position = 'absolute';
    form.style.top = '-1000px';
    form.style.left = '-1000px';
    form.target = id;
    form.method = 'POST';
    form.setAttribute('accept-charset', 'utf-8');
    area.name = 'd';
    form.appendChild(area);
    document.body.appendChild(form);

    this.form = form;
    this.area = area;
  }

  this.form.action = this.uri();

  function complete () {
    initIframe();
    fn();
  }

  function initIframe () {
    if (self.iframe) {
      try {
        self.form.removeChild(self.iframe);
      } catch (e) {
        self.onError('jsonp polling iframe removal error', e);
      }
    }

    try {
      // ie6 dynamic iframes with target="" support (thanks Chris Lambacher)
      var html = '<iframe src="javascript:0" name="' + self.iframeId + '">';
      iframe = document.createElement(html);
    } catch (e) {
      iframe = document.createElement('iframe');
      iframe.name = self.iframeId;
      iframe.src = 'javascript:0';
    }

    iframe.id = self.iframeId;

    self.form.appendChild(iframe);
    self.iframe = iframe;
  }

  initIframe();

  // escape \n to prevent it from being converted into \r\n by some UAs
  // double escaping is required for escaped new lines because unescaping of new lines can be done safely on server-side
  data = data.replace(rEscapedNewline, '\\\n');
  this.area.value = data.replace(rNewline, '\\n');

  try {
    this.form.submit();
  } catch (e) {}

  if (this.iframe.attachEvent) {
    this.iframe.onreadystatechange = function () {
      if (self.iframe.readyState === 'complete') {
        complete();
      }
    };
  } else {
    this.iframe.onload = complete;
  }
};

}).call(this,typeof global !== "undefined" ? global : typeof self !== "undefined" ? self : typeof window !== "undefined" ? window : {})
},{"./polling":20,"component-inherit":11}],19:[function(require,module,exports){
(function (global){
/**
 * Module requirements.
 */

var XMLHttpRequest = require('xmlhttprequest-ssl');
var Polling = require('./polling');
var Emitter = require('component-emitter');
var inherit = require('component-inherit');
var debug = require('debug')('engine.io-client:polling-xhr');

/**
 * Module exports.
 */

module.exports = XHR;
module.exports.Request = Request;

/**
 * Empty function
 */

function empty () {}

/**
 * XHR Polling constructor.
 *
 * @param {Object} opts
 * @api public
 */

function XHR (opts) {
  Polling.call(this, opts);
  this.requestTimeout = opts.requestTimeout;
  this.extraHeaders = opts.extraHeaders;

  if (global.location) {
    var isSSL = 'https:' === location.protocol;
    var port = location.port;

    // some user agents have empty `location.port`
    if (!port) {
      port = isSSL ? 443 : 80;
    }

    this.xd = opts.hostname !== global.location.hostname ||
      port !== opts.port;
    this.xs = opts.secure !== isSSL;
  }
}

/**
 * Inherits from Polling.
 */

inherit(XHR, Polling);

/**
 * XHR supports binary
 */

XHR.prototype.supportsBinary = true;

/**
 * Creates a request.
 *
 * @param {String} method
 * @api private
 */

XHR.prototype.request = function (opts) {
  opts = opts || {};
  opts.uri = this.uri();
  opts.xd = this.xd;
  opts.xs = this.xs;
  opts.agent = this.agent || false;
  opts.supportsBinary = this.supportsBinary;
  opts.enablesXDR = this.enablesXDR;

  // SSL options for Node.js client
  opts.pfx = this.pfx;
  opts.key = this.key;
  opts.passphrase = this.passphrase;
  opts.cert = this.cert;
  opts.ca = this.ca;
  opts.ciphers = this.ciphers;
  opts.rejectUnauthorized = this.rejectUnauthorized;
  opts.requestTimeout = this.requestTimeout;

  // other options for Node.js client
  opts.extraHeaders = this.extraHeaders;

  return new Request(opts);
};

/**
 * Sends data.
 *
 * @param {String} data to send.
 * @param {Function} called upon flush.
 * @api private
 */

XHR.prototype.doWrite = function (data, fn) {
  var isBinary = typeof data !== 'string' && data !== undefined;
  var req = this.request({ method: 'POST', data: data, isBinary: isBinary });
  var self = this;
  req.on('success', fn);
  req.on('error', function (err) {
    self.onError('xhr post error', err);
  });
  this.sendXhr = req;
};

/**
 * Starts a poll cycle.
 *
 * @api private
 */

XHR.prototype.doPoll = function () {
  debug('xhr poll');
  var req = this.request();
  var self = this;
  req.on('data', function (data) {
    self.onData(data);
  });
  req.on('error', function (err) {
    self.onError('xhr poll error', err);
  });
  this.pollXhr = req;
};

/**
 * Request constructor
 *
 * @param {Object} options
 * @api public
 */

function Request (opts) {
  this.method = opts.method || 'GET';
  this.uri = opts.uri;
  this.xd = !!opts.xd;
  this.xs = !!opts.xs;
  this.async = false !== opts.async;
  this.data = undefined !== opts.data ? opts.data : null;
  this.agent = opts.agent;
  this.isBinary = opts.isBinary;
  this.supportsBinary = opts.supportsBinary;
  this.enablesXDR = opts.enablesXDR;
  this.requestTimeout = opts.requestTimeout;

  // SSL options for Node.js client
  this.pfx = opts.pfx;
  this.key = opts.key;
  this.passphrase = opts.passphrase;
  this.cert = opts.cert;
  this.ca = opts.ca;
  this.ciphers = opts.ciphers;
  this.rejectUnauthorized = opts.rejectUnauthorized;

  // other options for Node.js client
  this.extraHeaders = opts.extraHeaders;

  this.create();
}

/**
 * Mix in `Emitter`.
 */

Emitter(Request.prototype);

/**
 * Creates the XHR object and sends the request.
 *
 * @api private
 */

Request.prototype.create = function () {
  var opts = { agent: this.agent, xdomain: this.xd, xscheme: this.xs, enablesXDR: this.enablesXDR };

  // SSL options for Node.js client
  opts.pfx = this.pfx;
  opts.key = this.key;
  opts.passphrase = this.passphrase;
  opts.cert = this.cert;
  opts.ca = this.ca;
  opts.ciphers = this.ciphers;
  opts.rejectUnauthorized = this.rejectUnauthorized;

  var xhr = this.xhr = new XMLHttpRequest(opts);
  var self = this;

  try {
    debug('xhr open %s: %s', this.method, this.uri);
    xhr.open(this.method, this.uri, this.async);
    try {
      if (this.extraHeaders) {
        xhr.setDisableHeaderCheck && xhr.setDisableHeaderCheck(true);
        for (var i in this.extraHeaders) {
          if (this.extraHeaders.hasOwnProperty(i)) {
            xhr.setRequestHeader(i, this.extraHeaders[i]);
          }
        }
      }
    } catch (e) {}

    if ('POST' === this.method) {
      try {
        if (this.isBinary) {
          xhr.setRequestHeader('Content-type', 'application/octet-stream');
        } else {
          xhr.setRequestHeader('Content-type', 'text/plain;charset=UTF-8');
        }
      } catch (e) {}
    }

    try {
      xhr.setRequestHeader('Accept', '*/*');
    } catch (e) {}

    // ie6 check
    if ('withCredentials' in xhr) {
      xhr.withCredentials = true;
    }

    if (this.requestTimeout) {
      xhr.timeout = this.requestTimeout;
    }

    if (this.hasXDR()) {
      xhr.onload = function () {
        self.onLoad();
      };
      xhr.onerror = function () {
        self.onError(xhr.responseText);
      };
    } else {
      xhr.onreadystatechange = function () {
        if (xhr.readyState === 2) {
          try {
            var contentType = xhr.getResponseHeader('Content-Type');
            if (self.supportsBinary && contentType === 'application/octet-stream') {
              xhr.responseType = 'arraybuffer';
            }
          } catch (e) {}
        }
        if (4 !== xhr.readyState) return;
        if (200 === xhr.status || 1223 === xhr.status) {
          self.onLoad();
        } else {
          // make sure the `error` event handler that's user-set
          // does not throw in the same tick and gets caught here
          setTimeout(function () {
            self.onError(xhr.status);
          }, 0);
        }
      };
    }

    debug('xhr data %s', this.data);
    xhr.send(this.data);
  } catch (e) {
    // Need to defer since .create() is called directly fhrom the constructor
    // and thus the 'error' event can only be only bound *after* this exception
    // occurs.  Therefore, also, we cannot throw here at all.
    setTimeout(function () {
      self.onError(e);
    }, 0);
    return;
  }

  if (global.document) {
    this.index = Request.requestsCount++;
    Request.requests[this.index] = this;
  }
};

/**
 * Called upon successful response.
 *
 * @api private
 */

Request.prototype.onSuccess = function () {
  this.emit('success');
  this.cleanup();
};

/**
 * Called if we have data.
 *
 * @api private
 */

Request.prototype.onData = function (data) {
  this.emit('data', data);
  this.onSuccess();
};

/**
 * Called upon error.
 *
 * @api private
 */

Request.prototype.onError = function (err) {
  this.emit('error', err);
  this.cleanup(true);
};

/**
 * Cleans up house.
 *
 * @api private
 */

Request.prototype.cleanup = function (fromError) {
  if ('undefined' === typeof this.xhr || null === this.xhr) {
    return;
  }
  // xmlhttprequest
  if (this.hasXDR()) {
    this.xhr.onload = this.xhr.onerror = empty;
  } else {
    this.xhr.onreadystatechange = empty;
  }

  if (fromError) {
    try {
      this.xhr.abort();
    } catch (e) {}
  }

  if (global.document) {
    delete Request.requests[this.index];
  }

  this.xhr = null;
};

/**
 * Called upon load.
 *
 * @api private
 */

Request.prototype.onLoad = function () {
  var data;
  try {
    var contentType;
    try {
      contentType = this.xhr.getResponseHeader('Content-Type');
    } catch (e) {}
    if (contentType === 'application/octet-stream') {
      data = this.xhr.response || this.xhr.responseText;
    } else {
      data = this.xhr.responseText;
    }
  } catch (e) {
    this.onError(e);
  }
  if (null != data) {
    this.onData(data);
  }
};

/**
 * Check if it has XDomainRequest.
 *
 * @api private
 */

Request.prototype.hasXDR = function () {
  return 'undefined' !== typeof global.XDomainRequest && !this.xs && this.enablesXDR;
};

/**
 * Aborts the request.
 *
 * @api public
 */

Request.prototype.abort = function () {
  this.cleanup();
};

/**
 * Aborts pending requests when unloading the window. This is needed to prevent
 * memory leaks (e.g. when using IE) and to ensure that no spurious error is
 * emitted.
 */

Request.requestsCount = 0;
Request.requests = {};

if (global.document) {
  if (global.attachEvent) {
    global.attachEvent('onunload', unloadHandler);
  } else if (global.addEventListener) {
    global.addEventListener('beforeunload', unloadHandler, false);
  }
}

function unloadHandler () {
  for (var i in Request.requests) {
    if (Request.requests.hasOwnProperty(i)) {
      Request.requests[i].abort();
    }
  }
}

}).call(this,typeof global !== "undefined" ? global : typeof self !== "undefined" ? self : typeof window !== "undefined" ? window : {})
},{"./polling":20,"component-emitter":10,"component-inherit":11,"debug":12,"xmlhttprequest-ssl":22}],20:[function(require,module,exports){
/**
 * Module dependencies.
 */

var Transport = require('../transport');
var parseqs = require('parseqs');
var parser = require('engine.io-parser');
var inherit = require('component-inherit');
var yeast = require('yeast');
var debug = require('debug')('engine.io-client:polling');

/**
 * Module exports.
 */

module.exports = Polling;

/**
 * Is XHR2 supported?
 */

var hasXHR2 = (function () {
  var XMLHttpRequest = require('xmlhttprequest-ssl');
  var xhr = new XMLHttpRequest({ xdomain: false });
  return null != xhr.responseType;
})();

/**
 * Polling interface.
 *
 * @param {Object} opts
 * @api private
 */

function Polling (opts) {
  var forceBase64 = (opts && opts.forceBase64);
  if (!hasXHR2 || forceBase64) {
    this.supportsBinary = false;
  }
  Transport.call(this, opts);
}

/**
 * Inherits from Transport.
 */

inherit(Polling, Transport);

/**
 * Transport name.
 */

Polling.prototype.name = 'polling';

/**
 * Opens the socket (triggers polling). We write a PING message to determine
 * when the transport is open.
 *
 * @api private
 */

Polling.prototype.doOpen = function () {
  this.poll();
};

/**
 * Pauses polling.
 *
 * @param {Function} callback upon buffers are flushed and transport is paused
 * @api private
 */

Polling.prototype.pause = function (onPause) {
  var self = this;

  this.readyState = 'pausing';

  function pause () {
    debug('paused');
    self.readyState = 'paused';
    onPause();
  }

  if (this.polling || !this.writable) {
    var total = 0;

    if (this.polling) {
      debug('we are currently polling - waiting to pause');
      total++;
      this.once('pollComplete', function () {
        debug('pre-pause polling complete');
        --total || pause();
      });
    }

    if (!this.writable) {
      debug('we are currently writing - waiting to pause');
      total++;
      this.once('drain', function () {
        debug('pre-pause writing complete');
        --total || pause();
      });
    }
  } else {
    pause();
  }
};

/**
 * Starts polling cycle.
 *
 * @api public
 */

Polling.prototype.poll = function () {
  debug('polling');
  this.polling = true;
  this.doPoll();
  this.emit('poll');
};

/**
 * Overloads onData to detect payloads.
 *
 * @api private
 */

Polling.prototype.onData = function (data) {
  var self = this;
  debug('polling got data %s', data);
  var callback = function (packet, index, total) {
    // if its the first message we consider the transport open
    if ('opening' === self.readyState) {
      self.onOpen();
    }

    // if its a close packet, we close the ongoing requests
    if ('close' === packet.type) {
      self.onClose();
      return false;
    }

    // otherwise bypass onData and handle the message
    self.onPacket(packet);
  };

  // decode payload
  parser.decodePayload(data, this.socket.binaryType, callback);

  // if an event did not trigger closing
  if ('closed' !== this.readyState) {
    // if we got data we're not polling
    this.polling = false;
    this.emit('pollComplete');

    if ('open' === this.readyState) {
      this.poll();
    } else {
      debug('ignoring poll - transport state "%s"', this.readyState);
    }
  }
};

/**
 * For polling, send a close packet.
 *
 * @api private
 */

Polling.prototype.doClose = function () {
  var self = this;

  function close () {
    debug('writing close packet');
    self.write([{ type: 'close' }]);
  }

  if ('open' === this.readyState) {
    debug('transport open - closing');
    close();
  } else {
    // in case we're trying to close while
    // handshaking is in progress (GH-164)
    debug('transport not open - deferring close');
    this.once('open', close);
  }
};

/**
 * Writes a packets payload.
 *
 * @param {Array} data packets
 * @param {Function} drain callback
 * @api private
 */

Polling.prototype.write = function (packets) {
  var self = this;
  this.writable = false;
  var callbackfn = function () {
    self.writable = true;
    self.emit('drain');
  };

  parser.encodePayload(packets, this.supportsBinary, function (data) {
    self.doWrite(data, callbackfn);
  });
};

/**
 * Generates uri for connection.
 *
 * @api private
 */

Polling.prototype.uri = function () {
  var query = this.query || {};
  var schema = this.secure ? 'https' : 'http';
  var port = '';

  // cache busting is forced
  if (false !== this.timestampRequests) {
    query[this.timestampParam] = yeast();
  }

  if (!this.supportsBinary && !query.sid) {
    query.b64 = 1;
  }

  query = parseqs.encode(query);

  // avoid port if default for schema
  if (this.port && (('https' === schema && Number(this.port) !== 443) ||
     ('http' === schema && Number(this.port) !== 80))) {
    port = ':' + this.port;
  }

  // prepend ? to query
  if (query.length) {
    query = '?' + query;
  }

  var ipv6 = this.hostname.indexOf(':') !== -1;
  return schema + '://' + (ipv6 ? '[' + this.hostname + ']' : this.hostname) + port + this.path + query;
};

},{"../transport":16,"component-inherit":11,"debug":12,"engine.io-parser":23,"parseqs":34,"xmlhttprequest-ssl":22,"yeast":48}],21:[function(require,module,exports){
(function (global){
/**
 * Module dependencies.
 */

var Transport = require('../transport');
var parser = require('engine.io-parser');
var parseqs = require('parseqs');
var inherit = require('component-inherit');
var yeast = require('yeast');
var debug = require('debug')('engine.io-client:websocket');
var BrowserWebSocket = global.WebSocket || global.MozWebSocket;
var NodeWebSocket;
if (typeof window === 'undefined') {
  try {
    NodeWebSocket = require('ws');
  } catch (e) { }
}

/**
 * Get either the `WebSocket` or `MozWebSocket` globals
 * in the browser or try to resolve WebSocket-compatible
 * interface exposed by `ws` for Node-like environment.
 */

var WebSocket = BrowserWebSocket;
if (!WebSocket && typeof window === 'undefined') {
  WebSocket = NodeWebSocket;
}

/**
 * Module exports.
 */

module.exports = WS;

/**
 * WebSocket transport constructor.
 *
 * @api {Object} connection options
 * @api public
 */

function WS (opts) {
  var forceBase64 = (opts && opts.forceBase64);
  if (forceBase64) {
    this.supportsBinary = false;
  }
  this.perMessageDeflate = opts.perMessageDeflate;
  this.usingBrowserWebSocket = BrowserWebSocket && !opts.forceNode;
  this.protocols = opts.protocols;
  if (!this.usingBrowserWebSocket) {
    WebSocket = NodeWebSocket;
  }
  Transport.call(this, opts);
}

/**
 * Inherits from Transport.
 */

inherit(WS, Transport);

/**
 * Transport name.
 *
 * @api public
 */

WS.prototype.name = 'websocket';

/*
 * WebSockets support binary
 */

WS.prototype.supportsBinary = true;

/**
 * Opens socket.
 *
 * @api private
 */

WS.prototype.doOpen = function () {
  if (!this.check()) {
    // let probe timeout
    return;
  }

  var uri = this.uri();
  var protocols = this.protocols;
  var opts = {
    agent: this.agent,
    perMessageDeflate: this.perMessageDeflate
  };

  // SSL options for Node.js client
  opts.pfx = this.pfx;
  opts.key = this.key;
  opts.passphrase = this.passphrase;
  opts.cert = this.cert;
  opts.ca = this.ca;
  opts.ciphers = this.ciphers;
  opts.rejectUnauthorized = this.rejectUnauthorized;
  if (this.extraHeaders) {
    opts.headers = this.extraHeaders;
  }
  if (this.localAddress) {
    opts.localAddress = this.localAddress;
  }

  try {
    this.ws = this.usingBrowserWebSocket ? (protocols ? new WebSocket(uri, protocols) : new WebSocket(uri)) : new WebSocket(uri, protocols, opts);
  } catch (err) {
    return this.emit('error', err);
  }

  if (this.ws.binaryType === undefined) {
    this.supportsBinary = false;
  }

  if (this.ws.supports && this.ws.supports.binary) {
    this.supportsBinary = true;
    this.ws.binaryType = 'nodebuffer';
  } else {
    this.ws.binaryType = 'arraybuffer';
  }

  this.addEventListeners();
};

/**
 * Adds event listeners to the socket
 *
 * @api private
 */

WS.prototype.addEventListeners = function () {
  var self = this;

  this.ws.onopen = function () {
    self.onOpen();
  };
  this.ws.onclose = function () {
    self.onClose();
  };
  this.ws.onmessage = function (ev) {
    self.onData(ev.data);
  };
  this.ws.onerror = function (e) {
    self.onError('websocket error', e);
  };
};

/**
 * Writes data to socket.
 *
 * @param {Array} array of packets.
 * @api private
 */

WS.prototype.write = function (packets) {
  var self = this;
  this.writable = false;

  // encodePacket efficient as it uses WS framing
  // no need for encodePayload
  var total = packets.length;
  for (var i = 0, l = total; i < l; i++) {
    (function (packet) {
      parser.encodePacket(packet, self.supportsBinary, function (data) {
        if (!self.usingBrowserWebSocket) {
          // always create a new object (GH-437)
          var opts = {};
          if (packet.options) {
            opts.compress = packet.options.compress;
          }

          if (self.perMessageDeflate) {
            var len = 'string' === typeof data ? global.Buffer.byteLength(data) : data.length;
            if (len < self.perMessageDeflate.threshold) {
              opts.compress = false;
            }
          }
        }

        // Sometimes the websocket has already been closed but the browser didn't
        // have a chance of informing us about it yet, in that case send will
        // throw an error
        try {
          if (self.usingBrowserWebSocket) {
            // TypeError is thrown when passing the second argument on Safari
            self.ws.send(data);
          } else {
            self.ws.send(data, opts);
          }
        } catch (e) {
          debug('websocket closed before onclose event');
        }

        --total || done();
      });
    })(packets[i]);
  }

  function done () {
    self.emit('flush');

    // fake drain
    // defer to next tick to allow Socket to clear writeBuffer
    setTimeout(function () {
      self.writable = true;
      self.emit('drain');
    }, 0);
  }
};

/**
 * Called upon close
 *
 * @api private
 */

WS.prototype.onClose = function () {
  Transport.prototype.onClose.call(this);
};

/**
 * Closes socket.
 *
 * @api private
 */

WS.prototype.doClose = function () {
  if (typeof this.ws !== 'undefined') {
    this.ws.close();
  }
};

/**
 * Generates uri for connection.
 *
 * @api private
 */

WS.prototype.uri = function () {
  var query = this.query || {};
  var schema = this.secure ? 'wss' : 'ws';
  var port = '';

  // avoid port if default for schema
  if (this.port && (('wss' === schema && Number(this.port) !== 443) ||
    ('ws' === schema && Number(this.port) !== 80))) {
    port = ':' + this.port;
  }

  // append timestamp to URI
  if (this.timestampRequests) {
    query[this.timestampParam] = yeast();
  }

  // communicate binary support capabilities
  if (!this.supportsBinary) {
    query.b64 = 1;
  }

  query = parseqs.encode(query);

  // prepend ? to query
  if (query.length) {
    query = '?' + query;
  }

  var ipv6 = this.hostname.indexOf(':') !== -1;
  return schema + '://' + (ipv6 ? '[' + this.hostname + ']' : this.hostname) + port + this.path + query;
};

/**
 * Feature detection for WebSocket.
 *
 * @return {Boolean} whether this transport is available.
 * @api public
 */

WS.prototype.check = function () {
  return !!WebSocket && !('__initialize' in WebSocket && this.name === WS.prototype.name);
};

}).call(this,typeof global !== "undefined" ? global : typeof self !== "undefined" ? self : typeof window !== "undefined" ? window : {})
},{"../transport":16,"component-inherit":11,"debug":12,"engine.io-parser":23,"parseqs":34,"ws":8,"yeast":48}],22:[function(require,module,exports){
(function (global){
// browser shim for xmlhttprequest module

var hasCORS = require('has-cors');

module.exports = function (opts) {
  var xdomain = opts.xdomain;

  // scheme must be same when usign XDomainRequest
  // http://blogs.msdn.com/b/ieinternals/archive/2010/05/13/xdomainrequest-restrictions-limitations-and-workarounds.aspx
  var xscheme = opts.xscheme;

  // XDomainRequest has a flow of not sending cookie, therefore it should be disabled as a default.
  // https://github.com/Automattic/engine.io-client/pull/217
  var enablesXDR = opts.enablesXDR;

  // XMLHttpRequest can be disabled on IE
  try {
    if ('undefined' !== typeof XMLHttpRequest && (!xdomain || hasCORS)) {
      return new XMLHttpRequest();
    }
  } catch (e) { }

  // Use XDomainRequest for IE8 if enablesXDR is true
  // because loading bar keeps flashing when using jsonp-polling
  // https://github.com/yujiosaka/socke.io-ie8-loading-example
  try {
    if ('undefined' !== typeof XDomainRequest && !xscheme && enablesXDR) {
      return new XDomainRequest();
    }
  } catch (e) { }

  if (!xdomain) {
    try {
      return new global[['Active'].concat('Object').join('X')]('Microsoft.XMLHTTP');
    } catch (e) { }
  }
};

}).call(this,typeof global !== "undefined" ? global : typeof self !== "undefined" ? self : typeof window !== "undefined" ? window : {})
},{"has-cors":28}],23:[function(require,module,exports){
(function (global){
/**
 * Module dependencies.
 */

var keys = require('./keys');
var hasBinary = require('has-binary2');
var sliceBuffer = require('arraybuffer.slice');
var after = require('after');
var utf8 = require('./utf8');

var base64encoder;
if (global && global.ArrayBuffer) {
  base64encoder = require('base64-arraybuffer');
}

/**
 * Check if we are running an android browser. That requires us to use
 * ArrayBuffer with polling transports...
 *
 * http://ghinda.net/jpeg-blob-ajax-android/
 */

var isAndroid = typeof navigator !== 'undefined' && /Android/i.test(navigator.userAgent);

/**
 * Check if we are running in PhantomJS.
 * Uploading a Blob with PhantomJS does not work correctly, as reported here:
 * https://github.com/ariya/phantomjs/issues/11395
 * @type boolean
 */
var isPhantomJS = typeof navigator !== 'undefined' && /PhantomJS/i.test(navigator.userAgent);

/**
 * When true, avoids using Blobs to encode payloads.
 * @type boolean
 */
var dontSendBlobs = isAndroid || isPhantomJS;

/**
 * Current protocol version.
 */

exports.protocol = 3;

/**
 * Packet types.
 */

var packets = exports.packets = {
    open:     0    // non-ws
  , close:    1    // non-ws
  , ping:     2
  , pong:     3
  , message:  4
  , upgrade:  5
  , noop:     6
};

var packetslist = keys(packets);

/**
 * Premade error packet.
 */

var err = { type: 'error', data: 'parser error' };

/**
 * Create a blob api even for blob builder when vendor prefixes exist
 */

var Blob = require('blob');

/**
 * Encodes a packet.
 *
 *     <packet type id> [ <data> ]
 *
 * Example:
 *
 *     5hello world
 *     3
 *     4
 *
 * Binary is encoded in an identical principle
 *
 * @api private
 */

exports.encodePacket = function (packet, supportsBinary, utf8encode, callback) {
  if (typeof supportsBinary === 'function') {
    callback = supportsBinary;
    supportsBinary = false;
  }

  if (typeof utf8encode === 'function') {
    callback = utf8encode;
    utf8encode = null;
  }

  var data = (packet.data === undefined)
    ? undefined
    : packet.data.buffer || packet.data;

  if (global.ArrayBuffer && data instanceof ArrayBuffer) {
    return encodeArrayBuffer(packet, supportsBinary, callback);
  } else if (Blob && data instanceof global.Blob) {
    return encodeBlob(packet, supportsBinary, callback);
  }

  // might be an object with { base64: true, data: dataAsBase64String }
  if (data && data.base64) {
    return encodeBase64Object(packet, callback);
  }

  // Sending data as a utf-8 string
  var encoded = packets[packet.type];

  // data fragment is optional
  if (undefined !== packet.data) {
    encoded += utf8encode ? utf8.encode(String(packet.data), { strict: false }) : String(packet.data);
  }

  return callback('' + encoded);

};

function encodeBase64Object(packet, callback) {
  // packet data is an object { base64: true, data: dataAsBase64String }
  var message = 'b' + exports.packets[packet.type] + packet.data.data;
  return callback(message);
}

/**
 * Encode packet helpers for binary types
 */

function encodeArrayBuffer(packet, supportsBinary, callback) {
  if (!supportsBinary) {
    return exports.encodeBase64Packet(packet, callback);
  }

  var data = packet.data;
  var contentArray = new Uint8Array(data);
  var resultBuffer = new Uint8Array(1 + data.byteLength);

  resultBuffer[0] = packets[packet.type];
  for (var i = 0; i < contentArray.length; i++) {
    resultBuffer[i+1] = contentArray[i];
  }

  return callback(resultBuffer.buffer);
}

function encodeBlobAsArrayBuffer(packet, supportsBinary, callback) {
  if (!supportsBinary) {
    return exports.encodeBase64Packet(packet, callback);
  }

  var fr = new FileReader();
  fr.onload = function() {
    packet.data = fr.result;
    exports.encodePacket(packet, supportsBinary, true, callback);
  };
  return fr.readAsArrayBuffer(packet.data);
}

function encodeBlob(packet, supportsBinary, callback) {
  if (!supportsBinary) {
    return exports.encodeBase64Packet(packet, callback);
  }

  if (dontSendBlobs) {
    return encodeBlobAsArrayBuffer(packet, supportsBinary, callback);
  }

  var length = new Uint8Array(1);
  length[0] = packets[packet.type];
  var blob = new Blob([length.buffer, packet.data]);

  return callback(blob);
}

/**
 * Encodes a packet with binary data in a base64 string
 *
 * @param {Object} packet, has `type` and `data`
 * @return {String} base64 encoded message
 */

exports.encodeBase64Packet = function(packet, callback) {
  var message = 'b' + exports.packets[packet.type];
  if (Blob && packet.data instanceof global.Blob) {
    var fr = new FileReader();
    fr.onload = function() {
      var b64 = fr.result.split(',')[1];
      callback(message + b64);
    };
    return fr.readAsDataURL(packet.data);
  }

  var b64data;
  try {
    b64data = String.fromCharCode.apply(null, new Uint8Array(packet.data));
  } catch (e) {
    // iPhone Safari doesn't let you apply with typed arrays
    var typed = new Uint8Array(packet.data);
    var basic = new Array(typed.length);
    for (var i = 0; i < typed.length; i++) {
      basic[i] = typed[i];
    }
    b64data = String.fromCharCode.apply(null, basic);
  }
  message += global.btoa(b64data);
  return callback(message);
};

/**
 * Decodes a packet. Changes format to Blob if requested.
 *
 * @return {Object} with `type` and `data` (if any)
 * @api private
 */

exports.decodePacket = function (data, binaryType, utf8decode) {
  if (data === undefined) {
    return err;
  }
  // String data
  if (typeof data === 'string') {
    if (data.charAt(0) === 'b') {
      return exports.decodeBase64Packet(data.substr(1), binaryType);
    }

    if (utf8decode) {
      data = tryDecode(data);
      if (data === false) {
        return err;
      }
    }
    var type = data.charAt(0);

    if (Number(type) != type || !packetslist[type]) {
      return err;
    }

    if (data.length > 1) {
      return { type: packetslist[type], data: data.substring(1) };
    } else {
      return { type: packetslist[type] };
    }
  }

  var asArray = new Uint8Array(data);
  var type = asArray[0];
  var rest = sliceBuffer(data, 1);
  if (Blob && binaryType === 'blob') {
    rest = new Blob([rest]);
  }
  return { type: packetslist[type], data: rest };
};

function tryDecode(data) {
  try {
    data = utf8.decode(data, { strict: false });
  } catch (e) {
    return false;
  }
  return data;
}

/**
 * Decodes a packet encoded in a base64 string
 *
 * @param {String} base64 encoded message
 * @return {Object} with `type` and `data` (if any)
 */

exports.decodeBase64Packet = function(msg, binaryType) {
  var type = packetslist[msg.charAt(0)];
  if (!base64encoder) {
    return { type: type, data: { base64: true, data: msg.substr(1) } };
  }

  var data = base64encoder.decode(msg.substr(1));

  if (binaryType === 'blob' && Blob) {
    data = new Blob([data]);
  }

  return { type: type, data: data };
};

/**
 * Encodes multiple messages (payload).
 *
 *     <length>:data
 *
 * Example:
 *
 *     11:hello world2:hi
 *
 * If any contents are binary, they will be encoded as base64 strings. Base64
 * encoded strings are marked with a b before the length specifier
 *
 * @param {Array} packets
 * @api private
 */

exports.encodePayload = function (packets, supportsBinary, callback) {
  if (typeof supportsBinary === 'function') {
    callback = supportsBinary;
    supportsBinary = null;
  }

  var isBinary = hasBinary(packets);

  if (supportsBinary && isBinary) {
    if (Blob && !dontSendBlobs) {
      return exports.encodePayloadAsBlob(packets, callback);
    }

    return exports.encodePayloadAsArrayBuffer(packets, callback);
  }

  if (!packets.length) {
    return callback('0:');
  }

  function setLengthHeader(message) {
    return message.length + ':' + message;
  }

  function encodeOne(packet, doneCallback) {
    exports.encodePacket(packet, !isBinary ? false : supportsBinary, false, function(message) {
      doneCallback(null, setLengthHeader(message));
    });
  }

  map(packets, encodeOne, function(err, results) {
    return callback(results.join(''));
  });
};

/**
 * Async array map using after
 */

function map(ary, each, done) {
  var result = new Array(ary.length);
  var next = after(ary.length, done);

  var eachWithIndex = function(i, el, cb) {
    each(el, function(error, msg) {
      result[i] = msg;
      cb(error, result);
    });
  };

  for (var i = 0; i < ary.length; i++) {
    eachWithIndex(i, ary[i], next);
  }
}

/*
 * Decodes data when a payload is maybe expected. Possible binary contents are
 * decoded from their base64 representation
 *
 * @param {String} data, callback method
 * @api public
 */

exports.decodePayload = function (data, binaryType, callback) {
  if (typeof data !== 'string') {
    return exports.decodePayloadAsBinary(data, binaryType, callback);
  }

  if (typeof binaryType === 'function') {
    callback = binaryType;
    binaryType = null;
  }

  var packet;
  if (data === '') {
    // parser error - ignoring payload
    return callback(err, 0, 1);
  }

  var length = '', n, msg;

  for (var i = 0, l = data.length; i < l; i++) {
    var chr = data.charAt(i);

    if (chr !== ':') {
      length += chr;
      continue;
    }

    if (length === '' || (length != (n = Number(length)))) {
      // parser error - ignoring payload
      return callback(err, 0, 1);
    }

    msg = data.substr(i + 1, n);

    if (length != msg.length) {
      // parser error - ignoring payload
      return callback(err, 0, 1);
    }

    if (msg.length) {
      packet = exports.decodePacket(msg, binaryType, false);

      if (err.type === packet.type && err.data === packet.data) {
        // parser error in individual packet - ignoring payload
        return callback(err, 0, 1);
      }

      var ret = callback(packet, i + n, l);
      if (false === ret) return;
    }

    // advance cursor
    i += n;
    length = '';
  }

  if (length !== '') {
    // parser error - ignoring payload
    return callback(err, 0, 1);
  }

};

/**
 * Encodes multiple messages (payload) as binary.
 *
 * <1 = binary, 0 = string><number from 0-9><number from 0-9>[...]<number
 * 255><data>
 *
 * Example:
 * 1 3 255 1 2 3, if the binary contents are interpreted as 8 bit integers
 *
 * @param {Array} packets
 * @return {ArrayBuffer} encoded payload
 * @api private
 */

exports.encodePayloadAsArrayBuffer = function(packets, callback) {
  if (!packets.length) {
    return callback(new ArrayBuffer(0));
  }

  function encodeOne(packet, doneCallback) {
    exports.encodePacket(packet, true, true, function(data) {
      return doneCallback(null, data);
    });
  }

  map(packets, encodeOne, function(err, encodedPackets) {
    var totalLength = encodedPackets.reduce(function(acc, p) {
      var len;
      if (typeof p === 'string'){
        len = p.length;
      } else {
        len = p.byteLength;
      }
      return acc + len.toString().length + len + 2; // string/binary identifier + separator = 2
    }, 0);

    var resultArray = new Uint8Array(totalLength);

    var bufferIndex = 0;
    encodedPackets.forEach(function(p) {
      var isString = typeof p === 'string';
      var ab = p;
      if (isString) {
        var view = new Uint8Array(p.length);
        for (var i = 0; i < p.length; i++) {
          view[i] = p.charCodeAt(i);
        }
        ab = view.buffer;
      }

      if (isString) { // not true binary
        resultArray[bufferIndex++] = 0;
      } else { // true binary
        resultArray[bufferIndex++] = 1;
      }

      var lenStr = ab.byteLength.toString();
      for (var i = 0; i < lenStr.length; i++) {
        resultArray[bufferIndex++] = parseInt(lenStr[i]);
      }
      resultArray[bufferIndex++] = 255;

      var view = new Uint8Array(ab);
      for (var i = 0; i < view.length; i++) {
        resultArray[bufferIndex++] = view[i];
      }
    });

    return callback(resultArray.buffer);
  });
};

/**
 * Encode as Blob
 */

exports.encodePayloadAsBlob = function(packets, callback) {
  function encodeOne(packet, doneCallback) {
    exports.encodePacket(packet, true, true, function(encoded) {
      var binaryIdentifier = new Uint8Array(1);
      binaryIdentifier[0] = 1;
      if (typeof encoded === 'string') {
        var view = new Uint8Array(encoded.length);
        for (var i = 0; i < encoded.length; i++) {
          view[i] = encoded.charCodeAt(i);
        }
        encoded = view.buffer;
        binaryIdentifier[0] = 0;
      }

      var len = (encoded instanceof ArrayBuffer)
        ? encoded.byteLength
        : encoded.size;

      var lenStr = len.toString();
      var lengthAry = new Uint8Array(lenStr.length + 1);
      for (var i = 0; i < lenStr.length; i++) {
        lengthAry[i] = parseInt(lenStr[i]);
      }
      lengthAry[lenStr.length] = 255;

      if (Blob) {
        var blob = new Blob([binaryIdentifier.buffer, lengthAry.buffer, encoded]);
        doneCallback(null, blob);
      }
    });
  }

  map(packets, encodeOne, function(err, results) {
    return callback(new Blob(results));
  });
};

/*
 * Decodes data when a payload is maybe expected. Strings are decoded by
 * interpreting each byte as a key code for entries marked to start with 0. See
 * description of encodePayloadAsBinary
 *
 * @param {ArrayBuffer} data, callback method
 * @api public
 */

exports.decodePayloadAsBinary = function (data, binaryType, callback) {
  if (typeof binaryType === 'function') {
    callback = binaryType;
    binaryType = null;
  }

  var bufferTail = data;
  var buffers = [];

  while (bufferTail.byteLength > 0) {
    var tailArray = new Uint8Array(bufferTail);
    var isString = tailArray[0] === 0;
    var msgLength = '';

    for (var i = 1; ; i++) {
      if (tailArray[i] === 255) break;

      // 310 = char length of Number.MAX_VALUE
      if (msgLength.length > 310) {
        return callback(err, 0, 1);
      }

      msgLength += tailArray[i];
    }

    bufferTail = sliceBuffer(bufferTail, 2 + msgLength.length);
    msgLength = parseInt(msgLength);

    var msg = sliceBuffer(bufferTail, 0, msgLength);
    if (isString) {
      try {
        msg = String.fromCharCode.apply(null, new Uint8Array(msg));
      } catch (e) {
        // iPhone Safari doesn't let you apply to typed arrays
        var typed = new Uint8Array(msg);
        msg = '';
        for (var i = 0; i < typed.length; i++) {
          msg += String.fromCharCode(typed[i]);
        }
      }
    }

    buffers.push(msg);
    bufferTail = sliceBuffer(bufferTail, msgLength);
  }

  var total = buffers.length;
  buffers.forEach(function(buffer, i) {
    callback(exports.decodePacket(buffer, binaryType, true), i, total);
  });
};

}).call(this,typeof global !== "undefined" ? global : typeof self !== "undefined" ? self : typeof window !== "undefined" ? window : {})
},{"./keys":24,"./utf8":25,"after":1,"arraybuffer.slice":2,"base64-arraybuffer":6,"blob":7,"has-binary2":26}],24:[function(require,module,exports){

/**
 * Gets the keys for an object.
 *
 * @return {Array} keys
 * @api private
 */

module.exports = Object.keys || function keys (obj){
  var arr = [];
  var has = Object.prototype.hasOwnProperty;

  for (var i in obj) {
    if (has.call(obj, i)) {
      arr.push(i);
    }
  }
  return arr;
};

},{}],25:[function(require,module,exports){
(function (global){
/*! https://mths.be/utf8js v2.1.2 by @mathias */
;(function(root) {

	// Detect free variables `exports`
	var freeExports = typeof exports == 'object' && exports;

	// Detect free variable `module`
	var freeModule = typeof module == 'object' && module &&
		module.exports == freeExports && module;

	// Detect free variable `global`, from Node.js or Browserified code,
	// and use it as `root`
	var freeGlobal = typeof global == 'object' && global;
	if (freeGlobal.global === freeGlobal || freeGlobal.window === freeGlobal) {
		root = freeGlobal;
	}

	/*--------------------------------------------------------------------------*/

	var stringFromCharCode = String.fromCharCode;

	// Taken from https://mths.be/punycode
	function ucs2decode(string) {
		var output = [];
		var counter = 0;
		var length = string.length;
		var value;
		var extra;
		while (counter < length) {
			value = string.charCodeAt(counter++);
			if (value >= 0xD800 && value <= 0xDBFF && counter < length) {
				// high surrogate, and there is a next character
				extra = string.charCodeAt(counter++);
				if ((extra & 0xFC00) == 0xDC00) { // low surrogate
					output.push(((value & 0x3FF) << 10) + (extra & 0x3FF) + 0x10000);
				} else {
					// unmatched surrogate; only append this code unit, in case the next
					// code unit is the high surrogate of a surrogate pair
					output.push(value);
					counter--;
				}
			} else {
				output.push(value);
			}
		}
		return output;
	}

	// Taken from https://mths.be/punycode
	function ucs2encode(array) {
		var length = array.length;
		var index = -1;
		var value;
		var output = '';
		while (++index < length) {
			value = array[index];
			if (value > 0xFFFF) {
				value -= 0x10000;
				output += stringFromCharCode(value >>> 10 & 0x3FF | 0xD800);
				value = 0xDC00 | value & 0x3FF;
			}
			output += stringFromCharCode(value);
		}
		return output;
	}

	function checkScalarValue(codePoint, strict) {
		if (codePoint >= 0xD800 && codePoint <= 0xDFFF) {
			if (strict) {
				throw Error(
					'Lone surrogate U+' + codePoint.toString(16).toUpperCase() +
					' is not a scalar value'
				);
			}
			return false;
		}
		return true;
	}
	/*--------------------------------------------------------------------------*/

	function createByte(codePoint, shift) {
		return stringFromCharCode(((codePoint >> shift) & 0x3F) | 0x80);
	}

	function encodeCodePoint(codePoint, strict) {
		if ((codePoint & 0xFFFFFF80) == 0) { // 1-byte sequence
			return stringFromCharCode(codePoint);
		}
		var symbol = '';
		if ((codePoint & 0xFFFFF800) == 0) { // 2-byte sequence
			symbol = stringFromCharCode(((codePoint >> 6) & 0x1F) | 0xC0);
		}
		else if ((codePoint & 0xFFFF0000) == 0) { // 3-byte sequence
			if (!checkScalarValue(codePoint, strict)) {
				codePoint = 0xFFFD;
			}
			symbol = stringFromCharCode(((codePoint >> 12) & 0x0F) | 0xE0);
			symbol += createByte(codePoint, 6);
		}
		else if ((codePoint & 0xFFE00000) == 0) { // 4-byte sequence
			symbol = stringFromCharCode(((codePoint >> 18) & 0x07) | 0xF0);
			symbol += createByte(codePoint, 12);
			symbol += createByte(codePoint, 6);
		}
		symbol += stringFromCharCode((codePoint & 0x3F) | 0x80);
		return symbol;
	}

	function utf8encode(string, opts) {
		opts = opts || {};
		var strict = false !== opts.strict;

		var codePoints = ucs2decode(string);
		var length = codePoints.length;
		var index = -1;
		var codePoint;
		var byteString = '';
		while (++index < length) {
			codePoint = codePoints[index];
			byteString += encodeCodePoint(codePoint, strict);
		}
		return byteString;
	}

	/*--------------------------------------------------------------------------*/

	function readContinuationByte() {
		if (byteIndex >= byteCount) {
			throw Error('Invalid byte index');
		}

		var continuationByte = byteArray[byteIndex] & 0xFF;
		byteIndex++;

		if ((continuationByte & 0xC0) == 0x80) {
			return continuationByte & 0x3F;
		}

		// If we end up here, it’s not a continuation byte
		throw Error('Invalid continuation byte');
	}

	function decodeSymbol(strict) {
		var byte1;
		var byte2;
		var byte3;
		var byte4;
		var codePoint;

		if (byteIndex > byteCount) {
			throw Error('Invalid byte index');
		}

		if (byteIndex == byteCount) {
			return false;
		}

		// Read first byte
		byte1 = byteArray[byteIndex] & 0xFF;
		byteIndex++;

		// 1-byte sequence (no continuation bytes)
		if ((byte1 & 0x80) == 0) {
			return byte1;
		}

		// 2-byte sequence
		if ((byte1 & 0xE0) == 0xC0) {
			byte2 = readContinuationByte();
			codePoint = ((byte1 & 0x1F) << 6) | byte2;
			if (codePoint >= 0x80) {
				return codePoint;
			} else {
				throw Error('Invalid continuation byte');
			}
		}

		// 3-byte sequence (may include unpaired surrogates)
		if ((byte1 & 0xF0) == 0xE0) {
			byte2 = readContinuationByte();
			byte3 = readContinuationByte();
			codePoint = ((byte1 & 0x0F) << 12) | (byte2 << 6) | byte3;
			if (codePoint >= 0x0800) {
				return checkScalarValue(codePoint, strict) ? codePoint : 0xFFFD;
			} else {
				throw Error('Invalid continuation byte');
			}
		}

		// 4-byte sequence
		if ((byte1 & 0xF8) == 0xF0) {
			byte2 = readContinuationByte();
			byte3 = readContinuationByte();
			byte4 = readContinuationByte();
			codePoint = ((byte1 & 0x07) << 0x12) | (byte2 << 0x0C) |
				(byte3 << 0x06) | byte4;
			if (codePoint >= 0x010000 && codePoint <= 0x10FFFF) {
				return codePoint;
			}
		}

		throw Error('Invalid UTF-8 detected');
	}

	var byteArray;
	var byteCount;
	var byteIndex;
	function utf8decode(byteString, opts) {
		opts = opts || {};
		var strict = false !== opts.strict;

		byteArray = ucs2decode(byteString);
		byteCount = byteArray.length;
		byteIndex = 0;
		var codePoints = [];
		var tmp;
		while ((tmp = decodeSymbol(strict)) !== false) {
			codePoints.push(tmp);
		}
		return ucs2encode(codePoints);
	}

	/*--------------------------------------------------------------------------*/

	var utf8 = {
		'version': '2.1.2',
		'encode': utf8encode,
		'decode': utf8decode
	};

	// Some AMD build optimizers, like r.js, check for specific condition patterns
	// like the following:
	if (
		typeof define == 'function' &&
		typeof define.amd == 'object' &&
		define.amd
	) {
		define(function() {
			return utf8;
		});
	}	else if (freeExports && !freeExports.nodeType) {
		if (freeModule) { // in Node.js or RingoJS v0.8.0+
			freeModule.exports = utf8;
		} else { // in Narwhal or RingoJS v0.7.0-
			var object = {};
			var hasOwnProperty = object.hasOwnProperty;
			for (var key in utf8) {
				hasOwnProperty.call(utf8, key) && (freeExports[key] = utf8[key]);
			}
		}
	} else { // in Rhino or a web browser
		root.utf8 = utf8;
	}

}(this));

}).call(this,typeof global !== "undefined" ? global : typeof self !== "undefined" ? self : typeof window !== "undefined" ? window : {})
},{}],26:[function(require,module,exports){
(function (global){
/* global Blob File */

/*
 * Module requirements.
 */

var isArray = require('isarray');

var toString = Object.prototype.toString;
var withNativeBlob = typeof global.Blob === 'function' || toString.call(global.Blob) === '[object BlobConstructor]';
var withNativeFile = typeof global.File === 'function' || toString.call(global.File) === '[object FileConstructor]';

/**
 * Module exports.
 */

module.exports = hasBinary;

/**
 * Checks for binary data.
 *
 * Supports Buffer, ArrayBuffer, Blob and File.
 *
 * @param {Object} anything
 * @api public
 */

function hasBinary (obj) {
  if (!obj || typeof obj !== 'object') {
    return false;
  }

  if (isArray(obj)) {
    for (var i = 0, l = obj.length; i < l; i++) {
      if (hasBinary(obj[i])) {
        return true;
      }
    }
    return false;
  }

  if ((typeof global.Buffer === 'function' && global.Buffer.isBuffer && global.Buffer.isBuffer(obj)) ||
     (typeof global.ArrayBuffer === 'function' && obj instanceof ArrayBuffer) ||
     (withNativeBlob && obj instanceof Blob) ||
     (withNativeFile && obj instanceof File)
    ) {
    return true;
  }

  // see: https://github.com/Automattic/has-binary/pull/4
  if (obj.toJSON && typeof obj.toJSON === 'function' && arguments.length === 1) {
    return hasBinary(obj.toJSON(), true);
  }

  for (var key in obj) {
    if (Object.prototype.hasOwnProperty.call(obj, key) && hasBinary(obj[key])) {
      return true;
    }
  }

  return false;
}

}).call(this,typeof global !== "undefined" ? global : typeof self !== "undefined" ? self : typeof window !== "undefined" ? window : {})
},{"isarray":27}],27:[function(require,module,exports){
var toString = {}.toString;

module.exports = Array.isArray || function (arr) {
  return toString.call(arr) == '[object Array]';
};

},{}],28:[function(require,module,exports){

/**
 * Module exports.
 *
 * Logic borrowed from Modernizr:
 *
 *   - https://github.com/Modernizr/Modernizr/blob/master/feature-detects/cors.js
 */

try {
  module.exports = typeof XMLHttpRequest !== 'undefined' &&
    'withCredentials' in new XMLHttpRequest();
} catch (err) {
  // if XMLHttp support is disabled in IE then it will throw
  // when trying to create
  module.exports = false;
}

},{}],29:[function(require,module,exports){

var indexOf = [].indexOf;

module.exports = function(arr, obj){
  if (indexOf) return arr.indexOf(obj);
  for (var i = 0; i < arr.length; ++i) {
    if (arr[i] === obj) return i;
  }
  return -1;
};
},{}],30:[function(require,module,exports){
//! moment.js locale configuration

;(function (global, factory) {
   typeof exports === 'object' && typeof module !== 'undefined'
       && typeof require === 'function' ? factory(require('../moment')) :
   typeof define === 'function' && define.amd ? define(['../moment'], factory) :
   factory(global.moment)
}(this, (function (moment) { 'use strict';


var monthsShortDot = 'ene._feb._mar._abr._may._jun._jul._ago._sep._oct._nov._dic.'.split('_'),
    monthsShort = 'ene_feb_mar_abr_may_jun_jul_ago_sep_oct_nov_dic'.split('_');

var monthsParse = [/^ene/i, /^feb/i, /^mar/i, /^abr/i, /^may/i, /^jun/i, /^jul/i, /^ago/i, /^sep/i, /^oct/i, /^nov/i, /^dic/i];
var monthsRegex = /^(enero|febrero|marzo|abril|mayo|junio|julio|agosto|septiembre|octubre|noviembre|diciembre|ene\.?|feb\.?|mar\.?|abr\.?|may\.?|jun\.?|jul\.?|ago\.?|sep\.?|oct\.?|nov\.?|dic\.?)/i;

var es = moment.defineLocale('es', {
    months : 'enero_febrero_marzo_abril_mayo_junio_julio_agosto_septiembre_octubre_noviembre_diciembre'.split('_'),
    monthsShort : function (m, format) {
        if (!m) {
            return monthsShortDot;
        } else if (/-MMM-/.test(format)) {
            return monthsShort[m.month()];
        } else {
            return monthsShortDot[m.month()];
        }
    },
    monthsRegex : monthsRegex,
    monthsShortRegex : monthsRegex,
    monthsStrictRegex : /^(enero|febrero|marzo|abril|mayo|junio|julio|agosto|septiembre|octubre|noviembre|diciembre)/i,
    monthsShortStrictRegex : /^(ene\.?|feb\.?|mar\.?|abr\.?|may\.?|jun\.?|jul\.?|ago\.?|sep\.?|oct\.?|nov\.?|dic\.?)/i,
    monthsParse : monthsParse,
    longMonthsParse : monthsParse,
    shortMonthsParse : monthsParse,
    weekdays : 'domingo_lunes_martes_miércoles_jueves_viernes_sábado'.split('_'),
    weekdaysShort : 'dom._lun._mar._mié._jue._vie._sáb.'.split('_'),
    weekdaysMin : 'do_lu_ma_mi_ju_vi_sá'.split('_'),
    weekdaysParseExact : true,
    longDateFormat : {
        LT : 'H:mm',
        LTS : 'H:mm:ss',
        L : 'DD/MM/YYYY',
        LL : 'D [de] MMMM [de] YYYY',
        LLL : 'D [de] MMMM [de] YYYY H:mm',
        LLLL : 'dddd, D [de] MMMM [de] YYYY H:mm'
    },
    calendar : {
        sameDay : function () {
            return '[hoy a la' + ((this.hours() !== 1) ? 's' : '') + '] LT';
        },
        nextDay : function () {
            return '[mañana a la' + ((this.hours() !== 1) ? 's' : '') + '] LT';
        },
        nextWeek : function () {
            return 'dddd [a la' + ((this.hours() !== 1) ? 's' : '') + '] LT';
        },
        lastDay : function () {
            return '[ayer a la' + ((this.hours() !== 1) ? 's' : '') + '] LT';
        },
        lastWeek : function () {
            return '[el] dddd [pasado a la' + ((this.hours() !== 1) ? 's' : '') + '] LT';
        },
        sameElse : 'L'
    },
    relativeTime : {
        future : 'en %s',
        past : 'hace %s',
        s : 'unos segundos',
        ss : '%d segundos',
        m : 'un minuto',
        mm : '%d minutos',
        h : 'una hora',
        hh : '%d horas',
        d : 'un día',
        dd : '%d días',
        M : 'un mes',
        MM : '%d meses',
        y : 'un año',
        yy : '%d años'
    },
    dayOfMonthOrdinalParse : /\d{1,2}º/,
    ordinal : '%dº',
    week : {
        dow : 1, // Monday is the first day of the week.
        doy : 4  // The week that contains Jan 4th is the first week of the year.
    }
});

return es;

})));

},{"../moment":31}],31:[function(require,module,exports){
//! moment.js

;(function (global, factory) {
    typeof exports === 'object' && typeof module !== 'undefined' ? module.exports = factory() :
    typeof define === 'function' && define.amd ? define(factory) :
    global.moment = factory()
}(this, (function () { 'use strict';

var hookCallback;

function hooks () {
    return hookCallback.apply(null, arguments);
}

// This is done to register the method called with moment()
// without creating circular dependencies.
function setHookCallback (callback) {
    hookCallback = callback;
}

function isArray(input) {
    return input instanceof Array || Object.prototype.toString.call(input) === '[object Array]';
}

function isObject(input) {
    // IE8 will treat undefined and null as object if it wasn't for
    // input != null
    return input != null && Object.prototype.toString.call(input) === '[object Object]';
}

function isObjectEmpty(obj) {
    if (Object.getOwnPropertyNames) {
        return (Object.getOwnPropertyNames(obj).length === 0);
    } else {
        var k;
        for (k in obj) {
            if (obj.hasOwnProperty(k)) {
                return false;
            }
        }
        return true;
    }
}

function isUndefined(input) {
    return input === void 0;
}

function isNumber(input) {
    return typeof input === 'number' || Object.prototype.toString.call(input) === '[object Number]';
}

function isDate(input) {
    return input instanceof Date || Object.prototype.toString.call(input) === '[object Date]';
}

function map(arr, fn) {
    var res = [], i;
    for (i = 0; i < arr.length; ++i) {
        res.push(fn(arr[i], i));
    }
    return res;
}

function hasOwnProp(a, b) {
    return Object.prototype.hasOwnProperty.call(a, b);
}

function extend(a, b) {
    for (var i in b) {
        if (hasOwnProp(b, i)) {
            a[i] = b[i];
        }
    }

    if (hasOwnProp(b, 'toString')) {
        a.toString = b.toString;
    }

    if (hasOwnProp(b, 'valueOf')) {
        a.valueOf = b.valueOf;
    }

    return a;
}

function createUTC (input, format, locale, strict) {
    return createLocalOrUTC(input, format, locale, strict, true).utc();
}

function defaultParsingFlags() {
    // We need to deep clone this object.
    return {
        empty           : false,
        unusedTokens    : [],
        unusedInput     : [],
        overflow        : -2,
        charsLeftOver   : 0,
        nullInput       : false,
        invalidMonth    : null,
        invalidFormat   : false,
        userInvalidated : false,
        iso             : false,
        parsedDateParts : [],
        meridiem        : null,
        rfc2822         : false,
        weekdayMismatch : false
    };
}

function getParsingFlags(m) {
    if (m._pf == null) {
        m._pf = defaultParsingFlags();
    }
    return m._pf;
}

var some;
if (Array.prototype.some) {
    some = Array.prototype.some;
} else {
    some = function (fun) {
        var t = Object(this);
        var len = t.length >>> 0;

        for (var i = 0; i < len; i++) {
            if (i in t && fun.call(this, t[i], i, t)) {
                return true;
            }
        }

        return false;
    };
}

function isValid(m) {
    if (m._isValid == null) {
        var flags = getParsingFlags(m);
        var parsedParts = some.call(flags.parsedDateParts, function (i) {
            return i != null;
        });
        var isNowValid = !isNaN(m._d.getTime()) &&
            flags.overflow < 0 &&
            !flags.empty &&
            !flags.invalidMonth &&
            !flags.invalidWeekday &&
            !flags.weekdayMismatch &&
            !flags.nullInput &&
            !flags.invalidFormat &&
            !flags.userInvalidated &&
            (!flags.meridiem || (flags.meridiem && parsedParts));

        if (m._strict) {
            isNowValid = isNowValid &&
                flags.charsLeftOver === 0 &&
                flags.unusedTokens.length === 0 &&
                flags.bigHour === undefined;
        }

        if (Object.isFrozen == null || !Object.isFrozen(m)) {
            m._isValid = isNowValid;
        }
        else {
            return isNowValid;
        }
    }
    return m._isValid;
}

function createInvalid (flags) {
    var m = createUTC(NaN);
    if (flags != null) {
        extend(getParsingFlags(m), flags);
    }
    else {
        getParsingFlags(m).userInvalidated = true;
    }

    return m;
}

// Plugins that add properties should also add the key here (null value),
// so we can properly clone ourselves.
var momentProperties = hooks.momentProperties = [];

function copyConfig(to, from) {
    var i, prop, val;

    if (!isUndefined(from._isAMomentObject)) {
        to._isAMomentObject = from._isAMomentObject;
    }
    if (!isUndefined(from._i)) {
        to._i = from._i;
    }
    if (!isUndefined(from._f)) {
        to._f = from._f;
    }
    if (!isUndefined(from._l)) {
        to._l = from._l;
    }
    if (!isUndefined(from._strict)) {
        to._strict = from._strict;
    }
    if (!isUndefined(from._tzm)) {
        to._tzm = from._tzm;
    }
    if (!isUndefined(from._isUTC)) {
        to._isUTC = from._isUTC;
    }
    if (!isUndefined(from._offset)) {
        to._offset = from._offset;
    }
    if (!isUndefined(from._pf)) {
        to._pf = getParsingFlags(from);
    }
    if (!isUndefined(from._locale)) {
        to._locale = from._locale;
    }

    if (momentProperties.length > 0) {
        for (i = 0; i < momentProperties.length; i++) {
            prop = momentProperties[i];
            val = from[prop];
            if (!isUndefined(val)) {
                to[prop] = val;
            }
        }
    }

    return to;
}

var updateInProgress = false;

// Moment prototype object
function Moment(config) {
    copyConfig(this, config);
    this._d = new Date(config._d != null ? config._d.getTime() : NaN);
    if (!this.isValid()) {
        this._d = new Date(NaN);
    }
    // Prevent infinite loop in case updateOffset creates new moment
    // objects.
    if (updateInProgress === false) {
        updateInProgress = true;
        hooks.updateOffset(this);
        updateInProgress = false;
    }
}

function isMoment (obj) {
    return obj instanceof Moment || (obj != null && obj._isAMomentObject != null);
}

function absFloor (number) {
    if (number < 0) {
        // -0 -> 0
        return Math.ceil(number) || 0;
    } else {
        return Math.floor(number);
    }
}

function toInt(argumentForCoercion) {
    var coercedNumber = +argumentForCoercion,
        value = 0;

    if (coercedNumber !== 0 && isFinite(coercedNumber)) {
        value = absFloor(coercedNumber);
    }

    return value;
}

// compare two arrays, return the number of differences
function compareArrays(array1, array2, dontConvert) {
    var len = Math.min(array1.length, array2.length),
        lengthDiff = Math.abs(array1.length - array2.length),
        diffs = 0,
        i;
    for (i = 0; i < len; i++) {
        if ((dontConvert && array1[i] !== array2[i]) ||
            (!dontConvert && toInt(array1[i]) !== toInt(array2[i]))) {
            diffs++;
        }
    }
    return diffs + lengthDiff;
}

function warn(msg) {
    if (hooks.suppressDeprecationWarnings === false &&
            (typeof console !==  'undefined') && console.warn) {
        console.warn('Deprecation warning: ' + msg);
    }
}

function deprecate(msg, fn) {
    var firstTime = true;

    return extend(function () {
        if (hooks.deprecationHandler != null) {
            hooks.deprecationHandler(null, msg);
        }
        if (firstTime) {
            var args = [];
            var arg;
            for (var i = 0; i < arguments.length; i++) {
                arg = '';
                if (typeof arguments[i] === 'object') {
                    arg += '\n[' + i + '] ';
                    for (var key in arguments[0]) {
                        arg += key + ': ' + arguments[0][key] + ', ';
                    }
                    arg = arg.slice(0, -2); // Remove trailing comma and space
                } else {
                    arg = arguments[i];
                }
                args.push(arg);
            }
            warn(msg + '\nArguments: ' + Array.prototype.slice.call(args).join('') + '\n' + (new Error()).stack);
            firstTime = false;
        }
        return fn.apply(this, arguments);
    }, fn);
}

var deprecations = {};

function deprecateSimple(name, msg) {
    if (hooks.deprecationHandler != null) {
        hooks.deprecationHandler(name, msg);
    }
    if (!deprecations[name]) {
        warn(msg);
        deprecations[name] = true;
    }
}

hooks.suppressDeprecationWarnings = false;
hooks.deprecationHandler = null;

function isFunction(input) {
    return input instanceof Function || Object.prototype.toString.call(input) === '[object Function]';
}

function set (config) {
    var prop, i;
    for (i in config) {
        prop = config[i];
        if (isFunction(prop)) {
            this[i] = prop;
        } else {
            this['_' + i] = prop;
        }
    }
    this._config = config;
    // Lenient ordinal parsing accepts just a number in addition to
    // number + (possibly) stuff coming from _dayOfMonthOrdinalParse.
    // TODO: Remove "ordinalParse" fallback in next major release.
    this._dayOfMonthOrdinalParseLenient = new RegExp(
        (this._dayOfMonthOrdinalParse.source || this._ordinalParse.source) +
            '|' + (/\d{1,2}/).source);
}

function mergeConfigs(parentConfig, childConfig) {
    var res = extend({}, parentConfig), prop;
    for (prop in childConfig) {
        if (hasOwnProp(childConfig, prop)) {
            if (isObject(parentConfig[prop]) && isObject(childConfig[prop])) {
                res[prop] = {};
                extend(res[prop], parentConfig[prop]);
                extend(res[prop], childConfig[prop]);
            } else if (childConfig[prop] != null) {
                res[prop] = childConfig[prop];
            } else {
                delete res[prop];
            }
        }
    }
    for (prop in parentConfig) {
        if (hasOwnProp(parentConfig, prop) &&
                !hasOwnProp(childConfig, prop) &&
                isObject(parentConfig[prop])) {
            // make sure changes to properties don't modify parent config
            res[prop] = extend({}, res[prop]);
        }
    }
    return res;
}

function Locale(config) {
    if (config != null) {
        this.set(config);
    }
}

var keys;

if (Object.keys) {
    keys = Object.keys;
} else {
    keys = function (obj) {
        var i, res = [];
        for (i in obj) {
            if (hasOwnProp(obj, i)) {
                res.push(i);
            }
        }
        return res;
    };
}

var defaultCalendar = {
    sameDay : '[Today at] LT',
    nextDay : '[Tomorrow at] LT',
    nextWeek : 'dddd [at] LT',
    lastDay : '[Yesterday at] LT',
    lastWeek : '[Last] dddd [at] LT',
    sameElse : 'L'
};

function calendar (key, mom, now) {
    var output = this._calendar[key] || this._calendar['sameElse'];
    return isFunction(output) ? output.call(mom, now) : output;
}

var defaultLongDateFormat = {
    LTS  : 'h:mm:ss A',
    LT   : 'h:mm A',
    L    : 'MM/DD/YYYY',
    LL   : 'MMMM D, YYYY',
    LLL  : 'MMMM D, YYYY h:mm A',
    LLLL : 'dddd, MMMM D, YYYY h:mm A'
};

function longDateFormat (key) {
    var format = this._longDateFormat[key],
        formatUpper = this._longDateFormat[key.toUpperCase()];

    if (format || !formatUpper) {
        return format;
    }

    this._longDateFormat[key] = formatUpper.replace(/MMMM|MM|DD|dddd/g, function (val) {
        return val.slice(1);
    });

    return this._longDateFormat[key];
}

var defaultInvalidDate = 'Invalid date';

function invalidDate () {
    return this._invalidDate;
}

var defaultOrdinal = '%d';
var defaultDayOfMonthOrdinalParse = /\d{1,2}/;

function ordinal (number) {
    return this._ordinal.replace('%d', number);
}

var defaultRelativeTime = {
    future : 'in %s',
    past   : '%s ago',
    s  : 'a few seconds',
    ss : '%d seconds',
    m  : 'a minute',
    mm : '%d minutes',
    h  : 'an hour',
    hh : '%d hours',
    d  : 'a day',
    dd : '%d days',
    M  : 'a month',
    MM : '%d months',
    y  : 'a year',
    yy : '%d years'
};

function relativeTime (number, withoutSuffix, string, isFuture) {
    var output = this._relativeTime[string];
    return (isFunction(output)) ?
        output(number, withoutSuffix, string, isFuture) :
        output.replace(/%d/i, number);
}

function pastFuture (diff, output) {
    var format = this._relativeTime[diff > 0 ? 'future' : 'past'];
    return isFunction(format) ? format(output) : format.replace(/%s/i, output);
}

var aliases = {};

function addUnitAlias (unit, shorthand) {
    var lowerCase = unit.toLowerCase();
    aliases[lowerCase] = aliases[lowerCase + 's'] = aliases[shorthand] = unit;
}

function normalizeUnits(units) {
    return typeof units === 'string' ? aliases[units] || aliases[units.toLowerCase()] : undefined;
}

function normalizeObjectUnits(inputObject) {
    var normalizedInput = {},
        normalizedProp,
        prop;

    for (prop in inputObject) {
        if (hasOwnProp(inputObject, prop)) {
            normalizedProp = normalizeUnits(prop);
            if (normalizedProp) {
                normalizedInput[normalizedProp] = inputObject[prop];
            }
        }
    }

    return normalizedInput;
}

var priorities = {};

function addUnitPriority(unit, priority) {
    priorities[unit] = priority;
}

function getPrioritizedUnits(unitsObj) {
    var units = [];
    for (var u in unitsObj) {
        units.push({unit: u, priority: priorities[u]});
    }
    units.sort(function (a, b) {
        return a.priority - b.priority;
    });
    return units;
}

function zeroFill(number, targetLength, forceSign) {
    var absNumber = '' + Math.abs(number),
        zerosToFill = targetLength - absNumber.length,
        sign = number >= 0;
    return (sign ? (forceSign ? '+' : '') : '-') +
        Math.pow(10, Math.max(0, zerosToFill)).toString().substr(1) + absNumber;
}

var formattingTokens = /(\[[^\[]*\])|(\\)?([Hh]mm(ss)?|Mo|MM?M?M?|Do|DDDo|DD?D?D?|ddd?d?|do?|w[o|w]?|W[o|W]?|Qo?|YYYYYY|YYYYY|YYYY|YY|gg(ggg?)?|GG(GGG?)?|e|E|a|A|hh?|HH?|kk?|mm?|ss?|S{1,9}|x|X|zz?|ZZ?|.)/g;

var localFormattingTokens = /(\[[^\[]*\])|(\\)?(LTS|LT|LL?L?L?|l{1,4})/g;

var formatFunctions = {};

var formatTokenFunctions = {};

// token:    'M'
// padded:   ['MM', 2]
// ordinal:  'Mo'
// callback: function () { this.month() + 1 }
function addFormatToken (token, padded, ordinal, callback) {
    var func = callback;
    if (typeof callback === 'string') {
        func = function () {
            return this[callback]();
        };
    }
    if (token) {
        formatTokenFunctions[token] = func;
    }
    if (padded) {
        formatTokenFunctions[padded[0]] = function () {
            return zeroFill(func.apply(this, arguments), padded[1], padded[2]);
        };
    }
    if (ordinal) {
        formatTokenFunctions[ordinal] = function () {
            return this.localeData().ordinal(func.apply(this, arguments), token);
        };
    }
}

function removeFormattingTokens(input) {
    if (input.match(/\[[\s\S]/)) {
        return input.replace(/^\[|\]$/g, '');
    }
    return input.replace(/\\/g, '');
}

function makeFormatFunction(format) {
    var array = format.match(formattingTokens), i, length;

    for (i = 0, length = array.length; i < length; i++) {
        if (formatTokenFunctions[array[i]]) {
            array[i] = formatTokenFunctions[array[i]];
        } else {
            array[i] = removeFormattingTokens(array[i]);
        }
    }

    return function (mom) {
        var output = '', i;
        for (i = 0; i < length; i++) {
            output += isFunction(array[i]) ? array[i].call(mom, format) : array[i];
        }
        return output;
    };
}

// format date using native date object
function formatMoment(m, format) {
    if (!m.isValid()) {
        return m.localeData().invalidDate();
    }

    format = expandFormat(format, m.localeData());
    formatFunctions[format] = formatFunctions[format] || makeFormatFunction(format);

    return formatFunctions[format](m);
}

function expandFormat(format, locale) {
    var i = 5;

    function replaceLongDateFormatTokens(input) {
        return locale.longDateFormat(input) || input;
    }

    localFormattingTokens.lastIndex = 0;
    while (i >= 0 && localFormattingTokens.test(format)) {
        format = format.replace(localFormattingTokens, replaceLongDateFormatTokens);
        localFormattingTokens.lastIndex = 0;
        i -= 1;
    }

    return format;
}

var match1         = /\d/;            //       0 - 9
var match2         = /\d\d/;          //      00 - 99
var match3         = /\d{3}/;         //     000 - 999
var match4         = /\d{4}/;         //    0000 - 9999
var match6         = /[+-]?\d{6}/;    // -999999 - 999999
var match1to2      = /\d\d?/;         //       0 - 99
var match3to4      = /\d\d\d\d?/;     //     999 - 9999
var match5to6      = /\d\d\d\d\d\d?/; //   99999 - 999999
var match1to3      = /\d{1,3}/;       //       0 - 999
var match1to4      = /\d{1,4}/;       //       0 - 9999
var match1to6      = /[+-]?\d{1,6}/;  // -999999 - 999999

var matchUnsigned  = /\d+/;           //       0 - inf
var matchSigned    = /[+-]?\d+/;      //    -inf - inf

var matchOffset    = /Z|[+-]\d\d:?\d\d/gi; // +00:00 -00:00 +0000 -0000 or Z
var matchShortOffset = /Z|[+-]\d\d(?::?\d\d)?/gi; // +00 -00 +00:00 -00:00 +0000 -0000 or Z

var matchTimestamp = /[+-]?\d+(\.\d{1,3})?/; // 123456789 123456789.123

// any word (or two) characters or numbers including two/three word month in arabic.
// includes scottish gaelic two word and hyphenated months
var matchWord = /[0-9]{0,256}['a-z\u00A0-\u05FF\u0700-\uD7FF\uF900-\uFDCF\uFDF0-\uFF07\uFF10-\uFFEF]{1,256}|[\u0600-\u06FF\/]{1,256}(\s*?[\u0600-\u06FF]{1,256}){1,2}/i;

var regexes = {};

function addRegexToken (token, regex, strictRegex) {
    regexes[token] = isFunction(regex) ? regex : function (isStrict, localeData) {
        return (isStrict && strictRegex) ? strictRegex : regex;
    };
}

function getParseRegexForToken (token, config) {
    if (!hasOwnProp(regexes, token)) {
        return new RegExp(unescapeFormat(token));
    }

    return regexes[token](config._strict, config._locale);
}

// Code from http://stackoverflow.com/questions/3561493/is-there-a-regexp-escape-function-in-javascript
function unescapeFormat(s) {
    return regexEscape(s.replace('\\', '').replace(/\\(\[)|\\(\])|\[([^\]\[]*)\]|\\(.)/g, function (matched, p1, p2, p3, p4) {
        return p1 || p2 || p3 || p4;
    }));
}

function regexEscape(s) {
    return s.replace(/[-\/\\^$*+?.()|[\]{}]/g, '\\$&');
}

var tokens = {};

function addParseToken (token, callback) {
    var i, func = callback;
    if (typeof token === 'string') {
        token = [token];
    }
    if (isNumber(callback)) {
        func = function (input, array) {
            array[callback] = toInt(input);
        };
    }
    for (i = 0; i < token.length; i++) {
        tokens[token[i]] = func;
    }
}

function addWeekParseToken (token, callback) {
    addParseToken(token, function (input, array, config, token) {
        config._w = config._w || {};
        callback(input, config._w, config, token);
    });
}

function addTimeToArrayFromToken(token, input, config) {
    if (input != null && hasOwnProp(tokens, token)) {
        tokens[token](input, config._a, config, token);
    }
}

var YEAR = 0;
var MONTH = 1;
var DATE = 2;
var HOUR = 3;
var MINUTE = 4;
var SECOND = 5;
var MILLISECOND = 6;
var WEEK = 7;
var WEEKDAY = 8;

// FORMATTING

addFormatToken('Y', 0, 0, function () {
    var y = this.year();
    return y <= 9999 ? '' + y : '+' + y;
});

addFormatToken(0, ['YY', 2], 0, function () {
    return this.year() % 100;
});

addFormatToken(0, ['YYYY',   4],       0, 'year');
addFormatToken(0, ['YYYYY',  5],       0, 'year');
addFormatToken(0, ['YYYYYY', 6, true], 0, 'year');

// ALIASES

addUnitAlias('year', 'y');

// PRIORITIES

addUnitPriority('year', 1);

// PARSING

addRegexToken('Y',      matchSigned);
addRegexToken('YY',     match1to2, match2);
addRegexToken('YYYY',   match1to4, match4);
addRegexToken('YYYYY',  match1to6, match6);
addRegexToken('YYYYYY', match1to6, match6);

addParseToken(['YYYYY', 'YYYYYY'], YEAR);
addParseToken('YYYY', function (input, array) {
    array[YEAR] = input.length === 2 ? hooks.parseTwoDigitYear(input) : toInt(input);
});
addParseToken('YY', function (input, array) {
    array[YEAR] = hooks.parseTwoDigitYear(input);
});
addParseToken('Y', function (input, array) {
    array[YEAR] = parseInt(input, 10);
});

// HELPERS

function daysInYear(year) {
    return isLeapYear(year) ? 366 : 365;
}

function isLeapYear(year) {
    return (year % 4 === 0 && year % 100 !== 0) || year % 400 === 0;
}

// HOOKS

hooks.parseTwoDigitYear = function (input) {
    return toInt(input) + (toInt(input) > 68 ? 1900 : 2000);
};

// MOMENTS

var getSetYear = makeGetSet('FullYear', true);

function getIsLeapYear () {
    return isLeapYear(this.year());
}

function makeGetSet (unit, keepTime) {
    return function (value) {
        if (value != null) {
            set$1(this, unit, value);
            hooks.updateOffset(this, keepTime);
            return this;
        } else {
            return get(this, unit);
        }
    };
}

function get (mom, unit) {
    return mom.isValid() ?
        mom._d['get' + (mom._isUTC ? 'UTC' : '') + unit]() : NaN;
}

function set$1 (mom, unit, value) {
    if (mom.isValid() && !isNaN(value)) {
        if (unit === 'FullYear' && isLeapYear(mom.year()) && mom.month() === 1 && mom.date() === 29) {
            mom._d['set' + (mom._isUTC ? 'UTC' : '') + unit](value, mom.month(), daysInMonth(value, mom.month()));
        }
        else {
            mom._d['set' + (mom._isUTC ? 'UTC' : '') + unit](value);
        }
    }
}

// MOMENTS

function stringGet (units) {
    units = normalizeUnits(units);
    if (isFunction(this[units])) {
        return this[units]();
    }
    return this;
}


function stringSet (units, value) {
    if (typeof units === 'object') {
        units = normalizeObjectUnits(units);
        var prioritized = getPrioritizedUnits(units);
        for (var i = 0; i < prioritized.length; i++) {
            this[prioritized[i].unit](units[prioritized[i].unit]);
        }
    } else {
        units = normalizeUnits(units);
        if (isFunction(this[units])) {
            return this[units](value);
        }
    }
    return this;
}

function mod(n, x) {
    return ((n % x) + x) % x;
}

var indexOf;

if (Array.prototype.indexOf) {
    indexOf = Array.prototype.indexOf;
} else {
    indexOf = function (o) {
        // I know
        var i;
        for (i = 0; i < this.length; ++i) {
            if (this[i] === o) {
                return i;
            }
        }
        return -1;
    };
}

function daysInMonth(year, month) {
    if (isNaN(year) || isNaN(month)) {
        return NaN;
    }
    var modMonth = mod(month, 12);
    year += (month - modMonth) / 12;
    return modMonth === 1 ? (isLeapYear(year) ? 29 : 28) : (31 - modMonth % 7 % 2);
}

// FORMATTING

addFormatToken('M', ['MM', 2], 'Mo', function () {
    return this.month() + 1;
});

addFormatToken('MMM', 0, 0, function (format) {
    return this.localeData().monthsShort(this, format);
});

addFormatToken('MMMM', 0, 0, function (format) {
    return this.localeData().months(this, format);
});

// ALIASES

addUnitAlias('month', 'M');

// PRIORITY

addUnitPriority('month', 8);

// PARSING

addRegexToken('M',    match1to2);
addRegexToken('MM',   match1to2, match2);
addRegexToken('MMM',  function (isStrict, locale) {
    return locale.monthsShortRegex(isStrict);
});
addRegexToken('MMMM', function (isStrict, locale) {
    return locale.monthsRegex(isStrict);
});

addParseToken(['M', 'MM'], function (input, array) {
    array[MONTH] = toInt(input) - 1;
});

addParseToken(['MMM', 'MMMM'], function (input, array, config, token) {
    var month = config._locale.monthsParse(input, token, config._strict);
    // if we didn't find a month name, mark the date as invalid.
    if (month != null) {
        array[MONTH] = month;
    } else {
        getParsingFlags(config).invalidMonth = input;
    }
});

// LOCALES

var MONTHS_IN_FORMAT = /D[oD]?(\[[^\[\]]*\]|\s)+MMMM?/;
var defaultLocaleMonths = 'January_February_March_April_May_June_July_August_September_October_November_December'.split('_');
function localeMonths (m, format) {
    if (!m) {
        return isArray(this._months) ? this._months :
            this._months['standalone'];
    }
    return isArray(this._months) ? this._months[m.month()] :
        this._months[(this._months.isFormat || MONTHS_IN_FORMAT).test(format) ? 'format' : 'standalone'][m.month()];
}

var defaultLocaleMonthsShort = 'Jan_Feb_Mar_Apr_May_Jun_Jul_Aug_Sep_Oct_Nov_Dec'.split('_');
function localeMonthsShort (m, format) {
    if (!m) {
        return isArray(this._monthsShort) ? this._monthsShort :
            this._monthsShort['standalone'];
    }
    return isArray(this._monthsShort) ? this._monthsShort[m.month()] :
        this._monthsShort[MONTHS_IN_FORMAT.test(format) ? 'format' : 'standalone'][m.month()];
}

function handleStrictParse(monthName, format, strict) {
    var i, ii, mom, llc = monthName.toLocaleLowerCase();
    if (!this._monthsParse) {
        // this is not used
        this._monthsParse = [];
        this._longMonthsParse = [];
        this._shortMonthsParse = [];
        for (i = 0; i < 12; ++i) {
            mom = createUTC([2000, i]);
            this._shortMonthsParse[i] = this.monthsShort(mom, '').toLocaleLowerCase();
            this._longMonthsParse[i] = this.months(mom, '').toLocaleLowerCase();
        }
    }

    if (strict) {
        if (format === 'MMM') {
            ii = indexOf.call(this._shortMonthsParse, llc);
            return ii !== -1 ? ii : null;
        } else {
            ii = indexOf.call(this._longMonthsParse, llc);
            return ii !== -1 ? ii : null;
        }
    } else {
        if (format === 'MMM') {
            ii = indexOf.call(this._shortMonthsParse, llc);
            if (ii !== -1) {
                return ii;
            }
            ii = indexOf.call(this._longMonthsParse, llc);
            return ii !== -1 ? ii : null;
        } else {
            ii = indexOf.call(this._longMonthsParse, llc);
            if (ii !== -1) {
                return ii;
            }
            ii = indexOf.call(this._shortMonthsParse, llc);
            return ii !== -1 ? ii : null;
        }
    }
}

function localeMonthsParse (monthName, format, strict) {
    var i, mom, regex;

    if (this._monthsParseExact) {
        return handleStrictParse.call(this, monthName, format, strict);
    }

    if (!this._monthsParse) {
        this._monthsParse = [];
        this._longMonthsParse = [];
        this._shortMonthsParse = [];
    }

    // TODO: add sorting
    // Sorting makes sure if one month (or abbr) is a prefix of another
    // see sorting in computeMonthsParse
    for (i = 0; i < 12; i++) {
        // make the regex if we don't have it already
        mom = createUTC([2000, i]);
        if (strict && !this._longMonthsParse[i]) {
            this._longMonthsParse[i] = new RegExp('^' + this.months(mom, '').replace('.', '') + '$', 'i');
            this._shortMonthsParse[i] = new RegExp('^' + this.monthsShort(mom, '').replace('.', '') + '$', 'i');
        }
        if (!strict && !this._monthsParse[i]) {
            regex = '^' + this.months(mom, '') + '|^' + this.monthsShort(mom, '');
            this._monthsParse[i] = new RegExp(regex.replace('.', ''), 'i');
        }
        // test the regex
        if (strict && format === 'MMMM' && this._longMonthsParse[i].test(monthName)) {
            return i;
        } else if (strict && format === 'MMM' && this._shortMonthsParse[i].test(monthName)) {
            return i;
        } else if (!strict && this._monthsParse[i].test(monthName)) {
            return i;
        }
    }
}

// MOMENTS

function setMonth (mom, value) {
    var dayOfMonth;

    if (!mom.isValid()) {
        // No op
        return mom;
    }

    if (typeof value === 'string') {
        if (/^\d+$/.test(value)) {
            value = toInt(value);
        } else {
            value = mom.localeData().monthsParse(value);
            // TODO: Another silent failure?
            if (!isNumber(value)) {
                return mom;
            }
        }
    }

    dayOfMonth = Math.min(mom.date(), daysInMonth(mom.year(), value));
    mom._d['set' + (mom._isUTC ? 'UTC' : '') + 'Month'](value, dayOfMonth);
    return mom;
}

function getSetMonth (value) {
    if (value != null) {
        setMonth(this, value);
        hooks.updateOffset(this, true);
        return this;
    } else {
        return get(this, 'Month');
    }
}

function getDaysInMonth () {
    return daysInMonth(this.year(), this.month());
}

var defaultMonthsShortRegex = matchWord;
function monthsShortRegex (isStrict) {
    if (this._monthsParseExact) {
        if (!hasOwnProp(this, '_monthsRegex')) {
            computeMonthsParse.call(this);
        }
        if (isStrict) {
            return this._monthsShortStrictRegex;
        } else {
            return this._monthsShortRegex;
        }
    } else {
        if (!hasOwnProp(this, '_monthsShortRegex')) {
            this._monthsShortRegex = defaultMonthsShortRegex;
        }
        return this._monthsShortStrictRegex && isStrict ?
            this._monthsShortStrictRegex : this._monthsShortRegex;
    }
}

var defaultMonthsRegex = matchWord;
function monthsRegex (isStrict) {
    if (this._monthsParseExact) {
        if (!hasOwnProp(this, '_monthsRegex')) {
            computeMonthsParse.call(this);
        }
        if (isStrict) {
            return this._monthsStrictRegex;
        } else {
            return this._monthsRegex;
        }
    } else {
        if (!hasOwnProp(this, '_monthsRegex')) {
            this._monthsRegex = defaultMonthsRegex;
        }
        return this._monthsStrictRegex && isStrict ?
            this._monthsStrictRegex : this._monthsRegex;
    }
}

function computeMonthsParse () {
    function cmpLenRev(a, b) {
        return b.length - a.length;
    }

    var shortPieces = [], longPieces = [], mixedPieces = [],
        i, mom;
    for (i = 0; i < 12; i++) {
        // make the regex if we don't have it already
        mom = createUTC([2000, i]);
        shortPieces.push(this.monthsShort(mom, ''));
        longPieces.push(this.months(mom, ''));
        mixedPieces.push(this.months(mom, ''));
        mixedPieces.push(this.monthsShort(mom, ''));
    }
    // Sorting makes sure if one month (or abbr) is a prefix of another it
    // will match the longer piece.
    shortPieces.sort(cmpLenRev);
    longPieces.sort(cmpLenRev);
    mixedPieces.sort(cmpLenRev);
    for (i = 0; i < 12; i++) {
        shortPieces[i] = regexEscape(shortPieces[i]);
        longPieces[i] = regexEscape(longPieces[i]);
    }
    for (i = 0; i < 24; i++) {
        mixedPieces[i] = regexEscape(mixedPieces[i]);
    }

    this._monthsRegex = new RegExp('^(' + mixedPieces.join('|') + ')', 'i');
    this._monthsShortRegex = this._monthsRegex;
    this._monthsStrictRegex = new RegExp('^(' + longPieces.join('|') + ')', 'i');
    this._monthsShortStrictRegex = new RegExp('^(' + shortPieces.join('|') + ')', 'i');
}

function createDate (y, m, d, h, M, s, ms) {
    // can't just apply() to create a date:
    // https://stackoverflow.com/q/181348
    var date = new Date(y, m, d, h, M, s, ms);

    // the date constructor remaps years 0-99 to 1900-1999
    if (y < 100 && y >= 0 && isFinite(date.getFullYear())) {
        date.setFullYear(y);
    }
    return date;
}

function createUTCDate (y) {
    var date = new Date(Date.UTC.apply(null, arguments));

    // the Date.UTC function remaps years 0-99 to 1900-1999
    if (y < 100 && y >= 0 && isFinite(date.getUTCFullYear())) {
        date.setUTCFullYear(y);
    }
    return date;
}

// start-of-first-week - start-of-year
function firstWeekOffset(year, dow, doy) {
    var // first-week day -- which january is always in the first week (4 for iso, 1 for other)
        fwd = 7 + dow - doy,
        // first-week day local weekday -- which local weekday is fwd
        fwdlw = (7 + createUTCDate(year, 0, fwd).getUTCDay() - dow) % 7;

    return -fwdlw + fwd - 1;
}

// https://en.wikipedia.org/wiki/ISO_week_date#Calculating_a_date_given_the_year.2C_week_number_and_weekday
function dayOfYearFromWeeks(year, week, weekday, dow, doy) {
    var localWeekday = (7 + weekday - dow) % 7,
        weekOffset = firstWeekOffset(year, dow, doy),
        dayOfYear = 1 + 7 * (week - 1) + localWeekday + weekOffset,
        resYear, resDayOfYear;

    if (dayOfYear <= 0) {
        resYear = year - 1;
        resDayOfYear = daysInYear(resYear) + dayOfYear;
    } else if (dayOfYear > daysInYear(year)) {
        resYear = year + 1;
        resDayOfYear = dayOfYear - daysInYear(year);
    } else {
        resYear = year;
        resDayOfYear = dayOfYear;
    }

    return {
        year: resYear,
        dayOfYear: resDayOfYear
    };
}

function weekOfYear(mom, dow, doy) {
    var weekOffset = firstWeekOffset(mom.year(), dow, doy),
        week = Math.floor((mom.dayOfYear() - weekOffset - 1) / 7) + 1,
        resWeek, resYear;

    if (week < 1) {
        resYear = mom.year() - 1;
        resWeek = week + weeksInYear(resYear, dow, doy);
    } else if (week > weeksInYear(mom.year(), dow, doy)) {
        resWeek = week - weeksInYear(mom.year(), dow, doy);
        resYear = mom.year() + 1;
    } else {
        resYear = mom.year();
        resWeek = week;
    }

    return {
        week: resWeek,
        year: resYear
    };
}

function weeksInYear(year, dow, doy) {
    var weekOffset = firstWeekOffset(year, dow, doy),
        weekOffsetNext = firstWeekOffset(year + 1, dow, doy);
    return (daysInYear(year) - weekOffset + weekOffsetNext) / 7;
}

// FORMATTING

addFormatToken('w', ['ww', 2], 'wo', 'week');
addFormatToken('W', ['WW', 2], 'Wo', 'isoWeek');

// ALIASES

addUnitAlias('week', 'w');
addUnitAlias('isoWeek', 'W');

// PRIORITIES

addUnitPriority('week', 5);
addUnitPriority('isoWeek', 5);

// PARSING

addRegexToken('w',  match1to2);
addRegexToken('ww', match1to2, match2);
addRegexToken('W',  match1to2);
addRegexToken('WW', match1to2, match2);

addWeekParseToken(['w', 'ww', 'W', 'WW'], function (input, week, config, token) {
    week[token.substr(0, 1)] = toInt(input);
});

// HELPERS

// LOCALES

function localeWeek (mom) {
    return weekOfYear(mom, this._week.dow, this._week.doy).week;
}

var defaultLocaleWeek = {
    dow : 0, // Sunday is the first day of the week.
    doy : 6  // The week that contains Jan 1st is the first week of the year.
};

function localeFirstDayOfWeek () {
    return this._week.dow;
}

function localeFirstDayOfYear () {
    return this._week.doy;
}

// MOMENTS

function getSetWeek (input) {
    var week = this.localeData().week(this);
    return input == null ? week : this.add((input - week) * 7, 'd');
}

function getSetISOWeek (input) {
    var week = weekOfYear(this, 1, 4).week;
    return input == null ? week : this.add((input - week) * 7, 'd');
}

// FORMATTING

addFormatToken('d', 0, 'do', 'day');

addFormatToken('dd', 0, 0, function (format) {
    return this.localeData().weekdaysMin(this, format);
});

addFormatToken('ddd', 0, 0, function (format) {
    return this.localeData().weekdaysShort(this, format);
});

addFormatToken('dddd', 0, 0, function (format) {
    return this.localeData().weekdays(this, format);
});

addFormatToken('e', 0, 0, 'weekday');
addFormatToken('E', 0, 0, 'isoWeekday');

// ALIASES

addUnitAlias('day', 'd');
addUnitAlias('weekday', 'e');
addUnitAlias('isoWeekday', 'E');

// PRIORITY
addUnitPriority('day', 11);
addUnitPriority('weekday', 11);
addUnitPriority('isoWeekday', 11);

// PARSING

addRegexToken('d',    match1to2);
addRegexToken('e',    match1to2);
addRegexToken('E',    match1to2);
addRegexToken('dd',   function (isStrict, locale) {
    return locale.weekdaysMinRegex(isStrict);
});
addRegexToken('ddd',   function (isStrict, locale) {
    return locale.weekdaysShortRegex(isStrict);
});
addRegexToken('dddd',   function (isStrict, locale) {
    return locale.weekdaysRegex(isStrict);
});

addWeekParseToken(['dd', 'ddd', 'dddd'], function (input, week, config, token) {
    var weekday = config._locale.weekdaysParse(input, token, config._strict);
    // if we didn't get a weekday name, mark the date as invalid
    if (weekday != null) {
        week.d = weekday;
    } else {
        getParsingFlags(config).invalidWeekday = input;
    }
});

addWeekParseToken(['d', 'e', 'E'], function (input, week, config, token) {
    week[token] = toInt(input);
});

// HELPERS

function parseWeekday(input, locale) {
    if (typeof input !== 'string') {
        return input;
    }

    if (!isNaN(input)) {
        return parseInt(input, 10);
    }

    input = locale.weekdaysParse(input);
    if (typeof input === 'number') {
        return input;
    }

    return null;
}

function parseIsoWeekday(input, locale) {
    if (typeof input === 'string') {
        return locale.weekdaysParse(input) % 7 || 7;
    }
    return isNaN(input) ? null : input;
}

// LOCALES

var defaultLocaleWeekdays = 'Sunday_Monday_Tuesday_Wednesday_Thursday_Friday_Saturday'.split('_');
function localeWeekdays (m, format) {
    if (!m) {
        return isArray(this._weekdays) ? this._weekdays :
            this._weekdays['standalone'];
    }
    return isArray(this._weekdays) ? this._weekdays[m.day()] :
        this._weekdays[this._weekdays.isFormat.test(format) ? 'format' : 'standalone'][m.day()];
}

var defaultLocaleWeekdaysShort = 'Sun_Mon_Tue_Wed_Thu_Fri_Sat'.split('_');
function localeWeekdaysShort (m) {
    return (m) ? this._weekdaysShort[m.day()] : this._weekdaysShort;
}

var defaultLocaleWeekdaysMin = 'Su_Mo_Tu_We_Th_Fr_Sa'.split('_');
function localeWeekdaysMin (m) {
    return (m) ? this._weekdaysMin[m.day()] : this._weekdaysMin;
}

function handleStrictParse$1(weekdayName, format, strict) {
    var i, ii, mom, llc = weekdayName.toLocaleLowerCase();
    if (!this._weekdaysParse) {
        this._weekdaysParse = [];
        this._shortWeekdaysParse = [];
        this._minWeekdaysParse = [];

        for (i = 0; i < 7; ++i) {
            mom = createUTC([2000, 1]).day(i);
            this._minWeekdaysParse[i] = this.weekdaysMin(mom, '').toLocaleLowerCase();
            this._shortWeekdaysParse[i] = this.weekdaysShort(mom, '').toLocaleLowerCase();
            this._weekdaysParse[i] = this.weekdays(mom, '').toLocaleLowerCase();
        }
    }

    if (strict) {
        if (format === 'dddd') {
            ii = indexOf.call(this._weekdaysParse, llc);
            return ii !== -1 ? ii : null;
        } else if (format === 'ddd') {
            ii = indexOf.call(this._shortWeekdaysParse, llc);
            return ii !== -1 ? ii : null;
        } else {
            ii = indexOf.call(this._minWeekdaysParse, llc);
            return ii !== -1 ? ii : null;
        }
    } else {
        if (format === 'dddd') {
            ii = indexOf.call(this._weekdaysParse, llc);
            if (ii !== -1) {
                return ii;
            }
            ii = indexOf.call(this._shortWeekdaysParse, llc);
            if (ii !== -1) {
                return ii;
            }
            ii = indexOf.call(this._minWeekdaysParse, llc);
            return ii !== -1 ? ii : null;
        } else if (format === 'ddd') {
            ii = indexOf.call(this._shortWeekdaysParse, llc);
            if (ii !== -1) {
                return ii;
            }
            ii = indexOf.call(this._weekdaysParse, llc);
            if (ii !== -1) {
                return ii;
            }
            ii = indexOf.call(this._minWeekdaysParse, llc);
            return ii !== -1 ? ii : null;
        } else {
            ii = indexOf.call(this._minWeekdaysParse, llc);
            if (ii !== -1) {
                return ii;
            }
            ii = indexOf.call(this._weekdaysParse, llc);
            if (ii !== -1) {
                return ii;
            }
            ii = indexOf.call(this._shortWeekdaysParse, llc);
            return ii !== -1 ? ii : null;
        }
    }
}

function localeWeekdaysParse (weekdayName, format, strict) {
    var i, mom, regex;

    if (this._weekdaysParseExact) {
        return handleStrictParse$1.call(this, weekdayName, format, strict);
    }

    if (!this._weekdaysParse) {
        this._weekdaysParse = [];
        this._minWeekdaysParse = [];
        this._shortWeekdaysParse = [];
        this._fullWeekdaysParse = [];
    }

    for (i = 0; i < 7; i++) {
        // make the regex if we don't have it already

        mom = createUTC([2000, 1]).day(i);
        if (strict && !this._fullWeekdaysParse[i]) {
            this._fullWeekdaysParse[i] = new RegExp('^' + this.weekdays(mom, '').replace('.', '\.?') + '$', 'i');
            this._shortWeekdaysParse[i] = new RegExp('^' + this.weekdaysShort(mom, '').replace('.', '\.?') + '$', 'i');
            this._minWeekdaysParse[i] = new RegExp('^' + this.weekdaysMin(mom, '').replace('.', '\.?') + '$', 'i');
        }
        if (!this._weekdaysParse[i]) {
            regex = '^' + this.weekdays(mom, '') + '|^' + this.weekdaysShort(mom, '') + '|^' + this.weekdaysMin(mom, '');
            this._weekdaysParse[i] = new RegExp(regex.replace('.', ''), 'i');
        }
        // test the regex
        if (strict && format === 'dddd' && this._fullWeekdaysParse[i].test(weekdayName)) {
            return i;
        } else if (strict && format === 'ddd' && this._shortWeekdaysParse[i].test(weekdayName)) {
            return i;
        } else if (strict && format === 'dd' && this._minWeekdaysParse[i].test(weekdayName)) {
            return i;
        } else if (!strict && this._weekdaysParse[i].test(weekdayName)) {
            return i;
        }
    }
}

// MOMENTS

function getSetDayOfWeek (input) {
    if (!this.isValid()) {
        return input != null ? this : NaN;
    }
    var day = this._isUTC ? this._d.getUTCDay() : this._d.getDay();
    if (input != null) {
        input = parseWeekday(input, this.localeData());
        return this.add(input - day, 'd');
    } else {
        return day;
    }
}

function getSetLocaleDayOfWeek (input) {
    if (!this.isValid()) {
        return input != null ? this : NaN;
    }
    var weekday = (this.day() + 7 - this.localeData()._week.dow) % 7;
    return input == null ? weekday : this.add(input - weekday, 'd');
}

function getSetISODayOfWeek (input) {
    if (!this.isValid()) {
        return input != null ? this : NaN;
    }

    // behaves the same as moment#day except
    // as a getter, returns 7 instead of 0 (1-7 range instead of 0-6)
    // as a setter, sunday should belong to the previous week.

    if (input != null) {
        var weekday = parseIsoWeekday(input, this.localeData());
        return this.day(this.day() % 7 ? weekday : weekday - 7);
    } else {
        return this.day() || 7;
    }
}

var defaultWeekdaysRegex = matchWord;
function weekdaysRegex (isStrict) {
    if (this._weekdaysParseExact) {
        if (!hasOwnProp(this, '_weekdaysRegex')) {
            computeWeekdaysParse.call(this);
        }
        if (isStrict) {
            return this._weekdaysStrictRegex;
        } else {
            return this._weekdaysRegex;
        }
    } else {
        if (!hasOwnProp(this, '_weekdaysRegex')) {
            this._weekdaysRegex = defaultWeekdaysRegex;
        }
        return this._weekdaysStrictRegex && isStrict ?
            this._weekdaysStrictRegex : this._weekdaysRegex;
    }
}

var defaultWeekdaysShortRegex = matchWord;
function weekdaysShortRegex (isStrict) {
    if (this._weekdaysParseExact) {
        if (!hasOwnProp(this, '_weekdaysRegex')) {
            computeWeekdaysParse.call(this);
        }
        if (isStrict) {
            return this._weekdaysShortStrictRegex;
        } else {
            return this._weekdaysShortRegex;
        }
    } else {
        if (!hasOwnProp(this, '_weekdaysShortRegex')) {
            this._weekdaysShortRegex = defaultWeekdaysShortRegex;
        }
        return this._weekdaysShortStrictRegex && isStrict ?
            this._weekdaysShortStrictRegex : this._weekdaysShortRegex;
    }
}

var defaultWeekdaysMinRegex = matchWord;
function weekdaysMinRegex (isStrict) {
    if (this._weekdaysParseExact) {
        if (!hasOwnProp(this, '_weekdaysRegex')) {
            computeWeekdaysParse.call(this);
        }
        if (isStrict) {
            return this._weekdaysMinStrictRegex;
        } else {
            return this._weekdaysMinRegex;
        }
    } else {
        if (!hasOwnProp(this, '_weekdaysMinRegex')) {
            this._weekdaysMinRegex = defaultWeekdaysMinRegex;
        }
        return this._weekdaysMinStrictRegex && isStrict ?
            this._weekdaysMinStrictRegex : this._weekdaysMinRegex;
    }
}


function computeWeekdaysParse () {
    function cmpLenRev(a, b) {
        return b.length - a.length;
    }

    var minPieces = [], shortPieces = [], longPieces = [], mixedPieces = [],
        i, mom, minp, shortp, longp;
    for (i = 0; i < 7; i++) {
        // make the regex if we don't have it already
        mom = createUTC([2000, 1]).day(i);
        minp = this.weekdaysMin(mom, '');
        shortp = this.weekdaysShort(mom, '');
        longp = this.weekdays(mom, '');
        minPieces.push(minp);
        shortPieces.push(shortp);
        longPieces.push(longp);
        mixedPieces.push(minp);
        mixedPieces.push(shortp);
        mixedPieces.push(longp);
    }
    // Sorting makes sure if one weekday (or abbr) is a prefix of another it
    // will match the longer piece.
    minPieces.sort(cmpLenRev);
    shortPieces.sort(cmpLenRev);
    longPieces.sort(cmpLenRev);
    mixedPieces.sort(cmpLenRev);
    for (i = 0; i < 7; i++) {
        shortPieces[i] = regexEscape(shortPieces[i]);
        longPieces[i] = regexEscape(longPieces[i]);
        mixedPieces[i] = regexEscape(mixedPieces[i]);
    }

    this._weekdaysRegex = new RegExp('^(' + mixedPieces.join('|') + ')', 'i');
    this._weekdaysShortRegex = this._weekdaysRegex;
    this._weekdaysMinRegex = this._weekdaysRegex;

    this._weekdaysStrictRegex = new RegExp('^(' + longPieces.join('|') + ')', 'i');
    this._weekdaysShortStrictRegex = new RegExp('^(' + shortPieces.join('|') + ')', 'i');
    this._weekdaysMinStrictRegex = new RegExp('^(' + minPieces.join('|') + ')', 'i');
}

// FORMATTING

function hFormat() {
    return this.hours() % 12 || 12;
}

function kFormat() {
    return this.hours() || 24;
}

addFormatToken('H', ['HH', 2], 0, 'hour');
addFormatToken('h', ['hh', 2], 0, hFormat);
addFormatToken('k', ['kk', 2], 0, kFormat);

addFormatToken('hmm', 0, 0, function () {
    return '' + hFormat.apply(this) + zeroFill(this.minutes(), 2);
});

addFormatToken('hmmss', 0, 0, function () {
    return '' + hFormat.apply(this) + zeroFill(this.minutes(), 2) +
        zeroFill(this.seconds(), 2);
});

addFormatToken('Hmm', 0, 0, function () {
    return '' + this.hours() + zeroFill(this.minutes(), 2);
});

addFormatToken('Hmmss', 0, 0, function () {
    return '' + this.hours() + zeroFill(this.minutes(), 2) +
        zeroFill(this.seconds(), 2);
});

function meridiem (token, lowercase) {
    addFormatToken(token, 0, 0, function () {
        return this.localeData().meridiem(this.hours(), this.minutes(), lowercase);
    });
}

meridiem('a', true);
meridiem('A', false);

// ALIASES

addUnitAlias('hour', 'h');

// PRIORITY
addUnitPriority('hour', 13);

// PARSING

function matchMeridiem (isStrict, locale) {
    return locale._meridiemParse;
}

addRegexToken('a',  matchMeridiem);
addRegexToken('A',  matchMeridiem);
addRegexToken('H',  match1to2);
addRegexToken('h',  match1to2);
addRegexToken('k',  match1to2);
addRegexToken('HH', match1to2, match2);
addRegexToken('hh', match1to2, match2);
addRegexToken('kk', match1to2, match2);

addRegexToken('hmm', match3to4);
addRegexToken('hmmss', match5to6);
addRegexToken('Hmm', match3to4);
addRegexToken('Hmmss', match5to6);

addParseToken(['H', 'HH'], HOUR);
addParseToken(['k', 'kk'], function (input, array, config) {
    var kInput = toInt(input);
    array[HOUR] = kInput === 24 ? 0 : kInput;
});
addParseToken(['a', 'A'], function (input, array, config) {
    config._isPm = config._locale.isPM(input);
    config._meridiem = input;
});
addParseToken(['h', 'hh'], function (input, array, config) {
    array[HOUR] = toInt(input);
    getParsingFlags(config).bigHour = true;
});
addParseToken('hmm', function (input, array, config) {
    var pos = input.length - 2;
    array[HOUR] = toInt(input.substr(0, pos));
    array[MINUTE] = toInt(input.substr(pos));
    getParsingFlags(config).bigHour = true;
});
addParseToken('hmmss', function (input, array, config) {
    var pos1 = input.length - 4;
    var pos2 = input.length - 2;
    array[HOUR] = toInt(input.substr(0, pos1));
    array[MINUTE] = toInt(input.substr(pos1, 2));
    array[SECOND] = toInt(input.substr(pos2));
    getParsingFlags(config).bigHour = true;
});
addParseToken('Hmm', function (input, array, config) {
    var pos = input.length - 2;
    array[HOUR] = toInt(input.substr(0, pos));
    array[MINUTE] = toInt(input.substr(pos));
});
addParseToken('Hmmss', function (input, array, config) {
    var pos1 = input.length - 4;
    var pos2 = input.length - 2;
    array[HOUR] = toInt(input.substr(0, pos1));
    array[MINUTE] = toInt(input.substr(pos1, 2));
    array[SECOND] = toInt(input.substr(pos2));
});

// LOCALES

function localeIsPM (input) {
    // IE8 Quirks Mode & IE7 Standards Mode do not allow accessing strings like arrays
    // Using charAt should be more compatible.
    return ((input + '').toLowerCase().charAt(0) === 'p');
}

var defaultLocaleMeridiemParse = /[ap]\.?m?\.?/i;
function localeMeridiem (hours, minutes, isLower) {
    if (hours > 11) {
        return isLower ? 'pm' : 'PM';
    } else {
        return isLower ? 'am' : 'AM';
    }
}


// MOMENTS

// Setting the hour should keep the time, because the user explicitly
// specified which hour he wants. So trying to maintain the same hour (in
// a new timezone) makes sense. Adding/subtracting hours does not follow
// this rule.
var getSetHour = makeGetSet('Hours', true);

var baseConfig = {
    calendar: defaultCalendar,
    longDateFormat: defaultLongDateFormat,
    invalidDate: defaultInvalidDate,
    ordinal: defaultOrdinal,
    dayOfMonthOrdinalParse: defaultDayOfMonthOrdinalParse,
    relativeTime: defaultRelativeTime,

    months: defaultLocaleMonths,
    monthsShort: defaultLocaleMonthsShort,

    week: defaultLocaleWeek,

    weekdays: defaultLocaleWeekdays,
    weekdaysMin: defaultLocaleWeekdaysMin,
    weekdaysShort: defaultLocaleWeekdaysShort,

    meridiemParse: defaultLocaleMeridiemParse
};

// internal storage for locale config files
var locales = {};
var localeFamilies = {};
var globalLocale;

function normalizeLocale(key) {
    return key ? key.toLowerCase().replace('_', '-') : key;
}

// pick the locale from the array
// try ['en-au', 'en-gb'] as 'en-au', 'en-gb', 'en', as in move through the list trying each
// substring from most specific to least, but move to the next array item if it's a more specific variant than the current root
function chooseLocale(names) {
    var i = 0, j, next, locale, split;

    while (i < names.length) {
        split = normalizeLocale(names[i]).split('-');
        j = split.length;
        next = normalizeLocale(names[i + 1]);
        next = next ? next.split('-') : null;
        while (j > 0) {
            locale = loadLocale(split.slice(0, j).join('-'));
            if (locale) {
                return locale;
            }
            if (next && next.length >= j && compareArrays(split, next, true) >= j - 1) {
                //the next array item is better than a shallower substring of this one
                break;
            }
            j--;
        }
        i++;
    }
    return globalLocale;
}

function loadLocale(name) {
    var oldLocale = null;
    // TODO: Find a better way to register and load all the locales in Node
    if (!locales[name] && (typeof module !== 'undefined') &&
            module && module.exports) {
        try {
            oldLocale = globalLocale._abbr;
            var aliasedRequire = require;
            aliasedRequire('./locale/' + name);
            getSetGlobalLocale(oldLocale);
        } catch (e) {}
    }
    return locales[name];
}

// This function will load locale and then set the global locale.  If
// no arguments are passed in, it will simply return the current global
// locale key.
function getSetGlobalLocale (key, values) {
    var data;
    if (key) {
        if (isUndefined(values)) {
            data = getLocale(key);
        }
        else {
            data = defineLocale(key, values);
        }

        if (data) {
            // moment.duration._locale = moment._locale = data;
            globalLocale = data;
        }
        else {
            if ((typeof console !==  'undefined') && console.warn) {
                //warn user if arguments are passed but the locale could not be set
                console.warn('Locale ' + key +  ' not found. Did you forget to load it?');
            }
        }
    }

    return globalLocale._abbr;
}

function defineLocale (name, config) {
    if (config !== null) {
        var locale, parentConfig = baseConfig;
        config.abbr = name;
        if (locales[name] != null) {
            deprecateSimple('defineLocaleOverride',
                    'use moment.updateLocale(localeName, config) to change ' +
                    'an existing locale. moment.defineLocale(localeName, ' +
                    'config) should only be used for creating a new locale ' +
                    'See http://momentjs.com/guides/#/warnings/define-locale/ for more info.');
            parentConfig = locales[name]._config;
        } else if (config.parentLocale != null) {
            if (locales[config.parentLocale] != null) {
                parentConfig = locales[config.parentLocale]._config;
            } else {
                locale = loadLocale(config.parentLocale);
                if (locale != null) {
                    parentConfig = locale._config;
                } else {
                    if (!localeFamilies[config.parentLocale]) {
                        localeFamilies[config.parentLocale] = [];
                    }
                    localeFamilies[config.parentLocale].push({
                        name: name,
                        config: config
                    });
                    return null;
                }
            }
        }
        locales[name] = new Locale(mergeConfigs(parentConfig, config));

        if (localeFamilies[name]) {
            localeFamilies[name].forEach(function (x) {
                defineLocale(x.name, x.config);
            });
        }

        // backwards compat for now: also set the locale
        // make sure we set the locale AFTER all child locales have been
        // created, so we won't end up with the child locale set.
        getSetGlobalLocale(name);


        return locales[name];
    } else {
        // useful for testing
        delete locales[name];
        return null;
    }
}

function updateLocale(name, config) {
    if (config != null) {
        var locale, tmpLocale, parentConfig = baseConfig;
        // MERGE
        tmpLocale = loadLocale(name);
        if (tmpLocale != null) {
            parentConfig = tmpLocale._config;
        }
        config = mergeConfigs(parentConfig, config);
        locale = new Locale(config);
        locale.parentLocale = locales[name];
        locales[name] = locale;

        // backwards compat for now: also set the locale
        getSetGlobalLocale(name);
    } else {
        // pass null for config to unupdate, useful for tests
        if (locales[name] != null) {
            if (locales[name].parentLocale != null) {
                locales[name] = locales[name].parentLocale;
            } else if (locales[name] != null) {
                delete locales[name];
            }
        }
    }
    return locales[name];
}

// returns locale data
function getLocale (key) {
    var locale;

    if (key && key._locale && key._locale._abbr) {
        key = key._locale._abbr;
    }

    if (!key) {
        return globalLocale;
    }

    if (!isArray(key)) {
        //short-circuit everything else
        locale = loadLocale(key);
        if (locale) {
            return locale;
        }
        key = [key];
    }

    return chooseLocale(key);
}

function listLocales() {
    return keys(locales);
}

function checkOverflow (m) {
    var overflow;
    var a = m._a;

    if (a && getParsingFlags(m).overflow === -2) {
        overflow =
            a[MONTH]       < 0 || a[MONTH]       > 11  ? MONTH :
            a[DATE]        < 1 || a[DATE]        > daysInMonth(a[YEAR], a[MONTH]) ? DATE :
            a[HOUR]        < 0 || a[HOUR]        > 24 || (a[HOUR] === 24 && (a[MINUTE] !== 0 || a[SECOND] !== 0 || a[MILLISECOND] !== 0)) ? HOUR :
            a[MINUTE]      < 0 || a[MINUTE]      > 59  ? MINUTE :
            a[SECOND]      < 0 || a[SECOND]      > 59  ? SECOND :
            a[MILLISECOND] < 0 || a[MILLISECOND] > 999 ? MILLISECOND :
            -1;

        if (getParsingFlags(m)._overflowDayOfYear && (overflow < YEAR || overflow > DATE)) {
            overflow = DATE;
        }
        if (getParsingFlags(m)._overflowWeeks && overflow === -1) {
            overflow = WEEK;
        }
        if (getParsingFlags(m)._overflowWeekday && overflow === -1) {
            overflow = WEEKDAY;
        }

        getParsingFlags(m).overflow = overflow;
    }

    return m;
}

// Pick the first defined of two or three arguments.
function defaults(a, b, c) {
    if (a != null) {
        return a;
    }
    if (b != null) {
        return b;
    }
    return c;
}

function currentDateArray(config) {
    // hooks is actually the exported moment object
    var nowValue = new Date(hooks.now());
    if (config._useUTC) {
        return [nowValue.getUTCFullYear(), nowValue.getUTCMonth(), nowValue.getUTCDate()];
    }
    return [nowValue.getFullYear(), nowValue.getMonth(), nowValue.getDate()];
}

// convert an array to a date.
// the array should mirror the parameters below
// note: all values past the year are optional and will default to the lowest possible value.
// [year, month, day , hour, minute, second, millisecond]
function configFromArray (config) {
    var i, date, input = [], currentDate, expectedWeekday, yearToUse;

    if (config._d) {
        return;
    }

    currentDate = currentDateArray(config);

    //compute day of the year from weeks and weekdays
    if (config._w && config._a[DATE] == null && config._a[MONTH] == null) {
        dayOfYearFromWeekInfo(config);
    }

    //if the day of the year is set, figure out what it is
    if (config._dayOfYear != null) {
        yearToUse = defaults(config._a[YEAR], currentDate[YEAR]);

        if (config._dayOfYear > daysInYear(yearToUse) || config._dayOfYear === 0) {
            getParsingFlags(config)._overflowDayOfYear = true;
        }

        date = createUTCDate(yearToUse, 0, config._dayOfYear);
        config._a[MONTH] = date.getUTCMonth();
        config._a[DATE] = date.getUTCDate();
    }

    // Default to current date.
    // * if no year, month, day of month are given, default to today
    // * if day of month is given, default month and year
    // * if month is given, default only year
    // * if year is given, don't default anything
    for (i = 0; i < 3 && config._a[i] == null; ++i) {
        config._a[i] = input[i] = currentDate[i];
    }

    // Zero out whatever was not defaulted, including time
    for (; i < 7; i++) {
        config._a[i] = input[i] = (config._a[i] == null) ? (i === 2 ? 1 : 0) : config._a[i];
    }

    // Check for 24:00:00.000
    if (config._a[HOUR] === 24 &&
            config._a[MINUTE] === 0 &&
            config._a[SECOND] === 0 &&
            config._a[MILLISECOND] === 0) {
        config._nextDay = true;
        config._a[HOUR] = 0;
    }

    config._d = (config._useUTC ? createUTCDate : createDate).apply(null, input);
    expectedWeekday = config._useUTC ? config._d.getUTCDay() : config._d.getDay();

    // Apply timezone offset from input. The actual utcOffset can be changed
    // with parseZone.
    if (config._tzm != null) {
        config._d.setUTCMinutes(config._d.getUTCMinutes() - config._tzm);
    }

    if (config._nextDay) {
        config._a[HOUR] = 24;
    }

    // check for mismatching day of week
    if (config._w && typeof config._w.d !== 'undefined' && config._w.d !== expectedWeekday) {
        getParsingFlags(config).weekdayMismatch = true;
    }
}

function dayOfYearFromWeekInfo(config) {
    var w, weekYear, week, weekday, dow, doy, temp, weekdayOverflow;

    w = config._w;
    if (w.GG != null || w.W != null || w.E != null) {
        dow = 1;
        doy = 4;

        // TODO: We need to take the current isoWeekYear, but that depends on
        // how we interpret now (local, utc, fixed offset). So create
        // a now version of current config (take local/utc/offset flags, and
        // create now).
        weekYear = defaults(w.GG, config._a[YEAR], weekOfYear(createLocal(), 1, 4).year);
        week = defaults(w.W, 1);
        weekday = defaults(w.E, 1);
        if (weekday < 1 || weekday > 7) {
            weekdayOverflow = true;
        }
    } else {
        dow = config._locale._week.dow;
        doy = config._locale._week.doy;

        var curWeek = weekOfYear(createLocal(), dow, doy);

        weekYear = defaults(w.gg, config._a[YEAR], curWeek.year);

        // Default to current week.
        week = defaults(w.w, curWeek.week);

        if (w.d != null) {
            // weekday -- low day numbers are considered next week
            weekday = w.d;
            if (weekday < 0 || weekday > 6) {
                weekdayOverflow = true;
            }
        } else if (w.e != null) {
            // local weekday -- counting starts from begining of week
            weekday = w.e + dow;
            if (w.e < 0 || w.e > 6) {
                weekdayOverflow = true;
            }
        } else {
            // default to begining of week
            weekday = dow;
        }
    }
    if (week < 1 || week > weeksInYear(weekYear, dow, doy)) {
        getParsingFlags(config)._overflowWeeks = true;
    } else if (weekdayOverflow != null) {
        getParsingFlags(config)._overflowWeekday = true;
    } else {
        temp = dayOfYearFromWeeks(weekYear, week, weekday, dow, doy);
        config._a[YEAR] = temp.year;
        config._dayOfYear = temp.dayOfYear;
    }
}

// iso 8601 regex
// 0000-00-00 0000-W00 or 0000-W00-0 + T + 00 or 00:00 or 00:00:00 or 00:00:00.000 + +00:00 or +0000 or +00)
var extendedIsoRegex = /^\s*((?:[+-]\d{6}|\d{4})-(?:\d\d-\d\d|W\d\d-\d|W\d\d|\d\d\d|\d\d))(?:(T| )(\d\d(?::\d\d(?::\d\d(?:[.,]\d+)?)?)?)([\+\-]\d\d(?::?\d\d)?|\s*Z)?)?$/;
var basicIsoRegex = /^\s*((?:[+-]\d{6}|\d{4})(?:\d\d\d\d|W\d\d\d|W\d\d|\d\d\d|\d\d))(?:(T| )(\d\d(?:\d\d(?:\d\d(?:[.,]\d+)?)?)?)([\+\-]\d\d(?::?\d\d)?|\s*Z)?)?$/;

var tzRegex = /Z|[+-]\d\d(?::?\d\d)?/;

var isoDates = [
    ['YYYYYY-MM-DD', /[+-]\d{6}-\d\d-\d\d/],
    ['YYYY-MM-DD', /\d{4}-\d\d-\d\d/],
    ['GGGG-[W]WW-E', /\d{4}-W\d\d-\d/],
    ['GGGG-[W]WW', /\d{4}-W\d\d/, false],
    ['YYYY-DDD', /\d{4}-\d{3}/],
    ['YYYY-MM', /\d{4}-\d\d/, false],
    ['YYYYYYMMDD', /[+-]\d{10}/],
    ['YYYYMMDD', /\d{8}/],
    // YYYYMM is NOT allowed by the standard
    ['GGGG[W]WWE', /\d{4}W\d{3}/],
    ['GGGG[W]WW', /\d{4}W\d{2}/, false],
    ['YYYYDDD', /\d{7}/]
];

// iso time formats and regexes
var isoTimes = [
    ['HH:mm:ss.SSSS', /\d\d:\d\d:\d\d\.\d+/],
    ['HH:mm:ss,SSSS', /\d\d:\d\d:\d\d,\d+/],
    ['HH:mm:ss', /\d\d:\d\d:\d\d/],
    ['HH:mm', /\d\d:\d\d/],
    ['HHmmss.SSSS', /\d\d\d\d\d\d\.\d+/],
    ['HHmmss,SSSS', /\d\d\d\d\d\d,\d+/],
    ['HHmmss', /\d\d\d\d\d\d/],
    ['HHmm', /\d\d\d\d/],
    ['HH', /\d\d/]
];

var aspNetJsonRegex = /^\/?Date\((\-?\d+)/i;

// date from iso format
function configFromISO(config) {
    var i, l,
        string = config._i,
        match = extendedIsoRegex.exec(string) || basicIsoRegex.exec(string),
        allowTime, dateFormat, timeFormat, tzFormat;

    if (match) {
        getParsingFlags(config).iso = true;

        for (i = 0, l = isoDates.length; i < l; i++) {
            if (isoDates[i][1].exec(match[1])) {
                dateFormat = isoDates[i][0];
                allowTime = isoDates[i][2] !== false;
                break;
            }
        }
        if (dateFormat == null) {
            config._isValid = false;
            return;
        }
        if (match[3]) {
            for (i = 0, l = isoTimes.length; i < l; i++) {
                if (isoTimes[i][1].exec(match[3])) {
                    // match[2] should be 'T' or space
                    timeFormat = (match[2] || ' ') + isoTimes[i][0];
                    break;
                }
            }
            if (timeFormat == null) {
                config._isValid = false;
                return;
            }
        }
        if (!allowTime && timeFormat != null) {
            config._isValid = false;
            return;
        }
        if (match[4]) {
            if (tzRegex.exec(match[4])) {
                tzFormat = 'Z';
            } else {
                config._isValid = false;
                return;
            }
        }
        config._f = dateFormat + (timeFormat || '') + (tzFormat || '');
        configFromStringAndFormat(config);
    } else {
        config._isValid = false;
    }
}

// RFC 2822 regex: For details see https://tools.ietf.org/html/rfc2822#section-3.3
var rfc2822 = /^(?:(Mon|Tue|Wed|Thu|Fri|Sat|Sun),?\s)?(\d{1,2})\s(Jan|Feb|Mar|Apr|May|Jun|Jul|Aug|Sep|Oct|Nov|Dec)\s(\d{2,4})\s(\d\d):(\d\d)(?::(\d\d))?\s(?:(UT|GMT|[ECMP][SD]T)|([Zz])|([+-]\d{4}))$/;

function extractFromRFC2822Strings(yearStr, monthStr, dayStr, hourStr, minuteStr, secondStr) {
    var result = [
        untruncateYear(yearStr),
        defaultLocaleMonthsShort.indexOf(monthStr),
        parseInt(dayStr, 10),
        parseInt(hourStr, 10),
        parseInt(minuteStr, 10)
    ];

    if (secondStr) {
        result.push(parseInt(secondStr, 10));
    }

    return result;
}

function untruncateYear(yearStr) {
    var year = parseInt(yearStr, 10);
    if (year <= 49) {
        return 2000 + year;
    } else if (year <= 999) {
        return 1900 + year;
    }
    return year;
}

function preprocessRFC2822(s) {
    // Remove comments and folding whitespace and replace multiple-spaces with a single space
    return s.replace(/\([^)]*\)|[\n\t]/g, ' ').replace(/(\s\s+)/g, ' ').trim();
}

function checkWeekday(weekdayStr, parsedInput, config) {
    if (weekdayStr) {
        // TODO: Replace the vanilla JS Date object with an indepentent day-of-week check.
        var weekdayProvided = defaultLocaleWeekdaysShort.indexOf(weekdayStr),
            weekdayActual = new Date(parsedInput[0], parsedInput[1], parsedInput[2]).getDay();
        if (weekdayProvided !== weekdayActual) {
            getParsingFlags(config).weekdayMismatch = true;
            config._isValid = false;
            return false;
        }
    }
    return true;
}

var obsOffsets = {
    UT: 0,
    GMT: 0,
    EDT: -4 * 60,
    EST: -5 * 60,
    CDT: -5 * 60,
    CST: -6 * 60,
    MDT: -6 * 60,
    MST: -7 * 60,
    PDT: -7 * 60,
    PST: -8 * 60
};

function calculateOffset(obsOffset, militaryOffset, numOffset) {
    if (obsOffset) {
        return obsOffsets[obsOffset];
    } else if (militaryOffset) {
        // the only allowed military tz is Z
        return 0;
    } else {
        var hm = parseInt(numOffset, 10);
        var m = hm % 100, h = (hm - m) / 100;
        return h * 60 + m;
    }
}

// date and time from ref 2822 format
function configFromRFC2822(config) {
    var match = rfc2822.exec(preprocessRFC2822(config._i));
    if (match) {
        var parsedArray = extractFromRFC2822Strings(match[4], match[3], match[2], match[5], match[6], match[7]);
        if (!checkWeekday(match[1], parsedArray, config)) {
            return;
        }

        config._a = parsedArray;
        config._tzm = calculateOffset(match[8], match[9], match[10]);

        config._d = createUTCDate.apply(null, config._a);
        config._d.setUTCMinutes(config._d.getUTCMinutes() - config._tzm);

        getParsingFlags(config).rfc2822 = true;
    } else {
        config._isValid = false;
    }
}

// date from iso format or fallback
function configFromString(config) {
    var matched = aspNetJsonRegex.exec(config._i);

    if (matched !== null) {
        config._d = new Date(+matched[1]);
        return;
    }

    configFromISO(config);
    if (config._isValid === false) {
        delete config._isValid;
    } else {
        return;
    }

    configFromRFC2822(config);
    if (config._isValid === false) {
        delete config._isValid;
    } else {
        return;
    }

    // Final attempt, use Input Fallback
    hooks.createFromInputFallback(config);
}

hooks.createFromInputFallback = deprecate(
    'value provided is not in a recognized RFC2822 or ISO format. moment construction falls back to js Date(), ' +
    'which is not reliable across all browsers and versions. Non RFC2822/ISO date formats are ' +
    'discouraged and will be removed in an upcoming major release. Please refer to ' +
    'http://momentjs.com/guides/#/warnings/js-date/ for more info.',
    function (config) {
        config._d = new Date(config._i + (config._useUTC ? ' UTC' : ''));
    }
);

// constant that refers to the ISO standard
hooks.ISO_8601 = function () {};

// constant that refers to the RFC 2822 form
hooks.RFC_2822 = function () {};

// date from string and format string
function configFromStringAndFormat(config) {
    // TODO: Move this to another part of the creation flow to prevent circular deps
    if (config._f === hooks.ISO_8601) {
        configFromISO(config);
        return;
    }
    if (config._f === hooks.RFC_2822) {
        configFromRFC2822(config);
        return;
    }
    config._a = [];
    getParsingFlags(config).empty = true;

    // This array is used to make a Date, either with `new Date` or `Date.UTC`
    var string = '' + config._i,
        i, parsedInput, tokens, token, skipped,
        stringLength = string.length,
        totalParsedInputLength = 0;

    tokens = expandFormat(config._f, config._locale).match(formattingTokens) || [];

    for (i = 0; i < tokens.length; i++) {
        token = tokens[i];
        parsedInput = (string.match(getParseRegexForToken(token, config)) || [])[0];
        // console.log('token', token, 'parsedInput', parsedInput,
        //         'regex', getParseRegexForToken(token, config));
        if (parsedInput) {
            skipped = string.substr(0, string.indexOf(parsedInput));
            if (skipped.length > 0) {
                getParsingFlags(config).unusedInput.push(skipped);
            }
            string = string.slice(string.indexOf(parsedInput) + parsedInput.length);
            totalParsedInputLength += parsedInput.length;
        }
        // don't parse if it's not a known token
        if (formatTokenFunctions[token]) {
            if (parsedInput) {
                getParsingFlags(config).empty = false;
            }
            else {
                getParsingFlags(config).unusedTokens.push(token);
            }
            addTimeToArrayFromToken(token, parsedInput, config);
        }
        else if (config._strict && !parsedInput) {
            getParsingFlags(config).unusedTokens.push(token);
        }
    }

    // add remaining unparsed input length to the string
    getParsingFlags(config).charsLeftOver = stringLength - totalParsedInputLength;
    if (string.length > 0) {
        getParsingFlags(config).unusedInput.push(string);
    }

    // clear _12h flag if hour is <= 12
    if (config._a[HOUR] <= 12 &&
        getParsingFlags(config).bigHour === true &&
        config._a[HOUR] > 0) {
        getParsingFlags(config).bigHour = undefined;
    }

    getParsingFlags(config).parsedDateParts = config._a.slice(0);
    getParsingFlags(config).meridiem = config._meridiem;
    // handle meridiem
    config._a[HOUR] = meridiemFixWrap(config._locale, config._a[HOUR], config._meridiem);

    configFromArray(config);
    checkOverflow(config);
}


function meridiemFixWrap (locale, hour, meridiem) {
    var isPm;

    if (meridiem == null) {
        // nothing to do
        return hour;
    }
    if (locale.meridiemHour != null) {
        return locale.meridiemHour(hour, meridiem);
    } else if (locale.isPM != null) {
        // Fallback
        isPm = locale.isPM(meridiem);
        if (isPm && hour < 12) {
            hour += 12;
        }
        if (!isPm && hour === 12) {
            hour = 0;
        }
        return hour;
    } else {
        // this is not supposed to happen
        return hour;
    }
}

// date from string and array of format strings
function configFromStringAndArray(config) {
    var tempConfig,
        bestMoment,

        scoreToBeat,
        i,
        currentScore;

    if (config._f.length === 0) {
        getParsingFlags(config).invalidFormat = true;
        config._d = new Date(NaN);
        return;
    }

    for (i = 0; i < config._f.length; i++) {
        currentScore = 0;
        tempConfig = copyConfig({}, config);
        if (config._useUTC != null) {
            tempConfig._useUTC = config._useUTC;
        }
        tempConfig._f = config._f[i];
        configFromStringAndFormat(tempConfig);

        if (!isValid(tempConfig)) {
            continue;
        }

        // if there is any input that was not parsed add a penalty for that format
        currentScore += getParsingFlags(tempConfig).charsLeftOver;

        //or tokens
        currentScore += getParsingFlags(tempConfig).unusedTokens.length * 10;

        getParsingFlags(tempConfig).score = currentScore;

        if (scoreToBeat == null || currentScore < scoreToBeat) {
            scoreToBeat = currentScore;
            bestMoment = tempConfig;
        }
    }

    extend(config, bestMoment || tempConfig);
}

function configFromObject(config) {
    if (config._d) {
        return;
    }

    var i = normalizeObjectUnits(config._i);
    config._a = map([i.year, i.month, i.day || i.date, i.hour, i.minute, i.second, i.millisecond], function (obj) {
        return obj && parseInt(obj, 10);
    });

    configFromArray(config);
}

function createFromConfig (config) {
    var res = new Moment(checkOverflow(prepareConfig(config)));
    if (res._nextDay) {
        // Adding is smart enough around DST
        res.add(1, 'd');
        res._nextDay = undefined;
    }

    return res;
}

function prepareConfig (config) {
    var input = config._i,
        format = config._f;

    config._locale = config._locale || getLocale(config._l);

    if (input === null || (format === undefined && input === '')) {
        return createInvalid({nullInput: true});
    }

    if (typeof input === 'string') {
        config._i = input = config._locale.preparse(input);
    }

    if (isMoment(input)) {
        return new Moment(checkOverflow(input));
    } else if (isDate(input)) {
        config._d = input;
    } else if (isArray(format)) {
        configFromStringAndArray(config);
    } else if (format) {
        configFromStringAndFormat(config);
    }  else {
        configFromInput(config);
    }

    if (!isValid(config)) {
        config._d = null;
    }

    return config;
}

function configFromInput(config) {
    var input = config._i;
    if (isUndefined(input)) {
        config._d = new Date(hooks.now());
    } else if (isDate(input)) {
        config._d = new Date(input.valueOf());
    } else if (typeof input === 'string') {
        configFromString(config);
    } else if (isArray(input)) {
        config._a = map(input.slice(0), function (obj) {
            return parseInt(obj, 10);
        });
        configFromArray(config);
    } else if (isObject(input)) {
        configFromObject(config);
    } else if (isNumber(input)) {
        // from milliseconds
        config._d = new Date(input);
    } else {
        hooks.createFromInputFallback(config);
    }
}

function createLocalOrUTC (input, format, locale, strict, isUTC) {
    var c = {};

    if (locale === true || locale === false) {
        strict = locale;
        locale = undefined;
    }

    if ((isObject(input) && isObjectEmpty(input)) ||
            (isArray(input) && input.length === 0)) {
        input = undefined;
    }
    // object construction must be done this way.
    // https://github.com/moment/moment/issues/1423
    c._isAMomentObject = true;
    c._useUTC = c._isUTC = isUTC;
    c._l = locale;
    c._i = input;
    c._f = format;
    c._strict = strict;

    return createFromConfig(c);
}

function createLocal (input, format, locale, strict) {
    return createLocalOrUTC(input, format, locale, strict, false);
}

var prototypeMin = deprecate(
    'moment().min is deprecated, use moment.max instead. http://momentjs.com/guides/#/warnings/min-max/',
    function () {
        var other = createLocal.apply(null, arguments);
        if (this.isValid() && other.isValid()) {
            return other < this ? this : other;
        } else {
            return createInvalid();
        }
    }
);

var prototypeMax = deprecate(
    'moment().max is deprecated, use moment.min instead. http://momentjs.com/guides/#/warnings/min-max/',
    function () {
        var other = createLocal.apply(null, arguments);
        if (this.isValid() && other.isValid()) {
            return other > this ? this : other;
        } else {
            return createInvalid();
        }
    }
);

// Pick a moment m from moments so that m[fn](other) is true for all
// other. This relies on the function fn to be transitive.
//
// moments should either be an array of moment objects or an array, whose
// first element is an array of moment objects.
function pickBy(fn, moments) {
    var res, i;
    if (moments.length === 1 && isArray(moments[0])) {
        moments = moments[0];
    }
    if (!moments.length) {
        return createLocal();
    }
    res = moments[0];
    for (i = 1; i < moments.length; ++i) {
        if (!moments[i].isValid() || moments[i][fn](res)) {
            res = moments[i];
        }
    }
    return res;
}

// TODO: Use [].sort instead?
function min () {
    var args = [].slice.call(arguments, 0);

    return pickBy('isBefore', args);
}

function max () {
    var args = [].slice.call(arguments, 0);

    return pickBy('isAfter', args);
}

var now = function () {
    return Date.now ? Date.now() : +(new Date());
};

var ordering = ['year', 'quarter', 'month', 'week', 'day', 'hour', 'minute', 'second', 'millisecond'];

function isDurationValid(m) {
    for (var key in m) {
        if (!(indexOf.call(ordering, key) !== -1 && (m[key] == null || !isNaN(m[key])))) {
            return false;
        }
    }

    var unitHasDecimal = false;
    for (var i = 0; i < ordering.length; ++i) {
        if (m[ordering[i]]) {
            if (unitHasDecimal) {
                return false; // only allow non-integers for smallest unit
            }
            if (parseFloat(m[ordering[i]]) !== toInt(m[ordering[i]])) {
                unitHasDecimal = true;
            }
        }
    }

    return true;
}

function isValid$1() {
    return this._isValid;
}

function createInvalid$1() {
    return createDuration(NaN);
}

function Duration (duration) {
    var normalizedInput = normalizeObjectUnits(duration),
        years = normalizedInput.year || 0,
        quarters = normalizedInput.quarter || 0,
        months = normalizedInput.month || 0,
        weeks = normalizedInput.week || 0,
        days = normalizedInput.day || 0,
        hours = normalizedInput.hour || 0,
        minutes = normalizedInput.minute || 0,
        seconds = normalizedInput.second || 0,
        milliseconds = normalizedInput.millisecond || 0;

    this._isValid = isDurationValid(normalizedInput);

    // representation for dateAddRemove
    this._milliseconds = +milliseconds +
        seconds * 1e3 + // 1000
        minutes * 6e4 + // 1000 * 60
        hours * 1000 * 60 * 60; //using 1000 * 60 * 60 instead of 36e5 to avoid floating point rounding errors https://github.com/moment/moment/issues/2978
    // Because of dateAddRemove treats 24 hours as different from a
    // day when working around DST, we need to store them separately
    this._days = +days +
        weeks * 7;
    // It is impossible to translate months into days without knowing
    // which months you are are talking about, so we have to store
    // it separately.
    this._months = +months +
        quarters * 3 +
        years * 12;

    this._data = {};

    this._locale = getLocale();

    this._bubble();
}

function isDuration (obj) {
    return obj instanceof Duration;
}

function absRound (number) {
    if (number < 0) {
        return Math.round(-1 * number) * -1;
    } else {
        return Math.round(number);
    }
}

// FORMATTING

function offset (token, separator) {
    addFormatToken(token, 0, 0, function () {
        var offset = this.utcOffset();
        var sign = '+';
        if (offset < 0) {
            offset = -offset;
            sign = '-';
        }
        return sign + zeroFill(~~(offset / 60), 2) + separator + zeroFill(~~(offset) % 60, 2);
    });
}

offset('Z', ':');
offset('ZZ', '');

// PARSING

addRegexToken('Z',  matchShortOffset);
addRegexToken('ZZ', matchShortOffset);
addParseToken(['Z', 'ZZ'], function (input, array, config) {
    config._useUTC = true;
    config._tzm = offsetFromString(matchShortOffset, input);
});

// HELPERS

// timezone chunker
// '+10:00' > ['10',  '00']
// '-1530'  > ['-15', '30']
var chunkOffset = /([\+\-]|\d\d)/gi;

function offsetFromString(matcher, string) {
    var matches = (string || '').match(matcher);

    if (matches === null) {
        return null;
    }

    var chunk   = matches[matches.length - 1] || [];
    var parts   = (chunk + '').match(chunkOffset) || ['-', 0, 0];
    var minutes = +(parts[1] * 60) + toInt(parts[2]);

    return minutes === 0 ?
      0 :
      parts[0] === '+' ? minutes : -minutes;
}

// Return a moment from input, that is local/utc/zone equivalent to model.
function cloneWithOffset(input, model) {
    var res, diff;
    if (model._isUTC) {
        res = model.clone();
        diff = (isMoment(input) || isDate(input) ? input.valueOf() : createLocal(input).valueOf()) - res.valueOf();
        // Use low-level api, because this fn is low-level api.
        res._d.setTime(res._d.valueOf() + diff);
        hooks.updateOffset(res, false);
        return res;
    } else {
        return createLocal(input).local();
    }
}

function getDateOffset (m) {
    // On Firefox.24 Date#getTimezoneOffset returns a floating point.
    // https://github.com/moment/moment/pull/1871
    return -Math.round(m._d.getTimezoneOffset() / 15) * 15;
}

// HOOKS

// This function will be called whenever a moment is mutated.
// It is intended to keep the offset in sync with the timezone.
hooks.updateOffset = function () {};

// MOMENTS

// keepLocalTime = true means only change the timezone, without
// affecting the local hour. So 5:31:26 +0300 --[utcOffset(2, true)]-->
// 5:31:26 +0200 It is possible that 5:31:26 doesn't exist with offset
// +0200, so we adjust the time as needed, to be valid.
//
// Keeping the time actually adds/subtracts (one hour)
// from the actual represented time. That is why we call updateOffset
// a second time. In case it wants us to change the offset again
// _changeInProgress == true case, then we have to adjust, because
// there is no such time in the given timezone.
function getSetOffset (input, keepLocalTime, keepMinutes) {
    var offset = this._offset || 0,
        localAdjust;
    if (!this.isValid()) {
        return input != null ? this : NaN;
    }
    if (input != null) {
        if (typeof input === 'string') {
            input = offsetFromString(matchShortOffset, input);
            if (input === null) {
                return this;
            }
        } else if (Math.abs(input) < 16 && !keepMinutes) {
            input = input * 60;
        }
        if (!this._isUTC && keepLocalTime) {
            localAdjust = getDateOffset(this);
        }
        this._offset = input;
        this._isUTC = true;
        if (localAdjust != null) {
            this.add(localAdjust, 'm');
        }
        if (offset !== input) {
            if (!keepLocalTime || this._changeInProgress) {
                addSubtract(this, createDuration(input - offset, 'm'), 1, false);
            } else if (!this._changeInProgress) {
                this._changeInProgress = true;
                hooks.updateOffset(this, true);
                this._changeInProgress = null;
            }
        }
        return this;
    } else {
        return this._isUTC ? offset : getDateOffset(this);
    }
}

function getSetZone (input, keepLocalTime) {
    if (input != null) {
        if (typeof input !== 'string') {
            input = -input;
        }

        this.utcOffset(input, keepLocalTime);

        return this;
    } else {
        return -this.utcOffset();
    }
}

function setOffsetToUTC (keepLocalTime) {
    return this.utcOffset(0, keepLocalTime);
}

function setOffsetToLocal (keepLocalTime) {
    if (this._isUTC) {
        this.utcOffset(0, keepLocalTime);
        this._isUTC = false;

        if (keepLocalTime) {
            this.subtract(getDateOffset(this), 'm');
        }
    }
    return this;
}

function setOffsetToParsedOffset () {
    if (this._tzm != null) {
        this.utcOffset(this._tzm, false, true);
    } else if (typeof this._i === 'string') {
        var tZone = offsetFromString(matchOffset, this._i);
        if (tZone != null) {
            this.utcOffset(tZone);
        }
        else {
            this.utcOffset(0, true);
        }
    }
    return this;
}

function hasAlignedHourOffset (input) {
    if (!this.isValid()) {
        return false;
    }
    input = input ? createLocal(input).utcOffset() : 0;

    return (this.utcOffset() - input) % 60 === 0;
}

function isDaylightSavingTime () {
    return (
        this.utcOffset() > this.clone().month(0).utcOffset() ||
        this.utcOffset() > this.clone().month(5).utcOffset()
    );
}

function isDaylightSavingTimeShifted () {
    if (!isUndefined(this._isDSTShifted)) {
        return this._isDSTShifted;
    }

    var c = {};

    copyConfig(c, this);
    c = prepareConfig(c);

    if (c._a) {
        var other = c._isUTC ? createUTC(c._a) : createLocal(c._a);
        this._isDSTShifted = this.isValid() &&
            compareArrays(c._a, other.toArray()) > 0;
    } else {
        this._isDSTShifted = false;
    }

    return this._isDSTShifted;
}

function isLocal () {
    return this.isValid() ? !this._isUTC : false;
}

function isUtcOffset () {
    return this.isValid() ? this._isUTC : false;
}

function isUtc () {
    return this.isValid() ? this._isUTC && this._offset === 0 : false;
}

// ASP.NET json date format regex
var aspNetRegex = /^(\-|\+)?(?:(\d*)[. ])?(\d+)\:(\d+)(?:\:(\d+)(\.\d*)?)?$/;

// from http://docs.closure-library.googlecode.com/git/closure_goog_date_date.js.source.html
// somewhat more in line with 4.4.3.2 2004 spec, but allows decimal anywhere
// and further modified to allow for strings containing both week and day
var isoRegex = /^(-|\+)?P(?:([-+]?[0-9,.]*)Y)?(?:([-+]?[0-9,.]*)M)?(?:([-+]?[0-9,.]*)W)?(?:([-+]?[0-9,.]*)D)?(?:T(?:([-+]?[0-9,.]*)H)?(?:([-+]?[0-9,.]*)M)?(?:([-+]?[0-9,.]*)S)?)?$/;

function createDuration (input, key) {
    var duration = input,
        // matching against regexp is expensive, do it on demand
        match = null,
        sign,
        ret,
        diffRes;

    if (isDuration(input)) {
        duration = {
            ms : input._milliseconds,
            d  : input._days,
            M  : input._months
        };
    } else if (isNumber(input)) {
        duration = {};
        if (key) {
            duration[key] = input;
        } else {
            duration.milliseconds = input;
        }
    } else if (!!(match = aspNetRegex.exec(input))) {
        sign = (match[1] === '-') ? -1 : 1;
        duration = {
            y  : 0,
            d  : toInt(match[DATE])                         * sign,
            h  : toInt(match[HOUR])                         * sign,
            m  : toInt(match[MINUTE])                       * sign,
            s  : toInt(match[SECOND])                       * sign,
            ms : toInt(absRound(match[MILLISECOND] * 1000)) * sign // the millisecond decimal point is included in the match
        };
    } else if (!!(match = isoRegex.exec(input))) {
        sign = (match[1] === '-') ? -1 : (match[1] === '+') ? 1 : 1;
        duration = {
            y : parseIso(match[2], sign),
            M : parseIso(match[3], sign),
            w : parseIso(match[4], sign),
            d : parseIso(match[5], sign),
            h : parseIso(match[6], sign),
            m : parseIso(match[7], sign),
            s : parseIso(match[8], sign)
        };
    } else if (duration == null) {// checks for null or undefined
        duration = {};
    } else if (typeof duration === 'object' && ('from' in duration || 'to' in duration)) {
        diffRes = momentsDifference(createLocal(duration.from), createLocal(duration.to));

        duration = {};
        duration.ms = diffRes.milliseconds;
        duration.M = diffRes.months;
    }

    ret = new Duration(duration);

    if (isDuration(input) && hasOwnProp(input, '_locale')) {
        ret._locale = input._locale;
    }

    return ret;
}

createDuration.fn = Duration.prototype;
createDuration.invalid = createInvalid$1;

function parseIso (inp, sign) {
    // We'd normally use ~~inp for this, but unfortunately it also
    // converts floats to ints.
    // inp may be undefined, so careful calling replace on it.
    var res = inp && parseFloat(inp.replace(',', '.'));
    // apply sign while we're at it
    return (isNaN(res) ? 0 : res) * sign;
}

function positiveMomentsDifference(base, other) {
    var res = {milliseconds: 0, months: 0};

    res.months = other.month() - base.month() +
        (other.year() - base.year()) * 12;
    if (base.clone().add(res.months, 'M').isAfter(other)) {
        --res.months;
    }

    res.milliseconds = +other - +(base.clone().add(res.months, 'M'));

    return res;
}

function momentsDifference(base, other) {
    var res;
    if (!(base.isValid() && other.isValid())) {
        return {milliseconds: 0, months: 0};
    }

    other = cloneWithOffset(other, base);
    if (base.isBefore(other)) {
        res = positiveMomentsDifference(base, other);
    } else {
        res = positiveMomentsDifference(other, base);
        res.milliseconds = -res.milliseconds;
        res.months = -res.months;
    }

    return res;
}

// TODO: remove 'name' arg after deprecation is removed
function createAdder(direction, name) {
    return function (val, period) {
        var dur, tmp;
        //invert the arguments, but complain about it
        if (period !== null && !isNaN(+period)) {
            deprecateSimple(name, 'moment().' + name  + '(period, number) is deprecated. Please use moment().' + name + '(number, period). ' +
            'See http://momentjs.com/guides/#/warnings/add-inverted-param/ for more info.');
            tmp = val; val = period; period = tmp;
        }

        val = typeof val === 'string' ? +val : val;
        dur = createDuration(val, period);
        addSubtract(this, dur, direction);
        return this;
    };
}

function addSubtract (mom, duration, isAdding, updateOffset) {
    var milliseconds = duration._milliseconds,
        days = absRound(duration._days),
        months = absRound(duration._months);

    if (!mom.isValid()) {
        // No op
        return;
    }

    updateOffset = updateOffset == null ? true : updateOffset;

    if (months) {
        setMonth(mom, get(mom, 'Month') + months * isAdding);
    }
    if (days) {
        set$1(mom, 'Date', get(mom, 'Date') + days * isAdding);
    }
    if (milliseconds) {
        mom._d.setTime(mom._d.valueOf() + milliseconds * isAdding);
    }
    if (updateOffset) {
        hooks.updateOffset(mom, days || months);
    }
}

var add      = createAdder(1, 'add');
var subtract = createAdder(-1, 'subtract');

function getCalendarFormat(myMoment, now) {
    var diff = myMoment.diff(now, 'days', true);
    return diff < -6 ? 'sameElse' :
            diff < -1 ? 'lastWeek' :
            diff < 0 ? 'lastDay' :
            diff < 1 ? 'sameDay' :
            diff < 2 ? 'nextDay' :
            diff < 7 ? 'nextWeek' : 'sameElse';
}

function calendar$1 (time, formats) {
    // We want to compare the start of today, vs this.
    // Getting start-of-today depends on whether we're local/utc/offset or not.
    var now = time || createLocal(),
        sod = cloneWithOffset(now, this).startOf('day'),
        format = hooks.calendarFormat(this, sod) || 'sameElse';

    var output = formats && (isFunction(formats[format]) ? formats[format].call(this, now) : formats[format]);

    return this.format(output || this.localeData().calendar(format, this, createLocal(now)));
}

function clone () {
    return new Moment(this);
}

function isAfter (input, units) {
    var localInput = isMoment(input) ? input : createLocal(input);
    if (!(this.isValid() && localInput.isValid())) {
        return false;
    }
    units = normalizeUnits(!isUndefined(units) ? units : 'millisecond');
    if (units === 'millisecond') {
        return this.valueOf() > localInput.valueOf();
    } else {
        return localInput.valueOf() < this.clone().startOf(units).valueOf();
    }
}

function isBefore (input, units) {
    var localInput = isMoment(input) ? input : createLocal(input);
    if (!(this.isValid() && localInput.isValid())) {
        return false;
    }
    units = normalizeUnits(!isUndefined(units) ? units : 'millisecond');
    if (units === 'millisecond') {
        return this.valueOf() < localInput.valueOf();
    } else {
        return this.clone().endOf(units).valueOf() < localInput.valueOf();
    }
}

function isBetween (from, to, units, inclusivity) {
    inclusivity = inclusivity || '()';
    return (inclusivity[0] === '(' ? this.isAfter(from, units) : !this.isBefore(from, units)) &&
        (inclusivity[1] === ')' ? this.isBefore(to, units) : !this.isAfter(to, units));
}

function isSame (input, units) {
    var localInput = isMoment(input) ? input : createLocal(input),
        inputMs;
    if (!(this.isValid() && localInput.isValid())) {
        return false;
    }
    units = normalizeUnits(units || 'millisecond');
    if (units === 'millisecond') {
        return this.valueOf() === localInput.valueOf();
    } else {
        inputMs = localInput.valueOf();
        return this.clone().startOf(units).valueOf() <= inputMs && inputMs <= this.clone().endOf(units).valueOf();
    }
}

function isSameOrAfter (input, units) {
    return this.isSame(input, units) || this.isAfter(input,units);
}

function isSameOrBefore (input, units) {
    return this.isSame(input, units) || this.isBefore(input,units);
}

function diff (input, units, asFloat) {
    var that,
        zoneDelta,
        output;

    if (!this.isValid()) {
        return NaN;
    }

    that = cloneWithOffset(input, this);

    if (!that.isValid()) {
        return NaN;
    }

    zoneDelta = (that.utcOffset() - this.utcOffset()) * 6e4;

    units = normalizeUnits(units);

    switch (units) {
        case 'year': output = monthDiff(this, that) / 12; break;
        case 'month': output = monthDiff(this, that); break;
        case 'quarter': output = monthDiff(this, that) / 3; break;
        case 'second': output = (this - that) / 1e3; break; // 1000
        case 'minute': output = (this - that) / 6e4; break; // 1000 * 60
        case 'hour': output = (this - that) / 36e5; break; // 1000 * 60 * 60
        case 'day': output = (this - that - zoneDelta) / 864e5; break; // 1000 * 60 * 60 * 24, negate dst
        case 'week': output = (this - that - zoneDelta) / 6048e5; break; // 1000 * 60 * 60 * 24 * 7, negate dst
        default: output = this - that;
    }

    return asFloat ? output : absFloor(output);
}

function monthDiff (a, b) {
    // difference in months
    var wholeMonthDiff = ((b.year() - a.year()) * 12) + (b.month() - a.month()),
        // b is in (anchor - 1 month, anchor + 1 month)
        anchor = a.clone().add(wholeMonthDiff, 'months'),
        anchor2, adjust;

    if (b - anchor < 0) {
        anchor2 = a.clone().add(wholeMonthDiff - 1, 'months');
        // linear across the month
        adjust = (b - anchor) / (anchor - anchor2);
    } else {
        anchor2 = a.clone().add(wholeMonthDiff + 1, 'months');
        // linear across the month
        adjust = (b - anchor) / (anchor2 - anchor);
    }

    //check for negative zero, return zero if negative zero
    return -(wholeMonthDiff + adjust) || 0;
}

hooks.defaultFormat = 'YYYY-MM-DDTHH:mm:ssZ';
hooks.defaultFormatUtc = 'YYYY-MM-DDTHH:mm:ss[Z]';

function toString () {
    return this.clone().locale('en').format('ddd MMM DD YYYY HH:mm:ss [GMT]ZZ');
}

function toISOString(keepOffset) {
    if (!this.isValid()) {
        return null;
    }
    var utc = keepOffset !== true;
    var m = utc ? this.clone().utc() : this;
    if (m.year() < 0 || m.year() > 9999) {
        return formatMoment(m, utc ? 'YYYYYY-MM-DD[T]HH:mm:ss.SSS[Z]' : 'YYYYYY-MM-DD[T]HH:mm:ss.SSSZ');
    }
    if (isFunction(Date.prototype.toISOString)) {
        // native implementation is ~50x faster, use it when we can
        if (utc) {
            return this.toDate().toISOString();
        } else {
            return new Date(this.valueOf() + this.utcOffset() * 60 * 1000).toISOString().replace('Z', formatMoment(m, 'Z'));
        }
    }
    return formatMoment(m, utc ? 'YYYY-MM-DD[T]HH:mm:ss.SSS[Z]' : 'YYYY-MM-DD[T]HH:mm:ss.SSSZ');
}

/**
 * Return a human readable representation of a moment that can
 * also be evaluated to get a new moment which is the same
 *
 * @link https://nodejs.org/dist/latest/docs/api/util.html#util_custom_inspect_function_on_objects
 */
function inspect () {
    if (!this.isValid()) {
        return 'moment.invalid(/* ' + this._i + ' */)';
    }
    var func = 'moment';
    var zone = '';
    if (!this.isLocal()) {
        func = this.utcOffset() === 0 ? 'moment.utc' : 'moment.parseZone';
        zone = 'Z';
    }
    var prefix = '[' + func + '("]';
    var year = (0 <= this.year() && this.year() <= 9999) ? 'YYYY' : 'YYYYYY';
    var datetime = '-MM-DD[T]HH:mm:ss.SSS';
    var suffix = zone + '[")]';

    return this.format(prefix + year + datetime + suffix);
}

function format (inputString) {
    if (!inputString) {
        inputString = this.isUtc() ? hooks.defaultFormatUtc : hooks.defaultFormat;
    }
    var output = formatMoment(this, inputString);
    return this.localeData().postformat(output);
}

function from (time, withoutSuffix) {
    if (this.isValid() &&
            ((isMoment(time) && time.isValid()) ||
             createLocal(time).isValid())) {
        return createDuration({to: this, from: time}).locale(this.locale()).humanize(!withoutSuffix);
    } else {
        return this.localeData().invalidDate();
    }
}

function fromNow (withoutSuffix) {
    return this.from(createLocal(), withoutSuffix);
}

function to (time, withoutSuffix) {
    if (this.isValid() &&
            ((isMoment(time) && time.isValid()) ||
             createLocal(time).isValid())) {
        return createDuration({from: this, to: time}).locale(this.locale()).humanize(!withoutSuffix);
    } else {
        return this.localeData().invalidDate();
    }
}

function toNow (withoutSuffix) {
    return this.to(createLocal(), withoutSuffix);
}

// If passed a locale key, it will set the locale for this
// instance.  Otherwise, it will return the locale configuration
// variables for this instance.
function locale (key) {
    var newLocaleData;

    if (key === undefined) {
        return this._locale._abbr;
    } else {
        newLocaleData = getLocale(key);
        if (newLocaleData != null) {
            this._locale = newLocaleData;
        }
        return this;
    }
}

var lang = deprecate(
    'moment().lang() is deprecated. Instead, use moment().localeData() to get the language configuration. Use moment().locale() to change languages.',
    function (key) {
        if (key === undefined) {
            return this.localeData();
        } else {
            return this.locale(key);
        }
    }
);

function localeData () {
    return this._locale;
}

function startOf (units) {
    units = normalizeUnits(units);
    // the following switch intentionally omits break keywords
    // to utilize falling through the cases.
    switch (units) {
        case 'year':
            this.month(0);
            /* falls through */
        case 'quarter':
        case 'month':
            this.date(1);
            /* falls through */
        case 'week':
        case 'isoWeek':
        case 'day':
        case 'date':
            this.hours(0);
            /* falls through */
        case 'hour':
            this.minutes(0);
            /* falls through */
        case 'minute':
            this.seconds(0);
            /* falls through */
        case 'second':
            this.milliseconds(0);
    }

    // weeks are a special case
    if (units === 'week') {
        this.weekday(0);
    }
    if (units === 'isoWeek') {
        this.isoWeekday(1);
    }

    // quarters are also special
    if (units === 'quarter') {
        this.month(Math.floor(this.month() / 3) * 3);
    }

    return this;
}

function endOf (units) {
    units = normalizeUnits(units);
    if (units === undefined || units === 'millisecond') {
        return this;
    }

    // 'date' is an alias for 'day', so it should be considered as such.
    if (units === 'date') {
        units = 'day';
    }

    return this.startOf(units).add(1, (units === 'isoWeek' ? 'week' : units)).subtract(1, 'ms');
}

function valueOf () {
    return this._d.valueOf() - ((this._offset || 0) * 60000);
}

function unix () {
    return Math.floor(this.valueOf() / 1000);
}

function toDate () {
    return new Date(this.valueOf());
}

function toArray () {
    var m = this;
    return [m.year(), m.month(), m.date(), m.hour(), m.minute(), m.second(), m.millisecond()];
}

function toObject () {
    var m = this;
    return {
        years: m.year(),
        months: m.month(),
        date: m.date(),
        hours: m.hours(),
        minutes: m.minutes(),
        seconds: m.seconds(),
        milliseconds: m.milliseconds()
    };
}

function toJSON () {
    // new Date(NaN).toJSON() === null
    return this.isValid() ? this.toISOString() : null;
}

function isValid$2 () {
    return isValid(this);
}

function parsingFlags () {
    return extend({}, getParsingFlags(this));
}

function invalidAt () {
    return getParsingFlags(this).overflow;
}

function creationData() {
    return {
        input: this._i,
        format: this._f,
        locale: this._locale,
        isUTC: this._isUTC,
        strict: this._strict
    };
}

// FORMATTING

addFormatToken(0, ['gg', 2], 0, function () {
    return this.weekYear() % 100;
});

addFormatToken(0, ['GG', 2], 0, function () {
    return this.isoWeekYear() % 100;
});

function addWeekYearFormatToken (token, getter) {
    addFormatToken(0, [token, token.length], 0, getter);
}

addWeekYearFormatToken('gggg',     'weekYear');
addWeekYearFormatToken('ggggg',    'weekYear');
addWeekYearFormatToken('GGGG',  'isoWeekYear');
addWeekYearFormatToken('GGGGG', 'isoWeekYear');

// ALIASES

addUnitAlias('weekYear', 'gg');
addUnitAlias('isoWeekYear', 'GG');

// PRIORITY

addUnitPriority('weekYear', 1);
addUnitPriority('isoWeekYear', 1);


// PARSING

addRegexToken('G',      matchSigned);
addRegexToken('g',      matchSigned);
addRegexToken('GG',     match1to2, match2);
addRegexToken('gg',     match1to2, match2);
addRegexToken('GGGG',   match1to4, match4);
addRegexToken('gggg',   match1to4, match4);
addRegexToken('GGGGG',  match1to6, match6);
addRegexToken('ggggg',  match1to6, match6);

addWeekParseToken(['gggg', 'ggggg', 'GGGG', 'GGGGG'], function (input, week, config, token) {
    week[token.substr(0, 2)] = toInt(input);
});

addWeekParseToken(['gg', 'GG'], function (input, week, config, token) {
    week[token] = hooks.parseTwoDigitYear(input);
});

// MOMENTS

function getSetWeekYear (input) {
    return getSetWeekYearHelper.call(this,
            input,
            this.week(),
            this.weekday(),
            this.localeData()._week.dow,
            this.localeData()._week.doy);
}

function getSetISOWeekYear (input) {
    return getSetWeekYearHelper.call(this,
            input, this.isoWeek(), this.isoWeekday(), 1, 4);
}

function getISOWeeksInYear () {
    return weeksInYear(this.year(), 1, 4);
}

function getWeeksInYear () {
    var weekInfo = this.localeData()._week;
    return weeksInYear(this.year(), weekInfo.dow, weekInfo.doy);
}

function getSetWeekYearHelper(input, week, weekday, dow, doy) {
    var weeksTarget;
    if (input == null) {
        return weekOfYear(this, dow, doy).year;
    } else {
        weeksTarget = weeksInYear(input, dow, doy);
        if (week > weeksTarget) {
            week = weeksTarget;
        }
        return setWeekAll.call(this, input, week, weekday, dow, doy);
    }
}

function setWeekAll(weekYear, week, weekday, dow, doy) {
    var dayOfYearData = dayOfYearFromWeeks(weekYear, week, weekday, dow, doy),
        date = createUTCDate(dayOfYearData.year, 0, dayOfYearData.dayOfYear);

    this.year(date.getUTCFullYear());
    this.month(date.getUTCMonth());
    this.date(date.getUTCDate());
    return this;
}

// FORMATTING

addFormatToken('Q', 0, 'Qo', 'quarter');

// ALIASES

addUnitAlias('quarter', 'Q');

// PRIORITY

addUnitPriority('quarter', 7);

// PARSING

addRegexToken('Q', match1);
addParseToken('Q', function (input, array) {
    array[MONTH] = (toInt(input) - 1) * 3;
});

// MOMENTS

function getSetQuarter (input) {
    return input == null ? Math.ceil((this.month() + 1) / 3) : this.month((input - 1) * 3 + this.month() % 3);
}

// FORMATTING

addFormatToken('D', ['DD', 2], 'Do', 'date');

// ALIASES

addUnitAlias('date', 'D');

// PRIOROITY
addUnitPriority('date', 9);

// PARSING

addRegexToken('D',  match1to2);
addRegexToken('DD', match1to2, match2);
addRegexToken('Do', function (isStrict, locale) {
    // TODO: Remove "ordinalParse" fallback in next major release.
    return isStrict ?
      (locale._dayOfMonthOrdinalParse || locale._ordinalParse) :
      locale._dayOfMonthOrdinalParseLenient;
});

addParseToken(['D', 'DD'], DATE);
addParseToken('Do', function (input, array) {
    array[DATE] = toInt(input.match(match1to2)[0]);
});

// MOMENTS

var getSetDayOfMonth = makeGetSet('Date', true);

// FORMATTING

addFormatToken('DDD', ['DDDD', 3], 'DDDo', 'dayOfYear');

// ALIASES

addUnitAlias('dayOfYear', 'DDD');

// PRIORITY
addUnitPriority('dayOfYear', 4);

// PARSING

addRegexToken('DDD',  match1to3);
addRegexToken('DDDD', match3);
addParseToken(['DDD', 'DDDD'], function (input, array, config) {
    config._dayOfYear = toInt(input);
});

// HELPERS

// MOMENTS

function getSetDayOfYear (input) {
    var dayOfYear = Math.round((this.clone().startOf('day') - this.clone().startOf('year')) / 864e5) + 1;
    return input == null ? dayOfYear : this.add((input - dayOfYear), 'd');
}

// FORMATTING

addFormatToken('m', ['mm', 2], 0, 'minute');

// ALIASES

addUnitAlias('minute', 'm');

// PRIORITY

addUnitPriority('minute', 14);

// PARSING

addRegexToken('m',  match1to2);
addRegexToken('mm', match1to2, match2);
addParseToken(['m', 'mm'], MINUTE);

// MOMENTS

var getSetMinute = makeGetSet('Minutes', false);

// FORMATTING

addFormatToken('s', ['ss', 2], 0, 'second');

// ALIASES

addUnitAlias('second', 's');

// PRIORITY

addUnitPriority('second', 15);

// PARSING

addRegexToken('s',  match1to2);
addRegexToken('ss', match1to2, match2);
addParseToken(['s', 'ss'], SECOND);

// MOMENTS

var getSetSecond = makeGetSet('Seconds', false);

// FORMATTING

addFormatToken('S', 0, 0, function () {
    return ~~(this.millisecond() / 100);
});

addFormatToken(0, ['SS', 2], 0, function () {
    return ~~(this.millisecond() / 10);
});

addFormatToken(0, ['SSS', 3], 0, 'millisecond');
addFormatToken(0, ['SSSS', 4], 0, function () {
    return this.millisecond() * 10;
});
addFormatToken(0, ['SSSSS', 5], 0, function () {
    return this.millisecond() * 100;
});
addFormatToken(0, ['SSSSSS', 6], 0, function () {
    return this.millisecond() * 1000;
});
addFormatToken(0, ['SSSSSSS', 7], 0, function () {
    return this.millisecond() * 10000;
});
addFormatToken(0, ['SSSSSSSS', 8], 0, function () {
    return this.millisecond() * 100000;
});
addFormatToken(0, ['SSSSSSSSS', 9], 0, function () {
    return this.millisecond() * 1000000;
});


// ALIASES

addUnitAlias('millisecond', 'ms');

// PRIORITY

addUnitPriority('millisecond', 16);

// PARSING

addRegexToken('S',    match1to3, match1);
addRegexToken('SS',   match1to3, match2);
addRegexToken('SSS',  match1to3, match3);

var token;
for (token = 'SSSS'; token.length <= 9; token += 'S') {
    addRegexToken(token, matchUnsigned);
}

function parseMs(input, array) {
    array[MILLISECOND] = toInt(('0.' + input) * 1000);
}

for (token = 'S'; token.length <= 9; token += 'S') {
    addParseToken(token, parseMs);
}
// MOMENTS

var getSetMillisecond = makeGetSet('Milliseconds', false);

// FORMATTING

addFormatToken('z',  0, 0, 'zoneAbbr');
addFormatToken('zz', 0, 0, 'zoneName');

// MOMENTS

function getZoneAbbr () {
    return this._isUTC ? 'UTC' : '';
}

function getZoneName () {
    return this._isUTC ? 'Coordinated Universal Time' : '';
}

var proto = Moment.prototype;

proto.add               = add;
proto.calendar          = calendar$1;
proto.clone             = clone;
proto.diff              = diff;
proto.endOf             = endOf;
proto.format            = format;
proto.from              = from;
proto.fromNow           = fromNow;
proto.to                = to;
proto.toNow             = toNow;
proto.get               = stringGet;
proto.invalidAt         = invalidAt;
proto.isAfter           = isAfter;
proto.isBefore          = isBefore;
proto.isBetween         = isBetween;
proto.isSame            = isSame;
proto.isSameOrAfter     = isSameOrAfter;
proto.isSameOrBefore    = isSameOrBefore;
proto.isValid           = isValid$2;
proto.lang              = lang;
proto.locale            = locale;
proto.localeData        = localeData;
proto.max               = prototypeMax;
proto.min               = prototypeMin;
proto.parsingFlags      = parsingFlags;
proto.set               = stringSet;
proto.startOf           = startOf;
proto.subtract          = subtract;
proto.toArray           = toArray;
proto.toObject          = toObject;
proto.toDate            = toDate;
proto.toISOString       = toISOString;
proto.inspect           = inspect;
proto.toJSON            = toJSON;
proto.toString          = toString;
proto.unix              = unix;
proto.valueOf           = valueOf;
proto.creationData      = creationData;
proto.year       = getSetYear;
proto.isLeapYear = getIsLeapYear;
proto.weekYear    = getSetWeekYear;
proto.isoWeekYear = getSetISOWeekYear;
proto.quarter = proto.quarters = getSetQuarter;
proto.month       = getSetMonth;
proto.daysInMonth = getDaysInMonth;
proto.week           = proto.weeks        = getSetWeek;
proto.isoWeek        = proto.isoWeeks     = getSetISOWeek;
proto.weeksInYear    = getWeeksInYear;
proto.isoWeeksInYear = getISOWeeksInYear;
proto.date       = getSetDayOfMonth;
proto.day        = proto.days             = getSetDayOfWeek;
proto.weekday    = getSetLocaleDayOfWeek;
proto.isoWeekday = getSetISODayOfWeek;
proto.dayOfYear  = getSetDayOfYear;
proto.hour = proto.hours = getSetHour;
proto.minute = proto.minutes = getSetMinute;
proto.second = proto.seconds = getSetSecond;
proto.millisecond = proto.milliseconds = getSetMillisecond;
proto.utcOffset            = getSetOffset;
proto.utc                  = setOffsetToUTC;
proto.local                = setOffsetToLocal;
proto.parseZone            = setOffsetToParsedOffset;
proto.hasAlignedHourOffset = hasAlignedHourOffset;
proto.isDST                = isDaylightSavingTime;
proto.isLocal              = isLocal;
proto.isUtcOffset          = isUtcOffset;
proto.isUtc                = isUtc;
proto.isUTC                = isUtc;
proto.zoneAbbr = getZoneAbbr;
proto.zoneName = getZoneName;
proto.dates  = deprecate('dates accessor is deprecated. Use date instead.', getSetDayOfMonth);
proto.months = deprecate('months accessor is deprecated. Use month instead', getSetMonth);
proto.years  = deprecate('years accessor is deprecated. Use year instead', getSetYear);
proto.zone   = deprecate('moment().zone is deprecated, use moment().utcOffset instead. http://momentjs.com/guides/#/warnings/zone/', getSetZone);
proto.isDSTShifted = deprecate('isDSTShifted is deprecated. See http://momentjs.com/guides/#/warnings/dst-shifted/ for more information', isDaylightSavingTimeShifted);

function createUnix (input) {
    return createLocal(input * 1000);
}

function createInZone () {
    return createLocal.apply(null, arguments).parseZone();
}

function preParsePostFormat (string) {
    return string;
}

var proto$1 = Locale.prototype;

proto$1.calendar        = calendar;
proto$1.longDateFormat  = longDateFormat;
proto$1.invalidDate     = invalidDate;
proto$1.ordinal         = ordinal;
proto$1.preparse        = preParsePostFormat;
proto$1.postformat      = preParsePostFormat;
proto$1.relativeTime    = relativeTime;
proto$1.pastFuture      = pastFuture;
proto$1.set             = set;

proto$1.months            =        localeMonths;
proto$1.monthsShort       =        localeMonthsShort;
proto$1.monthsParse       =        localeMonthsParse;
proto$1.monthsRegex       = monthsRegex;
proto$1.monthsShortRegex  = monthsShortRegex;
proto$1.week = localeWeek;
proto$1.firstDayOfYear = localeFirstDayOfYear;
proto$1.firstDayOfWeek = localeFirstDayOfWeek;

proto$1.weekdays       =        localeWeekdays;
proto$1.weekdaysMin    =        localeWeekdaysMin;
proto$1.weekdaysShort  =        localeWeekdaysShort;
proto$1.weekdaysParse  =        localeWeekdaysParse;

proto$1.weekdaysRegex       =        weekdaysRegex;
proto$1.weekdaysShortRegex  =        weekdaysShortRegex;
proto$1.weekdaysMinRegex    =        weekdaysMinRegex;

proto$1.isPM = localeIsPM;
proto$1.meridiem = localeMeridiem;

function get$1 (format, index, field, setter) {
    var locale = getLocale();
    var utc = createUTC().set(setter, index);
    return locale[field](utc, format);
}

function listMonthsImpl (format, index, field) {
    if (isNumber(format)) {
        index = format;
        format = undefined;
    }

    format = format || '';

    if (index != null) {
        return get$1(format, index, field, 'month');
    }

    var i;
    var out = [];
    for (i = 0; i < 12; i++) {
        out[i] = get$1(format, i, field, 'month');
    }
    return out;
}

// ()
// (5)
// (fmt, 5)
// (fmt)
// (true)
// (true, 5)
// (true, fmt, 5)
// (true, fmt)
function listWeekdaysImpl (localeSorted, format, index, field) {
    if (typeof localeSorted === 'boolean') {
        if (isNumber(format)) {
            index = format;
            format = undefined;
        }

        format = format || '';
    } else {
        format = localeSorted;
        index = format;
        localeSorted = false;

        if (isNumber(format)) {
            index = format;
            format = undefined;
        }

        format = format || '';
    }

    var locale = getLocale(),
        shift = localeSorted ? locale._week.dow : 0;

    if (index != null) {
        return get$1(format, (index + shift) % 7, field, 'day');
    }

    var i;
    var out = [];
    for (i = 0; i < 7; i++) {
        out[i] = get$1(format, (i + shift) % 7, field, 'day');
    }
    return out;
}

function listMonths (format, index) {
    return listMonthsImpl(format, index, 'months');
}

function listMonthsShort (format, index) {
    return listMonthsImpl(format, index, 'monthsShort');
}

function listWeekdays (localeSorted, format, index) {
    return listWeekdaysImpl(localeSorted, format, index, 'weekdays');
}

function listWeekdaysShort (localeSorted, format, index) {
    return listWeekdaysImpl(localeSorted, format, index, 'weekdaysShort');
}

function listWeekdaysMin (localeSorted, format, index) {
    return listWeekdaysImpl(localeSorted, format, index, 'weekdaysMin');
}

getSetGlobalLocale('en', {
    dayOfMonthOrdinalParse: /\d{1,2}(th|st|nd|rd)/,
    ordinal : function (number) {
        var b = number % 10,
            output = (toInt(number % 100 / 10) === 1) ? 'th' :
            (b === 1) ? 'st' :
            (b === 2) ? 'nd' :
            (b === 3) ? 'rd' : 'th';
        return number + output;
    }
});

// Side effect imports

hooks.lang = deprecate('moment.lang is deprecated. Use moment.locale instead.', getSetGlobalLocale);
hooks.langData = deprecate('moment.langData is deprecated. Use moment.localeData instead.', getLocale);

var mathAbs = Math.abs;

function abs () {
    var data           = this._data;

    this._milliseconds = mathAbs(this._milliseconds);
    this._days         = mathAbs(this._days);
    this._months       = mathAbs(this._months);

    data.milliseconds  = mathAbs(data.milliseconds);
    data.seconds       = mathAbs(data.seconds);
    data.minutes       = mathAbs(data.minutes);
    data.hours         = mathAbs(data.hours);
    data.months        = mathAbs(data.months);
    data.years         = mathAbs(data.years);

    return this;
}

function addSubtract$1 (duration, input, value, direction) {
    var other = createDuration(input, value);

    duration._milliseconds += direction * other._milliseconds;
    duration._days         += direction * other._days;
    duration._months       += direction * other._months;

    return duration._bubble();
}

// supports only 2.0-style add(1, 's') or add(duration)
function add$1 (input, value) {
    return addSubtract$1(this, input, value, 1);
}

// supports only 2.0-style subtract(1, 's') or subtract(duration)
function subtract$1 (input, value) {
    return addSubtract$1(this, input, value, -1);
}

function absCeil (number) {
    if (number < 0) {
        return Math.floor(number);
    } else {
        return Math.ceil(number);
    }
}

function bubble () {
    var milliseconds = this._milliseconds;
    var days         = this._days;
    var months       = this._months;
    var data         = this._data;
    var seconds, minutes, hours, years, monthsFromDays;

    // if we have a mix of positive and negative values, bubble down first
    // check: https://github.com/moment/moment/issues/2166
    if (!((milliseconds >= 0 && days >= 0 && months >= 0) ||
            (milliseconds <= 0 && days <= 0 && months <= 0))) {
        milliseconds += absCeil(monthsToDays(months) + days) * 864e5;
        days = 0;
        months = 0;
    }

    // The following code bubbles up values, see the tests for
    // examples of what that means.
    data.milliseconds = milliseconds % 1000;

    seconds           = absFloor(milliseconds / 1000);
    data.seconds      = seconds % 60;

    minutes           = absFloor(seconds / 60);
    data.minutes      = minutes % 60;

    hours             = absFloor(minutes / 60);
    data.hours        = hours % 24;

    days += absFloor(hours / 24);

    // convert days to months
    monthsFromDays = absFloor(daysToMonths(days));
    months += monthsFromDays;
    days -= absCeil(monthsToDays(monthsFromDays));

    // 12 months -> 1 year
    years = absFloor(months / 12);
    months %= 12;

    data.days   = days;
    data.months = months;
    data.years  = years;

    return this;
}

function daysToMonths (days) {
    // 400 years have 146097 days (taking into account leap year rules)
    // 400 years have 12 months === 4800
    return days * 4800 / 146097;
}

function monthsToDays (months) {
    // the reverse of daysToMonths
    return months * 146097 / 4800;
}

function as (units) {
    if (!this.isValid()) {
        return NaN;
    }
    var days;
    var months;
    var milliseconds = this._milliseconds;

    units = normalizeUnits(units);

    if (units === 'month' || units === 'year') {
        days   = this._days   + milliseconds / 864e5;
        months = this._months + daysToMonths(days);
        return units === 'month' ? months : months / 12;
    } else {
        // handle milliseconds separately because of floating point math errors (issue #1867)
        days = this._days + Math.round(monthsToDays(this._months));
        switch (units) {
            case 'week'   : return days / 7     + milliseconds / 6048e5;
            case 'day'    : return days         + milliseconds / 864e5;
            case 'hour'   : return days * 24    + milliseconds / 36e5;
            case 'minute' : return days * 1440  + milliseconds / 6e4;
            case 'second' : return days * 86400 + milliseconds / 1000;
            // Math.floor prevents floating point math errors here
            case 'millisecond': return Math.floor(days * 864e5) + milliseconds;
            default: throw new Error('Unknown unit ' + units);
        }
    }
}

// TODO: Use this.as('ms')?
function valueOf$1 () {
    if (!this.isValid()) {
        return NaN;
    }
    return (
        this._milliseconds +
        this._days * 864e5 +
        (this._months % 12) * 2592e6 +
        toInt(this._months / 12) * 31536e6
    );
}

function makeAs (alias) {
    return function () {
        return this.as(alias);
    };
}

var asMilliseconds = makeAs('ms');
var asSeconds      = makeAs('s');
var asMinutes      = makeAs('m');
var asHours        = makeAs('h');
var asDays         = makeAs('d');
var asWeeks        = makeAs('w');
var asMonths       = makeAs('M');
var asYears        = makeAs('y');

function clone$1 () {
    return createDuration(this);
}

function get$2 (units) {
    units = normalizeUnits(units);
    return this.isValid() ? this[units + 's']() : NaN;
}

function makeGetter(name) {
    return function () {
        return this.isValid() ? this._data[name] : NaN;
    };
}

var milliseconds = makeGetter('milliseconds');
var seconds      = makeGetter('seconds');
var minutes      = makeGetter('minutes');
var hours        = makeGetter('hours');
var days         = makeGetter('days');
var months       = makeGetter('months');
var years        = makeGetter('years');

function weeks () {
    return absFloor(this.days() / 7);
}

var round = Math.round;
var thresholds = {
    ss: 44,         // a few seconds to seconds
    s : 45,         // seconds to minute
    m : 45,         // minutes to hour
    h : 22,         // hours to day
    d : 26,         // days to month
    M : 11          // months to year
};

// helper function for moment.fn.from, moment.fn.fromNow, and moment.duration.fn.humanize
function substituteTimeAgo(string, number, withoutSuffix, isFuture, locale) {
    return locale.relativeTime(number || 1, !!withoutSuffix, string, isFuture);
}

function relativeTime$1 (posNegDuration, withoutSuffix, locale) {
    var duration = createDuration(posNegDuration).abs();
    var seconds  = round(duration.as('s'));
    var minutes  = round(duration.as('m'));
    var hours    = round(duration.as('h'));
    var days     = round(duration.as('d'));
    var months   = round(duration.as('M'));
    var years    = round(duration.as('y'));

    var a = seconds <= thresholds.ss && ['s', seconds]  ||
            seconds < thresholds.s   && ['ss', seconds] ||
            minutes <= 1             && ['m']           ||
            minutes < thresholds.m   && ['mm', minutes] ||
            hours   <= 1             && ['h']           ||
            hours   < thresholds.h   && ['hh', hours]   ||
            days    <= 1             && ['d']           ||
            days    < thresholds.d   && ['dd', days]    ||
            months  <= 1             && ['M']           ||
            months  < thresholds.M   && ['MM', months]  ||
            years   <= 1             && ['y']           || ['yy', years];

    a[2] = withoutSuffix;
    a[3] = +posNegDuration > 0;
    a[4] = locale;
    return substituteTimeAgo.apply(null, a);
}

// This function allows you to set the rounding function for relative time strings
function getSetRelativeTimeRounding (roundingFunction) {
    if (roundingFunction === undefined) {
        return round;
    }
    if (typeof(roundingFunction) === 'function') {
        round = roundingFunction;
        return true;
    }
    return false;
}

// This function allows you to set a threshold for relative time strings
function getSetRelativeTimeThreshold (threshold, limit) {
    if (thresholds[threshold] === undefined) {
        return false;
    }
    if (limit === undefined) {
        return thresholds[threshold];
    }
    thresholds[threshold] = limit;
    if (threshold === 's') {
        thresholds.ss = limit - 1;
    }
    return true;
}

function humanize (withSuffix) {
    if (!this.isValid()) {
        return this.localeData().invalidDate();
    }

    var locale = this.localeData();
    var output = relativeTime$1(this, !withSuffix, locale);

    if (withSuffix) {
        output = locale.pastFuture(+this, output);
    }

    return locale.postformat(output);
}

var abs$1 = Math.abs;

function sign(x) {
    return ((x > 0) - (x < 0)) || +x;
}

function toISOString$1() {
    // for ISO strings we do not use the normal bubbling rules:
    //  * milliseconds bubble up until they become hours
    //  * days do not bubble at all
    //  * months bubble up until they become years
    // This is because there is no context-free conversion between hours and days
    // (think of clock changes)
    // and also not between days and months (28-31 days per month)
    if (!this.isValid()) {
        return this.localeData().invalidDate();
    }

    var seconds = abs$1(this._milliseconds) / 1000;
    var days         = abs$1(this._days);
    var months       = abs$1(this._months);
    var minutes, hours, years;

    // 3600 seconds -> 60 minutes -> 1 hour
    minutes           = absFloor(seconds / 60);
    hours             = absFloor(minutes / 60);
    seconds %= 60;
    minutes %= 60;

    // 12 months -> 1 year
    years  = absFloor(months / 12);
    months %= 12;


    // inspired by https://github.com/dordille/moment-isoduration/blob/master/moment.isoduration.js
    var Y = years;
    var M = months;
    var D = days;
    var h = hours;
    var m = minutes;
    var s = seconds ? seconds.toFixed(3).replace(/\.?0+$/, '') : '';
    var total = this.asSeconds();

    if (!total) {
        // this is the same as C#'s (Noda) and python (isodate)...
        // but not other JS (goog.date)
        return 'P0D';
    }

    var totalSign = total < 0 ? '-' : '';
    var ymSign = sign(this._months) !== sign(total) ? '-' : '';
    var daysSign = sign(this._days) !== sign(total) ? '-' : '';
    var hmsSign = sign(this._milliseconds) !== sign(total) ? '-' : '';

    return totalSign + 'P' +
        (Y ? ymSign + Y + 'Y' : '') +
        (M ? ymSign + M + 'M' : '') +
        (D ? daysSign + D + 'D' : '') +
        ((h || m || s) ? 'T' : '') +
        (h ? hmsSign + h + 'H' : '') +
        (m ? hmsSign + m + 'M' : '') +
        (s ? hmsSign + s + 'S' : '');
}

var proto$2 = Duration.prototype;

proto$2.isValid        = isValid$1;
proto$2.abs            = abs;
proto$2.add            = add$1;
proto$2.subtract       = subtract$1;
proto$2.as             = as;
proto$2.asMilliseconds = asMilliseconds;
proto$2.asSeconds      = asSeconds;
proto$2.asMinutes      = asMinutes;
proto$2.asHours        = asHours;
proto$2.asDays         = asDays;
proto$2.asWeeks        = asWeeks;
proto$2.asMonths       = asMonths;
proto$2.asYears        = asYears;
proto$2.valueOf        = valueOf$1;
proto$2._bubble        = bubble;
proto$2.clone          = clone$1;
proto$2.get            = get$2;
proto$2.milliseconds   = milliseconds;
proto$2.seconds        = seconds;
proto$2.minutes        = minutes;
proto$2.hours          = hours;
proto$2.days           = days;
proto$2.weeks          = weeks;
proto$2.months         = months;
proto$2.years          = years;
proto$2.humanize       = humanize;
proto$2.toISOString    = toISOString$1;
proto$2.toString       = toISOString$1;
proto$2.toJSON         = toISOString$1;
proto$2.locale         = locale;
proto$2.localeData     = localeData;

proto$2.toIsoString = deprecate('toIsoString() is deprecated. Please use toISOString() instead (notice the capitals)', toISOString$1);
proto$2.lang = lang;

// Side effect imports

// FORMATTING

addFormatToken('X', 0, 0, 'unix');
addFormatToken('x', 0, 0, 'valueOf');

// PARSING

addRegexToken('x', matchSigned);
addRegexToken('X', matchTimestamp);
addParseToken('X', function (input, array, config) {
    config._d = new Date(parseFloat(input, 10) * 1000);
});
addParseToken('x', function (input, array, config) {
    config._d = new Date(toInt(input));
});

// Side effect imports


hooks.version = '2.21.0';

setHookCallback(createLocal);

hooks.fn                    = proto;
hooks.min                   = min;
hooks.max                   = max;
hooks.now                   = now;
hooks.utc                   = createUTC;
hooks.unix                  = createUnix;
hooks.months                = listMonths;
hooks.isDate                = isDate;
hooks.locale                = getSetGlobalLocale;
hooks.invalid               = createInvalid;
hooks.duration              = createDuration;
hooks.isMoment              = isMoment;
hooks.weekdays              = listWeekdays;
hooks.parseZone             = createInZone;
hooks.localeData            = getLocale;
hooks.isDuration            = isDuration;
hooks.monthsShort           = listMonthsShort;
hooks.weekdaysMin           = listWeekdaysMin;
hooks.defineLocale          = defineLocale;
hooks.updateLocale          = updateLocale;
hooks.locales               = listLocales;
hooks.weekdaysShort         = listWeekdaysShort;
hooks.normalizeUnits        = normalizeUnits;
hooks.relativeTimeRounding  = getSetRelativeTimeRounding;
hooks.relativeTimeThreshold = getSetRelativeTimeThreshold;
hooks.calendarFormat        = getCalendarFormat;
hooks.prototype             = proto;

// currently HTML5 input type only supports 24-hour formats
hooks.HTML5_FMT = {
    DATETIME_LOCAL: 'YYYY-MM-DDTHH:mm',             // <input type="datetime-local" />
    DATETIME_LOCAL_SECONDS: 'YYYY-MM-DDTHH:mm:ss',  // <input type="datetime-local" step="1" />
    DATETIME_LOCAL_MS: 'YYYY-MM-DDTHH:mm:ss.SSS',   // <input type="datetime-local" step="0.001" />
    DATE: 'YYYY-MM-DD',                             // <input type="date" />
    TIME: 'HH:mm',                                  // <input type="time" />
    TIME_SECONDS: 'HH:mm:ss',                       // <input type="time" step="1" />
    TIME_MS: 'HH:mm:ss.SSS',                        // <input type="time" step="0.001" />
    WEEK: 'YYYY-[W]WW',                             // <input type="week" />
    MONTH: 'YYYY-MM'                                // <input type="month" />
};

return hooks;

})));

},{}],32:[function(require,module,exports){
/**
 * Helpers.
 */

var s = 1000;
var m = s * 60;
var h = m * 60;
var d = h * 24;
var y = d * 365.25;

/**
 * Parse or format the given `val`.
 *
 * Options:
 *
 *  - `long` verbose formatting [false]
 *
 * @param {String|Number} val
 * @param {Object} [options]
 * @throws {Error} throw an error if val is not a non-empty string or a number
 * @return {String|Number}
 * @api public
 */

module.exports = function(val, options) {
  options = options || {};
  var type = typeof val;
  if (type === 'string' && val.length > 0) {
    return parse(val);
  } else if (type === 'number' && isNaN(val) === false) {
    return options.long ? fmtLong(val) : fmtShort(val);
  }
  throw new Error(
    'val is not a non-empty string or a valid number. val=' +
      JSON.stringify(val)
  );
};

/**
 * Parse the given `str` and return milliseconds.
 *
 * @param {String} str
 * @return {Number}
 * @api private
 */

function parse(str) {
  str = String(str);
  if (str.length > 100) {
    return;
  }
  var match = /^((?:\d+)?\.?\d+) *(milliseconds?|msecs?|ms|seconds?|secs?|s|minutes?|mins?|m|hours?|hrs?|h|days?|d|years?|yrs?|y)?$/i.exec(
    str
  );
  if (!match) {
    return;
  }
  var n = parseFloat(match[1]);
  var type = (match[2] || 'ms').toLowerCase();
  switch (type) {
    case 'years':
    case 'year':
    case 'yrs':
    case 'yr':
    case 'y':
      return n * y;
    case 'days':
    case 'day':
    case 'd':
      return n * d;
    case 'hours':
    case 'hour':
    case 'hrs':
    case 'hr':
    case 'h':
      return n * h;
    case 'minutes':
    case 'minute':
    case 'mins':
    case 'min':
    case 'm':
      return n * m;
    case 'seconds':
    case 'second':
    case 'secs':
    case 'sec':
    case 's':
      return n * s;
    case 'milliseconds':
    case 'millisecond':
    case 'msecs':
    case 'msec':
    case 'ms':
      return n;
    default:
      return undefined;
  }
}

/**
 * Short format for `ms`.
 *
 * @param {Number} ms
 * @return {String}
 * @api private
 */

function fmtShort(ms) {
  if (ms >= d) {
    return Math.round(ms / d) + 'd';
  }
  if (ms >= h) {
    return Math.round(ms / h) + 'h';
  }
  if (ms >= m) {
    return Math.round(ms / m) + 'm';
  }
  if (ms >= s) {
    return Math.round(ms / s) + 's';
  }
  return ms + 'ms';
}

/**
 * Long format for `ms`.
 *
 * @param {Number} ms
 * @return {String}
 * @api private
 */

function fmtLong(ms) {
  return plural(ms, d, 'day') ||
    plural(ms, h, 'hour') ||
    plural(ms, m, 'minute') ||
    plural(ms, s, 'second') ||
    ms + ' ms';
}

/**
 * Pluralization helper.
 */

function plural(ms, n, name) {
  if (ms < n) {
    return;
  }
  if (ms < n * 1.5) {
    return Math.floor(ms / n) + ' ' + name;
  }
  return Math.ceil(ms / n) + ' ' + name + 's';
}

},{}],33:[function(require,module,exports){
/**
 * Notification JS
 * Shims up the Notification API
 *
 * @author Andrew Dodson
 * @website http://adodson.com/notification.js/
 */

//
// Does the browser support the the Notification API?
// .. and does it have a permission property?
//

(function(window, document){

	var PERMISSION_GRANTED = 'granted',
		PERMISSION_DENIED = 'denied',
		PERMISSION_UNKNOWN = 'unknown';
	
	var a = [], iv, i=0;

	//
	// Swap the document.title with the notification
	//
	function swaptitle(title){
	
		if(a.length===0){
			a = [document.title];
		}

		a.push(title);

		if(!iv){
			iv = setInterval(function(){

				// has document.title changed externally?
				if(a.indexOf(document.title) === -1 ){
					// update the default title
					a[0] = document.title;
				}
				
				document.title = a[++i%a.length];
			}, 1000);
		}
	}

	function swapTitleCancel(){

		// dont do any more if we haven't got anything open
		if(a.length===0){
			return;
		}
		
		// if an IE overlay is present, kill it
		if("external" in window && "msSiteModeClearIconOverlay" in window.external ){
			window.external.msSiteModeClearIconOverlay();
		}

		clearInterval(iv);
		
		iv = false;
		document.title = a[0];
		a = [];
	}
	
	//
	// Add aevent handlers
	function addEvent(el,name,func){
		if(name.match(" ")){
			var a = name.split(' ');
			for(var i=0;i<a.length;i++){
				addEvent( el, a[i], func);
			}
		}
		if(el.addEventListener){
			el.removeEventListener(name, func, false);
			el.addEventListener(name, func, false);
		}
		else {
			el.detachEvent('on'+name, func);
			el.attachEvent('on'+name, func);
		}
	}


	function check_permission(){
		// Check whether the current desktop supports notifications and if they are authorised,
		// PERMISSION_GRANTED (yes they are supported and permission is granted),
		// PERMISSION_DENIED (yes they are supported, permission has not been granted),
		// -1 (Notifications are not supported)
		
		// IE9
		if(("external" in window) && ("msIsSiteMode" in window.external)){
			return window.external.msIsSiteMode()? PERMISSION_GRANTED : PERMISSION_UNKNOWN;
		}
		else if("webkitNotifications" in window){
			return window.webkitNotifications.checkPermission() === 0 ? PERMISSION_GRANTED : PERMISSION_DENIED;
		}
		else if("mozNotification" in window.navigator){
			return PERMISSION_GRANTED;
		}
		else {
			return PERMISSION_UNKNOWN;
		}
	}

	function update_permission(){
		// Define the current state
		window.Notification.permission = check_permission();
		return window.Notification.permission;
	}


	if(!Object(window.Notification).permission){

		//
		// Bind event handlers to the body
		addEvent(window, "focus scroll click", swapTitleCancel);

		// Assign it.
		window.Notification = function(message, options){

			// ensure this is an instance
			if(!(this instanceof window.Notification)){
				return new window.Notification(message,options);
			}

			var n, self = this;

			//
			options = options || {};

			this.body = options.body || '';
			this.icon = options.icon || '';
			this.lang = options.lang || '';
			this.tag = options.tag || '';
			this.close = function(){

				// remove swapTitle
				swapTitleCancel();

				// Close
				if(Object(n).close){
					n.close();
				}

				self.onclose();
			};
			this.onclick = function(){};
			this.onclose = function(){};

			//
			// Swap document.title
			//
			swaptitle(message);

			//
			// Create Desktop Notifications
			//
			if(("external" in window) && ("msIsSiteMode" in window.external)){
				if(window.external.msIsSiteMode()){
					window.external.msSiteModeActivate();
					if(this.icon){
						window.external.msSiteModeSetIconOverlay(this.icon, message);
					}
				}
			}
			else if("webkitNotifications" in window){
				if(window.webkitNotifications.checkPermission() === 0){
					n = window.webkitNotifications.createNotification(this.icon, message, this.body );
					n.show();
					n.onclick = function(){

						// Fire any user bound events to the onclick function
						self.onclick();

						// redirect the user back to the page
						window.focus();
						setTimeout( function(){ n.cancel(); }, 1000);
					};
				}
			}
			else if( "mozNotification" in window.navigator ){
				var m = window.navigator.mozNotification.createNotification( message, this.body, this.icon );
				m.show();
			}
		};

		window.Notification.requestPermission = function(cb){
			// Setup
			// triggers the authentication to create a notification
			cb = cb || function(){};
	
			// IE9
			if(("external" in window) && ("msIsSiteMode" in window.external)){
				try{
					if( !window.external.msIsSiteMode() ){
						window.external.msAddSiteMode();
						cb( PERMISSION_UNKNOWN );
					}
				}
				catch(e){}
				cb( update_permission() );
			}
			else if("webkitNotifications" in window){
				window.webkitNotifications.requestPermission(function(){
					cb( update_permission() );
				});
			}
			else {
				cb( update_permission() );
			}
		};

		// Get the current permission
		update_permission();
	}
})(window, document);
},{}],34:[function(require,module,exports){
/**
 * Compiles a querystring
 * Returns string representation of the object
 *
 * @param {Object}
 * @api private
 */

exports.encode = function (obj) {
  var str = '';

  for (var i in obj) {
    if (obj.hasOwnProperty(i)) {
      if (str.length) str += '&';
      str += encodeURIComponent(i) + '=' + encodeURIComponent(obj[i]);
    }
  }

  return str;
};

/**
 * Parses a simple querystring into an object
 *
 * @param {String} qs
 * @api private
 */

exports.decode = function(qs){
  var qry = {};
  var pairs = qs.split('&');
  for (var i = 0, l = pairs.length; i < l; i++) {
    var pair = pairs[i].split('=');
    qry[decodeURIComponent(pair[0])] = decodeURIComponent(pair[1]);
  }
  return qry;
};

},{}],35:[function(require,module,exports){
/**
 * Parses an URI
 *
 * @author Steven Levithan <stevenlevithan.com> (MIT license)
 * @api private
 */

var re = /^(?:(?![^:@]+:[^:@\/]*@)(http|https|ws|wss):\/\/)?((?:(([^:@]*)(?::([^:@]*))?)?@)?((?:[a-f0-9]{0,4}:){2,7}[a-f0-9]{0,4}|[^:\/?#]*)(?::(\d*))?)(((\/(?:[^?#](?![^?#\/]*\.[^?#\/.]+(?:[?#]|$)))*\/?)?([^?#\/]*))(?:\?([^#]*))?(?:#(.*))?)/;

var parts = [
    'source', 'protocol', 'authority', 'userInfo', 'user', 'password', 'host', 'port', 'relative', 'path', 'directory', 'file', 'query', 'anchor'
];

module.exports = function parseuri(str) {
    var src = str,
        b = str.indexOf('['),
        e = str.indexOf(']');

    if (b != -1 && e != -1) {
        str = str.substring(0, b) + str.substring(b, e).replace(/:/g, ';') + str.substring(e, str.length);
    }

    var m = re.exec(str || ''),
        uri = {},
        i = 14;

    while (i--) {
        uri[parts[i]] = m[i] || '';
    }

    if (b != -1 && e != -1) {
        uri.source = src;
        uri.host = uri.host.substring(1, uri.host.length - 1).replace(/;/g, ':');
        uri.authority = uri.authority.replace('[', '').replace(']', '').replace(/;/g, ':');
        uri.ipv6uri = true;
    }

    return uri;
};

},{}],36:[function(require,module,exports){
// shim for using process in browser
var process = module.exports = {};

// cached from whatever global is present so that test runners that stub it
// don't break things.  But we need to wrap it in a try catch in case it is
// wrapped in strict mode code which doesn't define any globals.  It's inside a
// function because try/catches deoptimize in certain engines.

var cachedSetTimeout;
var cachedClearTimeout;

function defaultSetTimout() {
    throw new Error('setTimeout has not been defined');
}
function defaultClearTimeout () {
    throw new Error('clearTimeout has not been defined');
}
(function () {
    try {
        if (typeof setTimeout === 'function') {
            cachedSetTimeout = setTimeout;
        } else {
            cachedSetTimeout = defaultSetTimout;
        }
    } catch (e) {
        cachedSetTimeout = defaultSetTimout;
    }
    try {
        if (typeof clearTimeout === 'function') {
            cachedClearTimeout = clearTimeout;
        } else {
            cachedClearTimeout = defaultClearTimeout;
        }
    } catch (e) {
        cachedClearTimeout = defaultClearTimeout;
    }
} ())
function runTimeout(fun) {
    if (cachedSetTimeout === setTimeout) {
        //normal enviroments in sane situations
        return setTimeout(fun, 0);
    }
    // if setTimeout wasn't available but was latter defined
    if ((cachedSetTimeout === defaultSetTimout || !cachedSetTimeout) && setTimeout) {
        cachedSetTimeout = setTimeout;
        return setTimeout(fun, 0);
    }
    try {
        // when when somebody has screwed with setTimeout but no I.E. maddness
        return cachedSetTimeout(fun, 0);
    } catch(e){
        try {
            // When we are in I.E. but the script has been evaled so I.E. doesn't trust the global object when called normally
            return cachedSetTimeout.call(null, fun, 0);
        } catch(e){
            // same as above but when it's a version of I.E. that must have the global object for 'this', hopfully our context correct otherwise it will throw a global error
            return cachedSetTimeout.call(this, fun, 0);
        }
    }


}
function runClearTimeout(marker) {
    if (cachedClearTimeout === clearTimeout) {
        //normal enviroments in sane situations
        return clearTimeout(marker);
    }
    // if clearTimeout wasn't available but was latter defined
    if ((cachedClearTimeout === defaultClearTimeout || !cachedClearTimeout) && clearTimeout) {
        cachedClearTimeout = clearTimeout;
        return clearTimeout(marker);
    }
    try {
        // when when somebody has screwed with setTimeout but no I.E. maddness
        return cachedClearTimeout(marker);
    } catch (e){
        try {
            // When we are in I.E. but the script has been evaled so I.E. doesn't  trust the global object when called normally
            return cachedClearTimeout.call(null, marker);
        } catch (e){
            // same as above but when it's a version of I.E. that must have the global object for 'this', hopfully our context correct otherwise it will throw a global error.
            // Some versions of I.E. have different rules for clearTimeout vs setTimeout
            return cachedClearTimeout.call(this, marker);
        }
    }



}
var queue = [];
var draining = false;
var currentQueue;
var queueIndex = -1;

function cleanUpNextTick() {
    if (!draining || !currentQueue) {
        return;
    }
    draining = false;
    if (currentQueue.length) {
        queue = currentQueue.concat(queue);
    } else {
        queueIndex = -1;
    }
    if (queue.length) {
        drainQueue();
    }
}

function drainQueue() {
    if (draining) {
        return;
    }
    var timeout = runTimeout(cleanUpNextTick);
    draining = true;

    var len = queue.length;
    while(len) {
        currentQueue = queue;
        queue = [];
        while (++queueIndex < len) {
            if (currentQueue) {
                currentQueue[queueIndex].run();
            }
        }
        queueIndex = -1;
        len = queue.length;
    }
    currentQueue = null;
    draining = false;
    runClearTimeout(timeout);
}

process.nextTick = function (fun) {
    var args = new Array(arguments.length - 1);
    if (arguments.length > 1) {
        for (var i = 1; i < arguments.length; i++) {
            args[i - 1] = arguments[i];
        }
    }
    queue.push(new Item(fun, args));
    if (queue.length === 1 && !draining) {
        runTimeout(drainQueue);
    }
};

// v8 likes predictible objects
function Item(fun, array) {
    this.fun = fun;
    this.array = array;
}
Item.prototype.run = function () {
    this.fun.apply(null, this.array);
};
process.title = 'browser';
process.browser = true;
process.env = {};
process.argv = [];
process.version = ''; // empty string to avoid regexp issues
process.versions = {};

function noop() {}

process.on = noop;
process.addListener = noop;
process.once = noop;
process.off = noop;
process.removeListener = noop;
process.removeAllListeners = noop;
process.emit = noop;
process.prependListener = noop;
process.prependOnceListener = noop;

process.listeners = function (name) { return [] }

process.binding = function (name) {
    throw new Error('process.binding is not supported');
};

process.cwd = function () { return '/' };
process.chdir = function (dir) {
    throw new Error('process.chdir is not supported');
};
process.umask = function() { return 0; };

},{}],37:[function(require,module,exports){

/**
 * Module dependencies.
 */

var url = require('./url');
var parser = require('socket.io-parser');
var Manager = require('./manager');
var debug = require('debug')('socket.io-client');

/**
 * Module exports.
 */

module.exports = exports = lookup;

/**
 * Managers cache.
 */

var cache = exports.managers = {};

/**
 * Looks up an existing `Manager` for multiplexing.
 * If the user summons:
 *
 *   `io('http://localhost/a');`
 *   `io('http://localhost/b');`
 *
 * We reuse the existing instance based on same scheme/port/host,
 * and we initialize sockets for each namespace.
 *
 * @api public
 */

function lookup (uri, opts) {
  if (typeof uri === 'object') {
    opts = uri;
    uri = undefined;
  }

  opts = opts || {};

  var parsed = url(uri);
  var source = parsed.source;
  var id = parsed.id;
  var path = parsed.path;
  var sameNamespace = cache[id] && path in cache[id].nsps;
  var newConnection = opts.forceNew || opts['force new connection'] ||
                      false === opts.multiplex || sameNamespace;

  var io;

  if (newConnection) {
    debug('ignoring socket cache for %s', source);
    io = Manager(source, opts);
  } else {
    if (!cache[id]) {
      debug('new io instance for %s', source);
      cache[id] = Manager(source, opts);
    }
    io = cache[id];
  }
  if (parsed.query && !opts.query) {
    opts.query = parsed.query;
  }
  return io.socket(parsed.path, opts);
}

/**
 * Protocol version.
 *
 * @api public
 */

exports.protocol = parser.protocol;

/**
 * `connect`.
 *
 * @param {String} uri
 * @api public
 */

exports.connect = lookup;

/**
 * Expose constructors for standalone build.
 *
 * @api public
 */

exports.Manager = require('./manager');
exports.Socket = require('./socket');

},{"./manager":38,"./socket":40,"./url":41,"debug":12,"socket.io-parser":43}],38:[function(require,module,exports){

/**
 * Module dependencies.
 */

var eio = require('engine.io-client');
var Socket = require('./socket');
var Emitter = require('component-emitter');
var parser = require('socket.io-parser');
var on = require('./on');
var bind = require('component-bind');
var debug = require('debug')('socket.io-client:manager');
var indexOf = require('indexof');
var Backoff = require('backo2');

/**
 * IE6+ hasOwnProperty
 */

var has = Object.prototype.hasOwnProperty;

/**
 * Module exports
 */

module.exports = Manager;

/**
 * `Manager` constructor.
 *
 * @param {String} engine instance or engine uri/opts
 * @param {Object} options
 * @api public
 */

function Manager (uri, opts) {
  if (!(this instanceof Manager)) return new Manager(uri, opts);
  if (uri && ('object' === typeof uri)) {
    opts = uri;
    uri = undefined;
  }
  opts = opts || {};

  opts.path = opts.path || '/socket.io';
  this.nsps = {};
  this.subs = [];
  this.opts = opts;
  this.reconnection(opts.reconnection !== false);
  this.reconnectionAttempts(opts.reconnectionAttempts || Infinity);
  this.reconnectionDelay(opts.reconnectionDelay || 1000);
  this.reconnectionDelayMax(opts.reconnectionDelayMax || 5000);
  this.randomizationFactor(opts.randomizationFactor || 0.5);
  this.backoff = new Backoff({
    min: this.reconnectionDelay(),
    max: this.reconnectionDelayMax(),
    jitter: this.randomizationFactor()
  });
  this.timeout(null == opts.timeout ? 20000 : opts.timeout);
  this.readyState = 'closed';
  this.uri = uri;
  this.connecting = [];
  this.lastPing = null;
  this.encoding = false;
  this.packetBuffer = [];
  var _parser = opts.parser || parser;
  this.encoder = new _parser.Encoder();
  this.decoder = new _parser.Decoder();
  this.autoConnect = opts.autoConnect !== false;
  if (this.autoConnect) this.open();
}

/**
 * Propagate given event to sockets and emit on `this`
 *
 * @api private
 */

Manager.prototype.emitAll = function () {
  this.emit.apply(this, arguments);
  for (var nsp in this.nsps) {
    if (has.call(this.nsps, nsp)) {
      this.nsps[nsp].emit.apply(this.nsps[nsp], arguments);
    }
  }
};

/**
 * Update `socket.id` of all sockets
 *
 * @api private
 */

Manager.prototype.updateSocketIds = function () {
  for (var nsp in this.nsps) {
    if (has.call(this.nsps, nsp)) {
      this.nsps[nsp].id = this.generateId(nsp);
    }
  }
};

/**
 * generate `socket.id` for the given `nsp`
 *
 * @param {String} nsp
 * @return {String}
 * @api private
 */

Manager.prototype.generateId = function (nsp) {
  return (nsp === '/' ? '' : (nsp + '#')) + this.engine.id;
};

/**
 * Mix in `Emitter`.
 */

Emitter(Manager.prototype);

/**
 * Sets the `reconnection` config.
 *
 * @param {Boolean} true/false if it should automatically reconnect
 * @return {Manager} self or value
 * @api public
 */

Manager.prototype.reconnection = function (v) {
  if (!arguments.length) return this._reconnection;
  this._reconnection = !!v;
  return this;
};

/**
 * Sets the reconnection attempts config.
 *
 * @param {Number} max reconnection attempts before giving up
 * @return {Manager} self or value
 * @api public
 */

Manager.prototype.reconnectionAttempts = function (v) {
  if (!arguments.length) return this._reconnectionAttempts;
  this._reconnectionAttempts = v;
  return this;
};

/**
 * Sets the delay between reconnections.
 *
 * @param {Number} delay
 * @return {Manager} self or value
 * @api public
 */

Manager.prototype.reconnectionDelay = function (v) {
  if (!arguments.length) return this._reconnectionDelay;
  this._reconnectionDelay = v;
  this.backoff && this.backoff.setMin(v);
  return this;
};

Manager.prototype.randomizationFactor = function (v) {
  if (!arguments.length) return this._randomizationFactor;
  this._randomizationFactor = v;
  this.backoff && this.backoff.setJitter(v);
  return this;
};

/**
 * Sets the maximum delay between reconnections.
 *
 * @param {Number} delay
 * @return {Manager} self or value
 * @api public
 */

Manager.prototype.reconnectionDelayMax = function (v) {
  if (!arguments.length) return this._reconnectionDelayMax;
  this._reconnectionDelayMax = v;
  this.backoff && this.backoff.setMax(v);
  return this;
};

/**
 * Sets the connection timeout. `false` to disable
 *
 * @return {Manager} self or value
 * @api public
 */

Manager.prototype.timeout = function (v) {
  if (!arguments.length) return this._timeout;
  this._timeout = v;
  return this;
};

/**
 * Starts trying to reconnect if reconnection is enabled and we have not
 * started reconnecting yet
 *
 * @api private
 */

Manager.prototype.maybeReconnectOnOpen = function () {
  // Only try to reconnect if it's the first time we're connecting
  if (!this.reconnecting && this._reconnection && this.backoff.attempts === 0) {
    // keeps reconnection from firing twice for the same reconnection loop
    this.reconnect();
  }
};

/**
 * Sets the current transport `socket`.
 *
 * @param {Function} optional, callback
 * @return {Manager} self
 * @api public
 */

Manager.prototype.open =
Manager.prototype.connect = function (fn, opts) {
  debug('readyState %s', this.readyState);
  if (~this.readyState.indexOf('open')) return this;

  debug('opening %s', this.uri);
  this.engine = eio(this.uri, this.opts);
  var socket = this.engine;
  var self = this;
  this.readyState = 'opening';
  this.skipReconnect = false;

  // emit `open`
  var openSub = on(socket, 'open', function () {
    self.onopen();
    fn && fn();
  });

  // emit `connect_error`
  var errorSub = on(socket, 'error', function (data) {
    debug('connect_error');
    self.cleanup();
    self.readyState = 'closed';
    self.emitAll('connect_error', data);
    if (fn) {
      var err = new Error('Connection error');
      err.data = data;
      fn(err);
    } else {
      // Only do this if there is no fn to handle the error
      self.maybeReconnectOnOpen();
    }
  });

  // emit `connect_timeout`
  if (false !== this._timeout) {
    var timeout = this._timeout;
    debug('connect attempt will timeout after %d', timeout);

    // set timer
    var timer = setTimeout(function () {
      debug('connect attempt timed out after %d', timeout);
      openSub.destroy();
      socket.close();
      socket.emit('error', 'timeout');
      self.emitAll('connect_timeout', timeout);
    }, timeout);

    this.subs.push({
      destroy: function () {
        clearTimeout(timer);
      }
    });
  }

  this.subs.push(openSub);
  this.subs.push(errorSub);

  return this;
};

/**
 * Called upon transport open.
 *
 * @api private
 */

Manager.prototype.onopen = function () {
  debug('open');

  // clear old subs
  this.cleanup();

  // mark as open
  this.readyState = 'open';
  this.emit('open');

  // add new subs
  var socket = this.engine;
  this.subs.push(on(socket, 'data', bind(this, 'ondata')));
  this.subs.push(on(socket, 'ping', bind(this, 'onping')));
  this.subs.push(on(socket, 'pong', bind(this, 'onpong')));
  this.subs.push(on(socket, 'error', bind(this, 'onerror')));
  this.subs.push(on(socket, 'close', bind(this, 'onclose')));
  this.subs.push(on(this.decoder, 'decoded', bind(this, 'ondecoded')));
};

/**
 * Called upon a ping.
 *
 * @api private
 */

Manager.prototype.onping = function () {
  this.lastPing = new Date();
  this.emitAll('ping');
};

/**
 * Called upon a packet.
 *
 * @api private
 */

Manager.prototype.onpong = function () {
  this.emitAll('pong', new Date() - this.lastPing);
};

/**
 * Called with data.
 *
 * @api private
 */

Manager.prototype.ondata = function (data) {
  this.decoder.add(data);
};

/**
 * Called when parser fully decodes a packet.
 *
 * @api private
 */

Manager.prototype.ondecoded = function (packet) {
  this.emit('packet', packet);
};

/**
 * Called upon socket error.
 *
 * @api private
 */

Manager.prototype.onerror = function (err) {
  debug('error', err);
  this.emitAll('error', err);
};

/**
 * Creates a new socket for the given `nsp`.
 *
 * @return {Socket}
 * @api public
 */

Manager.prototype.socket = function (nsp, opts) {
  var socket = this.nsps[nsp];
  if (!socket) {
    socket = new Socket(this, nsp, opts);
    this.nsps[nsp] = socket;
    var self = this;
    socket.on('connecting', onConnecting);
    socket.on('connect', function () {
      socket.id = self.generateId(nsp);
    });

    if (this.autoConnect) {
      // manually call here since connecting event is fired before listening
      onConnecting();
    }
  }

  function onConnecting () {
    if (!~indexOf(self.connecting, socket)) {
      self.connecting.push(socket);
    }
  }

  return socket;
};

/**
 * Called upon a socket close.
 *
 * @param {Socket} socket
 */

Manager.prototype.destroy = function (socket) {
  var index = indexOf(this.connecting, socket);
  if (~index) this.connecting.splice(index, 1);
  if (this.connecting.length) return;

  this.close();
};

/**
 * Writes a packet.
 *
 * @param {Object} packet
 * @api private
 */

Manager.prototype.packet = function (packet) {
  debug('writing packet %j', packet);
  var self = this;
  if (packet.query && packet.type === 0) packet.nsp += '?' + packet.query;

  if (!self.encoding) {
    // encode, then write to engine with result
    self.encoding = true;
    this.encoder.encode(packet, function (encodedPackets) {
      for (var i = 0; i < encodedPackets.length; i++) {
        self.engine.write(encodedPackets[i], packet.options);
      }
      self.encoding = false;
      self.processPacketQueue();
    });
  } else { // add packet to the queue
    self.packetBuffer.push(packet);
  }
};

/**
 * If packet buffer is non-empty, begins encoding the
 * next packet in line.
 *
 * @api private
 */

Manager.prototype.processPacketQueue = function () {
  if (this.packetBuffer.length > 0 && !this.encoding) {
    var pack = this.packetBuffer.shift();
    this.packet(pack);
  }
};

/**
 * Clean up transport subscriptions and packet buffer.
 *
 * @api private
 */

Manager.prototype.cleanup = function () {
  debug('cleanup');

  var subsLength = this.subs.length;
  for (var i = 0; i < subsLength; i++) {
    var sub = this.subs.shift();
    sub.destroy();
  }

  this.packetBuffer = [];
  this.encoding = false;
  this.lastPing = null;

  this.decoder.destroy();
};

/**
 * Close the current socket.
 *
 * @api private
 */

Manager.prototype.close =
Manager.prototype.disconnect = function () {
  debug('disconnect');
  this.skipReconnect = true;
  this.reconnecting = false;
  if ('opening' === this.readyState) {
    // `onclose` will not fire because
    // an open event never happened
    this.cleanup();
  }
  this.backoff.reset();
  this.readyState = 'closed';
  if (this.engine) this.engine.close();
};

/**
 * Called upon engine close.
 *
 * @api private
 */

Manager.prototype.onclose = function (reason) {
  debug('onclose');

  this.cleanup();
  this.backoff.reset();
  this.readyState = 'closed';
  this.emit('close', reason);

  if (this._reconnection && !this.skipReconnect) {
    this.reconnect();
  }
};

/**
 * Attempt a reconnection.
 *
 * @api private
 */

Manager.prototype.reconnect = function () {
  if (this.reconnecting || this.skipReconnect) return this;

  var self = this;

  if (this.backoff.attempts >= this._reconnectionAttempts) {
    debug('reconnect failed');
    this.backoff.reset();
    this.emitAll('reconnect_failed');
    this.reconnecting = false;
  } else {
    var delay = this.backoff.duration();
    debug('will wait %dms before reconnect attempt', delay);

    this.reconnecting = true;
    var timer = setTimeout(function () {
      if (self.skipReconnect) return;

      debug('attempting reconnect');
      self.emitAll('reconnect_attempt', self.backoff.attempts);
      self.emitAll('reconnecting', self.backoff.attempts);

      // check again for the case socket closed in above events
      if (self.skipReconnect) return;

      self.open(function (err) {
        if (err) {
          debug('reconnect attempt error');
          self.reconnecting = false;
          self.reconnect();
          self.emitAll('reconnect_error', err.data);
        } else {
          debug('reconnect success');
          self.onreconnect();
        }
      });
    }, delay);

    this.subs.push({
      destroy: function () {
        clearTimeout(timer);
      }
    });
  }
};

/**
 * Called upon successful reconnect.
 *
 * @api private
 */

Manager.prototype.onreconnect = function () {
  var attempt = this.backoff.attempts;
  this.reconnecting = false;
  this.backoff.reset();
  this.updateSocketIds();
  this.emitAll('reconnect', attempt);
};

},{"./on":39,"./socket":40,"backo2":5,"component-bind":9,"component-emitter":10,"debug":12,"engine.io-client":14,"indexof":29,"socket.io-parser":43}],39:[function(require,module,exports){

/**
 * Module exports.
 */

module.exports = on;

/**
 * Helper for subscriptions.
 *
 * @param {Object|EventEmitter} obj with `Emitter` mixin or `EventEmitter`
 * @param {String} event name
 * @param {Function} callback
 * @api public
 */

function on (obj, ev, fn) {
  obj.on(ev, fn);
  return {
    destroy: function () {
      obj.removeListener(ev, fn);
    }
  };
}

},{}],40:[function(require,module,exports){

/**
 * Module dependencies.
 */

var parser = require('socket.io-parser');
var Emitter = require('component-emitter');
var toArray = require('to-array');
var on = require('./on');
var bind = require('component-bind');
var debug = require('debug')('socket.io-client:socket');
var parseqs = require('parseqs');
var hasBin = require('has-binary2');

/**
 * Module exports.
 */

module.exports = exports = Socket;

/**
 * Internal events (blacklisted).
 * These events can't be emitted by the user.
 *
 * @api private
 */

var events = {
  connect: 1,
  connect_error: 1,
  connect_timeout: 1,
  connecting: 1,
  disconnect: 1,
  error: 1,
  reconnect: 1,
  reconnect_attempt: 1,
  reconnect_failed: 1,
  reconnect_error: 1,
  reconnecting: 1,
  ping: 1,
  pong: 1
};

/**
 * Shortcut to `Emitter#emit`.
 */

var emit = Emitter.prototype.emit;

/**
 * `Socket` constructor.
 *
 * @api public
 */

function Socket (io, nsp, opts) {
  this.io = io;
  this.nsp = nsp;
  this.json = this; // compat
  this.ids = 0;
  this.acks = {};
  this.receiveBuffer = [];
  this.sendBuffer = [];
  this.connected = false;
  this.disconnected = true;
  this.flags = {};
  if (opts && opts.query) {
    this.query = opts.query;
  }
  if (this.io.autoConnect) this.open();
}

/**
 * Mix in `Emitter`.
 */

Emitter(Socket.prototype);

/**
 * Subscribe to open, close and packet events
 *
 * @api private
 */

Socket.prototype.subEvents = function () {
  if (this.subs) return;

  var io = this.io;
  this.subs = [
    on(io, 'open', bind(this, 'onopen')),
    on(io, 'packet', bind(this, 'onpacket')),
    on(io, 'close', bind(this, 'onclose'))
  ];
};

/**
 * "Opens" the socket.
 *
 * @api public
 */

Socket.prototype.open =
Socket.prototype.connect = function () {
  if (this.connected) return this;

  this.subEvents();
  this.io.open(); // ensure open
  if ('open' === this.io.readyState) this.onopen();
  this.emit('connecting');
  return this;
};

/**
 * Sends a `message` event.
 *
 * @return {Socket} self
 * @api public
 */

Socket.prototype.send = function () {
  var args = toArray(arguments);
  args.unshift('message');
  this.emit.apply(this, args);
  return this;
};

/**
 * Override `emit`.
 * If the event is in `events`, it's emitted normally.
 *
 * @param {String} event name
 * @return {Socket} self
 * @api public
 */

Socket.prototype.emit = function (ev) {
  if (events.hasOwnProperty(ev)) {
    emit.apply(this, arguments);
    return this;
  }

  var args = toArray(arguments);
  var packet = {
    type: (this.flags.binary !== undefined ? this.flags.binary : hasBin(args)) ? parser.BINARY_EVENT : parser.EVENT,
    data: args
  };

  packet.options = {};
  packet.options.compress = !this.flags || false !== this.flags.compress;

  // event ack callback
  if ('function' === typeof args[args.length - 1]) {
    debug('emitting packet with ack id %d', this.ids);
    this.acks[this.ids] = args.pop();
    packet.id = this.ids++;
  }

  if (this.connected) {
    this.packet(packet);
  } else {
    this.sendBuffer.push(packet);
  }

  this.flags = {};

  return this;
};

/**
 * Sends a packet.
 *
 * @param {Object} packet
 * @api private
 */

Socket.prototype.packet = function (packet) {
  packet.nsp = this.nsp;
  this.io.packet(packet);
};

/**
 * Called upon engine `open`.
 *
 * @api private
 */

Socket.prototype.onopen = function () {
  debug('transport is open - connecting');

  // write connect packet if necessary
  if ('/' !== this.nsp) {
    if (this.query) {
      var query = typeof this.query === 'object' ? parseqs.encode(this.query) : this.query;
      debug('sending connect packet with query %s', query);
      this.packet({type: parser.CONNECT, query: query});
    } else {
      this.packet({type: parser.CONNECT});
    }
  }
};

/**
 * Called upon engine `close`.
 *
 * @param {String} reason
 * @api private
 */

Socket.prototype.onclose = function (reason) {
  debug('close (%s)', reason);
  this.connected = false;
  this.disconnected = true;
  delete this.id;
  this.emit('disconnect', reason);
};

/**
 * Called with socket packet.
 *
 * @param {Object} packet
 * @api private
 */

Socket.prototype.onpacket = function (packet) {
  if (packet.nsp !== this.nsp) return;

  switch (packet.type) {
    case parser.CONNECT:
      this.onconnect();
      break;

    case parser.EVENT:
      this.onevent(packet);
      break;

    case parser.BINARY_EVENT:
      this.onevent(packet);
      break;

    case parser.ACK:
      this.onack(packet);
      break;

    case parser.BINARY_ACK:
      this.onack(packet);
      break;

    case parser.DISCONNECT:
      this.ondisconnect();
      break;

    case parser.ERROR:
      this.emit('error', packet.data);
      break;
  }
};

/**
 * Called upon a server event.
 *
 * @param {Object} packet
 * @api private
 */

Socket.prototype.onevent = function (packet) {
  var args = packet.data || [];
  debug('emitting event %j', args);

  if (null != packet.id) {
    debug('attaching ack callback to event');
    args.push(this.ack(packet.id));
  }

  if (this.connected) {
    emit.apply(this, args);
  } else {
    this.receiveBuffer.push(args);
  }
};

/**
 * Produces an ack callback to emit with an event.
 *
 * @api private
 */

Socket.prototype.ack = function (id) {
  var self = this;
  var sent = false;
  return function () {
    // prevent double callbacks
    if (sent) return;
    sent = true;
    var args = toArray(arguments);
    debug('sending ack %j', args);

    self.packet({
      type: hasBin(args) ? parser.BINARY_ACK : parser.ACK,
      id: id,
      data: args
    });
  };
};

/**
 * Called upon a server acknowlegement.
 *
 * @param {Object} packet
 * @api private
 */

Socket.prototype.onack = function (packet) {
  var ack = this.acks[packet.id];
  if ('function' === typeof ack) {
    debug('calling ack %s with %j', packet.id, packet.data);
    ack.apply(this, packet.data);
    delete this.acks[packet.id];
  } else {
    debug('bad ack %s', packet.id);
  }
};

/**
 * Called upon server connect.
 *
 * @api private
 */

Socket.prototype.onconnect = function () {
  this.connected = true;
  this.disconnected = false;
  this.emit('connect');
  this.emitBuffered();
};

/**
 * Emit buffered events (received and emitted).
 *
 * @api private
 */

Socket.prototype.emitBuffered = function () {
  var i;
  for (i = 0; i < this.receiveBuffer.length; i++) {
    emit.apply(this, this.receiveBuffer[i]);
  }
  this.receiveBuffer = [];

  for (i = 0; i < this.sendBuffer.length; i++) {
    this.packet(this.sendBuffer[i]);
  }
  this.sendBuffer = [];
};

/**
 * Called upon server disconnect.
 *
 * @api private
 */

Socket.prototype.ondisconnect = function () {
  debug('server disconnect (%s)', this.nsp);
  this.destroy();
  this.onclose('io server disconnect');
};

/**
 * Called upon forced client/server side disconnections,
 * this method ensures the manager stops tracking us and
 * that reconnections don't get triggered for this.
 *
 * @api private.
 */

Socket.prototype.destroy = function () {
  if (this.subs) {
    // clean subscriptions to avoid reconnections
    for (var i = 0; i < this.subs.length; i++) {
      this.subs[i].destroy();
    }
    this.subs = null;
  }

  this.io.destroy(this);
};

/**
 * Disconnects the socket manually.
 *
 * @return {Socket} self
 * @api public
 */

Socket.prototype.close =
Socket.prototype.disconnect = function () {
  if (this.connected) {
    debug('performing disconnect (%s)', this.nsp);
    this.packet({ type: parser.DISCONNECT });
  }

  // remove socket from pool
  this.destroy();

  if (this.connected) {
    // fire events
    this.onclose('io client disconnect');
  }
  return this;
};

/**
 * Sets the compress flag.
 *
 * @param {Boolean} if `true`, compresses the sending data
 * @return {Socket} self
 * @api public
 */

Socket.prototype.compress = function (compress) {
  this.flags.compress = compress;
  return this;
};

/**
 * Sets the binary flag
 *
 * @param {Boolean} whether the emitted data contains binary
 * @return {Socket} self
 * @api public
 */

Socket.prototype.binary = function (binary) {
  this.flags.binary = binary;
  return this;
};

},{"./on":39,"component-bind":9,"component-emitter":10,"debug":12,"has-binary2":26,"parseqs":34,"socket.io-parser":43,"to-array":46}],41:[function(require,module,exports){
(function (global){

/**
 * Module dependencies.
 */

var parseuri = require('parseuri');
var debug = require('debug')('socket.io-client:url');

/**
 * Module exports.
 */

module.exports = url;

/**
 * URL parser.
 *
 * @param {String} url
 * @param {Object} An object meant to mimic window.location.
 *                 Defaults to window.location.
 * @api public
 */

function url (uri, loc) {
  var obj = uri;

  // default to window.location
  loc = loc || global.location;
  if (null == uri) uri = loc.protocol + '//' + loc.host;

  // relative path support
  if ('string' === typeof uri) {
    if ('/' === uri.charAt(0)) {
      if ('/' === uri.charAt(1)) {
        uri = loc.protocol + uri;
      } else {
        uri = loc.host + uri;
      }
    }

    if (!/^(https?|wss?):\/\//.test(uri)) {
      debug('protocol-less url %s', uri);
      if ('undefined' !== typeof loc) {
        uri = loc.protocol + '//' + uri;
      } else {
        uri = 'https://' + uri;
      }
    }

    // parse
    debug('parse %s', uri);
    obj = parseuri(uri);
  }

  // make sure we treat `localhost:80` and `localhost` equally
  if (!obj.port) {
    if (/^(http|ws)$/.test(obj.protocol)) {
      obj.port = '80';
    } else if (/^(http|ws)s$/.test(obj.protocol)) {
      obj.port = '443';
    }
  }

  obj.path = obj.path || '/';

  var ipv6 = obj.host.indexOf(':') !== -1;
  var host = ipv6 ? '[' + obj.host + ']' : obj.host;

  // define unique id
  obj.id = obj.protocol + '://' + host + ':' + obj.port;
  // define href
  obj.href = obj.protocol + '://' + host + (loc && loc.port === obj.port ? '' : (':' + obj.port));

  return obj;
}

}).call(this,typeof global !== "undefined" ? global : typeof self !== "undefined" ? self : typeof window !== "undefined" ? window : {})
},{"debug":12,"parseuri":35}],42:[function(require,module,exports){
(function (global){
/*global Blob,File*/

/**
 * Module requirements
 */

var isArray = require('isarray');
var isBuf = require('./is-buffer');
var toString = Object.prototype.toString;
var withNativeBlob = typeof global.Blob === 'function' || toString.call(global.Blob) === '[object BlobConstructor]';
var withNativeFile = typeof global.File === 'function' || toString.call(global.File) === '[object FileConstructor]';

/**
 * Replaces every Buffer | ArrayBuffer in packet with a numbered placeholder.
 * Anything with blobs or files should be fed through removeBlobs before coming
 * here.
 *
 * @param {Object} packet - socket.io event packet
 * @return {Object} with deconstructed packet and list of buffers
 * @api public
 */

exports.deconstructPacket = function(packet) {
  var buffers = [];
  var packetData = packet.data;
  var pack = packet;
  pack.data = _deconstructPacket(packetData, buffers);
  pack.attachments = buffers.length; // number of binary 'attachments'
  return {packet: pack, buffers: buffers};
};

function _deconstructPacket(data, buffers) {
  if (!data) return data;

  if (isBuf(data)) {
    var placeholder = { _placeholder: true, num: buffers.length };
    buffers.push(data);
    return placeholder;
  } else if (isArray(data)) {
    var newData = new Array(data.length);
    for (var i = 0; i < data.length; i++) {
      newData[i] = _deconstructPacket(data[i], buffers);
    }
    return newData;
  } else if (typeof data === 'object' && !(data instanceof Date)) {
    var newData = {};
    for (var key in data) {
      newData[key] = _deconstructPacket(data[key], buffers);
    }
    return newData;
  }
  return data;
}

/**
 * Reconstructs a binary packet from its placeholder packet and buffers
 *
 * @param {Object} packet - event packet with placeholders
 * @param {Array} buffers - binary buffers to put in placeholder positions
 * @return {Object} reconstructed packet
 * @api public
 */

exports.reconstructPacket = function(packet, buffers) {
  packet.data = _reconstructPacket(packet.data, buffers);
  packet.attachments = undefined; // no longer useful
  return packet;
};

function _reconstructPacket(data, buffers) {
  if (!data) return data;

  if (data && data._placeholder) {
    return buffers[data.num]; // appropriate buffer (should be natural order anyway)
  } else if (isArray(data)) {
    for (var i = 0; i < data.length; i++) {
      data[i] = _reconstructPacket(data[i], buffers);
    }
  } else if (typeof data === 'object') {
    for (var key in data) {
      data[key] = _reconstructPacket(data[key], buffers);
    }
  }

  return data;
}

/**
 * Asynchronously removes Blobs or Files from data via
 * FileReader's readAsArrayBuffer method. Used before encoding
 * data as msgpack. Calls callback with the blobless data.
 *
 * @param {Object} data
 * @param {Function} callback
 * @api private
 */

exports.removeBlobs = function(data, callback) {
  function _removeBlobs(obj, curKey, containingObject) {
    if (!obj) return obj;

    // convert any blob
    if ((withNativeBlob && obj instanceof Blob) ||
        (withNativeFile && obj instanceof File)) {
      pendingBlobs++;

      // async filereader
      var fileReader = new FileReader();
      fileReader.onload = function() { // this.result == arraybuffer
        if (containingObject) {
          containingObject[curKey] = this.result;
        }
        else {
          bloblessData = this.result;
        }

        // if nothing pending its callback time
        if(! --pendingBlobs) {
          callback(bloblessData);
        }
      };

      fileReader.readAsArrayBuffer(obj); // blob -> arraybuffer
    } else if (isArray(obj)) { // handle array
      for (var i = 0; i < obj.length; i++) {
        _removeBlobs(obj[i], i, obj);
      }
    } else if (typeof obj === 'object' && !isBuf(obj)) { // and object
      for (var key in obj) {
        _removeBlobs(obj[key], key, obj);
      }
    }
  }

  var pendingBlobs = 0;
  var bloblessData = data;
  _removeBlobs(bloblessData);
  if (!pendingBlobs) {
    callback(bloblessData);
  }
};

}).call(this,typeof global !== "undefined" ? global : typeof self !== "undefined" ? self : typeof window !== "undefined" ? window : {})
},{"./is-buffer":44,"isarray":45}],43:[function(require,module,exports){

/**
 * Module dependencies.
 */

var debug = require('debug')('socket.io-parser');
var Emitter = require('component-emitter');
var binary = require('./binary');
var isArray = require('isarray');
var isBuf = require('./is-buffer');

/**
 * Protocol version.
 *
 * @api public
 */

exports.protocol = 4;

/**
 * Packet types.
 *
 * @api public
 */

exports.types = [
  'CONNECT',
  'DISCONNECT',
  'EVENT',
  'ACK',
  'ERROR',
  'BINARY_EVENT',
  'BINARY_ACK'
];

/**
 * Packet type `connect`.
 *
 * @api public
 */

exports.CONNECT = 0;

/**
 * Packet type `disconnect`.
 *
 * @api public
 */

exports.DISCONNECT = 1;

/**
 * Packet type `event`.
 *
 * @api public
 */

exports.EVENT = 2;

/**
 * Packet type `ack`.
 *
 * @api public
 */

exports.ACK = 3;

/**
 * Packet type `error`.
 *
 * @api public
 */

exports.ERROR = 4;

/**
 * Packet type 'binary event'
 *
 * @api public
 */

exports.BINARY_EVENT = 5;

/**
 * Packet type `binary ack`. For acks with binary arguments.
 *
 * @api public
 */

exports.BINARY_ACK = 6;

/**
 * Encoder constructor.
 *
 * @api public
 */

exports.Encoder = Encoder;

/**
 * Decoder constructor.
 *
 * @api public
 */

exports.Decoder = Decoder;

/**
 * A socket.io Encoder instance
 *
 * @api public
 */

function Encoder() {}

var ERROR_PACKET = exports.ERROR + '"encode error"';

/**
 * Encode a packet as a single string if non-binary, or as a
 * buffer sequence, depending on packet type.
 *
 * @param {Object} obj - packet object
 * @param {Function} callback - function to handle encodings (likely engine.write)
 * @return Calls callback with Array of encodings
 * @api public
 */

Encoder.prototype.encode = function(obj, callback){
  debug('encoding packet %j', obj);

  if (exports.BINARY_EVENT === obj.type || exports.BINARY_ACK === obj.type) {
    encodeAsBinary(obj, callback);
  } else {
    var encoding = encodeAsString(obj);
    callback([encoding]);
  }
};

/**
 * Encode packet as string.
 *
 * @param {Object} packet
 * @return {String} encoded
 * @api private
 */

function encodeAsString(obj) {

  // first is type
  var str = '' + obj.type;

  // attachments if we have them
  if (exports.BINARY_EVENT === obj.type || exports.BINARY_ACK === obj.type) {
    str += obj.attachments + '-';
  }

  // if we have a namespace other than `/`
  // we append it followed by a comma `,`
  if (obj.nsp && '/' !== obj.nsp) {
    str += obj.nsp + ',';
  }

  // immediately followed by the id
  if (null != obj.id) {
    str += obj.id;
  }

  // json data
  if (null != obj.data) {
    var payload = tryStringify(obj.data);
    if (payload !== false) {
      str += payload;
    } else {
      return ERROR_PACKET;
    }
  }

  debug('encoded %j as %s', obj, str);
  return str;
}

function tryStringify(str) {
  try {
    return JSON.stringify(str);
  } catch(e){
    return false;
  }
}

/**
 * Encode packet as 'buffer sequence' by removing blobs, and
 * deconstructing packet into object with placeholders and
 * a list of buffers.
 *
 * @param {Object} packet
 * @return {Buffer} encoded
 * @api private
 */

function encodeAsBinary(obj, callback) {

  function writeEncoding(bloblessData) {
    var deconstruction = binary.deconstructPacket(bloblessData);
    var pack = encodeAsString(deconstruction.packet);
    var buffers = deconstruction.buffers;

    buffers.unshift(pack); // add packet info to beginning of data list
    callback(buffers); // write all the buffers
  }

  binary.removeBlobs(obj, writeEncoding);
}

/**
 * A socket.io Decoder instance
 *
 * @return {Object} decoder
 * @api public
 */

function Decoder() {
  this.reconstructor = null;
}

/**
 * Mix in `Emitter` with Decoder.
 */

Emitter(Decoder.prototype);

/**
 * Decodes an ecoded packet string into packet JSON.
 *
 * @param {String} obj - encoded packet
 * @return {Object} packet
 * @api public
 */

Decoder.prototype.add = function(obj) {
  var packet;
  if (typeof obj === 'string') {
    packet = decodeString(obj);
    if (exports.BINARY_EVENT === packet.type || exports.BINARY_ACK === packet.type) { // binary packet's json
      this.reconstructor = new BinaryReconstructor(packet);

      // no attachments, labeled binary but no binary data to follow
      if (this.reconstructor.reconPack.attachments === 0) {
        this.emit('decoded', packet);
      }
    } else { // non-binary full packet
      this.emit('decoded', packet);
    }
  }
  else if (isBuf(obj) || obj.base64) { // raw binary data
    if (!this.reconstructor) {
      throw new Error('got binary data when not reconstructing a packet');
    } else {
      packet = this.reconstructor.takeBinaryData(obj);
      if (packet) { // received final buffer
        this.reconstructor = null;
        this.emit('decoded', packet);
      }
    }
  }
  else {
    throw new Error('Unknown type: ' + obj);
  }
};

/**
 * Decode a packet String (JSON data)
 *
 * @param {String} str
 * @return {Object} packet
 * @api private
 */

function decodeString(str) {
  var i = 0;
  // look up type
  var p = {
    type: Number(str.charAt(0))
  };

  if (null == exports.types[p.type]) {
    return error('unknown packet type ' + p.type);
  }

  // look up attachments if type binary
  if (exports.BINARY_EVENT === p.type || exports.BINARY_ACK === p.type) {
    var buf = '';
    while (str.charAt(++i) !== '-') {
      buf += str.charAt(i);
      if (i == str.length) break;
    }
    if (buf != Number(buf) || str.charAt(i) !== '-') {
      throw new Error('Illegal attachments');
    }
    p.attachments = Number(buf);
  }

  // look up namespace (if any)
  if ('/' === str.charAt(i + 1)) {
    p.nsp = '';
    while (++i) {
      var c = str.charAt(i);
      if (',' === c) break;
      p.nsp += c;
      if (i === str.length) break;
    }
  } else {
    p.nsp = '/';
  }

  // look up id
  var next = str.charAt(i + 1);
  if ('' !== next && Number(next) == next) {
    p.id = '';
    while (++i) {
      var c = str.charAt(i);
      if (null == c || Number(c) != c) {
        --i;
        break;
      }
      p.id += str.charAt(i);
      if (i === str.length) break;
    }
    p.id = Number(p.id);
  }

  // look up json data
  if (str.charAt(++i)) {
    var payload = tryParse(str.substr(i));
    var isPayloadValid = payload !== false && (p.type === exports.ERROR || isArray(payload));
    if (isPayloadValid) {
      p.data = payload;
    } else {
      return error('invalid payload');
    }
  }

  debug('decoded %s as %j', str, p);
  return p;
}

function tryParse(str) {
  try {
    return JSON.parse(str);
  } catch(e){
    return false;
  }
}

/**
 * Deallocates a parser's resources
 *
 * @api public
 */

Decoder.prototype.destroy = function() {
  if (this.reconstructor) {
    this.reconstructor.finishedReconstruction();
  }
};

/**
 * A manager of a binary event's 'buffer sequence'. Should
 * be constructed whenever a packet of type BINARY_EVENT is
 * decoded.
 *
 * @param {Object} packet
 * @return {BinaryReconstructor} initialized reconstructor
 * @api private
 */

function BinaryReconstructor(packet) {
  this.reconPack = packet;
  this.buffers = [];
}

/**
 * Method to be called when binary data received from connection
 * after a BINARY_EVENT packet.
 *
 * @param {Buffer | ArrayBuffer} binData - the raw binary data received
 * @return {null | Object} returns null if more binary data is expected or
 *   a reconstructed packet object if all buffers have been received.
 * @api private
 */

BinaryReconstructor.prototype.takeBinaryData = function(binData) {
  this.buffers.push(binData);
  if (this.buffers.length === this.reconPack.attachments) { // done with buffer list
    var packet = binary.reconstructPacket(this.reconPack, this.buffers);
    this.finishedReconstruction();
    return packet;
  }
  return null;
};

/**
 * Cleans up binary packet reconstruction variables.
 *
 * @api private
 */

BinaryReconstructor.prototype.finishedReconstruction = function() {
  this.reconPack = null;
  this.buffers = [];
};

function error(msg) {
  return {
    type: exports.ERROR,
    data: 'parser error: ' + msg
  };
}

},{"./binary":42,"./is-buffer":44,"component-emitter":10,"debug":12,"isarray":45}],44:[function(require,module,exports){
(function (global){

module.exports = isBuf;

var withNativeBuffer = typeof global.Buffer === 'function' && typeof global.Buffer.isBuffer === 'function';
var withNativeArrayBuffer = typeof global.ArrayBuffer === 'function';

var isView = (function () {
  if (withNativeArrayBuffer && typeof global.ArrayBuffer.isView === 'function') {
    return global.ArrayBuffer.isView;
  } else {
    return function (obj) { return obj.buffer instanceof global.ArrayBuffer; };
  }
})();

/**
 * Returns true if obj is a buffer or an arraybuffer.
 *
 * @api private
 */

function isBuf(obj) {
  return (withNativeBuffer && global.Buffer.isBuffer(obj)) ||
          (withNativeArrayBuffer && (obj instanceof global.ArrayBuffer || isView(obj)));
}

}).call(this,typeof global !== "undefined" ? global : typeof self !== "undefined" ? self : typeof window !== "undefined" ? window : {})
},{}],45:[function(require,module,exports){
arguments[4][27][0].apply(exports,arguments)
},{"dup":27}],46:[function(require,module,exports){
module.exports = toArray

function toArray(list, index) {
    var array = []

    index = index || 0

    for (var i = index || 0; i < list.length; i++) {
        array[i - index] = list[i]
    }

    return array
}

},{}],47:[function(require,module,exports){
//     Underscore.js 1.8.3
//     http://underscorejs.org
//     (c) 2009-2015 Jeremy Ashkenas, DocumentCloud and Investigative Reporters & Editors
//     Underscore may be freely distributed under the MIT license.

(function() {

  // Baseline setup
  // --------------

  // Establish the root object, `window` in the browser, or `exports` on the server.
  var root = this;

  // Save the previous value of the `_` variable.
  var previousUnderscore = root._;

  // Save bytes in the minified (but not gzipped) version:
  var ArrayProto = Array.prototype, ObjProto = Object.prototype, FuncProto = Function.prototype;

  // Create quick reference variables for speed access to core prototypes.
  var
    push             = ArrayProto.push,
    slice            = ArrayProto.slice,
    toString         = ObjProto.toString,
    hasOwnProperty   = ObjProto.hasOwnProperty;

  // All **ECMAScript 5** native function implementations that we hope to use
  // are declared here.
  var
    nativeIsArray      = Array.isArray,
    nativeKeys         = Object.keys,
    nativeBind         = FuncProto.bind,
    nativeCreate       = Object.create;

  // Naked function reference for surrogate-prototype-swapping.
  var Ctor = function(){};

  // Create a safe reference to the Underscore object for use below.
  var _ = function(obj) {
    if (obj instanceof _) return obj;
    if (!(this instanceof _)) return new _(obj);
    this._wrapped = obj;
  };

  // Export the Underscore object for **Node.js**, with
  // backwards-compatibility for the old `require()` API. If we're in
  // the browser, add `_` as a global object.
  if (typeof exports !== 'undefined') {
    if (typeof module !== 'undefined' && module.exports) {
      exports = module.exports = _;
    }
    exports._ = _;
  } else {
    root._ = _;
  }

  // Current version.
  _.VERSION = '1.8.3';

  // Internal function that returns an efficient (for current engines) version
  // of the passed-in callback, to be repeatedly applied in other Underscore
  // functions.
  var optimizeCb = function(func, context, argCount) {
    if (context === void 0) return func;
    switch (argCount == null ? 3 : argCount) {
      case 1: return function(value) {
        return func.call(context, value);
      };
      case 2: return function(value, other) {
        return func.call(context, value, other);
      };
      case 3: return function(value, index, collection) {
        return func.call(context, value, index, collection);
      };
      case 4: return function(accumulator, value, index, collection) {
        return func.call(context, accumulator, value, index, collection);
      };
    }
    return function() {
      return func.apply(context, arguments);
    };
  };

  // A mostly-internal function to generate callbacks that can be applied
  // to each element in a collection, returning the desired result — either
  // identity, an arbitrary callback, a property matcher, or a property accessor.
  var cb = function(value, context, argCount) {
    if (value == null) return _.identity;
    if (_.isFunction(value)) return optimizeCb(value, context, argCount);
    if (_.isObject(value)) return _.matcher(value);
    return _.property(value);
  };
  _.iteratee = function(value, context) {
    return cb(value, context, Infinity);
  };

  // An internal function for creating assigner functions.
  var createAssigner = function(keysFunc, undefinedOnly) {
    return function(obj) {
      var length = arguments.length;
      if (length < 2 || obj == null) return obj;
      for (var index = 1; index < length; index++) {
        var source = arguments[index],
            keys = keysFunc(source),
            l = keys.length;
        for (var i = 0; i < l; i++) {
          var key = keys[i];
          if (!undefinedOnly || obj[key] === void 0) obj[key] = source[key];
        }
      }
      return obj;
    };
  };

  // An internal function for creating a new object that inherits from another.
  var baseCreate = function(prototype) {
    if (!_.isObject(prototype)) return {};
    if (nativeCreate) return nativeCreate(prototype);
    Ctor.prototype = prototype;
    var result = new Ctor;
    Ctor.prototype = null;
    return result;
  };

  var property = function(key) {
    return function(obj) {
      return obj == null ? void 0 : obj[key];
    };
  };

  // Helper for collection methods to determine whether a collection
  // should be iterated as an array or as an object
  // Related: http://people.mozilla.org/~jorendorff/es6-draft.html#sec-tolength
  // Avoids a very nasty iOS 8 JIT bug on ARM-64. #2094
  var MAX_ARRAY_INDEX = Math.pow(2, 53) - 1;
  var getLength = property('length');
  var isArrayLike = function(collection) {
    var length = getLength(collection);
    return typeof length == 'number' && length >= 0 && length <= MAX_ARRAY_INDEX;
  };

  // Collection Functions
  // --------------------

  // The cornerstone, an `each` implementation, aka `forEach`.
  // Handles raw objects in addition to array-likes. Treats all
  // sparse array-likes as if they were dense.
  _.each = _.forEach = function(obj, iteratee, context) {
    iteratee = optimizeCb(iteratee, context);
    var i, length;
    if (isArrayLike(obj)) {
      for (i = 0, length = obj.length; i < length; i++) {
        iteratee(obj[i], i, obj);
      }
    } else {
      var keys = _.keys(obj);
      for (i = 0, length = keys.length; i < length; i++) {
        iteratee(obj[keys[i]], keys[i], obj);
      }
    }
    return obj;
  };

  // Return the results of applying the iteratee to each element.
  _.map = _.collect = function(obj, iteratee, context) {
    iteratee = cb(iteratee, context);
    var keys = !isArrayLike(obj) && _.keys(obj),
        length = (keys || obj).length,
        results = Array(length);
    for (var index = 0; index < length; index++) {
      var currentKey = keys ? keys[index] : index;
      results[index] = iteratee(obj[currentKey], currentKey, obj);
    }
    return results;
  };

  // Create a reducing function iterating left or right.
  function createReduce(dir) {
    // Optimized iterator function as using arguments.length
    // in the main function will deoptimize the, see #1991.
    function iterator(obj, iteratee, memo, keys, index, length) {
      for (; index >= 0 && index < length; index += dir) {
        var currentKey = keys ? keys[index] : index;
        memo = iteratee(memo, obj[currentKey], currentKey, obj);
      }
      return memo;
    }

    return function(obj, iteratee, memo, context) {
      iteratee = optimizeCb(iteratee, context, 4);
      var keys = !isArrayLike(obj) && _.keys(obj),
          length = (keys || obj).length,
          index = dir > 0 ? 0 : length - 1;
      // Determine the initial value if none is provided.
      if (arguments.length < 3) {
        memo = obj[keys ? keys[index] : index];
        index += dir;
      }
      return iterator(obj, iteratee, memo, keys, index, length);
    };
  }

  // **Reduce** builds up a single result from a list of values, aka `inject`,
  // or `foldl`.
  _.reduce = _.foldl = _.inject = createReduce(1);

  // The right-associative version of reduce, also known as `foldr`.
  _.reduceRight = _.foldr = createReduce(-1);

  // Return the first value which passes a truth test. Aliased as `detect`.
  _.find = _.detect = function(obj, predicate, context) {
    var key;
    if (isArrayLike(obj)) {
      key = _.findIndex(obj, predicate, context);
    } else {
      key = _.findKey(obj, predicate, context);
    }
    if (key !== void 0 && key !== -1) return obj[key];
  };

  // Return all the elements that pass a truth test.
  // Aliased as `select`.
  _.filter = _.select = function(obj, predicate, context) {
    var results = [];
    predicate = cb(predicate, context);
    _.each(obj, function(value, index, list) {
      if (predicate(value, index, list)) results.push(value);
    });
    return results;
  };

  // Return all the elements for which a truth test fails.
  _.reject = function(obj, predicate, context) {
    return _.filter(obj, _.negate(cb(predicate)), context);
  };

  // Determine whether all of the elements match a truth test.
  // Aliased as `all`.
  _.every = _.all = function(obj, predicate, context) {
    predicate = cb(predicate, context);
    var keys = !isArrayLike(obj) && _.keys(obj),
        length = (keys || obj).length;
    for (var index = 0; index < length; index++) {
      var currentKey = keys ? keys[index] : index;
      if (!predicate(obj[currentKey], currentKey, obj)) return false;
    }
    return true;
  };

  // Determine if at least one element in the object matches a truth test.
  // Aliased as `any`.
  _.some = _.any = function(obj, predicate, context) {
    predicate = cb(predicate, context);
    var keys = !isArrayLike(obj) && _.keys(obj),
        length = (keys || obj).length;
    for (var index = 0; index < length; index++) {
      var currentKey = keys ? keys[index] : index;
      if (predicate(obj[currentKey], currentKey, obj)) return true;
    }
    return false;
  };

  // Determine if the array or object contains a given item (using `===`).
  // Aliased as `includes` and `include`.
  _.contains = _.includes = _.include = function(obj, item, fromIndex, guard) {
    if (!isArrayLike(obj)) obj = _.values(obj);
    if (typeof fromIndex != 'number' || guard) fromIndex = 0;
    return _.indexOf(obj, item, fromIndex) >= 0;
  };

  // Invoke a method (with arguments) on every item in a collection.
  _.invoke = function(obj, method) {
    var args = slice.call(arguments, 2);
    var isFunc = _.isFunction(method);
    return _.map(obj, function(value) {
      var func = isFunc ? method : value[method];
      return func == null ? func : func.apply(value, args);
    });
  };

  // Convenience version of a common use case of `map`: fetching a property.
  _.pluck = function(obj, key) {
    return _.map(obj, _.property(key));
  };

  // Convenience version of a common use case of `filter`: selecting only objects
  // containing specific `key:value` pairs.
  _.where = function(obj, attrs) {
    return _.filter(obj, _.matcher(attrs));
  };

  // Convenience version of a common use case of `find`: getting the first object
  // containing specific `key:value` pairs.
  _.findWhere = function(obj, attrs) {
    return _.find(obj, _.matcher(attrs));
  };

  // Return the maximum element (or element-based computation).
  _.max = function(obj, iteratee, context) {
    var result = -Infinity, lastComputed = -Infinity,
        value, computed;
    if (iteratee == null && obj != null) {
      obj = isArrayLike(obj) ? obj : _.values(obj);
      for (var i = 0, length = obj.length; i < length; i++) {
        value = obj[i];
        if (value > result) {
          result = value;
        }
      }
    } else {
      iteratee = cb(iteratee, context);
      _.each(obj, function(value, index, list) {
        computed = iteratee(value, index, list);
        if (computed > lastComputed || computed === -Infinity && result === -Infinity) {
          result = value;
          lastComputed = computed;
        }
      });
    }
    return result;
  };

  // Return the minimum element (or element-based computation).
  _.min = function(obj, iteratee, context) {
    var result = Infinity, lastComputed = Infinity,
        value, computed;
    if (iteratee == null && obj != null) {
      obj = isArrayLike(obj) ? obj : _.values(obj);
      for (var i = 0, length = obj.length; i < length; i++) {
        value = obj[i];
        if (value < result) {
          result = value;
        }
      }
    } else {
      iteratee = cb(iteratee, context);
      _.each(obj, function(value, index, list) {
        computed = iteratee(value, index, list);
        if (computed < lastComputed || computed === Infinity && result === Infinity) {
          result = value;
          lastComputed = computed;
        }
      });
    }
    return result;
  };

  // Shuffle a collection, using the modern version of the
  // [Fisher-Yates shuffle](http://en.wikipedia.org/wiki/Fisher–Yates_shuffle).
  _.shuffle = function(obj) {
    var set = isArrayLike(obj) ? obj : _.values(obj);
    var length = set.length;
    var shuffled = Array(length);
    for (var index = 0, rand; index < length; index++) {
      rand = _.random(0, index);
      if (rand !== index) shuffled[index] = shuffled[rand];
      shuffled[rand] = set[index];
    }
    return shuffled;
  };

  // Sample **n** random values from a collection.
  // If **n** is not specified, returns a single random element.
  // The internal `guard` argument allows it to work with `map`.
  _.sample = function(obj, n, guard) {
    if (n == null || guard) {
      if (!isArrayLike(obj)) obj = _.values(obj);
      return obj[_.random(obj.length - 1)];
    }
    return _.shuffle(obj).slice(0, Math.max(0, n));
  };

  // Sort the object's values by a criterion produced by an iteratee.
  _.sortBy = function(obj, iteratee, context) {
    iteratee = cb(iteratee, context);
    return _.pluck(_.map(obj, function(value, index, list) {
      return {
        value: value,
        index: index,
        criteria: iteratee(value, index, list)
      };
    }).sort(function(left, right) {
      var a = left.criteria;
      var b = right.criteria;
      if (a !== b) {
        if (a > b || a === void 0) return 1;
        if (a < b || b === void 0) return -1;
      }
      return left.index - right.index;
    }), 'value');
  };

  // An internal function used for aggregate "group by" operations.
  var group = function(behavior) {
    return function(obj, iteratee, context) {
      var result = {};
      iteratee = cb(iteratee, context);
      _.each(obj, function(value, index) {
        var key = iteratee(value, index, obj);
        behavior(result, value, key);
      });
      return result;
    };
  };

  // Groups the object's values by a criterion. Pass either a string attribute
  // to group by, or a function that returns the criterion.
  _.groupBy = group(function(result, value, key) {
    if (_.has(result, key)) result[key].push(value); else result[key] = [value];
  });

  // Indexes the object's values by a criterion, similar to `groupBy`, but for
  // when you know that your index values will be unique.
  _.indexBy = group(function(result, value, key) {
    result[key] = value;
  });

  // Counts instances of an object that group by a certain criterion. Pass
  // either a string attribute to count by, or a function that returns the
  // criterion.
  _.countBy = group(function(result, value, key) {
    if (_.has(result, key)) result[key]++; else result[key] = 1;
  });

  // Safely create a real, live array from anything iterable.
  _.toArray = function(obj) {
    if (!obj) return [];
    if (_.isArray(obj)) return slice.call(obj);
    if (isArrayLike(obj)) return _.map(obj, _.identity);
    return _.values(obj);
  };

  // Return the number of elements in an object.
  _.size = function(obj) {
    if (obj == null) return 0;
    return isArrayLike(obj) ? obj.length : _.keys(obj).length;
  };

  // Split a collection into two arrays: one whose elements all satisfy the given
  // predicate, and one whose elements all do not satisfy the predicate.
  _.partition = function(obj, predicate, context) {
    predicate = cb(predicate, context);
    var pass = [], fail = [];
    _.each(obj, function(value, key, obj) {
      (predicate(value, key, obj) ? pass : fail).push(value);
    });
    return [pass, fail];
  };

  // Array Functions
  // ---------------

  // Get the first element of an array. Passing **n** will return the first N
  // values in the array. Aliased as `head` and `take`. The **guard** check
  // allows it to work with `_.map`.
  _.first = _.head = _.take = function(array, n, guard) {
    if (array == null) return void 0;
    if (n == null || guard) return array[0];
    return _.initial(array, array.length - n);
  };

  // Returns everything but the last entry of the array. Especially useful on
  // the arguments object. Passing **n** will return all the values in
  // the array, excluding the last N.
  _.initial = function(array, n, guard) {
    return slice.call(array, 0, Math.max(0, array.length - (n == null || guard ? 1 : n)));
  };

  // Get the last element of an array. Passing **n** will return the last N
  // values in the array.
  _.last = function(array, n, guard) {
    if (array == null) return void 0;
    if (n == null || guard) return array[array.length - 1];
    return _.rest(array, Math.max(0, array.length - n));
  };

  // Returns everything but the first entry of the array. Aliased as `tail` and `drop`.
  // Especially useful on the arguments object. Passing an **n** will return
  // the rest N values in the array.
  _.rest = _.tail = _.drop = function(array, n, guard) {
    return slice.call(array, n == null || guard ? 1 : n);
  };

  // Trim out all falsy values from an array.
  _.compact = function(array) {
    return _.filter(array, _.identity);
  };

  // Internal implementation of a recursive `flatten` function.
  var flatten = function(input, shallow, strict, startIndex) {
    var output = [], idx = 0;
    for (var i = startIndex || 0, length = getLength(input); i < length; i++) {
      var value = input[i];
      if (isArrayLike(value) && (_.isArray(value) || _.isArguments(value))) {
        //flatten current level of array or arguments object
        if (!shallow) value = flatten(value, shallow, strict);
        var j = 0, len = value.length;
        output.length += len;
        while (j < len) {
          output[idx++] = value[j++];
        }
      } else if (!strict) {
        output[idx++] = value;
      }
    }
    return output;
  };

  // Flatten out an array, either recursively (by default), or just one level.
  _.flatten = function(array, shallow) {
    return flatten(array, shallow, false);
  };

  // Return a version of the array that does not contain the specified value(s).
  _.without = function(array) {
    return _.difference(array, slice.call(arguments, 1));
  };

  // Produce a duplicate-free version of the array. If the array has already
  // been sorted, you have the option of using a faster algorithm.
  // Aliased as `unique`.
  _.uniq = _.unique = function(array, isSorted, iteratee, context) {
    if (!_.isBoolean(isSorted)) {
      context = iteratee;
      iteratee = isSorted;
      isSorted = false;
    }
    if (iteratee != null) iteratee = cb(iteratee, context);
    var result = [];
    var seen = [];
    for (var i = 0, length = getLength(array); i < length; i++) {
      var value = array[i],
          computed = iteratee ? iteratee(value, i, array) : value;
      if (isSorted) {
        if (!i || seen !== computed) result.push(value);
        seen = computed;
      } else if (iteratee) {
        if (!_.contains(seen, computed)) {
          seen.push(computed);
          result.push(value);
        }
      } else if (!_.contains(result, value)) {
        result.push(value);
      }
    }
    return result;
  };

  // Produce an array that contains the union: each distinct element from all of
  // the passed-in arrays.
  _.union = function() {
    return _.uniq(flatten(arguments, true, true));
  };

  // Produce an array that contains every item shared between all the
  // passed-in arrays.
  _.intersection = function(array) {
    var result = [];
    var argsLength = arguments.length;
    for (var i = 0, length = getLength(array); i < length; i++) {
      var item = array[i];
      if (_.contains(result, item)) continue;
      for (var j = 1; j < argsLength; j++) {
        if (!_.contains(arguments[j], item)) break;
      }
      if (j === argsLength) result.push(item);
    }
    return result;
  };

  // Take the difference between one array and a number of other arrays.
  // Only the elements present in just the first array will remain.
  _.difference = function(array) {
    var rest = flatten(arguments, true, true, 1);
    return _.filter(array, function(value){
      return !_.contains(rest, value);
    });
  };

  // Zip together multiple lists into a single array -- elements that share
  // an index go together.
  _.zip = function() {
    return _.unzip(arguments);
  };

  // Complement of _.zip. Unzip accepts an array of arrays and groups
  // each array's elements on shared indices
  _.unzip = function(array) {
    var length = array && _.max(array, getLength).length || 0;
    var result = Array(length);

    for (var index = 0; index < length; index++) {
      result[index] = _.pluck(array, index);
    }
    return result;
  };

  // Converts lists into objects. Pass either a single array of `[key, value]`
  // pairs, or two parallel arrays of the same length -- one of keys, and one of
  // the corresponding values.
  _.object = function(list, values) {
    var result = {};
    for (var i = 0, length = getLength(list); i < length; i++) {
      if (values) {
        result[list[i]] = values[i];
      } else {
        result[list[i][0]] = list[i][1];
      }
    }
    return result;
  };

  // Generator function to create the findIndex and findLastIndex functions
  function createPredicateIndexFinder(dir) {
    return function(array, predicate, context) {
      predicate = cb(predicate, context);
      var length = getLength(array);
      var index = dir > 0 ? 0 : length - 1;
      for (; index >= 0 && index < length; index += dir) {
        if (predicate(array[index], index, array)) return index;
      }
      return -1;
    };
  }

  // Returns the first index on an array-like that passes a predicate test
  _.findIndex = createPredicateIndexFinder(1);
  _.findLastIndex = createPredicateIndexFinder(-1);

  // Use a comparator function to figure out the smallest index at which
  // an object should be inserted so as to maintain order. Uses binary search.
  _.sortedIndex = function(array, obj, iteratee, context) {
    iteratee = cb(iteratee, context, 1);
    var value = iteratee(obj);
    var low = 0, high = getLength(array);
    while (low < high) {
      var mid = Math.floor((low + high) / 2);
      if (iteratee(array[mid]) < value) low = mid + 1; else high = mid;
    }
    return low;
  };

  // Generator function to create the indexOf and lastIndexOf functions
  function createIndexFinder(dir, predicateFind, sortedIndex) {
    return function(array, item, idx) {
      var i = 0, length = getLength(array);
      if (typeof idx == 'number') {
        if (dir > 0) {
            i = idx >= 0 ? idx : Math.max(idx + length, i);
        } else {
            length = idx >= 0 ? Math.min(idx + 1, length) : idx + length + 1;
        }
      } else if (sortedIndex && idx && length) {
        idx = sortedIndex(array, item);
        return array[idx] === item ? idx : -1;
      }
      if (item !== item) {
        idx = predicateFind(slice.call(array, i, length), _.isNaN);
        return idx >= 0 ? idx + i : -1;
      }
      for (idx = dir > 0 ? i : length - 1; idx >= 0 && idx < length; idx += dir) {
        if (array[idx] === item) return idx;
      }
      return -1;
    };
  }

  // Return the position of the first occurrence of an item in an array,
  // or -1 if the item is not included in the array.
  // If the array is large and already in sort order, pass `true`
  // for **isSorted** to use binary search.
  _.indexOf = createIndexFinder(1, _.findIndex, _.sortedIndex);
  _.lastIndexOf = createIndexFinder(-1, _.findLastIndex);

  // Generate an integer Array containing an arithmetic progression. A port of
  // the native Python `range()` function. See
  // [the Python documentation](http://docs.python.org/library/functions.html#range).
  _.range = function(start, stop, step) {
    if (stop == null) {
      stop = start || 0;
      start = 0;
    }
    step = step || 1;

    var length = Math.max(Math.ceil((stop - start) / step), 0);
    var range = Array(length);

    for (var idx = 0; idx < length; idx++, start += step) {
      range[idx] = start;
    }

    return range;
  };

  // Function (ahem) Functions
  // ------------------

  // Determines whether to execute a function as a constructor
  // or a normal function with the provided arguments
  var executeBound = function(sourceFunc, boundFunc, context, callingContext, args) {
    if (!(callingContext instanceof boundFunc)) return sourceFunc.apply(context, args);
    var self = baseCreate(sourceFunc.prototype);
    var result = sourceFunc.apply(self, args);
    if (_.isObject(result)) return result;
    return self;
  };

  // Create a function bound to a given object (assigning `this`, and arguments,
  // optionally). Delegates to **ECMAScript 5**'s native `Function.bind` if
  // available.
  _.bind = function(func, context) {
    if (nativeBind && func.bind === nativeBind) return nativeBind.apply(func, slice.call(arguments, 1));
    if (!_.isFunction(func)) throw new TypeError('Bind must be called on a function');
    var args = slice.call(arguments, 2);
    var bound = function() {
      return executeBound(func, bound, context, this, args.concat(slice.call(arguments)));
    };
    return bound;
  };

  // Partially apply a function by creating a version that has had some of its
  // arguments pre-filled, without changing its dynamic `this` context. _ acts
  // as a placeholder, allowing any combination of arguments to be pre-filled.
  _.partial = function(func) {
    var boundArgs = slice.call(arguments, 1);
    var bound = function() {
      var position = 0, length = boundArgs.length;
      var args = Array(length);
      for (var i = 0; i < length; i++) {
        args[i] = boundArgs[i] === _ ? arguments[position++] : boundArgs[i];
      }
      while (position < arguments.length) args.push(arguments[position++]);
      return executeBound(func, bound, this, this, args);
    };
    return bound;
  };

  // Bind a number of an object's methods to that object. Remaining arguments
  // are the method names to be bound. Useful for ensuring that all callbacks
  // defined on an object belong to it.
  _.bindAll = function(obj) {
    var i, length = arguments.length, key;
    if (length <= 1) throw new Error('bindAll must be passed function names');
    for (i = 1; i < length; i++) {
      key = arguments[i];
      obj[key] = _.bind(obj[key], obj);
    }
    return obj;
  };

  // Memoize an expensive function by storing its results.
  _.memoize = function(func, hasher) {
    var memoize = function(key) {
      var cache = memoize.cache;
      var address = '' + (hasher ? hasher.apply(this, arguments) : key);
      if (!_.has(cache, address)) cache[address] = func.apply(this, arguments);
      return cache[address];
    };
    memoize.cache = {};
    return memoize;
  };

  // Delays a function for the given number of milliseconds, and then calls
  // it with the arguments supplied.
  _.delay = function(func, wait) {
    var args = slice.call(arguments, 2);
    return setTimeout(function(){
      return func.apply(null, args);
    }, wait);
  };

  // Defers a function, scheduling it to run after the current call stack has
  // cleared.
  _.defer = _.partial(_.delay, _, 1);

  // Returns a function, that, when invoked, will only be triggered at most once
  // during a given window of time. Normally, the throttled function will run
  // as much as it can, without ever going more than once per `wait` duration;
  // but if you'd like to disable the execution on the leading edge, pass
  // `{leading: false}`. To disable execution on the trailing edge, ditto.
  _.throttle = function(func, wait, options) {
    var context, args, result;
    var timeout = null;
    var previous = 0;
    if (!options) options = {};
    var later = function() {
      previous = options.leading === false ? 0 : _.now();
      timeout = null;
      result = func.apply(context, args);
      if (!timeout) context = args = null;
    };
    return function() {
      var now = _.now();
      if (!previous && options.leading === false) previous = now;
      var remaining = wait - (now - previous);
      context = this;
      args = arguments;
      if (remaining <= 0 || remaining > wait) {
        if (timeout) {
          clearTimeout(timeout);
          timeout = null;
        }
        previous = now;
        result = func.apply(context, args);
        if (!timeout) context = args = null;
      } else if (!timeout && options.trailing !== false) {
        timeout = setTimeout(later, remaining);
      }
      return result;
    };
  };

  // Returns a function, that, as long as it continues to be invoked, will not
  // be triggered. The function will be called after it stops being called for
  // N milliseconds. If `immediate` is passed, trigger the function on the
  // leading edge, instead of the trailing.
  _.debounce = function(func, wait, immediate) {
    var timeout, args, context, timestamp, result;

    var later = function() {
      var last = _.now() - timestamp;

      if (last < wait && last >= 0) {
        timeout = setTimeout(later, wait - last);
      } else {
        timeout = null;
        if (!immediate) {
          result = func.apply(context, args);
          if (!timeout) context = args = null;
        }
      }
    };

    return function() {
      context = this;
      args = arguments;
      timestamp = _.now();
      var callNow = immediate && !timeout;
      if (!timeout) timeout = setTimeout(later, wait);
      if (callNow) {
        result = func.apply(context, args);
        context = args = null;
      }

      return result;
    };
  };

  // Returns the first function passed as an argument to the second,
  // allowing you to adjust arguments, run code before and after, and
  // conditionally execute the original function.
  _.wrap = function(func, wrapper) {
    return _.partial(wrapper, func);
  };

  // Returns a negated version of the passed-in predicate.
  _.negate = function(predicate) {
    return function() {
      return !predicate.apply(this, arguments);
    };
  };

  // Returns a function that is the composition of a list of functions, each
  // consuming the return value of the function that follows.
  _.compose = function() {
    var args = arguments;
    var start = args.length - 1;
    return function() {
      var i = start;
      var result = args[start].apply(this, arguments);
      while (i--) result = args[i].call(this, result);
      return result;
    };
  };

  // Returns a function that will only be executed on and after the Nth call.
  _.after = function(times, func) {
    return function() {
      if (--times < 1) {
        return func.apply(this, arguments);
      }
    };
  };

  // Returns a function that will only be executed up to (but not including) the Nth call.
  _.before = function(times, func) {
    var memo;
    return function() {
      if (--times > 0) {
        memo = func.apply(this, arguments);
      }
      if (times <= 1) func = null;
      return memo;
    };
  };

  // Returns a function that will be executed at most one time, no matter how
  // often you call it. Useful for lazy initialization.
  _.once = _.partial(_.before, 2);

  // Object Functions
  // ----------------

  // Keys in IE < 9 that won't be iterated by `for key in ...` and thus missed.
  var hasEnumBug = !{toString: null}.propertyIsEnumerable('toString');
  var nonEnumerableProps = ['valueOf', 'isPrototypeOf', 'toString',
                      'propertyIsEnumerable', 'hasOwnProperty', 'toLocaleString'];

  function collectNonEnumProps(obj, keys) {
    var nonEnumIdx = nonEnumerableProps.length;
    var constructor = obj.constructor;
    var proto = (_.isFunction(constructor) && constructor.prototype) || ObjProto;

    // Constructor is a special case.
    var prop = 'constructor';
    if (_.has(obj, prop) && !_.contains(keys, prop)) keys.push(prop);

    while (nonEnumIdx--) {
      prop = nonEnumerableProps[nonEnumIdx];
      if (prop in obj && obj[prop] !== proto[prop] && !_.contains(keys, prop)) {
        keys.push(prop);
      }
    }
  }

  // Retrieve the names of an object's own properties.
  // Delegates to **ECMAScript 5**'s native `Object.keys`
  _.keys = function(obj) {
    if (!_.isObject(obj)) return [];
    if (nativeKeys) return nativeKeys(obj);
    var keys = [];
    for (var key in obj) if (_.has(obj, key)) keys.push(key);
    // Ahem, IE < 9.
    if (hasEnumBug) collectNonEnumProps(obj, keys);
    return keys;
  };

  // Retrieve all the property names of an object.
  _.allKeys = function(obj) {
    if (!_.isObject(obj)) return [];
    var keys = [];
    for (var key in obj) keys.push(key);
    // Ahem, IE < 9.
    if (hasEnumBug) collectNonEnumProps(obj, keys);
    return keys;
  };

  // Retrieve the values of an object's properties.
  _.values = function(obj) {
    var keys = _.keys(obj);
    var length = keys.length;
    var values = Array(length);
    for (var i = 0; i < length; i++) {
      values[i] = obj[keys[i]];
    }
    return values;
  };

  // Returns the results of applying the iteratee to each element of the object
  // In contrast to _.map it returns an object
  _.mapObject = function(obj, iteratee, context) {
    iteratee = cb(iteratee, context);
    var keys =  _.keys(obj),
          length = keys.length,
          results = {},
          currentKey;
      for (var index = 0; index < length; index++) {
        currentKey = keys[index];
        results[currentKey] = iteratee(obj[currentKey], currentKey, obj);
      }
      return results;
  };

  // Convert an object into a list of `[key, value]` pairs.
  _.pairs = function(obj) {
    var keys = _.keys(obj);
    var length = keys.length;
    var pairs = Array(length);
    for (var i = 0; i < length; i++) {
      pairs[i] = [keys[i], obj[keys[i]]];
    }
    return pairs;
  };

  // Invert the keys and values of an object. The values must be serializable.
  _.invert = function(obj) {
    var result = {};
    var keys = _.keys(obj);
    for (var i = 0, length = keys.length; i < length; i++) {
      result[obj[keys[i]]] = keys[i];
    }
    return result;
  };

  // Return a sorted list of the function names available on the object.
  // Aliased as `methods`
  _.functions = _.methods = function(obj) {
    var names = [];
    for (var key in obj) {
      if (_.isFunction(obj[key])) names.push(key);
    }
    return names.sort();
  };

  // Extend a given object with all the properties in passed-in object(s).
  _.extend = createAssigner(_.allKeys);

  // Assigns a given object with all the own properties in the passed-in object(s)
  // (https://developer.mozilla.org/docs/Web/JavaScript/Reference/Global_Objects/Object/assign)
  _.extendOwn = _.assign = createAssigner(_.keys);

  // Returns the first key on an object that passes a predicate test
  _.findKey = function(obj, predicate, context) {
    predicate = cb(predicate, context);
    var keys = _.keys(obj), key;
    for (var i = 0, length = keys.length; i < length; i++) {
      key = keys[i];
      if (predicate(obj[key], key, obj)) return key;
    }
  };

  // Return a copy of the object only containing the whitelisted properties.
  _.pick = function(object, oiteratee, context) {
    var result = {}, obj = object, iteratee, keys;
    if (obj == null) return result;
    if (_.isFunction(oiteratee)) {
      keys = _.allKeys(obj);
      iteratee = optimizeCb(oiteratee, context);
    } else {
      keys = flatten(arguments, false, false, 1);
      iteratee = function(value, key, obj) { return key in obj; };
      obj = Object(obj);
    }
    for (var i = 0, length = keys.length; i < length; i++) {
      var key = keys[i];
      var value = obj[key];
      if (iteratee(value, key, obj)) result[key] = value;
    }
    return result;
  };

   // Return a copy of the object without the blacklisted properties.
  _.omit = function(obj, iteratee, context) {
    if (_.isFunction(iteratee)) {
      iteratee = _.negate(iteratee);
    } else {
      var keys = _.map(flatten(arguments, false, false, 1), String);
      iteratee = function(value, key) {
        return !_.contains(keys, key);
      };
    }
    return _.pick(obj, iteratee, context);
  };

  // Fill in a given object with default properties.
  _.defaults = createAssigner(_.allKeys, true);

  // Creates an object that inherits from the given prototype object.
  // If additional properties are provided then they will be added to the
  // created object.
  _.create = function(prototype, props) {
    var result = baseCreate(prototype);
    if (props) _.extendOwn(result, props);
    return result;
  };

  // Create a (shallow-cloned) duplicate of an object.
  _.clone = function(obj) {
    if (!_.isObject(obj)) return obj;
    return _.isArray(obj) ? obj.slice() : _.extend({}, obj);
  };

  // Invokes interceptor with the obj, and then returns obj.
  // The primary purpose of this method is to "tap into" a method chain, in
  // order to perform operations on intermediate results within the chain.
  _.tap = function(obj, interceptor) {
    interceptor(obj);
    return obj;
  };

  // Returns whether an object has a given set of `key:value` pairs.
  _.isMatch = function(object, attrs) {
    var keys = _.keys(attrs), length = keys.length;
    if (object == null) return !length;
    var obj = Object(object);
    for (var i = 0; i < length; i++) {
      var key = keys[i];
      if (attrs[key] !== obj[key] || !(key in obj)) return false;
    }
    return true;
  };


  // Internal recursive comparison function for `isEqual`.
  var eq = function(a, b, aStack, bStack) {
    // Identical objects are equal. `0 === -0`, but they aren't identical.
    // See the [Harmony `egal` proposal](http://wiki.ecmascript.org/doku.php?id=harmony:egal).
    if (a === b) return a !== 0 || 1 / a === 1 / b;
    // A strict comparison is necessary because `null == undefined`.
    if (a == null || b == null) return a === b;
    // Unwrap any wrapped objects.
    if (a instanceof _) a = a._wrapped;
    if (b instanceof _) b = b._wrapped;
    // Compare `[[Class]]` names.
    var className = toString.call(a);
    if (className !== toString.call(b)) return false;
    switch (className) {
      // Strings, numbers, regular expressions, dates, and booleans are compared by value.
      case '[object RegExp]':
      // RegExps are coerced to strings for comparison (Note: '' + /a/i === '/a/i')
      case '[object String]':
        // Primitives and their corresponding object wrappers are equivalent; thus, `"5"` is
        // equivalent to `new String("5")`.
        return '' + a === '' + b;
      case '[object Number]':
        // `NaN`s are equivalent, but non-reflexive.
        // Object(NaN) is equivalent to NaN
        if (+a !== +a) return +b !== +b;
        // An `egal` comparison is performed for other numeric values.
        return +a === 0 ? 1 / +a === 1 / b : +a === +b;
      case '[object Date]':
      case '[object Boolean]':
        // Coerce dates and booleans to numeric primitive values. Dates are compared by their
        // millisecond representations. Note that invalid dates with millisecond representations
        // of `NaN` are not equivalent.
        return +a === +b;
    }

    var areArrays = className === '[object Array]';
    if (!areArrays) {
      if (typeof a != 'object' || typeof b != 'object') return false;

      // Objects with different constructors are not equivalent, but `Object`s or `Array`s
      // from different frames are.
      var aCtor = a.constructor, bCtor = b.constructor;
      if (aCtor !== bCtor && !(_.isFunction(aCtor) && aCtor instanceof aCtor &&
                               _.isFunction(bCtor) && bCtor instanceof bCtor)
                          && ('constructor' in a && 'constructor' in b)) {
        return false;
      }
    }
    // Assume equality for cyclic structures. The algorithm for detecting cyclic
    // structures is adapted from ES 5.1 section 15.12.3, abstract operation `JO`.

    // Initializing stack of traversed objects.
    // It's done here since we only need them for objects and arrays comparison.
    aStack = aStack || [];
    bStack = bStack || [];
    var length = aStack.length;
    while (length--) {
      // Linear search. Performance is inversely proportional to the number of
      // unique nested structures.
      if (aStack[length] === a) return bStack[length] === b;
    }

    // Add the first object to the stack of traversed objects.
    aStack.push(a);
    bStack.push(b);

    // Recursively compare objects and arrays.
    if (areArrays) {
      // Compare array lengths to determine if a deep comparison is necessary.
      length = a.length;
      if (length !== b.length) return false;
      // Deep compare the contents, ignoring non-numeric properties.
      while (length--) {
        if (!eq(a[length], b[length], aStack, bStack)) return false;
      }
    } else {
      // Deep compare objects.
      var keys = _.keys(a), key;
      length = keys.length;
      // Ensure that both objects contain the same number of properties before comparing deep equality.
      if (_.keys(b).length !== length) return false;
      while (length--) {
        // Deep compare each member
        key = keys[length];
        if (!(_.has(b, key) && eq(a[key], b[key], aStack, bStack))) return false;
      }
    }
    // Remove the first object from the stack of traversed objects.
    aStack.pop();
    bStack.pop();
    return true;
  };

  // Perform a deep comparison to check if two objects are equal.
  _.isEqual = function(a, b) {
    return eq(a, b);
  };

  // Is a given array, string, or object empty?
  // An "empty" object has no enumerable own-properties.
  _.isEmpty = function(obj) {
    if (obj == null) return true;
    if (isArrayLike(obj) && (_.isArray(obj) || _.isString(obj) || _.isArguments(obj))) return obj.length === 0;
    return _.keys(obj).length === 0;
  };

  // Is a given value a DOM element?
  _.isElement = function(obj) {
    return !!(obj && obj.nodeType === 1);
  };

  // Is a given value an array?
  // Delegates to ECMA5's native Array.isArray
  _.isArray = nativeIsArray || function(obj) {
    return toString.call(obj) === '[object Array]';
  };

  // Is a given variable an object?
  _.isObject = function(obj) {
    var type = typeof obj;
    return type === 'function' || type === 'object' && !!obj;
  };

  // Add some isType methods: isArguments, isFunction, isString, isNumber, isDate, isRegExp, isError.
  _.each(['Arguments', 'Function', 'String', 'Number', 'Date', 'RegExp', 'Error'], function(name) {
    _['is' + name] = function(obj) {
      return toString.call(obj) === '[object ' + name + ']';
    };
  });

  // Define a fallback version of the method in browsers (ahem, IE < 9), where
  // there isn't any inspectable "Arguments" type.
  if (!_.isArguments(arguments)) {
    _.isArguments = function(obj) {
      return _.has(obj, 'callee');
    };
  }

  // Optimize `isFunction` if appropriate. Work around some typeof bugs in old v8,
  // IE 11 (#1621), and in Safari 8 (#1929).
  if (typeof /./ != 'function' && typeof Int8Array != 'object') {
    _.isFunction = function(obj) {
      return typeof obj == 'function' || false;
    };
  }

  // Is a given object a finite number?
  _.isFinite = function(obj) {
    return isFinite(obj) && !isNaN(parseFloat(obj));
  };

  // Is the given value `NaN`? (NaN is the only number which does not equal itself).
  _.isNaN = function(obj) {
    return _.isNumber(obj) && obj !== +obj;
  };

  // Is a given value a boolean?
  _.isBoolean = function(obj) {
    return obj === true || obj === false || toString.call(obj) === '[object Boolean]';
  };

  // Is a given value equal to null?
  _.isNull = function(obj) {
    return obj === null;
  };

  // Is a given variable undefined?
  _.isUndefined = function(obj) {
    return obj === void 0;
  };

  // Shortcut function for checking if an object has a given property directly
  // on itself (in other words, not on a prototype).
  _.has = function(obj, key) {
    return obj != null && hasOwnProperty.call(obj, key);
  };

  // Utility Functions
  // -----------------

  // Run Underscore.js in *noConflict* mode, returning the `_` variable to its
  // previous owner. Returns a reference to the Underscore object.
  _.noConflict = function() {
    root._ = previousUnderscore;
    return this;
  };

  // Keep the identity function around for default iteratees.
  _.identity = function(value) {
    return value;
  };

  // Predicate-generating functions. Often useful outside of Underscore.
  _.constant = function(value) {
    return function() {
      return value;
    };
  };

  _.noop = function(){};

  _.property = property;

  // Generates a function for a given object that returns a given property.
  _.propertyOf = function(obj) {
    return obj == null ? function(){} : function(key) {
      return obj[key];
    };
  };

  // Returns a predicate for checking whether an object has a given set of
  // `key:value` pairs.
  _.matcher = _.matches = function(attrs) {
    attrs = _.extendOwn({}, attrs);
    return function(obj) {
      return _.isMatch(obj, attrs);
    };
  };

  // Run a function **n** times.
  _.times = function(n, iteratee, context) {
    var accum = Array(Math.max(0, n));
    iteratee = optimizeCb(iteratee, context, 1);
    for (var i = 0; i < n; i++) accum[i] = iteratee(i);
    return accum;
  };

  // Return a random integer between min and max (inclusive).
  _.random = function(min, max) {
    if (max == null) {
      max = min;
      min = 0;
    }
    return min + Math.floor(Math.random() * (max - min + 1));
  };

  // A (possibly faster) way to get the current timestamp as an integer.
  _.now = Date.now || function() {
    return new Date().getTime();
  };

   // List of HTML entities for escaping.
  var escapeMap = {
    '&': '&amp;',
    '<': '&lt;',
    '>': '&gt;',
    '"': '&quot;',
    "'": '&#x27;',
    '`': '&#x60;'
  };
  var unescapeMap = _.invert(escapeMap);

  // Functions for escaping and unescaping strings to/from HTML interpolation.
  var createEscaper = function(map) {
    var escaper = function(match) {
      return map[match];
    };
    // Regexes for identifying a key that needs to be escaped
    var source = '(?:' + _.keys(map).join('|') + ')';
    var testRegexp = RegExp(source);
    var replaceRegexp = RegExp(source, 'g');
    return function(string) {
      string = string == null ? '' : '' + string;
      return testRegexp.test(string) ? string.replace(replaceRegexp, escaper) : string;
    };
  };
  _.escape = createEscaper(escapeMap);
  _.unescape = createEscaper(unescapeMap);

  // If the value of the named `property` is a function then invoke it with the
  // `object` as context; otherwise, return it.
  _.result = function(object, property, fallback) {
    var value = object == null ? void 0 : object[property];
    if (value === void 0) {
      value = fallback;
    }
    return _.isFunction(value) ? value.call(object) : value;
  };

  // Generate a unique integer id (unique within the entire client session).
  // Useful for temporary DOM ids.
  var idCounter = 0;
  _.uniqueId = function(prefix) {
    var id = ++idCounter + '';
    return prefix ? prefix + id : id;
  };

  // By default, Underscore uses ERB-style template delimiters, change the
  // following template settings to use alternative delimiters.
  _.templateSettings = {
    evaluate    : /<%([\s\S]+?)%>/g,
    interpolate : /<%=([\s\S]+?)%>/g,
    escape      : /<%-([\s\S]+?)%>/g
  };

  // When customizing `templateSettings`, if you don't want to define an
  // interpolation, evaluation or escaping regex, we need one that is
  // guaranteed not to match.
  var noMatch = /(.)^/;

  // Certain characters need to be escaped so that they can be put into a
  // string literal.
  var escapes = {
    "'":      "'",
    '\\':     '\\',
    '\r':     'r',
    '\n':     'n',
    '\u2028': 'u2028',
    '\u2029': 'u2029'
  };

  var escaper = /\\|'|\r|\n|\u2028|\u2029/g;

  var escapeChar = function(match) {
    return '\\' + escapes[match];
  };

  // JavaScript micro-templating, similar to John Resig's implementation.
  // Underscore templating handles arbitrary delimiters, preserves whitespace,
  // and correctly escapes quotes within interpolated code.
  // NB: `oldSettings` only exists for backwards compatibility.
  _.template = function(text, settings, oldSettings) {
    if (!settings && oldSettings) settings = oldSettings;
    settings = _.defaults({}, settings, _.templateSettings);

    // Combine delimiters into one regular expression via alternation.
    var matcher = RegExp([
      (settings.escape || noMatch).source,
      (settings.interpolate || noMatch).source,
      (settings.evaluate || noMatch).source
    ].join('|') + '|$', 'g');

    // Compile the template source, escaping string literals appropriately.
    var index = 0;
    var source = "__p+='";
    text.replace(matcher, function(match, escape, interpolate, evaluate, offset) {
      source += text.slice(index, offset).replace(escaper, escapeChar);
      index = offset + match.length;

      if (escape) {
        source += "'+\n((__t=(" + escape + "))==null?'':_.escape(__t))+\n'";
      } else if (interpolate) {
        source += "'+\n((__t=(" + interpolate + "))==null?'':__t)+\n'";
      } else if (evaluate) {
        source += "';\n" + evaluate + "\n__p+='";
      }

      // Adobe VMs need the match returned to produce the correct offest.
      return match;
    });
    source += "';\n";

    // If a variable is not specified, place data values in local scope.
    if (!settings.variable) source = 'with(obj||{}){\n' + source + '}\n';

    source = "var __t,__p='',__j=Array.prototype.join," +
      "print=function(){__p+=__j.call(arguments,'');};\n" +
      source + 'return __p;\n';

    try {
      var render = new Function(settings.variable || 'obj', '_', source);
    } catch (e) {
      e.source = source;
      throw e;
    }

    var template = function(data) {
      return render.call(this, data, _);
    };

    // Provide the compiled source as a convenience for precompilation.
    var argument = settings.variable || 'obj';
    template.source = 'function(' + argument + '){\n' + source + '}';

    return template;
  };

  // Add a "chain" function. Start chaining a wrapped Underscore object.
  _.chain = function(obj) {
    var instance = _(obj);
    instance._chain = true;
    return instance;
  };

  // OOP
  // ---------------
  // If Underscore is called as a function, it returns a wrapped object that
  // can be used OO-style. This wrapper holds altered versions of all the
  // underscore functions. Wrapped objects may be chained.

  // Helper function to continue chaining intermediate results.
  var result = function(instance, obj) {
    return instance._chain ? _(obj).chain() : obj;
  };

  // Add your own custom functions to the Underscore object.
  _.mixin = function(obj) {
    _.each(_.functions(obj), function(name) {
      var func = _[name] = obj[name];
      _.prototype[name] = function() {
        var args = [this._wrapped];
        push.apply(args, arguments);
        return result(this, func.apply(_, args));
      };
    });
  };

  // Add all of the Underscore functions to the wrapper object.
  _.mixin(_);

  // Add all mutator Array functions to the wrapper.
  _.each(['pop', 'push', 'reverse', 'shift', 'sort', 'splice', 'unshift'], function(name) {
    var method = ArrayProto[name];
    _.prototype[name] = function() {
      var obj = this._wrapped;
      method.apply(obj, arguments);
      if ((name === 'shift' || name === 'splice') && obj.length === 0) delete obj[0];
      return result(this, obj);
    };
  });

  // Add all accessor Array functions to the wrapper.
  _.each(['concat', 'join', 'slice'], function(name) {
    var method = ArrayProto[name];
    _.prototype[name] = function() {
      return result(this, method.apply(this._wrapped, arguments));
    };
  });

  // Extracts the result from a wrapped and chained object.
  _.prototype.value = function() {
    return this._wrapped;
  };

  // Provide unwrapping proxy for some methods used in engine operations
  // such as arithmetic and JSON stringification.
  _.prototype.valueOf = _.prototype.toJSON = _.prototype.value;

  _.prototype.toString = function() {
    return '' + this._wrapped;
  };

  // AMD registration happens at the end for compatibility with AMD loaders
  // that may not enforce next-turn semantics on modules. Even though general
  // practice for AMD registration is to be anonymous, underscore registers
  // as a named module because, like jQuery, it is a base library that is
  // popular enough to be bundled in a third party lib, but not be part of
  // an AMD load request. Those cases could generate an error when an
  // anonymous define() is called outside of a loader request.
  if (typeof define === 'function' && define.amd) {
    define('underscore', [], function() {
      return _;
    });
  }
}.call(this));

},{}],48:[function(require,module,exports){
'use strict';

var alphabet = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz-_'.split('')
  , length = 64
  , map = {}
  , seed = 0
  , i = 0
  , prev;

/**
 * Return a string representing the specified number.
 *
 * @param {Number} num The number to convert.
 * @returns {String} The string representation of the number.
 * @api public
 */
function encode(num) {
  var encoded = '';

  do {
    encoded = alphabet[num % length] + encoded;
    num = Math.floor(num / length);
  } while (num > 0);

  return encoded;
}

/**
 * Return the integer value specified by the given string.
 *
 * @param {String} str The string to convert.
 * @returns {Number} The integer value represented by the string.
 * @api public
 */
function decode(str) {
  var decoded = 0;

  for (i = 0; i < str.length; i++) {
    decoded = decoded * length + map[str.charAt(i)];
  }

  return decoded;
}

/**
 * Yeast: A tiny growing id generator.
 *
 * @returns {String} A unique id.
 * @api public
 */
function yeast() {
  var now = encode(+new Date());

  if (now !== prev) return seed = 0, prev = now;
  return now +'.'+ encode(seed++);
}

//
// Map each character to its index.
//
for (; i < length; i++) map[alphabet[i]] = i;

//
// Expose the `yeast`, `encode` and `decode` functions.
//
yeast.encode = encode;
yeast.decode = decode;
module.exports = yeast;

},{}],49:[function(require,module,exports){
module.exports={
	"NODE_ENV": "development",
	"TEST": false,
	"port": 8443,
	"host": "http://localhost",
	"db": {
		"name": "tuproyecto",
		"host": "localhost",
		"username": "",
		"password": ""
	},
	"redis": {
		"port": 6379,
		"host": "localhost"
	},
	"session": {
		"secret": "TuProyecto",
		"key": "tp"
	},
	"cookie": {
		"secret": "TuProyecto"
	},
	"secure": false,
	"loginsecure": false,
	"key": "",
	"cert": "",
	"sentry": "dsn",
	"assetsPath": "/resources/assets",
	"publicPath": "/public",
	"relativePath": "../",
	"BASE_PATHNAME": "/plataforma/public"
}

},{}],50:[function(require,module,exports){
(function (global){
'use strict';

var _typeof = typeof Symbol === "function" && typeof Symbol.iterator === "symbol" ? function (obj) { return typeof obj; } : function (obj) { return obj && typeof Symbol === "function" && obj.constructor === Symbol && obj !== Symbol.prototype ? "symbol" : typeof obj; };

/**
* Class NotificationList extend of Backbone Collection
* @author TuProyecto || Desarrollador : @xindykatalina
* @link http://TuProyecto.com
*/

//Global App Backbone
window.app || (window.app = {});

//Global App Backbone
window.app || (window.app = {});

(function (factory) {
    if (typeof define === 'function' && define.amd) {
        // AMD. Register as an anonymous module.
        define(['jquery', 'underscore', 'backbone'], factory);
    } else if ((typeof module === 'undefined' ? 'undefined' : _typeof(module)) === 'object' && module.exports) {
        // Node/CommonJS
        exports = module.exports = factory((typeof window !== "undefined" ? window['jQuery'] : typeof global !== "undefined" ? global['jQuery'] : null), require('underscore'), require('backbone'));
    } else {
        // Browser globals
        factory(jQuery, window._, window.Backbone);
    }
})(function ($, _, Backbone) {

    window.app.NotificationList = Backbone.PageableCollection.extend({

        mode: 'server',
        modelId: function modelId(attrs) {
            return attrs._id;
        },
        url: function url() {
            return window.Misc.urlFull(Route.route('notificaciones.index'));
        },
        model: app.NotificationModel,

        state: {
            firstPage: 0,
            pageSize: 15 //number of records to show by page
        },

        queryParams: {
            totalPages: null,
            totalRecords: null,
            pageSize: "limit",
            currentPage: null,
            offset: function offset() {
                return this.state.currentPage * this.state.pageSize;
            }
        },

        /**
           Makes a Backbone.Collection that contains all the pages || override.
            @private
           @param {Array.<Object|Backbone.Model>} models
           @param {Object} options Options for Backbone.Collection constructor.
           @return {Backbone.Collection}
        */
        _makeFullCollection: function _makeFullCollection(models, options) {

            var properties = ["url", "model", "sync", "comparator", "modelId"];
            var thisProto = this.constructor.prototype;
            var i, length, prop;

            var proto = {};
            for (i = 0, length = properties.length; i < length; i++) {
                prop = properties[i];
                if (!_.isUndefined(thisProto[prop])) {
                    proto[prop] = thisProto[prop];
                }
            }

            var fullCollection = new (Backbone.Collection.extend(proto))(models, options);

            for (i = 0, length = properties.length; i < length; i++) {
                prop = properties[i];
                if (this[prop] !== thisProto[prop]) {
                    fullCollection[prop] = this[prop];
                }
            }

            return fullCollection;
        },

        /**
        * Constructor Method
        */
        initialize: function initialize() {},

        /**
        * order by
        */
        // comparator: function(){
        // },

        /**
        * parse state of the paginator collection
        */
        parseState: function parseState(resp, queryParams, state, options) {
            return { totalRecords: resp.total_entries };
        },

        /**
        * Return all the posts
        * @param Object resp, response of the server
        */
        parseRecords: function parseRecords(resp) {
            return resp.items;
        }
    });

    return window.app.NotificationList;
});

}).call(this,typeof global !== "undefined" ? global : typeof self !== "undefined" ? self : typeof window !== "undefined" ? window : {})
},{"backbone":4,"underscore":47}],51:[function(require,module,exports){
"use strict";

var _typeof = typeof Symbol === "function" && typeof Symbol.iterator === "symbol" ? function (obj) { return typeof obj; } : function (obj) { return obj && typeof Symbol === "function" && obj.constructor === Symbol && obj !== Symbol.prototype ? "symbol" : typeof obj; };

(function () {

    var laroute = function () {

        var routes = {

            absolute: false,
            rootUrl: 'http://localhost',
            routes: [{ "host": null, "methods": ["GET", "HEAD"], "uri": "language\/{lang}", "name": "language", "action": "App\Http\Controllers\AuthController@language" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "password\/email", "name": null, "action": "App\Http\Controllers\Auth\PasswordController@getEmail" }, { "host": null, "methods": ["POST"], "uri": "password\/email", "name": null, "action": "App\Http\Controllers\Auth\PasswordController@postEmail" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "password\/reset\/{token}", "name": null, "action": "App\Http\Controllers\Auth\PasswordController@getReset" }, { "host": null, "methods": ["POST"], "uri": "password\/reset", "name": null, "action": "App\Http\Controllers\Auth\PasswordController@postReset" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "auth\/exist", "name": "auth.valid.exist", "action": "App\Http\Controllers\AuthController@validateEmail" }, { "host": null, "methods": ["POST"], "uri": "auth\/login", "name": "auth.login", "action": "App\Http\Controllers\Auth\AuthController@postLogin" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "auth\/twitter", "name": "auth.twitter", "action": "App\Http\Controllers\AuthController@loginTwitter" }, { "host": null, "methods": ["POST"], "uri": "auth\/social", "name": "auth.social", "action": "App\Http\Controllers\AuthController@LoginSocial" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "login", "name": "login", "action": "App\Http\Controllers\Auth\AuthController@getLogin" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "register", "name": "register", "action": "App\Http\Controllers\AuthController@register" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "\/", "name": "home", "action": "App\Http\Controllers\HomeController@index" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "logout", "name": "logout", "action": "App\Http\Controllers\Auth\AuthController@getLogout" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "comunidad\/canalusuario", "name": "comunidad.canalusuario.index", "action": "App\Http\Controllers\CanalUsuarioController@index" }, { "host": null, "methods": ["POST"], "uri": "comunidad\/canalusuario", "name": "comunidad.canalusuario.store", "action": "App\Http\Controllers\CanalUsuarioController@store" }, { "host": null, "methods": ["PUT"], "uri": "comunidad\/canalusuario\/{canalusuario}", "name": "comunidad.canalusuario.update", "action": "App\Http\Controllers\CanalUsuarioController@update" }, { "host": null, "methods": ["PATCH"], "uri": "comunidad\/canalusuario\/{canalusuario}", "name": null, "action": "App\Http\Controllers\CanalUsuarioController@update" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "comunidad\/{canal}\/create", "name": "comunidad.create", "action": "App\Http\Controllers\MuroController@index" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "comunidad", "name": "comunidad.index", "action": "App\Http\Controllers\MuroController@index" }, { "host": null, "methods": ["POST"], "uri": "comunidad", "name": "comunidad.store", "action": "App\Http\Controllers\MuroController@store" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "comunidad\/{comunidad}", "name": "comunidad.show", "action": "App\Http\Controllers\MuroController@show" }, { "host": null, "methods": ["PUT"], "uri": "comunidad\/{comunidad}", "name": "comunidad.update", "action": "App\Http\Controllers\MuroController@update" }, { "host": null, "methods": ["PATCH"], "uri": "comunidad\/{comunidad}", "name": null, "action": "App\Http\Controllers\MuroController@update" }, { "host": null, "methods": ["DELETE"], "uri": "comunidad\/{comunidad}", "name": "comunidad.destroy", "action": "App\Http\Controllers\MuroController@destroy" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "mentoria\/preguntas\/discusion", "name": "mentoria.preguntas.discusion.index", "action": "App\Http\Controllers\DiscusionAsesoriaController@index" }, { "host": null, "methods": ["POST"], "uri": "mentoria\/preguntas\/discusion", "name": "mentoria.preguntas.discusion.store", "action": "App\Http\Controllers\DiscusionAsesoriaController@store" }, { "host": null, "methods": ["DELETE"], "uri": "mentoria\/preguntas\/discusion\/{discusion}", "name": "mentoria.preguntas.discusion.destroy", "action": "App\Http\Controllers\DiscusionAsesoriaController@destroy" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "mentoria\/preguntas\/rechazar\/{asesoria}", "name": "mentoria.preguntas.rechazar", "action": "App\Http\Controllers\AsesoriaController@destroy" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "mentoria\/preguntas\/aceptar\/{asesoria}", "name": "mentoria.preguntas.aceptar", "action": "App\Http\Controllers\AsesoriaController@aceptar" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "mentoria\/preguntas\/evaluacion\/mentor", "name": "mentoria.preguntas.evaluacion.mentor.index", "action": "App\Http\Controllers\EvaluacionAsesoriaController@index" }, { "host": null, "methods": ["POST"], "uri": "mentoria\/preguntas\/evaluacion\/mentor", "name": "mentoria.preguntas.evaluacion.mentor.store", "action": "App\Http\Controllers\EvaluacionAsesoriaController@store" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "mentoria\/preguntas\/evaluacion\/mentor\/create\/{user}", "name": "mentoria.preguntas.evaluacion.mentor.create", "action": "App\Http\Controllers\EvaluacionAsesoriaController@create" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "mentoria\/preguntas", "name": "mentoria.preguntas.index", "action": "App\Http\Controllers\AsesoriaController@index" }, { "host": null, "methods": ["POST"], "uri": "mentoria\/preguntas", "name": "mentoria.preguntas.store", "action": "App\Http\Controllers\AsesoriaController@store" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "mentoria\/preguntas\/{preguntas}", "name": "mentoria.preguntas.show", "action": "App\Http\Controllers\AsesoriaController@show" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "mentoria\/mentores", "name": "mentoria.mentores.index", "action": "App\Http\Controllers\MentorController@index" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "mentoria\/mentores\/create", "name": "mentoria.mentores.create", "action": "App\Http\Controllers\MentorController@create" }, { "host": null, "methods": ["POST"], "uri": "mentoria\/mentores", "name": "mentoria.mentores.store", "action": "App\Http\Controllers\MentorController@store" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "mentoria\/mentores\/{mentores}", "name": "mentoria.mentores.show", "action": "App\Http\Controllers\MentorController@show" }, { "host": null, "methods": ["PUT"], "uri": "mentoria\/mentores\/{mentores}", "name": "mentoria.mentores.update", "action": "App\Http\Controllers\MentorController@update" }, { "host": null, "methods": ["PATCH"], "uri": "mentoria\/mentores\/{mentores}", "name": null, "action": "App\Http\Controllers\MentorController@update" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "mentoria", "name": "mentoria.index", "action": "App\Http\Controllers\MentoriaController@index" }, { "host": null, "methods": ["POST"], "uri": "file\/temp", "name": "file.temp", "action": "App\Http\Controllers\FileController@temp" }, { "host": null, "methods": ["POST"], "uri": "file\/crop", "name": "file.crop", "action": "App\Http\Controllers\FileController@crop" }, { "host": null, "methods": ["POST"], "uri": "file\/upload", "name": "file.upload", "action": "App\Http\Controllers\FileController@upload" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "usuario\/economicos", "name": "usuario.economicos.index", "action": "App\Http\Controllers\SectorEconomicoPersonaController@index" }, { "host": null, "methods": ["PUT"], "uri": "usuario\/economicos\/{economicos}", "name": "usuario.economicos.update", "action": "App\Http\Controllers\SectorEconomicoPersonaController@update" }, { "host": null, "methods": ["PATCH"], "uri": "usuario\/economicos\/{economicos}", "name": null, "action": "App\Http\Controllers\SectorEconomicoPersonaController@update" }, { "host": null, "methods": ["DELETE"], "uri": "usuario\/economicos\/{economicos}", "name": "usuario.economicos.destroy", "action": "App\Http\Controllers\SectorEconomicoPersonaController@destroy" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "usuario\/razones", "name": "usuario.razones.index", "action": "App\Http\Controllers\RazonRegistroUsuarioController@index" }, { "host": null, "methods": ["PUT"], "uri": "usuario\/razones\/{razones}", "name": "usuario.razones.update", "action": "App\Http\Controllers\RazonRegistroUsuarioController@update" }, { "host": null, "methods": ["PATCH"], "uri": "usuario\/razones\/{razones}", "name": null, "action": "App\Http\Controllers\RazonRegistroUsuarioController@update" }, { "host": null, "methods": ["DELETE"], "uri": "usuario\/razones\/{razones}", "name": "usuario.razones.destroy", "action": "App\Http\Controllers\RazonRegistroUsuarioController@destroy" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "usuario\/especialidades", "name": "usuario.especialidades.index", "action": "App\Http\Controllers\EspecialidadUsuarioController@index" }, { "host": null, "methods": ["PUT"], "uri": "usuario\/especialidades\/{especialidades}", "name": "usuario.especialidades.update", "action": "App\Http\Controllers\EspecialidadUsuarioController@update" }, { "host": null, "methods": ["PATCH"], "uri": "usuario\/especialidades\/{especialidades}", "name": null, "action": "App\Http\Controllers\EspecialidadUsuarioController@update" }, { "host": null, "methods": ["DELETE"], "uri": "usuario\/especialidades\/{especialidades}", "name": "usuario.especialidades.destroy", "action": "App\Http\Controllers\EspecialidadUsuarioController@destroy" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "usuario\/intereses", "name": "usuario.intereses.index", "action": "App\Http\Controllers\SectorInteresUsuarioController@index" }, { "host": null, "methods": ["PUT"], "uri": "usuario\/intereses\/{intereses}", "name": "usuario.intereses.update", "action": "App\Http\Controllers\SectorInteresUsuarioController@update" }, { "host": null, "methods": ["PATCH"], "uri": "usuario\/intereses\/{intereses}", "name": null, "action": "App\Http\Controllers\SectorInteresUsuarioController@update" }, { "host": null, "methods": ["DELETE"], "uri": "usuario\/intereses\/{intereses}", "name": "usuario.intereses.destroy", "action": "App\Http\Controllers\SectorInteresUsuarioController@destroy" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "usuario\/educaciones", "name": "usuario.educaciones.index", "action": "App\Http\Controllers\NivelEducacionUsuarioController@index" }, { "host": null, "methods": ["POST"], "uri": "usuario\/educaciones", "name": "usuario.educaciones.store", "action": "App\Http\Controllers\NivelEducacionUsuarioController@store" }, { "host": null, "methods": ["DELETE"], "uri": "usuario\/educaciones\/{educaciones}", "name": "usuario.educaciones.destroy", "action": "App\Http\Controllers\NivelEducacionUsuarioController@destroy" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "usuario\/redusuario", "name": "usuario.redusuario.index", "action": "App\Http\Controllers\RedUsuarioController@index" }, { "host": null, "methods": ["POST"], "uri": "usuario\/redusuario", "name": "usuario.redusuario.store", "action": "App\Http\Controllers\RedUsuarioController@store" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "usuario\/redusuario\/{redusuario}", "name": "usuario.redusuario.show", "action": "App\Http\Controllers\RedUsuarioController@show" }, { "host": null, "methods": ["PUT"], "uri": "usuario\/redusuario\/{redusuario}", "name": "usuario.redusuario.update", "action": "App\Http\Controllers\RedUsuarioController@update" }, { "host": null, "methods": ["PATCH"], "uri": "usuario\/redusuario\/{redusuario}", "name": null, "action": "App\Http\Controllers\RedUsuarioController@update" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "usuario\/conceptos", "name": "usuario.conceptos.index", "action": "App\Http\Controllers\ConceptoController@index" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "usuario\/discusion", "name": "usuario.discusion.index", "action": "App\Http\Controllers\DiscusionUsuarioController@index" }, { "host": null, "methods": ["POST"], "uri": "usuario\/discusion", "name": "usuario.discusion.store", "action": "App\Http\Controllers\DiscusionUsuarioController@store" }, { "host": null, "methods": ["DELETE"], "uri": "usuario\/discusion\/{discusion}", "name": "usuario.discusion.destroy", "action": "App\Http\Controllers\DiscusionUsuarioController@destroy" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "usuario\/convocatorias", "name": "usuario.convocatorias.index", "action": "App\Http\Controllers\RegistroFaseUsuarioController@index" }, { "host": null, "methods": ["PATCH"], "uri": "usuario\/socialnetworks\/{usuario}", "name": "usuario.socialnetworks", "action": "AppHttpControllersUsuarioController@socialNetworks" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "usuario\/auth", "name": "usuario.auth", "action": "AppHttpControllersUsuarioController@auth" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "usuario\/confirmdeactivation", "name": "usuario.confirmdeactivation", "action": "AppHttpControllersUsuarioController@confirmdeactivation" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "usuario\/usernameavailable", "name": "usuario.usernameavailable", "action": "AppHttpControllersUsuarioController@usernameAvailable" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "usuario\/valid", "name": "usuario.valid.email", "action": "AppHttpControllersUsuarioController@verifyEmail" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "usuario\/confirmacion\/confirmar", "name": "usuario.confirmacion.confirmar", "action": "App\Http\Controllers\RedUsuarioController@confirm" }, { "host": null, "methods": ["POST"], "uri": "usuario\/confirmacion\/correo", "name": "usuario.confirmacion.email", "action": "AppHttpControllersUsuarioController@sendMailConfirmation" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "usuario\/confirmacion\/{email}", "name": "usuario.confirmacion", "action": "AppHttpControllersUsuarioController@confirmAccount" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "usuario\/equipo\/confirmar", "name": "usuario.equipo.confirmar", "action": "App\Http\Controllers\GrupoUsuarioController@confirmar" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "usuario\/equipo", "name": "usuario.equipo.index", "action": "App\Http\Controllers\GrupoUsuarioController@index" }, { "host": null, "methods": ["POST"], "uri": "usuario\/equipo", "name": "usuario.equipo.store", "action": "App\Http\Controllers\GrupoUsuarioController@store" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "usuario\/equipo\/{equipo}", "name": "usuario.equipo.show", "action": "App\Http\Controllers\GrupoUsuarioController@show" }, { "host": null, "methods": ["DELETE"], "uri": "usuario\/equipo\/{equipo}", "name": "usuario.equipo.destroy", "action": "App\Http\Controllers\GrupoUsuarioController@destroy" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "usuario\/{nickname}", "name": "usuario.nickname", "action": "AppHttpControllersUsuarioController@showUrl" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "usuario\/{nickname}\/{tab?}", "name": "usuario.nickname.tab", "action": "AppHttpControllersUsuarioController@showUrl" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "usuario", "name": "usuario.index", "action": "AppHttpControllersUsuarioController@index" }, { "host": null, "methods": ["POST"], "uri": "usuario", "name": "usuario.store", "action": "AppHttpControllersUsuarioController@store" }, { "host": null, "methods": ["PUT"], "uri": "usuario\/{usuario}", "name": "usuario.update", "action": "AppHttpControllersUsuarioController@update" }, { "host": null, "methods": ["PATCH"], "uri": "usuario\/{usuario}", "name": null, "action": "AppHttpControllersUsuarioController@update" }, { "host": null, "methods": ["DELETE"], "uri": "usuario\/{usuario}", "name": "usuario.destroy", "action": "AppHttpControllersUsuarioController@destroy" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "deactivation", "name": "usuario.deactivation", "action": "AppHttpControllersUsuarioController@deactivation" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "verifyaccount\/{user}", "name": "verify.account.mail", "action": "AppHttpControllersUsuarioController@verifyaccountmail" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "verifyaccount", "name": "verify.account", "action": "AppHttpControllersUsuarioController@verifyaccount" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "ciudades", "name": "ciudades.index", "action": "App\Http\Controllers\CiudadController@index" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "profesiones", "name": "profesiones.index", "action": "App\Http\Controllers\ProfesionController@index" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "ocupaciones", "name": "ocupaciones.index", "action": "App\Http\Controllers\OcupacionController@index" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "like", "name": "like.index", "action": "App\Http\Controllers\LikeController@index" }, { "host": null, "methods": ["POST"], "uri": "like", "name": "like.store", "action": "App\Http\Controllers\LikeController@store" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "like\/{like}", "name": "like.show", "action": "App\Http\Controllers\LikeController@show" }, { "host": null, "methods": ["DELETE"], "uri": "like\/{like}", "name": "like.destroy", "action": "App\Http\Controllers\LikeController@destroy" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "fav", "name": "fav.index", "action": "App\Http\Controllers\FavController@index" }, { "host": null, "methods": ["POST"], "uri": "fav", "name": "fav.store", "action": "App\Http\Controllers\FavController@store" }, { "host": null, "methods": ["PUT"], "uri": "fav\/{fav}", "name": "fav.update", "action": "App\Http\Controllers\FavController@update" }, { "host": null, "methods": ["PATCH"], "uri": "fav\/{fav}", "name": null, "action": "App\Http\Controllers\FavController@update" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "tag", "name": "tag.index", "action": "App\Http\Controllers\TagController@index" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "foro", "name": "foro.index", "action": "App\Http\Controllers\ForoController@index" }, { "host": null, "methods": ["POST"], "uri": "foro", "name": "foro.store", "action": "App\Http\Controllers\ForoController@store" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "foro\/{foro}", "name": "foro.show", "action": "App\Http\Controllers\ForoController@show" }, { "host": null, "methods": ["PUT"], "uri": "foro\/{foro}", "name": "foro.update", "action": "App\Http\Controllers\ForoController@update" }, { "host": null, "methods": ["PATCH"], "uri": "foro\/{foro}", "name": null, "action": "App\Http\Controllers\ForoController@update" }, { "host": null, "methods": ["DELETE"], "uri": "foro\/{foro}", "name": "foro.destroy", "action": "App\Http\Controllers\ForoController@destroy" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "foro\/{category}\/{theme}", "name": "foro.categoria.tema", "action": "App\Http\Controllers\ForoController@showUrl" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "proyecto", "name": "proyecto.index", "action": "App\Http\Controllers\ProyectoController@index" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "proyecto\/create", "name": "proyecto.create", "action": "App\Http\Controllers\ProyectoController@create" }, { "host": null, "methods": ["POST"], "uri": "proyecto", "name": "proyecto.store", "action": "App\Http\Controllers\ProyectoController@store" }, { "host": null, "methods": ["PUT"], "uri": "proyecto\/{proyecto}", "name": "proyecto.update", "action": "App\Http\Controllers\ProyectoController@update" }, { "host": null, "methods": ["PATCH"], "uri": "proyecto\/{proyecto}", "name": null, "action": "App\Http\Controllers\ProyectoController@update" }, { "host": null, "methods": ["DELETE"], "uri": "proyecto\/{proyecto}", "name": "proyecto.destroy", "action": "App\Http\Controllers\ProyectoController@destroy" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "proyecto\/intereses", "name": "proyecto.intereses.index", "action": "App\Http\Controllers\SectorInteresProyectoController@index" }, { "host": null, "methods": ["PUT"], "uri": "proyecto\/intereses\/{intereses}", "name": "proyecto.intereses.update", "action": "App\Http\Controllers\SectorInteresProyectoController@update" }, { "host": null, "methods": ["PATCH"], "uri": "proyecto\/intereses\/{intereses}", "name": null, "action": "App\Http\Controllers\SectorInteresProyectoController@update" }, { "host": null, "methods": ["DELETE"], "uri": "proyecto\/intereses\/{intereses}", "name": "proyecto.intereses.destroy", "action": "App\Http\Controllers\SectorInteresProyectoController@destroy" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "proyecto\/patrocinador", "name": "proyecto.patrocinador.index", "action": "App\Http\Controllers\PatrocinadorEntidadController@index" }, { "host": null, "methods": ["PUT"], "uri": "proyecto\/patrocinador\/{patrocinador}", "name": "proyecto.patrocinador.update", "action": "App\Http\Controllers\PatrocinadorEntidadController@update" }, { "host": null, "methods": ["PATCH"], "uri": "proyecto\/patrocinador\/{patrocinador}", "name": null, "action": "App\Http\Controllers\PatrocinadorEntidadController@update" }, { "host": null, "methods": ["DELETE"], "uri": "proyecto\/patrocinador\/{patrocinador}", "name": "proyecto.patrocinador.destroy", "action": "App\Http\Controllers\PatrocinadorEntidadController@destroy" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "proyecto\/categoriaclase\/{categoriaclase}", "name": "proyecto.categoriaclase.show", "action": "App\Http\Controllers\CategoriaClaseEspacioController@show" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "proyecto\/modelodenegocio", "name": "proyecto.modelodenegocio.index", "action": "App\Http\Controllers\ModeloNegocioController@index" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "proyecto\/mentoremprendimiento\/confirmar", "name": "proyecto.mentoremprendimiento.confirmar", "action": "App\Http\Controllers\MentorEmprendimientoController@confirm" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "proyecto\/mentoremprendimiento", "name": "proyecto.mentoremprendimiento.index", "action": "App\Http\Controllers\MentorEmprendimientoController@index" }, { "host": null, "methods": ["POST"], "uri": "proyecto\/mentoremprendimiento", "name": "proyecto.mentoremprendimiento.store", "action": "App\Http\Controllers\MentorEmprendimientoController@store" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "proyecto\/{type}", "name": "proyecto.tipo", "action": "App\Http\Controllers\ProyectoController@index" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "proyecto\/{proyecto}", "name": "proyecto.proyecto", "action": "App\Http\Controllers\ProyectoController@showUrl" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "proyecto\/{proyecto}\/{tab?}", "name": "proyecto.proyecto.tab", "action": "App\Http\Controllers\ProyectoController@showUrl" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "proyecto\/{proyecto}\/{privadetab?}", "name": "proyecto.proyecto.privadetab", "action": "App\Http\Controllers\ProyectoController@showPrivadeUrl" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "grupo\/equipo", "name": "grupo.equipo.index", "action": "App\Http\Controllers\GrupoEquipoController@index" }, { "host": null, "methods": ["POST"], "uri": "grupo\/equipo", "name": "grupo.equipo.store", "action": "App\Http\Controllers\GrupoEquipoController@store" }, { "host": null, "methods": ["PUT"], "uri": "grupo\/equipo\/{equipo}", "name": "grupo.equipo.update", "action": "App\Http\Controllers\GrupoEquipoController@update" }, { "host": null, "methods": ["PATCH"], "uri": "grupo\/equipo\/{equipo}", "name": null, "action": "App\Http\Controllers\GrupoEquipoController@update" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "grupo\/cluster", "name": "grupo.cluster.index", "action": "App\Http\Controllers\AgrupacionProyectoController@index" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "grupo\/{grupo}", "name": "grupo.grupo", "action": "App\Http\Controllers\GrupoController@showUrl" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "grupo\/{grupo}\/{tab?}", "name": "grupo.grupo.tab", "action": "App\Http\Controllers\GrupoController@showUrl" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "grupo", "name": "grupo.index", "action": "App\Http\Controllers\GrupoController@index" }, { "host": null, "methods": ["PUT"], "uri": "grupo\/{grupo}", "name": "grupo.update", "action": "App\Http\Controllers\GrupoController@update" }, { "host": null, "methods": ["PATCH"], "uri": "grupo\/{grupo}", "name": null, "action": "App\Http\Controllers\GrupoController@update" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "convocatoria\/discusion", "name": "convocatoria.discusion.index", "action": "App\Http\Controllers\DiscusionConvocatoriaController@index" }, { "host": null, "methods": ["POST"], "uri": "convocatoria\/discusion", "name": "convocatoria.discusion.store", "action": "App\Http\Controllers\DiscusionConvocatoriaController@store" }, { "host": null, "methods": ["DELETE"], "uri": "convocatoria\/discusion\/{discusion}", "name": "convocatoria.discusion.destroy", "action": "App\Http\Controllers\DiscusionConvocatoriaController@destroy" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "convocatoria\/aplicar\/validacion", "name": "convocatoria.aplicar.validacion", "action": "App\Http\Controllers\ConvocatoriaController@validApply" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "convocatoria\/{convocatoria}\/aplicar\/{step}", "name": "convocatoria.aplicar", "action": "App\Http\Controllers\ConvocatoriaController@apply" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "convocatoria\/usuario", "name": "convocatoria.usuario.index", "action": "App\Http\Controllers\FaseUsuarioController@index" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "convocatoria\/{convocatoria}", "name": "convocatoria.convocatoria", "action": "App\Http\Controllers\ConvocatoriaController@showUrl" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "convocatoria", "name": "convocatoria.index", "action": "App\Http\Controllers\ConvocatoriaController@index" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "aprende\/{type}\/{category}\/{course}\/contenido\/{theme}\/{class}", "name": "aprende.curso.tema.clase", "action": "App\Http\Controllers\AprendeController@showCourseThemeClass" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "aprende\/{type}\/{category}\/{course}\/contenido", "name": "aprende.contenido", "action": "App\Http\Controllers\AprendeController@showContentCourse" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "aprende\/{type}\/{category}\/{course}", "name": "aprende.categoria.curso", "action": "App\Http\Controllers\AprendeController@showCategoryCourse" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "aprende\/{type}\/{category}", "name": "aprende.categoria", "action": "App\Http\Controllers\AprendeController@filterCategory" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "aprende\/{type}", "name": "aprende.tipo", "action": "App\Http\Controllers\CursoController@index" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "aprende\/curso\/inscripcioncurso", "name": "aprende.curso.inscripcioncurso.index", "action": "App\Http\Controllers\InscripcionCursoController@index" }, { "host": null, "methods": ["POST"], "uri": "aprende\/curso\/inscripcioncurso", "name": "aprende.curso.inscripcioncurso.store", "action": "App\Http\Controllers\InscripcionCursoController@store" }, { "host": null, "methods": ["PUT"], "uri": "aprende\/curso\/inscripcioncurso\/{inscripcioncurso}", "name": "aprende.curso.inscripcioncurso.update", "action": "App\Http\Controllers\InscripcionCursoController@update" }, { "host": null, "methods": ["PATCH"], "uri": "aprende\/curso\/inscripcioncurso\/{inscripcioncurso}", "name": null, "action": "App\Http\Controllers\InscripcionCursoController@update" }, { "host": null, "methods": ["DELETE"], "uri": "aprende\/curso\/inscripcioncurso\/{inscripcioncurso}", "name": "aprende.curso.inscripcioncurso.destroy", "action": "App\Http\Controllers\InscripcionCursoController@destroy" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "aprende\/curso\/adjunto", "name": "aprende.curso.adjunto.index", "action": "App\Http\Controllers\AdjuntoCursoController@index" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "aprende\/curso\/notausuario", "name": "aprende.curso.notausuario.index", "action": "App\Http\Controllers\NotaUsuarioController@index" }, { "host": null, "methods": ["POST"], "uri": "aprende\/curso\/notausuario", "name": "aprende.curso.notausuario.store", "action": "App\Http\Controllers\NotaUsuarioController@store" }, { "host": null, "methods": ["DELETE"], "uri": "aprende\/curso\/notausuario\/{notausuario}", "name": "aprende.curso.notausuario.destroy", "action": "App\Http\Controllers\NotaUsuarioController@destroy" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "aprende\/curso\/discusion", "name": "aprende.curso.discusion.index", "action": "App\Http\Controllers\DiscusionCursoController@index" }, { "host": null, "methods": ["POST"], "uri": "aprende\/curso\/discusion", "name": "aprende.curso.discusion.store", "action": "App\Http\Controllers\DiscusionCursoController@store" }, { "host": null, "methods": ["DELETE"], "uri": "aprende\/curso\/discusion\/{discusion}", "name": "aprende.curso.discusion.destroy", "action": "App\Http\Controllers\DiscusionCursoController@destroy" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "aprende\/curso\/tema\/adjunto", "name": "aprende.curso.tema.adjunto.index", "action": "App\Http\Controllers\AdjuntoTemaController@index" }, { "host": null, "methods": ["PUT"], "uri": "aprende\/curso\/tema\/adjunto\/{adjunto}", "name": "aprende.curso.tema.adjunto.update", "action": "App\Http\Controllers\AdjuntoTemaController@update" }, { "host": null, "methods": ["PATCH"], "uri": "aprende\/curso\/tema\/adjunto\/{adjunto}", "name": null, "action": "App\Http\Controllers\AdjuntoTemaController@update" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "aprende\/curso\/tema", "name": "aprende.curso.tema.index", "action": "App\Http\Controllers\TemaCursoController@index" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "aprende\/curso\/{curso}", "name": "aprende.curso.curso", "action": "App\Http\Controllers\CursoController@showUrl" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "aprende\/curso", "name": "aprende.curso.index", "action": "App\Http\Controllers\CursoController@index" }, { "host": null, "methods": ["PUT"], "uri": "aprende\/curso\/{curso}", "name": "aprende.curso.update", "action": "App\Http\Controllers\CursoController@update" }, { "host": null, "methods": ["PATCH"], "uri": "aprende\/curso\/{curso}", "name": null, "action": "App\Http\Controllers\CursoController@update" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "aprende", "name": "aprende.index", "action": "App\Http\Controllers\AprendeController@index" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "discusion\/participantes", "name": "discusion.participantes.index", "action": "App\Http\Controllers\ParticipanteDiscusionController@index" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "discusion\/comentario", "name": "discusion.comentario.index", "action": "App\Http\Controllers\ComentarioDiscusionController@index" }, { "host": null, "methods": ["POST"], "uri": "discusion\/comentario", "name": "discusion.comentario.store", "action": "App\Http\Controllers\ComentarioDiscusionController@store" }, { "host": null, "methods": ["DELETE"], "uri": "discusion\/comentario\/{comentario}", "name": "discusion.comentario.destroy", "action": "App\Http\Controllers\ComentarioDiscusionController@destroy" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "discusion", "name": "discusion.index", "action": "App\Http\Controllers\DiscusionController@index" }, { "host": null, "methods": ["POST"], "uri": "discusion", "name": "discusion.store", "action": "App\Http\Controllers\DiscusionController@store" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "discusion\/{discusion}", "name": "discusion.show", "action": "App\Http\Controllers\DiscusionController@show" }, { "host": null, "methods": ["DELETE"], "uri": "discusion\/{discusion}", "name": "discusion.destroy", "action": "App\Http\Controllers\DiscusionController@destroy" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "blog", "name": "blog.index", "action": "App\Http\Controllers\BlogController@index" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "blog\/create", "name": "blog.create", "action": "App\Http\Controllers\BlogController@create" }, { "host": null, "methods": ["POST"], "uri": "blog", "name": "blog.store", "action": "App\Http\Controllers\BlogController@store" }, { "host": null, "methods": ["PUT"], "uri": "blog\/{blog}", "name": "blog.update", "action": "App\Http\Controllers\BlogController@update" }, { "host": null, "methods": ["PATCH"], "uri": "blog\/{blog}", "name": null, "action": "App\Http\Controllers\BlogController@update" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "blog\/discusion", "name": "blog.discusion.index", "action": "App\Http\Controllers\DiscusionContenidoController@index" }, { "host": null, "methods": ["POST"], "uri": "blog\/discusion", "name": "blog.discusion.store", "action": "App\Http\Controllers\DiscusionContenidoController@store" }, { "host": null, "methods": ["DELETE"], "uri": "blog\/discusion\/{discusion}", "name": "blog.discusion.destroy", "action": "App\Http\Controllers\DiscusionContenidoController@destroy" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "blog\/{category}", "name": "blog.categoria", "action": "App\Http\Controllers\BlogController@filterCategory" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "blog\/{category}\/{article}", "name": "blog.categoria.articulo", "action": "App\Http\Controllers\BlogController@showUrl" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "calendario\/evento", "name": "calendario.evento.index", "action": "App\Http\Controllers\EventoController@index" }, { "host": null, "methods": ["POST"], "uri": "calendario\/evento", "name": "calendario.evento.store", "action": "App\Http\Controllers\EventoController@store" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "calendario\/evento\/{evento}", "name": "calendario.evento.show", "action": "App\Http\Controllers\EventoController@show" }, { "host": null, "methods": ["PUT"], "uri": "calendario\/evento\/{evento}", "name": "calendario.evento.update", "action": "App\Http\Controllers\EventoController@update" }, { "host": null, "methods": ["PATCH"], "uri": "calendario\/evento\/{evento}", "name": null, "action": "App\Http\Controllers\EventoController@update" }, { "host": null, "methods": ["DELETE"], "uri": "calendario\/evento\/{evento}", "name": "calendario.evento.destroy", "action": "App\Http\Controllers\EventoController@destroy" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "calendario", "name": "calendario.index", "action": "App\Http\Controllers\CalendarioController@index" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "marketplace\/discusion", "name": "marketplace.discusion.index", "action": "App\Http\Controllers\DiscusionProductoController@index" }, { "host": null, "methods": ["POST"], "uri": "marketplace\/discusion", "name": "marketplace.discusion.store", "action": "App\Http\Controllers\DiscusionProductoController@store" }, { "host": null, "methods": ["DELETE"], "uri": "marketplace\/discusion\/{discusion}", "name": "marketplace.discusion.destroy", "action": "App\Http\Controllers\DiscusionProductoController@destroy" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "marketplace\/evaluacion", "name": "marketplace.evaluacion.index", "action": "App\Http\Controllers\EvaluacionCompraController@index" }, { "host": null, "methods": ["POST"], "uri": "marketplace\/evaluacion", "name": "marketplace.evaluacion.store", "action": "App\Http\Controllers\EvaluacionCompraController@store" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "marketplace\/{tab}\/evaluacion\/{purchase}", "name": "marketplace.evaluacion.purchase", "action": "App\Http\Controllers\EvaluacionCompraController@evaluate" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "marketplace\/{tab}\/entregables\/{purchase}", "name": "marketplace.entregables.purchase", "action": "App\Http\Controllers\AdjuntoEntregableAcuerdoController@deliberable" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "marketplace\/ventas\/acuerdo\/discusion", "name": "marketplace.ventas.acuerdo.discusion.index", "action": "App\Http\Controllers\DiscusionAcuerdoController@index" }, { "host": null, "methods": ["POST"], "uri": "marketplace\/ventas\/acuerdo\/discusion", "name": "marketplace.ventas.acuerdo.discusion.store", "action": "App\Http\Controllers\DiscusionAcuerdoController@store" }, { "host": null, "methods": ["DELETE"], "uri": "marketplace\/ventas\/acuerdo\/discusion\/{discusion}", "name": "marketplace.ventas.acuerdo.discusion.destroy", "action": "App\Http\Controllers\DiscusionAcuerdoController@destroy" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "marketplace\/ventas\/acuerdo\/create\/{venta}", "name": "marketplace.ventas.acuerdo.create", "action": "App\Http\Controllers\AcuerdoController@create" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "marketplace\/ventas\/acuerdo", "name": "marketplace.ventas.acuerdo.index", "action": "App\Http\Controllers\AcuerdoController@index" }, { "host": null, "methods": ["POST"], "uri": "marketplace\/ventas\/acuerdo", "name": "marketplace.ventas.acuerdo.store", "action": "App\Http\Controllers\AcuerdoController@store" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "marketplace\/ventas\/acuerdo\/{acuerdo}", "name": "marketplace.ventas.acuerdo.show", "action": "App\Http\Controllers\AcuerdoController@show" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "marketplace\/ventas\/acuerdo\/{acuerdo}\/edit", "name": "marketplace.ventas.acuerdo.edit", "action": "App\Http\Controllers\AcuerdoController@edit" }, { "host": null, "methods": ["PUT"], "uri": "marketplace\/ventas\/acuerdo\/{acuerdo}", "name": "marketplace.ventas.acuerdo.update", "action": "App\Http\Controllers\AcuerdoController@update" }, { "host": null, "methods": ["PATCH"], "uri": "marketplace\/ventas\/acuerdo\/{acuerdo}", "name": null, "action": "App\Http\Controllers\AcuerdoController@update" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "marketplace\/ventas", "name": "marketplace.ventas.index", "action": "App\Http\Controllers\VendedorController@index" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "marketplace\/ventas\/create", "name": "marketplace.ventas.create", "action": "App\Http\Controllers\VendedorController@create" }, { "host": null, "methods": ["POST"], "uri": "marketplace\/ventas", "name": "marketplace.ventas.store", "action": "App\Http\Controllers\VendedorController@store" }, { "host": null, "methods": ["POST"], "uri": "marketplace\/compras\/acuerdo\/confirmar", "name": "marketplace.compras.acuerdo.confirmar", "action": "App\Http\Controllers\AcuerdoController@confirmar" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "marketplace\/compras\/acuerdo\/{acuerdo}", "name": "marketplace.compras.acuerdo.show", "action": "App\Http\Controllers\AcuerdoController@show" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "marketplace\/compras\/offer", "name": "marketplace.compras.offer.index", "action": "App\Http\Controllers\OfertaController@index" }, { "host": null, "methods": ["POST"], "uri": "marketplace\/compras\/offer", "name": "marketplace.compras.offer.store", "action": "App\Http\Controllers\OfertaController@store" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "marketplace\/compras\/shipping\/{shipping}\/edit", "name": "marketplace.compras.shipping.edit", "action": "App\Http\Controllers\EnvioCompraController@edit" }, { "host": null, "methods": ["PUT"], "uri": "marketplace\/compras\/shipping\/{shipping}", "name": "marketplace.compras.shipping.update", "action": "App\Http\Controllers\EnvioCompraController@update" }, { "host": null, "methods": ["PATCH"], "uri": "marketplace\/compras\/shipping\/{shipping}", "name": null, "action": "App\Http\Controllers\EnvioCompraController@update" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "marketplace\/compras\/payment\/{payment}\/edit", "name": "marketplace.compras.payment.edit", "action": "App\Http\Controllers\PagoCompraController@edit" }, { "host": null, "methods": ["PUT"], "uri": "marketplace\/compras\/payment\/{payment}", "name": "marketplace.compras.payment.update", "action": "App\Http\Controllers\PagoCompraController@update" }, { "host": null, "methods": ["PATCH"], "uri": "marketplace\/compras\/payment\/{payment}", "name": null, "action": "App\Http\Controllers\PagoCompraController@update" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "marketplace\/compras\/confirm\/{confirm}\/edit", "name": "marketplace.compras.confirm.edit", "action": "App\Http\Controllers\ConfirmarCompraController@edit" }, { "host": null, "methods": ["PUT"], "uri": "marketplace\/compras\/confirm\/{confirm}", "name": "marketplace.compras.confirm.update", "action": "App\Http\Controllers\ConfirmarCompraController@update" }, { "host": null, "methods": ["PATCH"], "uri": "marketplace\/compras\/confirm\/{confirm}", "name": null, "action": "App\Http\Controllers\ConfirmarCompraController@update" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "marketplace\/compras\/success\/{purchase}", "name": "marketplace.compras.success", "action": "App\Http\Controllers\ConfirmarCompraController@success" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "marketplace\/compras\/validvoucher\/{purchase}", "name": "marketplace.compras.validvoucher", "action": "App\Http\Controllers\CompraController@validVoucher" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "marketplace\/compras", "name": "marketplace.compras.index", "action": "App\Http\Controllers\CompraController@index" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "marketplace\/compras\/create", "name": "marketplace.compras.create", "action": "App\Http\Controllers\CompraController@create" }, { "host": null, "methods": ["POST"], "uri": "marketplace\/compras", "name": "marketplace.compras.store", "action": "App\Http\Controllers\CompraController@store" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "marketplace\/compras\/{compras}", "name": "marketplace.compras.show", "action": "App\Http\Controllers\CompraController@show" }, { "host": null, "methods": ["PUT"], "uri": "marketplace\/compras\/{compras}", "name": "marketplace.compras.update", "action": "App\Http\Controllers\CompraController@update" }, { "host": null, "methods": ["PATCH"], "uri": "marketplace\/compras\/{compras}", "name": null, "action": "App\Http\Controllers\CompraController@update" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "marketplace\/{tab}", "name": "marketplace.tab", "action": "App\Http\Controllers\ProductoController@index" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "marketplace", "name": "marketplace.index", "action": "App\Http\Controllers\ProductoController@index" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "marketplace\/create", "name": "marketplace.create", "action": "App\Http\Controllers\ProductoController@create" }, { "host": null, "methods": ["POST"], "uri": "marketplace", "name": "marketplace.store", "action": "App\Http\Controllers\ProductoController@store" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "marketplace\/{marketplace}", "name": "marketplace.show", "action": "App\Http\Controllers\ProductoController@show" }, { "host": null, "methods": ["PUT"], "uri": "marketplace\/{marketplace}", "name": "marketplace.update", "action": "App\Http\Controllers\ProductoController@update" }, { "host": null, "methods": ["PATCH"], "uri": "marketplace\/{marketplace}", "name": null, "action": "App\Http\Controllers\ProductoController@update" }, { "host": null, "methods": ["DELETE"], "uri": "marketplace\/{marketplace}", "name": "marketplace.destroy", "action": "App\Http\Controllers\ProductoController@destroy" }, { "host": null, "methods": ["PATCH"], "uri": "evaluacion\/categoria\/{entity}", "name": "evaluacion.categoria", "action": "App\Http\Controllers\EvaluacionEmprendimientoController@entity" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "evaluacion\/terminos\/{assignment}", "name": "evaluacion.terminos", "action": "App\Http\Controllers\EvaluacionEmprendimientoController@terminos" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "evaluacion", "name": "evaluacion.index", "action": "App\Http\Controllers\EvaluacionEmprendimientoController@index" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "evaluacion\/{evaluacion}", "name": "evaluacion.show", "action": "App\Http\Controllers\EvaluacionEmprendimientoController@show" }, { "host": null, "methods": ["PUT"], "uri": "evaluacion\/{evaluacion}", "name": "evaluacion.update", "action": "App\Http\Controllers\EvaluacionEmprendimientoController@update" }, { "host": null, "methods": ["PATCH"], "uri": "evaluacion\/{evaluacion}", "name": null, "action": "App\Http\Controllers\EvaluacionEmprendimientoController@update" }, { "host": null, "methods": ["DELETE"], "uri": "evaluacion\/{evaluacion}", "name": "evaluacion.destroy", "action": "App\Http\Controllers\EvaluacionEmprendimientoController@destroy" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "adjunto\/producto", "name": "adjunto.producto.index", "action": "App\Http\Controllers\AdjuntoProductoController@index" }, { "host": null, "methods": ["PUT"], "uri": "adjunto\/producto\/{producto}", "name": "adjunto.producto.update", "action": "App\Http\Controllers\AdjuntoProductoController@update" }, { "host": null, "methods": ["PATCH"], "uri": "adjunto\/producto\/{producto}", "name": null, "action": "App\Http\Controllers\AdjuntoProductoController@update" }, { "host": null, "methods": ["DELETE"], "uri": "adjunto\/producto\/{producto}", "name": "adjunto.producto.destroy", "action": "App\Http\Controllers\AdjuntoProductoController@destroy" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "adjunto\/usuario", "name": "adjunto.usuario.index", "action": "App\Http\Controllers\AdjuntoUsuarioController@index" }, { "host": null, "methods": ["POST"], "uri": "adjunto\/usuario", "name": "adjunto.usuario.store", "action": "App\Http\Controllers\AdjuntoUsuarioController@store" }, { "host": null, "methods": ["PUT"], "uri": "adjunto\/usuario\/{usuario}", "name": "adjunto.usuario.update", "action": "App\Http\Controllers\AdjuntoUsuarioController@update" }, { "host": null, "methods": ["PATCH"], "uri": "adjunto\/usuario\/{usuario}", "name": null, "action": "App\Http\Controllers\AdjuntoUsuarioController@update" }, { "host": null, "methods": ["DELETE"], "uri": "adjunto\/usuario\/{usuario}", "name": "adjunto.usuario.destroy", "action": "App\Http\Controllers\AdjuntoUsuarioController@destroy" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "adjunto\/asesoria", "name": "adjunto.asesoria.index", "action": "App\Http\Controllers\AdjuntoAsesoriaController@index" }, { "host": null, "methods": ["POST"], "uri": "adjunto\/asesoria", "name": "adjunto.asesoria.store", "action": "App\Http\Controllers\AdjuntoAsesoriaController@store" }, { "host": null, "methods": ["DELETE"], "uri": "adjunto\/asesoria\/{asesoria}", "name": "adjunto.asesoria.destroy", "action": "App\Http\Controllers\AdjuntoAsesoriaController@destroy" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "adjunto\/encuesta", "name": "adjunto.encuesta.index", "action": "App\Http\Controllers\AdjuntoEncuestaController@index" }, { "host": null, "methods": ["POST"], "uri": "adjunto\/encuesta", "name": "adjunto.encuesta.store", "action": "App\Http\Controllers\AdjuntoEncuestaController@store" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "adjunto\/entregable", "name": "adjunto.entregable.index", "action": "App\Http\Controllers\AdjuntoEntregableAcuerdoController@index" }, { "host": null, "methods": ["POST"], "uri": "adjunto\/entregable", "name": "adjunto.entregable.store", "action": "App\Http\Controllers\AdjuntoEntregableAcuerdoController@store" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "adjunto", "name": "adjunto.index", "action": "App\Http\Controllers\AdjuntoController@index" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "faq\/faqconvocatoria", "name": "faq.faqconvocatoria.index", "action": "App\Http\Controllers\FaqConvocatoriaController@index" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "faq", "name": "faq.index", "action": "App\Http\Controllers\PreguntaFrecuenteController@index" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "encuesta\/register", "name": "encuesta.register", "action": "App\Http\Controllers\EncuestaController@register" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "encuesta\/aplicar\/{encuesta}\/{usuario}", "name": "encuesta.aplicar", "action": "App\Http\Controllers\EncuestaController@aplicar" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "encuesta\/revision\/{encuesta}\/{usuario}", "name": "encuesta.revision", "action": "App\Http\Controllers\EncuestaController@revision" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "encuesta\/cancelar\/{encuesta}", "name": "encuesta.cancelar", "action": "App\Http\Controllers\EncuestaController@cancelar" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "encuesta\/informe", "name": "encuesta.informe", "action": "App\Http\Controllers\EncuestaController@informe" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "encuesta", "name": "encuesta.index", "action": "App\Http\Controllers\EncuestaController@index" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "encuesta\/{encuesta}", "name": "encuesta.show", "action": "App\Http\Controllers\EncuestaController@show" }, { "host": null, "methods": ["PUT"], "uri": "encuesta\/{encuesta}", "name": "encuesta.update", "action": "App\Http\Controllers\EncuestaController@update" }, { "host": null, "methods": ["PATCH"], "uri": "encuesta\/{encuesta}", "name": null, "action": "App\Http\Controllers\EncuestaController@update" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "messaging", "name": "messaging.index", "action": "App\Http\Controllers\MessagingController@index" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "precios", "name": "precios", "action": "App\Http\Controllers\PaymentsController@pricing" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "comprar", "name": "comprar.index", "action": "App\Http\Controllers\PaymentsController@index" }, { "host": null, "methods": ["POST"], "uri": "comprar", "name": "comprar.store", "action": "App\Http\Controllers\PaymentsController@store" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "voto\/confirmar\/{srcparams}\/{user}", "name": "voto.confirmar", "action": "App\Http\Controllers\VotoController@confirmVote" }, { "host": null, "methods": ["POST"], "uri": "voto\/voto", "name": "voto.voto.store", "action": "App\Http\Controllers\VotoController@store" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "recomendacion", "name": "recomendacion.index", "action": "App\Http\Controllers\RecomendacionController@index" }, { "host": null, "methods": ["POST"], "uri": "recomendacion", "name": "recomendacion.store", "action": "App\Http\Controllers\RecomendacionController@store" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "search", "name": "search.index", "action": "App\Http\Controllers\SearchController@index" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "live", "name": "live.index", "action": "App\Http\Controllers\LiveController@index" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "enlaconversa", "name": "enlaconversa.index", "action": "App\Http\Controllers\EnLaConversaController@index" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "laconversa", "name": "laconversa", "action": "App\Http\Controllers\EnLaConversaController@index" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "notificaciones", "name": "notificaciones.index", "action": "App\Http\Controllers\NotificacionesController@index" }, { "host": null, "methods": ["PUT"], "uri": "notificaciones\/{notificaciones}", "name": "notificaciones.update", "action": "App\Http\Controllers\NotificacionesController@update" }, { "host": null, "methods": ["PATCH"], "uri": "notificaciones\/{notificaciones}", "name": null, "action": "App\Http\Controllers\NotificacionesController@update" }, { "host": null, "methods": ["DELETE"], "uri": "notificaciones\/{notificaciones}", "name": "notificaciones.destroy", "action": "App\Http\Controllers\NotificacionesController@destroy" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "caracteristicas", "name": "caracteristicas.index", "action": "App\Http\Controllers\CaracteristicasController@index" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "caracteristicas\/{caracteristicas}", "name": "caracteristicas.show", "action": "App\Http\Controllers\CaracteristicasController@show" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "breadcrumb", "name": "breadcrumb", "action": "App\Http\Controllers\HomeController@breadcrumb" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "terminos", "name": "terminos", "action": "App\Http\Controllers\HomeController@terminos" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "privacidad", "name": "privacidad", "action": "App\Http\Controllers\HomeController@privacidad" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "politicaventas", "name": "politicaventas", "action": "App\Http\Controllers\HomeController@politicaventas" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "terminos-mentoria", "name": "terminos-mentoria", "action": "App\Http\Controllers\HomeController@terminosmentoria" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "step\/confirmar", "name": "step.confirmar", "action": "AppHttpControllersUsuarioController@confirm" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "step\/perfil", "name": "step.perfil", "action": "AppHttpControllersUsuarioController@confirmprofile" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "step\/canales", "name": "step.canales", "action": "AppHttpControllersUsuarioController@channelschoice" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "step\/entidad", "name": "step.entidad", "action": "AppHttpControllersUsuarioController@createentity" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "step\/terminos", "name": "step.terminos.index", "action": "App\Http\Controllers\TerminosController@index" }, { "host": null, "methods": ["POST"], "uri": "step\/terminos", "name": "step.terminos.store", "action": "App\Http\Controllers\TerminosController@store" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "step\/politicaventas", "name": "step.politicaventas.index", "action": "App\Http\Controllers\PoliticaVentasController@index" }, { "host": null, "methods": ["POST"], "uri": "step\/politicaventas", "name": "step.politicaventas.store", "action": "App\Http\Controllers\PoliticaVentasController@store" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "step\/compromiso", "name": "step.compromiso.index", "action": "App\Http\Controllers\CartaCompromisoController@index" }, { "host": null, "methods": ["POST"], "uri": "step\/compromiso", "name": "step.compromiso.store", "action": "App\Http\Controllers\CartaCompromisoController@store" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "step\/compromiso\/{compromiso}", "name": "step.compromiso.show", "action": "App\Http\Controllers\CartaCompromisoController@show" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "step\/compromiso\/{compromiso}\/edit", "name": "step.compromiso.edit", "action": "App\Http\Controllers\CartaCompromisoController@edit" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "confirmar\/persona\/{user}", "name": "confirmar.persona", "action": "App\Http\Controllers\AuthController@profilePerson" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "confirmar\/entidad\/{user}", "name": "confirmar.entidad", "action": "App\Http\Controllers\AuthController@profileEntity" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "api\/convocatoria\/informe\/{informe}", "name": "api.convocatoria.informe.show", "action": "App\Http\Controllers\Api\Convocatoria\InformeController@show" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "api\/comunidad", "name": "api.comunidad.index", "action": "App\Http\Controllers\Api\ComunidadController@index" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "api\/curso", "name": "api.curso.index", "action": "App\Http\Controllers\Api\CursoController@index" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "api\/blog", "name": "api.blog.index", "action": "App\Http\Controllers\Api\BlogController@index" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "api\/evento", "name": "api.evento.index", "action": "App\Http\Controllers\Api\EventoController@index" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "api\/foro", "name": "api.foro.index", "action": "App\Http\Controllers\Api\ForoController@index" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "api\/foro\/{foro}", "name": "api.foro.show", "action": "App\Http\Controllers\Api\ForoController@show" }, { "host": null, "methods": ["GET", "HEAD"], "uri": "{slug}", "name": "landing", "action": "App\Http\Controllers\AuthController@show" }],
            prefix: '',

            route: function route(name, parameters, _route) {
                _route = _route || this.getByName(name);

                if (!_route) {
                    return undefined;
                }

                return this.toRoute(_route, parameters);
            },

            url: function url(_url, parameters) {
                parameters = parameters || [];

                var uri = _url + '/' + parameters.join('/');

                return this.getCorrectUrl(uri);
            },

            toRoute: function toRoute(route, parameters) {
                var uri = this.replaceNamedParameters(route.uri, parameters);
                var qs = this.getRouteQueryString(parameters);

                if (this.absolute && this.isOtherHost(route)) {
                    return "//" + route.host + "/" + uri + qs;
                }

                return this.getCorrectUrl(uri + qs);
            },

            isOtherHost: function isOtherHost(route) {
                return route.host && route.host != window.location.hostname;
            },

            replaceNamedParameters: function replaceNamedParameters(uri, parameters) {
                uri = uri.replace(/\{(.*?)\??\}/g, function (match, key) {
                    if (parameters.hasOwnProperty(key)) {
                        var value = parameters[key];
                        delete parameters[key];
                        return value;
                    } else {
                        return match;
                    }
                });

                // Strip out any optional parameters that were not given
                uri = uri.replace(/\/\{.*?\?\}/g, '');

                return uri;
            },

            getRouteQueryString: function getRouteQueryString(parameters) {
                var qs = [];
                for (var key in parameters) {
                    if (parameters.hasOwnProperty(key)) {
                        qs.push(key + '=' + parameters[key]);
                    }
                }

                if (qs.length < 1) {
                    return '';
                }

                return '?' + qs.join('&');
            },

            getByName: function getByName(name) {
                for (var key in this.routes) {
                    if (this.routes.hasOwnProperty(key) && this.routes[key].name === name) {
                        return this.routes[key];
                    }
                }
            },

            getByAction: function getByAction(action) {
                for (var key in this.routes) {
                    if (this.routes.hasOwnProperty(key) && this.routes[key].action === action) {
                        return this.routes[key];
                    }
                }
            },

            getCorrectUrl: function getCorrectUrl(uri) {
                var url = this.prefix + '/' + uri.replace(/^\/?/, '');

                if (!this.absolute) {
                    return url;
                }

                return this.rootUrl.replace('/\/?$/', '') + url;
            }
        };

        var getLinkAttributes = function getLinkAttributes(attributes) {
            if (!attributes) {
                return '';
            }

            var attrs = [];
            for (var key in attributes) {
                if (attributes.hasOwnProperty(key)) {
                    attrs.push(key + '="' + attributes[key] + '"');
                }
            }

            return attrs.join(' ');
        };

        var getHtmlLink = function getHtmlLink(url, title, attributes) {
            title = title || url;
            attributes = getLinkAttributes(attributes);

            return '<a href="' + url + '" ' + attributes + '>' + title + '</a>';
        };

        return {
            // Generate a url for a given controller action.
            // Route.action('HomeController@getIndex', [params = {}])
            action: function action(name, parameters) {
                parameters = parameters || {};

                return routes.route(name, parameters, routes.getByAction(name));
            },

            // Generate a url for a given named route.
            // Route.route('routeName', [params = {}])
            route: function route(_route2, parameters) {
                parameters = parameters || {};

                return routes.route(_route2, parameters);
            },

            // Generate a fully qualified URL to the given path.
            // Route.route('url', [params = {}])
            url: function url(route, parameters) {
                parameters = parameters || {};

                return routes.url(route, parameters);
            },

            // Generate a html link to the given url.
            // Route.link_to('foo/bar', [title = url], [attributes = {}])
            link_to: function link_to(url, title, attributes) {
                url = this.url(url);

                return getHtmlLink(url, title, attributes);
            },

            // Generate a html link to the given route.
            // Route.link_to_route('route.name', [title=url], [parameters = {}], [attributes = {}])
            link_to_route: function link_to_route(route, title, parameters, attributes) {
                var url = this.route(route, parameters);

                return getHtmlLink(url, title, attributes);
            },

            // Generate a html link to the given controller action.
            // Route.link_to_action('HomeController@getIndex', [title=url], [parameters = {}], [attributes = {}])
            link_to_action: function link_to_action(action, title, parameters, attributes) {
                var url = this.action(action, parameters);

                return getHtmlLink(url, title, attributes);
            }

        };
    }.call(this);

    /**
     * Expose the class either via AMD, CommonJS or the global object
     */
    if (typeof define === 'function' && define.amd) {
        define(function () {
            return laroute;
        });
    } else if ((typeof module === "undefined" ? "undefined" : _typeof(module)) === 'object' && module.exports) {
        module.exports = laroute;
    } else {
        window.Route = laroute;
    }
}).call(undefined);

},{}],52:[function(require,module,exports){
(function (process,global){
'use strict';

var _typeof = typeof Symbol === "function" && typeof Symbol.iterator === "symbol" ? function (obj) { return typeof obj; } : function (obj) { return obj && typeof Symbol === "function" && obj.constructor === Symbol && obj !== Symbol.prototype ? "symbol" : typeof obj; };

/**
 * Utilities for seg component
 *
 */
(function (factory) {
    if (typeof define === 'function' && define.amd) {
        // AMD. Register as an anonymous module.
        define(['jquery', window, window.document], factory);
    } else if ((typeof module === 'undefined' ? 'undefined' : _typeof(module)) === 'object' && module.exports) {
        // Node/CommonJS
        if (global) {
            exports.default = factory((typeof window !== "undefined" ? window['jQuery'] : typeof global !== "undefined" ? global['jQuery'] : null), global, global.document);
            module.exports = exports['default'];
        } else {
            exports.default = factory(window.jQuery || (typeof window !== "undefined" ? window['jQuery'] : typeof global !== "undefined" ? global['jQuery'] : null), window, window.document);
            module.exports = exports['default'];
        }
    } else {
        // Browser globals
        window.Misc = factory(window.jQuery, window, window.document);
    }
})(function ($, window, document, undefined) {

    var Misc = {
        /**
         *  Serialize form into json format
         *
         *  @param { string } name class or id of the html element to embed the loader
         *  @return { object } form into json
         *
         */
        formToJson: function formToJson(selector) {

            var o = {},
                a = [];

            a = $(selector).serializeArray();

            $.each(a, function () {
                if (o[this.name] !== undefined) {
                    if (!o[this.name].push) {
                        o[this.name] = [o[this.name]];
                    }

                    o[this.name].push(this.value || '');
                } else {
                    o[this.name] = this.value || '';
                }
            });

            return o;
        }

        /**
          * Helps in the process of making a ajax requests
          *
          * @param { object } Options for configuring the ajax request
          * @param { object } data object to be sent
          */
        , ajaxHandler: function ajaxHandler(options, data) {

            var result,
                defaults = {
                type: 'post',
                url: 'index.php',
                data: data,
                async: false,
                success: function success(data) {
                    result = data;
                },

                error: function error(XMLHttpRequest, textStatus, errorThrown) {
                    console.log("error :" + XMLHttpRequest.responseText);
                }

                // Merge defaults and options
            };options = $.extend({}, defaults, options);

            // Do the ajax request
            $.ajax(options);

            // Return the response object
            return result;
        }

        /**
        * Given an array of required fields, this function
        * checks whether the second argument have them
        */
        , validateEmptyFields: function validateEmptyFields(required, objectData, errors) {

            $.each(required, function (key, value) {

                if (objectData[value] == null || objectData[value] == "") {

                    errors.push(value);
                }
            });

            return errors;
        }

        /**
        * Given an array of required fields, this function
        * checks whether the second argument have them
        */
        , validateEmptyObjectAttrs: function validateEmptyObjectAttrs(_object, errors) {

            $.each(_object, function (key, value) {

                if (value == null || value == "") {

                    errors.push(key);
                }
            });

            return errors;
        }

        /**
        *
        * Validate only numbers
        * @param { string } the string to validate
        *
        */
        , justNumbers: function justNumbers(value) {

            var pattern = /^\d+$/,
                exp = new RegExp(pattern);

            if (typeof value == 'undefined') return false;

            return exp.test(value);
        }

        /**
        *
        * Validate only letters
        * @param { string } the string to validate
        *
        */
        , justLetters: function justLetters(value) {

            var pattern = /^[ñA-Za-z _]*[ñA-Za-z][ñA-Za-z _]*$/,
                exp = new RegExp(pattern);

            if (typeof value == 'undefined') return false;

            return exp.test(value);
        }

        /**
        * Converts latin string to anglo
        *
        * @param { string } the string to be sanitized
        * @param { bool } numbers are allowed or not
        * @param { bool } special characters are allowed or not
        * @param { bool } blank spaces are allowed or not
        * @param { string } blank spaces are allowed or not
        * @param { string } blank spaces are replaced to
        * @return { string } the string sanitized
        *
        */
        , latinToAnglo: function latinToAnglo(value, allowNumbers, allowSpecial, allowSpaces, replace) {

            if (typeof replace == 'undefined' || replace == null) replace = '';

            value = value.replace(/[ÀÁÂÃÄÅ]/, "A");
            value = value.replace(/[àáâãäå]/, "a");
            value = value.replace(/[ÈÉÊË]/, "E");
            value = value.replace(/[èéêë]/, "e");
            value = value.replace(/[íìîï]/, "i");
            value = value.replace(/[ÍÌÎÏ]/, "I");
            value = value.replace(/[óòôö]/, "o");
            value = value.replace(/[ÒÓÔÖ]/, "O");
            value = value.replace(/[úùûü]/, "u");
            value = value.replace(/[ÚÙÛÜ]/, "U");
            value = value.replace(/[çÇ]/, "c");
            value = value.replace(/[ñ]/, "n");
            value = value.replace(/[Ñ]/, "N");

            if (!allowNumbers) value = value.replace(/[1234567890]/g, '');

            if (!allowSpecial) value = value.replace(/[&\/\\#,+()$~%.'":*?<>{}]/g, '');

            if (!allowSpaces) value = value.replace(/[  ]/g, replace);

            return value;
        }

        /**
        * Check whether an string is a correct email
        * @param { str } String to test
        * @return { bool }
        */
        , isEmail: function isEmail(string) {

            var emailExpression = /^([a-zA-Z0-9_\.\-])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;

            return emailExpression.test(string);
        }

        /**
        * Sets a countdown
        *
        * @param { object } arguments to set: count, limit, selector, callback
        * @return { function } the callback passed, return otherwise
        *
        */
        , setCountdown: function setCountdown(args) {

            var counter = setInterval(reverse, 1000); //1000 will  run it every 1 second

            function reverse() {

                args.count = args.count - 1;

                if (args.count <= args.limit) {

                    clearInterval(counter);

                    if (args.callback !== null) {

                        args.callback.call();
                    }

                    return;
                }

                $(args.selector).text(args.count);
            }
        }

        /**
        * Sets a countdown a display the text in a HTML Object, triggers a function callback when reaches the limit
        *
        * @param { object } args with data {
                     duration: ( int ) duration in milliseconds
                ,   interval: ( int ) interval of the count down in milliseconds
                ,   limit: ( int ) limit until callback executes
                ,   selector: ( string ) jQuery selector string
                ,   callback: ( function ) function callback
            }
        *
        * @return { function } Callback function
        *
        */
        , humanCountDown: function humanCountDown(args) {

            var counter = setInterval(humanReverse, 1000),
                _this = this;

            function humanReverse() {

                args.duration = args.duration - args.interval;

                var mom = moment(args.duration).format('mm:ss');

                if (args.duration < args.limit) {

                    clearInterval(counter);

                    if (args.callback !== null) {

                        args.callback.call();
                    }

                    return;
                }

                $(args.selector).text(mom);
            }
        },

        showNotification: function showNotification(type, message, time) {

            var div = $('<div>'),
                span = $('<span>'),
                elmIcon = $('<i>');

            span.html(message);

            div.addClass('global-notification');
            div.addClass(type); //error, success, warning, info
            div.css('display', 'none');
            div.append(elmIcon);
            div.append(span);

            $('body').append(div);
            $('.global-notification').fadeIn();

            // $( '.global-notification' ).removeClass( 'error, success, warning, info' );
            // $( '.global-notification' ).addClass( type );
            // $( '.global-notification' ).text( message );
            // $( '.global-notification' ).fadeIn();

            this.closeOnClickOut(div[0], true);

            if (time != 0) {
                setTimeout(function () {
                    $('.global-notification').fadeOut('normal', function () {
                        $(this).remove();
                    });
                }, time);
                return;
            }
        }

        /**
        * validates if object is empty
        *
        */
        , isEmptyObject: function isEmptyObject(obj) {

            // Speed up calls to hasOwnProperty
            var hasOwnProperty = Object.prototype.hasOwnProperty;

            // null and undefined are "empty"
            if (obj == null) return true;

            // Assume if it has a length property with a non-zero value
            // that that property is correct.
            if (obj.length && obj.length > 0) return false;
            if (obj.length === 0) return true;

            // Otherwise, does it have any properties of its own?
            // Note that this doesn't handle
            // toString and toValue enumeration bugs in IE < 9
            for (var key in obj) {
                if (hasOwnProperty.call(obj, key)) return false;
            }

            return true;
        }

        /**
        * Hides an element when it is clicked outiside
        * @param { string } string for the jQuery selector like: ".my-class"
        * @return { null }
        */
        , closeOnClickOut: function closeOnClickOut(selector, remove, callback) {

            if (typeof remove == 'undefined') ;
            remove = false;

            $(document).mouseup(function (e) {

                if (!$(selector).is(":visible")) {
                    return;
                }

                if ($(selector).has(e.target).length === 0) {

                    if (remove) {
                        $(selector).fadeOut('normal', function () {
                            $(this).remove();
                        });
                    } else {
                        $(selector).fadeOut();
                    }
                    if (callback != null) {
                        callback.call();
                    }
                }
            });
        }

        /**
        * Sets dots in numbers
        *
        * @param { numeric } the number to be changed
        * @return { string } the number with dots
        *
        */
        , numberDots: function numberDots(num) {

            var number = new String(num);

            var result = '';

            while (number.length > 3) {

                result = '.' + number.substr(number.length - 3) + result;

                number = number.substring(0, number.length - 3);
            }

            result = number + result;

            return result;
        }

        /**
        * Clear all window intervals started previously
        *
        */
        , clearAllIntervals: function clearAllIntervals() {

            var interval_id = window.setInterval("", 9999);
            // Get a reference to the last interval +1
            for (var i = 1; i < interval_id; i++) {
                window.clearInterval(i);
            }
        }

        /**
        * Show modal window and render a template, runs a callback function too
        *
        * @param { object } configuration object {
               @param { string } modal header title
            , @param { string } html content
            , @param { numeric } width
            , @param { numeric } height
            , @param { function } a callback function to be called after show
        }
        *
        */
        , showModalWindow: function showModalWindow(config) {
            // console.log( config );

            if (!{}.toString.call(config).slice(8, -1) === 'Object') return;

            var modalHtml = '<div class="modal-over-screen"></div><div class="box-modal-single">';
            modalHtml += '<a href="../images" class="close-modal-button"></a>';
            if (_typeof(config.title) != undefined) {
                modalHtml += '<h4 class="title-modal-single">' + config.title + '</h4>';
            }
            modalHtml += '<div class="content-modal-single">' + config.content + '</div>';
            modalHtml += '</div>';

            $('body ').append(modalHtml);

            //estilos a la ventana modal
            $('.box-modal-pqr').css({
                'display': 'none',
                'position': 'fixed',
                'z-index': '99999',
                'left': '50%',
                'top': '50%',
                'width': config.width - 28,
                'height': config.height - 28,
                'margin-left': '-' + config.width / 2 + 'px',
                'margin-top': '-' + config.height / 2 + 'px'
            });

            //estilos a la pantalla negra de fondo
            $('.modal-over-screen').css({
                'display': 'none',
                'position': 'fixed',
                'top': '0',
                'left': '0',
                'width': '100%',
                'height': '100%',
                'z-index': '9999',
                'background-color': 'rgba(0, 0, 0, 0.5)',
                'color': '#FFF'
            });

            //estilos a el contenido que se le pasa
            $('.content-modal-pqr').css({
                'width': '100%',
                'height': '100%'
            });

            $('.titulo-modal-pqr').css({
                'text-align': 'left',
                'margin': '0px',
                'padding': '0px',
                'font-family': 'Open Sans',
                'font-style': 'italic',
                'font-weight': 'bold',
                'font-size': '16px',
                'color': '#E02229'
            });

            $('.modal-over-screen').fadeIn();
            $('.box-modal-pqr').fadeIn();

            this.closeModalWindow();

            // runs a callback after show
            if (typeof callback != 'undefined') {
                callback.call();
            }
        }

        /**
        * Close modal window
        *
        */
        , closeModalWindow: function closeModalWindow() {

            var callback_remove = function callback_remove() {
                $(this).remove();
            };

            $(document).ready(function () {

                $('body').delegate('.close-modal-button', 'click', function (e) {

                    e.preventDefault();

                    $('.content-modal-pqr').html('');
                    $('.modal-over-screen').fadeOut('normal', callback_remove);
                    $('.box-modal-pqr').fadeOut('normal', callback_remove);
                });

                $('body').delegate('.modal-over-screen', 'click', function (e) {

                    $('.content-modal-pqr').html('');
                    $('.modal-over-screen').fadeOut('normal', callback_remove);
                    $('.box-modal-pqr').fadeOut('normal', callback_remove);
                });
            });

            // Esc key press
            $(document).keyup(function (e) {

                var keyCode = e.which || e.keyCode;

                if (keyCode == 27) {
                    $('.content-modal-pqr').html('');
                    $('.modal-over-screen').fadeOut('normal', callback_remove);
                    $('.box-modal-pqr').fadeOut('normal', callback_remove);
                }
            });
        }

        /**
        * Close modal window
        *
        */
        , _closeModalWindow: function _closeModalWindow() {

            $('.box-modal-pqr .body').html('');
            $('.modal-over-screen').fadeOut();
            $('.box-modal-pqr').fadeOut();
        }

        /**
        *
        *
        */
        , htmlEntities: function htmlEntities(str) {
            return String(str).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
        }

        /**
        * Parse a json string to JS format
        *
        */
        , jsonToObject: function jsonToObject(text) {

            text = text.replace(/'/g, '"');

            var object = JSON.parse(text, function (key, value) {
                var type;
                if (value && (typeof value === 'undefined' ? 'undefined' : _typeof(value)) === 'object') {
                    type = value.type;
                    if (typeof type === 'string' && typeof window[type] === 'function') {
                        return new window[type](value);
                    }
                }
                return value;
            });

            return object;
        }

        /**
        * Gets any elements from array in random and withot repeat
        *
        * @param { array } array of elements
        * @param { numeric } number of items to be get
        *
        *
        */
        , randomFrom: function randomFrom(array, n) {
            var at = 0;
            var tmp,
                current,
                top = array.length;

            if (top) while (--top && at++ < n) {
                current = Math.floor(Math.random() * (top - 1));
                tmp = array[current];
                array[current] = array[top];
                array[top] = tmp;
            }

            return array.slice(-n);
        }

        /**
        * Customize some functions from Date
        *
        */
        , customizeDate: function customizeDate() {

            Date.prototype.getHoursTwoDigits = function () {
                var retval = this.getHours();
                if (retval < 10) {
                    return "0" + retval.toString();
                } else {
                    return retval.toString();
                }
            };

            Date.prototype.getMinutesTwoDigits = function () {
                var retval = this.getMinutes();
                if (retval < 10) {
                    return "0" + retval.toString();
                } else {
                    return retval.toString();
                }
            };
        }

        /**
        * Redirect to an specific url or refresh the page
        * @param { string } the url to be redirect to
        *
        */
        , redirect: function redirect(url) {
            if (url != undefined && url != '' && this.isUrl(url)) {
                window.location = url;
            } else {
                window.location.reload();
            }
        }

        /**
            * random array
            *
            * @param { Array } the number to be changed
            * @return { Array } the number with dots
            *
            */
        , shuffle: function shuffle(array) {
            var j, temp;
            for (var i = array.length - 1; i > 0; i--) {
                j = Math.floor(Math.random() * (i + 1));
                temp = array[i];
                array[i] = array[j];
                array[j] = temp;
            }
            return array;
        }

        /**
        * metodo rtrim como el del lenguaje php
        */
        , rtrim: function rtrim(str, filter) {

            if (str === null || str === undefined) return str;

            filter || (filter = '\\s|\\&nbsp;');

            var pattern = new RegExp('(' + filter + ')*$', 'g');
            return str.toString().replace(pattern, "");
        }

        /**
        * metodo ltrim como el del lenguaje php
        */
        , ltrim: function ltrim(str, filter) {

            if (str === null || str === undefined) return str;

            filter || (filter = '\\s|\\&nbsp;');

            var pattern = new RegExp('^(' + filter + ')*', 'g');
            return str.toString().replace(pattern, "");
        }

        /**
        * metodo trim como el del lenguaje php
        */
        , trim: function trim(str, filter) {

            filter || (filter = '\\s|\\&nbsp;');
            return this.ltrim(this.rtrim(str, filter), filter);
        }

        /**
        * validate the urls
        */
        , isUrl: function isUrl(str) {

            // var patt = /^(http[s]?:\/\/(www\.)?|ftp:\/\/(www\.)?|www\.){1}([0-9A-Za-z-\.@:%_\+~#=]+)+\.[a-zA-Z]{2,3}(\/([^\n\r\s])*)?(\?([^\n\r\s])*)?/i;
            var patt = /^(http[s]?:\/\/(www\.)?|ftp:\/\/(www\.)?|www\.){1}([0-9A-Za-z-\.@:%_\+~#=]+)+(\/(.)*)?(\?(.)*)?/i;

            return patt.test(str);
        }

        /**
         * extrac the urls
         */
        , pullUrl: function pullUrl(str) {

            var patt = /((http[s]?:\/\/(www\.)?|ftp:\/\/(www\.)?|www\.){1}([0-9A-Za-z-\.@:%_\+~#=]+)+\.[a-zA-Z]{2,3}(\/([^\n\r\s])*)?(\?([^\n\r\s])*)?)/gi;

            var _return = patt.exec(str);

            if ({}.toString.call(_return).slice(8, -1) === 'Array') return _return[0];

            return _return;
        }

        /**
         * wrap url to a link element
         */
        , urlWrapLink: function urlWrapLink(str) {

            var patt = /((http[s]?:\/\/(www\.)?|ftp:\/\/(www\.)?|www\.){1}([0-9A-Za-z-\.@:%_\+~#=]+)+\.[a-zA-Z]{2,3}(\/([^\n\r\s])*)?(\?([^\n\r\s])*)?)/gi;

            return str.replace(patt, '<a href="$&" target="_blank">$&</a>');
        }

        /**
         * Sets a loading spinner in a box
         * @param { selector } String|Object Selector jQuery
         * @param { text } String Message of alert
         */
        , setSpinner: function setSpinner(selector, text) {
            text || (text = '');
            if (!selector) return;

            var $spinner = $(selector).find('.wrapper-spinner').length ? $(selector).find('.wrapper-spinner') : $('<div class="wrapper-spinner">');

            $spinner.html('<div class="inner-spinner"><div class="loader">Loading...</div></div>');
            if (text.length) {
                $spinner.find('> .inner-spinner').prepend('<p>' + text + '</p>');
            }

            // attach the spinner to the selector
            $spinner.appendTo(selector);

            $spinner.each(function (index, elm) {

                var $parent = $(elm).parent();
                var parentWidth = $parent.outerWidth(true);
                var parentHeight = $parent.outerHeight(true);

                $(elm).css({
                    'display': 'block',
                    'position': 'absolute',
                    'opacity': '0.9',
                    'top': '0px',
                    'left': '0px',
                    'width': parentWidth,
                    'min-height': '50px',
                    'height': '100%',
                    'z-index': '50'
                }).find('.inner-spinner').css({
                    'display': 'block',
                    'position': 'absolute',
                    'top': '50%',
                    'left': '50%'
                    // 'margin-left': function (dim) {
                    //     return '-'+ ( $(this).outerWidth(true) / 2 ) +'px';
                    // },
                    // 'margin-top': function (dim) {
                    //     return '-'+ ( $(this).outerHeight(true) / 2 ) +'px';
                    // }
                }).end().parent().css({
                    'position': function position(indx, pos) {

                        var posUp = pos;
                        if (posUp == 'static') posUp = 'relative';
                        return posUp;
                    },
                    'min-height': function minHeight(dim) {
                        return $(elm).css('min-height');
                    }
                });
            });
        }

        /**
         * Removes the loading spinner and trigger a callback
         * @param { time } Integer timeout
         * @param { callback } Function
         * @param { wrap } String|Object wrapper jQuery element
         * @return { type } return description
         */
        , removeSpinner: function removeSpinner(options) {

            options || (options = {});

            var defaults = {
                'time': 0,
                'callback': null,
                'wrap': 'body',
                'direct': false
            },
                settings = {};

            settings = $.extend({}, defaults, options);

            var selector = settings.direct && settings.wrap ? '> .wrapper-spinner' : '.wrapper-spinner',
                $selector = null;

            // Remove spinner of parent element if wrap is passed
            if ($.prototype.isPrototypeOf(settings.wrap)) {
                $selector = settings.wrap.find(selector);
            } else if (settings.wrap) {
                $selector = $(settings.wrap).find(selector);
            } else {
                $selector = $(selector);
            }

            setTimeout(function () {

                $selector.remove();
                if ({}.toString.call(settings.callback).slice(8, -1) === 'Function') settings.callback.call();
            }, settings.time);

            return;
        }

        /**
        * convierte por el momento links de youtube a url embed
        * @param { String } url video
        * @return { String } url video embed
        */
        , convertVideoEmbed: function convertVideoEmbed(urlVideo, type) {
            urlVideo = this.trim(urlVideo);
            type || (type = 'default');
            var isVideo = false;

            if (!this.isUrl(urlVideo)) {
                return '';
            }

            var patt = null;
            var convertVideo = {
                'youtube': function youtube(type) {
                    patt = /watch\?v\=/gi;

                    switch (type.toLowerCase()) {
                        case 'videoid':
                            patt = /^(http[s]?:\/\/(www\.)?|ftp:\/\/(www\.)?|www\.){1}youtube\.com\/(watch\?v=|v\/|embed\/)/i;
                            break;

                        case 'watch':
                            patt = /(v\/|u\/\w\/|embed\/|\&v=)/gi;
                            break;

                        case 'embed':
                            patt || (patt = patt);
                            break;

                        default:
                            patt = '';break;
                    }

                    var typeEmbed = {
                        'embed': 'embed/',
                        'swfobject': 'v/',
                        'videoid': '',
                        'default': 'embed/',
                        'watch': 'watch?v='
                    };

                    urlVideo = urlVideo.replace(patt, typeEmbed[type]);
                },
                'youtu.be': function youtuBe(type) {
                    patt = /^http[s]?:\/\/youtu\.be\/([\w]+)/gi;

                    switch (type.toLowerCase()) {
                        case 'videoid':
                            patt = /^(http[s]?:\/\/youtu\.be\/)/gi;
                            break;

                        case 'embed':
                            patt || (patt = patt);
                            break;

                        default:
                            patt = '';break;
                    }

                    var typeEmbed = {
                        'embed': 'https://www.youtube.com/embed/$1',
                        'swfobject': 'https://www.youtube.com/v/$1',
                        'videoid': '',
                        'default': 'https://www.youtube.com/embed/$1',
                        'watch': 'https://www.youtube.com/watch?v=$1'
                    };

                    urlVideo = urlVideo.replace(patt, typeEmbed[type]);
                },
                'vimeo': function vimeo(type) {},
                'default': function _default(type) {/*urlVideo = false;*/}
            };

            $.each(convertVideo, function (index, value) {

                if (urlVideo.search(index) !== -1) {
                    convertVideo[index](type);
                    isVideo = true;
                }
            });

            if (!isVideo) {
                convertVideo['default'](type);
            }

            return urlVideo;
        }
        /**
        * formatear fecha a lenguaje humano
        * @param { Object | String } date
        * @return { String } date formate
        */
        , formatDateSpanish: function formatDateSpanish(fecha, mark) {

            // var reg = /^\d{4}\-\d{2}\-\d{2}\s\d{2}\:\d{2}:\d{2}$/;
            //  reg.test( fecha );

            if (typeof mark == 'undefined') mark = false;

            var dayNames = ["Domingo", "Lunes", "Martes", "Miercoles", "Jueves", "Viernes", "Sabado"],
                monthNames = ["Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"];

            if (!fecha instanceof Date) return false;

            var curr_date = fecha.getDate();
            var curr_month = fecha.getMonth();
            var curr_year = fecha.getFullYear();

            var strReturn = monthNames[curr_month] + ' ' + curr_date + ' de ' + curr_year;

            if (mark) {

                var date_day = curr_date,
                    date_month = curr_month + 1,
                    date_year = curr_year;

                if (date_day.length == 1) date_day = '0' + date_day;

                if (date_month.length == 1) date_month = '0' + date_month;

                strReturn = date_year + '-' + date_month + '-' + date_day;
            }

            return strReturn;
        }

        /**
         * Build URI with route and base url
         */
        , urlFull: function urlFull(route) {
            var baseUrl = typeof process !== 'undefined' && process.env.host ? process.env.NODE_ENV !== 'production' || process.env.TEST ? process.env.host + process.env.BASE_PATHNAME : process.env.host : document.url;

            if (!this.isUrl(baseUrl) || this.isUrl(route)) {
                return route;
            }

            route || (route = '');
            var patt = /^\//;
            patt.test(route) || (route = '/' + route);

            return baseUrl + route;
        }

        /**
         * Show Alert box
         * @param Object options
         */
        , showAlertBox: function showAlertBox(options) {

            options || (options = {});

            var defaults = {
                'text': '',
                'wrapper': 'body',
                'type': '',
                'close': true,
                'closeTime': 0,
                'speedOpen': 'slow',
                'speedClose': 'slow'
            },
                settings = {};

            settings = $.extend({}, defaults, options);

            var $alertBox = $('<div>'),
                contentHtml = '<i class="fa icon-alert"></i><span>' + settings.text + '</span>';

            $alertBox.attr({ 'class': 'alert-box-tp', 'tabindex': 0, 'data-alert': '' }).css({ 'display': 'none' }).addClass(settings.type);

            if (settings.close) contentHtml += '<a href="#" class="close">&times;</a>';

            $alertBox.html(contentHtml);

            //comprobar si ya existe la alerta en el elemento wrapper
            if ($(settings.wrapper).find('> .alert-box-tp').length) {
                $alertBox = $(settings.wrapper).find('> .alert-box-tp');
                $alertBox.find('> span').html(settings.text).end().addClass(settings.type).slideDown(settings.speedOpen);
            } else {
                $(settings.wrapper).prepend($alertBox);
                $alertBox.slideDown(settings.speedOpen);
            }

            if (settings.closeTime > 0 && $.isNumeric(settings.closeTime)) {
                $alertBox.delay(settings.closeTime).slideUp(settings.speedClose);
            }

            $alertBox.foundation('alert', 'reflow');
        }

        /**
         * Show notice box
         * @param Object options
         */
        , showNoticeBox: function showNoticeBox(options) {

            options || (options = {});

            var defaults = {
                'text': '',
                'wrapper': 'body',
                'type': '',
                'close': true,
                'closeTime': 0,
                'speedOpen': 'slow',
                'speedClose': 'slow'
            },
                settings = {};

            settings = $.extend({}, defaults, options);

            var $noticeBox = $('<div>'),
                contentHtml = '<i class="fa icon-alert"></i><span>' + settings.text + '</span>';

            $noticeBox.attr({ 'class': 'notice-box-tp', 'tabindex': 0, 'data-alert': '' }).css({ 'display': 'none' }).addClass(settings.type);

            if (settings.close) contentHtml += '<a href="#" class="close">&times;</a>';

            $noticeBox.html(contentHtml);

            console.log(' -> ', settings.wrapper, $(settings.wrapper).find('.notice-box-tp'));

            //comprobar si ya existe la alerta en el elemento wrapper
            if ($(settings.wrapper).find('.notice-box-tp').length) {
                $noticeBox = $(settings.wrapper).find('.notice-box-tp');
                $noticeBox.find('> span').html(settings.text).end().addClass(settings.type).slideDown(settings.speedOpen);
            } else {
                $(settings.wrapper).prepend($noticeBox);
                $noticeBox.slideDown(settings.speedOpen);
            }

            if (settings.closeTime > 0 && $.isNumeric(settings.closeTime)) {
                $noticeBox.delay(settings.closeTime).slideUp(settings.speedClose);
            }

            $noticeBox.foundation('alert', 'reflow');
        }

        /**
        * Anchor with animation
        * @param Object options
        */
        , anchorJumpTo: function anchorJumpTo(options) {

            options || (options = {});

            var defaults = {
                'parentDelegate': 'body',
                'anchorLink': '',
                'duration': 500,
                'easing': 'swing',
                'complete': null,
                'gutter': 0,
                'activation': false
            },
                settings = {};

            settings = $.extend({}, defaults, options);
            var $parentDeleg = '';

            if ($.prototype.isPrototypeOf(settings.parentDelegate)) {
                $parentDeleg = settings.parentDelegate;
            } else {
                $parentDeleg = $(settings.parentDelegate);
            }

            $parentDeleg.on('click', settings.anchorLink, function (event) {
                event.preventDefault();
                // event.stopPropagation();
                $target = $($(this).attr("href"));

                if (navigator.userAgent.match(/(iPod|iPhone|iPad|Android)/)) {
                    window.scrollTo(0, $target.offset().top + settings.gutter); // first value for left offset, second value for top offset
                } else {

                    $("html, body").animate({
                        scrollTop: $target.offset().top + settings.gutter + "px"
                    }, {
                        duration: settings.duration,
                        easing: settings.easing,
                        complete: settings.complete
                    });
                }

                if (settings.activation) {
                    $parentDeleg.find(settings.anchorLink).parent().removeClass('active');
                    $(this).parent().addClass('active');
                }
            });
        }

        /**
        * Parse String True or false to Boolean value
        * @param String str
        */
        , strToBool: function strToBool(str) {

            return (/^(true|1)$/i.test(str.toString())
            );
        }

        /**
        * Removes html tags
        * @param String str
        */
        , stripTags: function stripTags(str, tags) {

            tags || (tags = 'a-z0-9');
            if (str === null || str === undefined) return str;

            // var pattern = /(<\?[a-z]*(\s[^>]*)?\?(>|$)|<!\[[a-z]*\[|\]\]>|<!DOCTYPE[^>]*?(>|$)|<\!\-\-[\s\S]*?(\-\->|$)|<[a-z\?\!\/]([a-z0-9\_\:\.])*(\s[^>]*)?(>|$))/gi;

            var pattern = new RegExp('(<\\?[' + tags + ']*(\\s[^>]*)?\\?(>|$)|<!\\[[' + tags + ']*\\[|\\]\\]>|<!DOCTYPE[^>]*?(>|$)|<\\!\\-\\-[\\s\\S]*?(\\-\\->|$)|<[' + tags + '\\?\\!\\/]([' + tags + '\\_\\:\\.])*(\\s[^>]*)?(>|$))', 'gi');

            return str.replace(pattern, "");
        }

        /**
        * Removes html tags
        * @param String str
        */
        , strToNickname: function strToNickname(str, prefix) {
            prefix || (prefix = '@');

            return prefix + str;
        }

        /**
        * link show more
        * @param Object options
        */
        , showMore: function showMore(options) {

            options || (options = {});

            var defaults = {
                'parentDelegate': document,
                'container': '.container-more',
                'maxlen': 150,
                'toggle': false

            },
                settings = {};

            settings = $.extend({}, defaults, options);
            var $container = '',
                $parentDeleg = '',
                $wrapperMore = '',
                fullContent = '',
                trunk = '';

            if ($.prototype.isPrototypeOf(settings.container)) {
                $container = settings.container;
            } else {
                $container = $(settings.container);
            }

            if ($container.find('.wrapper-more').length) return;

            $container.wrapInner('<div class="wrapper-more"></div>');
            $wrapperMore = $container.find('.wrapper-more');

            var $moreLink = $('<a href="#" class="link-more">').text('Ver más');
            var $lessLink = $('<a href="#" class="link-less">').text('Ver menos');

            $moreLink.appendTo($container);
            $lessLink.appendTo($container);

            fullContent = $wrapperMore.html();

            if ($wrapperMore.text().length > settings.maxlen) {

                trunk = $wrapperMore.text().slice(0, settings.maxlen) + "...";
                $wrapperMore.text(trunk);
            }

            $moreLink.click(function (event) {
                event.stopPropagation();
                event.preventDefault();
                $wrapperMore.html(fullContent);
                $moreLink.hide();
                $lessLink.show();
            });

            $lessLink.click(function (event) {
                event.stopPropagation();
                event.preventDefault();
                $wrapperMore.text(trunk);
                $moreLink.show();
                $lessLink.hide();
            });

            if ($wrapperMore.text().length < settings.maxlen) {

                $moreLink.hide();
                $lessLink.hide();
                return;
            }

            $moreLink.show();
            $lessLink.hide();
        }
        /**
        * link show more
        * @param Object options
        */
        , getCsrf: function getCsrf() {

            var csrf = {};

            return csrf = {
                getCookie: function getCookie(name) {
                    var cookieValue = null;
                    if (document.cookie && document.cookie != '') {
                        var cookies = document.cookie.split(';');
                        for (var i = 0; i < cookies.length; i++) {
                            var cookie = jQuery.trim(cookies[i]);
                            // Does this cookie string begin with the name we want?
                            if (cookie.substring(0, name.length + 1) == name + '=') {
                                cookieValue = decodeURIComponent(cookie.substring(name.length + 1));
                                break;
                            }
                        }
                    }
                    return cookieValue;
                },
                sameOrigin: function sameOrigin(url) {
                    // url could be relative or scheme relative or absolute
                    var host = document.location.host; // host + port
                    var protocol = document.location.protocol;
                    var sr_origin = '//' + host;
                    var origin = protocol + sr_origin;
                    // Allow absolute or scheme relative URLs to same origin
                    return url == origin || url.slice(0, origin.length + 1) == origin + '/' || url == sr_origin || url.slice(0, sr_origin.length + 1) == sr_origin + '/' ||
                    // or any other URL that isn't scheme relative or absolute i.e relative.
                    !/^(\/\/|http:|https:).*/.test(url);
                },
                safeMethod: function safeMethod(method) {
                    return (/^(GET|HEAD|OPTIONS|TRACE)$/.test(method)
                    );
                }
            };
        }

        /**
        * Check session app
        * @param { redirect } the boolean to action redirect
        */
        , checkSession: function checkSession(redirect) {
            redirect = redirect === undefined ? true : redirect;
            var login_tp = $('meta[name="login-tp"]').attr('content');

            if (parseInt(login_tp) === 1) {
                return true;
            }

            if (redirect === true) {
                this.redirect();
            }
            return false;
        }

        /**
        * get platform stata
        * @param String state
        */
        , getState: function getState(state) {

            switch (state) {
                case 'progress':
                    return 1;
                case 'review':
                    return 2;
                case 'cancelled':
                    return 3;
                case 'live':
                    return 4;
                case 'correction':
                    return 5;
                case 'confirm':
                    return 6;
                case 'confirmed':
                    return 7;
                case 'active':
                    return 8;
                case 'inactive':
                    return 9;
                case 'feedback':
                    return 10;
                case 'complete':
                    return 11;
                case 'qualified':
                    return 12;
                case 'removed':
                    return 13;
                case 'pending':
                    return 14;
                case 'evaluated':
                    return 15;
                case 'closed':
                    return 16;
                default:
                    return 'Not state identified';
            }
        }

        /**
        * get platform stata
        * @param String orientation
        */
        , getOrientation: function getOrientation(orientation) {

            switch (orientation) {
                case 'internal':
                    return 1;
                case 'external':
                    return 2;
                default:
                    return 'Not orientation identified';
            }
        }

        /**
        * get param (Default values)
        */
        , dv: function dv() {

            return {
                'avatar': 'http://static.tuproyecto.com/images/svg/no-user-image.svg'
            };
        }

        /**
        * reload social buttons share
        */
        , renderSocialBtns: function renderSocialBtns() {
            // Render twitter button share
            if (window.twttr && window.twttr.widgets) {
                window.twttr.widgets.load();
            }
            // Render facebook button share
            if (window.FB && window.FB.XFBML) {
                window.FB.XFBML.parse();
            }
            // Render linkedin button share
            if (window.IN && typeof window.IN.parse == 'function') {
                window.IN.parse();
            }
        }

        /**
        * set max length in a string
        * @param String str
        * @param Number maxlength
        * @return String strTrunk
        */
        , maxLen: function maxLen(str, maxlength, strCont) {

            if ({}.toString.call(str).slice(8, -1) !== 'String') return false;

            maxlength || (maxlength = str.length);
            strCont || (strCont = '...');

            var strTrunk = str.slice(0, maxlength);

            if (str.length != strTrunk.length) {
                strTrunk += '...';
            }

            return strTrunk;
        }

        /**
        * validate type file of attached
        * @param Numeric cod_type_attached
        * @return String inDoc
        */
        , codInDoc: function codInDoc(cod_type_attached) {

            var inDoc = _.findIndex(window._tp.inDocs, function (value, index, list) {

                var typeFile = _.findKey(window._tp.getTypeAttached, function (v, k, o) {
                    return v == cod_type_attached;
                });

                return typeFile == value;
            });

            return inDoc;
        }

        /**
        * Format time
        * @param Numeric timeInSeconds
        * @return String
        */
        , formatTime: function formatTime(timeInSeconds) {

            var sec_numb = parseInt(timeInSeconds);
            var hours = Math.floor(sec_numb / 3600);
            var minutes = Math.floor((sec_numb - hours * 3600) / 60) + hours * 60;
            var seconds = sec_numb - hours * 3600 - minutes * 60;

            if (seconds < 10) {
                seconds = "0" + seconds;
            }
            return minutes + ':' + seconds;
        }

        /**
        * get cookies
        * @param String name
        * @return Mix cookieValue
        */
        , getCookie: function getCookie(name) {
            var cookieValue = null;

            if (document.cookie && document.cookie != '') {
                var cookies = document.cookie.split(';');
                for (var i = 0; i < cookies.length; i++) {
                    var cookie = jQuery.trim(cookies[i]);
                    // Does this cookie string begin with the name we want?
                    if (cookie.substring(0, name.length + 1) == name + '=') {
                        cookieValue = decodeURIComponent(cookie.substring(name.length + 1));
                        break;
                    }
                }
            }
            return cookieValue;
        }

        /**
        * get cookies as object
        * @param String name
        * @return Object list
        */
        , parseCookies: function parseCookies(cookies) {
            cookies || (cookies = document && document.cookie);

            var list = {};

            cookies && cookies.split(';').forEach(function (cookie) {
                var parts = cookie.split('=');
                list[parts.shift().trim()] = decodeURI(parts.join('='));
            });

            return list;
        }

        /**
        * validate math expressions
        * @param String optsFun
        * @return Array matchesFun
        */
        , validateMathExpressions: function validateMathExpressions(optsFun) {

            var patt = /((p\d+)?[xy]?\d+)|(\s*[\+\-\*\/]\s*)|(\((\(?(p\d+)?[xy]?\d+(\s*[\+\-\*\/]\s*(p\d+)?([xy]?\d+)?)+\)?)+\))/g,
                pattValid = /\(?(\(?(p\d+)?([xy]?\d+)?((\s*[\+\-\*\/]\s*)(p\d+)?([xy]?\d+)?)+\)?)+\)?/g,
                matchesFun = [];

            // If the function expression is valid
            if (pattValid.test(optsFun)) {

                matchesFun = optsFun.match(patt);

                _.each(matchesFun, function (matchCal, index) {

                    if (/^\(.+\)$/.test(matchCal)) {
                        matchesFun[index] = this.validateMathExpressions(matchCal.replace(/^\(|\)$/, ''));
                    }
                }.bind(this));
            }

            return matchesFun;
        }

        /**
         * calculate average stars
         * @param average Number|String
         * @return Number 0 - 5
         */
        , inStar: function inStar(average) {
            average = parseFloat(average);

            if (average >= 4.3 && average <= 5) return 5;
            if (average >= 3.3 && average <= 4.2) return 4;
            if (average >= 2.3 && average <= 3.2) return 3;
            if (average >= 1.3 && average <= 2.2) return 2;
            if (average >= 0.3 && average <= 1.2) return 1;

            return 0;
        }

        /**
         * calculate average stars
         * @param average Number|String
         * @return Number 0 - 5
         */
        , inStarHalf: function inStarHalf(average) {
            average = parseFloat(average);

            if (average >= 4.3 && average < 4.8) return 5;
            if (average >= 3.3 && average < 3.8) return 4;
            if (average >= 2.3 && average < 2.8) return 3;
            if (average >= 1.3 && average < 1.8) return 2;
            if (average >= 0.3 && average < 0.8) return 1;

            return 0;
        }

        /**
         * set image by default
         * @param imgEl Element
         * @param imgDefault String, image's url
         */
        , imageDefault: function imageDefault(imgEl, imgDefault) {
            imgDefault || (imgDefault = '');

            if (imgEl.getAttribute('src') != imgDefault) {
                imgEl.setAttribute('src', imgDefault);
            }
        }

        /**
         * return an Error witn a message for function's required arguments
         * @param message String
         * @param type String [string, number]
         * @return Error
         */
        , argIsRequired: function argIsRequired(message, type) {
            message || (message = 'Missing parameter.');

            if (type) message + ' Expected' + type;

            throw new Error(message);
        }
    };

    return Misc;
});

}).call(this,require('_process'),typeof global !== "undefined" ? global : typeof self !== "undefined" ? self : typeof window !== "undefined" ? window : {})
},{"_process":36}],53:[function(require,module,exports){
'use strict';

var _typeof = typeof Symbol === "function" && typeof Symbol.iterator === "symbol" ? function (obj) { return typeof obj; } : function (obj) { return obj && typeof Symbol === "function" && obj.constructor === Symbol && obj !== Symbol.prototype ? "symbol" : typeof obj; };

// parametrization file
// --------------------

(function () {

    var _tp = function () {
        return {
            getState: {
                'progress': 1,
                'review': 2,
                'cancelled': 3,
                'live': 4,
                'correction': 5,
                'confirm': 6,
                'confirmed': 7,
                'active': 8,
                'inactive': 9,
                'feedback': 10,
                'complete': 11,
                'qualified': 12,
                'removed': 13,
                'pending': 14,
                'evaluated': 15,
                'closed': 16,
                'rejected': 25,
                'returned': 26,
                'finalized': 29,
                'to_finalize': 30
            },

            getModule: function getModule(module) {
                var moduleTypes = {
                    'forum': 1,
                    'wall': 2,
                    'header': 3,
                    'banner': 4,
                    'sitemap': 7,
                    'projects': 9,
                    'calendar': 13,
                    'blog': 14,
                    'mentoring': 20,
                    'surveys': 21,
                    'users': 22,
                    'teams': 23,
                    'learn': 24,
                    'marketplace': 25,
                    'calls': 26,
                    'register': 29,
                    'discussion': 30,
                    'comment': 31
                };

                return moduleTypes[module];
            },

            getResource: function getResource(resource) {
                var resourceType = {
                    'foro.gestion': 1,
                    'foro.comentario': 2,
                    'muro.gestion': 3,
                    'muro.comentario': 4,
                    'mentoria.gestion': 6,
                    'mentoria.comentario': 5,
                    'proyectos.gestion': 7,
                    'proyectos.comentario': 8,
                    'blog.gestion': 9,
                    'blog.comentario': 10,
                    'discusion.gestion': 11,
                    'discusion.comentario': 12,
                    'producto.gestion': 13,
                    'convocatoria.gestion': 14,
                    'eventos.gestion': 15,
                    'aprende.gestion': 16
                };

                return resourceType[resource];
            },

            typeEvent: {
                'mentoring': 1,
                'call': 2,
                'meeting': 3
            },

            thumbs: {
                'avatar': function avatar() {
                    return 'https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/svg/no-user-image.svg';
                },
                'global': function global() {
                    return 'https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/svg/no-image.svg';
                },
                'creditCards': function creditCards() {
                    return 'https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/general/aprende-payment-cards.png';
                },
                'cvv': function cvv() {
                    return 'https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/general/aprende-payment-card-2.png';
                },
                'preloadEntry': function preloadEntry() {
                    return 'https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/svg/wall-post-basic-content-loader.svg';
                },
                'preloadItem': function preloadItem() {
                    return 'https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/svg/wall-general-content-loader.svg';
                }
            },

            product: {
                'class': {
                    'product': 1,
                    'reward': 2
                }
            },

            getClassEntrepreneurship: {
                'idea': 1,
                'entrepreneurship': 2,
                'group': 3,
                'company': 4,
                'grouptwo': 5
            },

            getTypeAttached: {
                'pdf': 1,
                'youtube': 2,
                'flash': 3,
                'vimeo': 4,
                'html': 5,
                'imagen': 6,
                'gallery': 7
            },

            docAttached: {
                'image': 5,
                'curriculum': 10
            },

            typePart: {
                'seller': 1,
                'purchaser': 2
            },

            typeUser: {
                'person': 1,
                'entity': 2
            },

            typeProgram: {
                'internal': 1,
                'external': 2
            },

            getRole: {
                'admin': 2,
                'mentor': 7,
                'seller': 14
            },

            orientationProgram: {
                'entity': 1,
                'user': 2
            },

            getOrientationSpace: {
                'user': 1,
                'project': 2
            },

            inDocs: ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx'],

            inVideos: ['swf', 'flash', 'youtube', 'vimeo', 'html', 'mp4', 'webm', 'ogg', '3gp', 'flv'],

            typeQuestionSurvey: {
                'open': 1,
                'single': 2,
                'multiple': 3,
                'upload': 4,
                'matriz': 5
            },

            classQuestionSurvey: {
                'visible': 1,
                'hidden': 2
            },

            typeQuestionField: {
                'singleText': 1,
                'longText': 2,
                'number_format': 3,
                'full_year': 4,
                'cities': 5,
                'pass_confirm': 6,
                'agree_terms': 7,
                'email': 8,
                'url': 9,
                'url_simple': 10,
                'image': 11,
                'image_multiple': 12,
                'attachment': 13,
                'date': 14,
                'select': 15,
                'ciiu': 16,
                'education_level': 17,
                'economic_sector': 18,
                'currency': 19,
                'single_check': 20,
                'multiple_check': 21,
                'phone': 22,
                'percentage': 23,
                'integer': 24,
                'identification': 25,
                'before_date': 26,
                'negative_currency': 27
            },

            getInstitution: {
                'terpel': 37,
                'ecopetrol': 53
            },

            typeNotify: {
                'general': 1,
                'friendship': 2,
                'like': 3,
                'favorite': 4,
                'discussion': 5
            },

            getTypePayment: {
                'accord': 1,
                'voucher': 2
            },

            currencyMasks: {
                'cop': 'currency-mask-cop',
                'usd': 'currency-mask-usd'
            },

            ncurrencyMasks: {
                'cop': 'ncurrency-mask-cop',
                'usd': 'ncurrency-mask-usd'
            },

            typeItemMentoring: {
                'mentor': 1,
                'entrepreneurship': 2
            },

            typeItemEvaluation: {
                'select': 1,
                'boolean': 2,
                'stars': 3
            },

            typePrivacy: {
                'private': 1,
                'public': 2
            },

            classProduct: {
                'product': 1,
                'reward': 2,
                'service': 3
            },

            modalityProduct: {
                'virtual': 1,
                'blended': 2,
                'presential': 3
            },

            levelEducation: {
                'other': 7,
                'baccalaureate': 8
            },

            messages: {
                typeError: '{file} tiene una extensión inválida. Extensiones válidas {extensions}.',
                sizeError: "{file} es demasiado grande, el tamaño máximo de archivo es {sizeLimit}.",
                minSizeError: "{file} es demasiado pequeño, el tamaño mínimo de archivo es {minSizeLimit}.",
                emptyError: "{file} está vacío, por favor seleccione los archivos nuevamente sin él.",
                noFilesError: "No hay archivos para cargar",
                tooManyItemsError: "Demasiados artículos ({netItems}) sería cargado. Límite de artículo es {itemLimit}.",
                maxHeightImageError: 'La imagen es muy alta.',
                maxWidthImageError: "La imagen es muy amplia.",
                minHeightImageError: "La imagen no es lo suficientemente alta",
                minWidthImageError: "La imagen no es lo suficientemente amplia",
                retryFailTooManyItems: "Error de reintentos - ha alcanzado el límite de su archivo.",
                onLeave: "Los archivos se cargan, si se va ahora, la carga se cancelará.",
                unsupportedBrowserIos8Safari: "Error irrecuperable: este navegador no permite la carga de archivos de ningún tipo debido a errores graves en iOS8 Safari. Utilice iOS8 Chrome hasta que Apple resuelva estos problemas."
            },

            text: {
                fileInputTitle: 'Carga un archivo',
                failUpload: 'La carga falló',
                paused: 'Pausado',
                waitingForResponse: 'Procesando...'
            },

            getTypeID: {
                'cc': 1,
                'ce': 2,
                'nit': 3,
                'ti': 4,
                'p': 5,
                'rc': 6,
                'nui': 7
            },

            getTypeSpecialty: {
                'other': 16
            },

            confirmMessage: "Estás seguro que quieres eliminar {filename}?"
        };
    }.call(this);

    /**
    * Expose the class either via AMD, CommonJS or the global object
    */
    if (typeof define === 'function' && define.amd) {
        define(function () {
            return _tp;
        });
    } else if ((typeof module === 'undefined' ? 'undefined' : _typeof(module)) === 'object' && module.exports) {
        module.exports = exports.default = _tp;
    } else {
        window._tp = _tp;
    }
}).call(undefined);

},{}],54:[function(require,module,exports){
(function (global){
'use strict';

var _typeof = typeof Symbol === "function" && typeof Symbol.iterator === "symbol" ? function (obj) { return typeof obj; } : function (obj) { return obj && typeof Symbol === "function" && obj.constructor === Symbol && obj !== Symbol.prototype ? "symbol" : typeof obj; };

/**
* Class NotificationModel of Backbone Model
* @author TuProyecto || Desarrollador : @xindykatalina & @krobing
* @link http://TuProyecto.com
*/

//Global App Backbone
window.app || (window.app = {});

(function (factory) {
	if (typeof define === 'function' && define.amd) {
		// AMD. Register as an anonymous module.
		define(['jquery', 'underscore', 'backbone'], factory);
	} else if ((typeof module === 'undefined' ? 'undefined' : _typeof(module)) === 'object' && module.exports) {
		// Node/CommonJS
		exports = module.exports = factory((typeof window !== "undefined" ? window['jQuery'] : typeof global !== "undefined" ? global['jQuery'] : null), require('underscore'), require('backbone'));
	} else {
		// Browser globals
		factory(jQuery, window._, window.Backbone);
	}
})(function ($, _, Backbone) {

	window.app.NotificationModel = Backbone.Model.extend({

		urlRoot: function urlRoot() {
			return window.Misc.urlFull(Route.route('notificaciones.index'));
		},
		idAttribute: '_id',
		defaults: {
			'title': '',
			'content': '',
			'image': '',
			'created': ''
		},

		/**
  * Constructor Method
  * @param Object attrs, model attributes
  * @param Object opts, model Options
  */
		initialize: function initialize(attrs, opts) {
			//
		},

		/**
  * validate attributes model in the change
  * @param Object. modified attributes model
  */
		validate: function validate(attrs) {}
	});

	return window.app.NotificationModel;
});

}).call(this,typeof global !== "undefined" ? global : typeof self !== "undefined" ? self : typeof window !== "undefined" ? window : {})
},{"backbone":4,"underscore":47}],55:[function(require,module,exports){
(function (global){
'use strict';

var _typeof = typeof Symbol === "function" && typeof Symbol.iterator === "symbol" ? function (obj) { return typeof obj; } : function (obj) { return obj && typeof Symbol === "function" && obj.constructor === Symbol && obj !== Symbol.prototype ? "symbol" : typeof obj; };

/**
* Class GeneralNotifyView extends of Backbone View
* @author TuProyecto || Desarrollador : @krobing
* @link http://TuProyecto.com
*/

//Global App Backbone
window.app || (window.app = {});

(function (factory) {
	if (typeof define === 'function' && define.amd) {
		// AMD. Register as an anonymous module.
		define(['jquery', 'underscore', 'backbone'], factory);
	} else if ((typeof module === 'undefined' ? 'undefined' : _typeof(module)) === 'object' && module.exports) {
		// Node/CommonJS
		exports = module.exports = factory((typeof window !== "undefined" ? window['jQuery'] : typeof global !== "undefined" ? global['jQuery'] : null), require('underscore'), require('backbone'));
	} else {
		// Browser globals
		factory(jQuery, window._, window.Backbone);
	}
})(function ($, _, Backbone) {

	window.app.GeneralNotifyView = Backbone.View.extend({
		tagName: 'li',
		className: 'without-read',
		template: _.template($('#general-notification-tpl').html() || ''),
		templateFriendship: _.template($('#friendship-notification-tpl').html() || ''),
		templateLike: _.template($('#like-notification-tpl').html() || ''),
		templateFavorite: _.template($('#like-notification-tpl').html() || ''),
		events: {
			'click .toNotifyLink': 'onToLink',
			'click .remove-notify': 'onHide'
		},
		parameters: {
			renderTemplate: 'template'
		},

		/**
  * Constructor Method
  */
		initialize: function initialize(opts) {

			// Extend parameters options
			if (opts != undefined && _.isObject(opts.parameters)) this.parameters = _.extend({}, this.parameters, opts.parameters);

			//Init Attributes
			this.configAlert = {
				'wrapper': '#main-wrap',
				'closeTime': 6000,
				'speedOpen': 500,
				'speedClose': 500
			};

			// Events Listener
			this.listenTo(this.model, "change", this.render);
			this.listenTo(this.model, 'destroy', this.remove);
			this.listenTo(this.model, 'request', this.loadSpinner);
			// this.listenTo( this.model, 'sync', this.responseServer);
		},

		/**
  * Render View Element
  */
		render: function render() {
			var attributes = this.model.toJSON();

			this.$el.html(this[this.parameters['renderTemplate']](attributes)).fadeIn('fast');

			if (this.model.attributes.readBy) this.$el.toggleClass('without-read', !!!this.model.get('readBy').length);
			if (this.model.attributes.read) this.$el.toggleClass('without-read', !this.model.get('read'));

			// Initialize renference to elements

			// overwrite model id attribute
			// if( this.model.attributes.codigo_pregunta_encuesta ) {

			//     this.model.idAttribute = 'codigo_pregunta_encuesta';
			//     this.model.set( {'codigo_pregunta_encuesta': this.model.get('codigo_pregunta_encuesta')}, {'silent':false} );
			// }

			return this;
		},

		/*
        * Remove View Element
        */
		remove: function remove() {

			var _this = this;
			this.$el.fadeOut('normal', function () {
				_this.$el.remove();
			});
		},

		/**
  * Load spinner on the request
  */
		loadSpinner: function loadSpinner() {

			window.Misc.setSpinner(this.$el);
		},

		/**
  * response of the server
  */
		responseServer: function responseServer(target, resp, opts) {

			window.Misc.removeSpinner({
				'wrap': this.$el,
				'direct': false
			});
		},

		/**
  * go to notification link
  */
		onToLink: function onToLink(e) {
			// e.preventDefault();

			if (this.model.attributes.readBy && !this.model.get('readBy').length || !this.model.get('read')) {
				this.model.save({}, { patch: true, wait: true, success: function success(model, resp, opts) {

						// window.Misc.redirect( $toLink.attr('href') );
					} });
			}
		},

		/**
  * remove notification
  */
		onHide: function onHide(e) {
			e.preventDefault();

			var _this = this;

			this.model.destroy({ wait: true });
		}
	});

	return window.app.GeneralNotifyView;
});

}).call(this,typeof global !== "undefined" ? global : typeof self !== "undefined" ? self : typeof window !== "undefined" ? window : {})
},{"backbone":4,"underscore":47}],56:[function(require,module,exports){
(function (global){
'use strict';

var _typeof = typeof Symbol === "function" && typeof Symbol.iterator === "symbol" ? function (obj) { return typeof obj; } : function (obj) { return obj && typeof Symbol === "function" && obj.constructor === Symbol && obj !== Symbol.prototype ? "symbol" : typeof obj; };

/**
* Class NotifyList extends of Backbone View
* @author TuProyecto || Desarrollador : @krobing
* @link http://TuProyecto.com
*/

//Global App Backbone
window.app || (window.app = {});

(function (factory) {
	if (typeof define === 'function' && define.amd) {
		// AMD. Register as an anonymous module.
		define(['jquery', 'underscore', 'backbone'], factory);
	} else if ((typeof module === 'undefined' ? 'undefined' : _typeof(module)) === 'object' && module.exports) {
		// Node/CommonJS
		exports = module.exports = factory((typeof window !== "undefined" ? window['jQuery'] : typeof global !== "undefined" ? global['jQuery'] : null), require('underscore'), require('backbone'));
	} else {
		// Browser globals
		factory(jQuery, window._, window.Backbone);
	}
})(function ($, _, Backbone) {

	window.app.NotifyViewList = Backbone.View.extend({
		el: '.container-notifications',
		events: {
			'opened.fndtn.dropdown': 'onOpened'
		},
		parameters: {
			'NotifyView': window.app.GeneralNotifyView,
			'renderTemplate': 'template'
		},

		/**
  * Constructor Method
  */
		initialize: function initialize(opts) {
			_.bindAll(this, 'beforeRender', 'render', 'afterRender');

			// Extend parameters options
			if (opts != undefined && _.isObject(opts.parameters)) this.parameters = _.extend({}, this.parameters, opts.parameters);

			//Init Attributes
			this.$noResults = this.$('.no-results-filter');
			this.$wrapperData = this.$('.notifications-list');

			var _this = this;
			this.render = _.wrap(this.render, function (render) {

				_this.trigger('beforeRender');

				render();

				_this.trigger('afterRender');

				return _this;
			});

			// Events Listener
			this.listenTo(this.collection, 'add', this.addOne);
			this.listenTo(this.collection, 'reset', this.addAll);

			this.on('beforeRender', this.beforeRender);
			this.on('afterRender', this.afterRender);

			this.collection.fullCollection = null;
			this.collection.switchMode('client', { fetch: false, resetState: true, models: this.collection.models });

			this.collection.getFirstPage();

			// hide no results message
			if (this.collection.length) {
				this.$noResults.css('display', 'none');
				this.$noResults.toggleClass('hidesoft', !!!this.collection.length);
			}
		},

		/*
  * Render View Element
  */
		render: function render() {
			//
		},

		/**
  * Fires before of run render function
  */
		beforeRender: function beforeRender() {
			// code goes here
		},

		/**
  * Fires before of run render function
  */
		afterRender: function afterRender() {
			this.ready();
		},

		/**
  * fires libraries js
  */
		ready: function ready() {},

		/**
  * Render view notification by model
  * @param Object question Model instance
  */
		addOne: function addOne(notificationModel) {
			var renderTemplate = this.parameters.renderTemplate;

			switch (notificationModel.get('type')) {
				case window._tp.typeNotify['like']:
					renderTemplate = 'templateLike';break;
				case window._tp.typeNotify['favorite']:
					renderTemplate = 'templateFavorite';break;
			}

			var view = new this.parameters.NotifyView({
				model: notificationModel,
				parameters: {
					renderTemplate: renderTemplate
				}
			});

			this.$wrapperData.append(view.render().el);
		},

		/**
  * Render all view question of the collection
  */
		addAll: function addAll() {

			if (!this.collection.length) {
				this.$noResults.fadeIn('fast');
				this.$noResults.toggleClass('hidesoft', !!!this.collection.length);
			}

			var hasMore = this.collection['fullCollection'].length >= this.collection.state.pageSize;

			// this.$('.settings-bottom-notificication').toggleClass( 'hidesoft', !hasMore );
			// this.$el.toggleClass('hidesoft', !(!!this.collection.length) );

			$(window).scrollTop(0);
			this.$wrapperData.html('');

			this.collection.forEach(this.addOne, this);
		},

		/**
  *
  */
		onOpened: function onOpened(e) {

			// console.log( 'onOpened::', e );

			this.$el.siblings('.notification-notify').find('.quantity-value').fadeOut('fast');
		}
	});

	return window.app.NotifyViewList;
});

}).call(this,typeof global !== "undefined" ? global : typeof self !== "undefined" ? self : typeof window !== "undefined" ? window : {})
},{"backbone":4,"underscore":47}],57:[function(require,module,exports){
(function (global){
'use strict';

var _underscore = require('underscore');

var _underscore2 = _interopRequireDefault(_underscore);

var _jquery = (typeof window !== "undefined" ? window['jQuery'] : typeof global !== "undefined" ? global['jQuery'] : null);

var _jquery2 = _interopRequireDefault(_jquery);

var _moment = require('moment');

var _moment2 = _interopRequireDefault(_moment);

var _backbone = require('backbone');

var _backbone2 = _interopRequireDefault(_backbone);

var _backbone3 = require('backbone.paginator');

var _backbone4 = _interopRequireDefault(_backbone3);

var _socket = require('socket.io-client');

var _socket2 = _interopRequireDefault(_socket);

var _misc = require('js/helpers/misc');

var _misc2 = _interopRequireDefault(_misc);

var _states = require('js/helpers/states');

var _states2 = _interopRequireDefault(_states);

var _laroute = require('js/helpers/laroute');

var _laroute2 = _interopRequireDefault(_laroute);

var _config = require('config/config.json');

var _config2 = _interopRequireDefault(_config);

var _generalnotify = require('js/views/notification/generalnotify');

var _generalnotify2 = _interopRequireDefault(_generalnotify);

var _notifylist = require('js/views/notification/notifylist');

var _notifylist2 = _interopRequireDefault(_notifylist);

var _notification = require('js/models/notification');

var _notification2 = _interopRequireDefault(_notification);

var _notifications = require('js/collections/notifications');

var _notifications2 = _interopRequireDefault(_notifications);

require('notification-polyfill/notification');

require('moment/locale/es.js');

function _interopRequireDefault(obj) { return obj && obj.__esModule ? obj : { default: obj }; }

//Init Attributes

// import FriendshipNotifyView form 'js/views/notification/friendshipnotify';
// file: notify-realtime/main.js
// Include notiftication dependencies for client side
_backbone2.default.PageableCollection = _backbone4.default;

_jquery2.default.ajaxSetup({
	cache: false,
	headers: {
		'X-CSRF-TOKEN': (0, _jquery2.default)('meta[name="csrf-token"]').attr('content')
	}
});

global._tp = _states2.default;
global.Misc = _misc2.default;
global.Route = _laroute2.default;
global.moment = _moment2.default;

// socket.io client
var ioNotify = _socket2.default.connect(window.location.host + ':' + _config2.default.port + '/nsp-notify', { 'forceNew': true });

// Initialize attributes
var PERMISSION_GRANTED = 'granted';
var PERMISSION_DENIED = 'denied';
var PERMISSION_UNKNOWN = 'unknown';
var permissionLevel = Notification.permission;

var userid = _misc2.default.getCookie('_user_id');

// Listen connect client
ioNotify.on('connect', function () {
	ioNotify.emit('checkuser', { id: userid });
});

// ------------------
// Send notifications

// Listen predis brotcasting of laravel for notifications
ioNotify.on("notification-channel:App\\Events\\Notification", function (message) {
	// increase the power everytime we load test route

	// console.log( 'notificación enviada::', message );

	sendNotification(message);
});

// Get notifications
ioNotify.on("sendNotifications", function (nots, countNot, typeNot) {
	switch (typeNot) {
		case _states2.default.typeNotify['general']:
			renderGeneralNotify({ notifications: nots, count: countNot });
			break;
		case _states2.default.typeNotify['friendship']:
			renderFriendshipNotify({ notifications: nots, count: countNot });
			break;
		default:
			renderGeneralNotify({ notifications: nots, count: countNot });
			break;
	}
});

/**
* Render general notifications
* @param data Object
*/
function renderGeneralNotify(data) {
	console.log('renderGeneralNotify::', data);

	// Render notifications quantity
	if (data.count) {
		(0, _jquery2.default)('.general-notify-quantity').append(_underscore2.default.template(document.querySelector('#count-notify-tpl').innerHTML || '')({ count: data.count }));
	}

	// Render notifications collection
	if (data.notifications) {

		document.querySelectorAll('.notification-opt-notify').forEach(function (el) {
			var generalNotifyList = new _notifylist2.default({
				el: el,
				collection: new _notifications2.default(data.notifications),
				parameters: {
					renderTemplate: 'template'
				}
			});
		});
	}
}

/**
* Render friendship notifications
* @param data Object
*/
function renderFriendshipNotify(data) {
	console.log('renderFriendshipNotify::', data);

	// Render notifications quantity
	if (data.count) {
		(0, _jquery2.default)('.friendship-notify-quantity').append(_underscore2.default.template(document.querySelector('#count-notify-tpl').innerHTML || '')({ count: data.count }));
	}

	// Render notifications collection
	if (data.notifications) {

		document.querySelectorAll('.friendship-opt-notify').forEach(function (el) {
			var friendshipNotifyList = new _notifylist2.default({
				el: el,
				collection: new _notifications2.default(data.notifications),
				parameters: {
					renderTemplate: 'templateFriendship'
				}
			});
		});
	}
}

// Listener for notification click event
function sendNotification(msgAttr) {

	// check for notifications support
	// you can omit the 'window' keyword
	if (permissionLevel === PERMISSION_UNKNOWN) {
		// window.alert( "Notifications are not supported for this Browser/OS version yet." );
		console.log("Notifications are not supported for this Browser/OS version yet.");

		return false;
	}

	// To throw notification
	if (permissionLevel === PERMISSION_GRANTED) {
		var notifyEl = new Notification(msgAttr.title, {
			body: msgAttr.content,
			icon: msgAttr.icon
		});

		notifyEl.onshow = function () {
			setTimeout(function () {
				notifyEl.close();
			}, 10000);
		};

		notifyEl.onclick = function () {
			if (msgAttr.url) {
				_misc2.default.redirect(_misc2.default.urlFull(msgAttr.url));
			}

			notifyEl.close();
		};
	}
}

// When load already DOM
window.addEventListener('load', function () {

	if (permissionLevel !== PERMISSION_GRANTED) {
		Notification.requestPermission(function (permission) {
			console.log('Permitio Notificaciones');
		});
	}
}, false);

}).call(this,typeof global !== "undefined" ? global : typeof self !== "undefined" ? self : typeof window !== "undefined" ? window : {})
},{"backbone":4,"backbone.paginator":3,"config/config.json":49,"js/collections/notifications":50,"js/helpers/laroute":51,"js/helpers/misc":52,"js/helpers/states":53,"js/models/notification":54,"js/views/notification/generalnotify":55,"js/views/notification/notifylist":56,"moment":31,"moment/locale/es.js":30,"notification-polyfill/notification":33,"socket.io-client":37,"underscore":47}]},{},[57]);

//# sourceMappingURL=realtime.app.js.map
=======
!function t(e,n,o){function r(s,a){if(!n[s]){if(!e[s]){var l="function"==typeof require&&require;if(!a&&l)return l(s,!0);if(i)return i(s,!0);var u=new Error("Cannot find module '"+s+"'");throw u.code="MODULE_NOT_FOUND",u}var c=n[s]={exports:{}};e[s][0].call(c.exports,function(t){var n=e[s][1][t];return r(n?n:t)},c,c.exports,t,e,n,o)}return n[s].exports}for(var i="function"==typeof require&&require,s=0;s<o.length;s++)r(o[s]);return r}({1:[function(t,e,n){function o(t,e,n){function o(t,r){if(o.count<=0)throw new Error("after called too many times");--o.count,t?(i=!0,e(t),e=n):0!==o.count||i||e(null,r)}var i=!1;return n=n||r,o.count=t,0===t?e():o}function r(){}e.exports=o},{}],2:[function(t,e,n){e.exports=function(t,e,n){var o=t.byteLength;if(e=e||0,n=n||o,t.slice)return t.slice(e,n);if(e<0&&(e+=o),n<0&&(n+=o),n>o&&(n=o),e>=o||e>=n||0===o)return new ArrayBuffer(0);for(var r=new Uint8Array(t),i=new Uint8Array(n-e),s=e,a=0;s<n;s++,a++)i[a]=r[s];return i.buffer}},{}],3:[function(t,e,n){!function(o){if("object"==typeof n&&"function"==typeof t)e.exports=o(t(47),t(4));else if("function"==typeof define&&define.amd)define(["underscore","backbone"],o);else if("undefined"!=typeof _&&"undefined"!=typeof Backbone){var r=Backbone.PageableCollection,i=o(_,Backbone);Backbone.PageableCollection.noConflict=function(){return Backbone.PageableCollection=r,i}}}(function(t,e){"use strict";function n(e,n){if(!t.isNumber(e)||t.isNaN(e)||!t.isFinite(e)||~~e!==e)throw new TypeError("`"+n+"` must be a finite integer");return e}function o(t){for(var e,n,o,r,i={},s=decodeURIComponent,a=t.split("&"),l=0,u=a.length;l<u;l++){var c=a[l];e=c.split("="),n=e[0],o=e[1],null==o&&(o=!0),n=s(n),o=s(o),r=i[n],f(r)?r.push(o):r?i[n]=[r,o]:i[n]=o}return i}function r(t,e,n){var o=t._events[e];if(o&&o.length){var r=o[o.length-1],i=r.callback;r.callback=function(){try{i.apply(this,arguments),n()}catch(t){throw t}finally{r.callback=i}}}else n()}var i=t.extend,s=t.omit,a=t.clone,l=t.each,u=t.pick,c=t.includes,d=t.isEmpty,h=t.pairs||t.toPairs,p=t.invert,f=t.isArray,m=t.isFunction,y=t.isObject,g=t.keys,v=t.isUndefined,C=Math.ceil,w=Math.floor,b=Math.max,A=e.Collection.prototype,_=/[\s'"]/g,E=/[<>\s'"]/g,k=e.PageableCollection=e.Collection.extend({state:{firstPage:1,lastPage:null,currentPage:null,pageSize:25,totalPages:null,totalRecords:null,sortKey:null,order:-1},mode:"server",queryParams:{currentPage:"page",pageSize:"per_page",totalPages:"total_pages",totalRecords:"total_entries",sortKey:"sort_by",order:"order",directions:{"-1":"asc",1:"desc"}},constructor:function(t,e){A.constructor.apply(this,arguments),e=e||{};var n=this.mode=e.mode||this.mode||x.mode,o=i({},x.queryParams,this.queryParams,e.queryParams||{});o.directions=i({},x.queryParams.directions,this.queryParams.directions,o.directions),this.queryParams=o;var r=this.state=i({},x.state,this.state,e.state);r.currentPage=null==r.currentPage?r.firstPage:r.currentPage,f(t)||(t=t?[t]:[]),t=t.slice(),"server"==n||null!=r.totalRecords||d(t)||(r.totalRecords=this.length),this.switchMode(n,i({fetch:!1,resetState:!1,models:t},e));var s=e.comparator;if(r.sortKey&&!s&&this.setSorting(r.sortKey,r.order,e),"server"!=n){var l=this.fullCollection;s&&e.full&&(this.comparator=null,l.comparator=s),e.full&&l.sort(),d(t)||this.getPage(r.currentPage)}this._initState=a(this.state)},_makeFullCollection:function(t,n){var o,r,i,s=["url","model","sync","comparator"],a=this.constructor.prototype,l={};for(o=0,r=s.length;o<r;o++)i=s[o],v(a[i])||(l[i]=a[i]);var u=new(e.Collection.extend(l))(t,n);for(o=0,r=s.length;o<r;o++)i=s[o],this[i]!==a[i]&&(u[i]=this[i]);return u},_makeCollectionEventHandler:function(t,e){return function(n,o,s,u){var c=t._handlers;l(g(c),function(n){var o=c[n];t.off(n,o),e.off(n,o)});var d=a(t.state),h=d.firstPage,p=0===h?d.currentPage:d.currentPage-1,f=d.pageSize,m=p*f,y=m+f;if("add"==n){var w,b,A,_,u=u||{};if(s==e)b=e.indexOf(o),b>=m&&b<y&&(_=t,w=A=b-m);else{w=t.indexOf(o),b=m+w,_=e;var A=v(u.at)?b:u.at+m}if(u.onRemove||(++d.totalRecords,delete u.onRemove),t.state=t._checkState(d),_){_.add(o,i({},u,{at:A}));var E=w>=f?o:!v(u.at)&&A<y&&t.length>f?t.at(f):null;E&&r(s,n,function(){t.remove(E,{onAdd:!0})})}u.silent||t.trigger("pageable:state:change",t.state)}if("remove"==n){if(u.onAdd)delete u.onAdd;else{if(--d.totalRecords){var k=d.totalPages=C(d.totalRecords/f);d.lastPage=0===h?k-1:k||h,d.currentPage>k&&(d.currentPage=d.lastPage)}else d.totalRecords=null,d.totalPages=null;t.state=t._checkState(d);var x,H=u.index;s==t?((x=e.at(y))?r(t,n,function(){t.push(x,{onRemove:!0})}):!t.length&&d.totalRecords&&t.reset(e.models.slice(m-f,y-f),i({},u,{parse:!1})),e.remove(o)):H>=m&&H<y&&((x=e.at(y-1))&&r(t,n,function(){t.push(x,{onRemove:!0})}),t.remove(o),!t.length&&d.totalRecords&&t.reset(e.models.slice(m-f,y-f),i({},u,{parse:!1})))}u.silent||t.trigger("pageable:state:change",t.state)}if("reset"==n){if(u=s,s=o,s==t&&null==u.from&&null==u.to){var T=e.models.slice(0,m),S=e.models.slice(m+t.models.length);e.reset(T.concat(t.models).concat(S),u)}else s==e&&((d.totalRecords=e.models.length)||(d.totalRecords=null,d.totalPages=null),"client"==t.mode&&(h=d.lastPage=d.currentPage=d.firstPage,p=0===h?d.currentPage:d.currentPage-1,m=p*f,y=m+f),t.state=t._checkState(d),t.reset(e.models.slice(m,y),i({},u,{parse:!1})));u.silent||t.trigger("pageable:state:change",t.state)}"sort"==n&&(u=s,s=o,s===e&&t.reset(e.models.slice(m,y),i({},u,{parse:!1}))),l(g(c),function(n){var o=c[n];l([t,e],function(t){t.on(n,o);var e=t._events[n]||[];e.unshift(e.pop())})})}},_checkState:function(t){var e=this.mode,o=this.links,r=t.totalRecords,i=t.pageSize,s=t.currentPage,a=t.firstPage,l=t.totalPages;if(null!=r&&null!=i&&null!=s&&null!=a&&("infinite"!=e||o)){if(r=n(r,"totalRecords"),i=n(i,"pageSize"),s=n(s,"currentPage"),a=n(a,"firstPage"),i<1)throw new RangeError("`pageSize` must be >= 1");if(l=t.totalPages=C(r/i),a<0||a>1)throw new RangeError("`firstPage must be 0 or 1`");if(t.lastPage=0===a?b(0,l-1):l||a,"infinite"==e){if(!o[s])throw new RangeError("No link found for page "+s)}else if(s<a||l>0&&(a?s>l:s>=l))throw new RangeError("`currentPage` must be firstPage <= currentPage "+(a?"<":"<=")+" totalPages if "+a+"-based. Got "+s+".")}return t},setPageSize:function(t,e){t=n(t,"pageSize"),e=e||{first:!1};var o=this.state,r=C(o.totalRecords/t),a=r?b(o.firstPage,w(r*o.currentPage/o.totalPages)):o.firstPage;return o=this.state=this._checkState(i({},o,{pageSize:t,currentPage:e.first?o.firstPage:a,totalPages:r})),this.getPage(o.currentPage,s(e,["first"]))},switchMode:function(e,n){if(!c(["server","client","infinite"],e))throw new TypeError('`mode` must be one of "server", "client" or "infinite"');n=n||{fetch:!0,resetState:!0};var o=this.state=n.resetState?a(this._initState):this._checkState(i({},this.state));this.mode=e;var r,u=this,d=this.fullCollection,h=this._handlers=this._handlers||{};if("server"==e||d)"server"==e&&d&&(l(g(h),function(t){r=h[t],u.off(t,r),d.off(t,r)}),delete this._handlers,this._fullComparator=d.comparator,delete this.fullCollection);else{d=this._makeFullCollection(n.models||[],n),d.pageableCollection=this,this.fullCollection=d;var p=this._makeCollectionEventHandler(this,d);l(["add","remove","reset","sort"],function(e){h[e]=r=t.bind(p,{},e),u.on(e,r),d.on(e,r)}),d.comparator=this._fullComparator}if("infinite"==e)for(var f=this.links={},m=o.firstPage,y=C(o.totalRecords/o.pageSize),v=0===m?b(0,y-1):y||m,w=o.firstPage;w<=v;w++)f[w]=this.url;else this.links&&delete this.links;return n.silent||this.trigger("pageable:state:change",o),n.fetch?this.fetch(s(n,"fetch","resetState")):this},hasPreviousPage:function(){var t=this.state,e=t.currentPage;return"infinite"!=this.mode?e>t.firstPage:!!this.links[e-1]},hasNextPage:function(){var t=this.state,e=this.state.currentPage;return"infinite"!=this.mode?e<t.lastPage:!!this.links[e+1]},getFirstPage:function(t){return this.getPage("first",t)},getPreviousPage:function(t){return this.getPage("prev",t)},getNextPage:function(t){return this.getPage("next",t)},getLastPage:function(t){return this.getPage("last",t)},getPage:function(t,e){var o=this.mode,r=this.fullCollection;e=e||{fetch:!1};var a=this.state,l=a.firstPage,u=a.currentPage,c=a.lastPage,h=a.pageSize,p=t;switch(t){case"first":p=l;break;case"prev":p=u-1;break;case"next":p=u+1;break;case"last":p=c;break;default:p=n(t,"index")}this.state=this._checkState(i({},a,{currentPage:p})),e.silent||this.trigger("pageable:state:change",this.state),e.from=u,e.to=p;var f=(0===l?p:p-1)*h,m=r&&r.length?r.models.slice(f,f+h):[];return"client"!=o&&("infinite"!=o||d(m))||e.fetch?("infinite"==o&&(e.url=this.links[p]),this.fetch(s(e,"fetch"))):(this.reset(m,s(e,"fetch")),this)},getPageByOffset:function(t,e){if(t<0)throw new RangeError("`offset must be > 0`");t=n(t,"offset");var o=w(t/this.state.pageSize);return 0!==this.state.firstPage&&o++,o>this.state.lastPage&&(o=this.state.lastPage),this.getPage(o,e)},sync:function(t,n,o){var r=this;if("infinite"==r.mode){var s=o.success,a=r.state.currentPage;o.success=function(t,e,n){var l=r.links,u=r.parseLinks(t,i({xhr:n},o));u.first&&(l[r.state.firstPage]=u.first),u.prev&&(l[a-1]=u.prev),u.next&&(l[a+1]=u.next),s&&s(t,e,n)}}return(A.sync||e.sync).call(r,t,n,o)},parseLinks:function(t,e){var n={},o=e.xhr.getResponseHeader("Link");if(o){var r=["first","prev","next"];l(o.split(","),function(t){var e=t.split(";"),o=e[0].replace(E,""),i=e.slice(1);l(i,function(t){var e=t.split("="),i=e[0].replace(_,""),s=e[1].replace(_,"");"rel"==i&&c(r,s)&&(n[s]=o)})})}return n},parse:function(t,e){var n=this.parseState(t,a(this.queryParams),a(this.state),e);return n&&(this.state=this._checkState(i({},this.state,n)),(e||{}).silent||this.trigger("pageable:state:change",this.state)),this.parseRecords(t,e)},parseState:function(e,n,o,r){if(e&&2===e.length&&y(e[0])&&f(e[1])){var i=a(o),u=e[0];return l(h(s(n,"directions")),function(e){var n=e[0],o=e[1],r=u[o];v(r)||t.isNull(r)||(i[n]=u[o])}),u.order&&(i.order=1*p(n.directions)[u.order]),i}},parseRecords:function(t,e){return t&&2===t.length&&y(t[0])&&f(t[1])?t[1]:t},fetch:function(e){e=e||{};var n=this._checkState(this.state),r=this.mode;"infinite"!=r||e.url||(e.url=this.links[n.currentPage]);var a=e.data||{},c=e.url||this.url||"";m(c)&&(c=c.call(this));var d=c.indexOf("?");d!=-1&&(i(a,o(c.slice(d+1))),c=c.slice(0,d)),e.url=c,e.data=a;var p="client"==this.mode?u(this.queryParams,"sortKey"):s(u(this.queryParams,g(x.queryParams)),"order","directions","totalPages","totalRecords");l(p,function(e,o){e=m(e)?e.call(this):e,null!=n[o]&&null!=e&&t.isUndefined(a[e])&&(a[e]=n[o])},this);var y=m(this.queryParams.sortKey)?this.queryParams.sortKey.call(this):this.queryParams.sortKey,C=m(this.queryParams.order)?this.queryParams.order.call(this):this.queryParams.order;if(null!=y&&null!=n.sortKey&&null!=C&&null!=n.order)if(f(n.order)){a[C]=[];for(var w=0;w<n.order.length;w++)a[C].push(this.queryParams.directions[n.order[w]])}else a[C]=this.queryParams.directions[n.order+""];for(var b=h(s(this.queryParams,g(x.queryParams))),w=0;w<b.length;w++){var _=b[w],E=_[1];E=m(E)?E.call(this):E,null!=E&&(a[_[0]]=E)}if("server"!=r){var k=this,H=this.fullCollection,T=e.success;return e.success=function(t,n,o){o=o||{},v(e.silent)?delete o.silent:o.silent=e.silent;var s=t.models;"client"==r?H.reset(s,o):(H.add(s,i({at:H.length},i(o,{parse:!1}))),k.trigger("reset",k,o)),T&&T(t,n,o)},A.fetch.call(this,i({},e,{silent:!0}))}return A.fetch.call(this,e)},_makeComparator:function(t,e,n){var o=this.state;if(t=t||o.sortKey,e=e||o.order,t&&e)return n||(n=function(t,e){return t.get(e)}),function(o,r){var i,s=n(o,t),a=n(r,t);return 1===e&&(i=s,s=a,a=i),s===a?0:s<a?-1:1}},setSorting:function(t,e,n){var o=this.state;o.sortKey=t,o.order=e=e||o.order;var r=this.fullCollection,s=!1,a=!1;t||(s=a=!0);var l=this.mode;n=i({side:"client"==l?l:"server",full:!0},n);var u=this._makeComparator(t,e,n.sortValue),c=n.full,d=n.side;return"client"==d?c?(r&&(r.comparator=u),s=!0):(this.comparator=u,a=!0):"server"!=d||c||(this.comparator=u),s&&(this.comparator=null),a&&r&&(r.comparator=null),this}}),x=k.prototype;return k})},{4:4,47:47}],4:[function(t,e,n){(function(e){!function(o){var r="object"==typeof self&&self.self===self&&self||"object"==typeof e&&e.global===e&&e;if("function"==typeof define&&define.amd)define(["underscore","jquery","exports"],function(t,e,n){r.Backbone=o(r,n,t,e)});else if("undefined"!=typeof n){var i,s=t(47);try{i="undefined"!=typeof window?window.jQuery:"undefined"!=typeof e?e.jQuery:null}catch(a){}o(r,n,s,i)}else r.Backbone=o(r,{},r._,r.jQuery||r.Zepto||r.ender||r.$)}(function(t,e,n,o){var r=t.Backbone,i=Array.prototype.slice;e.VERSION="1.3.3",e.$=o,e.noConflict=function(){return t.Backbone=r,this},e.emulateHTTP=!1,e.emulateJSON=!1;var s=function(t,e,o){switch(t){case 1:return function(){return n[e](this[o])};case 2:return function(t){return n[e](this[o],t)};case 3:return function(t,r){return n[e](this[o],l(t,this),r)};case 4:return function(t,r,i){return n[e](this[o],l(t,this),r,i)};default:return function(){var t=i.call(arguments);return t.unshift(this[o]),n[e].apply(n,t)}}},a=function(t,e,o){n.each(e,function(e,r){n[r]&&(t.prototype[r]=s(e,r,o))})},l=function(t,e){return n.isFunction(t)?t:n.isObject(t)&&!e._isModel(t)?u(t):n.isString(t)?function(e){return e.get(t)}:t},u=function(t){var e=n.matches(t);return function(t){return e(t.attributes)}},c=e.Events={},d=/\s+/,h=function(t,e,o,r,i){var s,a=0;if(o&&"object"==typeof o){void 0!==r&&"context"in i&&void 0===i.context&&(i.context=r);for(s=n.keys(o);a<s.length;a++)e=h(t,e,s[a],o[s[a]],i)}else if(o&&d.test(o))for(s=o.split(d);a<s.length;a++)e=t(e,s[a],r,i);else e=t(e,o,r,i);return e};c.on=function(t,e,n){return p(this,t,e,n)};var p=function(t,e,n,o,r){if(t._events=h(f,t._events||{},e,n,{context:o,ctx:t,listening:r}),r){var i=t._listeners||(t._listeners={});i[r.id]=r}return t};c.listenTo=function(t,e,o){if(!t)return this;var r=t._listenId||(t._listenId=n.uniqueId("l")),i=this._listeningTo||(this._listeningTo={}),s=i[r];if(!s){var a=this._listenId||(this._listenId=n.uniqueId("l"));s=i[r]={obj:t,objId:r,id:a,listeningTo:i,count:0}}return p(t,e,o,this,s),this};var f=function(t,e,n,o){if(n){var r=t[e]||(t[e]=[]),i=o.context,s=o.ctx,a=o.listening;a&&a.count++,r.push({callback:n,context:i,ctx:i||s,listening:a})}return t};c.off=function(t,e,n){return this._events?(this._events=h(m,this._events,t,e,{context:n,listeners:this._listeners}),this):this},c.stopListening=function(t,e,o){var r=this._listeningTo;if(!r)return this;for(var i=t?[t._listenId]:n.keys(r),s=0;s<i.length;s++){var a=r[i[s]];if(!a)break;a.obj.off(e,o,this)}return this};var m=function(t,e,o,r){if(t){var i,s=0,a=r.context,l=r.listeners;if(e||o||a){for(var u=e?[e]:n.keys(t);s<u.length;s++){e=u[s];var c=t[e];if(!c)break;for(var d=[],h=0;h<c.length;h++){var p=c[h];o&&o!==p.callback&&o!==p.callback._callback||a&&a!==p.context?d.push(p):(i=p.listening,i&&0===--i.count&&(delete l[i.id],delete i.listeningTo[i.objId]))}d.length?t[e]=d:delete t[e]}return t}for(var f=n.keys(l);s<f.length;s++)i=l[f[s]],delete l[i.id],delete i.listeningTo[i.objId]}};c.once=function(t,e,o){var r=h(y,{},t,e,n.bind(this.off,this));return"string"==typeof t&&null==o&&(e=void 0),this.on(r,e,o)},c.listenToOnce=function(t,e,o){var r=h(y,{},e,o,n.bind(this.stopListening,this,t));return this.listenTo(t,r)};var y=function(t,e,o,r){if(o){var i=t[e]=n.once(function(){r(e,i),o.apply(this,arguments)});i._callback=o}return t};c.trigger=function(t){if(!this._events)return this;for(var e=Math.max(0,arguments.length-1),n=Array(e),o=0;o<e;o++)n[o]=arguments[o+1];return h(g,this._events,t,void 0,n),this};var g=function(t,e,n,o){if(t){var r=t[e],i=t.all;r&&i&&(i=i.slice()),r&&v(r,o),i&&v(i,[e].concat(o))}return t},v=function(t,e){var n,o=-1,r=t.length,i=e[0],s=e[1],a=e[2];switch(e.length){case 0:for(;++o<r;)(n=t[o]).callback.call(n.ctx);return;case 1:for(;++o<r;)(n=t[o]).callback.call(n.ctx,i);return;case 2:for(;++o<r;)(n=t[o]).callback.call(n.ctx,i,s);return;case 3:for(;++o<r;)(n=t[o]).callback.call(n.ctx,i,s,a);return;default:for(;++o<r;)(n=t[o]).callback.apply(n.ctx,e);return}};c.bind=c.on,c.unbind=c.off,n.extend(e,c);var C=e.Model=function(t,e){var o=t||{};e||(e={}),this.cid=n.uniqueId(this.cidPrefix),this.attributes={},e.collection&&(this.collection=e.collection),e.parse&&(o=this.parse(o,e)||{});var r=n.result(this,"defaults");o=n.defaults(n.extend({},r,o),r),this.set(o,e),this.changed={},this.initialize.apply(this,arguments)};n.extend(C.prototype,c,{changed:null,validationError:null,idAttribute:"id",cidPrefix:"c",initialize:function(){},toJSON:function(t){return n.clone(this.attributes)},sync:function(){return e.sync.apply(this,arguments)},get:function(t){return this.attributes[t]},escape:function(t){return n.escape(this.get(t))},has:function(t){return null!=this.get(t)},matches:function(t){return!!n.iteratee(t,this)(this.attributes)},set:function(t,e,o){if(null==t)return this;var r;if("object"==typeof t?(r=t,o=e):(r={})[t]=e,o||(o={}),!this._validate(r,o))return!1;var i=o.unset,s=o.silent,a=[],l=this._changing;this._changing=!0,l||(this._previousAttributes=n.clone(this.attributes),this.changed={});var u=this.attributes,c=this.changed,d=this._previousAttributes;for(var h in r)e=r[h],n.isEqual(u[h],e)||a.push(h),n.isEqual(d[h],e)?delete c[h]:c[h]=e,i?delete u[h]:u[h]=e;if(this.idAttribute in r&&(this.id=this.get(this.idAttribute)),!s){a.length&&(this._pending=o);for(var p=0;p<a.length;p++)this.trigger("change:"+a[p],this,u[a[p]],o)}if(l)return this;if(!s)for(;this._pending;)o=this._pending,this._pending=!1,this.trigger("change",this,o);return this._pending=!1,this._changing=!1,this},unset:function(t,e){return this.set(t,void 0,n.extend({},e,{unset:!0}))},clear:function(t){var e={};for(var o in this.attributes)e[o]=void 0;return this.set(e,n.extend({},t,{unset:!0}))},hasChanged:function(t){return null==t?!n.isEmpty(this.changed):n.has(this.changed,t)},changedAttributes:function(t){if(!t)return!!this.hasChanged()&&n.clone(this.changed);var e=this._changing?this._previousAttributes:this.attributes,o={};for(var r in t){var i=t[r];n.isEqual(e[r],i)||(o[r]=i)}return!!n.size(o)&&o},previous:function(t){return null!=t&&this._previousAttributes?this._previousAttributes[t]:null},previousAttributes:function(){return n.clone(this._previousAttributes)},fetch:function(t){t=n.extend({parse:!0},t);var e=this,o=t.success;return t.success=function(n){var r=t.parse?e.parse(n,t):n;return!!e.set(r,t)&&(o&&o.call(t.context,e,n,t),void e.trigger("sync",e,n,t))},L(this,t),this.sync("read",this,t)},save:function(t,e,o){var r;null==t||"object"==typeof t?(r=t,o=e):(r={})[t]=e,o=n.extend({validate:!0,parse:!0},o);var i=o.wait;if(r&&!i){if(!this.set(r,o))return!1}else if(!this._validate(r,o))return!1;var s=this,a=o.success,l=this.attributes;o.success=function(t){s.attributes=l;var e=o.parse?s.parse(t,o):t;return i&&(e=n.extend({},r,e)),!(e&&!s.set(e,o))&&(a&&a.call(o.context,s,t,o),void s.trigger("sync",s,t,o))},L(this,o),r&&i&&(this.attributes=n.extend({},l,r));var u=this.isNew()?"create":o.patch?"patch":"update";"patch"!==u||o.attrs||(o.attrs=r);var c=this.sync(u,this,o);return this.attributes=l,c},destroy:function(t){t=t?n.clone(t):{};var e=this,o=t.success,r=t.wait,i=function(){e.stopListening(),e.trigger("destroy",e,e.collection,t)};t.success=function(n){r&&i(),o&&o.call(t.context,e,n,t),e.isNew()||e.trigger("sync",e,n,t)};var s=!1;return this.isNew()?n.defer(t.success):(L(this,t),s=this.sync("delete",this,t)),r||i(),s},url:function(){var t=n.result(this,"urlRoot")||n.result(this.collection,"url")||F();if(this.isNew())return t;var e=this.get(this.idAttribute);return t.replace(/[^\/]$/,"$&/")+encodeURIComponent(e)},parse:function(t,e){return t},clone:function(){return new this.constructor(this.attributes)},isNew:function(){return!this.has(this.idAttribute)},isValid:function(t){return this._validate({},n.extend({},t,{validate:!0}))},_validate:function(t,e){if(!e.validate||!this.validate)return!0;t=n.extend({},this.attributes,t);var o=this.validationError=this.validate(t,e)||null;return!o||(this.trigger("invalid",this,o,n.extend(e,{validationError:o})),!1)}});var w={keys:1,values:1,pairs:1,invert:1,pick:0,omit:0,chain:1,isEmpty:1};a(C,w,"attributes");var b=e.Collection=function(t,e){e||(e={}),e.model&&(this.model=e.model),void 0!==e.comparator&&(this.comparator=e.comparator),this._reset(),this.initialize.apply(this,arguments),t&&this.reset(t,n.extend({silent:!0},e))},A={add:!0,remove:!0,merge:!0},_={add:!0,remove:!1},E=function(t,e,n){n=Math.min(Math.max(n,0),t.length);var o,r=Array(t.length-n),i=e.length;for(o=0;o<r.length;o++)r[o]=t[o+n];for(o=0;o<i;o++)t[o+n]=e[o];for(o=0;o<r.length;o++)t[o+i+n]=r[o]};n.extend(b.prototype,c,{model:C,initialize:function(){},toJSON:function(t){return this.map(function(e){return e.toJSON(t)})},sync:function(){return e.sync.apply(this,arguments)},add:function(t,e){return this.set(t,n.extend({merge:!1},e,_))},remove:function(t,e){e=n.extend({},e);var o=!n.isArray(t);t=o?[t]:t.slice();var r=this._removeModels(t,e);return!e.silent&&r.length&&(e.changes={added:[],merged:[],removed:r},this.trigger("update",this,e)),o?r[0]:r},set:function(t,e){if(null!=t){e=n.extend({},A,e),e.parse&&!this._isModel(t)&&(t=this.parse(t,e)||[]);var o=!n.isArray(t);t=o?[t]:t.slice();var r=e.at;null!=r&&(r=+r),r>this.length&&(r=this.length),r<0&&(r+=this.length+1);var i,s,a=[],l=[],u=[],c=[],d={},h=e.add,p=e.merge,f=e.remove,m=!1,y=this.comparator&&null==r&&e.sort!==!1,g=n.isString(this.comparator)?this.comparator:null;for(s=0;s<t.length;s++){i=t[s];var v=this.get(i);if(v){if(p&&i!==v){var C=this._isModel(i)?i.attributes:i;e.parse&&(C=v.parse(C,e)),v.set(C,e),u.push(v),y&&!m&&(m=v.hasChanged(g))}d[v.cid]||(d[v.cid]=!0,a.push(v)),t[s]=v}else h&&(i=t[s]=this._prepareModel(i,e),i&&(l.push(i),this._addReference(i,e),d[i.cid]=!0,a.push(i)))}if(f){for(s=0;s<this.length;s++)i=this.models[s],d[i.cid]||c.push(i);c.length&&this._removeModels(c,e)}var w=!1,b=!y&&h&&f;if(a.length&&b?(w=this.length!==a.length||n.some(this.models,function(t,e){return t!==a[e]}),this.models.length=0,E(this.models,a,0),this.length=this.models.length):l.length&&(y&&(m=!0),E(this.models,l,null==r?this.length:r),this.length=this.models.length),m&&this.sort({silent:!0}),!e.silent){for(s=0;s<l.length;s++)null!=r&&(e.index=r+s),i=l[s],i.trigger("add",i,this,e);(m||w)&&this.trigger("sort",this,e),(l.length||c.length||u.length)&&(e.changes={added:l,removed:c,merged:u},this.trigger("update",this,e))}return o?t[0]:t}},reset:function(t,e){e=e?n.clone(e):{};for(var o=0;o<this.models.length;o++)this._removeReference(this.models[o],e);return e.previousModels=this.models,this._reset(),t=this.add(t,n.extend({silent:!0},e)),e.silent||this.trigger("reset",this,e),t},push:function(t,e){return this.add(t,n.extend({at:this.length},e))},pop:function(t){var e=this.at(this.length-1);return this.remove(e,t)},unshift:function(t,e){return this.add(t,n.extend({at:0},e))},shift:function(t){var e=this.at(0);return this.remove(e,t)},slice:function(){return i.apply(this.models,arguments)},get:function(t){if(null!=t)return this._byId[t]||this._byId[this.modelId(t.attributes||t)]||t.cid&&this._byId[t.cid]},has:function(t){return null!=this.get(t)},at:function(t){return t<0&&(t+=this.length),this.models[t]},where:function(t,e){return this[e?"find":"filter"](t)},findWhere:function(t){return this.where(t,!0)},sort:function(t){var e=this.comparator;if(!e)throw new Error("Cannot sort a set without a comparator");t||(t={});var o=e.length;return n.isFunction(e)&&(e=n.bind(e,this)),1===o||n.isString(e)?this.models=this.sortBy(e):this.models.sort(e),t.silent||this.trigger("sort",this,t),this},pluck:function(t){return this.map(t+"")},fetch:function(t){t=n.extend({parse:!0},t);var e=t.success,o=this;return t.success=function(n){var r=t.reset?"reset":"set";o[r](n,t),e&&e.call(t.context,o,n,t),o.trigger("sync",o,n,t)},L(this,t),this.sync("read",this,t)},create:function(t,e){e=e?n.clone(e):{};var o=e.wait;if(t=this._prepareModel(t,e),!t)return!1;o||this.add(t,e);var r=this,i=e.success;return e.success=function(t,e,n){o&&r.add(t,n),i&&i.call(n.context,t,e,n)},t.save(null,e),t},parse:function(t,e){return t},clone:function(){return new this.constructor(this.models,{model:this.model,comparator:this.comparator})},modelId:function(t){return t[this.model.prototype.idAttribute||"id"]},_reset:function(){this.length=0,this.models=[],this._byId={}},_prepareModel:function(t,e){if(this._isModel(t))return t.collection||(t.collection=this),t;e=e?n.clone(e):{},e.collection=this;var o=new this.model(t,e);return o.validationError?(this.trigger("invalid",this,o.validationError,e),!1):o},_removeModels:function(t,e){for(var n=[],o=0;o<t.length;o++){var r=this.get(t[o]);if(r){var i=this.indexOf(r);this.models.splice(i,1),this.length--,delete this._byId[r.cid];var s=this.modelId(r.attributes);null!=s&&delete this._byId[s],e.silent||(e.index=i,r.trigger("remove",r,this,e)),n.push(r),this._removeReference(r,e)}}return n},_isModel:function(t){return t instanceof C},_addReference:function(t,e){this._byId[t.cid]=t;var n=this.modelId(t.attributes);null!=n&&(this._byId[n]=t),t.on("all",this._onModelEvent,this)},_removeReference:function(t,e){delete this._byId[t.cid];var n=this.modelId(t.attributes);null!=n&&delete this._byId[n],this===t.collection&&delete t.collection,t.off("all",this._onModelEvent,this)},_onModelEvent:function(t,e,n,o){if(e){if(("add"===t||"remove"===t)&&n!==this)return;if("destroy"===t&&this.remove(e,o),"change"===t){var r=this.modelId(e.previousAttributes()),i=this.modelId(e.attributes);r!==i&&(null!=r&&delete this._byId[r],null!=i&&(this._byId[i]=e))}}this.trigger.apply(this,arguments)}});var k={forEach:3,each:3,map:3,collect:3,reduce:0,foldl:0,inject:0,reduceRight:0,foldr:0,find:3,detect:3,filter:3,select:3,reject:3,every:3,all:3,some:3,any:3,include:3,includes:3,contains:3,invoke:0,max:3,min:3,toArray:1,size:1,first:3,head:3,take:3,initial:3,rest:3,tail:3,drop:3,last:3,without:0,difference:0,indexOf:3,shuffle:1,lastIndexOf:3,isEmpty:1,chain:1,sample:3,partition:3,groupBy:3,countBy:3,sortBy:3,indexBy:3,findIndex:3,findLastIndex:3};a(b,k,"models");var x=e.View=function(t){this.cid=n.uniqueId("view"),n.extend(this,n.pick(t,T)),this._ensureElement(),this.initialize.apply(this,arguments)},H=/^(\S+)\s*(.*)$/,T=["model","collection","el","id","attributes","className","tagName","events"];n.extend(x.prototype,c,{tagName:"div",$:function(t){return this.$el.find(t)},initialize:function(){},render:function(){return this},remove:function(){return this._removeElement(),this.stopListening(),this},_removeElement:function(){this.$el.remove()},setElement:function(t){return this.undelegateEvents(),this._setElement(t),this.delegateEvents(),this},_setElement:function(t){this.$el=t instanceof e.$?t:e.$(t),this.el=this.$el[0]},delegateEvents:function(t){if(t||(t=n.result(this,"events")),!t)return this;this.undelegateEvents();for(var e in t){var o=t[e];if(n.isFunction(o)||(o=this[o]),o){var r=e.match(H);this.delegate(r[1],r[2],n.bind(o,this))}}return this},delegate:function(t,e,n){return this.$el.on(t+".delegateEvents"+this.cid,e,n),this},undelegateEvents:function(){return this.$el&&this.$el.off(".delegateEvents"+this.cid),this},undelegate:function(t,e,n){return this.$el.off(t+".delegateEvents"+this.cid,e,n),this},_createElement:function(t){return document.createElement(t)},_ensureElement:function(){if(this.el)this.setElement(n.result(this,"el"));else{var t=n.extend({},n.result(this,"attributes"));this.id&&(t.id=n.result(this,"id")),this.className&&(t["class"]=n.result(this,"className")),this.setElement(this._createElement(n.result(this,"tagName"))),this._setAttributes(t)}},_setAttributes:function(t){this.$el.attr(t)}}),e.sync=function(t,o,r){var i=S[t];n.defaults(r||(r={}),{emulateHTTP:e.emulateHTTP,emulateJSON:e.emulateJSON});var s={type:i,dataType:"json"};if(r.url||(s.url=n.result(o,"url")||F()),null!=r.data||!o||"create"!==t&&"update"!==t&&"patch"!==t||(s.contentType="application/json",s.data=JSON.stringify(r.attrs||o.toJSON(r))),r.emulateJSON&&(s.contentType="application/x-www-form-urlencoded",s.data=s.data?{model:s.data}:{}),r.emulateHTTP&&("PUT"===i||"DELETE"===i||"PATCH"===i)){s.type="POST",r.emulateJSON&&(s.data._method=i);var a=r.beforeSend;r.beforeSend=function(t){if(t.setRequestHeader("X-HTTP-Method-Override",i),a)return a.apply(this,arguments)}}"GET"===s.type||r.emulateJSON||(s.processData=!1);var l=r.error;r.error=function(t,e,n){r.textStatus=e,r.errorThrown=n,l&&l.call(r.context,t,e,n)};var u=r.xhr=e.ajax(n.extend(s,r));return o.trigger("request",o,u,r),u};var S={create:"POST",update:"PUT",patch:"PATCH","delete":"DELETE",read:"GET"};e.ajax=function(){return e.$.ajax.apply(e.$,arguments)};var D=e.Router=function(t){t||(t={}),t.routes&&(this.routes=t.routes),this._bindRoutes(),this.initialize.apply(this,arguments)},P=/\((.*?)\)/g,M=/(\(\?)?:\w+/g,O=/\*\w+/g,j=/[\-{}\[\]+?.,\\\^$|#\s]/g;n.extend(D.prototype,c,{initialize:function(){},route:function(t,o,r){n.isRegExp(t)||(t=this._routeToRegExp(t)),n.isFunction(o)&&(r=o,o=""),r||(r=this[o]);var i=this;return e.history.route(t,function(n){var s=i._extractParameters(t,n);i.execute(r,s,o)!==!1&&(i.trigger.apply(i,["route:"+o].concat(s)),i.trigger("route",o,s),e.history.trigger("route",i,o,s))}),this},execute:function(t,e,n){t&&t.apply(this,e)},navigate:function(t,n){return e.history.navigate(t,n),this},_bindRoutes:function(){if(this.routes){this.routes=n.result(this,"routes");for(var t,e=n.keys(this.routes);null!=(t=e.pop());)this.route(t,this.routes[t])}},_routeToRegExp:function(t){return t=t.replace(j,"\\$&").replace(P,"(?:$1)?").replace(M,function(t,e){return e?t:"([^/?]+)"}).replace(O,"([^?]*?)"),new RegExp("^"+t+"(?:\\?([\\s\\S]*))?$")},_extractParameters:function(t,e){var o=t.exec(e).slice(1);return n.map(o,function(t,e){return e===o.length-1?t||null:t?decodeURIComponent(t):null})}});var R=e.History=function(){this.handlers=[],this.checkUrl=n.bind(this.checkUrl,this),"undefined"!=typeof window&&(this.location=window.location,this.history=window.history)},N=/^[#\/]|\s+$/g,U=/^\/+|\/+$/g,G=/#.*$/;R.started=!1,n.extend(R.prototype,c,{interval:50,atRoot:function(){var t=this.location.pathname.replace(/[^\/]$/,"$&/");return t===this.root&&!this.getSearch()},matchRoot:function(){var t=this.decodeFragment(this.location.pathname),e=t.slice(0,this.root.length-1)+"/";return e===this.root},decodeFragment:function(t){return decodeURI(t.replace(/%25/g,"%2525"))},getSearch:function(){var t=this.location.href.replace(/#.*/,"").match(/\?.+/);return t?t[0]:""},getHash:function(t){var e=(t||this).location.href.match(/#(.*)$/);return e?e[1]:""},getPath:function(){var t=this.decodeFragment(this.location.pathname+this.getSearch()).slice(this.root.length-1);return"/"===t.charAt(0)?t.slice(1):t},getFragment:function(t){return null==t&&(t=this._usePushState||!this._wantsHashChange?this.getPath():this.getHash()),t.replace(N,"")},start:function(t){if(R.started)throw new Error("Backbone.history has already been started");if(R.started=!0,this.options=n.extend({root:"/"},this.options,t),this.root=this.options.root,this._wantsHashChange=this.options.hashChange!==!1,this._hasHashChange="onhashchange"in window&&(void 0===document.documentMode||document.documentMode>7),this._useHashChange=this._wantsHashChange&&this._hasHashChange,this._wantsPushState=!!this.options.pushState,this._hasPushState=!(!this.history||!this.history.pushState),this._usePushState=this._wantsPushState&&this._hasPushState,this.fragment=this.getFragment(),this.root=("/"+this.root+"/").replace(U,"/"),this._wantsHashChange&&this._wantsPushState){if(!this._hasPushState&&!this.atRoot()){var e=this.root.slice(0,-1)||"/";return this.location.replace(e+"#"+this.getPath()),!0}this._hasPushState&&this.atRoot()&&this.navigate(this.getHash(),{replace:!0})}if(!this._hasHashChange&&this._wantsHashChange&&!this._usePushState){this.iframe=document.createElement("iframe"),this.iframe.src="javascript:0",this.iframe.style.display="none",
this.iframe.tabIndex=-1;var o=document.body,r=o.insertBefore(this.iframe,o.firstChild).contentWindow;r.document.open(),r.document.close(),r.location.hash="#"+this.fragment}var i=window.addEventListener||function(t,e){return attachEvent("on"+t,e)};if(this._usePushState?i("popstate",this.checkUrl,!1):this._useHashChange&&!this.iframe?i("hashchange",this.checkUrl,!1):this._wantsHashChange&&(this._checkUrlInterval=setInterval(this.checkUrl,this.interval)),!this.options.silent)return this.loadUrl()},stop:function(){var t=window.removeEventListener||function(t,e){return detachEvent("on"+t,e)};this._usePushState?t("popstate",this.checkUrl,!1):this._useHashChange&&!this.iframe&&t("hashchange",this.checkUrl,!1),this.iframe&&(document.body.removeChild(this.iframe),this.iframe=null),this._checkUrlInterval&&clearInterval(this._checkUrlInterval),R.started=!1},route:function(t,e){this.handlers.unshift({route:t,callback:e})},checkUrl:function(t){var e=this.getFragment();return e===this.fragment&&this.iframe&&(e=this.getHash(this.iframe.contentWindow)),e!==this.fragment&&(this.iframe&&this.navigate(e),void this.loadUrl())},loadUrl:function(t){return!!this.matchRoot()&&(t=this.fragment=this.getFragment(t),n.some(this.handlers,function(e){if(e.route.test(t))return e.callback(t),!0}))},navigate:function(t,e){if(!R.started)return!1;e&&e!==!0||(e={trigger:!!e}),t=this.getFragment(t||"");var n=this.root;""!==t&&"?"!==t.charAt(0)||(n=n.slice(0,-1)||"/");var o=n+t;if(t=this.decodeFragment(t.replace(G,"")),this.fragment!==t){if(this.fragment=t,this._usePushState)this.history[e.replace?"replaceState":"pushState"]({},document.title,o);else{if(!this._wantsHashChange)return this.location.assign(o);if(this._updateHash(this.location,t,e.replace),this.iframe&&t!==this.getHash(this.iframe.contentWindow)){var r=this.iframe.contentWindow;e.replace||(r.document.open(),r.document.close()),this._updateHash(r.location,t,e.replace)}}return e.trigger?this.loadUrl(t):void 0}},_updateHash:function(t,e,n){if(n){var o=t.href.replace(/(javascript:|#).*$/,"");t.replace(o+"#"+e)}else t.hash="#"+e}}),e.history=new R;var Y=function(t,e){var o,r=this;return o=t&&n.has(t,"constructor")?t.constructor:function(){return r.apply(this,arguments)},n.extend(o,r,e),o.prototype=n.create(r.prototype,t),o.prototype.constructor=o,o.__super__=r.prototype,o};C.extend=b.extend=D.extend=x.extend=R.extend=Y;var F=function(){throw new Error('A "url" property or function must be specified')},L=function(t,e){var n=e.error;e.error=function(o){n&&n.call(e.context,t,o,e),t.trigger("error",t,o,e)}};return e})}).call(this,"undefined"!=typeof global?global:"undefined"!=typeof self?self:"undefined"!=typeof window?window:{})},{47:47}],5:[function(t,e,n){function o(t){t=t||{},this.ms=t.min||100,this.max=t.max||1e4,this.factor=t.factor||2,this.jitter=t.jitter>0&&t.jitter<=1?t.jitter:0,this.attempts=0}e.exports=o,o.prototype.duration=function(){var t=this.ms*Math.pow(this.factor,this.attempts++);if(this.jitter){var e=Math.random(),n=Math.floor(e*this.jitter*t);t=0==(1&Math.floor(10*e))?t-n:t+n}return 0|Math.min(t,this.max)},o.prototype.reset=function(){this.attempts=0},o.prototype.setMin=function(t){this.ms=t},o.prototype.setMax=function(t){this.max=t},o.prototype.setJitter=function(t){this.jitter=t}},{}],6:[function(t,e,n){!function(){"use strict";for(var t="ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789+/",e=new Uint8Array(256),o=0;o<t.length;o++)e[t.charCodeAt(o)]=o;n.encode=function(e){var n,o=new Uint8Array(e),r=o.length,i="";for(n=0;n<r;n+=3)i+=t[o[n]>>2],i+=t[(3&o[n])<<4|o[n+1]>>4],i+=t[(15&o[n+1])<<2|o[n+2]>>6],i+=t[63&o[n+2]];return r%3===2?i=i.substring(0,i.length-1)+"=":r%3===1&&(i=i.substring(0,i.length-2)+"=="),i},n.decode=function(t){var n,o,r,i,s,a=.75*t.length,l=t.length,u=0;"="===t[t.length-1]&&(a--,"="===t[t.length-2]&&a--);var c=new ArrayBuffer(a),d=new Uint8Array(c);for(n=0;n<l;n+=4)o=e[t.charCodeAt(n)],r=e[t.charCodeAt(n+1)],i=e[t.charCodeAt(n+2)],s=e[t.charCodeAt(n+3)],d[u++]=o<<2|r>>4,d[u++]=(15&r)<<4|i>>2,d[u++]=(3&i)<<6|63&s;return c}}()},{}],7:[function(t,e,n){(function(t){function n(t){for(var e=0;e<t.length;e++){var n=t[e];if(n.buffer instanceof ArrayBuffer){var o=n.buffer;if(n.byteLength!==o.byteLength){var r=new Uint8Array(n.byteLength);r.set(new Uint8Array(o,n.byteOffset,n.byteLength)),o=r.buffer}t[e]=o}}}function o(t,e){e=e||{};var o=new i;n(t);for(var r=0;r<t.length;r++)o.append(t[r]);return e.type?o.getBlob(e.type):o.getBlob()}function r(t,e){return n(t),new Blob(t,e||{})}var i=t.BlobBuilder||t.WebKitBlobBuilder||t.MSBlobBuilder||t.MozBlobBuilder,s=function(){try{var t=new Blob(["hi"]);return 2===t.size}catch(e){return!1}}(),a=s&&function(){try{var t=new Blob([new Uint8Array([1,2])]);return 2===t.size}catch(e){return!1}}(),l=i&&i.prototype.append&&i.prototype.getBlob;e.exports=function(){return s?a?t.Blob:r:l?o:void 0}()}).call(this,"undefined"!=typeof global?global:"undefined"!=typeof self?self:"undefined"!=typeof window?window:{})},{}],8:[function(t,e,n){},{}],9:[function(t,e,n){var o=[].slice;e.exports=function(t,e){if("string"==typeof e&&(e=t[e]),"function"!=typeof e)throw new Error("bind() requires a function");var n=o.call(arguments,2);return function(){return e.apply(t,n.concat(o.call(arguments)))}}},{}],10:[function(t,e,n){function o(t){if(t)return r(t)}function r(t){for(var e in o.prototype)t[e]=o.prototype[e];return t}"undefined"!=typeof e&&(e.exports=o),o.prototype.on=o.prototype.addEventListener=function(t,e){return this._callbacks=this._callbacks||{},(this._callbacks["$"+t]=this._callbacks["$"+t]||[]).push(e),this},o.prototype.once=function(t,e){function n(){this.off(t,n),e.apply(this,arguments)}return n.fn=e,this.on(t,n),this},o.prototype.off=o.prototype.removeListener=o.prototype.removeAllListeners=o.prototype.removeEventListener=function(t,e){if(this._callbacks=this._callbacks||{},0==arguments.length)return this._callbacks={},this;var n=this._callbacks["$"+t];if(!n)return this;if(1==arguments.length)return delete this._callbacks["$"+t],this;for(var o,r=0;r<n.length;r++)if(o=n[r],o===e||o.fn===e){n.splice(r,1);break}return this},o.prototype.emit=function(t){this._callbacks=this._callbacks||{};var e=[].slice.call(arguments,1),n=this._callbacks["$"+t];if(n){n=n.slice(0);for(var o=0,r=n.length;o<r;++o)n[o].apply(this,e)}return this},o.prototype.listeners=function(t){return this._callbacks=this._callbacks||{},this._callbacks["$"+t]||[]},o.prototype.hasListeners=function(t){return!!this.listeners(t).length}},{}],11:[function(t,e,n){e.exports=function(t,e){var n=function(){};n.prototype=e.prototype,t.prototype=new n,t.prototype.constructor=t}},{}],12:[function(t,e,n){(function(o){function r(){return!("undefined"==typeof window||!window.process||"renderer"!==window.process.type)||("undefined"==typeof navigator||!navigator.userAgent||!navigator.userAgent.toLowerCase().match(/(edge|trident)\/(\d+)/))&&("undefined"!=typeof document&&document.documentElement&&document.documentElement.style&&document.documentElement.style.WebkitAppearance||"undefined"!=typeof window&&window.console&&(window.console.firebug||window.console.exception&&window.console.table)||"undefined"!=typeof navigator&&navigator.userAgent&&navigator.userAgent.toLowerCase().match(/firefox\/(\d+)/)&&parseInt(RegExp.$1,10)>=31||"undefined"!=typeof navigator&&navigator.userAgent&&navigator.userAgent.toLowerCase().match(/applewebkit\/(\d+)/))}function i(t){var e=this.useColors;if(t[0]=(e?"%c":"")+this.namespace+(e?" %c":" ")+t[0]+(e?"%c ":" ")+"+"+n.humanize(this.diff),e){var o="color: "+this.color;t.splice(1,0,o,"color: inherit");var r=0,i=0;t[0].replace(/%[a-zA-Z%]/g,function(t){"%%"!==t&&(r++,"%c"===t&&(i=r))}),t.splice(i,0,o)}}function s(){return"object"==typeof console&&console.log&&Function.prototype.apply.call(console.log,console,arguments)}function a(t){try{null==t?n.storage.removeItem("debug"):n.storage.debug=t}catch(e){}}function l(){var t;try{t=n.storage.debug}catch(e){}return!t&&"undefined"!=typeof o&&"env"in o&&(t=o.env.DEBUG),t}function u(){try{return window.localStorage}catch(t){}}n=e.exports=t(13),n.log=s,n.formatArgs=i,n.save=a,n.load=l,n.useColors=r,n.storage="undefined"!=typeof chrome&&"undefined"!=typeof chrome.storage?chrome.storage.local:u(),n.colors=["#0000CC","#0000FF","#0033CC","#0033FF","#0066CC","#0066FF","#0099CC","#0099FF","#00CC00","#00CC33","#00CC66","#00CC99","#00CCCC","#00CCFF","#3300CC","#3300FF","#3333CC","#3333FF","#3366CC","#3366FF","#3399CC","#3399FF","#33CC00","#33CC33","#33CC66","#33CC99","#33CCCC","#33CCFF","#6600CC","#6600FF","#6633CC","#6633FF","#66CC00","#66CC33","#9900CC","#9900FF","#9933CC","#9933FF","#99CC00","#99CC33","#CC0000","#CC0033","#CC0066","#CC0099","#CC00CC","#CC00FF","#CC3300","#CC3333","#CC3366","#CC3399","#CC33CC","#CC33FF","#CC6600","#CC6633","#CC9900","#CC9933","#CCCC00","#CCCC33","#FF0000","#FF0033","#FF0066","#FF0099","#FF00CC","#FF00FF","#FF3300","#FF3333","#FF3366","#FF3399","#FF33CC","#FF33FF","#FF6600","#FF6633","#FF9900","#FF9933","#FFCC00","#FFCC33"],n.formatters.j=function(t){try{return JSON.stringify(t)}catch(e){return"[UnexpectedJSONParseError]: "+e.message}},n.enable(l())}).call(this,t(36))},{13:13,36:36}],13:[function(t,e,n){function o(t){var e,o=0;for(e in t)o=(o<<5)-o+t.charCodeAt(e),o|=0;return n.colors[Math.abs(o)%n.colors.length]}function r(t){function e(){if(e.enabled){var t=e,o=+new Date,i=o-(r||o);t.diff=i,t.prev=r,t.curr=o,r=o;for(var s=new Array(arguments.length),a=0;a<s.length;a++)s[a]=arguments[a];s[0]=n.coerce(s[0]),"string"!=typeof s[0]&&s.unshift("%O");var l=0;s[0]=s[0].replace(/%([a-zA-Z%])/g,function(e,o){if("%%"===e)return e;l++;var r=n.formatters[o];if("function"==typeof r){var i=s[l];e=r.call(t,i),s.splice(l,1),l--}return e}),n.formatArgs.call(t,s);var u=e.log||n.log||console.log.bind(console);u.apply(t,s)}}var r;return e.namespace=t,e.enabled=n.enabled(t),e.useColors=n.useColors(),e.color=o(t),e.destroy=i,"function"==typeof n.init&&n.init(e),n.instances.push(e),e}function i(){var t=n.instances.indexOf(this);return t!==-1&&(n.instances.splice(t,1),!0)}function s(t){n.save(t),n.names=[],n.skips=[];var e,o=("string"==typeof t?t:"").split(/[\s,]+/),r=o.length;for(e=0;e<r;e++)o[e]&&(t=o[e].replace(/\*/g,".*?"),"-"===t[0]?n.skips.push(new RegExp("^"+t.substr(1)+"$")):n.names.push(new RegExp("^"+t+"$")));for(e=0;e<n.instances.length;e++){var i=n.instances[e];i.enabled=n.enabled(i.namespace)}}function a(){n.enable("")}function l(t){if("*"===t[t.length-1])return!0;var e,o;for(e=0,o=n.skips.length;e<o;e++)if(n.skips[e].test(t))return!1;for(e=0,o=n.names.length;e<o;e++)if(n.names[e].test(t))return!0;return!1}function u(t){return t instanceof Error?t.stack||t.message:t}n=e.exports=r.debug=r["default"]=r,n.coerce=u,n.disable=a,n.enable=s,n.enabled=l,n.humanize=t(32),n.instances=[],n.names=[],n.skips=[],n.formatters={}},{32:32}],14:[function(t,e,n){e.exports=t(15),e.exports.parser=t(23)},{15:15,23:23}],15:[function(t,e,n){(function(n){function o(t,e){if(!(this instanceof o))return new o(t,e);e=e||{},t&&"object"==typeof t&&(e=t,t=null),t?(t=c(t),e.hostname=t.host,e.secure="https"===t.protocol||"wss"===t.protocol,e.port=t.port,t.query&&(e.query=t.query)):e.host&&(e.hostname=c(e.host).host),this.secure=null!=e.secure?e.secure:n.location&&"https:"===location.protocol,e.hostname&&!e.port&&(e.port=this.secure?"443":"80"),this.agent=e.agent||!1,this.hostname=e.hostname||(n.location?location.hostname:"localhost"),this.port=e.port||(n.location&&location.port?location.port:this.secure?443:80),this.query=e.query||{},"string"==typeof this.query&&(this.query=d.decode(this.query)),this.upgrade=!1!==e.upgrade,this.path=(e.path||"/engine.io").replace(/\/$/,"")+"/",this.forceJSONP=!!e.forceJSONP,this.jsonp=!1!==e.jsonp,this.forceBase64=!!e.forceBase64,this.enablesXDR=!!e.enablesXDR,this.timestampParam=e.timestampParam||"t",this.timestampRequests=e.timestampRequests,this.transports=e.transports||["polling","websocket"],this.transportOptions=e.transportOptions||{},this.readyState="",this.writeBuffer=[],this.prevBufferLen=0,this.policyPort=e.policyPort||843,this.rememberUpgrade=e.rememberUpgrade||!1,this.binaryType=null,this.onlyBinaryUpgrades=e.onlyBinaryUpgrades,this.perMessageDeflate=!1!==e.perMessageDeflate&&(e.perMessageDeflate||{}),!0===this.perMessageDeflate&&(this.perMessageDeflate={}),this.perMessageDeflate&&null==this.perMessageDeflate.threshold&&(this.perMessageDeflate.threshold=1024),this.pfx=e.pfx||null,this.key=e.key||null,this.passphrase=e.passphrase||null,this.cert=e.cert||null,this.ca=e.ca||null,this.ciphers=e.ciphers||null,this.rejectUnauthorized=void 0===e.rejectUnauthorized||e.rejectUnauthorized,this.forceNode=!!e.forceNode;var r="object"==typeof n&&n;r.global===r&&(e.extraHeaders&&Object.keys(e.extraHeaders).length>0&&(this.extraHeaders=e.extraHeaders),e.localAddress&&(this.localAddress=e.localAddress)),this.id=null,this.upgrades=null,this.pingInterval=null,this.pingTimeout=null,this.pingIntervalTimer=null,this.pingTimeoutTimer=null,this.open()}function r(t){var e={};for(var n in t)t.hasOwnProperty(n)&&(e[n]=t[n]);return e}var i=t(17),s=t(10),a=t(12)("engine.io-client:socket"),l=t(29),u=t(23),c=t(35),d=t(34);e.exports=o,o.priorWebsocketSuccess=!1,s(o.prototype),o.protocol=u.protocol,o.Socket=o,o.Transport=t(16),o.transports=t(17),o.parser=t(23),o.prototype.createTransport=function(t){a('creating transport "%s"',t);var e=r(this.query);e.EIO=u.protocol,e.transport=t;var n=this.transportOptions[t]||{};this.id&&(e.sid=this.id);var o=new i[t]({query:e,socket:this,agent:n.agent||this.agent,hostname:n.hostname||this.hostname,port:n.port||this.port,secure:n.secure||this.secure,path:n.path||this.path,forceJSONP:n.forceJSONP||this.forceJSONP,jsonp:n.jsonp||this.jsonp,forceBase64:n.forceBase64||this.forceBase64,enablesXDR:n.enablesXDR||this.enablesXDR,timestampRequests:n.timestampRequests||this.timestampRequests,timestampParam:n.timestampParam||this.timestampParam,policyPort:n.policyPort||this.policyPort,pfx:n.pfx||this.pfx,key:n.key||this.key,passphrase:n.passphrase||this.passphrase,cert:n.cert||this.cert,ca:n.ca||this.ca,ciphers:n.ciphers||this.ciphers,rejectUnauthorized:n.rejectUnauthorized||this.rejectUnauthorized,perMessageDeflate:n.perMessageDeflate||this.perMessageDeflate,extraHeaders:n.extraHeaders||this.extraHeaders,forceNode:n.forceNode||this.forceNode,localAddress:n.localAddress||this.localAddress,requestTimeout:n.requestTimeout||this.requestTimeout,protocols:n.protocols||void 0});return o},o.prototype.open=function(){var t;if(this.rememberUpgrade&&o.priorWebsocketSuccess&&this.transports.indexOf("websocket")!==-1)t="websocket";else{if(0===this.transports.length){var e=this;return void setTimeout(function(){e.emit("error","No transports available")},0)}t=this.transports[0]}this.readyState="opening";try{t=this.createTransport(t)}catch(n){return this.transports.shift(),void this.open()}t.open(),this.setTransport(t)},o.prototype.setTransport=function(t){a("setting transport %s",t.name);var e=this;this.transport&&(a("clearing existing transport %s",this.transport.name),this.transport.removeAllListeners()),this.transport=t,t.on("drain",function(){e.onDrain()}).on("packet",function(t){e.onPacket(t)}).on("error",function(t){e.onError(t)}).on("close",function(){e.onClose("transport close")})},o.prototype.probe=function(t){function e(){if(h.onlyBinaryUpgrades){var e=!this.supportsBinary&&h.transport.supportsBinary;d=d||e}d||(a('probe transport "%s" opened',t),c.send([{type:"ping",data:"probe"}]),c.once("packet",function(e){if(!d)if("pong"===e.type&&"probe"===e.data){if(a('probe transport "%s" pong',t),h.upgrading=!0,h.emit("upgrading",c),!c)return;o.priorWebsocketSuccess="websocket"===c.name,a('pausing current transport "%s"',h.transport.name),h.transport.pause(function(){d||"closed"!==h.readyState&&(a("changing transport and sending upgrade packet"),u(),h.setTransport(c),c.send([{type:"upgrade"}]),h.emit("upgrade",c),c=null,h.upgrading=!1,h.flush())})}else{a('probe transport "%s" failed',t);var n=new Error("probe error");n.transport=c.name,h.emit("upgradeError",n)}}))}function n(){d||(d=!0,u(),c.close(),c=null)}function r(e){var o=new Error("probe error: "+e);o.transport=c.name,n(),a('probe transport "%s" failed because of error: %s',t,e),h.emit("upgradeError",o)}function i(){r("transport closed")}function s(){r("socket closed")}function l(t){c&&t.name!==c.name&&(a('"%s" works - aborting "%s"',t.name,c.name),n())}function u(){c.removeListener("open",e),c.removeListener("error",r),c.removeListener("close",i),h.removeListener("close",s),h.removeListener("upgrading",l)}a('probing transport "%s"',t);var c=this.createTransport(t,{probe:1}),d=!1,h=this;o.priorWebsocketSuccess=!1,c.once("open",e),c.once("error",r),c.once("close",i),this.once("close",s),this.once("upgrading",l),c.open()},o.prototype.onOpen=function(){if(a("socket open"),this.readyState="open",o.priorWebsocketSuccess="websocket"===this.transport.name,this.emit("open"),this.flush(),"open"===this.readyState&&this.upgrade&&this.transport.pause){a("starting upgrade probes");for(var t=0,e=this.upgrades.length;t<e;t++)this.probe(this.upgrades[t])}},o.prototype.onPacket=function(t){if("opening"===this.readyState||"open"===this.readyState||"closing"===this.readyState)switch(a('socket receive: type "%s", data "%s"',t.type,t.data),this.emit("packet",t),this.emit("heartbeat"),t.type){case"open":this.onHandshake(JSON.parse(t.data));break;case"pong":this.setPing(),this.emit("pong");break;case"error":var e=new Error("server error");e.code=t.data,this.onError(e);break;case"message":this.emit("data",t.data),this.emit("message",t.data)}else a('packet received with socket readyState "%s"',this.readyState)},o.prototype.onHandshake=function(t){this.emit("handshake",t),this.id=t.sid,this.transport.query.sid=t.sid,this.upgrades=this.filterUpgrades(t.upgrades),this.pingInterval=t.pingInterval,this.pingTimeout=t.pingTimeout,this.onOpen(),"closed"!==this.readyState&&(this.setPing(),this.removeListener("heartbeat",this.onHeartbeat),this.on("heartbeat",this.onHeartbeat))},o.prototype.onHeartbeat=function(t){clearTimeout(this.pingTimeoutTimer);var e=this;e.pingTimeoutTimer=setTimeout(function(){"closed"!==e.readyState&&e.onClose("ping timeout")},t||e.pingInterval+e.pingTimeout)},o.prototype.setPing=function(){var t=this;clearTimeout(t.pingIntervalTimer),t.pingIntervalTimer=setTimeout(function(){a("writing ping packet - expecting pong within %sms",t.pingTimeout),t.ping(),t.onHeartbeat(t.pingTimeout)},t.pingInterval)},o.prototype.ping=function(){var t=this;this.sendPacket("ping",function(){t.emit("ping")})},o.prototype.onDrain=function(){this.writeBuffer.splice(0,this.prevBufferLen),this.prevBufferLen=0,0===this.writeBuffer.length?this.emit("drain"):this.flush()},o.prototype.flush=function(){"closed"!==this.readyState&&this.transport.writable&&!this.upgrading&&this.writeBuffer.length&&(a("flushing %d packets in socket",this.writeBuffer.length),this.transport.send(this.writeBuffer),this.prevBufferLen=this.writeBuffer.length,this.emit("flush"))},o.prototype.write=o.prototype.send=function(t,e,n){return this.sendPacket("message",t,e,n),this},o.prototype.sendPacket=function(t,e,n,o){if("function"==typeof e&&(o=e,e=void 0),"function"==typeof n&&(o=n,n=null),"closing"!==this.readyState&&"closed"!==this.readyState){n=n||{},n.compress=!1!==n.compress;var r={type:t,data:e,options:n};this.emit("packetCreate",r),this.writeBuffer.push(r),o&&this.once("flush",o),this.flush()}},o.prototype.close=function(){function t(){o.onClose("forced close"),a("socket closing - telling transport to close"),o.transport.close()}function e(){o.removeListener("upgrade",e),o.removeListener("upgradeError",e),t()}function n(){o.once("upgrade",e),o.once("upgradeError",e)}if("opening"===this.readyState||"open"===this.readyState){this.readyState="closing";var o=this;this.writeBuffer.length?this.once("drain",function(){this.upgrading?n():t()}):this.upgrading?n():t()}return this},o.prototype.onError=function(t){a("socket error %j",t),o.priorWebsocketSuccess=!1,this.emit("error",t),this.onClose("transport error",t)},o.prototype.onClose=function(t,e){if("opening"===this.readyState||"open"===this.readyState||"closing"===this.readyState){a('socket close with reason: "%s"',t);var n=this;clearTimeout(this.pingIntervalTimer),clearTimeout(this.pingTimeoutTimer),this.transport.removeAllListeners("close"),this.transport.close(),this.transport.removeAllListeners(),this.readyState="closed",this.id=null,this.emit("close",t,e),n.writeBuffer=[],n.prevBufferLen=0}},o.prototype.filterUpgrades=function(t){for(var e=[],n=0,o=t.length;n<o;n++)~l(this.transports,t[n])&&e.push(t[n]);return e}}).call(this,"undefined"!=typeof global?global:"undefined"!=typeof self?self:"undefined"!=typeof window?window:{})},{10:10,12:12,16:16,17:17,23:23,29:29,34:34,35:35}],16:[function(t,e,n){function o(t){this.path=t.path,this.hostname=t.hostname,this.port=t.port,this.secure=t.secure,this.query=t.query,this.timestampParam=t.timestampParam,this.timestampRequests=t.timestampRequests,this.readyState="",this.agent=t.agent||!1,this.socket=t.socket,this.enablesXDR=t.enablesXDR,this.pfx=t.pfx,this.key=t.key,this.passphrase=t.passphrase,this.cert=t.cert,this.ca=t.ca,this.ciphers=t.ciphers,this.rejectUnauthorized=t.rejectUnauthorized,this.forceNode=t.forceNode,this.extraHeaders=t.extraHeaders,this.localAddress=t.localAddress}var r=t(23),i=t(10);e.exports=o,i(o.prototype),o.prototype.onError=function(t,e){var n=new Error(t);return n.type="TransportError",n.description=e,this.emit("error",n),this},o.prototype.open=function(){return"closed"!==this.readyState&&""!==this.readyState||(this.readyState="opening",this.doOpen()),this},o.prototype.close=function(){return"opening"!==this.readyState&&"open"!==this.readyState||(this.doClose(),this.onClose()),this},o.prototype.send=function(t){if("open"!==this.readyState)throw new Error("Transport not open");this.write(t)},o.prototype.onOpen=function(){this.readyState="open",this.writable=!0,this.emit("open")},o.prototype.onData=function(t){var e=r.decodePacket(t,this.socket.binaryType);this.onPacket(e)},o.prototype.onPacket=function(t){this.emit("packet",t)},o.prototype.onClose=function(){this.readyState="closed",this.emit("close")}},{10:10,23:23}],17:[function(t,e,n){(function(e){function o(t){var n,o=!1,a=!1,l=!1!==t.jsonp;if(e.location){var u="https:"===location.protocol,c=location.port;c||(c=u?443:80),o=t.hostname!==location.hostname||c!==t.port,a=t.secure!==u}if(t.xdomain=o,t.xscheme=a,n=new r(t),"open"in n&&!t.forceJSONP)return new i(t);if(!l)throw new Error("JSONP disabled");return new s(t)}var r=t(22),i=t(19),s=t(18),a=t(21);n.polling=o,n.websocket=a}).call(this,"undefined"!=typeof global?global:"undefined"!=typeof self?self:"undefined"!=typeof window?window:{})},{18:18,19:19,21:21,22:22}],18:[function(t,e,n){(function(n){function o(){}function r(t){i.call(this,t),this.query=this.query||{},a||(n.___eio||(n.___eio=[]),a=n.___eio),this.index=a.length;var e=this;a.push(function(t){e.onData(t)}),this.query.j=this.index,n.document&&n.addEventListener&&n.addEventListener("beforeunload",function(){e.script&&(e.script.onerror=o)},!1)}var i=t(20),s=t(11);e.exports=r;var a,l=/\n/g,u=/\\n/g;s(r,i),r.prototype.supportsBinary=!1,r.prototype.doClose=function(){this.script&&(this.script.parentNode.removeChild(this.script),this.script=null),this.form&&(this.form.parentNode.removeChild(this.form),this.form=null,this.iframe=null),i.prototype.doClose.call(this)},r.prototype.doPoll=function(){var t=this,e=document.createElement("script");this.script&&(this.script.parentNode.removeChild(this.script),this.script=null),e.async=!0,e.src=this.uri(),e.onerror=function(e){t.onError("jsonp poll error",e)};var n=document.getElementsByTagName("script")[0];n?n.parentNode.insertBefore(e,n):(document.head||document.body).appendChild(e),this.script=e;var o="undefined"!=typeof navigator&&/gecko/i.test(navigator.userAgent);o&&setTimeout(function(){var t=document.createElement("iframe");document.body.appendChild(t),document.body.removeChild(t)},100)},r.prototype.doWrite=function(t,e){function n(){o(),e()}function o(){if(r.iframe)try{r.form.removeChild(r.iframe)}catch(t){r.onError("jsonp polling iframe removal error",t)}try{var e='<iframe src="javascript:0" name="'+r.iframeId+'">';i=document.createElement(e)}catch(t){i=document.createElement("iframe"),i.name=r.iframeId,i.src="javascript:0"}i.id=r.iframeId,r.form.appendChild(i),r.iframe=i}var r=this;if(!this.form){var i,s=document.createElement("form"),a=document.createElement("textarea"),c=this.iframeId="eio_iframe_"+this.index;s.className="socketio",s.style.position="absolute",s.style.top="-1000px",s.style.left="-1000px",s.target=c,s.method="POST",s.setAttribute("accept-charset","utf-8"),a.name="d",s.appendChild(a),document.body.appendChild(s),this.form=s,this.area=a}this.form.action=this.uri(),o(),t=t.replace(u,"\\\n"),this.area.value=t.replace(l,"\\n");try{this.form.submit()}catch(d){}this.iframe.attachEvent?this.iframe.onreadystatechange=function(){"complete"===r.iframe.readyState&&n()}:this.iframe.onload=n}}).call(this,"undefined"!=typeof global?global:"undefined"!=typeof self?self:"undefined"!=typeof window?window:{})},{11:11,20:20}],19:[function(t,e,n){(function(n){function o(){}function r(t){if(l.call(this,t),this.requestTimeout=t.requestTimeout,this.extraHeaders=t.extraHeaders,n.location){var e="https:"===location.protocol,o=location.port;o||(o=e?443:80),this.xd=t.hostname!==n.location.hostname||o!==t.port,this.xs=t.secure!==e}}function i(t){this.method=t.method||"GET",this.uri=t.uri,this.xd=!!t.xd,this.xs=!!t.xs,this.async=!1!==t.async,this.data=void 0!==t.data?t.data:null,this.agent=t.agent,this.isBinary=t.isBinary,this.supportsBinary=t.supportsBinary,this.enablesXDR=t.enablesXDR,this.requestTimeout=t.requestTimeout,this.pfx=t.pfx,this.key=t.key,this.passphrase=t.passphrase,this.cert=t.cert,this.ca=t.ca,this.ciphers=t.ciphers,this.rejectUnauthorized=t.rejectUnauthorized,this.extraHeaders=t.extraHeaders,this.create()}function s(){for(var t in i.requests)i.requests.hasOwnProperty(t)&&i.requests[t].abort()}var a=t(22),l=t(20),u=t(10),c=t(11),d=t(12)("engine.io-client:polling-xhr");e.exports=r,e.exports.Request=i,c(r,l),r.prototype.supportsBinary=!0,r.prototype.request=function(t){return t=t||{},t.uri=this.uri(),t.xd=this.xd,t.xs=this.xs,t.agent=this.agent||!1,t.supportsBinary=this.supportsBinary,t.enablesXDR=this.enablesXDR,t.pfx=this.pfx,t.key=this.key,t.passphrase=this.passphrase,t.cert=this.cert,t.ca=this.ca,t.ciphers=this.ciphers,t.rejectUnauthorized=this.rejectUnauthorized,t.requestTimeout=this.requestTimeout,t.extraHeaders=this.extraHeaders,new i(t)},r.prototype.doWrite=function(t,e){var n="string"!=typeof t&&void 0!==t,o=this.request({method:"POST",data:t,isBinary:n}),r=this;o.on("success",e),o.on("error",function(t){r.onError("xhr post error",t)}),this.sendXhr=o},r.prototype.doPoll=function(){d("xhr poll");var t=this.request(),e=this;t.on("data",function(t){e.onData(t)}),t.on("error",function(t){e.onError("xhr poll error",t)}),this.pollXhr=t},u(i.prototype),i.prototype.create=function(){var t={agent:this.agent,xdomain:this.xd,xscheme:this.xs,enablesXDR:this.enablesXDR};t.pfx=this.pfx,t.key=this.key,t.passphrase=this.passphrase,t.cert=this.cert,t.ca=this.ca,t.ciphers=this.ciphers,t.rejectUnauthorized=this.rejectUnauthorized;var e=this.xhr=new a(t),o=this;try{d("xhr open %s: %s",this.method,this.uri),e.open(this.method,this.uri,this.async);try{if(this.extraHeaders){e.setDisableHeaderCheck&&e.setDisableHeaderCheck(!0);for(var r in this.extraHeaders)this.extraHeaders.hasOwnProperty(r)&&e.setRequestHeader(r,this.extraHeaders[r])}}catch(s){}if("POST"===this.method)try{this.isBinary?e.setRequestHeader("Content-type","application/octet-stream"):e.setRequestHeader("Content-type","text/plain;charset=UTF-8")}catch(s){}try{e.setRequestHeader("Accept","*/*")}catch(s){}"withCredentials"in e&&(e.withCredentials=!0),this.requestTimeout&&(e.timeout=this.requestTimeout),this.hasXDR()?(e.onload=function(){o.onLoad()},e.onerror=function(){o.onError(e.responseText)}):e.onreadystatechange=function(){if(2===e.readyState)try{var t=e.getResponseHeader("Content-Type");o.supportsBinary&&"application/octet-stream"===t&&(e.responseType="arraybuffer")}catch(n){}4===e.readyState&&(200===e.status||1223===e.status?o.onLoad():setTimeout(function(){o.onError(e.status)},0))},d("xhr data %s",this.data),e.send(this.data)}catch(s){return void setTimeout(function(){o.onError(s)},0)}n.document&&(this.index=i.requestsCount++,i.requests[this.index]=this)},i.prototype.onSuccess=function(){this.emit("success"),this.cleanup()},i.prototype.onData=function(t){this.emit("data",t),this.onSuccess()},i.prototype.onError=function(t){this.emit("error",t),this.cleanup(!0)},i.prototype.cleanup=function(t){if("undefined"!=typeof this.xhr&&null!==this.xhr){if(this.hasXDR()?this.xhr.onload=this.xhr.onerror=o:this.xhr.onreadystatechange=o,t)try{this.xhr.abort()}catch(e){}n.document&&delete i.requests[this.index],this.xhr=null}},i.prototype.onLoad=function(){var t;try{var e;try{e=this.xhr.getResponseHeader("Content-Type")}catch(n){}t="application/octet-stream"===e?this.xhr.response||this.xhr.responseText:this.xhr.responseText}catch(n){this.onError(n)}null!=t&&this.onData(t)},i.prototype.hasXDR=function(){return"undefined"!=typeof n.XDomainRequest&&!this.xs&&this.enablesXDR},i.prototype.abort=function(){this.cleanup()},i.requestsCount=0,i.requests={},n.document&&(n.attachEvent?n.attachEvent("onunload",s):n.addEventListener&&n.addEventListener("beforeunload",s,!1))}).call(this,"undefined"!=typeof global?global:"undefined"!=typeof self?self:"undefined"!=typeof window?window:{})},{10:10,11:11,12:12,20:20,22:22}],20:[function(t,e,n){function o(t){var e=t&&t.forceBase64;c&&!e||(this.supportsBinary=!1),r.call(this,t)}var r=t(16),i=t(34),s=t(23),a=t(11),l=t(48),u=t(12)("engine.io-client:polling");e.exports=o;var c=function(){var e=t(22),n=new e({xdomain:!1});return null!=n.responseType}();a(o,r),o.prototype.name="polling",o.prototype.doOpen=function(){this.poll()},o.prototype.pause=function(t){function e(){u("paused"),n.readyState="paused",t()}var n=this;if(this.readyState="pausing",this.polling||!this.writable){var o=0;this.polling&&(u("we are currently polling - waiting to pause"),o++,this.once("pollComplete",function(){u("pre-pause polling complete"),--o||e()})),this.writable||(u("we are currently writing - waiting to pause"),o++,this.once("drain",function(){u("pre-pause writing complete"),--o||e()}))}else e()},o.prototype.poll=function(){u("polling"),this.polling=!0,this.doPoll(),this.emit("poll")},o.prototype.onData=function(t){var e=this;u("polling got data %s",t);var n=function(t,n,o){return"opening"===e.readyState&&e.onOpen(),"close"===t.type?(e.onClose(),!1):void e.onPacket(t)};s.decodePayload(t,this.socket.binaryType,n),"closed"!==this.readyState&&(this.polling=!1,this.emit("pollComplete"),"open"===this.readyState?this.poll():u('ignoring poll - transport state "%s"',this.readyState))},o.prototype.doClose=function(){function t(){u("writing close packet"),e.write([{type:"close"}])}var e=this;"open"===this.readyState?(u("transport open - closing"),t()):(u("transport not open - deferring close"),this.once("open",t))},o.prototype.write=function(t){var e=this;this.writable=!1;var n=function(){e.writable=!0,e.emit("drain")};s.encodePayload(t,this.supportsBinary,function(t){e.doWrite(t,n)})},o.prototype.uri=function(){var t=this.query||{},e=this.secure?"https":"http",n="";!1!==this.timestampRequests&&(t[this.timestampParam]=l()),this.supportsBinary||t.sid||(t.b64=1),t=i.encode(t),this.port&&("https"===e&&443!==Number(this.port)||"http"===e&&80!==Number(this.port))&&(n=":"+this.port),t.length&&(t="?"+t);var o=this.hostname.indexOf(":")!==-1;return e+"://"+(o?"["+this.hostname+"]":this.hostname)+n+this.path+t}},{11:11,12:12,16:16,22:22,23:23,34:34,48:48}],21:[function(t,e,n){(function(n){function o(t){var e=t&&t.forceBase64;e&&(this.supportsBinary=!1),
this.perMessageDeflate=t.perMessageDeflate,this.usingBrowserWebSocket=d&&!t.forceNode,this.protocols=t.protocols,this.usingBrowserWebSocket||(p=r),i.call(this,t)}var r,i=t(16),s=t(23),a=t(34),l=t(11),u=t(48),c=t(12)("engine.io-client:websocket"),d=n.WebSocket||n.MozWebSocket;if("undefined"==typeof window)try{r=t(8)}catch(h){}var p=d;p||"undefined"!=typeof window||(p=r),e.exports=o,l(o,i),o.prototype.name="websocket",o.prototype.supportsBinary=!0,o.prototype.doOpen=function(){if(this.check()){var t=this.uri(),e=this.protocols,n={agent:this.agent,perMessageDeflate:this.perMessageDeflate};n.pfx=this.pfx,n.key=this.key,n.passphrase=this.passphrase,n.cert=this.cert,n.ca=this.ca,n.ciphers=this.ciphers,n.rejectUnauthorized=this.rejectUnauthorized,this.extraHeaders&&(n.headers=this.extraHeaders),this.localAddress&&(n.localAddress=this.localAddress);try{this.ws=this.usingBrowserWebSocket?e?new p(t,e):new p(t):new p(t,e,n)}catch(o){return this.emit("error",o)}void 0===this.ws.binaryType&&(this.supportsBinary=!1),this.ws.supports&&this.ws.supports.binary?(this.supportsBinary=!0,this.ws.binaryType="nodebuffer"):this.ws.binaryType="arraybuffer",this.addEventListeners()}},o.prototype.addEventListeners=function(){var t=this;this.ws.onopen=function(){t.onOpen()},this.ws.onclose=function(){t.onClose()},this.ws.onmessage=function(e){t.onData(e.data)},this.ws.onerror=function(e){t.onError("websocket error",e)}},o.prototype.write=function(t){function e(){o.emit("flush"),setTimeout(function(){o.writable=!0,o.emit("drain")},0)}var o=this;this.writable=!1;for(var r=t.length,i=0,a=r;i<a;i++)!function(t){s.encodePacket(t,o.supportsBinary,function(i){if(!o.usingBrowserWebSocket){var s={};if(t.options&&(s.compress=t.options.compress),o.perMessageDeflate){var a="string"==typeof i?n.Buffer.byteLength(i):i.length;a<o.perMessageDeflate.threshold&&(s.compress=!1)}}try{o.usingBrowserWebSocket?o.ws.send(i):o.ws.send(i,s)}catch(l){c("websocket closed before onclose event")}--r||e()})}(t[i])},o.prototype.onClose=function(){i.prototype.onClose.call(this)},o.prototype.doClose=function(){"undefined"!=typeof this.ws&&this.ws.close()},o.prototype.uri=function(){var t=this.query||{},e=this.secure?"wss":"ws",n="";this.port&&("wss"===e&&443!==Number(this.port)||"ws"===e&&80!==Number(this.port))&&(n=":"+this.port),this.timestampRequests&&(t[this.timestampParam]=u()),this.supportsBinary||(t.b64=1),t=a.encode(t),t.length&&(t="?"+t);var o=this.hostname.indexOf(":")!==-1;return e+"://"+(o?"["+this.hostname+"]":this.hostname)+n+this.path+t},o.prototype.check=function(){return!(!p||"__initialize"in p&&this.name===o.prototype.name)}}).call(this,"undefined"!=typeof global?global:"undefined"!=typeof self?self:"undefined"!=typeof window?window:{})},{11:11,12:12,16:16,23:23,34:34,48:48,8:8}],22:[function(t,e,n){(function(n){var o=t(28);e.exports=function(t){var e=t.xdomain,r=t.xscheme,i=t.enablesXDR;try{if("undefined"!=typeof XMLHttpRequest&&(!e||o))return new XMLHttpRequest}catch(s){}try{if("undefined"!=typeof XDomainRequest&&!r&&i)return new XDomainRequest}catch(s){}if(!e)try{return new(n[["Active"].concat("Object").join("X")])("Microsoft.XMLHTTP")}catch(s){}}}).call(this,"undefined"!=typeof global?global:"undefined"!=typeof self?self:"undefined"!=typeof window?window:{})},{28:28}],23:[function(t,e,n){(function(e){function o(t,e){var o="b"+n.packets[t.type]+t.data.data;return e(o)}function r(t,e,o){if(!e)return n.encodeBase64Packet(t,o);var r=t.data,i=new Uint8Array(r),s=new Uint8Array(1+r.byteLength);s[0]=v[t.type];for(var a=0;a<i.length;a++)s[a+1]=i[a];return o(s.buffer)}function i(t,e,o){if(!e)return n.encodeBase64Packet(t,o);var r=new FileReader;return r.onload=function(){t.data=r.result,n.encodePacket(t,e,!0,o)},r.readAsArrayBuffer(t.data)}function s(t,e,o){if(!e)return n.encodeBase64Packet(t,o);if(g)return i(t,e,o);var r=new Uint8Array(1);r[0]=v[t.type];var s=new b([r.buffer,t.data]);return o(s)}function a(t){try{t=f.decode(t,{strict:!1})}catch(e){return!1}return t}function l(t,e,n){for(var o=new Array(t.length),r=p(t.length,n),i=function(t,n,r){e(n,function(e,n){o[t]=n,r(e,o)})},s=0;s<t.length;s++)i(s,t[s],r)}var u,c=t(24),d=t(26),h=t(2),p=t(1),f=t(25);e&&e.ArrayBuffer&&(u=t(6));var m="undefined"!=typeof navigator&&/Android/i.test(navigator.userAgent),y="undefined"!=typeof navigator&&/PhantomJS/i.test(navigator.userAgent),g=m||y;n.protocol=3;var v=n.packets={open:0,close:1,ping:2,pong:3,message:4,upgrade:5,noop:6},C=c(v),w={type:"error",data:"parser error"},b=t(7);n.encodePacket=function(t,n,i,a){"function"==typeof n&&(a=n,n=!1),"function"==typeof i&&(a=i,i=null);var l=void 0===t.data?void 0:t.data.buffer||t.data;if(e.ArrayBuffer&&l instanceof ArrayBuffer)return r(t,n,a);if(b&&l instanceof e.Blob)return s(t,n,a);if(l&&l.base64)return o(t,a);var u=v[t.type];return void 0!==t.data&&(u+=i?f.encode(String(t.data),{strict:!1}):String(t.data)),a(""+u)},n.encodeBase64Packet=function(t,o){var r="b"+n.packets[t.type];if(b&&t.data instanceof e.Blob){var i=new FileReader;return i.onload=function(){var t=i.result.split(",")[1];o(r+t)},i.readAsDataURL(t.data)}var s;try{s=String.fromCharCode.apply(null,new Uint8Array(t.data))}catch(a){for(var l=new Uint8Array(t.data),u=new Array(l.length),c=0;c<l.length;c++)u[c]=l[c];s=String.fromCharCode.apply(null,u)}return r+=e.btoa(s),o(r)},n.decodePacket=function(t,e,o){if(void 0===t)return w;if("string"==typeof t){if("b"===t.charAt(0))return n.decodeBase64Packet(t.substr(1),e);if(o&&(t=a(t),t===!1))return w;var r=t.charAt(0);return Number(r)==r&&C[r]?t.length>1?{type:C[r],data:t.substring(1)}:{type:C[r]}:w}var i=new Uint8Array(t),r=i[0],s=h(t,1);return b&&"blob"===e&&(s=new b([s])),{type:C[r],data:s}},n.decodeBase64Packet=function(t,e){var n=C[t.charAt(0)];if(!u)return{type:n,data:{base64:!0,data:t.substr(1)}};var o=u.decode(t.substr(1));return"blob"===e&&b&&(o=new b([o])),{type:n,data:o}},n.encodePayload=function(t,e,o){function r(t){return t.length+":"+t}function i(t,o){n.encodePacket(t,!!s&&e,!1,function(t){o(null,r(t))})}"function"==typeof e&&(o=e,e=null);var s=d(t);return e&&s?b&&!g?n.encodePayloadAsBlob(t,o):n.encodePayloadAsArrayBuffer(t,o):t.length?void l(t,i,function(t,e){return o(e.join(""))}):o("0:")},n.decodePayload=function(t,e,o){if("string"!=typeof t)return n.decodePayloadAsBinary(t,e,o);"function"==typeof e&&(o=e,e=null);var r;if(""===t)return o(w,0,1);for(var i,s,a="",l=0,u=t.length;l<u;l++){var c=t.charAt(l);if(":"===c){if(""===a||a!=(i=Number(a)))return o(w,0,1);if(s=t.substr(l+1,i),a!=s.length)return o(w,0,1);if(s.length){if(r=n.decodePacket(s,e,!1),w.type===r.type&&w.data===r.data)return o(w,0,1);var d=o(r,l+i,u);if(!1===d)return}l+=i,a=""}else a+=c}return""!==a?o(w,0,1):void 0},n.encodePayloadAsArrayBuffer=function(t,e){function o(t,e){n.encodePacket(t,!0,!0,function(t){return e(null,t)})}return t.length?void l(t,o,function(t,n){var o=n.reduce(function(t,e){var n;return n="string"==typeof e?e.length:e.byteLength,t+n.toString().length+n+2},0),r=new Uint8Array(o),i=0;return n.forEach(function(t){var e="string"==typeof t,n=t;if(e){for(var o=new Uint8Array(t.length),s=0;s<t.length;s++)o[s]=t.charCodeAt(s);n=o.buffer}e?r[i++]=0:r[i++]=1;for(var a=n.byteLength.toString(),s=0;s<a.length;s++)r[i++]=parseInt(a[s]);r[i++]=255;for(var o=new Uint8Array(n),s=0;s<o.length;s++)r[i++]=o[s]}),e(r.buffer)}):e(new ArrayBuffer(0))},n.encodePayloadAsBlob=function(t,e){function o(t,e){n.encodePacket(t,!0,!0,function(t){var n=new Uint8Array(1);if(n[0]=1,"string"==typeof t){for(var o=new Uint8Array(t.length),r=0;r<t.length;r++)o[r]=t.charCodeAt(r);t=o.buffer,n[0]=0}for(var i=t instanceof ArrayBuffer?t.byteLength:t.size,s=i.toString(),a=new Uint8Array(s.length+1),r=0;r<s.length;r++)a[r]=parseInt(s[r]);if(a[s.length]=255,b){var l=new b([n.buffer,a.buffer,t]);e(null,l)}})}l(t,o,function(t,n){return e(new b(n))})},n.decodePayloadAsBinary=function(t,e,o){"function"==typeof e&&(o=e,e=null);for(var r=t,i=[];r.byteLength>0;){for(var s=new Uint8Array(r),a=0===s[0],l="",u=1;255!==s[u];u++){if(l.length>310)return o(w,0,1);l+=s[u]}r=h(r,2+l.length),l=parseInt(l);var c=h(r,0,l);if(a)try{c=String.fromCharCode.apply(null,new Uint8Array(c))}catch(d){var p=new Uint8Array(c);c="";for(var u=0;u<p.length;u++)c+=String.fromCharCode(p[u])}i.push(c),r=h(r,l)}var f=i.length;i.forEach(function(t,r){o(n.decodePacket(t,e,!0),r,f)})}}).call(this,"undefined"!=typeof global?global:"undefined"!=typeof self?self:"undefined"!=typeof window?window:{})},{1:1,2:2,24:24,25:25,26:26,6:6,7:7}],24:[function(t,e,n){e.exports=Object.keys||function(t){var e=[],n=Object.prototype.hasOwnProperty;for(var o in t)n.call(t,o)&&e.push(o);return e}},{}],25:[function(t,e,n){(function(t){!function(o){function r(t){for(var e,n,o=[],r=0,i=t.length;r<i;)e=t.charCodeAt(r++),e>=55296&&e<=56319&&r<i?(n=t.charCodeAt(r++),56320==(64512&n)?o.push(((1023&e)<<10)+(1023&n)+65536):(o.push(e),r--)):o.push(e);return o}function i(t){for(var e,n=t.length,o=-1,r="";++o<n;)e=t[o],e>65535&&(e-=65536,r+=C(e>>>10&1023|55296),e=56320|1023&e),r+=C(e);return r}function s(t,e){if(t>=55296&&t<=57343){if(e)throw Error("Lone surrogate U+"+t.toString(16).toUpperCase()+" is not a scalar value");return!1}return!0}function a(t,e){return C(t>>e&63|128)}function l(t,e){if(0==(4294967168&t))return C(t);var n="";return 0==(4294965248&t)?n=C(t>>6&31|192):0==(4294901760&t)?(s(t,e)||(t=65533),n=C(t>>12&15|224),n+=a(t,6)):0==(4292870144&t)&&(n=C(t>>18&7|240),n+=a(t,12),n+=a(t,6)),n+=C(63&t|128)}function u(t,e){e=e||{};for(var n,o=!1!==e.strict,i=r(t),s=i.length,a=-1,u="";++a<s;)n=i[a],u+=l(n,o);return u}function c(){if(v>=g)throw Error("Invalid byte index");var t=255&y[v];if(v++,128==(192&t))return 63&t;throw Error("Invalid continuation byte")}function d(t){var e,n,o,r,i;if(v>g)throw Error("Invalid byte index");if(v==g)return!1;if(e=255&y[v],v++,0==(128&e))return e;if(192==(224&e)){if(n=c(),i=(31&e)<<6|n,i>=128)return i;throw Error("Invalid continuation byte")}if(224==(240&e)){if(n=c(),o=c(),i=(15&e)<<12|n<<6|o,i>=2048)return s(i,t)?i:65533;throw Error("Invalid continuation byte")}if(240==(248&e)&&(n=c(),o=c(),r=c(),i=(7&e)<<18|n<<12|o<<6|r,i>=65536&&i<=1114111))return i;throw Error("Invalid UTF-8 detected")}function h(t,e){e=e||{};var n=!1!==e.strict;y=r(t),g=y.length,v=0;for(var o,s=[];(o=d(n))!==!1;)s.push(o);return i(s)}var p="object"==typeof n&&n,f="object"==typeof e&&e&&e.exports==p&&e,m="object"==typeof t&&t;m.global!==m&&m.window!==m||(o=m);var y,g,v,C=String.fromCharCode,w={version:"2.1.2",encode:u,decode:h};if("function"==typeof define&&"object"==typeof define.amd&&define.amd)define(function(){return w});else if(p&&!p.nodeType)if(f)f.exports=w;else{var b={},A=b.hasOwnProperty;for(var _ in w)A.call(w,_)&&(p[_]=w[_])}else o.utf8=w}(this)}).call(this,"undefined"!=typeof global?global:"undefined"!=typeof self?self:"undefined"!=typeof window?window:{})},{}],26:[function(t,e,n){(function(n){function o(t){if(!t||"object"!=typeof t)return!1;if(r(t)){for(var e=0,i=t.length;e<i;e++)if(o(t[e]))return!0;return!1}if("function"==typeof n.Buffer&&n.Buffer.isBuffer&&n.Buffer.isBuffer(t)||"function"==typeof n.ArrayBuffer&&t instanceof ArrayBuffer||s&&t instanceof Blob||a&&t instanceof File)return!0;if(t.toJSON&&"function"==typeof t.toJSON&&1===arguments.length)return o(t.toJSON(),!0);for(var l in t)if(Object.prototype.hasOwnProperty.call(t,l)&&o(t[l]))return!0;return!1}var r=t(27),i=Object.prototype.toString,s="function"==typeof n.Blob||"[object BlobConstructor]"===i.call(n.Blob),a="function"==typeof n.File||"[object FileConstructor]"===i.call(n.File);e.exports=o}).call(this,"undefined"!=typeof global?global:"undefined"!=typeof self?self:"undefined"!=typeof window?window:{})},{27:27}],27:[function(t,e,n){var o={}.toString;e.exports=Array.isArray||function(t){return"[object Array]"==o.call(t)}},{}],28:[function(t,e,n){try{e.exports="undefined"!=typeof XMLHttpRequest&&"withCredentials"in new XMLHttpRequest}catch(o){e.exports=!1}},{}],29:[function(t,e,n){var o=[].indexOf;e.exports=function(t,e){if(o)return t.indexOf(e);for(var n=0;n<t.length;++n)if(t[n]===e)return n;return-1}},{}],30:[function(t,e,n){!function(o,r){"object"==typeof n&&"undefined"!=typeof e&&"function"==typeof t?r(t(31)):"function"==typeof define&&define.amd?define(["../moment"],r):r(o.moment)}(this,function(t){"use strict";var e="ene._feb._mar._abr._may._jun._jul._ago._sep._oct._nov._dic.".split("_"),n="ene_feb_mar_abr_may_jun_jul_ago_sep_oct_nov_dic".split("_"),o=[/^ene/i,/^feb/i,/^mar/i,/^abr/i,/^may/i,/^jun/i,/^jul/i,/^ago/i,/^sep/i,/^oct/i,/^nov/i,/^dic/i],r=/^(enero|febrero|marzo|abril|mayo|junio|julio|agosto|septiembre|octubre|noviembre|diciembre|ene\.?|feb\.?|mar\.?|abr\.?|may\.?|jun\.?|jul\.?|ago\.?|sep\.?|oct\.?|nov\.?|dic\.?)/i,i=t.defineLocale("es",{months:"enero_febrero_marzo_abril_mayo_junio_julio_agosto_septiembre_octubre_noviembre_diciembre".split("_"),monthsShort:function(t,o){return t?/-MMM-/.test(o)?n[t.month()]:e[t.month()]:e},monthsRegex:r,monthsShortRegex:r,monthsStrictRegex:/^(enero|febrero|marzo|abril|mayo|junio|julio|agosto|septiembre|octubre|noviembre|diciembre)/i,monthsShortStrictRegex:/^(ene\.?|feb\.?|mar\.?|abr\.?|may\.?|jun\.?|jul\.?|ago\.?|sep\.?|oct\.?|nov\.?|dic\.?)/i,monthsParse:o,longMonthsParse:o,shortMonthsParse:o,weekdays:"domingo_lunes_martes_miércoles_jueves_viernes_sábado".split("_"),weekdaysShort:"dom._lun._mar._mié._jue._vie._sáb.".split("_"),weekdaysMin:"do_lu_ma_mi_ju_vi_sá".split("_"),weekdaysParseExact:!0,longDateFormat:{LT:"H:mm",LTS:"H:mm:ss",L:"DD/MM/YYYY",LL:"D [de] MMMM [de] YYYY",LLL:"D [de] MMMM [de] YYYY H:mm",LLLL:"dddd, D [de] MMMM [de] YYYY H:mm"},calendar:{sameDay:function(){return"[hoy a la"+(1!==this.hours()?"s":"")+"] LT"},nextDay:function(){return"[mañana a la"+(1!==this.hours()?"s":"")+"] LT"},nextWeek:function(){return"dddd [a la"+(1!==this.hours()?"s":"")+"] LT"},lastDay:function(){return"[ayer a la"+(1!==this.hours()?"s":"")+"] LT"},lastWeek:function(){return"[el] dddd [pasado a la"+(1!==this.hours()?"s":"")+"] LT"},sameElse:"L"},relativeTime:{future:"en %s",past:"hace %s",s:"unos segundos",ss:"%d segundos",m:"un minuto",mm:"%d minutos",h:"una hora",hh:"%d horas",d:"un día",dd:"%d días",M:"un mes",MM:"%d meses",y:"un año",yy:"%d años"},dayOfMonthOrdinalParse:/\d{1,2}º/,ordinal:"%dº",week:{dow:1,doy:4}});return i})},{31:31}],31:[function(t,e,n){!function(t,o){"object"==typeof n&&"undefined"!=typeof e?e.exports=o():"function"==typeof define&&define.amd?define(o):t.moment=o()}(this,function(){"use strict";function n(){return Do.apply(null,arguments)}function o(t){Do=t}function r(t){return t instanceof Array||"[object Array]"===Object.prototype.toString.call(t)}function i(t){return null!=t&&"[object Object]"===Object.prototype.toString.call(t)}function s(t){if(Object.getOwnPropertyNames)return 0===Object.getOwnPropertyNames(t).length;var e;for(e in t)if(t.hasOwnProperty(e))return!1;return!0}function a(t){return void 0===t}function l(t){return"number"==typeof t||"[object Number]"===Object.prototype.toString.call(t)}function u(t){return t instanceof Date||"[object Date]"===Object.prototype.toString.call(t)}function c(t,e){var n,o=[];for(n=0;n<t.length;++n)o.push(e(t[n],n));return o}function d(t,e){return Object.prototype.hasOwnProperty.call(t,e)}function h(t,e){for(var n in e)d(e,n)&&(t[n]=e[n]);return d(e,"toString")&&(t.toString=e.toString),d(e,"valueOf")&&(t.valueOf=e.valueOf),t}function p(t,e,n,o){return xe(t,e,n,o,!0).utc()}function f(){return{empty:!1,unusedTokens:[],unusedInput:[],overflow:-2,charsLeftOver:0,nullInput:!1,invalidMonth:null,invalidFormat:!1,userInvalidated:!1,iso:!1,parsedDateParts:[],meridiem:null,rfc2822:!1,weekdayMismatch:!1}}function m(t){return null==t._pf&&(t._pf=f()),t._pf}function y(t){if(null==t._isValid){var e=m(t),n=Po.call(e.parsedDateParts,function(t){return null!=t}),o=!isNaN(t._d.getTime())&&e.overflow<0&&!e.empty&&!e.invalidMonth&&!e.invalidWeekday&&!e.weekdayMismatch&&!e.nullInput&&!e.invalidFormat&&!e.userInvalidated&&(!e.meridiem||e.meridiem&&n);if(t._strict&&(o=o&&0===e.charsLeftOver&&0===e.unusedTokens.length&&void 0===e.bigHour),null!=Object.isFrozen&&Object.isFrozen(t))return o;t._isValid=o}return t._isValid}function g(t){var e=p(NaN);return null!=t?h(m(e),t):m(e).userInvalidated=!0,e}function v(t,e){var n,o,r;if(a(e._isAMomentObject)||(t._isAMomentObject=e._isAMomentObject),a(e._i)||(t._i=e._i),a(e._f)||(t._f=e._f),a(e._l)||(t._l=e._l),a(e._strict)||(t._strict=e._strict),a(e._tzm)||(t._tzm=e._tzm),a(e._isUTC)||(t._isUTC=e._isUTC),a(e._offset)||(t._offset=e._offset),a(e._pf)||(t._pf=m(e)),a(e._locale)||(t._locale=e._locale),Mo.length>0)for(n=0;n<Mo.length;n++)o=Mo[n],r=e[o],a(r)||(t[o]=r);return t}function C(t){v(this,t),this._d=new Date(null!=t._d?t._d.getTime():NaN),this.isValid()||(this._d=new Date(NaN)),Oo===!1&&(Oo=!0,n.updateOffset(this),Oo=!1)}function w(t){return t instanceof C||null!=t&&null!=t._isAMomentObject}function b(t){return t<0?Math.ceil(t)||0:Math.floor(t)}function A(t){var e=+t,n=0;return 0!==e&&isFinite(e)&&(n=b(e)),n}function _(t,e,n){var o,r=Math.min(t.length,e.length),i=Math.abs(t.length-e.length),s=0;for(o=0;o<r;o++)(n&&t[o]!==e[o]||!n&&A(t[o])!==A(e[o]))&&s++;return s+i}function E(t){n.suppressDeprecationWarnings===!1&&"undefined"!=typeof console&&console.warn&&console.warn("Deprecation warning: "+t)}function k(t,e){var o=!0;return h(function(){if(null!=n.deprecationHandler&&n.deprecationHandler(null,t),o){for(var r,i=[],s=0;s<arguments.length;s++){if(r="","object"==typeof arguments[s]){r+="\n["+s+"] ";for(var a in arguments[0])r+=a+": "+arguments[0][a]+", ";r=r.slice(0,-2)}else r=arguments[s];i.push(r)}E(t+"\nArguments: "+Array.prototype.slice.call(i).join("")+"\n"+(new Error).stack),o=!1}return e.apply(this,arguments)},e)}function x(t,e){null!=n.deprecationHandler&&n.deprecationHandler(t,e),jo[t]||(E(e),jo[t]=!0)}function H(t){return t instanceof Function||"[object Function]"===Object.prototype.toString.call(t)}function T(t){var e,n;for(n in t)e=t[n],H(e)?this[n]=e:this["_"+n]=e;this._config=t,this._dayOfMonthOrdinalParseLenient=new RegExp((this._dayOfMonthOrdinalParse.source||this._ordinalParse.source)+"|"+/\d{1,2}/.source)}function S(t,e){var n,o=h({},t);for(n in e)d(e,n)&&(i(t[n])&&i(e[n])?(o[n]={},h(o[n],t[n]),h(o[n],e[n])):null!=e[n]?o[n]=e[n]:delete o[n]);for(n in t)d(t,n)&&!d(e,n)&&i(t[n])&&(o[n]=h({},o[n]));return o}function D(t){null!=t&&this.set(t)}function P(t,e,n){var o=this._calendar[t]||this._calendar.sameElse;return H(o)?o.call(e,n):o}function M(t){var e=this._longDateFormat[t],n=this._longDateFormat[t.toUpperCase()];return e||!n?e:(this._longDateFormat[t]=n.replace(/MMMM|MM|DD|dddd/g,function(t){return t.slice(1)}),this._longDateFormat[t])}function O(){return this._invalidDate}function j(t){return this._ordinal.replace("%d",t)}function R(t,e,n,o){var r=this._relativeTime[n];return H(r)?r(t,e,n,o):r.replace(/%d/i,t)}function N(t,e){var n=this._relativeTime[t>0?"future":"past"];return H(n)?n(e):n.replace(/%s/i,e)}function U(t,e){var n=t.toLowerCase();Io[n]=Io[n+"s"]=Io[e]=t}function G(t){return"string"==typeof t?Io[t]||Io[t.toLowerCase()]:void 0}function Y(t){var e,n,o={};for(n in t)d(t,n)&&(e=G(n),e&&(o[e]=t[n]));return o}function F(t,e){Bo[t]=e}function L(t){var e=[];for(var n in t)e.push({unit:n,priority:Bo[n]});return e.sort(function(t,e){return t.priority-e.priority}),e}function I(t,e,n){var o=""+Math.abs(t),r=e-o.length,i=t>=0;return(i?n?"+":"":"-")+Math.pow(10,Math.max(0,r)).toString().substr(1)+o}function B(t,e,n,o){var r=o;"string"==typeof o&&(r=function(){return this[o]()}),t&&(Vo[t]=r),e&&(Vo[e[0]]=function(){return I(r.apply(this,arguments),e[1],e[2])}),n&&(Vo[n]=function(){return this.localeData().ordinal(r.apply(this,arguments),t)})}function q(t){return t.match(/\[[\s\S]/)?t.replace(/^\[|\]$/g,""):t.replace(/\\/g,"")}function z(t){var e,n,o=t.match(qo);for(e=0,n=o.length;e<n;e++)Vo[o[e]]?o[e]=Vo[o[e]]:o[e]=q(o[e]);return function(e){var r,i="";for(r=0;r<n;r++)i+=H(o[r])?o[r].call(e,t):o[r];return i}}function W(t,e){return t.isValid()?(e=V(e,t.localeData()),Wo[e]=Wo[e]||z(e),Wo[e](t)):t.localeData().invalidDate()}function V(t,e){function n(t){return e.longDateFormat(t)||t}var o=5;for(zo.lastIndex=0;o>=0&&zo.test(t);)t=t.replace(zo,n),zo.lastIndex=0,o-=1;return t}function $(t,e,n){dr[t]=H(e)?e:function(t,o){return t&&n?n:e}}function J(t,e){return d(dr,t)?dr[t](e._strict,e._locale):new RegExp(Z(t))}function Z(t){return Q(t.replace("\\","").replace(/\\(\[)|\\(\])|\[([^\]\[]*)\]|\\(.)/g,function(t,e,n,o,r){return e||n||o||r}))}function Q(t){return t.replace(/[-\/\\^$*+?.()|[\]{}]/g,"\\$&")}function X(t,e){var n,o=e;for("string"==typeof t&&(t=[t]),l(e)&&(o=function(t,n){n[e]=A(t)}),n=0;n<t.length;n++)hr[t[n]]=o}function K(t,e){X(t,function(t,n,o,r){o._w=o._w||{},e(t,o._w,o,r)})}function tt(t,e,n){null!=e&&d(hr,t)&&hr[t](e,n._a,n,t)}function et(t){return nt(t)?366:365}function nt(t){return t%4===0&&t%100!==0||t%400===0}function ot(){return nt(this.year())}function rt(t,e){return function(o){return null!=o?(st(this,t,o),n.updateOffset(this,e),this):it(this,t)}}function it(t,e){return t.isValid()?t._d["get"+(t._isUTC?"UTC":"")+e]():NaN}function st(t,e,n){t.isValid()&&!isNaN(n)&&("FullYear"===e&&nt(t.year())&&1===t.month()&&29===t.date()?t._d["set"+(t._isUTC?"UTC":"")+e](n,t.month(),ct(n,t.month())):t._d["set"+(t._isUTC?"UTC":"")+e](n))}function at(t){return t=G(t),H(this[t])?this[t]():this}function lt(t,e){if("object"==typeof t){t=Y(t);for(var n=L(t),o=0;o<n.length;o++)this[n[o].unit](t[n[o].unit])}else if(t=G(t),H(this[t]))return this[t](e);return this}function ut(t,e){return(t%e+e)%e}function ct(t,e){if(isNaN(t)||isNaN(e))return NaN;var n=ut(e,12);return t+=(e-n)/12,1===n?nt(t)?29:28:31-n%7%2}function dt(t,e){return t?r(this._months)?this._months[t.month()]:this._months[(this._months.isFormat||Er).test(e)?"format":"standalone"][t.month()]:r(this._months)?this._months:this._months.standalone}function ht(t,e){return t?r(this._monthsShort)?this._monthsShort[t.month()]:this._monthsShort[Er.test(e)?"format":"standalone"][t.month()]:r(this._monthsShort)?this._monthsShort:this._monthsShort.standalone}function pt(t,e,n){var o,r,i,s=t.toLocaleLowerCase();if(!this._monthsParse)for(this._monthsParse=[],this._longMonthsParse=[],this._shortMonthsParse=[],o=0;o<12;++o)i=p([2e3,o]),this._shortMonthsParse[o]=this.monthsShort(i,"").toLocaleLowerCase(),this._longMonthsParse[o]=this.months(i,"").toLocaleLowerCase();return n?"MMM"===e?(r=Ar.call(this._shortMonthsParse,s),r!==-1?r:null):(r=Ar.call(this._longMonthsParse,s),r!==-1?r:null):"MMM"===e?(r=Ar.call(this._shortMonthsParse,s),r!==-1?r:(r=Ar.call(this._longMonthsParse,s),r!==-1?r:null)):(r=Ar.call(this._longMonthsParse,s),r!==-1?r:(r=Ar.call(this._shortMonthsParse,s),r!==-1?r:null))}function ft(t,e,n){var o,r,i;if(this._monthsParseExact)return pt.call(this,t,e,n);for(this._monthsParse||(this._monthsParse=[],this._longMonthsParse=[],this._shortMonthsParse=[]),o=0;o<12;o++){if(r=p([2e3,o]),n&&!this._longMonthsParse[o]&&(this._longMonthsParse[o]=new RegExp("^"+this.months(r,"").replace(".","")+"$","i"),this._shortMonthsParse[o]=new RegExp("^"+this.monthsShort(r,"").replace(".","")+"$","i")),n||this._monthsParse[o]||(i="^"+this.months(r,"")+"|^"+this.monthsShort(r,""),this._monthsParse[o]=new RegExp(i.replace(".",""),"i")),n&&"MMMM"===e&&this._longMonthsParse[o].test(t))return o;if(n&&"MMM"===e&&this._shortMonthsParse[o].test(t))return o;if(!n&&this._monthsParse[o].test(t))return o}}function mt(t,e){var n;if(!t.isValid())return t;if("string"==typeof e)if(/^\d+$/.test(e))e=A(e);else if(e=t.localeData().monthsParse(e),!l(e))return t;return n=Math.min(t.date(),ct(t.year(),e)),t._d["set"+(t._isUTC?"UTC":"")+"Month"](e,n),t}function yt(t){return null!=t?(mt(this,t),n.updateOffset(this,!0),this):it(this,"Month")}function gt(){return ct(this.year(),this.month())}function vt(t){return this._monthsParseExact?(d(this,"_monthsRegex")||wt.call(this),t?this._monthsShortStrictRegex:this._monthsShortRegex):(d(this,"_monthsShortRegex")||(this._monthsShortRegex=Hr),this._monthsShortStrictRegex&&t?this._monthsShortStrictRegex:this._monthsShortRegex)}function Ct(t){return this._monthsParseExact?(d(this,"_monthsRegex")||wt.call(this),t?this._monthsStrictRegex:this._monthsRegex):(d(this,"_monthsRegex")||(this._monthsRegex=Tr),this._monthsStrictRegex&&t?this._monthsStrictRegex:this._monthsRegex)}function wt(){function t(t,e){return e.length-t.length}var e,n,o=[],r=[],i=[];for(e=0;e<12;e++)n=p([2e3,e]),o.push(this.monthsShort(n,"")),r.push(this.months(n,"")),i.push(this.months(n,"")),i.push(this.monthsShort(n,""));for(o.sort(t),r.sort(t),i.sort(t),e=0;e<12;e++)o[e]=Q(o[e]),r[e]=Q(r[e]);for(e=0;e<24;e++)i[e]=Q(i[e]);this._monthsRegex=new RegExp("^("+i.join("|")+")","i"),this._monthsShortRegex=this._monthsRegex,this._monthsStrictRegex=new RegExp("^("+r.join("|")+")","i"),this._monthsShortStrictRegex=new RegExp("^("+o.join("|")+")","i")}function bt(t,e,n,o,r,i,s){var a=new Date(t,e,n,o,r,i,s);return t<100&&t>=0&&isFinite(a.getFullYear())&&a.setFullYear(t),a}function At(t){var e=new Date(Date.UTC.apply(null,arguments));return t<100&&t>=0&&isFinite(e.getUTCFullYear())&&e.setUTCFullYear(t),e}function _t(t,e,n){var o=7+e-n,r=(7+At(t,0,o).getUTCDay()-e)%7;return-r+o-1}function Et(t,e,n,o,r){var i,s,a=(7+n-o)%7,l=_t(t,o,r),u=1+7*(e-1)+a+l;return u<=0?(i=t-1,s=et(i)+u):u>et(t)?(i=t+1,s=u-et(t)):(i=t,s=u),{year:i,dayOfYear:s}}function kt(t,e,n){var o,r,i=_t(t.year(),e,n),s=Math.floor((t.dayOfYear()-i-1)/7)+1;return s<1?(r=t.year()-1,o=s+xt(r,e,n)):s>xt(t.year(),e,n)?(o=s-xt(t.year(),e,n),r=t.year()+1):(r=t.year(),o=s),{week:o,year:r}}function xt(t,e,n){var o=_t(t,e,n),r=_t(t+1,e,n);return(et(t)-o+r)/7}function Ht(t){return kt(t,this._week.dow,this._week.doy).week}function Tt(){return this._week.dow}function St(){return this._week.doy}function Dt(t){var e=this.localeData().week(this);return null==t?e:this.add(7*(t-e),"d")}function Pt(t){var e=kt(this,1,4).week;return null==t?e:this.add(7*(t-e),"d")}function Mt(t,e){return"string"!=typeof t?t:isNaN(t)?(t=e.weekdaysParse(t),"number"==typeof t?t:null):parseInt(t,10)}function Ot(t,e){return"string"==typeof t?e.weekdaysParse(t)%7||7:isNaN(t)?null:t}function jt(t,e){return t?r(this._weekdays)?this._weekdays[t.day()]:this._weekdays[this._weekdays.isFormat.test(e)?"format":"standalone"][t.day()]:r(this._weekdays)?this._weekdays:this._weekdays.standalone}function Rt(t){return t?this._weekdaysShort[t.day()]:this._weekdaysShort}function Nt(t){return t?this._weekdaysMin[t.day()]:this._weekdaysMin}function Ut(t,e,n){var o,r,i,s=t.toLocaleLowerCase();if(!this._weekdaysParse)for(this._weekdaysParse=[],this._shortWeekdaysParse=[],this._minWeekdaysParse=[],o=0;o<7;++o)i=p([2e3,1]).day(o),this._minWeekdaysParse[o]=this.weekdaysMin(i,"").toLocaleLowerCase(),this._shortWeekdaysParse[o]=this.weekdaysShort(i,"").toLocaleLowerCase(),this._weekdaysParse[o]=this.weekdays(i,"").toLocaleLowerCase();return n?"dddd"===e?(r=Ar.call(this._weekdaysParse,s),r!==-1?r:null):"ddd"===e?(r=Ar.call(this._shortWeekdaysParse,s),r!==-1?r:null):(r=Ar.call(this._minWeekdaysParse,s),r!==-1?r:null):"dddd"===e?(r=Ar.call(this._weekdaysParse,s),r!==-1?r:(r=Ar.call(this._shortWeekdaysParse,s),r!==-1?r:(r=Ar.call(this._minWeekdaysParse,s),r!==-1?r:null))):"ddd"===e?(r=Ar.call(this._shortWeekdaysParse,s),r!==-1?r:(r=Ar.call(this._weekdaysParse,s),r!==-1?r:(r=Ar.call(this._minWeekdaysParse,s),r!==-1?r:null))):(r=Ar.call(this._minWeekdaysParse,s),r!==-1?r:(r=Ar.call(this._weekdaysParse,s),r!==-1?r:(r=Ar.call(this._shortWeekdaysParse,s),r!==-1?r:null)))}function Gt(t,e,n){var o,r,i;if(this._weekdaysParseExact)return Ut.call(this,t,e,n);for(this._weekdaysParse||(this._weekdaysParse=[],this._minWeekdaysParse=[],this._shortWeekdaysParse=[],this._fullWeekdaysParse=[]),o=0;o<7;o++){if(r=p([2e3,1]).day(o),n&&!this._fullWeekdaysParse[o]&&(this._fullWeekdaysParse[o]=new RegExp("^"+this.weekdays(r,"").replace(".",".?")+"$","i"),this._shortWeekdaysParse[o]=new RegExp("^"+this.weekdaysShort(r,"").replace(".",".?")+"$","i"),this._minWeekdaysParse[o]=new RegExp("^"+this.weekdaysMin(r,"").replace(".",".?")+"$","i")),this._weekdaysParse[o]||(i="^"+this.weekdays(r,"")+"|^"+this.weekdaysShort(r,"")+"|^"+this.weekdaysMin(r,""),this._weekdaysParse[o]=new RegExp(i.replace(".",""),"i")),n&&"dddd"===e&&this._fullWeekdaysParse[o].test(t))return o;if(n&&"ddd"===e&&this._shortWeekdaysParse[o].test(t))return o;if(n&&"dd"===e&&this._minWeekdaysParse[o].test(t))return o;if(!n&&this._weekdaysParse[o].test(t))return o}}function Yt(t){if(!this.isValid())return null!=t?this:NaN;var e=this._isUTC?this._d.getUTCDay():this._d.getDay();return null!=t?(t=Mt(t,this.localeData()),this.add(t-e,"d")):e}function Ft(t){if(!this.isValid())return null!=t?this:NaN;var e=(this.day()+7-this.localeData()._week.dow)%7;return null==t?e:this.add(t-e,"d")}function Lt(t){if(!this.isValid())return null!=t?this:NaN;if(null!=t){var e=Ot(t,this.localeData());return this.day(this.day()%7?e:e-7)}return this.day()||7}function It(t){return this._weekdaysParseExact?(d(this,"_weekdaysRegex")||zt.call(this),t?this._weekdaysStrictRegex:this._weekdaysRegex):(d(this,"_weekdaysRegex")||(this._weekdaysRegex=Or),this._weekdaysStrictRegex&&t?this._weekdaysStrictRegex:this._weekdaysRegex)}function Bt(t){return this._weekdaysParseExact?(d(this,"_weekdaysRegex")||zt.call(this),t?this._weekdaysShortStrictRegex:this._weekdaysShortRegex):(d(this,"_weekdaysShortRegex")||(this._weekdaysShortRegex=jr),this._weekdaysShortStrictRegex&&t?this._weekdaysShortStrictRegex:this._weekdaysShortRegex)}function qt(t){return this._weekdaysParseExact?(d(this,"_weekdaysRegex")||zt.call(this),t?this._weekdaysMinStrictRegex:this._weekdaysMinRegex):(d(this,"_weekdaysMinRegex")||(this._weekdaysMinRegex=Rr),this._weekdaysMinStrictRegex&&t?this._weekdaysMinStrictRegex:this._weekdaysMinRegex)}function zt(){function t(t,e){return e.length-t.length}var e,n,o,r,i,s=[],a=[],l=[],u=[];for(e=0;e<7;e++)n=p([2e3,1]).day(e),o=this.weekdaysMin(n,""),r=this.weekdaysShort(n,""),i=this.weekdays(n,""),s.push(o),a.push(r),l.push(i),u.push(o),u.push(r),u.push(i);for(s.sort(t),a.sort(t),l.sort(t),u.sort(t),e=0;e<7;e++)a[e]=Q(a[e]),l[e]=Q(l[e]),u[e]=Q(u[e]);this._weekdaysRegex=new RegExp("^("+u.join("|")+")","i"),this._weekdaysShortRegex=this._weekdaysRegex,this._weekdaysMinRegex=this._weekdaysRegex,this._weekdaysStrictRegex=new RegExp("^("+l.join("|")+")","i"),this._weekdaysShortStrictRegex=new RegExp("^("+a.join("|")+")","i"),this._weekdaysMinStrictRegex=new RegExp("^("+s.join("|")+")","i")}function Wt(){return this.hours()%12||12}function Vt(){return this.hours()||24}function $t(t,e){B(t,0,0,function(){return this.localeData().meridiem(this.hours(),this.minutes(),e)})}function Jt(t,e){return e._meridiemParse}function Zt(t){return"p"===(t+"").toLowerCase().charAt(0)}function Qt(t,e,n){return t>11?n?"pm":"PM":n?"am":"AM"}function Xt(t){return t?t.toLowerCase().replace("_","-"):t}function Kt(t){for(var e,n,o,r,i=0;i<t.length;){for(r=Xt(t[i]).split("-"),e=r.length,n=Xt(t[i+1]),n=n?n.split("-"):null;e>0;){if(o=te(r.slice(0,e).join("-")))return o;if(n&&n.length>=e&&_(r,n,!0)>=e-1)break;e--}i++}return Nr}function te(n){var o=null;if(!Fr[n]&&"undefined"!=typeof e&&e&&e.exports)try{o=Nr._abbr;var r=t;r("./locale/"+n),ee(o)}catch(i){}return Fr[n]}function ee(t,e){var n;return t&&(n=a(e)?re(t):ne(t,e),n?Nr=n:"undefined"!=typeof console&&console.warn&&console.warn("Locale "+t+" not found. Did you forget to load it?")),Nr._abbr}function ne(t,e){if(null!==e){var n,o=Yr;if(e.abbr=t,null!=Fr[t])x("defineLocaleOverride","use moment.updateLocale(localeName, config) to change an existing locale. moment.defineLocale(localeName, config) should only be used for creating a new locale See http://momentjs.com/guides/#/warnings/define-locale/ for more info."),o=Fr[t]._config;else if(null!=e.parentLocale)if(null!=Fr[e.parentLocale])o=Fr[e.parentLocale]._config;else{if(n=te(e.parentLocale),null==n)return Lr[e.parentLocale]||(Lr[e.parentLocale]=[]),
Lr[e.parentLocale].push({name:t,config:e}),null;o=n._config}return Fr[t]=new D(S(o,e)),Lr[t]&&Lr[t].forEach(function(t){ne(t.name,t.config)}),ee(t),Fr[t]}return delete Fr[t],null}function oe(t,e){if(null!=e){var n,o,r=Yr;o=te(t),null!=o&&(r=o._config),e=S(r,e),n=new D(e),n.parentLocale=Fr[t],Fr[t]=n,ee(t)}else null!=Fr[t]&&(null!=Fr[t].parentLocale?Fr[t]=Fr[t].parentLocale:null!=Fr[t]&&delete Fr[t]);return Fr[t]}function re(t){var e;if(t&&t._locale&&t._locale._abbr&&(t=t._locale._abbr),!t)return Nr;if(!r(t)){if(e=te(t))return e;t=[t]}return Kt(t)}function ie(){return Ro(Fr)}function se(t){var e,n=t._a;return n&&m(t).overflow===-2&&(e=n[fr]<0||n[fr]>11?fr:n[mr]<1||n[mr]>ct(n[pr],n[fr])?mr:n[yr]<0||n[yr]>24||24===n[yr]&&(0!==n[gr]||0!==n[vr]||0!==n[Cr])?yr:n[gr]<0||n[gr]>59?gr:n[vr]<0||n[vr]>59?vr:n[Cr]<0||n[Cr]>999?Cr:-1,m(t)._overflowDayOfYear&&(e<pr||e>mr)&&(e=mr),m(t)._overflowWeeks&&e===-1&&(e=wr),m(t)._overflowWeekday&&e===-1&&(e=br),m(t).overflow=e),t}function ae(t,e,n){return null!=t?t:null!=e?e:n}function le(t){var e=new Date(n.now());return t._useUTC?[e.getUTCFullYear(),e.getUTCMonth(),e.getUTCDate()]:[e.getFullYear(),e.getMonth(),e.getDate()]}function ue(t){var e,n,o,r,i,s=[];if(!t._d){for(o=le(t),t._w&&null==t._a[mr]&&null==t._a[fr]&&ce(t),null!=t._dayOfYear&&(i=ae(t._a[pr],o[pr]),(t._dayOfYear>et(i)||0===t._dayOfYear)&&(m(t)._overflowDayOfYear=!0),n=At(i,0,t._dayOfYear),t._a[fr]=n.getUTCMonth(),t._a[mr]=n.getUTCDate()),e=0;e<3&&null==t._a[e];++e)t._a[e]=s[e]=o[e];for(;e<7;e++)t._a[e]=s[e]=null==t._a[e]?2===e?1:0:t._a[e];24===t._a[yr]&&0===t._a[gr]&&0===t._a[vr]&&0===t._a[Cr]&&(t._nextDay=!0,t._a[yr]=0),t._d=(t._useUTC?At:bt).apply(null,s),r=t._useUTC?t._d.getUTCDay():t._d.getDay(),null!=t._tzm&&t._d.setUTCMinutes(t._d.getUTCMinutes()-t._tzm),t._nextDay&&(t._a[yr]=24),t._w&&"undefined"!=typeof t._w.d&&t._w.d!==r&&(m(t).weekdayMismatch=!0)}}function ce(t){var e,n,o,r,i,s,a,l;if(e=t._w,null!=e.GG||null!=e.W||null!=e.E)i=1,s=4,n=ae(e.GG,t._a[pr],kt(He(),1,4).year),o=ae(e.W,1),r=ae(e.E,1),(r<1||r>7)&&(l=!0);else{i=t._locale._week.dow,s=t._locale._week.doy;var u=kt(He(),i,s);n=ae(e.gg,t._a[pr],u.year),o=ae(e.w,u.week),null!=e.d?(r=e.d,(r<0||r>6)&&(l=!0)):null!=e.e?(r=e.e+i,(e.e<0||e.e>6)&&(l=!0)):r=i}o<1||o>xt(n,i,s)?m(t)._overflowWeeks=!0:null!=l?m(t)._overflowWeekday=!0:(a=Et(n,o,r,i,s),t._a[pr]=a.year,t._dayOfYear=a.dayOfYear)}function de(t){var e,n,o,r,i,s,a=t._i,l=Ir.exec(a)||Br.exec(a);if(l){for(m(t).iso=!0,e=0,n=zr.length;e<n;e++)if(zr[e][1].exec(l[1])){r=zr[e][0],o=zr[e][2]!==!1;break}if(null==r)return void(t._isValid=!1);if(l[3]){for(e=0,n=Wr.length;e<n;e++)if(Wr[e][1].exec(l[3])){i=(l[2]||" ")+Wr[e][0];break}if(null==i)return void(t._isValid=!1)}if(!o&&null!=i)return void(t._isValid=!1);if(l[4]){if(!qr.exec(l[4]))return void(t._isValid=!1);s="Z"}t._f=r+(i||"")+(s||""),Ce(t)}else t._isValid=!1}function he(t,e,n,o,r,i){var s=[pe(t),xr.indexOf(e),parseInt(n,10),parseInt(o,10),parseInt(r,10)];return i&&s.push(parseInt(i,10)),s}function pe(t){var e=parseInt(t,10);return e<=49?2e3+e:e<=999?1900+e:e}function fe(t){return t.replace(/\([^)]*\)|[\n\t]/g," ").replace(/(\s\s+)/g," ").trim()}function me(t,e,n){if(t){var o=Pr.indexOf(t),r=new Date(e[0],e[1],e[2]).getDay();if(o!==r)return m(n).weekdayMismatch=!0,n._isValid=!1,!1}return!0}function ye(t,e,n){if(t)return Jr[t];if(e)return 0;var o=parseInt(n,10),r=o%100,i=(o-r)/100;return 60*i+r}function ge(t){var e=$r.exec(fe(t._i));if(e){var n=he(e[4],e[3],e[2],e[5],e[6],e[7]);if(!me(e[1],n,t))return;t._a=n,t._tzm=ye(e[8],e[9],e[10]),t._d=At.apply(null,t._a),t._d.setUTCMinutes(t._d.getUTCMinutes()-t._tzm),m(t).rfc2822=!0}else t._isValid=!1}function ve(t){var e=Vr.exec(t._i);return null!==e?void(t._d=new Date((+e[1]))):(de(t),void(t._isValid===!1&&(delete t._isValid,ge(t),t._isValid===!1&&(delete t._isValid,n.createFromInputFallback(t)))))}function Ce(t){if(t._f===n.ISO_8601)return void de(t);if(t._f===n.RFC_2822)return void ge(t);t._a=[],m(t).empty=!0;var e,o,r,i,s,a=""+t._i,l=a.length,u=0;for(r=V(t._f,t._locale).match(qo)||[],e=0;e<r.length;e++)i=r[e],o=(a.match(J(i,t))||[])[0],o&&(s=a.substr(0,a.indexOf(o)),s.length>0&&m(t).unusedInput.push(s),a=a.slice(a.indexOf(o)+o.length),u+=o.length),Vo[i]?(o?m(t).empty=!1:m(t).unusedTokens.push(i),tt(i,o,t)):t._strict&&!o&&m(t).unusedTokens.push(i);m(t).charsLeftOver=l-u,a.length>0&&m(t).unusedInput.push(a),t._a[yr]<=12&&m(t).bigHour===!0&&t._a[yr]>0&&(m(t).bigHour=void 0),m(t).parsedDateParts=t._a.slice(0),m(t).meridiem=t._meridiem,t._a[yr]=we(t._locale,t._a[yr],t._meridiem),ue(t),se(t)}function we(t,e,n){var o;return null==n?e:null!=t.meridiemHour?t.meridiemHour(e,n):null!=t.isPM?(o=t.isPM(n),o&&e<12&&(e+=12),o||12!==e||(e=0),e):e}function be(t){var e,n,o,r,i;if(0===t._f.length)return m(t).invalidFormat=!0,void(t._d=new Date(NaN));for(r=0;r<t._f.length;r++)i=0,e=v({},t),null!=t._useUTC&&(e._useUTC=t._useUTC),e._f=t._f[r],Ce(e),y(e)&&(i+=m(e).charsLeftOver,i+=10*m(e).unusedTokens.length,m(e).score=i,(null==o||i<o)&&(o=i,n=e));h(t,n||e)}function Ae(t){if(!t._d){var e=Y(t._i);t._a=c([e.year,e.month,e.day||e.date,e.hour,e.minute,e.second,e.millisecond],function(t){return t&&parseInt(t,10)}),ue(t)}}function _e(t){var e=new C(se(Ee(t)));return e._nextDay&&(e.add(1,"d"),e._nextDay=void 0),e}function Ee(t){var e=t._i,n=t._f;return t._locale=t._locale||re(t._l),null===e||void 0===n&&""===e?g({nullInput:!0}):("string"==typeof e&&(t._i=e=t._locale.preparse(e)),w(e)?new C(se(e)):(u(e)?t._d=e:r(n)?be(t):n?Ce(t):ke(t),y(t)||(t._d=null),t))}function ke(t){var e=t._i;a(e)?t._d=new Date(n.now()):u(e)?t._d=new Date(e.valueOf()):"string"==typeof e?ve(t):r(e)?(t._a=c(e.slice(0),function(t){return parseInt(t,10)}),ue(t)):i(e)?Ae(t):l(e)?t._d=new Date(e):n.createFromInputFallback(t)}function xe(t,e,n,o,a){var l={};return n!==!0&&n!==!1||(o=n,n=void 0),(i(t)&&s(t)||r(t)&&0===t.length)&&(t=void 0),l._isAMomentObject=!0,l._useUTC=l._isUTC=a,l._l=n,l._i=t,l._f=e,l._strict=o,_e(l)}function He(t,e,n,o){return xe(t,e,n,o,!1)}function Te(t,e){var n,o;if(1===e.length&&r(e[0])&&(e=e[0]),!e.length)return He();for(n=e[0],o=1;o<e.length;++o)e[o].isValid()&&!e[o][t](n)||(n=e[o]);return n}function Se(){var t=[].slice.call(arguments,0);return Te("isBefore",t)}function De(){var t=[].slice.call(arguments,0);return Te("isAfter",t)}function Pe(t){for(var e in t)if(Ar.call(Kr,e)===-1||null!=t[e]&&isNaN(t[e]))return!1;for(var n=!1,o=0;o<Kr.length;++o)if(t[Kr[o]]){if(n)return!1;parseFloat(t[Kr[o]])!==A(t[Kr[o]])&&(n=!0)}return!0}function Me(){return this._isValid}function Oe(){return Xe(NaN)}function je(t){var e=Y(t),n=e.year||0,o=e.quarter||0,r=e.month||0,i=e.week||0,s=e.day||0,a=e.hour||0,l=e.minute||0,u=e.second||0,c=e.millisecond||0;this._isValid=Pe(e),this._milliseconds=+c+1e3*u+6e4*l+1e3*a*60*60,this._days=+s+7*i,this._months=+r+3*o+12*n,this._data={},this._locale=re(),this._bubble()}function Re(t){return t instanceof je}function Ne(t){return t<0?Math.round(-1*t)*-1:Math.round(t)}function Ue(t,e){B(t,0,0,function(){var t=this.utcOffset(),n="+";return t<0&&(t=-t,n="-"),n+I(~~(t/60),2)+e+I(~~t%60,2)})}function Ge(t,e){var n=(e||"").match(t);if(null===n)return null;var o=n[n.length-1]||[],r=(o+"").match(ti)||["-",0,0],i=+(60*r[1])+A(r[2]);return 0===i?0:"+"===r[0]?i:-i}function Ye(t,e){var o,r;return e._isUTC?(o=e.clone(),r=(w(t)||u(t)?t.valueOf():He(t).valueOf())-o.valueOf(),o._d.setTime(o._d.valueOf()+r),n.updateOffset(o,!1),o):He(t).local()}function Fe(t){return 15*-Math.round(t._d.getTimezoneOffset()/15)}function Le(t,e,o){var r,i=this._offset||0;if(!this.isValid())return null!=t?this:NaN;if(null!=t){if("string"==typeof t){if(t=Ge(lr,t),null===t)return this}else Math.abs(t)<16&&!o&&(t=60*t);return!this._isUTC&&e&&(r=Fe(this)),this._offset=t,this._isUTC=!0,null!=r&&this.add(r,"m"),i!==t&&(!e||this._changeInProgress?on(this,Xe(t-i,"m"),1,!1):this._changeInProgress||(this._changeInProgress=!0,n.updateOffset(this,!0),this._changeInProgress=null)),this}return this._isUTC?i:Fe(this)}function Ie(t,e){return null!=t?("string"!=typeof t&&(t=-t),this.utcOffset(t,e),this):-this.utcOffset()}function Be(t){return this.utcOffset(0,t)}function qe(t){return this._isUTC&&(this.utcOffset(0,t),this._isUTC=!1,t&&this.subtract(Fe(this),"m")),this}function ze(){if(null!=this._tzm)this.utcOffset(this._tzm,!1,!0);else if("string"==typeof this._i){var t=Ge(ar,this._i);null!=t?this.utcOffset(t):this.utcOffset(0,!0)}return this}function We(t){return!!this.isValid()&&(t=t?He(t).utcOffset():0,(this.utcOffset()-t)%60===0)}function Ve(){return this.utcOffset()>this.clone().month(0).utcOffset()||this.utcOffset()>this.clone().month(5).utcOffset()}function $e(){if(!a(this._isDSTShifted))return this._isDSTShifted;var t={};if(v(t,this),t=Ee(t),t._a){var e=t._isUTC?p(t._a):He(t._a);this._isDSTShifted=this.isValid()&&_(t._a,e.toArray())>0}else this._isDSTShifted=!1;return this._isDSTShifted}function Je(){return!!this.isValid()&&!this._isUTC}function Ze(){return!!this.isValid()&&this._isUTC}function Qe(){return!!this.isValid()&&(this._isUTC&&0===this._offset)}function Xe(t,e){var n,o,r,i=t,s=null;return Re(t)?i={ms:t._milliseconds,d:t._days,M:t._months}:l(t)?(i={},e?i[e]=t:i.milliseconds=t):(s=ei.exec(t))?(n="-"===s[1]?-1:1,i={y:0,d:A(s[mr])*n,h:A(s[yr])*n,m:A(s[gr])*n,s:A(s[vr])*n,ms:A(Ne(1e3*s[Cr]))*n}):(s=ni.exec(t))?(n="-"===s[1]?-1:("+"===s[1],1),i={y:Ke(s[2],n),M:Ke(s[3],n),w:Ke(s[4],n),d:Ke(s[5],n),h:Ke(s[6],n),m:Ke(s[7],n),s:Ke(s[8],n)}):null==i?i={}:"object"==typeof i&&("from"in i||"to"in i)&&(r=en(He(i.from),He(i.to)),i={},i.ms=r.milliseconds,i.M=r.months),o=new je(i),Re(t)&&d(t,"_locale")&&(o._locale=t._locale),o}function Ke(t,e){var n=t&&parseFloat(t.replace(",","."));return(isNaN(n)?0:n)*e}function tn(t,e){var n={milliseconds:0,months:0};return n.months=e.month()-t.month()+12*(e.year()-t.year()),t.clone().add(n.months,"M").isAfter(e)&&--n.months,n.milliseconds=+e-+t.clone().add(n.months,"M"),n}function en(t,e){var n;return t.isValid()&&e.isValid()?(e=Ye(e,t),t.isBefore(e)?n=tn(t,e):(n=tn(e,t),n.milliseconds=-n.milliseconds,n.months=-n.months),n):{milliseconds:0,months:0}}function nn(t,e){return function(n,o){var r,i;return null===o||isNaN(+o)||(x(e,"moment()."+e+"(period, number) is deprecated. Please use moment()."+e+"(number, period). See http://momentjs.com/guides/#/warnings/add-inverted-param/ for more info."),i=n,n=o,o=i),n="string"==typeof n?+n:n,r=Xe(n,o),on(this,r,t),this}}function on(t,e,o,r){var i=e._milliseconds,s=Ne(e._days),a=Ne(e._months);t.isValid()&&(r=null==r||r,a&&mt(t,it(t,"Month")+a*o),s&&st(t,"Date",it(t,"Date")+s*o),i&&t._d.setTime(t._d.valueOf()+i*o),r&&n.updateOffset(t,s||a))}function rn(t,e){var n=t.diff(e,"days",!0);return n<-6?"sameElse":n<-1?"lastWeek":n<0?"lastDay":n<1?"sameDay":n<2?"nextDay":n<7?"nextWeek":"sameElse"}function sn(t,e){var o=t||He(),r=Ye(o,this).startOf("day"),i=n.calendarFormat(this,r)||"sameElse",s=e&&(H(e[i])?e[i].call(this,o):e[i]);return this.format(s||this.localeData().calendar(i,this,He(o)))}function an(){return new C(this)}function ln(t,e){var n=w(t)?t:He(t);return!(!this.isValid()||!n.isValid())&&(e=G(a(e)?"millisecond":e),"millisecond"===e?this.valueOf()>n.valueOf():n.valueOf()<this.clone().startOf(e).valueOf())}function un(t,e){var n=w(t)?t:He(t);return!(!this.isValid()||!n.isValid())&&(e=G(a(e)?"millisecond":e),"millisecond"===e?this.valueOf()<n.valueOf():this.clone().endOf(e).valueOf()<n.valueOf())}function cn(t,e,n,o){return o=o||"()",("("===o[0]?this.isAfter(t,n):!this.isBefore(t,n))&&(")"===o[1]?this.isBefore(e,n):!this.isAfter(e,n))}function dn(t,e){var n,o=w(t)?t:He(t);return!(!this.isValid()||!o.isValid())&&(e=G(e||"millisecond"),"millisecond"===e?this.valueOf()===o.valueOf():(n=o.valueOf(),this.clone().startOf(e).valueOf()<=n&&n<=this.clone().endOf(e).valueOf()))}function hn(t,e){return this.isSame(t,e)||this.isAfter(t,e)}function pn(t,e){return this.isSame(t,e)||this.isBefore(t,e)}function fn(t,e,n){var o,r,i;if(!this.isValid())return NaN;if(o=Ye(t,this),!o.isValid())return NaN;switch(r=6e4*(o.utcOffset()-this.utcOffset()),e=G(e)){case"year":i=mn(this,o)/12;break;case"month":i=mn(this,o);break;case"quarter":i=mn(this,o)/3;break;case"second":i=(this-o)/1e3;break;case"minute":i=(this-o)/6e4;break;case"hour":i=(this-o)/36e5;break;case"day":i=(this-o-r)/864e5;break;case"week":i=(this-o-r)/6048e5;break;default:i=this-o}return n?i:b(i)}function mn(t,e){var n,o,r=12*(e.year()-t.year())+(e.month()-t.month()),i=t.clone().add(r,"months");return e-i<0?(n=t.clone().add(r-1,"months"),o=(e-i)/(i-n)):(n=t.clone().add(r+1,"months"),o=(e-i)/(n-i)),-(r+o)||0}function yn(){return this.clone().locale("en").format("ddd MMM DD YYYY HH:mm:ss [GMT]ZZ")}function gn(t){if(!this.isValid())return null;var e=t!==!0,n=e?this.clone().utc():this;return n.year()<0||n.year()>9999?W(n,e?"YYYYYY-MM-DD[T]HH:mm:ss.SSS[Z]":"YYYYYY-MM-DD[T]HH:mm:ss.SSSZ"):H(Date.prototype.toISOString)?e?this.toDate().toISOString():new Date(this.valueOf()+60*this.utcOffset()*1e3).toISOString().replace("Z",W(n,"Z")):W(n,e?"YYYY-MM-DD[T]HH:mm:ss.SSS[Z]":"YYYY-MM-DD[T]HH:mm:ss.SSSZ")}function vn(){if(!this.isValid())return"moment.invalid(/* "+this._i+" */)";var t="moment",e="";this.isLocal()||(t=0===this.utcOffset()?"moment.utc":"moment.parseZone",e="Z");var n="["+t+'("]',o=0<=this.year()&&this.year()<=9999?"YYYY":"YYYYYY",r="-MM-DD[T]HH:mm:ss.SSS",i=e+'[")]';return this.format(n+o+r+i)}function Cn(t){t||(t=this.isUtc()?n.defaultFormatUtc:n.defaultFormat);var e=W(this,t);return this.localeData().postformat(e)}function wn(t,e){return this.isValid()&&(w(t)&&t.isValid()||He(t).isValid())?Xe({to:this,from:t}).locale(this.locale()).humanize(!e):this.localeData().invalidDate()}function bn(t){return this.from(He(),t)}function An(t,e){return this.isValid()&&(w(t)&&t.isValid()||He(t).isValid())?Xe({from:this,to:t}).locale(this.locale()).humanize(!e):this.localeData().invalidDate()}function _n(t){return this.to(He(),t)}function En(t){var e;return void 0===t?this._locale._abbr:(e=re(t),null!=e&&(this._locale=e),this)}function kn(){return this._locale}function xn(t){switch(t=G(t)){case"year":this.month(0);case"quarter":case"month":this.date(1);case"week":case"isoWeek":case"day":case"date":this.hours(0);case"hour":this.minutes(0);case"minute":this.seconds(0);case"second":this.milliseconds(0)}return"week"===t&&this.weekday(0),"isoWeek"===t&&this.isoWeekday(1),"quarter"===t&&this.month(3*Math.floor(this.month()/3)),this}function Hn(t){return t=G(t),void 0===t||"millisecond"===t?this:("date"===t&&(t="day"),this.startOf(t).add(1,"isoWeek"===t?"week":t).subtract(1,"ms"))}function Tn(){return this._d.valueOf()-6e4*(this._offset||0)}function Sn(){return Math.floor(this.valueOf()/1e3)}function Dn(){return new Date(this.valueOf())}function Pn(){var t=this;return[t.year(),t.month(),t.date(),t.hour(),t.minute(),t.second(),t.millisecond()]}function Mn(){var t=this;return{years:t.year(),months:t.month(),date:t.date(),hours:t.hours(),minutes:t.minutes(),seconds:t.seconds(),milliseconds:t.milliseconds()}}function On(){return this.isValid()?this.toISOString():null}function jn(){return y(this)}function Rn(){return h({},m(this))}function Nn(){return m(this).overflow}function Un(){return{input:this._i,format:this._f,locale:this._locale,isUTC:this._isUTC,strict:this._strict}}function Gn(t,e){B(0,[t,t.length],0,e)}function Yn(t){return Bn.call(this,t,this.week(),this.weekday(),this.localeData()._week.dow,this.localeData()._week.doy)}function Fn(t){return Bn.call(this,t,this.isoWeek(),this.isoWeekday(),1,4)}function Ln(){return xt(this.year(),1,4)}function In(){var t=this.localeData()._week;return xt(this.year(),t.dow,t.doy)}function Bn(t,e,n,o,r){var i;return null==t?kt(this,o,r).year:(i=xt(t,o,r),e>i&&(e=i),qn.call(this,t,e,n,o,r))}function qn(t,e,n,o,r){var i=Et(t,e,n,o,r),s=At(i.year,0,i.dayOfYear);return this.year(s.getUTCFullYear()),this.month(s.getUTCMonth()),this.date(s.getUTCDate()),this}function zn(t){return null==t?Math.ceil((this.month()+1)/3):this.month(3*(t-1)+this.month()%3)}function Wn(t){var e=Math.round((this.clone().startOf("day")-this.clone().startOf("year"))/864e5)+1;return null==t?e:this.add(t-e,"d")}function Vn(t,e){e[Cr]=A(1e3*("0."+t))}function $n(){return this._isUTC?"UTC":""}function Jn(){return this._isUTC?"Coordinated Universal Time":""}function Zn(t){return He(1e3*t)}function Qn(){return He.apply(null,arguments).parseZone()}function Xn(t){return t}function Kn(t,e,n,o){var r=re(),i=p().set(o,e);return r[n](i,t)}function to(t,e,n){if(l(t)&&(e=t,t=void 0),t=t||"",null!=e)return Kn(t,e,n,"month");var o,r=[];for(o=0;o<12;o++)r[o]=Kn(t,o,n,"month");return r}function eo(t,e,n,o){"boolean"==typeof t?(l(e)&&(n=e,e=void 0),e=e||""):(e=t,n=e,t=!1,l(e)&&(n=e,e=void 0),e=e||"");var r=re(),i=t?r._week.dow:0;if(null!=n)return Kn(e,(n+i)%7,o,"day");var s,a=[];for(s=0;s<7;s++)a[s]=Kn(e,(s+i)%7,o,"day");return a}function no(t,e){return to(t,e,"months")}function oo(t,e){return to(t,e,"monthsShort")}function ro(t,e,n){return eo(t,e,n,"weekdays")}function io(t,e,n){return eo(t,e,n,"weekdaysShort")}function so(t,e,n){return eo(t,e,n,"weekdaysMin")}function ao(){var t=this._data;return this._milliseconds=pi(this._milliseconds),this._days=pi(this._days),this._months=pi(this._months),t.milliseconds=pi(t.milliseconds),t.seconds=pi(t.seconds),t.minutes=pi(t.minutes),t.hours=pi(t.hours),t.months=pi(t.months),t.years=pi(t.years),this}function lo(t,e,n,o){var r=Xe(e,n);return t._milliseconds+=o*r._milliseconds,t._days+=o*r._days,t._months+=o*r._months,t._bubble()}function uo(t,e){return lo(this,t,e,1)}function co(t,e){return lo(this,t,e,-1)}function ho(t){return t<0?Math.floor(t):Math.ceil(t)}function po(){var t,e,n,o,r,i=this._milliseconds,s=this._days,a=this._months,l=this._data;return i>=0&&s>=0&&a>=0||i<=0&&s<=0&&a<=0||(i+=864e5*ho(mo(a)+s),s=0,a=0),l.milliseconds=i%1e3,t=b(i/1e3),l.seconds=t%60,e=b(t/60),l.minutes=e%60,n=b(e/60),l.hours=n%24,s+=b(n/24),r=b(fo(s)),a+=r,s-=ho(mo(r)),o=b(a/12),a%=12,l.days=s,l.months=a,l.years=o,this}function fo(t){return 4800*t/146097}function mo(t){return 146097*t/4800}function yo(t){if(!this.isValid())return NaN;var e,n,o=this._milliseconds;if(t=G(t),"month"===t||"year"===t)return e=this._days+o/864e5,n=this._months+fo(e),"month"===t?n:n/12;switch(e=this._days+Math.round(mo(this._months)),t){case"week":return e/7+o/6048e5;case"day":return e+o/864e5;case"hour":return 24*e+o/36e5;case"minute":return 1440*e+o/6e4;case"second":return 86400*e+o/1e3;case"millisecond":return Math.floor(864e5*e)+o;default:throw new Error("Unknown unit "+t)}}function go(){return this.isValid()?this._milliseconds+864e5*this._days+this._months%12*2592e6+31536e6*A(this._months/12):NaN}function vo(t){return function(){return this.as(t)}}function Co(){return Xe(this)}function wo(t){return t=G(t),this.isValid()?this[t+"s"]():NaN}function bo(t){return function(){return this.isValid()?this._data[t]:NaN}}function Ao(){return b(this.days()/7)}function _o(t,e,n,o,r){return r.relativeTime(e||1,!!n,t,o)}function Eo(t,e,n){var o=Xe(t).abs(),r=Si(o.as("s")),i=Si(o.as("m")),s=Si(o.as("h")),a=Si(o.as("d")),l=Si(o.as("M")),u=Si(o.as("y")),c=r<=Di.ss&&["s",r]||r<Di.s&&["ss",r]||i<=1&&["m"]||i<Di.m&&["mm",i]||s<=1&&["h"]||s<Di.h&&["hh",s]||a<=1&&["d"]||a<Di.d&&["dd",a]||l<=1&&["M"]||l<Di.M&&["MM",l]||u<=1&&["y"]||["yy",u];return c[2]=e,c[3]=+t>0,c[4]=n,_o.apply(null,c)}function ko(t){return void 0===t?Si:"function"==typeof t&&(Si=t,!0)}function xo(t,e){return void 0!==Di[t]&&(void 0===e?Di[t]:(Di[t]=e,"s"===t&&(Di.ss=e-1),!0))}function Ho(t){if(!this.isValid())return this.localeData().invalidDate();var e=this.localeData(),n=Eo(this,!t,e);return t&&(n=e.pastFuture(+this,n)),e.postformat(n)}function To(t){return(t>0)-(t<0)||+t}function So(){if(!this.isValid())return this.localeData().invalidDate();var t,e,n,o=Pi(this._milliseconds)/1e3,r=Pi(this._days),i=Pi(this._months);t=b(o/60),e=b(t/60),o%=60,t%=60,n=b(i/12),i%=12;var s=n,a=i,l=r,u=e,c=t,d=o?o.toFixed(3).replace(/\.?0+$/,""):"",h=this.asSeconds();if(!h)return"P0D";var p=h<0?"-":"",f=To(this._months)!==To(h)?"-":"",m=To(this._days)!==To(h)?"-":"",y=To(this._milliseconds)!==To(h)?"-":"";return p+"P"+(s?f+s+"Y":"")+(a?f+a+"M":"")+(l?m+l+"D":"")+(u||c||d?"T":"")+(u?y+u+"H":"")+(c?y+c+"M":"")+(d?y+d+"S":"")}var Do,Po;Po=Array.prototype.some?Array.prototype.some:function(t){for(var e=Object(this),n=e.length>>>0,o=0;o<n;o++)if(o in e&&t.call(this,e[o],o,e))return!0;return!1};var Mo=n.momentProperties=[],Oo=!1,jo={};n.suppressDeprecationWarnings=!1,n.deprecationHandler=null;var Ro;Ro=Object.keys?Object.keys:function(t){var e,n=[];for(e in t)d(t,e)&&n.push(e);return n};var No={sameDay:"[Today at] LT",nextDay:"[Tomorrow at] LT",nextWeek:"dddd [at] LT",lastDay:"[Yesterday at] LT",lastWeek:"[Last] dddd [at] LT",sameElse:"L"},Uo={LTS:"h:mm:ss A",LT:"h:mm A",L:"MM/DD/YYYY",LL:"MMMM D, YYYY",LLL:"MMMM D, YYYY h:mm A",LLLL:"dddd, MMMM D, YYYY h:mm A"},Go="Invalid date",Yo="%d",Fo=/\d{1,2}/,Lo={future:"in %s",past:"%s ago",s:"a few seconds",ss:"%d seconds",m:"a minute",mm:"%d minutes",h:"an hour",hh:"%d hours",d:"a day",dd:"%d days",M:"a month",MM:"%d months",y:"a year",yy:"%d years"},Io={},Bo={},qo=/(\[[^\[]*\])|(\\)?([Hh]mm(ss)?|Mo|MM?M?M?|Do|DDDo|DD?D?D?|ddd?d?|do?|w[o|w]?|W[o|W]?|Qo?|YYYYYY|YYYYY|YYYY|YY|gg(ggg?)?|GG(GGG?)?|e|E|a|A|hh?|HH?|kk?|mm?|ss?|S{1,9}|x|X|zz?|ZZ?|.)/g,zo=/(\[[^\[]*\])|(\\)?(LTS|LT|LL?L?L?|l{1,4})/g,Wo={},Vo={},$o=/\d/,Jo=/\d\d/,Zo=/\d{3}/,Qo=/\d{4}/,Xo=/[+-]?\d{6}/,Ko=/\d\d?/,tr=/\d\d\d\d?/,er=/\d\d\d\d\d\d?/,nr=/\d{1,3}/,or=/\d{1,4}/,rr=/[+-]?\d{1,6}/,ir=/\d+/,sr=/[+-]?\d+/,ar=/Z|[+-]\d\d:?\d\d/gi,lr=/Z|[+-]\d\d(?::?\d\d)?/gi,ur=/[+-]?\d+(\.\d{1,3})?/,cr=/[0-9]{0,256}['a-z\u00A0-\u05FF\u0700-\uD7FF\uF900-\uFDCF\uFDF0-\uFF07\uFF10-\uFFEF]{1,256}|[\u0600-\u06FF\/]{1,256}(\s*?[\u0600-\u06FF]{1,256}){1,2}/i,dr={},hr={},pr=0,fr=1,mr=2,yr=3,gr=4,vr=5,Cr=6,wr=7,br=8;B("Y",0,0,function(){var t=this.year();return t<=9999?""+t:"+"+t}),B(0,["YY",2],0,function(){return this.year()%100}),B(0,["YYYY",4],0,"year"),B(0,["YYYYY",5],0,"year"),B(0,["YYYYYY",6,!0],0,"year"),U("year","y"),F("year",1),$("Y",sr),$("YY",Ko,Jo),$("YYYY",or,Qo),$("YYYYY",rr,Xo),$("YYYYYY",rr,Xo),X(["YYYYY","YYYYYY"],pr),X("YYYY",function(t,e){e[pr]=2===t.length?n.parseTwoDigitYear(t):A(t)}),X("YY",function(t,e){e[pr]=n.parseTwoDigitYear(t)}),X("Y",function(t,e){e[pr]=parseInt(t,10)}),n.parseTwoDigitYear=function(t){return A(t)+(A(t)>68?1900:2e3)};var Ar,_r=rt("FullYear",!0);Ar=Array.prototype.indexOf?Array.prototype.indexOf:function(t){var e;for(e=0;e<this.length;++e)if(this[e]===t)return e;return-1},B("M",["MM",2],"Mo",function(){return this.month()+1}),B("MMM",0,0,function(t){return this.localeData().monthsShort(this,t)}),B("MMMM",0,0,function(t){return this.localeData().months(this,t)}),U("month","M"),F("month",8),$("M",Ko),$("MM",Ko,Jo),$("MMM",function(t,e){return e.monthsShortRegex(t)}),$("MMMM",function(t,e){return e.monthsRegex(t)}),X(["M","MM"],function(t,e){e[fr]=A(t)-1}),X(["MMM","MMMM"],function(t,e,n,o){var r=n._locale.monthsParse(t,o,n._strict);null!=r?e[fr]=r:m(n).invalidMonth=t});var Er=/D[oD]?(\[[^\[\]]*\]|\s)+MMMM?/,kr="January_February_March_April_May_June_July_August_September_October_November_December".split("_"),xr="Jan_Feb_Mar_Apr_May_Jun_Jul_Aug_Sep_Oct_Nov_Dec".split("_"),Hr=cr,Tr=cr;B("w",["ww",2],"wo","week"),B("W",["WW",2],"Wo","isoWeek"),U("week","w"),U("isoWeek","W"),F("week",5),F("isoWeek",5),$("w",Ko),$("ww",Ko,Jo),$("W",Ko),$("WW",Ko,Jo),K(["w","ww","W","WW"],function(t,e,n,o){e[o.substr(0,1)]=A(t)});var Sr={dow:0,doy:6};B("d",0,"do","day"),B("dd",0,0,function(t){return this.localeData().weekdaysMin(this,t)}),B("ddd",0,0,function(t){return this.localeData().weekdaysShort(this,t)}),B("dddd",0,0,function(t){return this.localeData().weekdays(this,t)}),B("e",0,0,"weekday"),B("E",0,0,"isoWeekday"),U("day","d"),U("weekday","e"),U("isoWeekday","E"),F("day",11),F("weekday",11),F("isoWeekday",11),$("d",Ko),$("e",Ko),$("E",Ko),$("dd",function(t,e){return e.weekdaysMinRegex(t)}),$("ddd",function(t,e){return e.weekdaysShortRegex(t)}),$("dddd",function(t,e){return e.weekdaysRegex(t)}),K(["dd","ddd","dddd"],function(t,e,n,o){var r=n._locale.weekdaysParse(t,o,n._strict);null!=r?e.d=r:m(n).invalidWeekday=t}),K(["d","e","E"],function(t,e,n,o){e[o]=A(t)});var Dr="Sunday_Monday_Tuesday_Wednesday_Thursday_Friday_Saturday".split("_"),Pr="Sun_Mon_Tue_Wed_Thu_Fri_Sat".split("_"),Mr="Su_Mo_Tu_We_Th_Fr_Sa".split("_"),Or=cr,jr=cr,Rr=cr;B("H",["HH",2],0,"hour"),B("h",["hh",2],0,Wt),B("k",["kk",2],0,Vt),B("hmm",0,0,function(){return""+Wt.apply(this)+I(this.minutes(),2)}),B("hmmss",0,0,function(){return""+Wt.apply(this)+I(this.minutes(),2)+I(this.seconds(),2)}),B("Hmm",0,0,function(){return""+this.hours()+I(this.minutes(),2)}),B("Hmmss",0,0,function(){return""+this.hours()+I(this.minutes(),2)+I(this.seconds(),2)}),$t("a",!0),$t("A",!1),U("hour","h"),F("hour",13),$("a",Jt),$("A",Jt),$("H",Ko),$("h",Ko),$("k",Ko),$("HH",Ko,Jo),$("hh",Ko,Jo),$("kk",Ko,Jo),$("hmm",tr),$("hmmss",er),$("Hmm",tr),$("Hmmss",er),X(["H","HH"],yr),X(["k","kk"],function(t,e,n){var o=A(t);e[yr]=24===o?0:o}),X(["a","A"],function(t,e,n){n._isPm=n._locale.isPM(t),n._meridiem=t}),X(["h","hh"],function(t,e,n){e[yr]=A(t),m(n).bigHour=!0}),X("hmm",function(t,e,n){var o=t.length-2;e[yr]=A(t.substr(0,o)),e[gr]=A(t.substr(o)),m(n).bigHour=!0}),X("hmmss",function(t,e,n){var o=t.length-4,r=t.length-2;e[yr]=A(t.substr(0,o)),e[gr]=A(t.substr(o,2)),e[vr]=A(t.substr(r)),m(n).bigHour=!0}),X("Hmm",function(t,e,n){var o=t.length-2;e[yr]=A(t.substr(0,o)),e[gr]=A(t.substr(o))}),X("Hmmss",function(t,e,n){var o=t.length-4,r=t.length-2;e[yr]=A(t.substr(0,o)),e[gr]=A(t.substr(o,2)),e[vr]=A(t.substr(r))});var Nr,Ur=/[ap]\.?m?\.?/i,Gr=rt("Hours",!0),Yr={calendar:No,longDateFormat:Uo,invalidDate:Go,ordinal:Yo,dayOfMonthOrdinalParse:Fo,relativeTime:Lo,months:kr,monthsShort:xr,week:Sr,weekdays:Dr,weekdaysMin:Mr,weekdaysShort:Pr,meridiemParse:Ur},Fr={},Lr={},Ir=/^\s*((?:[+-]\d{6}|\d{4})-(?:\d\d-\d\d|W\d\d-\d|W\d\d|\d\d\d|\d\d))(?:(T| )(\d\d(?::\d\d(?::\d\d(?:[.,]\d+)?)?)?)([\+\-]\d\d(?::?\d\d)?|\s*Z)?)?$/,Br=/^\s*((?:[+-]\d{6}|\d{4})(?:\d\d\d\d|W\d\d\d|W\d\d|\d\d\d|\d\d))(?:(T| )(\d\d(?:\d\d(?:\d\d(?:[.,]\d+)?)?)?)([\+\-]\d\d(?::?\d\d)?|\s*Z)?)?$/,qr=/Z|[+-]\d\d(?::?\d\d)?/,zr=[["YYYYYY-MM-DD",/[+-]\d{6}-\d\d-\d\d/],["YYYY-MM-DD",/\d{4}-\d\d-\d\d/],["GGGG-[W]WW-E",/\d{4}-W\d\d-\d/],["GGGG-[W]WW",/\d{4}-W\d\d/,!1],["YYYY-DDD",/\d{4}-\d{3}/],["YYYY-MM",/\d{4}-\d\d/,!1],["YYYYYYMMDD",/[+-]\d{10}/],["YYYYMMDD",/\d{8}/],["GGGG[W]WWE",/\d{4}W\d{3}/],["GGGG[W]WW",/\d{4}W\d{2}/,!1],["YYYYDDD",/\d{7}/]],Wr=[["HH:mm:ss.SSSS",/\d\d:\d\d:\d\d\.\d+/],["HH:mm:ss,SSSS",/\d\d:\d\d:\d\d,\d+/],["HH:mm:ss",/\d\d:\d\d:\d\d/],["HH:mm",/\d\d:\d\d/],["HHmmss.SSSS",/\d\d\d\d\d\d\.\d+/],["HHmmss,SSSS",/\d\d\d\d\d\d,\d+/],["HHmmss",/\d\d\d\d\d\d/],["HHmm",/\d\d\d\d/],["HH",/\d\d/]],Vr=/^\/?Date\((\-?\d+)/i,$r=/^(?:(Mon|Tue|Wed|Thu|Fri|Sat|Sun),?\s)?(\d{1,2})\s(Jan|Feb|Mar|Apr|May|Jun|Jul|Aug|Sep|Oct|Nov|Dec)\s(\d{2,4})\s(\d\d):(\d\d)(?::(\d\d))?\s(?:(UT|GMT|[ECMP][SD]T)|([Zz])|([+-]\d{4}))$/,Jr={UT:0,GMT:0,EDT:-240,EST:-300,CDT:-300,CST:-360,MDT:-360,MST:-420,PDT:-420,PST:-480};n.createFromInputFallback=k("value provided is not in a recognized RFC2822 or ISO format. moment construction falls back to js Date(), which is not reliable across all browsers and versions. Non RFC2822/ISO date formats are discouraged and will be removed in an upcoming major release. Please refer to http://momentjs.com/guides/#/warnings/js-date/ for more info.",function(t){t._d=new Date(t._i+(t._useUTC?" UTC":""))}),n.ISO_8601=function(){},n.RFC_2822=function(){};var Zr=k("moment().min is deprecated, use moment.max instead. http://momentjs.com/guides/#/warnings/min-max/",function(){var t=He.apply(null,arguments);return this.isValid()&&t.isValid()?t<this?this:t:g()}),Qr=k("moment().max is deprecated, use moment.min instead. http://momentjs.com/guides/#/warnings/min-max/",function(){var t=He.apply(null,arguments);return this.isValid()&&t.isValid()?t>this?this:t:g()}),Xr=function(){return Date.now?Date.now():+new Date},Kr=["year","quarter","month","week","day","hour","minute","second","millisecond"];Ue("Z",":"),Ue("ZZ",""),$("Z",lr),$("ZZ",lr),X(["Z","ZZ"],function(t,e,n){n._useUTC=!0,n._tzm=Ge(lr,t)});var ti=/([\+\-]|\d\d)/gi;n.updateOffset=function(){};var ei=/^(\-|\+)?(?:(\d*)[. ])?(\d+)\:(\d+)(?:\:(\d+)(\.\d*)?)?$/,ni=/^(-|\+)?P(?:([-+]?[0-9,.]*)Y)?(?:([-+]?[0-9,.]*)M)?(?:([-+]?[0-9,.]*)W)?(?:([-+]?[0-9,.]*)D)?(?:T(?:([-+]?[0-9,.]*)H)?(?:([-+]?[0-9,.]*)M)?(?:([-+]?[0-9,.]*)S)?)?$/;Xe.fn=je.prototype,Xe.invalid=Oe;var oi=nn(1,"add"),ri=nn(-1,"subtract");n.defaultFormat="YYYY-MM-DDTHH:mm:ssZ",n.defaultFormatUtc="YYYY-MM-DDTHH:mm:ss[Z]";var ii=k("moment().lang() is deprecated. Instead, use moment().localeData() to get the language configuration. Use moment().locale() to change languages.",function(t){return void 0===t?this.localeData():this.locale(t)});B(0,["gg",2],0,function(){return this.weekYear()%100}),B(0,["GG",2],0,function(){return this.isoWeekYear()%100}),Gn("gggg","weekYear"),Gn("ggggg","weekYear"),Gn("GGGG","isoWeekYear"),Gn("GGGGG","isoWeekYear"),U("weekYear","gg"),U("isoWeekYear","GG"),F("weekYear",1),F("isoWeekYear",1),$("G",sr),$("g",sr),$("GG",Ko,Jo),$("gg",Ko,Jo),$("GGGG",or,Qo),$("gggg",or,Qo),$("GGGGG",rr,Xo),$("ggggg",rr,Xo),K(["gggg","ggggg","GGGG","GGGGG"],function(t,e,n,o){e[o.substr(0,2)]=A(t)}),K(["gg","GG"],function(t,e,o,r){e[r]=n.parseTwoDigitYear(t)}),B("Q",0,"Qo","quarter"),U("quarter","Q"),F("quarter",7),$("Q",$o),X("Q",function(t,e){e[fr]=3*(A(t)-1)}),B("D",["DD",2],"Do","date"),U("date","D"),F("date",9),$("D",Ko),$("DD",Ko,Jo),$("Do",function(t,e){return t?e._dayOfMonthOrdinalParse||e._ordinalParse:e._dayOfMonthOrdinalParseLenient}),X(["D","DD"],mr),X("Do",function(t,e){e[mr]=A(t.match(Ko)[0])});var si=rt("Date",!0);B("DDD",["DDDD",3],"DDDo","dayOfYear"),U("dayOfYear","DDD"),F("dayOfYear",4),$("DDD",nr),$("DDDD",Zo),X(["DDD","DDDD"],function(t,e,n){n._dayOfYear=A(t)}),B("m",["mm",2],0,"minute"),U("minute","m"),F("minute",14),$("m",Ko),$("mm",Ko,Jo),X(["m","mm"],gr);var ai=rt("Minutes",!1);B("s",["ss",2],0,"second"),U("second","s"),F("second",15),$("s",Ko),$("ss",Ko,Jo),X(["s","ss"],vr);var li=rt("Seconds",!1);B("S",0,0,function(){return~~(this.millisecond()/100)}),B(0,["SS",2],0,function(){return~~(this.millisecond()/10)}),B(0,["SSS",3],0,"millisecond"),B(0,["SSSS",4],0,function(){return 10*this.millisecond()}),B(0,["SSSSS",5],0,function(){return 100*this.millisecond()}),B(0,["SSSSSS",6],0,function(){return 1e3*this.millisecond()}),B(0,["SSSSSSS",7],0,function(){return 1e4*this.millisecond()}),B(0,["SSSSSSSS",8],0,function(){return 1e5*this.millisecond()}),B(0,["SSSSSSSSS",9],0,function(){return 1e6*this.millisecond()}),U("millisecond","ms"),F("millisecond",16),$("S",nr,$o),$("SS",nr,Jo),$("SSS",nr,Zo);var ui;for(ui="SSSS";ui.length<=9;ui+="S")$(ui,ir);for(ui="S";ui.length<=9;ui+="S")X(ui,Vn);var ci=rt("Milliseconds",!1);B("z",0,0,"zoneAbbr"),B("zz",0,0,"zoneName");var di=C.prototype;di.add=oi,di.calendar=sn,di.clone=an,di.diff=fn,di.endOf=Hn,di.format=Cn,di.from=wn,di.fromNow=bn,di.to=An,di.toNow=_n,di.get=at,di.invalidAt=Nn,di.isAfter=ln,di.isBefore=un,di.isBetween=cn,di.isSame=dn,di.isSameOrAfter=hn,di.isSameOrBefore=pn,di.isValid=jn,di.lang=ii,di.locale=En,di.localeData=kn,di.max=Qr,di.min=Zr,di.parsingFlags=Rn,di.set=lt,di.startOf=xn,di.subtract=ri,di.toArray=Pn,di.toObject=Mn,di.toDate=Dn,di.toISOString=gn,di.inspect=vn,di.toJSON=On,di.toString=yn,di.unix=Sn,di.valueOf=Tn,di.creationData=Un,di.year=_r,di.isLeapYear=ot,di.weekYear=Yn,di.isoWeekYear=Fn,di.quarter=di.quarters=zn,di.month=yt,di.daysInMonth=gt,di.week=di.weeks=Dt,di.isoWeek=di.isoWeeks=Pt,di.weeksInYear=In,di.isoWeeksInYear=Ln,di.date=si,di.day=di.days=Yt,di.weekday=Ft,di.isoWeekday=Lt,di.dayOfYear=Wn,di.hour=di.hours=Gr,di.minute=di.minutes=ai,di.second=di.seconds=li,di.millisecond=di.milliseconds=ci,di.utcOffset=Le,di.utc=Be,di.local=qe,di.parseZone=ze,di.hasAlignedHourOffset=We,
di.isDST=Ve,di.isLocal=Je,di.isUtcOffset=Ze,di.isUtc=Qe,di.isUTC=Qe,di.zoneAbbr=$n,di.zoneName=Jn,di.dates=k("dates accessor is deprecated. Use date instead.",si),di.months=k("months accessor is deprecated. Use month instead",yt),di.years=k("years accessor is deprecated. Use year instead",_r),di.zone=k("moment().zone is deprecated, use moment().utcOffset instead. http://momentjs.com/guides/#/warnings/zone/",Ie),di.isDSTShifted=k("isDSTShifted is deprecated. See http://momentjs.com/guides/#/warnings/dst-shifted/ for more information",$e);var hi=D.prototype;hi.calendar=P,hi.longDateFormat=M,hi.invalidDate=O,hi.ordinal=j,hi.preparse=Xn,hi.postformat=Xn,hi.relativeTime=R,hi.pastFuture=N,hi.set=T,hi.months=dt,hi.monthsShort=ht,hi.monthsParse=ft,hi.monthsRegex=Ct,hi.monthsShortRegex=vt,hi.week=Ht,hi.firstDayOfYear=St,hi.firstDayOfWeek=Tt,hi.weekdays=jt,hi.weekdaysMin=Nt,hi.weekdaysShort=Rt,hi.weekdaysParse=Gt,hi.weekdaysRegex=It,hi.weekdaysShortRegex=Bt,hi.weekdaysMinRegex=qt,hi.isPM=Zt,hi.meridiem=Qt,ee("en",{dayOfMonthOrdinalParse:/\d{1,2}(th|st|nd|rd)/,ordinal:function(t){var e=t%10,n=1===A(t%100/10)?"th":1===e?"st":2===e?"nd":3===e?"rd":"th";return t+n}}),n.lang=k("moment.lang is deprecated. Use moment.locale instead.",ee),n.langData=k("moment.langData is deprecated. Use moment.localeData instead.",re);var pi=Math.abs,fi=vo("ms"),mi=vo("s"),yi=vo("m"),gi=vo("h"),vi=vo("d"),Ci=vo("w"),wi=vo("M"),bi=vo("y"),Ai=bo("milliseconds"),_i=bo("seconds"),Ei=bo("minutes"),ki=bo("hours"),xi=bo("days"),Hi=bo("months"),Ti=bo("years"),Si=Math.round,Di={ss:44,s:45,m:45,h:22,d:26,M:11},Pi=Math.abs,Mi=je.prototype;return Mi.isValid=Me,Mi.abs=ao,Mi.add=uo,Mi.subtract=co,Mi.as=yo,Mi.asMilliseconds=fi,Mi.asSeconds=mi,Mi.asMinutes=yi,Mi.asHours=gi,Mi.asDays=vi,Mi.asWeeks=Ci,Mi.asMonths=wi,Mi.asYears=bi,Mi.valueOf=go,Mi._bubble=po,Mi.clone=Co,Mi.get=wo,Mi.milliseconds=Ai,Mi.seconds=_i,Mi.minutes=Ei,Mi.hours=ki,Mi.days=xi,Mi.weeks=Ao,Mi.months=Hi,Mi.years=Ti,Mi.humanize=Ho,Mi.toISOString=So,Mi.toString=So,Mi.toJSON=So,Mi.locale=En,Mi.localeData=kn,Mi.toIsoString=k("toIsoString() is deprecated. Please use toISOString() instead (notice the capitals)",So),Mi.lang=ii,B("X",0,0,"unix"),B("x",0,0,"valueOf"),$("x",sr),$("X",ur),X("X",function(t,e,n){n._d=new Date(1e3*parseFloat(t,10))}),X("x",function(t,e,n){n._d=new Date(A(t))}),n.version="2.21.0",o(He),n.fn=di,n.min=Se,n.max=De,n.now=Xr,n.utc=p,n.unix=Zn,n.months=no,n.isDate=u,n.locale=ee,n.invalid=g,n.duration=Xe,n.isMoment=w,n.weekdays=ro,n.parseZone=Qn,n.localeData=re,n.isDuration=Re,n.monthsShort=oo,n.weekdaysMin=so,n.defineLocale=ne,n.updateLocale=oe,n.locales=ie,n.weekdaysShort=io,n.normalizeUnits=G,n.relativeTimeRounding=ko,n.relativeTimeThreshold=xo,n.calendarFormat=rn,n.prototype=di,n.HTML5_FMT={DATETIME_LOCAL:"YYYY-MM-DDTHH:mm",DATETIME_LOCAL_SECONDS:"YYYY-MM-DDTHH:mm:ss",DATETIME_LOCAL_MS:"YYYY-MM-DDTHH:mm:ss.SSS",DATE:"YYYY-MM-DD",TIME:"HH:mm",TIME_SECONDS:"HH:mm:ss",TIME_MS:"HH:mm:ss.SSS",WEEK:"YYYY-[W]WW",MONTH:"YYYY-MM"},n})},{}],32:[function(t,e,n){function o(t){if(t=String(t),!(t.length>100)){var e=/^((?:\d+)?\.?\d+) *(milliseconds?|msecs?|ms|seconds?|secs?|s|minutes?|mins?|m|hours?|hrs?|h|days?|d|years?|yrs?|y)?$/i.exec(t);if(e){var n=parseFloat(e[1]),o=(e[2]||"ms").toLowerCase();switch(o){case"years":case"year":case"yrs":case"yr":case"y":return n*d;case"days":case"day":case"d":return n*c;case"hours":case"hour":case"hrs":case"hr":case"h":return n*u;case"minutes":case"minute":case"mins":case"min":case"m":return n*l;case"seconds":case"second":case"secs":case"sec":case"s":return n*a;case"milliseconds":case"millisecond":case"msecs":case"msec":case"ms":return n;default:return}}}}function r(t){return t>=c?Math.round(t/c)+"d":t>=u?Math.round(t/u)+"h":t>=l?Math.round(t/l)+"m":t>=a?Math.round(t/a)+"s":t+"ms"}function i(t){return s(t,c,"day")||s(t,u,"hour")||s(t,l,"minute")||s(t,a,"second")||t+" ms"}function s(t,e,n){if(!(t<e))return t<1.5*e?Math.floor(t/e)+" "+n:Math.ceil(t/e)+" "+n+"s"}var a=1e3,l=60*a,u=60*l,c=24*u,d=365.25*c;e.exports=function(t,e){e=e||{};var n=typeof t;if("string"===n&&t.length>0)return o(t);if("number"===n&&isNaN(t)===!1)return e["long"]?i(t):r(t);throw new Error("val is not a non-empty string or a valid number. val="+JSON.stringify(t))}},{}],33:[function(t,e,n){!function(t,e){function n(t){0===d.length&&(d=[e.title]),d.push(t),a||(a=setInterval(function(){d.indexOf(e.title)===-1&&(d[0]=e.title),e.title=d[++h%d.length]},1e3))}function o(){0!==d.length&&("external"in t&&"msSiteModeClearIconOverlay"in t.external&&t.external.msSiteModeClearIconOverlay(),clearInterval(a),a=!1,e.title=d[0],d=[])}function r(t,e,n){if(e.match(" "))for(var o=e.split(" "),i=0;i<o.length;i++)r(t,o[i],n);t.addEventListener?(t.removeEventListener(e,n,!1),t.addEventListener(e,n,!1)):(t.detachEvent("on"+e,n),t.attachEvent("on"+e,n))}function i(){return"external"in t&&"msIsSiteMode"in t.external?t.external.msIsSiteMode()?l:c:"webkitNotifications"in t?0===t.webkitNotifications.checkPermission()?l:u:"mozNotification"in t.navigator?l:c}function s(){return t.Notification.permission=i(),t.Notification.permission}var a,l="granted",u="denied",c="unknown",d=[],h=0;Object(t.Notification).permission||(r(t,"focus scroll click",o),t.Notification=function(e,r){if(!(this instanceof t.Notification))return new t.Notification(e,r);var i,s=this;if(r=r||{},this.body=r.body||"",this.icon=r.icon||"",this.lang=r.lang||"",this.tag=r.tag||"",this.close=function(){o(),Object(i).close&&i.close(),s.onclose()},this.onclick=function(){},this.onclose=function(){},n(e),"external"in t&&"msIsSiteMode"in t.external)t.external.msIsSiteMode()&&(t.external.msSiteModeActivate(),this.icon&&t.external.msSiteModeSetIconOverlay(this.icon,e));else if("webkitNotifications"in t)0===t.webkitNotifications.checkPermission()&&(i=t.webkitNotifications.createNotification(this.icon,e,this.body),i.show(),i.onclick=function(){s.onclick(),t.focus(),setTimeout(function(){i.cancel()},1e3)});else if("mozNotification"in t.navigator){var a=t.navigator.mozNotification.createNotification(e,this.body,this.icon);a.show()}},t.Notification.requestPermission=function(e){if(e=e||function(){},"external"in t&&"msIsSiteMode"in t.external){try{t.external.msIsSiteMode()||(t.external.msAddSiteMode(),e(c))}catch(n){}e(s())}else"webkitNotifications"in t?t.webkitNotifications.requestPermission(function(){e(s())}):e(s())},s())}(window,document)},{}],34:[function(t,e,n){n.encode=function(t){var e="";for(var n in t)t.hasOwnProperty(n)&&(e.length&&(e+="&"),e+=encodeURIComponent(n)+"="+encodeURIComponent(t[n]));return e},n.decode=function(t){for(var e={},n=t.split("&"),o=0,r=n.length;o<r;o++){var i=n[o].split("=");e[decodeURIComponent(i[0])]=decodeURIComponent(i[1])}return e}},{}],35:[function(t,e,n){var o=/^(?:(?![^:@]+:[^:@\/]*@)(http|https|ws|wss):\/\/)?((?:(([^:@]*)(?::([^:@]*))?)?@)?((?:[a-f0-9]{0,4}:){2,7}[a-f0-9]{0,4}|[^:\/?#]*)(?::(\d*))?)(((\/(?:[^?#](?![^?#\/]*\.[^?#\/.]+(?:[?#]|$)))*\/?)?([^?#\/]*))(?:\?([^#]*))?(?:#(.*))?)/,r=["source","protocol","authority","userInfo","user","password","host","port","relative","path","directory","file","query","anchor"];e.exports=function(t){var e=t,n=t.indexOf("["),i=t.indexOf("]");n!=-1&&i!=-1&&(t=t.substring(0,n)+t.substring(n,i).replace(/:/g,";")+t.substring(i,t.length));for(var s=o.exec(t||""),a={},l=14;l--;)a[r[l]]=s[l]||"";return n!=-1&&i!=-1&&(a.source=e,a.host=a.host.substring(1,a.host.length-1).replace(/;/g,":"),a.authority=a.authority.replace("[","").replace("]","").replace(/;/g,":"),a.ipv6uri=!0),a}},{}],36:[function(t,e,n){function o(){throw new Error("setTimeout has not been defined")}function r(){throw new Error("clearTimeout has not been defined")}function i(t){if(d===setTimeout)return setTimeout(t,0);if((d===o||!d)&&setTimeout)return d=setTimeout,setTimeout(t,0);try{return d(t,0)}catch(e){try{return d.call(null,t,0)}catch(e){return d.call(this,t,0)}}}function s(t){if(h===clearTimeout)return clearTimeout(t);if((h===r||!h)&&clearTimeout)return h=clearTimeout,clearTimeout(t);try{return h(t)}catch(e){try{return h.call(null,t)}catch(e){return h.call(this,t)}}}function a(){y&&f&&(y=!1,f.length?m=f.concat(m):g=-1,m.length&&l())}function l(){if(!y){var t=i(a);y=!0;for(var e=m.length;e;){for(f=m,m=[];++g<e;)f&&f[g].run();g=-1,e=m.length}f=null,y=!1,s(t)}}function u(t,e){this.fun=t,this.array=e}function c(){}var d,h,p=e.exports={};!function(){try{d="function"==typeof setTimeout?setTimeout:o}catch(t){d=o}try{h="function"==typeof clearTimeout?clearTimeout:r}catch(t){h=r}}();var f,m=[],y=!1,g=-1;p.nextTick=function(t){var e=new Array(arguments.length-1);if(arguments.length>1)for(var n=1;n<arguments.length;n++)e[n-1]=arguments[n];m.push(new u(t,e)),1!==m.length||y||i(l)},u.prototype.run=function(){this.fun.apply(null,this.array)},p.title="browser",p.browser=!0,p.env={},p.argv=[],p.version="",p.versions={},p.on=c,p.addListener=c,p.once=c,p.off=c,p.removeListener=c,p.removeAllListeners=c,p.emit=c,p.prependListener=c,p.prependOnceListener=c,p.listeners=function(t){return[]},p.binding=function(t){throw new Error("process.binding is not supported")},p.cwd=function(){return"/"},p.chdir=function(t){throw new Error("process.chdir is not supported")},p.umask=function(){return 0}},{}],37:[function(t,e,n){function o(t,e){"object"==typeof t&&(e=t,t=void 0),e=e||{};var n,o=r(t),i=o.source,u=o.id,c=o.path,d=l[u]&&c in l[u].nsps,h=e.forceNew||e["force new connection"]||!1===e.multiplex||d;return h?(a("ignoring socket cache for %s",i),n=s(i,e)):(l[u]||(a("new io instance for %s",i),l[u]=s(i,e)),n=l[u]),o.query&&!e.query&&(e.query=o.query),n.socket(o.path,e)}var r=t(41),i=t(43),s=t(38),a=t(12)("socket.io-client");e.exports=n=o;var l=n.managers={};n.protocol=i.protocol,n.connect=o,n.Manager=t(38),n.Socket=t(40)},{12:12,38:38,40:40,41:41,43:43}],38:[function(t,e,n){function o(t,e){if(!(this instanceof o))return new o(t,e);t&&"object"==typeof t&&(e=t,t=void 0),e=e||{},e.path=e.path||"/socket.io",this.nsps={},this.subs=[],this.opts=e,this.reconnection(e.reconnection!==!1),this.reconnectionAttempts(e.reconnectionAttempts||1/0),this.reconnectionDelay(e.reconnectionDelay||1e3),this.reconnectionDelayMax(e.reconnectionDelayMax||5e3),this.randomizationFactor(e.randomizationFactor||.5),this.backoff=new h({min:this.reconnectionDelay(),max:this.reconnectionDelayMax(),jitter:this.randomizationFactor()}),this.timeout(null==e.timeout?2e4:e.timeout),this.readyState="closed",this.uri=t,this.connecting=[],this.lastPing=null,this.encoding=!1,this.packetBuffer=[];var n=e.parser||a;this.encoder=new n.Encoder,this.decoder=new n.Decoder,this.autoConnect=e.autoConnect!==!1,this.autoConnect&&this.open()}var r=t(14),i=t(40),s=t(10),a=t(43),l=t(39),u=t(9),c=t(12)("socket.io-client:manager"),d=t(29),h=t(5),p=Object.prototype.hasOwnProperty;e.exports=o,o.prototype.emitAll=function(){this.emit.apply(this,arguments);for(var t in this.nsps)p.call(this.nsps,t)&&this.nsps[t].emit.apply(this.nsps[t],arguments)},o.prototype.updateSocketIds=function(){for(var t in this.nsps)p.call(this.nsps,t)&&(this.nsps[t].id=this.generateId(t))},o.prototype.generateId=function(t){return("/"===t?"":t+"#")+this.engine.id},s(o.prototype),o.prototype.reconnection=function(t){return arguments.length?(this._reconnection=!!t,this):this._reconnection},o.prototype.reconnectionAttempts=function(t){return arguments.length?(this._reconnectionAttempts=t,this):this._reconnectionAttempts},o.prototype.reconnectionDelay=function(t){return arguments.length?(this._reconnectionDelay=t,this.backoff&&this.backoff.setMin(t),this):this._reconnectionDelay},o.prototype.randomizationFactor=function(t){return arguments.length?(this._randomizationFactor=t,this.backoff&&this.backoff.setJitter(t),this):this._randomizationFactor},o.prototype.reconnectionDelayMax=function(t){return arguments.length?(this._reconnectionDelayMax=t,this.backoff&&this.backoff.setMax(t),this):this._reconnectionDelayMax},o.prototype.timeout=function(t){return arguments.length?(this._timeout=t,this):this._timeout},o.prototype.maybeReconnectOnOpen=function(){!this.reconnecting&&this._reconnection&&0===this.backoff.attempts&&this.reconnect()},o.prototype.open=o.prototype.connect=function(t,e){if(c("readyState %s",this.readyState),~this.readyState.indexOf("open"))return this;c("opening %s",this.uri),this.engine=r(this.uri,this.opts);var n=this.engine,o=this;this.readyState="opening",this.skipReconnect=!1;var i=l(n,"open",function(){o.onopen(),t&&t()}),s=l(n,"error",function(e){if(c("connect_error"),o.cleanup(),o.readyState="closed",o.emitAll("connect_error",e),t){var n=new Error("Connection error");n.data=e,t(n)}else o.maybeReconnectOnOpen()});if(!1!==this._timeout){var a=this._timeout;c("connect attempt will timeout after %d",a);var u=setTimeout(function(){c("connect attempt timed out after %d",a),i.destroy(),n.close(),n.emit("error","timeout"),o.emitAll("connect_timeout",a)},a);this.subs.push({destroy:function(){clearTimeout(u)}})}return this.subs.push(i),this.subs.push(s),this},o.prototype.onopen=function(){c("open"),this.cleanup(),this.readyState="open",this.emit("open");var t=this.engine;this.subs.push(l(t,"data",u(this,"ondata"))),this.subs.push(l(t,"ping",u(this,"onping"))),this.subs.push(l(t,"pong",u(this,"onpong"))),this.subs.push(l(t,"error",u(this,"onerror"))),this.subs.push(l(t,"close",u(this,"onclose"))),this.subs.push(l(this.decoder,"decoded",u(this,"ondecoded")))},o.prototype.onping=function(){this.lastPing=new Date,this.emitAll("ping")},o.prototype.onpong=function(){this.emitAll("pong",new Date-this.lastPing)},o.prototype.ondata=function(t){this.decoder.add(t)},o.prototype.ondecoded=function(t){this.emit("packet",t)},o.prototype.onerror=function(t){c("error",t),this.emitAll("error",t)},o.prototype.socket=function(t,e){function n(){~d(r.connecting,o)||r.connecting.push(o)}var o=this.nsps[t];if(!o){o=new i(this,t,e),this.nsps[t]=o;var r=this;o.on("connecting",n),o.on("connect",function(){o.id=r.generateId(t)}),this.autoConnect&&n()}return o},o.prototype.destroy=function(t){var e=d(this.connecting,t);~e&&this.connecting.splice(e,1),this.connecting.length||this.close()},o.prototype.packet=function(t){c("writing packet %j",t);var e=this;t.query&&0===t.type&&(t.nsp+="?"+t.query),e.encoding?e.packetBuffer.push(t):(e.encoding=!0,this.encoder.encode(t,function(n){for(var o=0;o<n.length;o++)e.engine.write(n[o],t.options);e.encoding=!1,e.processPacketQueue()}))},o.prototype.processPacketQueue=function(){if(this.packetBuffer.length>0&&!this.encoding){var t=this.packetBuffer.shift();this.packet(t)}},o.prototype.cleanup=function(){c("cleanup");for(var t=this.subs.length,e=0;e<t;e++){var n=this.subs.shift();n.destroy()}this.packetBuffer=[],this.encoding=!1,this.lastPing=null,this.decoder.destroy()},o.prototype.close=o.prototype.disconnect=function(){c("disconnect"),this.skipReconnect=!0,this.reconnecting=!1,"opening"===this.readyState&&this.cleanup(),this.backoff.reset(),this.readyState="closed",this.engine&&this.engine.close()},o.prototype.onclose=function(t){c("onclose"),this.cleanup(),this.backoff.reset(),this.readyState="closed",this.emit("close",t),this._reconnection&&!this.skipReconnect&&this.reconnect()},o.prototype.reconnect=function(){if(this.reconnecting||this.skipReconnect)return this;var t=this;if(this.backoff.attempts>=this._reconnectionAttempts)c("reconnect failed"),this.backoff.reset(),this.emitAll("reconnect_failed"),this.reconnecting=!1;else{var e=this.backoff.duration();c("will wait %dms before reconnect attempt",e),this.reconnecting=!0;var n=setTimeout(function(){t.skipReconnect||(c("attempting reconnect"),t.emitAll("reconnect_attempt",t.backoff.attempts),t.emitAll("reconnecting",t.backoff.attempts),t.skipReconnect||t.open(function(e){e?(c("reconnect attempt error"),t.reconnecting=!1,t.reconnect(),t.emitAll("reconnect_error",e.data)):(c("reconnect success"),t.onreconnect())}))},e);this.subs.push({destroy:function(){clearTimeout(n)}})}},o.prototype.onreconnect=function(){var t=this.backoff.attempts;this.reconnecting=!1,this.backoff.reset(),this.updateSocketIds(),this.emitAll("reconnect",t)}},{10:10,12:12,14:14,29:29,39:39,40:40,43:43,5:5,9:9}],39:[function(t,e,n){function o(t,e,n){return t.on(e,n),{destroy:function(){t.removeListener(e,n)}}}e.exports=o},{}],40:[function(t,e,n){function o(t,e,n){this.io=t,this.nsp=e,this.json=this,this.ids=0,this.acks={},this.receiveBuffer=[],this.sendBuffer=[],this.connected=!1,this.disconnected=!0,this.flags={},n&&n.query&&(this.query=n.query),this.io.autoConnect&&this.open()}var r=t(43),i=t(10),s=t(46),a=t(39),l=t(9),u=t(12)("socket.io-client:socket"),c=t(34),d=t(26);e.exports=n=o;var h={connect:1,connect_error:1,connect_timeout:1,connecting:1,disconnect:1,error:1,reconnect:1,reconnect_attempt:1,reconnect_failed:1,reconnect_error:1,reconnecting:1,ping:1,pong:1},p=i.prototype.emit;i(o.prototype),o.prototype.subEvents=function(){if(!this.subs){var t=this.io;this.subs=[a(t,"open",l(this,"onopen")),a(t,"packet",l(this,"onpacket")),a(t,"close",l(this,"onclose"))]}},o.prototype.open=o.prototype.connect=function(){return this.connected?this:(this.subEvents(),this.io.open(),"open"===this.io.readyState&&this.onopen(),this.emit("connecting"),this)},o.prototype.send=function(){var t=s(arguments);return t.unshift("message"),this.emit.apply(this,t),this},o.prototype.emit=function(t){if(h.hasOwnProperty(t))return p.apply(this,arguments),this;var e=s(arguments),n={type:(void 0!==this.flags.binary?this.flags.binary:d(e))?r.BINARY_EVENT:r.EVENT,data:e};return n.options={},n.options.compress=!this.flags||!1!==this.flags.compress,"function"==typeof e[e.length-1]&&(u("emitting packet with ack id %d",this.ids),this.acks[this.ids]=e.pop(),n.id=this.ids++),this.connected?this.packet(n):this.sendBuffer.push(n),this.flags={},this},o.prototype.packet=function(t){t.nsp=this.nsp,this.io.packet(t)},o.prototype.onopen=function(){if(u("transport is open - connecting"),"/"!==this.nsp)if(this.query){var t="object"==typeof this.query?c.encode(this.query):this.query;u("sending connect packet with query %s",t),this.packet({type:r.CONNECT,query:t})}else this.packet({type:r.CONNECT})},o.prototype.onclose=function(t){u("close (%s)",t),this.connected=!1,this.disconnected=!0,delete this.id,this.emit("disconnect",t)},o.prototype.onpacket=function(t){var e=t.nsp===this.nsp,n=t.type===r.ERROR&&"/"===t.nsp;if(e||n)switch(t.type){case r.CONNECT:this.onconnect();break;case r.EVENT:this.onevent(t);break;case r.BINARY_EVENT:this.onevent(t);break;case r.ACK:this.onack(t);break;case r.BINARY_ACK:this.onack(t);break;case r.DISCONNECT:this.ondisconnect();break;case r.ERROR:this.emit("error",t.data)}},o.prototype.onevent=function(t){var e=t.data||[];u("emitting event %j",e),null!=t.id&&(u("attaching ack callback to event"),e.push(this.ack(t.id))),this.connected?p.apply(this,e):this.receiveBuffer.push(e)},o.prototype.ack=function(t){var e=this,n=!1;return function(){if(!n){n=!0;var o=s(arguments);u("sending ack %j",o),e.packet({type:d(o)?r.BINARY_ACK:r.ACK,id:t,data:o})}}},o.prototype.onack=function(t){var e=this.acks[t.id];"function"==typeof e?(u("calling ack %s with %j",t.id,t.data),e.apply(this,t.data),delete this.acks[t.id]):u("bad ack %s",t.id)},o.prototype.onconnect=function(){this.connected=!0,this.disconnected=!1,this.emit("connect"),this.emitBuffered()},o.prototype.emitBuffered=function(){var t;for(t=0;t<this.receiveBuffer.length;t++)p.apply(this,this.receiveBuffer[t]);for(this.receiveBuffer=[],t=0;t<this.sendBuffer.length;t++)this.packet(this.sendBuffer[t]);this.sendBuffer=[]},o.prototype.ondisconnect=function(){u("server disconnect (%s)",this.nsp),this.destroy(),this.onclose("io server disconnect")},o.prototype.destroy=function(){if(this.subs){for(var t=0;t<this.subs.length;t++)this.subs[t].destroy();this.subs=null}this.io.destroy(this)},o.prototype.close=o.prototype.disconnect=function(){return this.connected&&(u("performing disconnect (%s)",this.nsp),this.packet({type:r.DISCONNECT})),this.destroy(),this.connected&&this.onclose("io client disconnect"),this},o.prototype.compress=function(t){return this.flags.compress=t,this},o.prototype.binary=function(t){return this.flags.binary=t,this}},{10:10,12:12,26:26,34:34,39:39,43:43,46:46,9:9}],41:[function(t,e,n){(function(n){function o(t,e){var o=t;e=e||n.location,null==t&&(t=e.protocol+"//"+e.host),"string"==typeof t&&("/"===t.charAt(0)&&(t="/"===t.charAt(1)?e.protocol+t:e.host+t),/^(https?|wss?):\/\//.test(t)||(i("protocol-less url %s",t),t="undefined"!=typeof e?e.protocol+"//"+t:"https://"+t),i("parse %s",t),o=r(t)),o.port||(/^(http|ws)$/.test(o.protocol)?o.port="80":/^(http|ws)s$/.test(o.protocol)&&(o.port="443")),o.path=o.path||"/";var s=o.host.indexOf(":")!==-1,a=s?"["+o.host+"]":o.host;return o.id=o.protocol+"://"+a+":"+o.port,o.href=o.protocol+"://"+a+(e&&e.port===o.port?"":":"+o.port),o}var r=t(35),i=t(12)("socket.io-client:url");e.exports=o}).call(this,"undefined"!=typeof global?global:"undefined"!=typeof self?self:"undefined"!=typeof window?window:{})},{12:12,35:35}],42:[function(t,e,n){(function(e){function o(t,e){if(!t)return t;if(s(t)){var n={_placeholder:!0,num:e.length};return e.push(t),n}if(i(t)){for(var r=new Array(t.length),a=0;a<t.length;a++)r[a]=o(t[a],e);return r}if("object"==typeof t&&!(t instanceof Date)){var r={};for(var l in t)r[l]=o(t[l],e);return r}return t}function r(t,e){if(!t)return t;if(t&&t._placeholder)return e[t.num];if(i(t))for(var n=0;n<t.length;n++)t[n]=r(t[n],e);else if("object"==typeof t)for(var o in t)t[o]=r(t[o],e);return t}var i=t(45),s=t(44),a=Object.prototype.toString,l="function"==typeof e.Blob||"[object BlobConstructor]"===a.call(e.Blob),u="function"==typeof e.File||"[object FileConstructor]"===a.call(e.File);n.deconstructPacket=function(t){var e=[],n=t.data,r=t;return r.data=o(n,e),r.attachments=e.length,{packet:r,buffers:e}},n.reconstructPacket=function(t,e){return t.data=r(t.data,e),t.attachments=void 0,t},n.removeBlobs=function(t,e){function n(t,a,c){if(!t)return t;if(l&&t instanceof Blob||u&&t instanceof File){o++;var d=new FileReader;d.onload=function(){c?c[a]=this.result:r=this.result,--o||e(r)},d.readAsArrayBuffer(t)}else if(i(t))for(var h=0;h<t.length;h++)n(t[h],h,t);else if("object"==typeof t&&!s(t))for(var p in t)n(t[p],p,t)}var o=0,r=t;n(r),o||e(r)}}).call(this,"undefined"!=typeof global?global:"undefined"!=typeof self?self:"undefined"!=typeof window?window:{})},{44:44,45:45}],43:[function(t,e,n){function o(){}function r(t){var e=""+t.type;if(n.BINARY_EVENT!==t.type&&n.BINARY_ACK!==t.type||(e+=t.attachments+"-"),t.nsp&&"/"!==t.nsp&&(e+=t.nsp+","),null!=t.id&&(e+=t.id),null!=t.data){var o=i(t.data);if(o===!1)return g;e+=o}return h("encoded %j as %s",t,e),e}function i(t){try{return JSON.stringify(t)}catch(e){return!1}}function s(t,e){function n(t){var n=f.deconstructPacket(t),o=r(n.packet),i=n.buffers;i.unshift(o),e(i)}f.removeBlobs(t,n)}function a(){this.reconstructor=null}function l(t){var e=0,o={type:Number(t.charAt(0))};if(null==n.types[o.type])return d("unknown packet type "+o.type);if(n.BINARY_EVENT===o.type||n.BINARY_ACK===o.type){for(var r="";"-"!==t.charAt(++e)&&(r+=t.charAt(e),e!=t.length););if(r!=Number(r)||"-"!==t.charAt(e))throw new Error("Illegal attachments");o.attachments=Number(r)}if("/"===t.charAt(e+1))for(o.nsp="";++e;){var i=t.charAt(e);if(","===i)break;if(o.nsp+=i,e===t.length)break}else o.nsp="/";var s=t.charAt(e+1);if(""!==s&&Number(s)==s){for(o.id="";++e;){var i=t.charAt(e);if(null==i||Number(i)!=i){--e;break}if(o.id+=t.charAt(e),e===t.length)break}o.id=Number(o.id)}if(t.charAt(++e)){var a=u(t.substr(e)),l=a!==!1&&(o.type===n.ERROR||m(a));if(!l)return d("invalid payload");o.data=a}return h("decoded %s as %j",t,o),o}function u(t){try{return JSON.parse(t)}catch(e){return!1}}function c(t){this.reconPack=t,this.buffers=[]}function d(t){return{type:n.ERROR,data:"parser error: "+t}}var h=t(12)("socket.io-parser"),p=t(10),f=t(42),m=t(45),y=t(44);n.protocol=4,n.types=["CONNECT","DISCONNECT","EVENT","ACK","ERROR","BINARY_EVENT","BINARY_ACK"],n.CONNECT=0,n.DISCONNECT=1,n.EVENT=2,n.ACK=3,n.ERROR=4,n.BINARY_EVENT=5,n.BINARY_ACK=6,n.Encoder=o,n.Decoder=a;var g=n.ERROR+'"encode error"';o.prototype.encode=function(t,e){if(h("encoding packet %j",t),n.BINARY_EVENT===t.type||n.BINARY_ACK===t.type)s(t,e);else{var o=r(t);e([o])}},p(a.prototype),a.prototype.add=function(t){var e;if("string"==typeof t)e=l(t),n.BINARY_EVENT===e.type||n.BINARY_ACK===e.type?(this.reconstructor=new c(e),0===this.reconstructor.reconPack.attachments&&this.emit("decoded",e)):this.emit("decoded",e);else{if(!y(t)&&!t.base64)throw new Error("Unknown type: "+t);if(!this.reconstructor)throw new Error("got binary data when not reconstructing a packet");e=this.reconstructor.takeBinaryData(t),e&&(this.reconstructor=null,this.emit("decoded",e))}},a.prototype.destroy=function(){this.reconstructor&&this.reconstructor.finishedReconstruction()},c.prototype.takeBinaryData=function(t){if(this.buffers.push(t),this.buffers.length===this.reconPack.attachments){var e=f.reconstructPacket(this.reconPack,this.buffers);return this.finishedReconstruction(),e}return null},c.prototype.finishedReconstruction=function(){this.reconPack=null,this.buffers=[]}},{10:10,12:12,42:42,44:44,45:45}],44:[function(t,e,n){(function(t){function n(e){return o&&t.Buffer.isBuffer(e)||r&&(e instanceof t.ArrayBuffer||i(e))}e.exports=n;var o="function"==typeof t.Buffer&&"function"==typeof t.Buffer.isBuffer,r="function"==typeof t.ArrayBuffer,i=function(){return r&&"function"==typeof t.ArrayBuffer.isView?t.ArrayBuffer.isView:function(e){return e.buffer instanceof t.ArrayBuffer}}()}).call(this,"undefined"!=typeof global?global:"undefined"!=typeof self?self:"undefined"!=typeof window?window:{})},{}],45:[function(t,e,n){arguments[4][27][0].apply(n,arguments)},{27:27}],46:[function(t,e,n){function o(t,e){var n=[];e=e||0;for(var o=e||0;o<t.length;o++)n[o-e]=t[o];return n}e.exports=o},{}],47:[function(t,e,n){(function(){function t(t){function e(e,n,o,r,i,s){for(;i>=0&&i<s;i+=t){var a=r?r[i]:i;o=n(o,e[a],a,e)}return o}return function(n,o,r,i){o=b(o,i,4);var s=!T(n)&&w.keys(n),a=(s||n).length,l=t>0?0:a-1;return arguments.length<3&&(r=n[s?s[l]:l],l+=t),e(n,o,r,s,l,a)}}function o(t){return function(e,n,o){n=A(n,o);for(var r=H(e),i=t>0?0:r-1;i>=0&&i<r;i+=t)if(n(e[i],i,e))return i;return-1}}function r(t,e,n){return function(o,r,i){var s=0,a=H(o);if("number"==typeof i)t>0?s=i>=0?i:Math.max(i+a,s):a=i>=0?Math.min(i+1,a):i+a+1;else if(n&&i&&a)return i=n(o,r),o[i]===r?i:-1;if(r!==r)return i=e(h.call(o,s,a),w.isNaN),i>=0?i+s:-1;for(i=t>0?s:a-1;i>=0&&i<a;i+=t)if(o[i]===r)return i;return-1}}function i(t,e){var n=O.length,o=t.constructor,r=w.isFunction(o)&&o.prototype||u,i="constructor";for(w.has(t,i)&&!w.contains(e,i)&&e.push(i);n--;)i=O[n],i in t&&t[i]!==r[i]&&!w.contains(e,i)&&e.push(i)}var s=this,a=s._,l=Array.prototype,u=Object.prototype,c=Function.prototype,d=l.push,h=l.slice,p=u.toString,f=u.hasOwnProperty,m=Array.isArray,y=Object.keys,g=c.bind,v=Object.create,C=function(){},w=function(t){return t instanceof w?t:this instanceof w?void(this._wrapped=t):new w(t)};"undefined"!=typeof n?("undefined"!=typeof e&&e.exports&&(n=e.exports=w),n._=w):s._=w,w.VERSION="1.8.3";var b=function(t,e,n){if(void 0===e)return t;switch(null==n?3:n){case 1:return function(n){return t.call(e,n)};case 2:return function(n,o){return t.call(e,n,o)};case 3:return function(n,o,r){return t.call(e,n,o,r)};case 4:return function(n,o,r,i){return t.call(e,n,o,r,i)}}return function(){return t.apply(e,arguments)}},A=function(t,e,n){return null==t?w.identity:w.isFunction(t)?b(t,e,n):w.isObject(t)?w.matcher(t):w.property(t)};w.iteratee=function(t,e){return A(t,e,1/0)};var _=function(t,e){return function(n){var o=arguments.length;if(o<2||null==n)return n;for(var r=1;r<o;r++)for(var i=arguments[r],s=t(i),a=s.length,l=0;l<a;l++){var u=s[l];e&&void 0!==n[u]||(n[u]=i[u])}return n}},E=function(t){if(!w.isObject(t))return{};if(v)return v(t);C.prototype=t;var e=new C;return C.prototype=null,e},k=function(t){return function(e){return null==e?void 0:e[t]}},x=Math.pow(2,53)-1,H=k("length"),T=function(t){var e=H(t);return"number"==typeof e&&e>=0&&e<=x};w.each=w.forEach=function(t,e,n){e=b(e,n);var o,r;if(T(t))for(o=0,r=t.length;o<r;o++)e(t[o],o,t);else{var i=w.keys(t);for(o=0,r=i.length;o<r;o++)e(t[i[o]],i[o],t)}return t},w.map=w.collect=function(t,e,n){e=A(e,n);for(var o=!T(t)&&w.keys(t),r=(o||t).length,i=Array(r),s=0;s<r;s++){var a=o?o[s]:s;i[s]=e(t[a],a,t)}return i},w.reduce=w.foldl=w.inject=t(1),w.reduceRight=w.foldr=t(-1),w.find=w.detect=function(t,e,n){var o;if(o=T(t)?w.findIndex(t,e,n):w.findKey(t,e,n),void 0!==o&&o!==-1)return t[o]},w.filter=w.select=function(t,e,n){var o=[];return e=A(e,n),w.each(t,function(t,n,r){e(t,n,r)&&o.push(t)}),o},w.reject=function(t,e,n){return w.filter(t,w.negate(A(e)),n)},w.every=w.all=function(t,e,n){e=A(e,n);for(var o=!T(t)&&w.keys(t),r=(o||t).length,i=0;i<r;i++){var s=o?o[i]:i;if(!e(t[s],s,t))return!1}return!0},w.some=w.any=function(t,e,n){e=A(e,n);for(var o=!T(t)&&w.keys(t),r=(o||t).length,i=0;i<r;i++){var s=o?o[i]:i;if(e(t[s],s,t))return!0}return!1},w.contains=w.includes=w.include=function(t,e,n,o){return T(t)||(t=w.values(t)),("number"!=typeof n||o)&&(n=0),w.indexOf(t,e,n)>=0},w.invoke=function(t,e){var n=h.call(arguments,2),o=w.isFunction(e);return w.map(t,function(t){var r=o?e:t[e];return null==r?r:r.apply(t,n)})},w.pluck=function(t,e){return w.map(t,w.property(e))},w.where=function(t,e){return w.filter(t,w.matcher(e))},w.findWhere=function(t,e){return w.find(t,w.matcher(e))},w.max=function(t,e,n){var o,r,i=-(1/0),s=-(1/0);if(null==e&&null!=t){t=T(t)?t:w.values(t);for(var a=0,l=t.length;a<l;a++)o=t[a],o>i&&(i=o)}else e=A(e,n),w.each(t,function(t,n,o){r=e(t,n,o),(r>s||r===-(1/0)&&i===-(1/0))&&(i=t,s=r)});return i},w.min=function(t,e,n){var o,r,i=1/0,s=1/0;if(null==e&&null!=t){t=T(t)?t:w.values(t);for(var a=0,l=t.length;a<l;a++)o=t[a],o<i&&(i=o)}else e=A(e,n),w.each(t,function(t,n,o){r=e(t,n,o),(r<s||r===1/0&&i===1/0)&&(i=t,s=r)});return i},w.shuffle=function(t){for(var e,n=T(t)?t:w.values(t),o=n.length,r=Array(o),i=0;i<o;i++)e=w.random(0,i),e!==i&&(r[i]=r[e]),r[e]=n[i];return r},w.sample=function(t,e,n){return null==e||n?(T(t)||(t=w.values(t)),t[w.random(t.length-1)]):w.shuffle(t).slice(0,Math.max(0,e))},w.sortBy=function(t,e,n){return e=A(e,n),w.pluck(w.map(t,function(t,n,o){return{value:t,index:n,criteria:e(t,n,o)}}).sort(function(t,e){var n=t.criteria,o=e.criteria;if(n!==o){if(n>o||void 0===n)return 1;if(n<o||void 0===o)return-1}return t.index-e.index}),"value")};var S=function(t){return function(e,n,o){var r={};return n=A(n,o),w.each(e,function(o,i){var s=n(o,i,e);t(r,o,s)}),r}};w.groupBy=S(function(t,e,n){w.has(t,n)?t[n].push(e):t[n]=[e]}),w.indexBy=S(function(t,e,n){t[n]=e}),w.countBy=S(function(t,e,n){w.has(t,n)?t[n]++:t[n]=1}),w.toArray=function(t){return t?w.isArray(t)?h.call(t):T(t)?w.map(t,w.identity):w.values(t):[]},w.size=function(t){return null==t?0:T(t)?t.length:w.keys(t).length},w.partition=function(t,e,n){e=A(e,n);var o=[],r=[];return w.each(t,function(t,n,i){(e(t,n,i)?o:r).push(t)}),[o,r]},w.first=w.head=w.take=function(t,e,n){if(null!=t)return null==e||n?t[0]:w.initial(t,t.length-e)},w.initial=function(t,e,n){return h.call(t,0,Math.max(0,t.length-(null==e||n?1:e)))},w.last=function(t,e,n){if(null!=t)return null==e||n?t[t.length-1]:w.rest(t,Math.max(0,t.length-e))},w.rest=w.tail=w.drop=function(t,e,n){return h.call(t,null==e||n?1:e)},w.compact=function(t){return w.filter(t,w.identity)};var D=function(t,e,n,o){for(var r=[],i=0,s=o||0,a=H(t);s<a;s++){var l=t[s];if(T(l)&&(w.isArray(l)||w.isArguments(l))){e||(l=D(l,e,n));var u=0,c=l.length;for(r.length+=c;u<c;)r[i++]=l[u++]}else n||(r[i++]=l)}return r};w.flatten=function(t,e){return D(t,e,!1)},w.without=function(t){return w.difference(t,h.call(arguments,1))},w.uniq=w.unique=function(t,e,n,o){w.isBoolean(e)||(o=n,n=e,e=!1),null!=n&&(n=A(n,o));for(var r=[],i=[],s=0,a=H(t);s<a;s++){var l=t[s],u=n?n(l,s,t):l;e?(s&&i===u||r.push(l),i=u):n?w.contains(i,u)||(i.push(u),
r.push(l)):w.contains(r,l)||r.push(l)}return r},w.union=function(){return w.uniq(D(arguments,!0,!0))},w.intersection=function(t){for(var e=[],n=arguments.length,o=0,r=H(t);o<r;o++){var i=t[o];if(!w.contains(e,i)){for(var s=1;s<n&&w.contains(arguments[s],i);s++);s===n&&e.push(i)}}return e},w.difference=function(t){var e=D(arguments,!0,!0,1);return w.filter(t,function(t){return!w.contains(e,t)})},w.zip=function(){return w.unzip(arguments)},w.unzip=function(t){for(var e=t&&w.max(t,H).length||0,n=Array(e),o=0;o<e;o++)n[o]=w.pluck(t,o);return n},w.object=function(t,e){for(var n={},o=0,r=H(t);o<r;o++)e?n[t[o]]=e[o]:n[t[o][0]]=t[o][1];return n},w.findIndex=o(1),w.findLastIndex=o(-1),w.sortedIndex=function(t,e,n,o){n=A(n,o,1);for(var r=n(e),i=0,s=H(t);i<s;){var a=Math.floor((i+s)/2);n(t[a])<r?i=a+1:s=a}return i},w.indexOf=r(1,w.findIndex,w.sortedIndex),w.lastIndexOf=r(-1,w.findLastIndex),w.range=function(t,e,n){null==e&&(e=t||0,t=0),n=n||1;for(var o=Math.max(Math.ceil((e-t)/n),0),r=Array(o),i=0;i<o;i++,t+=n)r[i]=t;return r};var P=function(t,e,n,o,r){if(!(o instanceof e))return t.apply(n,r);var i=E(t.prototype),s=t.apply(i,r);return w.isObject(s)?s:i};w.bind=function(t,e){if(g&&t.bind===g)return g.apply(t,h.call(arguments,1));if(!w.isFunction(t))throw new TypeError("Bind must be called on a function");var n=h.call(arguments,2),o=function(){return P(t,o,e,this,n.concat(h.call(arguments)))};return o},w.partial=function(t){var e=h.call(arguments,1),n=function(){for(var o=0,r=e.length,i=Array(r),s=0;s<r;s++)i[s]=e[s]===w?arguments[o++]:e[s];for(;o<arguments.length;)i.push(arguments[o++]);return P(t,n,this,this,i)};return n},w.bindAll=function(t){var e,n,o=arguments.length;if(o<=1)throw new Error("bindAll must be passed function names");for(e=1;e<o;e++)n=arguments[e],t[n]=w.bind(t[n],t);return t},w.memoize=function(t,e){var n=function(o){var r=n.cache,i=""+(e?e.apply(this,arguments):o);return w.has(r,i)||(r[i]=t.apply(this,arguments)),r[i]};return n.cache={},n},w.delay=function(t,e){var n=h.call(arguments,2);return setTimeout(function(){return t.apply(null,n)},e)},w.defer=w.partial(w.delay,w,1),w.throttle=function(t,e,n){var o,r,i,s=null,a=0;n||(n={});var l=function(){a=n.leading===!1?0:w.now(),s=null,i=t.apply(o,r),s||(o=r=null)};return function(){var u=w.now();a||n.leading!==!1||(a=u);var c=e-(u-a);return o=this,r=arguments,c<=0||c>e?(s&&(clearTimeout(s),s=null),a=u,i=t.apply(o,r),s||(o=r=null)):s||n.trailing===!1||(s=setTimeout(l,c)),i}},w.debounce=function(t,e,n){var o,r,i,s,a,l=function(){var u=w.now()-s;u<e&&u>=0?o=setTimeout(l,e-u):(o=null,n||(a=t.apply(i,r),o||(i=r=null)))};return function(){i=this,r=arguments,s=w.now();var u=n&&!o;return o||(o=setTimeout(l,e)),u&&(a=t.apply(i,r),i=r=null),a}},w.wrap=function(t,e){return w.partial(e,t)},w.negate=function(t){return function(){return!t.apply(this,arguments)}},w.compose=function(){var t=arguments,e=t.length-1;return function(){for(var n=e,o=t[e].apply(this,arguments);n--;)o=t[n].call(this,o);return o}},w.after=function(t,e){return function(){if(--t<1)return e.apply(this,arguments)}},w.before=function(t,e){var n;return function(){return--t>0&&(n=e.apply(this,arguments)),t<=1&&(e=null),n}},w.once=w.partial(w.before,2);var M=!{toString:null}.propertyIsEnumerable("toString"),O=["valueOf","isPrototypeOf","toString","propertyIsEnumerable","hasOwnProperty","toLocaleString"];w.keys=function(t){if(!w.isObject(t))return[];if(y)return y(t);var e=[];for(var n in t)w.has(t,n)&&e.push(n);return M&&i(t,e),e},w.allKeys=function(t){if(!w.isObject(t))return[];var e=[];for(var n in t)e.push(n);return M&&i(t,e),e},w.values=function(t){for(var e=w.keys(t),n=e.length,o=Array(n),r=0;r<n;r++)o[r]=t[e[r]];return o},w.mapObject=function(t,e,n){e=A(e,n);for(var o,r=w.keys(t),i=r.length,s={},a=0;a<i;a++)o=r[a],s[o]=e(t[o],o,t);return s},w.pairs=function(t){for(var e=w.keys(t),n=e.length,o=Array(n),r=0;r<n;r++)o[r]=[e[r],t[e[r]]];return o},w.invert=function(t){for(var e={},n=w.keys(t),o=0,r=n.length;o<r;o++)e[t[n[o]]]=n[o];return e},w.functions=w.methods=function(t){var e=[];for(var n in t)w.isFunction(t[n])&&e.push(n);return e.sort()},w.extend=_(w.allKeys),w.extendOwn=w.assign=_(w.keys),w.findKey=function(t,e,n){e=A(e,n);for(var o,r=w.keys(t),i=0,s=r.length;i<s;i++)if(o=r[i],e(t[o],o,t))return o},w.pick=function(t,e,n){var o,r,i={},s=t;if(null==s)return i;w.isFunction(e)?(r=w.allKeys(s),o=b(e,n)):(r=D(arguments,!1,!1,1),o=function(t,e,n){return e in n},s=Object(s));for(var a=0,l=r.length;a<l;a++){var u=r[a],c=s[u];o(c,u,s)&&(i[u]=c)}return i},w.omit=function(t,e,n){if(w.isFunction(e))e=w.negate(e);else{var o=w.map(D(arguments,!1,!1,1),String);e=function(t,e){return!w.contains(o,e)}}return w.pick(t,e,n)},w.defaults=_(w.allKeys,!0),w.create=function(t,e){var n=E(t);return e&&w.extendOwn(n,e),n},w.clone=function(t){return w.isObject(t)?w.isArray(t)?t.slice():w.extend({},t):t},w.tap=function(t,e){return e(t),t},w.isMatch=function(t,e){var n=w.keys(e),o=n.length;if(null==t)return!o;for(var r=Object(t),i=0;i<o;i++){var s=n[i];if(e[s]!==r[s]||!(s in r))return!1}return!0};var j=function(t,e,n,o){if(t===e)return 0!==t||1/t===1/e;if(null==t||null==e)return t===e;t instanceof w&&(t=t._wrapped),e instanceof w&&(e=e._wrapped);var r=p.call(t);if(r!==p.call(e))return!1;switch(r){case"[object RegExp]":case"[object String]":return""+t==""+e;case"[object Number]":return+t!==+t?+e!==+e:0===+t?1/+t===1/e:+t===+e;case"[object Date]":case"[object Boolean]":return+t===+e}var i="[object Array]"===r;if(!i){if("object"!=typeof t||"object"!=typeof e)return!1;var s=t.constructor,a=e.constructor;if(s!==a&&!(w.isFunction(s)&&s instanceof s&&w.isFunction(a)&&a instanceof a)&&"constructor"in t&&"constructor"in e)return!1}n=n||[],o=o||[];for(var l=n.length;l--;)if(n[l]===t)return o[l]===e;if(n.push(t),o.push(e),i){if(l=t.length,l!==e.length)return!1;for(;l--;)if(!j(t[l],e[l],n,o))return!1}else{var u,c=w.keys(t);if(l=c.length,w.keys(e).length!==l)return!1;for(;l--;)if(u=c[l],!w.has(e,u)||!j(t[u],e[u],n,o))return!1}return n.pop(),o.pop(),!0};w.isEqual=function(t,e){return j(t,e)},w.isEmpty=function(t){return null==t||(T(t)&&(w.isArray(t)||w.isString(t)||w.isArguments(t))?0===t.length:0===w.keys(t).length)},w.isElement=function(t){return!(!t||1!==t.nodeType)},w.isArray=m||function(t){return"[object Array]"===p.call(t)},w.isObject=function(t){var e=typeof t;return"function"===e||"object"===e&&!!t},w.each(["Arguments","Function","String","Number","Date","RegExp","Error"],function(t){w["is"+t]=function(e){return p.call(e)==="[object "+t+"]"}}),w.isArguments(arguments)||(w.isArguments=function(t){return w.has(t,"callee")}),"function"!=typeof/./&&"object"!=typeof Int8Array&&(w.isFunction=function(t){return"function"==typeof t||!1}),w.isFinite=function(t){return isFinite(t)&&!isNaN(parseFloat(t))},w.isNaN=function(t){return w.isNumber(t)&&t!==+t},w.isBoolean=function(t){return t===!0||t===!1||"[object Boolean]"===p.call(t)},w.isNull=function(t){return null===t},w.isUndefined=function(t){return void 0===t},w.has=function(t,e){return null!=t&&f.call(t,e)},w.noConflict=function(){return s._=a,this},w.identity=function(t){return t},w.constant=function(t){return function(){return t}},w.noop=function(){},w.property=k,w.propertyOf=function(t){return null==t?function(){}:function(e){return t[e]}},w.matcher=w.matches=function(t){return t=w.extendOwn({},t),function(e){return w.isMatch(e,t)}},w.times=function(t,e,n){var o=Array(Math.max(0,t));e=b(e,n,1);for(var r=0;r<t;r++)o[r]=e(r);return o},w.random=function(t,e){return null==e&&(e=t,t=0),t+Math.floor(Math.random()*(e-t+1))},w.now=Date.now||function(){return(new Date).getTime()};var R={"&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;","'":"&#x27;","`":"&#x60;"},N=w.invert(R),U=function(t){var e=function(e){return t[e]},n="(?:"+w.keys(t).join("|")+")",o=RegExp(n),r=RegExp(n,"g");return function(t){return t=null==t?"":""+t,o.test(t)?t.replace(r,e):t}};w.escape=U(R),w.unescape=U(N),w.result=function(t,e,n){var o=null==t?void 0:t[e];return void 0===o&&(o=n),w.isFunction(o)?o.call(t):o};var G=0;w.uniqueId=function(t){var e=++G+"";return t?t+e:e},w.templateSettings={evaluate:/<%([\s\S]+?)%>/g,interpolate:/<%=([\s\S]+?)%>/g,escape:/<%-([\s\S]+?)%>/g};var Y=/(.)^/,F={"'":"'","\\":"\\","\r":"r","\n":"n","\u2028":"u2028","\u2029":"u2029"},L=/\\|'|\r|\n|\u2028|\u2029/g,I=function(t){return"\\"+F[t]};w.template=function(t,e,n){!e&&n&&(e=n),e=w.defaults({},e,w.templateSettings);var o=RegExp([(e.escape||Y).source,(e.interpolate||Y).source,(e.evaluate||Y).source].join("|")+"|$","g"),r=0,i="__p+='";t.replace(o,function(e,n,o,s,a){return i+=t.slice(r,a).replace(L,I),r=a+e.length,n?i+="'+\n((__t=("+n+"))==null?'':_.escape(__t))+\n'":o?i+="'+\n((__t=("+o+"))==null?'':__t)+\n'":s&&(i+="';\n"+s+"\n__p+='"),e}),i+="';\n",e.variable||(i="with(obj||{}){\n"+i+"}\n"),i="var __t,__p='',__j=Array.prototype.join,print=function(){__p+=__j.call(arguments,'');};\n"+i+"return __p;\n";try{var s=new Function(e.variable||"obj","_",i)}catch(a){throw a.source=i,a}var l=function(t){return s.call(this,t,w)},u=e.variable||"obj";return l.source="function("+u+"){\n"+i+"}",l},w.chain=function(t){var e=w(t);return e._chain=!0,e};var B=function(t,e){return t._chain?w(e).chain():e};w.mixin=function(t){w.each(w.functions(t),function(e){var n=w[e]=t[e];w.prototype[e]=function(){var t=[this._wrapped];return d.apply(t,arguments),B(this,n.apply(w,t))}})},w.mixin(w),w.each(["pop","push","reverse","shift","sort","splice","unshift"],function(t){var e=l[t];w.prototype[t]=function(){var n=this._wrapped;return e.apply(n,arguments),"shift"!==t&&"splice"!==t||0!==n.length||delete n[0],B(this,n)}}),w.each(["concat","join","slice"],function(t){var e=l[t];w.prototype[t]=function(){return B(this,e.apply(this._wrapped,arguments))}}),w.prototype.value=function(){return this._wrapped},w.prototype.valueOf=w.prototype.toJSON=w.prototype.value,w.prototype.toString=function(){return""+this._wrapped},"function"==typeof define&&define.amd&&define("underscore",[],function(){return w})}).call(this)},{}],48:[function(t,e,n){"use strict";function o(t){var e="";do e=a[t%l]+e,t=Math.floor(t/l);while(t>0);return e}function r(t){var e=0;for(d=0;d<t.length;d++)e=e*l+u[t.charAt(d)];return e}function i(){var t=o(+new Date);return t!==s?(c=0,s=t):t+"."+o(c++)}for(var s,a="0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz-_".split(""),l=64,u={},c=0,d=0;d<l;d++)u[a[d]]=d;i.encode=o,i.decode=r,e.exports=i},{}],49:[function(t,e,n){e.exports={NODE_ENV:"production",TEST:!1,port:8443,host:"https://coposoftware.com",db:{name:"tuproyecto",host:"172.31.44.90",username:"tuproyecto",password:"mongoTupr0y3ct0"},redis:{port:6379,host:"172.31.44.90"},session:{secret:"TuProyecto",key:"tp"},cookie:{secret:"TuProyecto"},secure:!1,loginsecure:!1,key:"",cert:"",sentry:"dsn",assetsPath:"/resources/assets",publicPath:"/public",relativePath:"../",BASE_PATHNAME:"/plataforma/public"}},{}],50:[function(t,e,n){(function(o){"use strict";var r="function"==typeof Symbol&&"symbol"==typeof Symbol.iterator?function(t){return typeof t}:function(t){return t&&"function"==typeof Symbol&&t.constructor===Symbol&&t!==Symbol.prototype?"symbol":typeof t};window.app||(window.app={}),window.app||(window.app={}),function(i){"function"==typeof define&&define.amd?define(["jquery","underscore","backbone"],i):"object"===("undefined"==typeof e?"undefined":r(e))&&e.exports?n=e.exports=i("undefined"!=typeof window?window.jQuery:"undefined"!=typeof o?o.jQuery:null,t(47),t(4)):i(jQuery,window._,window.Backbone)}(function(t,e,n){return window.app.NotificationList=n.PageableCollection.extend({mode:"server",modelId:function(t){return t._id},url:function(){return window.Misc.urlFull(Route.route("notificaciones.index"))},model:app.NotificationModel,state:{firstPage:0,pageSize:15},queryParams:{totalPages:null,totalRecords:null,pageSize:"limit",currentPage:null,offset:function(){return this.state.currentPage*this.state.pageSize}},_makeFullCollection:function(t,o){var r,i,s,a=["url","model","sync","comparator","modelId"],l=this.constructor.prototype,u={};for(r=0,i=a.length;r<i;r++)s=a[r],e.isUndefined(l[s])||(u[s]=l[s]);var c=new(n.Collection.extend(u))(t,o);for(r=0,i=a.length;r<i;r++)this[s=a[r]]!==l[s]&&(c[s]=this[s]);return c},initialize:function(){},parseState:function(t,e,n,o){return{totalRecords:t.total_entries}},parseRecords:function(t){return t.items}}),window.app.NotificationList})}).call(this,"undefined"!=typeof global?global:"undefined"!=typeof self?self:"undefined"!=typeof window?window:{})},{4:4,47:47}],51:[function(t,e,n){"use strict";var o="function"==typeof Symbol&&"symbol"==typeof Symbol.iterator?function(t){return typeof t}:function(t){return t&&"function"==typeof Symbol&&t.constructor===Symbol&&t!==Symbol.prototype?"symbol":typeof t};(function(){var t=function(){var t={absolute:!1,rootUrl:"http://localhost",routes:[{host:null,methods:["GET","HEAD"],uri:"language/{lang}",name:"language",action:"AppHttpControllersAuthController@language"},{host:null,methods:["GET","HEAD"],uri:"password/email",name:null,action:"AppHttpControllersAuthPasswordController@getEmail"},{host:null,methods:["POST"],uri:"password/email",name:null,action:"AppHttpControllersAuthPasswordController@postEmail"},{host:null,methods:["GET","HEAD"],uri:"password/reset/{token}",name:null,action:"AppHttpControllersAuthPasswordController@getReset"},{host:null,methods:["POST"],uri:"password/reset",name:null,action:"AppHttpControllersAuthPasswordController@postReset"},{host:null,methods:["GET","HEAD"],uri:"auth/exist",name:"auth.valid.exist",action:"AppHttpControllersAuthController@validateEmail"},{host:null,methods:["POST"],uri:"auth/login",name:"auth.login",action:"AppHttpControllersAuthAuthController@postLogin"},{host:null,methods:["GET","HEAD"],uri:"auth/twitter",name:"auth.twitter",action:"AppHttpControllersAuthController@loginTwitter"},{host:null,methods:["POST"],uri:"auth/social",name:"auth.social",action:"AppHttpControllersAuthController@LoginSocial"},{host:null,methods:["GET","HEAD"],uri:"login",name:"login",action:"AppHttpControllersAuthAuthController@getLogin"},{host:null,methods:["GET","HEAD"],uri:"register",name:"register",action:"AppHttpControllersAuthController@register"},{host:null,methods:["GET","HEAD"],uri:"/",name:"home",action:"AppHttpControllersHomeController@index"},{host:null,methods:["GET","HEAD"],uri:"logout",name:"logout",action:"AppHttpControllersAuthAuthController@getLogout"},{host:null,methods:["GET","HEAD"],uri:"comunidad/canalusuario",name:"comunidad.canalusuario.index",action:"AppHttpControllersCanalUsuarioController@index"},{host:null,methods:["POST"],uri:"comunidad/canalusuario",name:"comunidad.canalusuario.store",action:"AppHttpControllersCanalUsuarioController@store"},{host:null,methods:["PUT"],uri:"comunidad/canalusuario/{canalusuario}",name:"comunidad.canalusuario.update",action:"AppHttpControllersCanalUsuarioController@update"},{host:null,methods:["PATCH"],uri:"comunidad/canalusuario/{canalusuario}",name:null,action:"AppHttpControllersCanalUsuarioController@update"},{host:null,methods:["GET","HEAD"],uri:"comunidad/{canal}/create",name:"comunidad.create",action:"AppHttpControllersMuroController@index"},{host:null,methods:["GET","HEAD"],uri:"comunidad",name:"comunidad.index",action:"AppHttpControllersMuroController@index"},{host:null,methods:["POST"],uri:"comunidad",name:"comunidad.store",action:"AppHttpControllersMuroController@store"},{host:null,methods:["GET","HEAD"],uri:"comunidad/{comunidad}",name:"comunidad.show",action:"AppHttpControllersMuroController@show"},{host:null,methods:["PUT"],uri:"comunidad/{comunidad}",name:"comunidad.update",action:"AppHttpControllersMuroController@update"},{host:null,methods:["PATCH"],uri:"comunidad/{comunidad}",name:null,action:"AppHttpControllersMuroController@update"},{host:null,methods:["DELETE"],uri:"comunidad/{comunidad}",name:"comunidad.destroy",action:"AppHttpControllersMuroController@destroy"},{host:null,methods:["GET","HEAD"],uri:"mentoria/preguntas/discusion",name:"mentoria.preguntas.discusion.index",action:"AppHttpControllersDiscusionAsesoriaController@index"},{host:null,methods:["POST"],uri:"mentoria/preguntas/discusion",name:"mentoria.preguntas.discusion.store",action:"AppHttpControllersDiscusionAsesoriaController@store"},{host:null,methods:["DELETE"],uri:"mentoria/preguntas/discusion/{discusion}",name:"mentoria.preguntas.discusion.destroy",action:"AppHttpControllersDiscusionAsesoriaController@destroy"},{host:null,methods:["GET","HEAD"],uri:"mentoria/preguntas/rechazar/{asesoria}",name:"mentoria.preguntas.rechazar",action:"AppHttpControllersAsesoriaController@destroy"},{host:null,methods:["GET","HEAD"],uri:"mentoria/preguntas/aceptar/{asesoria}",name:"mentoria.preguntas.aceptar",action:"AppHttpControllersAsesoriaController@aceptar"},{host:null,methods:["GET","HEAD"],uri:"mentoria/preguntas/evaluacion/mentor",name:"mentoria.preguntas.evaluacion.mentor.index",action:"AppHttpControllersEvaluacionAsesoriaController@index"},{host:null,methods:["POST"],uri:"mentoria/preguntas/evaluacion/mentor",name:"mentoria.preguntas.evaluacion.mentor.store",action:"AppHttpControllersEvaluacionAsesoriaController@store"},{host:null,methods:["GET","HEAD"],uri:"mentoria/preguntas/evaluacion/mentor/create/{user}",name:"mentoria.preguntas.evaluacion.mentor.create",action:"AppHttpControllersEvaluacionAsesoriaController@create"},{host:null,methods:["GET","HEAD"],uri:"mentoria/preguntas",name:"mentoria.preguntas.index",action:"AppHttpControllersAsesoriaController@index"},{host:null,methods:["POST"],uri:"mentoria/preguntas",name:"mentoria.preguntas.store",action:"AppHttpControllersAsesoriaController@store"},{host:null,methods:["GET","HEAD"],uri:"mentoria/preguntas/{preguntas}",name:"mentoria.preguntas.show",action:"AppHttpControllersAsesoriaController@show"},{host:null,methods:["GET","HEAD"],uri:"mentoria/mentores",name:"mentoria.mentores.index",action:"AppHttpControllersMentorController@index"},{host:null,methods:["GET","HEAD"],uri:"mentoria/mentores/create",name:"mentoria.mentores.create",action:"AppHttpControllersMentorController@create"},{host:null,methods:["POST"],uri:"mentoria/mentores",name:"mentoria.mentores.store",action:"AppHttpControllersMentorController@store"},{host:null,methods:["GET","HEAD"],uri:"mentoria/mentores/{mentores}",name:"mentoria.mentores.show",action:"AppHttpControllersMentorController@show"},{host:null,methods:["PUT"],uri:"mentoria/mentores/{mentores}",name:"mentoria.mentores.update",action:"AppHttpControllersMentorController@update"},{host:null,methods:["PATCH"],uri:"mentoria/mentores/{mentores}",name:null,action:"AppHttpControllersMentorController@update"},{host:null,methods:["GET","HEAD"],uri:"mentoria",name:"mentoria.index",action:"AppHttpControllersMentoriaController@index"},{host:null,methods:["POST"],uri:"file/temp",name:"file.temp",action:"AppHttpControllersFileController@temp"},{host:null,methods:["POST"],uri:"file/crop",name:"file.crop",action:"AppHttpControllersFileController@crop"},{host:null,methods:["POST"],uri:"file/upload",name:"file.upload",action:"AppHttpControllersFileController@upload"},{host:null,methods:["GET","HEAD"],uri:"usuario/economicos",name:"usuario.economicos.index",action:"AppHttpControllersSectorEconomicoPersonaController@index"},{host:null,methods:["PUT"],uri:"usuario/economicos/{economicos}",name:"usuario.economicos.update",action:"AppHttpControllersSectorEconomicoPersonaController@update"},{host:null,methods:["PATCH"],uri:"usuario/economicos/{economicos}",name:null,action:"AppHttpControllersSectorEconomicoPersonaController@update"},{host:null,methods:["DELETE"],uri:"usuario/economicos/{economicos}",name:"usuario.economicos.destroy",action:"AppHttpControllersSectorEconomicoPersonaController@destroy"},{host:null,methods:["GET","HEAD"],uri:"usuario/razones",name:"usuario.razones.index",action:"AppHttpControllersRazonRegistroUsuarioController@index"},{host:null,methods:["PUT"],uri:"usuario/razones/{razones}",name:"usuario.razones.update",action:"AppHttpControllersRazonRegistroUsuarioController@update"},{host:null,methods:["PATCH"],uri:"usuario/razones/{razones}",name:null,action:"AppHttpControllersRazonRegistroUsuarioController@update"},{host:null,methods:["DELETE"],uri:"usuario/razones/{razones}",name:"usuario.razones.destroy",action:"AppHttpControllersRazonRegistroUsuarioController@destroy"},{host:null,methods:["GET","HEAD"],uri:"usuario/especialidades",name:"usuario.especialidades.index",action:"AppHttpControllersEspecialidadUsuarioController@index"},{host:null,methods:["PUT"],uri:"usuario/especialidades/{especialidades}",name:"usuario.especialidades.update",action:"AppHttpControllersEspecialidadUsuarioController@update"},{host:null,methods:["PATCH"],uri:"usuario/especialidades/{especialidades}",name:null,action:"AppHttpControllersEspecialidadUsuarioController@update"},{host:null,methods:["DELETE"],uri:"usuario/especialidades/{especialidades}",name:"usuario.especialidades.destroy",action:"AppHttpControllersEspecialidadUsuarioController@destroy"},{host:null,methods:["GET","HEAD"],uri:"usuario/intereses",name:"usuario.intereses.index",action:"AppHttpControllersSectorInteresUsuarioController@index"},{host:null,methods:["PUT"],uri:"usuario/intereses/{intereses}",name:"usuario.intereses.update",action:"AppHttpControllersSectorInteresUsuarioController@update"},{host:null,methods:["PATCH"],uri:"usuario/intereses/{intereses}",name:null,action:"AppHttpControllersSectorInteresUsuarioController@update"},{host:null,methods:["DELETE"],uri:"usuario/intereses/{intereses}",name:"usuario.intereses.destroy",action:"AppHttpControllersSectorInteresUsuarioController@destroy"},{host:null,methods:["GET","HEAD"],uri:"usuario/educaciones",name:"usuario.educaciones.index",action:"AppHttpControllersNivelEducacionUsuarioController@index"},{host:null,methods:["POST"],uri:"usuario/educaciones",name:"usuario.educaciones.store",action:"AppHttpControllersNivelEducacionUsuarioController@store"},{host:null,methods:["DELETE"],uri:"usuario/educaciones/{educaciones}",name:"usuario.educaciones.destroy",action:"AppHttpControllersNivelEducacionUsuarioController@destroy"},{host:null,methods:["GET","HEAD"],uri:"usuario/redusuario",name:"usuario.redusuario.index",action:"AppHttpControllersRedUsuarioController@index"},{host:null,methods:["POST"],uri:"usuario/redusuario",name:"usuario.redusuario.store",action:"AppHttpControllersRedUsuarioController@store"},{host:null,methods:["GET","HEAD"],uri:"usuario/redusuario/{redusuario}",name:"usuario.redusuario.show",action:"AppHttpControllersRedUsuarioController@show"},{host:null,methods:["PUT"],uri:"usuario/redusuario/{redusuario}",name:"usuario.redusuario.update",action:"AppHttpControllersRedUsuarioController@update"},{host:null,methods:["PATCH"],uri:"usuario/redusuario/{redusuario}",name:null,action:"AppHttpControllersRedUsuarioController@update"},{host:null,methods:["GET","HEAD"],uri:"usuario/conceptos",name:"usuario.conceptos.index",action:"AppHttpControllersConceptoController@index"},{host:null,methods:["GET","HEAD"],uri:"usuario/discusion",name:"usuario.discusion.index",action:"AppHttpControllersDiscusionUsuarioController@index"},{host:null,methods:["POST"],uri:"usuario/discusion",name:"usuario.discusion.store",action:"AppHttpControllersDiscusionUsuarioController@store"},{host:null,methods:["DELETE"],uri:"usuario/discusion/{discusion}",name:"usuario.discusion.destroy",action:"AppHttpControllersDiscusionUsuarioController@destroy"},{host:null,methods:["GET","HEAD"],uri:"usuario/convocatorias",name:"usuario.convocatorias.index",action:"AppHttpControllersRegistroFaseUsuarioController@index"},{host:null,methods:["PATCH"],uri:"usuario/socialnetworks/{usuario}",name:"usuario.socialnetworks",action:"AppHttpControllersUsuarioController@socialNetworks"},{host:null,methods:["GET","HEAD"],uri:"usuario/auth",name:"usuario.auth",action:"AppHttpControllersUsuarioController@auth"},{host:null,methods:["GET","HEAD"],uri:"usuario/confirmdeactivation",name:"usuario.confirmdeactivation",action:"AppHttpControllersUsuarioController@confirmdeactivation"},{host:null,methods:["GET","HEAD"],uri:"usuario/usernameavailable",name:"usuario.usernameavailable",action:"AppHttpControllersUsuarioController@usernameAvailable"},{host:null,methods:["GET","HEAD"],uri:"usuario/valid",name:"usuario.valid.email",action:"AppHttpControllersUsuarioController@verifyEmail"},{host:null,methods:["GET","HEAD"],uri:"usuario/confirmacion/confirmar",name:"usuario.confirmacion.confirmar",action:"AppHttpControllersRedUsuarioController@confirm"},{host:null,methods:["POST"],uri:"usuario/confirmacion/correo",name:"usuario.confirmacion.email",action:"AppHttpControllersUsuarioController@sendMailConfirmation"},{host:null,methods:["GET","HEAD"],uri:"usuario/confirmacion/{email}",name:"usuario.confirmacion",action:"AppHttpControllersUsuarioController@confirmAccount"},{host:null,methods:["GET","HEAD"],uri:"usuario/equipo/confirmar",name:"usuario.equipo.confirmar",action:"AppHttpControllersGrupoUsuarioController@confirmar"},{host:null,methods:["GET","HEAD"],uri:"usuario/equipo",name:"usuario.equipo.index",action:"AppHttpControllersGrupoUsuarioController@index"},{host:null,methods:["POST"],uri:"usuario/equipo",name:"usuario.equipo.store",action:"AppHttpControllersGrupoUsuarioController@store"},{host:null,methods:["GET","HEAD"],uri:"usuario/equipo/{equipo}",name:"usuario.equipo.show",action:"AppHttpControllersGrupoUsuarioController@show"},{host:null,methods:["DELETE"],uri:"usuario/equipo/{equipo}",name:"usuario.equipo.destroy",action:"AppHttpControllersGrupoUsuarioController@destroy"},{host:null,methods:["GET","HEAD"],uri:"usuario/{nickname}",name:"usuario.nickname",action:"AppHttpControllersUsuarioController@showUrl"},{host:null,methods:["GET","HEAD"],uri:"usuario/{nickname}/{tab?}",name:"usuario.nickname.tab",action:"AppHttpControllersUsuarioController@showUrl"},{host:null,methods:["GET","HEAD"],uri:"usuario",name:"usuario.index",action:"AppHttpControllersUsuarioController@index"},{host:null,methods:["POST"],uri:"usuario",name:"usuario.store",action:"AppHttpControllersUsuarioController@store"},{host:null,methods:["PUT"],uri:"usuario/{usuario}",name:"usuario.update",action:"AppHttpControllersUsuarioController@update"},{host:null,methods:["PATCH"],uri:"usuario/{usuario}",name:null,action:"AppHttpControllersUsuarioController@update"},{host:null,methods:["DELETE"],uri:"usuario/{usuario}",name:"usuario.destroy",action:"AppHttpControllersUsuarioController@destroy"},{host:null,methods:["GET","HEAD"],uri:"deactivation",name:"usuario.deactivation",action:"AppHttpControllersUsuarioController@deactivation"},{host:null,methods:["GET","HEAD"],uri:"verifyaccount/{user}",name:"verify.account.mail",action:"AppHttpControllersUsuarioController@verifyaccountmail"},{host:null,methods:["GET","HEAD"],uri:"verifyaccount",name:"verify.account",action:"AppHttpControllersUsuarioController@verifyaccount"},{host:null,methods:["GET","HEAD"],uri:"ciudades",name:"ciudades.index",action:"AppHttpControllersCiudadController@index"},{host:null,methods:["GET","HEAD"],uri:"profesiones",name:"profesiones.index",action:"AppHttpControllersProfesionController@index"},{host:null,methods:["GET","HEAD"],uri:"ocupaciones",name:"ocupaciones.index",action:"AppHttpControllersOcupacionController@index"},{host:null,methods:["GET","HEAD"],uri:"like",name:"like.index",action:"AppHttpControllersLikeController@index"},{host:null,methods:["POST"],uri:"like",name:"like.store",action:"AppHttpControllersLikeController@store"},{host:null,methods:["GET","HEAD"],uri:"like/{like}",name:"like.show",action:"AppHttpControllersLikeController@show"},{host:null,methods:["DELETE"],uri:"like/{like}",name:"like.destroy",action:"AppHttpControllersLikeController@destroy"},{host:null,methods:["GET","HEAD"],uri:"fav",name:"fav.index",action:"AppHttpControllersFavController@index"},{host:null,methods:["POST"],uri:"fav",name:"fav.store",action:"AppHttpControllersFavController@store"},{host:null,methods:["PUT"],uri:"fav/{fav}",name:"fav.update",action:"AppHttpControllersFavController@update"},{host:null,methods:["PATCH"],uri:"fav/{fav}",name:null,action:"AppHttpControllersFavController@update"},{host:null,methods:["GET","HEAD"],uri:"tag",name:"tag.index",action:"AppHttpControllersTagController@index"},{host:null,methods:["GET","HEAD"],uri:"foro",name:"foro.index",action:"AppHttpControllersForoController@index"},{host:null,methods:["POST"],uri:"foro",name:"foro.store",action:"AppHttpControllersForoController@store"},{host:null,methods:["GET","HEAD"],uri:"foro/{foro}",name:"foro.show",action:"AppHttpControllersForoController@show"},{host:null,methods:["PUT"],uri:"foro/{foro}",name:"foro.update",action:"AppHttpControllersForoController@update"},{host:null,methods:["PATCH"],uri:"foro/{foro}",name:null,action:"AppHttpControllersForoController@update"},{host:null,methods:["DELETE"],uri:"foro/{foro}",name:"foro.destroy",action:"AppHttpControllersForoController@destroy"},{host:null,methods:["GET","HEAD"],uri:"foro/{category}/{theme}",name:"foro.categoria.tema",action:"AppHttpControllersForoController@showUrl"},{host:null,methods:["GET","HEAD"],uri:"proyecto",name:"proyecto.index",action:"AppHttpControllersProyectoController@index"},{host:null,methods:["GET","HEAD"],uri:"proyecto/create",name:"proyecto.create",action:"AppHttpControllersProyectoController@create"},{host:null,methods:["POST"],uri:"proyecto",name:"proyecto.store",action:"AppHttpControllersProyectoController@store"},{host:null,methods:["PUT"],uri:"proyecto/{proyecto}",name:"proyecto.update",action:"AppHttpControllersProyectoController@update"},{host:null,methods:["PATCH"],uri:"proyecto/{proyecto}",name:null,action:"AppHttpControllersProyectoController@update"},{host:null,methods:["DELETE"],uri:"proyecto/{proyecto}",name:"proyecto.destroy",action:"AppHttpControllersProyectoController@destroy"},{host:null,methods:["GET","HEAD"],uri:"proyecto/intereses",name:"proyecto.intereses.index",action:"AppHttpControllersSectorInteresProyectoController@index"},{host:null,methods:["PUT"],uri:"proyecto/intereses/{intereses}",name:"proyecto.intereses.update",action:"AppHttpControllersSectorInteresProyectoController@update"},{host:null,methods:["PATCH"],uri:"proyecto/intereses/{intereses}",name:null,action:"AppHttpControllersSectorInteresProyectoController@update"},{host:null,methods:["DELETE"],uri:"proyecto/intereses/{intereses}",name:"proyecto.intereses.destroy",action:"AppHttpControllersSectorInteresProyectoController@destroy"},{host:null,methods:["GET","HEAD"],uri:"proyecto/patrocinador",name:"proyecto.patrocinador.index",action:"AppHttpControllersPatrocinadorEntidadController@index"},{host:null,methods:["PUT"],uri:"proyecto/patrocinador/{patrocinador}",name:"proyecto.patrocinador.update",action:"AppHttpControllersPatrocinadorEntidadController@update"},{host:null,methods:["PATCH"],uri:"proyecto/patrocinador/{patrocinador}",name:null,action:"AppHttpControllersPatrocinadorEntidadController@update"},{host:null,methods:["DELETE"],uri:"proyecto/patrocinador/{patrocinador}",name:"proyecto.patrocinador.destroy",action:"AppHttpControllersPatrocinadorEntidadController@destroy"},{host:null,methods:["GET","HEAD"],uri:"proyecto/categoriaclase/{categoriaclase}",name:"proyecto.categoriaclase.show",action:"AppHttpControllersCategoriaClaseEspacioController@show"},{host:null,methods:["GET","HEAD"],uri:"proyecto/modelodenegocio",name:"proyecto.modelodenegocio.index",action:"AppHttpControllersModeloNegocioController@index"},{host:null,methods:["GET","HEAD"],uri:"proyecto/mentoremprendimiento/confirmar",name:"proyecto.mentoremprendimiento.confirmar",action:"AppHttpControllersMentorEmprendimientoController@confirm"},{host:null,methods:["GET","HEAD"],uri:"proyecto/mentoremprendimiento",name:"proyecto.mentoremprendimiento.index",action:"AppHttpControllersMentorEmprendimientoController@index"},{host:null,methods:["POST"],uri:"proyecto/mentoremprendimiento",name:"proyecto.mentoremprendimiento.store",action:"AppHttpControllersMentorEmprendimientoController@store"
},{host:null,methods:["GET","HEAD"],uri:"proyecto/{type}",name:"proyecto.tipo",action:"AppHttpControllersProyectoController@index"},{host:null,methods:["GET","HEAD"],uri:"proyecto/{proyecto}",name:"proyecto.proyecto",action:"AppHttpControllersProyectoController@showUrl"},{host:null,methods:["GET","HEAD"],uri:"proyecto/{proyecto}/{tab?}",name:"proyecto.proyecto.tab",action:"AppHttpControllersProyectoController@showUrl"},{host:null,methods:["GET","HEAD"],uri:"proyecto/{proyecto}/{privadetab?}",name:"proyecto.proyecto.privadetab",action:"AppHttpControllersProyectoController@showPrivadeUrl"},{host:null,methods:["GET","HEAD"],uri:"grupo/equipo",name:"grupo.equipo.index",action:"AppHttpControllersGrupoEquipoController@index"},{host:null,methods:["POST"],uri:"grupo/equipo",name:"grupo.equipo.store",action:"AppHttpControllersGrupoEquipoController@store"},{host:null,methods:["PUT"],uri:"grupo/equipo/{equipo}",name:"grupo.equipo.update",action:"AppHttpControllersGrupoEquipoController@update"},{host:null,methods:["PATCH"],uri:"grupo/equipo/{equipo}",name:null,action:"AppHttpControllersGrupoEquipoController@update"},{host:null,methods:["GET","HEAD"],uri:"grupo/cluster",name:"grupo.cluster.index",action:"AppHttpControllersAgrupacionProyectoController@index"},{host:null,methods:["GET","HEAD"],uri:"grupo/{grupo}",name:"grupo.grupo",action:"AppHttpControllersGrupoController@showUrl"},{host:null,methods:["GET","HEAD"],uri:"grupo/{grupo}/{tab?}",name:"grupo.grupo.tab",action:"AppHttpControllersGrupoController@showUrl"},{host:null,methods:["GET","HEAD"],uri:"grupo",name:"grupo.index",action:"AppHttpControllersGrupoController@index"},{host:null,methods:["PUT"],uri:"grupo/{grupo}",name:"grupo.update",action:"AppHttpControllersGrupoController@update"},{host:null,methods:["PATCH"],uri:"grupo/{grupo}",name:null,action:"AppHttpControllersGrupoController@update"},{host:null,methods:["GET","HEAD"],uri:"convocatoria/discusion",name:"convocatoria.discusion.index",action:"AppHttpControllersDiscusionConvocatoriaController@index"},{host:null,methods:["POST"],uri:"convocatoria/discusion",name:"convocatoria.discusion.store",action:"AppHttpControllersDiscusionConvocatoriaController@store"},{host:null,methods:["DELETE"],uri:"convocatoria/discusion/{discusion}",name:"convocatoria.discusion.destroy",action:"AppHttpControllersDiscusionConvocatoriaController@destroy"},{host:null,methods:["GET","HEAD"],uri:"convocatoria/aplicar/validacion",name:"convocatoria.aplicar.validacion",action:"AppHttpControllersConvocatoriaController@validApply"},{host:null,methods:["GET","HEAD"],uri:"convocatoria/{convocatoria}/aplicar/{step}",name:"convocatoria.aplicar",action:"AppHttpControllersConvocatoriaController@apply"},{host:null,methods:["GET","HEAD"],uri:"convocatoria/usuario",name:"convocatoria.usuario.index",action:"AppHttpControllersFaseUsuarioController@index"},{host:null,methods:["GET","HEAD"],uri:"convocatoria/{convocatoria}",name:"convocatoria.convocatoria",action:"AppHttpControllersConvocatoriaController@showUrl"},{host:null,methods:["GET","HEAD"],uri:"convocatoria",name:"convocatoria.index",action:"AppHttpControllersConvocatoriaController@index"},{host:null,methods:["GET","HEAD"],uri:"aprende/{type}/{category}/{course}/contenido/{theme}/{class}",name:"aprende.curso.tema.clase",action:"AppHttpControllersAprendeController@showCourseThemeClass"},{host:null,methods:["GET","HEAD"],uri:"aprende/{type}/{category}/{course}/contenido",name:"aprende.contenido",action:"AppHttpControllersAprendeController@showContentCourse"},{host:null,methods:["GET","HEAD"],uri:"aprende/{type}/{category}/{course}",name:"aprende.categoria.curso",action:"AppHttpControllersAprendeController@showCategoryCourse"},{host:null,methods:["GET","HEAD"],uri:"aprende/{type}/{category}",name:"aprende.categoria",action:"AppHttpControllersAprendeController@filterCategory"},{host:null,methods:["GET","HEAD"],uri:"aprende/{type}",name:"aprende.tipo",action:"AppHttpControllersCursoController@index"},{host:null,methods:["GET","HEAD"],uri:"aprende/curso/inscripcioncurso",name:"aprende.curso.inscripcioncurso.index",action:"AppHttpControllersInscripcionCursoController@index"},{host:null,methods:["POST"],uri:"aprende/curso/inscripcioncurso",name:"aprende.curso.inscripcioncurso.store",action:"AppHttpControllersInscripcionCursoController@store"},{host:null,methods:["PUT"],uri:"aprende/curso/inscripcioncurso/{inscripcioncurso}",name:"aprende.curso.inscripcioncurso.update",action:"AppHttpControllersInscripcionCursoController@update"},{host:null,methods:["PATCH"],uri:"aprende/curso/inscripcioncurso/{inscripcioncurso}",name:null,action:"AppHttpControllersInscripcionCursoController@update"},{host:null,methods:["DELETE"],uri:"aprende/curso/inscripcioncurso/{inscripcioncurso}",name:"aprende.curso.inscripcioncurso.destroy",action:"AppHttpControllersInscripcionCursoController@destroy"},{host:null,methods:["GET","HEAD"],uri:"aprende/curso/adjunto",name:"aprende.curso.adjunto.index",action:"AppHttpControllersAdjuntoCursoController@index"},{host:null,methods:["GET","HEAD"],uri:"aprende/curso/notausuario",name:"aprende.curso.notausuario.index",action:"AppHttpControllersNotaUsuarioController@index"},{host:null,methods:["POST"],uri:"aprende/curso/notausuario",name:"aprende.curso.notausuario.store",action:"AppHttpControllersNotaUsuarioController@store"},{host:null,methods:["DELETE"],uri:"aprende/curso/notausuario/{notausuario}",name:"aprende.curso.notausuario.destroy",action:"AppHttpControllersNotaUsuarioController@destroy"},{host:null,methods:["GET","HEAD"],uri:"aprende/curso/discusion",name:"aprende.curso.discusion.index",action:"AppHttpControllersDiscusionCursoController@index"},{host:null,methods:["POST"],uri:"aprende/curso/discusion",name:"aprende.curso.discusion.store",action:"AppHttpControllersDiscusionCursoController@store"},{host:null,methods:["DELETE"],uri:"aprende/curso/discusion/{discusion}",name:"aprende.curso.discusion.destroy",action:"AppHttpControllersDiscusionCursoController@destroy"},{host:null,methods:["GET","HEAD"],uri:"aprende/curso/tema/adjunto",name:"aprende.curso.tema.adjunto.index",action:"AppHttpControllersAdjuntoTemaController@index"},{host:null,methods:["PUT"],uri:"aprende/curso/tema/adjunto/{adjunto}",name:"aprende.curso.tema.adjunto.update",action:"AppHttpControllersAdjuntoTemaController@update"},{host:null,methods:["PATCH"],uri:"aprende/curso/tema/adjunto/{adjunto}",name:null,action:"AppHttpControllersAdjuntoTemaController@update"},{host:null,methods:["GET","HEAD"],uri:"aprende/curso/tema",name:"aprende.curso.tema.index",action:"AppHttpControllersTemaCursoController@index"},{host:null,methods:["GET","HEAD"],uri:"aprende/curso/{curso}",name:"aprende.curso.curso",action:"AppHttpControllersCursoController@showUrl"},{host:null,methods:["GET","HEAD"],uri:"aprende/curso",name:"aprende.curso.index",action:"AppHttpControllersCursoController@index"},{host:null,methods:["PUT"],uri:"aprende/curso/{curso}",name:"aprende.curso.update",action:"AppHttpControllersCursoController@update"},{host:null,methods:["PATCH"],uri:"aprende/curso/{curso}",name:null,action:"AppHttpControllersCursoController@update"},{host:null,methods:["GET","HEAD"],uri:"aprende",name:"aprende.index",action:"AppHttpControllersAprendeController@index"},{host:null,methods:["GET","HEAD"],uri:"discusion/participantes",name:"discusion.participantes.index",action:"AppHttpControllersParticipanteDiscusionController@index"},{host:null,methods:["GET","HEAD"],uri:"discusion/comentario",name:"discusion.comentario.index",action:"AppHttpControllersComentarioDiscusionController@index"},{host:null,methods:["POST"],uri:"discusion/comentario",name:"discusion.comentario.store",action:"AppHttpControllersComentarioDiscusionController@store"},{host:null,methods:["DELETE"],uri:"discusion/comentario/{comentario}",name:"discusion.comentario.destroy",action:"AppHttpControllersComentarioDiscusionController@destroy"},{host:null,methods:["GET","HEAD"],uri:"discusion",name:"discusion.index",action:"AppHttpControllersDiscusionController@index"},{host:null,methods:["POST"],uri:"discusion",name:"discusion.store",action:"AppHttpControllersDiscusionController@store"},{host:null,methods:["GET","HEAD"],uri:"discusion/{discusion}",name:"discusion.show",action:"AppHttpControllersDiscusionController@show"},{host:null,methods:["DELETE"],uri:"discusion/{discusion}",name:"discusion.destroy",action:"AppHttpControllersDiscusionController@destroy"},{host:null,methods:["GET","HEAD"],uri:"blog",name:"blog.index",action:"AppHttpControllersBlogController@index"},{host:null,methods:["GET","HEAD"],uri:"blog/create",name:"blog.create",action:"AppHttpControllersBlogController@create"},{host:null,methods:["POST"],uri:"blog",name:"blog.store",action:"AppHttpControllersBlogController@store"},{host:null,methods:["PUT"],uri:"blog/{blog}",name:"blog.update",action:"AppHttpControllersBlogController@update"},{host:null,methods:["PATCH"],uri:"blog/{blog}",name:null,action:"AppHttpControllersBlogController@update"},{host:null,methods:["GET","HEAD"],uri:"blog/discusion",name:"blog.discusion.index",action:"AppHttpControllersDiscusionContenidoController@index"},{host:null,methods:["POST"],uri:"blog/discusion",name:"blog.discusion.store",action:"AppHttpControllersDiscusionContenidoController@store"},{host:null,methods:["DELETE"],uri:"blog/discusion/{discusion}",name:"blog.discusion.destroy",action:"AppHttpControllersDiscusionContenidoController@destroy"},{host:null,methods:["GET","HEAD"],uri:"blog/{category}",name:"blog.categoria",action:"AppHttpControllersBlogController@filterCategory"},{host:null,methods:["GET","HEAD"],uri:"blog/{category}/{article}",name:"blog.categoria.articulo",action:"AppHttpControllersBlogController@showUrl"},{host:null,methods:["GET","HEAD"],uri:"calendario/evento",name:"calendario.evento.index",action:"AppHttpControllersEventoController@index"},{host:null,methods:["POST"],uri:"calendario/evento",name:"calendario.evento.store",action:"AppHttpControllersEventoController@store"},{host:null,methods:["GET","HEAD"],uri:"calendario/evento/{evento}",name:"calendario.evento.show",action:"AppHttpControllersEventoController@show"},{host:null,methods:["PUT"],uri:"calendario/evento/{evento}",name:"calendario.evento.update",action:"AppHttpControllersEventoController@update"},{host:null,methods:["PATCH"],uri:"calendario/evento/{evento}",name:null,action:"AppHttpControllersEventoController@update"},{host:null,methods:["DELETE"],uri:"calendario/evento/{evento}",name:"calendario.evento.destroy",action:"AppHttpControllersEventoController@destroy"},{host:null,methods:["GET","HEAD"],uri:"calendario",name:"calendario.index",action:"AppHttpControllersCalendarioController@index"},{host:null,methods:["GET","HEAD"],uri:"marketplace/discusion",name:"marketplace.discusion.index",action:"AppHttpControllersDiscusionProductoController@index"},{host:null,methods:["POST"],uri:"marketplace/discusion",name:"marketplace.discusion.store",action:"AppHttpControllersDiscusionProductoController@store"},{host:null,methods:["DELETE"],uri:"marketplace/discusion/{discusion}",name:"marketplace.discusion.destroy",action:"AppHttpControllersDiscusionProductoController@destroy"},{host:null,methods:["GET","HEAD"],uri:"marketplace/evaluacion",name:"marketplace.evaluacion.index",action:"AppHttpControllersEvaluacionCompraController@index"},{host:null,methods:["POST"],uri:"marketplace/evaluacion",name:"marketplace.evaluacion.store",action:"AppHttpControllersEvaluacionCompraController@store"},{host:null,methods:["GET","HEAD"],uri:"marketplace/{tab}/evaluacion/{purchase}",name:"marketplace.evaluacion.purchase",action:"AppHttpControllersEvaluacionCompraController@evaluate"},{host:null,methods:["GET","HEAD"],uri:"marketplace/{tab}/entregables/{purchase}",name:"marketplace.entregables.purchase",action:"AppHttpControllersAdjuntoEntregableAcuerdoController@deliberable"},{host:null,methods:["GET","HEAD"],uri:"marketplace/ventas/acuerdo/discusion",name:"marketplace.ventas.acuerdo.discusion.index",action:"AppHttpControllersDiscusionAcuerdoController@index"},{host:null,methods:["POST"],uri:"marketplace/ventas/acuerdo/discusion",name:"marketplace.ventas.acuerdo.discusion.store",action:"AppHttpControllersDiscusionAcuerdoController@store"},{host:null,methods:["DELETE"],uri:"marketplace/ventas/acuerdo/discusion/{discusion}",name:"marketplace.ventas.acuerdo.discusion.destroy",action:"AppHttpControllersDiscusionAcuerdoController@destroy"},{host:null,methods:["GET","HEAD"],uri:"marketplace/ventas/acuerdo/create/{venta}",name:"marketplace.ventas.acuerdo.create",action:"AppHttpControllersAcuerdoController@create"},{host:null,methods:["GET","HEAD"],uri:"marketplace/ventas/acuerdo",name:"marketplace.ventas.acuerdo.index",action:"AppHttpControllersAcuerdoController@index"},{host:null,methods:["POST"],uri:"marketplace/ventas/acuerdo",name:"marketplace.ventas.acuerdo.store",action:"AppHttpControllersAcuerdoController@store"},{host:null,methods:["GET","HEAD"],uri:"marketplace/ventas/acuerdo/{acuerdo}",name:"marketplace.ventas.acuerdo.show",action:"AppHttpControllersAcuerdoController@show"},{host:null,methods:["GET","HEAD"],uri:"marketplace/ventas/acuerdo/{acuerdo}/edit",name:"marketplace.ventas.acuerdo.edit",action:"AppHttpControllersAcuerdoController@edit"},{host:null,methods:["PUT"],uri:"marketplace/ventas/acuerdo/{acuerdo}",name:"marketplace.ventas.acuerdo.update",action:"AppHttpControllersAcuerdoController@update"},{host:null,methods:["PATCH"],uri:"marketplace/ventas/acuerdo/{acuerdo}",name:null,action:"AppHttpControllersAcuerdoController@update"},{host:null,methods:["GET","HEAD"],uri:"marketplace/ventas",name:"marketplace.ventas.index",action:"AppHttpControllersVendedorController@index"},{host:null,methods:["GET","HEAD"],uri:"marketplace/ventas/create",name:"marketplace.ventas.create",action:"AppHttpControllersVendedorController@create"},{host:null,methods:["POST"],uri:"marketplace/ventas",name:"marketplace.ventas.store",action:"AppHttpControllersVendedorController@store"},{host:null,methods:["POST"],uri:"marketplace/compras/acuerdo/confirmar",name:"marketplace.compras.acuerdo.confirmar",action:"AppHttpControllersAcuerdoController@confirmar"},{host:null,methods:["GET","HEAD"],uri:"marketplace/compras/acuerdo/{acuerdo}",name:"marketplace.compras.acuerdo.show",action:"AppHttpControllersAcuerdoController@show"},{host:null,methods:["GET","HEAD"],uri:"marketplace/compras/offer",name:"marketplace.compras.offer.index",action:"AppHttpControllersOfertaController@index"},{host:null,methods:["POST"],uri:"marketplace/compras/offer",name:"marketplace.compras.offer.store",action:"AppHttpControllersOfertaController@store"},{host:null,methods:["GET","HEAD"],uri:"marketplace/compras/shipping/{shipping}/edit",name:"marketplace.compras.shipping.edit",action:"AppHttpControllersEnvioCompraController@edit"},{host:null,methods:["PUT"],uri:"marketplace/compras/shipping/{shipping}",name:"marketplace.compras.shipping.update",action:"AppHttpControllersEnvioCompraController@update"},{host:null,methods:["PATCH"],uri:"marketplace/compras/shipping/{shipping}",name:null,action:"AppHttpControllersEnvioCompraController@update"},{host:null,methods:["GET","HEAD"],uri:"marketplace/compras/payment/{payment}/edit",name:"marketplace.compras.payment.edit",action:"AppHttpControllersPagoCompraController@edit"},{host:null,methods:["PUT"],uri:"marketplace/compras/payment/{payment}",name:"marketplace.compras.payment.update",action:"AppHttpControllersPagoCompraController@update"},{host:null,methods:["PATCH"],uri:"marketplace/compras/payment/{payment}",name:null,action:"AppHttpControllersPagoCompraController@update"},{host:null,methods:["GET","HEAD"],uri:"marketplace/compras/confirm/{confirm}/edit",name:"marketplace.compras.confirm.edit",action:"AppHttpControllersConfirmarCompraController@edit"},{host:null,methods:["PUT"],uri:"marketplace/compras/confirm/{confirm}",name:"marketplace.compras.confirm.update",action:"AppHttpControllersConfirmarCompraController@update"},{host:null,methods:["PATCH"],uri:"marketplace/compras/confirm/{confirm}",name:null,action:"AppHttpControllersConfirmarCompraController@update"},{host:null,methods:["GET","HEAD"],uri:"marketplace/compras/success/{purchase}",name:"marketplace.compras.success",action:"AppHttpControllersConfirmarCompraController@success"},{host:null,methods:["GET","HEAD"],uri:"marketplace/compras/validvoucher/{purchase}",name:"marketplace.compras.validvoucher",action:"AppHttpControllersCompraController@validVoucher"},{host:null,methods:["GET","HEAD"],uri:"marketplace/compras",name:"marketplace.compras.index",action:"AppHttpControllersCompraController@index"},{host:null,methods:["GET","HEAD"],uri:"marketplace/compras/create",name:"marketplace.compras.create",action:"AppHttpControllersCompraController@create"},{host:null,methods:["POST"],uri:"marketplace/compras",name:"marketplace.compras.store",action:"AppHttpControllersCompraController@store"},{host:null,methods:["GET","HEAD"],uri:"marketplace/compras/{compras}",name:"marketplace.compras.show",action:"AppHttpControllersCompraController@show"},{host:null,methods:["PUT"],uri:"marketplace/compras/{compras}",name:"marketplace.compras.update",action:"AppHttpControllersCompraController@update"},{host:null,methods:["PATCH"],uri:"marketplace/compras/{compras}",name:null,action:"AppHttpControllersCompraController@update"},{host:null,methods:["GET","HEAD"],uri:"marketplace/{tab}",name:"marketplace.tab",action:"AppHttpControllersProductoController@index"},{host:null,methods:["GET","HEAD"],uri:"marketplace",name:"marketplace.index",action:"AppHttpControllersProductoController@index"},{host:null,methods:["GET","HEAD"],uri:"marketplace/create",name:"marketplace.create",action:"AppHttpControllersProductoController@create"},{host:null,methods:["POST"],uri:"marketplace",name:"marketplace.store",action:"AppHttpControllersProductoController@store"},{host:null,methods:["GET","HEAD"],uri:"marketplace/{marketplace}",name:"marketplace.show",action:"AppHttpControllersProductoController@show"},{host:null,methods:["PUT"],uri:"marketplace/{marketplace}",name:"marketplace.update",action:"AppHttpControllersProductoController@update"},{host:null,methods:["PATCH"],uri:"marketplace/{marketplace}",name:null,action:"AppHttpControllersProductoController@update"},{host:null,methods:["DELETE"],uri:"marketplace/{marketplace}",name:"marketplace.destroy",action:"AppHttpControllersProductoController@destroy"},{host:null,methods:["PATCH"],uri:"evaluacion/categoria/{entity}",name:"evaluacion.categoria",action:"AppHttpControllersEvaluacionEmprendimientoController@entity"},{host:null,methods:["GET","HEAD"],uri:"evaluacion/terminos/{assignment}",name:"evaluacion.terminos",action:"AppHttpControllersEvaluacionEmprendimientoController@terminos"},{host:null,methods:["GET","HEAD"],uri:"evaluacion",name:"evaluacion.index",action:"AppHttpControllersEvaluacionEmprendimientoController@index"},{host:null,methods:["GET","HEAD"],uri:"evaluacion/{evaluacion}",name:"evaluacion.show",action:"AppHttpControllersEvaluacionEmprendimientoController@show"},{host:null,methods:["PUT"],uri:"evaluacion/{evaluacion}",name:"evaluacion.update",action:"AppHttpControllersEvaluacionEmprendimientoController@update"},{host:null,methods:["PATCH"],uri:"evaluacion/{evaluacion}",name:null,action:"AppHttpControllersEvaluacionEmprendimientoController@update"},{host:null,methods:["DELETE"],uri:"evaluacion/{evaluacion}",name:"evaluacion.destroy",action:"AppHttpControllersEvaluacionEmprendimientoController@destroy"},{host:null,methods:["GET","HEAD"],uri:"adjunto/producto",name:"adjunto.producto.index",action:"AppHttpControllersAdjuntoProductoController@index"},{host:null,methods:["PUT"],uri:"adjunto/producto/{producto}",name:"adjunto.producto.update",action:"AppHttpControllersAdjuntoProductoController@update"},{host:null,methods:["PATCH"],uri:"adjunto/producto/{producto}",name:null,action:"AppHttpControllersAdjuntoProductoController@update"},{host:null,methods:["DELETE"],uri:"adjunto/producto/{producto}",name:"adjunto.producto.destroy",action:"AppHttpControllersAdjuntoProductoController@destroy"},{host:null,methods:["GET","HEAD"],uri:"adjunto/usuario",name:"adjunto.usuario.index",action:"AppHttpControllersAdjuntoUsuarioController@index"},{host:null,methods:["POST"],uri:"adjunto/usuario",name:"adjunto.usuario.store",action:"AppHttpControllersAdjuntoUsuarioController@store"},{host:null,methods:["PUT"],uri:"adjunto/usuario/{usuario}",name:"adjunto.usuario.update",action:"AppHttpControllersAdjuntoUsuarioController@update"},{host:null,methods:["PATCH"],uri:"adjunto/usuario/{usuario}",name:null,action:"AppHttpControllersAdjuntoUsuarioController@update"},{host:null,methods:["DELETE"],uri:"adjunto/usuario/{usuario}",name:"adjunto.usuario.destroy",action:"AppHttpControllersAdjuntoUsuarioController@destroy"},{host:null,methods:["GET","HEAD"],uri:"adjunto/asesoria",name:"adjunto.asesoria.index",action:"AppHttpControllersAdjuntoAsesoriaController@index"},{host:null,methods:["POST"],uri:"adjunto/asesoria",name:"adjunto.asesoria.store",action:"AppHttpControllersAdjuntoAsesoriaController@store"},{host:null,methods:["DELETE"],uri:"adjunto/asesoria/{asesoria}",name:"adjunto.asesoria.destroy",action:"AppHttpControllersAdjuntoAsesoriaController@destroy"},{host:null,methods:["GET","HEAD"],uri:"adjunto/encuesta",name:"adjunto.encuesta.index",action:"AppHttpControllersAdjuntoEncuestaController@index"},{host:null,methods:["POST"],uri:"adjunto/encuesta",name:"adjunto.encuesta.store",action:"AppHttpControllersAdjuntoEncuestaController@store"},{host:null,methods:["GET","HEAD"],uri:"adjunto/entregable",name:"adjunto.entregable.index",action:"AppHttpControllersAdjuntoEntregableAcuerdoController@index"},{host:null,methods:["POST"],uri:"adjunto/entregable",name:"adjunto.entregable.store",action:"AppHttpControllersAdjuntoEntregableAcuerdoController@store"},{host:null,methods:["GET","HEAD"],uri:"adjunto",name:"adjunto.index",action:"AppHttpControllersAdjuntoController@index"},{host:null,methods:["GET","HEAD"],uri:"faq/faqconvocatoria",name:"faq.faqconvocatoria.index",action:"AppHttpControllersFaqConvocatoriaController@index"},{host:null,methods:["GET","HEAD"],uri:"faq",name:"faq.index",action:"AppHttpControllersPreguntaFrecuenteController@index"},{host:null,methods:["GET","HEAD"],uri:"encuesta/register",name:"encuesta.register",action:"AppHttpControllersEncuestaController@register"},{host:null,methods:["GET","HEAD"],uri:"encuesta/aplicar/{encuesta}/{usuario}",name:"encuesta.aplicar",action:"AppHttpControllersEncuestaController@aplicar"},{host:null,methods:["GET","HEAD"],uri:"encuesta/revision/{encuesta}/{usuario}",name:"encuesta.revision",action:"AppHttpControllersEncuestaController@revision"},{host:null,methods:["GET","HEAD"],uri:"encuesta/cancelar/{encuesta}",name:"encuesta.cancelar",action:"AppHttpControllersEncuestaController@cancelar"},{host:null,methods:["GET","HEAD"],uri:"encuesta/informe",name:"encuesta.informe",action:"AppHttpControllersEncuestaController@informe"},{host:null,methods:["GET","HEAD"],uri:"encuesta",name:"encuesta.index",action:"AppHttpControllersEncuestaController@index"},{host:null,methods:["GET","HEAD"],uri:"encuesta/{encuesta}",name:"encuesta.show",action:"AppHttpControllersEncuestaController@show"},{host:null,methods:["PUT"],uri:"encuesta/{encuesta}",name:"encuesta.update",action:"AppHttpControllersEncuestaController@update"},{host:null,methods:["PATCH"],uri:"encuesta/{encuesta}",name:null,action:"AppHttpControllersEncuestaController@update"},{host:null,methods:["GET","HEAD"],uri:"messaging",name:"messaging.index",action:"AppHttpControllersMessagingController@index"},{host:null,methods:["GET","HEAD"],uri:"precios",name:"precios",action:"AppHttpControllersPaymentsController@pricing"},{host:null,methods:["GET","HEAD"],uri:"comprar",name:"comprar.index",action:"AppHttpControllersPaymentsController@index"},{host:null,methods:["POST"],uri:"comprar",name:"comprar.store",action:"AppHttpControllersPaymentsController@store"},{host:null,methods:["GET","HEAD"],uri:"voto/confirmar/{srcparams}/{user}",name:"voto.confirmar",action:"AppHttpControllersVotoController@confirmVote"},{host:null,methods:["POST"],uri:"voto/voto",name:"voto.voto.store",action:"AppHttpControllersVotoController@store"},{host:null,methods:["GET","HEAD"],uri:"recomendacion",name:"recomendacion.index",action:"AppHttpControllersRecomendacionController@index"},{host:null,methods:["POST"],uri:"recomendacion",name:"recomendacion.store",action:"AppHttpControllersRecomendacionController@store"},{host:null,methods:["GET","HEAD"],uri:"search",name:"search.index",action:"AppHttpControllersSearchController@index"},{host:null,methods:["GET","HEAD"],uri:"live",name:"live.index",action:"AppHttpControllersLiveController@index"},{host:null,methods:["GET","HEAD"],uri:"enlaconversa",name:"enlaconversa.index",action:"AppHttpControllersEnLaConversaController@index"},{host:null,methods:["GET","HEAD"],uri:"laconversa",name:"laconversa",action:"AppHttpControllersEnLaConversaController@index"},{host:null,methods:["GET","HEAD"],uri:"notificaciones",name:"notificaciones.index",action:"AppHttpControllersNotificacionesController@index"},{host:null,methods:["PUT"],uri:"notificaciones/{notificaciones}",name:"notificaciones.update",action:"AppHttpControllersNotificacionesController@update"},{host:null,methods:["PATCH"],uri:"notificaciones/{notificaciones}",name:null,action:"AppHttpControllersNotificacionesController@update"},{host:null,methods:["DELETE"],uri:"notificaciones/{notificaciones}",name:"notificaciones.destroy",action:"AppHttpControllersNotificacionesController@destroy"},{host:null,methods:["GET","HEAD"],uri:"caracteristicas",name:"caracteristicas.index",action:"AppHttpControllersCaracteristicasController@index"},{host:null,methods:["GET","HEAD"],uri:"caracteristicas/{caracteristicas}",name:"caracteristicas.show",action:"AppHttpControllersCaracteristicasController@show"},{host:null,methods:["GET","HEAD"],uri:"breadcrumb",name:"breadcrumb",action:"AppHttpControllersHomeController@breadcrumb"},{host:null,methods:["GET","HEAD"],uri:"terminos",name:"terminos",action:"AppHttpControllersHomeController@terminos"},{host:null,methods:["GET","HEAD"],uri:"privacidad",name:"privacidad",action:"AppHttpControllersHomeController@privacidad"},{host:null,methods:["GET","HEAD"],uri:"politicaventas",name:"politicaventas",action:"AppHttpControllersHomeController@politicaventas"},{host:null,methods:["GET","HEAD"],uri:"terminos-mentoria",name:"terminos-mentoria",action:"AppHttpControllersHomeController@terminosmentoria"},{host:null,methods:["GET","HEAD"],uri:"step/confirmar",name:"step.confirmar",action:"AppHttpControllersUsuarioController@confirm"},{host:null,methods:["GET","HEAD"],uri:"step/perfil",name:"step.perfil",action:"AppHttpControllersUsuarioController@confirmprofile"},{host:null,methods:["GET","HEAD"],uri:"step/canales",name:"step.canales",action:"AppHttpControllersUsuarioController@channelschoice"},{host:null,methods:["GET","HEAD"],uri:"step/entidad",name:"step.entidad",action:"AppHttpControllersUsuarioController@createentity"},{host:null,methods:["GET","HEAD"],uri:"step/terminos",name:"step.terminos.index",action:"AppHttpControllersTerminosController@index"},{host:null,methods:["POST"],uri:"step/terminos",name:"step.terminos.store",action:"AppHttpControllersTerminosController@store"},{host:null,methods:["GET","HEAD"],uri:"step/politicaventas",name:"step.politicaventas.index",action:"AppHttpControllersPoliticaVentasController@index"},{host:null,methods:["POST"],uri:"step/politicaventas",name:"step.politicaventas.store",action:"AppHttpControllersPoliticaVentasController@store"},{host:null,methods:["GET","HEAD"],uri:"step/compromiso",name:"step.compromiso.index",action:"AppHttpControllersCartaCompromisoController@index"},{host:null,methods:["POST"],uri:"step/compromiso",name:"step.compromiso.store",action:"AppHttpControllersCartaCompromisoController@store"},{host:null,methods:["GET","HEAD"],uri:"step/compromiso/{compromiso}",name:"step.compromiso.show",action:"AppHttpControllersCartaCompromisoController@show"},{host:null,methods:["GET","HEAD"],uri:"step/compromiso/{compromiso}/edit",name:"step.compromiso.edit",action:"AppHttpControllersCartaCompromisoController@edit"},{host:null,methods:["GET","HEAD"],uri:"confirmar/persona/{user}",name:"confirmar.persona",action:"AppHttpControllersAuthController@profilePerson"},{host:null,methods:["GET","HEAD"],uri:"confirmar/entidad/{user}",name:"confirmar.entidad",action:"AppHttpControllersAuthController@profileEntity"},{host:null,methods:["GET","HEAD"],uri:"api/convocatoria/informe/{informe}",name:"api.convocatoria.informe.show",action:"AppHttpControllersApiConvocatoriaInformeController@show"},{host:null,methods:["GET","HEAD"],uri:"api/comunidad",name:"api.comunidad.index",action:"AppHttpControllersApiComunidadController@index"},{host:null,methods:["GET","HEAD"],uri:"api/curso",name:"api.curso.index",action:"AppHttpControllersApiCursoController@index"},{host:null,methods:["GET","HEAD"],uri:"api/blog",name:"api.blog.index",action:"AppHttpControllersApiBlogController@index"},{host:null,methods:["GET","HEAD"],uri:"api/evento",name:"api.evento.index",action:"AppHttpControllersApiEventoController@index"},{host:null,methods:["GET","HEAD"],uri:"api/foro",name:"api.foro.index",action:"AppHttpControllersApiForoController@index"},{host:null,methods:["GET","HEAD"],uri:"api/foro/{foro}",name:"api.foro.show",action:"AppHttpControllersApiForoController@show"},{host:null,methods:["GET","HEAD"],uri:"{slug}",name:"landing",action:"AppHttpControllersAuthController@show"}],prefix:"",route:function(t,e,n){if(n=n||this.getByName(t))return this.toRoute(n,e)},url:function(t,e){var n=t+"/"+(e=e||[]).join("/");return this.getCorrectUrl(n)},toRoute:function(t,e){var n=this.replaceNamedParameters(t.uri,e),o=this.getRouteQueryString(e);return this.absolute&&this.isOtherHost(t)?"//"+t.host+"/"+n+o:this.getCorrectUrl(n+o)},isOtherHost:function(t){return t.host&&t.host!=window.location.hostname},replaceNamedParameters:function(t,e){return t=(t=t.replace(/\{(.*?)\??\}/g,function(t,n){if(e.hasOwnProperty(n)){var o=e[n];return delete e[n],o}return t})).replace(/\/\{.*?\?\}/g,"")},getRouteQueryString:function(t){var e=[];for(var n in t)t.hasOwnProperty(n)&&e.push(n+"="+t[n]);return e.length<1?"":"?"+e.join("&")},getByName:function(t){for(var e in this.routes)if(this.routes.hasOwnProperty(e)&&this.routes[e].name===t)return this.routes[e]},getByAction:function(t){for(var e in this.routes)if(this.routes.hasOwnProperty(e)&&this.routes[e].action===t)return this.routes[e]},getCorrectUrl:function(t){var e=this.prefix+"/"+t.replace(/^\/?/,"");return this.absolute?this.rootUrl.replace("//?$/","")+e:e}},e=function(t,e,n){return e=e||t,'<a href="'+t+'" '+(n=function(t){if(!t)return"";var e=[];for(var n in t)t.hasOwnProperty(n)&&e.push(n+'="'+t[n]+'"');return e.join(" ")}(n))+">"+e+"</a>"};return{action:function(e,n){return n=n||{},t.route(e,n,t.getByAction(e))},route:function(e,n){return n=n||{},t.route(e,n)},url:function(e,n){return n=n||{},t.url(e,n)},link_to:function(t,n,o){return t=this.url(t),e(t,n,o)},link_to_route:function(t,n,o,r){var i=this.route(t,o);return e(i,n,r)},link_to_action:function(t,n,o,r){var i=this.action(t,o);return e(i,n,r)}}}.call(this);"function"==typeof define&&define.amd?define(function(){return t}):"object"===("undefined"==typeof e?"undefined":o(e))&&e.exports?e.exports=t:window.Route=t}).call(void 0)},{}],52:[function(t,e,n){(function(t,o){"use strict";var r="function"==typeof Symbol&&"symbol"==typeof Symbol.iterator?function(t){return typeof t}:function(t){return t&&"function"==typeof Symbol&&t.constructor===Symbol&&t!==Symbol.prototype?"symbol":typeof t};!function(t){"function"==typeof define&&define.amd?define(["jquery",window,window.document],t):"object"===("undefined"==typeof e?"undefined":r(e))&&e.exports?o?(n["default"]=t("undefined"!=typeof window?window.jQuery:"undefined"!=typeof o?o.jQuery:null,o,o.document),e.exports=n["default"]):(n["default"]=t(window.jQuery||("undefined"!=typeof window?window.jQuery:"undefined"!=typeof o?o.jQuery:null),window,window.document),
e.exports=n["default"]):window.Misc=t(window.jQuery,window,window.document)}(function(e,n,o,i){return{formToJson:function(t){var n,o={};return n=e(t).serializeArray(),e.each(n,function(){o[this.name]!==i?(o[this.name].push||(o[this.name]=[o[this.name]]),o[this.name].push(this.value||"")):o[this.name]=this.value||""}),o},ajaxHandler:function(t,n){var o,r={type:"post",url:"index.php",data:n,async:!1,success:function(t){o=t},error:function(t,e,n){console.log("error :"+t.responseText)}};return t=e.extend({},r,t),e.ajax(t),o},validateEmptyFields:function(t,n,o){return e.each(t,function(t,e){null!=n[e]&&""!=n[e]||o.push(e)}),o},validateEmptyObjectAttrs:function(t,n){return e.each(t,function(t,e){null!=e&&""!=e||n.push(t)}),n},justNumbers:function(t){var e=new RegExp(/^\d+$/);return void 0!==t&&e.test(t)},justLetters:function(t){var e=new RegExp(/^[ñA-Za-z _]*[ñA-Za-z][ñA-Za-z _]*$/);return void 0!==t&&e.test(t)},latinToAnglo:function(t,e,n,o,r){return void 0!==r&&null!=r||(r=""),t=(t=(t=(t=(t=(t=(t=(t=(t=(t=(t=(t=(t=t.replace(/[ÀÁÂÃÄÅ]/,"A")).replace(/[àáâãäå]/,"a")).replace(/[ÈÉÊË]/,"E")).replace(/[èéêë]/,"e")).replace(/[íìîï]/,"i")).replace(/[ÍÌÎÏ]/,"I")).replace(/[óòôö]/,"o")).replace(/[ÒÓÔÖ]/,"O")).replace(/[úùûü]/,"u")).replace(/[ÚÙÛÜ]/,"U")).replace(/[çÇ]/,"c")).replace(/[ñ]/,"n")).replace(/[Ñ]/,"N"),e||(t=t.replace(/[1234567890]/g,"")),n||(t=t.replace(/[&\/\\#,+()$~%.'":*?<>{}]/g,"")),o||(t=t.replace(/[  ]/g,r)),t},isEmail:function(t){return/^([a-zA-Z0-9_\.\-])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/.test(t)},setCountdown:function(t){var n=setInterval(function(){return t.count=t.count-1,t.count<=t.limit?(clearInterval(n),void(null!==t.callback&&t.callback.call())):void e(t.selector).text(t.count)},1e3)},humanCountDown:function(t){var n=setInterval(function(){t.duration=t.duration-t.interval;var o=moment(t.duration).format("mm:ss");return t.duration<t.limit?(clearInterval(n),void(null!==t.callback&&t.callback.call())):void e(t.selector).text(o)},1e3)},showNotification:function(t,n,o){var r=e("<div>"),i=e("<span>"),s=e("<i>");i.html(n),r.addClass("global-notification"),r.addClass(t),r.css("display","none"),r.append(s),r.append(i),e("body").append(r),e(".global-notification").fadeIn(),this.closeOnClickOut(r[0],!0),0==o||setTimeout(function(){e(".global-notification").fadeOut("normal",function(){e(this).remove()})},o)},isEmptyObject:function(t){var e=Object.prototype.hasOwnProperty;if(null==t)return!0;if(t.length&&t.length>0)return!1;if(0===t.length)return!0;for(var n in t)if(e.call(t,n))return!1;return!0},closeOnClickOut:function(t,n,r){n=!1,e(o).mouseup(function(o){e(t).is(":visible")&&0===e(t).has(o.target).length&&(n?e(t).fadeOut("normal",function(){e(this).remove()}):e(t).fadeOut(),null!=r&&r.call())})},numberDots:function(t){for(var e=new String(t),n="";e.length>3;)n="."+e.substr(e.length-3)+n,e=e.substring(0,e.length-3);return n=e+n},clearAllIntervals:function(){for(var t=n.setInterval("",9999),e=1;e<t;e++)n.clearInterval(e)},showModalWindow:function(t){if("Object"!==!{}.toString.call(t).slice(8,-1)){var n='<div class="modal-over-screen"></div><div class="box-modal-single">';n+='<a href="../images" class="close-modal-button"></a>',r(t.title)!=i&&(n+='<h4 class="title-modal-single">'+t.title+"</h4>"),n+='<div class="content-modal-single">'+t.content+"</div>",n+="</div>",e("body ").append(n),e(".box-modal-pqr").css({display:"none",position:"fixed","z-index":"99999",left:"50%",top:"50%",width:t.width-28,height:t.height-28,"margin-left":"-"+t.width/2+"px","margin-top":"-"+t.height/2+"px"}),e(".modal-over-screen").css({display:"none",position:"fixed",top:"0",left:"0",width:"100%",height:"100%","z-index":"9999","background-color":"rgba(0, 0, 0, 0.5)",color:"#FFF"}),e(".content-modal-pqr").css({width:"100%",height:"100%"}),e(".titulo-modal-pqr").css({"text-align":"left",margin:"0px",padding:"0px","font-family":"Open Sans","font-style":"italic","font-weight":"bold","font-size":"16px",color:"#E02229"}),e(".modal-over-screen").fadeIn(),e(".box-modal-pqr").fadeIn(),this.closeModalWindow(),"undefined"!=typeof callback&&callback.call()}},closeModalWindow:function(){var t=function(){e(this).remove()};e(o).ready(function(){e("body").delegate(".close-modal-button","click",function(n){n.preventDefault(),e(".content-modal-pqr").html(""),e(".modal-over-screen").fadeOut("normal",t),e(".box-modal-pqr").fadeOut("normal",t)}),e("body").delegate(".modal-over-screen","click",function(n){e(".content-modal-pqr").html(""),e(".modal-over-screen").fadeOut("normal",t),e(".box-modal-pqr").fadeOut("normal",t)})}),e(o).keyup(function(n){27==(n.which||n.keyCode)&&(e(".content-modal-pqr").html(""),e(".modal-over-screen").fadeOut("normal",t),e(".box-modal-pqr").fadeOut("normal",t))})},_closeModalWindow:function(){e(".box-modal-pqr .body").html(""),e(".modal-over-screen").fadeOut(),e(".box-modal-pqr").fadeOut()},htmlEntities:function(t){return String(t).replace(/&/g,"&amp;").replace(/</g,"&lt;").replace(/>/g,"&gt;").replace(/"/g,"&quot;")},jsonToObject:function(t){return t=t.replace(/'/g,'"'),JSON.parse(t,function(t,e){var o;return e&&"object"===(void 0===e?"undefined":r(e))&&"string"==typeof(o=e.type)&&"function"==typeof n[o]?new n[o](e):e})},randomFrom:function(t,e){var n,o,r=0,i=t.length;if(i)for(;--i&&r++<e;)n=t[o=Math.floor(Math.random()*(i-1))],t[o]=t[i],t[i]=n;return t.slice(-e)},customizeDate:function(){Date.prototype.getHoursTwoDigits=function(){var t=this.getHours();return t<10?"0"+t.toString():t.toString()},Date.prototype.getMinutesTwoDigits=function(){var t=this.getMinutes();return t<10?"0"+t.toString():t.toString()}},redirect:function(t){t!=i&&""!=t&&this.isUrl(t)?n.location=t:n.location.reload()},shuffle:function(t){for(var e,n,o=t.length-1;o>0;o--)e=Math.floor(Math.random()*(o+1)),n=t[o],t[o]=t[e],t[e]=n;return t},rtrim:function(t,e){if(null===t||t===i)return t;e||(e="\\s|\\&nbsp;");var n=new RegExp("("+e+")*$","g");return t.toString().replace(n,"")},ltrim:function(t,e){if(null===t||t===i)return t;e||(e="\\s|\\&nbsp;");var n=new RegExp("^("+e+")*","g");return t.toString().replace(n,"")},trim:function(t,e){return e||(e="\\s|\\&nbsp;"),this.ltrim(this.rtrim(t,e),e)},isUrl:function(t){return/^(http[s]?:\/\/(www\.)?|ftp:\/\/(www\.)?|www\.){1}([0-9A-Za-z-\.@:%_\+~#=]+)+(\/(.)*)?(\?(.)*)?/i.test(t)},pullUrl:function(t){var e=/((http[s]?:\/\/(www\.)?|ftp:\/\/(www\.)?|www\.){1}([0-9A-Za-z-\.@:%_\+~#=]+)+\.[a-zA-Z]{2,3}(\/([^\n\r\s])*)?(\?([^\n\r\s])*)?)/gi.exec(t);return"Array"==={}.toString.call(e).slice(8,-1)?e[0]:e},urlWrapLink:function(t){return t.replace(/((http[s]?:\/\/(www\.)?|ftp:\/\/(www\.)?|www\.){1}([0-9A-Za-z-\.@:%_\+~#=]+)+\.[a-zA-Z]{2,3}(\/([^\n\r\s])*)?(\?([^\n\r\s])*)?)/gi,'<a href="$&" target="_blank">$&</a>')},setSpinner:function(t,n){if(n||(n=""),t){var o=e(t).find(".wrapper-spinner").length?e(t).find(".wrapper-spinner"):e('<div class="wrapper-spinner">');o.html('<div class="inner-spinner"><div class="loader">Loading...</div></div>'),n.length&&o.find("> .inner-spinner").prepend("<p>"+n+"</p>"),o.appendTo(t),o.each(function(t,n){var o=e(n).parent(),r=o.outerWidth(!0);o.outerHeight(!0),e(n).css({display:"block",position:"absolute",opacity:"0.9",top:"0px",left:"0px",width:r,"min-height":"50px",height:"100%","z-index":"50"}).find(".inner-spinner").css({display:"block",position:"absolute",top:"50%",left:"50%"}).end().parent().css({position:function(t,e){var n=e;return"static"==n&&(n="relative"),n},"min-height":function(t){return e(n).css("min-height")}})})}},removeSpinner:function(t){t||(t={});var n={},o=(n=e.extend({},{time:0,callback:null,wrap:"body",direct:!1},t)).direct&&n.wrap?"> .wrapper-spinner":".wrapper-spinner",r=null;r=e.prototype.isPrototypeOf(n.wrap)?n.wrap.find(o):n.wrap?e(n.wrap).find(o):e(o),setTimeout(function(){r.remove(),"Function"==={}.toString.call(n.callback).slice(8,-1)&&n.callback.call()},n.time)},convertVideoEmbed:function(t,n){t=this.trim(t),n||(n="default");var o=!1;if(!this.isUrl(t))return"";var r=null,i={youtube:function(e){switch(r=/watch\?v\=/gi,e.toLowerCase()){case"videoid":r=/^(http[s]?:\/\/(www\.)?|ftp:\/\/(www\.)?|www\.){1}youtube\.com\/(watch\?v=|v\/|embed\/)/i;break;case"watch":r=/(v\/|u\/\w\/|embed\/|\&v=)/gi;break;case"embed":r||(r=r);break;default:r=""}t=t.replace(r,{embed:"embed/",swfobject:"v/",videoid:"","default":"embed/",watch:"watch?v="}[e])},"youtu.be":function(e){switch(r=/^http[s]?:\/\/youtu\.be\/([\w]+)/gi,e.toLowerCase()){case"videoid":r=/^(http[s]?:\/\/youtu\.be\/)/gi;break;case"embed":r||(r=r);break;default:r=""}t=t.replace(r,{embed:"https://www.youtube.com/embed/$1",swfobject:"https://www.youtube.com/v/$1",videoid:"","default":"https://www.youtube.com/embed/$1",watch:"https://www.youtube.com/watch?v=$1"}[e])},vimeo:function(t){},"default":function(t){}};return e.each(i,function(e,r){-1!==t.search(e)&&(i[e](n),o=!0)}),o||i["default"](n),t},formatDateSpanish:function(t,e){if(void 0===e&&(e=!1),!t instanceof Date)return!1;var n=t.getDate(),o=t.getMonth(),r=t.getFullYear(),i=["Enero","Febrero","Marzo","Abril","Mayo","Junio","Julio","Agosto","Septiembre","Octubre","Noviembre","Diciembre"][o]+" "+n+" de "+r;if(e){var s=n,a=o+1,l=r;1==s.length&&(s="0"+s),1==a.length&&(a="0"+a),i=l+"-"+a+"-"+s}return i},urlFull:function(e){var n="undefined"!=typeof t&&t.env.host?t.env.host:o.url;return!this.isUrl(n)||this.isUrl(e)?e:(e||(e=""),/^\//.test(e)||(e="/"+e),n+e)},showAlertBox:function(t){t||(t={});var n;n=e.extend({},{text:"",wrapper:"body",type:"",close:!0,closeTime:0,speedOpen:"slow",speedClose:"slow"},t);var o=e("<div>"),r='<i class="fa icon-alert"></i><span>'+n.text+"</span>";o.attr({"class":"alert-box-tp",tabindex:0,"data-alert":""}).css({display:"none"}).addClass(n.type),n.close&&(r+='<a href="#" class="close">&times;</a>'),o.html(r),e(n.wrapper).find("> .alert-box-tp").length?(o=e(n.wrapper).find("> .alert-box-tp")).find("> span").html(n.text).end().addClass(n.type).slideDown(n.speedOpen):(e(n.wrapper).prepend(o),o.slideDown(n.speedOpen)),n.closeTime>0&&e.isNumeric(n.closeTime)&&o.delay(n.closeTime).slideUp(n.speedClose),o.foundation("alert","reflow")},showNoticeBox:function(t){t||(t={});var n;n=e.extend({},{text:"",wrapper:"body",type:"",close:!0,closeTime:0,speedOpen:"slow",speedClose:"slow"},t);var o=e("<div>"),r='<i class="fa icon-alert"></i><span>'+n.text+"</span>";o.attr({"class":"notice-box-tp",tabindex:0,"data-alert":""}).css({display:"none"}).addClass(n.type),n.close&&(r+='<a href="#" class="close">&times;</a>'),o.html(r),console.log(" -> ",n.wrapper,e(n.wrapper).find(".notice-box-tp")),e(n.wrapper).find(".notice-box-tp").length?(o=e(n.wrapper).find(".notice-box-tp")).find("> span").html(n.text).end().addClass(n.type).slideDown(n.speedOpen):(e(n.wrapper).prepend(o),o.slideDown(n.speedOpen)),n.closeTime>0&&e.isNumeric(n.closeTime)&&o.delay(n.closeTime).slideUp(n.speedClose),o.foundation("alert","reflow")},anchorJumpTo:function(t){t||(t={});var o;o=e.extend({},{parentDelegate:"body",anchorLink:"",duration:500,easing:"swing",complete:null,gutter:0,activation:!1},t);var r="";(r=e.prototype.isPrototypeOf(o.parentDelegate)?o.parentDelegate:e(o.parentDelegate)).on("click",o.anchorLink,function(t){t.preventDefault(),$target=e(e(this).attr("href")),navigator.userAgent.match(/(iPod|iPhone|iPad|Android)/)?n.scrollTo(0,$target.offset().top+o.gutter):e("html, body").animate({scrollTop:$target.offset().top+o.gutter+"px"},{duration:o.duration,easing:o.easing,complete:o.complete}),o.activation&&(r.find(o.anchorLink).parent().removeClass("active"),e(this).parent().addClass("active"))})},strToBool:function(t){return/^(true|1)$/i.test(t.toString())},stripTags:function(t,e){if(e||(e="a-z0-9"),null===t||t===i)return t;var n=new RegExp("(<\\?["+e+"]*(\\s[^>]*)?\\?(>|$)|<!\\[["+e+"]*\\[|\\]\\]>|<!DOCTYPE[^>]*?(>|$)|<\\!\\-\\-[\\s\\S]*?(\\-\\->|$)|<["+e+"\\?\\!\\/](["+e+"\\_\\:\\.])*(\\s[^>]*)?(>|$))","gi");return t.replace(n,"")},strToNickname:function(t,e){return e||(e="@"),e+t},showMore:function(t){t||(t={});var n,r={parentDelegate:o,container:".container-more",maxlen:150,toggle:!1};n=e.extend({},r,t);var i,s="",a="",l="";if(!(s=e.prototype.isPrototypeOf(n.container)?n.container:e(n.container)).find(".wrapper-more").length){s.wrapInner('<div class="wrapper-more"></div>'),a=s.find(".wrapper-more");var u=e('<a href="#" class="link-more">').text("Ver más"),c=e('<a href="#" class="link-less">').text("Ver menos");if(u.appendTo(s),c.appendTo(s),i=a.html(),a.text().length>n.maxlen&&(l=a.text().slice(0,n.maxlen)+"...",a.text(l)),u.click(function(t){t.stopPropagation(),t.preventDefault(),a.html(i),u.hide(),c.show()}),c.click(function(t){t.stopPropagation(),t.preventDefault(),a.text(l),u.show(),c.hide()}),a.text().length<n.maxlen)return u.hide(),void c.hide();u.show(),c.hide()}},getCsrf:function(){return{getCookie:function(t){var e=null;if(o.cookie&&""!=o.cookie)for(var n=o.cookie.split(";"),r=0;r<n.length;r++){var i=jQuery.trim(n[r]);if(i.substring(0,t.length+1)==t+"="){e=decodeURIComponent(i.substring(t.length+1));break}}return e},sameOrigin:function(t){var e="//"+o.location.host,n=o.location.protocol+e;return t==n||t.slice(0,n.length+1)==n+"/"||t==e||t.slice(0,e.length+1)==e+"/"||!/^(\/\/|http:|https:).*/.test(t)},safeMethod:function(t){return/^(GET|HEAD|OPTIONS|TRACE)$/.test(t)}}},checkSession:function(t){t=t===i||t;var n=e('meta[name="login-tp"]').attr("content");return 1===parseInt(n)||(!0===t&&this.redirect(),!1)},getState:function(t){switch(t){case"progress":return 1;case"review":return 2;case"cancelled":return 3;case"live":return 4;case"correction":return 5;case"confirm":return 6;case"confirmed":return 7;case"active":return 8;case"inactive":return 9;case"feedback":return 10;case"complete":return 11;case"qualified":return 12;case"removed":return 13;case"pending":return 14;case"evaluated":return 15;case"closed":return 16;default:return"Not state identified"}},getOrientation:function(t){switch(t){case"internal":return 1;case"external":return 2;default:return"Not orientation identified"}},dv:function(){return{avatar:"http://static.tuproyecto.com/images/svg/no-user-image.svg"}},renderSocialBtns:function(){n.twttr&&n.twttr.widgets&&n.twttr.widgets.load(),n.FB&&n.FB.XFBML&&n.FB.XFBML.parse(),n.IN&&"function"==typeof n.IN.parse&&n.IN.parse()},maxLen:function(t,e,n){if("String"!=={}.toString.call(t).slice(8,-1))return!1;e||(e=t.length),n||(n="...");var o=t.slice(0,e);return t.length!=o.length&&(o+="..."),o},codInDoc:function(t){return _.findIndex(n._tp.inDocs,function(e,o,r){return _.findKey(n._tp.getTypeAttached,function(e,n,o){return e==t})==e})},formatTime:function(t){var e=parseInt(t),n=Math.floor(e/3600),o=Math.floor((e-3600*n)/60)+60*n,r=e-3600*n-60*o;return r<10&&(r="0"+r),o+":"+r},getCookie:function(t){var e=null;if(o.cookie&&""!=o.cookie)for(var n=o.cookie.split(";"),r=0;r<n.length;r++){var i=jQuery.trim(n[r]);if(i.substring(0,t.length+1)==t+"="){e=decodeURIComponent(i.substring(t.length+1));break}}return e},parseCookies:function(t){t||(t=o&&o.cookie);var e={};return t&&t.split(";").forEach(function(t){var n=t.split("=");e[n.shift().trim()]=decodeURI(n.join("="))}),e},validateMathExpressions:function(t){var e=[];return/\(?(\(?(p\d+)?([xy]?\d+)?((\s*[\+\-\*\/]\s*)(p\d+)?([xy]?\d+)?)+\)?)+\)?/g.test(t)&&(e=t.match(/((p\d+)?[xy]?\d+)|(\s*[\+\-\*\/]\s*)|(\((\(?(p\d+)?[xy]?\d+(\s*[\+\-\*\/]\s*(p\d+)?([xy]?\d+)?)+\)?)+\))/g),_.each(e,function(t,n){/^\(.+\)$/.test(t)&&(e[n]=this.validateMathExpressions(t.replace(/^\(|\)$/,"")))}.bind(this))),e},inStar:function(t){return(t=parseFloat(t))>=4.3&&t<=5?5:t>=3.3&&t<=4.2?4:t>=2.3&&t<=3.2?3:t>=1.3&&t<=2.2?2:t>=.3&&t<=1.2?1:0},inStarHalf:function(t){return(t=parseFloat(t))>=4.3&&t<4.8?5:t>=3.3&&t<3.8?4:t>=2.3&&t<2.8?3:t>=1.3&&t<1.8?2:t>=.3&&t<.8?1:0},imageDefault:function(t,e){e||(e=""),t.getAttribute("src")!=e&&t.setAttribute("src",e)},argIsRequired:function(t,e){throw t||(t="Missing parameter."),new Error(t)}}})}).call(this,t(36),"undefined"!=typeof global?global:"undefined"!=typeof self?self:"undefined"!=typeof window?window:{})},{36:36}],53:[function(t,e,n){"use strict";var o="function"==typeof Symbol&&"symbol"==typeof Symbol.iterator?function(t){return typeof t}:function(t){return t&&"function"==typeof Symbol&&t.constructor===Symbol&&t!==Symbol.prototype?"symbol":typeof t};(function(){var t=function(){return{getState:{progress:1,review:2,cancelled:3,live:4,correction:5,confirm:6,confirmed:7,active:8,inactive:9,feedback:10,complete:11,qualified:12,removed:13,pending:14,evaluated:15,closed:16,rejected:25,returned:26,finalized:29,to_finalize:30},getModule:function(t){return{forum:1,wall:2,header:3,banner:4,sitemap:7,projects:9,calendar:13,blog:14,mentoring:20,surveys:21,users:22,teams:23,learn:24,marketplace:25,calls:26,register:29,discussion:30,comment:31}[t]},getResource:function(t){return{"foro.gestion":1,"foro.comentario":2,"muro.gestion":3,"muro.comentario":4,"mentoria.gestion":6,"mentoria.comentario":5,"proyectos.gestion":7,"proyectos.comentario":8,"blog.gestion":9,"blog.comentario":10,"discusion.gestion":11,"discusion.comentario":12,"producto.gestion":13,"convocatoria.gestion":14,"eventos.gestion":15,"aprende.gestion":16}[t]},typeEvent:{mentoring:1,call:2,meeting:3},thumbs:{avatar:function(){return"https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/svg/no-user-image.svg"},global:function(){return"https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/svg/no-image.svg"},creditCards:function(){return"https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/general/aprende-payment-cards.png"},cvv:function(){return"https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/general/aprende-payment-card-2.png"},preloadEntry:function(){return"https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/svg/wall-post-basic-content-loader.svg"},preloadItem:function(){return"https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/svg/wall-general-content-loader.svg"}},product:{"class":{product:1,reward:2}},getClassEntrepreneurship:{idea:1,entrepreneurship:2,group:3,company:4,grouptwo:5},getTypeAttached:{pdf:1,youtube:2,flash:3,vimeo:4,html:5,imagen:6,gallery:7},docAttached:{image:5,curriculum:10},typePart:{seller:1,purchaser:2},typeUser:{person:1,entity:2},typeProgram:{internal:1,external:2},getRole:{admin:2,mentor:7,seller:14},orientationProgram:{entity:1,user:2},getOrientationSpace:{user:1,project:2},inDocs:["pdf","doc","docx","xls","xlsx","ppt","pptx"],inVideos:["swf","flash","youtube","vimeo","html","mp4","webm","ogg","3gp","flv"],typeQuestionSurvey:{open:1,single:2,multiple:3,upload:4,matriz:5},classQuestionSurvey:{visible:1,hidden:2},typeQuestionField:{singleText:1,longText:2,number_format:3,full_year:4,cities:5,pass_confirm:6,agree_terms:7,email:8,url:9,url_simple:10,image:11,image_multiple:12,attachment:13,date:14,select:15,ciiu:16,education_level:17,economic_sector:18,currency:19,single_check:20,multiple_check:21,phone:22,percentage:23,integer:24,identification:25,before_date:26,negative_currency:27},getInstitution:{terpel:37,ecopetrol:53},typeNotify:{general:1,friendship:2,like:3,favorite:4,discussion:5},getTypePayment:{accord:1,voucher:2},currencyMasks:{cop:"currency-mask-cop",usd:"currency-mask-usd"},ncurrencyMasks:{cop:"ncurrency-mask-cop",usd:"ncurrency-mask-usd"},typeItemMentoring:{mentor:1,entrepreneurship:2},typeItemEvaluation:{select:1,"boolean":2,stars:3},typePrivacy:{"private":1,"public":2},classProduct:{product:1,reward:2,service:3},modalityProduct:{virtual:1,blended:2,presential:3},levelEducation:{other:7,baccalaureate:8},messages:{typeError:"{file} tiene una extensión inválida. Extensiones válidas {extensions}.",sizeError:"{file} es demasiado grande, el tamaño máximo de archivo es {sizeLimit}.",minSizeError:"{file} es demasiado pequeño, el tamaño mínimo de archivo es {minSizeLimit}.",emptyError:"{file} está vacío, por favor seleccione los archivos nuevamente sin él.",noFilesError:"No hay archivos para cargar",tooManyItemsError:"Demasiados artículos ({netItems}) sería cargado. Límite de artículo es {itemLimit}.",maxHeightImageError:"La imagen es muy alta.",maxWidthImageError:"La imagen es muy amplia.",minHeightImageError:"La imagen no es lo suficientemente alta",minWidthImageError:"La imagen no es lo suficientemente amplia",retryFailTooManyItems:"Error de reintentos - ha alcanzado el límite de su archivo.",onLeave:"Los archivos se cargan, si se va ahora, la carga se cancelará.",unsupportedBrowserIos8Safari:"Error irrecuperable: este navegador no permite la carga de archivos de ningún tipo debido a errores graves en iOS8 Safari. Utilice iOS8 Chrome hasta que Apple resuelva estos problemas."},text:{fileInputTitle:"Carga un archivo",failUpload:"La carga falló",paused:"Pausado",waitingForResponse:"Procesando..."},getTypeID:{cc:1,ce:2,nit:3,ti:4,p:5,rc:6,nui:7},getTypeSpecialty:{other:16},confirmMessage:"Estás seguro que quieres eliminar {filename}?"}}.call(this);"function"==typeof define&&define.amd?define(function(){return t}):"object"===("undefined"==typeof e?"undefined":o(e))&&e.exports?e.exports=n["default"]=t:window._tp=t}).call(void 0)},{}],54:[function(t,e,n){(function(o){"use strict";var r="function"==typeof Symbol&&"symbol"==typeof Symbol.iterator?function(t){return typeof t}:function(t){return t&&"function"==typeof Symbol&&t.constructor===Symbol&&t!==Symbol.prototype?"symbol":typeof t};window.app||(window.app={}),function(i){"function"==typeof define&&define.amd?define(["jquery","underscore","backbone"],i):"object"===("undefined"==typeof e?"undefined":r(e))&&e.exports?n=e.exports=i("undefined"!=typeof window?window.jQuery:"undefined"!=typeof o?o.jQuery:null,t(47),t(4)):i(jQuery,window._,window.Backbone)}(function(t,e,n){return window.app.NotificationModel=n.Model.extend({urlRoot:function(){return window.Misc.urlFull(Route.route("notificaciones.index"))},idAttribute:"_id",defaults:{title:"",content:"",image:"",created:""},initialize:function(t,e){},validate:function(t){}}),window.app.NotificationModel})}).call(this,"undefined"!=typeof global?global:"undefined"!=typeof self?self:"undefined"!=typeof window?window:{})},{4:4,47:47}],55:[function(t,e,n){(function(o){"use strict";var r="function"==typeof Symbol&&"symbol"==typeof Symbol.iterator?function(t){return typeof t}:function(t){return t&&"function"==typeof Symbol&&t.constructor===Symbol&&t!==Symbol.prototype?"symbol":typeof t};window.app||(window.app={}),function(i){"function"==typeof define&&define.amd?define(["jquery","underscore","backbone"],i):"object"===("undefined"==typeof e?"undefined":r(e))&&e.exports?n=e.exports=i("undefined"!=typeof window?window.jQuery:"undefined"!=typeof o?o.jQuery:null,t(47),t(4)):i(jQuery,window._,window.Backbone)}(function(t,e,n){return window.app.GeneralNotifyView=n.View.extend({tagName:"li",className:"without-read",template:e.template(t("#general-notification-tpl").html()||""),templateFriendship:e.template(t("#friendship-notification-tpl").html()||""),templateLike:e.template(t("#like-notification-tpl").html()||""),templateFavorite:e.template(t("#like-notification-tpl").html()||""),events:{"click .toNotifyLink":"onToLink","click .remove-notify":"onHide"},parameters:{renderTemplate:"template"},initialize:function(t){void 0!=t&&e.isObject(t.parameters)&&(this.parameters=e.extend({},this.parameters,t.parameters)),this.configAlert={wrapper:"#main-wrap",closeTime:6e3,speedOpen:500,speedClose:500},this.listenTo(this.model,"change",this.render),this.listenTo(this.model,"destroy",this.remove),this.listenTo(this.model,"request",this.loadSpinner)},render:function(){var t=this.model.toJSON();return this.$el.html(this[this.parameters.renderTemplate](t)).fadeIn("fast"),this.model.attributes.readBy&&this.$el.toggleClass("without-read",!this.model.get("readBy").length),this.model.attributes.read&&this.$el.toggleClass("without-read",!this.model.get("read")),this},remove:function(){var t=this;this.$el.fadeOut("normal",function(){t.$el.remove()})},loadSpinner:function(){window.Misc.setSpinner(this.$el)},responseServer:function(t,e,n){window.Misc.removeSpinner({wrap:this.$el,direct:!1})},onToLink:function(t){(this.model.attributes.readBy&&!this.model.get("readBy").length||!this.model.get("read"))&&this.model.save({},{patch:!0,wait:!0,success:function(t,e,n){}})},onHide:function(t){t.preventDefault(),this.model.destroy({wait:!0})}}),window.app.GeneralNotifyView})}).call(this,"undefined"!=typeof global?global:"undefined"!=typeof self?self:"undefined"!=typeof window?window:{})},{4:4,47:47}],56:[function(t,e,n){(function(o){"use strict";var r="function"==typeof Symbol&&"symbol"==typeof Symbol.iterator?function(t){return typeof t}:function(t){return t&&"function"==typeof Symbol&&t.constructor===Symbol&&t!==Symbol.prototype?"symbol":typeof t};window.app||(window.app={}),function(i){"function"==typeof define&&define.amd?define(["jquery","underscore","backbone"],i):"object"===("undefined"==typeof e?"undefined":r(e))&&e.exports?n=e.exports=i("undefined"!=typeof window?window.jQuery:"undefined"!=typeof o?o.jQuery:null,t(47),t(4)):i(jQuery,window._,window.Backbone)}(function(t,e,n){return window.app.NotifyViewList=n.View.extend({el:".container-notifications",events:{"opened.fndtn.dropdown":"onOpened"},parameters:{NotifyView:window.app.GeneralNotifyView,renderTemplate:"template"},initialize:function(t){e.bindAll(this,"beforeRender","render","afterRender"),void 0!=t&&e.isObject(t.parameters)&&(this.parameters=e.extend({},this.parameters,t.parameters)),this.$noResults=this.$(".no-results-filter"),this.$wrapperData=this.$(".notifications-list");var n=this;this.render=e.wrap(this.render,function(t){return n.trigger("beforeRender"),t(),n.trigger("afterRender"),n}),this.listenTo(this.collection,"add",this.addOne),this.listenTo(this.collection,"reset",this.addAll),this.on("beforeRender",this.beforeRender),this.on("afterRender",this.afterRender),this.collection.fullCollection=null,this.collection.switchMode("client",{fetch:!1,resetState:!0,models:this.collection.models}),this.collection.getFirstPage(),this.collection.length&&(this.$noResults.css("display","none"),this.$noResults.toggleClass("hidesoft",!this.collection.length))},render:function(){},beforeRender:function(){},afterRender:function(){this.ready()},ready:function(){},addOne:function(t){var e=this.parameters.renderTemplate;switch(t.get("type")){case window._tp.typeNotify.like:e="templateLike";break;case window._tp.typeNotify.favorite:e="templateFavorite"}var n=new this.parameters.NotifyView({model:t,parameters:{renderTemplate:e}});this.$wrapperData.append(n.render().el)},addAll:function(){this.collection.length||(this.$noResults.fadeIn("fast"),this.$noResults.toggleClass("hidesoft",!this.collection.length)),this.collection.fullCollection.length,this.collection.state.pageSize,t(window).scrollTop(0),this.$wrapperData.html(""),this.collection.forEach(this.addOne,this)},onOpened:function(t){this.$el.siblings(".notification-notify").find(".quantity-value").fadeOut("fast")}}),window.app.NotifyViewList})}).call(this,"undefined"!=typeof global?global:"undefined"!=typeof self?self:"undefined"!=typeof window?window:{})},{4:4,47:47}],57:[function(t,e,n){(function(e){"use strict";function n(t){return t&&t.__esModule?t:{"default":t}}function o(t){console.log("renderGeneralNotify::",t),t.count&&(0,u["default"])(".general-notify-quantity").append(a["default"].template(document.querySelector("#count-notify-tpl").innerHTML||"")({count:t.count})),t.notifications&&document.querySelectorAll(".notification-opt-notify").forEach(function(e){new T["default"]({el:e,collection:new P["default"](t.notifications),parameters:{renderTemplate:"template"}})})}function r(t){console.log("renderFriendshipNotify::",t),t.count&&(0,u["default"])(".friendship-notify-quantity").append(a["default"].template(document.querySelector("#count-notify-tpl").innerHTML||"")({count:t.count})),t.notifications&&document.querySelectorAll(".friendship-opt-notify").forEach(function(e){new T["default"]({el:e,collection:new P["default"](t.notifications),parameters:{renderTemplate:"templateFriendship"}})})}function i(t){if(R===j)return console.log("Notifications are not supported for this Browser/OS version yet."),!1;if(R===O){var e=new Notification(t.title,{body:t.content,icon:t.icon});e.onshow=function(){setTimeout(function(){e.close()},1e4)},e.onclick=function(){t.url&&C["default"].redirect(C["default"].urlFull(t.url)),e.close()}}}var s=t(47),a=n(s),l="undefined"!=typeof window?window.jQuery:"undefined"!=typeof e?e.jQuery:null,u=n(l),c=t(31),d=n(c),h=t(4),p=n(h),f=t(3),m=n(f),y=t(37),g=n(y),v=t(52),C=n(v),w=t(53),b=n(w),A=t(51),_=n(A),E=t(49),k=n(E),x=t(55),H=(n(x),t(56)),T=n(H),S=t(54),D=(n(S),t(50)),P=n(D);t(33),t(30),p["default"].PageableCollection=m["default"],u["default"].ajaxSetup({cache:!1,headers:{"X-CSRF-TOKEN":(0,u["default"])('meta[name="csrf-token"]').attr("content")}}),e._tp=b["default"],e.Misc=C["default"],e.Route=_["default"],e.moment=d["default"];var M=g["default"].connect(window.location.host+":"+k["default"].port+"/nsp-notify",{forceNew:!0}),O="granted",j="unknown",R=Notification.permission,N=C["default"].getCookie("_user_id");M.on("connect",function(){M.emit("checkuser",{id:N})}),M.on("notification-channel:App\\Events\\Notification",function(t){i(t)}),M.on("sendNotifications",function(t,e,n){switch(n){case b["default"].typeNotify.general:o({notifications:t,count:e});break;case b["default"].typeNotify.friendship:r({notifications:t,count:e});break;default:o({notifications:t,count:e})}}),window.addEventListener("load",function(){R!==O&&Notification.requestPermission(function(t){console.log("Permitio Notificaciones")})},!1)}).call(this,"undefined"!=typeof global?global:"undefined"!=typeof self?self:"undefined"!=typeof window?window:{})},{3:3,30:30,31:31,33:33,37:37,4:4,47:47,49:49,50:50,51:51,52:52,53:53,54:54,55:55,56:56}]},{},[57]);
>>>>>>> b8b5cc12d09f04fc7afbea4e9da5b4c74ea220ec
