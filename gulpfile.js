const gulp     = require( 'gulp' );
const sass     = require( 'gulp-sass' )( require( 'sass' ) );
const cleanCSS = require( 'gulp-clean-css' );
const rename   = require( 'gulp-rename' );
const uglify   = require( 'gulp-uglify' );

function compileScripts( done ) {
  const { gulpEsbuild } = require( 'gulp-esbuild' );
  gulp.src(['*.ts'])
    .pipe( gulpEsbuild({
			entryPoints: ['assets-dev/ts/*.ts'],
			outbase: 'assets-dev/ts',
			charset: 'utf8',
			target: ['es2022']
		}))
		.pipe( gulp.dest( 'assets/js' ) )
		.pipe( uglify() )
		.pipe( rename({ suffix: '.min' }) )
		.pipe( gulp.dest( 'assets/js' ) );
	done();
}

function compileStyles( done ) {
	gulp.src(['assets-dev/scss/*.scss'])
		.pipe( sass.sync().on( 'error', sass.logError ) )
		.pipe( gulp.dest( 'assets/css' ) )
		.pipe( cleanCSS() )
		.pipe( rename( { suffix: '.min' } ) )
		.pipe( gulp.dest( 'assets/css' ) );
	done();
}

gulp.task( 'scripts', compileScripts );
gulp.task( 'styles', compileStyles );

exports.default = function() {
  gulp.watch( 'assets-dev/ts/*.ts', compileScripts );
  gulp.watch( 'assets-dev/scss/**/*.scss', compileStyles );
};