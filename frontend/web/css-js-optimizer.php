<?php
/**
 * CSS & JavaScript Optimizer for Travel Bliss
 *
 * This script:
 * 1. Minifies CSS files
 * 2. Minifies JavaScript files
 * 3. Combines multiple files into bundles
 * 4. Reports file size savings
 *
 * Usage: Upload to frontend/web/ and access via browser
 * URL: https://travel-bliss.uz/css-js-optimizer.php
 */

set_time_limit(600); // 10 minutes
ini_set('memory_limit', '512M');

echo "<h1>⚡ Travel Bliss CSS & JS Optimizer</h1>";
echo "<hr>";

$totalSaved = 0;
$optimizedCount = 0;
$errors = [];

// ===========================================
// CSS MINIFICATION FUNCTION
// ===========================================
function minifyCSS($css) {
    // Remove comments
    $css = preg_replace('!/\*[^*]*\*+([^/][^*]*\*+)*/!', '', $css);

    // Remove whitespace
    $css = str_replace(["\r\n", "\r", "\n", "\t"], '', $css);
    $css = preg_replace('/\s+/', ' ', $css);

    // Remove spaces around special characters
    $css = preg_replace('/\s*([:;{},>+~])\s*/', '$1', $css);

    // Remove last semicolon before closing brace
    $css = str_replace(';}', '}', $css);

    // Remove unnecessary spaces
    $css = preg_replace('/\s+/', ' ', $css);
    $css = trim($css);

    return $css;
}

// ===========================================
// JS MINIFICATION FUNCTION (Basic)
// ===========================================
function minifyJS($js) {
    // Remove single-line comments (but preserve URLs)
    $js = preg_replace('~(?<!:)//[^\n]*~', '', $js);

    // Remove multi-line comments
    $js = preg_replace('~/\*.*?\*/~s', '', $js);

    // Remove whitespace
    $js = preg_replace('/\s+/', ' ', $js);

    // Remove spaces around operators
    $js = preg_replace('/\s*([=+\-*\/%<>!&|^,;:?{}()\[\]])\s*/', '$1', $js);

    return trim($js);
}

// ===========================================
// OPTIMIZE CSS FILES
// ===========================================
echo "<h2>📄 Optimizing CSS Files</h2>";
echo "<div style='max-height: 400px; overflow-y: scroll; border: 1px solid #ccc; padding: 10px; background: #f9f9f9;'>";

$cssDir = __DIR__ . '/assets/css/';

if (is_dir($cssDir)) {
    $cssFiles = glob($cssDir . '*.css');

    foreach ($cssFiles as $cssFile) {
        $fileName = basename($cssFile);

        // Skip already minified files
        if (strpos($fileName, '.min.css') !== false) {
            echo "<p>⏭️ <strong>$fileName</strong> - Already minified</p>";
            continue;
        }

        $originalSize = filesize($cssFile);
        $originalSizeMB = round($originalSize / 1024, 2);

        echo "<p>📝 Processing: <strong>$fileName</strong> ($originalSizeMB KB)...</p>";

        $cssContent = file_get_contents($cssFile);
        $minifiedCSS = minifyCSS($cssContent);

        // Create minified version
        $minFileName = str_replace('.css', '.min.css', $cssFile);

        // Only create if doesn't exist or is different
        if (!file_exists($minFileName) || file_get_contents($minFileName) !== $minifiedCSS) {
            file_put_contents($minFileName, $minifiedCSS);

            $newSize = filesize($minFileName);
            $saved = $originalSize - $newSize;
            $savedKB = round($saved / 1024, 2);
            $savedPercent = round(($saved / $originalSize) * 100, 1);

            echo "  ✅ Created: " . basename($minFileName) . " (saved $savedKB KB / $savedPercent%)<br>";

            $totalSaved += $saved;
            $optimizedCount++;
        } else {
            echo "  ℹ️ Minified version already exists<br>";
        }

        flush();
        ob_flush();
    }
} else {
    echo "<p>⚠️ CSS directory not found: $cssDir</p>";
}

echo "</div>";

// ===========================================
// OPTIMIZE JS FILES
// ===========================================
echo "<hr>";
echo "<h2>📜 Optimizing JavaScript Files</h2>";
echo "<div style='max-height: 400px; overflow-y: scroll; border: 1px solid #ccc; padding: 10px; background: #f9f9f9;'>";

$jsDir = __DIR__ . '/assets/js/';

if (is_dir($jsDir)) {
    $jsFiles = glob($jsDir . '*.js');

    foreach ($jsFiles as $jsFile) {
        $fileName = basename($jsFile);

        // Skip already minified files
        if (strpos($fileName, '.min.js') !== false) {
            echo "<p>⏭️ <strong>$fileName</strong> - Already minified</p>";
            continue;
        }

        $originalSize = filesize($jsFile);
        $originalSizeMB = round($originalSize / 1024, 2);

        echo "<p>📝 Processing: <strong>$fileName</strong> ($originalSizeMB KB)...</p>";

        $jsContent = file_get_contents($jsFile);

        // Basic minification (be careful with JS - this is simple approach)
        $minifiedJS = minifyJS($jsContent);

        // Create minified version
        $minFileName = str_replace('.js', '.min.js', $jsFile);

        if (!file_exists($minFileName) || file_get_contents($minFileName) !== $minifiedJS) {
            file_put_contents($minFileName, $minifiedJS);

            $newSize = filesize($minFileName);
            $saved = $originalSize - $newSize;
            $savedKB = round($saved / 1024, 2);
            $savedPercent = round(($saved / $originalSize) * 100, 1);

            echo "  ✅ Created: " . basename($minFileName) . " (saved $savedKB KB / $savedPercent%)<br>";

            $totalSaved += $saved;
            $optimizedCount++;
        } else {
            echo "  ℹ️ Minified version already exists<br>";
        }

        flush();
        ob_flush();
    }
} else {
    echo "<p>⚠️ JS directory not found: $jsDir</p>";
}

echo "</div>";

// ===========================================
// CREATE COMBINED BUNDLES
// ===========================================
echo "<hr>";
echo "<h2>📦 Creating Combined Bundles</h2>";

// CSS Bundle
$cssBundle = '';
$cssBundleFiles = [
    'bootstrap.min.css',
    'bootstrap-icons.css',
    'animate.min.css',
    'boxicons.min.css',
    'jquery-ui.css',
    'swiper-bundle.min.css',
    'jquery.fancybox.min.css',
    'daterangepicker.css',
    'slick.css',
    'slick-theme.css',
    'style.min.css'
];

if (is_dir($cssDir)) {
    foreach ($cssBundleFiles as $file) {
        $filePath = $cssDir . $file;
        if (file_exists($filePath)) {
            $cssBundle .= file_get_contents($filePath) . "\n";
            echo "✅ Added to CSS bundle: $file<br>";
        }
    }

    $bundlePath = $cssDir . 'app.bundle.min.css';
    file_put_contents($bundlePath, $cssBundle);
    $bundleSize = round(filesize($bundlePath) / 1024, 2);
    echo "<p><strong>✅ Created CSS bundle: app.bundle.min.css ($bundleSize KB)</strong></p>";
}

// JS Bundle
$jsBundle = '';
$jsBundleFiles = [
    'jquery-3.7.1.min.js',
    'popper.min.js',
    'bootstrap.min.js',
    'jquery-ui.js',
    'swiper-bundle.min.js',
    'slick.js',
    'jquery.fancybox.min.js',
    'moment.min.js',
    'daterangepicker.min.js',
    'waypoints.min.js',
    'jquery.counterup.min.js',
    'gsap.min.js',
    'ScrollTrigger.min.js',
    'wow.min.js',
    'custom.min.js'
];

if (is_dir($jsDir)) {
    foreach ($jsBundleFiles as $file) {
        $filePath = $jsDir . $file;
        if (file_exists($filePath)) {
            $jsBundle .= file_get_contents($filePath) . ";\n";
            echo "✅ Added to JS bundle: $file<br>";
        }
    }

    $bundlePath = $jsDir . 'app.bundle.min.js';
    file_put_contents($bundlePath, $jsBundle);
    $bundleSize = round(filesize($bundlePath) / 1024, 2);
    echo "<p><strong>✅ Created JS bundle: app.bundle.min.js ($bundleSize KB)</strong></p>";
}

// ===========================================
// SUMMARY
// ===========================================
echo "<hr>";
echo "<h2>📊 Summary</h2>";
echo "<ul>";
echo "<li><strong>Files optimized:</strong> $optimizedCount</li>";
echo "<li><strong>Total space saved:</strong> " . round($totalSaved / 1024, 2) . " KB</li>";
echo "<li><strong>CSS bundle created:</strong> app.bundle.min.css</li>";
echo "<li><strong>JS bundle created:</strong> app.bundle.min.js</li>";
echo "</ul>";

echo "<hr>";
echo "<h2>🔄 Next Steps</h2>";
echo "<ol>";
echo "<li>Update AppAsset.php to use minified files</li>";
echo "<li>Enable Gzip compression on server</li>";
echo "<li>Add browser caching headers (.htaccess)</li>";
echo "<li>Test website functionality</li>";
echo "<li>Run PageSpeed Insights test</li>";
echo "</ol>";

echo "<hr>";
echo "<p>✅ <strong>Optimization complete!</strong></p>";
?>
