// resources/assets/js/stores/paginator.js
import Immutable, { Map, List } from 'immutable';
import {
    createPaginator as createPaginate,
    composables as composablesPaginate,
    configurePageParams
} from '@orange-marmalade/paginate-this';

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
function actionCreators(id) {
    const pageActions = composablesPaginate({ listId: id });

    return {
        attachEntries: (attachItems = []) => ({
            type: actionType(actionTypes.ATTACH_ENTRIES, id),
            attachResults: attachItems
        }),
        addItem: (itemData, directionTo) => ({
            type: actionType(actionTypes.ADD_ITEM, id),
            directionTo: directionTo || 'end', // start or end(default)
            itemData
        }),
        addingItem: () => ({
            type: actionType(actionTypes.ADDING_ITEM, id)
        }),

        // bound action creators
        // ---------------------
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
        }
    };
}
export function composables(config) {
    return {
        ...actionCreators(config.listId),
        ...composablesPaginate(config)
    }
};

// Higher order for create paginator reducer
// @param config Object
export default function createPaginator(config) {
    const resolve = t => actionType(t, config.listId);

    // Initial configuration for pagination config
    configurePageParams({
        id: (config.pageParams && config.pageParams.idProps) || 'cod'
    });

    return createPaginate({
        listId: config.listId,
        fetch: config.fetch,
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
