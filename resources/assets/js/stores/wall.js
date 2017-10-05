// resources/assets/js/stores/wall.js
import { combineReducers } from 'redux';
import laroute from '../helpers/laroute.js';
import { CALL_API } from '../middleware/api';
import { createPaginator } from 'violet-paginator';

const initialState = {
    'csrftoken': null
};

// action types
export const actionTypes = {
    LOAD_ENTRIES: '@@wall/LOAD_ENTRIES',
    ENTRIES_REQUEST: '@@wall/ENTRIES_REQUEST',
    ENTRIES_SUCCESS: '@@wall/ENTRIES_SUCCESS',
    ENTRIES_FAILURE: '@@wall/ENTRIES_FAILURE'
};

// action creators
const { ENTRIES_REQUEST, ENTRIES_SUCCESS, ENTRIES_FAILURE } = actionTypes;
/**
 * @param data Object
 * @param params Object
 */
const fecthEntries = (data, params) => {
    const { csrftoken, ...restData } = data;
    return {
        [CALL_API]: {
            types: [ ENTRIES_REQUEST, ENTRIES_SUCCESS, ENTRIES_FAILURE ],
            endpoint: laroute.route('comunidad.index'),
            data: restData,
            meta: { csrftoken }
        }
    }
};

export const actionCreators = {
    loadEntries: (pageInfo) => (dispatch, getState) => {
        const { wall } = getState();

        // console.log( 'loadEntries::', pageInfo );
        return dispatch(fecthEntries({ 'csrftoken': wall.csrftoken }));
    }
};

// reducer
// const reducer = combineReducers({
//     wall:
// });

export default function reducer (state = initialState, action) {
        const { type, peyload, error } = action;

        switch(type) {
            case actionTypes.LOAD_ENTRIES:
                return state;

            default:
                return state;
        }
    }
