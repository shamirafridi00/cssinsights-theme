<?php get_header(); 
/**
 * Subject Hub Template - Epic 10 Story 3
 * A unified hub for Lessons, Past Papers, and Syllabus.
 */

$current_term = get_queried_object();
$subject_name = $current_term->name;
$subject_id = $current_term->term_id;

// Fetch Syllabus for this subject
$syllabus_query = new WP_Query([
    'post_type' => 'syllabus',
    'tax_query' => [[
        'taxonomy' => 'subject',
        'field'    => 'term_id',
        'terms'    => $subject_id,
    ]],
    'posts_per_page' => 1
]);

// Fetch Past Papers for this subject
$papers_query = new WP_Query([
    'post_type' => 'past_paper',
    'tax_query' => [[
        'taxonomy' => 'subject',
        'field'    => 'term_id',
        'terms'    => $subject_id,
    ]],
    'posts_per_page' => -1,
    'meta_key' => '_pp_year',
    'orderby' => 'meta_value_num',
    'order' => 'DESC'
]);

// Extract unique years for filtering
$available_years = [];
if ($papers_query->have_posts()) {
    foreach ($papers_query->posts as $p) {
        $y = get_post_meta($p->ID, '_pp_year', true);
        if ($y) $available_years[] = $y;
    }
    $available_years = array_unique($available_years);
    rsort($available_years);
}

// Fetch Lessons (standard query)
$lessons_query = new WP_Query([
    'post_type' => 'lesson',
    'tax_query' => [[
        'taxonomy' => 'subject',
        'field'    => 'term_id',
        'terms'    => $subject_id,
    ]],
    'posts_per_page' => -1,
    'meta_key' => 'chapter_number',
    'orderby' => 'meta_value_num',
    'order' => 'ASC'
]);

// Fetch MCQs for this subject
$mcqs_query = new WP_Query([
    'post_type' => 'mcq_set',
    'tax_query' => [[
        'taxonomy' => 'subject',
        'field'    => 'term_id',
        'terms'    => $subject_id,
    ]],
    'posts_per_page' => -1,
]);

$total_lessons = $lessons_query->post_count;
$total_papers = $papers_query->post_count;
$total_mcqs = $mcqs_query->post_count;
$has_syllabus = $syllabus_query->have_posts();

// Extract unique years and difficulties for MCQ filtering
$mcq_available_years = [];
$mcq_available_diffs = [];
if ($mcqs_query->have_posts()) {
    foreach ($mcqs_query->posts as $m) {
        $y = get_post_meta($m->ID, '_mcq_year', true);
        $d = get_post_meta($m->ID, '_mcq_difficulty', true);
        if ($y) $mcq_available_years[] = $y;
        if ($d) $mcq_available_diffs[] = $d;
    }
    $mcq_available_years = array_unique($mcq_available_years);
    rsort($mcq_available_years);
    $mcq_available_diffs = array_unique($mcq_available_diffs);
}
?>

<main id="subject-hub" class="bg-slate-50 min-h-screen pb-24 overflow-x-hidden">
    <!-- Premium Subject Hero -->
    <header class="relative pt-24 pb-32 overflow-hidden bg-white">
        <!-- Abstract Decorations -->
        <div class="absolute top-0 right-0 w-1/2 h-full bg-slate-50 skew-x-[-12deg] translate-x-1/4"></div>
        <div class="absolute -top-24 -left-24 w-96 h-96 bg-blue-100/30 rounded-full blur-[100px]"></div>
        
        <div class="max-w-[1440px] mx-auto px-6 relative z-10">
            <div class="max-w-4xl">
                <!-- Simple Breadcrumbs -->
                <nav class="flex items-center gap-2 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 mb-8 animate-fade-in">
                    <a href="<?php echo home_url(); ?>" class="hover:text-blue-600 transition-colors">Home</a>
                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                    <span class="text-blue-600">Subject Hub</span>
                </nav>

                <div class="flex items-center gap-4 mb-6 animate-slide-up">
                    <span class="px-4 py-1.5 rounded-xl bg-slate-900 text-white text-[10px] font-black uppercase tracking-[0.2em]">Academic Hub</span>
                    <div class="flex items-center gap-2 text-slate-400">
                        <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                        <span class="text-[10px] font-black uppercase tracking-widest leading-none"><?php echo esc_html($subject_name); ?></span>
                    </div>
                </div>

                <h1 class="text-5xl lg:text-8xl font-black text-slate-900 tracking-tighter leading-[0.85] mb-10 animate-slide-up" style="animation-delay: 100ms;">
                    <?php echo esc_html($subject_name); ?>
                </h1>

                <?php if (term_description()) : ?>
                    <div class="text-xl text-slate-500 leading-relaxed max-w-2xl font-medium mb-12 animate-slide-up" style="animation-delay: 200ms;">
                        <?php echo term_description(); ?>
                    </div>
                <?php endif; ?>

                <!-- Stats Bar -->
                <div class="flex flex-wrap gap-8 items-center animate-slide-up" style="animation-delay: 300ms;">
                    <div class="flex items-center gap-3">
                        <span class="text-4xl font-black text-slate-900 italic"><?php echo $total_lessons; ?></span>
                        <span class="text-[10px] font-black uppercase tracking-widest text-slate-400 leading-tight">Curated<br>Lessons</span>
                    </div>
                    <div class="w-px h-8 bg-slate-100 hidden sm:block"></div>
                    <div class="flex items-center gap-3">
                        <span class="text-4xl font-black text-slate-900 italic"><?php echo $total_papers; ?></span>
                        <span class="text-[10px] font-black uppercase tracking-widest text-slate-400 leading-tight">Past<br>Papers</span>
                    </div>
                    <div class="w-px h-8 bg-slate-100 hidden sm:block"></div>
                    <div class="flex items-center gap-3">
                        <span class="text-4xl font-black text-slate-900 italic"><?php echo $total_mcqs; ?></span>
                        <span class="text-[10px] font-black uppercase tracking-widest text-slate-400 leading-tight">Practice<br>MCQ Sets</span>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Sticky Tab Navigation -->
    <div class="sticky top-[72px] z-40 bg-white/80 backdrop-blur-xl border-b border-slate-100 shadow-sm">
        <div class="max-w-[1440px] mx-auto px-6">
            <nav class="flex gap-10 overflow-x-auto no-scrollbar" id="hub-tabs">
                <button data-tab="lessons" class="tab-trigger py-6 border-b-2 font-black text-xs uppercase tracking-[0.2em] transition-all whitespace-nowrap active border-blue-600 text-blue-600">
                    Academic Lessons
                </button>
                <button data-tab="syllabus" class="tab-trigger py-6 border-b-2 font-black text-xs uppercase tracking-[0.2em] transition-all whitespace-nowrap border-transparent text-slate-400 hover:text-slate-600">
                    Official Syllabus
                </button>
                <button data-tab="mcqs" class="tab-trigger py-6 border-b-2 font-black text-xs uppercase tracking-[0.2em] transition-all whitespace-nowrap border-transparent text-slate-400 hover:text-slate-600">
                    Practice MCQs
                </button>
            </nav>
        </div>
    </div>

    <!-- Tab Contents -->
    <div class="max-w-[1440px] mx-auto px-6 py-16">
        
        <!-- Tab: Lessons -->
        <div id="lessons-content" class="tab-pane active animate-fade-in">
            <?php if ($lessons_query->have_posts()) : ?>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <?php while ($lessons_query->have_posts()) : $lessons_query->the_post(); 
                        $chapter = get_post_meta(get_the_ID(), 'chapter_number', true);
                        $time = get_post_meta(get_the_ID(), 'estimated_reading_time', true);
                    ?>
                        <article class="group bg-white rounded-[2.5rem] p-8 border border-slate-100 shadow-sm hover:shadow-2xl hover:shadow-blue-500/10 hover:-translate-y-2 transition-all duration-300 relative overflow-hidden">
                            <div class="absolute top-0 right-0 w-24 h-24 bg-slate-50 rounded-bl-[3rem] -mr-4 -mt-4 group-hover:bg-blue-600 transition-colors duration-500 flex items-center justify-center pt-4 pl-4">
                                <span class="text-xl font-black text-slate-200 group-hover:text-white/30 transition-colors">
                                    <?php echo str_pad($chapter, 2, '0', STR_PAD_LEFT); ?>
                                </span>
                            </div>
                            
                            <div class="mb-10">
                                <span class="text-[10px] font-black text-blue-600 uppercase tracking-widest mb-4 block">Chapter <?php echo $chapter; ?></span>
                                <h3 class="text-2xl font-bold text-slate-900 group-hover:text-blue-600 transition-colors leading-tight min-h-[4rem]">
                                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                </h3>
                            </div>

                            <div class="flex items-center justify-between pt-6 border-t border-slate-50">
                                <div class="flex items-center gap-2 text-[10px] font-black text-slate-400 uppercase tracking-widest">
                                    <svg class="w-4 h-4 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                    <?php echo $time; ?> Mins
                                </div>
                                <a href="<?php the_permalink(); ?>" class="w-10 h-10 rounded-full bg-slate-50 flex items-center justify-center text-slate-300 group-hover:bg-blue-600 group-hover:text-white transition-all">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                                </a>
                            </div>
                        </article>
                    <?php endwhile; wp_reset_postdata(); ?>
                </div>
            <?php else : ?>
                <div class="py-40 text-center bg-white rounded-[4rem] border border-dashed border-slate-200">
                    <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-8 text-slate-300">
                        <svg class="w-10 h-10" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
                    </div>
                    <h2 class="text-2xl font-bold text-slate-900 mb-4">No Lessons Found</h2>
                    <p class="text-slate-500 max-w-sm mx-auto">We are currently curating expert lessons for <?php echo esc_html($subject_name); ?>. Stay tuned!</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Tab: Syllabus -->
        <div id="syllabus-content" class="tab-pane hidden animate-fade-in">
            <?php if ($has_syllabus) : while ($syllabus_query->have_posts()) : $syllabus_query->the_post(); ?>
                <div class="max-w-5xl mx-auto">
                    <article class="bg-white rounded-[3rem] p-8 md:p-16 border border-slate-100 shadow-2xl shadow-blue-900/5 relative overflow-hidden">
                        <!-- Decorative Header -->
                        <div class="absolute top-0 left-0 w-full h-2 bg-gradient-to-r from-blue-600 to-indigo-600"></div>
                        
                        <header class="mb-16">
                            <div class="inline-block px-4 py-2 rounded-xl bg-blue-50 text-blue-600 text-[10px] font-black uppercase tracking-widest mb-8">Official Syllabus</div>
                            <h2 class="text-4xl lg:text-6xl font-black text-slate-900 tracking-tight leading-tight mb-8">
                                <?php the_title(); ?>
                            </h2>
                        </header>

                        <div class="academic-content prose prose-lg prose-slate max-w-none">
                            <?php 
                            $content = get_the_content();
                            if (function_exists('cssi_smart_academic_formatter')) {
                                echo cssi_smart_academic_formatter($content);
                            } else {
                                the_content();
                            }
                            ?>
                        </div>

                        <footer class="mt-20 pt-12 border-t border-slate-50 flex flex-wrap gap-6 items-center justify-between">
                            <p class="text-slate-400 font-medium italic">Source: Federal Public Service Commission (FPSC)</p>
                            <div class="flex gap-4">
                                <a href="<?php the_permalink(); ?>" class="px-8 py-4 bg-slate-900 text-white font-bold rounded-2xl hover:bg-blue-600 transition-all flex items-center gap-3">
                                    Full Page View
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                                </a>
                                <button onclick="window.print()" class="px-8 py-4 bg-slate-100 text-slate-600 font-bold rounded-2xl hover:bg-slate-200 transition-all flex items-center gap-3">
                                    Print Syllabus
                                </button>
                            </div>
                        </footer>
                    </article>
                </div>
            <?php endwhile; wp_reset_postdata(); else : ?>
                <div class="py-40 text-center bg-white rounded-[4rem] border border-dashed border-slate-200">
                    <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-8 text-slate-300">
                        <svg class="w-10 h-10" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                    </div>
                    <h3 class="text-2xl font-bold text-slate-900 mb-4 tracking-tight">Official Syllabus Pending</h3>
                    <p class="text-slate-500 max-w-md mx-auto leading-relaxed italic">
                        The official course outline for <?php echo esc_html($subject_name); ?> has not been added to the hub yet. We are working on it!
                    </p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Tab: Papers -->
        <div id="papers-content" class="tab-pane hidden animate-fade-in">
            <!-- Paper Filtering logic truncated for brevity (no changes here) -->
            <?php /* Original Paper filtering logic continues below */ ?>
            <div class="mb-12 flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-black text-slate-400 uppercase tracking-widest mb-2">Examination Archive</h3>
                    <p class="text-slate-500 text-sm">Browse past papers from all available sessions.</p>
                </div>
                
                <?php if (!empty($available_years)) : ?>
                <div class="relative group">
                    <select id="paper-year-select" class="appearance-none bg-white border border-slate-100 rounded-2xl px-8 py-4 pr-12 font-black text-xs uppercase tracking-widest text-slate-900 shadow-sm hover:shadow-xl hover:border-blue-100 transition-all cursor-pointer focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                        <option value="all">All Examination Years</option>
                        <?php foreach ($available_years as $year) : ?>
                            <option value="<?php echo $year; ?>">Year <?php echo $year; ?></option>
                        <?php endforeach; ?>
                    </select>
                    <div class="absolute right-5 top-1/2 -translate-y-1/2 pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 9l-7 7-7-7" /></svg>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            <div class="space-y-4" id="papers-list">
                <?php if ($papers_query->have_posts()) : while ($papers_query->have_posts()) : $papers_query->the_post(); 
                    $year = get_post_meta(get_the_ID(), '_pp_year', true);
                    
                    // Check for solution in new CPT
                    $solution_query = get_posts([
                        'post_type' => 'paper_solution',
                        'meta_key' => '_solution_paper_id',
                        'meta_value' => get_the_ID(),
                        'posts_per_page' => 1,
                        'fields' => 'ids'
                    ]);
                    $solution_id = !empty($solution_query) ? $solution_query[0] : null;
                ?>
                    <article class="paper-card group bg-white rounded-[2rem] p-6 border border-slate-50 shadow-sm hover:shadow-xl hover:shadow-blue-500/5 hover:border-blue-100 transition-all duration-300 flex flex-wrap items-center gap-6" data-year="<?php echo $year; ?>">
                        <!-- Year Badge -->
                        <div class="w-20 h-20 rounded-2xl bg-slate-900 text-white flex flex-col items-center justify-center group-hover:bg-blue-600 transition-colors duration-500 flex-shrink-0">
                            <span class="text-[10px] font-black uppercase tracking-widest opacity-50">Year</span>
                            <span class="text-xl font-black"><?php echo $year ?: 'N/A'; ?></span>
                        </div>

                        <!-- Info -->
                        <div class="flex-grow">
                            <div class="flex items-center gap-3 mb-2">
                                <span class="text-[10px] font-black text-slate-300 uppercase tracking-widest">FPSC Competitive Exam</span>
                                <?php if ($solution_id) : ?>
                                    <span class="flex items-center gap-1 px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-600 text-[9px] font-black uppercase tracking-widest">
                                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                        Solved
                                    </span>
                                <?php endif; ?>
                            </div>
                            <h3 class="text-xl font-bold text-slate-900 group-hover:text-blue-600 transition-colors">
                                <?php the_title(); ?>
                            </h3>
                        </div>

                        <!-- Actions -->
                        <div class="flex items-center gap-3 w-full sm:w-auto">
                            <?php if ($solution_id) : ?>
                                <a href="<?php echo get_permalink($solution_id); ?>" class="flex-grow sm:flex-initial flex items-center justify-center gap-2 px-6 py-3.5 bg-emerald-600 text-white rounded-xl font-black text-[10px] uppercase tracking-widest hover:bg-emerald-700 transition-all shadow-lg shadow-emerald-600/10">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                    View Solution
                                </a>
                            <?php endif; ?>
                            <a href="<?php the_permalink(); ?>" class="flex-grow sm:flex-initial flex items-center justify-center gap-2 px-6 py-3.5 bg-slate-900 text-white rounded-xl font-black text-[10px] uppercase tracking-widest hover:bg-blue-600 transition-all shadow-lg hover:shadow-blue-500/20">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                View Paper
                            </a>
                        </div>
                    </article>
                <?php endwhile; wp_reset_postdata(); else : ?>
                    <div class="py-40 text-center bg-white rounded-[4rem] border border-dashed border-slate-200">
                        <p class="text-slate-400 italic">No past papers archived for <?php echo esc_html($subject_name); ?> yet.</p>
                    </div>
                <?php endif; ?>

                <div id="no-papers-found" class="hidden py-40 text-center bg-white rounded-[4rem] border border-dashed border-slate-200 animate-fade-in">
                    <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-8 text-slate-300">
                        <svg class="w-10 h-10" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" /></svg>
                    </div>
                    <h2 class="text-2xl font-bold text-slate-900 mb-4">No Papers for this Year</h2>
                    <p class="text-slate-500 max-w-sm mx-auto">We couldn't find any papers matching the selected year. Please try another year.</p>
                </div>
            </div>
        </div>

        <!-- Tab: MCQs -->
        <div id="mcqs-content" class="tab-pane hidden animate-fade-in">
            <!-- Filter Bar for MCQs -->
            <div class="mb-12 flex flex-wrap items-center justify-between gap-6">
                <div>
                    <h3 class="text-sm font-black text-indigo-400 uppercase tracking-widest mb-2">Practice Question Bank</h3>
                    <p class="text-slate-500 text-sm">Targeted objective questions for <?php echo esc_html($subject_name); ?>.</p>
                </div>

                <div class="flex items-center gap-4">
                    <!-- Year Filter -->
                    <?php if (!empty($mcq_available_years)) : ?>
                    <div class="relative group">
                        <select id="mcq-year-select" class="appearance-none bg-white border border-slate-100 rounded-2xl px-6 py-3.5 pr-10 font-black text-[10px] uppercase tracking-widest text-slate-900 shadow-sm hover:shadow-xl transition-all cursor-pointer focus:outline-none">
                            <option value="all">All Years</option>
                            <?php foreach ($mcq_available_years as $y) : ?>
                                <option value="<?php echo $y; ?>">Year <?php echo $y; ?></option>
                            <?php endforeach; ?>
                        </select>
                        <div class="absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none text-slate-300">
                            <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 9l-7 7-7-7" /></svg>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Difficulty Filter -->
                    <?php if (!empty($mcq_available_diffs)) : ?>
                    <div class="relative group">
                        <select id="mcq-diff-select" class="appearance-none bg-white border border-slate-100 rounded-2xl px-6 py-3.5 pr-10 font-black text-[10px] uppercase tracking-widest text-slate-900 shadow-sm hover:shadow-xl transition-all cursor-pointer focus:outline-none">
                            <option value="all">All Levels</option>
                            <?php foreach ($mcq_available_diffs as $d) : ?>
                                <option value="<?php echo $d; ?>"><?php echo $d; ?> Level</option>
                            <?php endforeach; ?>
                        </select>
                        <div class="absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none text-slate-300">
                            <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 9l-7 7-7-7" /></svg>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <?php if ($mcqs_query->have_posts()) : ?>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8" id="mcqs-list">
                    <?php while ($mcqs_query->have_posts()) : $mcqs_query->the_post(); 
                        $m_year = get_post_meta(get_the_ID(), '_mcq_year', true);
                        $m_total = get_post_meta(get_the_ID(), '_mcq_total_questions', true);
                        $m_diff = get_post_meta(get_the_ID(), '_mcq_difficulty', true);
                        
                        $m_diff_color = 'bg-slate-100 text-slate-600';
                        if ($m_diff === 'Easy') $m_diff_color = 'bg-emerald-50 text-emerald-600';
                        elseif ($m_diff === 'Medium') $m_diff_color = 'bg-amber-50 text-amber-600';
                        elseif ($m_diff === 'Hard') $m_diff_color = 'bg-rose-50 text-rose-600';
                    ?>
                        <article class="mcq-set-card bg-white rounded-[2.5rem] p-8 border border-slate-100 shadow-sm hover:shadow-2xl hover:shadow-indigo-500/10 hover:-translate-y-2 transition-all duration-300 group flex flex-col" 
                                 data-year="<?php echo $m_year; ?>" data-diff="<?php echo $m_diff; ?>">
                            <div class="flex justify-between items-start mb-8">
                                <span class="px-2.5 py-1 rounded-md bg-indigo-50 text-indigo-600 text-[9px] font-black uppercase tracking-widest">
                                    <?php echo $m_year ?: '2024'; ?>
                                </span>
                                <span class="px-2.5 py-1 rounded-md <?php echo $m_diff_color; ?> text-[9px] font-black uppercase tracking-widest">
                                    <?php echo $m_diff ?: 'Medium'; ?>
                                </span>
                            </div>

                            <div class="flex-grow mb-8">
                                <h3 class="text-xl font-bold text-slate-900 group-hover:text-indigo-600 transition-colors leading-tight">
                                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                </h3>
                            </div>

                            <div class="flex items-center justify-between pt-6 border-t border-slate-50 mt-auto">
                                <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest"><?php echo $m_total ?: '20'; ?> MCQs</span>
                                <a href="<?php the_permalink(); ?>" class="w-10 h-10 rounded-full bg-slate-50 flex items-center justify-center text-slate-300 group-hover:bg-indigo-600 group-hover:text-white transition-all">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                                </a>
                            </div>
                        </article>
                    <?php endwhile; wp_reset_postdata(); ?>
                </div>

                <div id="no-mcqs-found" class="hidden py-40 text-center bg-white rounded-[4rem] border border-dashed border-slate-200 animate-fade-in">
                    <div class="w-20 h-20 bg-indigo-50 rounded-full flex items-center justify-center mx-auto mb-8 text-indigo-300">
                        <svg class="w-10 h-10" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                    </div>
                    <h2 class="text-2xl font-bold text-slate-900 mb-4 tracking-tight">No Practice Sets Found</h2>
                    <p class="text-slate-500 max-w-sm mx-auto">No MCQs match your current filter selection. Try a different combinations.</p>
                </div>
            <?php else : ?>
                <div class="py-40 text-center bg-white rounded-[4rem] border border-dashed border-slate-200">
                    <p class="text-slate-400 italic">No practice MCQ sets available for <?php echo esc_html($subject_name); ?> yet.</p>
                </div>
            <?php endif; ?>
        </div>

    </div>
</main>

<style>
    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    
    .tab-pane { display: none; }
    .tab-pane.active { display: block; }
    
    @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
    @keyframes slideUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
    
    .animate-fade-in { animation: fadeIn 0.6s ease-out forwards; }
    .animate-slide-up { animation: slideUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards; opacity: 0; }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const hub = document.getElementById('subject-hub');
    const tabTriggers = hub.querySelectorAll('.tab-trigger');
    const tabPanes = hub.querySelectorAll('.tab-pane');
    
    // 1. Tab Switching Logic
    function switchTab(tabId, updateHash = true) {
        tabTriggers.forEach(t => {
            if (t.dataset.tab === tabId) {
                t.classList.add('active', 'border-blue-600', 'text-blue-600');
                t.classList.remove('border-transparent', 'text-slate-400');
            } else {
                t.classList.remove('active', 'border-blue-600', 'text-blue-600');
                t.classList.add('border-transparent', 'text-slate-400');
            }
        });
        
        tabPanes.forEach(p => {
            if (p.id === tabId + '-content') {
                p.classList.add('active');
                p.classList.remove('hidden');
            } else {
                p.classList.remove('active');
                p.classList.add('hidden');
            }
        });

        if (updateHash) {
            window.location.hash = tabId;
        }
    }

    tabTriggers.forEach(trigger => {
        trigger.addEventListener('click', () => switchTab(trigger.dataset.tab));
    });

    // 2. Handle URL Hash on Load
    const initialHash = window.location.hash.substring(1);
    const validTabs = ['lessons', 'syllabus', 'papers', 'mcqs'];
    if (validTabs.includes(initialHash)) {
        switchTab(initialHash, false);
    }

    // 3. Past Papers Filtering (Dropdown)
    const yearSelect = hub.querySelector('#paper-year-select');
    const paperCards = hub.querySelectorAll('.paper-card');
    const noResults = hub.querySelector('#no-papers-found');
    
    if (yearSelect) {
        yearSelect.addEventListener('change', () => {
            const year = yearSelect.value;
            let foundCount = 0;
            
            paperCards.forEach(card => {
                if (year === 'all' || card.dataset.year === year) {
                    card.style.display = 'flex';
                    foundCount++;
                } else {
                    card.style.display = 'none';
                }
            });

            // Toggle No Results State
            if (foundCount === 0) {
                noResults.classList.remove('hidden');
            } else {
                noResults.classList.add('hidden');
            }
        });
    }

    // 4. MCQs Filtering (Year and Difficulty)
    const mcqYearSelect = hub.querySelector('#mcq-year-select');
    const mcqDiffSelect = hub.querySelector('#mcq-diff-select');
    const mcqCards = hub.querySelectorAll('.mcq-set-card');
    const noMcqs = hub.querySelector('#no-mcqs-found');

    function filterMcqs() {
        const year = mcqYearSelect ? mcqYearSelect.value : 'all';
        const diff = mcqDiffSelect ? mcqDiffSelect.value : 'all';
        let foundCount = 0;

        mcqCards.forEach(card => {
            const cardYear = card.dataset.year;
            const cardDiff = card.dataset.diff;
            const yearMatch = (year === 'all' || cardYear === year);
            const diffMatch = (diff === 'all' || cardDiff === diff);

            if (yearMatch && diffMatch) {
                card.style.display = 'flex';
                foundCount++;
            } else {
                card.style.display = 'none';
            }
        });

        if (noMcqs) {
            if (foundCount === 0) noMcqs.classList.remove('hidden');
            else noMcqs.classList.add('hidden');
        }
    }

    if (mcqYearSelect) mcqYearSelect.addEventListener('change', filterMcqs);
    if (mcqDiffSelect) mcqDiffSelect.addEventListener('change', filterMcqs);
});
</script>

<?php get_footer(); ?>
