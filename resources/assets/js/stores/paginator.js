// resources/assets/js/stores/paginator.js
import Immutable, { List } from 'immutable';
import {
    createPaginator as createPaginate,
    composables as composablesPaginate,
    configurePageParams,
    getPaginator
} from '@orange-marmalade/paginate-this';
import { listConfig } from '@orange-marmalade/paginate-this/dist/lib/stateManagement';
import { fetchCreator, storeCreator } from '../middleware/api';

const stateMap = {};
const actionType = (t, id) => {
  return `${t}_${id}`;
}

// ------------
// action types
// ------------
export const actionTypes = {
    ATTACH_ENTRIES: '@@paginator/ATTACH_ENTRIES',
    ADDING_ITEM: '@@paginator/ADDING_ITEM',
    ADD_ITEM: '@@paginator/ADD_ITEM'
};

// ---------------
// action creators
// ---------------
function actionCreators(config) {
    const { listId, ...restConfig } = config;
    const pageActions = composablesPaginate({ listId });
    stateMap[listId] = {
        ...(stateMap[listId] || {}),
        ...restConfig
    };

    const _actionCreators = {
        attachEntries: (attachItems = []) => ({
            type: actionType(actionTypes.ATTACH_ENTRIES, listId),
            attachResults: attachItems
        }),
        addItem: (itemData, directionTo) => ({
            type: actionType(actionTypes.ADD_ITEM, listId),
            directionTo: directionTo || 'end', // start or end(default)
            itemData
        }),
        addingItem: () => ({
            type: actionType(actionTypes.ADDING_ITEM, listId)
        }),

        // bound action creators
        // ---------------------
        infinityAsync: (fetchAction) => (dispatch, getState) => {
            const { params:{ totalCountProp, resultsProp } } = listConfig(listId);
            if(!fetchAction) { return Promise.resolve(null); }

            const promise = dispatch(fetchAction);
            const recipe = getPaginator(listId, getState());

            return promise.then(resp => {
                const attachedItems = recipe.get('page') > 1 ? recipe.get('prevResults').toJS().concat(resp.data[resultsProp]) : resp.data[resultsProp];

                // attach new entries to previous results
                dispatch(_actionCreators.attachEntries(resp.data[resultsProp]));

                return {
                    data: {
                        [resultsProp]: attachedItems,
                        [totalCountProp]: resp.data[totalCountProp]
                    }
                };
            });
        },
        addAsync: (storeAction, directionTo) => (dispatch) => {
            if(!storeAction) { return Promise.resolve(null); }

            const promise = dispatch(storeAction);

            dispatch(_actionCreators.addingItem());
            return promise.then(resp => {
                dispatch(_actionCreators.addItem(resp.data, directionTo));

                return resp.data;
            });
        },
        loadByState: (state, value, time = 0) => (dispatch) => {

            dispatch(pageActions.resetResults([]));

            if(time) {
                return new Promise(resolve => {
                    setTimeout(() => (
                        resolve( dispatch(pageActions.setFilter(state, value || undefined)) )
                    ), time)
                });
            }

            return dispatch(pageActions.setFilter(state, value || undefined));
        },
        loadByStates: (states, time = 0) => (dispatch) => {

            dispatch(pageActions.resetResults([]));

            if(time) {
                return new Promise(resolve => {
                    setTimeout(() => {
                        resolve( dispatch(pageActions.setFilters(states)) )
                    }, time);
                });
            }

            return dispatch(pageActions.setFilters(states));
        },
        // ----------------------------------------
        // dispatcher actions customize for the app
        // ----------------------------------------
        loadEntries: (pageInfo) => (dispatch, getState) => {
            const { params:{ endpoint, loadTypes, cancelFecth } } = listConfig(listId);
            // if(typeof cancelFecth === 'function') cancelFecth('Operation canceled by the user.');
            const { page, pageSize, ...restQuery } = pageInfo.query;
            const { session } = getState();

            const fetchData = fetchCreator(loadTypes, endpoint, cancelFecth);

            return dispatch(_actionCreators.infinityAsync(fetchData(
                { 'csrftoken': session.csrftoken },
                {
                    offset: (page - 1) * pageSize,
                    limit: pageSize,
                    ...( JSON.parse(JSON.stringify(restQuery)) )
                }
            )));
        },
        storeEntry: (nameForm, data = {}, directionTo = 'end') => (dispatch, getState) => {
            const { params:{ storeTypes, endpointPost } } = listConfig(listId);
            const { form, session } = getState();

            const storeData = storeCreator(storeTypes, endpointPost);

            const promise = dispatch(_actionCreators.addAsync(storeData({
                'csrftoken': session.csrftoken,
                '_token': session.csrftoken,
                ...(form[nameForm] || {}),
                ...data
            }), directionTo));

            return promise.then(record => {
                // dispatch afterStore if, it comming
                stateMap[listId].afterStore && dispatch(stateMap[listId].afterStore(record));

                return record;
            });
        },
        showByState: (state, value, time = 0) => (dispatch) => {
            const { params:{ cancelFecth } } = listConfig(listId);
            if(typeof cancelFecth === 'function' && time) cancelFecth(`Operation canceled by the user in filtering: ${listId}.`);

            return dispatch(_actionCreators.loadByState(
                state,
                value,
                time
            ));
        },
        showByStates: (states, time = 0) => (dispatch) => {
            const { params:{ cancelFecth } } = listConfig(listId);
            if(typeof cancelFecth === 'function' && time) cancelFecth(`Operation canceled by the user in filtering: ${listId}.`);

            return dispatch(_actionCreators.loadByStates(states, time));
        }
    };

    return _actionCreators;
}
export function composables(config) {
    return {
        ...actionCreators(config),
        ...composablesPaginate(config)
    }
};

// Higher order for create a paginator reducer
// @param config Object
export default function createPaginator(config) {
    const resolve = t => actionType(t, config.listId);

    // Initial configuration for pagination config
    configurePageParams({
        id: (config.pageParams && config.pageParams.idProps) || 'cod'
    });

    // reference to actions customize for the app
    const pageActions = actionCreators(config);

    return createPaginate({
        listId: config.listId,
        fetch: config.fetch || pageActions.loadEntries,
        locator: config.locator || ( state => state[config.listId] ),
        initialSettings: {
            pageSize: 15,
            prevResults: [],
            isAdding: false,
            ...(config.initialSettings || {})
        },
        pageParams: {
            resultsProp: 'items',
            totalCountProp: 'totalEntries',
            ...(config.pageParams || {})
        },
        cache: true,
        augmentWith: {
            [resolve(actionTypes.ATTACH_ENTRIES)]: (state, action) => {
                let prevResults = List();

                if( state.get('page') > 1 ) {
                    prevResults = state.get('prevResults');
                }

                return state.merge({
                    prevResults: prevResults.concat(Immutable.fromJS(action.attachResults))
                });
            },
            [resolve(actionTypes.ADDING_ITEM)]: (state, action) => {
                return state.set('isAdding', true);
            },
            [resolve(actionTypes.ADD_ITEM)]: (state, action) => {
                const directionTo = (action.directionTo && action.directionTo === 'start') ? 'unshift' : 'push';

                return state.merge({
                    totalCount: state.get('totalCount') + 1,
                    results: state.get('results').toList()[directionTo](Immutable.fromJS(action.itemData)),
                    isAdding: false
                });
            },
            ...(config.augmentWith || {})
        }
    });
}
