// resources/assets/js/routers/reactroutes.js

// Components
import Layout from '../components/layout';
import IndexPage from '../components/indexpage';
import Messaging from '../components/messaging';
import NotFoundPage from '../components/notfoundpage';
import Otra from '../components/otra';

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
