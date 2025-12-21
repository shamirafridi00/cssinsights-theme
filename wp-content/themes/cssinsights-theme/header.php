<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Tailwind CSS with Typography Plugin -->
    <script src="https://cdn.tailwindcss.com?plugins=typography"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#f0f9ff',
                            100: '#e0f2fe',
                            500: '#0ea5e9',
                            600: '#0284c7',
                            900: '#0c4a6e',
                        }
                    },
                    maxWidth: {
                        '8xl': '88rem',
                    }
                }
            }
        }
    </script>
    <!-- Vue.js 3 -->
    <script src="https://unpkg.com/vue@3/dist/vue.global.js"></script>
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<header class="bg-white/80 backdrop-blur-md sticky top-0 z-50 border-b border-gray-100">
    <nav class="max-w-[1440px] mx-auto px-6 h-20 flex items-center justify-between">
        <div class="flex items-center gap-2">
            <a href="<?php echo home_url(); ?>" class="text-2xl font-black text-slate-900 tracking-tighter hover:text-blue-600 transition-colors">
                CSS<span class="text-blue-600">Insights</span>
            </a>
        </div>
        
        <div class="hidden md:flex items-center gap-8">
            <a href="<?php echo home_url(); ?>" class="text-sm font-bold text-slate-600 hover:text-slate-900 transition-colors uppercase tracking-widest">Home</a>
            <a href="#subjects" class="text-sm font-bold text-slate-600 hover:text-slate-900 transition-colors uppercase tracking-widest">Subjects</a>
            <a href="/lessons" class="text-sm font-bold text-slate-600 hover:text-slate-900 transition-colors uppercase tracking-widest">Lessons</a>
        </div>

        <div class="flex items-center gap-4">
            <a href="#" class="p-2 text-slate-400 hover:text-slate-900 transition-colors">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
            </a>
            <button class="md:hidden p-2 text-slate-400">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" /></svg>
            </button>
        </div>
    </nav>
</header>
