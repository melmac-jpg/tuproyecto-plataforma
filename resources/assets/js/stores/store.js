// resources/assets/js/stores/store.js
import { createStore, combineReducers, applyMiddleware } from 'redux';
import { composeWithDevTools } from 'redux-devtools-extension/developmentOnly';
import thunkMiddleware from 'redux-thunk';
import apiMiddleware from '../middleware/api';
import Immutable from 'immutable';
import { initializeStore, middleware as paginateMiddleware } from '@orange-marmalade/paginate-this';

// compose
const composeEnhancers = composeWithDevTools({});

// reducers
import * as reducers from './';

const rootReducer = combineReducers(reducers);

export default function factoryStore(preloadedState) {

    const store = createStore( rootReducer, Immutable.fromJS(preloadedState), composeEnhancers(
        applyMiddleware(thunkMiddleware, apiMiddleware, paginateMiddleware.spill)
    ));

    initializeStore(store);

    return store;
}
