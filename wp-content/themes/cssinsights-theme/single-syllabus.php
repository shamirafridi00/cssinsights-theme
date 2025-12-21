<?php get_header(); ?>

<?php while (have_posts()) : the_post(); ?>
    <main class="py-12 lg:py-24 bg-gray-50/50 min-h-screen">
        <div class="max-w-[1440px] mx-auto px-6">
            
            <header class="max-w-4xl mb-12 lg:mb-20 animate-hero">
                <?php cssi_breadcrumbs(); ?>
                <h1 class="text-4xl lg:text-7xl font-extrabold text-slate-900 tracking-tight leading-tight mb-8">
                    <?php the_title(); ?> <span class="text-blue-600">Syllabus.</span>
                </h1>
                <div class="flex flex-wrap gap-4">
                    <?php
                    $subjects = get_the_terms(get_the_ID(), 'subject');
                    if ($subjects) :
                        foreach ($subjects as $subject) : ?>
                            <a href="<?php echo get_term_link($subject); ?>" class="px-4 py-2 bg-white border border-slate-200 rounded-xl text-xs font-bold text-slate-500 uppercase tracking-widest hover:border-blue-500 hover:text-blue-600 transition-all">
                                <?php echo $subject->name; ?>
                            </a>
                        <?php endforeach;
                    endif; ?>
                </div>
            </header>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
                <article class="lg:col-span-8 bg-white p-8 md:p-16 rounded-[3rem] border border-slate-100 shadow-[0_4px_40px_rgba(0,0,0,0.02)]">
                    <div class="academic-content">
                        <?php the_content(); ?>
                    </div>
                </article>

                <aside class="lg:col-span-4">
                    <div class="sticky top-24 space-y-8">
                        <div class="bg-slate-900 rounded-[2rem] p-8 text-white shadow-2xl relative overflow-hidden group">
                           <div class="absolute -top-10 -right-10 w-40 h-40 bg-blue-500/10 rounded-full blur-3xl group-hover:bg-blue-500/20 transition-all duration-500"></div>
                            <h3 class="text-xl font-bold mb-4 relative z-10">Official Outline</h3>
                            <p class="text-slate-400 text-sm leading-relaxed mb-8 relative z-10">
                                This syllabus is extracted from the official FPSC guidelines. Use this to structure your study plan.
                            </p>
                            <button onclick="window.print()" class="w-full py-4 bg-white/10 hover:bg-white/20 border border-white/10 rounded-2xl text-sm font-bold transition-all backdrop-blur-sm relative z-10">
                                Save as PDF
                            </button>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </main>
<?php endwhile; ?>

<?php get_footer(); ?>
