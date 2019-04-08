// resources/assets/js/pages/messaging.js
import React from 'react';
import { Link } from 'react-router-dom';
import NoSSR from 'react-no-ssr';

const Loading = () => <span>Cargando...</span>

const Messaging = () => (
	<div>
		<h1>Esta es la pagina del Chat <Link to="/otra" >Ir a otra pagina</Link></h1>
	</div>
);

export default Messaging
