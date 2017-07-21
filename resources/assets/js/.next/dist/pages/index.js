'use strict';

Object.defineProperty(exports, "__esModule", {
	value: true
});

var _react = require('react');

var _react2 = _interopRequireDefault(_react);

var _link = require('next/dist/lib/link.js');

var _link2 = _interopRequireDefault(_link);

function _interopRequireDefault(obj) { return obj && obj.__esModule ? obj : { default: obj }; }

var _jsxFileName = '/Applications/XAMPP/xamppfiles/htdocs/plataforma/resources/assets/js/pages/index.js?entry';

exports.default = function () {
	return _react2.default.createElement('div', {
		__source: {
			fileName: _jsxFileName,
			lineNumber: 5
		}
	}, 'Esta es un componente de next ', _react2.default.createElement(_link2.default, { href: '/otra', __source: {
			fileName: _jsxFileName,
			lineNumber: 5
		}
	}, _react2.default.createElement('a', {
		__source: {
			fileName: _jsxFileName,
			lineNumber: 5
		}
	}, 'Ir a otra pagina')));
};