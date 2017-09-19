// resources/assets/js/stores/store.js
import { createStore, combineReducers, applyMiddleware } from 'redux';
import { composeWithDevTools } from 'redux-devtools-extension/developmentOnly';
import thunkMiddleware from 'redux-thunk';

// compose
const composeEnhancers = composeWithDevTools({});

// reducers
import * as reducers from './';

const rootReducer = combineReducers(reducers);

export default function factoryStore (initialData) {

	const store = createStore( rootReducer, initialData, composeEnhancers(
		applyMiddleware(thunkMiddleware)
	));

	return store;
}
