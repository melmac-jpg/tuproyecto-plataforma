/*
* include dependencies
*/
var gulp = require('gulp'),
	uglify = require('gulp-uglify'),
	browserify = require('browserify'),
	babelify = require('babelify'),
	buffer = require('vinyl-buffer'),
	source = require('vinyl-source-stream');

//
gulp.task('build', function () {
	return browserify({
		entries: ['./resources/assets/notify-realtime/main.js'],
		extensions: ['js'],
		debug: false
	})
	.transform( babelify )
	.bundle()
	.pipe( source('realtime.app.js') )
	.pipe( buffer() )
	.pipe( uglify({
		compress: {
			drop_console: false
		},
		beautify: true,
		mangle: false
	}) )
	.pipe( gulp.dest('./public/js/') )
});

// copying
gulp.task('copy', function () {
	//move jQuery file to public/js/vendor/ directory
	// gulp.src( ['./app/libs/jquery/dist/jquery.min.js'] )
	// 	.pipe( gulp.dest('./wp-content/themes/cycasociados/js/vendor/') );
});


// watcher task of other tasks
gulp.task('watch', function () {

	gulp.watch(['./resources/assets/notify-realtime/**.js', './resources/assets/config/config.json', './resources/server/**.js', './gulpfile.js'], ['build']);
});

// Register default task
gulp.task('default', ['build', 'watch']);
