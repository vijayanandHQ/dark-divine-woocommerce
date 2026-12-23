param(
    [switch]$Daemon
)

$ErrorActionPreference = 'Stop'
$Root = 'e:\antigravity\woo_commerce'
$Runtime = Join-Path $Root 'runtime'
$Logs = Join-Path $Runtime 'logs'
New-Item -ItemType Directory -Force -Path $Logs | Out-Null

function Ensure-Stack {
    # 1. Start MariaDB on 127.0.0.1:3307
    if (-not (Get-NetTCPConnection -LocalPort 3307 -State Listen -ErrorAction SilentlyContinue)) {
        $mariadbd = Join-Path $Runtime 'mariadb\bin\mariadbd.exe'
        $mariadbIni = Join-Path $Runtime 'mariadb-data\my.ini'
        Start-Process -FilePath $mariadbd -ArgumentList "--defaults-file=`"$mariadbIni`"", "--port=3307", "--bind-address=127.0.0.1", "--console" `
            -RedirectStandardOutput (Join-Path $Logs 'mariadb-stdout.log') `
            -RedirectStandardError (Join-Path $Logs 'mariadb-stderr.log') `
            -WindowStyle Hidden
        for ($i = 0; $i -lt 30; $i++) {
            if (Get-NetTCPConnection -LocalPort 3307 -State Listen -ErrorAction SilentlyContinue) { break }
            Start-Sleep -Milliseconds 300
        }
        Write-Host "MariaDB listening on 127.0.0.1:3307"
    }

    # 2. Start Mailpit SMTP (1025) & Web UI (8025)
    if (-not (Get-NetTCPConnection -LocalPort 8025 -State Listen -ErrorAction SilentlyContinue)) {
        $mailpitExe = Join-Path $Runtime 'mailpit\mailpit.exe'
        Start-Process -FilePath $mailpitExe -ArgumentList "--smtp", "127.0.0.1:1025", "--listen", "127.0.0.1:8025" `
            -RedirectStandardOutput (Join-Path $Logs 'mailpit-stdout.log') `
            -RedirectStandardError (Join-Path $Logs 'mailpit-stderr.log') `
            -WindowStyle Hidden
        Write-Host "Mailpit listening on SMTP 127.0.0.1:1025 and UI http://127.0.0.1:8025"
    }

    # 3. Start PHP FastCGI worker pool (9001..9004)
    $phpCgi = 'D:\laragon\bin\php\php-8.4.21-nts-Win32-vs17-x64\php-cgi.exe'
    $phpIni = Join-Path $Runtime 'php.ini'
    $env:PHP_FCGI_MAX_REQUESTS = '0'
    foreach ($port in 9001..9004) {
        if (-not (Get-NetTCPConnection -LocalPort $port -State Listen -ErrorAction SilentlyContinue)) {
            Start-Process -FilePath $phpCgi -ArgumentList "-b", "127.0.0.1:$port", "-c", $phpIni -WindowStyle Hidden
        }
    }

    # 4. Start Nginx on 127.0.0.1:8080
    if (-not (Get-NetTCPConnection -LocalPort 8080 -State Listen -ErrorAction SilentlyContinue)) {
        $nginxExe = Join-Path $Runtime 'nginx\nginx.exe'
        $nginxDir = Join-Path $Runtime 'nginx'
        Start-Process -FilePath $nginxExe -WorkingDirectory $nginxDir -WindowStyle Hidden
        for ($i = 0; $i -lt 20; $i++) {
            if (Get-NetTCPConnection -LocalPort 8080 -State Listen -ErrorAction SilentlyContinue) { break }
            Start-Sleep -Milliseconds 200
        }
        Write-Host "Nginx listening on http://127.0.0.1:8080"
    }
}

Write-Host "Starting Aura & Co. local stack..."
Ensure-Stack
Write-Host "Stack ready: http://127.0.0.1:8080 | Mailpit: http://127.0.0.1:8025"

if ($Daemon) {
    while ($true) {
        Start-Sleep -Seconds 5
        Ensure-Stack
    }
}
