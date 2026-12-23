$ErrorActionPreference = 'SilentlyContinue'
$Root = 'e:\antigravity\woo_commerce'
$Runtime = Join-Path $Root 'runtime'

Write-Host "Stopping Aura & Co. local stack..."

# Stop Nginx cleanly
$nginxExe = Join-Path $Runtime 'nginx\nginx.exe'
$nginxDir = Join-Path $Runtime 'nginx'
if (Test-Path $nginxExe) {
    Push-Location $nginxDir
    & $nginxExe -s quit 2>$null
    Pop-Location
}
Get-Process nginx -ErrorAction SilentlyContinue | Stop-Process -Force

# Stop PHP-CGI workers bound to our ports
foreach ($port in 9001..9004) {
    $conn = Get-NetTCPConnection -LocalPort $port -State Listen -ErrorAction SilentlyContinue
    foreach ($c in $conn) {
        Stop-Process -Id $c.OwningProcess -Force -ErrorAction SilentlyContinue
    }
}

# Stop Mailpit
Get-Process mailpit -ErrorAction SilentlyContinue | Stop-Process -Force

# Shutdown MariaDB gracefully
$mariadbAdmin = Join-Path $Runtime 'mariadb\bin\mariadb-admin.exe'
if (Test-Path $mariadbAdmin) {
    & $mariadbAdmin --host=127.0.0.1 --port=3307 -u root shutdown 2>$null
}
Start-Sleep -Seconds 1
Get-Process mariadbd -ErrorAction SilentlyContinue | Stop-Process -Force

Write-Host "Stack stopped."
