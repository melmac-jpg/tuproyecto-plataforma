// resources/assets/js/stores/wall.js
import laroute from '../helpers/laroute.js';
import { CALL_API, CancelToken } from '../middleware/api';
import { createPaginator, composables, configurePageParams } from '@orange-marmalade/paginate-this';
import Immutable, { List } from 'immutable';

// Initial configuration for pagination config
configurePageParams({
    id: 'codigoMuro'
});

const initialState = {};

// set constant to define the list id name
export const LIST_ID = 'recipeEntries';

// get the pagination's bound action creators
const pageActions = composables({ listId: LIST_ID });

// ------------
// action types
// ------------
export const actionTypes = {
    ENTRIES_REQUEST: '@@wall/ENTRIES_REQUEST',
    ENTRIES_SUCCESS: '@@wall/ENTRIES_SUCCESS',
    ENTRIES_FAILURE: '@@wall/ENTRIES_FAILURE',
    CREATE_ENTRY_REQUEST: '@@wall/CREATE_ENTRY_REQUEST',
    CREATE_ENTRY_SUCCESS: '@@wall/CREATE_ENTRY_SUCCESS',
    CREATE_ENTRY_FAILURE: '@@wall/CREATE_ENTRY_FAILURE',
    SUBSCRIBE_CHANNEL_REQUEST: '@@wall/SUBSCRIBE_CHANNEL_REQUEST',
    SUBSCRIBE_CHANNEL_SUCCESS: '@@wall/SUBSCRIBE_CHANNEL_SUCCESS',
    SUBSCRIBE_CHANNEL_FAILURE: '@@wall/SUBSCRIBE_CHANNEL_FAILURE'
};

// ---------------
// action creators
// ---------------
let cancelFecth = null;
const { ENTRIES_REQUEST, ENTRIES_SUCCESS, ENTRIES_FAILURE } = actionTypes;
/**
 * fetch to data to consume the api of application
 * @param data Object
 * @param params Object
 * @return action Object
 */
const fetchEntries = (data = {}, params = {}) => {
    const { csrftoken, ...restData } = data;

    return {
        [CALL_API]: {
            types: [ENTRIES_REQUEST, ENTRIES_SUCCESS, ENTRIES_FAILURE],
            endpoint: laroute.route('api.comunidad.index', {...params}),
            data: restData,
            meta: {
                csrftoken,
                cancelToken: new CancelToken(c => {
                    cancelFecth = c;
                })
            }
        }
    }
};
const { CREATE_ENTRY_REQUEST, CREATE_ENTRY_SUCCESS, CREATE_ENTRY_FAILURE } = actionTypes;
/**
 * store new entry to the server
 * @param data Object
 * @param params Object
 * @return action Object
 */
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

const { SUBSCRIBE_CHANNEL_REQUEST, SUBSCRIBE_CHANNEL_SUCCESS, SUBSCRIBE_CHANNEL_FAILURE } = actionTypes;
const subscribeChannel = (data={}, params = {}) => {
    const { csrftoken, ...restData } = data;

    return {
        [CALL_API]: {
            types: [SUBSCRIBE_CHANNEL_REQUEST, SUBSCRIBE_CHANNEL_SUCCESS, SUBSCRIBE_CHANNEL_FAILURE],
            endpoint: laroute.route('comunidad.canalusuario.store', {...params}),
            data: restData,
            meta: {
                method: 'post',
                csrftoken
            }
        }
    }
};

export const actionCreators = {
    attachEntries: (attachItems = [], listId = LIST_ID) => ({
        type: `@@paginator/ATTACH_ENTRIES_${listId}`,
        attachResults: attachItems
    }),
    addItem : (itemData, listId = LIST_ID) => ({
        type: `@@paginator/ADD_ITEM_${listId}`,
        directionTo: 'start',
        itemData
    }),
    initPagination: () => (dispatch, getState) => {
        const { recipeEntries:recipe } = getState();
        const _pageActions = composables({ listId: LIST_ID, preloaded: recipe });

        return dispatch(_pageActions.initialize());
    },
    loadEntries: (pageInfo) => (dispatch, getState) => {
        const { recipeEntries:recipe, session } = getState();
        const { page, pageSize, ...restQuery } = pageInfo.query;

        const promise = dispatch(fetchEntries(
            { 'csrftoken': session.csrftoken },
            {
                offset: (page - 1) * pageSize,
                limit: pageSize,
                ...( JSON.parse(JSON.stringify(restQuery)) )
            }
        ));

        return promise.then(resp => {

            const attachedItems = recipe.get('page') > 1 ? recipe.get('prevResults').toJS().concat(resp.data.items) : resp.data.items;

            // attach new entries to previous results
            dispatch(actionCreators.attachEntries(resp.data.items));

            return {
                data: {
                    items: attachedItems,
                    totalEntries: resp.data.totalEntries
                }
            };
        });
    },
    storeEntry: (nameForm, data) => (dispatch, getState) => {
        const { form, session } = getState();

        const promise = dispatch(createEntry({
            'csrftoken': session.csrftoken,
            '_token': session.csrftoken,
            ...form[nameForm],
            ...data
        }));

        dispatch({type: `@@paginator/ADDING_ITEM_${LIST_ID}`});
        return promise.then(resp => {
            return dispatch(actionCreators.addItem(resp.data));
        });
    },
    showByChannel: (channel) => (dispatch, getState) => {
        if(typeof cancelFecth === 'function') cancelFecth();

        dispatch(pageActions.resetResults([]));
        return dispatch(pageActions.setFilter('url_canal', channel || undefined));
    },
    subscribeChannel: (slug) => (dispatch, getState) => {
        const { session, channel } = getState();

        const promise = dispatch(subscribeChannel({
            'csrftoken': session.csrftoken,
            '_token': session.csrftoken,
            [slug]: true
        }));

        return promise.then(resp => {

            if(resp.data.success) {
                return dispatch(actionCreators.showByChannel(channel.channels.find(ch => (
                    ch.codigoCanal === resp.data.codigoCanal
                )).urlCanal));
            }
        });
    }
};

// --------
// reducers
// --------
export const recipeEntries = createPaginator({
    listId: LIST_ID,
    fetch: actionCreators.loadEntries,
    initialSettings: {
        pageSize: 15,
        prevResults: [],
        isAdding: false
    },
    pageParams: {
        resultsProp: 'items',
        totalCountProp: 'totalEntries'
    },
    cache: true,
    augmentWith: {
        [`@@paginator/ATTACH_ENTRIES_${LIST_ID}`]: (state, action) => {
            let prevResults = List();

            if( state.get('page') > 1 ) {
                prevResults = state.get('prevResults');
            }

            return state.merge({
                prevResults: prevResults.concat(Immutable.fromJS(action.attachResults))
            });
        },
        [`@@paginator/ADDING_ITEM_${LIST_ID}`]: (state, action) => {
            return state.set('isAdding', true);
        },
        [`@@paginator/ADD_ITEM_${LIST_ID}`]: (state, action) => {
            const directionTo = (action.directionTo && action.directionTo === 'start') ? 'unshift' : 'push';

            return state.merge({
                totalCount: state.get('totalCount') + 1,
                results: state.get('results').toList()[directionTo](Immutable.fromJS(action.itemData)),
                isAdding: false
            });
        }
    }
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
