// resources/assets/js/routers/reactroutes.js

// Page components
import Layout from '../pages/layout';
import IndexPage from '../pages/indexpage';
import Messaging from '../pages/messaging';
import Payment from '../pages/payment';
import Wall from '../pages/wall';
import NotFoundPage from '../pages/notfound';

const routes = [
    {   component: Layout,
        routes: [
            // {
            //  path: '/',
            //  exact: true,
            //  component: IndexPage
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
                path: '/comunidad',
                component: Wall
            },
            {
                path: '*',
                component: NotFoundPage
            }
        ]
    }
];

export default routes
