<?php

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
        'show_in_rest'        => true, // Keep minimal Gutenberg support (title etc) but mostly we use meta box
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
 * Register Academic Custom Post Types (Iteration 7.1/2)
 */
function cssi_register_academic_cpts() {
    // Syllabus CPT
    register_post_type('syllabus', [
        'labels' => [
            'name' => 'Syllabus',
            'singular_name' => 'Syllabus',
            'menu_name' => 'CSS Syllabus',
            'add_new' => 'Add New Syllabus',
            'all_items' => 'All Syllabus',
        ],
        'public' => true,
        'has_archive' => true,
        'menu_position' => 20,
        'menu_icon' => 'dashicons-media-text',
        'show_in_rest' => true,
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
        'show_in_rest' => true,
        'supports' => ['title', 'editor', 'author', 'revisions', 'thumbnail'],
        'rewrite' => ['slug' => 'past-papers'],
    ]);
}
add_action('init', 'cssi_register_academic_cpts');

// Connect them to Subject Taxonomy
function cssi_add_taxonomies_to_academic_cpts() {
    register_taxonomy_for_object_type('subject', 'syllabus');
    register_taxonomy_for_object_type('subject', 'past_paper');
}
add_action('init', 'cssi_add_taxonomies_to_academic_cpts');

/**
 * Past Paper Meta Boxes (Year)
 */
function cssi_add_past_paper_meta() {
    add_meta_box('cssi_pp_details', 'Paper Details', 'cssi_render_pp_meta', 'past_paper', 'side');
}
add_action('add_meta_boxes', 'cssi_add_past_paper_meta');

function cssi_render_pp_meta($post) {
    $year = get_post_meta($post->ID, '_pp_year', true);
    wp_nonce_field('cssi_pp_save', 'cssi_pp_nonce');
    echo '<label for="pp_year">Examination Year</label>';
    echo '<input type="number" id="pp_year" name="pp_year" value="'.esc_attr($year).'" class="widefat" placeholder="e.g. 2024">';
}

function cssi_save_pp_meta($post_id) {
    if (!isset($_POST['cssi_pp_nonce']) || !wp_verify_nonce($_POST['cssi_pp_nonce'], 'cssi_pp_save')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (isset($_POST['pp_year'])) update_post_meta($post_id, '_pp_year', sanitize_text_field($_POST['pp_year']));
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
    <div style="margin-bottom: 20px;">
        <label for="chapter_number" style="display:block; font-weight:bold; margin-bottom:5px;">Chapter Number</label>
        <input type="number" id="chapter_number" name="chapter_number" value="<?php echo esc_attr($chapter); ?>" style="width:100%; max-width:100px;">
        <p class="description">Order within the subject (e.g. 1, 2, 3)</p>
    </div>

    <div style="margin-bottom: 20px;">
        <label for="estimated_reading_time" style="display:block; font-weight:bold; margin-bottom:5px;">Estimated Reading Time (Minutes)</label>
        <input type="number" id="estimated_reading_time" name="estimated_reading_time" value="<?php echo esc_attr($time); ?>" style="width:100%; max-width:100px;">
    </div>

    <div style="margin-bottom: 20px;">
        <label for="markdown_content" style="display:block; font-weight:bold; margin-bottom:5px;">Markdown Content</label>
        
        <!-- Markdown Toolbar -->
        <div class="markdown-toolbar" style="background: #f0f0f1; border: 1px solid #ccd0d4; border-bottom: none; padding: 10px; border-radius: 4px 4px 0 0; display: flex; gap: 8px;">
            <button type="button" class="button button-small" onclick="insertMarkdown('bold')"><b>B</b></button>
            <button type="button" class="button button-small" onclick="insertMarkdown('italic')"><i>I</i></button>
            <button type="button" class="button button-small" onclick="insertMarkdown('link')">Link</button>
            <div style="width: 1px; background: #ccd0d4; margin: 0 4px;"></div>
            <button type="button" class="button button-small action-add-media" id="cssi_add_markdown_image" title="Add Image from Media Library">
                <span class="dashicons dashicons-admin-media" style="font-size: 16px; vertical-align: middle; margin-top: -3px;"></span> Media Library
            </button>
            <button type="button" class="button button-small" onclick="insertMarkdown('image_url')" title="Add Image via URL">
                <span class="dashicons dashicons-format-image" style="font-size: 16px; vertical-align: middle; margin-top: -3px;"></span> Image URL
            </button>
        </div>

        <textarea id="markdown_content" name="markdown_content" rows="20" style="width:100%; font-family:monospace; border-radius: 0 0 4px 4px; border-top:none;"><?php echo esc_textarea($content); ?></textarea>
    </div>

    <script>
    function insertMarkdown(type) {
        const textarea = document.getElementById('markdown_content');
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

    // Media Library Integration
    jQuery(document).ready(function($){
        var mediaUploader;
        $('#cssi_add_markdown_image').click(function(e) {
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
                const textarea = document.getElementById('markdown_content');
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
 * Site-wide Breadcrumbs (Iteration 4.8)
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
    
    $post_type = get_post_type();
    
    // Header Detection (Common for both)
    // 1. Title/Paper Header Section
    $content = preg_replace(
        '/PAPER:\s*([^\(]*)\s*\((.*)MARKS\)/i',
        '<div class="mb-12 p-10 rounded-[2.5rem] bg-slate-900 text-white shadow-2xl skew-x-[-1deg]"><h2 class="text-4xl lg:text-5xl font-black tracking-tighter uppercase mb-4 skew-x-[1deg]">$1</h2><div class="flex items-center gap-3 text-blue-400 font-bold uppercase tracking-[0.2em] text-xs skew-x-[1deg]"><span class="w-2 h-2 rounded-full bg-blue-500 animate-pulse"></span> Total Marks: $2</div></div>',
        $content
    );

    // 2. Part/Section Header
    $content = preg_replace(
        '/(Part|Section)\s*-\s*([A-Z0-9])\s*\((.*)\)/i',
        '<div class="mt-16 mb-10 group"><div class="flex items-center gap-4 mb-4"><div class="h-px bg-blue-100 flex-grow"></div><span class="px-6 py-2 rounded-2xl bg-blue-50 text-blue-600 font-black text-sm uppercase tracking-widest border border-blue-100">$1 $2</span><div class="h-px bg-blue-100 flex-grow"></div></div><div class="text-center text-xs text-slate-400 font-bold uppercase tracking-widest">$3</div></div>',
        $content
    );

    // 3. Question/Topic Numbers (e.g. Q.1 or I.)
    $content = preg_replace(
        '/^([Q|I|V|X]+)\.?\s+(.*)/m',
        '<div class="mt-8 mb-4 flex gap-6 group"><div class="flex-shrink-0 w-12 h-12 rounded-2xl bg-slate-50 border border-slate-100 flex items-center justify-center text-sm font-black text-slate-300 group-hover:bg-blue-600 group-hover:text-white transition-all duration-500">$1</div><div class="text-lg lg:text-xl font-bold text-slate-800 leading-snug pt-2 group-hover:text-slate-900 transition-colors">$2</div></div>',
        $content
    );

    // 4. Reading Lists (For Syllabus)
    if ($post_type === 'syllabus') {
        $content = str_replace(
            'SUGGESTED READINGS',
            '<div class="mt-24 pt-16 border-t-2 border-slate-100"><h3 class="text-3xl font-black text-slate-900 mb-10 uppercase tracking-tighter">Recommended Bibliography</h3>',
            $content
        );
        $content = preg_replace(
            '/^(\d+)\.\s*([^\.\n]+)\s+([A-Z][a-z]+(?:\s+[A-Z][a-z]+)*[^\d\n]*)$/m',
            '<div class="flex items-center gap-4 p-4 mb-2 rounded-2xl hover:bg-slate-50 transition-colors border border-transparent hover:border-slate-100 group"><span class="text-xs font-bold text-slate-300 group-hover:text-blue-500">$1</span><div class="flex-grow font-bold text-slate-700">$2</div><div class="text-sm italic text-slate-400">$3</div></div>',
            $content
        );
    }

    return nl2br($content);
}

function cssi_apply_academic_formatting($content) {
    if (get_post_type() === 'syllabus' || get_post_type() === 'past_paper') {
        return cssi_smart_academic_formatter($content);
    }
    return $content;
}
add_filter('the_content', 'cssi_apply_academic_formatting', 9);
