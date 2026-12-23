import ftplib
import glob
import os
import time

HOST = 'ftpupload.net'
USER = 'if0_43736214'
PASS = 's1Td4zZbSg7Ft'
LOCAL_ROOT = 'e:/antigravity/woo_commerce/wordpress'
LOCAL_THEME = f'{LOCAL_ROOT}/wp-content/themes/aura-storefront'
REMOTE_THEME = '/htdocs/wp-content/themes/aura-storefront'

theme_files = [
    'functions.php',
    'header.php',
    'footer.php',
    'front-page.php',
    'woocommerce.php',
    'page.php',
    'single.php',
    'page-collections.php',
    'page-gifting.php',
    'page-our-story.php',
    'page-contact-us.php',
    'inc/woocommerce-hooks.php',
    'inc/dark-divine-seeder.php',
    'woocommerce/content-single-product.php',
    'assets/css/aura-theme.css',
    'assets/js/aura-theme.js',
    'assets/images/dark-divine-logo.svg',
]

for p in sorted(glob.glob(f'{LOCAL_THEME}/assets/images/darkdivine/*.jpg')):
    theme_files.append('assets/images/darkdivine/' + os.path.basename(p))

extra_files = [
    (f'{LOCAL_ROOT}/favicon.ico', '/htdocs/favicon.ico'),
    (f'{LOCAL_ROOT}/wp-content/plugins/aura-commerce-core/includes/class-aura-mailer.php', '/htdocs/wp-content/plugins/aura-commerce-core/includes/class-aura-mailer.php'),
]


def ensure_remote_dir(ftp, remote_dir):
    parts = [p for p in remote_dir.split('/') if p]
    curr = ''
    for p in parts:
        curr += '/' + p
        try:
            ftp.cwd(curr)
        except ftplib.error_perm:
            ftp.mkd(curr)
            ftp.cwd(curr)


def upload_verified(ftp, local_path, remote_path):
    local_size = os.path.getsize(local_path)
    remote_dir = os.path.dirname(remote_path)
    remote_name = os.path.basename(remote_path)
    ensure_remote_dir(ftp, remote_dir)
    ftp.voidcmd('TYPE I')
    is_img = remote_name.lower().endswith(('.jpg', '.jpeg', '.png', '.ico', '.webp'))
    try:
        cur_sz = ftp.size(remote_name)
        if (is_img and cur_sz and cur_sz > 0) or (not is_img and cur_sz == local_size):
            print(f'SKIP {remote_path} ({cur_sz} bytes)')
            return True
    except Exception:
        pass
    for attempt in range(1, 5):
        try:
            ftp.delete(remote_name)
        except Exception:
            pass
        with open(local_path, 'rb') as f:
            ftp.storbinary(f'STOR {remote_name}', f)
        rsize = ftp.size(remote_name)
        if (is_img and rsize and rsize > 0) or (not is_img and rsize == local_size):
            print(f'OK {remote_path} ({rsize} bytes)')
            return True
        print(f'RETRY {attempt} {remote_path}: local={local_size}, remote={rsize}')
        time.sleep(1)
    raise RuntimeError(f'Failed verified upload for {remote_path}')


with ftplib.FTP(HOST, USER, PASS, timeout=45) as ftp:
    ftp.set_pasv(True)
    for rel in theme_files:
        local_path = os.path.join(LOCAL_THEME, rel).replace('\\', '/')
        remote_path = f'{REMOTE_THEME}/{rel}'
        upload_verified(ftp, local_path, remote_path)

    for local_path, remote_path in extra_files:
        upload_verified(ftp, local_path, remote_path)

print('DARK_DIVINE_UPLOAD_VERIFIED')
