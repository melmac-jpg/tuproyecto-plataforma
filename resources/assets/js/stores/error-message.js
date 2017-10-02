// resources/assets/js/stores/error-message.js
const initialState = {
	type: '',
	message: '',
	showAlert: false
};

// action types
export const types = {
	'SET_ERROR_MESSAGE': '@@error/SET_ERROR_MESSAGE'
};

// action creators
export const actionCreators = {
	errorMessage : (error) => ({
		type: types.SET_ERROR_MESSAGE,
		payload: error,
		error: true
	})
};

// custome error object
export function TypedError (message, ...args) {
	this.name = 'TypedError';
	this.message = message || 'Something went wrong.';
	this.stack = (new Error()).stack;
	this.type = args.shift() || 'warning';
}
TypedError.prototype = Object.create(Error.prototype);
TypedError.prototype.constructor = TypedError;

// reducer
export default function reducer (state = initialState, action) {
	const { type, payload, error } = action;

	switch(type) {
		case types.SET_ERROR_MESSAGE:
			return {...state, ...payload, showAlert: true};
		default:
			return state;
	}
}
