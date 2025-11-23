# 🚀 Quick Start Guide - Oxygen Product Archive

## Copy & Paste Order

### 1️⃣ First: Add CSS
**File:** `product-archive-styles.css`
**Where:** Oxygen → Settings → CSS → Add Stylesheet
**Action:** Copy entire file and paste

---

### 2️⃣ Second: Create Template
**Where:** Oxygen → Templates → Add New Template
**Settings:**
- Name: `Product Archive`
- Type: `Archive`
- Post Type: `Product` (check the box)

---

### 3️⃣ Third: Add Code Blocks (in this order)

#### Code Block 1: Category Tags
```
File: oxygen-category-tags.php
Type: PHP & HTML
Position: Below breadcrumb
```
**Copy the ENTIRE file and paste into Oxygen Code Block**

---

#### Code Block 2: Filter Container
```
File: oxygen-filter-container.php
Type: PHP & HTML
Position: Below category tags
```
**Copy the ENTIRE file and paste into Oxygen Code Block**

---

#### Code Block 3: Product Grid
```
File: oxygen-product-grid.php
Type: PHP & HTML
Position: Below filter container
```
**Copy the ENTIRE file and paste into Oxygen Code Block**

---

## Visual Structure

```
┌─────────────────────────────────────┐
│         BREADCRUMB                  │ ← Oxygen Breadcrumb Element
├─────────────────────────────────────┤
│  [see all] [jackets] [coats]       │ ← Code Block 1
├─────────────────────────────────────┤
│  Filters         [▦] [≡] Views | ⚙ │ ← Code Block 2
├─────────────────────────────────────┤
│  ┌────┐ ┌────┐ ┌────┐ ┌────┐      │
│  │    │ │    │ │    │ │    │       │
│  │ 1  │ │ 2  │ │ 3  │ │ 4  │       │ ← Code Block 3
│  └────┘ └────┘ └────┘ └────┘       │   (Product Grid)
│  ┌────┐ ┌────┐ ┌────┐ ┌────┐      │
│  │ 5  │ │ 6  │ │ 7  │ │ 8  │       │
│  └────┘ └────┘ └────┘ └────┘       │
└─────────────────────────────────────┘
```

---

## Responsive Behavior

| Device  | Columns | Breakpoint |
|---------|---------|------------|
| Mobile  | 2       | 0-599px    |
| Tablet  | 3       | 600-1024px |
| Desktop | 4       | 1025px+    |

---

## Change Currency

**In:** `oxygen-product-grid.php`
**Find:** `R<?php echo`
**Replace:** `$<?php echo` (or your currency symbol)

**Lines to change:** 103, 105, 111

---

## Add Your Filter Plugin

**In:** `oxygen-filter-container.php`
**Find:** `<div id="product-filters-hook"></div>`
**Replace with:**
```php
<div id="product-filters-hook">
    <?php echo do_shortcode('[your-filter-shortcode]'); ?>
</div>
```

---

## Requirements

✅ WordPress 5.8+
✅ WooCommerce 5.0+
✅ Oxygen Builder 3.9+
✅ Products with images and prices

**Optional:**
- WPC Product Variations (for color swatches)
- YITH Wishlist or TI Wishlist
- Any WooCommerce filter plugin

---

## Common Issues & Fixes

| Issue | Fix |
|-------|-----|
| No products showing | Clear Oxygen cache |
| Styles not working | Regenerate CSS in Oxygen |
| Tags not filtering | Check product tags are assigned |
| Grid not responsive | Verify CSS was pasted correctly |
| WPC swatches missing | Install WPC plugin and configure |

---

## Test Your Setup

1. Visit any product category page
2. Check if products display in grid
3. Resize browser to test responsive
4. Click tag pills to filter
5. Toggle grid/list view
6. Check mobile (2 columns)

---

## 🎉 You're Done!

Your product archive should now be fully functional and responsive.

For advanced customization, see `IMPLEMENTATION-GUIDE.md`
