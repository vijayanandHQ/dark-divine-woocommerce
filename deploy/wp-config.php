<?php
define( 'DB_NAME', 'if0_43736214_aura' );
define( 'DB_USER', 'if0_43736214' );
define( 'DB_PASSWORD', 's1Td4zZbSg7Ft' );
define( 'DB_HOST', 'sql209.infinityfree.com' );
define( 'DB_CHARSET', 'utf8mb4' );
define( 'DB_COLLATE', '' );

define( 'AUTH_KEY',          '}h7Bz5)BKWIy *y8A@-snqh~&s_BtJbS3fqVQwNOf<<89w_|!J[~U|]phaW1IzHW' );
define( 'SECURE_AUTH_KEY',   'Ud3cf?T@$E~8 B5&k *tI<XVaD){(Mv(j/LgHa&g]efyPC~$vE5M01qxG Iwu5(z' );
define( 'LOGGED_IN_KEY',     'e})6&1pKlIhcFM!sI^{+*JJWZeh,lvtMbD|$DI*G9FY=%Qb47*eEKaHn7=7rw!qo' );
define( 'NONCE_KEY',         'K!#M7TRWwct..M^kKb:%VX)2gsSSwM?i8K%<ye6P]h*?+*o6|%asJ9cCJdn^[(BT' );
define( 'AUTH_SALT',         'r4ZvVBmWOUaS^;Jac#R~L1&;eEejh$`I>*-Plx*irSiEx.y2_ZYE:3=|ut<DdF*F' );
define( 'SECURE_AUTH_SALT',  'KVU&Ug~|)0bAhpO8Rk+TdE WL$l?dBR^Ic#@f6c&m=`N0:U>uhqjSfRa!Te7sW,}' );
define( 'LOGGED_IN_SALT',    'W@E|]f-n2e3.D3(vAjRWM2I6qawCyK]*oUCR:(xS&={2Y9uyaAwAjJg*4$DCdB;F' );
define( 'NONCE_SALT',        'FfVX[H|22U,DN1Me)cQi0g&SexWAP1;7YQ,9I!-DV  jb&r$xFnt$@vuMTAsB`^H' );
define( 'WP_CACHE_KEY_SALT', 'K,6M[;Dk&spdO5Wj5%h#CAMqL4O:tf*DNqJJWR$lCH*!.h-J0-aZTyjXeZ~Nj6J}' );

$table_prefix = 'aura_';

define( 'WP_HOME', 'https://auraco.infinityfreeapp.com' );
define( 'WP_SITEURL', 'https://auraco.infinityfreeapp.com' );
define( 'AURA_MAILPIT_ENABLED', false );
define( 'WP_DEBUG', false );
define( 'WP_DEBUG_LOG', false );
define( 'WP_DEBUG_DISPLAY', false );
define( 'DISALLOW_FILE_EDIT', true );
define( 'FS_METHOD', 'direct' );

if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}
require_once ABSPATH . 'wp-settings.php';
