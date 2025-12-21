Below are detailed **iterations for Epic 5: SEO, Performance, and Security**.

***

## Iteration 5.1 – Semantic HTML Structure Site-wide [x]

Goal: Ensure all templates produce clean, crawlable HTML that search engines understand as educational content.

- Audit all templates (`single-lesson.php`, `front-page.php`, `taxonomy-subject.php`, etc.) to use proper semantic elements:
  - `<main>` for primary content areas.  
  - `<article>` wrapping individual lessons in archives.  
  - `<nav>` for main navigation and breadcrumbs.  
  - `<aside>` for sidebars (syllabus, TOC).  
  - `<section>` for logical content blocks (hero, subjects grid).  
- Ensure single H1 per page (lesson title on single pages, site title on homepage).  
- Use consistent heading hierarchy: H1 page title → H2 sections → H3 subsections.  
- Validate HTML output using W3C validator or browser dev tools.

---

## Iteration 5.2 – On-Page SEO Elements (Titles, Meta, Schema) [x]

Goal: Optimize every page for Google ranking with proper titles, descriptions, and structured data.

- Implement dynamic `<title>` tags in `header.php`:
  - Homepage: "CSS Exam Preparation | Complete Syllabus Coverage".  
  - Lesson: "Chapter X: [Title] | [Subject] | CSS Insights".  
  - Subject archive: "[Subject Name] Syllabus (X Lessons) | CSS Insights".  
- Add meta description generation using post excerpts or ACF content previews (max 160 chars).  
- Implement Open Graph and Twitter Card meta tags for social sharing of lessons.  
- Add basic JSON-LD schema markup for educational content:
  - `Course` schema for subjects.  
  - `Article` or `LearningResource` schema for lessons.  
- Test meta tags render correctly using Facebook debugger and Google Rich Results Test.

---

## Iteration 5.3 – Readability-Optimized Typography System

Goal: Create a typography scale and spacing system tuned for long-form academic reading.

- Define CSS custom properties in `style.css`:
  ```css
  :root {
    --font-primary: 'Inter', -apple-system, sans-serif;
    --font-size-base: 1.125rem;  /* 18px for comfortable reading */
    --line-height-body: 1.75;
    --spacing-content: 6rem;
  }
  ```
- Apply to `.lesson-content`:
  - Optimal line length (60-75 chars) using `max-width: 65ch`.  
  - Perfect line height (`1.7-1.8`) for readability.  
  - Generous vertical rhythm (`1.5rem` paragraph margins).  
- Style academic elements specifically:
  - `<blockquote>` for important quotes/theories.  
  - `<pre><code>` for exam definitions/code.  
  - Definition lists (`<dl>`) for key terms.  
- Test with long sample content to ensure no reading fatigue.

***

## Iteration 5.4 – Performance: Critical CSS and Asset Optimization

Goal: Achieve fast initial paint and minimal blocking resources.

- Extract **critical CSS** (above-the-fold styles for hero, nav, typography) into inline `<style>` in `header.php`.  
- Defer non-critical CSS with `media="print" onload="this.media='all'"`.  
- Implement lazy loading for images below the fold:
  ```html
  <img src="image.jpg" loading="lazy" alt="Description">
  ```
- Minify CSS using a build step or WordPress plugin (SpeedyCache you already have).  
- Measure with Lighthouse: target Core Web Vitals scores >90.  
- Document critical CSS extraction process in `docs/05-performance.md`.

***

## Iteration 5.5 – Responsive Images and Media Optimization

Goal: Serve appropriately sized images that load fast on all devices.

- Define WordPress image sizes in `functions.php`:
  ```php
  add_image_size('lesson-hero', 800, 400, true);
  add_image_size('lesson-thumb', 400, 250, true);
  ```
- Use `srcset` and `sizes` attributes in templates for responsive images.  
- Add WebP support via `.htaccess` or PHP image conversion.  
- Implement `max-width: 100%; height: auto;` plus `object-fit: cover` for lesson images.  
- Test image loading performance on 3G simulated connection.

***

## Iteration 5.6 – Caching and Plugin Integration

Goal: Leverage existing plugins while ensuring they work with custom theme.

- Configure **SpeedyCache** (already installed):
  - Enable page caching, CSS/JS minification, image optimization.  
  - Exclude dynamic lesson pages if needed (comment forms).  
  - Preload critical paths (`/`, `/subjects/*`).  
- Verify **SiteSEO** integration:
  - Custom post type sitemaps for `lesson` and `subject`.  
  - Auto-generated meta titles/descriptions for lessons.  
  - Breadcrumbs module enabled.  
- Test cache invalidation when publishing new lessons.  
- Document optimal plugin settings in `docs/05-seo-config.md`.

***

## Iteration 5.7 – Comment Security and Spam Protection

Goal: Enable discussion without spam, bots, or abuse.

- Configure WordPress comments:
  - Manual moderation for first-time commenters.  
  - Require name/email (no anonymous spam).  
  - Blacklist common spam keywords/phrases.  
- Integrate **Loginizer** (already installed) settings:
  - Login attempt limits (5 failed → IP block).  
  - Whitelist your IP for development.  
- Add **Akismet** or **reCAPTCHA** for comment forms if spam becomes issue.  
- Style comment moderation notices appropriately.  
- Test spam scenarios safely using spam test comments.

---

## Iteration 5.8 – Security Headers and Best Practices

Goal: Add security headers and harden the WordPress installation.

- Add security headers via `functions.php`:
  ```php
  function cssi_security_headers() {
      header('X-Content-Type-Options: nosniff');
      header('X-Frame-Options: SAMEORIGIN');
      header('X-XSS-Protection: 1; mode=block');
      header('Referrer-Policy: strict-origin-when-cross-origin');
  }
  add_action('send_headers', 'cssi_security_headers');
  ```
- Disable file editing in admin (`DISALLOW_FILE_EDIT`).  
- Hide WordPress version from headers.  
- Configure `.htaccess` to block access to sensitive files (`wp-config.php`, etc.).  
- Document security checklist in `docs/05-security.md`.

***

## Iteration 5.9 – Core Web Vitals Optimization

Goal: Pass all Google Core Web Vitals metrics.

- **LCP (Largest Contentful Paint)**: Critical CSS + font loading optimization.  
- **FID (First Input Delay)**: Defer non-critical JS, no render-blocking resources.  
- **CLS (Cumulative Layout Shift)**: Reserve space for images, avoid dynamic content shifts.  
- Use `font-display: swap` for web fonts.  
- Preload key resources:
  ```html
  <link rel="preload" href="critical-font.woff2" as="font">
  ```
- Run Lighthouse audit after each change, target 90+ scores.

***

## Iteration 5.10 – SEO and Performance Documentation

Goal: Complete documentation so production deployment follows same standards.

- Create `docs/05-seo-performance-security.md` covering:
  - **SEO checklist**: titles, meta, schema, sitemaps.  
  - **Performance checklist**: Lighthouse targets, critical CSS, image optimization.  
  - **Security checklist**: headers, plugin settings, file permissions.  
  - **Plugin configurations**: SpeedyCache, SiteSEO, Loginizer optimal settings.  
- Include before/after Lighthouse screenshots.  
- Add deployment verification steps (check headers, validate HTML, run audits).

***

Ready for **Epic 6: Documentation, Deployment, and Future Extensibility** iterations?[1]

[1](https://ppl-ai-file-upload.s3.amazonaws.com/web/direct-files/attachments/38863689/82c6aec0-771d-4c19-a204-79af9354cfb6/Questionnaire-for-Your-Custom-WordPress-Theme.md)