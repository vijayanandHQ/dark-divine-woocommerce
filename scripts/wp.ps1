$php = 'D:\laragon\bin\php\php-8.4.21-nts-Win32-vs17-x64\php.exe'
$ini = 'e:\antigravity\woo_commerce\runtime\php.ini'
$wpPhar = 'e:\antigravity\woo_commerce\runtime\wp-cli.phar'
$wpPath = 'e:\antigravity\woo_commerce\wordpress'
& $php -c $ini $wpPhar --path=$wpPath @args
