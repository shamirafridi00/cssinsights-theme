<?php get_header(); ?>

<div class="container" style="padding: 2rem;">
    <?php while (have_posts()) : the_post(); 
        $chapter = get_post_meta(get_the_ID(), 'chapter_number', true);
        $time = get_post_meta(get_the_ID(), 'estimated_reading_time', true);
        $markdown = get_post_meta(get_the_ID(), 'markdown_content', true);
    ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
            <header class="entry-header" style="margin-bottom: 2rem;">
                <div class="meta" style="color: #666; margin-bottom: 0.5rem;">
                    <?php 
                    $terms = get_the_terms(get_the_ID(), 'subject');
                    if ($terms && !is_wp_error($terms)) {
                        echo '<span class="subject">' . esc_html($terms[0]->name) . '</span> &middot; ';
                    }
                    ?>
                    <span>Chapter <?php echo esc_html($chapter); ?></span>
                    <?php if ($time) : ?>
                        &middot; <span><?php echo esc_html($time); ?> min read</span>
                    <?php endif; ?>
                </div>
                <h1 class="entry-title" style="font-size: 2.5rem; margin: 0;"><?php the_title(); ?></h1>
            </header>

    <div class="lesson-layout">
        <!-- Left Sidebar: Syllabus -->
        <aside class="lesson-sidebar left-sidebar">
            <h3>Syllabus</h3>
            <p><em>(Lessons list coming soon)</em></p>
        </aside>

        <!-- Main Content -->
        <main class="lesson-content">
            <?php 
            if ($markdown) {
                // Iteration 3.2: Auto-convert bare image URLs to Markdown images
                // Regex looks for lines starting with http/s and ending with image extension
                $markdown = preg_replace(
                    '/^https?:\/\/\S+\.(jpg|jpeg|png|gif|webp)(\?\S*)?$/m', 
                    '![]($0)', 
                    $markdown
                );

                $Parsedown = new Parsedown();
                echo $Parsedown->text($markdown);
            } else {
                echo '<p>No content entered.</p>';
            }
            ?>
        </main>

        <!-- Right Sidebar: TOC -->
        <aside class="lesson-sidebar right-sidebar">
            <h3>In this article</h3>
            <p><em>(TOC coming soon)</em></p>
        </aside>
    </div>
        </article>
    <?php endwhile; ?>
</div>

<?php get_footer(); ?>
