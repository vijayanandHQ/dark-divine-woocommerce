<?php
/**
 * Dark Divine 3. Product Detail Page (PDP) — Clean Editorial Layout inspired by bonfiction.com
 */
defined('ABSPATH') || exit;

global $product;
if (empty($product) || !$product->is_visible()) return;
if (post_password_required()) { echo get_the_password_form(); return; }

$pid       = $product->get_id();
$avg       = (float) $product->get_average_rating();
$rev_count = (int) $product->get_review_count();
$in_wish   = class_exists('Aura_Wishlist') && Aura_Wishlist::is_in_wishlist($pid);
$in_comp   = class_exists('Aura_Compare') && Aura_Compare::is_in_compare($pid);
$cacao     = $product->get_attribute('pa_cacao') ?: '73% Single-Origin';
$dietary   = $product->get_attribute('pa_dietary') ?: '100% Eggless';
$pack      = $product->get_attribute('pa_weight') ?: 'Handcrafted Pack';
$short_desc = $product->get_short_description();
$full_desc  = $product->get_description();
$breakdown  = aura_get_rating_breakdown($pid);
$cats_list  = wc_get_product_category_list($pid, ', ');
$disc       = aura_get_discount_percent($product);
?>

<div id="product-<?php the_ID(); ?>" <?php wc_product_class('dd-bf-pdp', $product); ?>>
    <?php do_action('woocommerce_before_single_product'); ?>

    <!-- Clean Split Product Showcase (Bon Fiction pure-white editorial layout) -->
    <div class="dd-bf-pdp-grid">
        <!-- Left: Large Gallery & Thumbnails -->
        <div class="dd-bf-gallery">
            <?php woocommerce_show_product_images(); ?>
        </div>

        <!-- Right: Product Info Column -->
        <div class="dd-bf-info">
            <div class="dd-bf-kicker">DARK DIVINE &middot; <?php echo esc_html(strtoupper($cacao)); ?></div>
            <h1 class="dd-bf-title"><?php echo esc_html($product->get_name()); ?></h1>

            <?php if ($rev_count > 0) : ?>
                <div class="dd-bf-rating">
                    <a href="#dd-bf-reviews">
                        <?php echo aura_render_stars($avg); ?>
                        <span><?php echo esc_html(number_format($avg, 1)); ?> &middot; <?php echo esc_html($rev_count); ?> Reviews</span>
                    </a>
                </div>
            <?php endif; ?>

            <!-- Price Row -->
            <div class="dd-bf-price-row">
                <span class="dd-bf-price"><?php echo wp_kses_post($product->get_price_html()); ?></span>
                <?php if ($disc > 0) : ?>
                    <span class="dd-bf-save">SAVE <?php echo esc_html($disc); ?>%</span>
                <?php endif; ?>
            </div>
            <div class="dd-bf-tax">Inclusive of all taxes &middot; GST Invoice available</div>

            <!-- Net weight / Servings / Dietary Spec Bar (Bon Fiction inspired) -->
            <div class="dd-bf-meta-bar">
                <div><small>PACK SIZE</small><strong><?php echo esc_html($pack); ?></strong></div>
                <div><small>DIETARY</small><strong><?php echo esc_html($dietary); ?></strong></div>
                <div><small>CACAO</small><strong><?php echo esc_html($cacao); ?></strong></div>
            </div>

            <p class="dd-bf-short">
                <?php echo wp_kses_post(wp_strip_all_tags($short_desc ?: 'Handcrafted in small batches with single-origin South Indian cacao, pure cocoa butter, and zero palm oil.')); ?>
            </p>

            <!-- 4 Purity Icons Strip -->
            <div class="dd-bf-purity">
                <div><?php echo aura_icon('award', 'aura-icon-sm'); ?><span>Single-Origin</span></div>
                <div><?php echo aura_icon('sparkles', 'aura-icon-sm'); ?><span>No Palm Oil</span></div>
                <div><?php echo aura_icon('heart', 'aura-icon-sm'); ?><span>100% Eggless</span></div>
                <div><?php echo aura_icon('shield', 'aura-icon-sm'); ?><span>Melt-Free</span></div>
            </div>

            <!-- Quantity + Add to Cart + Gift Note -->
            <div class="dd-pdp-form-box dd-bf-form">
                <?php woocommerce_template_single_add_to_cart(); ?>
                <div class="dd-gift-note-wrap">
                    <label for="dd-pdp-gift-note">Complimentary Gift Card Message (Optional)</label>
                    <input type="text" id="dd-pdp-gift-note" form="dd-dummy" class="dd-gift-note-proxy" placeholder="Add a handwritten note for someone special...">
                </div>
            </div>

            <!-- Tasting Note Mood Box -->
            <div class="dd-bf-mood">
                <strong>For:</strong> Those seeking silky velvet texture, balanced roasted cocoa depth, and guilt-free clean ingredients.
            </div>

            <div class="dd-pdp-wish-compare">
                <button type="button" class="dd-text-action aura-wishlist-toggle <?php echo $in_wish ? 'is-active' : ''; ?>" data-product-id="<?php echo esc_attr($pid); ?>">
                    <?php echo aura_icon('heart', 'aura-icon-sm'); ?>
                    <span><?php echo $in_wish ? 'In wishlist' : 'Add to wishlist'; ?></span>
                </button>
                <button type="button" class="dd-text-action aura-compare-toggle <?php echo $in_comp ? 'is-active' : ''; ?>" data-product-id="<?php echo esc_attr($pid); ?>">
                    <?php echo aura_icon('compare', 'aura-icon-sm'); ?>
                    <span><?php echo $in_comp ? 'In compare' : 'Compare'; ?></span>
                </button>
            </div>

            <!-- Clean Accordion Sections (Bon Fiction PDP style) -->
            <div class="dd-bf-accordions">
                <details open>
                    <summary>Description &amp; Craft <span>+</span></summary>
                    <div class="dd-bf-acc-body">
                        <p><?php echo wp_kses_post(nl2br(esc_html(wp_strip_all_tags($full_desc ?: $short_desc)))); ?></p>
                    </div>
                </details>
                <details>
                    <summary>Ingredients, Shelf Life &amp; Storage <span>+</span></summary>
                    <div class="dd-bf-acc-body">
                        <p><strong>Category:</strong> <?php echo wp_kses_post($cats_list ?: 'Chocolates'); ?> &middot; <strong>SKU:</strong> <?php echo esc_html($product->get_sku() ?: '—'); ?></p>
                        <p>Pure South Indian single-origin cacao mass, cocoa butter, unrefined cane sugar / palm jaggery (variant specific). Zero artificial flavouring, zero gelatin, zero palm oil.</p>
                        <p><strong>Storage:</strong> Keep chocolates cool and dry (16–20°C). Refrigerate cheesecakes immediately and enjoy within 4 days.</p>
                    </div>
                </details>
                <details>
                    <summary>Shipping &amp; Melt-Free Policy <span>+</span></summary>
                    <div class="dd-bf-acc-body dd-ship-care-body">
                        <h4>Delivery Details</h4>
                        <ul>
                            <li>Orders placed before 10 AM dispatch the same day from our Chennai studio.</li>
                            <li>Delivered in triple-layer insulated thermal boxes with food-safe gel packs.</li>
                            <li>Same-day &amp; next-day chilled delivery available for Chennai orders.</li>
                            <li>Pan-India express delivery in 2–4 working days across major cities.</li>
                            <li>Saturday orders dispatch on Monday so chocolates never wait in Sunday hubs.</li>
                            <li>Free melt-free insulated shipping on orders above ₹999.</li>
                        </ul>

                        <h4>Care Instructions</h4>
                        <ul>
                            <li>Store chocolates in a cool, dry place between 16°C and 20°C away from sunlight.</li>
                            <li>Refrigerate cheesecakes immediately upon arrival and enjoy within 4 days.</li>
                            <li>Keep boxes sealed to preserve aroma and prevent moisture condensation.</li>
                            <li>Bring chilled chocolates to room temperature for 5–10 minutes before serving.</li>
                        </ul>
                    </div>
                </details>
            </div>
        </div>
    </div>

    <!-- 3-Icon Assurance Strip -->
    <div class="dd-bf-strip">
        <div><?php echo aura_icon('truck', 'aura-icon'); ?><span><strong>Melt-Free Shipping</strong><small>Insulated gel-pack boxes</small></span></div>
        <div><?php echo aura_icon('shield', 'aura-icon'); ?><span><strong>Safe Arrival Guarantee</strong><small>Free replacement if melted</small></span></div>
        <div><?php echo aura_icon('award', 'aura-icon'); ?><span><strong>Crafted Fresh Daily</strong><small>Small-batch Chennai studio</small></span></div>
    </div>

    <!-- You Might Also Like (8 products) -->
    <?php
    $related_ids = wc_get_related_products($pid, 8);
    if (!empty($related_ids)) : ?>
        <section class="dd-pdp-related" aria-label="You Might Also Like">
            <div class="dd-ornate-heading">
                <span class="dd-line"></span>
                <h2>You Might Also Like</h2>
                <span class="dd-line"></span>
            </div>
            <div class="dd-fa-grid dd-pdp-fa-grid">
                <?php foreach ($related_ids as $ri => $rid) {
                    $rp = wc_get_product($rid);
                    if ($rp && function_exists('dd_render_fa_card')) {
                        dd_render_fa_card($rp, $ri);
                    }
                } ?>
            </div>
        </section>
    <?php endif; ?>

    <!-- Trending Products (8 products managed via Admin "_dd_is_trending" checkbox, NOT a tag) -->
    <?php
    $trending_products = wc_get_products([
        'limit'      => 8,
        'status'     => 'publish',
        'exclude'    => [$pid],
        'meta_key'   => '_dd_is_trending',
        'meta_value' => 'yes',
    ]);
    if (count($trending_products) < 8) {
        $existing_ids = array_merge([$pid], array_map(function ($p) { return $p->get_id(); }, $trending_products));
        $fill = wc_get_products([
            'limit'   => 8 - count($trending_products),
            'status'  => 'publish',
            'exclude' => $existing_ids,
            'orderby' => 'popularity',
        ]);
        $trending_products = array_merge($trending_products, $fill);
    }
    if (!empty($trending_products)) : ?>
        <section class="dd-pdp-related dd-pdp-trending" aria-label="Trending">
            <div class="dd-ornate-heading">
                <span class="dd-line"></span>
                <h2>Trending</h2>
                <span class="dd-line"></span>
            </div>
            <div class="dd-fa-grid dd-pdp-fa-grid">
                <?php foreach ($trending_products as $ti => $tp) {
                    if ($tp && function_exists('dd_render_fa_card')) {
                        dd_render_fa_card($tp, $ti);
                    }
                } ?>
            </div>
        </section>
    <?php endif; ?>

    <!-- Clean Hairline Customer Reviews Section (Modernized + Restricted Verified-Buyer Form) -->
    <?php
    $is_logged_in = is_user_logged_in();
    $can_review = false;
    if ($is_logged_in) {
        $cu = wp_get_current_user();
        $can_review = wc_customer_bought_product($cu->user_email, $cu->ID, $pid);
    }
    $product_reviews = get_comments([
        'post_id' => $pid,
        'status'  => 'approve',
        'type'    => 'review',
        'orderby' => 'comment_date_gmt',
        'order'   => 'DESC',
    ]);
    $total_reviews = count($product_reviews);
    ?>
    <section class="dd-bf-reviews" id="dd-bf-reviews">
        <div class="dd-ornate-heading">
            <span class="dd-line"></span>
            <h2>Customer Reviews</h2>
            <span class="dd-line"></span>
        </div>

        <div class="<?php echo $total_reviews > 0 ? 'dd-reviews-modern' : 'dd-reviews-empty-wrap'; ?>">
            <?php if ($total_reviews > 0) : ?>
                <!-- Left Rating Summary Card (Only shown when real reviews exist) -->
                <div class="dd-rev-summary-card">
                    <div class="dd-rev-big-row">
                        <span class="dd-rev-big"><?php echo esc_html(number_format($avg > 0 ? $avg : 5.0, 1)); ?></span>
                        <span class="dd-rev-outof">/ 5.0</span>
                    </div>
                    <div class="dd-rev-stars-lg"><?php echo aura_render_stars($avg > 0 ? $avg : 5.0); ?></div>
                    <p class="dd-rev-count-txt">Based on <strong><?php echo esc_html($total_reviews); ?></strong> verified ratings</p>
                    <div class="dd-bars">
                        <?php for ($s = 5; $s >= 1; $s--) : $pct = $breakdown['pcts'][$s]; ?>
                            <div class="dd-bar-row">
                                <span><?php echo esc_html($s); ?>&#9733;</span>
                                <div class="dd-bar-track"><div class="dd-bar-fill dd-bar-s<?php echo (int) $s; ?>" style="width: <?php echo esc_attr($pct); ?>%;"></div></div>
                                <span><?php echo esc_html($pct); ?>%</span>
                            </div>
                        <?php endfor; ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Right Modern Review Cards List -->
            <div class="dd-rev-cards-wrap">
                <?php if (!empty($product_reviews)) : ?>
                    <div class="dd-rev-cards">
                        <?php foreach ($product_reviews as $rev) :
                            $r_rating = (int) get_comment_meta($rev->comment_ID, 'rating', true);
                            if ($r_rating < 1) $r_rating = 5;
                            $r_author = $rev->comment_author ?: 'Customer';
                            $r_initials = strtoupper(mb_substr($r_author, 0, 1));
                            $r_verified = wc_review_is_from_verified_owner($rev->comment_ID);
                            ?>
                            <article class="dd-rev-card">
                                <div class="dd-rev-card-head">
                                    <div class="dd-rev-author-wrap">
                                        <span class="dd-rev-avatar" aria-hidden="true"><?php echo esc_html($r_initials); ?></span>
                                        <div>
                                            <strong><?php echo esc_html($r_author); ?></strong>
                                            <span class="dd-rev-date"><?php echo esc_html(get_comment_date('M j, Y', $rev)); ?></span>
                                        </div>
                                    </div>
                                    <div class="dd-rev-head-right">
                                        <div class="dd-rev-card-stars"><?php echo aura_render_stars($r_rating); ?></div>
                                        <?php if ($r_verified) : ?>
                                            <span class="dd-verified-pill">&#10003; Verified Buyer</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <p class="dd-rev-card-body"><?php echo esc_html(wp_strip_all_tags($rev->comment_content)); ?></p>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php else : ?>
                    <div class="dd-rev-empty">No customer reviews yet for this creation.</div>
                <?php endif; ?>

                <?php if ($can_review) : ?>
                    <!-- Your Review Form: STRICTLY visible ONLY to logged-in users who purchased this product -->
                    <div class="dd-your-review-box" id="dd-your-review-box">
                        <h3>Your Review</h3>
                        <p class="dd-yr-sub">Thank you for purchasing this creation! Share your tasting notes with fellow chocolate lovers.</p>
                        <?php
                        comment_form([
                            'title_reply'         => '',
                            'title_reply_before'  => '',
                            'title_reply_after'   => '',
                            'label_submit'        => 'Submit Review',
                            'class_submit'        => 'dd-btn dd-btn-black',
                            'comment_field'       => '<div class="dd-yr-rating-wrap"><label for="rating">Your Rating *</label>'
                                . '<select name="rating" id="rating" required class="dd-yr-select">'
                                . '<option value="">Rate&hellip;</option>'
                                . '<option value="5">&#9733;&#9733;&#9733;&#9733;&#9733; (5 — Perfect)</option>'
                                . '<option value="4">&#9733;&#9733;&#9733;&#9733; (4 — Good)</option>'
                                . '<option value="3">&#9733;&#9733;&#9733; (3 — Average)</option>'
                                . '<option value="2">&#9733;&#9733; (2 — Not that bad)</option>'
                                . '<option value="1">&#9733; (1 — Poor)</option>'
                                . '</select></div>'
                                . '<div class="dd-yr-field"><label for="comment">Your Review *</label>'
                                . '<textarea id="comment" name="comment" cols="45" rows="4" required placeholder="Share what you loved about the flavour, texture, and packaging..."></textarea></div>',
                        ], $pid);
                        ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <?php do_action('woocommerce_after_single_product'); ?>
</div>
