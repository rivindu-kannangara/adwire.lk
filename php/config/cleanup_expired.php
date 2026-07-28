<?php
date_default_timezone_set('Asia/Colombo');

$logFile = __DIR__ . '/db_cleanup.log';
$debugFile = __DIR__ . '/cleanup_debug.log';

// Debug logging (also echoed for cron output)
function debugLog($message, $file) {
    $timestamped = date('Y-m-d H:i:s') . " - " . $message . PHP_EOL;
    file_put_contents($file, $timestamped, FILE_APPEND);
    echo $timestamped; // print to stdout for cron
}

// Function to delete image files
function deleteImageFiles($imagePaths, $debugFile) {
    $deletedFiles = 0;
    $failedFiles = 0;
    $webRoot = '/home/u371860972/domains/adwire.lk/public_html/php/'; // adjust to your web root

    foreach ($imagePaths as $imagePath) {
        if (empty($imagePath) || $imagePath === 'NULL' || $imagePath === null) continue;

        $images = [];

        // Detect JSON array
        if (is_string($imagePath) && strpos($imagePath, '[') === 0) {
            $decoded = json_decode($imagePath, true);
            if (is_array($decoded)) {
                $images = $decoded;
            } else {
                $images[] = $imagePath;
            }
        } else {
            // Comma-separated list
            $images = explode(',', $imagePath);
        }

        foreach ($images as $image) {
            $image = trim($image, " \t\n\r\0\x0B\"'");
            if (empty($image) || $image === 'NULL') continue;

            // Strip domain if full URL
            $image = preg_replace('#^https?://[^/]+/#', '', $image);

            // Normalize paths relative to web root
            if (strpos($image, '../') === 0) {
                $image = $webRoot . ltrim($image, '../');
            } else {
                $image = $webRoot . ltrim($image, '/');
            }

            if (file_exists($image)) {
                if (@unlink($image)) {
                    $deletedFiles++;
                    debugLog("✅ Deleted file: $image", $debugFile);
                } else {
                    $failedFiles++;
                    debugLog("❌ Failed to delete file (permission issue): $image", $debugFile);
                }
            } else {
                $failedFiles++;
                debugLog("❌ File not found: $image", $debugFile);
            }
        }
    }

    return ['deleted' => $deletedFiles, 'failed' => $failedFiles];
}

debugLog("=== CLEANUP SCRIPT WITH FILE DELETION STARTED ===", $debugFile);

try {
    $db = new PDO(
        'mysql:host=localhost;dbname=u371860972_adwire;charset=utf8mb4', 
        'u371860972_root', 
        'Rivindu20050415Kannangara',
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET time_zone = '+05:30'"
        ]
    );
    debugLog("Database connected successfully", $debugFile);
} catch (Exception $e) {
    debugLog("Database connection failed: " . $e->getMessage(), $debugFile);
    exit("Database connection failed: " . $e->getMessage() . "\n");
}

try {
    $configFile = __DIR__ . '/cleanup_config.json';
    if (!file_exists($configFile)) {
        throw new Exception("Config file not found: " . $configFile);
    }

    $config = json_decode(file_get_contents($configFile), true);
    if ($config === null) {
        throw new Exception("Invalid JSON in config file. JSON Error: " . json_last_error_msg());
    }
    debugLog("Config loaded successfully", $debugFile);

} catch (Exception $e) {
    $errorMsg = date('Y-m-d H:i:s') . " - Config error: " . $e->getMessage();
    debugLog($errorMsg, $debugFile);
    file_put_contents($logFile, $errorMsg . PHP_EOL, FILE_APPEND);
    exit("Error loading config: " . $e->getMessage() . "\n");
}

$log = [];

foreach ($config['tables'] as $table) {
    try {
        debugLog("Processing table: {$table['name']}", $debugFile);

        if (empty($table['name']) || empty($table['expiry_column']) || empty($table['condition'])) {
            throw new Exception("Invalid table configuration for {$table['name']}");
        }

        $batchSize = $table['batch_size'] ?? $config['batch_size'] ?? 1000;
        $totalDeleted = 0;
        $totalArchived = 0;
        $totalFilesDeleted = 0;
        $tableName = $table['name'];
        $expiryColumn = $table['expiry_column'];
        $condition = $table['condition'];

        $imageColumns = $table['image_columns'] ?? [];
        if (empty($imageColumns)) {
            $imageColumns = ['image', 'images', 'photo', 'photos', 'picture', 'pictures', 'thumbnail', 'img'];
        }

        $countSql = "SELECT COUNT(*) FROM `{$tableName}` WHERE `{$expiryColumn}` {$condition}";
        $recordCount = $db->query($countSql)->fetchColumn();
        debugLog("Found $recordCount expired records in $tableName", $debugFile);

        if ($recordCount == 0) {
            debugLog("No expired records found in $tableName, skipping", $debugFile);
            $log[] = [
                'timestamp' => date('Y-m-d H:i:s'),
                'table' => $tableName,
                'rows_deleted' => 0,
                'files_deleted' => 0,
                'status' => 'success',
                'message' => 'No expired records found'
            ];
            continue;
        }

        $imagePaths = [];
        if (!empty($imageColumns)) {
            $validImageColumns = [];
            $existingColumns = $db->query("SHOW COLUMNS FROM `{$tableName}`")->fetchAll(PDO::FETCH_COLUMN);

            foreach ($imageColumns as $imgCol) {
                if (in_array($imgCol, $existingColumns)) {
                    $validImageColumns[] = "`{$imgCol}`";
                }
            }

            if (!empty($validImageColumns)) {
                $imageSelectSql = "SELECT " . implode(', ', $validImageColumns) .
                    " FROM `{$tableName}` WHERE `{$expiryColumn}` {$condition}";

                debugLog("Fetching image paths with: $imageSelectSql", $debugFile);
                $imageResult = $db->query($imageSelectSql);

                while ($row = $imageResult->fetch(PDO::FETCH_ASSOC)) {
                    foreach ($row as $column => $value) {
                        if (!empty($value)) {
                            $imagePaths[] = $value;
                        }
                    }
                }

                debugLog("Found " . count($imagePaths) . " image paths to delete", $debugFile);
            }
        }

        if ($table['archive_first'] ?? false) {
            $archiveTableName = "archived_{$tableName}";

            try {
                $checkArchiveTable = $db->prepare("SHOW TABLES LIKE ?");
                $checkArchiveTable->execute([$archiveTableName]);

                if ($checkArchiveTable->rowCount() == 0) {
                    debugLog("Archive table $archiveTableName doesn't exist, creating it", $debugFile);

                    $createArchiveSql = "CREATE TABLE `{$archiveTableName}` LIKE `{$tableName}`";
                    $db->exec($createArchiveSql);

                    $addColumnSql = "ALTER TABLE `{$archiveTableName}` ADD COLUMN `archived_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP";
                    $db->exec($addColumnSql);

                    debugLog("Archive table $archiveTableName created successfully", $debugFile);
                }

                $archiveSql = "INSERT INTO `{$archiveTableName}` 
                               SELECT *, NOW() as archived_at FROM `{$tableName}` 
                               WHERE `{$expiryColumn}` {$condition}";
                $totalArchived = $db->exec($archiveSql);
                debugLog("Archived $totalArchived records from $tableName", $debugFile);

            } catch (Exception $archiveError) {
                debugLog("Archive failed for $tableName: " . $archiveError->getMessage(), $debugFile);
            }
        }

        if (!empty($imagePaths)) {
            $fileDeleteResult = deleteImageFiles($imagePaths, $debugFile);
            $totalFilesDeleted = $fileDeleteResult['deleted'];
            debugLog("Deleted {$fileDeleteResult['deleted']} files, failed to delete {$fileDeleteResult['failed']} files", $debugFile);
        }

        if ($table['batch_delete'] ?? false) {
            debugLog("Starting batch deletion for $tableName", $debugFile);
            do {
                $sql = "DELETE FROM `{$tableName}` 
                        WHERE `{$expiryColumn}` {$condition} 
                        LIMIT {$batchSize}";
                $stmt = $db->prepare($sql);
                $stmt->execute();
                $affected = $stmt->rowCount();
                $totalDeleted += $affected;

                if ($affected > 0) {
                    sleep(1);
                }
            } while ($affected > 0);
        } else {
            $sql = "DELETE FROM `{$tableName}` 
                    WHERE `{$expiryColumn}` {$condition}";
            $stmt = $db->prepare($sql);
            $stmt->execute();
            $totalDeleted = $stmt->rowCount();
        }

        debugLog("Deleted $totalDeleted database records from $tableName", $debugFile);

        $log[] = [
            'timestamp' => date('Y-m-d H:i:s'),
            'table' => $tableName,
            'rows_deleted' => $totalDeleted,
            'files_deleted' => $totalFilesDeleted,
            'rows_archived' => $totalArchived,
            'expired_found' => $recordCount,
            'status' => 'success'
        ];

    } catch (Exception $e) {
        debugLog("Error with table {$table['name']}: " . $e->getMessage(), $debugFile);

        $log[] = [
            'timestamp' => date('Y-m-d H:i:s'),
            'table' => $table['name'],
            'error' => $e->getMessage(),
            'status' => 'failed'
        ];
    }
}

try {
    file_put_contents(
        $logFile,
        json_encode($log, JSON_PRETTY_PRINT) . PHP_EOL,
        FILE_APPEND
    );
    debugLog("=== CLEANUP SCRIPT COMPLETED ===", $debugFile);
} catch (Exception $e) {
    debugLog("Failed to write log: " . $e->getMessage(), $debugFile);
    exit("Failed to write log: " . $e->getMessage() . "\n");
}

echo "Cleanup completed with file deletion. See log for details.\n";
?>
