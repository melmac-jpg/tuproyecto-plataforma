// resources/assets/js/components/layout.js
import React from 'react';
import { Link } from 'react-router-dom';
import { renderRoutes } from 'react-router-config';

const Layout = ({ route }) => <div className="layout-components">{renderRoutes( route.routes )}</div>

export default Layout
