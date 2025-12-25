<?php
/**
 * Generate All Sample Content (Papers, Solutions, MCQs)
 * Run with: wp eval-file generate-all-sample-content.php
 */

// 1. Setup Subjects
// Ensure subjects exist or use IDs. Since we are in WP environment, we can fetch them.
function cssi_get_term_id($slug) {
    $term = get_term_by('slug', $slug, 'subject');
    if ($term) return $term->term_id;
    return 0;
}

$subjects = [
    'political-science' => cssi_get_term_id('political-science'),
    'international-relations' => cssi_get_term_id('international-relations'),
    // English Precis sometimes has different slugs, check logic
    'english-precis' => cssi_get_term_id('english-precis-and-composition') ?: cssi_get_term_id('english-precis-composition'), 
    'pakistan-affairs' => cssi_get_term_id('pakistan-affairs'),
    'current-affairs' => cssi_get_term_id('current-affairs'),
    'islamic-studies' => cssi_get_term_id('islamic-studies'),
    'general-science' => cssi_get_term_id('general-science-ability'),
    'computer-science' => cssi_get_term_id('computer-science'),
];

echo "--- Generating Past Papers ---\n";

$papers = [
    [
        'title' => 'Political Science Paper I 2024',
        'subject' => $subjects['political-science'],
        'year' => '2024',
        'content' => "# PART-I (MCQs)
(COMPULSORY)

**Q.1. Select the best option/answer and fill in the appropriate Circle on the OMR Answer Sheet. (20x1=20)**

# PART-II
**NOTE: (i) Part-II is to be attempted on the separate Answer Book.**
**(ii) Attempt ONLY FOUR questions from PART-II. ALL questions carry EQUAL marks.**

**Q.2.** Discuss the key features of Plato's ideal state. How does it differ from Aristotle's polity? (20)

**Q.3.** Compare and contrast the social contract theories of Hobbes, Locke, and Rousseau. (20)

**Q.4.** 'Power corrupts and absolute power corrupts absolutely'. Discuss this statement with reference to Lord Acton's views on liberty. (20)

**Q.5.** Explain the concept of 'Sovereignty' in Islam. How is it different from the Western concept of sovereignty? (20)

**Q.6.** Define Political Party. Discuss the functions of political parties in a modern democratic state. (20)

**Q.7.** Write a comprehensive note on the 'Rights and Duties' of a citizen in a state. (20)

**Q.8.** Write short notes on ANY TWO of the following: (10 each)
(a) Public Opinion
(b) Fascism
(c) Local Self Government"
    ],
    [
        'title' => 'International Relations Paper I 2024',
        'subject' => $subjects['international-relations'],
        'year' => '2024',
        'content' => "# PART-I (MCQs)
(COMPULSORY)

**Q.1. Select the best option/answer and fill in the appropriate Circle on the OMR Answer Sheet. (20x1=20)**

# PART-II
**NOTE: (i) Part-II is to be attempted on the separate Answer Book.**
**(ii) Attempt ONLY FOUR questions from PART-II. ALL questions carry EQUAL marks.**

**Q.2.** Define International Relations. Discuss its scope and nature in the contemporary world. (20)

**Q.3.** Critically examine the 'Realist' theory of International Relations. What are its main assumptions? (20)

**Q.4.** The League of Nations failed to prevent the Second World War. Discuss the causes of its failure. (20)

**Q.5.** Explain the concept of 'Balance of Power'. Is it still relevant in the nuclear age? (20)

**Q.6.** Discuss the role of the United Nations in conflict resolution with special reference to the Kashmir dispute. (20)

**Q.7.** Analyze the foreign policy of Pakistan vis-a-vis its relations with neighboring countries. (20)

**Q.8.** Write short notes on ANY TWO of the following: (10 each)
(a) Diplomacy
(b) National Interest
(c) Cold War"
    ],
    [
        'title' => 'English (Precis & Composition) 2024',
        'subject' => $subjects['english-precis'],
        'year' => '2024',
        'content' => "**Q.1.** Write a Precis of the following passage and suggest a suitable title: (20)

The psychological causes of unhappiness, it is clear, are many and various. But all have something in common. The typical unhappy man is one who, having been deprived in youth of some normal satisfaction, has come to value this one kind of satisfaction more than any other, and has therefore given his life a one-sided direction, together with a quite undue emphasis upon the achievement as opposed to the activities connected with it. There is, however, a further development which is very common in the present day. A man may feel so completely thwarted that he seeks no form of satisfaction, but only distraction and oblivion. He then becomes a devotee of 'pleasure'. That is to say, he seeks to make life bearable by becoming less alive. Drunkenness, for example, is temporary suicide; the happiness that it brings is merely negative, a momentary cessation of unhappiness. The narcissist and the megalomaniac believe that happiness is possible, though they may adopt mistaken means of achieving it; but the man who seeks intoxication, in whatever form, has given up hope except in oblivion. In this case the first thing to be done is to persuade him that happiness is desirable. Men who are unhappy, like men who sleep badly, are always proud of the fact. Perhaps their pride is like that of the fox who had lost his tail; if so, the way to cure it is to point out to them how their new tail can be grown.

**Q.2.** Read the following passage carefully and answer the questions given at the end: (20)

**Q.3.** Correct ONLY FIVE of the following: (10)
(a) He is one of those men who is always in a hurry.
(b) I have read the two first chapters of the book.
(c) The climate of Multan is hotter than Lahore.
(d) He died from cholera.
(e) I prefer walking than swimming.
(f) Unless you do not work hard, you cannot fail.
(g) A large number of students was present.
(h) He gave me many advices.

**Q.4.** (a) Use ONLY FIVE of the following idioms in sentences of your own: (10)
(i) To bury the hatchet
(ii) To fish in troubled waters
(iii) A white elephant
(iv) To turn a deaf ear
(v) To call a spade a spade
(vi) To leave no stone unturned
(vii) A wild goose chase
(viii) To nip in the bud
"
    ],
    [
        'title' => 'Pakistan Affairs 2023',
        'subject' => $subjects['pakistan-affairs'],
        'year' => '2023',
        'content' => "# PART-I (MCQs)
(COMPULSORY)

**Q.1. Select the best option/answer and fill in the appropriate Circle on the OMR Answer Sheet. (20x1=20)**

# PART-II
**NOTE: (i) Part-II is to be attempted on the separate Answer Book.**
**(ii) Attempt ONLY FOUR questions from PART-II. ALL questions carry EQUAL marks.**

**Q.2.** Discuss the role of Sir Syed Ahmed Khan in the educational and social uplift of Indian Muslims. (20)

**Q.3.** Analyze the Fourteen Points of Quaid-e-Azam Muhammad Ali Jinnah. How did they safeguard Muslim interests? (20)

**Q.4.** Critically evaluate the causes of the separation of East Pakistan in 1971. (20)

**Q.5.** Discuss the main features of the 1973 Constitution of Pakistan. (20)

**Q.6.** Pakistan's economy is facing severe challenges. Suggest measures for economic revival. (20)

**Q.7.** Discuss the geostrategic importance of Pakistan in the region. (20)

**Q.8.** Write short notes on ANY TWO of the following: (10 each)
(a) The Objective Resolution 1949
(b) The Simla Agreement 1972
(c) CPEC"
    ],
    [
        'title' => 'Current Affairs 2023',
        'subject' => $subjects['current-affairs'],
        'year' => '2023',
        'content' => "# PART-I (MCQs)
(COMPULSORY)

**Q.1. Select the best option/answer and fill in the appropriate Circle on the OMR Answer Sheet. (20x1=20)**

# PART-II
**NOTE: (i) Part-II is to be attempted on the separate Answer Book.**
**(ii) Attempt ONLY FOUR questions from PART-II. ALL questions carry EQUAL marks.**

**Q.2.** Discuss the impact of Climate Change on Pakistan. What measures should be taken to mitigate its effects? (20)

**Q.3.** Analyze the US-China rivalry and its implications for global politics. (20)

**Q.4.** The Russia-Ukraine conflict has reshaped the geopolitical landscape of Europe. Discuss. (20)

**Q.5.** Discuss the challenges and prospects of the Shanghai Cooperation Organization (SCO). (20)

**Q.6.** Critically examine the energy crisis in Pakistan and suggest viable solutions. (20)

**Q.7.** Discuss the role of social media in shaping public opinion in modern times. (20)

**Q.8.** Write short notes on ANY TWO of the following: (10 each)
(a) Artificial Intelligence
(b) Globalization
(c) Fourth Industrial Revolution"
    ]
];

foreach ($papers as $paper) {
    if (get_page_by_title($paper['title'], OBJECT, 'past_paper')) {
        echo "Skipping Paper: {$paper['title']} (Existing)\n";
        continue;
    }

    $post_id = wp_insert_post([
        'post_title'   => $paper['title'],
        'post_content' => $paper['content'],
        'post_status'  => 'publish',
        'post_type'    => 'past_paper',
        'post_author'  => 1
    ]);

    if (!is_wp_error($post_id)) {
        update_post_meta($post_id, '_pp_year', $paper['year']);
        
        $subj_id = (int)$paper['subject'];
        if ($subj_id > 0) {
            wp_set_object_terms($post_id, $subj_id, 'subject');
        } else {
             echo "Warning: Subject not found for {$paper['title']}\n";
        }
        echo "Created Paper: {$paper['title']} (ID: $post_id)\n";
    } else {
        echo "Error creating {$paper['title']}: " . $post_id->get_error_message() . "\n";
    }
}

echo "\n--- Generating Solutions ---\n";

$solutions = [
    [
        'paper_title' => 'Political Science Paper I 2024',
        'solution_title' => 'Solution: Political Science Paper I 2024',
        'content' => "# Solution & Analysis

## Q.1. MCQs Key
1. A
2. C
...

## Q.2. Plato's Ideal State vs. Aristotle's Polity
**Key Points:**
- **Plato (Republic):** Rule by Philosopher Kings...
- **Aristotle (Politics):** Rule by the middle class...
"
    ],
    [
        'paper_title' => 'International Relations Paper I 2024',
        'solution_title' => 'Solution: IR Paper I 2024',
        'content' => "# Solution Breakdown
## Q.2. Scope of IR
- **Definition:** Study of relationships between states...
"
    ]
];

foreach ($solutions as $sol) {
    // Find the paper
    $paper = get_page_by_title($sol['paper_title'], OBJECT, 'past_paper');
    
    if (!$paper) {
        // Try searching for it?
        echo "Paper not found for solution: {$sol['paper_title']}\n";
        continue;
    }

    if (get_page_by_title($sol['solution_title'], OBJECT, 'paper_solution')) {
        echo "Skipping Solution: {$sol['solution_title']} (Existing)\n";
        continue;
    }

    $post_id = wp_insert_post([
        'post_title'   => $sol['solution_title'],
        'post_content' => $sol['content'],
        'post_status'  => 'publish',
        'post_type'    => 'paper_solution',
        'post_author'  => 1
    ]);

    if (!is_wp_error($post_id)) {
        update_post_meta($post_id, '_solution_paper_id', $paper->ID);
        // Copy subjects from paper
        $terms = wp_get_object_terms($paper->ID, 'subject', ['fields' => 'ids']);
        wp_set_object_terms($post_id, $terms, 'subject');
        
        echo "Created Solution: {$sol['solution_title']} (Linked to Paper ID: {$paper->ID})\n";
    } else {
        echo "Error creating solution: " . $post_id->get_error_message() . "\n";
    }
}

echo "\n--- Generating MCQ Sets ---\n";

$mcq_sets = [
    [
        'title' => 'Islamic Studies MCQs 2024 (Set 1)',
        'subject' => $subjects['islamic-studies'],
        'year' => '2024',
        'difficulty' => 'Medium',
        'total' => 10,
        'content' => "1. The Holy Quran was revealed over a period of:
(A) 20 years
(B) 23 years
(C) 25 years
(D) 27 years
Answer: B
Explanation: The revelation of the Quran began in 610 AD and ended in 632 AD, spanning approximately 23 years.

2. The first migration of the Companions was to:
(A) Abyssinia
(B) Medina
(C) Taif
(D) Yemen
Answer: A
"
    ],
    [
        'title' => 'General Science MCQs Exam Prep',
        'subject' => $subjects['general-science'],
        'year' => '2024',
        'difficulty' => 'Easy',
        'total' => 10,
        'content' => "1. The sun is a:
(A) Planet
(B) Star
(C) Satellite
(D) Asteroid
Answer: B
"
    ],
    [
        'title' => 'Pakistan Affairs History MCQs',
        'subject' => $subjects['pakistan-affairs'],
        'year' => '2023',
        'difficulty' => 'Hard',
        'total' => 8,
        'content' => "1. The Lucknow Pact was signed in:
(A) 1915
(B) 1916
(C) 1917
(D) 1918
Answer: B
"
    ],
    [
        'title' => 'Current Affairs 2024 Quiz',
        'subject' => $subjects['current-affairs'],
        'year' => '2024',
        'difficulty' => 'Medium',
        'total' => 5,
        'content' => "1. Who is the current Secretary General of the UN?
(A) Ban Ki-moon
(B) Antonio Guterres
(C) Kofi Annan
(D) Boutros Boutros-Ghali
Answer: B
"
    ],
    [
        'title' => 'English Vocabulary Challenge 2024',
        'subject' => $subjects['english-precis'],
        'year' => '2024',
        'difficulty' => 'Hard',
        'total' => 5,
        'content' => "1. Choose the synonym of: **Obfuscate**
(A) Clarify
(B) Confuse
(C) Illuminate
(D) Expose
Answer: B
Explanation: Obfuscate means to bewilder or render obscure.

2. Choose the antonym of: **Ephemeral**
(A) Short-lived
(B) Transitory
(C) Eternal
(D) Fleeting
Answer: C
Explanation: Ephemeral means lasting for a very short time.

3. Complete the idiom: To leave no stone _______
(A) unturned
(B) unrolled
(C) moved
(D) thrown
Answer: A

4. Analogy -> Lion : Roar :: Snake : ?
(A) Hiss
(B) Bark
(C) Bleat
(D) Trumpet
Answer: A

5. One who hates mankind is called a:
(A) Philanthropist
(B) Misogynist
(C) Misanthrope
(D) Altruist
Answer: C"
    ],
    [
        'title' => 'Computer Science Fundamentals',
        'subject' => $subjects['computer-science'],
        'year' => '2023',
        'difficulty' => 'Medium',
        'total' => 5,
        'content' => "1. The brain of the computer is:
(A) RAM
(B) Hard Drive
(C) CPU
(D) Motherboard
Answer: C

2. Which is NOT an Operating System?
(A) Windows
(B) Linux
(C) Oracle
(D) macOS
Answer: C
Explanation: Oracle is a database management system.

3. HTML stands for:
(A) Hyper Text Markup Language
(B) High Tech Markup Language
(C) Hyper Transfer Markup Language
(D) Home Tool Markup Language
Answer: A

4. 1 Byte is equal to:
(A) 4 bits
(B) 8 bits
(C) 16 bits
(D) 32 bits
Answer: B

5. Which protocol is used to browse websites?
(A) FTP
(B) SMTP
(C) HTTP
(D) TCP
Answer: C"
    ]
];

foreach ($mcq_sets as $item) {
    if (get_page_by_title($item['title'], OBJECT, 'mcq_set')) {
        echo "Skipping MCQ: {$item['title']} (Existing)\n";
        continue;
    }

    $post_id = wp_insert_post([
        'post_title'   => $item['title'],
        'post_content' => $item['content'],
        'post_status'  => 'publish',
        'post_type'    => 'mcq_set',
        'post_author'  => 1
    ]);

    if (!is_wp_error($post_id)) {
        update_post_meta($post_id, '_mcq_year', $item['year']);
        update_post_meta($post_id, '_mcq_total_questions', $item['total']);
        update_post_meta($post_id, '_mcq_difficulty', $item['difficulty']);
        
        $subj_id = (int)$item['subject'];
        if ($subj_id > 0) {
            wp_set_object_terms($post_id, $subj_id, 'subject');
        }
        
        echo "Created MCQ Set: {$item['title']} (ID: $post_id)\n";
    } else {
        echo "Error creating {$item['title']}: " . $post_id->get_error_message() . "\n";
    }
}

echo "All Sample Content Verification Done!\n";
