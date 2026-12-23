<?php
/**
 * Idempotent Dark Divine Blog Seeder (15 Rich Long-Form Stories with Embedded Studio Photos)
 * Removes default WP "Hello world!" post automatically.
 */
defined('ABSPATH') || exit;

function dd_seed_journal_stories() {
    if (function_exists('set_time_limit')) {
        @set_time_limit(120);
    }

    // Remove default WordPress "Hello world!" post if still present
    $hello = get_page_by_path('hello-world', OBJECT, 'post');
    if ($hello && $hello->post_status !== 'trash') {
        wp_trash_post($hello->ID);
    }

    $img = function ($file) {
        return esc_url(get_template_directory_uri() . '/assets/images/darkdivine/' . $file);
    };

    $stories = [
        [
            'slug'    => 'tree-to-bar-south-indian-cacao',
            'title'   => 'From Godavari Groves to Stone Conching: Our Tree-to-Bar Craft',
            'excerpt' => 'How single-origin cacao grown under coconut shade transforms into 73% glossy dark chocolate bars without artificial emulsifiers.',
            'photo'   => 'dd-hero-bars.jpg',
            'extra'   => 'dd-prod-dark-bar.jpg',
            'tag'     => 'BEAN TO BAR',
            'body'    => 'Every Dark Divine bar begins far from industrial factories—beneath the tall coconut palms of the Godavari river belt in South India. Growing cacao alongside coconut and banana trees creates natural shade, rich organic soil, and distinct orchard notes you will never taste in bulk commodity cocoa.',
            'h2'      => 'Why 48 Hours of Stone Conching Matters',
            'body2'   => 'After five days of slow wooden-box fermentation and gentle sun drying on raised bamboo beds, our beans arrive at our Chennai studio. We roast small batches at calibrated temperatures to unlock toasted almond, dark plum, and mild espresso aromatics before placing the nibs under granite wheels for 48 uninterrupted hours. Unlike roller-refined factory chocolate, patient stone conching preserves natural antioxidants and melts effortlessly on the palate.',
            'tip'     => 'Tasting Tip: Let a single square rest on your tongue for 10 seconds before biting—you will notice bright berry top notes softening into deep caramel cocoa.',
        ],
        [
            'slug'    => 'eggless-baked-cheesecake-secrets',
            'title'   => 'The Secret Behind Our 100% Eggless Baked Ganache Cheesecake',
            'excerpt' => 'Achieving feather-light creaminess and velvety Belgian couverture drip completely without eggs or synthetic gelatin.',
            'photo'   => 'dd-hero-cheesecake.jpg',
            'extra'   => 'dd-prod-cheesecake.jpg',
            'tag'     => 'PASTRY CRAFT',
            'body'    => 'Baking a classic New York cheesecake without eggs is one of the toughest puzzles in patisserie. Eggs traditionally provide structure and lift, so removing them requires exact dairy chemistry, temperature patience, and slow water-bath baking.',
            'h2'      => '120 Kitchen Trials to Velvet Perfection',
            'body2'   => 'We whisk farm-fresh cultured cream cheese at room temperature just long enough to turn satin-smooth—over-whipping traps excess air and causes cracks. Pouring the batter onto a hand-pressed toasted butter-biscuit crust, we bake low and slow inside a warm steam bath, chill overnight for 14 hours, and crown the cake with glossy 64% Belgian chocolate ganache.',
            'tip'     => 'Serving Tip: Bring refrigerated cheesecake slices out 15 minutes before serving for the silkiest café-style fork glide.',
        ],
        [
            'slug'    => 'melt-free-shipping-guide',
            'title'   => 'How We Keep Artisan Truffles Melt-Free Across Indian Summers',
            'excerpt' => 'Why we never dispatch perishables on Saturdays and how triple-layer thermal insulation protects delicate cocoa butter.',
            'photo'   => 'dd-prod-truffles.jpg',
            'extra'   => 'dd-hero-gifting.jpg',
            'tag'     => 'MELT-FREE CARE',
            'body'    => 'Pure cocoa butter has a magical melting point just below human body temperature—34°C. That is why real couverture melts so luxuriously on your tongue, unlike palm-oil compound chocolates that feel waxy. It also means Indian summer courier vans require serious thermal engineering.',
            'h2'      => 'The Triple-Layer Chilled Box',
            'body2'   => 'Every Dark Divine parcel travels inside a foil-lined insulated box paired with food-safe reusable gel packs pre-frozen to -4°C. Even more importantly, we follow a strict "No Weekend Hub Transit" policy: orders placed before 10 AM Monday–Friday ship same day, while Saturday orders dispatch fresh Monday morning so boxes never sit idle in warm Sunday hubs.',
            'tip'     => 'Storage Tip: Keep unboxed chocolate truffles in an airtight jar at 16–20°C away from spices and direct sunlight.',
        ],
        [
            'slug'    => 'palm-jaggery-vs-refined-sugar',
            'title'   => 'Palm Jaggery vs. Refined Sugar: Crafting Cleaner Dark Chocolate',
            'excerpt' => 'Exploring the mineral-rich caramel depth of traditional South Indian Karupatti inside our 70% dark chocolate bars.',
            'photo'   => 'dd-prod-jaggery-bar.jpg',
            'extra'   => 'dd-prod-dark-bar.jpg',
            'tag'     => 'CLEAN LABEL',
            'body'    => 'For generations, South Indian kitchens have sweetened festive desserts with unrefined palm jaggery (Karupatti)—prized for its warm molasses aroma, gentle mineral sweetness, and lower glycemic profile compared to bleached white sugar.',
            'h2'      => 'Balancing Cacao Acidity Naturally',
            'body2'   => 'When ground slowly alongside 70% single-origin cacao nibs and Idukki green cardamom, palm jaggery softens harsh bitterness while adding butterscotch complexity. Zero refined white sugar, zero artificial syrups, and zero palm oil.',
            'tip'     => 'Pairing Tip: Enjoy a square of 70% Palm Jaggery Dark with unsweetened black filter coffee for an unforgettable evening ritual.',
        ],
        [
            'slug'    => 'art-of-chocolate-tempering',
            'title'   => 'Why Crisp Chocolate Snap Comes Down to Crystal Tempering',
            'excerpt' => 'Understanding beta-5 cocoa butter crystals—the difference between glossy boutique chocolate and dull bloomed bars.',
            'photo'   => 'dd-prod-dark-bar.jpg',
            'extra'   => 'dd-hero-bars.jpg',
            'tag'     => 'CHOCOLATIER NOTES',
            'body'    => 'Have you ever noticed chalky white streaks on chocolate or a soft bend instead of a crisp snap? That happens when cocoa butter cools carelessly into unstable fat crystals.',
            'h2'      => 'Precision on Cool Marble',
            'body2'   => 'In our Chennai studio, tempered dark couverture is cooled precisely from 45°C down to 28°C on cool marble before gently warming to 31°C. That exact curve locks cocoa butter into tight beta-5 crystals, giving every bar its mirror shine, firm snap, and slow mouth-melting release.',
            'tip'     => 'Fun Fact: Real tempered dark chocolate makes a sharp musical "crack" when broken cleanly in half.',
        ],
        [
            'slug'    => 'cafe-grade-hot-chocolate-at-home',
            'title'   => 'How to Whisk Café-Grade Parisian Sipping Chocolate in 4 Minutes',
            'excerpt' => 'Skip cornstarch cocoa powders—here is how real shaved 70% dark couverture transforms warm dairy or oat milk.',
            'photo'   => 'dd-prod-hot-chocolate.jpg',
            'extra'   => 'dd-prod-orange-dark.jpg',
            'tag'     => 'RECIPES',
            'body'    => 'Most boxed hot chocolate mixes are mostly refined sugar, starch thickeners, and low-fat cocoa dust. True European sipping chocolate is simply melted real chocolate whisked gently into steaming milk.',
            'h2'      => 'The Dark Divine Mug Formula',
            'body2'   => 'Heat 180 ml of whole milk (or creamy oat milk) until tiny bubbles ring the edge of the pan—never boiling. Take off the heat, drop in 2 heaping tablespoons of our Spiced Couverture Drinking Chocolate curls, wait 20 seconds, and whisk briskly until thick, glossy, and aromatic.',
            'tip'     => 'Upgrade Idea: Add a pinch of sea salt or fresh orange zest right before pouring into your ceramic mug.',
        ],
        [
            'slug'    => 'coffee-and-dark-chocolate-pairing',
            'title'   => 'South Indian Filter Coffee Meets 73% Dark Chocolate: A Pairing Guide',
            'excerpt' => 'Match roast levels and cacao percentages like a sommelier for bold, balanced afternoon coffee breaks.',
            'photo'   => 'dd-prod-praline-bites.jpg',
            'extra'   => 'dd-prod-milk-bar.jpg',
            'tag'     => 'TASTING GUIDE',
            'body'    => 'Cacao and coffee share over 400 aromatic flavour compounds because both are tropical seeds that undergo fermentation and roasting. When paired intentionally, each elevates the hidden fruit and spice notes in the other.',
            'h2'      => 'Three Effortless Combinations',
            'body2'   => 'Try dark-roast filter coffee alongside our 55% Roasted Hazelnut Milk Bar for creamy praline harmony; medium-roast Arabica pour-over with our 64% Seville Orange Dark Bar; and bold espresso with our 85% Pure Cacao Reserve.',
            'tip'     => 'Rule of Thumb: Sip warm coffee right after chocolate begins to melt so the bitterness blooms cleanly.',
        ],
        [
            'slug'    => 'seville-orange-and-spice-infusions',
            'title'   => 'Inside Our Citrus & Spice Bars: Seville Orange and Ceylon Cinnamon',
            'excerpt' => 'How real candied peel and whole bark infusions outshine synthetic essence drops every single time.',
            'photo'   => 'dd-prod-orange-dark.jpg',
            'extra'   => 'dd-prod-mango-chilli.jpg',
            'tag'     => 'FLAVOUR LAB',
            'body'    => 'Many commercial flavoured chocolates rely on harsh lab-made essence oils that hit the nose loudly and vanish within seconds. We infuse flavours slowly through real fruit peels and whole spices.',
            'h2'      => 'Slow-Candied Aroma',
            'body2'   => 'Thin ribbons of Seville orange peel are simmered gently in cane syrup, dehydrated until jewel-bright, and hand-scattered across still-liquid 64% dark couverture dusted with freshly grated Ceylon cinnamon.',
            'tip'     => 'Try Chilled: Orange peel dark chocolate tastes extra bright when enjoyed straight from a cool room.',
        ],
        [
            'slug'    => 'luxury-corporate-gifting-checklist',
            'title'   => 'The Modern Guide to Thoughtful Corporate & Festive Chocolate Gifting',
            'excerpt' => 'Why handwritten calligraphy notes, eggless luxury assortments, and GST-ready dispatch beat generic hampers.',
            'photo'   => 'dd-hero-gifting.jpg',
            'extra'   => 'dd-prod-assorted-box.jpg',
            'tag'     => 'GIFTING',
            'body'    => 'Clients and teammates quickly forget branded mugs and stale cookie tins. An artisan rigid chocolate chest stamped with a handwritten message creates an immediate emotional memory—and gets shared warmly around the family table.',
            'h2'      => 'How to Plan Effortless Bulk Orders',
            'body2'   => 'Confirm your headcount two weeks ahead, pick a versatile 100% eggless assortment combining dark, milk, and nutty pralines so every guest finds a favourite, add your logo sleeve, and share multi-city addresses for direct doorstep delivery.',
            'tip'     => 'Corporate Perk: Dark Divine offers GST invoicing and custom satin ribbons starting from just 15 gift boxes.',
        ],
        [
            'slug'    => 'white-chocolate-real-cocoa-butter',
            'title'   => 'Not All White Chocolate Is Equal: The Pure Cocoa Butter Standard',
            'excerpt' => 'Why genuine ivory white chocolate tastes floral and velvety instead of sugary and waxy.',
            'photo'   => 'dd-prod-white-truffles.jpg',
            'extra'   => 'dd-prod-assorted-box.jpg',
            'tag'     => 'INGREDIENTS',
            'body'    => 'White chocolate gets an unfair reputation because mass-market bars substitute expensive cocoa butter with cheap palm kernel oil and excess white sugar.',
            'h2'      => 'Madagascar Vanilla & Real Milk Solids',
            'body2'   => 'Our Ivory Vanilla Bean White Truffles and Rose Pistachio White Bars use 100% pure deodorized cocoa butter blended with whole-pod vanilla seeds and toasted nuts—delivering delicate creamy luxury without the heavy sugar burn.',
            'tip'     => 'Check the Label: Always ensure "Cocoa Butter" appears ahead of sugar—never "Hydrogenated Vegetable Fat".',
        ],
        [
            'slug'    => 'piedmont-hazelnuts-and-gianduja',
            'title'   => 'From Toasted Hazelnuts to Silky Gianduja: Inside Our Nut Confections',
            'excerpt' => 'Why roasting whole nuts minutes before blending unlocks deep aroma inside milk chocolate bars and rochers.',
            'photo'   => 'dd-prod-milk-bar.jpg',
            'extra'   => 'dd-prod-praline-bites.jpg',
            'tag'     => 'CRAFT STORIES',
            'body'    => 'Pre-ground nut pastes lose their essential oils quickly on warehouse shelves. At Dark Divine, whole Piedmont hazelnuts and Californian almonds are roasted in-house right before folding into warm chocolate.',
            'h2'      => 'Texture Meets Creaminess',
            'body2'   => 'Halved nuts bring crisp audible crunch to our 55% Roasted Hazelnut Milk Bar, while finely milled nut praline creates the spoon-soft center inside our golden rocher clusters.',
            'tip'     => 'Crunch Lover Pick: Pair our Double Dark Almond Rocks with unsweetened Earl Grey tea.',
        ],
        [
            'slug'    => 'blueberry-swirl-cheesecake-story',
            'title'   => 'Balancing Sweet, Tangy & Bitter in Our Wild Blueberry Dark Cheesecake',
            'excerpt' => 'How tart berry compote cuts cleanly through rich cream cheese and bittersweet 64% ganache.',
            'photo'   => 'dd-prod-blueberry-cheesecake.jpg',
            'extra'   => 'dd-prod-fudge-brownie.jpg',
            'tag'     => 'PASTRY CRAFT',
            'body'    => 'The finest desserts never rely on sweetness alone—they balance acidity, richness, bitterness, and crisp crust contrast in every forkful.',
            'h2'      => 'Layered by Hand',
            'body2'   => 'We reduce whole wild blueberries slowly with a splash of fresh lemon zest until glossy and jammy, marble the compote through velvety eggless cream cheese, and finish against a dark cocoa biscuit base.',
            'tip'     => 'Party Idea: Chill 30 minutes before slicing with a warm dry knife for spotless layered slices.',
        ],
        [
            'slug'    => 'zero-palm-oil-promise',
            'title'   => 'Why We Took the Zero Palm Oil & Zero Preservative Pledge',
            'excerpt' => 'Cleaner ingredients taste dramatically better—and support healthier forests and farming communities.',
            'photo'   => 'dd-prod-fudge-brownie.jpg',
            'extra'   => 'dd-prod-truffles.jpg',
            'tag'     => 'SUSTAINABILITY',
            'body'    => 'Industrial compound chocolate relies on fractionated palm oil to raise melting points cheaply so bars survive non-air-conditioned shelves for two years. The trade-off is a greasy mouthfeel and masked cocoa aroma.',
            'h2'      => 'Fresh Small Batches Win',
            'body2'   => 'Instead of extending shelf life chemically, Dark Divine makes smaller weekly batches using pure cocoa butter and real dairy cream—accepting a natural 21-day truffle life in exchange for extraordinary purity and taste.',
            'tip'     => 'Did You Know? Real chocolate is naturally rich in flavanols when kept unrefined and palm-oil-free.',
        ],
        [
            'slug'    => 'hosting-a-chocolate-tasting-evening',
            'title'   => 'How to Host an Effortless Home Chocolate Tasting Flight for Friends',
            'excerpt' => 'Order from lightest cacao % to darkest reserve, serve room-temperature water, and discover new favourites.',
            'photo'   => 'dd-prod-assorted-box.jpg',
            'extra'   => 'dd-prod-white-truffles.jpg',
            'tag'     => 'TASTING GUIDE',
            'body'    => 'You do not need a sommelier licence to host a memorable chocolate tasting at home. Gather 4 friends, set out a wooden board, and invite everyone to slow down and compare aromas.',
            'h2'      => 'The Perfect 4-Step Flight Order',
            'body2'   => 'Begin with creamy 35% Ivory Vanilla White, move to nutty 55% Hazelnut Mylk, explore spiced 64% Seville Orange Dark, and finish cleanly with bold 73% Single-Origin Godavari Dark. Offer plain water and unsalted crackers between samples to reset the palate.',
            'tip'     => 'Quick Setup: Our Build Your Custom Tasting Box includes everything needed for an instant flight.',
        ],
        [
            'slug'    => 'seasonal-mango-chilli-craft',
            'title'   => 'Alphonso Mango Meets Guntur Chilli: Crafting Bold Indian Flavours',
            'excerpt' => 'Celebrating sweet Ratnagiri orchard fruit paired with a gentle lingering warmth in 55% dark chocolate.',
            'photo'   => 'dd-prod-mango-chilli.jpg',
            'extra'   => 'dd-prod-orange-dark.jpg',
            'tag'     => 'FLAVOUR LAB',
            'body'    => 'India boasts some of the world’s most expressive regional fruits and spices. Why stop at plain vanilla when ripe Alphonso mangoes and sunlit Guntur chillies grow right here?',
            'h2'      => 'Sweet Opening, Warm Finish',
            'body2'   => 'Sun-dried mango chunks deliver chewy tropical sweetness at first bite, followed seconds later by a gentle, rounded chilli hum that makes every piece unforgettable without overpowering the cocoa.',
            'tip'     => 'Surprise Your Guests: Chill this bar lightly and serve with sparkling citrus water.',
        ],
    ];

    foreach ($stories as $i => $s) {
        $existing = get_page_by_path($s['slug'], OBJECT, 'post');
        $full_html = '<p class="dd-art-lead">' . esc_html($s['body']) . '</p>'
            . '<figure class="dd-art-figure"><img src="' . $img($s['extra']) . '" alt="' . esc_attr($s['title']) . '"></figure>'
            . '<h2>' . esc_html($s['h2']) . '</h2>'
            . '<p>' . esc_html($s['body2']) . '</p>'
            . '<div class="dd-art-tip"><strong>Chocolatier Note</strong><p>' . esc_html($s['tip']) . '</p></div>';

        $post_date = gmdate('Y-m-d H:i:s', time() - ($i * 86400 * 2));
        if ($existing) {
            wp_update_post([
                'ID'           => $existing->ID,
                'post_title'   => $s['title'],
                'post_excerpt' => $s['excerpt'],
                'post_content' => $full_html,
                'post_status'  => 'publish',
            ]);
            update_post_meta($existing->ID, '_dd_story_photo', $s['photo']);
            update_post_meta($existing->ID, '_dd_story_tag', $s['tag']);
        } else {
            $pid = wp_insert_post([
                'post_type'    => 'post',
                'post_status'  => 'publish',
                'post_name'    => $s['slug'],
                'post_title'   => $s['title'],
                'post_excerpt' => $s['excerpt'],
                'post_content' => $full_html,
                'post_date'    => $post_date,
            ]);
            if ($pid && !is_wp_error($pid)) {
                update_post_meta($pid, '_dd_story_photo', $s['photo']);
                update_post_meta($pid, '_dd_story_tag', $s['tag']);
            }
        }
    }
    return count($stories) . ' rich journal stories synced.';
}
