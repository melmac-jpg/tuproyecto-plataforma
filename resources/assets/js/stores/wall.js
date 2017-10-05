// resources/assets/js/stores/wall.js
import laroute from '../helpers/laroute.js';
import { CALL_API } from '../middleware/api';

const initialState = {};

// action types
export const actionTypes = {
    LOAD_ENTRIES: '@@wall/LOAD_ENTRIES',
    ENTRIES_REQUEST: '@@wall/ENTRIES_REQUEST',
    ENTRIES_SUCCESS: '@@wall/ENTRIES_SUCCESS',
    ENTRIES_FAILURE: '@@wall/ENTRIES_FAILURE'
};

// action creators
const { ENTRIES_REQUEST, ENTRIES_SUCCESS, ENTRIES_FAILURE } = actionTypes;
const fecthEntries = () => ({
    [CALL_API]: {
        types: [ ENTRIES_REQUEST, ENTRIES_SUCCESS, ENTRIES_FAILURE ],
        endpoint: laroute.route('wall.index')
    }
});

export const actionCreators = {
    loadEntries: () => (dispatch, getState) => {

    }
};

// reducer
export default function reducer (state = initialState, action) {
    const { type, peyload, error } = action;

    switch(type) {
        case actionTypes.LOAD_ENTRIES:
            return state;

        default:
            return state;
    }
}
