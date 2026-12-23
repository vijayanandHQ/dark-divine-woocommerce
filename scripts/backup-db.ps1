$ErrorActionPreference = 'Stop'
$Root = 'e:\antigravity\woo_commerce'
$DumpBin = Join-Path $Root 'runtime\mariadb\bin\mariadb-dump.exe'
$BackupDir = Join-Path $Root 'backups'
New-Item -ItemType Directory -Force -Path $BackupDir | Out-Null

$Timestamp = Get-Date -Format 'yyyyMMdd-HHmmss'
$OutFile = Join-Path $BackupDir "aura_woo_$Timestamp.sql"

& $DumpBin --host=127.0.0.1 --port=3307 -u root --single-transaction --routines --triggers aura_woocommerce | Out-File -FilePath $OutFile -Encoding utf8
Write-Host "Database backup written to $OutFile"
