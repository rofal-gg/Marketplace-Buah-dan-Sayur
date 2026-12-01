param(
    [switch]$Reset,
    [switch]$Test,
    [switch]$Logs
)

$ErrorActionPreference = 'Stop'
Set-Location -Path $PSScriptRoot

function Write-Info([string]$message) {
    Write-Host $message -ForegroundColor Cyan
}

if ($Logs) {
    docker compose logs -f app
    exit $LASTEXITCODE
}

if ($Reset) {
    Write-Info "Menghapus container & volume database..."
    docker compose down -v
    if ($LASTEXITCODE -ne 0) { exit $LASTEXITCODE }
}

Write-Info "Membangun & menjalankan SegarMart..."
docker compose up -d --build
if ($LASTEXITCODE -ne 0) { exit $LASTEXITCODE }

if ($Test) {
    Write-Info "Menjalankan test suite..."
    docker compose exec app php artisan test
    exit $LASTEXITCODE
}

Write-Info "Status container:"
docker compose ps

Write-Host ""
Write-Info "SegarMart siap:"
Write-Host "  Aplikasi   : http://127.0.0.1:8000"
Write-Host "  phpMyAdmin : http://127.0.0.1:8081 (root / password kosong)"
Write-Host "  MySQL      : 127.0.0.1:3307"
Write-Host ""
Write-Info "Akun demo: admin@segarmart.test / budi@segarmart.test (password: password123)"
