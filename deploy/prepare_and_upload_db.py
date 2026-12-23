import json
import gzip
import ftplib

with open('e:/antigravity/woo_commerce/deploy/aura_prod_https.sql', 'r', encoding='utf-8-sig') as f:
    text = f.read()

stmts = []
buf = []
in_s = False
in_d = False
in_bt = False
in_line_comment = False
in_block_comment = False
i = 0
n = len(text)

while i < n:
    ch = text[i]
    nxt = text[i + 1] if i + 1 < n else ''
    if in_line_comment:
        if ch == '\n':
            in_line_comment = False
        i += 1
        continue
    if in_block_comment:
        if ch == '*' and nxt == '/':
            in_block_comment = False
            i += 2
        else:
            i += 1
        continue

    if not in_s and not in_d and not in_bt:
        if ch == '-' and nxt == '-' and (i + 2 >= n or text[i + 2] in ' \t\r\n'):
            in_line_comment = True
            i += 2
            continue
        if ch == '/' and nxt == '*':
            if i + 2 < n and text[i + 2] == 'M':
                end = text.find('*/', i + 2)
                if end != -1:
                    i = end + 2
                    if i < n and text[i] == ';':
                        i += 1
                    continue
            elif i + 2 < n and text[i + 2] == '!':
                pass
            else:
                in_block_comment = True
                i += 2
                continue

    if ch == "'" and not in_d and not in_bt:
        bs = 0
        j = len(buf) - 1
        while j >= 0 and buf[j] == '\\':
            bs += 1
            j -= 1
        if bs % 2 == 0:
            in_s = not in_s
        buf.append(ch)
    elif ch == '"' and not in_s and not in_bt:
        bs = 0
        j = len(buf) - 1
        while j >= 0 and buf[j] == '\\':
            bs += 1
            j -= 1
        if bs % 2 == 0:
            in_d = not in_d
        buf.append(ch)
    elif ch == '`' and not in_s and not in_d:
        in_bt = not in_bt
        buf.append(ch)
    elif ch == ';' and not in_s and not in_d and not in_bt:
        s = ''.join(buf).strip()
        if s and not s.startswith('/*M!'):
            stmts.append(s)
        buf = []
    else:
        buf.append(ch)
    i += 1

rem = ''.join(buf).strip()
if rem and not rem.startswith('/*M!'):
    stmts.append(rem)

with gzip.open('e:/antigravity/woo_commerce/deploy/aura_stmts.json.gz', 'wb') as gz:
    gz.write(json.dumps(stmts, ensure_ascii=False).encode('utf-8'))

print(f'Parsed {len(stmts)} SQL statements cleanly.', flush=True)

ftp = ftplib.FTP('ftpupload.net', timeout=60)
ftp.login('if0_43736214', 's1Td4zZbSg7Ft')
ftp.cwd('htdocs')
for lp, rn in [
    ('e:/antigravity/woo_commerce/deploy/wp-config.php', 'wp-config.php'),
    ('e:/antigravity/woo_commerce/deploy/aura_stmts.json.gz', 'aura_stmts.json.gz'),
    ('e:/antigravity/woo_commerce/deploy/aura_db_import.php', 'aura_db_import.php'),
]:
    with open(lp, 'rb') as f:
        ftp.storbinary(f'STOR {rn}', f)
    print(f'Uploaded {rn}', flush=True)
ftp.quit()
