// resources/assets/config/index.js
import config from './config.json';

// if( process.env.NODE_ENV !== 'production' || process.env.TEST ) {
    for (var k in config) {
        process.env[k] = config[k]
    }
// }
