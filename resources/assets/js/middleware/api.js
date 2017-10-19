// resources/assets/js/middleware/api.js
import { normalize, schema } from 'normalizr';
import { camelizeKeys } from 'humps';
// import fetch from 'isomorphic-fetch';

export const API_ROOT = 'http://localhost/plataforma/public';

/**
 * Fetches an API response and normalizes the result JSON according to schema.
 * This makes every API response have the same shape, regardless of how nested it was.
 *
 * @param endpoint String
 * @param data Object
 * @param meta Object
 * @param schema Object
 * @return Promise
 */
const callApi = ({ endpoint, schema, data, meta }) => {
    const fullUrl = (endpoint.indexOf(API_ROOT) === -1) ? API_ROOT + endpoint : endpoint;
    let customHeaders = {
        "X-Requested-With": "XMLHttpRequest"
    };
    meta && meta.csrftoken && (customHeaders['X-CSRF-TOKEN'] = meta.csrftoken);

    return fetch(fullUrl, {
        headers: customHeaders,
        body: data
    })
    .then(response =>
        response.json().then(json => {

            if (!response.ok) {
                return Promise.reject(json)
            }

            const camelizedJson = camelizeKeys(json);

            return camelizedJson; //normalize(camelizedJson, schema);
        })
    );
}

// Action key that carries API call info interpreted by this Redux middleware.
export const CALL_API = 'CALL_API';

// A Redux middleware that interprets actions with CALL_API info specified.
// Performs the call and promises when such actions are dispatched.
export default store => next => action => {
    const callAPI = action[CALL_API];

    if (typeof callAPI === 'undefined') {
        return next(action)
    }

    let { endpoint } = callAPI;
    const { data, meta, schema, types } = callAPI;

    if( typeof endpoint === 'function' ) {
        endpoint = endpoint(store.getState());
    }

    if( typeof endpoint !== 'string' ) {
        throw new Error('Specify a string endpoint URL.');
    }

    // if( !schema ) {
    //     throw new Error('Specify one of the exported Schemas.');
    // }

    if( !Array.isArray(types) || types.length !== 3 ) {
        throw new Error('Expected an array of three action types.');
    }

    // if( !types.every(type => typeof type !== 'string') ) {
    //     throw new Error('Expected action types to be strings.');
    // }

    const actionWith = newAction => {
        const finalAction = Object.assign({}, action, newAction);
        delete finalAction[CALL_API];
        return finalAction;
    };

    const [ requestType, successType, failureType ] = types;
    next(actionWith({ type: requestType }));

    return callApi({ endpoint, schema, data, meta }).then(
        response => next(actionWith({
            type: successType,
            data: response
        })),
        error => {
            return next(actionWith({
                type: failureType,
                error: (error.message && error) || new Error('Something bad happened')
            }));

            throw error;
        }
    );
}
