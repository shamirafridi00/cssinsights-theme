<?php get_header(); ?>

<main class="bg-gradient-to-br from-slate-50 via-blue-50/20 to-slate-50 min-h-screen py-16 lg:py-24">
    <div class="max-w-[1440px] mx-auto px-6">
        
        <!-- Search Header -->
        <header class="max-w-4xl mb-16 animate-in fade-in slide-in-from-bottom-4 duration-700">
            <?php cssi_breadcrumbs(); ?>
            <h1 class="text-4xl lg:text-7xl font-black text-slate-900 tracking-tighter leading-tight mb-6">
                Search <span class="text-blue-600">Results.</span>
            </h1>
            <p class="text-xl text-slate-500 font-medium">
                Found <?php echo $wp_query->found_posts; ?> matches for <span class="text-slate-900 font-bold italic">"<?php echo get_search_query(); ?>"</span>
            </p>
        </header>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-16">
            <!-- Results List -->
            <div class="lg:col-span-8 space-y-6">
                <?php if (have_posts()) : ?>
                    <?php while (have_posts()) : the_post(); 
                        $post_type = get_post_type();
                        $type_label = '';
                        $type_color = '';
                        $icon = '';

                        switch($post_type) {
                            case 'lesson':
                                $type_label = 'Lesson';
                                $type_color = 'bg-blue-600';
                                $icon = '<svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>';
                                break;
                            case 'syllabus':
                                $type_label = 'Syllabus';
                                $type_color = 'bg-indigo-600';
                                $icon = '<svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>';
                                break;
                            case 'past_paper':
                                $type_label = 'Past Paper';
                                $type_color = 'bg-slate-900';
                                $icon = '<svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>';
                                break;
                        }
                    ?>
                        <article class="group relative bg-white border border-slate-100 rounded-3xl p-8 transition-all duration-300 hover:shadow-2xl hover:shadow-blue-900/5 hover:border-blue-200 animate-in fade-in slide-in-from-bottom-4">
                            <a href="<?php the_permalink(); ?>" class="absolute inset-0 z-10"></a>
                            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                                <div class="flex items-center gap-6">
                                    <div class="w-14 h-14 rounded-2xl <?php echo $type_color; ?> text-white flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform duration-500">
                                        <?php echo $icon; ?>
                                    </div>
                                    <div>
                                        <div class="flex items-center gap-3 mb-2">
                                            <span class="text-[10px] font-black uppercase tracking-widest text-slate-400"><?php echo $type_label; ?></span>
                                            <?php 
                                            $subjects = get_the_terms(get_the_ID(), 'subject');
                                            if ($subjects) : ?>
                                                <span class="w-1 h-1 rounded-full bg-slate-200"></span>
                                                <span class="text-[10px] font-black uppercase tracking-widest text-blue-600"><?php echo $subjects[0]->name; ?></span>
                                            <?php endif; ?>
                                        </div>
                                        <h3 class="text-xl lg:text-2xl font-bold text-slate-900 group-hover:text-blue-600 transition-colors">
                                            <?php the_title(); ?>
                                        </h3>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2 text-blue-600 font-bold text-sm lg:opacity-0 group-hover:opacity-100 transition-all transform lg:translate-x-4 group-hover:translate-x-0">
                                    View Asset <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" /></svg>
                                </div>
                            </div>
                        </article>
                    <?php endwhile; ?>

                    <!-- Pagination -->
                    <div class="mt-12">
                        <?php the_posts_pagination([
                            'mid_size'  => 2,
                            'prev_text' => '<svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>',
                            'next_text' => '<svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>',
                        ]); ?>
                    </div>

                <?php else : ?>
                    <div class="py-32 text-center bg-white rounded-[3rem] border border-dashed border-slate-200">
                        <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-8 text-slate-300">
                            <svg class="w-10 h-10" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                        </div>
                        <h2 class="text-2xl font-bold text-slate-900 mb-4">No results for "<?php echo get_search_query(); ?>"</h2>
                        <p class="text-slate-500 max-w-sm mx-auto mb-8">Try searching for subjects like "Political Science" or specific topics like "Foreign Policy".</p>
                        <a href="<?php echo home_url(); ?>" class="inline-flex items-center gap-2 text-blue-600 font-bold hover:gap-3 transition-all">Back to Homepage <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" /></svg></a>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Sidebar -->
            <aside class="lg:col-span-4">
                <div class="sticky top-24 space-y-8">
                    <!-- Search Stats Card -->
                    <div class="bg-white rounded-[2.5rem] p-8 border border-white shadow-sm">
                        <h3 class="text-sm font-black text-slate-400 uppercase tracking-widest mb-6">Discovery Stats</h3>
                        <div class="space-y-4">
                            <div class="flex justify-between items-center py-3 border-b border-slate-50">
                                <span class="text-slate-500 text-sm">Total Matches</span>
                                <span class="text-slate-900 font-bold text-sm"><?php echo $wp_query->found_posts; ?></span>
                            </div>
                            <div class="flex justify-between items-center py-3 border-b border-slate-50 text-xs">
                                <span class="text-slate-500">Post Types</span>
                                <span class="text-slate-900 font-bold">Lsn, Syl, Pap</span>
                            </div>
                        </div>
                    </div>

                    <!-- Recommended Subjects -->
                    <div class="p-8 rounded-[2.5rem] bg-slate-900 text-white shadow-2xl shadow-slate-900/20">
                        <h3 class="text-lg font-bold mb-6">Popular Subjects</h3>
                        <div class="flex flex-wrap gap-2">
                            <?php
                            $popular = get_terms(['taxonomy' => 'subject', 'number' => 8, 'orderby' => 'count', 'order' => 'DESC']);
                            foreach ($popular as $term) : ?>
                                <a href="<?php echo get_term_link($term); ?>" class="px-3 py-1.5 rounded-lg bg-white/10 hover:bg-blue-600 text-[10px] font-bold uppercase tracking-widest transition-colors"><?php echo $term->name; ?></a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</main>

<style>
    .prose italic { color: #3b82f6; }
</style>

<?php get_footer(); ?>
