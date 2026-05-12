param(
    [string]$BaseUrl = 'http://127.0.0.1:8000',
    [string]$OutputDir = 'static-export'
)

$ErrorActionPreference = 'Stop'

function Get-IdsFromSqlTable {
    param([string]$Sql)

    $output = php bin/console doctrine:query:sql $Sql | Out-String
    return [regex]::Matches($output, '(?m)^\s*(\d+)\s*$') | ForEach-Object { [int]$_.Groups[1].Value }
}

function Get-ExportFilePath {
    param([string]$UrlPath)

    if ($UrlPath -eq '/') {
        return 'index.html'
    }

    if ($UrlPath -match '^/catalogue\?category=(\d+)$') {
        return "catalogue/category-$($Matches[1])/index.html"
    }

    $clean = $UrlPath.TrimStart('/')

    if ($clean -match '\?') {
        $parts = $clean -split '\?', 2
        $slug = ($parts[1] -replace '[^a-zA-Z0-9]+', '-') -replace '^-|-$', ''
        return "$($parts[0])/$slug/index.html"
    }

    return "$clean/index.html"
}

function Convert-ContentForStatic {
    param(
        [string]$Content,
        [int[]]$CategoryIds
    )

    $updated = $Content `
        -replace [regex]::Escape($BaseUrl.TrimEnd('/')), '' `
        -replace 'http://127\.0\.0\.1:8000', '' `
        -replace 'http://localhost:8000', ''

    foreach ($categoryId in $CategoryIds) {
        $updated = $updated -replace "/catalogue\?category=$categoryId", "/catalogue/category-$categoryId/"
    }

    return $updated
}

$projectRoot = Split-Path -Parent $PSScriptRoot
Set-Location $projectRoot

Write-Host "Compiling frontend assets..." -ForegroundColor Cyan
npm.cmd run build | Out-Host

Write-Host "Compiling AssetMapper assets..." -ForegroundColor Cyan
php bin/console asset-map:compile --no-debug | Out-Host

$productIds = Get-IdsFromSqlTable "SELECT id FROM product ORDER BY id"
$categoryIds = Get-IdsFromSqlTable "SELECT id FROM category ORDER BY id"

$urls = [System.Collections.Generic.List[string]]::new()
$seedUrls = @(
    '/',
    '/catalogue',
    '/recherche',
    '/connexion',
    '/inscription',
    '/panier'
)

foreach ($seed in $seedUrls) {
    $urls.Add($seed)
}

foreach ($categoryId in $categoryIds) {
    $urls.Add("/catalogue?category=$categoryId")
}

foreach ($productId in $productIds) {
    $urls.Add("/produit/$productId")
}

if (Test-Path $OutputDir) {
    Remove-Item -Recurse -Force $OutputDir
}

New-Item -ItemType Directory -Force -Path $OutputDir | Out-Null

foreach ($urlPath in $urls | Select-Object -Unique) {
    $targetFile = Join-Path $OutputDir (Get-ExportFilePath -UrlPath $urlPath)
    $targetDir = Split-Path -Parent $targetFile
    New-Item -ItemType Directory -Force -Path $targetDir | Out-Null

    $url = $BaseUrl.TrimEnd('/') + $urlPath
    Write-Host "Exporting $url" -ForegroundColor Yellow

    try {
        $response = Invoke-WebRequest -UseBasicParsing $url
        $content = Convert-ContentForStatic -Content $response.Content -CategoryIds $categoryIds
        Set-Content -Path $targetFile -Value $content -Encoding UTF8
    } catch {
        Write-Warning "Skipping $urlPath because it returned an error."
    }
}

Copy-Item -Recurse -Force public\build (Join-Path $OutputDir 'build')

if (Test-Path public\assets) {
    Copy-Item -Recurse -Force public\assets (Join-Path $OutputDir 'assets')
}

Copy-Item -Recurse -Force public\uploads (Join-Path $OutputDir 'uploads')
Copy-Item -Force (Join-Path $OutputDir 'index.html') (Join-Path $OutputDir '404.html')

@'
Ce dossier est une exportation statique de demonstration pour Netlify.

Pages exportees :
- accueil
- catalogue complet
- categories du catalogue
- toutes les fiches produit
- recherche comme page visuelle
- connexion / inscription comme pages visuelles
- panier vide comme page visuelle

Ce qui ne fonctionne pas en statique :
- authentification reelle
- panier dynamique
- recherche backend / autocomplete
- administration
- base de donnees
- formulaires serveur
'@ | Set-Content -Path (Join-Path $OutputDir 'README-STATIC.txt') -Encoding UTF8

Write-Host ""
Write-Host "Static export generated in: $OutputDir" -ForegroundColor Green
Write-Host "Deploy this folder to Netlify Drop." -ForegroundColor Green
