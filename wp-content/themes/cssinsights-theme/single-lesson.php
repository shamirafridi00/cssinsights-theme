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
        $html_content = preg_replace_callback('/(<h([2-3])>)(.*?)(<\/h[2-3]>)/i', function($m) use (&$toc_data) {
            $slug = sanitize_title(strip_tags($m[3]));
            $toc_data[] = ['level' => (int)$m[2], 'text' => strip_tags($m[3]), 'slug' => $slug];
            return "<h{$m[2]} id=\"$slug\" class=\"scroll-mt-32 relative group\">" . $m[3] . 
                   "<a href=\"#$slug\" class=\"absolute -left-6 opacity-0 group-hover:opacity-30 text-slate-400 no-underline\">#</a></h{$m[2]}>";
        }, $raw_html);
    }
?>

<!-- VUE APP -->
<div id="lesson-app" class="bg-gray-50 min-h-screen text-slate-700 antialiased selection:bg-blue-100 selection:text-blue-900">
    
    <!-- HEADER -->
    <header class="bg-white border-b border-gray-200">
        <div class="max-w-[1440px] mx-auto px-6 py-10 lg:py-16">
            <div class="max-w-4xl">
                <!-- Breadcrumbs -->
                <nav class="flex items-center text-sm font-medium text-slate-500 mb-6 space-x-2">
                    <a href="<?php echo home_url(); ?>" class="hover:text-slate-900 transition-colors">Home</a>
                    <span class="text-gray-300">/</span>
                    <?php if ($subject_term): ?>
                        <a href="<?php echo get_term_link($subject_term); ?>" class="hover:text-slate-900 transition-colors"><?php echo esc_html($subject_term->name); ?></a>
                        <span class="text-gray-300">/</span>
                    <?php endif; ?>
                    <span class="text-slate-900">Lesson <?php echo esc_html($chapter); ?></span>
                </nav>

                <!-- Title -->
                <h1 class="text-4xl lg:text-5xl font-extrabold text-slate-900 tracking-tight leading-[1.15] mb-6">
                    <?php the_title(); ?>
                </h1>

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
    <div class="max-w-[1600px] mx-auto px-6 py-12 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">
        
        <!-- LEFT: SYLLABUS -->
        <!-- Mobile: Order 1. Desktop: Order 1. Col-span 2 -->
        <aside class="lg:col-span-2 order-1">
             <div class="lg:sticky lg:top-8">
                <!-- Toggle (Visible on Mobile AND Desktop if we want collapsible? User said 'error to collapse'. Let's keep it mobile-only for now unless explicitly requested for desktop-focus mode, but I will make the CH text bigger first) -->
                <div class="lg:hidden mb-4 bg-white border border-gray-200 rounded-lg p-4 flex justify-between items-center cursor-pointer shadow-sm"
                     @click="mobileSyllabusOpen = !mobileSyllabusOpen">
                    <span class="font-bold text-slate-700">Course Syllabus</span>
                    <svg class="w-5 h-5 text-slate-400 transform transition-transform" :class="mobileSyllabusOpen ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                </div>

                <!-- Syllabus Content -->
                <div :class="{'hidden': !mobileSyllabusOpen, 'block': true}" class="lg:block transition-all duration-300">
                     <h3 class="hidden lg:block text-xs font-bold text-slate-400 uppercase tracking-wider mb-4 pl-3">Syllabus</h3>
                     
                     <nav class="relative">
                         <div class="absolute left-[11px] top-0 bottom-0 w-px bg-gray-200"></div>
                         <ul class="space-y-1">
                             <li v-for="(lesson, idx) in syllabus" :key="idx" class="relative">
                                 <a :href="lesson.permalink" 
                                    class="group flex items-start py-2.5 pl-8 pr-3 text-sm leading-snug rounded-md transition-all duration-200"
                                    :class="lesson.isActive ? 'bg-blue-50/50 text-blue-700 font-semibold' : 'text-slate-600 hover:text-slate-900 hover:bg-gray-100/50'">
                                    
                                    <div class="absolute left-[8px] top-[18px] -translate-y-1/2 w-[7px] h-[7px] rounded-full ring-4 ring-white transition-all duration-300 z-10"
                                         :class="lesson.isActive ? 'bg-blue-600 scale-110' : 'bg-gray-300 group-hover:bg-gray-400'">
                                    </div>
                                    
                                    <span>
                                        <!-- Increased size: text-xs instead of text-[10px] -->
                                        <span class="block text-xs text-slate-400 font-mono mb-0.5 group-hover:text-slate-500">
                                            CH {{ String(lesson.chapter).padStart(2, '0') }}
                                        </span>
                                        {{ lesson.title }}
                                    </span>
                                 </a>
                             </li>
                         </ul>
                     </nav>
                </div>
             </div>
        </aside>

        <!-- RIGHT: TOC (Moved in HTML to support Mobile Order 2) -->
        <!-- Mobile: Order 2. Desktop: Order 3. Col-span 2 -->
        <aside class="lg:col-span-2 order-2 lg:order-3">
            <div class="lg:sticky lg:top-8">
                 <!-- Mobile Toggle TOC -->
                 <div class="lg:hidden mb-6 bg-white border border-gray-200 rounded-lg p-4 flex justify-between items-center cursor-pointer shadow-sm"
                      @click="mobileTocOpen = !mobileTocOpen">
                     <span class="font-bold text-slate-700">On This Page</span>
                     <svg class="w-5 h-5 text-slate-400 transform transition-transform" :class="mobileTocOpen ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                 </div>

                 <!-- TOC Content -->
                 <div v-if="toc.length > 0" 
                      :class="{'hidden': !mobileTocOpen, 'block': true}" 
                      class="lg:block transition-all duration-300">
                    <h3 class="hidden lg:block text-xs font-bold text-slate-400 uppercase tracking-wider mb-4 pl-3">On This Page</h3>
                    <ul class="border-l border-gray-200 ml-1 space-y-0.5">
                        <li v-for="(item, i) in toc" :key="i">
                            <a :href="'#' + item.slug" 
                               class="block py-1.5 pl-4 text-sm text-slate-500 hover:text-blue-600 hover:border-l-2 hover:border-blue-600 -ml-[1px] transition-all duration-200"
                               :class="{'pl-8': item.level === 3}">
                                {{ item.text }}
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </aside>

        <!-- CENTER: ARTICLE -->
        <!-- Mobile: Order 3. Desktop: Order 2. Col-span 8 (Wider) -->
        <main class="lg:col-span-8 order-3 lg:order-2 min-w-0">
            <article class="prose prose-slate prose-xl max-w-none 
                            prose-headings:font-bold prose-headings:text-slate-900 prose-headings:tracking-tight
                            prose-p:leading-relaxed prose-p:text-slate-600
                            prose-a:text-blue-600 prose-a:no-underline prose-a:border-b prose-a:border-blue-200 hover:prose-a:border-blue-600 prose-a:transition-colors
                            prose-pre:bg-slate-900 prose-pre:shadow-lg prose-pre:rounded-xl
                            prose-img:rounded-xl prose-img:shadow-md
                            bg-white p-6 md:p-12 rounded-2xl border border-gray-100 shadow-[0_2px_20px_rgb(0,0,0,0.02)]"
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
    const { createApp, ref, onMounted } = Vue;
    createApp({
        setup() {
            const syllabus = <?php echo json_encode($syllabus_data); ?>;
            const toc = <?php echo json_encode($toc_data); ?>;
            const mobileSyllabusOpen = ref(false); 
            const mobileTocOpen = ref(false); // New Toggle for TOC
            const mounted = ref(false);

            onMounted(() => {
                setTimeout(() => { mounted.value = true; }, 50);
            });

            return { syllabus, toc, mobileSyllabusOpen, mobileTocOpen, mounted }
        }
    }).mount('#lesson-app');
</script>

<?php endwhile; ?>
<?php get_footer(); ?>
