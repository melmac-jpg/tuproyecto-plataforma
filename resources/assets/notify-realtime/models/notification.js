//File: models/notification.js
exports = module.exports = function (app, mongoose) {

	var Schema = mongoose.Schema;

	var notificationSchema = new Schema({
		title: String,
		content: String,
		image: String,
		receivedBy: [{type: Schema.Types.ObjectId, ref: 'User'}],
		deliveredBy: {type: Schema.Types.ObjectId, ref: 'User'},
		// read: { type: Boolean, 'default': false },
		readBy: [{type: Schema.Types.ObjectId, ref: 'User'}],
		isGlobal: { type: Boolean, 'default': false },
		created: { type: Date, 'default': Date.now() }
	});

	var Notification = mongoose.model('Notification', notificationSchema);
};
