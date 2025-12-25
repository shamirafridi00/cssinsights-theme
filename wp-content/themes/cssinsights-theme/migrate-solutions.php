<?php
/**
 * Migration Script: Migrate inline solutions to Paper Solution CPT (Epic 10)
 * Usage: wp eval-file migrate-solutions.php
 */

if (!defined('ABSPATH')) {
    die('Direct access not allowed.');
}

echo "Starting Solution Migration...\n";

$papers = get_posts([
    'post_type' => 'past_paper',
    'posts_per_page' => -1,
    'meta_query' => [
        [
            'key' => '_pp_solution_content',
            'value' => '',
            'compare' => '!='
        ]
    ]
]);

$count = 0;
foreach ($papers as $paper) {
    $solution_content = get_post_meta($paper->ID, '_pp_solution_content', true);
    if (empty($solution_content)) continue;

    // Check if solution already exists to avoid duplicates
    $existing = get_posts([
        'post_type' => 'paper_solution',
        'meta_key' => '_solution_paper_id',
        'meta_value' => $paper->ID,
        'posts_per_page' => 1
    ]);

    if (!empty($existing)) {
        echo "Skip: Solution already exists for [{$paper->post_title}] (ID: {$paper->ID})\n";
        continue;
    }

    echo "Migrating: Solution for [{$paper->post_title}] (ID: {$paper->ID})...\n";

    // Create new solution post
    $solution_id = wp_insert_post([
        'post_type' => 'paper_solution',
        'post_title' => $paper->post_title . ' Solution',
        'post_content' => $solution_content,
        'post_status' => 'publish',
        'post_author' => $paper->post_author
    ]);

    if (!is_wp_error($solution_id)) {
        // Link to paper
        update_post_meta($solution_id, '_solution_paper_id', $paper->ID);
        
        // Copy year
        $year = get_post_meta($paper->ID, '_pp_year', true);
        if ($year) {
            update_post_meta($solution_id, '_solution_year', $year);
        }

        // Copy subject taxonomy
        $subjects = wp_get_post_terms($paper->ID, 'subject', ['fields' => 'ids']);
        if (!empty($subjects)) {
            wp_set_post_terms($solution_id, $subjects, 'subject');
        }

        echo "Success: Created Solution ID: {$solution_id}\n";
        $count++;
    } else {
        echo "Error: Failed to create solution for [{$paper->post_title}]\n";
    }
}

echo "Migration Complete. Migrated {$count} solutions.\n";
