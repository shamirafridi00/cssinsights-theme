Below are detailed **iterations for Epic 3: Lesson Page UX and Markdown Rendering**.

***

## Iteration 3.1 – Basic Lesson Template with Parsedown [x]

Goal: Have a working `single-lesson.php` that loads the header/footer and converts Markdown to HTML in the main content area.

- Create a `single-lesson.php` file that:
  - Calls `get_header()` and `get_footer()` so site-wide layout is consistent.  
  - Retrieves the current `lesson` post and its ACF `markdown_content` value.  
- Instantiate Parsedown (already included in the theme) and convert the raw Markdown string to HTML in the template.  
- Wrap the rendered HTML in a main container element (e.g. `<main class="lesson-content">...</main>`) to prepare for styling.  
- Verify that headings, lists, bold/italic, and links from Markdown display correctly on a test lesson.

***

## Iteration 3.2 – Robust Image Handling in Markdown [x]

Goal: Ensure images inside Markdown render correctly and responsively without requiring manual HTML.

- Enhance the logic that processes `markdown_content` before sending it to Parsedown to detect image URLs on their own lines and wrap them in Markdown image syntax if needed.  
- Handle common image extensions (`.jpg`, `.jpeg`, `.png`, `.webp`, `.gif`) and allow for query strings (e.g. `?ixlib=...`).  
- Add CSS classes or wrapper elements for images (e.g. `.lesson-content img`) to enforce max-width, centering, and responsive behavior.  
- Test with multiple image cases:
  - A Markdown `![](url)` image.  
  - A bare `https://...jpg` URL on its own line.  
  - A URL with query parameters.  

***

## Iteration 3.3 – Lesson Layout Skeleton (Main + Sidebars) [x]

Goal: Introduce a three-column layout: left syllabus sidebar, main lesson content, right “In this article” TOC sidebar.

- Wrap the entire lesson view in a layout container, e.g. `<div class="lesson-layout">`, containing:
  - `<aside class="lesson-sidebar left-sidebar">` for syllabus navigation.  
  - `<main class="lesson-content">` for the Markdown-rendered article.  
  - `<aside class="lesson-sidebar right-sidebar">` for the table of contents.  
- Add base CSS to:
  - Use a responsive grid or flexbox layout for desktop.  
  - Stack columns vertically on small screens (sidebars above or below the main content).  
- Confirm visually that the three logical areas are in place, even if syllabus and TOC are not fully implemented yet.

***

## Iteration 3.4 – Syllabus Sidebar: Lessons in Current Subject [x]

Goal: Show a syllabus-style list of lessons in the same subject on the left sidebar.

- In `single-lesson.php`, fetch the current post’s `subject` terms, and select the primary or first subject.  
- Query all `lesson` posts within that subject, ordered by `chapter_number` (ACF) ascending.  
- Render a list in the left sidebar:
  - Show “Chapter X. Title” where X is `chapter_number`.  
  - Highlight the current lesson with an `active` class or similar.  
- Add styling to make the syllabus list readable:
  - Scrollable if long.  
  - Clear active item state.  
- Test by creating a few lessons under the same subject and confirming order and highlighting behave correctly.

***

## Iteration 3.5 – Breadcrumbs and Lesson Meta [x]

Goal: Add context at the top of each lesson so readers know where they are within the course.

- Add a breadcrumb section above the lesson title, such as “Home → Subject → Lesson”, where:
  - “Home” links to the homepage.  
  - “Subject” links to the current subject archive.  
- Calculate and display simple meta under the title:
  - Estimated reading time based on word count of the Markdown string.  
  - Publish date (e.g. `M d, Y`).  
- Style the header area (`.lesson-header`, `.breadcrumbs`, `.lesson-meta`) to be visually distinct but not heavy, reinforcing that this is a study article.

***

## Iteration 3.6 – Table of Contents (TOC) from Headings [x]

Goal: Generate a dynamic “In this article” TOC in the right sidebar using `<h2>` and `<h3>` headings from the rendered content.

- After converting Markdown to HTML, post-process the HTML string to:
  - Find `<h2>` and `<h3>` elements.  
  - Generate slugs/IDs from the heading text (e.g. `introduction-to-ir`) and inject `id` attributes into the headings.  
- Parse the modified HTML to create a data structure for the TOC (e.g. an array of headings with level, title, and ID).  
- Output the TOC in the right sidebar as nested or indented list items:
  - Top-level entries for `<h2>`.  
  - Indented or lighter items for `<h3>`.  
- Ensure clicking a TOC entry scrolls/jumps to the corresponding section within the lesson.  

***

## Iteration 3.7 – Lesson Content Typography and Spacing [x]

Goal: Make lessons pleasant and easy to read for long study sessions.

- Define a typographic scale and spacing for `.lesson-content`:
  - Base font size and line-height tuned for desktop and mobile.  
  - Heading styles for `h2`/`h3` that clearly show section hierarchy.  
  - Styles for lists, blockquotes, code blocks, tables, and links.  
- Add a card-like background for `.lesson-content` (e.g. white background, border radius, subtle shadow) as you already experimented with (`padding`, `border-radius`, `box-shadow`).  
- Tune margins and padding around headings and paragraphs to avoid cramped or overly spaced content.  
- Test on a sample lesson with mixed content (headings, lists, images, code, quotes) to ensure everything looks coherent.

***

## Iteration 3.8 – Comments Section Integration [x]

Goal: Integrate and style the comments area under each lesson to support discussion and questions.

- Include `comments_template()` near the bottom of `single-lesson.php` within a `.comments-area` wrapper.  
- Style comments to match the lesson design:
  - Distinguish author replies if needed.  
  - Provide readable threading/indentation.  
  - Style the comment form fields (name, email, comment text) consistent with the rest of the theme.  
- Confirm comment settings in WordPress (from Epic 1) align with the intended behavior:
  - Require moderation or not.  
  - Whether users need to be registered.  
- Test by leaving a few comments on a lesson and verifying layout and readability.

***

## Iteration 3.9 – Responsive Behavior and Edge Cases [x]

Goal: Ensure the lesson layout works on phones, tablets, and low-resolution screens, and handles content irregularities.

- Add responsive breakpoints so:
  - On small screens, sidebars stack above or below the main content, with priority on reading area.  
  - Font sizes and padding are adjusted to stay readable without zooming.  
- Test with:
  - Very long lesson titles.  
  - Lessons with no images.  
  - Lessons whose Markdown does not include any `<h2>`/`<h3>` (TOC should degrade gracefully, e.g. show “No subheadings found”).  
- Fix any overflow issues (e.g. long URLs, wide tables) by adding CSS rules like `word-wrap` or horizontal scroll for tables/code.

***

## Iteration 3.10 – Document Lesson UX and Data Flow [x]

Goal: Capture the entire lesson rendering pipeline so it is easy to maintain or extend.

- Write a dedicated markdown doc (e.g. `docs/02-lesson-template.md`) describing:
  - How `lesson` data flows from the database and ACF into `markdown_content`.  
  - How Markdown is converted to HTML using Parsedown.  
  - How headings are modified for IDs and used to build the TOC.  
  - How syllabus sidebar queries lessons by `subject` and `chapter_number`.  
- Include small code snippets and diagrams or bullet lists explaining each major section of `single-lesson.php`.  
- Note any known limitations or future enhancements (e.g. syntax highlighting for code blocks, collapsible TOC, per-section comments) to serve as seeds for later epics.