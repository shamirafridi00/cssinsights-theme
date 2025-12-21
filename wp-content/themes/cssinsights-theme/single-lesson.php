<?php get_header(); ?>

<div class="container" style="padding: 2rem;">
    <?php while (have_posts()) : the_post(); 
        $chapter = get_post_meta(get_the_ID(), 'chapter_number', true);
        $time = get_post_meta(get_the_ID(), 'estimated_reading_time', true);
        $markdown = get_post_meta(get_the_ID(), 'markdown_content', true);
    ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
            <header class="entry-header" style="margin-bottom: 2rem;">
        <!-- Iteration 3.5: Breadcrumbs -->
        <div class="breadcrumbs" style="font-size: 0.9em; margin-bottom: 1rem; color: #888;">
            <a href="<?php echo home_url(); ?>" style="text-decoration: none; color: #555;">Home</a> &raquo;
            <?php 
            $terms = get_the_terms(get_the_ID(), 'subject');
            if ($terms && !is_wp_error($terms)) {
                $subject_term = $terms[0];
                $subject_link = get_term_link($subject_term);
                echo '<a href="' . esc_url($subject_link) . '" style="text-decoration: none; color: #555;">' . esc_html($subject_term->name) . '</a> &raquo; ';
            }
            ?>
            <span style="color: #333;">Lesson</span>
        </div>

        <h1 class="entry-title" style="font-size: 2.5rem; margin: 0;"><?php the_title(); ?></h1>
        
        <!-- Iteration 3.5: Lesson Meta -->
        <div class="meta" style="color: #666; margin-top: 0.5rem; font-size: 0.95em;">
            <span>Chapter <?php echo esc_html($chapter); ?></span>
            <?php if ($time) : ?>
                &middot; <span><?php echo esc_html($time); ?> min read</span>
            <?php endif; ?>
            &middot; <span>Updated <?php the_modified_date('M d, Y'); ?></span>
        </div>
    </header>

    <div class="lesson-layout">
        <!-- Left Sidebar: Syllabus (Iter 3.4) -->
        <aside class="lesson-sidebar left-sidebar">
            <h3 style="margin-bottom: 1rem;">
                <?php echo isset($subject_term) ? esc_html($subject_term->name) : 'Syllabus'; ?>
            </h3>
            <?php 
            if (isset($subject_term)) {
                // Query lessons in this subject, ordered by chapter_number
                $args = [
                    'post_type' => 'lesson',
                    'posts_per_page' => -1,
                    'tax_query' => [
                        [
                            'taxonomy' => 'subject',
                            'field' => 'term_id',
                            'terms' => $subject_term->term_id,
                        ]
                    ],
                    'meta_key' => 'chapter_number',
                    'orderby' => 'meta_value_num',
                    'order' => 'ASC',
                ];
                $syllabus_query = new WP_Query($args);

                if ($syllabus_query->have_posts()) {
                    $current_lesson_id = get_queried_object_id(); // The ID of the main lesson page we are viewing
                    echo '<ul style="list-style: none; padding: 0; margin: 0;">';
                    while ($syllabus_query->have_posts()) {
                        $syllabus_query->the_post();
                        $is_active = (get_the_ID() === $current_lesson_id);
                        $s_chapter = get_post_meta(get_the_ID(), 'chapter_number', true);
                        
                        $style = 'display: block; padding: 0.5rem 0; border-bottom: 1px solid #f0f0f0; text-decoration: none; color: #555;';
                        if ($is_active) {
                            $style .= ' font-weight: bold; color: #2980b9;';
                        }
                        
                        echo '<li>';
                        echo '<a href="' . get_permalink() . '" style="' . $style . '">';
                        echo '<span style="opacity: 0.6; margin-right: 5px;">' . esc_html($s_chapter) . '.</span>';
                        echo get_the_title();
                        echo '</a>';
                        echo '</li>';
                    }
                    echo '</ul>';
                    wp_reset_postdata(); // Important! Reset after secondary query
                } else {
                    echo '<p>No lessons found.</p>';
                }
            } else {
                echo '<p>Assign a subject to see the syllabus.</p>';
            }
            ?>
        </aside>

        <!-- Main Content (Modified for TOC) -->
        <main class="lesson-content">
            <?php 
            $toc_items = []; // Store headings for TOC

            if ($markdown) {
                // 1. Auto-convert bare image URLs (Iter 3.2)
                $markdown = preg_replace(
                    '/^https?:\/\/\S+\.(jpg|jpeg|png|gif|webp)(\?\S*)?$/m', 
                    '![]($0)', 
                    $markdown
                );

                // 2. Render HTML
                $Parsedown = new Parsedown();
                $html = $Parsedown->text($markdown);

                // 3. Post-process HTML to find Headings and inject IDs (Iter 3.6)
                // Matches <h2>Title</h2> or <h3>Title</h3>
                $html = preg_replace_callback(
                    '/(<h([2-3])>)(.*?)(<\/h[2-3]>)/i',
                    function ($matches) use (&$toc_items) {
                        $level = $matches[2]; // 2 or 3
                        $text  = strip_tags($matches[3]);
                        $slug  = sanitize_title($text);
                        
                        // Add to TOC array
                        $toc_items[] = [
                            'level' => $level,
                            'text'  => $text,
                            'slug'  => $slug
                        ];

                        // Return modified heading with ID
                        return "<h$level id=\"$slug\">" . $matches[3] . "</h$level>";
                    },
                    $html
                );

                echo $html;
            } else {
                echo '<p>No content entered.</p>';
            }
            ?>
        </main>

        <!-- Right Sidebar: TOC (Iter 3.6) -->
        <aside class="lesson-sidebar right-sidebar">
            <h3>In this article</h3>
            <?php if (!empty($toc_items)) : ?>
                <ul style="list-style: none; padding: 0; margin: 0; font-size: 0.9em;">
                    <?php foreach ($toc_items as $item) : ?>
                        <li style="margin-bottom: 0.5rem; padding-left: <?php echo ($item['level'] == 3) ? '1rem' : '0'; ?>;">
                            <a href="#<?php echo esc_attr($item['slug']); ?>" style="text-decoration: none; color: #555; display: block; border-left: 2px solid transparent; padding-left: 8px;">
                                <?php echo esc_html($item['text']); ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else : ?>
                <p><em>No sections found.</em></p>
            <?php endif; ?>
        </aside>
    </div>
        </article>
    <?php endwhile; ?>
</div>

<?php get_footer(); ?>
