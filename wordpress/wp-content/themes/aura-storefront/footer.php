<?php
defined('ABSPATH') || exit;
$shop_url = function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/shop/');
?>
</main>

<footer class="dd-footer" role="contentinfo">
    <div class="dd-container dd-footer-grid">
        <div>
            <a href="<?php echo esc_url(home_url('/')); ?>" class="dd-footer-brand">
                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/dark-divine-logo.png'); ?>" alt="Dark Divine Logo" class="dd-footer-logo" width="60" height="60">
                <div>
                    <strong>DARK DIVINE</strong>
                    <span>Chocolate &amp; Cheesecake</span>
                </div>
            </a>
            <p class="dd-footer-copy">Small-batch South Indian tree-to-bar chocolates, 100% eggless baked cheesecakes, and chilled gift hampers crafted daily in Chennai.</p>
            <div class="dd-footer-badges">
                <span>100% Eggless</span>
                <span>Single-Origin</span>
                <span>Melt-Free Dispatch</span>
            </div>
        </div>

        <div>
            <h4>Shop &amp; Collections</h4>
            <ul>
                <li><a href="<?php echo esc_url($shop_url); ?>">All Products</a></li>
                <li><a href="<?php echo esc_url(home_url('/collections/')); ?>">Chocolate Collection</a></li>
                <li><a href="<?php echo esc_url(home_url('/product-category/cheesecakes/')); ?>">Eggless Cheesecakes</a></li>
                <li><a href="<?php echo esc_url(home_url('/gifting/')); ?>">Luxury Gift Boxes</a></li>
                <li><a href="<?php echo esc_url(home_url('/product-category/special-treats/')); ?>">Special Treats</a></li>
            </ul>
        </div>

        <div>
            <h4>Company &amp; Care</h4>
            <ul>
                <li><a href="<?php echo esc_url(home_url('/our-story/')); ?>">Our Story</a></li>
                <li><a href="<?php echo esc_url(home_url('/contact-us/?tab=faq')); ?>">FAQ &amp; Melting Policy</a></li>
                <li><a href="<?php echo esc_url(home_url('/journal/')); ?>">Chocolate Journal</a></li>
                <li><a href="<?php echo esc_url(home_url('/track-order/')); ?>">Track Your Order</a></li>
                <li><a href="<?php echo esc_url(home_url('/shipping-policy/')); ?>">Shipping &amp; Returns</a></li>
                <li><a href="<?php echo esc_url(home_url('/privacy-policy/')); ?>">Privacy Policy</a></li>
            </ul>
        </div>

        <div>
            <h4>Get in Touch</h4>
            <p class="dd-footer-contact">
                +91 98765 43210<br>
                hello@darkdivine.in<br>
                123 Chocolate Lane, Nungambakkam<br>
                Chennai, India — 600001
            </p>
            <form id="aura-newsletter-form" class="dd-footer-news" novalidate>
                <label for="dd-footer-email">Join the Cocoa Club (15% Off):</label>
                <div class="dd-news-row">
                    <input type="email" id="dd-footer-email" name="email" required placeholder="Your email address">
                    <button type="submit" class="dd-btn dd-btn-gold dd-btn-sm">Subscribe</button>
                </div>
                <div class="aura-form-feedback" aria-live="polite"></div>
            </form>
        </div>
    </div>

    <div class="dd-footer-bottom">
        <div class="dd-container dd-footer-bottom-inner">
            <span>&copy; <?php echo esc_html(gmdate('Y')); ?> Dark Divine — Artisanal Chocolate &amp; Cheesecake Studio.</span>
            <span>Secure Payments · UPI · Cards · COD</span>
        </div>
    </div>
</footer>

<div class="aura-toast" id="aura-toast" role="status" aria-live="polite" hidden></div>

<?php wp_footer(); ?>
</body>
</html>
