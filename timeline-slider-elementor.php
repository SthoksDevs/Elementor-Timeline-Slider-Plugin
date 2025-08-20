<?php
/**
 * Plugin Name: Timeline Slider Elementor
 * Description: Swiper.js timeline slider as an Elementor widget with date, content, and image.
 * Version: 1.0
 * Author: Thokozane Nhlangulela
 */

if ( ! defined( 'ABSPATH' ) ) exit;

// Load Widget Class
function tse_register_timeline_slider_widget( $widgets_manager ) {
    require_once( __DIR__ . '/widgets/timeline-slider.php' );
    $widgets_manager->register( new \TSE_Timeline_Slider_Widget() );
}
add_action( 'elementor/widgets/register', 'tse_register_timeline_slider_widget' );

// Enqueue scripts and styles
function tse_enqueue_scripts() {
    // Swiper
    wp_enqueue_style( 'swiper-css', 'https://unpkg.com/swiper/swiper-bundle.min.css', [], '11' );
    wp_enqueue_script( 'swiper-js', 'https://unpkg.com/swiper/swiper-bundle.min.js', [], '11', true );

    // Custom CSS & JS
    wp_enqueue_style( 'tse-timeline-css', plugin_dir_url( __FILE__ ) . 'assets/css/timeline-slider.css', [], '1.0' );
    wp_enqueue_script( 'tse-timeline-js', plugin_dir_url( __FILE__ ) . 'assets/js/timeline-slider.js', [ 'jquery', 'swiper-js' ], '1.0', true );
}
add_action( 'wp_enqueue_scripts', 'tse_enqueue_scripts' );
