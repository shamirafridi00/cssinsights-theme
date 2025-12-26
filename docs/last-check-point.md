# CSS Insights - System Checkpoint (v1.10.0)

**Date:** 2025-12-26  
**Status:** Stable / Feature Complete (Epic 10)

## 1. System Overview

CSS Insights is a specialized WordPress content management system designed for **Central Superior Services (CSS) examination preparation**. The system transforms standard WordPress functionality into a robust academic learning management platform (LMS-lite) using a custom theme architecture.

### Core Philosophy

- **Academic Rigor**: Content prioritization for study materials (Papers, Syllabi, Lessons).
- **Visual Premiumness**: High-end UI using Tailwind CSS and glassmorphism effects.
- **Admin Efficiency**: A customized backend experience tailored for content editors.
- **Future Proofing**: Scalable taxonomy and post-type architecture.

---

## 2. Content Architecture

### Custom Post Types (CPTs)

| Post Type      | Slug             | Description            | Key Features                                                                                 |
| :------------- | :--------------- | :--------------------- | :------------------------------------------------------------------------------------------- |
| **Lesson**     | `lesson`         | Core study notes       | • Markdown Support<br>• Chapter numbering<br>• Estimated reading time                        |
| **Syllabus**   | `syllabus`       | Official exam outlines | • Categorized by Groups (I-VIII)<br>• Auto-formatted lists<br>• Print-friendly view          |
| **Past Paper** | `past_paper`     | Official exam papers   | • Year filtering<br>• Subject-based archiving<br>• "Solution Available" linkage              |
| **Solution**   | `paper_solution` | Detailed answers       | • Linked to specific Papers<br>• Emerald color theme<br>• Markdown support for academic text |
| **MCQ Set**    | `mcq_set`        | Practice quizzes       | • Interactive auto-formatting<br>• Answer masking/highlighting<br>• Explanations support     |

### Taxonomies

1.  **Subject (`subject`)**: The central taxonomy connecting all content types. A single subject (e.g., "Political Science") aggregates Lessons, Papers, Syllabi, and MCQs in the "Subject Hub".
2.  **Subject Category (`subject_category`)**: Used primarily for Syllabi to organize subjects into "Compulsory", "Optional", and "Groups I-VIII".

---

## 3. Feature Highlights (v1.10.0)

### Frontend (Theme)

- **Subject Hub**: A unified tabbed interface (`taxonomy-subject.php`) displaying Lessons, Past Papers (with year filter), and Syllabus for a specific subject.
- **Smart Academic Formatter**: A custom PHP function (`cssi_smart_academic_formatter`) that converts raw text/markdown into beautiful HTML with proper headings, lists, and highlighting.
- **Interactive MCQs**: A specialized parser that turns text-based MCQs (Question, Options A-D, Answer) into an interactive frontend quiz component.
- **Responsive Design**: Mobile-first architecture using Tailwind CSS utility classes.

### Backend (Admin)

- **Premium Admin Styles**: Custom CSS (`admin-styles.css`) injected into the dashboard:
  - **Color-Coded Menus**: Lessons (Blue), Syllabus (Indigo), Papers (Amber), Solutions (Emerald), MCQs (Violet).
  - **Modern Inputs**: Rounded corners, spacious padding, and clean typography.
- **Menu Reorganization**: Academic content types are grouped at the top of the sidebar for immediate access.
- **Native Meta Boxes**: Replaced complex ACF dependencies with lightweight, native PHP meta boxes for performance and control.

### Automation

- **Sample Content Generators**: Scripts (`generate-all-sample-content.php`) available to bootstrap the database with realistic test data for verification.

---

## 4. Technical Configuration

### File Structure

```
/wp-content/themes/cssinsights-theme/
├── style.css                 # Theme Metadata
├── functions.php             # Core Logic (CPTs, Taxonomies, Meta Boxes)
├── admin-styles.css          # Backend Styling
├── tailwind.config.js        # (Reference)
├── archive-*.php             # Archive Templates (Grid Layouts)
├── single-*.php              # Single Post Templates
├── taxonomy-subject.php      # Subject Hub Template
└── assets/                   # Static resources
```

### Critical Functions

- `cssi_smart_academic_formatter()`: Text processing engine.
- `cssi_format_mcq_content()`: MCQ parsing engine.
- `cssi_customize_admin_menu()`: Admin menu reordering logic.
- `cssi_apply_custom_menu_order()`: Enforcing menu sequence.

---

## 5. Recent Changelog (Epic 10)

- **Feature**: Separated Solutions from Past Papers into a dedicated CPT.
- **Feature**: Implemented linking mechanism between Papers and Solutions.
- **Feature**: Developed comprehensive MCQ system (CPT + Frontend + Formatter).
- **UI**: Fixed spacing issues across Archive headers and Filters.
- **UX**: Added "Print to PDF" functionality for academic resources.
- **Dev**: Generated 20+ sample content items for thorough testing.

---

## 6. Access & Credentials (Local)

- **URL**: http://cssinsights.local/
- **Admin**: http://cssinsights.local/wp-admin/
- **User**: `cssuser`
- **Pass**: `l&pk^29E*HDc@F1O5L`

---

## 7. Next Steps

- **Production Deployment**: Prepare `env` variables and database migration.
- **SEO Tuning**: Finalize meta tags and schema markup (Epic 5).
- **Performance**: Enable object caching and asset minification.
