<?php get_header(); ?>

<?php while (have_posts()) : the_post(); 
    $year = get_post_meta(get_the_ID(), '_pp_year', true);
?>
    <main class="py-12 lg:py-24 bg-slate-50 min-h-screen">
        <div class="max-w-[1440px] mx-auto px-6">
            
            <header class="max-w-4xl mb-12 lg:mb-20 animate-hero">
                <?php cssi_breadcrumbs(); ?>
                <div class="flex items-center gap-3 mb-6">
                    <span class="px-3 py-1 bg-blue-600 text-white rounded-lg text-[10px] font-black uppercase tracking-widest">Past Paper</span>
                    <?php if ($year) : ?>
                        <span class="px-3 py-1 bg-slate-900 text-white rounded-lg text-[10px] font-black uppercase tracking-widest">Year <?php echo esc_html($year); ?></span>
                    <?php endif; ?>
                </div>
                <h1 class="text-4xl lg:text-7xl font-extrabold text-slate-900 tracking-tight leading-tight">
                    <?php the_title(); ?> <span class="text-blue-600">Paper.</span>
                </h1>
            </header>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
                <article class="lg:col-span-8 bg-white p-8 md:p-16 rounded-[3rem] border border-slate-100 shadow-[20px_20px_60px_rgba(0,0,0,0.02)]">
                    <div class="academic-content font-serif leading-loose text-slate-700">
                        <?php the_content(); ?>
                    </div>
                </article>

                <aside class="lg:col-span-4">
                    <div class="sticky top-24 space-y-8">
                        <div class="bg-white rounded-[2rem] p-8 border border-slate-100 shadow-sm">
                            <h3 class="text-sm font-black text-slate-400 uppercase tracking-widest mb-6">Paper Metadata</h3>
                            <div class="space-y-4">
                                <div class="flex justify-between items-center py-3 border-b border-slate-50">
                                    <span class="text-slate-500 text-sm">Subject</span>
                                    <span class="text-slate-900 font-bold text-sm">
                                        <?php 
                                        $terms = get_the_terms(get_the_ID(), 'subject');
                                        echo $terms ? $terms[0]->name : 'General';
                                        ?>
                                    </span>
                                </div>
                                <div class="flex justify-between items-center py-3 border-b border-slate-50">
                                    <span class="text-slate-500 text-sm">Exam Type</span>
                                    <span class="text-slate-900 font-bold text-sm">FPSC Competitive</span>
                                </div>
                            </div>
                            <button onclick="window.print()" class="mt-8 w-full py-4 bg-slate-900 text-white rounded-2xl text-sm font-bold hover:bg-blue-600 transition-all shadow-xl shadow-slate-900/10">
                                Print Paper
                            </button>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </main>
<?php endwhile; ?>

<?php get_footer(); ?>
