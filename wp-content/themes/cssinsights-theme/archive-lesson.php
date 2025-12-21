<?php get_header(); ?>

<div class="container" style="max-width: 800px; margin: 0 auto; padding: 2rem;">
    <header class="page-header" style="margin-bottom: 2rem; border-bottom: 2px solid #eee; padding-bottom: 1rem;">
        <h1 class="page-title">
            <?php 
            if (is_tax('subject')) {
                single_term_title('Subject: ');
            } else {
                echo 'All Lessons';
            }
            ?>
        </h1>
        <?php if (is_tax('subject')) : ?>
            <div class="term-description"><?php echo term_description(); ?></div>
        <?php endif; ?>
    </header>

    <main id="main">
        <?php if (have_posts()) : ?>
            <ul class="lesson-list" style="list-style: none; padding: 0;">
                <?php while (have_posts()) : the_post(); ?>
                    <li style="margin-bottom: 1.5rem; padding: 1rem; background: #f9f9f9; border-radius: 4px;">
                        <span class="meta" style="font-size: 0.8em; color: #666; text-transform: uppercase; letter-spacing: 1px;">
                            <?php 
                            // Show subject if we are in main archive
                            if (!is_tax('subject')) {
                                $terms = get_the_terms(get_the_ID(), 'subject');
                                if ($terms && !is_wp_error($terms)) {
                                    echo esc_html($terms[0]->name) . ' | ';
                                }
                            }
                            ?>
                            Chapter <?php echo esc_html(get_post_meta(get_the_ID(), 'chapter_number', true)); ?>
                        </span>
                        <h2 style="margin: 0.5rem 0;">
                            <a href="<?php the_permalink(); ?>" style="text-decoration: none; color: #333;">
                                <?php the_title(); ?>
                            </a>
                        </h2>
                    </li>
                <?php endwhile; ?>
            </ul>
            
            <div class="pagination">
                <?php the_posts_pagination(); ?>
            </div>

        <?php else : ?>
            <p>No lessons found.</p>
        <?php endif; ?>
    </main>
</div>

<?php get_footer(); ?>
