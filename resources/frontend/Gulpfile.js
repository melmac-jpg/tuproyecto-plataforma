/*
* include dependencies
*/
var gulp = require('gulp'),
	browserify = require('browserify'),
	babelify = require('babelify'),
	source = require('vinyl-source-stream');

//
gulp.task('build', function () {
	return browserify({
		entries: './main.js',
		extensions: ['js'],
		debug: true
	})
	.transform( babelify )
	.bundle()
	.pipe( source('bundle.js') )
	.pipe( gulp.dest('./') )
});

// copying
gulp.task('copy', function () {
	//move jQuery file to public/js/vendor/ directory
	// gulp.src( ['./app/libs/jquery/dist/jquery.min.js'] )
	// 	.pipe( gulp.dest('./wp-content/themes/cycasociados/js/vendor/') );
});


// watcher task of other tasks
gulp.task('watch', function () {

	gulp.watch(['./main.js', './server/server.js'], ['build']);
});

// Register default task
gulp.task('default', ['build', 'watch']);

