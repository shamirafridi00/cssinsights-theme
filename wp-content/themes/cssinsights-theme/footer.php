    <footer class="bg-slate-900 text-slate-400 pt-20 pb-10">
        <div class="max-w-[1440px] mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-16">
                <!-- Brand Column -->
                <div class="space-y-6">
                    <a href="<?php echo home_url(); ?>" class="text-2xl font-black text-white tracking-tighter">
                        CSS<span class="text-blue-500">Insights</span>
                    </a>
                    <p class="text-sm leading-relaxed">
                        The ultimate preparation hub for CSS aspirants. Master your exams with curated lessons, expert notes, and comprehensive syllabus coverage.
                    </p>
                </div>

                <!-- Subjects Column -->
                <div>
                    <h4 class="text-white font-bold mb-6 uppercase tracking-wider text-sm">Popular Subjects</h4>
                    <ul class="space-y-4 text-sm list-none p-0">
                        <?php
                        $subjects = get_terms(['taxonomy' => 'subject', 'number' => 5]);
                        if (!empty($subjects) && !is_wp_error($subjects)) :
                            foreach ($subjects as $subject) : ?>
                                <li><a href="<?php echo get_term_link($subject); ?>" class="hover:text-blue-500 transition-colors"><?php echo esc_html($subject->name); ?></a></li>
                            <?php endforeach;
                        endif; ?>
                    </ul>
                </div>

                <!-- Support Column -->
                <div>
                    <h4 class="text-white font-bold mb-6 uppercase tracking-wider text-sm">Quick Links</h4>
                    <ul class="space-y-4 text-sm list-none p-0">
                        <li><a href="<?php echo home_url('/lessons'); ?>" class="hover:text-blue-500 transition-colors">All Lessons</a></li>
                        <li><a href="<?php echo home_url('/css-syllabus'); ?>" class="hover:text-blue-500 transition-colors">Official Syllabus</a></li>
                        <li><a href="<?php echo home_url('/past-papers'); ?>" class="hover:text-blue-500 transition-colors">Past Papers</a></li>
                        <li><a href="<?php echo home_url('/about'); ?>" class="hover:text-blue-500 transition-colors">About Us</a></li>
                        <li><a href="<?php echo home_url('/contact'); ?>" class="hover:text-blue-500 transition-colors">Contact Us</a></li>
                    </ul>
                </div>

                <!-- Stay Updated Column -->
                <div id="newsletter">
                    <h4 class="text-white font-bold mb-6 uppercase tracking-wider text-sm">Stay Updated</h4>
                    <p class="text-sm mb-6 leading-relaxed">Join 5000+ students receiving the latest CSS study notes and exam alerts.</p>
                    <form class="flex" action="#" method="POST">
                        <input type="email" placeholder="Your email" class="bg-white/5 border border-white/10 rounded-l-xl px-4 py-3 w-full focus:outline-none focus:ring-2 focus:ring-blue-500/50 text-white text-sm">
                        <button type="submit" class="bg-blue-600 text-white px-4 py-3 rounded-r-xl hover:bg-blue-700 transition-colors font-bold text-sm">Join</button>
                    </form>
                </div>
            </div>

            <!-- Bottom Bar -->
            <div class="pt-8 border-t border-white/5 flex flex-col md:flex-row justify-between items-center gap-6 text-center md:text-left">
                <p class="text-xs font-medium">
                    &copy; <?php echo date('Y'); ?> CSS Insights. All rights reserved.
                </p>
                <p class="text-[10px] text-slate-500 uppercase tracking-widest font-bold">
                    Empowering CSS Aspirants Worldwide
                </p>
            </div>
        </div>
    </footer>

    <?php wp_footer(); ?>
</body>
</html>
