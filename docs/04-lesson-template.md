# Lesson Page Template Architecture

This document describes how the `single-lesson.php` template functions, covering data flow, rendering logic, and frontend interactivity.

## 1. Overview
The lesson page is a hybrid template. WordPress/PHP handles data fetching and initial processing (Markdown conversion, TOC generation), while **Vue.js** handles frontend interactivity (sidebars, ScrollSpy) and **Tailwind CSS** handles the "Premium" layout.

## 2. Data Flow

### PHP Tier (Server-side)
1. **Fetch Meta**: Retrieves `chapter_number`, `estimated_reading_time`, and `markdown_content` using native meta boxes.
2. **Taxonomy**: Identifies the primary `subject` associated with the lesson.
3. **Markdown Transformation**:
   - Uses the **Parsedown** library to convert raw Markdown into HTML.
   - **TOC Generation**: A custom regex parser scans for `<h2>` and `<h3>` tags after Parsedown conversion.
   - **Headings IDs**: The parser injects `id` slugs into every heading tag to support anchor links.
4. **Syllabus Query**:
   - Runs a `WP_Query` for all lessons in the current `subject`.
   - Sorts by `chapter_number`.
   - Builds a JSON-ready array of lesson titles and links.

### Frontend Tier (Client-side)
- The processed HTML content is injected into a Vue.js application.
- Data like `syllabus` and `toc_items` are passed as JSON to the Vue state.

## 3. Technology Stack
- **Framework**: Vue.js 3 (via CDN) for reactivity.
- **Styling**: Tailwind CSS (via Play CDN) + Typography Plugin (`prose-xl`).
- **Icons**: SVG paths embedded directly.
- **Typography**: Inter (System sans-serif stack).

## 4. Key Components

### Table of Contents (TOC)
- **Generation**: Created by `single-lesson.php` by parsing headings.
- **ScrollSpy**: Implemented in Vue using `IntersectionObserver`. It tracks which heading is currently in the viewport and highlights the corresponding link in the right sidebar.
- **Desktop Locking**: On desktop (>1024px), the TOC is fixed and visible. On mobile, it's a collapsible accordion.

### Syllabus Sidebar
- Displays the hierarchy of the current subject.
- Highlights the currently active lesson.
- On mobile, it appears at the top of the content for quick navigation.

### Article Layout
- **Container**: `max-w-[1600px]`.
- **Grid**: `2-8-2` (2 col syllabus, 8 col content, 2 col TOC).
- **Beautified Images**: Images are automatically centered, rounded, shadowed, and feature a subtle hover-zoom effect.

## 5. Comment Section
- Custom styled WordPress comments.
- **Resizing Locked**: The comment textarea resize handle is disabled to maintain UI integrity.
- **Premium Styling**: Uses deep shadows and rounded inputs consistent with the main article.

## 6. Limitations & Future Roadmap
- **Syntax Highlighting**: Currently, code blocks have basic styling but lack language-specific highlighting (Potential Iteration: Add Prism.js or Shiki).
- **Read Progress**: Add a reading progress bar at the top of the header.
- **Collapsible Desktop Sidebars**: Currently "locked" open by design, but could be made toggleable to support "Focus Mode".
