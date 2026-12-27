# Regenerate TitipKoding.id Instagram Feed (1080x1350) and Story (1080x1920) PNG posters.
# Edit poster-feed.html or poster-story.html, then run: .\render-posters.ps1

$ErrorActionPreference = 'Stop'
$root = Split-Path -Parent $MyInvocation.MyCommand.Path
$outDir = Join-Path $root 'output'
$tmpDir = Join-Path $env:TEMP 'titipkoding-poster-render'
New-Item -ItemType Directory -Force $outDir, $tmpDir | Out-Null

$chrome = @(
    'C:\Program Files\Google\Chrome\Application\chrome.exe',
    'C:\Program Files (x86)\Microsoft\Edge\Application\msedge.exe',
    'C:\Program Files\Microsoft\Edge\Application\msedge.exe'
) | Where-Object { Test-Path $_ } | Select-Object -First 1

if (-not $chrome) {
    throw 'Chrome atau Edge tidak ditemukan.'
}

$jobs = @(
    @{ Name = 'feed';  Html = 'poster-feed.html';  W = 1080; H = 1350; Out = 'poster-ig-feed.png' },
    @{ Name = 'story'; Html = 'poster-story.html'; W = 1080; H = 1920; Out = 'poster-ig-story.png' }
)

foreach ($job in $jobs) {
    $htmlUri = 'file:///' + ((Join-Path $root $job.Html) -replace '\\', '/')
    $rawPng = Join-Path $tmpDir "$($job.Name)-2x.png"
    $profileDir = Join-Path $tmpDir "profile-$($job.Name)"

    Start-Process -FilePath $chrome -ArgumentList @(
        '--headless=new',
        '--disable-gpu',
        '--no-sandbox',
        '--hide-scrollbars',
        '--force-device-scale-factor=2',
        '--virtual-time-budget=2000',
        "--user-data-dir=$profileDir",
        "--window-size=$($job.W),$($job.H)",
        "--screenshot=$rawPng",
        $htmlUri
    ) -Wait

    $finalPng = Join-Path $outDir $job.Out
    python -c "from PIL import Image; im = Image.open(r'$rawPng'); im.resize(($($job.W), $($job.H)), Image.Resampling.LANCZOS).save(r'$finalPng', optimize=True)"
    Write-Host "Rendered $finalPng ($($job.W)x$($job.H))"
}
