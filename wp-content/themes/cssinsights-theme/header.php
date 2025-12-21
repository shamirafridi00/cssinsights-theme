<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Critical CSS (Above-the-fold) -->
    <style>
        :root {
            --font-primary: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            --brand-blue: #0ea5e9;
        }
        body { font-family: var(--font-primary); background: #f8fafc; margin: 0; opacity: 0; transition: opacity 0.3s ease; }
        body.loaded { opacity: 1; }
        [v-cloak] { display: none; }
        header { background: rgba(255,255,255,0.8); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); border-bottom: 1px solid #f1f5f9; position: sticky; top: 0; z-index: 50; }
        .hero-section { background: linear-gradient(135deg,#1e293b 0%,#334155 100%); min-height: 400px; position: relative; overflow: hidden; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        .animate-hero { animation: fadeIn 0.8s ease-out forwards; }
    </style>

    <!-- Resource Hints -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="dns-prefetch" href="https://unpkg.com">
    
    <!-- Preload Critical Fonts -->
    <link rel="preload" href="https://fonts.gstatic.com/s/inter/v13/UcCO3FwrK3iLTeHuS_fvQtMwCp50KnMw2boKoduKmMEVuGkyMZhrib2Bg-4.woff2" as="font" type="font/woff2" crossorigin>

    <!-- Async Font Loading with Swap -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS (Remove defer to ensure template scripts can run immediately) -->
    <script src="https://cdn.tailwindcss.com?plugins=typography"></script>
    <script>
        window.addEventListener('load', () => { document.body.classList.add('loaded'); });
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: { 50: '#f0f9ff', 100: '#e0f2fe', 500: '#0ea5e9', 600: '#0284c7', 900: '#0c4a6e', }
                    },
                    maxWidth: { '8xl': '88rem', }
                }
            }
        }
    </script>
    <!-- Vue.js 3 (Remove defer) -->
    <script src="https://unpkg.com/vue@3/dist/vue.global.js"></script>
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div id="nav-app" v-cloak>
    <header class="bg-white/80 backdrop-blur-md sticky top-0 z-50 border-b border-gray-100">
        <nav class="max-w-[1440px] mx-auto px-6 h-20 flex items-center justify-between">
            <!-- Logo -->
            <div class="flex items-center gap-2">
                <a href="<?php echo home_url(); ?>" class="text-2xl font-black text-slate-900 tracking-tighter hover:text-blue-600 transition-colors">
                    CSS<span class="text-blue-600">Insights</span>
                </a>
            </div>
            
            <!-- Desktop Menu -->
            <div class="hidden md:flex items-center gap-8">
                <?php
                wp_nav_menu([
                    'theme_location' => 'primary-menu',
                    'container'      => false,
                    'menu_class'     => 'flex items-center gap-8',
                    'items_wrap'     => '<ul id="%1$s" class="%2$s">%3$s</ul>',
                    'fallback_cb'    => '__return_false',
                ]);
                ?>
                <!-- Fallback if menu not set -->
                <?php if (!has_nav_menu('primary-menu')) : ?>
                    <ul class="flex items-center gap-8 list-none">
                        <li><a href="<?php echo home_url(); ?>" class="text-xs font-bold text-slate-600 hover:text-slate-900 transition-colors uppercase tracking-widest">Home</a></li>
                        <li><a href="<?php echo home_url(); ?>#subjects" class="text-xs font-bold text-slate-600 hover:text-slate-900 transition-colors uppercase tracking-widest">Subjects</a></li>
                        <li><a href="<?php echo get_post_type_archive_link('lesson'); ?>" class="text-xs font-bold text-slate-600 hover:text-slate-900 transition-colors uppercase tracking-widest">Lessons</a></li>
                        <li><a href="<?php echo get_post_type_archive_link('syllabus'); ?>" class="text-xs font-bold text-slate-600 hover:text-slate-900 transition-colors uppercase tracking-widest">Syllabus</a></li>
                        <li><a href="<?php echo get_post_type_archive_link('past_paper'); ?>" class="text-xs font-bold text-slate-600 hover:text-slate-900 transition-colors uppercase tracking-widest">Past Papers</a></li>
                        <li><a href="<?php echo home_url('/about'); ?>" class="text-xs font-bold text-slate-600 hover:text-slate-900 transition-colors uppercase tracking-widest">About</a></li>
                        <li><a href="<?php echo home_url('/contact'); ?>" class="text-xs font-bold text-slate-600 hover:text-slate-900 transition-colors uppercase tracking-widest">Contact</a></li>
                    </ul>
                <?php endif; ?>
            </div>

            <!-- Header Actions & Search -->
            <div class="flex items-center gap-4">
                <!-- Overlay Search (Doesn't push layout) -->
                <div class="relative flex items-center justify-end">
                    <div :class="searchOpen ? 'w-64 lg:w-96 opacity-100 pointer-events-auto' : 'w-0 opacity-0 pointer-events-none'" 
                         class="absolute right-full mr-4 transition-all duration-500 ease-elastic">
                        <form role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>" class="relative">
                            <input type="search" ref="searchInput" name="s" 
                                   placeholder="Search assets..." 
                                   class="w-full bg-slate-100 border-2 border-slate-200 rounded-2xl py-2 pl-4 pr-10 text-sm focus:border-blue-500 focus:bg-white focus:ring-0 transition-all shadow-xl"
                                   value="<?php echo get_search_query(); ?>">
                            <input type="hidden" name="post_type" value="lesson">
                            <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                        </form>
                    </div>
                    
                    <button @click="toggleSearch" 
                            class="p-2.5 text-slate-500 hover:text-blue-600 transition-all rounded-2xl hover:bg-blue-50 relative z-10" 
                            aria-label="Toggle Search">
                        <svg v-if="!searchOpen" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                        <svg v-else class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                </div>

                <!-- Mobile Menu Toggle -->
                <button @click="mobileMenuOpen = !mobileMenuOpen" 
                        class="md:hidden p-2.5 text-slate-500 hover:text-slate-900 transition-colors rounded-2xl hover:bg-slate-100" 
                        aria-label="Menu">
                    <svg v-if="!mobileMenuOpen" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" /></svg>
                    <svg v-else class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>
        </nav>

        <!-- Mobile Menu Overlay (Refined Transition) -->
        <transition
            enter-active-class="transition duration-300 ease-out"
            enter-from-class="opacity-0 -translate-y-4"
            enter-to-class="opacity-100 translate-y-0"
            leave-active-class="transition duration-200 ease-in"
            leave-from-class="opacity-100 translate-y-0"
            leave-to-class="opacity-0 -translate-y-4"
        >
            <div v-if="mobileMenuOpen" 
                 class="md:hidden absolute top-20 left-0 w-full bg-white border-b border-gray-100 shadow-xl overflow-hidden z-40">
            <div class="px-6 py-8">
                <?php
                wp_nav_menu([
                    'theme_location' => 'primary-menu',
                    'container'      => false,
                    'menu_class'     => 'flex flex-col gap-6',
                    'fallback_cb'    => '__return_false',
                ]);
                ?>
                <?php if (!has_nav_menu('primary-menu')) : ?>
                    <ul class="flex flex-col gap-6 list-none">
                        <li><a href="<?php echo home_url(); ?>" class="text-lg font-bold text-slate-900 tracking-tight">Home</a></li>
                        <li><a href="<?php echo home_url(); ?>#subjects" class="text-lg font-bold text-slate-900 tracking-tight">Subjects</a></li>
                        <li><a href="<?php echo get_post_type_archive_link('lesson'); ?>" class="text-lg font-bold text-slate-900 tracking-tight">Lessons</a></li>
                        <li><a href="<?php echo get_post_type_archive_link('syllabus'); ?>" class="text-lg font-bold text-slate-900 tracking-tight">Syllabus</a></li>
                        <li><a href="<?php echo get_post_type_archive_link('past_paper'); ?>" class="text-lg font-bold text-slate-900 tracking-tight">Past Papers</a></li>
                        <li><a href="<?php echo home_url('/about'); ?>" class="text-lg font-bold text-slate-900 tracking-tight">About</a></li>
                        <li><a href="<?php echo home_url('/contact'); ?>" class="text-lg font-bold text-slate-900 tracking-tight">Contact</a></li>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <script>
        (function() {
            const { createApp, ref, nextTick } = Vue;
            createApp({
                setup() {
                    const mobileMenuOpen = ref(false);
                    const searchOpen = ref(false);
                    const searchInput = ref(null);

                    const toggleSearch = () => {
                        searchOpen.value = !searchOpen.value;
                        if (searchOpen.value) {
                            nextTick(() => {
                                searchInput.value?.focus();
                            });
                        }
                    };

                    return { mobileMenuOpen, searchOpen, searchInput, toggleSearch };
                }
            }).mount('#nav-app');
        })();
    </script>
</div>
