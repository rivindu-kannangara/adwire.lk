<?php
// cleanup_images.php
// Delete images older than 4 months from specific folders

// CONFIG: list of folders that store images
$folders = [
    __DIR__ . '/../uploads/temp_uploads/accessory/add_images',
    __DIR__ . '/../uploads/temp_uploads/accessory/thumbnail_image',
    __DIR__ . '/../uploads/temp_uploads/agriculture/add_images',
    __DIR__ . '/../uploads/temp_uploads/agriculture/thumbnail_image',
    __DIR__ . '/../uploads/temp_uploads/education/add_images',
    __DIR__ . '/../uploads/temp_uploads/education/thumbnail_image',
    __DIR__ . '/../uploads/temp_uploads/electric/add_images',
    __DIR__ . '/../uploads/temp_uploads/electric/thumbnail_image',
    __DIR__ . '/../uploads/temp_uploads/entertainment/add_images',
    __DIR__ . '/../uploads/temp_uploads/entertainment/thumbnail_image',
    __DIR__ . '/../uploads/temp_uploads/fashion/add_images',
    __DIR__ . '/../uploads/temp_uploads/fashion/thumbnail_image',
    __DIR__ . '/../uploads/temp_uploads/job/add_images',
    __DIR__ . '/../uploads/temp_uploads/job/thumbnail_image',
    __DIR__ . '/../uploads/temp_uploads/other/add_images',
    __DIR__ . '/../uploads/temp_uploads/other/thumbnail_image',
    __DIR__ . '/../uploads/temp_uploads/pet/add_images',
    __DIR__ . '/../uploads/temp_uploads/pet/thumbnail_image',
    __DIR__ . '/../uploads/temp_uploads/property/add_images',
    __DIR__ . '/../uploads/temp_uploads/property/thumbnail_image',
    __DIR__ . '/../uploads/temp_uploads/service/add_images',
    __DIR__ . '/../uploads/temp_uploads/service/thumbnail_image',
    __DIR__ . '/../uploads/temp_uploads/vehicle/add_images',
    __DIR__ . '/../uploads/temp_uploads/vehicle/thumbnail_image',
    __DIR__ . '/../uploads/temp_uploads/accessory/add_images',
    __DIR__ . '/../uploads/temp_uploads/accessory/thumbnail_image',
    __DIR__ . '/../uploads/temp_uploads/agriculture/add_images',
    __DIR__ . '/../uploads/temp_uploads/agriculture/thumbnail_image',
    __DIR__ . '/../uploads/temp_uploads/education/add_images',
    __DIR__ . '/../uploads/temp_uploads/education/thumbnail_image',
    __DIR__ . '/../uploads/temp_uploads/electric/add_images',
    __DIR__ . '/../uploads/temp_uploads/electric/thumbnail_image',
    __DIR__ . '/../uploads/temp_uploads/entertainment/add_images',
    __DIR__ . '/../uploads/temp_uploads/entertainment/thumbnail_image',
    __DIR__ . '/../uploads/temp_uploads/fashion/add_images',
    __DIR__ . '/../uploads/temp_uploads/fashion/thumbnail_image',
    __DIR__ . '/../uploads/temp_uploads/job/add_images',
    __DIR__ . '/../uploads/temp_uploads/job/thumbnail_image',
    __DIR__ . '/../uploads/temp_uploads/other/add_images',
    __DIR__ . '/../uploads/temp_uploads/other/thumbnail_image',
    __DIR__ . '/../uploads/temp_uploads/pet/add_images',
    __DIR__ . '/../uploads/temp_uploads/pet/thumbnail_image',
    __DIR__ . '/../uploads/temp_uploads/property/add_images',
    __DIR__ . '/../uploads/temp_uploads/property/thumbnail_image',
    __DIR__ . '/../uploads/temp_uploads/service/add_images',
    __DIR__ . '/../uploads/temp_uploads/service/thumbnail_image',
    __DIR__ . '/../uploads/temp_uploads/vehicle/add_images',
    __DIR__ . '/../uploads/temp_uploads/vehicle/thumbnail_image'
    ];

// Age threshold (4 months = ~120 days)
$maxAge = 120 * 24 * 60 * 60; // in seconds

$now = time();
$deleted = [];

foreach ($folders as $folder) {
    if (!is_dir($folder)) {
        continue;
    }

    $files = glob($folder . '/*.{jpg,jpeg,png,gif,webp}', GLOB_BRACE);

    foreach ($files as $file) {
        if (is_file($file)) {
            $fileAge = $now - filemtime($file);
            if ($fileAge > $maxAge) {
                if (unlink($file)) {
                    $deleted[] = $file;
                }
            }
        }
    }
}

// Optional: log deletions
$logFile = __DIR__ . '/cleanup_images.log';
$logData = "[" . date('Y-m-d H:i:s') . "] Deleted " . count($deleted) . " files\n";
if (!empty($deleted)) {
    $logData .= implode("\n", $deleted) . "\n";
}
file_put_contents($logFile, $logData, FILE_APPEND);
