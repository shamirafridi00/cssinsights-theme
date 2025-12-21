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
                    <div class="flex gap-4">
                        <!-- Twitter -->
                        <a href="https://twitter.com/cssinsights" target="_blank" class="w-10 h-10 rounded-full bg-white/5 flex items-center justify-center hover:bg-blue-600 hover:text-white transition-all text-slate-300" title="Follow us on Twitter">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 4.557c-.883.392-1.83.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/></svg>
                        </a>
                        <!-- Instagram -->
                        <a href="https://instagram.com/cssinsights" target="_blank" class="w-10 h-10 rounded-full bg-white/5 flex items-center justify-center hover:bg-pink-600 hover:text-white transition-all text-slate-300" title="Follow us on Instagram">
                             <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.441 1.441 1.441c.795 0 1.439-.645 1.439-1.441s-.644-1.44-1.439-1.44z"/></svg>
                        </a>
                    </div>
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
                        <li><a href="<?php echo home_url('/about'); ?>" class="hover:text-blue-500 transition-colors">About Us</a></li>
                        <li><a href="<?php echo home_url('/contact'); ?>" class="hover:text-blue-500 transition-colors">Contact Us</a></li>
                        <li><a href="<?php echo home_url('/privacy-policy'); ?>" class="hover:text-blue-500 transition-colors">Privacy Policy</a></li>
                    </ul>
                </div>

                <!-- Stay Updated Column -->
                <div>
                    <h4 class="text-white font-bold mb-6 uppercase tracking-wider text-sm">Stay Updated</h4>
                    <p class="text-sm mb-6 leading-relaxed">Join 5000+ students receiving the latest CSS study notes and exam alerts.</p>
                    <form class="flex">
                        <input type="email" placeholder="Your email" class="bg-white/5 border border-white/10 rounded-l-xl px-4 py-3 w-full focus:outline-none focus:ring-2 focus:ring-blue-500/50 text-white text-sm">
                        <button class="bg-blue-600 text-white px-4 py-3 rounded-r-xl hover:bg-blue-700 transition-colors font-bold text-sm">Join</button>
                    </form>
                </div>
            </div>

            <!-- Bottom Bar -->
            <div class="pt-8 border-t border-white/5 flex flex-col md:flex-row justify-between items-center gap-6">
                <p class="text-xs font-medium">
                    &copy; <?php echo date('Y'); ?> CSS Insights. All rights reserved.
                </p>
                <div class="flex gap-8 text-xs font-medium uppercase tracking-widest">
                    <a href="#" class="hover:text-white transition-colors">Twitter</a>
                    <a href="#" class="hover:text-white transition-colors">Facebook</a>
                    <a href="#" class="hover:text-white transition-colors">LinkedIn</a>
                </div>
            </div>
        </div>
    </footer>

    <?php wp_footer(); ?>
</body>
</html>
