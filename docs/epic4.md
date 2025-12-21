Below are detailed **iterations for Epic 4: Homepage, Navigation, and Archives**.

***

## Iteration 4.1 – Homepage Hero Section [x]

Goal: Create a professional hero section on the homepage that clearly communicates the site's purpose for CSS exam preparation.

- Create `front-page.php` that calls `get_header()` and `get_footer()` with a prominent hero section (`.hero-section`).  
- Design hero content:
  - Bold headline like "Master CSS Exam Preparation" or "Complete CSS Syllabus Coverage".  
  - Subheadline explaining subjects covered (International Relations, Current Affairs, etc.).  
  - Primary call-to-action button "Browse Subjects" linking to subjects list.  
- Apply the dark slate gradient styling you liked previously (`linear-gradient(135deg, #1e293b 0%, #334155 100%)`) with white text, centered layout, and subtle shadow.  
- Ensure hero is fully responsive and looks good on mobile (stacked text, touch-friendly button).

***

## Iteration 4.2 – Subjects Grid on Homepage [x]

Goal: Display all CSS subjects as clickable cards below the hero, making it easy to discover content.

- Query all `subject` terms and display them in a responsive grid (`.subjects-wrapper`).  
- Each subject card shows:
  - Subject name (e.g. "International Relations").  
  - Lesson count (e.g. "12 lessons").  
  - Link to subject archive (`/subjects/subject-name/`).  
  - Optional: representative color or icon per subject.  
- Style cards with hover effects, rounded corners, and spacing that feels modern and academic.  
- Add a centered heading above the grid like "Choose Your Subject".

---

## Iteration 4.3 – Homepage Search Functionality [x]

Goal: Add a prominent, styled search bar that targets lessons across all subjects.

- Place a search form (`.search-wrapper`) below the subjects grid or in the hero section.  
- Configure the search form to target `lesson` post type using `post_type=lesson` parameter.  
- Use the polished pill-shaped search styling from your previous work:
  - Glassmorphism background (`#f8fafc` with focus glow).  
  - Search icon inside the input field.  
  - Smooth focus transitions.  
- Test search results land on a proper search results page showing matching lessons with previews.

---

## Iteration 4.4 – Subject Archive Template [x]

Goal: Create dedicated subject pages that show the syllabus of lessons for that subject.

- Create `taxonomy-subject.php` (or fallback to `archive-lesson.php` with subject context).  
- Display subject header with:
  - Subject name as H1.  
  - Total lessons count.  
  - Breadcrumb back to homepage.  
- List all lessons in that subject ordered by `chapter_number`, showing:
  - Chapter number + title.  
  - Short excerpt or reading time.  
  - Link to individual lesson.  
- Maintain consistent styling with lesson pages (same card styles, spacing).

***

## Iteration 4.5 – Global Header Navigation [x]

Goal: Implement clean, consistent navigation across the entire site.

- Create `header.php` with:
  - Site logo/title linking to homepage.  
  - Primary menu: Home, Subjects, About, Contact (add Syllabus if separate page).  
  - Optional: Search icon that toggles the search bar.  
- Register menu locations in `functions.php` (`primary-menu`) and style as horizontal nav bar.  
- Make header sticky (fixed on scroll) but subtle, with mobile hamburger menu collapse.  
- Ensure nav works identically on homepage, lesson pages, and archives.

***

## Iteration 4.6 – Global Footer [x]

Goal: Add a consistent footer with useful links and site information.

- Create `footer.php` with:
  - Copyright notice and year.  
  - Secondary links: Privacy Policy, Terms, Contact.  
  - Social media links if applicable.  
  - "Back to top" button.  
- Style footer with darker background matching hero theme colors, clear sections, and mobile stacking.  
- Ensure footer appears consistently across all page types.

---

## Iteration 4.7 – Archive Lessons Page [x]

Goal: Create a general lessons archive that shows all lessons regardless of subject.

- Implement `archive-lesson.php` showing all lessons in reverse chronological order (or by `chapter_number` if set globally).  
- Each lesson preview includes:
  - Featured image or subject color block.  
  - Title with subject badge.  
  - Short excerpt.  
  - Chapter number if available.  
- Add pagination and filtering options (future: by subject dropdown).

***

## Iteration 4.8 – Breadcrumbs Implementation Site-wide [x]

Goal: Consistent breadcrumbs on all pages help users understand their location.

- Create a reusable breadcrumbs function in `functions.php` that works for:
  - Homepage: just site title.  
  - Subject archives: Home → Subject Name.  
  - Lesson pages: Home → Subject → Lesson Title.  
  - Search results: Home → Search Results.  
- Include breadcrumbs in `header.php` or individual templates consistently.  
- Style breadcrumbs subtly (`Home > Subject > Lesson`) with hover states.

***

## Iteration 4.9 – Responsive Navigation and Mobile Experience [x]

Goal: Ensure entire site works perfectly on phones and tablets.

- Mobile header: collapsible hamburger menu replacing horizontal nav.  
- Homepage: hero text scales down, subjects grid becomes 1-2 columns, search remains prominent.  
- Subject/lesson archives: single column cards, larger touch targets.  
- Touch-friendly buttons and links (minimum 44px height).  
- Test on actual mobile device or browser dev tools across breakpoints.

***

## Iteration 4.10 – Navigation and Template Documentation [x]

Goal: Document all site navigation patterns and template responsibilities.

- Create `docs/04-navigation-structure.md` covering:
  - Menu locations and their contents.  
  - Template hierarchy (`front-page.php`, `taxonomy-subject.php`, `archive-lesson.php`, etc.).  
  - Breadcrumb logic and examples.  
  - URL structure examples (`/subjects/ir/`, `/lessons/chapter-1/`).  
- Include screenshots of:
  - Homepage layout.  
  - Subject archive.  
  - Mobile navigation states.  
- Note any future navigation ideas (search autocomplete, mega menu for subjects).

***

Ready for **Epic 5: SEO, Performance, and Security** iterations next?