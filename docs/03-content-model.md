# Content Model: CSS Lessons

## 1. Core Entity: Lesson
The **Lesson** is the fundamental unit of content for the CSS Insights platform. It represents a specific topic, chapter, or concept within the CSS exam syllabus.
- **Slug**: `lesson`
- **Purpose**: To deliver structured educational content for exam preparation.
- **Hierarchy**: None (Lessons are flat, organized by Subjects).
- **Supports**: Title, Editor, Comments, Revisions, Author.
- **Archive**: `/lessons/`

## 2. Taxonomy: Subject
Lessons are grouped by **Subjects**, corresponding to the CSS exam papers.
- **Slug**: `subject`
- **Type**: Hierarchical (Like Categories)
- **Rewrite**: `/subjects/`
- **Admin Column**: Yes (Visible in Lesson list)
- **Planned Subjects**:
  - International Relations
  - International Law
  - Political Science
  - Current Affairs
  - Pakistan Affairs
  - English Essay / Composition

## 3. Metadata Fields
Each lesson requires specific metadata for organization and display. We are using **Native WordPress Meta Boxes** (Custom Fields) instead of plugins to ensure stability and zero dependencies.

| Field Name | Type | Description | Example |
| :--- | :--- | :--- | :--- |
| `chapter_number` | Number | Defines the order of the lesson within a subject. | `1`, `2.5` |
| `markdown_content` | Text Area | The raw content of the lesson in Markdown format. | `# Introduction...` |
| `estimated_reading_time` | Number | (Optional) Minutes to read. | `15` |
| `difficulty` | Select | (Future) Beginner, Intermediate, Advanced. | `Beginner` |

## 4. Relationship Example
**Lesson**: "Theories of Realism"
- **Post Type**: `lesson`
- **Taxonomy (Subject)**: International Relations
- **Metadata**:
  - `chapter_number`: 3
  - `markdown_content`: [Markdown text...]

**Lesson**: "Sources of International Law"
- **Post Type**: `lesson`
- **Taxonomy (Subject)**: International Law
- **Metadata**:
  - `chapter_number`: 1
