// resources/js/stores/like.js
import { buildActionType as actionType } from './store';
import { fetchCreator, storeCreator } from '../middleware/api';

const initialState = {};
const initialSettings = {};
const stateMap = {};

// set constant to define the list id name
export const REDUCER_ID = 'like';

// ------------
// action types
// ------------
export const actionTypes = {
    'LIKE': '@@like/LIKE'
};

// ---------------
// action creators
// ---------------
function actionCreators(config) {
    const { reducerId, ...restConfig } = config;
    stateMap[reducerId] = {
        ...(stateMap[reducerId] || {}),
        ...restConfig
    };

    return {
        fetchOneLike: () => (dispatch) {

        }
    };
}

export function composables(config) {
    return actionCreators(config);
}

// --------
// reducers
// --------
export function reducer(state = initialState, action) {
    const { type, payload, error, data } = action;

    return state;
}
// higher order reducer to build a like reducer
export default createLike(config) {
    const likeActions = actionCreators(config);

    return (state = initialSettings, action) => {

        return state;
    }
}
