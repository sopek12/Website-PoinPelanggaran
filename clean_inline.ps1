$files = Get-ChildItem -Path "C:\xampp\htdocs\poin_pelanggaran_siswa_xiirpl4\pages" -Filter *.php -Recurse

$modifiedCount = 0

foreach ($file in $files) {
    $content = Get-Content $file.FullName -Raw
    
    # Check if we should modify
    $newContent = $content -replace 'color:\s*(?:#fff|#ffffff|white)\s*;?', ''
    $newContent = $newContent -replace 'color:#fff\s*;?', ''
    $newContent = $newContent -replace 'text-shadow:\s*[^;"]+\s*;?', ''
    $newContent = $newContent -replace 'background:\s*rgba\(0,0,0,0\.3\)\s*!important\s*;?', 'background: var(--surface-border-subtle) !important;'
    $newContent = $newContent -replace 'border:\s*2px\s*dashed\s*#fff\s*;?', 'border: 2px dashed var(--text-main);'
    
    # Just to clean up empty style tags that might occur
    $newContent = $newContent -replace 'style="\s*"', ''
    
    if ($content -cne $newContent) {
        Set-Content -Path $file.FullName -Value $newContent -Encoding UTF8
        $modifiedCount++
        Write-Host "Modified: $($file.Name)"
    }
}

Write-Host "Total files modified: $modifiedCount"
