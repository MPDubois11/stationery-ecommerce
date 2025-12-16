<?php

function main_files()
{
    // Enqueue Styles
    wp_enqueue_style('custom-google-fonts', '//fonts.googleapis.com/css2?family=BBH+Bartle&family=Raleway:ital,wght@0,100..900;1,100..900');
    wp_enqueue_style('bootstrap-css', get_theme_file_uri('/css/bootstrap.min.css'));
    wp_enqueue_style('font-awesome-css', get_theme_file_uri('/css/font-awesome.min.css'));
    wp_enqueue_style('ionicons-css', get_theme_file_uri('/css/ionicons.min.css'));
    wp_enqueue_style('animate-css', get_theme_file_uri('/css/animate.css'));
    wp_enqueue_style('revolution-slider-css', get_theme_file_uri('/js/rs-plugin/css/settings.css'));
    wp_enqueue_style('theme-css', get_theme_file_uri('/css/style.css'));
    wp_enqueue_style('responsive-css', get_theme_file_uri('/css/responsive.css'));
    wp_enqueue_style('main-css', get_theme_file_uri('/css/main.css'));

    wp_enqueue_script('modernizr', get_theme_file_uri('/js/modernizr.js'), [], '1.0', false);
    
    wp_add_inline_script('jquery', 'window.$ = jQuery;');
    
    wp_enqueue_script('bootstrap-js', get_theme_file_uri('/js/bootstrap.min.js'), ['jquery'], '1.0', true);
    wp_enqueue_script('owl-carousel', get_theme_file_uri('/js/owl.carousel.min.js'), ['jquery'], '1.0', true);
    wp_enqueue_script('fat-nav', get_theme_file_uri('/js/jquery.fatNav.min.js'), ['jquery'], '1.0', true);
    wp_enqueue_script('lighter', get_theme_file_uri('/js/jquery.lighter.js'), ['jquery'], '1.0', true);
    wp_enqueue_script('smooth-scroll', get_theme_file_uri('/js/smooth-scroll.js'), ['jquery'], '1.0', true);
    wp_enqueue_script('own-menu', get_theme_file_uri('/js/own-menu.js'), ['jquery'], '1.0', true);
    wp_enqueue_script('revolution-tools', get_theme_file_uri('/js/rs-plugin/js/jquery.tp.t.min.js'), ['jquery'], '1.0', true);
    wp_enqueue_script('revolution-slider', get_theme_file_uri('/js/rs-plugin/js/jquery.themepunch.revolution.js'), ['jquery', 'revolution-tools'], '1.0', true);
    wp_enqueue_script('main-js', get_theme_file_uri('/js/main.js'), ['jquery', 'bootstrap-js', 'owl-carousel', 'fat-nav', 'lighter', 'smooth-scroll', 'own-menu', 'revolution-slider'], '1.0', true);
}

add_action('wp_enqueue_scripts', 'main_files');
