<?php
require __DIR__ . '/../wordpress/wp-load.php';
require_once __DIR__ . '/../wordpress/wp-content/themes/aura-storefront/inc/dark-divine-seeder.php';
$msg = dd_seed_chocolate_store(true);
update_option('dd_catalog_seeded_v1', '1');
echo $msg . "\n";
