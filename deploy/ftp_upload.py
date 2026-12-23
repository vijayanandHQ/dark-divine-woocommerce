import ftplib
import os
import time

HOST = 'ftpupload.net'
USER = 'if0_43736214'
PASS = 's1Td4zZbSg7Ft'

items = [
    ('e:/antigravity/woo_commerce/deploy/wp-config.php', 'wp-config.php'),
    ('e:/antigravity/woo_commerce/deploy/.htaccess', '.htaccess'),
    ('e:/antigravity/woo_commerce/deploy/aura_unpack.php', 'aura_unpack.php'),
]
chunk_dir = 'e:/antigravity/woo_commerce/deploy/chunks'
for fn in sorted(os.listdir(chunk_dir)):
    if fn.endswith('.zip'):
        items.append((os.path.join(chunk_dir, fn), fn))

def upload_one(local_path, remote_name):
    for attempt in range(1, 4):
        try:
            ftp = ftplib.FTP(HOST, timeout=90)
            ftp.login(USER, PASS)
            ftp.cwd('htdocs')
            with open(local_path, 'rb') as f:
                ftp.storbinary(f'STOR {remote_name}', f, blocksize=65536)
            size_remote = ftp.size(remote_name)
            size_local = os.path.getsize(local_path)
            ftp.quit()
            print(f'Uploaded {remote_name}: local={size_local} remote={size_remote}', flush=True)
            if size_remote == size_local:
                return
        except Exception as e:
            print(f'Retry {attempt} for {remote_name}: {e}', flush=True)
            time.sleep(2)
    raise RuntimeError(f'Failed to upload {remote_name}')

for lp, rn in items:
    upload_one(lp, rn)

print('ALL_FILES_UPLOADED', flush=True)
