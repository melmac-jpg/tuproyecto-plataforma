var _ = require('underscore');

//File: models/notification.js
exports = module.exports = function (app, mongoose) {

	var Schema = mongoose.Schema;

	var notificationSchema = new Schema({
		title: { type: String, trim: true },
		content: { type: String, trim: true },
		image: String,
		receivedBy: [{type: Schema.Types.ObjectId, ref: 'User'}],
		deliveredBy: [{type: Schema.Types.ObjectId, ref: 'User'}],
		readBy: [{type: Schema.Types.ObjectId, ref: 'User'}],
		deletedBy: [{type: Schema.Types.ObjectId, ref: 'User'}],
		openedBy: [{type: Schema.Types.ObjectId, ref: 'User'}],
		// read: { type: Boolean, 'default': false },
		isGlobal: { type: Boolean, 'default': false },
		created: { type: Date, 'default': Date.now() },
		institution: { type: Number, required: true },
		url: { type: String },
		type: { type: Number, 'default': 1, required: true }, // general = 1, friendship = 2, like = 3, favorite = 4
		resource: { type: Number },
		module: { type: Number }
	});

	//
	// Methods
	//

	/**
	* get notification existing
	* @param notify Object
	* @return Promise
	*/
	notificationSchema.statics.findResource = function (notify, user) {

		var notifyQuery = this.findOne({

			resource: notify.resource || null,
			module: notify.module || null,
			institution: notify.institution,
			readBy: { $nin: [user] },
			deletedBy: { $nin: [user] },
			receivedBy: { $in: [user] },
			type: { $in: [3,4] },
			$and: [ { type: notify.type } ]

		}, 'title type resource module deliveredBy')
		.populate(
			'deliveredBy',
			'name nickname avatar cod'
		)
		.exec(function (err) {
			if(err) return console.log( 'Error when retrieve a notification::', err );
		});

		return ( notifyQuery.then(function (notification) {
			return notification;
		}) );
	};

	/**
	* get notifications and count of them for user
	* @param user Document MongoDb
	* @param settings Object
	* @param done Function callback
	* @return Promise with param - [notificationsUser, notifyCount]
	*/
	notificationSchema.statics.getNotsNCount = function (user, settings, done) {
		// Query notifications
		var _return = null,
			Notification = this,
			notificationsUser = {},
			notifyCount = 0,
			notifyQuery = Notification.find({
				$or: [{"receivedBy": user}, {isGlobal:true}],
				deletedBy: { $nin: [user] }
			}, 'title content image deliveredBy isGlobal created readBy institution url type').where(settings.where),
			countQuery = Notification.find({
				$or: [{"receivedBy": user}, {isGlobal:true}],
				deletedBy: { $nin: [user] },
				openedBy: { $nin: [user] }
			}, 'title content image deliveredBy isGlobal created readBy institution url type').where(settings.where);


		// Notification.aggregate([
		// 	{ $match: { $or: [{"receivedBy": mongoose.Types.ObjectId(user.id)}, {isGlobal:true}], deletedBy: { $nin: [mongoose.Types.ObjectId(user.id)] } } },
		// 		{
		// 			$project: { _id: 1, title: 1, content: 1, image: 1, url: 1, created: 1, deliveredBy: 1, read: {
		//    			$anyElementTrue: [ {$ifNull: [{ $map: { "input": "$readBy", "as": "el", "in": { $eq: [ "$$el", mongoose.Types.ObjectId(user.id)] }} }, [false]]} ]
		//    			}
		// 			}
		// 		}
		// ]).exe(function (err, nots) {
		//     if (err) {
		//         console.log(err);
		//         return;
		//     }
		//     console.log(nots);
		// });

		// return [notificationsUser, notifyCount];

		// Get notifications quantity
		countQuery.where( {readBy: { $nin: [user] }} ).count(function (err, count) {

			if(!err) {
				notifyCount = count;

			}else { console.log( 'Count notification::', err); }

			// Get notifications
			notifyQuery.sort( {created:-1} ).limit(settings.limit)
				.populate('receivedBy deliveredBy', settings.fields)
				.populate({
					path: 'readBy',
					match: { '_id': user._id },
					select: 'cod _id',
					options: { limit: 1 }
				})
				.exec(function (err, nots) {
					if(err) return done(notificationsUser, notifyCount, err);

					_.each(nots, function(notificationDoc, index) {
						nots[index].deliveredBy = _.last(notificationDoc.deliveredBy);
					});

					notificationsUser = nots;

				}).then(function (nots) {

					done(notificationsUser, notifyCount);
				});
		});

		notifyQuery.then(function () {
			_return = [notificationsUser, notifyCount];
		});

		return _return;
	};

	var Notification = mongoose.model('Notification', notificationSchema);
};
