<?php get_header(); ?>

<main class="bg-slate-50 min-h-screen pb-24">
        
        <!-- Blended Hero Section (No White Rectangle) -->
        <header class="pt-20 pb-12 text-center px-6">
            <div class="max-w-4xl mx-auto">
                <div class="inline-block px-4 py-1.5 rounded-full bg-blue-100 text-blue-700 font-bold text-[10px] uppercase tracking-widest mb-6 animate-fade-in-up">
                    Official Academic Repository
                </div>
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-black text-slate-900 tracking-tight leading-[0.9] mb-6 animate-fade-in-up delay-100">
                    CSS Past <span class="bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent">Papers</span> Archive
                </h1>
                <p class="text-lg text-slate-600 max-w-2xl mx-auto font-medium leading-relaxed animate-fade-in-up delay-200">
                    Comprehensive collection of Federal Public Service Commission (CSS) examination papers with solutions.
                </p>
            </div>
        </header>

        <!-- Creative Filter System -->
        <div class="sticky top-20 z-30 px-6 mb-16 animate-fade-in-up delay-300">
            <div class="max-w-6xl mx-auto">
                <!-- Filter Bar with Glassmorphism -->
                <div class="bg-white/90 backdrop-blur-xl rounded-3xl p-6 shadow-2xl shadow-slate-200/50 border border-slate-200/50">
                    
                    <!-- Subject Pills -->
                    <div class="mb-6 mt-6">
                        <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-4 flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
                            Filter by Subject
                        </h3>
                        <div class="flex flex-wrap gap-2">
                            <?php
                            $current_subject_id = isset($_GET['subject_id']) ? intval($_GET['subject_id']) : 0;
                            $base_url = get_post_type_archive_link('past_paper');
                            $current_year = isset($_GET['y']) ? intval($_GET['y']) : 0;
                            
                            // All Subjects Pill
                            $all_url = $current_year ? add_query_arg('y', $current_year, $base_url) : $base_url;
                            $all_active = !$current_subject_id ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/30' : 'bg-slate-100 text-slate-700 hover:bg-slate-200';
                            echo '<a href="' . esc_url($all_url) . '" class="' . $all_active . ' px-4 py-2.5 rounded-xl font-bold text-sm transition-all transform hover:scale-105 flex items-center gap-2">';
                            echo '<span>All Subjects</span>';
                            echo '</a>';
                            
                            // Subject Pills
                            $subjects = get_terms(['taxonomy' => 'subject', 'hide_empty' => false]);
                            foreach ($subjects as $subject) :
                                $count = $subject->count;
                                $link = add_query_arg('subject_id', $subject->term_id, $base_url);
                                if ($current_year) {
                                    $link = add_query_arg('y', $current_year, $link);
                                }
                                $is_active = $current_subject_id == $subject->term_id;
                                $active_class = $is_active ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/30' : 'bg-slate-100 text-slate-700 hover:bg-slate-200';
                                ?>
                                <a href="<?php echo esc_url($link); ?>" class="<?php echo $active_class; ?> px-4 py-2.5 rounded-xl font-bold text-sm transition-all transform hover:scale-105 flex items-center gap-2">
                                    <span><?php echo esc_html($subject->name); ?></span>
                                    <span class="<?php echo $is_active ? 'bg-white/20' : 'bg-slate-200'; ?> px-2 py-0.5 rounded-full text-xs font-black"><?php echo $count > 0 ? $count : '0'; ?></span>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Year Timeline Selector -->
                    <div>
                        <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-4 flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                            Filter by Year
                        </h3>
                        <div class="flex flex-wrap gap-2">
                            <?php
                            // Dynamic Future-Proof Year System
                            global $wpdb;
                            $years_from_db = $wpdb->get_col("SELECT DISTINCT meta_value FROM $wpdb->postmeta WHERE meta_key = '_pp_year' AND meta_value != '' ORDER BY meta_value DESC");
                            
                            // Create dynamic year range: current year + 2 down to 2000
                            $current_calendar_year = date('Y');
                            $max_year = $current_calendar_year + 2; // Allow adding papers for next 2 years
                            $min_year = 2000;
                            
                            // Merge database years with dynamic range
                            $all_years = array_unique(array_merge($years_from_db, range($max_year, $min_year)));
                            rsort($all_years); // Sort descending
                            
                            // All Years Pill
                            $all_years_url = $current_subject_id ? add_query_arg('subject_id', $current_subject_id, $base_url) : $base_url;
                            $all_years_active = !$current_year ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-500/30' : 'bg-slate-100 text-slate-700 hover:bg-slate-200';
                            echo '<a href="' . esc_url($all_years_url) . '" class="' . $all_years_active . ' px-4 py-2.5 rounded-xl font-bold text-sm transition-all transform hover:scale-105">';
                            echo 'All Years';
                            echo '</a>';
                            
                            // Year Pills (show recent years prominently)
                            $years_to_show = array_slice($all_years, 0, 10); // Show last 10 years
                            foreach ($years_to_show as $year) :
                                $year_link = add_query_arg('y', $year, $base_url);
                                if ($current_subject_id) {
                                    $year_link = add_query_arg('subject_id', $current_subject_id, $year_link);
                                }
                                $is_year_active = $current_year == $year;
                                $year_active_class = $is_year_active ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-500/30' : 'bg-slate-100 text-slate-700 hover:bg-slate-200';
                                ?>
                                <a href="<?php echo esc_url($year_link); ?>" class="<?php echo $year_active_class; ?> px-4 py-2.5 rounded-xl font-bold text-sm transition-all transform hover:scale-105">
                                    <?php echo esc_html($year); ?>
                                </a>
                            <?php endforeach; ?>
                            
                            <!-- More Years Dropdown -->
                            <?php if (count($all_years) > 10) : ?>
                            <div class="relative group">
                                <button class="bg-slate-100 text-slate-700 hover:bg-slate-200 px-4 py-2.5 rounded-xl font-bold text-sm transition-all flex items-center gap-1">
                                    More Years
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                                </button>
                                <div class="hidden group-hover:block absolute top-full mt-2 bg-white rounded-2xl shadow-2xl border border-slate-200 p-2 min-w-[200px] max-h-[300px] overflow-y-auto z-50">
                                    <?php 
                                    $more_years = array_slice($all_years, 10);
                                    foreach ($more_years as $year) :
                                        $year_link = add_query_arg('y', $year, $base_url);
                                        if ($current_subject_id) {
                                            $year_link = add_query_arg('subject_id', $current_subject_id, $year_link);
                                        }
                                        ?>
                                        <a href="<?php echo esc_url($year_link); ?>" class="block px-4 py-2 rounded-lg text-sm font-bold text-slate-700 hover:bg-slate-100 transition-colors">
                                            <?php echo esc_html($year); ?>
                                        </a>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Active Filters Display -->
                    <?php if ($current_subject_id || $current_year) : ?>
                    <div class="mt-6 pt-6 border-t border-slate-200">
                        <div class="flex items-center gap-3 flex-wrap">
                            <span class="text-xs font-black text-slate-400 uppercase tracking-widest">Active Filters:</span>
                            <?php if ($current_subject_id) : 
                                $subject = get_term($current_subject_id, 'subject');
                                $clear_subject_url = $current_year ? add_query_arg('y', $current_year, $base_url) : $base_url;
                                ?>
                                <div class="flex items-center gap-2 bg-blue-100 text-blue-700 px-3 py-1.5 rounded-lg text-sm font-bold">
                                    <span><?php echo esc_html($subject->name); ?></span>
                                    <a href="<?php echo esc_url($clear_subject_url); ?>" class="hover:bg-blue-200 rounded-full p-0.5 transition-colors">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                                    </a>
                                </div>
                            <?php endif; ?>
                            <?php if ($current_year) : 
                                $clear_year_url = $current_subject_id ? add_query_arg('subject_id', $current_subject_id, $base_url) : $base_url;
                                ?>
                                <div class="flex items-center gap-2 bg-indigo-100 text-indigo-700 px-3 py-1.5 rounded-lg text-sm font-bold">
                                    <span><?php echo esc_html($current_year); ?></span>
                                    <a href="<?php echo esc_url($clear_year_url); ?>" class="hover:bg-indigo-200 rounded-full p-0.5 transition-colors">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                                    </a>
                                </div>
                            <?php endif; ?>
                            <a href="<?php echo esc_url($base_url); ?>" class="text-xs font-bold text-slate-500 hover:text-slate-700 underline">Clear All</a>
                        </div>
                    </div>
                    <?php endif; ?>

                </div>
            </div>
        </div>

        <!-- Paper Grid -->
        <div class="max-w-[1440px] mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                
                <?php
                // Construct Query
                $args = [
                    'post_type' => 'past_paper',
                    'posts_per_page' => 24,
                    'orderby' => 'date',
                    'order' => 'DESC'
                ];

                // Subject Filter
                if (isset($_GET['subject_id'])) {
                    $args['tax_query'] = [[
                        'taxonomy' => 'subject',
                        'field' => 'term_id',
                        'terms' => intval($_GET['subject_id']),
                    ]];
                }

                // Year Filter
                if (isset($_GET['y'])) {
                    $args['meta_query'] = [[
                        'key' => '_pp_year',
                        'value' => intval($_GET['y']),
                        'compare' => '='
                    ]];
                }

                $query = new WP_Query($args);

                if ($query->have_posts()) :
                    while ($query->have_posts()) : $query->the_post();
                        $year = get_post_meta(get_the_ID(), '_pp_year', true);
                        
                        // Check for solution in new CPT (Epic 10)
                        $solution_query = get_posts([
                            'post_type' => 'paper_solution',
                            'meta_key' => '_solution_paper_id',
                            'meta_value' => get_the_ID(),
                            'posts_per_page' => 1,
                            'fields' => 'ids'
                        ]);
                        $solution_id = !empty($solution_query) ? $solution_query[0] : null;
                        
                        $subjects = get_the_terms(get_the_ID(), 'subject');
                        $subject_name = (!empty($subjects) && !is_wp_error($subjects)) ? $subjects[0]->name : 'General';
                ?>
                    
                    <!-- Paper Card -->
                    <article class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm hover:shadow-2xl hover:shadow-blue-500/10 hover:-translate-y-2 transition-all duration-300 group flex flex-col">
                        <!-- Top Badges -->
                        <div class="flex justify-between items-start mb-6">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-blue-50 text-blue-600 text-[10px] font-black uppercase tracking-widest">
                                <?php echo $year ?: 'N/A'; ?>
                            </span>
                            <?php if ($solution_id) : ?>
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-600 text-[10px] font-black uppercase tracking-widest">
                                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                    Solution
                                </span>
                            <?php else : ?>
                                <span class="text-[10px] font-bold text-slate-300 uppercase tracking-widest">No Solution</span>
                            <?php endif; ?>
                        </div>

                        <!-- Content -->
                        <div class="mb-6 flex-grow">
                            <h3 class="text-sm font-bold text-slate-400 uppercase tracking-wide mb-1"><?php echo esc_html($subject_name); ?></h3>
                            <h2 class="text-xl font-bold text-slate-900 leading-snug group-hover:text-blue-600 transition-colors">
                                <?php the_title(); ?>
                            </h2>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex items-center gap-3 mt-auto">
                            <a href="<?php the_permalink(); ?>" class="flex-1 flex items-center justify-center gap-2 py-3 rounded-xl bg-slate-900 text-white font-bold text-xs hover:bg-blue-600 transition-all transform hover:scale-105">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                View Paper
                            </a>
                            <?php if ($solution_id) : ?>
                            <a href="<?php echo get_permalink($solution_id); ?>" class="flex items-center justify-center gap-2 px-4 py-3 rounded-xl bg-emerald-50 text-emerald-600 font-bold text-xs hover:bg-emerald-600 hover:text-white transition-all transform hover:scale-105" title="View Official Solution">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            </a>
                            <?php endif; ?>
                        </div>
                    </article>
                    
                <?php 
                    endwhile;
                    wp_reset_postdata();
                else : ?>
                    <div class="col-span-full py-40 text-center bg-white rounded-[4rem] border border-dashed border-slate-200">
                        <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-8 text-slate-300">
                            <svg class="w-10 h-10" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" /></svg>
                        </div>
                        <h2 class="text-2xl font-bold text-slate-900 mb-4">No Past Papers Found</h2>
                        <p class="text-slate-500 max-w-sm mx-auto mb-6">We couldn't find any papers matching your filters. Try adjusting your selection.</p>
                        <a href="<?php echo esc_url($base_url); ?>" class="inline-flex items-center gap-2 px-6 py-3 bg-blue-600 text-white font-bold rounded-xl hover:bg-blue-700 transition-colors">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" /></svg>
                            Clear Filters
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Master Action Footer -->
        <footer class="mt-32 mx-6 p-12 lg:p-20 rounded-[4rem] bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 relative overflow-hidden">
            <div class="absolute inset-0 opacity-20">
                <div class="absolute top-0 right-0 w-96 h-96 bg-blue-500 rounded-full blur-[120px] -mr-48 -mt-48"></div>
                <div class="absolute bottom-0 left-0 w-96 h-96 bg-indigo-500 rounded-full blur-[120px] -ml-48 -mb-48"></div>
            </div>

            <div class="relative z-10 flex flex-col lg:flex-row items-center justify-between gap-12 text-center lg:text-left">
                <div class="max-w-xl">
                    <h2 class="text-4xl lg:text-5xl font-black text-white tracking-tighter leading-none mb-6">
                        Complete Your <span class="text-blue-400">Preparation.</span>
                    </h2>
                    <p class="text-slate-300 text-lg">
                        Don't just analyze papers. Master the core topics with our curated lessons and official subject syllabi.
                    </p>
                </div>
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="<?php echo home_url('/css-syllabus'); ?>" class="px-8 py-4 bg-white text-slate-900 font-bold rounded-2xl hover:bg-blue-500 hover:text-white transition-all transform hover:-translate-y-1 shadow-xl">Explore Syllabus</a>
                    <a href="<?php echo home_url('/lessons'); ?>" class="px-8 py-4 bg-blue-600 text-white font-bold rounded-2xl hover:bg-blue-700 transition-all transform hover:-translate-y-1 shadow-xl shadow-blue-500/20">Browse Lessons</a>
                </div>
            </div>
        </footer>
</main>

<style>
@keyframes fade-in-up {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}
.animate-fade-in-up {
    animation: fade-in-up 0.6s ease-out forwards;
}
.delay-100 { animation-delay: 0.1s; opacity: 0; }
.delay-200 { animation-delay: 0.2s; opacity: 0; }
.delay-300 { animation-delay: 0.3s; opacity: 0; }
</style>

<?php get_footer(); ?>
