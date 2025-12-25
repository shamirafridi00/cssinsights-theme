<?php get_header(); ?>

<?php while (have_posts()) : the_post(); 
    $year = get_post_meta(get_the_ID(), '_mcq_year', true);
    $total = get_post_meta(get_the_ID(), '_mcq_total_questions', true);
    $difficulty = get_post_meta(get_the_ID(), '_mcq_difficulty', true);
    $subjects = get_the_terms(get_the_ID(), 'subject');
    $subject = (!empty($subjects) && !is_wp_error($subjects)) ? $subjects[0] : null;
    $subject_name = $subject ? $subject->name : 'General Knowledge';
?>

<main class="bg-slate-50 min-h-screen pb-24">
    
    <!-- Premium MCQ Header -->
    <header class="bg-slate-900 border-b border-slate-800 pt-32 pb-20 relative overflow-hidden">
        <!-- Abstract Decoration -->
        <div class="absolute top-0 right-0 w-1/2 h-full bg-gradient-to-l from-indigo-500/10 to-transparent pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 w-full h-px bg-gradient-to-r from-transparent via-indigo-500/50 to-transparent"></div>

        <div class="max-w-4xl mx-auto px-6 relative z-10">
            <!-- Breadcrumbs -->
            <nav class="mb-10 flex items-center gap-3 text-[10px] font-black uppercase tracking-[0.2em] text-slate-500">
                <a href="<?php echo home_url(); ?>" class="hover:text-white transition-colors">Home</a>
                <span class="w-1 h-1 rounded-full bg-slate-700"></span>
                <a href="<?php echo get_post_type_archive_link('mcq_set'); ?>" class="hover:text-white transition-colors">MCQ Bank</a>
                <span class="w-1 h-1 rounded-full bg-slate-700"></span>
                <span class="text-indigo-400"><?php echo esc_html($subject_name); ?></span>
            </nav>

            <div class="flex flex-wrap items-center gap-4 mb-8">
                <span class="px-3 py-1.5 rounded-lg bg-indigo-500 text-white text-[10px] font-black uppercase tracking-widest">
                    <?php echo $year ?: '2024'; ?>
                </span>
                <span class="px-3 py-1.5 rounded-lg bg-slate-800 text-slate-400 text-[10px] font-black uppercase tracking-widest border border-slate-700">
                    <?php echo $difficulty ?: 'Medium'; ?> Level
                </span>
                <span class="px-3 py-1.5 rounded-lg bg-slate-800 text-indigo-400 text-[10px] font-black uppercase tracking-widest border border-slate-700">
                    <?php echo $total ?: '20'; ?> Questions
                </span>
            </div>

            <h1 class="text-4xl md:text-5xl lg:text-6xl font-black text-white tracking-tight leading-[0.9] mb-8">
                <?php the_title(); ?>
            </h1>

            <div class="flex items-center gap-6 pt-8 border-t border-slate-800">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-2xl bg-indigo-600 flex items-center justify-center text-white shadow-lg shadow-indigo-600/20">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    </div>
                    <div>
                        <p class="text-[10px] font-black text-slate-500 uppercase tracking-widest leading-none mb-1">Estimated Time</p>
                        <p class="text-sm font-bold text-white"><?php echo ceil(($total ?: 20) * 0.75); ?> Minutes</p>
                    </div>
                </div>
                
                <!-- Timer Placeholder (Wow factor) -->
                <div id="mcq-timer" class="flex items-center gap-3 ml-auto px-6 py-3 bg-slate-800/50 rounded-2xl border border-slate-700/50 backdrop-blur-sm hidden md:flex">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span class="text-xs font-black text-slate-400 uppercase tracking-widest mr-2">Timer:</span>
                    <span id="timer-display" class="text-lg font-mono font-black text-white">00:00:00</span>
                </div>
            </div>
        </div>
    </header>

    <!-- Practice Content -->
    <div class="max-w-4xl mx-auto px-6 -mt-10 relative z-20">
        <!-- Floating Post-it / Progress -->
        <div class="sticky top-24 z-30 mb-8">
            <div class="bg-white/80 backdrop-blur-xl p-4 rounded-3xl shadow-2xl shadow-indigo-200/50 border border-indigo-100 flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 rounded-xl bg-indigo-600 text-white flex items-center justify-center font-black text-xs">
                        %
                    </div>
                    <div>
                        <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest leading-none mb-1">Score Progress</p>
                        <p id="score-counter" class="text-sm font-bold text-slate-900">0 / <?php echo $total ?: '20'; ?> Solved</p>
                    </div>
                </div>
                <button onclick="window.print()" class="px-4 py-2 bg-slate-900 text-white text-[10px] font-black uppercase tracking-widest rounded-xl hover:bg-indigo-600 transition-all flex items-center gap-2">
                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" /></svg>
                    Print PDF
                </button>
            </div>
        </div>

        <div class="prose prose-slate max-w-none">
            <?php the_content(); ?>
        </div>

        <!-- Detailed Explanations Bottom Note -->
        <div class="mt-16 p-10 bg-indigo-50 rounded-[3rem] border border-indigo-100 text-center relative overflow-hidden">
            <div class="absolute -top-10 -right-10 w-40 h-40 bg-indigo-100 rounded-full blur-3xl opacity-50"></div>
            <h3 class="text-xl font-bold text-indigo-900 mb-4 relative z-10">Mastered this set?</h3>
            <p class="text-indigo-700/70 mb-8 relative z-10">Systematic practice is the key to CSS success. Try another set from the same subject to solidify your concepts.</p>
            <div class="flex flex-wrap justify-center gap-4 relative z-10">
                <a href="<?php echo get_post_type_archive_link('mcq_set'); ?>" class="px-8 py-4 bg-indigo-600 text-white font-bold rounded-2xl shadow-xl shadow-indigo-600/20 hover:-translate-y-1 transition-all">
                    Browse All MCQs
                </a>
                <?php if ($subject) : ?>
                <a href="<?php echo get_term_link($subject); ?>" class="px-8 py-4 bg-white text-indigo-600 border border-indigo-200 font-bold rounded-2xl hover:bg-indigo-100 transition-all">
                    More <?php echo $subject_name; ?>
                </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</main>

<!-- Timer & Score Script -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    let startTime = Date.now();
    let solvedCount = 0;
    const totalQuestions = <?php echo $total ?: 'document.querySelectorAll(".mcq-card").length'; ?>;
    
    // Timer Logic
    setInterval(() => {
        let elapsed = Date.now() - startTime;
        let h = Math.floor(elapsed / 3600000);
        let m = Math.floor((elapsed % 3600000) / 60000);
        let s = Math.floor((elapsed % 60000) / 1000);
        
        document.getElementById('timer-display').innerText = 
            (h < 10 ? '0'+h : h) + ':' + (m < 10 ? '0'+m : m) + ':' + (s < 10 ? '0'+s : s);
    }, 1000);

    // Score Logic
    document.querySelectorAll('.mcq-reveal-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            if (!this.classList.contains('counted')) {
                solvedCount++;
                this.classList.add('counted');
                document.getElementById('score-counter').innerText = solvedCount + ' / ' + totalQuestions + ' Solved';
            }
        }, { once: true });
    });
});
</script>

<style>
    @media print {
        header, .sticky, button, .mcq-reveal-btn, .no-print { display: none !important; }
        .mcq-explanation { display: block !important; }
        .mcq-option[data-correct="true"] { background-color: #ecfdf5 !important; border: 2px solid #10b981 !important; color: #047857 !important; }
        main { background: white !important; }
        .max-w-4xl { max-width: 100% !important; margin: 0 !important; width: 100% !important; }
    }
</style>

<?php endwhile; ?>

<?php get_footer(); ?>
