// resources/assets/js/stores/form.js
const initialState = {};

export const types = {
	FILL_DATA: 'FILL_DATA'
};

export const actionCreators = {
	fillFormData: (formFields) => ({
		type: types.FILL_DATA,
		payload: formFields
	})
};

export default function reducer (state = initialState, action) {
	const { type, payload } = action;

	switch (type) {
		case types.FILL_DATA :
			return {...state, ...payload};
		default:
			return state;
	}
}
