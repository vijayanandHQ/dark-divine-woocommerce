<?php
/**
 * Dark Divine — Ultra-Clean Minimal Empty State (No Box, Simple Text & Close Filter Button)
 */
defined('ABSPATH') || exit;
$shop_url = function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/shop/');
?>
<div class="dd-empty-minimal" role="status">
    <svg class="dd-em-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <circle cx="11" cy="11" r="7"/>
        <path d="m20 20-3.5-3.5"/>
    </svg>
    <h3>No products found</h3>
    <p>Try clearing a filter to see more chocolates.</p>
    <a href="<?php echo esc_url($shop_url); ?>" class="dd-em-clear-btn dd-empty-reset-btn">
        <span aria-hidden="true">&times;</span> Clear all filters
    </a>
</div>
