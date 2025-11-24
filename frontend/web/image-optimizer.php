<?php
/**
 * Image Optimizer Script for Travel Bliss
 *
 * This script:
 * 1. Scans uploads/tour directory
 * 2. Creates WebP versions of all images
 * 3. Compresses original images
 * 4. Reports file size savings
 *
 * Usage: Upload to frontend/web/ and access via browser
 * URL: https://travel-bliss.uz/image-optimizer.php
 */

set_time_limit(300); // 5 minutes
ini_set('memory_limit', '256M');

echo "<h1>🖼️ Travel Bliss Image Optimizer</h1>";
echo "<hr>";

// Check if GD library is available
if (!extension_loaded('gd')) {
    die("❌ GD Library not installed. Cannot optimize images.");
}

echo "✅ GD Library detected<br>";
echo "📁 Scanning uploads/tour directory...<br><br>";

$tourDir = __DIR__ . '/uploads/tour/';
$optimizedCount = 0;
$totalSaved = 0;
$errors = [];

if (!is_dir($tourDir)) {
    die("❌ Directory not found: $tourDir");
}

$files = glob($tourDir . '*.{jpg,jpeg,png,JPG,JPEG,PNG}', GLOB_BRACE);
$totalFiles = count($files);

echo "<p><strong>Found $totalFiles images to optimize</strong></p>";
echo "<div style='max-height: 400px; overflow-y: scroll; border: 1px solid #ccc; padding: 10px; background: #f9f9f9;'>";

foreach ($files as $index => $filePath) {
    $fileName = basename($filePath);
    $fileSize = filesize($filePath);
    $fileSizeMB = round($fileSize / 1024 / 1024, 2);

    echo "<p><strong>[$index/$totalFiles]</strong> Processing: $fileName ($fileSizeMB MB)...</p>";

    // Skip if already very small
    if ($fileSize < 100000) { // Less than 100KB
        echo "  ✅ Already optimized (small file)<br>";
        continue;
    }

    // Detect image type
    $imageInfo = getimagesize($filePath);
    if (!$imageInfo) {
        $errors[] = "$fileName - Cannot read image";
        echo "  ❌ Cannot read image<br>";
        continue;
    }

    $imageType = $imageInfo[2];

    // Load image based on type
    try {
        switch ($imageType) {
            case IMAGETYPE_JPEG:
                $image = imagecreatefromjpeg($filePath);
                break;
            case IMAGETYPE_PNG:
                $image = imagecreatefrompng($filePath);
                break;
            default:
                echo "  ⚠️ Unsupported format<br>";
                continue 2;
        }

        if (!$image) {
            echo "  ❌ Failed to load image<br>";
            continue;
        }

        // Create WebP version
        $webpPath = str_replace(['.jpg', '.jpeg', '.png', '.JPG', '.JPEG', '.PNG'], '.webp', $filePath);

        if (!file_exists($webpPath)) {
            if (function_exists('imagewebp')) {
                $webpSuccess = imagewebp($image, $webpPath, 80); // 80% quality

                if ($webpSuccess) {
                    $webpSize = filesize($webpPath);
                    $saved = $fileSize - $webpSize;
                    $savedMB = round($saved / 1024 / 1024, 2);
                    $savedPercent = round(($saved / $fileSize) * 100, 1);

                    echo "  ✅ WebP created: " . basename($webpPath) . " (saved $savedMB MB / $savedPercent%)<br>";
                    $totalSaved += $saved;
                    $optimizedCount++;
                } else {
                    echo "  ⚠️ WebP creation failed<br>";
                }
            } else {
                echo "  ⚠️ WebP not supported on this server<br>";
            }
        } else {
            echo "  ℹ️ WebP already exists<br>";
        }

        // Compress original (only JPEG)
        if ($imageType == IMAGETYPE_JPEG) {
            $backupPath = $filePath . '.backup';

            // Backup original if not already backed up
            if (!file_exists($backupPath)) {
                copy($filePath, $backupPath);
            }

            // Re-save with 85% quality
            imagejpeg($image, $filePath, 85);

            $newSize = filesize($filePath);
            if ($newSize < $fileSize) {
                $saved = $fileSize - $newSize;
                $savedMB = round($saved / 1024 / 1024, 2);
                echo "  ✅ Compressed original: saved $savedMB MB<br>";
                $totalSaved += $saved;
            }
        }

        imagedestroy($image);

        // Progress
        if ($index % 5 == 0) {
            echo "<br>";
            flush();
            ob_flush();
        }

    } catch (Exception $e) {
        $errors[] = "$fileName - " . $e->getMessage();
        echo "  ❌ Error: " . $e->getMessage() . "<br>";
    }
}

echo "</div>";
echo "<hr>";
echo "<h2>📊 Summary</h2>";
echo "<ul>";
echo "<li><strong>Total files processed:</strong> $totalFiles</li>";
echo "<li><strong>Images optimized:</strong> $optimizedCount</li>";
echo "<li><strong>Total space saved:</strong> " . round($totalSaved / 1024 / 1024, 2) . " MB</li>";
echo "<li><strong>Errors:</strong> " . count($errors) . "</li>";
echo "</ul>";

if (!empty($errors)) {
    echo "<h3>⚠️ Errors:</h3>";
    echo "<ul>";
    foreach ($errors as $error) {
        echo "<li>$error</li>";
    }
    echo "</ul>";
}

echo "<hr>";
echo "<p>✅ <strong>Optimization complete!</strong></p>";
echo "<p>ℹ️ Original images are backed up with .backup extension</p>";
echo "<p>🔄 Refresh your website to see improvements</p>";
?>
