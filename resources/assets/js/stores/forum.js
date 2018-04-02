// resources/assets/js/stores/forum.js
import laroute from '../helpers/laroute.js';
import { fetchCreator } from '../middleware/api';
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
    SHALLOW_FORUMS_FAILURE: '@@forum/SHALLOW_FORUMS_FAILURE',
    SHOW_FORUM_REQUEST: '@@forum/SHOW_FORUM_REQUEST',
    SHOW_FORUM_SUCCESS: '@@forum/SHOW_FORUM_SUCCESS',
    SHOW_FORUM_FAILURE: '@@forum/SHOW_FORUM_FAILURE'
};

// ---------------
// action creators
// ---------------
let cancelFecthShallow = null;
export const actionCreators = {
    loadShallowesByChannel: (channel, time = 0) => (dispatch) => {
        return dispatch(pageActionsShallow.showByState(
            'url_canal',
            channel,
            time
        ));
    },
    loadForum: foro => (dispatch) => {

        const showData = fetchCreator([
            actionTypes.SHOW_FORUM_REQUEST,
            actionTypes.SHOW_FORUM_SUCCESS,
            actionTypes.SHOW_FORUM_FAILURE
        ], params => laroute.route('foro.show', params));

        const promise = dispatch(showData({}, { foro }));

        return promise.then(({ data }) => {
            if(typeof data.success !== 'undefined' && !data.success) {
                // set error message
                const error = new TypedError(data.errors, { type: 'alert' });
                dispatch(errorActions.errorMessage(error));

                return error;
            }

            return data;
        });
    }
};

// --------
// reducers
// --------
export const recipeShallowForums = createPaginator({
    listId: SHALLOW_LIST_ID,
    initialSettings: {
        pageSize: 4
    },
    pageParams: {
        endpoint: params => laroute.route('api.foro.index', params),
        loadTypes: [
            actionTypes.SHALLOW_FORUMS_REQUEST,
            actionTypes.SHALLOW_FORUMS_SUCCESS,
            actionTypes.SHALLOW_FORUMS_FAILURE
        ],
        cancelFecth: cancelFecthShallow
    }
});

export default function reducer(state = initialState, action) {
    const { type, payload, error, data } = action;

    return state;
};
