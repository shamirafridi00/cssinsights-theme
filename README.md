# CSS Insights

**CSS Insights** is a premier digital platform designed to assist aspirants of the **Central Superior Services (CSS)** examination in Pakistan. It serves as a comprehensive academic repository, offering high-quality study materials, past papers, solutions, and interactive practice tools.

This repository contains the source code for the custom WordPress theme that powers the platform.

## 🚀 Key Features

### 📚 Academic Content Management

- **Subject Hubs**: Unified pages for every subject (e.g., Political Science) aggregating all related resources.
- **Smart Lessons**: Markdown-supported study notes with chapter tracking and reading time estimates.
- **Official Syllabus**: Categorized exam outlines (Compulsory, Optional, Groups) with auto-formatted presentation.

### 📝 Exam Resources

- **Past Papers Archive**: A digital library of official FPSC past papers, filterable by Year and Subject.
- **Detailed Solutions**: Specialized solution pages linked directly to past papers.
- **MCQ Practice**: An interactive system for practicing Multiple Choice Questions with instant feedback and explanations.

### 🎨 Premium Experience

- **Tailwind CSS**: Modern, utility-first styling for a completely responsive design.
- **Visually Distinct**: Color-coded sections for intuitive navigation (Blue for Lessons, Amber for Papers, Emerald for Solutions).
- **Print Friendly**: Optimized print styles for students who prefer offline reading (Save as PDF).

### ⚙️ Admin Power Tools

- **Custom Dashboard**: A restyled WordPress admin area with color-coded menus and consolidated academic post types.
- **Data Automation**: Scripts to generate sample content and manage taxonomy associations.

---

## 🛠️ Technical Stack

- **Platform**: WordPress 6.x
- **Language**: PHP 8.x
- **Styling**: Tailwind CSS (via CDN for development / Build process for production)
- **Frontend**: Vanilla JavaScript (no heavy frameworks)
- **Database**: MySQL

---

## 📦 Installation & Setup

1.  **Clone the Repository**

    ```bash
    git clone https://github.com/your-repo/cssinsights.git
    cd cssinsights
    ```

2.  **Setup WordPress**

    - Ensure you have a working WordPress installation (LocalWP, XAMPP, or Lando).
    - Link the theme directory:
      ```bash
      # Example symlink
      ln -s /path/to/repo/wp-content/themes/cssinsights-theme /var/www/html/wp-content/themes/cssinsights-theme
      ```

3.  **Activate Theme**

    - Go to **WP Admin > Appearance > Themes**.
    - Activate **CSS Insights Theme**.

4.  **Install Dependencies**

    - No plugin dependencies are strictly required for the core theme features (CPTs and Meta Boxes are native).
    - _Optional:_ 'Classic Editor' if you prefer avoiding Gutenberg blocks for raw content entry.

5.  **Generate Sample Data (Optional)**
    - Run the included generation script via WP-CLI to populate the site:
      ```bash
      wp eval-file wp-content/themes/cssinsights-theme/generate-all-sample-content.php
      ```

---

## 📂 Project Structure

```text
cssinsights-theme/
├── admin-styles.css          # Custom styling for WP Admin
├── archive-lesson.php        # Template for ALL Lessons
├── archive-past_paper.php    # Template for Past Papers Archive
├── archive-syllabus.php      # Template for Syllabus Archive
├── functions.php             # Core theme logic & CPT registration
├── header.php                # Global Header
├── footer.php                # Global Footer
├── single-lesson.php         # Individual Lesson view
├── single-mcq_set.php        # Individual MCQ Quiz view
├── taxonomy-subject.php      # The "Subject Hub" logic
└── style.css                 # Theme Metadata
```

---

## 🤝 Contribution

1.  Pick an issue or feature from the `docs/` folder (Epics).
2.  Create a feature branch (`git checkout -b feature/amazing-feature`).
3.  Commit your changes (`git commit -m 'Add amazing feature'`).
4.  Push to the branch.
5.  Open a Pull Request.

---

**Current Version:** v1.10.0 (Epic 10 Complete)
**Documentation:** See `docs/last-check-point.md` for detailed architectural status.
