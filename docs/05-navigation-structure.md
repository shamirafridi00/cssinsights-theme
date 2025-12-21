# CSS Insights: Navigation & Template Architecture

This document outlines the site-wide navigation patterns, template hierarchy, and breadcrumb logic implemented in the CSS Insights theme.

## 1. Global Navigation Patterns

### Primary Navigation (Header)
- **Concept:** A "Sticky Glassmorphism" header that provides clear context and quick access.
- **Components:**
  - **Logo:** Direct link to Home.
  - **Dynamic Menu:** Uses the `primary-menu` WordPress location. Fallback links provided for Home, Subjects, and Lessons.
  - **Minimalist Search:** An inline-expanding search pill that focuses on the `lesson` post type.
  - **Mobile UI:** A slide-down overlay controlled by Vue.js for touch-friendly navigation.

### Global Footer
- **Brand Story:** High-level site description and social links (Twitter, Instagram).
- **Popular Subjects:** Auto-generated list of top 5 subjects based on lesson counts.
- **Newsletter:** Integration point for student engagement.

---

## 2. Template Hierarchy

The theme follows standard WordPress hierarchy but utilizes custom templates for a "Pro" educational feel.

| URL Pattern | Template File | Responsibility |
| :--- | :--- | :--- |
| `/` | `front-page.php` | Hero, Search hub, and Subject discovery. |
| `/subjects/[name]/` | `taxonomy-subject.php` | Displays a structured syllabus for a specific subject. |
| `/lessons/` | `archive-lesson.php` | The "Engineering Knowledge" catalog—showing all lessons. |
| `/lessons/[slug]/` | `single-lesson.php` | Deep learning view with Sidebar navigation and TOC. |

---

## 3. Breadcrumb Logic

Breadcrumbs are managed by a centralized function `cssi_breadcrumbs()` in `functions.php`.

| Page Type | Breadcrumb Trail |
| :--- | :--- |
| **Lesson Page** | `Home / Lessons / [Subject Name] / Lesson [X]` |
| **Subject Page** | `Home / Lessons / [Subject Name]` |
| **All Lessons** | `Home / All Lessons` |
| **Search** | `Home / Search Results` |

---

## 4. Interaction Principles

- **Vue.js Scoping:** All JavaScript logic is wrapped in IIFEs to prevent global scope collisions between different templates.
- **Mobile States:** Sidebars on lesson pages shift to a "Tabbed" button layout for ergonomic access.
- **Smoothness:** Transitions are standard across all interactive elements (search expansion, menu slide, card hovers).

## 5. Future Enhancements
- **Search Autocomplete:** Real-time suggestions as the user types in the header search.
- **Mega Menu:** A visual dropdown for "Subjects" showing all available topics in one click.
- **User Progression:** Indicating "Completed" status in the breadcrumbs or syllabus view.
