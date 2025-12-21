<?php

// Register lesson CPT
// Register lesson CPT
function cssi_register_lesson_cpt() {
    $labels = [
        'name'               => 'Lessons',
        'singular_name'      => 'Lesson',
        'menu_name'          => 'Lessons',
        'add_new'            => 'Add New Lesson',
        'add_new_item'       => 'Add New Lesson',
        'edit_item'          => 'Edit Lesson',
        'new_item'           => 'New Lesson',
        'view_item'          => 'View Lesson',
        'all_items'          => 'All Lessons',
        'search_items'       => 'Search Lessons',
        'not_found'          => 'No lessons found',
        'not_found_in_trash' => 'No lessons found in Trash',
    ];

    $args = [
        'labels'              => $labels,
        'public'              => true,
        'has_archive'         => true,
        'menu_position'       => 5,
        'menu_icon'           => 'dashicons-welcome-learn-more',
        'show_in_rest'        => true, // Enables Gutenberg, though we might rely on ACF/Markdown
        'supports'            => ['title', 'editor', 'comments', 'revisions', 'author'],
        'rewrite'             => ['slug' => 'lessons'],
        'capability_type'     => 'post',
    ];

    register_post_type('lesson', $args);
}
add_action('init', 'cssi_register_lesson_cpt');

// Register subject taxonomy
function cssi_register_subject_taxonomy() {
    $labels = [
        'name'              => 'Subjects',
        'singular_name'     => 'Subject',
        'search_items'      => 'Search Subjects',
        'all_items'         => 'All Subjects',
        'parent_item'       => 'Parent Subject',
        'parent_item_colon' => 'Parent Subject:',
        'edit_item'         => 'Edit Subject',
        'update_item'       => 'Update Subject',
        'add_new_item'      => 'Add New Subject',
        'new_item_name'     => 'New Subject Name',
        'menu_name'         => 'Subjects',
    ];

    $args = [
        'labels'            => $labels,
        'hierarchical'      => true, // behave like categories
        'public'            => true,
        'show_in_rest'      => true,
        'rewrite'           => ['slug' => 'subjects'],
        'show_admin_column' => true,
    ];

    register_taxonomy('subject', ['lesson'], $args);
}
add_action('init', 'cssi_register_subject_taxonomy');

// Enqueue CSS
function cssi_enqueue_assets() {
    wp_enqueue_style('cssi-style', get_stylesheet_uri(), [], '0.1');
}
add_action('wp_enqueue_scripts', 'cssi_enqueue_assets');

// Include Parsedown
require_once get_template_directory() . '/Parsedown.php';

