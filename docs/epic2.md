Below are detailed **iterations for Epic 2: Content Model and ACF Integration**.

***

## Iteration 2.1 – Define Content Model for CSS Lessons

Goal: Have a clear, written model of how content is structured before touching code.

- Describe the main entity **Lesson** as the unit of study content, representing a specific topic or chapter in the CSS exam syllabus (e.g. “Introduction to International Relations”).  
- List all planned **Subjects** (e.g. International Relations, International Law, Political Science, Current Affairs) and how they group lessons logically by exam subject.  
- Decide what metadata each lesson must have: chapter number, subject, reading time (optional), tags, and any future fields (e.g. difficulty, references, exam year relevance).  
- Write this design in `docs/03-content-model.md`, including simple examples such as “Lesson: Chapter 1 – Introduction to IR → Subject: International Relations → Chapter number: 1”.

***

## Iteration 2.2 – Implement Custom Post Type `lesson`

Goal: Create and register the **Lesson** custom post type in the theme.

- Add a `register_post_type('lesson', ...)` function in `functions.php` with labels focused on lessons (e.g. “Add New Lesson”, “Edit Lesson”).  
- Configure CPT options for a content site:
  - `public` true, `has_archive` true, custom `rewrite` slug like `lessons`.  
  - Enable support for `title`, `editor`, `comments`, and `revisions` to keep a basic fallback editor.  
- Verify in the WordPress admin that “Lessons” appears in the sidebar and that you can create and edit lesson posts.  
- Update `docs/03-content-model.md` with the final CPT options and rationale (e.g. why `has_archive` is enabled, why comments are allowed).

***

## Iteration 2.3 – Implement `subject` Taxonomy

Goal: Group lessons by **Subject** in a way that fits CSS syllabus organization.

- Register a hierarchical taxonomy `subject` attached to the `lesson` CPT in `functions.php`.  
- Choose a readable slug like `subjects` and appropriate labels (e.g. “Add New Subject”, “Edit Subject”).  
- Confirm the “Subjects” meta box appears on the Lesson edit screen and supports assigning one or more subjects to a lesson.  
- Create initial subject terms in the admin for your core CSS subjects (e.g. International Relations, International Law).  
- Document taxonomy configuration (hierarchical or not, slugs, example terms) in `docs/03-content-model.md`.

***

## Iteration 2.4 – Design ACF Field Group for Lessons

Goal: Define in detail what fields each lesson needs for Markdown-based content.

- Create an ACF field group “Lesson Fields” and set its location rule to “Post Type is equal to Lesson”.  
- Add key fields:
  - `markdown_content` – Field type Text Area (or WYSIWYG if you prefer), used to paste raw Markdown.  
  - `chapter_number` – Field type Number, representing the lesson’s order within a subject syllabus.  
- Decide on display options (e.g. place fields under the main editor, or use a dedicated meta box order).  
- Optionally plan extra fields (e.g. `estimated_reading_time`, `is_core_topic`) but keep them disabled or future.  
- Record exact field names, types, and purposes in `docs/01-acf-structure.md`, including screenshots or descriptions of field settings.

***

## Iteration 2.5 – Configure and Test ACF on Lesson Editor

Goal: Ensure the ACF fields appear correctly and are comfortable for daily content entry.

- Open an existing or new Lesson in the admin and confirm the “Lesson Fields” group appears where expected.  
- Test that you can:
  - Enter a `chapter_number` that accepts only numeric input.  
  - Paste a sample Markdown block (headings, bullet lists, image URLs) into `markdown_content`.  
- Adjust ACF field options as needed (e.g. set `chapter_number` minimum value to 1, default step 1; enlarge the Markdown text area).  
- Capture a few sample screenshots or textual descriptions of the editor layout and place them in `docs/01-acf-structure.md` to show authors how to fill lessons.

***

## Iteration 2.6 – Integrate CPT + Taxonomy into Theme Queries

Goal: Make sure lessons and subjects behave correctly in archives and menu structures.

- Confirm that visiting `/lessons/` shows an archive of lessons using `archive-lesson.php` or the default archive template.  
- Confirm that visiting a subject URL like `/subjects/international-relations/` shows all lessons for that subject.  
- Ensure `subject` appears in WordPress menu creation so you can link to subject archives from the main navigation if desired.  
- Note any special query logic you plan to use later (e.g. ordering lessons by `chapter_number` within a subject) in `docs/03-content-model.md`.

***

## Iteration 2.7 – ACF Export and Reusability Plan

Goal: Make the content model portable from local to production.

- Use ACF’s export feature to generate a JSON or PHP representation of the “Lesson Fields” group.  
- Decide whether you will:
  - Import the JSON on production manually, or  
  - Paste the generated PHP into the theme (e.g. an `inc/acf-fields.php` file) to register fields from code.  
- Test re-import of the ACF group on a secondary local or staging instance to confirm it recreates all fields correctly.  
- Document the exact export/import steps (where the JSON file lives, how to re-import) in `docs/04-deployment-plan.md` so the content model remains in sync between environments.

***

## Iteration 2.8 – Author-Focused Content Entry Guidelines

Goal: Provide clear instructions so you (and future authors) know how to enter CSS lessons consistently.

- Define a simple template for how Markdown content should be structured:
  - Use `#` / `##` / `###` consistently for titles and subsections.  
  - Use fenced code blocks or lists where appropriate.  
  - For images, decide whether to paste Markdown image syntax or plain URLs.  
- Write a short “How to create a new Lesson” guide:
  - Create lesson.  
  - Select the correct `subject`.  
  - Set `chapter_number`.  
  - Paste Markdown into `markdown_content`.  
  - Publish and verify layout.  
- Store this guide in `docs/03-content-model.md` or a dedicated `docs/07-author-guidelines.md` so lesson creation is standardized.

***

When you are ready, the next step is to define similar detailed iterations for **Epic 3: Lesson Page UX and Markdown Rendering** (focusing on `single-lesson.php`, TOC, sidebars, and styling).