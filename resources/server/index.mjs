// resources/server/index.js

// require = require("@std/esm")(module);
require('babel-register');
require('../assets/config');

var fs = require('fs');

// Secure options server
var credentials = {
    key: fs.readFileSync('/usr/local/apache/ssl/redcoomeva/redcoomeva.key'),
    cert: fs.readFileSync('/usr/local/apache/ssl/redcoomeva/STAR_redcoomeva_com.crt')
};

// include dependencies
var http = require('http'),
    https = require('https'),
    express = require('express'),
    config = require('../assets/config/config.json'),
    path = require('path'),
    bodyParser = require('body-parser'),
    app = express(),
    server = http.Server(app);
    serverssl = https.Server(credentials, app);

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

// get notifications application
var notification = require( getAssetsPath('notify-realtime/notification', __dirname) )(app, config);

// use websokect with socket.io
require('./io')(serverssl, config, notification.sessionStore);

// Server listening on port 3001
server.listen(config.port, function (err) {
    if (err) throw err;

    console.log( 'Servidor corriendo en '+ config.host +':'+ config.port );
});

// Server ssl listening on port 8443
serverssl.listen(8443, function (err) {
    if (err) throw err;

    console.log( 'Servidor SSL corriendo en '+ config.host +': 8443' );
});


