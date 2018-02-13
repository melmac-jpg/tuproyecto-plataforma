// resources/server/index.mjs

require('babel-register');
require('../assets/config');

// include dependencies
var express = require('express'),
    path = require('path'),
    bodyParser = require('body-parser'),
    app = express();

// define assets paths of the application
process.env.NODE_PATH = __dirname;
global._baseDir = __dirname +'/../assets/';
global.getAssetsPath = function (topath, currentPath) {
    currentPath || (currentPath = __dirname);
    return path.relative( currentPath, path.resolve(_baseDir, topath) );
}

app.use(bodyParser.json());
app.use(bodyParser.urlencoded({ extended: false }));

// Serve static files
app.use( express.static('../../public') );

// include components server side render
require('./ssrender')(app);

// if (process.env.NODE_ENV === 'production') {
//     require('./server.prod')(app);
// } else {
    require('./server.dev')(app);
// }
