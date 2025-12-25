<?php get_header(); ?>

<main class="bg-slate-50 min-h-screen pb-24">
    
    <!-- Blended Hero Section -->
    <header class="pt-20 pb-12 text-center px-6">
        <div class="max-w-4xl mx-auto">
            <div class="inline-block px-4 py-1.5 rounded-full bg-indigo-100 text-indigo-700 font-bold text-[10px] uppercase tracking-widest mb-6 animate-fade-in-up">
                Practice Hub
            </div>
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-black text-slate-900 tracking-tight leading-[0.9] mb-6 animate-fade-in-up delay-100">
                CSS Exam <span class="bg-gradient-to-r from-indigo-600 to-violet-600 bg-clip-text text-transparent">MCQs</span> Bank
            </h1>
            <p class="text-lg text-slate-600 max-w-2xl mx-auto font-medium leading-relaxed animate-fade-in-up delay-200">
                Sharpen your concepts with our curated collection of objective questions and practice sets for all CSS subjects.
            </p>
        </div>
    </header>

    <!-- Creative Filter System -->
    <div class="sticky top-20 z-30 px-6 mb-16 animate-fade-in-up delay-300">
        <div class="max-w-6xl mx-auto">
            <!-- Filter Bar with Glassmorphism -->
            <div class="bg-white/90 backdrop-blur-xl rounded-3xl p-8 shadow-2xl shadow-indigo-200/50 border border-indigo-100/30">
                
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <!-- Subject Pills -->
                    <div>
                        <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-4 flex items-center gap-2">
                            <?php echo file_get_contents(get_template_directory() . '/assets/icons/subject.svg') ?: '<svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>'; ?>
                            Subject
                        </h3>
                        <div class="flex flex-wrap gap-2">
                            <?php
                            $current_subject_id = isset($_GET['subject_id']) ? intval($_GET['subject_id']) : 0;
                            $current_year = isset($_GET['y']) ? intval($_GET['y']) : 0;
                            $current_diff = isset($_GET['diff']) ? sanitize_text_field($_GET['diff']) : '';
                            $base_url = get_post_type_archive_link('mcq_set');
                            
                            $all_url = $base_url;
                            if ($current_year) $all_url = add_query_arg('y', $current_year, $all_url);
                            if ($current_diff) $all_url = add_query_arg('diff', $current_diff, $all_url);
                            
                            $all_active = !$current_subject_id ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-500/30' : 'bg-slate-100 text-slate-700 hover:bg-white hover:shadow-md';
                            echo '<a href="' . esc_url($all_url) . '" class="' . $all_active . ' px-4 py-2.5 rounded-xl font-bold text-xs transition-all tracking-wider uppercase">';
                            echo 'All</a>';
                            
                            $subjects = get_terms(['taxonomy' => 'subject', 'hide_empty' => false]);
                            foreach ($subjects as $subject) :
                                $link = add_query_arg('subject_id', $subject->term_id, $base_url);
                                if ($current_year) $link = add_query_arg('y', $current_year, $link);
                                if ($current_diff) $link = add_query_arg('diff', $current_diff, $link);
                                
                                $is_active = $current_subject_id == $subject->term_id;
                                $active_class = $is_active ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-500/30' : 'bg-slate-100 text-slate-700 hover:bg-white hover:shadow-md';
                                ?>
                                <a href="<?php echo esc_url($link); ?>" class="<?php echo $active_class; ?> px-4 py-2.5 rounded-xl font-bold text-xs transition-all tracking-wider uppercase">
                                    <?php echo esc_html($subject->name); ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-8">
                        <!-- Year Selector -->
                        <div>
                            <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-4 flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                Year
                            </h3>
                            <select onchange="window.location.href=this.value" class="w-full bg-slate-50 border-none rounded-xl px-4 py-3 font-bold text-xs text-slate-900 focus:ring-2 focus:ring-indigo-500/20">
                                <option value="<?php echo esc_url(remove_query_arg('y', $_SERVER['REQUEST_URI'])); ?>">All Years</option>
                                <?php
                                global $wpdb;
                                $years = $wpdb->get_col("SELECT DISTINCT meta_value FROM $wpdb->postmeta WHERE meta_key = '_mcq_year' AND meta_value != '' ORDER BY meta_value DESC");
                                foreach ($years as $year) :
                                    $year_url = add_query_arg('y', $year, $base_url);
                                    if ($current_subject_id) $year_url = add_query_arg('subject_id', $current_subject_id, $year_url);
                                    if ($current_diff) $year_url = add_query_arg('diff', $current_diff, $year_url);
                                    $selected = ($current_year == $year) ? 'selected' : '';
                                    echo '<option value="' . esc_url($year_url) . '" ' . $selected . '>' . $year . '</option>';
                                endforeach;
                                ?>
                            </select>
                        </div>

                        <!-- Difficulty Selector -->
                        <div>
                            <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-4 flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                                Level
                            </h3>
                            <div class="flex gap-2">
                                <?php
                                $difficulties = ['Easy', 'Medium', 'Hard'];
                                foreach ($difficulties as $diff) :
                                    $diff_url = add_query_arg('diff', $diff, $base_url);
                                    if ($current_subject_id) $diff_url = add_query_arg('subject_id', $current_subject_id, $diff_url);
                                    if ($current_year) $diff_url = add_query_arg('y', $current_year, $diff_url);
                                    
                                    $is_diff_active = $current_diff == $diff;
                                    $color_class = $is_diff_active ? 'bg-slate-900 text-white shadow-lg' : 'bg-slate-100 text-slate-500 hover:bg-white hover:shadow-md';
                                    ?>
                                    <a href="<?php echo esc_url($diff_url); ?>" class="<?php echo $color_class; ?> px-3 py-2.5 rounded-xl font-black text-[10px] uppercase tracking-widest transition-all">
                                        <?php echo $diff; ?>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php
            $args = [
                'post_type' => 'mcq_set',
                'posts_per_page' => 12,
                'paged' => get_query_var('paged') ? get_query_var('paged') : 1,
            ];

            if ($current_subject_id) {
                $args['tax_query'] = [['taxonomy' => 'subject', 'field' => 'term_id', 'terms' => $current_subject_id]];
            }

            $meta_query = [];
            if ($current_year) {
                $meta_query[] = ['key' => '_mcq_year', 'value' => $current_year, 'compare' => '='];
            }
            if ($current_diff) {
                $meta_query[] = ['key' => '_mcq_difficulty', 'value' => $current_diff, 'compare' => '='];
            }
            if (!empty($meta_query)) {
                $args['meta_query'] = $meta_query;
            }

            $query = new WP_Query($args);

            if ($query->have_posts()) :
                while ($query->have_posts()) : $query->the_post();
                    $year = get_post_meta(get_the_ID(), '_mcq_year', true);
                    $total = get_post_meta(get_the_ID(), '_mcq_total_questions', true);
                    $difficulty = get_post_meta(get_the_ID(), '_mcq_difficulty', true);
                    $subjects = get_the_terms(get_the_ID(), 'subject');
                    $subject_name = (!empty($subjects) && !is_wp_error($subjects)) ? $subjects[0]->name : 'General';
                    
                    $diff_color = 'bg-slate-100 text-slate-600';
                    if ($difficulty === 'Easy') $diff_color = 'bg-emerald-50 text-emerald-600';
                    elseif ($difficulty === 'Medium') $diff_color = 'bg-amber-50 text-amber-600';
                    elseif ($difficulty === 'Hard') $diff_color = 'bg-rose-50 text-rose-600';
            ?>
                <!-- MCQ Card -->
                <article class="bg-white rounded-[3rem] p-10 border border-slate-100 shadow-sm hover:shadow-2xl hover:shadow-indigo-500/10 hover:-translate-y-2 transition-all duration-500 group relative overflow-hidden flex flex-col">
                    <!-- Gradient Accent -->
                    <div class="absolute top-0 left-0 w-full h-1.5 bg-gradient-to-r from-indigo-600 to-violet-600 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    
                    <div class="flex justify-between items-start mb-10">
                        <div class="flex flex-col gap-2">
                            <span class="inline-flex items-center px-3 py-1.5 rounded-lg bg-indigo-50 text-indigo-600 text-[10px] font-black uppercase tracking-widest">
                                <?php echo $year ?: '2024'; ?> 
                            </span>
                            <span class="text-[10px] font-black text-slate-300 uppercase tracking-widest pl-1">CSS Exam Archive</span>
                        </div>
                        <div class="px-3 py-1.5 rounded-lg <?php echo $diff_color; ?> text-[10px] font-black uppercase tracking-widest">
                            <?php echo $difficulty ?: 'Medium'; ?>
                        </div>
                    </div>

                    <div class="flex-grow mb-12">
                        <h3 class="text-xs font-black text-indigo-400 uppercase tracking-widest mb-4"><?php echo esc_html($subject_name); ?></h3>
                        <h2 class="text-2xl font-black text-slate-900 leading-tight group-hover:text-indigo-600 transition-colors">
                            <?php the_title(); ?>
                        </h2>
                    </div>

                    <div class="flex items-center justify-between pt-8 border-t border-slate-50 mt-auto">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 rounded-full bg-slate-50 flex items-center justify-center text-slate-400">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            </div>
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest"><?php echo $total ?: '20'; ?> Questions</span>
                        </div>
                        <a href="<?php the_permalink(); ?>" class="px-6 py-3.5 bg-slate-900 text-white font-black text-[10px] uppercase tracking-widest rounded-2xl hover:bg-indigo-600 transition-all shadow-lg hover:shadow-indigo-500/20">
                            Practice Now
                        </a>
                    </div>
                </article>
                
            <?php 
                endwhile;
                wp_reset_postdata();
            else : ?>
                <div class="col-span-full py-40 text-center bg-white rounded-[4rem] border border-dashed border-slate-200">
                    <div class="w-20 h-20 bg-indigo-50 rounded-full flex items-center justify-center mx-auto mb-8 text-indigo-300">
                        <svg class="w-10 h-10" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" /></svg>
                    </div>
                    <h2 class="text-2xl font-bold text-slate-900 mb-4">No MCQ Sets Found</h2>
                    <p class="text-slate-500 max-w-sm mx-auto mb-6">We're building our question bank. Please check back later for practice sets in this category.</p>
                    <a href="<?php echo esc_url($base_url); ?>" class="inline-flex items-center gap-2 px-6 py-3 bg-indigo-600 text-white font-bold rounded-xl hover:bg-indigo-700 transition-colors">
                        Clear Filters
                    </a>
                </div>
            <?php endif; ?>
        </div>

        <!-- Pagination -->
        <div class="mt-20 flex justify-center pb-20">
            <?php
            echo paginate_links([
                'total' => $query->max_num_pages,
                'current' => max(1, get_query_var('paged')),
                'prev_text' => '<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>',
                'next_text' => '<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>',
                'type' => 'list',
                'class' => 'pagination-indigo'
            ]);
            ?>
        </div>
    </div>
</main>

<style>
    .pagination-indigo ul { display: flex; justify-content: center; gap: 0.5rem; }
    .pagination-indigo li a, .pagination-indigo li span { display: flex; align-items: center; justify-content: center; width: 3.5rem; height: 3.5rem; border-radius: 1.25rem; background: white; font-weight: 800; font-size: 0.875rem; color: #1e293b; border: 1px solid #f1f5f9; transition: all 0.3s; }
    .pagination-indigo li span.current { background: #4f46e5; color: white; border-color: #4f46e5; box-shadow: 0 10px 15px -3px rgba(79, 70, 229, 0.3); }
    .pagination-indigo li a:hover { background: #f5f3ff; color: #4338ca; border-color: #ddd6fe; }
    
    @keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
    .animate-fade-in-up { animation: fadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards; opacity: 0; }
    .delay-100 { animation-delay: 100ms; }
    .delay-200 { animation-delay: 200ms; }
    .delay-300 { animation-delay: 300ms; }
</style>

<?php get_footer(); ?>
