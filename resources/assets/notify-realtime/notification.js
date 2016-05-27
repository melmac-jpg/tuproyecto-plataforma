// Notification main file app
var mongoose = require('mongoose'),
	Misc = require('../js/helpers/misc.js'),
	cookieParser = require('cookie-parser'),
	session = require('express-session'),
	MongoStore = require('connect-mongo')(session);

exports = module.exports = function (app, config) {
	// Connection to DB
	mongoose.connect('mongodb://'+ config.db.host +'/'+ config.db.name);

	var db = mongoose.connection;

	// Events handler to the connection DB
	db.on('error', console.error.bind(console, 'connection error:'));
	db.once('open', function() { console.log('Connected to Database'); });

	// Session configuration
	var memoryStore = new MongoStore({ db: config.db.name, mongooseConnection: db });
	var sessionStore = session({secret: config.session['secret'], store: memoryStore});

	app.use(cookieParser(config.cookie.secret));
	app.use(sessionStore);

	// Import Models and controllers
	require('./models/user')(app, mongoose);
	require('./models/notification')(app, mongoose);
	// require('./controllers/notifications');

	// Return attributes
	return {app: app, sessionStore: sessionStore};
};
