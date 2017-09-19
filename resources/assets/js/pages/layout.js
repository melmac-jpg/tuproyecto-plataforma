// resources/assets/js/pages/layout.js
import React from 'react';
import { Link } from 'react-router-dom';
import { renderRoutes } from 'react-router-config';
import qs from 'qs';

const Layout = ({ route, location }) => (
	<div className="layout-components">
		{renderRoutes(
			route.routes,
			{ queryParams: qs.parse(location.search, { ignoreQueryPrefix: true }) }
		)}
	</div>
);

export default Layout
