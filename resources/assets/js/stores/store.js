// resources/assets/js/stores/store.js
import { createStore, combineReducers, applyMiddleware } from 'redux';
import { composeWithDevTools } from 'redux-devtools-extension/developmentOnly';
import thunkMiddleware from 'redux-thunk';
import apiMiddleware from '../middleware/api';
import { initializeStore, middleware as paginateMiddleware } from '@orange-marmalade/paginate-this';

// define middlewares to pass when to create the store of redux
const middlewares = [thunkMiddleware, apiMiddleware];

if( process.env.NODE_ENV !== 'production' && typeof window !== 'undefined' ) {
    middlewares.push(paginateMiddleware.spill);
}
const mainMiddleware = midds => applyMiddleware.apply(null, midds);

// compose
const composeEnhancers = composeWithDevTools({});

// reducers
import * as reducers from './';

const rootReducer = combineReducers(reducers);

export default function factoryStore(preloadedState) {

    const store = createStore( rootReducer, preloadedState, composeEnhancers(
        mainMiddleware(middlewares)
    ));

    initializeStore(store);

    return store;
}
