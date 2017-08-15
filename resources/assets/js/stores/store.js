// resources/assets/js/stores/store.js
import { createStore, applyMiddleware, combineReducers } from 'redux';
import { composeWithDevTools } from 'redux-devtools-extension';
import thunkMiddleware from 'redux-thunk';

// reducers
import * as reducers from './';

const rootReducer = combineReducers(reducers);

export default function factoryStore (initialData) {

	const store = createStore( rootReducer, initialData, applyMiddleware(thunkMiddleware) );

	return store;
}
