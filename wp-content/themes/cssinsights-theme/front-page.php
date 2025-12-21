<?php get_header(); ?>

<main id="primary" class="site-main">
    <!-- Hero Section -->
    <section class="hero-section relative py-20 lg:py-32 overflow-hidden bg-[linear-gradient(135deg,#1e293b_0%,#334155_100%)]">
        <!-- Decorative elements -->
        <div class="absolute inset-0 opacity-10">
            <div class="absolute top-0 -left-20 w-80 h-80 bg-blue-500 rounded-full blur-[100px]"></div>
            <div class="absolute bottom-0 -right-20 w-80 h-80 bg-slate-400 rounded-full blur-[100px]"></div>
        </div>

        <div class="max-w-[1440px] mx-auto px-6 relative z-10 text-center">
            <div class="max-w-4xl mx-auto animate-hero">
                <h1 class="text-4xl lg:text-7xl font-extrabold text-white tracking-tight leading-tight mb-6 drop-shadow-sm">
                    Master CSS Exam Preparation
                </h1>
                <p class="text-lg lg:text-2xl text-slate-300 font-medium leading-relaxed mb-10 max-w-2xl mx-auto">
                    Expertly curated lessons and syllabus coverage for International Relations, Current Affairs, and core CSS subjects.
                </p>

                <!-- Search Bar (Iteration 4.3) -->
                <div class="max-w-2xl mx-auto mb-12">
                    <form role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>" class="relative group">
                        <input type="search" 
                               name="s" 
                               placeholder="Search for lessons, topics, or chapters..." 
                               class="w-full h-16 pl-14 pr-6 bg-white/10 backdrop-blur-xl border border-white/20 rounded-full text-white placeholder-slate-400 focus:outline-none focus:ring-4 focus:ring-blue-500/30 focus:bg-white/20 transition-all duration-300 shadow-2xl"
                               value="<?php echo get_search_query(); ?>">
                        <div class="absolute left-5 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-blue-400 transition-colors">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                        <input type="hidden" name="post_type" value="lesson">
                    </form>
                </div>

                <div class="flex flex-col sm:flex-row justify-center items-center gap-4">
                    <a href="#subjects" class="px-8 py-4 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl transition-all duration-300 transform hover:-translate-y-1 shadow-lg hover:shadow-blue-500/25">
                        Browse Subjects
                    </a>
                    <a href="/lessons" class="px-8 py-4 bg-white/10 hover:bg-white/20 text-white font-bold rounded-xl transition-all duration-300 backdrop-blur-sm border border-white/10">
                        View All Lessons
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Knowledge Base (Iteration 7.5) -->
    <section class="py-24 bg-white">
        <div class="max-w-[1440px] mx-auto px-6">
            <div class="flex flex-col md:flex-row justify-between items-end mb-16 gap-8">
                <div class="max-w-2xl">
                    <span class="text-blue-600 font-black uppercase tracking-[0.3em] text-[10px] mb-4 block">Knowledge Base</span>
                    <h2 class="text-4xl lg:text-5xl font-black text-slate-900 tracking-tighter leading-none">Featured CSS <span class="text-blue-600">Deep Dives.</span></h2>
                </div>
                <a href="/lessons" class="text-sm font-bold text-slate-400 hover:text-blue-600 transition-colors uppercase tracking-widest border-b-2 border-slate-100 pb-1">View All Lessons</a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <?php
                $featured_lessons = new WP_Query([
                    'post_type' => 'lesson',
                    'posts_per_page' => 4,
                    'orderby' => 'rand'
                ]);
                if ($featured_lessons->have_posts()) : while ($featured_lessons->have_posts()) : $featured_lessons->the_post(); ?>
                    <div class="group relative">
                        <div class="mb-4 aspect-video rounded-2xl overflow-hidden bg-slate-100">
                            <?php if (has_post_thumbnail()) : the_post_thumbnail('medium', ['class' => 'w-full h-full object-cover group-hover:scale-110 transition-transform duration-700']); else : ?>
                                <div class="w-full h-full flex items-center justify-center text-slate-300">
                                    <svg class="w-10 h-10" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                </div>
                            <?php endif; ?>
                        </div>
                        <h4 class="font-bold text-slate-800 line-clamp-2 group-hover:text-blue-600 transition-colors mb-2"><?php the_title(); ?></h4>
                        <div class="flex items-center gap-2 text-[10px] font-bold text-slate-400 uppercase tracking-widest">
                            <?php 
                            $subject = get_the_terms(get_the_ID(), 'subject');
                            echo $subject ? $subject[0]->name : 'General';
                            ?>
                        </div>
                        <a href="<?php the_permalink(); ?>" class="absolute inset-0"></a>
                    </div>
                <?php endwhile; wp_reset_postdata(); endif; ?>
            </div>
        </div>
    </section>

    <!-- Subjects Grid (Iteration 4.2) -->
    <section id="subjects" class="py-24 bg-gray-50">
        <div class="max-w-[1440px] mx-auto px-6">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-3xl lg:text-4xl font-bold text-slate-900 mb-4 tracking-tight">Choose Your Subject</h2>
                <p class="text-lg text-slate-600">Select a subject to explore curated lessons and study materials designed for CSS excellence.</p>
            </div>

            <?php
            $subjects = get_terms([
                'taxonomy' => 'subject',
                'hide_empty' => false,
            ]);

            if (!empty($subjects) && !is_wp_error($subjects)) : ?>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <?php foreach ($subjects as $subject) : 
                        $lesson_count = $subject->count;
                        $subject_link = get_term_link($subject);
                        // Optional: Get a representative color or just use brand colors
                        ?>
                        <a href="<?php echo esc_url($subject_link); ?>" class="group block bg-white p-8 rounded-3xl border border-slate-200 shadow-sm transition-all duration-300 hover:shadow-xl hover:shadow-blue-500/10 hover:border-blue-200 hover:-translate-y-1">
                            <div class="flex flex-col h-full">
                                <div class="mb-6 inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 group-hover:bg-blue-600 group-hover:text-white transition-colors duration-300">
                                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                    </svg>
                                </div>
                                <h3 class="text-xl font-bold text-slate-900 mb-2 group-hover:text-blue-600 transition-colors">
                                    <?php echo esc_html($subject->name); ?>
                                </h3>
                                <p class="text-slate-500 text-sm mb-6 flex-grow">
                                    Explore the complete syllabus and comprehensive study notes for <?php echo esc_html($subject->name); ?>.
                                </p>
                                <div class="flex items-center justify-between mt-auto pt-6 border-t border-slate-50">
                                    <span class="text-xs font-bold text-slate-400 uppercase tracking-widest">
                                        <?php echo esc_html($lesson_count); ?> Lessons
                                    </span>
                                    <span class="text-blue-600 font-bold text-sm flex items-center gap-1 group-hover:gap-2 transition-all">
                                        Explore <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" /></svg>
                                    </span>
                                </div>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php else : ?>
                <div class="text-center p-12 bg-white rounded-3xl border border-slate-200 shadow-sm italic text-slate-400">
                    No subjects found. Please add subjects via the WordPress admin.
                </div>
            <?php endif; ?>
        </div>
    </section>
    <!-- Dynamic Academic Repository (Iteration 7.5) -->
    <section class="py-24 bg-white border-y border-slate-100">
        <div class="max-w-[1440px] mx-auto px-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <div>
                    <span class="px-4 py-1.5 rounded-lg bg-blue-50 text-blue-600 text-xs font-black uppercase tracking-widest mb-6 inline-block">Study Resources</span>
                    <h2 class="text-4xl lg:text-6xl font-black text-slate-900 tracking-tighter leading-none mb-6">
                        Past Papers & <span class="text-blue-600">Official Outlines.</span>
                    </h2>
                    <p class="text-lg text-slate-500 mb-10 leading-relaxed">
                        Beyond curated lessons, we provide a structured repository of official FPSC syllabi and solved past papers. Strategize your preparation with real exam data.
                    </p>
                    <div class="flex flex-wrap gap-4">
                        <a href="<?php echo home_url('/css-syllabus'); ?>" class="px-8 py-4 bg-slate-900 text-white font-bold rounded-2xl hover:bg-blue-600 transition-all shadow-xl shadow-slate-900/10">Browse Syllabus</a>
                        <a href="<?php echo home_url('/past-papers'); ?>" class="px-8 py-4 bg-white border border-slate-200 text-slate-900 font-bold rounded-2xl hover:border-blue-500 transition-all">Past Papers Hub</a>
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 group">
                    <!-- Feature Cards -->
                    <div class="p-8 rounded-[2rem] bg-slate-50 border border-slate-100 hover:bg-white hover:shadow-2xl transition-all duration-500">
                        <div class="w-12 h-12 rounded-2xl bg-white flex items-center justify-center mb-6 shadow-sm"><svg class="w-6 h-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg></div>
                        <h3 class="font-bold text-slate-900 mb-2">Smart Formatting</h3>
                        <p class="text-xs text-slate-500 leading-relaxed">Copies from PDF automatically transform into pro layouts.</p>
                    </div>
                    <div class="p-8 rounded-[2rem] bg-slate-50 border border-slate-100 hover:bg-white hover:shadow-2xl transition-all duration-500 sm:mt-12">
                        <div class="w-12 h-12 rounded-2xl bg-white flex items-center justify-center mb-6 shadow-sm"><svg class="w-6 h-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg></div>
                        <h3 class="font-bold text-slate-900 mb-2">Yearly Archive</h3>
                        <p class="text-xs text-slate-500 leading-relaxed">Papers organized by year and subject for easy drilling.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SEO Content Section: The CSS Guide (Iteration 7.5) -->
    <section class="py-24 bg-slate-50">
        <div class="max-w-[1440px] mx-auto px-6">
            <div class="bg-white rounded-[3rem] p-12 lg:p-24 shadow-sm border border-slate-200/50">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-16">
                    <div class="lg:col-span-2 prose prose-slate prose-lg max-w-none">
                        <h2 class="text-3xl lg:text-5xl font-black text-slate-900 tracking-tight mb-8">Ultimate Guide to <span class="text-blue-600">CSS Exam Preparation.</span></h2>
                        <p>
                            Preparing for the Central Superior Services (CSS) examination in Pakistan requires more than just academic knowledge; it demands a strategic mindset, consistent discipline, and access to high-quality study materials. At <strong>CSS Insights</strong>, we have built a digital ecosystem designed to streamline this journey for thousands of aspirants.
                        </p>
                        <h3>1. Understanding the FPSC Requirements</h3>
                        <p>
                            The first step in any successful CSS attempt is understanding the <strong>CSS Syllabus</strong>. The FPSC outlines six compulsory subjects (600 marks) and several optional groups from which you must select another 600 marks. Our platform provides the most comprehensive <strong>CSS exam course cover</strong>, ensuring that you don't miss a single topic. Most candidates fail not because of lack of effort, but because they prepare for the wrong topics. 
                        </p>
                        <h3>2. Subject Selection Strategy</h3>
                        <p>
                            Selecting your optional subjects is often the most critical decision in your <strong>CSS preparation</strong>. You should balance your personal interest with "scoring trends." Subjects like International Relations, Political Science, and Sociology are popular for their overlapping content, while pure sciences like Physics or Chemistry require a solid academic background.
                        </p>
                        <h3>3. The Power of Past Papers</h3>
                        <p>
                            One of the most effective techniques is to <strong>analyze past papers</strong>. By reviewing patterns from the last 10-15 years, you can identify recurring themes and the examiner's preferred focus areas. Our <strong>Past Papers Hub</strong> allows you to filter papers by year and subject, making your retrieval process lightning fast.
                        </p>
                        <h3>4. Mastering English Essay and Precis</h3>
                        <p>
                            These are the "make or break" papers. Thousands of candidates qualify for all other subjects but fail in English. Our lessons focus heavily on grammar, structure, and critical thinking. Mastering the art of the precis and building a coherent, logical argument in an essay are skills we prioritize in our guided lessons.
                        </p>
                        <h3>5. Current Affairs & Global Dynamics</h3>
                        <p>
                            Staying updated with national and international developments is essential. Your answers in Pakistan Affairs and Current Affairs must be backed by data, maps, and references to reputable journals. We provide periodic updates to ensure your <strong>CSS exam course cover</strong> remains relevant to today's geopolitical shifts.
                        </p>
                        <p>
                            Join thousands of aspirants who trust CSS Insights for their <strong>CSS preparation</strong>. With our expert-curated notes, official syllabus extracts, and exhaustive past papers archive, you don't just study—you strategize for success.
                        </p>
                    </div>
                    <div>
                        <div class="sticky top-24 space-y-12">
                            <!-- FAQ Component -->
                            <div id="home-faq" v-cloak>
                                <h3 class="text-xl font-black text-slate-900 mb-8 border-l-4 border-blue-600 pl-4 uppercase tracking-tighter">Frequently Asked Questions</h3>
                                <div class="space-y-4">
                                    <div v-for="(item, index) in faqs" :key="index" class="border-b border-slate-100 pb-4">
                                        <button @click="toggleFaq(index)" class="flex justify-between items-center w-full text-left font-bold text-slate-700 hover:text-blue-600 transition-colors py-2">
                                            <span>{{ item.q }}</span>
                                            <svg :class="{'rotate-180': openFaq === index}" class="w-4 h-4 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                                        </button>
                                        <div v-show="openFaq === index" class="mt-4 text-sm text-slate-500 leading-relaxed animate-in fade-in slide-in-from-top-2 duration-300">
                                            {{ item.a }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="p-8 rounded-3xl bg-blue-600 text-white shadow-2xl shadow-blue-500/20">
                                <h4 class="text-lg font-bold mb-4">Ready to Begin?</h4>
                                <p class="text-blue-100 text-sm mb-6">Join our newsletter to get weekly study plans and exam alerts directly in your inbox.</p>
                                <a href="#newsletter" class="block w-full py-4 bg-white text-blue-600 rounded-2xl text-center font-bold text-sm">Subscribe Now</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Homepage FAQ Vue setup -->
    <script>
        (function() {
            const { createApp, ref } = Vue;
            createApp({
                setup() {
                    const openFaq = ref(0);
                    const faqs = [
                        { q: "What is the best time to start CSS prep?", a: "Ideally, 8-10 months of consistent study is required. Focus on fundamentals first before moving to elective subjects." },
                        { q: "Are the syllabus outlines here official?", a: "Yes, all syllabus content is formatted directly from official FPSC documents for 100% accuracy." },
                        { q: "How often are past papers updated?", a: "We update our repository within 48 hours of any official exam being conducted." }
                    ];
                    const toggleFaq = (i) => {
                        openFaq.value = openFaq.value === i ? null : i;
                    };
                    return { openFaq, faqs, toggleFaq };
                }
            }).mount('#home-faq');
        })();
    </script>

    </main>
<?php get_footer(); ?>
