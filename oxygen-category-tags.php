<?php
/**
 * Oxygen Code Block: Category Tags Section
 * Purpose: Display all product tags from the current category below breadcrumbs
 * Where to use: Product Archive Template (below breadcrumb)
 */

// Only run on product archives
if (!is_product_category() && !is_shop()) {
    return;
}

// Get current category
$current_category = get_queried_object();
$category_id = is_product_category() ? $current_category->term_id : null;

// Get all tags for products in this category
$args = array(
    'taxonomy'   => 'product_tag',
    'hide_empty' => true,
    'orderby'    => 'name',
    'order'      => 'ASC',
);

// If on a specific category, filter tags by category
if ($category_id) {
    $args['object_ids'] = get_posts(array(
        'post_type'      => 'product',
        'posts_per_page' => -1,
        'fields'         => 'ids',
        'tax_query'      => array(
            array(
                'taxonomy' => 'product_cat',
                'field'    => 'term_id',
                'terms'    => $category_id,
            ),
        ),
    ));
}

$tags = get_terms($args);
?>

<div class="category-tags-section">
    <div class="category-tags-wrapper">
        <!-- "See All" button -->
        <a href="<?php echo is_product_category() ? get_term_link($current_category) : wc_get_page_permalink('shop'); ?>"
           class="tag-pill <?php echo !isset($_GET['product_tag']) ? 'active' : ''; ?>">
            see all
        </a>

        <?php if (!empty($tags) && !is_wp_error($tags)) : ?>
            <?php
            $active_tag = isset($_GET['product_tag']) ? sanitize_text_field($_GET['product_tag']) : '';

            foreach ($tags as $tag) :
                $tag_url = add_query_arg('product_tag', $tag->slug, get_pagenum_link());

                // If on category page, maintain category in URL
                if (is_product_category()) {
                    $tag_url = get_term_link($current_category);
                    $tag_url = add_query_arg('product_tag', $tag->slug, $tag_url);
                }

                $is_active = ($active_tag === $tag->slug) ? 'active' : '';
            ?>
                <a href="<?php echo esc_url($tag_url); ?>"
                   class="tag-pill <?php echo $is_active; ?>">
                    <?php echo esc_html($tag->name); ?>
                </a>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>
