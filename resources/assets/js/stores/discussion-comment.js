// resources/assets/js/stores/discussion-comment.js
import laroute from '../helpers/laroute.js';
import createPaginator, { composables } from './paginator';
import { getModule } from '../helpers/states';
import { namedDiscussion } from './discussion';
import { combineReducers } from 'redux';
import { attachReducers } from './store';

const initialState = {};
const stateMap = {};

// set constant to define the list id name
export const LIST_ID = 'recipeDiscussionComments';

const actionType = (t, id) => {
  return `${t}_${id}`;
}

// ----------------
// function helpers
// ----------------
/**
 * build discussion recipes for every entry
 * @param { Array|Object } entries
 * @param { String } location
 */
export function dynamicRecipes(entries, { location = 'discussionComment', updateCommentCounter }) {
    Array.isArray(entries) || (entries = [entries]);
    let injectDiscussions = {};

    entries.forEach(entry => {
        if(entry.cod) {
            const nameDiscussion = `${LIST_ID}_${entry.cod}`;

            injectDiscussions[nameDiscussion] = discussionCommentFactory({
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
    COMMENTS_REQUEST: '@@comment/COMMENTS_REQUEST',
    COMMENTS_SUCCESS: '@@comment/COMMENTS_SUCCESS',
    COMMENTS_FAILURE: '@@comment/COMMENTS_FAILURE',
    CREATE_COMMENT_REQUEST: '@@comment/CREATE_COMMENT_REQUEST',
    CREATE_COMMENT_SUCCESS: '@@comment/CREATE_COMMENT_SUCCESS',
    CREATE_COMMENT_FAILURE: '@@comment/CREATE_COMMENT_FAILURE'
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

    return {
        afterStore: (data) => (dispatch) => {
            // update comment counter if, bound action creator exists
            stateMap[listId].updaterCommentCounter && dispatch(stateMap[listId].updaterCommentCounter);

            return data;
        }
    }
}

// --------
// reducers
// --------
export function reducer(state = initialState, action) {
    const { type, payload, error, data } = action;

    return state;
}
// higher order reducer to build a discussion comment reducer
export default function discussionCommentFactory(pageConfig = {}) {
    const listId = pageConfig.listId || LIST_ID;
    const resolve = t => actionType(t, listId);

    const defaultConfig = {
        listId: LIST_ID,
        initialSettings: {
            pageSize: 5
        },
        pageParams: {
            endpoint: params => laroute.route('discusion.comentario.index', params),
            endpointPost: params => laroute.route('discusion.comentario.store', params),
            loadTypes: [
                resolve(actionTypes.COMMENTS_REQUEST),
                resolve(actionTypes.COMMENTS_SUCCESS),
                resolve(actionTypes.COMMENTS_FAILURE)
            ],
            storeTypes: [
                resolve(actionTypes.CREATE_COMMENT_REQUEST),
                resolve(actionTypes.CREATE_COMMENT_SUCCESS),
                resolve(actionTypes.CREATE_COMMENT_FAILURE)
            ],
            cancelFecth
        }
    };
    const config = {...defaultConfig, ...pageConfig};
    const pageActions = actionCreators(config);

    return createPaginator({
        ...config,
        afterStore: pageActions.afterStore
    });
}
