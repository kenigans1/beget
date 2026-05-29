# Builds beget-deploy/ folder for Beget hosting upload.
# Run: powershell -ExecutionPolicy Bypass -File scripts\prepare-beget.ps1

$ErrorActionPreference = "Stop"
$Root = Resolve-Path (Join-Path $PSScriptRoot "..")
$Out = Join-Path $Root "beget-deploy"

Write-Host "==> Project: $Root"
Write-Host "==> Building frontend..."
Push-Location $Root
node "node_modules\vite\bin\vite.js" build
Pop-Location

if (Test-Path $Out) {
    Remove-Item $Out -Recurse -Force
}
New-Item -ItemType Directory -Path $Out | Out-Null

$robocopyArgs = @(
    $Root, $Out,
    "/E", "/NFL", "/NDL", "/NJH", "/NJS", "/nc", "/ns", "/np",
    "/XD", "node_modules", ".git", "beget-deploy", "tests",
    ".idea", ".vscode", ".nova", ".zed", ".phpunit.cache",
    "storage\framework\cache\data", "storage\framework\sessions",
    "storage\framework\views", "storage\logs", "storage\pail",
    "bootstrap\cache",
    "/XF", ".env", ".env.backup", ".env.production", ".phpunit.result.cache", "*.log"
)
$rc = robocopy @robocopyArgs
if ($rc -ge 8) { throw "robocopy failed with exit code $rc" }

# Empty storage and bootstrap/cache dirs
$emptyDirs = @(
    "storage\app\public", "storage\app\private",
    "storage\framework\cache\data", "storage\framework\sessions",
    "storage\framework\views", "storage\logs",
    "bootstrap\cache"
)
foreach ($rel in $emptyDirs) {
    $p = Join-Path $Out $rel
    New-Item -ItemType Directory -Path $p -Force | Out-Null
}
# Restore .gitignore files
Get-ChildItem (Join-Path $Out "bootstrap\cache") -Filter "*.php" -ErrorAction SilentlyContinue | Remove-Item -Force

foreach ($rel in @(
    "storage\app\.gitignore", "storage\app\public\.gitignore", "storage\app\private\.gitignore",
    "storage\framework\.gitignore", "storage\framework\cache\.gitignore",
    "storage\framework\cache\data\.gitignore", "storage\framework\sessions\.gitignore",
    "storage\framework\views\.gitignore", "storage\logs\.gitignore",
    "bootstrap\cache\.gitignore"
)) {
    $src = Join-Path $Root $rel
    if (Test-Path $src) { Copy-Item $src (Join-Path $Out $rel) -Force }
}

Copy-Item (Join-Path $Root ".env.beget.example") (Join-Path $Out ".env") -Force
Copy-Item (Join-Path $Root ".env.beget.example") (Join-Path $Out ".env.example") -Force
Copy-Item (Join-Path $Root "BEGET_INSTALL.txt") (Join-Path $Out "BEGET_INSTALL.txt") -Force
Copy-Item (Join-Path $Root "scripts\beget-after-upload.sh") (Join-Path $Out "beget-after-upload.sh") -Force

Write-Host ""
Write-Host "Done: $Out"
Write-Host "Zip beget-deploy contents and upload to your Beget site folder."
