<?php
/**
 * Oxygen Code Block: Responsive Product Grid
 * Purpose: Display products in responsive 2-col to 4-col grid
 * Where to use: Product Archive Template (main product display area)
 * Features: Sale badges, wishlist, WPC variations, pricing, discount %
 */

// Only run on WooCommerce pages
if (!function_exists('woocommerce')) {
    return;
}

// Handle tag filtering from category tags section
if (isset($_GET['product_tag'])) {
    add_filter('woocommerce_product_query_tax_query', function($tax_query) {
        $tax_query[] = array(
            'taxonomy' => 'product_tag',
            'field'    => 'slug',
            'terms'    => sanitize_text_field($_GET['product_tag']),
        );
        return $tax_query;
    });
}

// Start WooCommerce Loop
if (woocommerce_product_loop()) {
    ?>

    <div class="products-archive-wrapper">

        <?php
        // WooCommerce notices
        woocommerce_output_all_notices();
        ?>

        <?php do_action('woocommerce_before_shop_loop'); ?>

        <div class="products-grid" data-columns="4">

            <?php
            while (have_posts()) {
                the_post();
                global $product;

                // Get product data
                $product_id = $product->get_id();
                $regular_price = (float) $product->get_regular_price();
                $sale_price = (float) $product->get_sale_price();
                $is_on_sale = $product->is_on_sale();

                // Calculate discount percentage
                $discount_percent = 0;
                if ($is_on_sale && $regular_price > 0) {
                    $discount_percent = round((($regular_price - $sale_price) / $regular_price) * 100);
                }
                ?>

                <div class="product-card" data-product-id="<?php echo esc_attr($product_id); ?>">

                    <!-- Sale Badge -->
                    <?php if ($is_on_sale) : ?>
                        <div class="sale-badge">Sale!</div>
                    <?php endif; ?>

                    <!-- Product Image -->
                    <div class="product-image-wrapper">
                        <a href="<?php echo esc_url(get_permalink()); ?>" class="product-link">
                            <?php
                            if (has_post_thumbnail()) {
                                the_post_thumbnail('woocommerce_thumbnail', array('class' => 'product-image'));
                            } else {
                                echo '<img src="' . wc_placeholder_img_src() . '" alt="Placeholder" class="product-image" />';
                            }
                            ?>
                        </a>

                        <!-- Quick View / Wishlist Icons (hover overlay) -->
                        <div class="product-actions">
                            <!-- Wishlist icon - works with YITH, TI Wishlist, etc. -->
                            <?php
                            // Check for YITH Wishlist
                            if (function_exists('yith_wcwl_get_wishlist_url')) {
                                echo do_shortcode('[yith_wcwl_add_to_wishlist]');
                            }
                            // Check for TI WooCommerce Wishlist
                            elseif (function_exists('tinvwl_shortcode_add_to_wishlist')) {
                                echo do_shortcode('[ti_wishlists_addtowishlist]');
                            }
                            // Fallback: Custom wishlist heart
                            else {
                                ?>
                                <button class="wishlist-btn" data-product-id="<?php echo esc_attr($product_id); ?>">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                        <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                                    </svg>
                                </button>
                                <?php
                            }
                            ?>
                        </div>
                    </div>

                    <!-- Product Info -->
                    <div class="product-info">

                        <!-- Product Title -->
                        <h3 class="product-title">
                            <a href="<?php echo esc_url(get_permalink()); ?>">
                                <?php echo esc_html(get_the_title()); ?>
                            </a>
                        </h3>

                        <!-- WPC Product Variations (Color Swatches) -->
                        <div class="product-variations">
                            <?php
                            // Check if WPC Variations Radio Buttons is active
                            if (class_exists('WPCleverWoovr')) {
                                echo do_shortcode('[woovr id="' . $product_id . '"]');
                            }
                            // Check for Variation Swatches for WooCommerce
                            elseif (class_exists('VariationSwatchesForWoocommerce')) {
                                // This plugin auto-displays, but we can trigger it
                                do_action('woocommerce_after_shop_loop_item_title');
                            }
                            // Fallback: Get variations manually for variable products
                            elseif ($product->is_type('variable')) {
                                $available_variations = $product->get_available_variations();
                                $attributes = $product->get_variation_attributes();

                                // Display color swatches if color attribute exists
                                if (isset($attributes['pa_color']) || isset($attributes['color'])) {
                                    $color_attr = isset($attributes['pa_color']) ? 'pa_color' : 'color';
                                    $colors = $attributes[$color_attr];

                                    if (!empty($colors)) {
                                        echo '<div class="product-color-swatches">';
                                        $count = 0;
                                        foreach ($colors as $color) {
                                            if ($count >= 4) break; // Show max 4 swatches
                                            $term = get_term_by('slug', $color, 'pa_color');
                                            $color_hex = get_term_meta($term->term_id, 'color', true);

                                            echo '<span class="color-swatch" style="background-color: ' . esc_attr($color_hex ? $color_hex : '#' . $color) . '" title="' . esc_attr($color) . '"></span>';
                                            $count++;
                                        }
                                        if (count($colors) > 4) {
                                            echo '<span class="color-more">+' . (count($colors) - 4) . '</span>';
                                        }
                                        echo '</div>';
                                    }
                                }
                            }
                            ?>
                        </div>

                        <!-- Pricing -->
                        <div class="product-price-wrapper">
                            <?php if ($is_on_sale) : ?>
                                <div class="price-row">
                                    <div class="prices">
                                        <span class="original-price">R<?php echo number_format($regular_price, 2); ?></span>
                                        <span class="sale-price">R<?php echo number_format($sale_price, 2); ?></span>
                                    </div>
                                    <?php if ($discount_percent > 0) : ?>
                                        <span class="discount-badge">-<?php echo $discount_percent; ?>%</span>
                                    <?php endif; ?>
                                </div>
                            <?php else : ?>
                                <div class="price-row">
                                    <span class="regular-price-only">R<?php echo number_format($regular_price, 2); ?></span>
                                </div>
                            <?php endif; ?>
                        </div>

                    </div><!-- .product-info -->

                </div><!-- .product-card -->

                <?php
            } // end while
            ?>

        </div><!-- .products-grid -->

        <?php
        // Pagination
        do_action('woocommerce_after_shop_loop');
        ?>

    </div><!-- .products-archive-wrapper -->

    <?php
} else {
    // No products found
    do_action('woocommerce_no_products_found');
}

// Reset query
wp_reset_postdata();
?>
