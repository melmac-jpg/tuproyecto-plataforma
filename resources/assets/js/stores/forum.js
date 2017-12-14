// resources/assets/js/stores/forum.js
import laroute from '../helpers/laroute.js';
import { CALL_API, CancelToken } from '../middleware/api';
import createPaginator, { composables } from './paginator';

const initialState = {
    categories: []
};

// set constant to define the list id name
export const SHALLOW_LIST_ID = 'recipeShallowForums';

// get the pagination's bound action creators
export const pageActionsShallow = composables({ listId: SHALLOW_LIST_ID });

// ------------
// action types
// ------------
export const actionTypes = {
    SHALLOW_FORUMS_REQUEST: '@@forum/SHALLOW_FORUMS_REQUEST',
    SHALLOW_FORUMS_SUCCESS: '@@forum/SHALLOW_FORUMS_SUCCESS',
    SHALLOW_FORUMS_FAILURE: '@@forum/SHALLOW_FORUMS_FAILURE'
};

// ---------------
// action creators
// ---------------
let cancelFecthShallow = null;
const {SHALLOW_FORUMS_REQUEST, SHALLOW_FORUMS_SUCCESS, SHALLOW_FORUMS_FAILURE} = actionTypes;
const fetchShallowes = (data = {}, params = {}) => {
    const { csrftoken, ...restData } = data;

    return {
        [CALL_API]: {
            types: [SHALLOW_FORUMS_REQUEST, SHALLOW_FORUMS_SUCCESS, SHALLOW_FORUMS_FAILURE],
            endpoint: laroute.route('api.foro.index', {...params}),
            data: restData,
            meta: {
                csrftoken,
                cancelToken: new CancelToken(c => {
                    cancelFecthShallow = c;
                })
            }
        }
    }
};
export const actionCreators = {
    loadShallowes: (pageInfo) => (dispatch, getState) => {
        const { session } = getState();
        const { page, pageSize, ...restQuery } = pageInfo.query;

        const promise = dispatch(fetchShallowes(
            { 'csrftoken': session.csrftoken },
            {
                limit: pageSize,
                ...( JSON.parse(JSON.stringify(restQuery)) )
            }
        ));

        return promise;
    },
    loadShallowesByChannel: (channel, time = 0) => (dispatch, getState) => {
        if(typeof cancelFecthShallow === 'function' && time) cancelFecthShallow();

        return dispatch(pageActionsShallow.loadByState(
            'url_canal',
            channel,
            time
        ));
    }
};

// --------
// reducers
// --------
export const recipeShallowForums = createPaginator({
    listId: SHALLOW_LIST_ID,
    fetch: actionCreators.loadShallowes,
    initialSettings: {
        pageSize: 4
    }
    // pageParams: {
    //     idProps: 'codigoContenido'
    // }
});

export default function reducer(state = initialState, action) {
    const { type, payload, error, data } = action;

    // switch(type) {
    //     actionTypes.SUBSCRIBE_CHANNEL_SUCCESS:
    //         return {state}
    //     default:
    //         return state;
    // }

    return state;
};
