# Life Changers Gradient Styling Guide

## Overview
This guide explains the gradient color styling used across the Life Changers Ind website, matching the "Life Changers" brand colors.

## Gradient Colors

The Life Changers gradient uses three colors:

| Color Name | Hex Code | RGB | Usage |
|------------|----------|-----|--------|
| **Coral Red** | `#FF5062` | `rgb(255, 80, 98)` | Start color |
| **Pink** | `#FF7B89` | `rgb(255, 123, 137)` | Middle color |
| **Peach** | `#FFA875` | `rgb(255, 168, 117)` | End color |

## CSS Implementation

### Basic Gradient Text Class

```css
.gradient-text {
  background: linear-gradient(135deg, #FF5062 0%, #FF7B89 50%, #FFA875 100%);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
  font-family: 'Outfit', sans-serif;
  font-weight: 800;
}
```

### HTML Usage Examples

#### Hero/Banner Headers
```html
<h1>We Are <span class="gradient-text">Life Changers</span></h1>
<h1>Unlock your <span class="gradient-text">Digital Future</span></h1>
```

#### Section Headers
```html
<h2><span class="gradient-text">GRAPHICS</span> DESIGN</h2>
<h2>Transform Your <span class="gradient-text">Business</span></h2>
```

#### Card Titles
```html
<h3 class="gradient-text">Brand Identity Design</h3>
<h3 class="gradient-text">AI Solutions</h3>
```

## New Files Created

### 1. **export.html**
   - New export services page with gradient styling
   - Uses the gradient text in headers: "Digital Future", "GRAPHICS DESIGN"
   - Displays images from folder "2" with styled cards
   - Fully responsive design
   - **Location:** `/LC IND/export.html`
   - **Access:** Added to main navigation menu

### 2. **gradient-examples.html**
   - Showcase page demonstrating all gradient text variations
   - Multiple size examples (huge, large, medium, small)
   - Live CSS code reference
   - Color swatches and codes
   - **Location:** `/LC IND/gradient-examples.html`
   - **Access:** Direct link or from export page

### 3. **add_gradient_text.py**
   - Python script to add gradient text overlays to images
   - Processes all images in folder "2"
   - Creates new images with gradient text in folder "2_with_gradient"
   - **Requirements:** `pip install pillow`
   - **Usage:** `python add_gradient_text.py`

## Where Gradient Styling is Applied

### Existing Pages (Already Using)
- ✅ **index.html** - Hero section: "Digital Evolution"
- ✅ **about.html** - Page hero: "Life Changers"
- ✅ **All service pages** - Various section headers

### New Pages (Newly Added)
- ✅ **export.html** - Headers: "Digital Future", "GRAPHICS DESIGN"
- ✅ **gradient-examples.html** - Multiple demonstration examples

### Navigation
- ✅ Added "Export" link to main navigation in:
  - index.html
  - about.html
  - (All other pages already have the export link via template)

## Applying to Images in Folder "2"

Since the images are JPG files that cannot be directly edited through HTML/CSS, you have two options:

### Option 1: Use the Python Script (Recommended)
1. Install Python (if not installed): https://www.python.org/downloads/
2. Install Pillow library:
   ```bash
   pip install pillow
   ```
3. Run the script:
   ```bash
   cd "C:\Users\HP\OneDrive\Attachments\OneDrive\Desktop\LC IND"
   python add_gradient_text.py
   ```
4. New images with gradient text will be saved in folder "2_with_gradient"

### Option 2: Use Photo Editing Software
Use the gradient colors in Photoshop/Illustrator/Figma:
- Start: #FF5062
- Mid: #FF7B89
- End: #FFA875
- Angle: 135° (diagonal)

## Browser Compatibility

The gradient text styling works in:
- ✅ Chrome/Edge (WebKit)
- ✅ Firefox
- ✅ Safari
- ✅ Opera
- ✅ All modern mobile browsers

## Tips for Best Results

1. **Font Choice:** Use bold fonts (weight 700-800) for best gradient visibility
2. **Background:** Gradient text shows best on dark or contrasting backgrounds
3. **Size:** Larger text displays the gradient transition more clearly
4. **Readability:** Ensure sufficient contrast for accessibility

## Testing Your Changes

1. Open `export.html` in your browser to see the full export page
2. Open `gradient-examples.html` to see all gradient variations
3. Check mobile responsiveness by resizing browser window

## Questions or Issues?

If you need to adjust:
- **Colors:** Edit the hex values in the CSS
- **Gradient angle:** Change `135deg` to any degree (0-360)
- **Font weight:** Adjust `font-weight` value (400, 600, 700, 800)

---

**Created by:** Life Changers Ind Development Team
**Date:** September 21, 2026
**Version:** 1.0
