<?php get_header(); 
// Subject Hub Template V2.1
$current_term = get_queried_object();
$subject_name = $current_term->name;
$lesson_count = $current_term->count;

// Fetch Syllabus for this subject
$syllabus_query = new WP_Query([
    'post_type' => 'syllabus',
    'tax_query' => [[
        'taxonomy' => 'subject',
        'field'    => 'term_id',
        'terms'    => $current_term->term_id,
    ]],
    'posts_per_page' => 1
]);

// Fetch Past Papers for this subject
$papers_query = new WP_Query([
    'post_type' => 'past_paper',
    'tax_query' => [[
        'taxonomy' => 'subject',
        'field'    => 'term_id',
        'terms'    => $current_term->term_id,
    ]],
    'posts_per_page' => -1,
    'meta_key' => '_pp_year',
    'orderby' => 'meta_value_num',
    'order' => 'DESC'
]);
?>

<main id="subject-hub" class="site-main bg-gray-50/50 min-h-screen pb-24" v-cloak>
    <!-- Premium Archive Header -->
    <header class="bg-white border-b border-gray-100 pt-16 pb-20 relative overflow-hidden">
        <!-- Decoration -->
        <div class="absolute top-0 right-0 w-1/3 h-full bg-blue-50/30 skew-x-[-15deg] translate-x-1/2"></div>
        
        <div class="max-w-[1440px] mx-auto px-6 relative z-10">
            <div class="max-w-4xl">
                <?php cssi_breadcrumbs(); ?>

                <div class="flex items-center gap-4 mb-6">
                    <span class="px-4 py-1.5 rounded-xl bg-blue-600 text-white text-[10px] font-black uppercase tracking-[0.2em] shadow-lg shadow-blue-500/20">Subject Hub</span>
                    <span class="text-slate-400 text-xs font-bold uppercase tracking-widest"><?php echo esc_html($subject_name); ?></span>
                </div>

                <h1 class="text-5xl lg:text-7xl font-black text-slate-900 tracking-tighter leading-none mb-8">
                    <?php echo esc_html($subject_name); ?>
                </h1>
                
                <?php if (term_description()) : ?>
                    <div class="mt-8 text-xl text-slate-500 leading-relaxed max-w-3xl font-medium">
                        <?php echo term_description(); ?>
                    </div>
                <?php endif; ?>

                <!-- Tab Navigation -->
                <nav class="flex gap-8 mt-16 border-b border-slate-100">
                    <button @click="activeTab = 'lessons'" 
                            :class="activeTab === 'lessons' ? 'text-blue-600 border-blue-600' : 'text-slate-400 border-transparent hover:text-slate-600'"
                            class="pb-4 border-b-2 font-bold text-sm uppercase tracking-widest transition-all">
                        Lessons (<?php echo $lesson_count; ?>)
                    </button>
                    <button @click="activeTab = 'syllabus'" 
                            :class="activeTab === 'syllabus' ? 'text-blue-600 border-blue-600' : 'text-slate-400 border-transparent hover:text-slate-600'"
                            class="pb-4 border-b-2 font-bold text-sm uppercase tracking-widest transition-all">
                        Official Syllabus
                    </button>
                    <button @click="activeTab = 'papers'" 
                            :class="activeTab === 'papers' ? 'text-blue-600 border-blue-600' : 'text-slate-400 border-transparent hover:text-slate-600'"
                            class="pb-4 border-b-2 font-bold text-sm uppercase tracking-widest transition-all">
                        Past Papers (<?php echo $papers_query->post_count; ?>)
                    </button>
                </nav>
            </div>
        </div>
    </header>

    <div class="max-w-[1440px] mx-auto px-6 mt-12" id="subject-tabs-app">
        
        <!-- Tab: Lessons -->
        <div v-show="activeTab === 'lessons'" class="animate-in fade-in slide-in-from-bottom-4 duration-700">
            <div class="max-w-4xl">
                <?php if (have_posts()) : ?>
                    <div class="grid grid-cols-1 gap-6">
                        <?php while (have_posts()) : the_post(); 
                            $chapter = get_post_meta(get_the_ID(), 'chapter_number', true);
                            $time = get_post_meta(get_the_ID(), 'estimated_reading_time', true);
                        ?>
                            <article class="group relative bg-white border border-slate-100 rounded-3xl p-8 transition-all duration-300 hover:shadow-2xl hover:shadow-blue-900/5 hover:border-blue-100">
                                <a href="<?php the_permalink(); ?>" class="absolute inset-0 z-10"></a>
                                <div class="flex items-center gap-8">
                                    <div class="flex-shrink-0 w-14 h-14 rounded-2xl bg-slate-50 border border-slate-100 flex items-center justify-center text-slate-300 font-black text-lg group-hover:bg-blue-600 group-hover:text-white transition-all duration-500">
                                        <?php echo str_pad($chapter, 2, '0', STR_PAD_LEFT); ?>
                                    </div>
                                    <div class="flex-grow">
                                        <h3 class="text-2xl font-bold text-slate-800 mb-2 group-hover:text-blue-600 transition-colors">
                                            <?php the_title(); ?>
                                        </h3>
                                        <div class="flex items-center gap-4 text-xs font-bold uppercase tracking-widest text-slate-400">
                                            <span class="flex items-center gap-1.5"><svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg> <?php echo $time; ?> MINS</span>
                                            <span>&middot;</span>
                                            <span><?php echo get_the_modified_date('M Y'); ?></span>
                                        </div>
                                    </div>
                                    <div class="hidden sm:block">
                                        <div class="w-10 h-10 rounded-full border border-slate-100 flex items-center justify-center text-slate-300 group-hover:text-blue-600 group-hover:border-blue-100 transition-all">
                                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                                        </div>
                                    </div>
                                </div>
                            </article>
                        <?php endwhile; ?>
                    </div>
                <?php else : ?>
                    <div class="py-20 text-center bg-white rounded-[3rem] border border-dashed border-slate-200">
                        <p class="text-slate-400 italic">No academic lessons added yet.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Tab: Syllabus -->
        <div v-show="activeTab === 'syllabus'" class="animate-in fade-in slide-in-from-bottom-4 duration-700">
            <div class="max-w-5xl">
                <?php 
                if ($syllabus_query->have_posts()) : while ($syllabus_query->have_posts()) : $syllabus_query->the_post(); 
                    $categories = get_the_terms(get_the_ID(), 'subject_category');
                    $primary_category = (!empty($categories) && !is_wp_error($categories)) ? $categories[0] : null;
                ?>
                    <div class="bg-white p-8 lg:p-16 rounded-[3rem] border border-slate-100 shadow-2xl shadow-blue-900/5 relative overflow-hidden">
                        <!-- Decorative background -->
                        <div class="absolute top-0 right-0 w-64 h-64 bg-blue-50/50 rounded-full blur-3xl -mr-32 -mt-32"></div>
                        
                        <div class="relative z-10">
                            <div class="mb-10 flex flex-wrap items-center gap-4">
                                <?php if ($primary_category) : ?>
                                    <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-blue-600 text-white text-[10px] font-black uppercase tracking-[0.2em] shadow-lg shadow-blue-500/20">
                                        <?php echo esc_html($primary_category->name); ?>
                                    </span>
                                <?php endif; ?>
                                <span class="text-xs font-bold text-slate-400 uppercase tracking-widest">
                                    Official Course Outline
                                </span>
                            </div>

                            <h2 class="text-3xl lg:text-5xl font-black text-slate-900 tracking-tight leading-tight mb-8">
                                <?php the_title(); ?>
                            </h2>
                            
                            <div class="academic-content prose prose-lg max-w-none mb-12">
                                <?php 
                                // The content will be automatically formatted by the 'the_content' filter (priority 9)
                                the_content(); 
                                ?>
                            </div>
                            
                            <div class="pt-10 border-t border-slate-50 flex flex-wrap gap-4">
                                <a href="<?php the_permalink(); ?>" class="inline-flex items-center gap-2 px-8 py-4 bg-slate-900 text-white rounded-2xl hover:bg-blue-600 transition-all duration-300 font-bold group shadow-xl shadow-slate-900/10">
                                    View Full Syllabus Page
                                    <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                                </a>
                                <button onclick="window.print()" class="inline-flex items-center gap-2 px-8 py-4 bg-white border border-slate-200 text-slate-600 rounded-2xl hover:bg-slate-50 transition-all font-bold">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" /></svg>
                                    Print Syllabus
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endwhile; wp_reset_postdata(); else : ?>
                    <div class="py-24 text-center bg-white rounded-[3rem] border-2 border-dashed border-slate-100">
                        <div class="w-24 h-24 bg-blue-50/50 rounded-full flex items-center justify-center mx-auto mb-8 text-blue-200">
                            <svg class="w-12 h-12" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                        </div>
                        <h3 class="text-2xl font-bold text-slate-800 mb-4 tracking-tight">Official Syllabus Pending</h3>
                        <p class="text-slate-500 max-w-md mx-auto leading-relaxed">
                            The official examination syllabus for <?php echo esc_html($subject_name); ?> has not been published to this hub yet. Check back soon for the complete course outline.
                        </p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Tab: Papers -->
        <div v-show="activeTab === 'papers'" class="animate-in fade-in slide-in-from-bottom-4 duration-700">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php if ($papers_query->have_posts()) : while ($papers_query->have_posts()) : $papers_query->the_post(); 
                    $paper_year = get_post_meta(get_the_ID(), '_pp_year', true);
                ?>
                    <a href="<?php the_permalink(); ?>" class="group block bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm hover:shadow-2xl hover:shadow-blue-900/5 hover:-translate-y-2 transition-all duration-500">
                        <div class="flex flex-col h-full">
                            <div class="mb-6 flex justify-between items-start">
                                <div class="w-14 h-14 rounded-2xl bg-slate-900 text-white flex items-center justify-center font-black text-sm group-hover:bg-blue-600 transition-colors">
                                    <?php echo $paper_year ?: 'N/A'; ?>
                                </div>
                                <span class="px-3 py-1 rounded-lg bg-blue-50 text-blue-600 text-[10px] font-black uppercase tracking-widest">Archive</span>
                            </div>
                            <h3 class="text-xl font-bold text-slate-900 mb-4 group-hover:text-blue-600 transition-colors">
                                <?php the_title(); ?>
                            </h3>
                            <div class="mt-auto pt-6 border-t border-slate-50 flex items-center justify-between">
                                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-[0.2em]">FPSC Exam Paper</span>
                                <svg class="w-5 h-5 text-blue-600 opacity-0 group-hover:opacity-100 transition-opacity" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                            </div>
                        </div>
                    </a>
                <?php endwhile; wp_reset_postdata(); else : ?>
                    <div class="col-span-full py-20 text-center bg-white rounded-[3rem] border border-dashed border-slate-200">
                         <p class="text-slate-400 italic">No past papers archived for <?php echo $subject_name; ?> yet.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

    </div>
</main>

<script>
    (function() {
        const { createApp, ref } = Vue;
        createApp({
            setup() {
                const activeTab = ref('lessons');
                return { activeTab };
            }
        }).mount('#subject-hub');
    })();
</script>

<?php get_footer(); ?>
