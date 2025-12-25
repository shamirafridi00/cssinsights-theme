# Syllabus System - Testing & Setup Guide

## 🚀 Quick Start

### Step 1: Login to WordPress Admin

- URL: `http://cssinsights.local/wp-admin`
- Username: `cssuser`
- Password: `l&pk^29E*HDc@F1O5L`

### Step 2: Verify Categories Created

1. Go to **CSS Syllabus** → **Subject Categories**
2. You should see 10 categories automatically created:
   - ✅ Compulsory Subjects
   - ✅ Optional Subjects
   - ✅ GROUP I through GROUP VIII

**Note**: Categories are created automatically when you first visit the admin panel!

---

## 📝 Testing Checklist

### Test 1: Add Your First Syllabus

1. **Navigate**: CSS Syllabus → Add New Syllabus

2. **Enter Title**: `English (Precis & Composition)`

3. **Assign Subject**:

   - Scroll to "Subjects" box on right
   - Click "+ Add New Subject" if needed
   - Enter: `English`
   - Click "Add New Subject"

4. **Assign Category**:

   - Scroll to "Subject Categories" box
   - Check: `Compulsory Subjects`

5. **Paste Content**:

   - Copy this sample text:

   ```
   PAPER: ENGLISH (PRECIS & COMPOSITION) (100 MARKS)
   The examination in this subject will be based upon a paper carrying 100 marks to Test the
   candidate's abilities to handle Precis Writing, Reading Comprehension, Sentence
   Structuring, Translation, Grammar and Vocabulary, etc.

   I. Precis Writing (20 marks)
   A careful selected passage with an orientation of generic understanding and enough
   flexibility for compression shall be given for précising and suggesting an appropriate title.

   II. Reading Comprehension (20 marks)
   A carefully selected passage that is rich in substance but not very technical or discipline-
   specific shall be given, followed by five questions, each carrying 4 marks.

   SUGGESTED READINGS
   S.No. Title Author
   1. English Grammar in Use Raymond Murphy (Cambridge University Press).
   2. Practical English Usage M.Swan (Oxford University Press).
   ```

6. **Publish**: Click the blue "Publish" button

7. **View**: Click "View Syllabus" to see the beautiful formatting!

---

### Test 2: Verify Archive Page

1. **Visit**: `http://cssinsights.local/css-syllabus/`

2. **Check**:
   - ✅ Beautiful hero header with gradient
   - ✅ "Compulsory Subjects" section appears
   - ✅ Your English syllabus shows in a card
   - ✅ Category description displays
   - ✅ Hover effects work on cards

---

### Test 3: Verify Single Syllabus Page

1. **Click** on the English syllabus card

2. **Check**:
   - ✅ URL is: `http://cssinsights.local/css-syllabus/english-precis-composition/`
   - ✅ Paper header has dark gradient background
   - ✅ Roman numerals (I., II.) are in styled boxes
   - ✅ Reading list is beautifully formatted
   - ✅ Sidebar shows quick info
   - ✅ "Save as PDF" button works

---

### Test 4: Add More Syllabi

**Add General Science (Optional Subject)**:

1. Title: `General Science & Ability`
2. Subject: `General Science`
3. Category: `Optional Subjects`
4. Content: [Paste the General Science syllabus you provided]
5. Publish

**Add Political Science (GROUP I)**:

1. Title: `Political Science`
2. Subject: `Political Science`
3. Category: `GROUP I`
4. Content: [Paste any syllabus text]
5. Publish

---

### Test 5: Verify Archive Organization

1. **Visit**: `http://cssinsights.local/css-syllabus/`

2. **Check**:
   - ✅ Three sections now appear:
     - Compulsory Subjects (1 subject)
     - Optional Subjects (1 subject)
     - GROUP I (1 subject)
   - ✅ Each section has its custom description
   - ✅ Sections are properly organized
   - ✅ All cards display correctly

---

### Test 6: Subject Hub Integration

1. **Visit**: `http://cssinsights.local/subjects/english/`

2. **Check**:
   - ✅ Three tabs appear: Lessons | Official Syllabus | Past Papers
   - ✅ Click "Official Syllabus" tab
   - ✅ English syllabus displays in the tab
   - ✅ Link to full page works

---

## 🎨 Visual Elements to Verify

### Archive Page (`/css-syllabus/`)

- [ ] Hero section with gradient text
- [ ] Blue badge with "Official CSS Syllabus"
- [ ] Category sections with gradient icon boxes
- [ ] Italic descriptions under each category
- [ ] 3-column grid of syllabus cards (responsive)
- [ ] Hover effects (cards lift up, shadows appear)
- [ ] CTA section at bottom with gradient background

### Single Syllabus Page

- [ ] Paper header with dark gradient
- [ ] Blue animated badge for marks
- [ ] Roman numeral sections in rounded boxes
- [ ] Hover effects on sections (gray → blue)
- [ ] Reading list with book icon
- [ ] Book entries in hoverable cards
- [ ] Sidebar with quick info
- [ ] Print button functionality

### Admin Dashboard

- [ ] "CSS Syllabus" menu item
- [ ] "Subject Categories" submenu
- [ ] Instructions box in sidebar
- [ ] Subject taxonomy box
- [ ] Subject Categories taxonomy box
- [ ] No "Year" field (removed)

---

## 🔧 Customization Guide

### Edit Category Descriptions

1. Go to: **CSS Syllabus** → **Subject Categories**
2. Click on any category (e.g., "GROUP I")
3. Edit the **Description** field
4. Click "Update"
5. Visit `/css-syllabus/` to see updated description

### Add New Categories

1. Go to: **CSS Syllabus** → **Subject Categories**
2. Enter **Name**: e.g., "GROUP IX"
3. Enter **Slug**: e.g., "group-ix"
4. Enter **Description**: Your custom note
5. Click "Add New Subject Category"

### Reorder Categories

Categories display in the order they were created. To change order:

1. Use a plugin like "Simple Custom Post Order"
2. Or manually set term IDs in the database

---

## 📱 Mobile Testing

1. **Resize browser** to mobile width (or use phone)

2. **Check**:
   - [ ] Archive page is responsive
   - [ ] Cards stack vertically
   - [ ] Text is readable
   - [ ] Buttons are tappable
   - [ ] Gradients display correctly

---

## 🐛 Troubleshooting

### Categories Not Showing

**Solution**: Visit any admin page once. The setup script runs automatically.

### Syllabus Not Appearing in Archive

**Solution**: Make sure you assigned a Subject Category to the syllabus.

### Formatting Not Working

**Solution**:

1. Check that content follows the pattern (PAPER:, Part-I, I., etc.)
2. View page source to see if HTML is generated
3. Clear browser cache

### 404 Error on Archive Page

**Solution**:

1. Go to **Settings** → **Permalinks**
2. Click "Save Changes" (this flushes rewrite rules)
3. Try visiting `/css-syllabus/` again

---

## ✅ Success Criteria

Your system is working perfectly if:

1. ✅ You can add syllabi in under 30 seconds
2. ✅ Archive page shows all categories beautifully
3. ✅ Single pages have automatic formatting
4. ✅ Hover effects work smoothly
5. ✅ Mobile view is responsive
6. ✅ Subject hub integration works
7. ✅ SEO meta tags are present (view page source)
8. ✅ Print functionality works

---

## 🎉 Next Steps

Once testing is complete:

1. **Add all CSS syllabi** using the simple workflow
2. **Customize category descriptions** to your liking
3. **Share the archive page** with students
4. **Monitor Google Search Console** for SEO improvements

---

## 📊 Expected Results

### Archive Page

- **URL**: `http://cssinsights.local/css-syllabus/`
- **Sections**: 10 categories (Compulsory, Optional, 8 Groups)
- **Layout**: Beautiful cards organized by category
- **Performance**: Fast loading, smooth animations

### Single Pages

- **URL Pattern**: `http://cssinsights.local/css-syllabus/[subject-name]/`
- **Formatting**: Automatic, beautiful, professional
- **SEO**: Fully optimized with meta tags
- **Features**: Print-to-PDF, sidebar navigation

### Admin Experience

- **Time to Add**: ~30 seconds per syllabus
- **Difficulty**: Copy, paste, publish (that's it!)
- **Organization**: Clear categories and subjects

---

**Happy Testing! 🚀**

If everything works as expected, you now have a world-class syllabus management system!
