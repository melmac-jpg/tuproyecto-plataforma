// resources/assets/js/routers/reactroutes.js

// Page components
import Layout from '../pages/layout';
import IndexPage from '../pages/indexpage';
import Messaging from '../pages/messaging';
import Payment from '../pages/payment';
import NotFoundPage from '../pages/notfound';
import Otra from '../pages/otra';

const routes = [
	{	component: Layout,
		routes: [
			// {
			// 	path: '/',
			// 	exact: true,
			// 	component: IndexPage
			// },
			{
				path: '/messaging',
				component: Messaging
			},
			{
				path: '/comprar',
				component: Payment
			},
			{
				path: '/otra',
				component: Otra
			},
			{
				path: '*',
				component: NotFoundPage
			}
		]
	}
];

export default routes
