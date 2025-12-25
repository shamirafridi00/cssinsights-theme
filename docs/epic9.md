# Epic 9: Master Exam Hub & Unified Search

## Overview

Transform the Past Papers section into a premium repository that matches the Syllabus system's aesthetic, and implement a unified search experience that allows students to find any resource—be it a lesson, a syllabus extract, or a specific exam question—instantly.

---

## User Stories

### Story 1: Premium Past Papers Archive

**As a CSS student**, I want a highly organized and visually appealing past papers hub, so I can analyze exam trends by year and subject without visual fatigue.

**Acceptance Criteria:**

- Redesigned `/past-papers/` archive page with premium Tailwind styling.
- Cards organized by subject/year with high-quality typography.
- Consistent with the Syllabus system's "academic gradient" design language.
- Hover states and animations that feel premium.

### Story 2: Single Paper Reading Experience

**As a CSS student**, I want the actual exam questions to be formatted with clear distinction between sections and marks, so I can practice in a professional virtual environment.

**Acceptance Criteria:**

- `single-past_paper.php` uses `cssi_smart_academic_formatter()`.
- Clear headers for "PART-I", "PART-II", and marks (e.g., [20 Marks]).
- Print-to-PDF functionality parity with the Syllabus system.
- Professional typography optimized for long-form exam questions.

### Story 3: Unified Search Experience

**As a CSS student**, I want to search for a keyword (e.g., "Democracy") and see results from lessons, syllabi, and past papers in one place, so I don't have to search three times.

**Acceptance Criteria:**

- Header search targets multiple post types (`lesson`, `syllabus`, `past_paper`).
- Search results page (`search.php`) beautifully categorizes results by type.
- Distinct icons/labels for each content type in results.
- Faster, more intuitive search UI.

---

## Technical Tasks

### Iteration 9.1: Premium Past Papers Archive (v2)

- [ ] Refactor `archive-past_paper.php` with the new design tokens.
- [ ] Add hero section with gradient matching the Syllabus hub.
- [ ] Implement year/subject metadata badges.
- [ ] Add "Master Action" footer to cross-link Syllabus and Lessons.

### Iteration 9.2: Advanced Single Paper Formatting

- [ ] Update `single-past_paper.php` to use the smart academic formatter.
- [ ] Add a sidebar with Paper Metadata (Post date, Year, Subject).
- [ ] Implement the premium Print/PDF card in the sidebar.
- [ ] Add "Related Papers" section (same subject, different years).

### Iteration 9.3: Unified Search & Performance

- [ ] Update header search form to include multiple post types.
- [ ] Redesign `search.php` with premium list cards.
- [ ] Add badges for [Lesson], [Syllabus], and [Past Paper] in search results.
- [ ] Optimize search queries for performance.

---

## Verification Checklist

### Archive

- [ ] Visit `/past-papers/` and check hero/grid layout.
- [ ] Verify hover animations and card styling.
- [ ] Confirm mobile responsiveness.

### Single Page

- [ ] Check a single past paper for "Smart Formatting".
- [ ] Test the "Save as PDF" button.
- [ ] Verify sidebar metadata accuracy.

### Unified Search

- [ ] Search for "Political Science" in header.
- [ ] Confirm results show Lessons, Syllabi, and Papers.
- [ ] Verify badges in results list.
