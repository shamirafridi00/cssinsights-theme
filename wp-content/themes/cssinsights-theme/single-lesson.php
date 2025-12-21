<?php get_header(); ?>

<div class="container" style="max-width: 800px; margin: 0 auto; padding: 2rem;">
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

            <div class="entry-content">
                <?php 
                // For Epic 2, we just dump the raw markdown to verify data flow.
                // Epic 3 will handle rendering.
                if ($markdown) {
                    echo '<pre style="background: #eee; padding: 1rem; white-space: pre-wrap;">' . esc_html($markdown) . '</pre>';
                } else {
                    echo '<p>No content entered.</p>';
                }
                ?>
            </div>
        </article>
    <?php endwhile; ?>
</div>

<?php get_footer(); ?>
