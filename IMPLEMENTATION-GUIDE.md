# Product Archive Implementation Guide for Oxygen Builder

## 📋 Overview

This guide will help you implement a fully responsive WooCommerce product archive with:
- ✅ Responsive grid (2-col mobile → 4-col desktop)
- ✅ Category tag filtering
- ✅ Filter plugin integration
- ✅ Grid/List view toggle
- ✅ WPC Variations color swatches
- ✅ Sale badges & discount percentages
- ✅ Wishlist integration
- ✅ Mobile-first design

---

## 📁 Files Created

1. **oxygen-category-tags.php** - Category tags section (see all, jackets, coats, etc.)
2. **oxygen-filter-container.php** - Filter placeholder with view toggle
3. **oxygen-product-grid.php** - Main product grid with all features
4. **product-archive-styles.css** - Complete responsive CSS styling

---

## 🚀 Step-by-Step Implementation

### Step 1: Create Product Archive Template in Oxygen

1. Go to **Oxygen → Templates → Add New Template**
2. Name it: `Product Archive`
3. Set **Template Type**: `Archive`
4. Under **Post Type Archives**, check `Product`
5. Click **Create Template**

### Step 2: Add CSS Stylesheet

**Option A: Global Stylesheet (Recommended)**
1. Go to **Oxygen → Settings → CSS**
2. Click **Add Stylesheet**
3. Name it: `Product Archive Styles`
4. Copy the entire contents of `product-archive-styles.css`
5. Paste into the stylesheet editor
6. Click **Save**

**Option B: Template-Specific CSS**
1. In your Product Archive template, click **Manage → Stylesheets**
2. Click **Add Stylesheet**
3. Paste the CSS from `product-archive-styles.css`
4. Click **Apply**

### Step 3: Build the Template Structure

In your Product Archive template, build this structure:

```
Section (Container)
├── Breadcrumb (Oxygen's Breadcrumb element or custom)
├── Code Block #1: Category Tags
├── Code Block #2: Filter Container
└── Code Block #3: Product Grid
```

### Step 4: Add Code Block #1 - Category Tags

1. Add **Code Block** element
2. Set **Code Type**: `PHP & HTML`
3. Open `oxygen-category-tags.php`
4. Copy ALL contents
5. Paste into the Code Block
6. Name it: `Category Tags Section`

### Step 5: Add Code Block #2 - Filter Container

1. Add another **Code Block** element below the first
2. Set **Code Type**: `PHP & HTML`
3. Open `oxygen-filter-container.php`
4. Copy ALL contents
5. Paste into the Code Block
6. Name it: `Filter & View Toggle`

### Step 6: Add Code Block #3 - Product Grid

1. Add another **Code Block** element below the second
2. Set **Code Type**: `PHP & HTML`
3. Open `oxygen-product-grid.php`
4. Copy ALL contents
5. Paste into the Code Block
6. Name it: `Product Grid`

### Step 7: Configure Oxygen Container Settings

1. Click on your main **Section** container
2. Set **Max Width**: `1400px` (or your preference)
3. Set **Padding**: `20px` on all sides
4. Set **Background**: `#fff` or your theme color

---

## 🎨 Customization Options

### Change Grid Columns

In `product-archive-styles.css`, modify these lines:

```css
/* Mobile: Change from 2 to 1 column */
.products-grid {
    grid-template-columns: repeat(1, 1fr); /* Was: repeat(2, 1fr) */
}

/* Desktop: Change from 4 to 5 columns */
@media (min-width: 1025px) {
    .products-grid {
        grid-template-columns: repeat(5, 1fr); /* Was: repeat(4, 1fr) */
    }
}
```

### Change Breakpoints

Current breakpoints:
- **Mobile**: 0-599px (2 columns)
- **Tablet**: 600-1024px (3 columns)
- **Desktop**: 1025px+ (4 columns)

To change:
```css
/* Example: Change desktop breakpoint to 900px */
@media (min-width: 900px) {
    .products-grid {
        grid-template-columns: repeat(4, 1fr);
    }
}
```

### Change Colors

```css
/* Sale badge background */
.sale-badge {
    background: #e53935; /* Change to your brand color */
}

/* Active tag pill */
.tag-pill.active {
    background: #000; /* Change to your brand color */
}

/* Sale price color */
.sale-price {
    color: #e53935; /* Change to your brand color */
}
```

### Change Currency Symbol

In `oxygen-product-grid.php`, find and replace `R` with your currency:

```php
<!-- Line 103 & 105 -->
<span class="original-price">$<?php echo number_format($regular_price, 2); ?></span>
<span class="sale-price">$<?php echo number_format($sale_price, 2); ?></span>
```

---

## 🔌 Plugin Integration

### WPC Product Variations

The code automatically detects and integrates with:
- **WPC Variations Radio Buttons for WooCommerce**
- **Variation Swatches for WooCommerce**

If using a different plugin, modify the variation section in `oxygen-product-grid.php` (lines 139-170).

### Wishlist Plugins

Automatically supports:
- **YITH WooCommerce Wishlist**
- **TI WooCommerce Wishlist**

Other plugins can be added in `oxygen-product-grid.php` (lines 117-130).

### Filter Plugins

The filter container (`oxygen-filter-container.php`) includes a placeholder div:

```html
<div id="product-filters-hook"></div>
```

**Common filter plugins that work:**
- **WOOF - WooCommerce Products Filter**
- **YITH WooCommerce Ajax Product Filter**
- **WooCommerce Product Filter by WBcom Designs**
- **FacetWP**

**To integrate:**
1. Install your filter plugin
2. Configure it to output in the `#product-filters-hook` div
3. Or use the plugin's shortcode in that location

Example:
```php
<div id="product-filters-hook">
    <?php echo do_shortcode('[woof]'); ?>
</div>
```

---

## 📱 Mobile Responsiveness

The grid automatically responds:

| Screen Size | Columns | Gap |
|-------------|---------|-----|
| 0-599px     | 2       | 15px |
| 600-1024px  | 3       | 20px |
| 1025px+     | 4       | 25px |

### Mobile Features:
- Horizontal scrolling for tags
- Wishlist always visible (no hover needed)
- Simplified filter controls
- Touch-friendly buttons (min 40px tap targets)

---

## 🔧 Troubleshooting

### Products Not Showing
1. Verify WooCommerce is active
2. Check if products are published
3. Ensure template is assigned to Product Archive
4. Clear Oxygen cache: **Oxygen → Settings → Cache → Clear Cache**

### Styles Not Applying
1. Clear browser cache
2. Check if CSS was saved properly
3. Inspect element to see if classes are present
4. Try regenerating CSS: **Oxygen → Settings → CSS → Regenerate CSS**

### Tags Not Filtering
1. Ensure products have tags assigned
2. Check if URL parameter is working: `?product_tag=jackets`
3. Verify tag slug matches product tags

### WPC Variations Not Showing
1. Install and activate WPC plugin
2. Check plugin settings
3. Ensure variations are set up on variable products
4. Clear all caches

### Wishlist Not Working
1. Install YITH or TI Wishlist plugin
2. Activate and configure
3. Clear cache
4. Test with plugin shortcode directly

---

## 🎯 Advanced Customizations

### Add Quick View

In `oxygen-product-grid.php`, inside `.product-actions` div (around line 135):

```php
<button class="quick-view-btn" data-product-id="<?php echo esc_attr($product_id); ?>">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
        <circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="2"/>
        <path d="M12 5C7 5 2.73 8.11 1 12.5 2.73 16.89 7 20 12 20s9.27-3.11 11-7.5C21.27 8.11 17 5 12 5z" stroke="currentColor" stroke-width="2"/>
    </svg>
</button>
```

### Add AJAX Load More

Replace the pagination section in `oxygen-product-grid.php`:

```php
<button class="load-more-btn" data-page="2" data-max="<?php echo $wp_query->max_num_pages; ?>">
    Load More Products
</button>

<script>
// Add AJAX load more functionality
jQuery('.load-more-btn').on('click', function() {
    var btn = jQuery(this);
    var page = btn.data('page');

    jQuery.ajax({
        url: '<?php echo admin_url('admin-ajax.php'); ?>',
        type: 'POST',
        data: {
            action: 'load_more_products',
            page: page,
        },
        success: function(response) {
            jQuery('.products-grid').append(response);
            btn.data('page', page + 1);

            if (page >= btn.data('max')) {
                btn.hide();
            }
        }
    });
});
</script>
```

### Add Product Badges (New, Featured, etc.)

In `oxygen-product-grid.php`, below the sale badge (around line 80):

```php
<?php
// Featured badge
if ($product->is_featured()) {
    echo '<div class="featured-badge">Featured</div>';
}

// New badge (products created in last 30 days)
$created_date = strtotime($product->get_date_created());
if ($created_date > strtotime('-30 days')) {
    echo '<div class="new-badge">New</div>';
}
?>
```

Add CSS:
```css
.featured-badge,
.new-badge {
    position: absolute;
    top: 15px;
    right: 15px;
    background: #4CAF50;
    color: #fff;
    padding: 6px 16px;
    border-radius: 50px;
    font-size: 12px;
    font-weight: 600;
    z-index: 10;
}

.new-badge {
    background: #2196F3;
}
```

---

## ✅ Testing Checklist

- [ ] Products display in grid on archive pages
- [ ] Grid switches from 2 to 4 columns on desktop
- [ ] Sale badges appear on sale products
- [ ] Discount percentage calculates correctly
- [ ] Category tags filter products
- [ ] "See all" tag shows all products
- [ ] Wishlist heart appears and functions
- [ ] Color swatches display (if using WPC)
- [ ] View toggle switches between grid/list
- [ ] Pagination works
- [ ] Mobile layout displays 2 columns
- [ ] Tags scroll horizontally on mobile
- [ ] Hover effects work on desktop
- [ ] All links work correctly
- [ ] Page loads quickly (under 3 seconds)

---

## 📚 Additional Resources

- [Oxygen Builder Documentation](https://oxygenbuilder.com/documentation/)
- [WooCommerce Template Guide](https://woocommerce.com/document/template-structure/)
- [WPC Variations Documentation](https://wpclever.net/documentation/)
- [CSS Grid Guide](https://css-tricks.com/snippets/css/complete-guide-grid/)

---

## 🆘 Need Help?

If you encounter issues:

1. **Check browser console** for JavaScript errors
2. **Inspect element** to verify classes are applied
3. **Clear all caches** (Oxygen, browser, server)
4. **Test on different browser** to rule out browser issues
5. **Deactivate plugins** one by one to find conflicts
6. **Check PHP error logs** for server-side issues

---

## 📝 Version History

**Version 1.0** - Initial release
- Responsive 2-4 column grid
- Category tag filtering
- WPC variations support
- Wishlist integration
- Grid/List view toggle
- Sale badges with discount %

---

**Created for Oxygen Builder + WooCommerce**
Compatible with WordPress 5.8+ and WooCommerce 5.0+
