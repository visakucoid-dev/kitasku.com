<#
 Salin tema & plugin ke instalasi WordPress lokal (mis. XAMPP/Laragon/LocalWP).
 Contoh:  powershell -ExecutionPolicy Bypass -File scripts\deploy-local.ps1 -WpRoot "C:\xampp\htdocs\kitasku"
#>
param([Parameter(Mandatory = $true)][string]$WpRoot)
$ErrorActionPreference = 'Stop'
$src = Join-Path (Split-Path -Parent $PSScriptRoot) 'wp-content'
$dst = Join-Path $WpRoot 'wp-content'
if (-not (Test-Path $dst)) { throw "wp-content tidak ditemukan di $WpRoot" }
foreach ($p in 'themes\kitasku', 'plugins\kitasku-core', 'plugins\kitasku-seo-engine', 'plugins\kitasku-visa-updates') {
  robocopy (Join-Path $src $p) (Join-Path $dst $p) /MIR /NFL /NDL /NJH /NJS /NP | Out-Null
  Write-Host "OK  $p"
}
Write-Host 'Selesai. Aktifkan tema "Kitasku" dan ketiga plugin di wp-admin.'
