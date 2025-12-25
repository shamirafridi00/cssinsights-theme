Below are detailed epics for your CSS exam WordPress theme project. Each epic is written so it can later be broken down into user stories, tasks, and documented in `.md` files.

***

## Epic 1: Local Environment and Project Scaffolding

Set up a stable, repeatable local development environment on Ubuntu for WordPress and the custom theme, with clear documentation so the environment can be recreated in the future.

- Install and configure Apache, MySQL, PHP, and WordPress locally, including a dedicated database and virtual host (e.g. `cssinsights.local`) that mirrors production as closely as possible.  
- Create a version-controlled project structure that separates WordPress core, the custom theme (`cssinsights-theme`), and a `/docs` directory for all `.md` documentation files.  
- Establish standard permissions and ownership for WordPress files so development and deployments are smooth and do not require ad‑hoc `chmod` fixes.  
- Document the full environment setup process (commands, configuration files, and rationale) in markdown (e.g. `00-environment-setup.md`), so the setup can be reproduced on another machine or server.  
- Configure basic WordPress settings locally (permalinks, timezone, language, admin user) to match the intended production behavior.

***

## Epic 2: Content Model and ACF Integration

Design and implement a content model focused on CSS exam preparation, using a custom post type and taxonomies, with Advanced Custom Fields powering structured Markdown content entry.

- Define the main content entity as a **Lesson**, implemented as a custom post type (`lesson`), tailored for course-style material rather than generic blog posts.  
- Create a **Subject** taxonomy to group lessons under CSS subjects such as International Relations, International Law, Political Science, and Current Affairs, enabling subject-wise navigation and syllabus views.  
- Design ACF field groups for lessons, including a large `markdown_content` field for raw Markdown, a `chapter_number` field for ordering, and any optional metadata (difficulty, tags, references) that might be needed later.  
- Configure ACF location rules so fields appear only where needed (e.g. Lesson edit screens), keeping the WordPress admin clear and focused for content entry.  
- Document the entire content model in a dedicated `.md` file (e.g. `03-content-model.md`), listing CPT settings, taxonomies, and every ACF field (name, type, purpose), so it can be reimplemented or imported on production.

***

## Epic 3: Lesson Page UX and Markdown Rendering

Build a rich, modern **Lesson** page that renders Markdown into clean HTML, supports images and code blocks, and provides a syllabus sidebar and “In this article” table of contents for easy study navigation.

- Integrate a Markdown parser (Parsedown) into the theme and wire it to the `markdown_content` ACF field, so authors can paste raw Markdown and have it automatically converted to semantic HTML.  
- Implement robust handling of image URLs in Markdown (including bare URLs) so that links become proper `<img>` tags with responsive styling, making notes and diagrams readable without manual HTML.  
- Develop a clean **lesson layout** template (`single-lesson.php`) with:
  - A main reading area optimized for long-form text (proper line height, font size, whitespace).  
  - A **left sidebar** showing the course syllabus for the current subject, ordered by `chapter_number`, with a visual highlight on the active lesson.  
  - A **right sidebar** generating a live table of contents from `<h2>` and `<h3>` headings in the rendered Markdown, enabling quick jumps inside the article.  
- Add supportive UX elements like breadcrumbs (Home → Subject → Lesson), reading time estimation, and date, so students understand context and progression.  
- Ensure comments are integrated into the lesson page with styling that fits the overall theme, enabling learners to leave questions and discussion without breaking layout.  
- Capture all template responsibilities, data flows (ACF → Parsedown → HTML → TOC), and layout decisions in a markdown doc (e.g. `02-lesson-template.md`).

***

## Epic 4: Homepage, Navigation, and Archives

Create a modern, focused homepage and navigation structure that showcases subjects and lessons, supports search, and helps CSS students quickly find relevant material.

- Design a **homepage** template (`front-page.php`) featuring:
  - A hero section that clearly communicates the purpose (“CSS exam preparation”), with high-contrast, modern styling and a primary call-to-action (e.g. “Browse Subjects”).  
  - A list or grid of CSS **subjects**, each linking to its syllabus or subject archive, so learners can immediately jump into a topic.  
  - A search bar targeting lessons to allow quick lookup by keyword (e.g. “Cold War”, “UNO”).  
- Implement **subject archives** (e.g. `taxonomy-subject.php`) that:
  - List lessons under a subject with chapter numbers and short meta (e.g. duration, last updated).  
  - Keep the layout consistent with lesson pages, preserving the learning experience across the site.  
- Configure and style global navigation:
  - Header menu items such as Home, About, Contact, Syllabus, and possibly Blog/Updates.  
  - Footer with useful links (privacy, terms, contact, copyright).  
- Ensure permalinks and breadcrumbs are coherent, e.g. `/subjects/international-relations/` and `/lessons/intro-to-ir/`, giving both students and search engines a clear structure.  
- Document site-level navigation, templates used (front page, archive, taxonomy, menu locations), and menu structure in a markdown file (e.g. `02-theme-structure.md`).

***

## Epic 5: SEO, Performance, and Security for an Academic Site

Optimize the theme for clean HTML, on-page SEO, fast load times, and basic security tailored to a content-heavy educational site with comments.

- Implement semantic HTML and structured headings (`h1` for lesson title, `h2`/`h3` for sections), improving readability and search engine understanding of the course structure.  
- Add fundamental on-page SEO elements in the theme (integration with the SEO plugin already planned): proper title tags, meta descriptions, canonical URLs, and open graph data where appropriate.  
- Style content for readability (fonts, line length, spacing, contrast) to reduce fatigue for students reading long exam notes and analysis.  
- Optimize performance at the theme level by:
  - Loading only necessary scripts and styles (no heavy unused frameworks).  
  - Ensuring images are responsive and not oversized; optionally planning for lazy loading.  
- Integrate the existing SEO and caching plugins in a way that complements, not conflicts with, the custom theme; verify that permalinks, sitemaps, and caching work with the custom post type and taxonomies.  
- Ensure comments are protected from spam and abusive bots with existing security tools (e.g. rate limiting, captcha, comment moderation settings) and that login endpoints are not trivially brute-forced.  
- Summarize SEO, performance, and security decisions and any plugin configurations in an `.md` file (e.g. `05-seo-performance-security.md`) so production setup follows the same principles.

***

## Epic 6: Documentation, Deployment, and Future Extensibility

Produce clear, developer-friendly documentation in `.md` files and define a safe process to deploy the theme from local to production and extend it later (e.g. user logins, bookmarks, community features).

- Maintain a `/docs` folder containing:
  - Environment setup.  
  - Content model and ACF config.  
  - Theme file structure and responsibilities.  
  - Deployment instructions from Ubuntu local to production WordPress.  
  - Known limitations and future ideas (user dashboards, bookmarks, community space).  
- Define a **deployment checklist** describing:
  - Export/import of ACF fields.  
  - Uploading and activating the theme on production.  
  - Verifying CPTs, taxonomies, permalinks, and menus post-deploy.  
  - Initial SEO and caching configuration steps.  
- Establish a basic Git workflow for the theme and docs (branches, commit message style) so future changes (e.g. new layouts, subject filters, user dashboard) can be made safely and tracked.  
- Plan and document extension points in the theme (hooks, template parts, where a future user area or community section could plug in) to avoid painful refactors later.  
- Capture all deployment and extensibility guidelines in markdown (e.g. `04-deployment-plan.md` and `06-future-roadmap.md`), making the project understandable for another developer or your future self.

---

When you are ready, the next step is to convert each epic into user stories (for example, “As a CSS student, I want a TOC on each lesson so I can jump to specific sections quickly”), and then into concrete tasks you can track and implement.
***

## Epic 7: Advanced Academic Infrastructure & SEO Scaling
## Epic 8: Enhanced Syllabus System with Subject-Based Organization
## Epic 9: Master Exam Hub & Unified Search
