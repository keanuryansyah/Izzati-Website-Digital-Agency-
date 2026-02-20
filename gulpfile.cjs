const gulp = require('gulp');
const sass = require('gulp-sass')(require('sass'));
const cleanCSS = require('gulp-clean-css');
const autoprefixer = require('gulp-autoprefixer').default;
const sourcemaps = require('gulp-sourcemaps');

function scssTask() {
  return gulp.src('resources/scss/app.scss')
    .pipe(sourcemaps.init())
    .pipe(sass().on('error', sass.logError))
    .pipe(autoprefixer())
    .pipe(cleanCSS())
    .pipe(sourcemaps.write('.'))
    .pipe(gulp.dest('public/css'));
}

function watchTask() {
  gulp.watch('resources/scss/**/*.scss', scssTask);
}

exports.default = gulp.series(scssTask, watchTask);
