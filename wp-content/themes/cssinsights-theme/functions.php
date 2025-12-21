<?php

// Register lesson CPT
function cssi_register_lesson_cpt() {
    register_post_type('lesson', [
        'label' => 'Lessons',
        'public' => true,
        'has_archive' => true,
        'show_in_rest' => true,
        'supports' => ['title', 'editor', 'comments'],
        'rewrite' => ['slug' => 'lessons'],
    ]);
}
add_action('init', 'cssi_register_lesson_cpt');

// Register subject taxonomy
function cssi_register_subject_taxonomy() {
    register_taxonomy('subject', 'lesson', [
        'label' => 'Subjects',
        'hierarchical' => true,
        'public' => true,
        'show_in_rest' => true,
        'rewrite' => ['slug' => 'subjects'],
    ]);
}
add_action('init', 'cssi_register_subject_taxonomy');

// Enqueue CSS
function cssi_enqueue_assets() {
    wp_enqueue_style('cssi-style', get_stylesheet_uri(), [], '0.1');
}
add_action('wp_enqueue_scripts', 'cssi_enqueue_assets');

// Include Parsedown
require_once get_template_directory() . '/Parsedown.php';

