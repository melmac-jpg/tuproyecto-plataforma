//File: models/globalnotify.js
exports = module.exports = function (app, mongoose) {

	var Schema = mongoose.Schema;

	var GlobalNotifySchema = new Schema({
		title: String,
		content: String,
		image: String,
		receivedBy: Array,
		deliveredBy: Schema.Types.ObjectId,
		readBy: Array,
		created: { type: Date, 'default': Date.now() }
	});

	var GlobalNotify = mongoose.model('GlobalNotify', GlobalNotifySchema);
}
