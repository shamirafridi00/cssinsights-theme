<?php get_header(); ?>

<main class="py-12 lg:py-24 bg-slate-50 min-h-screen">
    <div class="max-w-[1440px] mx-auto px-6">
        
        <header class="max-w-4xl mb-12 lg:mb-20 animate-hero">
            <?php cssi_breadcrumbs(); ?>
            <div class="flex items-center gap-4 mb-6">
                 <span class="px-4 py-1.5 rounded-xl bg-slate-900 text-white text-[10px] font-black uppercase tracking-[0.2em]">Academic Repository</span>
            </div>
            <h1 class="text-5xl lg:text-8xl font-black text-slate-900 tracking-tighter leading-none mb-8">
                Past <span class="text-blue-600">Papers.</span>
            </h1>
            <p class="text-xl text-slate-500 font-medium leading-relaxed">
                Analyze examination trends and test your knowledge with our curated archive of CSS past papers. 
                Organized by year and subject for efficient preparation.
            </p>
        </header>

        <!-- Filters Section (Simulated) -->
        <div class="mb-12 flex flex-wrap gap-4">
             <div class="px-6 py-3 bg-white border border-slate-200 rounded-2xl text-sm font-bold text-slate-900 flex items-center gap-3">
                 <svg class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4.5h14.25M3 9h14.25M3 13.5h9" /></svg>
                 All Years
             </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php if (have_posts()) : while (have_posts()) : the_post(); 
                $year = get_post_meta(get_the_ID(), '_pp_year', true);
            ?>
                <a href="<?php the_permalink(); ?>" class="group block bg-white p-8 rounded-[3rem] border border-slate-100 shadow-sm transition-all duration-500 hover:shadow-2xl hover:shadow-blue-900/5 hover:-translate-y-2">
                    <div class="flex flex-col h-full">
                         <div class="mb-8 flex justify-between items-center">
                            <div class="w-16 h-16 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center font-black text-lg group-hover:bg-blue-600 group-hover:text-white transition-all duration-500">
                                <?php echo $year ?: '??'; ?>
                            </div>
                            <span class="text-[10px] font-black uppercase tracking-widest text-slate-300">Official Paper</span>
                         </div>
                        <h3 class="text-2xl font-bold text-slate-900 mb-6 group-hover:text-blue-600 transition-colors">
                            <?php the_title(); ?>
                        </h3>
                        <div class="mt-auto pt-8 border-t border-slate-50 flex items-center justify-between">
                            <span class="text-xs font-bold text-slate-400 uppercase tracking-widest">
                                <?php 
                                $terms = get_the_terms(get_the_ID(), 'subject');
                                echo $terms ? $terms[0]->name : 'General';
                                ?>
                            </span>
                            <div class="flex items-center gap-2 text-blue-600 font-bold text-sm">
                                View Paper <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" /></svg>
                            </div>
                        </div>
                    </div>
                </a>
            <?php endwhile; else : ?>
                <div class="col-span-full py-40 text-center bg-white rounded-[3rem] border border-dashed border-slate-200">
                    <p class="text-slate-400 italic font-medium">No past papers have been archived yet.</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Pagination -->
        <div class="mt-16">
            <?php the_posts_pagination([
                'mid_size'  => 3,
                'prev_text' => __('&larr; Previous', 'cssinsights'),
                'next_text' => __('Next &rarr;', 'cssinsights'),
            ]); ?>
        </div>
    </div>
</main>

<?php get_footer(); ?>
