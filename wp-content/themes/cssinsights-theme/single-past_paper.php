<?php get_header(); ?>

<?php while (have_posts()) : the_post(); 
    $year = get_post_meta(get_the_ID(), '_pp_year', true);
    $subjects = get_the_terms(get_the_ID(), 'subject');
    $primary_subject = (!empty($subjects) && !is_wp_error($subjects)) ? $subjects[0] : null;
?>
    <main class="bg-slate-50 min-h-screen py-12 lg:py-16">
        <div class="max-w-[1440px] mx-auto px-6">
            
            <!-- Breadcrumbs -->
            <nav class="flex items-center text-[11px] font-bold text-slate-400 uppercase tracking-widest mb-8 space-x-2 animate-fade-in">
                <a href="<?php echo home_url(); ?>" class="hover:text-blue-600 transition-colors">Home</a>
                <svg class="w-3 h-3 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                <a href="<?php echo home_url('/past-papers'); ?>" class="hover:text-blue-600 transition-colors">Past Papers</a>
                <svg class="w-3 h-3 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                <span class="text-slate-900"><?php the_title(); ?></span>
            </nav>
            
            <header class="max-w-4xl mb-12 animate-slide-up">
                <div class="flex items-center gap-3 mb-6">
                    <span class="px-3 py-1 rounded-lg bg-slate-900 text-white text-[9px] font-black uppercase tracking-widest">Official Paper</span>
                    <?php if ($year) : ?>
                        <span class="px-3 py-1 rounded-lg bg-blue-600 text-white text-[9px] font-black uppercase tracking-widest">Year <?php echo esc_html($year); ?></span>
                    <?php endif; ?>
                </div>

                <h1 class="text-xl lg:text-2xl font-black text-slate-900 tracking-tight leading-tight mb-8">
                    <?php the_title(); ?> <span class="text-blue-600">Paper</span>
                </h1>
                
                <?php if ($primary_subject) : ?>
                    <div class="flex items-center gap-3">
                        <span class="inline-flex items-center px-4 py-2 rounded-xl text-sm font-bold bg-white text-slate-700 border border-slate-200 shadow-sm">
                            <svg class="w-4 h-4 mr-2 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
                            <?php echo esc_html($primary_subject->name); ?>
                        </span>
                    </div>
                <?php endif; ?>
            </header>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
                <!-- Main Content Area -->
                <div class="lg:col-span-8 animate-slide-up" style="animation-delay: 100ms;">
                    <article class="bg-white rounded-[3rem] p-8 md:p-16 border border-slate-100 shadow-[20px_20px_60px_rgba(0,0,0,0.02)] print:p-0 print:border-none print:shadow-none">
                        <div class="academic-content">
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
                </div>

                <!-- Solution Section -->
                <?php 
                $solution_content = get_post_meta(get_the_ID(), '_pp_solution_content', true);
                if ($solution_content) : 
                ?>
                <div id="solution" class="lg:col-span-8 animate-slide-up" style="animation-delay: 150ms;">
                    <article class="bg-gradient-to-br from-emerald-50 to-teal-50 rounded-[3rem] p-8 md:p-16 border-2 border-emerald-200 shadow-[20px_20px_60px_rgba(16,185,129,0.1)]">
                        <div class="flex items-center gap-3 mb-8">
                            <div class="w-12 h-12 bg-emerald-600 rounded-2xl flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            </div>
                            <div>
                                <h2 class="text-2xl font-black text-emerald-900 tracking-tight">Official Solution</h2>
                                <p class="text-sm text-emerald-600 font-medium">Detailed answers and key points</p>
                            </div>
                        </div>
                        <div class="academic-content prose prose-emerald max-w-none">
                            <?php 
                            if (function_exists('cssi_smart_academic_formatter')) {
                                echo cssi_smart_academic_formatter($solution_content);
                            } else {
                                echo wpautop($solution_content);
                            }
                            ?>
                        </div>
                    </article>
                </div>
                <?php endif; ?>

                <!-- Sidebar -->
                <aside class="lg:col-span-4 space-y-8 animate-slide-up" style="animation-delay: 200ms;">
                    <!-- Print Card -->
                    <div class="bg-slate-900 rounded-[2.5rem] p-8 text-white relative overflow-hidden shadow-2xl shadow-slate-900/20 group">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-blue-500 rounded-full blur-[60px] opacity-20 -mr-16 -mt-16 group-hover:opacity-40 transition-opacity"></div>
                        
                        <div class="relative z-10">
                            <h3 class="text-xl font-bold mb-4">Print Paper</h3>
                            <p class="text-slate-400 text-sm mb-8 leading-relaxed">Download this paper as a clean, professionally formatted PDF for offline practice.</p>
                            
                            <button onclick="window.print()" class="w-full py-4 bg-blue-600 hover:bg-white hover:text-slate-900 text-white font-bold rounded-2xl transition-all flex items-center justify-center gap-3">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" /></svg>
                                Save as PDF
                            </button>
                        </div>
                    </div>

                    <!-- Paper Info -->
                    <div class="bg-white rounded-[2.5rem] p-8 border border-white shadow-sm">
                        <h3 class="text-sm font-black text-slate-400 uppercase tracking-widest mb-6">Paper Metadata</h3>
                        <div class="space-y-4">
                            <div class="flex justify-between items-center py-3 border-b border-slate-50">
                                <span class="text-slate-500 text-sm">Subject</span>
                                <span class="text-slate-900 font-bold text-sm"><?php echo $primary_subject ? esc_html($primary_subject->name) : 'General'; ?></span>
                            </div>
                            <div class="flex justify-between items-center py-3 border-b border-slate-50">
                                <span class="text-slate-500 text-sm">Year</span>
                                <span class="text-slate-900 font-bold text-sm"><?php echo $year ?: 'N/A'; ?></span>
                            </div>
                            <div class="flex justify-between items-center py-3">
                                <span class="text-slate-500 text-sm">Institution</span>
                                <span class="text-slate-900 font-bold text-sm">FPSC Pakistan</span>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Navigation -->
                    <div class="p-8 rounded-[2.5rem] bg-blue-50/50 border border-blue-100">
                        <h3 class="text-sm font-black text-blue-900 uppercase tracking-widest mb-6">Quick Links</h3>
                        <div class="flex flex-col gap-4">
                            <a href="<?php echo home_url('/past-papers'); ?>" class="flex items-center gap-3 text-blue-600 font-bold text-sm hover:translate-x-2 transition-transform">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 15l-3-3m0 0l3-3m-3 3h8M3 12a9 9 0 1118 0 9 9 0 0118 0z" /></svg>
                                Back to All Papers
                            </a>
                            <a href="<?php echo home_url('/css-syllabus'); ?>" class="flex items-center gap-3 text-blue-600 font-bold text-sm hover:translate-x-2 transition-transform">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                Official Syllabus
                            </a>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </main>

    <style>
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        @keyframes slideUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        .animate-fade-in { animation: fadeIn 0.6s ease-out forwards; }
        .animate-slide-up { animation: slideUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards; opacity: 0; }
        
        @media print {
            header, nav, aside, footer, .header-cta { display: none !important; }
            main { background: white !important; padding: 0 !important; }
            .max-w-\[1440px\] { max-width: none !important; width: 100% !important; margin: 0 !important; padding: 0 !important; }
            .grid { display: block !important; }
            .lg\:col-span-8 { width: 100% !important; }
            .academic-content { color: black !important; }
            .p-8, .p-16 { padding: 0 !important; }
            .rounded-\[3rem\], .bg-white { border-radius: 0 !important; border: none !important; }
        }
    </style>
<?php endwhile; ?>

<?php get_footer(); ?>
