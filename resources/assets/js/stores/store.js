// resources/assets/js/stores/store.js
import { createStore, combineReducers, applyMiddleware } from 'redux';
import { composeWithDevTools } from 'redux-devtools-extension/developmentOnly';
import thunkMiddleware from 'redux-thunk';
import apiMiddleware from '../middleware/api';
import { createPaginator } from 'violet-paginator';

// compose
const composeEnhancers = composeWithDevTools({});

// reducers
import * as reducers from './';

const rootReducer = combineReducers({
    ...reducers,
    recipes: createPaginator({
        listId: 'recipes'
    })
});

export default function factoryStore (preloadedState) {

    const store = createStore( rootReducer, preloadedState, composeEnhancers(
        applyMiddleware(thunkMiddleware, apiMiddleware)
    ));

    return store;
}
