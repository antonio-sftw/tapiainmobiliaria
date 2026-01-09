// GULP - SASS
const {src, dest, watch} = require('gulp');
const sass = require('gulp-sass');
// CSS
const autoprefixer = require('autoprefixer');
const postcss = require('gulp-postcss');
const cssnano = require('cssnano');
// JS
const concat = require('gulp-concat');
const terser = require('gulp-terser-js');
// AMBOS
const sourcemaps = require('gulp-sourcemaps');
// IMAGENES
const imagemin = require('gulp-imagemin');
const notify = require('gulp-notify');
const cache = require('gulp-cache');
const webp = require('gulp-webp');

const rutas = {
    scss: 'src/scss/**/*.scss',
    jscript: 'src/js/**/*.js',
    imagenes: 'src/imagenes/**/*'
}

// Funcion que compila SASS
function css() {
    return src(rutas.scss)
        .pipe(sourcemaps.init())
        .pipe(sass())
        .pipe(postcss([autoprefixer(), cssnano()]))
        .pipe(sourcemaps.write('.'))
        .pipe(dest('./public/build/css'));
}

// Funcion que compila todos los archivos JavaScript en uno solo
function javascript() {
    return src(rutas.jscript)
      .pipe(sourcemaps.init())
      .pipe(concat('bundle.js')) // final output file name
      .pipe(terser())
      .pipe(sourcemaps.write('.'))
      .pipe(dest('./public/build/js'))
}

// Funcion que compila en tiempo real
function actualizarArchivos() {
    watch(rutas.scss, css);
    watch(rutas.jscript, javascript);
}

// Funcion que hace mas ligeras mis imagenes
function imagenes() {
    return src(rutas.imagenes)
        .pipe(cache(imagemin({ optimizationLevel: 3}))) // 
        .pipe(dest('./public/build/imagenes'))
        .pipe(notify({ message: 'Imagen Minificada'}));
}

// Funcion que convierte mis imagenes a webp
function versionWebp() {
    return src(rutas.imagenes)
        .pipe( webp() )
        .pipe(dest('./public/build/imagenes'))
        .pipe(notify({ message: 'Imagen Convertida a Webp'}));
}

  
exports.css = css;
exports.javascript = javascript;
exports.actualizarArchivos = actualizarArchivos; // CTRL+C para detener su ejecucion
exports.imagenes = imagenes;
exports.versionWebp = versionWebp;