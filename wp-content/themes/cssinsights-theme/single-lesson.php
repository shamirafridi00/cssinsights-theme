<?php get_header(); ?>

<?php 
// --- DATA PREPARATION ---
while (have_posts()) : the_post();
    $post_id = get_the_ID();
    $chapter = get_post_meta($post_id, 'chapter_number', true);
    $time    = get_post_meta($post_id, 'estimated_reading_time', true);
    $markdown = get_post_meta($post_id, 'markdown_content', true);
    
    // Breadcrumbs
    $subject_term = null;
    $terms = get_the_terms($post_id, 'subject');
    if ($terms && !is_wp_error($terms)) $subject_term = $terms[0];

    // Syllabus
    $syllabus_data = [];
    if ($subject_term) {
        $args = [
            'post_type' => 'lesson',
            'posts_per_page' => -1,
            'tax_query' => [['taxonomy' => 'subject', 'field' => 'term_id', 'terms' => $subject_term->term_id]],
            'meta_key' => 'chapter_number', 'orderby' => 'meta_value_num', 'order' => 'ASC',
        ];
        $q = new WP_Query($args);
        while ($q->have_posts()) {
            $q->the_post();
            $syllabus_data[] = [
                'title' => get_the_title(),
                'permalink' => get_permalink(),
                'chapter' => get_post_meta(get_the_ID(), 'chapter_number', true),
                'isActive' => (get_the_ID() === $post_id)
            ];
        }
        wp_reset_postdata();
    }

    // Content & TOC
    $html_content = '';
    $toc_data = [];
    if ($markdown) {
        $markdown = preg_replace('/^https?:\/\/\S+\.(jpg|jpeg|png|gif|webp)(\?\S*)?$/m', '![]($0)', $markdown);
        $Parsedown = new Parsedown();
        $raw_html = $Parsedown->text($markdown);
        $raw_html = cssi_optimize_images_in_html($raw_html); // Iteration 5.5 optimization
        $html_content = preg_replace_callback('/(<h([2-3])>)(.*?)(<\/h[2-3]>)/i', function($m) use (&$toc_data) {
            $slug = sanitize_title(strip_tags($m[3]));
            $toc_data[] = ['level' => (int)$m[2], 'text' => strip_tags($m[3]), 'slug' => $slug];
            return "<h{$m[2]} id=\"$slug\" class=\"scroll-mt-32 relative group\">" . $m[3] . 
                   "<a href=\"#$slug\" class=\"absolute -left-6 opacity-0 group-hover:opacity-30 text-slate-400 no-underline\">#</a></h{$m[2]}>";
        }, $raw_html);
    }
?>

<!-- VUE APP -->
<div id="lesson-app" v-cloak class="bg-gray-50 min-h-screen text-slate-700 antialiased selection:bg-blue-100 selection:text-blue-900">
    
    <style>
        /* Lock comment textarea and style it to be premium */
        #commentform textarea {
            resize: none !important;
            border-radius: 1rem !important;
            border-color: #e2e8f0 !important;
            padding: 1rem !important;
            transition: all 0.3s ease;
        }
        #commentform textarea:focus {
            border-color: #3b82f6 !important;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1) !important;
            outline: none !important;
        }
        #commentform .submit {
            background-color: #0f172a !important;
            color: white !important;
            padding: 0.6rem 2rem !important;
            border-radius: 9999px !important;
            font-weight: 600 !important;
            transition: all 0.3s ease !important;
            cursor: pointer !important;
            border: none !important;
        }
        #commentform .submit:hover {
            background-color: #1e293b !important;
            transform: translateY(-1px);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }
    </style>
    
    <!-- HEADER -->
    <header class="bg-white border-b border-gray-200 relative z-20">
        <div class="max-w-[1440px] mx-auto px-6 py-8 lg:py-12">
            <div class="max-w-4xl">
                <!-- Breadcrumbs -->
                <?php cssi_breadcrumbs(); ?>

                <!-- Title -->
                <h1 class="text-4xl lg:text-6xl font-extrabold text-slate-900 tracking-tight leading-[1.1] mb-8">
                    <?php the_title(); ?>
                </h1>

                <!-- Featured Image (Iteration 5.5) -->
                <?php if (has_post_thumbnail()) : ?>
                    <div class="mb-10 rounded-3xl overflow-hidden shadow-2xl shadow-blue-500/10 border border-slate-100 max-h-[450px]">
                        <?php the_post_thumbnail('lesson-hero', ['class' => 'w-full h-full object-cover']); ?>
                    </div>
                <?php endif; ?>

                <!-- Meta -->
                <div class="flex flex-wrap gap-4 items-center text-sm text-slate-500 font-medium">
                    <div class="flex items-center gap-1.5 px-3 py-1 rounded-full bg-slate-100/80 border border-slate-200">
                        <svg class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        <span><?php echo esc_html($time); ?> min read</span>
                    </div>
                    <!-- Separator removed as requested -->
                    <span class="text-slate-300">|</span> 
                    <span>Updated <?php the_modified_date('F j, Y'); ?></span>
                </div>
            </div>
        </div>
    </header>

    <!-- CONTENT GRID -->
    <!-- Changed Grid to 2-8-2 for wider content (lg:col-span-8) -->
    <div class="max-w-[1600px] mx-auto px-6 py-12 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 relative z-10">
        
        <!-- LEFT: SYLLABUS -->
        <!-- Mobile: Order 1. Desktop: Order 1. Col-span 2 -->
        <aside class="lg:col-span-2 order-1">
             <!-- Increased Top Offset for Sticky -->
             <div class="lg:sticky lg:top-24 transition-all duration-300 z-10">
                
                <!-- Toggle Header (Optimized for Mobile) -->
                <div class="mb-4 flex justify-between items-center cursor-pointer lg:cursor-default group p-3 -mx-3 rounded-xl transition-all"
                     :class="{'bg-slate-50 border border-slate-100': isMobile && syllabusOpen, 'hover:bg-slate-50': isMobile}"
                     @click="toggleSyllabus">
                     <h3 class="text-xs font-bold uppercase tracking-wider transition-colors"
                         :class="(isMobile && syllabusOpen) ? 'text-blue-600' : 'text-slate-400 group-hover:text-slate-600'">
                        Course Syllabus
                     </h3>
                     <!-- Icon (Mobile Only) -->
                     <svg class="w-4 h-4 text-slate-400 transform transition-transform duration-300 lg:hidden" 
                          :class="syllabusOpen ? 'rotate-180 text-blue-600' : ''" 
                          fill="none" viewBox="0 0 24 24" stroke="currentColor">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                     </svg>
                </div>

                <!-- Syllabus Content -->
                <div class="overflow-hidden transition-all duration-300 origin-top"
                     style="transition-property: max-height, opacity;"
                     :class="(syllabusOpen || !isMobile) ? 'max-h-[80vh] lg:max-h-none opacity-100' : 'max-h-0 opacity-0'">
                     <nav class="relative border-l border-gray-100 ml-1.5 pl-3 py-1">
                         <ul class="space-y-1">
                             <li v-for="(lesson, idx) in syllabus" :key="idx" class="relative">
                                 <a :href="lesson.permalink" 
                                    class="group flex items-start py-2 px-2 -ml-2 text-sm leading-snug rounded-md transition-all duration-200"
                                    :class="lesson.isActive ? 'text-blue-700 font-semibold bg-blue-50/50' : 'text-slate-600 hover:text-slate-900 hover:bg-gray-50'">
                                    
                                    <div class="absolute left-[-17px] top-[14px] -translate-y-1/2 w-[7px] h-[7px] rounded-full ring-4 ring-white transition-all duration-300 z-10"
                                         :class="lesson.isActive ? 'bg-blue-600 scale-110' : 'bg-gray-200 group-hover:bg-gray-300'">
                                    </div>
                                    
                                    <span class="flex flex-col">
                                        <span class="text-[10px] text-slate-400 font-mono mb-0.5 group-hover:text-slate-500">CH {{ String(lesson.chapter).padStart(2, '0') }}</span>
                                        {{ lesson.title }}
                                    </span>
                                 </a>
                             </li>
                         </ul>
                     </nav>
                </div>
             </div>
        </aside>

        <!-- RIGHT: TOC -->
        <!-- Mobile: Order 2. Desktop: Order 3. Col-span 2 -->
        <aside class="lg:col-span-2 order-2 lg:order-3">
            <div class="lg:sticky lg:top-24 transition-all duration-300 z-10">
                 
                 <!-- Toggle Header (Optimized for Mobile) -->
                 <div class="mb-4 flex justify-between items-center cursor-pointer lg:cursor-default group p-3 -mx-3 rounded-xl transition-all"
                      :class="{'bg-slate-50 border border-slate-100': isMobile && tocOpen, 'hover:bg-slate-50': isMobile}"
                      @click="toggleToc">
                     <h3 class="text-xs font-bold uppercase tracking-wider transition-colors"
                         :class="(isMobile && tocOpen) ? 'text-blue-600' : 'text-slate-400 group-hover:text-slate-600'">
                        On This Page
                     </h3>
                     <svg class="w-4 h-4 text-slate-400 transform transition-transform duration-300 lg:hidden" 
                          :class="tocOpen ? 'rotate-180 text-blue-600' : ''" 
                          fill="none" viewBox="0 0 24 24" stroke="currentColor">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                     </svg>
                 </div>

                 <!-- TOC Content -->
                 <div v-if="toc.length > 0" 
                      class="overflow-hidden transition-all duration-300 origin-top"
                      style="transition-property: max-height, opacity;"
                      :class="(tocOpen || !isMobile) ? 'max-h-[80vh] lg:max-h-none opacity-100' : 'max-h-0 opacity-0'">
                    <ul class="border-l border-gray-200 ml-1.5 pl-3 space-y-2 py-1">
                        <li v-for="(item, i) in toc" :key="i">
                            <a :href="'#' + item.slug" 
                               class="block text-sm transition-colors duration-200"
                               :class="activeTocSlug === item.slug ? 'text-blue-600 font-medium translate-x-1' : 'text-slate-500 hover:text-blue-600'"
                               :style="item.level === 3 ? 'padding-left: 0.75rem' : ''">
                                {{ item.text }}
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </aside>

        <!-- CENTER: ARTICLE -->
        <!-- Mobile: Order 3. Desktop: Order 2. Col-span 8 -->
        <main class="lg:col-span-8 order-3 lg:order-2 min-w-0">
            <article class="prose prose-slate prose-lg lg:prose-xl mx-auto
                            max-w-[var(--max-width-content)]
                            prose-headings:font-bold prose-headings:text-slate-900 prose-headings:tracking-tight
                            prose-p:leading-[1.8] prose-p:text-slate-600 prose-p:mb-8
                            prose-a:text-blue-600 prose-a:no-underline prose-a:border-b prose-a:border-blue-200 hover:prose-a:border-blue-600 prose-a:transition-colors
                            prose-blockquote:border-l-4 prose-blockquote:border-blue-500 prose-blockquote:bg-blue-50/50 prose-blockquote:py-2 prose-blockquote:px-6 prose-blockquote:rounded-r-lg prose-blockquote:italic prose-blockquote:text-slate-700
                            prose-pre:bg-slate-900 prose-pre:shadow-xl prose-pre:rounded-2xl
                            prose-code:text-blue-600 prose-code:bg-blue-50 prose-code:px-1.5 prose-code:py-0.5 prose-code:rounded-md prose-code:before:content-none prose-code:after:content-none
                            prose-img:mx-auto prose-img:block prose-img:max-w-full prose-img:h-auto prose-img:object-contain
                            prose-img:rounded-3xl prose-img:shadow-[0_30px_60px_rgba(0,0,0,0.12)] prose-img:ring-1 prose-img:ring-slate-100
                            prose-img:transform prose-img:transition-transform prose-img:duration-700 hover:prose-img:scale-[1.01]
                            bg-white p-8 md:p-16 rounded-3xl border border-gray-100 shadow-[0_4px_30px_rgb(0,0,0,0.03)]"
                    v-pre>
                
                <?php echo $html_content ?: '<p class="text-slate-400 italic">Content coming soon...</p>'; ?>
            </article>

            <!-- Comments -->
            <?php if (comments_open() || get_comments_number()): ?>
                <div class="mt-12 pt-10 border-t border-gray-200">
                    <h3 class="text-xl font-bold text-slate-900 mb-6">Discussion</h3>
                    <div class="bg-white p-6 md:p-8 rounded-2xl border border-gray-100 shadow-[0_2px_15px_rgb(0,0,0,0.02)]" v-pre>
                        <?php comments_template(); ?>
                    </div>
                </div>
            <?php endif; ?>
        </main>

    </div>
</div>

<script>
    (function() {
        const { createApp, ref, onMounted, onUnmounted } = Vue;
        createApp({
            setup() {
                const syllabus = <?php echo json_encode($syllabus_data); ?>;
                const toc = <?php echo json_encode($toc_data); ?>;
                
                const isMobile = ref(false);
                const syllabusOpen = ref(false);
                const tocOpen = ref(false);
                const activeTocSlug = ref('');
                
                const checkMobile = () => {
                    isMobile.value = window.innerWidth < 1024;
                    if (!isMobile.value) {
                        // Force open states logically on desktop just in case
                        syllabusOpen.value = true;
                        tocOpen.value = true;
                    }
                };

                const toggleSyllabus = () => {
                    if (isMobile.value) syllabusOpen.value = !syllabusOpen.value;
                };

                const toggleToc = () => {
                    if (isMobile.value) tocOpen.value = !tocOpen.value;
                };

                // ScrollSpy Observer
                let observer = null;
                const setupObserver = () => {
                    const headings = document.querySelectorAll('main article h2, main article h3');
                    if (headings.length === 0) return;

                    const options = {
                        root: null,
                        rootMargin: '-100px 0px -60% 0px', // Hit zone around top of screen
                        threshold: 0
                    };

                    observer = new IntersectionObserver((entries) => {
                        entries.forEach(entry => {
                            if (entry.isIntersecting) {
                                activeTocSlug.value = entry.target.id;
                            }
                        });
                    }, options);

                    headings.forEach(heading => observer.observe(heading));
                };

                onMounted(() => {
                    checkMobile();
                    window.addEventListener('resize', checkMobile);
                    // Give time for DOM to render before observing
                    setTimeout(() => {
                        setupObserver();
                    }, 100);
                });

                onUnmounted(() => {
                    window.removeEventListener('resize', checkMobile);
                    if (observer) observer.disconnect();
                });

                return { 
                    syllabus, toc, 
                    syllabusOpen, tocOpen, 
                    isMobile, toggleSyllabus, toggleToc, 
                    activeTocSlug 
                }
            }
        }).mount('#lesson-app');
    })();
</script>

<?php endwhile; ?>
<?php get_footer(); ?>
