<?php get_header(); ?>

<main id="primary" class="site-main bg-gray-50 min-h-screen pb-20">
    <!-- Search Header -->
    <header class="bg-white border-b border-gray-200 py-16 mb-12">
        <div class="max-w-[1440px] mx-auto px-6">
            <div class="max-w-4xl">
                <!-- Breadcrumbs -->
                <?php cssi_breadcrumbs(); ?>

                <h1 class="text-4xl lg:text-6xl font-extrabold text-slate-900 tracking-tight leading-tight mb-6">
                    Search Results
                </h1>
                <p class="text-lg lg:text-xl text-slate-600 leading-relaxed max-w-2xl">
                    Results for: <span class="text-blue-600 font-bold">"<?php echo get_search_query(); ?>"</span>
                </p>
            </div>
        </div>
    </header>

    <!-- Content -->
    <div class="max-w-[1440px] mx-auto px-6">
        <div class="max-w-4xl">
            <div class="mb-8 flex items-center justify-between">
                <h2 class="text-2xl font-bold text-slate-900 flex items-center gap-3">
                    <span class="w-8 h-8 rounded-lg bg-blue-600 text-white flex items-center justify-center text-sm">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                    </span>
                    Found <?php echo $wp_query->found_posts; ?> matches
                </h2>
            </div>

            <?php if (have_posts()) : ?>
                <div class="space-y-4">
                    <?php while (have_posts()) : the_post(); 
                        $chapter = get_post_meta(get_the_ID(), 'chapter_number', true);
                        $time = get_post_meta(get_the_ID(), 'estimated_reading_time', true);
                        $subjects = get_the_terms(get_the_ID(), 'subject');
                        $primary_subject = (!empty($subjects) && !is_wp_error($subjects)) ? $subjects[0] : null;
                    ?>
                        <article class="group relative bg-white border border-slate-200 rounded-2xl p-6 transition-all duration-300 hover:shadow-xl hover:shadow-blue-500/5 hover:border-blue-200">
                            <a href="<?php the_permalink(); ?>" class="absolute inset-0 z-10" aria-label="Read <?php the_title_attribute(); ?>"></a>
                            <div class="flex items-start gap-6">
                                <div class="flex-shrink-0 w-12 h-12 rounded-xl bg-slate-50 flex items-center justify-center text-slate-400 font-mono text-sm font-bold group-hover:bg-blue-600 group-hover:text-white transition-colors duration-300">
                                    <?php echo $chapter ? str_pad($chapter, 2, '0', STR_PAD_LEFT) : '??'; ?>
                                </div>
                                <div class="flex-grow">
                                    <div class="flex flex-wrap items-center gap-2 mb-2">
                                        <?php if ($primary_subject) : ?>
                                            <span class="px-2 py-0.5 rounded-md bg-blue-50 text-blue-600 text-[10px] font-bold uppercase tracking-wider">
                                                <?php echo esc_html($primary_subject->name); ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                    <h3 class="text-xl font-bold text-slate-900 mb-2 group-hover:text-blue-600 transition-colors">
                                        <?php the_title(); ?>
                                    </h3>
                                    <div class="flex items-center gap-4 text-sm text-slate-500 font-medium">
                                        <div class="flex items-center gap-1.5">
                                            <svg class="w-4 h-4 opacity-50" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                            <?php echo esc_html($time ?: '5'); ?> min read
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </article>
                    <?php endwhile; ?>
                </div>

                <!-- Pagination -->
                <div class="mt-12">
                    <?php the_posts_pagination(array(
                        'mid_size'  => 2,
                        'prev_text' => __('&larr; Prev', 'cssinsights'),
                        'next_text' => __('Next &rarr;', 'cssinsights'),
                    )); ?>
                </div>

            <?php else : ?>
                <div class="p-20 bg-white rounded-3xl border border-dashed border-slate-200 text-center text-slate-400">
                    <p class="text-lg font-bold text-slate-600 mb-2">No results found for "<?php echo get_search_query(); ?>"</p>
                    <p class="text-sm">Try searching for keywords like "International Relations", "Current Affairs", or specific chapters.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php get_footer(); ?>
