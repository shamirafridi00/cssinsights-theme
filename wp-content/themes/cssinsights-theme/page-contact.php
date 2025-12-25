<?php
/**
 * Template Name: Contact Page
 */
get_header(); ?>

<?php while (have_posts()) : the_post(); ?>
    <main class="py-12 lg:py-24 bg-slate-50 min-h-screen">
        <div class="max-w-[1440px] mx-auto px-6">
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-start">
                
                <!-- Left: Content & Contact Details -->
                <div class="animate-hero">
                    <header class="mb-12">
                        <div class="bg-white rounded-[2.5rem] p-10 lg:p-14 border border-slate-100 shadow-[0_8px_30px_rgb(0,0,0,0.04)] relative overflow-hidden">
                            <!-- Decorative blur -->
                            <div class="absolute top-0 right-0 w-64 h-64 bg-blue-50/50 rounded-full blur-3xl -mr-32 -mt-32"></div>
                            
                            <div class="relative z-10">
                                <?php cssi_breadcrumbs(); ?>
                                <h1 class="text-4xl lg:text-5xl font-black text-slate-900 tracking-tight leading-tight mt-6 mb-6">
                                    Let's Talk <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-indigo-600">Success.</span>
                                </h1>
                                <p class="text-lg text-slate-600 leading-relaxed font-medium max-w-xl">
                                    Have questions about our CSS syllabus or need technical support? We're here to help you navigate your preparation journey.
                                </p>
                            </div>
                        </div>
                    </header>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <!-- Card: Email -->
                        <div class="bg-white p-8 rounded-3xl border border-slate-100 shadow-sm transition-all hover:shadow-xl hover:shadow-blue-500/5 group">
                            <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                            </div>
                            <h3 class="text-lg font-bold text-slate-900 mb-2">Email Us</h3>
                            <p class="text-slate-500 text-sm mb-4">Our support team usually responds within 24 hours.</p>
                            <a href="mailto:info@cssinsights.com" class="text-blue-600 font-bold hover:underline">info@cssinsights.com</a>
                        </div>

                        <!-- Card: Community -->
                        <div class="bg-white p-8 rounded-3xl border border-slate-100 shadow-sm transition-all hover:shadow-xl hover:shadow-blue-500/5 group">
                            <div class="w-12 h-12 rounded-2xl bg-slate-50 text-slate-600 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                            </div>
                            <h3 class="text-lg font-bold text-slate-900 mb-2">Join Community</h3>
                            <p class="text-slate-500 text-sm mb-4">Connect with thousands of fellow aspirants on our forum.</p>
                            <a href="#" class="text-slate-900 font-bold hover:text-blue-600 transition-colors">Join Discord →</a>
                        </div>
                    </div>
                </div>

                <!-- Right: Contact Form -->
                <div class="bg-white p-10 lg:p-16 rounded-[2.5rem] border border-slate-100 shadow-2xl shadow-blue-900/5">
                    <h2 class="text-2xl font-bold text-slate-900 mb-8">Send us a message</h2>
                    
                    <?php if (has_block('gravityforms/form') || has_block('contact-form-7/contact-form-7')) : ?>
                    <?php 
                    $content = get_the_content();
                    if (strpos($content, '<p>') === false && strpos($content, '<!-- wp:') === false) {
                        $Parsedown = new Parsedown();
                        $content = $Parsedown->text($content);
                    }
                    echo apply_filters('the_content', $content);
                    ?>
                    <?php else : ?>
                        <!-- Fallback Premium Styled Form (Static UI for demo) -->
                        <form action="#" method="POST" class="space-y-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="space-y-2">
                                    <label class="text-xs font-bold text-slate-400 uppercase tracking-widest pl-1">Full Name</label>
                                    <input type="text" placeholder="John Doe" class="w-full bg-slate-50 border-none rounded-2xl p-4 text-slate-900 focus:ring-4 focus:ring-blue-500/10 transition-all outline-none">
                                </div>
                                <div class="space-y-2">
                                    <label class="text-xs font-bold text-slate-400 uppercase tracking-widest pl-1">Email Address</label>
                                    <input type="email" placeholder="john@example.com" class="w-full bg-slate-50 border-none rounded-2xl p-4 text-slate-900 focus:ring-4 focus:ring-blue-500/10 transition-all outline-none">
                                </div>
                            </div>
                            <div class="space-y-2">
                                <label class="text-xs font-bold text-slate-400 uppercase tracking-widest pl-1">Subject</label>
                                <select class="w-full bg-slate-50 border-none rounded-2xl p-4 text-slate-900 focus:ring-4 focus:ring-blue-500/10 transition-all outline-none appearance-none">
                                    <option>Syllabus Inquiry</option>
                                    <option>Technical Issue</option>
                                    <option>Partnership</option>
                                    <option>Other</option>
                                </select>
                            </div>
                            <div class="space-y-2">
                                <label class="text-xs font-bold text-slate-400 uppercase tracking-widest pl-1">Your Message</label>
                                <textarea rows="6" placeholder="How can we help you?" class="w-full bg-slate-50 border-none rounded-2xl p-4 text-slate-900 focus:ring-4 focus:ring-blue-500/10 transition-all outline-none resize-none"></textarea>
                            </div>
                            <button type="button" class="w-full bg-slate-900 text-white font-bold py-5 rounded-2xl hover:bg-blue-600 shadow-xl shadow-blue-500/10 transform hover:-translate-y-1 transition-all">
                                Send Message
                            </button>
                        </form>
                    <?php endif; ?>
                </div>

            </div>
        </div>
    </main>
<?php endwhile; ?>

<?php get_footer(); ?>
