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

        <h1 class="entry-title"><?php the_title(); ?></h1>
        
        <!-- Iteration 3.9: Hero Polish (Badges) -->
        <div class="meta-badges">
            <span class="badge badge-chapter">Chapter <?php echo esc_html($chapter); ?></span>
            <?php if ($time) : ?>
                <span class="badge badge-time"><?php echo esc_html($time); ?> min read</span>
            <?php endif; ?>
            <span class="badge badge-date">Updated <?php the_modified_date('M d, Y'); ?></span>
        </div>
    </header>

    <div class="lesson-layout">
    <div class="lesson-layout">
        <!-- Left Sidebar: Syllabus -->
        <aside class="lesson-sidebar left-sidebar">
            <details open class="sidebar-details">
                <summary class="sidebar-summary">Course Syllabus</summary>
                <div class="sidebar-inner">
                    <h3 style="margin-bottom: 1rem; display: none;"> <!-- Hidden on mobile via CSS, shown on desktop if needed or just rely on summary -->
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
                            $current_lesson_id = get_queried_object_id();
                            echo '<ul class="syllabus-list">';
                            while ($syllabus_query->have_posts()) {
                                $syllabus_query->the_post();
                                $is_active = (get_the_ID() === $current_lesson_id);
                                $s_chapter = get_post_meta(get_the_ID(), 'chapter_number', true);
                                
                                $class = $is_active ? 'active-lesson' : '';
                                
                                echo '<li>';
                                echo '<a href="' . get_permalink() . '" class="' . $class . '">';
                                echo '<span class="chapter-num">' . esc_html($s_chapter) . '.</span>';
                                echo get_the_title();
                                echo '</a>';
                                echo '</li>';
                            }
                            echo '</ul>';
                            wp_reset_postdata();
                        } else {
                            echo '<p>No lessons found.</p>';
                        }
                    } else {
                        echo '<p>Assign a subject to see the syllabus.</p>';
                    }
                    ?>
                </div>
            </details>
        </aside>

        <!-- Center Column: Content + Comments -->
        <div class="lesson-center-column">
            <main class="lesson-content">
                <?php 
                $toc_items = []; // Store headings for TOC

                if ($markdown) {
                    $markdown = preg_replace(
                        '/^https?:\/\/\S+\.(jpg|jpeg|png|gif|webp)(\?\S*)?$/m', 
                        '![]($0)', 
                        $markdown
                    );

                    $Parsedown = new Parsedown();
                    $html = $Parsedown->text($markdown);

                    $html = preg_replace_callback(
                        '/(<h([2-3])>)(.*?)(<\/h[2-3]>)/i',
                        function ($matches) use (&$toc_items) {
                            $level = $matches[2];
                            $text  = strip_tags($matches[3]);
                            $slug  = sanitize_title($text);
                            $toc_items[] = [
                                'level' => $level,
                                'text'  => $text,
                                'slug'  => $slug
                            ];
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

            <!-- Comments Section -->
            <div class="lesson-comments">
                <?php 
                if (comments_open() || get_comments_number()) {
                    comments_template();
                }
                ?>
            </div>
        </div>

        <!-- Right Sidebar: TOC -->
        <aside class="lesson-sidebar right-sidebar">
            <details open class="sidebar-details">
                <summary class="sidebar-summary">In this Article</summary>
                <div class="sidebar-inner">
                    <h3 class="desktop-toc-title">In this article</h3>
                    <?php if (!empty($toc_items)) : ?>
                        <ul class="toc-list">
                            <?php foreach ($toc_items as $item) : ?>
                                <li class="toc-item toc-level-<?php echo $item['level']; ?>">
                                    <a href="#<?php echo esc_attr($item['slug']); ?>">
                                        <?php echo esc_html($item['text']); ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else : ?>
                        <p><em>No sections found.</em></p>
                    <?php endif; ?>
                </div>
            </details>
        </aside>
    </div>
    </div>
        </article>
    <?php endwhile; ?>
</div>

<?php get_footer(); ?>
