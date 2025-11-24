<?php
/**
 * Travel Bliss - Server Backup Creator
 * Bu scriptni serverga yuklab, browser orqali ishga tushiring
 */

set_time_limit(600); // 10 minutes
ini_set('memory_limit', '512M');

echo "<h1>🗜️ Travel Bliss Server Backup</h1>";
echo "<hr>";

$baseDir = __DIR__;
$backupName = 'travel-bliss-backup-' . date('Y-m-d-His') . '.zip';
$backupPath = $baseDir . '/' . $backupName;

echo "<p>📁 Base directory: $baseDir</p>";
echo "<p>📦 Backup file: $backupName</p>";
echo "<hr>";

// Exclude patterns
$excludeDirs = [
    'runtime',
    'web/assets',
    'node_modules',
    '.git',
    'vendor/bin'
];

$excludeFiles = [
    '.gitignore',
    '.htaccess',
    '*.log'
];

echo "<h2>🗂️ Creating ZIP archive...</h2>";
echo "<p>This may take 2-5 minutes...</p>";
flush();

if (class_exists('ZipArchive')) {
    $zip = new ZipArchive();

    if ($zip->open($backupPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === TRUE) {
        echo "<p>✅ ZIP archive created</p>";

        // Add files
        $files = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($baseDir),
            RecursiveIteratorIterator::LEAVES_ONLY
        );

        $count = 0;
        foreach ($files as $file) {
            if (!$file->isDir()) {
                $filePath = $file->getRealPath();
                $relativePath = substr($filePath, strlen($baseDir) + 1);

                // Skip excluded
                $skip = false;
                foreach ($excludeDirs as $excludeDir) {
                    if (strpos($relativePath, $excludeDir) === 0) {
                        $skip = true;
                        break;
                    }
                }

                if (!$skip) {
                    $zip->addFile($filePath, $relativePath);
                    $count++;

                    if ($count % 100 == 0) {
                        echo "<p>📄 Added $count files...</p>";
                        flush();
                    }
                }
            }
        }

        $zip->close();

        $fileSize = filesize($backupPath);
        $fileSizeMB = round($fileSize / 1024 / 1024, 2);

        echo "<hr>";
        echo "<h2>✅ Backup Complete!</h2>";
        echo "<p><strong>File:</strong> $backupName</p>";
        echo "<p><strong>Size:</strong> $fileSizeMB MB</p>";
        echo "<p><strong>Files:</strong> $count</p>";
        echo "<hr>";
        echo "<h3>📥 Download:</h3>";
        echo "<p><a href='/$backupName' style='font-size: 20px; padding: 10px 20px; background: #4CAF50; color: white; text-decoration: none; border-radius: 5px;'>Download Backup ($fileSizeMB MB)</a></p>";
        echo "<p><em>Note: Delete this file after download!</em></p>";

    } else {
        echo "<p>❌ Error: Could not create ZIP file</p>";
    }

} else {
    echo "<p>❌ Error: ZipArchive not available</p>";
    echo "<p>Contact hosting support to enable ZipArchive extension</p>";
}

echo "<hr>";
echo "<h3>🗄️ Database Backup</h3>";
echo "<p>You need to export database separately:</p>";
echo "<ol>";
echo "<li>Go to phpMyAdmin or cPanel</li>";
echo "<li>Select 'travel_bliss' database</li>";
echo "<li>Click 'Export' → 'Quick' → 'Go'</li>";
echo "<li>Download .sql file</li>";
echo "</ol>";
?>
