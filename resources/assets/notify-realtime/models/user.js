//File: models/user.js
var mongoose = require('mongoose'),
	Schema = mongoose.Schema;

var userSchema = new Schema({
	name: String,
	code: { type: Number, unique: true, required: true },
	nickname: { type: String, unique: true, required: true },
	avatar: String
});

userSchema.statics.createOne = function (profile, done) {
	// this.findOne();
}

var User = mongoose.model('User', userSchema);
