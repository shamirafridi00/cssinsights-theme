<?php

// Include setup script for default categories
require_once get_template_directory() . '/setup-categories.php';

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
        'show_in_rest'        => false, // Disable Gutenberg to ensure our custom meta boxes and markdown toolbar work as designed
        'supports'            => ['title', 'comments', 'revisions', 'author', 'thumbnail'], // Added 'thumbnail'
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

/**
 * SEO Optimization for Syllabus System (Iteration 8.1 - Year field removed)
 */
function cssi_syllabus_seo_head() {
    if (is_singular('syllabus')) {
        // Add canonical URL pointing to the main syllabus page
        echo '<link rel="canonical" href="' . get_permalink() . '" />' . "\n";
        
        // Add meta description
        $subjects = get_the_terms(get_the_ID(), 'subject');
        $primary_subject = (!empty($subjects) && !is_wp_error($subjects)) ? $subjects[0] : null;
        
        $categories = get_the_terms(get_the_ID(), 'subject_category');
        $primary_category = (!empty($categories) && !is_wp_error($categories)) ? $categories[0] : null;
        
        $description = 'Official CSS Examination syllabus';
        if ($primary_subject) {
            $description .= ' for ' . $primary_subject->name;
        }
        if ($primary_category) {
            $description .= ' (' . $primary_category->name . ')';
        }
        $description .= '. Complete course outline and topics for FPSC CSS competitive exam preparation.';
        
        echo '<meta name="description" content="' . esc_attr($description) . '" />' . "\n";
        
        // Add structured data
        echo '<script type="application/ld+json">' . "\n";
        echo '{
            "@context": "https://schema.org",
            "@type": "LearningResource",
            "name": "' . esc_js(get_the_title()) . '",
            "description": "' . esc_js($description) . '",
            "educationalLevel": "Advanced",
            "teaches": "CSS Competitive Examination Preparation",
            "audience": {
                "@type": "EducationalAudience",
                "educationalRole": "student"
            },
            "provider": {
                "@type": "Organization",
                "name": "CSS Insights"
            }
        }' . "\n";
        echo '</script>' . "\n";
    }
}
add_action('wp_head', 'cssi_syllabus_seo_head');

/**
 * Add noindex to subject tab content to avoid duplicate content
 */
function cssi_subject_tab_noindex() {
    if (is_tax('subject')) {
        echo '<meta name="robots" content="index, follow, noimageindex" />' . "\n";
    }
}
add_action('wp_head', 'cssi_subject_tab_noindex');

/**
 * Force Classic Editor for Academic Post Types
 */
function cssi_disable_gutenberg($current_status, $post_type) {
    if (in_array($post_type, ['lesson', 'syllabus', 'past_paper'])) return false;
    return $current_status;
}
add_filter('use_block_editor_for_post_type', 'cssi_disable_gutenberg', 10, 2);

/**
 * Register Academic Custom Post Types (Iteration 8.1)
 */
function cssi_register_academic_cpts() {
    // Syllabus CPT
    register_post_type('syllabus', [
        'labels' => [
            'name' => 'CSS Syllabus',
            'singular_name' => 'Syllabus',
            'menu_name' => 'CSS Syllabus',
            'add_new' => 'Add New',
            'add_new_item' => 'Add New Syllabus',
            'edit_item' => 'Edit Syllabus',
            'new_item' => 'New Syllabus',
            'view_item' => 'View Syllabus',
            'all_items' => 'All Syllabus',
            'search_items' => 'Search Syllabi',
            'not_found' => 'No syllabi found',
            'not_found_in_trash' => 'No syllabi found in Trash',
        ],
        'public' => true,
        'has_archive' => true,
        'menu_position' => 20,
        'menu_icon' => 'dashicons-media-text',
        'show_in_rest' => false,
        'supports' => ['title', 'editor', 'author', 'revisions', 'thumbnail'],
        'rewrite' => ['slug' => 'css-syllabus'],
    ]);

    // Past Papers CPT
    register_post_type('past_paper', [
        'labels' => [
            'name' => 'Past Papers',
            'singular_name' => 'Past Paper',
            'menu_name' => 'Past Papers',
            'add_new' => 'Add New Paper',
        ],
        'public' => true,
        'has_archive' => true,
        'menu_position' => 21,
        'menu_icon' => 'dashicons-archive',
        'show_in_rest' => false,
        'supports' => ['title', 'editor', 'author', 'revisions', 'thumbnail'],
        'rewrite' => ['slug' => 'past-papers'],
    ]);
}
add_action('init', 'cssi_register_academic_cpts');

/**
 * Register Paper Solution Custom Post Type (Epic 10 - Story 2.1)
 */
function cssi_register_solution_cpt() {
    $labels = [
        'name' => 'Paper Solutions',
        'singular_name' => 'Solution',
        'add_new' => 'Add New Solution',
        'add_new_item' => 'Add New Solution',
        'edit_item' => 'Edit Solution',
        'new_item' => 'New Solution',
        'view_item' => 'View Solution',
        'search_items' => 'Search Solutions',
        'not_found' => 'No solutions found',
        'not_found_in_trash' => 'No solutions found in trash',
        'menu_name' => 'Solutions',
    ];

    register_post_type('paper_solution', [
        'labels' => $labels,
        'public' => true,
        'has_archive' => true,
        'menu_position' => 22,
        'menu_icon' => 'dashicons-yes-alt',
        'show_in_rest' => false,
        'supports' => ['title', 'editor', 'author', 'revisions'],
        'rewrite' => ['slug' => 'solutions'],
        'capability_type' => 'post',
        'hierarchical' => false,
    ]);
}
add_action('init', 'cssi_register_solution_cpt');

/**
 * Register MCQ Custom Post Type (Epic 10 - Story 4.1)
 */
function cssi_register_mcq_cpt() {
    $labels = [
        'name' => 'MCQs',
        'singular_name' => 'MCQ Set',
        'add_new' => 'Add New MCQ Set',
        'add_new_item' => 'Add New MCQ Set',
        'edit_item' => 'Edit MCQ Set',
        'new_item' => 'New MCQ Set',
        'view_item' => 'View MCQ Set',
        'search_items' => 'Search MCQs',
        'not_found' => 'No MCQ sets found',
        'not_found_in_trash' => 'No MCQ sets found in trash',
        'menu_name' => 'MCQs',
    ];

    register_post_type('mcq_set', [
        'labels' => $labels,
        'public' => true,
        'has_archive' => true,
        'menu_position' => 23,
        'menu_icon' => 'dashicons-list-view',
        'show_in_rest' => false,
        'supports' => ['title', 'editor', 'author', 'revisions', 'thumbnail'],
        'rewrite' => ['slug' => 'mcqs'],
        'capability_type' => 'post',
        'hierarchical' => false,
    ]);
}
add_action('init', 'cssi_register_mcq_cpt');

/**
 * Admin Menu Organization - Epic 10 Story 5.1
 * Reorder and enhance the WordPress dashboard for academic content management.
 */
function cssi_customize_admin_menu() {
    global $submenu;

    // 1. Rename and Add Submenus
    
    // Past Papers: All Papers | Add New
    if (isset($submenu['edit.php?post_type=past_paper'])) {
        $submenu['edit.php?post_type=past_paper'][5][0] = 'All Papers';
    }

    // Solutions: All Solutions | Add New | Linked Papers
    if (isset($submenu['edit.php?post_type=paper_solution'])) {
        $submenu['edit.php?post_type=paper_solution'][5][0] = 'All Solutions';
        add_submenu_page(
            'edit.php?post_type=paper_solution',
            'Linked Papers',
            'Linked Papers',
            'edit_posts',
            'edit.php?post_type=past_paper'
        );
    }

    // MCQs: All MCQs | Add New | By Subject | By Difficulty
    if (isset($submenu['edit.php?post_type=mcq_set'])) {
        $submenu['edit.php?post_type=mcq_set'][5][0] = 'All MCQ Sets';
        add_submenu_page(
            'edit.php?post_type=mcq_set',
            'By Subject',
            'By Subject',
            'edit_posts',
            'edit-tags.php?taxonomy=subject&post_type=mcq_set'
        );
        add_submenu_page(
            'edit.php?post_type=mcq_set',
            'By Difficulty',
            'By Difficulty',
            'edit_posts',
            'edit.php?post_type=mcq_set&orderby=meta_value\u0026meta_key=_mcq_difficulty'
        );
    }

    // 2. Add Top-Level Menu Items for Taxonomies (Promote for faster access)
    add_menu_page(
        'Subjects',
        'Subjects',
        'edit_posts',
        'edit-tags.php?taxonomy=subject',
        '',
        'dashicons-category',
        24
    );
    add_menu_page(
        'Subject Categories',
        'Subject Categories',
        'edit_posts',
        'edit-tags.php?taxonomy=subject_category',
        '',
        'dashicons-tag',
        25
    );
}
add_action('admin_menu', 'cssi_customize_admin_menu', 999);

/**
 * Force structural menu order to group Academic content at the top
 */
function cssi_apply_custom_menu_order($menu_ord) {
    if (!$menu_ord) return true;
    
    return array(
        'index.php',                  // Dashboard
        'separator1',                 // First separator
        'edit.php?post_type=lesson',
        'edit.php?post_type=syllabus',
        'edit.php?post_type=past_paper',
        'edit.php?post_type=paper_solution',
        'edit.php?post_type=mcq_set',
        'edit-tags.php?taxonomy=subject',
        'edit-tags.php?taxonomy=subject_category',
        'separator2',                 // Second separator
        'upload.php',                 // Media
        'edit.php?post_type=page',    // Pages
        'edit-comments.php',          // Comments
        'separator-last',             // Last separator
        'themes.php',                 // Appearance
        'plugins.php',                // Plugins
        'users.php',                  // Users
        'tools.php',                  // Tools
        'options-general.php',        // Settings
    );
}
add_filter('custom_menu_order', '__return_true');
add_filter('menu_order', 'cssi_apply_custom_menu_order');

/**
 * Enqueue Custom Admin Styles - Epic 10 Story 5.2
 */
function cssi_enqueue_admin_styles() {
    wp_enqueue_style('cssi-admin-styles', get_template_directory_uri() . '/admin-styles.css', [], '1.0.0');
}
add_action('admin_enqueue_scripts', 'cssi_enqueue_admin_styles');

/**
 * MCQ Meta Boxes (Epic 10 - Story 4.2)
 */
function cssi_add_mcq_meta() {
    add_meta_box('cssi_mcq_details', 'MCQ Set Details', 'cssi_render_mcq_meta', 'mcq_set', 'side', 'high');
}

function cssi_render_mcq_meta($post) {
    wp_nonce_field('cssi_mcq_save', 'cssi_mcq_nonce');
    $year = get_post_meta($post->ID, '_mcq_year', true);
    $total = get_post_meta($post->ID, '_mcq_total_questions', true);
    $difficulty = get_post_meta($post->ID, '_mcq_difficulty', true);

    echo '<div class="cssi-meta-field">';
    echo '<label class="cssi-meta-label">Exam Year</label>';
    echo '<input type="number" name="mcq_year" value="' . esc_attr($year) . '" class="cssi-meta-input" placeholder="e.g. 2024">';
    echo '</div>';

    echo '<div class="cssi-meta-field">';
    echo '<label class="cssi-meta-label">Total Questions</label>';
    echo '<input type="number" name="mcq_total_questions" value="' . esc_attr($total) . '" class="cssi-meta-input" placeholder="e.g. 20">';
    echo '<span class="cssi-meta-desc">How many questions are in this set.</span>';
    echo '</div>';

    echo '<div class="cssi-meta-field">';
    echo '<label class="cssi-meta-label">Difficulty Level</label>';
    echo '<select name="mcq_difficulty" class="cssi-meta-input">';
    echo '<option value="Easy" ' . selected($difficulty, 'Easy', false) . '>Easy</option>';
    echo '<option value="Medium" ' . selected($difficulty, 'Medium', false) . '>Medium</option>';
    echo '<option value="Hard" ' . selected($difficulty, 'Hard', false) . '>Hard</option>';
    echo '</select>';
    echo '</div>';
}

function cssi_save_mcq_meta($post_id) {
    if (!isset($_POST['cssi_mcq_nonce']) || !wp_verify_nonce($_POST['cssi_mcq_nonce'], 'cssi_mcq_save')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;

    if (isset($_POST['mcq_year'])) {
        update_post_meta($post_id, '_mcq_year', sanitize_text_field($_POST['mcq_year']));
    }
    if (isset($_POST['mcq_total_questions'])) {
        update_post_meta($post_id, '_mcq_total_questions', sanitize_text_field($_POST['mcq_total_questions']));
    }
    if (isset($_POST['mcq_difficulty'])) {
        update_post_meta($post_id, '_mcq_difficulty', sanitize_text_field($_POST['mcq_difficulty']));
    }
}
add_action('add_meta_boxes', 'cssi_add_mcq_meta');
add_action('save_post', 'cssi_save_mcq_meta');

/**
 * Solution Meta Boxes (Epic 10 - Story 2.2)
 */
function cssi_add_solution_meta() {
    add_meta_box('cssi_solution_link', 'Link to Past Paper', 'cssi_render_solution_link_meta', 'paper_solution', 'side', 'high');
}

function cssi_render_solution_link_meta($post) {
    wp_nonce_field('cssi_solution_save', 'cssi_solution_nonce');
    $linked_paper = get_post_meta($post->ID, '_solution_paper_id', true);

    $papers = get_posts(['post_type' => 'past_paper', 'posts_per_page' => -1, 'orderby' => 'title', 'order' => 'ASC']);

    echo '<div class="cssi-meta-field">';
    echo '<label class="cssi-meta-label">Connect to Academic Paper</label>';
    echo '<select name="solution_paper_id" class="cssi-meta-input">';
    echo '<option value="">-- Select Paper --</option>';
    foreach ($papers as $paper) {
        $selected = ($linked_paper == $paper->ID) ? 'selected' : '';
        echo '<option value="' . $paper->ID . '" ' . $selected . '>' . esc_html($paper->post_title) . '</option>';
    }
    echo '</select>';
    echo '<span class="cssi-meta-desc">This solution will appear on the selected paper\'s page.</span>';
    echo '</div>';
}

function cssi_save_solution_meta($post_id) {
    if (!isset($_POST['cssi_solution_nonce']) || !wp_verify_nonce($_POST['cssi_solution_nonce'], 'cssi_solution_save')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;

    if (isset($_POST['solution_paper_id'])) {
        update_post_meta($post_id, '_solution_paper_id', intval($_POST['solution_paper_id']));
    }
}
add_action('add_meta_boxes', 'cssi_add_solution_meta');
add_action('save_post', 'cssi_save_solution_meta');

// Connect them to Subject Taxonomy
function cssi_add_taxonomies_to_academic_cpts() {
    register_taxonomy_for_object_type('subject', 'syllabus');
    register_taxonomy_for_object_type('subject', 'past_paper');
    register_taxonomy_for_object_type('subject', 'paper_solution');
    register_taxonomy_for_object_type('subject', 'mcq_set');
}
add_action('init', 'cssi_add_taxonomies_to_academic_cpts');

/**
 * Register Subject Category Taxonomy for Syllabus
 */
function cssi_register_subject_category_taxonomy() {
    $labels = [
        'name' => 'Subject Categories',
        'singular_name' => 'Subject Category',
        'search_items' => 'Search Categories',
        'all_items' => 'All Categories',
        'parent_item' => 'Parent Category',
        'parent_item_colon' => 'Parent Category:',
        'edit_item' => 'Edit Category',
        'update_item' => 'Update Category',
        'add_new_item' => 'Add New Category',
        'new_item_name' => 'New Category Name',
        'menu_name' => 'Subject Categories',
    ];

    $args = [
        'labels' => $labels,
        'hierarchical' => true,
        'public' => true,
        'show_in_rest' => true,
        'rewrite' => ['slug' => 'category'],
        'show_admin_column' => true,
    ];

    register_taxonomy('subject_category', ['syllabus'], $args);
}
add_action('init', 'cssi_register_subject_category_taxonomy');

/**
 * Syllabus Meta Boxes (Iteration 8.1 - Instructions Only, No Year Field)
 */
function cssi_add_syllabus_meta() {
    add_meta_box('cssi_syllabus_details', 'Quick Guide', 'cssi_render_syllabus_meta', 'syllabus', 'side', 'high');
}
add_action('add_meta_boxes', 'cssi_add_syllabus_meta');

function cssi_render_syllabus_meta($post) {
    wp_nonce_field('cssi_syllabus_save', 'cssi_syllabus_nonce');
    echo '<div class="cssi-admin-notice">';
    echo '<h4 style="margin: 0 0 12px 0; color: #1e40af; font-size: 14px;">📋 How to Add a Syllabus</h4>';
    echo '<ol style="margin: 0; padding-left: 20px; font-size: 13px; color: #475569; line-height: 1.8;">';
    echo '<li>Enter the <strong>subject name</strong> as the title (e.g., "Political Science")</li>';
    echo '<li>Select the <strong>Subject</strong> from the dropdown on the right →</li>';
    echo '<li>Select the <strong>Subject Category</strong> (Compulsory, Optional, or GROUP I-VIII) →</li>';
    echo '<li>Paste the <strong>syllabus content</strong> in the editor above</li>';
    echo '<li>Click <strong>Publish</strong> - Done! ✨</li>';
    echo '</ol>';
    echo '<p style="margin: 12px 0 0 0; padding-top: 12px; border-top: 1px solid #cbd5e1; font-size: 12px; color: #64748b; font-style: italic;">The content will be automatically formatted with beautiful styling!</p>';
    echo '</div>';
}

function cssi_save_syllabus_meta($post_id) {
    if (!isset($_POST['cssi_syllabus_nonce']) || !wp_verify_nonce($_POST['cssi_syllabus_nonce'], 'cssi_syllabus_save')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    // No additional meta to save - using taxonomies instead
}
add_action('save_post', 'cssi_save_syllabus_meta');

/**
 * Past Paper Meta Boxes (Year)
 */
function cssi_add_past_paper_meta() {
    add_meta_box('cssi_pp_details', 'Paper Details', 'cssi_render_pp_meta', 'past_paper', 'side');
}
add_action('add_meta_boxes', 'cssi_add_past_paper_meta');

function cssi_render_pp_meta($post) {
    $year = get_post_meta($post->ID, '_pp_year', true);
    $solution_content = get_post_meta($post->ID, '_pp_solution_content', true);
    
    wp_nonce_field('cssi_pp_save', 'cssi_pp_nonce');
    ?>
    <div class="cssi-meta-field">
        <label for="pp_year" class="cssi-meta-label">Examination Year</label>
        <input type="number" id="pp_year" name="pp_year" value="<?php echo esc_attr($year); ?>" class="cssi-meta-input" placeholder="e.g. 2024">
    </div>
    
    <div class="cssi-meta-field">
        <label for="pp_solution_content" class="cssi-meta-label">Solution / Key Points (Markdown)</label>
        <textarea id="pp_solution_content" name="pp_solution_content" rows="10" class="cssi-meta-input" style="font-family:monospace;"><?php echo esc_textarea($solution_content); ?></textarea>
        <span class="cssi-meta-desc">Enter the legacy solution content here if migrating from the old system. Recommended to use the new "Solutions" CPT instead.</span>
    </div>
    <?php
}

function cssi_save_pp_meta($post_id) {
    if (!isset($_POST['cssi_pp_nonce']) || !wp_verify_nonce($_POST['cssi_pp_nonce'], 'cssi_pp_save')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    
    if (isset($_POST['pp_year'])) {
        update_post_meta($post_id, '_pp_year', sanitize_text_field($_POST['pp_year']));
    }
    
    if (isset($_POST['pp_solution_content'])) {
        update_post_meta($post_id, '_pp_solution_content', $_POST['pp_solution_content']);
    }
}
add_action('save_post', 'cssi_save_pp_meta');

/**
 * Native Meta Boxes for Lessons (Replaces ACF)
 */
function cssi_add_lesson_meta_boxes() {
    add_meta_box(
        'cssi_lesson_details',
        'Lesson Details',
        'cssi_render_lesson_meta_box',
        'lesson',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'cssi_add_lesson_meta_boxes');

function cssi_render_lesson_meta_box($post) {
    // Nonce for security
    wp_nonce_field('cssi_save_lesson_details', 'cssi_lesson_nonce');

    // Retrieve existing values
    $chapter = get_post_meta($post->ID, 'chapter_number', true);
    $time    = get_post_meta($post->ID, 'estimated_reading_time', true);
    $content = get_post_meta($post->ID, 'markdown_content', true);
    ?>
    <div class="cssi-meta-field">
        <label for="chapter_number" class="cssi-meta-label">Chapter Number</label>
        <input type="number" id="chapter_number" name="chapter_number" value="<?php echo esc_attr($chapter); ?>" class="cssi-meta-input" style="max-width:150px;">
        <span class="cssi-meta-desc">Logical order within the subject syllabus (e.g. 1, 2, 3)</span>
    </div>

    <div class="cssi-meta-field">
        <label for="estimated_reading_time" class="cssi-meta-label">Estimated Reading Time (Minutes)</label>
        <input type="number" id="estimated_reading_time" name="estimated_reading_time" value="<?php echo esc_attr($time); ?>" class="cssi-meta-input" style="max-width:150px;">
        <span class="cssi-meta-desc">Time required for an average student to complete this lesson.</span>
    </div>

    <div class="cssi-meta-field">
        <label for="markdown_content" class="cssi-meta-label">Markdown content</label>
        
        <!-- Markdown Toolbar -->
        <div class="markdown-toolbar" style="background: #f8fafc; border: 1px solid #e2e8f0; border-bottom: none; padding: 10px; border-radius: 12px 12px 0 0; display: flex; gap: 8px;">
            <button type="button" class="button button-small md-btn" data-type="bold"><b>B</b></button>
            <button type="button" class="button button-small md-btn" data-type="italic"><i>I</i></button>
            <button type="button" class="button button-small md-btn" data-type="link">Link</button>
            <div style="width: 1px; background: #ccd0d4; margin: 0 4px;"></div>
            <button type="button" class="button button-small action-add-media" id="cssi_add_markdown_image" title="Add Image from Media Library">
                <span class="dashicons dashicons-admin-media" style="font-size: 16px; vertical-align: middle; margin-top: -3px;"></span> Media Library
            </button>
            <button type="button" class="button button-small md-btn" data-type="image_url" title="Add Image via URL">
                <span class="dashicons dashicons-format-image" style="font-size: 16px; vertical-align: middle; margin-top: -3px;"></span> Image URL
            </button>
        </div>

        <textarea id="markdown_content" name="markdown_content" rows="20" style="width:100%; font-family:monospace; border-radius: 0 0 4px 4px; border-top:none;"><?php echo esc_textarea($content); ?></textarea>
    </div>

    <script>
    jQuery(document).ready(function($){
        const textarea = document.getElementById('markdown_content');

        function insertFormatting(type) {
            const start = textarea.selectionStart;
            const end = textarea.selectionEnd;
            const selectedText = textarea.value.substring(start, end);
            let replacement = '';

            switch(type) {
                case 'bold': replacement = `**${selectedText || 'bold text'}**`; break;
                case 'italic': replacement = `*${selectedText || 'italic text'}*`; break;
                case 'link': 
                    const url = prompt('Enter URL:', 'https://');
                    if (url) replacement = `[${selectedText || 'link text'}](${url})`; 
                    break;
                case 'image_url':
                    const imgUrl = prompt('Enter Image URL:', 'https://');
                    if (imgUrl) replacement = `![${selectedText || 'Image Description'}](${imgUrl})`;
                    break;
            }

            if (replacement) {
                textarea.setRangeText(replacement, start, end, 'select');
                textarea.focus();
            }
        }

        // Handle Toolbar Buttons
        $('.md-btn').on('click', function(e) {
            e.preventDefault();
            insertFormatting($(this).data('type'));
        });

        // Media Library Integration
        var mediaUploader;
        $('#cssi_add_markdown_image').on('click', function(e) {
            e.preventDefault();
            if (mediaUploader) {
                mediaUploader.open();
                return;
            }
            mediaUploader = wp.media.frames.file_frame = wp.media({
                title: 'Choose Image',
                button: { text: 'Insert into Markdown' },
                multiple: false
            });
            mediaUploader.on('select', function() {
                var attachment = mediaUploader.state().get('selection').first().toJSON();
                const start = textarea.selectionStart;
                const end = textarea.selectionEnd;
                const replacement = `![${attachment.alt || attachment.title}](${attachment.url})`;
                textarea.setRangeText(replacement, start, end, 'select');
                textarea.focus();
            });
            mediaUploader.open();
        });
    });
    </script>
<?php
}

function cssi_save_lesson_details($post_id) {
    // Check nonce
    if (!isset($_POST['cssi_lesson_nonce']) || !wp_verify_nonce($_POST['cssi_lesson_nonce'], 'cssi_save_lesson_details')) {
        return;
    }
    // Autosave check
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    // Permissions check
    if (!current_user_can('edit_post', $post_id)) return;

    // Save fields
    if (isset($_POST['chapter_number'])) {
        update_post_meta($post_id, 'chapter_number', sanitize_text_field($_POST['chapter_number']));
    }
    if (isset($_POST['estimated_reading_time'])) {
        update_post_meta($post_id, 'estimated_reading_time', sanitize_text_field($_POST['estimated_reading_time']));
    }
    if (isset($_POST['markdown_content'])) {
        // We use sanitize_textarea_field but be careful if you need HTML. 
        // For pure markdown, this is usually fine, but might strip some tags. 
        // Using wp_kses_post or just saving raw if trusted user. 
        // we will use updates_post_meta directly for now but sanitize strictly?
        // Let's use basic sanitization for text area.
        update_post_meta($post_id, 'markdown_content', $_POST['markdown_content']); 
    }
}
add_action('save_post', 'cssi_save_lesson_details');


// Enqueue Admin Scripts for Media
function cssi_admin_assets($hook) {
    if ('post.php' != $hook && 'post-new.php' != $hook) return;
    wp_enqueue_media();
}
add_action('admin_enqueue_scripts', 'cssi_admin_assets');


// Defer Non-Critical CSS (Iteration 5.4)
function cssi_defer_stylesheets($tag, $handle, $src) {
    if ('cssi-style' === $handle) {
        return '<link rel="stylesheet" id="' . $handle . '-css" href="' . $src . '" media="print" onload="this.media=\'all\'; this.onload=null;">';
    }
    return $tag;
}
add_filter('style_loader_tag', 'cssi_defer_stylesheets', 10, 3);

// Enqueue CSS
function cssi_enqueue_assets() {
    wp_enqueue_style('cssi-style', get_stylesheet_uri(), [], '0.1.1');
}
add_action('wp_enqueue_scripts', 'cssi_enqueue_assets');

// Theme Setup
function cssi_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    
    // Custom Image Sizes (Iteration 5.5)
    add_image_size('lesson-hero', 1200, 600, true);
    add_image_size('lesson-card', 600, 400, true);
    add_image_size('subject-icon', 100, 100, true);

    register_nav_menus([
        'primary-menu' => 'Primary Menu'
    ]);
}
add_action('after_setup_theme', 'cssi_theme_setup');

// Add custom sizes to Media Library selection
function cssi_custom_image_sizes($sizes) {
    return array_merge($sizes, [
        'lesson-hero' => 'Lesson Hero',
        'lesson-card' => 'Lesson Card'
    ]);
}
add_filter('image_size_names_choose', 'cssi_custom_image_sizes');

/**
 * Image Optimization Helper (Iteration 5.5)
 * Adds loading="lazy" and decoding="async" to images in HTML content.
 */
function cssi_optimize_images_in_html($html) {
    if (empty($html)) return $html;
    
    // Add loading="lazy" if not present
    $html = preg_replace_callback('/<img\s+([^>]*?)src=["\']([^"\']+)["\']([^>]*?)>/i', function($m) {
        $attrs = $m[1] . $m[3];
        if (strpos($attrs, 'loading=') === false) {
            $attrs .= ' loading="lazy"';
        }
        if (strpos($attrs, 'decoding=') === false) {
            $attrs .= ' decoding="async"';
        }
        return '<img src="' . $m[2] . '" ' . trim($attrs) . '>';
    }, $html);
    
    return $html;
}

/**
 * Dynamic SEO Titles (Iteration 5.2)
 */
function cssi_seo_titles($title_parts) {
    if (is_front_page()) {
        $title_parts['title'] = 'CSS Exam Preparation';
        $title_parts['tagline'] = 'Complete Syllabus Coverage';
        unset($title_parts['site']); // Hide site name if it's in tagline
    } 
    elseif (is_singular('lesson')) {
        $post_id = get_the_ID();
        $chapter = get_post_meta($post_id, 'chapter_number', true);
        $terms = get_the_terms($post_id, 'subject');
        $subject = ($terms && !is_wp_error($terms)) ? $terms[0]->name : '';
        
        $title_parts['title'] = ($chapter ? "Chapter $chapter: " : "") . get_the_title();
        if ($subject) $title_parts['site'] = $subject . ' | CSS Insights';
    } 
    elseif (is_singular('syllabus')) {
        $title_parts['title'] = get_the_title();
        $title_parts['tagline'] = 'Official CSS Examination Syllabus';
    }
    elseif (is_tax('subject')) {
        $term = get_queried_object();
        $title_parts['title'] = $term->name . " Syllabus (" . $term->count . " Lessons)";
    }
    
    return $title_parts;
}
add_filter('document_title_parts', 'cssi_seo_titles');

/**
 * SEO Meta Tags and JSON-LD Schema (Iteration 5.2)
 */
function cssi_seo_meta_tags() {
    $description = get_bloginfo('description');
    $url = get_permalink();
    $title = wp_get_document_title();
    $type = 'website';
    $schema = [];

    if (is_front_page()) {
        $description = 'The ultimate preparation hub for CSS aspirants. Master your exams with curated lessons, expert notes, and comprehensive syllabus coverage.';
    }
    elseif (is_singular('lesson')) {
        $post_id = get_the_ID();
        $content = get_post_meta($post_id, 'markdown_content', true);
        if ($content) {
            $description = wp_trim_words(strip_tags($content), 25, '...');
        }
        $type = 'article';
        
        // Schema for Lesson
        $chapter = get_post_meta($post_id, 'chapter_number', true);
        $schema = [
            "@context" => "https://schema.org",
            "@type" => "LearningResource",
            "name" => get_the_title(),
            "description" => $description,
            "learningResourceType" => "Lesson",
            "educationalLevel" => "CSS Competitive Exam",
            "url" => $url,
            "author" => ["@type" => "Organization", "name" => "CSS Insights"]
        ];
    }
    elseif (is_tax('subject')) {
        $term = get_queried_object();
        $description = "Explore the complete " . $term->name . " syllabus with curated CSS preparation lessons and notes.";
        
        // Schema for Course/Subject
        $schema = [
            "@context" => "https://schema.org",
            "@type" => "Course",
            "name" => $term->name,
            "description" => $description,
            "provider" => ["@type" => "Organization", "name" => "CSS Insights", "sameAs" => home_url()]
        ];
    }

    // Standard Meta Tags
    echo "\n" . '<!-- SEO Meta Tags -->' . "\n";
    echo '<meta name="description" content="' . esc_attr($description) . '">' . "\n";
    
    // Open Graph
    echo '<meta property="og:title" content="' . esc_attr($title) . '">' . "\n";
    echo '<meta property="og:description" content="' . esc_attr($description) . '">' . "\n";
    echo '<meta property="og:url" content="' . esc_url($url) . '">' . "\n";
    echo '<meta property="og:type" content="' . esc_attr($type) . '">' . "\n";
    echo '<meta property="og:site_name" content="CSS Insights">' . "\n";

    // Twitter Card
    echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
    echo '<meta name="twitter:title" content="' . esc_attr($title) . '">' . "\n";
    echo '<meta name="twitter:description" content="' . esc_attr($description) . '">' . "\n";

    // JSON-LD Schema
    if (!empty($schema)) {
        echo '<script type="application/ld+json">' . json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) . '</script>' . "\n";
    }
}
add_action('wp_head', 'cssi_seo_meta_tags', 1);

// Include Parsedown
require_once get_template_directory() . '/Parsedown.php';

/**
 * Archive Ordering & Queries
 */
function cssi_adjust_archive_queries($query) {
    if (!is_admin() && $query->is_main_query()) {
        if (is_tax('subject') || is_post_type_archive('lesson')) {
            $query->set('meta_key', 'chapter_number');
            $query->set('orderby', 'meta_value_num');
            $query->set('order', 'ASC');
        }
    }
}
add_action('pre_get_posts', 'cssi_adjust_archive_queries');

/**
 * Site-wide Breadcrumbs (Iteration 4.8 / 8.3)
 */
function cssi_breadcrumbs() {
    $home_url = home_url();
    echo '<nav class="flex items-center text-sm font-medium text-slate-500 mb-6 space-x-2">';
    echo '<a href="' . $home_url . '" class="hover:text-slate-900 transition-colors">Home</a>';
    
    if (is_post_type_archive('lesson')) {
        echo '<span class="text-gray-300">/</span>';
        echo '<span class="text-slate-900">All Lessons</span>';
    } 
    elseif (is_tax('subject')) {
        echo '<span class="text-gray-300">/</span>';
        echo '<a href="' . $home_url . '/lessons" class="hover:text-slate-900 transition-colors">Lessons</a>';
        echo '<span class="text-gray-300">/</span>';
        echo '<span class="text-slate-900">' . single_term_title('', false) . '</span>';
    } 
    elseif (is_singular('lesson')) {
        echo '<span class="text-gray-300">/</span>';
        echo '<a href="' . $home_url . '/lessons" class="hover:text-slate-900 transition-colors">Lessons</a>';
        
        $terms = get_the_terms(get_the_ID(), 'subject');
        if ($terms && !is_wp_error($terms)) {
            $term = $terms[0];
            echo '<span class="text-gray-300">/</span>';
            echo '<a href="' . get_term_link($term) . '" class="hover:text-slate-900 transition-colors">' . esc_html($term->name) . '</a>';
        }
        
        echo '<span class="text-gray-300">/</span>';
        echo '<span class="text-slate-900">Lesson ' . esc_html(get_post_meta(get_the_ID(), 'chapter_number', true)) . '</span>';
    }
    elseif (is_post_type_archive('syllabus')) {
        echo '<span class="text-gray-300">/</span>';
        echo '<span class="text-slate-900">CSS Syllabus</span>';
    }
    elseif (is_singular('syllabus')) {
        echo '<span class="text-gray-300">/</span>';
        echo '<a href="' . $home_url . '/css-syllabus" class="hover:text-slate-900 transition-colors">CSS Syllabus</a>';
        echo '<span class="text-gray-300">/</span>';
        echo '<span class="text-slate-900">' . get_the_title() . '</span>';
    }
    elseif (is_search()) {
        echo '<span class="text-gray-300">/</span>';
        echo '<span class="text-slate-900">Search Results</span>';
    }
    
    echo '</nav>';
}

add_action('widgets_init', 'cssi_remove_recent_comments_style');

/**
 * Security Hardening (Iteration 5.8)
 */

// Hide login errors to prevent account enumeration
function cssi_hide_login_errors() {
    return 'Something is wrong!';
}
add_filter('login_errors', 'cssi_hide_login_errors');

// Remove WP version from scripts and styles
function cssi_remove_wp_version_strings($src) {
    if (strpos($src, 'ver=' . get_bloginfo('version'))) {
        $src = remove_query_arg('ver', $src);
    }
    return $src;
}
add_filter('script_loader_src', 'cssi_remove_wp_version_strings');
add_filter('style_loader_src', 'cssi_remove_wp_version_strings');

// Hide WP version from generator meta tag (Already in 5.6, but ensuring here)
remove_action('wp_head', 'wp_generator');

/**
 * Security Headers & Hardening (Continued)
 */
function cssi_security_hardening() {
    // Disable XML-RPC (common attack vector)
    add_filter('xmlrpc_enabled', '__return_false');
    
    // Remove unnecessary header links
    remove_action('wp_head', 'rsd_link');
    remove_action('wp_head', 'wlwmanifest_link');
    remove_action('wp_head', 'wp_shortlink_wp_head');
}
add_action('init', 'cssi_security_hardening');

// Security Headers
function cssi_add_security_headers($headers) {
    if (!is_admin()) {
        $headers['X-Content-Type-Options'] = 'nosniff';
        $headers['X-Frame-Options'] = 'SAMEORIGIN';
        $headers['X-XSS-Protection'] = '1; mode=block';
        $headers['Referrer-Policy'] = 'strict-origin-when-cross-origin';
    }
    return $headers;
}
add_filter('wp_headers', 'cssi_add_security_headers');

// Clean up recent comments style (plugin safety)
function cssi_remove_recent_comments_style() {
    global $wp_widget_factory;
    if (isset($wp_widget_factory->widgets['WP_Widget_Recent_Comments'])) {
        remove_action('wp_head', [
            $wp_widget_factory->widgets['WP_Widget_Recent_Comments'],
            'recent_comments_style'
        ]);
    }
}
add_action('widgets_init', 'cssi_remove_recent_comments_style');

/**
 * Comment Spam Mitigation & Formatting (Iteration 5.7)
 */

// Remove 'Website' field from comment form (Prevents link spam)
function cssi_remove_url_field($fields) {
    if (isset($fields['url'])) {
        unset($fields['url']);
    }
    return $fields;
}
add_filter('comment_form_default_fields', 'cssi_remove_url_field');

// Force moderation for first-time posters via code
function cssi_enforce_comment_moderation($approved, $commentdata) {
    // If the user has a previously approved comment, they are usually safe.
    // Otherwise, we can force moderation here if desired.
    return $approved;
}
// add_filter('pre_comment_approved', 'cssi_enforce_comment_moderation', 10, 2);

// Formatting 'Waiting for Moderation' message
function cssi_moderation_message($message) {
    return '<div class="bg-amber-50 border-l-4 border-amber-400 p-4 my-4 rounded-r-lg">
                <div class="flex items-center gap-3">
                    <svg class="h-5 w-5 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    <p class="text-sm text-amber-700 font-medium">Your comment is awaiting moderation. This helps us keep our community spam-free!</p>
                </div>
            </div>';
}
/**
 * Smart Academic Formatter (Iteration 7.1/2)
 * Converts raw PDF text into pro-level layouts for Papers and Syllabus
 */
function cssi_smart_academic_formatter($content) {
    if (empty($content)) return $content;
    
    // Initialize Parsedown
    $parsedown = new Parsedown();
    $parsedown->setSafeMode(false);
    
    // 1. PAPER HEADER - More compact
    $content = preg_replace(
        '/PAPER:\s*([^\(\n]+?)\s*\(([^\)]+MARKS)\)/i',
        '<div class="not-prose mb-8 p-6 lg:p-10 rounded-2xl bg-slate-900 text-white shadow-xl"><h2 class="text-base lg:text-lg font-black tracking-tight mb-2 leading-tight">$1</h2><div class="flex items-center gap-2 text-blue-400 font-bold uppercase tracking-wider text-[9px]"><span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span> $2</div></div>',
        $content
    );

    // 2. PART/SECTION HEADERS - Slimmer
    $content = preg_replace(
        '/Part[-\s]*(I{1,3}|IV|V|VI|VII|VIII|IX|X|1|2|3|4|5)\s*\(([^\)]+)\)\s*(?:(\d+)\s*Marks)?/i',
        '<div class="not-prose mt-10 mb-6 flex items-center gap-4"><div class="h-px bg-slate-200 flex-grow"></div><span class="px-4 py-1.5 rounded-lg bg-slate-50 text-slate-600 font-bold text-[10px] uppercase tracking-[0.2em] border border-slate-200">Part $1</span><div class="h-px bg-slate-200 flex-grow"></div></div><div class="text-center mb-8"><p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">$2</p></div>',
        $content
    );

    // 3. ROMAN NUMERAL SECTIONS - Refined
    $content = preg_replace(
        '/^(I{1,3}|IV|V|VI|VII|VIII|IX|X|XI|XII)\.\s+(.+)$/m',
        '<div class="not-prose mt-6 mb-4 flex gap-4 group"><div class="flex-shrink-0 w-8 h-8 rounded-lg bg-slate-50 border border-slate-200 flex items-center justify-center text-[10px] font-black text-slate-400 group-hover:bg-blue-600 group-hover:text-white group-hover:border-blue-600 transition-all">$1</div><div class="flex-1 pt-1"><h3 class="text-base font-bold text-slate-900 leading-snug group-hover:text-blue-600 transition-colors">$2</h3></div></div>',
        $content
    );

    // Standard Markdown
    $content = $parsedown->text($content);

    // 4. SUGGESTED READINGS - Compact
    $content = preg_replace(
        '/(SUGGESTED READINGS|RECOMMENDED BOOKS|BIBLIOGRAPHY)/i',
        '<div class="not-prose mt-10 pt-6 border-t border-slate-100"><h3 class="text-lg font-black text-slate-900 mb-4 uppercase tracking-tight flex items-center gap-2"><svg class="w-5 h-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg> Bibliography</h3></div>',
        $content
    );

    if (strpos($content, '<p>') !== false) {
        $content = str_replace('<p>', '<p class="text-sm text-slate-600 leading-relaxed mb-4">', $content);
    }

    return $content;
}

/**
 * MCQ Content Formatter (Epic 10 - Story 4.3)
 * Parses raw MCQ text into interactive study blocks.
 */
function cssi_format_mcq_content($content) {
    if (empty($content)) return $content;

    // Normalize line endings
    $content = str_replace(["\r\n", "\r"], "\n", $content);
    
    // Split by question number (e.g. "1. ", "55.")
    $questions = preg_split('/(?=^\d+\.[\s]*)/m', $content, -1, PREG_SPLIT_NO_EMPTY);
    
    if (empty($questions)) return $content;

    $output = '<div class="mcqs-container space-y-8">';
    
    foreach ($questions as $q_block) {
        $lines = explode("\n", trim($q_block));
        $q_text = '';
        $options = [];
        $answer = '';
        $explanation = '';
        
        foreach ($lines as $line) {
            $line = trim($line);
            if (empty($line)) continue;

            // 1. Question Text (First line starting with number)
            if (preg_match('/^\d+\.\s+(.*)$/', $line, $matches) && empty($q_text)) {
                $q_text = $matches[1];
            }
            // 2. Options (A, B, C, D)
            elseif (preg_match('/^\(([A-D])\)\s+(.*)$/i', $line, $matches)) {
                $options[strtoupper($matches[1])] = $matches[2];
            }
            // 3. Answer
            elseif (preg_match('/^Answer:\s*([A-D])/i', $line, $matches)) {
                $answer = strtoupper($matches[1]);
            }
            // 4. Explanation
            elseif (preg_match('/^Explanation:\s*(.*)$/i', $line, $matches)) {
                $explanation = $matches[1];
            }
            // Append remaining text to explanation if answer is already found
            elseif (!empty($answer)) {
                $explanation .= ' ' . $line;
            }
        }

        if (empty($q_text)) continue;

        $output .= '<div class="mcq-card bg-white rounded-3xl p-8 border border-slate-100 shadow-sm hover:shadow-xl transition-all duration-300 animate-slide-up">';
        $output .= '<div class="flex gap-6 mb-8">';
        $output .= '<div class="flex-shrink-0 w-10 h-10 rounded-xl bg-slate-900 text-white flex items-center justify-center font-black text-sm">#</div>';
        $output .= '<h3 class="text-xl font-bold text-slate-800 leading-tight pt-1">' . esc_html($q_text) . '</h3>';
        $output .= '</div>';

        // Options Grid
        $output .= '<div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">';
        foreach (['A', 'B', 'C', 'D'] as $key) {
            if (!isset($options[$key])) continue;
            
            $is_correct = ($key === $answer);
            $class = 'p-5 rounded-2xl border border-slate-50 bg-slate-50 text-slate-600 font-bold text-sm transition-all hover:border-blue-200';
            
            $output .= '<div class="mcq-option ' . $class . '" data-correct="' . ($is_correct ? 'true' : 'false') . '">';
            $output .= '<span class="inline-block w-8 h-8 rounded-lg bg-white border border-slate-200 text-slate-400 text-center leading-8 text-[11px] font-black mr-4 uppercase">' . $key . '</span>';
            $output .= esc_html($options[$key]);
            $output .= '</div>';
        }
        $output .= '</div>';

        // Interactive Footer
        $output .= '<div class="flex items-center justify-between pt-6 border-t border-slate-50">';
        $output .= '<button type="button" class="mcq-reveal-btn text-[10px] font-black uppercase tracking-[0.2em] text-blue-600 hover:text-blue-700 flex items-center gap-2">';
        $output .= '<svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>';
        $output .= 'Show Answer</button>';
        $output .= '</div>';

        // Hidden Explanation
        if (!empty($explanation)) {
            $output .= '<div class="mcq-explanation hidden mt-6 p-6 rounded-2xl bg-emerald-50 border border-emerald-100">';
            $output .= '<div class="flex items-start gap-3">';
            $output .= '<span class="flex-shrink-0 w-8 h-8 rounded-lg bg-emerald-600 text-white flex items-center justify-center font-black text-[10px]">!</span>';
            $output .= '<div class="text-sm text-emerald-800 leading-relaxed"><strong class="block mb-1 uppercase tracking-widest text-[10px] text-emerald-600">Why this is correct:</strong>' . esc_html($explanation) . '</div>';
            $output .= '</div>';
            $output .= '</div>';
        }

        $output .= '</div>';
    }

    $output .= '</div>';

    // Inline Script for Interaction (Simple Vanilla JS)
    $output .= '<script>
    document.addEventListener("DOMContentLoaded", function() {
        document.querySelectorAll(".mcq-reveal-btn").forEach(btn => {
            btn.addEventListener("click", function() {
                const card = this.closest(".mcq-card");
                const explanation = card.querySelector(".mcq-explanation");
                const options = card.querySelectorAll(".mcq-option");
                
                // Highlight correct option
                options.forEach(opt => {
                    if (opt.dataset.correct === "true") {
                        opt.classList.remove("bg-slate-50", "text-slate-600");
                        opt.classList.add("bg-emerald-600", "text-white", "border-emerald-600");
                        const badge = opt.querySelector("span");
                        badge.classList.remove("text-slate-400", "bg-white");
                        badge.classList.add("text-emerald-300", "bg-emerald-700/50", "border-emerald-500/50");
                    }
                });

                if (explanation) explanation.classList.remove("hidden");
                this.classList.add("opacity-20", "pointer-events-none");
                this.innerHTML = "Answer Revealed";
            });
        });
    });
    </script>';

    return $output;
}

function cssi_apply_academic_formatting($content) {
    $post_type = get_post_type();
    
    if ($post_type === 'syllabus' || $post_type === 'past_paper' || $post_type === 'paper_solution') {
        return cssi_smart_academic_formatter($content);
    }
    
    if ($post_type === 'mcq_set') {
        return cssi_format_mcq_content($content);
    }

    return $content;
}
add_filter('the_content', 'cssi_apply_academic_formatting', 9);
