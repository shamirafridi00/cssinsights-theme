# Epic 10: UI Refinements, Past Papers Restructuring & MCQs System

## Epic Goal

Enhance user experience through UI spacing fixes, restructure past papers with separate solutions management, and implement a comprehensive MCQs system for CSS exam preparation.

## Epic Story Points: 34 points

---

## Story 1: UI Spacing and Visual Refinements

**Story Points**: 5 points  
**Priority**: High (Quick wins, user-facing issues)

### Goal

Fix spacing and visual issues across multiple archive pages to improve readability and visual hierarchy.

### Iterations

#### Iteration 1.1: Fix Lessons Archive Spacing

**Acceptance Criteria:**

- [ ] "Latest Lessons" heading has 3-4rem margin-top from hero section
- [ ] Hero section and content have clear visual separation
- [ ] Responsive spacing works on mobile, tablet, desktop
- [ ] No layout shifts or overflow issues

**Files to Modify:**

- `archive-lesson.php` (line 29-30)

**Changes:**

```php
// Add mt-12 or mt-16 class to the heading container
<div class="mb-8 mt-16 flex items-center justify-between">
```

---

#### Iteration 1.2: Fix Syllabus Archive Hero and Spacing

**Acceptance Criteria:**

- [ ] White rectangular background in hero extends to full container width
- [ ] "Compulsory Subjects" heading has proper margin-top (3-4rem)
- [ ] Hero section is visually balanced
- [ ] Background gradient works correctly
- [ ] No white gaps or misaligned containers

**Files to Modify:**

- `archive-syllabus.php` (lines 7-21 for hero, line 50-52 for heading)

**Changes:**

```php
// Hero section - ensure full width
<div class="bg-white rounded-[2rem] p-8 lg:p-12 border border-slate-100 shadow-sm relative overflow-hidden w-full">

// Category section - add margin-top
<section class="mb-16 mt-16 animate-in fade-in slide-in-from-bottom-4 duration-700">
```

---

#### Iteration 1.3: Fix Past Papers Filter Spacing

**Acceptance Criteria:**

- [ ] "Filter by Subject" heading has margin-top
- [ ] Subject pills show "0" count for subjects with no papers
- [ ] "More Subjects" dropdown appears when >10 subjects exist
- [ ] Filter section has breathing room from hero
- [ ] All spacing is consistent and professional

**Files to Modify:**

- `archive-past_paper.php` (lines 26-46)

**Changes:**

```php
// Add margin-top to filter section
<div class="mb-6 mt-6">
    <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-4 flex items-center gap-2">

// Show 0 for empty subjects
$count = $subject->count;
echo '<span class="' . ($is_active ? 'bg-white/20' : 'bg-slate-200') . ' px-2 py-0.5 rounded-full text-xs font-black">' . ($count > 0 ? $count : '0') . '</span>';
```

---

#### Iteration 1.4: Fix Single Past Paper Hero Section

**Acceptance Criteria:**

- [ ] Hero section has proper padding (not cramped)
- [ ] Badges are properly sized and spaced
- [ ] Title has correct font size and line height
- [ ] Subject badge is visually balanced
- [ ] Remove "Official Solution / Detailed answers and key points" text
- [ ] All elements have proper margins

**Files to Modify:**

- `single-past_paper.php` (lines 20-40, 59-85)

**Changes:**

```php
// Improve hero padding and spacing
<header class="max-w-4xl mb-16 animate-slide-up">
    <div class="flex items-center gap-3 mb-8">
        <span class="px-4 py-2 rounded-lg bg-slate-900 text-white text-xs font-black uppercase tracking-widest">Official Paper</span>
        <span class="px-4 py-2 rounded-lg bg-blue-600 text-white text-xs font-black uppercase tracking-widest">Year <?php echo esc_html($year); ?></span>
    </div>

    <h1 class="text-3xl lg:text-4xl font-black text-slate-900 tracking-tight leading-tight mb-8">
        <?php the_title(); ?> <span class="text-blue-600">Paper</span>
    </h1>

// Remove solution header text (lines 66-68)
// Delete the entire div with "Official Solution / Detailed answers and key points"
```

---

## Story 2: Past Papers & Solutions Separation

**Story Points**: 8 points  
**Priority**: High (Major architectural change)

### Goal

Separate solutions from past papers into dedicated posts with proper linking and management.

### Iterations

#### Iteration 2.1: Create Paper Solution Custom Post Type

**Acceptance Criteria:**

- [ ] New CPT `paper_solution` is registered
- [ ] Appears in admin menu with proper icon
- [ ] Supports title, editor, author, revisions
- [ ] Linked to subject taxonomy
- [ ] Has meta field `_solution_paper_id` for linking to paper
- [ ] Menu position is logical (after Past Papers)

**Files to Modify:**

- `functions.php` (add new function after line 182)

**Changes:**

```php
function cssi_register_solution_cpt() {
    register_post_type('paper_solution', [
        'labels' => [
            'name' => 'Paper Solutions',
            'singular_name' => 'Solution',
            'add_new' => 'Add New Solution',
            'menu_name' => 'Solutions',
        ],
        'public' => true,
        'has_archive' => true,
        'menu_position' => 22,
        'menu_icon' => 'dashicons-yes-alt',
        'show_in_rest' => false,
        'supports' => ['title', 'editor', 'author', 'revisions'],
        'rewrite' => ['slug' => 'solutions'],
    ]);
}
add_action('init', 'cssi_register_solution_cpt');

// Link to subject taxonomy
register_taxonomy_for_object_type('subject', 'paper_solution');
```

---

#### Iteration 2.2: Add Solution Meta Boxes

**Acceptance Criteria:**

- [ ] Meta box appears on solution edit screen
- [ ] Dropdown shows all past papers
- [ ] Selected paper is saved correctly
- [ ] Reverse lookup works (paper can find its solution)
- [ ] UI is intuitive and clear

**Files to Modify:**

- `functions.php` (add after solution CPT registration)

**Changes:**

```php
function cssi_add_solution_meta() {
    add_meta_box('cssi_solution_link', 'Link to Past Paper', 'cssi_render_solution_link_meta', 'paper_solution', 'side', 'high');
}

function cssi_render_solution_link_meta($post) {
    wp_nonce_field('cssi_solution_save', 'cssi_solution_nonce');
    $linked_paper = get_post_meta($post->ID, '_solution_paper_id', true);

    $papers = get_posts(['post_type' => 'past_paper', 'posts_per_page' => -1, 'orderby' => 'title', 'order' => 'ASC']);

    echo '<select name="solution_paper_id" class="widefat">';
    echo '<option value="">-- Select Paper --</option>';
    foreach ($papers as $paper) {
        $selected = ($linked_paper == $paper->ID) ? 'selected' : '';
        echo '<option value="' . $paper->ID . '" ' . $selected . '>' . esc_html($paper->post_title) . '</option>';
    }
    echo '</select>';
}

function cssi_save_solution_meta($post_id) {
    if (!isset($_POST['cssi_solution_nonce']) || !wp_verify_nonce($_POST['cssi_solution_nonce'], 'cssi_solution_save')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;

    if (isset($_POST['solution_paper_id'])) {
        update_post_meta($post_id, '_solution_paper_id', intval($_POST['solution_paper_id']));
    }
}
add_action('add_meta_boxes', 'cssi_add_solution_meta');
add_action('save_post', 'cssi_save_solution_meta');
```

---

#### Iteration 2.3: Create Single Solution Template

**Acceptance Criteria:**

- [ ] New template `single-paper_solution.php` exists
- [ ] Shows linked paper information at top
- [ ] Breadcrumbs: Home > Past Papers > [Subject] > [Paper] > Solution
- [ ] "Back to Paper" link works
- [ ] Emerald green theme is applied
- [ ] Content is formatted with academic formatter
- [ ] Print-friendly

**Files to Create:**

- `single-paper_solution.php`

**Template Structure:**

```php
<?php get_header(); ?>
<?php while (have_posts()) : the_post();
    $paper_id = get_post_meta(get_the_ID(), '_solution_paper_id', true);
    $paper = $paper_id ? get_post($paper_id) : null;
?>
    <main class="bg-slate-50 min-h-screen py-12">
        <!-- Breadcrumbs with paper link -->
        <!-- Paper info card -->
        <!-- Solution content with emerald theme -->
        <!-- Back to paper button -->
    </main>
<?php endwhile; ?>
<?php get_footer(); ?>
```

---

#### Iteration 2.4: Update Past Paper Template

**Acceptance Criteria:**

- [ ] Inline solution section is removed
- [ ] "View Solution" button appears when solution exists
- [ ] Button links to correct solution post
- [ ] Button styling matches design system
- [ ] No solution text when solution doesn't exist
- [ ] Hero section spacing is fixed (from Story 1)

**Files to Modify:**

- `single-past_paper.php` (remove lines 59-85, add button in sidebar)

**Changes:**

```php
// In sidebar, after Print Card, add Solution Card
<?php
$solution = get_posts([
    'post_type' => 'paper_solution',
    'meta_key' => '_solution_paper_id',
    'meta_value' => get_the_ID(),
    'posts_per_page' => 1
]);
if ($solution) :
    $solution_post = $solution[0];
?>
<div class="bg-emerald-600 rounded-[2.5rem] p-8 text-white relative overflow-hidden shadow-2xl">
    <h3 class="text-xl font-bold mb-4">Solution Available</h3>
    <p class="text-emerald-100 text-sm mb-8">View detailed answers and explanations for this paper.</p>
    <a href="<?php echo get_permalink($solution_post->ID); ?>" class="block w-full py-4 bg-white text-emerald-600 font-bold rounded-2xl text-center hover:bg-emerald-50 transition-all">
        View Solution
    </a>
</div>
<?php endif; ?>
```

---

#### Iteration 2.5: Create Solutions Archive Template

**Acceptance Criteria:**

- [ ] Archive page shows all solutions
- [ ] Filterable by subject and year
- [ ] Card shows paper title + solution status
- [ ] Links to both paper and solution
- [ ] Responsive grid layout
- [ ] Empty state when no solutions

**Files to Create:**

- `archive-paper_solution.php`

---

#### Iteration 2.6: Data Migration Script

**Acceptance Criteria:**

- [ ] Script finds all papers with `_pp_solution_content`
- [ ] Creates new solution posts
- [ ] Links solutions to papers
- [ ] Preserves subject taxonomy
- [ ] Logs all actions
- [ ] Can be run safely multiple times
- [ ] Provides summary report

**Files to Create:**

- `migrate-solutions.php` (one-time use script)

---

## Story 3: Subject Hub with Past Papers Integration

**Story Points**: 8 points  
**Priority**: Medium (Enhances navigation)

### Goal

Create a unified subject hub that shows lessons, past papers, and syllabus in a tabbed interface with year filtering for papers.

### Iterations

#### Iteration 3.1: Create Subject Taxonomy Template

**Acceptance Criteria:**

- [ ] New template `taxonomy-subject.php` exists
- [ ] Shows subject name and description
- [ ] Has tabbed interface: Lessons | Past Papers | Syllabus
- [ ] Tabs are clickable and switch content
- [ ] Default tab is Lessons
- [ ] URL hash updates on tab change (#lessons, #papers, #syllabus)
- [ ] Responsive on all devices

**Files to Create:**

- `taxonomy-subject.php`

**Template Structure:**

```php
<?php get_header(); ?>
<main class="bg-slate-50 min-h-screen py-12">
    <!-- Subject Hero -->
    <!-- Tab Navigation -->
    <!-- Tab Content Containers -->
    <div id="lessons-tab" class="tab-content active">
        <!-- Lesson cards -->
    </div>
    <div id="papers-tab" class="tab-content hidden">
        <!-- Year filter + Papers list -->
    </div>
    <div id="syllabus-tab" class="tab-content hidden">
        <!-- Syllabus link/content -->
    </div>
</main>
<script>
    // Tab switching logic
</script>
<?php get_footer(); ?>
```

---

#### Iteration 3.2: Implement Past Papers Tab with Year Filter

**Acceptance Criteria:**

- [ ] Year filter dropdown shows all years with papers in this subject
- [ ] Papers displayed in list view (not grid)
- [ ] Each paper shows: Year badge, Title, Solution link (if exists)
- [ ] Sorted by year descending
- [ ] Filter updates results without page reload
- [ ] Empty state when no papers for selected year
- [ ] "View Paper" and "View Solution" buttons work

**Files to Modify:**

- `taxonomy-subject.php` (papers tab section)

**Implementation:**

```php
// Get all papers for this subject
$subject = get_queried_object();
$papers_query = new WP_Query([
    'post_type' => 'past_paper',
    'posts_per_page' => -1,
    'tax_query' => [[
        'taxonomy' => 'subject',
        'field' => 'term_id',
        'terms' => $subject->term_id,
    ]],
    'meta_key' => '_pp_year',
    'orderby' => 'meta_value_num',
    'order' => 'DESC'
]);

// Get unique years
$years = [];
while ($papers_query->have_posts()) {
    $papers_query->the_post();
    $year = get_post_meta(get_the_ID(), '_pp_year', true);
    if ($year && !in_array($year, $years)) {
        $years[] = $year;
    }
}
wp_reset_postdata();
```

---

#### Iteration 3.3: Implement Lessons and Syllabus Tabs

**Acceptance Criteria:**

- [ ] Lessons tab shows lesson cards for this subject
- [ ] Lessons sorted by chapter number
- [ ] Syllabus tab shows link to syllabus if exists
- [ ] Syllabus tab shows "No syllabus yet" if doesn't exist
- [ ] All tabs have consistent styling
- [ ] Smooth transitions between tabs

**Files to Modify:**

- `taxonomy-subject.php` (lessons and syllabus tabs)

---

## Story 4: MCQs System

**Story Points**: 10 points  
**Priority**: Medium (New feature)

### Goal

Implement a comprehensive MCQs system where admin can paste markup text and it gets beautifully formatted for students to practice.

### Iterations

#### Iteration 4.1: Create MCQ Custom Post Type

**Acceptance Criteria:**

- [ ] New CPT `mcq_set` is registered
- [ ] Appears in admin menu with list icon
- [ ] Supports title, editor, author, revisions, thumbnail
- [ ] Has meta fields: `_mcq_year`, `_mcq_total_questions`, `_mcq_difficulty`
- [ ] Linked to subject taxonomy
- [ ] Menu position after Solutions

**Files to Modify:**

- `functions.php`

**Changes:**

```php
function cssi_register_mcq_cpt() {
    register_post_type('mcq_set', [
        'labels' => [
            'name' => 'MCQs',
            'singular_name' => 'MCQ Set',
            'add_new' => 'Add New MCQ Set',
        ],
        'public' => true,
        'has_archive' => true,
        'menu_position' => 23,
        'menu_icon' => 'dashicons-list-view',
        'show_in_rest' => false,
        'supports' => ['title', 'editor', 'author', 'revisions', 'thumbnail'],
        'rewrite' => ['slug' => 'mcqs'],
    ]);
}
add_action('init', 'cssi_register_mcq_cpt');
register_taxonomy_for_object_type('subject', 'mcq_set');
```

---

#### Iteration 4.2: Add MCQ Meta Boxes

**Acceptance Criteria:**

- [ ] Meta box for Year (number input)
- [ ] Meta box for Total Questions (auto-calculated from content)
- [ ] Meta box for Difficulty (dropdown: Easy/Medium/Hard)
- [ ] All fields save correctly
- [ ] UI is clean and intuitive

**Files to Modify:**

- `functions.php`

---

#### Iteration 4.3: Create MCQ Formatter Function

**Acceptance Criteria:**

- [ ] Function `cssi_format_mcq_content()` exists
- [ ] Parses markup text correctly
- [ ] Identifies questions (numbered: 1., 2., etc.)
- [ ] Formats options (A), (B), (C), (D)
- [ ] Highlights correct answers in green
- [ ] Adds collapsible explanations
- [ ] Responsive layout
- [ ] Works with various markup styles

**Files to Modify:**

- `functions.php`

**Expected Markup Format:**

```
1. What is the capital of Pakistan?
(A) Karachi
(B) Lahore
(C) Islamabad
(D) Peshawar
Answer: C
Explanation: Islamabad became the capital in 1967.

2. When was Pakistan founded?
(A) 1945
(B) 1947
(C) 1948
(D) 1950
Answer: B
```

**Output HTML:**

```html
<div class="mcq-question">
  <div class="question-number">1</div>
  <div class="question-text">What is the capital of Pakistan?</div>
  <div class="options">
    <div class="option">A) Karachi</div>
    <div class="option">B) Lahore</div>
    <div class="option correct">C) Islamabad</div>
    <div class="option">D) Peshawar</div>
  </div>
  <details class="explanation">
    <summary>Explanation</summary>
    <p>Islamabad became the capital in 1967.</p>
  </details>
</div>
```

---

#### Iteration 4.4: Create MCQ Archive Template

**Acceptance Criteria:**

- [ ] Archive page shows all MCQ sets
- [ ] Filterable by subject, year, difficulty
- [ ] Card layout with:
  - Subject badge
  - Year badge
  - Difficulty indicator (color-coded: green=easy, yellow=medium, red=hard)
  - Total questions count
  - "Practice Now" button
- [ ] Grid layout (3 columns on desktop)
- [ ] Responsive
- [ ] Empty state

**Files to Create:**

- `archive-mcq_set.php`

---

#### Iteration 4.5: Create MCQ Single Template

**Acceptance Criteria:**

- [ ] Displays formatted MCQ questions
- [ ] Questions are numbered
- [ ] Options are clearly labeled
- [ ] Correct answers are highlighted
- [ ] Explanations are collapsible
- [ ] Print-friendly layout
- [ ] Optional timer functionality
- [ ] Optional score tracking
- [ ] Breadcrumbs work
- [ ] Subject and year displayed

**Files to Create:**

- `single-mcq_set.php`

---

#### Iteration 4.6: Add MCQs to Subject Hub

**Acceptance Criteria:**

- [ ] New tab "MCQs" added to subject taxonomy template
- [ ] Shows MCQ sets for this subject
- [ ] Filterable by year and difficulty
- [ ] Card layout consistent with archive
- [ ] Links work correctly

**Files to Modify:**

- `taxonomy-subject.php`

---

## Story 5: Dashboard Menu Organization

**Story Points**: 2 points  
**Priority**: Low (Polish)

### Goal

Reorganize WordPress admin menu for better workflow and discoverability.

### Iterations

#### Iteration 5.1: Reorder Admin Menu Items

**Acceptance Criteria:**

- [ ] Menu order: Lessons, CSS Syllabus, Past Papers, Solutions, MCQs, Subjects, Subject Categories
- [ ] Past Papers has submenu: All Papers | Add New
- [ ] Solutions has submenu: All Solutions | Add New | Linked Papers
- [ ] MCQs has submenu: All MCQs | Add New | By Subject | By Difficulty
- [ ] Icons are appropriate and consistent
- [ ] Menu is intuitive for content managers

**Files to Modify:**

- `functions.php`

**Changes:**

```php
function cssi_customize_admin_menu() {
    // Set menu positions
    // Lessons: 5
    // CSS Syllabus: 20
    // Past Papers: 21
    // Solutions: 22
    // MCQs: 23
    // Subjects: 24
}
add_action('admin_menu', 'cssi_customize_admin_menu', 999);
```

---

#### Iteration 5.2: Add Custom Admin Styles

**Acceptance Criteria:**

- [ ] Admin CSS file exists
- [ ] Menu items are color-coded
- [ ] Meta boxes have improved layouts
- [ ] Editor experience is enhanced
- [ ] Consistent with WordPress design language

**Files to Create:**

- `admin-styles.css`

**Files to Modify:**

- `functions.php` (enqueue admin styles)

---

## Story 6: Sample Content Generation

**Story Points**: 3 points  
**Priority**: Low (Demo data)

### Goal

Generate realistic sample content to demonstrate all features and help user understand the system.

### Iterations

#### Iteration 6.1: Generate Sample Past Papers

**Acceptance Criteria:**

- [ ] 10-15 past papers created
- [ ] Distributed across subjects: Political Science, International Relations, English, Pakistan Affairs, Current Affairs
- [ ] Years range from 2020-2024
- [ ] Realistic CSS exam content
- [ ] Properly formatted with academic formatter
- [ ] Linked to subjects

**Implementation:**

- WP-CLI commands or PHP script
- Use realistic CSS exam questions
- Proper markup formatting

---

#### Iteration 6.2: Generate Sample Solutions

**Acceptance Criteria:**

- [ ] 5-10 solutions created
- [ ] Linked to sample papers
- [ ] Comprehensive answers
- [ ] Properly formatted
- [ ] Demonstrates solution system

---

#### Iteration 6.3: Generate Sample MCQ Sets

**Acceptance Criteria:**

- [ ] 8-12 MCQ sets created
- [ ] Distributed across subjects
- [ ] Mix of difficulties (easy, medium, hard)
- [ ] 10-20 questions per set
- [ ] Proper markup format
- [ ] Correct answers and explanations included

---

## Acceptance Criteria Summary

### Overall Epic Acceptance Criteria:

- [ ] All UI spacing issues are fixed across all pages
- [ ] Past papers and solutions are separate entities
- [ ] Solutions can be linked to papers
- [ ] Subject hub shows lessons, papers, and syllabus in tabs
- [ ] Past papers in subject hub have year filtering
- [ ] MCQs system is fully functional
- [ ] MCQ markup text is auto-formatted
- [ ] Dashboard menu is logically organized
- [ ] Sample content demonstrates all features
- [ ] All templates are responsive
- [ ] Print functionality works for papers, solutions, and MCQs
- [ ] Breadcrumbs are correct on all pages
- [ ] No console errors
- [ ] No PHP warnings or errors
- [ ] Cache is cleared after all changes
- [ ] Git repository is updated with all changes

---

## Testing Checklist

### UI Testing:

- [ ] Lessons archive spacing
- [ ] Syllabus archive hero and spacing
- [ ] Past papers filter spacing
- [ ] Single past paper hero
- [ ] All pages responsive on mobile, tablet, desktop

### Functionality Testing:

- [ ] Create new past paper
- [ ] Create new solution and link to paper
- [ ] View paper and see solution button
- [ ] Click solution button and view solution
- [ ] Navigate subject hub tabs
- [ ] Filter papers by year in subject hub
- [ ] Create new MCQ set
- [ ] View MCQ set and verify formatting
- [ ] Filter MCQs by subject, year, difficulty
- [ ] Print paper, solution, MCQ set

### Admin Testing:

- [ ] Dashboard menu order is correct
- [ ] All submenus work
- [ ] Meta boxes appear correctly
- [ ] Saving works for all post types
- [ ] Taxonomies are linked correctly

---

## Git Workflow

```bash
# Before starting
git status
git pull origin main

# After each story
git add .
git commit -m "Epic 10 - Story X: [Description]"

# After epic completion
git push origin main
git tag -a v1.10.0 -m "Epic 10: UI Refinements, Past Papers Restructuring & MCQs System"
git push origin v1.10.0
```

---

## Notes for Implementation

1. **Start with Story 1** - Quick wins, immediate user satisfaction
2. **Story 2 requires careful migration** - Backup database before running migration script
3. **Story 3 needs JavaScript** - Use vanilla JS, avoid jQuery
4. **Story 4 MCQ formatter** - Document expected markup format clearly
5. **Test thoroughly** - Each iteration should be tested before moving to next
6. **Mobile first** - Ensure responsive design throughout
7. **Performance** - Monitor query counts, optimize if needed
8. **Accessibility** - Ensure keyboard navigation works
9. **SEO** - Maintain proper heading hierarchy
10. **Cache** - Clear cache after each major change

---

## Success Metrics

- [ ] All spacing issues resolved (user satisfaction)
- [ ] Solutions system is intuitive (ease of use)
- [ ] Subject hub provides unified experience (navigation improvement)
- [ ] MCQs system is functional and useful (new feature adoption)
- [ ] Dashboard is organized (admin efficiency)
- [ ] Sample content demonstrates value (onboarding)
- [ ] No performance degradation (site speed maintained)
- [ ] Zero critical bugs (quality assurance)
