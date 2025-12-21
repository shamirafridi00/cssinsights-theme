Below are detailed **iterations for Epic 6: Documentation, Deployment, and Future Extensibility**.

***

## Iteration 6.1 – Complete Documentation Folder Structure

Goal: Establish a comprehensive `/docs` folder that fully documents the entire project.

- Verify all planned `.md` files exist with proper structure:
  - `00-environment-setup.md` – Ubuntu LAMP + WP commands and configs.
  - `01-acf-structure.md` – ACF field groups with export JSON.
  - `02-theme-structure.md` – All template files and their responsibilities.
  - `03-content-model.md` – CPT, taxonomy, data flow diagrams.
  - `04-navigation-structure.md` – Menus, breadcrumbs, URL patterns.
  - `05-seo-performance-security.md` – Checklists and plugin configs.
  - `06-deployment-plan.md` – Production migration steps.
  - `07-author-guidelines.md` – How to create/edit lessons.
- Add table of contents linking all docs and status badges (✅ Complete, 🔄 In Progress).
- Commit all docs to Git with clear commit messages.

---

## Iteration 6.2 – ACF Fields Export and Import Process

Goal: Make ACF configuration portable between environments.

- In local WP Admin → Custom Fields → Export the "Lesson Fields" group as JSON.
- Save the JSON file in `docs/acf/lesson-fields.json` with instructions.
- Test import process:
  - Create fresh local WP instance.
  - Import JSON and verify fields appear correctly on Lesson edit screen.
- Document exact steps in `docs/04-deployment-plan.md`:
  ```
  1. Install ACF plugin on production
  2. Copy docs/acf/lesson-fields.json to production
  3. Admin → Custom Fields → Import → Select JSON
  4. Verify fields appear on Lesson posts
  ```

***

## Iteration 6.3 – Theme Deployment Checklist

Goal: Create a foolproof deployment process from local to production.

- Document theme ZIP process in `docs/04-deployment-plan.md`:
  ```
  DEPLOYMENT CHECKLIST:
  [ ] Zip wp-content/themes/cssinsights-theme/
  [ ] Production: Appearance → Themes → Add New → Upload ZIP
  [ ] Activate CSS Insights Custom theme
  [ ] Verify functions.php loads (check error log)
  [ ] Import ACF fields from docs/acf/
  [ ] Create 1 test lesson to verify rendering
  ```
- Include rollback plan: "Switch back to previous theme if issues".
- Test full deployment on staging/production copy first.

***

## Iteration 6.4 – Git Workflow and Versioning

Goal: Establish sustainable version control for theme updates.

- Define Git workflow in `docs/01-dev-workflow.md`:
  ```
  BRANCHING:
  - main: Production-ready code
  - develop: Integration branch
  - feature/epic-X-iteration-Y: Feature work
  - hotfix/bug-description: Urgent production fixes
  
  COMMIT FORMAT:
  epic-2 | Adds subject taxonomy registration
  epic-3.4 | Syllabus sidebar with chapter ordering
  ```
- Tag releases: `v0.1.0-local-complete`, `v1.0.0-production`.
- Add `.gitignore` covering WP core, uploads, transients, ACF cache.

***

## Iteration 6.5 – Production Verification Script

Goal: Automated checks to confirm deployment success.

- Create `docs/06-deployment-plan.md#verification-checks`:
  ```
  POST-DEPLOYMENT VERIFICATION:
  ✅ Homepage loads (front-page.php)
  ✅ Lesson single page renders Markdown + TOC
  ✅ Subject archives show lessons by chapter
  ✅ Search finds lessons
  ✅ No PHP errors in error_log
  ✅ Lighthouse score >85
  ✅ All menus work
  ```
- Include URLs to test and expected behaviors.

***

## Iteration 6.6 – Extension Points Documentation

Goal: Map where future features can be added without breaking existing code.

- Document theme hooks in `docs/02-theme-structure.md#extension-points`:
  ```
  FUTURE FEATURES:
  User Dashboard: hook into 'cssi_after_lesson_content'
  Bookmarks: add 'user_bookmarks' meta to lessons
  Community Forum: template part 'community-section.php'
  Quiz System: ACF field group 'lesson_quiz'
  ```
- Create empty template part files (`template-parts/community.php`) as placeholders.

***

## Iteration 6.7 – Content Migration Strategy

Goal: Plan moving existing content or starting fresh on production.

- Document content import options in `docs/04-deployment-plan.md`:
  ```
  CONTENT MIGRATION OPTIONS:
  Option A: Manual - Create 5-10 sample lessons first
  Option B: WP CLI - wp post generate --post_type=lesson --count=50
  Option C: CSV Import - Use WP All Import plugin
  ```
- Create sample lesson CSV template for bulk import.
- Plan subject term creation via WP Admin or WP CLI.

***

## Iteration 6.8 – Monitoring and Maintenance Guide

Goal: Document how to monitor site health post-launch.

- Create `docs/08-maintenance-guide.md`:
  ```
  WEEKLY CHECKS:
  [ ] SpeedyCache stats (cache hit rate >90%)
  [ ] Loginizer blocked attempts
  [ ] Comments moderation queue
  [ ] Google Search Console errors
  
  MONTHLY:
  [ ] Backuply backup verification
  [ ] Update theme (git pull)
  [ ] Plugin updates (test first)
  ```
- Include error log locations and common fixes.

---

## Iteration 6.9 – Future Roadmap and Wishlist

Goal: Capture enhancement ideas for post-launch phases.

- Document in `docs/09-roadmap.md`:
  ```
  PHASE 2 (Q2 2026):
  - User accounts + bookmarks
  - Quiz system per lesson
  - PDF download of syllabus
  
  PHASE 3 (Q3 2026):
  - Community forums
  - Mobile app shell
  - AI study recommendations
  ```
- Prioritize by effort vs. impact with rough timelines.

***

## Iteration 6.10 – Final Project Documentation Review

Goal: Cross-reference all epics against documentation completeness.

- Create master index `docs/README.md`:
  ```
  🎯 PROJECT STATUS: [0% Complete | Epic 1-6 Defined]
  
  📋 EPICS & ITERATIONS: 60 iterations total
  ✅ Epic 1: Local Environment [7/7 iterations]
  🔄 Epic 2: Content Model [0/8 iterations]
  
  🚀 NEXT STEPS:
  1. Complete Iteration 1.1 (LAMP stack)
  2. Commit docs/00-environment-setup.md
  3. Begin Epic 2 iterations
  ```
- Generate project roadmap timeline visualization (ASCII or Mermaid diagram).

---

**All 6 epics complete with 60+ detailed iterations!** 

Next step: **User Stories** for whichever epic/iteration you want to implement first, or begin with **Iteration 1.1** (Ubuntu LAMP setup commands you already have)?