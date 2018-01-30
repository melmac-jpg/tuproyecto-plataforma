// resources/assets/js/stores/discussion.js
import laroute from '../helpers/laroute.js';
import { CALL_API, CancelToken } from '../middleware/api';
import createPaginator, { composables } from './paginator';
import { getModule } from '../helpers/states';
import { getPaginator } from '@orange-marmalade/paginate-this';

const initialState = {};

const actionType = (t, id) => {
  return `${t}_${id}`;
}

// set constant to define the list id name
export const LIST_ID = 'recipeDiscussions';

export function namedDiscussion(modType) {
    const mod = {
        [getModule('blog')]: 'Article',
        [getModule('wall')]: 'Wall',
        [getModule('forum')]: 'Forum',
        [getModule('calendar')]: 'Event'
    };
    return mod[modType];
};

// ------------
// action types
// ------------
export const actionTypes = {
    DISCUSSIONS_REQUEST: '@@discussion/DISCUSSIONS_REQUEST',
    DISCUSSIONS_SUCCESS: '@@discussion/DISCUSSIONS_SUCCESS',
    DISCUSSIONS_FAILURE: '@@discussion/DISCUSSIONS_FAILURE',
    CREATE_DISCUSSION_REQUEST: '@@discussion/CREATE_DISCUSSION_REQUEST',
    CREATE_DISCUSSION_SUCCESS: '@@discussion/CREATE_DISCUSSION_SUCCESS',
    CREATE_DISCUSSION_FAILURE: '@@discussion/CREATE_DISCUSSION_FAILURE'
};

// -----------------------------------
// functions to consume api resources
// -----------------------------------
let cancelFecth = null;
/**
 * fetch data to consume the api of discussions
 * @param data Object
 * @param params Object
 * @return action Object
 */
const fetchDiscussions = (types, endpoint) => (data = {}, params = {}) => {
    const { csrftoken, ...restData } = data;

    return {
        [CALL_API]: {
            types,
            endpoint: typeof endpoint === 'function' ? endpoint({ ...params }) : endpoint,
            data: restData,
            meta: {
                csrftoken,
                cancelToken: new CancelToken(c => {
                    cancelFecth = c;
                })
            }
        }
    }
}
/**
 * store new entry to the server
 * @param data Object
 * @param params Object
 * @return action Object
 */
const createDiscussion = (types, endpoint) => (data = {}, params = {}) => {
    const { csrftoken, ...restData } = data;

    return {
        [CALL_API]: {
            types,
            endpoint: typeof endpoint === 'function' ? endpoint({ ...params }) : endpoint,
            data: restData,
            meta: {
                method: 'post',
                csrftoken
            }
        }
    }
}

// ---------------
// action creators
// ---------------
export function actionCreators(config) {
    const { locator, listId, endpoint } = config;
    let dataStates = {};
    const resolve = t => actionType(t, listId);

    // initial states to filter
    if(config.contentType && config.contentCod) {
        dataStates = {
            content_type: config.contentType,
            content_cod: config.contentCod
        };
    }

    // get the pagination's bound action creators
    const pageActions = composables({ listId });

    return {
        loadDiscussions: (pageInfo) => (dispatch, getState) => {
            // if(typeof cancelFecth === 'function') cancelFecth('Operation canceled by the user.');
            const { page, pageSize, ...restQuery } = pageInfo.query;
            let recipe = null;

            const { session } = getState();

            // check out if, locator changes to get up the recipe state
            if(typeof locator === 'function') {
                recipe = locator.call(null, getState());
            }else {
                recipe = getState()[listId] || getState().discussion[listId];
            }

            const fetchData = fetchDiscussions([
                resolve(actionTypes.DISCUSSIONS_REQUEST),
                resolve(actionTypes.DISCUSSIONS_SUCCESS),
                resolve(actionTypes.DISCUSSIONS_FAILURE)
            ], endpoint);

            const promise = dispatch(fetchData(
                { 'csrftoken': session.csrftoken },
                {
                    offset: (page - 1) * pageSize,
                    limit: pageSize,
                    ...dataStates,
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
        showByContent: (states, time = 0) => (dispatch) => {
            if(typeof cancelFecth === 'function' && time) cancelFecth('Operation canceled by the user in filtering discussions.');

            return dispatch(pageActions.loadByStates(states, time));
        },
        storeDiscussion: (nameForm, data = {}) => (dispatch, getState) => {
            const { form, session } = getState();
            let endpoint = '';

            const storeData = createDiscussion([
                resolve(actionTypes.CREATE_DISCUSSION_REQUEST),
                resolve(actionTypes.CREATE_DISCUSSION_SUCCESS),
                resolve(actionTypes.CREATE_DISCUSSION_FAILURE)
            ], params => laroute.route('discusion.store', params));

            const promise = dispatch(storeData({
                'csrftoken': session.csrftoken,
                '_token': session.csrftoken,
                ...(form[nameForm] || {}),
                ...data
            }));

            dispatch(pageActions.addingItem());
            return promise.then(resp => {
                // buildRecipes(resp.data);
                return dispatch(pageActions.addItem(resp.data, 'start'))
            });
        }
    };
}

// --------
// reducers
// --------
export function reducer(state = initialState, action) {
    const { type, payload, error, data } = action;

    return state;
}
export default function discussionFactory(pageConfig = {}) {
    const defaultConfig = {
        listId: LIST_ID,
        endpoint: params => laroute.route('discusion.index', params),
        initialSettings: {
            pageSize: 8
        }
    };
    const config = {...defaultConfig, ...pageConfig};
    const pageActions = actionCreators(config);

    return createPaginator({
        fetch: pageActions.loadDiscussions,
        ...config
    });
}
