<?php get_header(); ?>

<main class="bg-slate-50 min-h-screen pb-24">
        
        <!-- Blended Hero Section -->
        <header class="pt-20 pb-12 text-center px-6">
            <div class="max-w-4xl mx-auto">
                <div class="inline-block px-4 py-1.5 rounded-full bg-emerald-100 text-emerald-700 font-bold text-[10px] uppercase tracking-widest mb-6 animate-fade-in-up">
                    Official Solutions Archive
                </div>
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-black text-slate-900 tracking-tight leading-[0.9] mb-6 animate-fade-in-up delay-100">
                    CSS Paper <span class="bg-gradient-to-r from-emerald-600 to-teal-600 bg-clip-text text-transparent">Solutions</span> Hub
                </h1>
                <p class="text-lg text-slate-600 max-w-2xl mx-auto font-medium leading-relaxed animate-fade-in-up delay-200">
                    Expert-crafted solutions and explanations for all CSS past papers. Prepared by subject specialists.
                </p>
            </div>
        </header>

        <!-- Creative Filter System -->
        <div class="sticky top-20 z-30 px-6 mb-16 animate-fade-in-up delay-300">
            <div class="max-w-6xl mx-auto">
                <!-- Filter Bar with Glassmorphism -->
                <div class="bg-white/90 backdrop-blur-xl rounded-3xl p-6 shadow-2xl shadow-emerald-200/50 border border-emerald-200/30">
                    
                    <!-- Subject Pills -->
                    <div class="mb-6 mt-6">
                        <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-4 flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
                            Filter by Subject
                        </h3>
                        <div class="flex flex-wrap gap-2">
                            <?php
                            $current_subject_id = isset($_GET['subject_id']) ? intval($_GET['subject_id']) : 0;
                            $base_url = get_post_type_archive_link('paper_solution');
                            $current_year = isset($_GET['y']) ? intval($_GET['y']) : 0;
                            
                            // All Subjects Pill
                            $all_url = $current_year ? add_query_arg('y', $current_year, $base_url) : $base_url;
                            $all_active = !$current_subject_id ? 'bg-emerald-600 text-white shadow-lg shadow-emerald-500/30' : 'bg-slate-100 text-slate-700 hover:bg-slate-200';
                            echo '<a href="' . esc_url($all_url) . '" class="' . $all_active . ' px-4 py-2.5 rounded-xl font-bold text-sm transition-all transform hover:scale-105 flex items-center gap-2">';
                            echo '<span>All Subjects</span>';
                            echo '</a>';
                            
                            // Subject Pills
                            $subjects = get_terms(['taxonomy' => 'subject', 'hide_empty' => false]);
                            foreach ($subjects as $subject) :
                                $link = add_query_arg('subject_id', $subject->term_id, $base_url);
                                if ($current_year) {
                                    $link = add_query_arg('y', $current_year, $link);
                                }
                                $is_active = $current_subject_id == $subject->term_id;
                                $active_class = $is_active ? 'bg-emerald-600 text-white shadow-lg shadow-emerald-500/30' : 'bg-slate-100 text-slate-700 hover:bg-slate-200';
                                ?>
                                <a href="<?php echo esc_url($link); ?>" class="<?php echo $active_class; ?> px-4 py-2.5 rounded-xl font-bold text-sm transition-all transform hover:scale-105">
                                    <span><?php echo esc_html($subject->name); ?></span>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Year Selector -->
                    <div>
                        <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-4 flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                            Filter by Year
                        </h3>
                        <div class="flex flex-wrap gap-2">
                            <?php
                            // Get years from solutions metadata
                            global $wpdb;
                            $all_years = $wpdb->get_col("SELECT DISTINCT meta_value FROM $wpdb->postmeta WHERE meta_key = '_solution_year' AND meta_value != '' ORDER BY meta_value DESC");
                            
                            if (empty($all_years)) {
                                $all_years = range(date('Y'), 2016);
                            }

                            // All Years Pill
                            $all_years_url = $current_subject_id ? add_query_arg('subject_id', $current_subject_id, $base_url) : $base_url;
                            $all_years_active = !$current_year ? 'bg-slate-900 text-white shadow-lg shadow-slate-900/30' : 'bg-slate-100 text-slate-700 hover:bg-slate-200';
                            echo '<a href="' . esc_url($all_years_url) . '" class="' . $all_years_active . ' px-4 py-2.5 rounded-xl font-bold text-sm transition-all transform hover:scale-105">';
                            echo 'All Years';
                            echo '</a>';
                            
                            foreach ($all_years as $year) :
                                $year_link = add_query_arg('y', $year, $base_url);
                                if ($current_subject_id) {
                                    $year_link = add_query_arg('subject_id', $current_subject_id, $year_link);
                                }
                                $is_year_active = $current_year == $year;
                                $year_active_class = $is_year_active ? 'bg-slate-900 text-white shadow-lg' : 'bg-slate-100 text-slate-700 hover:bg-slate-200';
                                ?>
                                <a href="<?php echo esc_url($year_link); ?>" class="<?php echo $year_active_class; ?> px-4 py-2.5 rounded-xl font-bold text-sm transition-all transform hover:scale-105">
                                    <?php echo esc_html($year); ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="max-w-[1440px] mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php
                $args = [
                    'post_type' => 'paper_solution',
                    'posts_per_page' => 12,
                    'paged' => get_query_var('paged') ? get_query_var('paged') : 1,
                ];

                if ($current_subject_id) {
                    $args['tax_query'] = [[
                        'taxonomy' => 'subject',
                        'field' => 'term_id',
                        'terms' => $current_subject_id
                    ]];
                }

                if ($current_year) {
                    $args['meta_query'] = [[
                        'key' => '_solution_year',
                        'value' => $current_year,
                        'compare' => '='
                    ]];
                }

                $query = new WP_Query($args);

                if ($query->have_posts()) :
                    while ($query->have_posts()) : $query->the_post();
                        $linked_paper_id = get_post_meta(get_the_ID(), '_solution_paper_id', true);
                        $linked_paper = $linked_paper_id ? get_post($linked_paper_id) : null;
                        $solution_year = get_post_meta(get_the_ID(), '_solution_year', true);
                        if (!$solution_year && $linked_paper_id) {
                            $solution_year = get_post_meta($linked_paper_id, '_pp_year', true);
                        }
                        $subjects = get_the_terms(get_the_ID(), 'subject');
                        $subject_name = (!empty($subjects) && !is_wp_error($subjects)) ? $subjects[0]->name : 'General';
                ?>
                    
                    <!-- Solution Card -->
                    <article class="bg-white rounded-[2.5rem] p-8 border border-slate-100 shadow-sm hover:shadow-2xl hover:shadow-emerald-500/10 hover:-translate-y-2 transition-all duration-300 group relative overflow-hidden">
                        <!-- Emerald Accent -->
                        <div class="absolute top-0 left-0 w-2 h-full bg-emerald-500 transform -translate-x-full group-hover:translate-x-0 transition-transform"></div>
                        
                        <div class="flex justify-between items-start mb-6">
                            <span class="inline-flex items-center px-3 py-1 rounded-lg bg-emerald-50 text-emerald-600 text-[10px] font-black uppercase tracking-widest">
                                <?php echo $solution_year ?: 'Official'; ?>
                            </span>
                            <div class="p-2 bg-emerald-600 rounded-xl">
                                <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            </div>
                        </div>

                        <div class="mb-8">
                            <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wide mb-2"><?php echo esc_html($subject_name); ?> Solutions</h3>
                            <h2 class="text-xl font-bold text-slate-900 leading-snug group-hover:text-emerald-600 transition-colors">
                                <?php the_title(); ?>
                            </h2>
                            <?php if ($linked_paper) : ?>
                                <p class="text-xs text-slate-400 mt-2 italic">Linked to: <?php echo esc_html($linked_paper->post_title); ?></p>
                            <?php endif; ?>
                        </div>

                        <div class="flex items-center gap-3">
                            <a href="<?php the_permalink(); ?>" class="flex-1 py-4 bg-emerald-600 text-white text-center font-bold rounded-2xl text-xs hover:bg-emerald-700 transition-colors shadow-lg shadow-emerald-600/20">
                                Read Solution
                            </a>
                            <?php if ($linked_paper_id) : ?>
                                <a href="<?php echo get_permalink($linked_paper_id); ?>" class="p-4 bg-slate-50 text-slate-400 rounded-2xl hover:bg-slate-900 hover:text-white transition-all" title="View Question Paper">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                </a>
                            <?php endif; ?>
                        </div>
                    </article>
                    
                <?php 
                    endwhile;
                    wp_reset_postdata();
                else : ?>
                    <div class="col-span-full py-40 text-center bg-white rounded-[4rem] border border-dashed border-slate-200">
                        <div class="w-20 h-20 bg-emerald-50 rounded-full flex items-center justify-center mx-auto mb-8 text-emerald-300">
                            <svg class="w-10 h-10" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" /></svg>
                        </div>
                        <h2 class="text-2xl font-bold text-slate-900 mb-4">No Solutions Found</h2>
                        <p class="text-slate-500 max-w-sm mx-auto mb-6">We're still uploading solutions for this category. Check back soon!</p>
                        <a href="<?php echo esc_url($base_url); ?>" class="inline-flex items-center gap-2 px-6 py-3 bg-emerald-600 text-white font-bold rounded-xl hover:bg-emerald-700 transition-colors">
                            Clear Filters
                        </a>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Pagination -->
            <div class="mt-16">
                <?php
                echo paginate_links([
                    'total' => $query->max_num_pages,
                    'current' => max(1, get_query_var('paged')),
                    'prev_text' => '<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>',
                    'next_text' => '<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>',
                    'type' => 'list',
                    'class' => 'pagination-emerald'
                ]);
                ?>
            </div>
        </div>
    </main>

    <style>
        .pagination-emerald ul { display: flex; justify-content: center; gap: 0.5rem; }
        .pagination-emerald li a, .pagination-emerald li span { display: flex; align-items: center; justify-content: center; width: 3rem; height: 3rem; border-radius: 1rem; background: white; font-weight: bold; font-size: 0.875rem; color: #1e293b; border: 1px solid #f1f5f9; transition: all 0.3s; }
        .pagination-emerald li span.current { background: #10b981; color: white; border-color: #10b981; box-shadow: 0 10px 15px -3px rgba(16, 185, 129, 0.3); }
        .pagination-emerald li a:hover { background: #ecfdf5; color: #047857; border-color: #a7f3d0; }
        
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        .animate-fade-in-up { animation: fadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards; opacity: 0; }
        .delay-100 { animation-delay: 100ms; }
        .delay-200 { animation-delay: 200ms; }
        .delay-300 { animation-delay: 300ms; }
    </style>

<?php get_footer(); ?>
