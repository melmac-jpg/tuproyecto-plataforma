// resources/assets/js/stores/articles.js
import laroute from '../helpers/laroute.js';
import { CALL_API, CancelToken } from '../middleware/api';
import createPaginator, { composables } from './paginator';

const initialState = {
    'types': []
};

// set constant to define the list id name
export const SHALLOW_LIST_ID = 'recipeShallowEvents';

// get the pagination's bound action creators
export const pageActionsShallow = composables({ listId: SHALLOW_LIST_ID });

// ------------
// action types
// ------------
export const actionTypes = {
    SHALLOW_EVENTS_REQUEST: '@@event/SHALLOW_EVENTS_REQUEST',
    SHALLOW_EVENTS_SUCCESS: '@@event/SHALLOW_EVENTS_SUCCESS',
    SHALLOW_EVENTS_FAILURE: '@@event/SHALLOW_EVENTS_FAILURE'
};

// ---------------
// action creators
// ---------------
let cancelFecthShallow = null;
const {SHALLOW_EVENTS_REQUEST, SHALLOW_EVENTS_SUCCESS, SHALLOW_EVENTS_FAILURE} = actionTypes;
const fetchShallowes = (data = {}, params = {}) => {
    const { csrftoken, ...restData } = data;

    return {
        [CALL_API]: {
            types: [SHALLOW_EVENTS_REQUEST, SHALLOW_EVENTS_SUCCESS, SHALLOW_EVENTS_FAILURE],
            endpoint: laroute.route('api.evento.index', {...params}),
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
                type: 'calendar',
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
export const recipeShallowEvents = createPaginator({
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
