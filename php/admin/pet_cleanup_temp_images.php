<?php
// cleanup_temp_images.php

$folders = [
    '../admin/assets/uploads/temp_uploads/pet/thumbnail/',
    '../admin/assets/uploads/temp_uploads/pet/add_images/',
];

// Delete files older than 24 hours (86400 seconds)
$expirationTime = time() - 86400;

foreach ($folders as $folder) {
    foreach (glob($folder . '*') as $file) {
        if (is_file($file) && filemtime($file) < $expirationTime) {
            unlink($file);
        }
    }
}
