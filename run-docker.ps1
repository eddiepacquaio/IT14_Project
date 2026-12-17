param(
    [switch]$NoBuild,
    [switch]$Logs,
    [switch]$Reset
)

Set-Location $PSScriptRoot

function Step([string]$label, [scriptblock]$cmd) {
    Write-Host ""
    Write-Host "==> $label" -ForegroundColor Cyan
    & $cmd
    if ($LASTEXITCODE -ne 0) { throw "Step failed: $label" }
}

docker info *> $null
if ($LASTEXITCODE -ne 0) {
    Write-Host "Docker is not running. Starting Docker Desktop..." -ForegroundColor Yellow
    $exe = "$env:ProgramFiles\Docker\Docker\Docker Desktop.exe"
    if (Test-Path $exe) { Start-Process $exe }
    $ready = $false
    for ($i = 0; $i -lt 40; $i++) {
        Start-Sleep -Seconds 3
        docker info *> $null
        if ($LASTEXITCODE -eq 0) { $ready = $true; break }
    }
    if (-not $ready) { throw "Docker Desktop did not start. Open it manually and run this script again." }
}

foreach ($d in @(
    "database",
    "public\private\ids",
    "public\private\profiles",
    "storage\app\public",
    "storage\framework\cache",
    "storage\framework\sessions",
    "storage\framework\views",
    "storage\logs",
    "bootstrap\cache"
)) {
    New-Item -ItemType Directory -Force -Path (Join-Path $PSScriptRoot $d) | Out-Null
}

if (-not (Test-Path ".env") -and (Test-Path ".env.example")) {
    Copy-Item ".env.example" ".env"
    Write-Host "Created .env from .env.example" -ForegroundColor Yellow
}

$db = Join-Path $PSScriptRoot "database\trackandtally.sqlite"
if (-not (Test-Path $db)) { New-Item -ItemType File -Path $db | Out-Null }

if ($Reset) {
    Step "Stopping old containers" { docker compose down --remove-orphans }
}

if ($NoBuild) {
    Step "Starting container" { docker compose up -d }
} else {
    Step "Building image and starting container" { docker compose up -d --build }
}

Write-Host ""
Write-Host "==> Waiting for the app container..." -ForegroundColor Cyan
$up = $false
for ($i = 0; $i -lt 30; $i++) {
    $state = docker compose ps --status running --services 2>$null
    if ($state -match "app") { $up = $true; break }
    Start-Sleep -Seconds 2
}
if (-not $up) {
    docker compose logs --tail 40
    throw "The app container is not running. See the log above."
}

$hasKey = (Test-Path ".env") -and (Select-String -Path ".env" -Pattern "^APP_KEY=base64:" -Quiet)
if (-not $hasKey) {
    Step "Generating APP_KEY" { docker compose exec -T app php artisan key:generate --force }
}

docker compose exec -T -u root app sh -c "chmod -R a+rwX storage bootstrap/cache public/private database 2>/dev/null; true"

Step "Running migrations"        { docker compose exec -T app php artisan migrate --force }
docker compose exec -T app php artisan storage:link 2>$null
Step "Clearing cached views"     { docker compose exec -T app php artisan optimize:clear }

Write-Host ""
docker compose ps
Write-Host ""
Write-Host "Track & Tally is running:  http://localhost:8080" -ForegroundColor Green
Write-Host "Photos are saved in:       $PSScriptRoot\public\private\ids  and  \profiles"

Start-Process "http://localhost:8080"

if ($Logs) { docker compose logs -f }