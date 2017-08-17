// resources/assets/js/stores/payment.js
import qs from 'qs';
import 'isomorphic-fetch';

const initialState = {
	purchaser: {},
	token: {},
};

// actions type
export const types = {
	CREATE_CARD_TOKEN: 'CREATE_CARD_TOKEN',
	SEND_DATA: 'SEND_DATA'
};

// action creators
export const actionCreators = {
	getCardToken : (formData = {}) => (dispatch, getState) => {
		const apiKey = 'pk_test_PusmBBxmdVmMBWs42wQvDa2q';
		formData.key = apiKey;

		console.log( 'actionCreator::', formData );

		return fetch('https://api.stripe.com/v1/tokens', {
			method: 'POST',
			headers: {
				"Content-type": "application/x-www-form-urlencoded; charset=UTF-8"
			},
			body: qs.stringify(formData)
		})
		.then((resp) => {
			return resp.json();
		})
		.then((data) => {
			dispatch({
				type: types.CREATE_CARD_TOKEN,
				payload: { token: data }
			});
		})
		.catch((error) => {
			console.log('Request failed', error);
		});
	}
};

// reducer
export default function reducer (state = initialState, action) {
	const { type, payload } = action;

	switch(type) {
		case types.CREATE_CARD_TOKEN :
			return Object.assign({}, state, {token: payload.token});

		default :
			return state;
	}
}
