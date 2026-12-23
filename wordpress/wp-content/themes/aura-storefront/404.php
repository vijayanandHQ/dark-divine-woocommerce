<?php
defined('ABSPATH') || exit;
get_header();
$shop_url = function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/shop/');
?>

<div class="aura-container aura-404-shell">
    <div class="aura-empty-state aura-404-card">
        <span class="aura-eyebrow">Error 404</span>
        <h1>We couldn't find that page.</h1>
        <p>The page or product you are looking for may have moved, been renamed, or is temporarily unavailable.</p>

        <form role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>" class="aura-404-search">
            <input type="hidden" name="post_type" value="product">
            <input type="search" name="s" placeholder="Search our catalog...">
            <button type="submit" class="aura-btn aura-btn-primary">Search</button>
        </form>

        <div class="aura-404-links">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="aura-btn aura-btn-outline">Back to Home</a>
            <a href="<?php echo esc_url($shop_url); ?>" class="aura-btn aura-btn-primary">Browse Shop</a>
        </div>
    </div>
</div>

<?php get_footer(); ?>
