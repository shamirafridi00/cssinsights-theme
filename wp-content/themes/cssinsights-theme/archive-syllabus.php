<?php get_header(); ?>

<main class="bg-gradient-to-br from-slate-50 via-blue-50/30 to-slate-50 min-h-screen py-8 lg:py-12">
    <div class="max-w-[1440px] mx-auto px-6">
        
        <!-- Main Hero Header -->
        <header class="py-10 lg:py-12">
            <div class="bg-white rounded-[2rem] p-8 lg:p-12 border border-slate-100 shadow-sm relative overflow-hidden w-full">
                <div class="relative z-10 text-center">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-50 text-blue-600 text-[10px] font-black uppercase tracking-widest mb-6">
                        Official Resources
                    </div>
                    <h1 class="text-3xl lg:text-4xl font-black text-slate-900 tracking-tight leading-none mb-4">
                        CSS Examination <span class="text-blue-600">Syllabus</span>
                    </h1>
                    <p class="text-base text-slate-500 max-w-2xl mx-auto leading-relaxed font-medium">
                        Complete collection of compulsory and optional subjects for the Central Superior Services (CSS) examination.
                    </p>
                </div>
            </div>
        </header>

        <?php
        // Get all subject categories
        $categories = get_terms([
            'taxonomy' => 'subject_category',
            'hide_empty' => false,
            'orderby' => 'term_id',
            'order' => 'ASC'
        ]);

        if ($categories && !is_wp_error($categories)) :
            foreach ($categories as $category) :
                // Get syllabi in this category
                $syllabi_query = new WP_Query([
                    'post_type' => 'syllabus',
                    'posts_per_page' => -1,
                    'tax_query' => [[
                        'taxonomy' => 'subject_category',
                        'field' => 'term_id',
                        'terms' => $category->term_id,
                    ]],
                    'orderby' => 'title',
                    'order' => 'ASC'
                ]);

                if ($syllabi_query->have_posts()) :
        ?>
                    <!-- Category Section -->
                    <section class="mb-16 mt-16 animate-in fade-in slide-in-from-bottom-4 duration-700">
                        <!-- Category Header -->
                        <div class="mb-8">
                            <div class="flex items-center gap-5 mb-4 p-4 rounded-3xl bg-white border border-slate-50 shadow-sm inline-flex">
                                <div class="flex-shrink-0 w-12 h-12 rounded-2xl bg-gradient-to-br from-slate-900 to-slate-800 flex items-center justify-center text-white font-black text-xl shadow-lg">
                                    <?php 
                                    // Extract group number or use icon
                                    if (preg_match('/GROUP\s+([IVX]+)/i', $category->name, $matches)) {
                                        echo $matches[1];
                                    } elseif (stripos($category->name, 'Compulsory') !== false) {
                                        echo '<svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>';
                                    } else {
                                        echo '<svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>';
                                    }
                                    ?>
                                </div>
                                <div class="pr-6">
                                    <h2 class="text-xl lg:text-2xl font-black text-slate-900 tracking-tight">
                                        <?php echo esc_html($category->name); ?>
                                    </h2>
                                    <div class="flex items-center gap-2 text-[10px] text-slate-400 font-bold uppercase tracking-widest">
                                        <span><?php echo $syllabi_query->post_count; ?> Subject<?php echo $syllabi_query->post_count > 1 ? 's' : ''; ?></span>
                                    </div>
                                </div>
                            </div>
                            
                            <?php if ($category->description) : ?>
                                <div class="mt-4 p-5 rounded-2xl bg-white/50 border border-slate-100 italic">
                                    <p class="text-sm text-slate-600 leading-relaxed">
                                        <?php echo wp_kses_post($category->description); ?>
                                    </p>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Syllabi Grid -->
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 ml-0 lg:ml-22">
                            <?php while ($syllabi_query->have_posts()) : $syllabi_query->the_post(); 
                                $subjects = get_the_terms(get_the_ID(), 'subject');
                                $subject_name = (!empty($subjects) && !is_wp_error($subjects)) ? $subjects[0]->name : '';
                                
                                // Get excerpt from content
                                $content = get_the_content();
                                $excerpt = wp_trim_words(strip_tags($content), 15, '...');
                            ?>
                                <a href="<?php the_permalink(); ?>" class="group block bg-white rounded-[2rem] p-8 border border-slate-100 shadow-sm hover:shadow-2xl hover:shadow-blue-900/10 hover:-translate-y-2 hover:border-blue-200 transition-all duration-500">
                                    <div class="flex flex-col h-full">
                                        <!-- Icon/Badge -->
                                        <div class="mb-6 flex items-center justify-between">
                                            <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-slate-50 to-slate-100 border border-slate-200 flex items-center justify-center text-slate-400 group-hover:from-blue-600 group-hover:to-indigo-600 group-hover:text-white group-hover:border-blue-600 transition-all duration-500 group-hover:scale-110">
                                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                            </div>
                                            <?php if ($subject_name) : ?>
                                                <span class="px-3 py-1 rounded-lg bg-green-50 text-green-700 text-[10px] font-black uppercase tracking-widest border border-green-200 group-hover:bg-green-100 transition-colors">
                                                    <?php echo esc_html($subject_name); ?>
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                        
                                        <!-- Title -->
                                        <h3 class="text-xl font-bold text-slate-900 mb-3 leading-tight group-hover:text-blue-600 transition-colors">
                                            <?php the_title(); ?>
                                        </h3>
                                        
                                        <!-- Excerpt -->
                                        <?php if ($excerpt) : ?>
                                            <p class="text-sm text-slate-500 mb-6 leading-relaxed flex-1">
                                                <?php echo esc_html($excerpt); ?>
                                            </p>
                                        <?php endif; ?>
                                        
                                        <!-- Footer -->
                                        <div class="pt-6 border-t border-slate-100 flex items-center justify-between">
                                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-[0.2em] group-hover:text-blue-600 transition-colors">View Syllabus</span>
                                            <svg class="w-5 h-5 text-blue-600 opacity-0 group-hover:opacity-100 group-hover:translate-x-1 transition-all" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                                        </div>
                                    </div>
                                </a>
                            <?php endwhile; ?>
                        </div>
                    </section>
                <?php 
                endif;
                wp_reset_postdata();
            endforeach;
        else :
        ?>
            <!-- Empty State -->
            <div class="py-20 text-center">
                <div class="w-24 h-24 bg-gradient-to-br from-slate-100 to-slate-200 rounded-full flex items-center justify-center mx-auto mb-8 text-slate-400">
                    <svg class="w-12 h-12" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                </div>
                <h3 class="text-2xl font-bold text-slate-900 mb-4">No Syllabi Available Yet</h3>
                <p class="text-slate-500 max-w-md mx-auto mb-8">
                    Syllabi will be organized by categories once they are added to the system.
                </p>
                <a href="<?php echo admin_url('post-new.php?post_type=syllabus'); ?>" class="inline-flex items-center gap-2 px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-bold transition-colors">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                    Add First Syllabus
                </a>
            </div>
        <?php endif; ?>

        <!-- CTA Section -->
        <div class="mt-24 p-12 lg:p-16 rounded-[3rem] bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 text-white text-center relative overflow-hidden">
            <div class="absolute inset-0 opacity-10">
                <div class="absolute inset-0" style="background-image: radial-gradient(circle at 2px 2px, white 1px, transparent 0); background-size: 40px 40px;"></div>
            </div>
            <div class="relative z-10">
                <h2 class="text-3xl lg:text-4xl font-black mb-4 tracking-tight">Ready to Start Your Preparation?</h2>
                <p class="text-slate-300 mb-8 max-w-2xl mx-auto text-lg leading-relaxed">
                    Explore our comprehensive lessons, study materials, and past papers to ace your CSS examination.
                </p>
                <div class="flex flex-wrap gap-4 justify-center">
                    <a href="<?php echo home_url('/lessons'); ?>" class="px-8 py-4 bg-blue-600 hover:bg-blue-700 rounded-2xl font-bold transition-all shadow-xl shadow-blue-500/30 hover:shadow-blue-500/50 hover:scale-105">
                        Browse All Lessons
                    </a>
                    <a href="<?php echo home_url('/past-papers'); ?>" class="px-8 py-4 bg-white/10 hover:bg-white/20 border border-white/20 rounded-2xl font-bold transition-all backdrop-blur-sm hover:scale-105">
                        View Past Papers
                    </a>
                </div>
            </div>
        </div>

    </div>
</main>

<!-- Add Tailwind CSS -->
<script src="https://cdn.tailwindcss.com"></script>

<style>
@keyframes fade-in {
    from { opacity: 0; }
    to { opacity: 1; }
}

@keyframes slide-in-from-bottom-4 {
    from { transform: translateY(1rem); }
    to { transform: translateY(0); }
}

@keyframes pulse-slow {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.8; }
}

.animate-in {
    animation: fade-in 0.7s ease-out, slide-in-from-bottom-4 0.7s ease-out;
}

.animate-pulse-slow {
    animation: pulse-slow 3s ease-in-out infinite;
}

.ml-22 {
    margin-left: 5.5rem;
}

@media (max-width: 1024px) {
    .ml-22 {
        margin-left: 0;
    }
}

/* Smooth scrolling */
html {
    scroll-behavior: smooth;
}

/* Custom gradient background */
.bg-grid-white\/5 {
    background-image: radial-gradient(circle at 2px 2px, rgba(255, 255, 255, 0.05) 1px, transparent 0);
    background-size: 40px 40px;
}
</style>

<?php get_footer(); ?>
