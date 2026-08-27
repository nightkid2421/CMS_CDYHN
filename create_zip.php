<?php
$zipPath = 'd:/Code PM/CMS_CDYHN/vendor.zip';
$basePath = 'd:/Code PM/CMS_CDYHN/vendor';

$zip = new ZipArchive();
$zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE);

$iterator = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($basePath, RecursiveDirectoryIterator::SKIP_DOTS),
    RecursiveIteratorIterator::SELF_FIRST
);

$count = 0;
foreach ($iterator as $file) {
    $realPath = str_replace('\\', '/', $file->getPathname());
    $relativePath = 'vendor/' . str_replace('\\', '/', substr($file->getPathname(), strlen($basePath) + 1));
    
    if ($file->isDir()) {
        $zip->addEmptyDir($relativePath);
    } else {
        $zip->addFile($realPath, $relativePath);
        $count++;
    }
}

echo "Files added: $count\n";
$zip->close();
echo "Size: " . round(filesize($zipPath) / 1024 / 1024, 1) . " MB\n";
echo "Done!\n";
