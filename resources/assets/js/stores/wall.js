// resources/assets/js/stores/wall.js
import laroute from '../helpers/laroute.js';
import { CALL_API } from '../middleware/api';
import { createPaginator, composables, configurePageParams } from '@orange-marmalade/paginate-this';

// Initial configuration for pagination tools
configurePageParams({
    id: 'codigoMuro'
});

const initialState = {
    'csrftoken': null,
    entriesList: []
};

// set constant to define the list id name
export const LIST_ID = 'recipeEntries';

// ------------
// action types
// ------------
export const actionTypes = {
    LOAD_ENTRIES: '@@wall/LOAD_ENTRIES',
    ENTRIES_REQUEST: '@@wall/ENTRIES_REQUEST',
    ENTRIES_SUCCESS: '@@wall/ENTRIES_SUCCESS',
    ENTRIES_FAILURE: '@@wall/ENTRIES_FAILURE'
};

const { ENTRIES_REQUEST, ENTRIES_SUCCESS, ENTRIES_FAILURE } = actionTypes;
// ---------------
// action creators
// ---------------
/**
 * fetch to data to consume the api of application
 * @param data Object
 * @param params Object
 */
const fetchEntries = (data = {}, params = {}) => {
    const { csrftoken, ...restData } = data;

    return {
        [CALL_API]: {
            types: [ ENTRIES_REQUEST, ENTRIES_SUCCESS, ENTRIES_FAILURE ],
            endpoint: laroute.route('api.comunidad.index', {...params}),
            data: restData,
            meta: { csrftoken }
        }
    }
};
export const actionCreators = {
    loadEntries: (pageInfo) => (dispatch, getState) => {
        const { wall } = getState();
        const { query:pageQuery } = pageInfo;

        const promise = dispatch(fetchEntries(
            { 'csrftoken': wall.csrftoken },
            {
                offset: (pageQuery.page - 1) * pageQuery.pageSize,
                limit: pageInfo.query.pageSize
            }
        ));

        return promise.then(resp => ({
            data: {
                items: [...wall.entriesList, ...resp.data.items],
                totalEntries: resp.data.totalEntries
            }
        }));
    },
    initPagination: () => (dispatch, getState) => {
        const { recipeEntries:recipe } = getState();
        const pageActions = composables({ listId: LIST_ID, preloaded: recipe });

        return dispatch(pageActions.initialize());
    }
};

// --------
// reducers
// --------
export const recipeEntries = createPaginator({
    listId: LIST_ID,
    fetch: actionCreators.loadEntries,
    initialSettings: {
        pageSize: 15
    },
    pageParams: {
        resultsProp: 'items',
        totalCountProp: 'totalEntries'
    }
});
export default function reducer(state = initialState, action) {
    const { type, payload, error, data } = action;

    switch(type) {
        case actionTypes.LOAD_ENTRIES:
            return state;
        case actionTypes.ENTRIES_SUCCESS:
            return { ...state, entriesList: [...state.entriesList, ...data.items] }
        default:
            return state;
    }
};
