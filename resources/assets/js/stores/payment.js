// resources/assets/js/stores/payment.js
import qs from 'qs';
import { pick } from 'lodash';
import $ from 'jquery';
import Misc from '../helpers/misc';
import Globalize from 'globalize';
import laroute from '../helpers/laroute.js';
import 'isomorphic-fetch';

const initialState = {
	key: '',
	title: '',
	pricing: '',
	detail: '',
	purchaser: {},
	token: {}
};

// actions type
export const types = {
	CREATE_CARD_TOKEN: 'CREATE_CARD_TOKEN',
	SEND_DATA: 'SEND_DATA',
	CARD_ERROR: 'CARD_ERROR'
};

// action creators
export const actionCreators = {
	setTokenError: error => ({
		type: types.CARD_ERROR,
		payload: error,
		error: true
	}),

	getCardToken : (formData = {}) => (dispatch, getState) => {
		const { payment } = getState();
		let dataToSend = pick(formData, 'card');

		dataToSend.key = payment.key;
		return fetch('https://api.stripe.com/v1/tokens', {
			method: 'POST',
			headers: {
				"Content-type": "application/x-www-form-urlencoded; charset=UTF-8"
			},
			body: qs.stringify(dataToSend)
		})
		.then(resp => resp.json())
		.then(data => {
			if(data.error) {
				const { error } = data;
				dispatch(actionCreators.setTokenError({
					...error,
					message: Globalize.messageFormatter(`payment/${error.type}/${error.code}`)()
				}));
			}else {
				dispatch({
					type: types.CREATE_CARD_TOKEN,
					payload: {token: data}
				});
			}
		})
		.catch(error => {
			dispatch(actionCreators.setTokenError(error));
		});
	},

	sendData: () => (dispatch, getState) => {
		const { payment, form } = getState();
		if(payment.token.error) return Promise.resolve(null);

		let dataToSend = Object.assign({}, form['form_payment_method'], {token: payment['token']});
		let customHeaders = new Headers({
		    "X-Requested-With": "XMLHttpRequest",
		    "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr('content'),
		    "X-XSRF-TOKEN": Misc.getCsrf().getCookie('XSRF-TOKEN'),
		});

		return fetch(Misc.urlFull( laroute.route('comprar.index') ), {
			method: 'POST',
			// credentials: "same-origin",
			headers: {
				...customHeaders,
				"Content-type": "application/x-www-form-urlencoded; charset=UTF-8"
			},
			body: qs.stringify(dataToSend)
		})
		.then(resp => resp.json())
		.then(data => {
			console.log( 'Response data::', data );
		})
		.catch(error => {
			console.log( 'Occured a request error::', error );
			dispatch(actionCreators.setTokenError(error));
		});
	}
};

// reducer
export default function reducer (state = initialState, action) {
	const { type, payload, error } = action;

	switch(type) {
		case types.CREATE_CARD_TOKEN :
			return {...state, token: payload.token};

		case types.CARD_ERROR :
			if(error === true) {
				Misc.showAlertBox({
					'text': payload.message || payload,
					'wrapper': '#main-wrap',
					'type': 'alert',
					'closeTime': 6000
				});
			}
			return Object.assign({}, state, {token: {error: payload}});

		default :
			return state;
	}
}
