<?php
if (post_password_required()) {
    return;
}
?>

<div id="comments" class="comments-area mt-16 pt-12 border-t border-slate-100">

    <?php if (have_comments()) : ?>
        <h2 class="text-2xl font-bold text-slate-900 mb-10 flex items-center gap-3">
            <span class="w-10 h-10 rounded-xl bg-blue-600 text-white flex items-center justify-center text-sm shadow-lg shadow-blue-500/20">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" /></svg>
            </span>
            Community Discussion
            <span class="text-slate-400 font-normal text-lg">(<?php echo get_comments_number(); ?>)</span>
        </h2>

        <ul class="space-y-8 mb-12">
            <?php
            wp_list_comments(array(
                'style'       => 'ul',
                'short_ping'  => true,
                'avatar_size' => 48,
                'callback'    => function($comment, $args, $depth) {
                    ?>
                    <li id="comment-<?php comment_ID(); ?>" <?php comment_class('group'); ?>>
                        <div class="flex gap-4 sm:gap-6">
                            <!-- Avatar -->
                            <div class="flex-shrink-0">
                                <?php echo get_avatar($comment, 48, '', '', array('class' => 'rounded-xl shadow-sm ring-1 ring-slate-100')); ?>
                            </div>
                            
                            <!-- Content -->
                            <div class="flex-grow">
                                <div class="bg-white border border-slate-200 rounded-2xl p-5 sm:p-6 transition-all duration-300 group-hover:border-blue-200 group-hover:shadow-xl group-hover:shadow-blue-500/5">
                                    <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                                        <div class="flex items-center gap-2">
                                            <span class="font-bold text-slate-900"><?php comment_author(); ?></span>
                                            <?php if ($comment->user_id === get_the_author_meta('ID')) : ?>
                                                <span class="px-2 py-0.5 rounded-md bg-blue-50 text-blue-600 text-[10px] font-bold uppercase tracking-wider">Instructor</span>
                                            <?php endif; ?>
                                            <span class="text-xs text-slate-400 font-medium"><?php printf(__('%1$s at %2$s'), get_comment_date(), get_comment_time()); ?></span>
                                        </div>
                                        <div class="reply text-xs font-bold text-blue-600 uppercase tracking-widest opacity-0 group-hover:opacity-100 transition-opacity">
                                            <?php comment_reply_link(array_merge($args, array('depth' => $depth, 'max_depth' => $args['max_depth']))); ?>
                                        </div>
                                    </div>
                                    
                                    <?php if ('0' == $comment->comment_approved) : ?>
                                        <div class="bg-amber-50 border-l-4 border-amber-400 p-3 mb-4 rounded-r-lg flex items-center gap-3">
                                            <svg class="w-4 h-4 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                            <p class="text-[12px] text-amber-700 font-medium italic">Awaiting moderation to prevent spam.</p>
                                        </div>
                                    <?php endif; ?>

                                    <div class="prose prose-slate prose-sm max-w-none text-slate-600 leading-relaxed">
                                        <?php comment_text(); ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>
                    <?php
                }
            ));
            ?>
        </ul>

        <?php if (get_comment_pages_count() > 1 && get_option('page_comments')) : ?>
            <nav class="flex justify-center mb-12">
                <?php paginate_comments_links(array(
                    'prev_text' => '<span class="px-4 py-2 bg-white border border-slate-200 rounded-lg text-sm font-bold text-slate-600 hover:text-blue-600 hover:border-blue-200 transition-all transition-colors">&larr; Older</span>',
                    'next_text' => '<span class="px-4 py-2 bg-white border border-slate-200 rounded-lg text-sm font-bold text-slate-600 hover:text-blue-600 hover:border-blue-200 transition-all transition-colors">Newer &rarr;</span>',
                )); ?>
            </nav>
        <?php endif; ?>

    <?php endif; ?>

    <?php if (comments_open()) : ?>
        <div class="bg-slate-50 border border-slate-100 rounded-3xl p-8 md:p-12">
            <?php
            comment_form(array(
                'title_reply'          => 'Leave a Comment',
                'title_reply_to'       => 'Reply to %s',
                'id_form'              => 'commentform',
                'class_form'           => 'space-y-6',
                'comment_field'        => '<div class="space-y-2"><label for="comment" class="text-sm font-bold text-slate-700 uppercase tracking-wider">Your Message</label><textarea id="comment" name="comment" rows="6" class="w-full bg-white border border-slate-200 rounded-2xl p-4 text-slate-900 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all outline-none" required></textarea></div>',
                'fields'               => array(
                    'author' => '<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6"><div class="space-y-2"><label for="author" class="text-sm font-bold text-slate-700 uppercase tracking-wider">Full Name</label><input id="author" name="author" type="text" class="w-full bg-white border border-slate-200 rounded-2xl p-4 text-slate-900 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all outline-none" placeholder="John Doe" required></div>',
                    'email'  => '<div class="space-y-2"><label for="email" class="text-sm font-bold text-slate-700 uppercase tracking-wider">Email Address</label><input id="email" name="email" type="email" class="w-full bg-white border border-slate-200 rounded-2xl p-4 text-slate-900 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all outline-none" placeholder="john@example.com" required></div></div>',
                ),
                'submit_button'        => '<button type="submit" class="inline-flex items-center gap-2 bg-slate-900 text-white font-bold py-4 px-10 rounded-2xl hover:bg-blue-600 hover:shadow-xl hover:shadow-blue-500/20 transform hover:-translate-y-1 transition-all">Post Comment <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg></button>',
                'submit_field'         => '<div class="form-submit">%1$s %2$s</div>',
                'comment_notes_before' => '<p class="text-slate-500 text-sm mb-6">Your email address will not be published. Required fields are marked *</p>',
            ));
            ?>
        </div>
    <?php endif; ?>

</div>
