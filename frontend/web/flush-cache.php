<?php
/**
 * Simple cache flush script for Yii2
 * Upload to frontend/web/ and access via browser to clear cache
 */

// Flush runtime cache directory
$cacheDir = __DIR__ . '/../runtime/cache';
if (is_dir($cacheDir)) {
    $files = glob($cacheDir . '/*');
    $count = 0;
    foreach ($files as $file) {
        if (is_file($file)) {
            unlink($file);
            $count++;
        }
    }
    echo "✅ Cache cleared! Deleted $count files from runtime/cache\n";
} else {
    echo "❌ Cache directory not found\n";
}

// Flush assets
$assetsDir = __DIR__ . '/assets';
if (is_dir($assetsDir)) {
    $files = glob($assetsDir . '/*');
    $assetCount = 0;
    foreach ($files as $file) {
        if (is_dir($file) && basename($file) != '.' && basename($file) != '..') {
            // Delete asset subdirectories
            $subfiles = glob($file . '/*');
            foreach ($subfiles as $subfile) {
                if (is_file($subfile)) {
                    unlink($subfile);
                    $assetCount++;
                }
            }
            rmdir($file);
        }
    }
    echo "✅ Assets cleared! Deleted $assetCount asset files\n";
}

echo "\n";
echo "🔄 Please refresh your browser with Ctrl+F5\n";
echo "✅ Hreflang tags should now be visible in page source\n";
?>
