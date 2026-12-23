<?php
defined('ABSPATH') || exit;
get_header();
?>

<div class="aura-container aura-page-shell">
    <header class="aura-page-header">
        <h1>Search results for “<?php echo esc_html(get_search_query()); ?>”</h1>
    </header>

    <?php if (have_posts()) : ?>
        <div class="aura-product-grid">
            <?php while (have_posts()) : the_post();
                if (get_post_type() === 'product' && function_exists('wc_get_product')) {
                    aura_render_product_card(wc_get_product(get_the_ID()));
                } else {
                    ?>
                    <article class="aura-card">
                        <div class="aura-card-body">
                            <h3 class="aura-card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                            <p><?php echo esc_html(wp_trim_words(get_the_excerpt(), 20)); ?></p>
                            <a href="<?php the_permalink(); ?>" class="aura-btn aura-btn-outline">Read More</a>
                        </div>
                    </article>
                    <?php
                }
            endwhile; ?>
        </div>
        <?php the_posts_pagination(); ?>
    <?php else : ?>
        <div class="aura-empty-state">
            <h2>No matching products found</h2>
            <p>Try a broader keyword or browse our full collection.</p>
            <a href="<?php echo esc_url(function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/shop/')); ?>" class="aura-btn aura-btn-primary">View All Products</a>
        </div>
    <?php endif; ?>
</div>

<?php get_footer(); ?>
