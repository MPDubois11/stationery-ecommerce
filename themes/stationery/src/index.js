// All JS files are loaded directly via functions.php
// jQuery plugins don't bundle well with webpack
// This file is kept for future custom JS code

import jQuery from 'jquery';
window.$ = window.jQuery = jQuery;

