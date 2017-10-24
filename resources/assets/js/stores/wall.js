// resources/assets/js/stores/wall.js
import laroute from '../helpers/laroute.js';
import { CALL_API } from '../middleware/api';
import { createPaginator, composables, configurePageParams } from '@orange-marmalade/paginate-this';

// Initial configuration for pagination tools
configurePageParams({
    id: 'codigoMuro'
});

const initialState = {
    'csrftoken': null
};

// set constant to define the list id name
export const LIST_ID = 'recipeEntries';

// ------------
// action types
// ------------
export const actionTypes = {
    ENTRIES_REQUEST: '@@wall/ENTRIES_REQUEST',
    ENTRIES_SUCCESS: '@@wall/ENTRIES_SUCCESS',
    ENTRIES_FAILURE: '@@wall/ENTRIES_FAILURE',
    CREATE_ENTRY_REQUEST: '@@wall/CREATE_ENTRY_REQUEST',
    CREATE_ENTRY_SUCCESS: '@@wall/CREATE_ENTRY_SUCCESS',
    CREATE_ENTRY_FAILURE: '@@wall/CREATE_ENTRY_FAILURE'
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
const { CREATE_ENTRY_REQUEST, CREATE_ENTRY_SUCCESS, CREATE_ENTRY_FAILURE } = actionTypes;
const createEntry = (data = {}, params = {}) => {
    const { csrftoken, ...restData } = data;

    return {
        [CALL_API]: {
            types: [CREATE_ENTRY_REQUEST, CREATE_ENTRY_SUCCESS, CREATE_ENTRY_FAILURE],
            endpoint: laroute.route('comunidad.index', {...params}),
            data: restData,
            meta: {
                method:'post',
                csrftoken
            }
        }
    }
};
export const actionCreators = {
    attachEntries: (attachItems = [], listId = LIST_ID) => ({
        type: `@@wall/ATTACH_ENTRIES_${listId}`,
        attachResults: attachItems
    }),
    initPagination: () => (dispatch, getState) => {
        const { recipeEntries:recipe } = getState();
        const pageActions = composables({ listId: LIST_ID, preloaded: recipe });

        // create previous entries for the paginator
        dispatch(actionCreators.attachEntries());

        return dispatch(pageActions.initialize());
    },
    loadEntries: (pageInfo) => (dispatch, getState) => {
        const { wall, recipeEntries } = getState();
        const { query:pageQuery } = pageInfo;

        const promise = dispatch(fetchEntries(
            { 'csrftoken': wall.csrftoken },
            {
                offset: (pageQuery.page - 1) * pageQuery.pageSize,
                limit: pageQuery.pageSize
            }
        ));

        return promise.then(resp => {
            const attachItems = [...recipeEntries.get('results'), ...resp.data.items];

            // attach new entries to previous results
            dispatch(actionCreators.attachEntries(attachItems));

            return {
                data: {
                    items: attachItems,
                    totalEntries: resp.data.totalEntries
                }
            };
        });
    },
    storeEntry: (nameForm) => (dispatch, getState) => {
        const { wall, form, recipeEntries } = getState();
        const pageActions = composables({ listId: LIST_ID });

        const promise = dispatch(createEntry(
            {
                'csrftoken': wall.csrftoken,
                '_token': wall.csrftoken,
                ...form[nameForm]
            }
        ));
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
    },
    cache: true,
    augmentWith: {
        ['@@wall/ATTACH_ENTRIES_totalEntries']: (state, action) => {
            let prevResults = [];
            if( Array.isArray(state.prevResults) ) {
                prevResults = state.prevResults;
            }

            return state.merge({
                prevResults: [...prevResults, ...action.attachResults]
            });
        }
    }
});
export default function reducer(state = initialState, action) {
    const { type, payload, error, data } = action;

    switch(type) {
        default:
            return state;
    }
};
