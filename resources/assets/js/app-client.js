// resources/assets/js/app-client.js
import initApp from './init-app';
import React from 'react';
import ReactDOM from 'react-dom';
import { BrowserRouter } from 'react-router-dom';
import { renderRoutes } from 'react-router-config';
import routes from './routers/reactroutes';

import { Provider } from 'react-redux';
import factoryStore from './stores/store';

const preloadedState = window.__PRELOADED_STATE__;

// Allow the passed state to be garbage-collected
delete window.__PRELOADED_STATE__;

const AppClient = () => (
	<Provider store={factoryStore(preloadedState)}>
		<BrowserRouter basename="/plataforma/public">
			{renderRoutes(routes)}
		</BrowserRouter>
	</Provider>
);

window.onload = () => {
	ReactDOM.render(<AppClient />, document.getElementById('wrap-components'), () => {
		// initialize app plugins
		initApp();
	});
};
