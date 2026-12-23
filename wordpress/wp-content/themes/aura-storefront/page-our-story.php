<?php
/**
 * Template Name: Our Story Page
 * Dark Divine 6. Our Story Page — Creative Journey Timeline + Photo Craft Walkthrough
 */
defined('ABSPATH') || exit;
get_header();

$milestones = [
    ['year' => '2021', 'title' => 'A Tiny Kitchen Dream in Chennai', 'desc' => 'Started on a single granite countertop with 5 kg of Godavari cacao nibs, a marble tempering slab, and a stubborn dream: craft world-class dark chocolate without bitterness or palm oil.'],
    ['year' => '2022', 'title' => '120+ Eggless Cheesecake Trials', 'desc' => 'After 120 slow water-bath baking tests using cultured cream cheese and pure cocoa butter, our signature 100% eggless Belgian Ganache Cheesecake was born.'],
    ['year' => '2023', 'title' => 'Direct South Indian Farm Partnerships', 'desc' => 'We began sourcing shade-grown cacao directly from family estates in the Godavari belt, paying above-market rates for cleanly fermented, sun-dried beans.'],
    ['year' => '2024', 'title' => 'Melt-Free Insulated Pan-India Launch', 'desc' => 'Engineered triple-layer thermal boxes with food-safe gel packs so delicate truffles and cheesecakes arrive cool and glossy across 20+ Indian cities—even in summer.'],
    ['year' => '2025+', 'title' => '10,000+ Celebration Boxes Delivered', 'desc' => 'Now trusted by chocolate purists, weddings, and 50+ corporate partners across India for handcrafted gifts stamped with a complimentary calligraphy card.'],
];

$craft_stories = [
    [
        'tag'   => 'STAGE 01 · BEAN TO BAR',
        'title' => 'Roasting & 48-Hour Stone Conching',
        'desc'  => 'Whole fermented cacao beans are gently roasted to awaken warm espresso and hazelnut notes, then winnowed and ground beneath slow granite wheels for 48 uninterrupted hours. This patient friction turns coarse cocoa nibs into liquid velvet with a signature mirror-gloss snap.',
        'img'   => dd_photo_uri('dd-hero-bars.jpg'),
        'alt'   => 'Artisan dark chocolate bars and roasted cocoa beans',
    ],
    [
        'tag'   => 'STAGE 02 · TEMPERING & INFUSIONS',
        'title' => 'Hand-Tempering & Pure Cocoa Butter',
        'desc'  => 'Before moulding, every batch is hand-tempered to precise crystal alignment—31°C for dark, 29°C for milk—so each bar breaks with a crisp acoustic snap. We fold in candied Seville orange, Ratnagiri Alphonso mango, roasted Piedmont hazelnuts, and palm jaggery.',
        'img'   => dd_photo_uri('dd-prod-orange-dark.jpg'),
        'alt'   => 'Tempered dark chocolate infused with orange and cinnamon',
    ],
    [
        'tag'   => 'STAGE 03 · EGGLESS PATISSERIE',
        'title' => 'Whisking Batter & Slow Water-Bath Baking',
        'desc'  => 'Our cheesecake kitchen starts before sunrise. Cream cheese is whipped slowly at room temperature—never rushed—poured over a toasted butter-biscuit crust, and baked gently inside a steam water bath. Once chilled overnight, we pour warm 64% Belgian chocolate ganache over the crown.',
        'img'   => dd_photo_uri('dd-hero-cheesecake.jpg'),
        'alt'   => 'Eggless baked cheesecake topped with glossy dark ganache',
    ],
    [
        'tag'   => 'STAGE 04 · HAND-ROLLED TRUFFLES',
        'title' => 'Ganache Folding & Cocoa Dusting',
        'desc'  => 'Small-batch ganache centers are whisked by hand until satin-smooth, rested cool, hand-rolled into bite-sized spheres, and tumbled lightly in unsweetened roasted cocoa powder or crushed praline croquant—zero synthetic stabilizers, zero gelatin.',
        'img'   => dd_photo_uri('dd-prod-truffles.jpg'),
        'alt'   => 'Hand-rolled dark chocolate truffles dusted with cocoa',
    ],
    [
        'tag'   => 'STAGE 05 · SIPPING & SPECIALS',
        'title' => 'Shaved Couverture & Small-Batch Jars',
        'desc'  => 'Instead of cornstarch-heavy cocoa mixes, our drinking chocolates are hand-shaved straight from tempered 70% dark blocks into reusable glass apothecary jars—melting instantly into steaming milk for rich café warmth at home.',
        'img'   => dd_photo_uri('dd-prod-hot-chocolate.jpg'),
        'alt'   => 'Shaved dark chocolate curls beside steaming hot chocolate mug',
    ],
    [
        'tag'   => 'STAGE 06 · GIFTING & DISPATCH',
        'title' => 'Satin Ribbon Wrapping & Chilled Delivery',
        'desc'  => 'Every gift chest is packed by hand with tissue lining, champagne satin ribbon, and a handwritten calligraphy note, then sealed with insulated gel-pack blankets so your celebration arrives intact.',
        'img'   => dd_photo_uri('dd-hero-gifting.jpg'),
        'alt'   => 'Dark Divine luxury satin ribbon gift box',
    ],
];
?>

<?php
dd_render_page_hero([
    'crumb'    => 'Our Story',
    'word1'    => 'Our',
    'word2'    => 'Story',
    'subtitle' => 'A journey of passion, single-origin South Indian cacao, and eggless patisserie dreams.',
    'icon'     => 'story',
]);
?>

<div class="dd-container dd-section">
    <!-- Brand Intro Card -->
    <div class="dd-story-card">
        <div class="dd-story-left">
            <div class="dd-story-seal">
                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/dark-divine-logo.png'); ?>" alt="Dark Divine Crest" width="170" height="170" style="margin: 0 auto;">
            </div>
            <div class="dd-story-prose">
                <p>At <strong>Dark Divine</strong>, we believe in the quiet joy of unhurried indulgence. Every truffle, single-origin bar, and creamy baked cheesecake begins with sustainably harvested South Indian cacao and farm-fresh pure creamery butter—never palm oil, never artificial vanillin, and 100% eggless.</p>
                <p>Founded in Chennai in 2021 as a boutique cocoa studio, our chocolatiers spend 48 hours stone-conching fermented cacao nibs until bitter edges blossom into warm caramel, roasted nut, and dark berry complexity. Whether wrapped for a milestone celebration or savored beside evening espresso, every piece is committed to making moments sweeter.</p>
            </div>
        </div>

        <aside class="dd-story-pillars">
            <div class="dd-pillar-box">
                <span class="dd-pillar-ico"><?php echo aura_icon('award', 'aura-icon'); ?></span>
                <div>
                    <strong>Premium Quality</strong>
                    <span>Single-origin Indian cacao &amp; Belgian couverture</span>
                </div>
            </div>
            <div class="dd-pillar-box">
                <span class="dd-pillar-ico"><?php echo aura_icon('sparkles', 'aura-icon'); ?></span>
                <div>
                    <strong>Handcrafted</strong>
                    <span>Tempered &amp; rolled daily in small batches</span>
                </div>
            </div>
            <div class="dd-pillar-box">
                <span class="dd-pillar-ico"><?php echo aura_icon('heart', 'aura-icon'); ?></span>
                <div>
                    <strong>Made with Love</strong>
                    <span>100% eggless &amp; palm-oil-free promise</span>
                </div>
            </div>
        </aside>
    </div>

    <!-- Milestones Timeline: Our Journey -->
    <section class="dd-story-timeline-sec">
        <div class="dd-ornate-heading">
            <span class="dd-line"></span>
            <h2>The Path We’ve Walked</h2>
            <span class="dd-line"></span>
        </div>

        <div class="dd-timeline">
            <?php foreach ($milestones as $m) : ?>
                <div class="dd-timeline-item">
                    <div class="dd-timeline-year"><?php echo esc_html($m['year']); ?></div>
                    <div class="dd-timeline-content">
                        <h3><?php echo esc_html($m['title']); ?></h3>
                        <p><?php echo esc_html($m['desc']); ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Inside Our Chocolate & Cheesecake Studio (Alternating Photo Story Cards) -->
    <section class="dd-process-sec">
        <div class="dd-ornate-heading">
            <span class="dd-line"></span>
            <h2>Inside Our Chocolate &amp; Baking Studio</h2>
            <span class="dd-line"></span>
        </div>

        <div class="dd-craft-story-list">
            <?php foreach ($craft_stories as $i => $cs) : ?>
                <article class="dd-craft-story-row <?php echo ($i % 2 === 1) ? 'is-reversed' : ''; ?>">
                    <div class="dd-craft-story-img">
                        <img src="<?php echo esc_url($cs['img']); ?>" alt="<?php echo esc_attr($cs['alt']); ?>">
                    </div>
                    <div class="dd-craft-story-copy">
                        <span class="dd-showcase-kicker"><?php echo esc_html($cs['tag']); ?></span>
                        <h3><?php echo esc_html($cs['title']); ?></h3>
                        <p><?php echo esc_html($cs['desc']); ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Bottom CTA -->
    <div class="dd-bulk-cta-bar" style="margin-top: 44px;">
        <div>
            <strong>Taste the Craft Yourself</strong>
            <span>Explore our 32 handcrafted bars, truffles, eggless cheesecakes &amp; luxury gift boxes.</span>
        </div>
        <a href="<?php echo esc_url(home_url('/shop/')); ?>" class="dd-btn dd-btn-gold dd-bulk-btn">Explore All Products &rarr;</a>
    </div>
</div>

<?php get_footer(); ?>
