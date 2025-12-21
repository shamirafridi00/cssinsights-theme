<?php get_header(); ?>

<main id="primary" class="site-main">
    <!-- Hero Section -->
    <section class="hero-section relative py-20 lg:py-32 overflow-hidden bg-[linear-gradient(135deg,#1e293b_0%,#334155_100%)]">
        <!-- Decorative elements -->
        <div class="absolute inset-0 opacity-10">
            <div class="absolute top-0 -left-20 w-80 h-80 bg-blue-500 rounded-full blur-[100px]"></div>
            <div class="absolute bottom-0 -right-20 w-80 h-80 bg-slate-400 rounded-full blur-[100px]"></div>
        </div>

        <div class="max-w-[1440px] mx-auto px-6 relative z-10 text-center">
            <div class="max-w-4xl mx-auto animate-hero">
                <h1 class="text-4xl lg:text-7xl font-extrabold text-white tracking-tight leading-tight mb-6 drop-shadow-sm">
                    Master CSS Exam Preparation
                </h1>
                <p class="text-lg lg:text-2xl text-slate-300 font-medium leading-relaxed mb-10 max-w-2xl mx-auto">
                    Expertly curated lessons and syllabus coverage for International Relations, Current Affairs, and core CSS subjects.
                </p>

                <!-- Search Bar (Iteration 4.3) -->
                <div class="max-w-2xl mx-auto mb-12">
                    <form role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>" class="relative group">
                        <input type="search" 
                               name="s" 
                               placeholder="Search for lessons, topics, or chapters..." 
                               class="w-full h-16 pl-14 pr-6 bg-white/10 backdrop-blur-xl border border-white/20 rounded-full text-white placeholder-slate-400 focus:outline-none focus:ring-4 focus:ring-blue-500/30 focus:bg-white/20 transition-all duration-300 shadow-2xl"
                               value="<?php echo get_search_query(); ?>">
                        <div class="absolute left-5 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-blue-400 transition-colors">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                        <input type="hidden" name="post_type" value="lesson">
                    </form>
                </div>

                <div class="flex flex-col sm:flex-row justify-center items-center gap-4">
                    <a href="#subjects" class="px-8 py-4 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl transition-all duration-300 transform hover:-translate-y-1 shadow-lg hover:shadow-blue-500/25">
                        Browse Subjects
                    </a>
                    <a href="/lessons" class="px-8 py-4 bg-white/10 hover:bg-white/20 text-white font-bold rounded-xl transition-all duration-300 backdrop-blur-sm border border-white/10">
                        View All Lessons
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Subjects Grid (Iteration 4.2) -->
    <section id="subjects" class="py-24 bg-gray-50">
        <div class="max-w-[1440px] mx-auto px-6">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-3xl lg:text-4xl font-bold text-slate-900 mb-4 tracking-tight">Choose Your Subject</h2>
                <p class="text-lg text-slate-600">Select a subject to explore curated lessons and study materials designed for CSS excellence.</p>
            </div>

            <?php
            $subjects = get_terms([
                'taxonomy' => 'subject',
                'hide_empty' => false,
            ]);

            if (!empty($subjects) && !is_wp_error($subjects)) : ?>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <?php foreach ($subjects as $subject) : 
                        $lesson_count = $subject->count;
                        $subject_link = get_term_link($subject);
                        // Optional: Get a representative color or just use brand colors
                        ?>
                        <a href="<?php echo esc_url($subject_link); ?>" class="group block bg-white p-8 rounded-3xl border border-slate-200 shadow-sm transition-all duration-300 hover:shadow-xl hover:shadow-blue-500/10 hover:border-blue-200 hover:-translate-y-1">
                            <div class="flex flex-col h-full">
                                <div class="mb-6 inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 group-hover:bg-blue-600 group-hover:text-white transition-colors duration-300">
                                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                    </svg>
                                </div>
                                <h3 class="text-xl font-bold text-slate-900 mb-2 group-hover:text-blue-600 transition-colors">
                                    <?php echo esc_html($subject->name); ?>
                                </h3>
                                <p class="text-slate-500 text-sm mb-6 flex-grow">
                                    Explore the complete syllabus and comprehensive study notes for <?php echo esc_html($subject->name); ?>.
                                </p>
                                <div class="flex items-center justify-between mt-auto pt-6 border-t border-slate-50">
                                    <span class="text-xs font-bold text-slate-400 uppercase tracking-widest">
                                        <?php echo esc_html($lesson_count); ?> Lessons
                                    </span>
                                    <span class="text-blue-600 font-bold text-sm flex items-center gap-1 group-hover:gap-2 transition-all">
                                        Explore <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" /></svg>
                                    </span>
                                </div>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php else : ?>
                <div class="text-center p-12 bg-white rounded-3xl border border-slate-200 shadow-sm italic text-slate-400">
                    No subjects found. Please add subjects via the WordPress admin.
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php get_footer(); ?>
