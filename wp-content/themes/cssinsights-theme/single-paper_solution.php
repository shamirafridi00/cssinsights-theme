<?php get_header(); ?>

<?php while (have_posts()) : the_post(); 
    $paper_id = get_post_meta(get_the_ID(), '_solution_paper_id', true);
    $paper = $paper_id ? get_post($paper_id) : null;
    $subjects = get_the_terms(get_the_ID(), 'subject');
    $primary_subject = (!empty($subjects) && !is_wp_error($subjects)) ? $subjects[0] : null;
?>
    <main class="bg-slate-50 min-h-screen py-12 lg:py-16">
        <div class="max-w-[1440px] mx-auto px-6">
            
            <!-- Breadcrumbs -->
            <nav class="flex items-center text-[11px] font-bold text-slate-400 uppercase tracking-widest mb-8 space-x-2 animate-fade-in">
                <a href="<?php echo home_url(); ?>" class="hover:text-emerald-600 transition-colors">Home</a>
                <svg class="w-3 h-3 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                <a href="<?php echo home_url('/past-papers'); ?>" class="hover:text-emerald-600 transition-colors">Past Papers</a>
                <svg class="w-3 h-3 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                <?php if ($paper) : ?>
                    <a href="<?php echo get_permalink($paper->ID); ?>" class="hover:text-emerald-600 transition-colors"><?php echo esc_html($paper->post_title); ?></a>
                    <svg class="w-3 h-3 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                <?php endif; ?>
                <span class="text-emerald-700">Official Solution</span>
            </nav>
            
            <header class="max-w-4xl mb-16 animate-slide-up">
                <div class="flex items-center gap-3 mb-8">
                    <span class="px-4 py-2 rounded-lg bg-emerald-600 text-white text-xs font-black uppercase tracking-widest">Official Solution</span>
                    <?php if ($paper) : 
                        $paper_year = get_post_meta($paper->ID, '_pp_year', true);
                        if ($paper_year) : ?>
                        <span class="px-4 py-2 rounded-lg bg-slate-900 text-white text-xs font-black uppercase tracking-widest">Year <?php echo esc_html($paper_year); ?></span>
                    <?php endif; endif; ?>
                </div>

                <h1 class="text-3xl lg:text-4xl font-black text-slate-900 tracking-tight leading-tight mb-8">
                    Solution for <span class="text-emerald-600"><?php echo $paper ? esc_html($paper->post_title) : get_the_title(); ?></span>
                </h1>
                
                <?php if ($primary_subject) : ?>
                    <div class="flex items-center gap-3">
                        <span class="inline-flex items-center px-4 py-2 rounded-xl text-sm font-bold bg-white text-emerald-700 border border-emerald-100 shadow-sm">
                            <svg class="w-4 h-4 mr-2 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
                            <?php echo esc_html($primary_subject->name); ?>
                        </span>
                    </div>
                <?php endif; ?>
            </header>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
                <!-- Main Content Area -->
                <div class="lg:col-span-8 animate-slide-up" style="animation-delay: 100ms;">
                    <article class="bg-white rounded-[3rem] p-8 md:p-16 border border-slate-100 shadow-[20px_20px_60px_rgba(0,0,0,0.02)] print:p-0 print:border-none print:shadow-none overflow-hidden relative">
                        <!-- Emerald Accent -->
                        <div class="absolute top-0 left-0 w-full h-2 bg-emerald-600"></div>
                        
                        <div class="academic-content prose prose-emerald max-w-none">
                            <?php 
                            $content = get_the_content();
                            if (function_exists('cssi_smart_academic_formatter')) {
                                echo cssi_smart_academic_formatter($content);
                            } else {
                                the_content();
                            }
                            ?>
                        </div>
                    </article>

                    <!-- Back Button at Bottom -->
                    <?php if ($paper) : ?>
                    <div class="mt-12 flex justify-center">
                        <a href="<?php echo get_permalink($paper->ID); ?>" class="group flex items-center gap-3 px-8 py-4 bg-slate-900 text-white font-bold rounded-2xl hover:bg-emerald-600 transition-all shadow-xl">
                            <svg class="w-5 h-5 group-hover:-translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                            Back to Exam Paper
                        </a>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Sidebar -->
                <aside class="lg:col-span-4 space-y-8 animate-slide-up" style="animation-delay: 200ms;">
                    
                    <!-- Linked Paper Card -->
                    <?php if ($paper) : ?>
                    <div class="bg-white rounded-[2.5rem] p-8 border border-slate-100 shadow-xl shadow-slate-200/50">
                        <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-6">Linked Exam Paper</h3>
                        <h4 class="text-lg font-bold text-slate-900 mb-4"><?php echo esc_html($paper->post_title); ?></h4>
                        <div class="flex items-center gap-4 text-sm text-slate-500 mb-8">
                            <span class="flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                <?php echo $paper_year ? esc_html($paper_year) : 'Official'; ?>
                            </span>
                        </div>
                        <a href="<?php echo get_permalink($paper->ID); ?>" class="block w-full py-4 bg-slate-50 text-slate-700 font-bold rounded-2xl text-center hover:bg-emerald-50 hover:text-emerald-700 transition-all border border-transparent hover:border-emerald-100">
                            View Question Paper
                        </a>
                    </div>
                    <?php endif; ?>

                    <!-- Print Card -->
                    <div class="bg-emerald-600 rounded-[2.5rem] p-8 text-white relative overflow-hidden shadow-2xl shadow-emerald-900/20 group">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-white rounded-full blur-[60px] opacity-20 -mr-16 -mt-16 group-hover:opacity-40 transition-opacity"></div>
                        
                        <div class="relative z-10">
                            <h3 class="text-xl font-bold mb-4">Print Solution</h3>
                            <p class="text-emerald-100 text-sm mb-8 leading-relaxed">Keep a copy of this official solution for your personal exam preparation notes.</p>
                            
                            <button onclick="window.print()" class="w-full py-4 bg-white text-emerald-600 font-bold rounded-2xl transition-all flex items-center justify-center gap-3 hover:translate-y-[-2px] active:translate-y-0">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" /></svg>
                                Print Solution
                            </button>
                        </div>
                    </div>

                    <!-- Subjects Card -->
                    <div class="bg-white rounded-[2.5rem] p-8 border border-slate-100 shadow-xl shadow-slate-200/50">
                        <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-6">Subject Hub</h3>
                        <?php if ($primary_subject) : ?>
                            <a href="<?php echo get_term_link($primary_subject); ?>" class="flex items-center justify-between p-4 rounded-2xl bg-slate-50 hover:bg-emerald-50 transition-colors group">
                                <span class="font-bold text-slate-900 group-hover:text-emerald-700 transition-colors"><?php echo esc_html($primary_subject->name); ?></span>
                                <svg class="w-5 h-5 text-slate-300 group-hover:text-emerald-400 group-hover:translate-x-1 transition-all" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                            </a>
                        <?php endif; ?>
                    </div>
                </aside>
            </div>
        </div>
    </main>
<?php endwhile; ?>

<?php get_footer(); ?>
