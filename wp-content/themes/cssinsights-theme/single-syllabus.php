<?php get_header(); ?>
<!-- Syllabus Premium Template V2.1 -->

<?php 
while (have_posts()) : the_post(); 
$subjects = get_the_terms(get_the_ID(), 'subject');
$primary_subject = (!empty($subjects) && !is_wp_error($subjects)) ? $subjects[0] : null;

$categories = get_the_terms(get_the_ID(), 'subject_category');
$primary_category = (!empty($categories) && !is_wp_error($categories)) ? $categories[0] : null;
?>
    <main class="py-12 lg:py-16 bg-slate-50 min-h-screen">
        <div class="max-w-[1440px] mx-auto px-6">
            
            <!-- Breadcrumbs -->
            <nav class="flex items-center text-[11px] font-bold text-slate-400 uppercase tracking-widest mb-8 space-x-2 animate-fade-in">
                <a href="<?php echo home_url(); ?>" class="hover:text-blue-600 transition-colors">Home</a>
                <svg class="w-3 h-3 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                <a href="<?php echo home_url('/css-syllabus'); ?>" class="hover:text-blue-600 transition-colors">Syllabus</a>
                <svg class="w-3 h-3 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                <span class="text-slate-900"><?php the_title(); ?></span>
            </nav>
            
            <!-- Header -->
            <header class="max-w-4xl mb-12 animate-slide-up">
                <?php if ($primary_category) : ?>
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-slate-900 text-white text-[9px] font-black uppercase tracking-widest mb-6">
                        <?php 
                        // Extract group number or use icon
                        if (preg_match('/GROUP\s+([IVX]+)/i', $primary_category->name, $matches)) {
                            echo $matches[1];
                        } elseif (stripos($primary_category->name, 'Compulsory') !== false) {
                            echo '<svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>';
                        } else {
                            echo '<svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>';
                        }
                        ?>
                        <span><?php echo esc_html($primary_category->name); ?></span>
                    </div>
                <?php endif; ?>
                
                <h1 class="text-xl lg:text-2xl font-black text-slate-900 tracking-tight leading-tight mb-4">
                    <?php the_title(); ?>
                </h1>
                
                <p class="text-sm text-slate-600 mb-6">Official CSS Examination Syllabus</p>
                
                <?php if ($primary_subject) : ?>
                    <div class="flex items-center gap-3">
                        <span class="inline-flex items-center px-4 py-2 rounded-xl text-sm font-bold bg-green-50 text-green-700 border border-green-200">
                            <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
                            <?php echo esc_html($primary_subject->name); ?>
                        </span>
                    </div>
                <?php endif; ?>
            </header>

            <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
                <!-- Main Content -->
                <article class="lg:col-span-3 bg-white rounded-[2.5rem] border border-slate-200 shadow-xl shadow-slate-900/5 overflow-hidden animate-fade-in">
                    <div class="p-8 md:p-12 lg:p-16">
                        <div class="academic-content prose prose-lg max-w-none">
                            <?php 
                            // Get the content and apply smart formatter
                            $content = get_the_content();
                            
                            // Use the existing smart academic formatter
                            if (function_exists('cssi_smart_academic_formatter')) {
                                echo cssi_smart_academic_formatter($content);
                            } else {
                                echo wpautop($content);
                            }
                            ?>
                        </div>
                    </div>
                </article>

                <!-- Sidebar -->
                <aside class="lg:col-span-1">
                    <div class="sticky top-24 space-y-6 animate-fade-in">
                        <!-- Print Card -->
                        <div class="bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 rounded-[2rem] p-6 text-white shadow-2xl relative overflow-hidden group">
                            <div class="absolute -top-10 -right-10 w-32 h-32 bg-blue-500/10 rounded-full blur-3xl group-hover:bg-blue-500/20 transition-all duration-700"></div>
                            <div class="relative z-10">
                                <div class="w-12 h-12 rounded-xl bg-white/10 backdrop-blur-sm flex items-center justify-center mb-4">
                                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" /></svg>
                                </div>
                                <h3 class="text-lg font-bold mb-2">Save as PDF</h3>
                                <p class="text-slate-400 text-sm leading-relaxed mb-4">
                                    Print or save this syllabus for offline study.
                                </p>
                                <button onclick="window.print()" class="w-full py-3 bg-white/10 hover:bg-white/20 border border-white/20 rounded-xl text-sm font-bold transition-all backdrop-blur-sm hover:scale-105">
                                    Print Syllabus
                                </button>
                            </div>
                        </div>
                        
                        <!-- Subject Info -->
                        <?php if ($primary_category) : ?>
                            <div class="bg-white rounded-[2rem] border border-slate-200 shadow-sm p-6">
                                <h4 class="font-bold text-slate-900 mb-4 flex items-center gap-2">
                                    <svg class="w-5 h-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" /></svg>
                                    Category
                                </h4>
                                <p class="text-sm text-slate-600 mb-3"><?php echo esc_html($primary_category->name); ?></p>
                                <?php if ($primary_category->description) : ?>
                                    <p class="text-xs text-slate-500 leading-relaxed italic">
                                        <?php echo esc_html($primary_category->description); ?>
                                    </p>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                        
                        <!-- Quick Info -->
                        <div class="bg-white rounded-[2rem] border border-slate-200 shadow-sm p-6">
                            <h4 class="font-bold text-slate-900 mb-4">Quick Information</h4>
                            <div class="space-y-4">
                                <div class="flex items-start gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center flex-shrink-0">
                                        <svg class="w-5 h-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                    </div>
                                    <div>
                                        <p class="text-sm font-semibold text-slate-900">Exam Format</p>
                                        <p class="text-xs text-slate-600">Written examination</p>
                                    </div>
                                </div>
                                
                                <div class="flex items-start gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-green-50 flex items-center justify-center flex-shrink-0">
                                        <svg class="w-5 h-5 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                    </div>
                                    <div>
                                        <p class="text-sm font-semibold text-slate-900">Total Marks</p>
                                        <p class="text-xs text-slate-600">100 marks per paper</p>
                                    </div>
                                </div>
                                
                                <div class="flex items-start gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-purple-50 flex items-center justify-center flex-shrink-0">
                                        <svg class="w-5 h-5 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                    </div>
                                    <div>
                                        <p class="text-sm font-semibold text-slate-900">Duration</p>
                                        <p class="text-xs text-slate-600">3 hours per paper</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Navigation -->
                        <div class="bg-white rounded-[2rem] border border-slate-200 shadow-sm p-6">
                            <h4 class="font-bold text-slate-900 mb-4">Related Resources</h4>
                            <div class="space-y-3">
                                <?php if ($primary_subject) : ?>
                                    <a href="<?php echo get_term_link($primary_subject); ?>" class="block w-full px-4 py-3 bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition-all text-sm font-semibold text-center hover:scale-105 shadow-lg shadow-blue-600/30">
                                        View <?php echo esc_html($primary_subject->name); ?> Hub
                                    </a>
                                <?php endif; ?>
                                <a href="<?php echo home_url('/css-syllabus'); ?>" class="block w-full px-4 py-3 bg-slate-100 text-slate-700 rounded-xl hover:bg-slate-200 transition-all text-sm font-semibold text-center">
                                    All Syllabi
                                </a>
                                <a href="<?php echo home_url('/past-papers'); ?>" class="block w-full px-4 py-3 bg-slate-100 text-slate-700 rounded-xl hover:bg-slate-200 transition-all text-sm font-semibold text-center">
                                    Past Papers
                                </a>
                            </div>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </main>
<?php endwhile; ?>

<!-- Add Tailwind CSS -->
<script src="https://cdn.tailwindcss.com"></script>

<style>
@keyframes fade-in {
    from { opacity: 0; }
    to { opacity: 1; }
}

@keyframes slide-up {
    from { 
        opacity: 0;
        transform: translateY(20px);
    }
    to { 
        opacity: 1;
        transform: translateY(0);
    }
}

.animate-fade-in {
    animation: fade-in 0.6s ease-out;
}

.animate-slide-up {
    animation: slide-up 0.7s ease-out;
}

/* Print styles */
@media print {
    /* Hide everything by default */
    header, aside, nav, footer, button, .header-cta, .no-print {
        display: none !important;
    }
    
    /* Ensure the main container and article are visible and full-width */
    body, main {
        background: white !important;
        padding: 0 !important;
        margin: 0 !important;
    }
    
    .max-w-\[1440px\] {
        max-width: none !important;
        width: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
    }
    
    /* Show the article and make it occupy full width */
    article.lg\:col-span-3 {
        grid-column: span 12 / span 12 !important;
        width: 100% !important;
        border: none !important;
        box-shadow: none !important;
        padding: 0 !important;
    }

    /* Professional Print Header */
    article.lg\:col-span-3::before {
        content: "CSS INSIGHTS - OFFICIAL SYLLABUS";
        display: block;
        text-align: center;
        font-size: 24px;
        font-weight: 900;
        color: #0f172a;
        margin-bottom: 30px;
        border-bottom: 2px solid #3b82f6;
        padding-bottom: 10px;
    }

    .academic-content {
        color: black !important;
        font-size: 12pt !important;
        line-height: 1.6 !important;
    }

    /* Ensure badges show up nicely in BW if needed, or just keep them clean */
    .not-prose {
        break-inside: avoid;
    }
}

/* Smooth scrolling */
html {
    scroll-behavior: smooth;
}
</style>

<?php get_footer(); ?>
