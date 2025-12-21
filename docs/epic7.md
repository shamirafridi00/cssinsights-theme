# Epic 7: Advanced Academic Infrastructure & SEO Scaling

## Goal
Transform the platform into a comprehensive CSS resource hub by integrating structured Syllabus data, a Past Papers repository, and advanced community features while maximizing SEO footprint.

## Iterations

### 7.1: Professional Syllabus System (v2)
- [ ] Implement a "Raw Text to Pro" formatter in `functions.php` that doesn't conflict with global styles.
- [ ] Connect Syllabus data to existing Subject taxonomy.
- [ ] Update Subject Archive pages to show a dedicated "Official Syllabus" tab/section alongside lessons.
- [ ] Ensure the homepage "Subjects" grid remains the primary entry point without being hidden by tabs.

### 7.2: Past Papers Repository
- [ ] Register `past_paper` Custom Post Type (CPT).
- [ ] Create specialized meta boxes for `Year` and `Subject` (linked to subject taxonomy).
- [ ] Design a premium `single-past-paper.php` template optimized for reading/copying paper questions.
- [ ] Create a "Past Papers Hub" archive page.

### 7.3: Global UI Cleanup & Header/Footer Refinement
- [ ] Remove all social media links from the footer as requested.
- [ ] Add "Newsletter/Join" call-to-action in the header navigation.
- [ ] Update footer "Quick Links" to include the new Syllabus and Past Papers directories.

### 7.4: Lead Generation & Contact Integration
- [ ] Setup/Recommend **Contact Form 7** or **WPForms** for the /contact page.
- [ ] Integrate a Newsletter plugin (e.g., **MailPoet** or **Creative Mail**) or setup a simple subscriber widget.
- [ ] Ensure form styling matches the premium Blue/Slate theme design system.

### 7.5: Homepage SEO Enrichment (The Content Load)
- [ ] Add a "Comprehensive Guide to CSS Exam" section to `front-page.php` with 1000+ words of keyword-rich content.
- [ ] Add a "Frequently Asked Questions" (accordions) section for SEO snippets.
- [ ] Add a "Latest Lessons" feed below the subject grid to keep content fresh for Google crawler.

---

## Technical Considerations
- **Content Flow**: Raw text pasted into Past Papers should be automatically formatted for readability.
- **Interlinking**: Ensure Syllabus entries link to Lessons and vice versa to improve "dwell time" (SEO).
- **Performance**: Ensure the added homepage content doesn't bloat LCP.
