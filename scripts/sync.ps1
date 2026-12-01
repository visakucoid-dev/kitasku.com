<#
 Sinkronisasi dua arah folder proyek ini <-> GitHub (komputer lokal / "server" Anda).
 Pakai manual:   powershell -ExecutionPolicy Bypass -File scripts\sync.ps1
 Pasang otomatis tiap 30 menit (opsional):
                 powershell -ExecutionPolicy Bypass -File scripts\sync.ps1 -Install
#>
param(
  [switch]$Install,
  [int]$EveryMinutes = 30
)
$ErrorActionPreference = 'Stop'
$root = Split-Path -Parent $PSScriptRoot
Set-Location $root

if ($Install) {
  $action  = New-ScheduledTaskAction -Execute 'powershell.exe' -Argument "-NoProfile -ExecutionPolicy Bypass -File `"$PSCommandPath`""
  $trigger = New-ScheduledTaskTrigger -Once -At (Get-Date).AddMinutes(1) -RepetitionInterval (New-TimeSpan -Minutes $EveryMinutes)
  Register-ScheduledTask -TaskName 'Kitasku GitHub Sync' -Action $action -Trigger $trigger -Description 'Sinkron proyek kitasku ke GitHub' -Force | Out-Null
  Write-Host "Terpasang: tugas 'Kitasku GitHub Sync' tiap $EveryMinutes menit."
  return
}

if (-not (Test-Path .git)) { throw 'Bukan repositori git.' }
$remote = git remote 2>$null
if (-not $remote) { throw "Belum ada remote GitHub. Jalankan: git remote add origin https://github.com/PEMILIK/REPO.git" }

git pull --rebase --autostash origin main
if ($LASTEXITCODE -ne 0) { throw 'git pull gagal (ada konflik?). Selesaikan manual.' }

git add -A
git diff --cached --quiet
if ($LASTEXITCODE -ne 0) {
  git commit -m ("chore: sync otomatis " + (Get-Date -Format 'yyyy-MM-dd HH:mm'))
}
git push origin main
Write-Host 'Sinkron selesai.'
