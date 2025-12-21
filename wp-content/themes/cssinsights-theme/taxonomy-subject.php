<?php get_header(); 
$current_term = get_queried_object();
$subject_name = $current_term->name;
$lesson_count = $current_term->count;
?>

<main id="primary" class="site-main bg-gray-50 min-h-screen pb-20">
    <!-- Archive Header -->
    <header class="bg-white border-b border-gray-200 py-16 mb-12">
        <div class="max-w-[1440px] mx-auto px-6">
            <div class="max-w-4xl">
                <!-- Breadcrumbs -->
                <nav class="flex items-center text-sm font-medium text-slate-500 mb-6 space-x-2">
                    <a href="<?php echo home_url(); ?>" class="hover:text-slate-900 transition-colors">Home</a>
                    <span class="text-gray-300">/</span>
                    <span class="text-slate-900">Subjects</span>
                </nav>

                <h1 class="text-4xl lg:text-6xl font-extrabold text-slate-900 tracking-tight leading-tight mb-6">
                    <?php echo esc_html($subject_name); ?>
                </h1>

                <div class="flex items-center gap-4">
                    <div class="flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-blue-50 text-blue-700 border border-blue-100 font-bold text-sm">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332-4.5 1.253" /></svg>
                        <?php echo esc_html($lesson_count); ?> Lessons
                    </div>
                </div>
                
                <?php if (term_description()) : ?>
                    <div class="mt-8 text-lg text-slate-600 leading-relaxed max-w-3xl">
                        <?php echo term_description(); ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <!-- Syllabus Content -->
    <div class="max-w-[1440px] mx-auto px-6">
        <div class="max-w-4xl">
            <h2 class="text-2xl font-bold text-slate-900 mb-8 flex items-center gap-3">
                <span class="w-8 h-8 rounded-lg bg-slate-900 text-white flex items-center justify-center text-sm">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" /></svg>
                </span>
                Course Syllabus
            </h2>

            <?php if (have_posts()) : ?>
                <div class="space-y-4">
                    <?php 
                    // WordPress default loop might not be perfectly ordered by chapter_number meta if not specified in pre_get_posts. 
                    // But for this iteration, let's assume default order or handle ordering.
                    while (have_posts()) : the_post(); 
                        $chapter = get_post_meta(get_the_ID(), 'chapter_number', true);
                        $time = get_post_meta(get_the_ID(), 'estimated_reading_time', true);
                    ?>
                        <div class="group relative bg-white border border-slate-200 rounded-2xl p-6 transition-all duration-300 hover:shadow-xl hover:shadow-blue-500/5 hover:border-blue-200">
                            <a href="<?php the_permalink(); ?>" class="absolute inset-0 z-10"></a>
                            <div class="flex items-start gap-6">
                                <div class="flex-shrink-0 w-12 h-12 rounded-xl bg-slate-50 flex items-center justify-center text-slate-400 font-mono text-sm font-bold group-hover:bg-blue-600 group-hover:text-white transition-colors duration-300">
                                    <?php echo str_pad($chapter, 2, '0', STR_PAD_LEFT); ?>
                                </div>
                                <div class="flex-grow">
                                    <h3 class="text-xl font-bold text-slate-900 mb-2 group-hover:text-blue-600 transition-colors">
                                        <?php the_title(); ?>
                                    </h3>
                                    <div class="flex items-center gap-4 text-sm text-slate-500 font-medium">
                                        <div class="flex items-center gap-1.5">
                                            <svg class="w-4 h-4 opacity-50" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                            <?php echo esc_html($time); ?> min read
                                        </div>
                                        <span>&middot;</span>
                                        <span><?php the_modified_date('M j, Y'); ?></span>
                                    </div>
                                </div>
                                <div class="flex-shrink-0 self-center opacity-0 -translate-x-2 group-hover:opacity-100 group-hover:translate-x-0 transition-all">
                                    <svg class="w-6 h-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>

                <!-- Pagination -->
                <div class="mt-12">
                    <?php the_posts_pagination(array(
                        'mid_size'  => 2,
                        'prev_text' => __('&larr; Prev', 'cssinsights'),
                        'next_text' => __('Next &rarr;', 'cssinsights'),
                        'class'     => 'premium-pagination'
                    )); ?>
                </div>

            <?php else : ?>
                <div class="p-12 bg-white rounded-3xl border border-slate-200 text-center text-slate-400 italic">
                    No lessons found in this subject yet. Check back soon!
                </div>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php get_footer(); ?>
