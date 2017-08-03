// resources/assets/js/components/approutes.js
import React from 'react';
import ReactDOM from 'react-dom';
import { BrowserRouter } from 'react-router-dom';
import { renderRoutes } from 'react-router-config';
import routes from './routers/reactroutes';

import { Provider } from 'react-redux';
import store from './stores/store';

const AppRouter = () => (
	<Provider store={store}>
		<BrowserRouter basename="/plataforma/public">
			{renderRoutes(routes)}
		</BrowserRouter>
	</Provider>
);

window.onload = () => {
	ReactDOM.render(<AppRouter />, document.getElementById('wrap-components'));
};
