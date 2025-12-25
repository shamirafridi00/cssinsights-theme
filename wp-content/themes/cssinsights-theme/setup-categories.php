<?php
/**
 * One-time setup script to create default Subject Categories
 * Run this once from WordPress admin or via WP-CLI
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

function cssi_create_default_subject_categories() {
    // Check if already created
    if (get_option('cssi_categories_created')) {
        return;
    }

    $categories = [
        [
            'name' => 'Compulsory Subjects',
            'slug' => 'compulsory-subjects',
            'description' => 'Core subjects that all CSS candidates must study. These form the foundation of the examination and are mandatory for all aspirants.'
        ],
        [
            'name' => 'Optional Subjects',
            'slug' => 'optional-subjects',
            'description' => 'Choose subjects based on your interest and background. Select wisely as these carry significant weightage in your final score.'
        ],
        [
            'name' => 'GROUP I',
            'slug' => 'group-i',
            'description' => 'Humanities & Social Sciences - Explore human society, culture, and social relationships through various academic disciplines.'
        ],
        [
            'name' => 'GROUP II',
            'slug' => 'group-ii',
            'description' => 'Business & Economics - Master the principles of commerce, finance, and economic theory essential for policy-making.'
        ],
        [
            'name' => 'GROUP III',
            'slug' => 'group-iii',
            'description' => 'Physical Sciences - Delve into the natural world through physics, chemistry, and related scientific disciplines.'
        ],
        [
            'name' => 'GROUP IV',
            'slug' => 'group-iv',
            'description' => 'Life Sciences - Study living organisms, their functions, and their interactions with the environment.'
        ],
        [
            'name' => 'GROUP V',
            'slug' => 'group-v',
            'description' => 'Engineering & Technology - Apply scientific knowledge to design, build, and innovate technological solutions.'
        ],
        [
            'name' => 'GROUP VI',
            'slug' => 'group-vi',
            'description' => 'Law & Governance - Understand legal systems, constitutional frameworks, and administrative principles.'
        ],
        [
            'name' => 'GROUP VII',
            'slug' => 'group-vii',
            'description' => 'Languages & Literature - Master linguistic skills and literary analysis in various languages and cultural contexts.'
        ],
        [
            'name' => 'GROUP VIII',
            'slug' => 'group-viii',
            'description' => 'Specialized Studies - Advanced topics for candidates with specific academic backgrounds and career aspirations.'
        ],
    ];

    foreach ($categories as $category) {
        // Check if term already exists
        $term = term_exists($category['name'], 'subject_category');
        
        if (!$term) {
            wp_insert_term(
                $category['name'],
                'subject_category',
                [
                    'slug' => $category['slug'],
                    'description' => $category['description']
                ]
            );
        }
    }

    // Mark as created
    update_option('cssi_categories_created', true);
}

// Hook to run on admin init
add_action('admin_init', 'cssi_create_default_subject_categories');
