<?php
defined('ABSPATH') || exit;
$cart_count  = function_exists('WC') && WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
$wish_count  = class_exists('Aura_Wishlist') ? count(Aura_Wishlist::get_items()) : 0;
$shop_url    = function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/shop/');
$cart_url    = function_exists('wc_get_cart_url') ? wc_get_cart_url() : home_url('/cart/');
$acct_url    = function_exists('wc_get_page_permalink') ? wc_get_page_permalink('myaccount') : home_url('/my-account/');
$search_q    = isset($_GET['s']) ? sanitize_text_field(wp_unslash($_GET['s'])) : '';
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="<?php echo esc_url(home_url('/favicon.ico')); ?>">
    <?php wp_head(); ?>
</head>
<body <?php body_class('dd-body'); ?>>
<?php wp_body_open(); ?>

<!-- Reference-inspired Announcement Bar (Bon Fiction + Thy Chocolates) -->
<div class="dd-announce">
    <div class="dd-container dd-announce-inner">
        <span>✨ Use code <strong>WELCOME15</strong> for 15% Off First Order</span>
        <span class="dd-announce-sep">·</span>
        <span>❄️ Free Melt-Free Insulated Shipping ₹999+</span>
        <span class="dd-announce-sep dd-hide-sm">·</span>
        <span class="dd-hide-sm">🍫 100% Eggless &amp; Single-Origin Indian Cacao</span>
    </div>
</div>

<!-- Dark Divine Signature Warm Cream Header -->
<header class="dd-header" role="banner">
    <div class="dd-container dd-header-inner">
        <button type="button" class="dd-mobile-trigger" id="aura-mobile-open" aria-label="Open Menu" aria-expanded="false">
            <?php echo aura_icon('menu', 'aura-icon'); ?>
        </button>

        <a href="<?php echo esc_url(home_url('/')); ?>" class="dd-brand" aria-label="Dark Divine Home">
            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/dark-divine-logo.png'); ?>" alt="Dark Divine Logo" class="dd-logo-badge" width="54" height="54">
            <span class="dd-logo-text">
                <strong>DARK DIVINE</strong>
                <small>Chocolate &amp; Cheesecake</small>
            </span>
        </a>

        <nav class="dd-nav" aria-label="Primary Navigation">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="<?php echo is_front_page() ? 'is-active' : ''; ?>">Home</a>
            <a href="<?php echo esc_url($shop_url); ?>" class="<?php echo (is_shop() || is_product()) ? 'is-active' : ''; ?>">Shop</a>
            <a href="<?php echo esc_url(home_url('/collections/')); ?>" class="<?php echo (is_page('collections') || is_product_category()) ? 'is-active' : ''; ?>">Collections</a>
            <a href="<?php echo esc_url(home_url('/gifting/')); ?>" class="<?php echo is_page('gifting') ? 'is-active' : ''; ?>">Gifting</a>
            <a href="<?php echo esc_url(home_url('/our-story/')); ?>" class="<?php echo (is_page('our-story') || is_page('about-us')) ? 'is-active' : ''; ?>">Our Story</a>
            <a href="<?php echo esc_url(home_url('/journal/')); ?>" class="<?php echo (is_page('journal') || is_single()) ? 'is-active' : ''; ?>">Blog</a>
            <a href="<?php echo esc_url(home_url('/contact-us/')); ?>" class="<?php echo is_page('contact-us') ? 'is-active' : ''; ?>">Contact</a>
        </nav>

        <div class="dd-header-actions">
            <button type="button" class="dd-icon-btn" id="dd-search-toggle" aria-label="Search Chocolates &amp; Cheesecakes">
                <?php echo aura_icon('search', 'aura-icon'); ?>
            </button>
            <a href="<?php echo esc_url(home_url('/wishlist/')); ?>" class="dd-icon-btn dd-hide-xs" aria-label="Wishlist">
                <?php echo aura_icon('heart', 'aura-icon'); ?>
                <span class="dd-badge aura-wishlist-count" data-count="<?php echo esc_attr($wish_count); ?>"><?php echo esc_html($wish_count); ?></span>
            </a>
            <?php if (is_user_logged_in()) :
                $dd_cu = wp_get_current_user();
                $dd_uname = function_exists('dd_get_customer_display_label') ? dd_get_customer_display_label($dd_cu) : ($dd_cu->first_name ?: $dd_cu->user_login);
                $dd_logout_url = function_exists('wc_logout_url') ? wc_logout_url(home_url('/')) : wp_logout_url(home_url('/'));
                ?>
                <div class="dd-acct-dd-wrap dd-hide-xs" id="dd-acct-dd-wrap">
                    <button type="button" class="dd-icon-btn dd-acct-dd-trigger" id="dd-acct-dd-trigger" aria-expanded="false" aria-haspopup="menu" aria-label="Account Menu" title="Account Menu">
                        <?php echo aura_icon('user', 'aura-icon'); ?>
                    </button>
                    <div class="dd-acct-dd-menu" id="dd-acct-dd-menu" role="menu" hidden>
                        <div class="dd-acct-dd-head">
                            <strong><?php echo esc_html($dd_uname); ?></strong>
                            <span>Signed in</span>
                        </div>
                        <a href="<?php echo esc_url($acct_url); ?>" class="dd-acct-dd-item dd-acct-link" role="menuitem">
                            <?php echo aura_icon('user', 'aura-icon-sm'); ?>
                            <span>My Account</span>
                        </a>
                        <a href="<?php echo esc_url($dd_logout_url); ?>" class="dd-acct-dd-item dd-acct-dd-out" role="menuitem">
                            <?php echo aura_icon('arrow', 'aura-icon-sm'); ?>
                            <span>Sign Out</span>
                        </a>
                    </div>
                </div>
            <?php else : ?>
                <button type="button" class="dd-icon-btn dd-hide-xs dd-account-trigger" data-dd-open-login="1" aria-label="Login or Sign Up" title="Login / Sign Up">
                    <?php echo aura_icon('user', 'aura-icon'); ?>
                </button>
            <?php endif; ?>
            <button type="button" class="dd-icon-btn dd-cart-icon" id="dd-cart-drawer-open" aria-label="Open Shopping Bag">
                <?php echo aura_icon('bag', 'aura-icon'); ?>
                <span class="dd-badge aura-cart-count" data-count="<?php echo esc_attr($cart_count); ?>"><?php echo esc_html($cart_count); ?></span>
            </button>
        </div>
    </div>

    <!-- Expandable Search Bar -->
    <div class="dd-search-drawer" id="dd-search-drawer" <?php echo $search_q ? '' : 'hidden'; ?>>
        <div class="dd-container">
            <form role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>" class="dd-search-form">
                <input type="hidden" name="post_type" value="product">
                <input type="search" name="s" value="<?php echo esc_attr($search_q); ?>" placeholder="Search dark truffles, cheesecakes, single-origin bars, gift boxes...">
                <button type="submit" class="dd-btn dd-btn-gold">Search</button>
            </form>
        </div>
    </div>
</header>

<!-- Mobile Slide-Out Navigation Drawer -->
<div class="amz-drawer" id="aura-mobile-drawer" aria-hidden="true">
    <div class="amz-drawer-backdrop" id="aura-mobile-backdrop"></div>
    <aside class="amz-drawer-panel dd-drawer-panel">
        <div class="amz-drawer-head dd-drawer-head">
            <span><strong>Dark Divine Menu</strong></span>
            <button type="button" id="aura-mobile-close" aria-label="Close Menu"><?php echo aura_icon('close', 'aura-icon'); ?></button>
        </div>
        <div class="amz-drawer-body">
            <ul class="amz-drawer-list">
                <li><a href="<?php echo esc_url(home_url('/')); ?>">Home</a></li>
                <li><a href="<?php echo esc_url($shop_url); ?>">Shop / All Products</a></li>
                <li><a href="<?php echo esc_url(home_url('/collections/')); ?>">Chocolate Collections</a></li>
                <li><a href="<?php echo esc_url(home_url('/gifting/')); ?>">Gifting &amp; Hampers</a></li>
                <li><a href="<?php echo esc_url(home_url('/our-story/')); ?>">Our Story</a></li>
                <li><a href="<?php echo esc_url(home_url('/journal/')); ?>">Journal &amp; Blog</a></li>
                <li><a href="<?php echo esc_url(home_url('/contact-us/')); ?>">Contact &amp; FAQ</a></li>
                <li><a href="<?php echo esc_url($cart_url); ?>">Shopping Cart (<?php echo esc_html($cart_count); ?>)</a></li>
                <?php if (is_user_logged_in()) : ?>
                    <li><a href="<?php echo esc_url($acct_url); ?>">My Account</a></li>
                <?php else : ?>
                    <li><a href="#" data-dd-open-login="1">Login / Sign Up</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </aside>
</div>

<?php if (!is_user_logged_in()) : ?>
<!-- White-Framed MakeMyTrip-Style Login / Signup Modal Popup (Auto-OTP + 4 Square Boxes + Success Auto-Close) -->
<div class="dd-login-modal" id="dd-login-modal" role="dialog" aria-modal="true" aria-labelledby="dd-lm-title" hidden>
    <div class="dd-lm-backdrop" id="dd-lm-backdrop"></div>
    <div class="dd-lm-outer-card">
        <button type="button" class="dd-lm-close" id="dd-lm-close" aria-label="Close login popup">&times;</button>

        <!-- Left Padded Studio Image Slider (Crisp White Border Separation) -->
        <div class="dd-lm-slider" id="dd-lm-slider">
            <div class="dd-lm-slide is-active" style="background-image:url('<?php echo esc_url(dd_photo_uri('dd-hero-cheesecake.jpg')); ?>');">
                <div class="dd-lm-slide-overlay">
                    <span class="dd-lm-promo-tag">WELCOME15</span>
                    <h3>GET UP TO <strong>15% OFF*</strong></h3>
                    <p>On your first artisanal chocolate &amp; eggless cheesecake box.</p>
                </div>
            </div>
            <div class="dd-lm-slide" style="background-image:url('<?php echo esc_url(dd_photo_uri('dd-hero-bars.jpg')); ?>');">
                <div class="dd-lm-slide-overlay">
                    <span class="dd-lm-promo-tag">SINGLE-ORIGIN</span>
                    <h3>CRAFTED IN <strong>SMALL BATCHES</strong></h3>
                    <p>Pure South Indian cacao mass, cocoa butter &amp; zero palm oil.</p>
                </div>
            </div>
            <div class="dd-lm-slide" style="background-image:url('<?php echo esc_url(dd_photo_uri('dd-hero-gifting.jpg')); ?>');">
                <div class="dd-lm-slide-overlay">
                    <span class="dd-lm-promo-tag">FREE SHIPPING</span>
                    <h3>MELT-FREE <strong>DELIVERY</strong></h3>
                    <p>Insulated gel-pack boxes across India on orders above ₹999.</p>
                </div>
            </div>
            <div class="dd-lm-slide" style="background-image:url('<?php echo esc_url(dd_photo_uri('dd-prod-truffles.jpg')); ?>');">
                <div class="dd-lm-slide-overlay">
                    <span class="dd-lm-promo-tag">100% EGGLESS</span>
                    <h3>VELVET <strong>DARK TRUFFLES</strong></h3>
                    <p>Hand-rolled daily with pure cocoa butter &amp; raw roasted cacao.</p>
                </div>
            </div>
            <div class="dd-lm-dots" id="dd-lm-dots">
                <button type="button" class="is-active" data-slide="0" aria-label="Slide 1"></button>
                <button type="button" data-slide="1" aria-label="Slide 2"></button>
                <button type="button" data-slide="2" aria-label="Slide 3"></button>
                <button type="button" data-slide="3" aria-label="Slide 4"></button>
            </div>
        </div>

        <!-- Right Personal Account Auth Card -->
        <div class="dd-lm-panel">
            <!-- Success Confirmation Screen (Auto-closes modal) -->
            <div class="dd-lm-success-view" id="dd-lm-success-view" hidden>
                <div class="dd-lm-success-check">&#10003;</div>
                <h3>Login Successful!</h3>
                <p>Welcome to Dark Divine. Taking you right back&hellip;</p>
            </div>

            <div id="dd-lm-auth-body">
                <div class="dd-lm-pill-bar">
                    <span class="dd-lm-pill-active" id="dd-lm-title">LET&rsquo;S GET STARTED</span>
                </div>

                <!-- Mobile Number ONLY (Auto-Advances at 10 digits -> 4 Square OTP Boxes) -->
                <div class="dd-lm-view is-active" id="dd-lm-view-mobile">
                    <form id="dd-lm-mobile-form" novalidate>
                        <label for="dd-lm-phone" class="dd-lm-label">Mobile Number</label>
                        <div class="dd-lm-phone-box">
                            <span class="dd-lm-flag" aria-hidden="true">
                                <svg width="22" height="15" viewBox="0 0 22 15"><rect width="22" height="5" fill="#FF9933"/><rect y="5" width="22" height="5" fill="#FFFFFF"/><rect y="10" width="22" height="5" fill="#138808"/><circle cx="11" cy="7.5" r="1.8" fill="none" stroke="#000080" stroke-width="0.6"/></svg>
                            </span>
                            <span class="dd-lm-code">+91</span>
                            <input type="tel" id="dd-lm-phone" name="phone" maxlength="10" inputmode="numeric" placeholder="Enter 10-digit mobile number" autocomplete="tel-national">
                        </div>
                        <p class="dd-lm-auto-hint">Type your 10-digit number to receive OTP automatically</p>
                        <div class="dd-lm-feedback" id="dd-lm-mobile-fb"></div>
                        <button type="submit" class="dd-lm-continue-btn">CONTINUE</button>
                    </form>

                    <!-- Compact Trust Strip to balance right column -->
                    <div class="dd-lm-trust-row">
                        <span>&#10003; 100% Eggless</span>
                        <span>&middot;</span>
                        <span>&#10052; Melt-Free</span>
                        <span>&middot;</span>
                        <span>Secure OTP</span>
                    </div>

                    <!-- Step 2: 4 Separate Square OTP Boxes + Generated Demo OTP -->
                    <form id="dd-lm-otp-form" hidden novalidate>
                        <p class="dd-lm-otp-hint">Enter the 4-digit OTP sent to <strong id="dd-lm-otp-phone"></strong></p>
                        <div class="dd-otp-boxes" id="dd-lm-otp-boxes">
                            <input type="text" maxlength="1" inputmode="numeric" class="dd-otp-digit" data-idx="0" aria-label="OTP digit 1">
                            <input type="text" maxlength="1" inputmode="numeric" class="dd-otp-digit" data-idx="1" aria-label="OTP digit 2">
                            <input type="text" maxlength="1" inputmode="numeric" class="dd-otp-digit" data-idx="2" aria-label="OTP digit 3">
                            <input type="text" maxlength="1" inputmode="numeric" class="dd-otp-digit" data-idx="3" aria-label="OTP digit 4">
                        </div>
                        <div class="dd-demo-otp-pill" id="dd-lm-demo-otp-pill">
                            Demo OTP: <strong id="dd-lm-demo-otp-code">----</strong>
                        </div>
                        <div class="dd-lm-feedback" id="dd-lm-otp-fb"></div>
                        <button type="submit" class="dd-lm-continue-btn">VERIFY &amp; LOGIN</button>
                        <button type="button" class="dd-lm-back-link" id="dd-lm-otp-back">&larr; Change Mobile Number</button>
                    </form>
                </div>

                <p class="dd-lm-legal">
                    By proceeding, you agree to Dark Divine's
                    <a href="<?php echo esc_url(home_url('/privacy-policy/')); ?>">Privacy Policy</a>,
                    <a href="<?php echo esc_url(home_url('/terms-and-conditions/')); ?>">User Agreement</a> and
                    <a href="<?php echo esc_url(home_url('/terms-and-conditions/')); ?>">T&amp;Cs</a>
                </p>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Original Dark Divine Slide-Out Cart Drawer (Warm Cream / Espresso / Gold) -->
<div class="dd-cd-overlay" id="dd-cart-drawer" aria-hidden="true" hidden>
    <div class="dd-cd-backdrop" id="dd-cd-backdrop"></div>
    <aside class="dd-cd-panel" role="dialog" aria-modal="true" aria-label="Your Shopping Bag">
        <div class="dd-cd-head">
            <div class="dd-cd-head-brand">
                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/dark-divine-logo.png'); ?>" alt="Dark Divine" width="34" height="34">
                <div>
                    <strong>Your Tasting Bag</strong>
                    <small id="dd-cd-count-lbl">0 items</small>
                </div>
            </div>
            <button type="button" class="dd-cd-close" id="dd-cd-close" aria-label="Close bag">&times;</button>
        </div>

        <!-- Dark Divine Milestone Progress Bar -->
        <div class="dd-cd-progress-card">
            <p id="dd-cd-reward-msg">Add <strong>₹999</strong> for Free Melt-Free Shipping!</p>
            <div class="dd-cd-bar-track">
                <div class="dd-cd-bar-fill" id="dd-cd-bar-fill" style="width:0%;"></div>
            </div>
            <div class="dd-cd-milestones">
                <span>₹999 Free Ship</span>
                <span>₹1,499 Gift Card</span>
                <span>₹2,499 10% Off</span>
            </div>
        </div>

        <!-- Scrollable Items Body -->
        <div class="dd-cd-body" id="dd-cd-body">
            <div class="dd-cd-loading">Loading your bag&hellip;</div>
        </div>

        <!-- Coupon Bar -->
        <div class="dd-cd-coupon-row" id="dd-cd-coupon-row" hidden>
            <input type="text" id="dd-cd-coupon-input" placeholder="Promo code (e.g. WELCOME15)">
            <button type="button" id="dd-cd-coupon-btn">Apply</button>
        </div>
        <div class="dd-cd-coupon-fb" id="dd-cd-coupon-fb"></div>

        <!-- Footer Summary & Checkout CTA -->
        <div class="dd-cd-foot" id="dd-cd-foot" hidden>
            <div class="dd-cd-sum-row">
                <span>Estimated Total</span>
                <strong id="dd-cd-total">₹0</strong>
            </div>
            <div class="dd-cd-discount-row" id="dd-cd-discount-row" hidden>
                <span>Coupon Discount</span>
                <strong id="dd-cd-discount">-₹0</strong>
            </div>
            <button type="button" class="dd-cd-checkout-btn" id="dd-cd-checkout-btn">
                Proceed to Checkout &rarr;
            </button>
            <a href="<?php echo esc_url($cart_url); ?>" class="dd-cd-viewbag-link">View Full Cart Page</a>
        </div>

        <!-- Inline Checkout Mobile Verification Gate (Appears for Logged-Out Users) -->
        <div class="dd-cd-phone-gate" id="dd-cd-phone-gate" hidden>
            <div class="dd-cd-gate-card">
                <button type="button" class="dd-cd-gate-close" id="dd-cd-gate-close" aria-label="Back to bag">&times;</button>
                <span class="dd-cd-gate-kicker">EXPRESS CHECKOUT</span>
                <h3>Almost there&hellip;</h3>
                <p>Verify your mobile number to continue securely to checkout.</p>

                <form id="dd-cd-phone-form" novalidate>
                    <div class="dd-lm-phone-box">
                        <span class="dd-lm-flag" aria-hidden="true">
                            <svg width="22" height="15" viewBox="0 0 22 15"><rect width="22" height="5" fill="#FF9933"/><rect y="5" width="22" height="5" fill="#FFFFFF"/><rect y="10" width="22" height="5" fill="#138808"/><circle cx="11" cy="7.5" r="1.8" fill="none" stroke="#000080" stroke-width="0.6"/></svg>
                        </span>
                        <span class="dd-lm-code">+91</span>
                        <input type="tel" id="dd-cd-phone" maxlength="10" inputmode="numeric" placeholder="Enter 10-digit mobile">
                    </div>
                    <div class="dd-lm-feedback" id="dd-cd-phone-fb"></div>
                    <button type="submit" class="dd-cd-checkout-btn">Verify with OTP</button>
                </form>

                <form id="dd-cd-otp-form" hidden novalidate>
                    <p class="dd-lm-otp-hint">Enter 4-digit OTP sent to <strong id="dd-cd-otp-phone"></strong></p>
                    <div class="dd-otp-boxes" id="dd-cd-otp-boxes">
                        <input type="text" maxlength="1" inputmode="numeric" class="dd-otp-digit" data-idx="0">
                        <input type="text" maxlength="1" inputmode="numeric" class="dd-otp-digit" data-idx="1">
                        <input type="text" maxlength="1" inputmode="numeric" class="dd-otp-digit" data-idx="2">
                        <input type="text" maxlength="1" inputmode="numeric" class="dd-otp-digit" data-idx="3">
                    </div>
                    <div class="dd-demo-otp-pill">Demo OTP: <strong id="dd-cd-demo-otp-code">----</strong></div>
                    <div class="dd-lm-feedback" id="dd-cd-otp-fb"></div>
                    <button type="submit" class="dd-cd-checkout-btn">Verify &amp; Go to Checkout</button>
                </form>
            </div>
        </div>
    </aside>
</div>

<!-- Trending Minimal Animated Global Loader Overlay (Replaces Skeleton on Page Nav, Search & Checkout) -->
<div class="dd-global-loader" id="dd-global-loader" hidden aria-hidden="true">
    <div class="dd-gl-box">
        <div class="dd-gl-ring-wrap">
            <div class="dd-gl-ring"></div>
            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/dark-divine-logo.png'); ?>" alt="Loading" class="dd-gl-logo" width="44" height="44">
        </div>
        <span class="dd-gl-text">Crafting your experience&hellip;</span>
    </div>
</div>

<main id="main-content" role="main">
