// resources/server/ssrender.js
// dependencies require
const config = require( getAssetsPath('config/config', __dirname) ),
	  React = require('react'),
	  ReactDOMServer = require('react-dom/server'),
	  { StaticRouter } = require('react-router-dom'),
	  { matchRoutes, renderRoutes } = require('react-router-config');

const routes = require( getAssetsPath('js/routers/reactroutes', __dirname) );

const store = require( getAssetsPath('js/stores/store', __dirname) ),
	  { Provider } = require('react-redux');

const handlerRequest = (req, res) => {
	const branch = matchRoutes(routes.default, req.url);
	const promises = branch.map(({route}) => {
		let fetchData = route.component.fetchData;

		return fetchData instanceof Function ? fetchData(store) : Promise.resolve(null);
	});

	return Promise.all(promises).then((data) => {
		let context = {};

		const markup = ReactDOMServer.renderToString(
			<Provider store={store}>
				<StaticRouter basename="/plataforma/public" location={req.url} context={context} >
					{renderRoutes( routes.default )}
				</StaticRouter>
			</Provider>
		);

		if (context.url) {
			res.writeHead(301, {
				Location: context.url
			});

			return res.end();
		}

		return res.status(context.statusCode || 200).send(markup);
	});
}

module.exports = function (app) {

	app.post('/messaging', (req, res) => {
		return handlerRequest(req, res);
	});

	// universal routing and rendering
	app.post('*', (req, res) => {
		return handlerRequest(req, res);
	});
}
