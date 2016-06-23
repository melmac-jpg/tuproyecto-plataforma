// Notification main file app
var mongoose = require('mongoose'),
	Misc = require('../js/helpers/misc.js'),
	cookieParser = require('cookie-parser'),
	session = require('express-session'),
	passport = require('passport'),
    LocalStrategy = require('passport-local').Strategy,
	MongoStore = require('connect-mongo')(session);

exports = module.exports = function (app, config) {
	// Connection to DB
	mongoose.connect('mongodb://'+ (config.db.username && config.db.password ? config.db.username +':'+ config.db.password +'@' : '')+ config.db.host +'/'+ config.db.name);

	console.log('mongodb://'+ (config.db.username && config.db.password ? config.db.username +':'+ config.db.password +'@' : '')+ config.db.host +'/'+ config.db.name)
	
	var connection = mongoose.connection;

	// Events handler to the connection DB
	connection.on('error', console.error.bind(console, 'connection error:'));
	connection.once('open', function() { console.log('Connected to Database'); });

	// Session configuration
	var memoryStore = new MongoStore({
		mongooseConnection: connection,
		touchAfter: 24 * 3600,
		ttl: 2 * 24 * 60 * 60 // = 2 days. Default
	});
	var sessionStore = session({
		key: config.session['key'],
		secret: config.session['secret'],
		resave: false,
		saveUninitialized: false,
		cookie: {
			httpOnly: true,
			maxAge: 2 * 24 * 60 * 60 * 1000 // millisecond
		},
		store: memoryStore });

	app.use( cookieParser(config.cookie.secret) );
	app.use( sessionStore );
	app.use( passport.initialize() );
	app.use( passport.session() );

	// Import Models and controllers
	var User = require('./models/user')(app, mongoose);
	require('./models/notification')(app, mongoose);
	// require('./controllers/notifications');

	// use static authenticate method of model in LocalStrategy
	passport.use( new LocalStrategy(User.authenticate()) );

	// use static serialize and deserialize of model for passport session support
	passport.serializeUser(User.serializeUser());
	passport.deserializeUser(User.deserializeUser());

	// Return attributes
	return {app: app, sessionStore: sessionStore};
};
