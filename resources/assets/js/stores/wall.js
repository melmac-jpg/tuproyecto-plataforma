// resources/assets/js/stores/wall.js
import laroute from '../helpers/laroute.js';
import { CALL_API, CancelToken } from '../middleware/api';
import createPaginator, { composables } from './paginator';
import discussionFactory, { namedDiscussion, LIST_ID as listIdDiscussion } from './discussion';
import { attachReducers } from './store';
import { Map } from 'immutable';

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
    SUBSCRIBE_CHANNEL_FAILURE: '@@wall/SUBSCRIBE_CHANNEL_FAILURE',
    UNSUBSCRIBE_CHANNEL_REQUEST: '@@wall/UNSUBSCRIBE_CHANNEL_REQUEST',
    UNSUBSCRIBE_CHANNEL_SUCCESS: '@@wall/UNSUBSCRIBE_CHANNEL_SUCCESS',
    UNSUBSCRIBE_CHANNEL_FAILURE: '@@wall/UNSUBSCRIBE_CHANNEL_FAILURE'
};

// -----------------------------------
// functions for consume resources api
// -----------------------------------
let cancelFecth = null;
const { ENTRIES_REQUEST, ENTRIES_SUCCESS, ENTRIES_FAILURE } = actionTypes;
/**
 * fetch data to consume the api of wall entries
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
    const { csrftoken, endpoint, ...restData } = data;

    return {
        [CALL_API]: {
            types: [CREATE_ENTRY_REQUEST, CREATE_ENTRY_SUCCESS, CREATE_ENTRY_FAILURE],
            endpoint: laroute.route( endpoint || 'comunidad.index', {...params}),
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
            endpoint: laroute.route(`comunidad.canalusuario.store`, {...params}),
            data: restData,
            meta: {
                method: 'post',
                csrftoken
            }
        }
    }
};
const { UNSUBSCRIBE_CHANNEL_REQUEST, UNSUBSCRIBE_CHANNEL_SUCCESS, UNSUBSCRIBE_CHANNEL_FAILURE } = actionTypes;
const unsubscribeChannel = (data={}, params = {}) => {
    const { csrftoken, ...restData } = data;

    return {
        [CALL_API]: {
            types: [UNSUBSCRIBE_CHANNEL_REQUEST, UNSUBSCRIBE_CHANNEL_SUCCESS, UNSUBSCRIBE_CHANNEL_FAILURE],
            endpoint: laroute.route(`comunidad.canalusuario.update`, {...params}),
            data: restData,
            meta: {
                method: 'patch',
                csrftoken
            }
        }
    }
};

// ---------------
// action creators
// ---------------
export const actionCreators = {
    loadEntries: (pageInfo) => (dispatch, getState) => {
        // if(typeof cancelFecth === 'function') cancelFecth('Operation canceled by the user.');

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
            dispatch(pageActions.attachEntries(resp.data.items));

            return {
                data: {
                    items: attachedItems,
                    totalEntries: resp.data.totalEntries
                }
            };
        });
    },
    storeEntry: (nameForm, data = {type:''}) => (dispatch, getState) => {
        const { form, session } = getState();
        let endpoint = '';

        switch(data.type) {
            case 'event':
                endpoint = 'calendario.evento.store';
                break;
            case 'forum':
                endpoint = 'foro.store';
                break;
            default: endpoint = 'comunidad.index';
        }

        const promise = dispatch(createEntry({
            'csrftoken': session.csrftoken,
            '_token': session.csrftoken,
            endpoint,
            ...form[nameForm],
            ...data
        }));

        dispatch(pageActions.addingItem());
        return promise.then( resp => dispatch(pageActions.addItem(resp.data, 'start')) );
    },
    showByChannel: (channel, time = 0) => (dispatch) => {
        if(typeof cancelFecth === 'function' && time) cancelFecth('Operation canceled by the user in filtering channel.');

        return dispatch(pageActions.loadByState(
            'url_canal',
            channel,
            time
        ));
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
    },
    unsubscribeChannel: (canalusuario) => (dispatch, getState) => {
        const { session, channel } = getState();

        const promise = dispatch(unsubscribeChannel(
            {
                'csrftoken': session.csrftoken,
                '_token': session.csrftoken
            },
            { canalusuario }
        ));

        return promise;
    }
};

// --------
// reducers
// --------
export const recipeEntries = createPaginator({
    listId: LIST_ID,
    fetch: actionCreators.loadEntries,
    initialSettings: {
        pageSize: 20
    }
});

// reducer entry wall
const buildRecipes = (action) => {
    const { type, data } = action;
    let injectReducers = {};

    if(type === actionTypes.ENTRIES_SUCCESS) {
        data.items.forEach(entry => {
            if(
                entry.codigoModulo &&
                entry.codigoRecursoModulo &&
                namedDiscussion(entry.codigoModulo)
            ) {
                const nameDiscussion = `${listIdDiscussion}_${namedDiscussion(entry.codigoModulo)}_${entry.codigoRecursoModulo}`;

                injectReducers[nameDiscussion] = discussionFactory({
                    listId: nameDiscussion,
                    locator: state => state[nameDiscussion] || Map()
                });
            }
        });
    }

    if(type === actionTypes.CREATE_ENTRY_SUCCESS) {
        if(
            data.codigoModulo &&
            data.codigoRecursoModulo &&
            namedDiscussion(data.codigoModulo)
        ) {
            const nameDiscussion = `${listIdDiscussion}_${namedDiscussion(data.codigoModulo)}_${data.codigoRecursoModulo}`;

            injectReducers[nameDiscussion] = discussionFactory({
                listId: nameDiscussion,
                locator: state => state[nameDiscussion] || Map()
            });
        }
    }

    // attach recipes to store root reducer
    if( Object.keys(injectReducers).length ) {
       attachReducers(injectReducers);
    }
}
export default function reducer(state = initialState, action) {
    const { type, payload, error, data } = action;

    buildRecipes(action);

    // switch(type) {
    //     case actionTypes.ENTRIES_SUCCESS:
    //         return state;
    //     default:
    //         return state;
    // }

    return state;
};
