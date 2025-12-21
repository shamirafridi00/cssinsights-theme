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
            <div class="max-w-4xl mx-auto">
                <h1 class="text-4xl lg:text-7xl font-extrabold text-white tracking-tight leading-tight mb-6 drop-shadow-sm">
                    Master CSS Exam Preparation
                </h1>
                <p class="text-lg lg:text-2xl text-slate-300 font-medium leading-relaxed mb-10 max-w-2xl mx-auto">
                    Expertly curated lessons and syllabus coverage for International Relations, Current Affairs, and core CSS subjects.
                </p>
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

    <!-- Placeholder for Iteration 4.2 Subjects Grid -->
    <div id="subjects" class="py-20 bg-gray-50">
        <div class="max-w-[1440px] mx-auto px-6 text-center">
            <h2 class="text-3xl font-bold text-slate-900 mb-4">Choose Your Subject</h2>
            <p class="text-slate-600 mb-12">Select a subject to explore curated lessons and study materials.</p>
            <div class="p-12 border-2 border-dashed border-gray-200 rounded-3xl text-gray-400 italic">
                Subjects grid coming in next iteration...
            </div>
        </div>
    </div>
</main>

<?php get_footer(); ?>
