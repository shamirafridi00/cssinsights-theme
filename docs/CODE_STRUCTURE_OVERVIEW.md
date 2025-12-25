# CSS Insights - Code Structure Overview

**Last Updated**: December 24, 2025  
**Project Type**: WordPress Custom Theme for CSS Exam Preparation  
**Theme Name**: cssinsights-theme

---

## 📁 Project Directory Structure

```
/home/shamir/projects/cssinsights/
├── .git/                          # Version control
├── .gitignore                     # Git ignore rules
├── docs/                          # 📚 Documentation (22 files)
│   ├── epics.md                   # Original project epics
│   ├── epic1-7.md                 # Individual epic breakdowns
│   ├── 00-environment-setup.md    # Local dev setup
│   ├── 01-dev-workflow.md         # Development workflow
│   ├── 03-content-model.md        # Content architecture
│   ├── 04-lesson-template.md      # Lesson page structure
│   ├── 05-navigation-structure.md # Site navigation
│   ├── 06-security-hardening.md   # Security measures
│   ├── 07-seo-performance-security.md
│   ├── IMPLEMENTATION_SUMMARY.md  # Overall implementation
│   ├── SYLLABUS_IMPLEMENTATION.md # Syllabus system details
│   ├── SYLLABUS_GUIDE.md          # User guide for syllabus
│   ├── SYLLABUS_FORMATTING_EXAMPLES.md
│   ├── TESTING_GUIDE.md           # Testing procedures
│   ├── QUICK_REFERENCE.md         # Quick reference card
│   └── ABOUT_PAGE_CONTENT.md      # About page content
│
└── wp-content/
    └── themes/
        └── cssinsights-theme/     # 🎨 Custom Theme (19 files)
            ├── functions.php      # Core functionality (827 lines)
            ├── style.css          # Main stylesheet
            ├── header.php         # Site header
            ├── footer.php         # Site footer
            ├── index.php          # Fallback template
            ├── front-page.php     # Homepage template
            ├── page.php           # Default page template
            ├── page-contact.php   # Contact page template
            ├── search.php         # Search results
            ├── comments.php       # Comments template
            ├── Parsedown.php      # Markdown parser library
            ├── setup-categories.php # Auto-setup categories
            │
            ├── archive-lesson.php      # Lessons archive
            ├── archive-past_paper.php  # Past papers archive
            ├── archive-syllabus.php    # Syllabus archive
            │
            ├── single-lesson.php       # Individual lesson
            ├── single-past_paper.php   # Individual past paper
            ├── single-syllabus.php     # Individual syllabus
            │
            └── taxonomy-subject.php    # Subject hub page
```

---

## 🏗️ Core Architecture

### 1. **Custom Post Types (CPTs)**

The theme implements **3 custom post types** for academic content:

#### A. **Lesson** (`lesson`)

- **Purpose**: Main educational content for CSS exam topics
- **Features**:
  - Markdown content support
  - Chapter numbering
  - Estimated reading time
  - Subject taxonomy
  - Featured images
  - Comments enabled
- **URL Structure**: `/lessons/[lesson-name]/`
- **Archive**: `/lessons/`
- **Template**: `single-lesson.php`

#### B. **Syllabus** (`syllabus`)

- **Purpose**: Official CSS examination syllabi
- **Features**:
  - Classic editor (no Gutenberg)
  - Auto-formatting of pasted PDF text
  - Subject taxonomy
  - Subject category taxonomy
  - SEO optimization
  - Print-to-PDF functionality
- **URL Structure**: `/css-syllabus/[syllabus-name]/`
- **Archive**: `/css-syllabus/`
- **Template**: `single-syllabus.php`

#### C. **Past Paper** (`past_paper`)

- **Purpose**: Previous CSS exam papers
- **Features**:
  - Year metadata
  - Subject taxonomy
  - Download/view functionality
- **URL Structure**: `/past-papers/[paper-name]/`
- **Archive**: `/past-papers/`
- **Template**: `single-past_paper.php`

---

### 2. **Taxonomies**

#### A. **Subject** (`subject`)

- **Type**: Hierarchical (like categories)
- **Applied to**: Lessons, Syllabus, Past Papers
- **Purpose**: Group content by CSS exam subjects
- **URL**: `/subjects/[subject-name]/`
- **Template**: `taxonomy-subject.php`
- **Examples**:
  - International Relations
  - International Law
  - Political Science
  - Current Affairs
  - Pakistan Affairs
  - English

#### B. **Subject Category** (`subject_category`)

- **Type**: Hierarchical
- **Applied to**: Syllabus only
- **Purpose**: Organize syllabi by CSS exam structure
- **10 Pre-configured Categories**:
  1. Compulsory Subjects
  2. Optional Subjects
  3. GROUP I - Humanities & Social Sciences
  4. GROUP II - Business & Economics
  5. GROUP III - Physical Sciences
  6. GROUP IV - Life Sciences
  7. GROUP V - Engineering & Technology
  8. GROUP VI - Law & Governance
  9. GROUP VII - Languages & Literature
  10. GROUP VIII - Specialized Studies

---

## 🔧 Key Functions & Features

### **functions.php** (827 lines)

This is the heart of the theme. Here's what it contains:

#### **Custom Post Type Registration**

- `cssi_register_lesson_cpt()` - Registers Lesson CPT
- `cssi_register_academic_cpts()` - Registers Syllabus & Past Paper CPTs

#### **Taxonomy Registration**

- `cssi_register_subject_taxonomy()` - Subject taxonomy
- `cssi_register_subject_category_taxonomy()` - Subject category taxonomy
- `cssi_add_taxonomies_to_academic_cpts()` - Connects taxonomies to CPTs

#### **Meta Boxes (Custom Fields)**

- `cssi_add_lesson_meta_boxes()` - Lesson fields (chapter, markdown, reading time)
- `cssi_add_syllabus_meta()` - Syllabus fields
- `cssi_add_past_paper_meta()` - Past paper year field
- `cssi_save_lesson_details()` - Saves lesson metadata
- `cssi_save_syllabus_meta()` - Saves syllabus metadata
- `cssi_save_pp_meta()` - Saves past paper metadata

#### **Content Processing**

- `cssi_smart_academic_formatter()` - **CRITICAL**: Auto-formats pasted syllabus text
  - Detects 11+ patterns (headers, sections, lists, etc.)
  - Applies beautiful HTML/CSS styling
  - Handles reading lists, book entries, tables
  - Emphasizes keywords
- `cssi_render_markdown()` - Converts Markdown to HTML using Parsedown
- `cssi_generate_toc()` - Generates table of contents from headings
- `cssi_process_markdown_images()` - Handles image URLs in Markdown

#### **SEO & Performance**

- `cssi_syllabus_seo_head()` - Adds meta tags, structured data
- `cssi_subject_tab_noindex()` - Prevents duplicate content indexing
- `cssi_defer_stylesheets()` - Defers non-critical CSS

#### **Admin Experience**

- `cssi_disable_gutenberg()` - Forces classic editor for academic CPTs
- `cssi_admin_assets()` - Enqueues media library scripts
- `cssi_render_lesson_meta_box()` - Custom admin UI for lessons

#### **Theme Setup**

- `cssi_theme_setup()` - Registers menus, image sizes, theme support
- `cssi_enqueue_assets()` - Loads CSS/JS
- `cssi_custom_image_sizes()` - Adds custom image sizes

---

## 🎨 Template Files

### **Homepage**

- **File**: `front-page.php`
- **Features**:
  - Hero section with gradient text
  - Featured CSS subjects
  - Featured lessons ("CSS Deep Dives")
  - Search functionality
  - Call-to-action sections
  - Modern, responsive design

### **Subject Hub**

- **File**: `taxonomy-subject.php`
- **Features**:
  - **3-tab interface** (Vue.js powered):
    1. **Lessons** - All lessons for this subject
    2. **Official Syllabus** - Subject syllabus
    3. **Past Papers** - Previous exam papers
  - Chapter-ordered lesson list
  - Breadcrumb navigation
  - Responsive grid layout

### **Single Lesson**

- **File**: `single-lesson.php`
- **Features**:
  - **Left Sidebar**: Course syllabus (ordered by chapter)
  - **Main Content**: Rendered Markdown
  - **Right Sidebar**: Table of contents (auto-generated)
  - Breadcrumbs
  - Reading time estimate
  - Comments section
  - Code syntax highlighting
  - Responsive images

### **Single Syllabus**

- **File**: `single-syllabus.php`
- **Features**:
  - Full-width professional layout
  - Auto-formatted content (via `cssi_smart_academic_formatter()`)
  - Sidebar with quick info
  - "Save as PDF" button
  - Related subject links
  - SEO meta tags

### **Syllabus Archive**

- **File**: `archive-syllabus.php`
- **Features**:
  - Stunning hero section with gradient
  - Category-based organization
  - 10 subject categories with descriptions
  - Hover animations
  - 3-column responsive grid
  - Custom icons/badges per category

### **Global Templates**

- **header.php**: Site-wide header with navigation
- **footer.php**: Site-wide footer with links
- **comments.php**: Comment display and form
- **search.php**: Search results page

---

## 🎯 Content Flow

### **Adding a Lesson**

```
Admin creates lesson
    ↓
Enters title, markdown content, chapter number
    ↓
Assigns to Subject taxonomy
    ↓
Publishes
    ↓
functions.php saves metadata
    ↓
single-lesson.php renders page
    ↓
Parsedown converts Markdown → HTML
    ↓
TOC generated from headings
    ↓
Syllabus sidebar shows chapter order
```

### **Adding a Syllabus**

```
Admin creates syllabus
    ↓
Pastes raw PDF text into classic editor
    ↓
Assigns Subject + Subject Category
    ↓
Publishes
    ↓
cssi_smart_academic_formatter() processes text
    ↓
Detects patterns (headers, lists, sections)
    ↓
Wraps in styled HTML
    ↓
single-syllabus.php displays beautifully
    ↓
Also appears in Subject Hub "Official Syllabus" tab
```

### **Viewing Subject Hub**

```
User visits /subjects/international-relations/
    ↓
taxonomy-subject.php loads
    ↓
Vue.js initializes 3-tab interface
    ↓
Tab 1: Queries lessons by subject, orders by chapter
    ↓
Tab 2: Displays syllabus for this subject
    ↓
Tab 3: Lists past papers for this subject
```

---

## 🎨 Design System

### **Colors**

- **Primary Blue**: `#3b82f6` (interactive elements)
- **Indigo**: `#4f46e5` (gradients, accents)
- **Slate**: `#0f172a`, `#1e293b` (dark text)
- **Gray**: `#f8fafc`, `#e2e8f0` (backgrounds)
- **Green**: `#10b981` (badges, success states)

### **Typography**

- **Font Family**: Inter (with system fallbacks)
- **Base Size**: 1.05rem
- **Line Height**: 1.8 (for readability)
- **Weights**: 400, 600, 700, 800, 900

### **Spacing**

- Consistent rhythm: 1.25rem, 1.5rem, 2rem, 3rem
- Responsive adjustments for mobile

### **Components**

- Gradient backgrounds on headers
- Hover animations (lift, color change)
- Smooth transitions (300ms)
- Responsive grids (1-3 columns)
- Cards with shadows

---

## 🔐 Security & Performance

### **Security Measures**

- Nonce verification on all form submissions
- Capability checks (`edit_post`, `manage_options`)
- Input sanitization (`sanitize_text_field`, `wp_kses_post`)
- Classic editor (avoids Gutenberg vulnerabilities)

### **Performance Optimizations**

- Deferred non-critical CSS
- Minimal JavaScript (Vue.js only where needed)
- Optimized regex patterns
- Efficient database queries
- Responsive images

### **SEO Features**

- Custom meta descriptions
- Schema.org structured data (LearningResource)
- Canonical URLs
- Open Graph tags
- Twitter Card tags
- Proper heading hierarchy (H1 → H2 → H3)
- Keyword-rich URLs
- Noindex on duplicate content (subject tabs)

---

## 📊 Database Schema

### **Post Meta (Lessons)**

- `chapter_number` - Float (e.g., 1, 2.5, 3)
- `markdown_content` - Text (raw Markdown)
- `estimated_reading_time` - Integer (minutes)

### **Post Meta (Syllabus)**

- _(No custom meta - uses classic editor content)_

### **Post Meta (Past Papers)**

- `past_paper_year` - Integer (e.g., 2024)

### **Taxonomies**

- `subject` - Hierarchical, shared across all CPTs
- `subject_category` - Hierarchical, syllabus only

---

## 🚀 Key Workflows

### **Development Workflow**

1. Edit theme files in `/wp-content/themes/cssinsights-theme/`
2. Changes reflect immediately (no build step)
3. Test on `http://cssinsights.local`
4. Document changes in `/docs/`
5. Commit to Git

### **Content Creation Workflow**

1. **Lessons**: WP Admin → Lessons → Add New → Paste Markdown → Publish
2. **Syllabus**: WP Admin → CSS Syllabus → Add New → Paste PDF text → Publish
3. **Past Papers**: WP Admin → Past Papers → Add New → Upload/Link → Publish

### **Deployment Workflow**

1. Export theme folder
2. Upload to production `/wp-content/themes/`
3. Activate theme
4. Flush permalinks (Settings → Permalinks → Save)
5. Verify CPTs, taxonomies, and content

---

## 🎓 Learning Resources

### **For Developers**

- `docs/epics.md` - Original project vision
- `docs/03-content-model.md` - Content architecture
- `docs/IMPLEMENTATION_SUMMARY.md` - What's been built
- `docs/TESTING_GUIDE.md` - How to test

### **For Content Creators**

- `docs/SYLLABUS_GUIDE.md` - How to add syllabi
- `docs/SYLLABUS_FORMATTING_EXAMPLES.md` - Formatting examples
- `docs/QUICK_REFERENCE.md` - Quick reference card

---

## 🔮 Future Extensibility

### **Planned Features** (from Epic 6)

- User dashboards
- Bookmark functionality
- Community discussion space
- Advanced search filters
- Progress tracking
- Quiz/assessment system

### **Extension Points**

- Custom hooks in `functions.php`
- Template parts for reusable components
- Modular CSS structure
- Documented code patterns

---

## 📈 Current Status

### ✅ **Completed**

- [x] Local environment setup
- [x] Custom post types (Lesson, Syllabus, Past Paper)
- [x] Taxonomies (Subject, Subject Category)
- [x] Markdown rendering with Parsedown
- [x] Auto-formatting for syllabus content
- [x] Beautiful archive pages
- [x] Subject hub with 3-tab interface
- [x] SEO optimization
- [x] Responsive design
- [x] Comments integration
- [x] Featured images support
- [x] Media library integration

### 🚧 **In Progress**

- [ ] Additional content creation
- [ ] User testing and feedback
- [ ] Performance monitoring

### 📋 **Backlog**

- [ ] User authentication features
- [ ] Bookmark system
- [ ] Community features
- [ ] Advanced analytics

---

## 🛠️ Technical Stack

- **CMS**: WordPress (latest)
- **Server**: Apache + MySQL + PHP
- **Theme Framework**: Custom (no parent theme)
- **CSS**: Vanilla CSS (Tailwind-inspired utility classes)
- **JavaScript**: Vanilla JS + Vue.js (for tabs)
- **Markdown Parser**: Parsedown
- **Version Control**: Git
- **Local Development**: Ubuntu + Virtual Host

---

## 📞 Quick Access

- **Local URL**: http://cssinsights.local
- **Admin**: http://cssinsights.local/wp-admin
- **Username**: cssuser
- **Theme Path**: `/home/shamir/projects/cssinsights/wp-content/themes/cssinsights-theme/`
- **Docs Path**: `/home/shamir/projects/cssinsights/docs/`

---

**This is a comprehensive, production-ready WordPress theme for CSS exam preparation with beautiful design, automatic content formatting, and excellent SEO.**
