// resources/assets/js/stores/discussion.js
import laroute from '../helpers/laroute.js';
import createPaginator, { composables } from './paginator';
import { getModule } from '../helpers/states';
import { combineReducers } from 'redux';
import { attachReducers } from './store';
import { dynamicRecipes as dynamicComments } from './discussion-comment';
import { getItem } from '@orange-marmalade/paginate-this';

const initialState = {};
const stateMap = {};

// set constant to define the list id name
export const LIST_ID = 'recipeDiscussions';

const actionType = (t, id) => {
  return `${t}_${id}`;
}

// ----------------
// function helpers
// ----------------
export function namedDiscussion(modType) {
    const mod = {
        [getModule('blog')]: 'Article',
        [getModule('wall')]: 'Wall',
        [getModule('forum')]: 'Forum',
        [getModule('calendar')]: 'Event'
    };
    return mod[modType];
};
/**
 * build discussion recipes for every entry
 * @param { Array|Object } entries
 * @param { Object } options
 */
export function dynamicRecipes(entries, { location = 'discussion', updateCommentCounter }) {
    Array.isArray(entries) || (entries = [entries]);
    let injectDiscussions = {};

    entries.forEach(entry => {
        if(
            entry.codigoModulo &&
            entry.codigoRecursoModulo &&
            namedDiscussion(entry.codigoModulo)
        ) {
            const nameDiscussion = `${LIST_ID}_${namedDiscussion(entry.codigoModulo)}_${entry.codigoRecursoModulo}`;

            injectDiscussions[nameDiscussion] = discussionFactory({
                listId: nameDiscussion,
                locator: state => state[location][nameDiscussion],
                updaterCommentCounter: updateCommentCounter(entry)
            });
        }
    });

    // attach recipes to store root reducer
    if( Object.keys(injectDiscussions).length ) {
       attachReducers({ [location]: combineReducers(injectDiscussions) });
    }
}

// ------------
// action types
// ------------
export const actionTypes = {
    DISCUSSIONS_REQUEST: '@@discussion/DISCUSSIONS_REQUEST',
    DISCUSSIONS_SUCCESS: '@@discussion/DISCUSSIONS_SUCCESS',
    DISCUSSIONS_FAILURE: '@@discussion/DISCUSSIONS_FAILURE',
    CREATE_DISCUSSION_REQUEST: '@@discussion/CREATE_DISCUSSION_REQUEST',
    CREATE_DISCUSSION_SUCCESS: '@@discussion/CREATE_DISCUSSION_SUCCESS',
    CREATE_DISCUSSION_FAILURE: '@@discussion/CREATE_DISCUSSION_FAILURE',
    INCREMENT_DISCUSSION_COMMENT: '@@discussion/INCREMENT_DISCUSSION_COMMENT'
};

// -----------------------------------
// functions to consume api resources
// -----------------------------------
let cancelFecth = null;

// ---------------
// action creators
// ---------------
export function actionCreators(config) {
    const { listId, ...restConfig } = config;
    stateMap[listId] = {
        ...(stateMap[listId] || {}),
        ...restConfig
    };
    // get the pagination's bound action creators
    const pageActions = composables({ listId });

    const _actionCreators = {
        loadDiscussions: (pageInfo) => (dispatch) => {
            const promise = dispatch(pageActions.loadEntries(pageInfo));

            return promise.then(resp => {
                // create the discussion comments recipes reducer
                dynamicComments(resp.data.items, { updateCommentCounter: _actionCreators.updateCommentCounter });

                return resp;
            });
        },
        afterStore: (data) => (dispatch) => {
            // update comment counter if, bound action creator exists
            stateMap[listId].updaterCommentCounter && dispatch(stateMap[listId].updaterCommentCounter);

            // create the discussion comments recipes reducer
            dynamicComments(data, { updateCommentCounter: _actionCreators.updateCommentCounter });

            return data;
        },
        updateCommentCounter: (entryItem) => (dispatch, getState) => {
            const entry = getItem(getState(), listId, entryItem.cod);

            dispatch(pageActions.updateItem(
                entry.get('cod'),
                { contadorComentariosDiscucion: entry.get('contadorComentariosDiscucion') + 1 }
            ));
        }
    };

    return _actionCreators;
}

// --------
// reducers
// --------
export function reducer(state = initialState, action) {
    const { type, payload, error, data } = action;

    return state;
}
// higher order reducer to build a discussion reducer
export default function discussionFactory(pageConfig = {}) {
    const listId = pageConfig.listId || LIST_ID;
    const resolve = t => actionType(t, listId);

    const defaultConfig = {
        listId: LIST_ID,
        initialSettings: {
            pageSize: 8
        },
        pageParams: {
            endpoint: params => laroute.route('discusion.index', params),
            endpointPost: params => laroute.route('discusion.store', params),
            loadTypes: [
                resolve(actionTypes.DISCUSSIONS_REQUEST),
                resolve(actionTypes.DISCUSSIONS_SUCCESS),
                resolve(actionTypes.DISCUSSIONS_FAILURE)
            ],
            storeTypes: [
                resolve(actionTypes.CREATE_DISCUSSION_REQUEST),
                resolve(actionTypes.CREATE_DISCUSSION_SUCCESS),
                resolve(actionTypes.CREATE_DISCUSSION_FAILURE)
            ],
            cancelFecth
        }
    };

    const config = {...defaultConfig, ...pageConfig};
    const pageActions = actionCreators(config);

    return createPaginator({
        ...config,
        fetch: pageActions.loadDiscussions,
        afterStore: pageActions.afterStore
    });
}
