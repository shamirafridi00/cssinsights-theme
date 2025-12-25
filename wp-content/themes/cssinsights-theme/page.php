<?php get_header(); ?>

<?php while (have_posts()) : the_post(); ?>
    <main id="primary" class="site-main py-16 lg:py-24 bg-gray-50/50 min-h-screen">
        <div class="max-w-[1440px] mx-auto px-6">
            
            <!-- PAGE HEADER -->
            <header class="relative mb-16 lg:mb-24">
                <div class="bg-white rounded-[2.5rem] p-10 lg:p-16 border border-slate-100 shadow-[0_8px_30px_rgb(0,0,0,0.04)] relative overflow-hidden">
                    <!-- Decorative element -->
                    <div class="absolute top-0 right-0 w-64 h-64 bg-blue-50/50 rounded-full blur-3xl -mr-32 -mt-32"></div>
                    
                    <div class="relative z-10">
                        <?php cssi_breadcrumbs(); ?>
                        <h1 class="text-4xl lg:text-5xl font-black text-slate-900 tracking-tight leading-tight mt-6 mb-6">
                            <?php the_title(); ?>
                        </h1>
                        <?php if (has_excerpt()) : ?>
                            <p class="text-lg lg:text-xl text-slate-600 font-medium leading-relaxed max-w-3xl">
                                <?php echo get_the_excerpt(); ?>
                            </p>
                        <?php endif; ?>
                    </div>
                </div>
            </header>

            <!-- PAGE CONTENT -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
                <article class="lg:col-span-8 bg-white p-8 md:p-16 rounded-3xl border border-gray-100 shadow-[0_4px_30px_rgb(0,0,0,0.03)] prose prose-slate prose-lg max-w-none">
                    <?php if (has_post_thumbnail()) : ?>
                        <div class="mb-10 rounded-3xl overflow-hidden shadow-2xl shadow-blue-500/10 border border-slate-100">
                            <?php the_post_thumbnail('large', ['class' => 'w-full h-auto object-cover']); ?>
                        </div>
                    <?php endif; ?>

                    <?php 
                    $content = get_the_content();
                    // If content doesn't look like Gutenberg blocks/HTML, process as Markdown
                    if (strpos($content, '<p>') === false && strpos($content, '<!-- wp:') === false) {
                        $Parsedown = new Parsedown();
                        $content = $Parsedown->text($content);
                    }
                    $content = apply_filters('the_content', $content);
                    $content = cssi_optimize_images_in_html($content);
                    echo $content;
                    ?>
                </article>

                <!-- SIDEBAR / INFO BOX -->
                <aside class="lg:col-span-4">
                    <div class="sticky top-24 space-y-8">
                        <!-- About CSS Insights Card (Example) -->
                        <div class="bg-slate-900 rounded-3xl p-8 text-white shadow-xl shadow-slate-900/10">
                            <h3 class="text-xl font-bold mb-4">CSS Insights Hub</h3>
                            <p class="text-slate-400 text-sm leading-relaxed mb-6">
                                We are dedicated to providing the most comprehensive, high-quality study materials for CSS aspirants worldwide.
                            </p>
                            <a href="<?php echo home_url('/lessons'); ?>" class="inline-flex items-center gap-2 text-blue-400 font-bold text-sm hover:text-blue-300 transition-colors">
                                Explore Syllabus <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                            </a>
                        </div>

                        <!-- Featured Links -->
                        <div class="bg-white rounded-3xl p-8 border border-slate-100 shadow-[0_2px_15px_rgb(0,0,0,0.02)]">
                            <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider mb-6">Need Support?</h3>
                            <ul class="space-y-4">
                                <li>
                                    <a href="<?php echo home_url('/contact'); ?>" class="flex items-center gap-3 text-slate-600 hover:text-blue-600 font-medium transition-colors group">
                                        <div class="w-8 h-8 rounded-lg bg-slate-50 flex items-center justify-center group-hover:bg-blue-50 transition-colors">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                                        </div>
                                        Get in Touch
                                    </a>
                                </li>
                                <li>
                                    <a href="#" class="flex items-center gap-3 text-slate-600 hover:text-blue-600 font-medium transition-colors group">
                                        <div class="w-8 h-8 rounded-lg bg-slate-50 flex items-center justify-center group-hover:bg-blue-50 transition-colors">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                        </div>
                                        FAQS
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </main>
<?php endwhile; ?>

<?php get_footer(); ?>
