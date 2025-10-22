//-----------------------
// List of packages
//-----------------------
import gulp from 'gulp';

// nunjucks packages
import nunjucksRender from 'gulp-nunjucks-render';

// css packages
import gulpSass from 'gulp-sass';
import * as dartSass from 'sass';
import sourcemaps from 'gulp-sourcemaps';
import postcss from 'gulp-postcss';
import cssnano from 'cssnano';
import autoprefixer from 'autoprefixer';
import sassGlob from 'gulp-sass-glob';

// js packages
import concat from 'gulp-concat';
import uglify from 'gulp-uglify';

// image packages
import imagemin from 'gulp-imagemin';

// server packages
import browserSync from 'browser-sync';

// others
import data from 'gulp-data';
import plumber from 'gulp-plumber';
import newer from 'gulp-newer';
import fs from 'fs';
import path from 'path';


//-----------------------
// Sass setup
//-----------------------
const sass = gulpSass(dartSass);

//-----------------------
// Paths
//-----------------------
const paths = {
  styles: {
    src: 'app/assets/scss/**/*.scss',
    dest: 'dist/assets/css',
    destWp: 'wp/assets/css',
  },
  scripts: {
    src: [
      'app/assets/js/vendor/jquery-3.7.1.min.js',
      'app/assets/js/vendor/*.js',
      'app/assets/js/main.js'
    ],
    dest: 'dist/assets/js',
    destWp: 'wp/assets/js',
  },
  images: {
    src: 'app/assets/img/**/*',
    dest: 'dist/assets/img',
    destWp: 'wp/assets/img',
  },
  font: {
    src: 'app/assets/font/**/*',
    dest: 'dist/assets/font',
    destWp: 'wp/assets/font',
  },
  njk: {
    src: 'app/pages/**/*.njk',
    data: './app/_data/data.json',
    template: 'app/_template',
    dest: 'dist',
  },
  server: 'dist',
};

//-----------------------
// Tasks
//-----------------------
export function styles() {
  return gulp.src(paths.styles.src)
    .pipe(plumber())
    .pipe(sassGlob())
    .pipe(newer(paths.styles.dest))
    .pipe(sourcemaps.init())
    .pipe(sass().on('error', sass.logError))
    .pipe(postcss([autoprefixer(), cssnano()]))
    .pipe(sourcemaps.write('.'))
    .pipe(gulp.dest(paths.styles.destWp))
    .pipe(gulp.dest(paths.styles.dest));
}

export function scripts() {
  return gulp.src(paths.scripts.src)
    .pipe(plumber())
    .pipe(newer(paths.scripts.dest))
    .pipe(concat('all.min.js'))
    .pipe(uglify())
    .pipe(gulp.dest(paths.scripts.destWp))
    .pipe(gulp.dest(paths.scripts.dest));
}

export function images() {
  return gulp.src(paths.images.src, { encoding: false })
    .pipe(plumber())
    .pipe(newer(paths.images.dest))
    .pipe(imagemin())
    .pipe(gulp.dest(paths.images.dest))
    .pipe(gulp.dest(paths.images.destWp));
}

export function fonts() {
  return gulp.src(paths.font.src)
    .pipe(plumber())
    .pipe(newer(paths.font.dest))
    .pipe(gulp.dest(paths.font.dest))
    .pipe(gulp.dest(paths.font.destWp));
}

export function nunjucks() {
  return gulp.src(paths.njk.src)
    .pipe(plumber())
    .pipe(newer(paths.njk.dest))
    .pipe(data(() => {
      const jsonPath = path.resolve(paths.njk.data);
      const json = fs.readFileSync(jsonPath, 'utf-8');
      return JSON.parse(json);
    }))
    .pipe(nunjucksRender({
      path: paths.njk.template,
      ext: '.html',
      inheritExtension: false,
      envOptions: { watch: false },
    }))
    .pipe(gulp.dest(paths.njk.dest));
}

const createServer = browserSync.create();
export function server(done) {
  createServer.init({
    notify: false,
    open: true,
    server: { baseDir: paths.server },
  });
  done();
}

export function reload(done) {
  createServer.reload();
  done();
}

export function watch() {
  gulp.watch(paths.njk.src, gulp.series(nunjucks, reload));
  gulp.watch(paths.njk.template + '/**/*.njk', gulp.series(nunjucks, reload));
  gulp.watch(paths.njk.data, gulp.series(nunjucks, reload));
  gulp.watch(paths.styles.src, gulp.series(styles, reload));
  gulp.watch(paths.scripts.src, gulp.series(scripts, reload));
  gulp.watch(paths.images.src, gulp.series(images, reload));
  gulp.watch(paths.font.src, gulp.series(fonts, reload));
}

//-----------------------
// Build/Default
//-----------------------
const build = gulp.series(
  gulp.parallel(styles, scripts, images, fonts, nunjucks)
);

export default gulp.series(build, server, watch);
