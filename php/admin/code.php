<?php
include('sec.php');

/**
 * Handle vehicle addition
 */

// Prohibited text words (Sinhala + English)
$prohibited_words = [
    // English
    'scam', 'fraud', 'illegal', 'weapon', 'drugs', 'porn', 'gambling', 'terror',
    'hate', 'kill', 'suicide', 'bomb', 'murder', 'extremism', 'rape', 'prostitute',
    'sex', 'nude', 'nudity', 'terrorism', 'abuse', 'childporn', 'smuggle',
    'hack', 'malware', 'virus', 'extortion', 'blackmail',

    // Sinhala
    'වංචා', 'ගොල්ලනවා', 'අවංක නොවන', 'නීතිවිරෝධී', 'අවි', 'ඉන්ධන', 'මත්ද්‍රව්‍ය',
    'අසභ්‍ය', 'සූදු', 'භීතිකාව', 'වෛර', 'මරණය', 'ඝාතනය', 'බෝම්බය',
    'අතිරේකවාදය', 'බලතල', 'බලයෙන්', 'බලපීඩනය', 'ධන ප්‍රයෝගය',
    'අසභ්‍යතා', 'නග්න', 'නග්නත්වය', 'අවිවෘත්ත', 'දරුවන්ට අනර්ඝ නොවන',
    'කොරෝනා වංචා', 'අනර්ඝ නොවන', 'තර්ජන'
];

// Prohibited image filename patterns (Sinhala + English)
$prohibited_image_patterns = [
    // English
    '/porn/i', '/nude/i', '/nudity/i', '/sex/i', '/rape/i',
    '/weapon/i', '/gun/i', '/knife/i', '/drugs/i', '/cocaine/i',
    '/heroin/i', '/violence/i', '/murder/i', '/scam/i', '/fraud/i',
    '/illegal/i', '/gambling/i', '/terror/i', '/hate/i', '/kill/i',
    '/suicide/i', '/bomb/i', '/childporn/i', '/abuse/i',

    // Sinhala
    '/වංචා/u', '/නීතිවිරෝධී/u', '/අවි/u', '/මත්ද්‍රව්‍ය/u', '/අසභ්‍ය/u',
    '/සූදු/u', '/වෛර/u', '/මරණය/u', '/ඝාතනය/u', '/බෝම්බය/u',
    '/නග්න/u', '/නග්නත්වය/u', '/බලපීඩනය/u',
    '/අතිරේකවාදය/u', '/තර්ජන/u'
];

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['vehicle_for_sale_ad_category']) && !isset($_POST['vehicleupdateService'])) {

    try {
        
        validate_csrf();
         $text_fields = [
            $_POST['name'] ?? '',
            $_POST['model'] ?? '',
            $_POST['Vehicle_Edition'] ?? '',
            $_POST['product_price'] ?? '',
            $_POST['vehicle_ad_nearest_town'] ?? '',
            $_POST['Address'] ?? '',
            $_POST['engine_capacity'] ?? '',
            $_POST['Mileages'] ?? '',  
            $_POST['colour'] ?? '',
            $_POST['other_detail'] ?? ''
        
        ];

        $found_prohibited_word = '';
        foreach ($text_fields as $field) {
            foreach ($prohibited_words as $badword) {
                if (stripos($field, $badword) !== false) {
                    $found_prohibited_word = $badword;
                    break 2;
                }
            }
        }

        if ($found_prohibited_word) {
            $_SESSION['error'] = "Your ad contains prohibited content ('{$found_prohibited_word}'). Please remove it and try again.";
            header("Location: {$_SERVER['HTTP_REFERER']}");
            exit();
        }
        
        $addcategory = 'vehicle';
        $vehicle_ad_category = isset($_POST['vehicle_ad_category']) ? validate_string($_POST['vehicle_ad_category']) : '';   
        $name = isset($_POST['name']) ? validate_string($_POST['name']): '';
        $model = isset($_POST['model']) ? validate_string($_POST['model']): '';
        $brand = $_POST['brand'] ?? '';
        $other_brand = $_POST['other_brand_vehicle'] ?? '';
        
        // If "Other" is selected, use the manually entered brand name
        if ($brand === 'Other' && !empty($other_brand)) {
            $brand_to_save = trim($other_brand);
        } else {
            $brand_to_save = $brand;
        }
        $Vehicle_Edition = isset($_POST['Vehicle_Edition']) ? validate_string($_POST['Vehicle_Edition']): '';
        $fuel_type = isset($_POST['fuel_type']) ? validate_string($_POST['fuel_type']): '';
        $product_price = isset($_POST['product_price']) ? validate_string($_POST['product_price']): '';
        $distric = isset($_POST['distric']) ? validate_string($_POST['distric']): '';
        $google_map_lat = isset($_POST['google_map_lat']) ? mysqli_real_escape_string($conn, $_POST['google_map_lat']) : NULL;
        $google_map_lng = isset($_POST['google_map_lng']) ? mysqli_real_escape_string($conn, $_POST['google_map_lng']) : NULL;
        $google_map_address = isset($_POST['google_map_address']) ? mysqli_real_escape_string($conn, $_POST['google_map_address']) : NULL;
        $google_map_place_name = isset($_POST['google_map_place_name']) ? mysqli_real_escape_string($conn, $_POST['google_map_place_name']) : NULL;
        $vehicle_ad_nearest_town = isset($_POST['vehicle_ad_nearest_town']) ? validate_string($_POST['vehicle_ad_nearest_town']): '';
        $Address = isset($_POST['Address']) ? validate_string($_POST['Address']): '';
        $manufactured_year = isset($_POST['manufactured_year']) ? validate_int($_POST['manufactured_year']): 0;
        $condition = isset($_POST['condition']) ? validate_string($_POST['condition']): '';
        $engine_capacity = isset($_POST['engine_capacity']) ? validate_string($_POST['engine_capacity']): '';
        $Mileages = isset($_POST['Mileages']) ? validate_string($_POST['Mileages']): '';
        $transmission = isset($_POST['transmission']) ? validate_string($_POST['transmission']): '';
        $colour = isset($_POST['colour']) ? validate_string($_POST['colour']): '';
        $manual_facilities_raw = $_POST['manual_facilities'] ?? ''; 
        $manual_facilities_raw = is_array($manual_facilities_raw) ? implode(',', $manual_facilities_raw) : $manual_facilities_raw;
        $mannual_facilities_last = array_filter(array_map('trim', explode(',', $manual_facilities_raw)));
        $auto_facilities = $_POST['auto_facilities'] ?? [];
        $auto_facilities_last = array_map('trim', $auto_facilities);
        $other_detail = isset($_POST['other_detail']) ? validate_string($_POST['other_detail']): '';
        $other_detail = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $other_detail); 
        $other_detail = mb_convert_encoding($other_detail, "UTF-8", "auto");
        $phones = $_POST['phones'] ?? [];
        $display_hidden = $_POST['display_hidden'] ?? [];
        
        $valid_phones = [];
        $valid_display = [];
        
        foreach ($phones as $index => $phone) {
            $phone = trim($phone);
            if (!empty($phone)) {
                $valid_phones[] = $phone;
                
                // Get display status from hidden inputs
                $display_status = isset($display_hidden[$index]) ? $display_hidden[$index] : '1';
                $valid_display[] = $display_status;
            }
        }
        
        // Convert to comma-separated strings
        $phones_string = implode(',', $valid_phones);
        $display_string = implode(',', $valid_display);
        $selected_duration = isset($_POST['date_of_exp']) ? validate_string($_POST['date_of_exp']) : 'two_month';   
        $pricing = [
            'one_week'   => 400.00,
            'two_week'   => 600.00,
            'one_month'  => 800.00,
            'two_month'  => 1400.00,
        ];
        
        if (!isset($pricing[$selected_duration])) {
            throw new InvalidArgumentException("Invalid duration selected");
        }
        
        $price = $pricing[$selected_duration];
        $daysMap = ['one_week' => 7, 'two_week' => 14, 'one_month' => 30, 'two_month' => 60];
        $expirationDate = date("Y-m-d", strtotime("+" . $daysMap[$selected_duration] . " days"));

        // Process additional images
        $imagePaths = [];
        $hashes = [];
        
        $tempImagesDir = "../admin/assets/uploads/temp_uploads/vehicle/add_images/";
        
        // Process removed images
        $removedImages = $_POST['removed_images'] ?? [];
        $removedImages = array_unique($removedImages);
        $removedHashes = [];
        
        foreach ($removedImages as $removedPath) {
            if (file_exists($removedPath)) {
                $removedHashes[] = md5_file($removedPath);
                unlink($removedPath);
            }
        }
        
        // Include remaining existing images (not removed)
        $existingImages = $_POST['existing_images'] ?? [];
        $existingImages = array_unique($existingImages);
        
        foreach ($existingImages as $path) {
            if (file_exists($path)) {
                $hash = md5_file($path);
                if (!in_array($hash, $removedHashes) && !in_array($hash, $hashes)) {
                    $imagePaths[] = $path;
                    $hashes[] = $hash;
                }
            }
        }
        
        // Handle new uploads (NO size/type/count checks on PHP)
        if (!empty($_FILES['images']['tmp_name'][0])) {
        
            foreach ($_FILES['images']['tmp_name'] as $key => $tmpName) {
        
                if ($_FILES['images']['error'][$key] === UPLOAD_ERR_OK) {
        
                    $hash = md5_file($tmpName);
        
                    // Skip duplicates
                    if (in_array($hash, $hashes)) {
                        continue;
                    }
        
                    // Upload (JS already checks type & size)
                    $uploadedPath = secure_upload(
                        $tmpName,
                        $tempImagesDir
                    );
        
                    if ($uploadedPath) {
        
                        // Resize uploaded image
                        $resizedImageData = resizeImage($uploadedPath);
        
                        if ($resizedImageData !== false) {
                            file_put_contents($uploadedPath, $resizedImageData);
                        }
        
                        $imagePaths[] = $uploadedPath;
                        $hashes[] = $hash;
                    }
                }
            }
        }
        
        // Final clean list
        $imagePaths = array_values(array_unique($imagePaths));
    
    
            // Store in session for payment processing
            $_SESSION['pending_vehicle'] = [
                'vehicle_ad_category' => $vehicle_ad_category,
                'name' => $name,
                'model' => $model,
                'adnamecategory' =>$addcategory,
                'brand' => $brand_to_save,
                'Vehicle_Edition' => $Vehicle_Edition,
                'fuel_type' => $fuel_type,
                'product_price' => $product_price,
                'auto_facilities_last' => $auto_facilities_last,
                'mannual_facilities_last' => $mannual_facilities_last,
                'distric' => $distric,
                'google_map_lat' => $google_map_lat,
                'google_map_lng' => $google_map_lng,
                'google_map_address' => $google_map_address,
                'google_map_place_name' => $google_map_place_name,
                'vehicle_ad_nearest_town' => $vehicle_ad_nearest_town,
                'Address' => $Address,
                'manufactured_year' => $manufactured_year,
                'condition' => $condition,
                'engine_capacity' => $engine_capacity,
                'Mileages' => $Mileages,
                'transmission' => $transmission,
                'colour' => $colour,
                'other_detail' => $other_detail,
                'images' => $imagePaths,
                'publisher_id' => $publisher_id,
                'expirationDate' => $expirationDate,
                'price' => $price,
                'phones' => $phones_string,          
                'phone_display' => $display_string, 
                'subaddcategory' => 'Vehicle For Sale Ad'
            ];

            
    
              // Count the number of ads published by this publisher
            $query = "SELECT COUNT(*) as total FROM vehicle WHERE publisher_id = ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("i", $publisher_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();
            $adcount = $row['total'];
            
            // Decide whether to redirect to payment or success page
            if ($adcount >= 40) {
                header("Location: payment.php?addcategory=" . urlencode($addcategory));
        
            } else {
                header("Location: vehicle_payment_success.php?status=success");
            }
            exit();

            // Generate unique processing ID
        $processingId = 'proc_' . uniqid() . '_' . time();
        
        // Store processing info
        $_SESSION['processing'][$processingId] = [
            'status' => 'processing',
            'adcount' => $adcount,
            'redirect_to' => ($adcount >= 40) ? 'payment.php' : 'vehicle_payment_success.php',
            'addcategory' => $addcategory,
            'created_at' => time(),
            'expires_at' => time() + 300 // 5 minutes
        ];
        
        // Determine redirect URL
        $redirectUrl = ($adcount >= 40) 
            ? "payment.php?addcategory=" . urlencode($addcategory) . "&processing_id=" . $processingId
            : "vehicle_payment_success.php?status=success&processing_id=" . $processingId;
        
        // For AJAX requests, return JSON
        if ($isAjax) {
            header('Content-Type: application/json');
            echo json_encode([
                'status' => 'success',
                'message' => 'Ad submitted successfully',
                'redirect' => $redirectUrl,
                'processing_id' => $processingId,
                'requires_payment' => ($adcount >= 40)
            ]);
            exit();
        } else {
            // Traditional form submission
            header("Location: " . $redirectUrl);
            exit();
        }
    
        } catch (Exception $e) {
    $_SESSION['error'] = $e->getMessage();

    $_SESSION['old_input'] = $_POST;

    // Redirect back to the form page
    header("Location: " . $_SERVER['HTTP_REFERER']); // or manually to the form page
    exit();
}
}
/**
 * Handle vehicle update
 */


if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['vehicleupdateService'])) {
    try {
        $text_fields = [
            $_POST['name'] ?? '',
            $_POST['model'] ?? '',
            $_POST['Vehicle_Edition'] ?? '',
            $_POST['product_price'] ?? '',
            $_POST['vehicle_ad_nearest_town'] ?? '',
            $_POST['Address'] ?? '',
            $_POST['engine_capasity'] ?? '',
            $_POST['Mileages'] ?? '',  
            $_POST['colour'] ?? '',
            $_POST['other_detail'] ?? ''
        
        ];

        $found_prohibited_word = '';
        foreach ($text_fields as $field) {
            foreach ($prohibited_words as $badword) {
                if (stripos($field, $badword) !== false) {
                    $found_prohibited_word = $badword;
                    break 2;
                }
            }
        }

        if ($found_prohibited_word) {
            $_SESSION['error'] = "Your ad contains prohibited content ('{$found_prohibited_word}'). Please remove it and try again.";
            header("Location: {$_SERVER['HTTP_REFERER']}");
            exit();
        }
        
        $conn->begin_transaction();
        $serviceId = isset($_POST['vehicle_ad_id']) ? validate_int($_POST['vehicle_ad_id']) : 0;
        $vehicle_ad_category = isset($_POST['vehicle_ad_category']) ? validate_string($_POST['vehicle_ad_category']) : '';
        $name = isset($_POST['name']) ? validate_string($_POST['name']) : '';
        $model = isset($_POST['model']) ? validate_string($_POST['model']) : '';
        $brand = $_POST['brand'] ?? '';
        $other_brand = $_POST['other_brand'] ?? '';
        
        // If "Other" is selected, use the manually entered brand name
        if ($brand === 'Other' && !empty($other_brand)) {
            $brand_to_save = trim($other_brand);
        } else {
            $brand_to_save = $brand;
        }
        $Vehicle_Edition = isset($_POST['Vehicle_Edition']) ? validate_string($_POST['Vehicle_Edition']) : '';
        $Fuel_Type = isset($_POST['Fuel_Type']) ? validate_string($_POST['Fuel_Type']) : '';
        $product_price = isset($_POST['product_price']) ? validate_string($_POST['product_price']) : '';
        $distric = isset($_POST['distric']) ? validate_string($_POST['distric']) : '';
        $google_map_lat = isset($_POST['google_map_lat']) ? mysqli_real_escape_string($conn, $_POST['google_map_lat']) : NULL;
        $google_map_lng = isset($_POST['google_map_lng']) ? mysqli_real_escape_string($conn, $_POST['google_map_lng']) : NULL;
        $google_map_address = isset($_POST['google_map_address']) ? mysqli_real_escape_string($conn, $_POST['google_map_address']) : NULL;
        $google_map_place_name = isset($_POST['google_map_place_name']) ? mysqli_real_escape_string($conn, $_POST['google_map_place_name']) : NULL;
        $vehicle_ad_nearest_town = isset($_POST['vehicle_ad_nearest_town']) ? validate_string($_POST['vehicle_ad_nearest_town']) : '';
        $Address = isset($_POST['Address']) ? validate_string($_POST['Address']) : '';
        $manufactured_year = isset($_POST['manufactured_year']) ? validate_string($_POST['manufactured_year']) : '';
        $condition = isset($_POST['condition']) ? validate_string($_POST['condition']) : '';
        $engine_capacity = isset($_POST['engine_capasity']) ? validate_string($_POST['engine_capasity']) : '';
        $Mileages = isset($_POST['Mileages']) ? validate_string($_POST['Mileages']) : '';
        $transmission = isset($_POST['transmission']) ? validate_string($_POST['transmission']) : '';
        $colour = isset($_POST['colour']) ? validate_string($_POST['colour']) : '';
        $status = isset($_POST['status']) ? '1' : '0';

        $phones = $_POST['phones'] ?? [];
        $display_hidden = $_POST['display_hidden'] ?? [];
        
        $valid_phones = [];
        $valid_display = [];
        
        foreach ($phones as $index => $phone) {
            $phone = trim($phone);
            if (!empty($phone)) {
                $valid_phones[] = $phone;
                
                // Get display status from hidden inputs
                $display_status = isset($display_hidden[$index]) ? $display_hidden[$index] : '1';
                $valid_display[] = $display_status;
            }
        }
        
        // Convert to comma-separated strings
        $phones_string = implode(',', $valid_phones);
        $display_string = implode(',', $valid_display);

        $manual_facilities_raw = $_POST['manual_facilities'] ?? ($_POST['mannual_facilities'] ?? ''); // tolerate both keys
        if (is_array($manual_facilities_raw)) {
            $manual_arr = $manual_facilities_raw;
        } else {
            $manual_arr = array_filter(array_map('trim', explode(',', (string)$manual_facilities_raw)));
        }
        $mannual_facilities_last_inserting = implode(',', array_filter(array_map('trim', (array)$manual_arr)));

        $auto_facilities = $_POST['auto_facilities'] ?? [];
        if (is_string($auto_facilities)) {
            $auto_facilities = array_filter(array_map('trim', explode(',', $auto_facilities)));
        } else {
            $auto_facilities = array_map('trim', (array)$auto_facilities);
        }
        $auto_facilities_last_inserting = implode(',', array_filter($auto_facilities));

        $other_detail = isset($_POST['other_detail']) ? validate_string($_POST['other_detail'], 1000) : '';
        $other_detail = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $other_detail);
        $other_detail = mb_convert_encoding($other_detail, "UTF-8", "auto");

        // Fetch existing images from database
        $existingImageArray = [];
        $stmtFetch = $conn->prepare("SELECT vehicle_ad_images FROM vehicle WHERE vehicle_ad_id = ?");
        $stmtFetch->bind_param("i", $serviceId);
        $stmtFetch->execute();
        $result = $stmtFetch->get_result();
        if ($row = $result->fetch_assoc()) {
            $existingImageArray = !empty($row['vehicle_ad_images']) ? explode(',', $row['vehicle_ad_images']) : [];
        }
        $stmtFetch->close();
        
        // Handle Additional Images
        $removedImages = json_decode($_POST['removedImages'] ?? '[]', true);
        $removedImages = is_array($removedImages) ? $removedImages : [];
        
        foreach ($removedImages as $removedImg) {
            $fullPath = "../admin/" . ltrim($removedImg, '/');
            if (file_exists($fullPath)) @unlink($fullPath);
        }
        
        $remainingImages = array_diff($existingImageArray, $removedImages);
        $uploadedImages = [];
        
        if (!empty($_FILES['fileImg']['tmp_name'][0])) {
            $allowedMime = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png'];
            $uploadDir = "../admin/assets/uploads/vehicle/add_images/";
            $watermarkPath = 'watermark.png'; 
        
            foreach ($_FILES['fileImg']['tmp_name'] as $i => $tmpPath) {
                if (!empty($tmpPath)) {
                    // Upload image
                    $path = secure_upload_update($tmpPath, $uploadDir, $allowedMime);
                   
                    // Resize image and get image data
                    $resizedImageData = resizeImage($path, 800, 75);
                    
                    // Save the resized image back to the same path
                    file_put_contents($path, $resizedImageData);
                   
                    // Add watermark after resizing
                    add_image_watermark($path, $watermarkPath);
                    $uploadedImages[] = str_replace("../admin/", "../admin/", $path);
                }
            }
        }
        
        $finalImages = array_merge($remainingImages, $uploadedImages);
        $finalImagesString = implode(',', $finalImages);
        // =====================
        // Update vehicle table
        // =====================
        $stmt1 = $conn->prepare("UPDATE vehicle SET 
            vehicle_ad_category=?, name=?, model=?, Fuel_Type=?, Vehicle_Edition=?, district=?, google_map_lat=?, google_map_lng=?, google_map_address=?, google_map_place_name=?, vehicle_ad_brand=?, price=?, vehicle_ad_nearest_town=?, vehicle_ad_address=?,
            vehicle_ad_manufactured_year=?, vehicle_ad_condition=?, vehicle_ad_engine_capasity=?, vehicle_ad_milages=?, vehicle_ad_transmission=?,
            vehicle_ad_color=?, status=?, vehicle_ad_other_detail=?, mannual_facilities=?, auto_facilities=?, vehicle_ad_images=? WHERE vehicle_ad_id=?");

        $stmt1->bind_param("sssssssssssssssssssssssssi", 
            $vehicle_ad_category, $name, $model, $Fuel_Type, $Vehicle_Edition, $distric, $google_map_lat, $google_map_lng, $google_map_address, $google_map_place_name, $brand_to_save, $product_price,
            $vehicle_ad_nearest_town, $Address, $manufactured_year, $condition, $engine_capacity,
            $Mileages, $transmission, $colour, $status, $other_detail, $mannual_facilities_last_inserting, $auto_facilities_last_inserting, $finalImagesString, $serviceId
        );
        $stmt1->execute();
        $stmt1->close();

        $stmt2 = $conn->prepare("UPDATE addpublisher SET phones = ?, phone_display = ? WHERE publisher_id = ?");

        $stmt2->bind_param("ssi", $phones_string, $display_string, $publisher_id);
        $stmt2->execute();
        $stmt2->close();
        
        // Generate slug
        $slug = generateSlug($name, $distric);
        $slug = makeUniqueSlug($slug, $conn);

        
        $stmt3 = $conn->prepare("UPDATE allads SET slug = ? WHERE each_category_id = ? AND category_code = 'vehicle'");
        
        $stmt3->bind_param("si", $slug, $serviceId);
        $stmt3->execute();
        $stmt3->close();

        $conn->commit();
        
        redirect($admin_panel_url, "Vehicle Ad Updated Successfully.");
    }catch (Exception $e) {
        $_SESSION['error'] = $e->getMessage();
        $_SESSION['old_input'] = $_POST;
        header("Location: " . $_SERVER['HTTP_REFERER']);
        exit();
    }
}

//spare part addition

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['vehicle_sparepart_ad_category']) && !isset($_POST['vehiclespareupdateService'])) {

    try {
        
        validate_csrf();
         $text_fields = [
            $_POST['name'] ?? '',
            $_POST['Part_or_Accessory_Type'] ?? '',
            $_POST['brand'] ?? '',
            $_POST['product_price'] ?? '',
            $_POST['vehicle_ad_nearest_town'] ?? '',
            $_POST['Address'] ?? '',
            $_POST['condition'] ?? '',
            $_POST['other_detail'] ?? ''
        
        ];

        $found_prohibited_word = '';
        foreach ($text_fields as $field) {
            foreach ($prohibited_words as $badword) {
                if (stripos($field, $badword) !== false) {
                    $found_prohibited_word = $badword;
                    break 2;
                }
            }
        }

        if ($found_prohibited_word) {
            $_SESSION['error'] = "Your ad contains prohibited content ('{$found_prohibited_word}'). Please remove it and try again.";
            header("Location: {$_SERVER['HTTP_REFERER']}");
            exit();
        }
        
        $addcategory = 'vehicle';
        $name = isset($_POST['name']) ? validate_string($_POST['name']): '';
        $part_or_accessory_type = isset($_POST['part_or_accessory_type']) ? validate_string($_POST['part_or_accessory_type']): '';
        $brand = isset($_POST['brand']) ? validate_string($_POST['brand']): '';
        $product_price = isset($_POST['product_price']) ? validate_string($_POST['product_price']): '';
        $distric = isset($_POST['distric']) ? validate_string($_POST['distric']): '';
        $google_map_lat = isset($_POST['google_map_lat']) ? mysqli_real_escape_string($conn, $_POST['google_map_lat']) : NULL;
        $google_map_lng = isset($_POST['google_map_lng']) ? mysqli_real_escape_string($conn, $_POST['google_map_lng']) : NULL;
        $google_map_address = isset($_POST['google_map_address']) ? mysqli_real_escape_string($conn, $_POST['google_map_address']) : NULL;
        $google_map_place_name = isset($_POST['google_map_place_name']) ? mysqli_real_escape_string($conn, $_POST['google_map_place_name']) : NULL;
        $vehicle_ad_nearest_town = isset($_POST['vehicle_ad_nearest_town']) ? validate_string($_POST['vehicle_ad_nearest_town']): '';
        $Address = isset($_POST['Address']) ? validate_string($_POST['Address']): '';
        $condition = isset($_POST['condition']) ? validate_string($_POST['condition']): '';
        $other_detail = isset($_POST['other_detail']) ? validate_string($_POST['other_detail']): '';
        $other_detail = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $other_detail); 
        $other_detail = mb_convert_encoding($other_detail, "UTF-8", "auto");
        $phones = $_POST['phones'] ?? [];
        $display_hidden = $_POST['display_hidden'] ?? [];
        
        $valid_phones = [];
        $valid_display = [];
        
        foreach ($phones as $index => $phone) {
            $phone = trim($phone);
            if (!empty($phone)) {
                $valid_phones[] = $phone;
                
                // Get display status from hidden inputs
                $display_status = isset($display_hidden[$index]) ? $display_hidden[$index] : '1';
                $valid_display[] = $display_status;
            }
        }
        
        // Convert to comma-separated strings
        $phones_string = implode(',', $valid_phones);
        $display_string = implode(',', $valid_display);
        $selected_duration = isset($_POST['date_of_exp']) ? validate_string($_POST['date_of_exp']) : 'two_month';   
        $pricing = [
            'one_week'   => 400.00,
            'two_week'   => 600.00,
            'one_month'  => 800.00,
            'two_month'  => 1400.00,
        ];
        
        if (!isset($pricing[$selected_duration])) {
            throw new InvalidArgumentException("Invalid duration selected");
        }
        
        $price = $pricing[$selected_duration];
        $daysMap = ['one_week' => 7, 'two_week' => 14, 'one_month' => 30, 'two_month' => 60];
        $expirationDate = date("Y-m-d", strtotime("+" . $daysMap[$selected_duration] . " days"));

        $imagePaths = [];
        $hashes = [];
        
        $tempImagesDir = "../admin/assets/uploads/temp_uploads/vehicle/add_images/";
        
        // Process removed images
        $removedImages = $_POST['removed_images'] ?? [];
        $removedImages = array_unique($removedImages);
        $removedHashes = [];
        
        foreach ($removedImages as $removedPath) {
            if (file_exists($removedPath)) {
                $removedHashes[] = md5_file($removedPath);
                unlink($removedPath);
            }
        }
        
        // Include remaining existing images (not removed)
        $existingImages = $_POST['existing_images'] ?? [];
        $existingImages = array_unique($existingImages);
        
        foreach ($existingImages as $path) {
            if (file_exists($path)) {
                $hash = md5_file($path);
                if (!in_array($hash, $removedHashes) && !in_array($hash, $hashes)) {
                    $imagePaths[] = $path;
                    $hashes[] = $hash;
                }
            }
        }
        
        // Handle new uploads (NO size/type/count checks on PHP)
        if (!empty($_FILES['images']['tmp_name'][0])) {
        
            foreach ($_FILES['images']['tmp_name'] as $key => $tmpName) {
        
                if ($_FILES['images']['error'][$key] === UPLOAD_ERR_OK) {
        
                    $hash = md5_file($tmpName);
        
                    // Skip duplicates
                    if (in_array($hash, $hashes)) {
                        continue;
                    }
        
                    // Upload (JS already checks type & size)
                    $uploadedPath = secure_upload(
                        $tmpName,
                        $tempImagesDir
                    );
        
                    if ($uploadedPath) {
        
                        // Resize uploaded image
                        $resizedImageData = resizeImage($uploadedPath);
        
                        if ($resizedImageData !== false) {
                            file_put_contents($uploadedPath, $resizedImageData);
                        }
        
                        $imagePaths[] = $uploadedPath;
                        $hashes[] = $hash;
                    }
                }
            }
        }
        
        // Final clean list
        $imagePaths = array_values(array_unique($imagePaths));
    
            // Store in session for payment processing
            $_SESSION['pending_vehicle'] = [
                'name' => $name,
                'part_or_accessory_type' => $part_or_accessory_type,
                'adnamecategory' =>$addcategory,
                'brand' => $brand,
                'product_price' => $product_price,
                'distric' => $distric,
                'google_map_lat' => $google_map_lat,
                'google_map_lng' => $google_map_lng,
                'google_map_address' => $google_map_address,
                'google_map_place_name' => $google_map_place_name,
                'vehicle_ad_nearest_town' => $vehicle_ad_nearest_town,
                'Address' => $Address,
                'condition' => $condition,
                'other_detail' => $other_detail,
                'images' => $imagePaths,
                'publisher_id' => $publisher_id,
                'expirationDate' => $expirationDate,
                'price' => $price,
                'phones' => $phones_string,          
                'phone_display' => $display_string, 
                'subaddcategory' => 'Vehicle Spare Part Ad'
            ];
    
              // Count the number of ads published by this publisher
            $query = "SELECT COUNT(*) as total FROM vehicle WHERE publisher_id = ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("i", $publisher_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();
            $adcount = $row['total'];
            
            // Decide whether to redirect to payment or success page
            if ($adcount >= 10) {
                header("Location: payment.php?addcategory=" . urlencode($addcategory));
        
            } else {
                header("Location: vehicle_spare_part_payment_success.php?status=success");
            }
            exit();

    $processingId = 'proc_' . uniqid() . '_' . time();
    
    // Store processing info
    $_SESSION['processing'][$processingId] = [
        'status' => 'processing',
        'adcount' => $adcount,
        'redirect_to' => ($adcount >= 10) ? 'payment.php' : 'vehicle_spare_part_payment_success.php',
        'addcategory' => $addcategory,
        'created_at' => time(),
        'expires_at' => time() + 300 // 5 minutes
    ];
    
    // Determine redirect URL
    $redirectUrl = ($adcount >= 10) 
        ? "payment.php?addcategory=" . urlencode($addcategory) . "&processing_id=" . $processingId
        : "vehicle_spare_part_payment_success.php?status=success&processing_id=" . $processingId;
    
    // For AJAX requests, return JSON
    if ($isAjax) {
        header('Content-Type: application/json');
        echo json_encode([
            'status' => 'success',
            'message' => 'Ad submitted successfully',
            'redirect' => $redirectUrl,
            'processing_id' => $processingId,
            'requires_payment' => ($adcount >= 10)
        ]);
        exit();
    } else {
        // Traditional form submission
        header("Location: " . $redirectUrl);
        exit();
    }
    
        } catch (Exception $e) {
    $_SESSION['error'] = $e->getMessage();

    $_SESSION['old_input'] = $_POST;

    // Redirect back to the form page
    header("Location: " . $_SERVER['HTTP_REFERER']); // or manually to the form page
    exit();
}
}


if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['vehiclespareupdateService'])) {
    try {
        $text_fields = [
            $_POST['name'] ?? '',
            $_POST['Part_or_Accessory_Type'] ?? '',
            $_POST['brand'] ?? '',
            $_POST['product_price'] ?? '',
            $_POST['vehicle_sparepart_ad_nearest_town'] ?? '',
            $_POST['Address'] ?? '',
            $_POST['condition'] ?? '',
            $_POST['colour'] ?? '',
            $_POST['other_detail'] ?? ''
        ];

        $found_prohibited_word = '';
        foreach ($text_fields as $field) {
            foreach ($prohibited_words as $badword) {
                if (stripos($field, $badword) !== false) {
                    $found_prohibited_word = $badword;
                    break 2;
                }
            }
        }

        if ($found_prohibited_word) {
            $_SESSION['error'] = "Your ad contains prohibited content ('{$found_prohibited_word}'). Please remove it and try again.";
            header("Location: {$_SERVER['HTTP_REFERER']}");
            exit();
        }
        
        $conn->begin_transaction();
        $serviceId = isset($_POST['vehicle_ad_id']) ? validate_int($_POST['vehicle_ad_id']) : 0;
        $name = isset($_POST['name']) ? validate_string($_POST['name']) : '';
        $part_or_accessory_type = isset($_POST['part_or_accessory_type']) ? validate_string($_POST['part_or_accessory_type']) : '';
        $brand = isset($_POST['brand']) ? validate_string($_POST['brand']) : '';
        $product_price = isset($_POST['product_price']) ? validate_string($_POST['product_price']) : '';
        $distric = isset($_POST['distric']) ? validate_string($_POST['distric']) : '';
        $google_map_lat = isset($_POST['google_map_lat']) ? mysqli_real_escape_string($conn, $_POST['google_map_lat']) : NULL;
        $google_map_lng = isset($_POST['google_map_lng']) ? mysqli_real_escape_string($conn, $_POST['google_map_lng']) : NULL;
        $google_map_address = isset($_POST['google_map_address']) ? mysqli_real_escape_string($conn, $_POST['google_map_address']) : NULL;
        $google_map_place_name = isset($_POST['google_map_place_name']) ? mysqli_real_escape_string($conn, $_POST['google_map_place_name']) : NULL;        $vehicle_sparepart_ad_nearest_town = isset($_POST['vehicle_sparepart_ad_nearest_town']) ? validate_string($_POST['vehicle_sparepart_ad_nearest_town']) : '';
        $Address = isset($_POST['Address']) ? validate_string($_POST['Address']) : '';
        $condition = isset($_POST['condition']) ? validate_string($_POST['condition']) : '';
        $status = isset($_POST['status']) ? '1' : '0';
        $phones = $_POST['phones'] ?? [];
        $display_hidden = $_POST['display_hidden'] ?? [];
        
        $valid_phones = [];
        $valid_display = [];
        
        foreach ($phones as $index => $phone) {
            $phone = trim($phone);
            if (!empty($phone)) {
                $valid_phones[] = $phone;
                
                // Get display status from hidden inputs
                $display_status = isset($display_hidden[$index]) ? $display_hidden[$index] : '1';
                $valid_display[] = $display_status;
            }
        }
        
        // Convert to comma-separated strings
        $phones_string = implode(',', $valid_phones);
        $display_string = implode(',', $valid_display);
        $vehicle_ad_nearest_town = isset($_POST['vehicle_ad_nearest_town']) ? validate_string($_POST['vehicle_ad_nearest_town']) : '';
        $other_detail = isset($_POST['other_detail']) ? validate_string($_POST['other_detail'], 1000) : '';
        $other_detail = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $other_detail);
        $other_detail = mb_convert_encoding($other_detail, "UTF-8", "auto");

        // Fetch existing images from database
        $existingImageArray = [];
        $stmtFetch = $conn->prepare("SELECT vehicle_ad_images FROM vehicle WHERE vehicle_ad_id = ?");
        $stmtFetch->bind_param("i", $serviceId);
        $stmtFetch->execute();
        $result = $stmtFetch->get_result();
        if ($row = $result->fetch_assoc()) {
            $existingImageArray = !empty($row['vehicle_ad_images']) ? explode(',', $row['vehicle_ad_images']) : [];
        }
        $stmtFetch->close();
        
        // Handle Additional Images
        $removedImages = json_decode($_POST['removedImages'] ?? '[]', true);
        $removedImages = is_array($removedImages) ? $removedImages : [];
        
        foreach ($removedImages as $removedImg) {
            $fullPath = "../admin/" . ltrim($removedImg, '/');
            if (file_exists($fullPath)) @unlink($fullPath);
        }
        
        $remainingImages = array_diff($existingImageArray, $removedImages);
        $uploadedImages = [];
        
        if (!empty($_FILES['fileImg']['tmp_name'][0])) {
            $allowedMime = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png'];
            $uploadDir = "../admin/assets/uploads/vehicle/add_images/";
            $watermarkPath = 'watermark.png'; 
        
            foreach ($_FILES['fileImg']['tmp_name'] as $i => $tmpPath) {
                if (!empty($tmpPath)) {
                    // Upload image
                    $path = secure_upload_update($tmpPath, $uploadDir, $allowedMime);
                   
                    // Resize image and get image data
                    $resizedImageData = resizeImage($path, 800, 75);
                    
                    // Save the resized image back to the same path
                    file_put_contents($path, $resizedImageData);
                   
                    // Add watermark after resizing
                    add_image_watermark($path, $watermarkPath);
                    $uploadedImages[] = str_replace("../admin/", "../admin/", $path);
                }
            }
        }
        
        $finalImages = array_merge($remainingImages, $uploadedImages);
        $finalImagesString = implode(',', $finalImages);

        // =====================
        // Update vehicle table
        // =====================
        $stmt1 = $conn->prepare("UPDATE vehicle SET 
            name=?, Part_or_Accessory_Type=?, district=?, google_map_lat=?, google_map_lng=?, google_map_address=?, google_map_place_name=?, vehicle_ad_brand=?, price=?, vehicle_ad_nearest_town=?, vehicle_ad_address=?,
            vehicle_ad_condition=?, status=?, vehicle_ad_other_detail=?, vehicle_ad_images=? WHERE vehicle_ad_id=?");

        $stmt1->bind_param("sssssssssssssssi", 
            $name, $part_or_accessory_type, $distric, $google_map_lat, $google_map_lng, $google_map_address, $google_map_place_name, $brand, $product_price,
            $vehicle_ad_nearest_town, $Address, $condition,
            $status, $other_detail, $finalImagesString, $serviceId
        );
        $stmt1->execute();
        $stmt1->close();

        $stmt2 = $conn->prepare("UPDATE addpublisher SET phones = ?, phone_display = ? WHERE publisher_id = ?");

        $stmt2->bind_param("ssi", $phones_string, $display_string, $publisher_id);
        $stmt2->execute();
        $stmt2->close();

        // Generate slug
        $slug = generateSlug($name, $distric);
        $slug = makeUniqueSlug($slug, $conn);

        
        $stmt3 = $conn->prepare("UPDATE allads SET slug = ? WHERE each_category_id = ? AND category_code = 'vehicle'");
        
        $stmt3->bind_param("si", $slug, $serviceId);
        $stmt3->execute();
        $stmt3->close();

        $conn->commit();
        redirect($admin_panel_url, "Vehicle Spare Part Ad Updated Successfully.");
    } catch (Exception $e) {
        $_SESSION['error'] = $e->getMessage();
        $_SESSION['old_input'] = $_POST;
        header("Location: " . $_SERVER['HTTP_REFERER']);
        exit();
    }
}

//vehicle rental addition

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['vehicle_rent_ad']) && !isset($_POST['vehiclerentupdate'])) {

    try {
        
        validate_csrf();
         $text_fields = [
            $_POST['name'] ?? '',
            $_POST['brand'] ?? '',
            $_POST['Address'] ?? '',
            $_POST['manufactured_year'] ?? '',
            $_POST['other_detail'] ?? ''
        
        ];

        $found_prohibited_word = '';
        foreach ($text_fields as $field) {
            foreach ($prohibited_words as $badword) {
                if (stripos($field, $badword) !== false) {
                    $found_prohibited_word = $badword;
                    break 2;
                }
            }
        }

        if ($found_prohibited_word) {
            $_SESSION['error'] = "Your ad contains prohibited content ('{$found_prohibited_word}'). Please remove it and try again.";
            header("Location: {$_SERVER['HTTP_REFERER']}");
            exit();
        }
        
        $addcategory = 'vehicle';
        $name = isset($_POST['name']) ? validate_string($_POST['name']): '';
        $vehicle_ad_category = isset($_POST['vehicle_ad_category']) ? validate_string($_POST['vehicle_ad_category']): '';
        $price_list = isset($_POST['price_list']) ? validate_string($_POST['price_list']): '';
        $price_list = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $price_list); 
        $price_list = mb_convert_encoding($price_list, "UTF-8", "auto");
        $brand = $_POST['brand'] ?? '';
        $other_brand = $_POST['other_brand'] ?? '';
        
        // If "Other" is selected, use the manually entered brand name
        if ($brand === 'Other' && !empty($other_brand)) {
            $brand_to_save = trim($other_brand);
        } else {
            $brand_to_save = $brand;
        }
        $model = isset($_POST['model']) ? validate_string($_POST['model']): '';
        $edition = isset($_POST['edition']) ? validate_string($_POST['edition']): '';
        $seating_capacity = isset($_POST['seating_capacity']) ? validate_string($_POST['seating_capacity']): '';
        $transmission = isset($_POST['transmission']) ? validate_string($_POST['transmission']): '';
        $fuel_type = isset($_POST['fuel_type']) ? validate_string($_POST['fuel_type']): '';
        $distric = isset($_POST['distric']) ? validate_string($_POST['distric']): '';
        $google_map_lat = isset($_POST['google_map_lat']) ? mysqli_real_escape_string($conn, $_POST['google_map_lat']) : NULL;
        $google_map_lng = isset($_POST['google_map_lng']) ? mysqli_real_escape_string($conn, $_POST['google_map_lng']) : NULL;
        $google_map_address = isset($_POST['google_map_address']) ? mysqli_real_escape_string($conn, $_POST['google_map_address']) : NULL;
        $google_map_place_name = isset($_POST['google_map_place_name']) ? mysqli_real_escape_string($conn, $_POST['google_map_place_name']) : NULL;
        $vehicle_rent_ad_nearest_town = isset($_POST['vehicle_rent_ad_nearest_town']) ? validate_string($_POST['vehicle_rent_ad_nearest_town']): '';
        $Address = isset($_POST['Address']) ? validate_string($_POST['Address']): '';
        $manual_facilities_raw = $_POST['manual_facilities'] ?? ''; 
        $manual_facilities_raw = is_array($manual_facilities_raw) ? implode(',', $manual_facilities_raw) : $manual_facilities_raw;
        $mannual_facilities_last = array_filter(array_map('trim', explode(',', $manual_facilities_raw)));
        $auto_facilities = $_POST['auto_facilities'] ?? [];
        $auto_facilities_last = array_map('trim', $auto_facilities);
        $other_detail = isset($_POST['other_detail']) ? validate_string($_POST['other_detail']): '';
        $other_detail = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $other_detail); 
        $other_detail = mb_convert_encoding($other_detail, "UTF-8", "auto");
        $phones = $_POST['phones'] ?? [];
        $display_hidden = $_POST['display_hidden'] ?? [];
        
        $valid_phones = [];
        $valid_display = [];
        
        foreach ($phones as $index => $phone) {
            $phone = trim($phone);
            if (!empty($phone)) {
                $valid_phones[] = $phone;
                
                // Get display status from hidden inputs
                $display_status = isset($display_hidden[$index]) ? $display_hidden[$index] : '1';
                $valid_display[] = $display_status;
            }
        }
        
        // Convert to comma-separated strings
        $phones_string = implode(',', $valid_phones);
        $display_string = implode(',', $valid_display);
        $selected_duration = isset($_POST['date_of_exp']) ? validate_string($_POST['date_of_exp']) : 'two_month';   
        $pricing = [
            'one_week'   => 400.00,
            'two_week'   => 600.00,
            'one_month'  => 800.00,
            'two_month'  => 1400.00,
        ];
        
        if (!isset($pricing[$selected_duration])) {
            throw new InvalidArgumentException("Invalid duration selected");
        }
        
        $price = $pricing[$selected_duration];
        $daysMap = ['one_week' => 7, 'two_week' => 14, 'one_month' => 30, 'two_month' => 60];
        $expirationDate = date("Y-m-d", strtotime("+" . $daysMap[$selected_duration] . " days"));

        // Process additional images
        $imagePaths = [];
        $hashes = [];
        
        $tempImagesDir = "../admin/assets/uploads/temp_uploads/vehicle/add_images/";
        
        // Process removed images
        $removedImages = $_POST['removed_images'] ?? [];
        $removedImages = array_unique($removedImages);
        $removedHashes = [];
        
        foreach ($removedImages as $removedPath) {
            if (file_exists($removedPath)) {
                $removedHashes[] = md5_file($removedPath);
                unlink($removedPath);
            }
        }
        
        // Include remaining existing images (not removed)
        $existingImages = $_POST['existing_images'] ?? [];
        $existingImages = array_unique($existingImages);
        
        foreach ($existingImages as $path) {
            if (file_exists($path)) {
                $hash = md5_file($path);
                if (!in_array($hash, $removedHashes) && !in_array($hash, $hashes)) {
                    $imagePaths[] = $path;
                    $hashes[] = $hash;
                }
            }
        }
        
        // Handle new uploads (NO size/type/count checks on PHP)
        if (!empty($_FILES['images']['tmp_name'][0])) {
        
            foreach ($_FILES['images']['tmp_name'] as $key => $tmpName) {
        
                if ($_FILES['images']['error'][$key] === UPLOAD_ERR_OK) {
        
                    $hash = md5_file($tmpName);
        
                    // Skip duplicates
                    if (in_array($hash, $hashes)) {
                        continue;
                    }
        
                    // Upload (JS already checks type & size)
                    $uploadedPath = secure_upload(
                        $tmpName,
                        $tempImagesDir
                    );
        
                    if ($uploadedPath) {
        
                        // Resize uploaded image
                        $resizedImageData = resizeImage($uploadedPath);
        
                        if ($resizedImageData !== false) {
                            file_put_contents($uploadedPath, $resizedImageData);
                        }
        
                        $imagePaths[] = $uploadedPath;
                        $hashes[] = $hash;
                    }
                }
            }
        }
        
        // Final clean list
        $imagePaths = array_values(array_unique($imagePaths));
    
    
            // Store in session for payment processing
            $_SESSION['pending_vehicle'] = [
                'name' => $name,
                'vehicle_ad_category' => $vehicle_ad_category,
                'adnamecategory' =>$addcategory,
                'price_list' => $price_list,
                'brand' => $brand_to_save,
                'edition' => $edition,
                'model' => $model,
                'fuel_type' => $fuel_type,
                'seating_capacity' => $seating_capacity,
                'transmission' => $transmission,
                'distric' => $distric,
                'auto_facilities_last' => $auto_facilities_last,
                'mannual_facilities_last' => $mannual_facilities_last,
                'google_map_lat' => $google_map_lat,
                'google_map_lng' => $google_map_lng,
                'google_map_address' => $google_map_address,
                'google_map_place_name' => $google_map_place_name,
                'vehicle_rent_ad_nearest_town' => $vehicle_rent_ad_nearest_town,
                'Address' => $Address,
                'other_detail' => $other_detail,
                'images' => $imagePaths,
                'publisher_id' => $publisher_id,
                'expirationDate' => $expirationDate,
                'price' => $price,
                'phones' => $phones_string,          
                'phone_display' => $display_string, 
                'subaddcategory' => 'Vehicle For Rent Ad'
            ];
    
              // Count the number of ads published by this publisher
            $query = "SELECT COUNT(*) as total FROM vehicle WHERE publisher_id = ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("i", $publisher_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();
            $adcount = $row['total'];
            
            // Decide whether to redirect to payment or success page
            if ($adcount >= 30) {
                header("Location: payment.php?addcategory=" . urlencode($addcategory));
        
            } else {
                header("Location: vehicle_rent_payment_success.php?status=success");
            }
            exit();

    $processingId = 'proc_' . uniqid() . '_' . time();
    
    // Store processing info
    $_SESSION['processing'][$processingId] = [
        'status' => 'processing',
        'adcount' => $adcount,
        'redirect_to' => ($adcount >= 30) ? 'payment.php' : 'vehicle_rent_payment_success.php',
        'addcategory' => $addcategory,
        'created_at' => time(),
        'expires_at' => time() + 300 // 5 minutes
    ];
    
    // Determine redirect URL
    $redirectUrl = ($adcount >= 30) 
        ? "payment.php?addcategory=" . urlencode($addcategory) . "&processing_id=" . $processingId
        : "vehicle_rent_payment_success.php?status=success&processing_id=" . $processingId;
    
    // For AJAX requests, return JSON
    if ($isAjax) {
        header('Content-Type: application/json');
        echo json_encode([
            'status' => 'success',
            'message' => 'Ad submitted successfully',
            'redirect' => $redirectUrl,
            'processing_id' => $processingId,
            'requires_payment' => ($adcount >= 30)
        ]);
        exit();
    } else {
        // Traditional form submission
        header("Location: " . $redirectUrl);
        exit();
    }
    
        } catch (Exception $e) {
    $_SESSION['error'] = $e->getMessage();

    $_SESSION['old_input'] = $_POST;

    // Redirect back to the form page
    header("Location: " . $_SERVER['HTTP_REFERER']); // or manually to the form page
    exit();
}
}

//vehicle rental update

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['vehiclerentupdate'])) {
    try {
         $text_fields = [
            $_POST['name'] ?? '',
            $_POST['brand'] ?? '',
            $_POST['Address'] ?? '',
            $_POST['manufactured_year'] ?? '',
            $_POST['other_detail'] ?? ''
        
        ];

        $found_prohibited_word = '';
        foreach ($text_fields as $field) {
            foreach ($prohibited_words as $badword) {
                if (stripos($field, $badword) !== false) {
                    $found_prohibited_word = $badword;
                    break 2;
                }
            }
        }

        if ($found_prohibited_word) {
            $_SESSION['error'] = "Your ad contains prohibited content ('{$found_prohibited_word}'). Please remove it and try again.";
            header("Location: {$_SERVER['HTTP_REFERER']}");
            exit();
        }
        
        $conn->begin_transaction();
        $serviceId = isset($_POST['vehicle_ad_id']) ? validate_int($_POST['vehicle_ad_id']) : 0;
        $name = isset($_POST['name']) ? validate_string($_POST['name']) : '';
        $vehicle_rent_ad_type = isset($_POST['vehicle_rent_ad_type']) ? validate_string($_POST['vehicle_rent_ad_type']) : '';
        $price_list = isset($_POST['price_list']) ? validate_string($_POST['price_list']): '';
        $price_list = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $price_list); 
        $price_list = mb_convert_encoding($price_list, "UTF-8", "auto");
        $brand = $_POST['brand'] ?? '';
        $other_brand = $_POST['other_brand'] ?? '';
        
        // If "Other" is selected, use the manually entered brand name
        if ($brand === 'Other' && !empty($other_brand)) {
            $brand_to_save = trim($other_brand);
        } else {
            $brand_to_save = $brand;
        }
        $model = isset($_POST['model']) ? validate_string($_POST['model']): '';
        $edition = isset($_POST['edition']) ? validate_string($_POST['edition']): '';
        $fuel_type = isset($_POST['fuel_type']) ? validate_string($_POST['fuel_type']): '';
        $seating_capacity = isset($_POST['seating_capacity']) ? validate_string($_POST['seating_capacity']): '';
        $transmission = isset($_POST['transmission']) ? validate_string($_POST['transmission']): '';
        $google_map_lat = isset($_POST['google_map_lat']) ? mysqli_real_escape_string($conn, $_POST['google_map_lat']) : NULL;
        $google_map_lng = isset($_POST['google_map_lng']) ? mysqli_real_escape_string($conn, $_POST['google_map_lng']) : NULL;
        $google_map_address = isset($_POST['google_map_address']) ? mysqli_real_escape_string($conn, $_POST['google_map_address']) : NULL;
        $google_map_place_name = isset($_POST['google_map_place_name']) ? mysqli_real_escape_string($conn, $_POST['google_map_place_name']) : NULL;        $distric = isset($_POST['distric']) ? validate_string($_POST['distric']) : '';
        $vehicle_rent_ad_nearest_town = isset($_POST['vehicle_rent_ad_nearest_town']) ? validate_string($_POST['vehicle_rent_ad_nearest_town']) : '';
        $Address = isset($_POST['Address']) ? validate_string($_POST['Address']) : '';
        $status = isset($_POST['status']) ? '1' : '0';
        $phones = $_POST['phones'] ?? [];
        $display_hidden = $_POST['display_hidden'] ?? [];
        
        $valid_phones = [];
        $valid_display = [];
        
        foreach ($phones as $index => $phone) {
            $phone = trim($phone);
            if (!empty($phone)) {
                $valid_phones[] = $phone;
                
                // Get display status from hidden inputs
                $display_status = isset($display_hidden[$index]) ? $display_hidden[$index] : '1';
                $valid_display[] = $display_status;
            }
        }
        
        // Convert to comma-separated strings
        $phones_string = implode(',', $valid_phones);
        $display_string = implode(',', $valid_display);

         $manual_facilities_raw = $_POST['manual_facilities'] ?? ($_POST['mannual_facilities'] ?? ''); // tolerate both keys
        if (is_array($manual_facilities_raw)) {
            $manual_arr = $manual_facilities_raw;
        } else {
            $manual_arr = array_filter(array_map('trim', explode(',', (string)$manual_facilities_raw)));
        }
        $mannual_facilities_last_inserting = implode(',', array_filter(array_map('trim', (array)$manual_arr)));

        $auto_facilities = $_POST['auto_facilities'] ?? [];
        if (is_string($auto_facilities)) {
            $auto_facilities = array_filter(array_map('trim', explode(',', $auto_facilities)));
        } else {
            $auto_facilities = array_map('trim', (array)$auto_facilities);
        }
        $auto_facilities_last_inserting = implode(',', array_filter($auto_facilities));

        $other_detail = isset($_POST['other_detail']) ? validate_string($_POST['other_detail'], 1000) : '';
        $other_detail = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $other_detail);
        $other_detail = mb_convert_encoding($other_detail, "UTF-8", "auto");

        // Fetch existing images from database
        $existingImageArray = [];
        $stmtFetch = $conn->prepare("SELECT vehicle_ad_images FROM vehicle WHERE vehicle_ad_id = ?");
        $stmtFetch->bind_param("i", $serviceId);
        $stmtFetch->execute();
        $result = $stmtFetch->get_result();
        if ($row = $result->fetch_assoc()) {
            $existingImageArray = !empty($row['vehicle_ad_images']) ? explode(',', $row['vehicle_ad_images']) : [];
        }
        $stmtFetch->close();
        
        // Handle Additional Images
        $removedImages = json_decode($_POST['removedImages'] ?? '[]', true);
        $removedImages = is_array($removedImages) ? $removedImages : [];
        
        foreach ($removedImages as $removedImg) {
            $fullPath = "../admin/" . ltrim($removedImg, '/');
            if (file_exists($fullPath)) @unlink($fullPath);
        }
        
        $remainingImages = array_diff($existingImageArray, $removedImages);
        $uploadedImages = [];
        
        if (!empty($_FILES['fileImg']['tmp_name'][0])) {
            $allowedMime = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png'];
            $uploadDir = "../admin/assets/uploads/vehicle/add_images/";
            $watermarkPath = 'watermark.png'; 
        
            foreach ($_FILES['fileImg']['tmp_name'] as $i => $tmpPath) {
                if (!empty($tmpPath)) {
                    // Upload image
                    $path = secure_upload_update($tmpPath, $uploadDir, $allowedMime);
                   
                    // Resize image and get image data
                    $resizedImageData = resizeImage($path, 800, 75);
                    
                    // Save the resized image back to the same path
                    file_put_contents($path, $resizedImageData);
                   
                    // Add watermark after resizing
                    add_image_watermark($path, $watermarkPath);
                    $uploadedImages[] = str_replace("../admin/", "../admin/", $path);
                }
            }
        }
        
        $finalImages = array_merge($remainingImages, $uploadedImages);
        $finalImagesString = implode(',', $finalImages);

        // =====================
        // Update vehicle table
        // =====================
        $stmt1 = $conn->prepare("UPDATE vehicle SET 
            vehicle_rent_ad_type=?, vehicle_ad_category=?, name=?, model=?, Fuel_Type=?, Vehicle_Edition=?, district=?, google_map_lat=?, google_map_lng=?, google_map_address=?, google_map_place_name=?, vehicle_ad_brand=?, seating_capacity=?, price_list=?, vehicle_ad_nearest_town=?, vehicle_ad_address=?,
            vehicle_ad_transmission=?,
            status=?, vehicle_ad_other_detail=?, mannual_facilities=?, auto_facilities=?, vehicle_ad_images=? WHERE vehicle_ad_id=?");

        $stmt1->bind_param("ssssssssssssssssssssssi", 
            $vehicle_rent_ad_type, $vehicle_rent_ad_type, $name, $model, $fuel_type, $edition, $distric, $google_map_lat, $google_map_lng, $google_map_address, $google_map_place_name, $brand_to_save, $seating_capacity, $price_list,
            $vehicle_rent_ad_nearest_town, $Address, $transmission, $status, $other_detail, $mannual_facilities_last_inserting, $auto_facilities_last_inserting, $finalImagesString, $serviceId
        );
        $stmt1->execute();
        $stmt1->close();

        $stmt2 = $conn->prepare("UPDATE addpublisher SET phones = ?, phone_display = ? WHERE publisher_id = ?");

        $stmt2->bind_param("ssi", $phones_string, $display_string, $publisher_id);
        $stmt2->execute();
        $stmt2->close();
        
         // Generate slug
        $slug = generateSlug($name, $distric);
        $slug = makeUniqueSlug($slug, $conn);

        
        $stmt3 = $conn->prepare("UPDATE allads SET slug = ? WHERE each_category_id = ? AND category_code = 'vehicle'");
        
        $stmt3->bind_param("si", $slug, $serviceId);
        $stmt3->execute();
        $stmt3->close();

        $conn->commit();
        redirect($admin_panel_url, "Vehicle Rent Ad Updated Successfully.");
    } catch (Exception $e) {
        $_SESSION['error'] = $e->getMessage();
        $_SESSION['old_input'] = $_POST;
        header("Location: " . $_SERVER['HTTP_REFERER']);
        exit();
    }
}



//pet add

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['pet_ad_category']) && !isset($_POST['petupdateService'])) {
    try {
    validate_csrf();    
            $text_fields = [
            $_POST['name'] ?? '',
            $_POST['breed_name'] ?? '',
            $_POST['product_price'] ?? '',
            $_POST['pet_ad_nearest_town'] ?? '',
            $_POST['Address'] ?? '',
            $_POST['animal_age'] ?? '',
            $_POST['other_detail'] ?? ''
        
        ];

        $found_prohibited_word = '';
        foreach ($text_fields as $field) {
            foreach ($prohibited_words as $badword) {
                if (stripos($field, $badword) !== false) {
                    $found_prohibited_word = $badword;
                    break 2;
                }
            }
        }

        if ($found_prohibited_word) {
            $_SESSION['error'] = "Your ad contains prohibited content ('{$found_prohibited_word}'). Please remove it and try again.";
            header("Location: {$_SERVER['HTTP_REFERER']}");
            exit();
        }
    $pet_ad_category = isset($_POST['pets_ad_category']) ? validate_string($_POST['pets_ad_category']) : '';
    $name = isset($_POST['name']) ? validate_string($_POST['name']) : '';
    $breed_name = isset($_POST['breed_name']) ? validate_string($_POST['breed_name']) : '';
    $addcategory = 'pet';
    $product_price = isset($_POST['product_price']) ? validate_string($_POST['product_price']) : '';
    $animal_age = isset($_POST['animal_age']) ? validate_string($_POST['animal_age']) : '';
    $distric = isset($_POST['distric']) ? validate_string($_POST['distric']) : '';
    $google_map_lat = isset($_POST['google_map_lat']) ? mysqli_real_escape_string($conn, $_POST['google_map_lat']) : NULL;
    $google_map_lng = isset($_POST['google_map_lng']) ? mysqli_real_escape_string($conn, $_POST['google_map_lng']) : NULL;
    $google_map_address = isset($_POST['google_map_address']) ? mysqli_real_escape_string($conn, $_POST['google_map_address']) : NULL;
    $google_map_place_name = isset($_POST['google_map_place_name']) ? mysqli_real_escape_string($conn, $_POST['google_map_place_name']) : NULL;
    $pet_ad_nearest_town = isset($_POST['pet_ad_nearest_town']) ? validate_string($_POST['pet_ad_nearest_town']) : '';
    $Address = isset($_POST['Address']) ? validate_string($_POST['Address']) : '';
    $other_detail = isset($_POST['other_detail']) ? validate_string($_POST['other_detail']) : ''; 
    $other_detail = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $other_detail); 
    $other_detail = mb_convert_encoding($other_detail, "UTF-8", "auto");    
    $phones = $_POST['phones'] ?? [];
        $display_hidden = $_POST['display_hidden'] ?? [];
        
        $valid_phones = [];
        $valid_display = [];
        
        foreach ($phones as $index => $phone) {
            $phone = trim($phone);
            if (!empty($phone)) {
                $valid_phones[] = $phone;
                
                // Get display status from hidden inputs
                $display_status = isset($display_hidden[$index]) ? $display_hidden[$index] : '1';
                $valid_display[] = $display_status;
            }
        }
        
        // Convert to comma-separated strings
        $phones_string = implode(',', $valid_phones);
        $display_string = implode(',', $valid_display);
    $selected_duration = isset($_POST['date_of_exp']) ? validate_string($_POST['date_of_exp']) : 'two_month';
    // Pricing logic
        $pricing = [
            'one_week'   => 400.00,
            'two_week'   => 600.00,
            'one_month'  => 800.00,
            'two_month'  => 1400.00,
        ];
   if (!isset($pricing[$selected_duration])) {
            throw new InvalidArgumentException("Invalid duration selected");
        }
        
        $price = $pricing[$selected_duration];
        $daysMap = ['one_week' => 7, 'two_week' => 14, 'one_month' => 30, 'two_month' => 60];
        $expirationDate = date("Y-m-d", strtotime("+" . $daysMap[$selected_duration] . " days"));   

        // Process additional images
        $imagePaths = [];
        $hashes = [];
        
        $tempImagesDir = "../admin/assets/uploads/temp_uploads/pet/add_images/";
        
        // Process removed images
        $removedImages = $_POST['removed_images'] ?? [];
        $removedImages = array_unique($removedImages);
        $removedHashes = [];
        
        foreach ($removedImages as $removedPath) {
            if (file_exists($removedPath)) {
                $removedHashes[] = md5_file($removedPath);
                unlink($removedPath);
            }
        }
        
        // Include remaining existing images (not removed)
        $existingImages = $_POST['existing_images'] ?? [];
        $existingImages = array_unique($existingImages);
        
        foreach ($existingImages as $path) {
            if (file_exists($path)) {
                $hash = md5_file($path);
                if (!in_array($hash, $removedHashes) && !in_array($hash, $hashes)) {
                    $imagePaths[] = $path;
                    $hashes[] = $hash;
                }
            }
        }
        
        // Handle new uploads (NO size/type/count checks on PHP)
        if (!empty($_FILES['images']['tmp_name'][0])) {
        
            foreach ($_FILES['images']['tmp_name'] as $key => $tmpName) {
        
                if ($_FILES['images']['error'][$key] === UPLOAD_ERR_OK) {
        
                    $hash = md5_file($tmpName);
        
                    // Skip duplicates
                    if (in_array($hash, $hashes)) {
                        continue;
                    }
        
                    // Upload (JS already checks type & size)
                    $uploadedPath = secure_upload(
                        $tmpName,
                        $tempImagesDir
                    );
        
                    if ($uploadedPath) {
        
                        // Resize uploaded image
                        $resizedImageData = resizeImage($uploadedPath);
        
                        if ($resizedImageData !== false) {
                            file_put_contents($uploadedPath, $resizedImageData);
                        }
        
                        $imagePaths[] = $uploadedPath;
                        $hashes[] = $hash;
                    }
                }
            }
        }
        
        // Final clean list
        $imagePaths = array_values(array_unique($imagePaths));

    $_SESSION['pending_pet'] = [
        'pet_ad_category' => $pet_ad_category,
        'name' => $name,
        'breed_name' => $breed_name,
        'product_price' => $product_price,
        'animal_age' => $animal_age,
        'pet_ad_nearest_town' => $pet_ad_nearest_town,
        'Address' => $Address,
        'distric' => $distric,
        'google_map_lat' => $google_map_lat,
        'google_map_lng' => $google_map_lng,
        'google_map_address' => $google_map_address,
        'google_map_place_name' => $google_map_place_name,
        'other_detail' => $other_detail,
        'price' => $price,
        'phones' => $phones_string,          
        'phone_display' => $display_string, 
        'expirationDate' => $expirationDate,
        'publisher_id' => $publisher_id,
        'images' => $imagePaths,
        'subaddcategory' => 'Pet For Sale Ad',

    ];

 
    // Count the number of ads published by this publisher
    $query = "SELECT COUNT(*) as total FROM pet WHERE publisher_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $publisher_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $adcount = $row['total'];
    
    // Decide whether to redirect to payment or success page
    if ($adcount >= 10) {
        header("Location: payment.php?addcategory=" . urlencode($addcategory));

    } else {
        header("Location: pet_payment_success.php?status=success");
    }
    exit();

    $processingId = 'proc_' . uniqid() . '_' . time();
    
    // Store processing info
    $_SESSION['processing'][$processingId] = [
        'status' => 'processing',
        'adcount' => $adcount,
        'redirect_to' => ($adcount >= 10) ? 'payment.php' : 'pet_payment_success.php',
        'addcategory' => $addcategory,
        'created_at' => time(),
        'expires_at' => time() + 300 // 5 minutes
    ];
    
    // Determine redirect URL
    $redirectUrl = ($adcount >= 10) 
        ? "payment.php?addcategory=" . urlencode($addcategory) . "&processing_id=" . $processingId
        : "pet_payment_success.php?status=success&processing_id=" . $processingId;
    
    // For AJAX requests, return JSON
    if ($isAjax) {
        header('Content-Type: application/json');
        echo json_encode([
            'status' => 'success',
            'message' => 'Ad submitted successfully',
            'redirect' => $redirectUrl,
            'processing_id' => $processingId,
            'requires_payment' => ($adcount >= 10)
        ]);
        exit();
    } else {
        // Traditional form submission
        header("Location: " . $redirectUrl);
        exit();
    }

} catch (Exception $e) {
    $_SESSION['error'] = $e->getMessage();

    // Save previous input values
    $_SESSION['old_input'] = $_POST;

    // Redirect back to the form page
    header("Location: " . $_SERVER['HTTP_REFERER']); // or manually to the form page
    exit();
}
}

/**
 * Handle pet update
 */


if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['petupdateService'])) {
    try {

          $text_fields = [
            $_POST['name'] ?? '',
            $_POST['breed_name'] ?? '',
            $_POST['product_price'] ?? '',
            $_POST['pet_ad_nearest_town'] ?? '',
            $_POST['Address'] ?? '',
            $_POST['animal_age'] ?? '',
            $_POST['other_detail'] ?? ''
        
        ];

        $found_prohibited_word = '';
        foreach ($text_fields as $field) {
            foreach ($prohibited_words as $badword) {
                if (stripos($field, $badword) !== false) {
                    $found_prohibited_word = $badword;
                    break 2;
                }
            }
        }

        if ($found_prohibited_word) {
            $_SESSION['error'] = "Your ad contains prohibited content ('{$found_prohibited_word}'). Please remove it and try again.";
            header("Location: {$_SERVER['HTTP_REFERER']}");
            exit();
        }
        $conn->begin_transaction();

        $serviceId = isset($_POST['pet_ad_id']) ? validate_int($_POST['pet_ad_id']): 0;
        $pet_ad_category = isset($_POST['pet_ad_category']) ? validate_string($_POST['pet_ad_category']): '';
        $name = isset($_POST['name']) ? validate_string($_POST['name']): '';
        $breed_name = isset($_POST['breed_name']) ? validate_string($_POST['breed_name']): '';
        $product_price = isset($_POST['product_price']) ? validate_string($_POST['product_price']): '';
        $animal_age = isset($_POST['animal_age']) ? validate_string($_POST['animal_age']): '';
        $distric = isset($_POST['distric']) ? validate_string($_POST['distric']): '';
        $google_map_lat = isset($_POST['google_map_lat']) ? mysqli_real_escape_string($conn, $_POST['google_map_lat']) : NULL;
        $google_map_lng = isset($_POST['google_map_lng']) ? mysqli_real_escape_string($conn, $_POST['google_map_lng']) : NULL;
        $google_map_address = isset($_POST['google_map_address']) ? mysqli_real_escape_string($conn, $_POST['google_map_address']) : NULL;
        $google_map_place_name = isset($_POST['google_map_place_name']) ? mysqli_real_escape_string($conn, $_POST['google_map_place_name']) : NULL;
        $pet_ad_nearest_town = isset($_POST['pet_ad_nearest_town']) ? validate_string($_POST['pet_ad_nearest_town']): '';
        $Address = isset($_POST['Address']) ? validate_string($_POST['Address']): '';
        $status = isset($_POST['status']) ? '1' : '0';
        $phones = $_POST['phones'] ?? [];
        $display_hidden = $_POST['display_hidden'] ?? [];
        
        $valid_phones = [];
        $valid_display = [];
        
        foreach ($phones as $index => $phone) {
            $phone = trim($phone);
            if (!empty($phone)) {
                $valid_phones[] = $phone;
                
                // Get display status from hidden inputs
                $display_status = isset($display_hidden[$index]) ? $display_hidden[$index] : '1';
                $valid_display[] = $display_status;
            }
        }
        
        // Convert to comma-separated strings
        $phones_string = implode(',', $valid_phones);
        $display_string = implode(',', $valid_display);

        $other_detail = isset($_POST['other_detail']) ? validate_string($_POST['other_detail']): '';
        $other_detail = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $other_detail);
        $other_detail = mb_convert_encoding($other_detail, "UTF-8", "auto");

        // Fetch existing images from database
        $existingImageArray = [];
        $stmtFetch = $conn->prepare("SELECT pet_ad_images FROM pet WHERE pet_ad_id = ?");
        $stmtFetch->bind_param("i", $serviceId);
        $stmtFetch->execute();
        $result = $stmtFetch->get_result();
        if ($row = $result->fetch_assoc()) {
            $existingImageArray = !empty($row['pet_ad_images']) ? explode(',', $row['pet_ad_images']) : [];
        }
        $stmtFetch->close();
        
        // Handle Additional Images
        $removedImages = json_decode($_POST['removedImages'] ?? '[]', true);
        $removedImages = is_array($removedImages) ? $removedImages : [];
        
        foreach ($removedImages as $removedImg) {
            $fullPath = "../admin/" . ltrim($removedImg, '/');
            if (file_exists($fullPath)) @unlink($fullPath);
        }
        
        $remainingImages = array_diff($existingImageArray, $removedImages);
        $uploadedImages = [];
        
        if (!empty($_FILES['fileImg']['tmp_name'][0])) {
            $allowedMime = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png'];
            $uploadDir = "../admin/assets/uploads/pet/add_images/";
            $watermarkPath = 'watermark.png'; 
        
            foreach ($_FILES['fileImg']['tmp_name'] as $i => $tmpPath) {
                if (!empty($tmpPath)) {
                    // Upload image
                    $path = secure_upload_update($tmpPath, $uploadDir, $allowedMime);
                   
                    // Resize image and get image data
                    $resizedImageData = resizeImage($path, 800, 75);
                    
                    // Save the resized image back to the same path
                    file_put_contents($path, $resizedImageData);
                   
                    // Add watermark after resizing
                    add_image_watermark($path, $watermarkPath);
                    $uploadedImages[] = str_replace("../admin/", "../admin/", $path);
                }
            }
        }
        
        $finalImages = array_merge($remainingImages, $uploadedImages);
        $finalImagesString = implode(',', $finalImages);

        // =====================
        // Update pet table
        // =====================
        $stmt1 = $conn->prepare("UPDATE pet SET 
            pet_ad_category=?, name=?, district=?, google_map_lat=?, google_map_lng=?, google_map_address=?, google_map_place_name=?, pet_age=?, price=?, pet_ad_nearest_town=?, pet_ad_address=?,
            status=?, pet_ad_other_detail=?, pet_ad_images=? 
            WHERE pet_ad_id=?");

        $stmt1->bind_param("ssssssssssssssi", 
             $pet_ad_category, $name, $distric, $google_map_lat, $google_map_lng, $google_map_address, $google_map_place_name, $animal_age, $product_price, $pet_ad_nearest_town, $Address, 
           $status, $other_detail, $finalImagesString, $serviceId
        );
        $stmt1->execute();
        $stmt1->close();

        $stmt2 = $conn->prepare("UPDATE addpublisher SET phones = ?, phone_display = ? WHERE publisher_id = ?");

        $stmt2->bind_param("ssi", $phones_string, $display_string, $publisher_id);
        $stmt2->execute();
        $stmt2->close();

        // Generate slug
        $slug = generateSlug($name, $distric);
        $slug = makeUniqueSlug($slug, $conn);

        
        $stmt3 = $conn->prepare("UPDATE allads SET slug = ? WHERE each_category_id = ? AND category_code = 'pet'");
        
        $stmt3->bind_param("si", $slug, $serviceId);
        $stmt3->execute();
        $stmt3->close();

        $conn->commit();
        redirect($admin_panel_url, "Pet For Sale Ad Updated Successfully.");
    } catch (Exception $e) {
       $_SESSION['error'] = $e->getMessage();
       $_SESSION['old_input'] = $_POST;
    header("Location: " . $_SERVER['HTTP_REFERER']); 
    exit();
  }
}

//pet accossry addition

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['pet_accessory_ad_category']) && !isset($_POST['petaccssoryupdateService'])) {

    try {
        
        validate_csrf();
         $text_fields = [
            $_POST['name'] ?? '',
            $_POST['Accessory_name'] ?? '',
            $_POST['brand'] ?? '',
            $_POST['product_price'] ?? '',
            $_POST['Address'] ?? '',
            $_POST['condition'] ?? '',
            $_POST['other_detail'] ?? ''
        
        ];

        $found_prohibited_word = '';
        foreach ($text_fields as $field) {
            foreach ($prohibited_words as $badword) {
                if (stripos($field, $badword) !== false) {
                    $found_prohibited_word = $badword;
                    break 2;
                }
            }
        }

        if ($found_prohibited_word) {
            $_SESSION['error'] = "Your ad contains prohibited content ('{$found_prohibited_word}'). Please remove it and try again.";
            header("Location: {$_SERVER['HTTP_REFERER']}");
            exit();
        }
        
        $addcategory = 'pet';
        $name = isset($_POST['name']) ? validate_string($_POST['name']): '';
        $Accessory_name = isset($_POST['Accessory_name']) ? validate_string($_POST['Accessory_name']): 'hi';
        $product_price = isset($_POST['product_price']) ? validate_string($_POST['product_price']): '';
        $distric = isset($_POST['distric']) ? validate_string($_POST['distric']): '';
        $brand = isset($_POST['brand']) ? validate_string($_POST['brand']): '';
        $condition = isset($_POST['condition']) ? validate_string($_POST['condition']): '';
        $google_map_lat = isset($_POST['google_map_lat']) ? mysqli_real_escape_string($conn, $_POST['google_map_lat']) : NULL;
        $google_map_lng = isset($_POST['google_map_lng']) ? mysqli_real_escape_string($conn, $_POST['google_map_lng']) : NULL;
        $google_map_address = isset($_POST['google_map_address']) ? mysqli_real_escape_string($conn, $_POST['google_map_address']) : NULL;
        $google_map_place_name = isset($_POST['google_map_place_name']) ? mysqli_real_escape_string($conn, $_POST['google_map_place_name']) : NULL;
        $pet_ad_nearest_town = isset($_POST['pet_ad_nearest_town']) ? validate_string($_POST['pet_ad_nearest_town']): '';
        $Address = isset($_POST['Address']) ? validate_string($_POST['Address']): '';
        $other_detail = isset($_POST['other_detail']) ? validate_string($_POST['other_detail']): '';
        $other_detail = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $other_detail); 
        $other_detail = mb_convert_encoding($other_detail, "UTF-8", "auto");
        $phones = $_POST['phones'] ?? [];
        $display_hidden = $_POST['display_hidden'] ?? [];
        
        $valid_phones = [];
        $valid_display = [];
        
        foreach ($phones as $index => $phone) {
            $phone = trim($phone);
            if (!empty($phone)) {
                $valid_phones[] = $phone;
                
                // Get display status from hidden inputs
                $display_status = isset($display_hidden[$index]) ? $display_hidden[$index] : '1';
                $valid_display[] = $display_status;
            }
        }
        
        // Convert to comma-separated strings
        $phones_string = implode(',', $valid_phones);
        $display_string = implode(',', $valid_display);
        $selected_duration = isset($_POST['date_of_exp']) ? validate_string($_POST['date_of_exp']) : 'two_month';   
        $pricing = [
            'one_week'   => 400.00,
            'two_week'   => 600.00,
            'one_month'  => 800.00,
            'two_month'  => 1400.00,
        ];
        
        if (!isset($pricing[$selected_duration])) {
            throw new InvalidArgumentException("Invalid duration selected");
        }
        
        $price = $pricing[$selected_duration];
        $daysMap = ['one_week' => 7, 'two_week' => 14, 'one_month' => 30, 'two_month' => 60];
        $expirationDate = date("Y-m-d", strtotime("+" . $daysMap[$selected_duration] . " days"));

        // Process additional images
        $imagePaths = [];
        $hashes = [];
        
        $tempImagesDir = "../admin/assets/uploads/temp_uploads/pet/add_images/";
        
        // Process removed images
        $removedImages = $_POST['removed_images'] ?? [];
        $removedImages = array_unique($removedImages);
        $removedHashes = [];
        
        foreach ($removedImages as $removedPath) {
            if (file_exists($removedPath)) {
                $removedHashes[] = md5_file($removedPath);
                unlink($removedPath);
            }
        }
        
        // Include remaining existing images (not removed)
        $existingImages = $_POST['existing_images'] ?? [];
        $existingImages = array_unique($existingImages);
        
        foreach ($existingImages as $path) {
            if (file_exists($path)) {
                $hash = md5_file($path);
                if (!in_array($hash, $removedHashes) && !in_array($hash, $hashes)) {
                    $imagePaths[] = $path;
                    $hashes[] = $hash;
                }
            }
        }
        
        // Handle new uploads (NO size/type/count checks on PHP)
        if (!empty($_FILES['images']['tmp_name'][0])) {
        
            foreach ($_FILES['images']['tmp_name'] as $key => $tmpName) {
        
                if ($_FILES['images']['error'][$key] === UPLOAD_ERR_OK) {
        
                    $hash = md5_file($tmpName);
        
                    // Skip duplicates
                    if (in_array($hash, $hashes)) {
                        continue;
                    }
        
                    // Upload (JS already checks type & size)
                    $uploadedPath = secure_upload(
                        $tmpName,
                        $tempImagesDir
                    );
        
                    if ($uploadedPath) {
        
                        // Resize uploaded image
                        $resizedImageData = resizeImage($uploadedPath);
        
                        if ($resizedImageData !== false) {
                            file_put_contents($uploadedPath, $resizedImageData);
                        }
        
                        $imagePaths[] = $uploadedPath;
                        $hashes[] = $hash;
                    }
                }
            }
        }
        
        // Final clean list
        $imagePaths = array_values(array_unique($imagePaths));
    
    
            // Store in session for payment processing
            $_SESSION['pending_pet'] = [
                'name' => $name,
                'Accessory_name' => $Accessory_name,
                'adnamecategory' =>$addcategory,
                'product_price' => $product_price,
                'distric' => $distric,
                'brand' => $brand,
                'condition' => $condition,
                'google_map_lat' => $google_map_lat,
                'google_map_lng' => $google_map_lng,
                'google_map_address' => $google_map_address,
                'google_map_place_name' => $google_map_place_name,
                'pet_ad_nearest_town' => $pet_ad_nearest_town,
                'Address' => $Address,
                'other_detail' => $other_detail,
                'images' => $imagePaths,
                'publisher_id' => $publisher_id,
                'expirationDate' => $expirationDate,
                'price' => $price,
                'phones' => $phones_string,          
                'phone_display' => $display_string, 
                'subaddcategory' => 'Pet Accessory Ad',
            ];
    
              // Count the number of ads published by this publisher
            $query = "SELECT COUNT(*) as total FROM pet WHERE publisher_id = ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("i", $publisher_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();
            $adcount = $row['total'];
            
            // Decide whether to redirect to payment or success page
            if ($adcount >= 10) {
                header("Location: payment.php?addcategory=" . urlencode($addcategory));
        
            } else {
                header("Location: pet_accessory_payment_success.php?status=success");
            }
            exit();

            $processingId = 'proc_' . uniqid() . '_' . time();
    
    // Store processing info
    $_SESSION['processing'][$processingId] = [
        'status' => 'processing',
        'adcount' => $adcount,
        'redirect_to' => ($adcount >= 10) ? 'payment.php' : 'pet_accessory_payment_success.php',
        'addcategory' => $addcategory,
        'created_at' => time(),
        'expires_at' => time() + 300 // 5 minutes
    ];
    
    // Determine redirect URL
    $redirectUrl = ($adcount >= 10) 
        ? "payment.php?addcategory=" . urlencode($addcategory) . "&processing_id=" . $processingId
        : "pet_accessory_payment_success.php?status=success&processing_id=" . $processingId;
    
    // For AJAX requests, return JSON
    if ($isAjax) {
        header('Content-Type: application/json');
        echo json_encode([
            'status' => 'success',
            'message' => 'Ad submitted successfully',
            'redirect' => $redirectUrl,
            'processing_id' => $processingId,
            'requires_payment' => ($adcount >= 10)
        ]);
        exit();
    } else {
        // Traditional form submission
        header("Location: " . $redirectUrl);
        exit();
    }
    
        } catch (Exception $e) {
    $_SESSION['error'] = $e->getMessage();

    $_SESSION['old_input'] = $_POST;

    // Redirect back to the form page
    header("Location: " . $_SERVER['HTTP_REFERER']); // or manually to the form page
    exit();
}
}


if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['petaccssoryupdateService'])) {
    try {
         $text_fields = [
            $_POST['name'] ?? '',
            $_POST['Accessory_name'] ?? '',
            $_POST['brand'] ?? '',
            $_POST['product_price'] ?? '',
            $_POST['Address'] ?? '',
            $_POST['pet_accessory_ad_nearest_town'] ?? '',
            $_POST['condition'] ?? '',
            $_POST['other_detail'] ?? ''
        
        ];

        $found_prohibited_word = '';
        foreach ($text_fields as $field) {
            foreach ($prohibited_words as $badword) {
                if (stripos($field, $badword) !== false) {
                    $found_prohibited_word = $badword;
                    break 2;
                }
            }
        }

        if ($found_prohibited_word) {
            $_SESSION['error'] = "Your ad contains prohibited content ('{$found_prohibited_word}'). Please remove it and try again.";
            header("Location: {$_SERVER['HTTP_REFERER']}");
            exit();
        }
        
        $conn->begin_transaction();
        $serviceId = isset($_POST['pet_ad_id']) ? validate_int($_POST['pet_ad_id']) : 0;
        $name = isset($_POST['name']) ? validate_string($_POST['name']) : '';
        $Accessory_name = isset($_POST['Accessory_name']) ? validate_string($_POST['Accessory_name']) : '';
        $product_price = isset($_POST['product_price']) ? validate_string($_POST['product_price']) : '';
        $distric = isset($_POST['distric']) ? validate_string($_POST['distric']) : '';
        $brand = isset($_POST['brand']) ? validate_string($_POST['brand']) : '';
        $condition = isset($_POST['condition']) ? validate_string($_POST['condition']) : '';
        $google_map_lat = isset($_POST['google_map_lat']) ? mysqli_real_escape_string($conn, $_POST['google_map_lat']) : NULL;
        $google_map_lng = isset($_POST['google_map_lng']) ? mysqli_real_escape_string($conn, $_POST['google_map_lng']) : NULL;
        $google_map_address = isset($_POST['google_map_address']) ? mysqli_real_escape_string($conn, $_POST['google_map_address']) : NULL;
        $google_map_place_name = isset($_POST['google_map_place_name']) ? mysqli_real_escape_string($conn, $_POST['google_map_place_name']) : NULL;
        $pet_accessory_ad_nearest_town = isset($_POST['pet_ad_nearest_town']) ? validate_string($_POST['pet_ad_nearest_town']) : '';
        $Address = isset($_POST['Address']) ? validate_string($_POST['Address']) : '';
        $status = isset($_POST['status']) ? '1' : '0';
        $phones = $_POST['phones'] ?? [];
        $display_hidden = $_POST['display_hidden'] ?? [];
        
        $valid_phones = [];
        $valid_display = [];
        
        foreach ($phones as $index => $phone) {
            $phone = trim($phone);
            if (!empty($phone)) {
                $valid_phones[] = $phone;
                
                // Get display status from hidden inputs
                $display_status = isset($display_hidden[$index]) ? $display_hidden[$index] : '1';
                $valid_display[] = $display_status;
            }
        }
        
        // Convert to comma-separated strings
        $phones_string = implode(',', $valid_phones);
        $display_string = implode(',', $valid_display);

        $other_detail = isset($_POST['other_detail']) ? validate_string($_POST['other_detail'], 1000) : '';
        $other_detail = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $other_detail);
        $other_detail = mb_convert_encoding($other_detail, "UTF-8", "auto");

        // Fetch existing images from database
        $existingImageArray = [];
        $stmtFetch = $conn->prepare("SELECT pet_ad_images FROM pet WHERE pet_ad_id = ?");
        $stmtFetch->bind_param("i", $serviceId);
        $stmtFetch->execute();
        $result = $stmtFetch->get_result();
        if ($row = $result->fetch_assoc()) {
            $existingImageArray = !empty($row['pet_ad_images']) ? explode(',', $row['pet_ad_images']) : [];
        }
        $stmtFetch->close();
        
        // Handle Additional Images
        $removedImages = json_decode($_POST['removedImages'] ?? '[]', true);
        $removedImages = is_array($removedImages) ? $removedImages : [];
        
        foreach ($removedImages as $removedImg) {
            $fullPath = "../admin/" . ltrim($removedImg, '/');
            if (file_exists($fullPath)) @unlink($fullPath);
        }
        
        $remainingImages = array_diff($existingImageArray, $removedImages);
        $uploadedImages = [];
        
        if (!empty($_FILES['fileImg']['tmp_name'][0])) {
            $allowedMime = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png'];
            $uploadDir = "../admin/assets/uploads/pet/add_images/";
            $watermarkPath = 'watermark.png'; 
        
            foreach ($_FILES['fileImg']['tmp_name'] as $i => $tmpPath) {
                if (!empty($tmpPath)) {
                    // Upload image
                    $path = secure_upload_update($tmpPath, $uploadDir, $allowedMime);
                   
                    // Resize image and get image data
                    $resizedImageData = resizeImage($path, 800, 75);
                    
                    // Save the resized image back to the same path
                    file_put_contents($path, $resizedImageData);
                   
                    // Add watermark after resizing
                    add_image_watermark($path, $watermarkPath);
                    $uploadedImages[] = str_replace("../admin/", "../admin/", $path);
                }
            }
        }
        
        $finalImages = array_merge($remainingImages, $uploadedImages);
        $finalImagesString = implode(',', $finalImages);

        // =====================
        // Update pet table
        // =====================
        $stmt1 = $conn->prepare("UPDATE pet SET 
            name=?, pet_ad_category=?, district=?, google_map_lat=?, google_map_lng=?, google_map_address=?, google_map_place_name=?, price=?, pet_ad_nearest_town=?, pet_ad_address=?,
            status=?, accessory_condition=?, brand=?, pet_ad_other_detail=?, pet_ad_images=? WHERE pet_ad_id=?");

        $stmt1->bind_param("sssssssssssssssi", 
            $name, $Accessory_name, $distric, $google_map_lat, $google_map_lng, $google_map_address, $google_map_place_name, $product_price,
            $pet_accessory_ad_nearest_town, $Address,
            $status, $condition, $brand, $other_detail, $finalImagesString, $serviceId
        );
        $stmt1->execute();
        $stmt1->close();

        $stmt2 = $conn->prepare("UPDATE addpublisher SET phones = ?, phone_display = ? WHERE publisher_id = ?");

        $stmt2->bind_param("ssi", $phones_string, $display_string, $publisher_id);
        $stmt2->execute();
        $stmt2->close();

        // Generate slug
        $slug = generateSlug($name, $distric);
        $slug = makeUniqueSlug($slug, $conn);

        
        $stmt3 = $conn->prepare("UPDATE allads SET slug = ? WHERE each_category_id = ? AND category_code = 'pet'");
        
        $stmt3->bind_param("si", $slug, $serviceId);
        $stmt3->execute();
        $stmt3->close();

        $conn->commit();
        redirect($admin_panel_url, "Pet Accessory Ad Updated Successfully");
    } catch (Exception $e) {
        $_SESSION['error'] = $e->getMessage();
        $_SESSION['old_input'] = $_POST;
        header("Location: " . $_SERVER['HTTP_REFERER']);
        exit();
    }
}


//pet food addition

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['pet_food_ad_category']) && !isset($_POST['petfoodupdateService'])) {

    try {
        
        validate_csrf();
         $text_fields = [
            $_POST['name'] ?? '',
            $_POST['food_name'] ?? '',
            $_POST['brand'] ?? '',
            $_POST['product_price'] ?? '',
            $_POST['Address'] ?? '',
            $_POST['pet_food_ad_nearest_town'] ?? '',
            $_POST['condition'] ?? '',
            $_POST['other_detail'] ?? ''
        
        ];

        $found_prohibited_word = '';
        foreach ($text_fields as $field) {
            foreach ($prohibited_words as $badword) {
                if (stripos($field, $badword) !== false) {
                    $found_prohibited_word = $badword;
                    break 2;
                }
            }
        }

        if ($found_prohibited_word) {
            $_SESSION['error'] = "Your ad contains prohibited content ('{$found_prohibited_word}'). Please remove it and try again.";
            header("Location: {$_SERVER['HTTP_REFERER']}");
            exit();
        }
        
        $addcategory = 'pet';
        $name = isset($_POST['name']) ? validate_string($_POST['name']): '';
        $food_name = isset($_POST['food_name']) ? validate_string($_POST['food_name']): '';
        $product_price = isset($_POST['product_price']) ? validate_string($_POST['product_price']): '';
        $distric = isset($_POST['distric']) ? validate_string($_POST['distric']): '';
        $brand = isset($_POST['brand']) ? validate_string($_POST['brand']): '';
        $google_map_lat = isset($_POST['google_map_lat']) ? mysqli_real_escape_string($conn, $_POST['google_map_lat']) : NULL;
        $google_map_lng = isset($_POST['google_map_lng']) ? mysqli_real_escape_string($conn, $_POST['google_map_lng']) : NULL;
        $google_map_address = isset($_POST['google_map_address']) ? mysqli_real_escape_string($conn, $_POST['google_map_address']) : NULL;
        $google_map_place_name = isset($_POST['google_map_place_name']) ? mysqli_real_escape_string($conn, $_POST['google_map_place_name']) : NULL;
        $pet_food_ad_nearest_town = isset($_POST['pet_food_ad_nearest_town']) ? validate_string($_POST['pet_food_ad_nearest_town']): '';
        $Address = isset($_POST['Address']) ? validate_string($_POST['Address']): '';
        $other_detail = isset($_POST['other_detail']) ? validate_string($_POST['other_detail']): '';
        $other_detail = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $other_detail); 
        $other_detail = mb_convert_encoding($other_detail, "UTF-8", "auto");
        $phones = $_POST['phones'] ?? [];
        $display_hidden = $_POST['display_hidden'] ?? [];
        
        $valid_phones = [];
        $valid_display = [];
        
        foreach ($phones as $index => $phone) {
            $phone = trim($phone);
            if (!empty($phone)) {
                $valid_phones[] = $phone;
                
                // Get display status from hidden inputs
                $display_status = isset($display_hidden[$index]) ? $display_hidden[$index] : '1';
                $valid_display[] = $display_status;
            }
        }
        
        // Convert to comma-separated strings
        $phones_string = implode(',', $valid_phones);
        $display_string = implode(',', $valid_display);
        $selected_duration = isset($_POST['date_of_exp']) ? validate_string($_POST['date_of_exp']) : 'two_month';   
        $pricing = [
            'one_week'   => 400.00,
            'two_week'   => 600.00,
            'one_month'  => 800.00,
            'two_month'  => 1400.00,
        ];
        
        if (!isset($pricing[$selected_duration])) {
            throw new InvalidArgumentException("Invalid duration selected");
        }
        
        $price = $pricing[$selected_duration];
        $daysMap = ['one_week' => 7, 'two_week' => 14, 'one_month' => 30, 'two_month' => 60];
        $expirationDate = date("Y-m-d", strtotime("+" . $daysMap[$selected_duration] . " days"));

        // Process additional images
        $imagePaths = [];
        $hashes = [];
        
        $tempImagesDir = "../admin/assets/uploads/temp_uploads/pet/add_images/";
        
        // Process removed images
        $removedImages = $_POST['removed_images'] ?? [];
        $removedImages = array_unique($removedImages);
        $removedHashes = [];
        
        foreach ($removedImages as $removedPath) {
            if (file_exists($removedPath)) {
                $removedHashes[] = md5_file($removedPath);
                unlink($removedPath);
            }
        }
        
        // Include remaining existing images (not removed)
        $existingImages = $_POST['existing_images'] ?? [];
        $existingImages = array_unique($existingImages);
        
        foreach ($existingImages as $path) {
            if (file_exists($path)) {
                $hash = md5_file($path);
                if (!in_array($hash, $removedHashes) && !in_array($hash, $hashes)) {
                    $imagePaths[] = $path;
                    $hashes[] = $hash;
                }
            }
        }
        
        // Handle new uploads (NO size/type/count checks on PHP)
        if (!empty($_FILES['images']['tmp_name'][0])) {
        
            foreach ($_FILES['images']['tmp_name'] as $key => $tmpName) {
        
                if ($_FILES['images']['error'][$key] === UPLOAD_ERR_OK) {
        
                    $hash = md5_file($tmpName);
        
                    // Skip duplicates
                    if (in_array($hash, $hashes)) {
                        continue;
                    }
        
                    // Upload (JS already checks type & size)
                    $uploadedPath = secure_upload(
                        $tmpName,
                        $tempImagesDir
                    );
        
                    if ($uploadedPath) {
        
                        // Resize uploaded image
                        $resizedImageData = resizeImage($uploadedPath);
        
                        if ($resizedImageData !== false) {
                            file_put_contents($uploadedPath, $resizedImageData);
                        }
        
                        $imagePaths[] = $uploadedPath;
                        $hashes[] = $hash;
                    }
                }
            }
        }
        
        // Final clean list
        $imagePaths = array_values(array_unique($imagePaths));
    
    
            // Store in session for payment processing
            $_SESSION['pending_pet'] = [
                'name' => $name,
                'food_name' => $food_name,
                'adnamecategory' =>$addcategory,
                'product_price' => $product_price,
                'distric' => $distric,
                'brand' => $brand,
                'google_map_lat' => $google_map_lat,
                'google_map_lng' => $google_map_lng,
                'google_map_address' => $google_map_address,
                'google_map_place_name' => $google_map_place_name,
                'pet_food_ad_nearest_town' => $pet_food_ad_nearest_town,
                'Address' => $Address,
                'other_detail' => $other_detail,
                'images' => $imagePaths,
                'publisher_id' => $publisher_id,
                'expirationDate' => $expirationDate,
                'price' => $price,
                'phones' => $phones_string,          
                'phone_display' => $display_string, 
                'subaddcategory' => 'Pet Food Ad'
            ];
    
              // Count the number of ads published by this publisher
            $query = "SELECT COUNT(*) as total FROM pet WHERE publisher_id = ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("i", $publisher_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();
            $adcount = $row['total'];
            
            // Decide whether to redirect to payment or success page
            if ($adcount >= 10) {
                header("Location: payment.php?addcategory=" . urlencode($addcategory));
        
            } else {
                header("Location: pet_food_payment_success.php?status=success");
            }
            exit();

    $processingId = 'proc_' . uniqid() . '_' . time();
    
    // Store processing info
    $_SESSION['processing'][$processingId] = [
        'status' => 'processing',
        'adcount' => $adcount,
        'redirect_to' => ($adcount >= 10) ? 'payment.php' : 'pet_food_payment_success.php',
        'addcategory' => $addcategory,
        'created_at' => time(),
        'expires_at' => time() + 300 // 5 minutes
    ];
    
    // Determine redirect URL
    $redirectUrl = ($adcount >= 10) 
        ? "payment.php?addcategory=" . urlencode($addcategory) . "&processing_id=" . $processingId
        : "pet_food_payment_success.php?status=success&processing_id=" . $processingId;
    
    // For AJAX requests, return JSON
    if ($isAjax) {
        header('Content-Type: application/json');
        echo json_encode([
            'status' => 'success',
            'message' => 'Ad submitted successfully',
            'redirect' => $redirectUrl,
            'processing_id' => $processingId,
            'requires_payment' => ($adcount >= 10)
        ]);
        exit();
    } else {
        // Traditional form submission
        header("Location: " . $redirectUrl);
        exit();
    }
    
        } catch (Exception $e) {
    $_SESSION['error'] = $e->getMessage();

    $_SESSION['old_input'] = $_POST;

    // Redirect back to the form page
    header("Location: " . $_SERVER['HTTP_REFERER']); // or manually to the form page
    exit();
}
}


if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['petfoodupdateService'])) {
    try {
         $text_fields = [
            $_POST['name'] ?? '',
            $_POST['food_name'] ?? '',
            $_POST['brand'] ?? '',
            $_POST['product_price'] ?? '',
            $_POST['Address'] ?? '',
            $_POST['pet_ad_nearest_town'] ?? '',
            $_POST['condition'] ?? '',
            $_POST['other_detail'] ?? ''
        
        ];

        $found_prohibited_word = '';
        foreach ($text_fields as $field) {
            foreach ($prohibited_words as $badword) {
                if (stripos($field, $badword) !== false) {
                    $found_prohibited_word = $badword;
                    break 2;
                }
            }
        }

        if ($found_prohibited_word) {
            $_SESSION['error'] = "Your ad contains prohibited content ('{$found_prohibited_word}'). Please remove it and try again.";
            header("Location: {$_SERVER['HTTP_REFERER']}");
            exit();
        }
        
        $conn->begin_transaction();
        $serviceId = isset($_POST['pet_ad_id']) ? validate_int($_POST['pet_ad_id']) : 0;
        $name = isset($_POST['name']) ? validate_string($_POST['name']) : '';
        $food_name = isset($_POST['food_name']) ? validate_string($_POST['food_name']) : '';
        $product_price = isset($_POST['product_price']) ? validate_string($_POST['product_price']) : '';
        $distric = isset($_POST['distric']) ? validate_string($_POST['distric']) : '';
        $brand = isset($_POST['brand']) ? validate_string($_POST['brand']) : '';
        $condition = isset($_POST['condition']) ? validate_string($_POST['condition']) : '';
        $google_map_lat = isset($_POST['google_map_lat']) ? mysqli_real_escape_string($conn, $_POST['google_map_lat']) : NULL;
        $google_map_lng = isset($_POST['google_map_lng']) ? mysqli_real_escape_string($conn, $_POST['google_map_lng']) : NULL;
        $google_map_address = isset($_POST['google_map_address']) ? mysqli_real_escape_string($conn, $_POST['google_map_address']) : NULL;
        $google_map_place_name = isset($_POST['google_map_place_name']) ? mysqli_real_escape_string($conn, $_POST['google_map_place_name']) : NULL;
        $pet_ad_nearest_town = isset($_POST['pet_ad_nearest_town']) ? validate_string($_POST['pet_ad_nearest_town']) : '';
        $Address = isset($_POST['Address']) ? validate_string($_POST['Address']) : '';
        $status = isset($_POST['status']) ? '1' : '0';
        $phones = $_POST['phones'] ?? [];
        $display_hidden = $_POST['display_hidden'] ?? [];
        
        $valid_phones = [];
        $valid_display = [];
        
        foreach ($phones as $index => $phone) {
            $phone = trim($phone);
            if (!empty($phone)) {
                $valid_phones[] = $phone;
                
                // Get display status from hidden inputs
                $display_status = isset($display_hidden[$index]) ? $display_hidden[$index] : '1';
                $valid_display[] = $display_status;
            }
        }
        
        // Convert to comma-separated strings
        $phones_string = implode(',', $valid_phones);
        $display_string = implode(',', $valid_display);

        $other_detail = isset($_POST['other_detail']) ? validate_string($_POST['other_detail'], 1000) : '';
        $other_detail = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $other_detail);
        $other_detail = mb_convert_encoding($other_detail, "UTF-8", "auto");

        // Fetch existing images from database
        $existingImageArray = [];
        $stmtFetch = $conn->prepare("SELECT pet_ad_images FROM pet WHERE pet_ad_id = ?");
        $stmtFetch->bind_param("i", $serviceId);
        $stmtFetch->execute();
        $result = $stmtFetch->get_result();
        if ($row = $result->fetch_assoc()) {
            $existingImageArray = !empty($row['pet_ad_images']) ? explode(',', $row['pet_ad_images']) : [];
        }
        $stmtFetch->close();
        
        // Handle Additional Images
        $removedImages = json_decode($_POST['removedImages'] ?? '[]', true);
        $removedImages = is_array($removedImages) ? $removedImages : [];
        
        foreach ($removedImages as $removedImg) {
            $fullPath = "../admin/" . ltrim($removedImg, '/');
            if (file_exists($fullPath)) @unlink($fullPath);
        }
        
        $remainingImages = array_diff($existingImageArray, $removedImages);
        $uploadedImages = [];
        
        if (!empty($_FILES['fileImg']['tmp_name'][0])) {
            $allowedMime = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png'];
            $uploadDir = "../admin/assets/uploads/pet/add_images/";
            $watermarkPath = 'watermark.png'; 
        
            foreach ($_FILES['fileImg']['tmp_name'] as $i => $tmpPath) {
                if (!empty($tmpPath)) {
                    // Upload image
                    $path = secure_upload_update($tmpPath, $uploadDir, $allowedMime);
                   
                    // Resize image and get image data
                    $resizedImageData = resizeImage($path, 800, 75);
                    
                    // Save the resized image back to the same path
                    file_put_contents($path, $resizedImageData);
                   
                    // Add watermark after resizing
                    add_image_watermark($path, $watermarkPath);
                    $uploadedImages[] = str_replace("../admin/", "../admin/", $path);
                }
            }
        }
        
        $finalImages = array_merge($remainingImages, $uploadedImages);
        $finalImagesString = implode(',', $finalImages);

        // =====================
        // Update pet table
        // =====================
        $stmt1 = $conn->prepare("UPDATE pet SET 
            name=?, food_name=?, district=?, google_map_lat=?, google_map_lng=?, google_map_address=?, google_map_place_name=?, price=?, pet_ad_nearest_town=?, pet_ad_address=?,
            status=?, accessory_condition=?, brand=?, pet_ad_other_detail=?, pet_ad_images=? WHERE pet_ad_id=?");

        $stmt1->bind_param("sssssssssssssssi", 
            $name, $food_name, $distric, $google_map_lat, $google_map_lng, $google_map_address, $google_map_place_name, $product_price,
            $pet_ad_nearest_town, $Address,
            $status, $condition, $brand, $other_detail, $finalImagesString, $serviceId
        );
        $stmt1->execute();
        $stmt1->close();

        $stmt2 = $conn->prepare("UPDATE addpublisher SET phones = ?, phone_display = ? WHERE publisher_id = ?");

        $stmt2->bind_param("ssi", $phones_string, $display_string, $publisher_id);
        $stmt2->execute();
        $stmt2->close();

        // Generate slug
        $slug = generateSlug($name, $distric);
        $slug = makeUniqueSlug($slug, $conn);

        
        $stmt3 = $conn->prepare("UPDATE allads SET slug = ? WHERE each_category_id = ? AND category_code = 'pet'");
        
        $stmt3->bind_param("si", $slug, $serviceId);
        $stmt3->execute();
        $stmt3->close();

        $conn->commit();
        redirect($admin_panel_url, "Pet Food Ad Updated Successfully.");
    } catch (Exception $e) {
        $_SESSION['error'] = $e->getMessage();
        $_SESSION['old_input'] = $_POST;
        header("Location: " . $_SERVER['HTTP_REFERER']);
        exit();
    }
}


//houseforsale addition

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['houseforsale_ad_category']) && !isset($_POST['propertyhouseupdateService'])) {

    try {
        
        validate_csrf();
         $text_fields = [
            $_POST['name'] ?? '',
            $_POST['property_ad_Land_size'] ?? '',
            $_POST['product_price'] ?? '',
            $_POST['property_ad_Property_Size'] ?? '',
            $_POST['property_ad_nearest_town'] ?? '',
            $_POST['Address'] ?? '',
            $_POST['other_detail'] ?? ''
        
        ];

        $found_prohibited_word = '';
        foreach ($text_fields as $field) {
            foreach ($prohibited_words as $badword) {
                if (stripos($field, $badword) !== false) {
                    $found_prohibited_word = $badword;
                    break 2;
                }
            }
        }

        if ($found_prohibited_word) {
            $_SESSION['error'] = "Your ad contains prohibited content ('{$found_prohibited_word}'). Please remove it and try again.";
            header("Location: {$_SERVER['HTTP_REFERER']}");
            exit();
        }
        
        $addcategory = 'property';
        $name = isset($_POST['name']) ? validate_string($_POST['name']): '';
        $property_ad_Land_size = isset($_POST['property_ad_Land_size']) ? validate_string($_POST['property_ad_Land_size']): '';
        $product_price = isset($_POST['product_price']) ? validate_string($_POST['product_price']): '';
        $distric = isset($_POST['distric']) ? validate_string($_POST['distric']): '';
        $roomcount = isset($_POST['roomcount']) ? validate_string($_POST['roomcount']): '';
        $kitchencount = isset($_POST['kitchencount']) ? validate_string($_POST['kitchencount']): '';
        $bathroomcount = isset($_POST['bathroomcount']) ? validate_string($_POST['bathroomcount']): '';
        $number_of_floors = isset($_POST['number_of_floors']) ? validate_string($_POST['number_of_floors']): '';
        $property_ad_Property_Size = isset($_POST['property_ad_Property_Size']) ? validate_string($_POST['property_ad_Property_Size']): '';
        $google_map_lat = isset($_POST['google_map_lat']) ? mysqli_real_escape_string($conn, $_POST['google_map_lat']) : NULL;
        $google_map_lng = isset($_POST['google_map_lng']) ? mysqli_real_escape_string($conn, $_POST['google_map_lng']) : NULL;
        $google_map_address = isset($_POST['google_map_address']) ? mysqli_real_escape_string($conn, $_POST['google_map_address']) : NULL;
        $google_map_place_name = isset($_POST['google_map_place_name']) ? mysqli_real_escape_string($conn, $_POST['google_map_place_name']) : NULL;
        $property_ad_nearest_town = isset($_POST['property_ad_nearest_town']) ? validate_string($_POST['property_ad_nearest_town']): '';
        $Address = isset($_POST['Address']) ? validate_string($_POST['Address']): '';
        $manual_facilities_raw = $_POST['manual_facilities'] ?? ''; 
        $manual_facilities_raw = is_array($manual_facilities_raw) ? implode(',', $manual_facilities_raw) : $manual_facilities_raw;
        $mannual_facilities_last = array_filter(array_map('trim', explode(',', $manual_facilities_raw)));
        $auto_facilities = $_POST['auto_facilities'] ?? [];
        $auto_facilities_last = array_map('trim', $auto_facilities);
        $other_detail = isset($_POST['other_detail']) ? validate_string($_POST['other_detail']): '';
        $other_detail = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $other_detail); 
        $other_detail = mb_convert_encoding($other_detail, "UTF-8", "auto");
        $phones = $_POST['phones'] ?? [];
        $display_hidden = $_POST['display_hidden'] ?? [];
        
        $valid_phones = [];
        $valid_display = [];
        
        foreach ($phones as $index => $phone) {
            $phone = trim($phone);
            if (!empty($phone)) {
                $valid_phones[] = $phone;
                
                // Get display status from hidden inputs
                $display_status = isset($display_hidden[$index]) ? $display_hidden[$index] : '1';
                $valid_display[] = $display_status;
            }
        }
        
        // Convert to comma-separated strings
        $phones_string = implode(',', $valid_phones);
        $display_string = implode(',', $valid_display);
        $selected_duration = isset($_POST['date_of_exp']) ? validate_string($_POST['date_of_exp']) : 'two_month';   
        $pricing = [
            'one_week'   => 400.00,
            'two_week'   => 600.00,
            'one_month'  => 800.00,
            'two_month'  => 1400.00,
        ];
        
        if (!isset($pricing[$selected_duration])) {
            throw new InvalidArgumentException("Invalid duration selected");
        }
        
        $price = $pricing[$selected_duration];
        $daysMap = ['one_week' => 7, 'two_week' => 14, 'one_month' => 30, 'two_month' => 60];
        $expirationDate = date("Y-m-d", strtotime("+" . $daysMap[$selected_duration] . " days"));

        $imagePaths = [];
        $hashes = [];
        
        $tempImagesDir = "../admin/assets/uploads/temp_uploads/property/add_images/";
        
        // Process removed images
        $removedImages = $_POST['removed_images'] ?? [];
        $removedImages = array_unique($removedImages);
        $removedHashes = [];
        
        foreach ($removedImages as $removedPath) {
            if (file_exists($removedPath)) {
                $removedHashes[] = md5_file($removedPath);
                unlink($removedPath);
            }
        }
        
        // Include remaining existing images (not removed)
        $existingImages = $_POST['existing_images'] ?? [];
        $existingImages = array_unique($existingImages);
        
        foreach ($existingImages as $path) {
            if (file_exists($path)) {
                $hash = md5_file($path);
                if (!in_array($hash, $removedHashes) && !in_array($hash, $hashes)) {
                    $imagePaths[] = $path;
                    $hashes[] = $hash;
                }
            }
        }
        
        // Handle new uploads (NO size/type/count checks on PHP)
        if (!empty($_FILES['images']['tmp_name'][0])) {
        
            foreach ($_FILES['images']['tmp_name'] as $key => $tmpName) {
        
                if ($_FILES['images']['error'][$key] === UPLOAD_ERR_OK) {
        
                    $hash = md5_file($tmpName);
        
                    // Skip duplicates
                    if (in_array($hash, $hashes)) {
                        continue;
                    }
        
                    // Upload (JS already checks type & size)
                    $uploadedPath = secure_upload(
                        $tmpName,
                        $tempImagesDir
                    );
        
                    if ($uploadedPath) {
        
                        // Resize uploaded image
                        $resizedImageData = resizeImage($uploadedPath);
        
                        if ($resizedImageData !== false) {
                            file_put_contents($uploadedPath, $resizedImageData);
                        }
        
                        $imagePaths[] = $uploadedPath;
                        $hashes[] = $hash;
                    }
                }
            }
        }
        
        // Final clean list
        $imagePaths = array_values(array_unique($imagePaths));
    
    
            // Store in session for payment processing
            $_SESSION['pending_property'] = [
                'name' => $name,
                'property_ad_Land_size' => $property_ad_Land_size,
                'adnamecategory' =>$addcategory,
                'product_price' => $product_price,
                'distric' => $distric,
                'auto_facilities_last' => $auto_facilities_last,
                'mannual_facilities_last' => $mannual_facilities_last,
                'roomcount' => $roomcount,
                'bathroomcount' => $bathroomcount,
                'kitchencount' => $kitchencount,
                'number_of_floors' => $number_of_floors,
                'property_ad_Property_Size' => $property_ad_Property_Size,
                'property_ad_nearest_town' => $property_ad_nearest_town,
                'google_map_lat' => $google_map_lat,
                'google_map_lng' => $google_map_lng,
                'google_map_address' => $google_map_address,
                'google_map_place_name' => $google_map_place_name,
                'Address' => $Address,
                'other_detail' => $other_detail,
                'images' => $imagePaths,
                'publisher_id' => $publisher_id,
                'expirationDate' => $expirationDate,
                'price' => $price,
                'phones' => $phones_string,          
                'phone_display' => $display_string, 
                'subaddcategory' => 'House For Sale Ad'
            ];
    
              // Count the number of ads published by this publisher
            $query = "SELECT COUNT(*) as total FROM property WHERE publisher_id = ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("i", $publisher_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();
            $adcount = $row['total'];
            
            // Decide whether to redirect to payment or success page
            if ($adcount >= 10) {
                header("Location: payment.php?addcategory=" . urlencode($addcategory));
        
            } else {
                header("Location: houseforsale_payment_success.php?status=success");
            }
            exit();

    $processingId = 'proc_' . uniqid() . '_' . time();
    
    // Store processing info
    $_SESSION['processing'][$processingId] = [
        'status' => 'processing',
        'adcount' => $adcount,
        'redirect_to' => ($adcount >= 10) ? 'payment.php' : 'houseforsale_payment_success.php',
        'addcategory' => $addcategory,
        'created_at' => time(),
        'expires_at' => time() + 300 // 5 minutes
    ];
    
    // Determine redirect URL
    $redirectUrl = ($adcount >= 10) 
        ? "payment.php?addcategory=" . urlencode($addcategory) . "&processing_id=" . $processingId
        : "houseforsale_payment_success.php?status=success&processing_id=" . $processingId;
    
    // For AJAX requests, return JSON
    if ($isAjax) {
        header('Content-Type: application/json');
        echo json_encode([
            'status' => 'success',
            'message' => 'Ad submitted successfully',
            'redirect' => $redirectUrl,
            'processing_id' => $processingId,
            'requires_payment' => ($adcount >= 10)
        ]);
        exit();
    } else {
        // Traditional form submission
        header("Location: " . $redirectUrl);
        exit();
    }
    
        } catch (Exception $e) {
    $_SESSION['error'] = $e->getMessage();

    $_SESSION['old_input'] = $_POST;

    // Redirect back to the form page
    header("Location: " . $_SERVER['HTTP_REFERER']); // or manually to the form page
    exit();
}
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['propertyhouseupdateService'])) {

    try {
         $text_fields = [
            $_POST['name'] ?? '',
            $_POST['property_ad_Land_size'] ?? '',
            $_POST['product_price'] ?? '',
            $_POST['property_ad_Property_Size'] ?? '',
            $_POST['property_ad_nearest_town'] ?? '',
            $_POST['Address'] ?? '',
            $_POST['other_detail'] ?? ''
        
        ];

        $found_prohibited_word = '';
        foreach ($text_fields as $field) {
            foreach ($prohibited_words as $badword) {
                if (stripos($field, $badword) !== false) {
                    $found_prohibited_word = $badword;
                    break 2;
                }
            }
        }

        if ($found_prohibited_word) {
            $_SESSION['error'] = "Your ad contains prohibited content ('{$found_prohibited_word}'). Please remove it and try again.";
            header("Location: {$_SERVER['HTTP_REFERER']}");
            exit();
        }
        
        $conn->begin_transaction();
        $serviceId = isset($_POST['property_ad_id']) ? validate_int($_POST['property_ad_id']) : 0;
        $status = isset($_POST['status']) ? '1' : '0';
        $phones = $_POST['phones'] ?? [];
        $display_hidden = $_POST['display_hidden'] ?? [];
        
        $valid_phones = [];
        $valid_display = [];
        
        foreach ($phones as $index => $phone) {
            $phone = trim($phone);
            if (!empty($phone)) {
                $valid_phones[] = $phone;
                
                // Get display status from hidden inputs
                $display_status = isset($display_hidden[$index]) ? $display_hidden[$index] : '1';
                $valid_display[] = $display_status;
            }
        }
        
        // Convert to comma-separated strings
        $phones_string = implode(',', $valid_phones);
        $display_string = implode(',', $valid_display);
        $name = isset($_POST['name']) ? validate_string($_POST['name']): '';
        $property_ad_land_size = isset($_POST['property_ad_land_size']) ? validate_string($_POST['property_ad_land_size']): '';
        $product_price = isset($_POST['product_price']) ? validate_string($_POST['product_price']): '';
        $distric = isset($_POST['distric']) ? validate_string($_POST['distric']): '';
        $roomcount = isset($_POST['roomcount']) ? validate_string($_POST['roomcount']): '';
        $kitchencount = isset($_POST['kitchencount']) ? validate_string($_POST['kitchencount']): '';
        $bathroomcount = isset($_POST['bathroomcount']) ? validate_string($_POST['bathroomcount']): '';
        $numberoffloor = isset($_POST['numberoffloor']) ? validate_string($_POST['numberoffloor']): '';
        $property_ad_Property_Size = isset($_POST['property_ad_Property_Size']) ? validate_string($_POST['property_ad_Property_Size']): '';
        $google_map_lat = isset($_POST['google_map_lat']) ? mysqli_real_escape_string($conn, $_POST['google_map_lat']) : NULL;
        $google_map_lng = isset($_POST['google_map_lng']) ? mysqli_real_escape_string($conn, $_POST['google_map_lng']) : NULL;
        $google_map_address = isset($_POST['google_map_address']) ? mysqli_real_escape_string($conn, $_POST['google_map_address']) : NULL;
        $google_map_place_name = isset($_POST['google_map_place_name']) ? mysqli_real_escape_string($conn, $_POST['google_map_place_name']) : NULL;
        $property_ad_nearest_town = isset($_POST['property_ad_nearest_town']) ? validate_string($_POST['property_ad_nearest_town']): '';
        $Address = isset($_POST['Address']) ? validate_string($_POST['Address']): '';

        $manual_facilities_raw = $_POST['manual_facilities'] ?? ($_POST['mannual_facilities'] ?? ''); // tolerate both keys
        if (is_array($manual_facilities_raw)) {
            $manual_arr = $manual_facilities_raw;
        } else {
            $manual_arr = array_filter(array_map('trim', explode(',', (string)$manual_facilities_raw)));
        }
        $mannual_facilities_last_inserting = implode(',', array_filter(array_map('trim', (array)$manual_arr)));

        $auto_facilities = $_POST['auto_facilities'] ?? [];
        if (is_string($auto_facilities)) {
            $auto_facilities = array_filter(array_map('trim', explode(',', $auto_facilities)));
        } else {
            $auto_facilities = array_map('trim', (array)$auto_facilities);
        }
        $auto_facilities_last_inserting = implode(',', array_filter($auto_facilities));

        $other_detail = isset($_POST['other_detail']) ? validate_string($_POST['other_detail']): '';
        $other_detail = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $other_detail); 
        $other_detail = mb_convert_encoding($other_detail, "UTF-8", "auto");

        // Fetch existing images from database
        $existingImageArray = [];
        $stmtFetch = $conn->prepare("SELECT property_ad_images FROM property WHERE property_ad_id = ?");
        $stmtFetch->bind_param("i", $serviceId);
        $stmtFetch->execute();
        $result = $stmtFetch->get_result();
        if ($row = $result->fetch_assoc()) {
            $existingImageArray = !empty($row['property_ad_images']) ? explode(',', $row['property_ad_images']) : [];
        }
        $stmtFetch->close();
        
        // Handle Additional Images
        $removedImages = json_decode($_POST['removedImages'] ?? '[]', true);
        $removedImages = is_array($removedImages) ? $removedImages : [];
        
        foreach ($removedImages as $removedImg) {
            $fullPath = "../admin/" . ltrim($removedImg, '/');
            if (file_exists($fullPath)) @unlink($fullPath);
        }
        
        $remainingImages = array_diff($existingImageArray, $removedImages);
        $uploadedImages = [];
        
        if (!empty($_FILES['fileImg']['tmp_name'][0])) {
            $allowedMime = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png'];
            $uploadDir = "../admin/assets/uploads/property/add_images/";
            $watermarkPath = 'watermark.png'; 
        
            foreach ($_FILES['fileImg']['tmp_name'] as $i => $tmpPath) {
                if (!empty($tmpPath)) {
                    // Upload image
                    $path = secure_upload_update($tmpPath, $uploadDir, $allowedMime);
                   
                    // Resize image and get image data
                    $resizedImageData = resizeImage($path, 800, 75);
                    
                    // Save the resized image back to the same path
                    file_put_contents($path, $resizedImageData);
                   
                    // Add watermark after resizing
                    add_image_watermark($path, $watermarkPath);
                    $uploadedImages[] = str_replace("../admin/", "../admin/", $path);
                }
            }
        }
        
        $finalImages = array_merge($remainingImages, $uploadedImages);
        $finalImagesString = implode(',', $finalImages);
        // =====================
        // Update property table
        // =====================
        $stmt1 = $conn->prepare("UPDATE property SET 
            name=?, price=?, district=?, property_ad_Land_size=?, property_ad_Property_Size=?, google_map_lat=?, google_map_lng=?, google_map_address=?, google_map_place_name=?,
            status=?, property_ad_nearest_town=?, property_ad_address=?, property_ad_images=?, roomcount=?, bathroomcount=?, numberoffloor=?,
            kitchencount=?, mannual_facilities=?, auto_facilities=?, property_ad_other_detail=? WHERE property_ad_id =?");

        $stmt1->bind_param("ssssssssssssssssssssi", 
            $name, $product_price, $distric, $property_ad_land_size, $property_ad_Property_Size, $google_map_lat, $google_map_lng, $google_map_address, $google_map_place_name,
            $status, $property_ad_nearest_town, $Address, $finalImagesString, $roomcount, $bathroomcount, $numberoffloor,
            $kitchencount, $mannual_facilities_last_inserting, $auto_facilities_last_inserting, $other_detail, $serviceId
        );
        $stmt1->execute();
        $stmt1->close();   
        
        $stmt2 = $conn->prepare("UPDATE addpublisher SET phones = ?, phone_display = ? WHERE publisher_id = ?");

        $stmt2->bind_param("ssi", $phones_string, $display_string, $publisher_id);
        $stmt2->execute();
        $stmt2->close();
        
        $stmt2 = $conn->prepare("UPDATE addpublisher SET phones = ?, phone_display = ? WHERE publisher_id = ?");

        $stmt2->bind_param("ssi", $phones_string, $display_string, $publisher_id);
        $stmt2->execute();
        $stmt2->close();

        // Generate slug
        $slug = generateSlug($name, $distric);
        $slug = makeUniqueSlug($slug, $conn);

        
        $stmt3 = $conn->prepare("UPDATE allads SET slug = ? WHERE each_category_id = ? AND category_code = 'property'");
        
        $stmt3->bind_param("si", $slug, $serviceId);
        $stmt3->execute();
        $stmt3->close();

        $conn->commit();
        redirect($admin_panel_url, "House For Sale Advertisment Updated Successfully");
    } catch (Exception $e) {
        $_SESSION['error'] = $e->getMessage();
        $_SESSION['old_input'] = $_POST;
        header("Location: " . $_SERVER['HTTP_REFERER']);
        exit();
    }
}




//house for rent addition

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['houseforrent_ad_category']) && !isset($_POST['propertyhouserentupdateService'])) {

    try {
        
        validate_csrf();
         $text_fields = [
            $_POST['name'] ?? '',
            $_POST['property_ad_Land_size'] ?? '',
            $_POST['product_price'] ?? '',
            $_POST['property_ad_Property_Size'] ?? '',
            $_POST['property_ad_nearest_town'] ?? '',
            $_POST['Address'] ?? '',
            $_POST['other_detail'] ?? ''
        
        ];

        $found_prohibited_word = '';
        foreach ($text_fields as $field) {
            foreach ($prohibited_words as $badword) {
                if (stripos($field, $badword) !== false) {
                    $found_prohibited_word = $badword;
                    break 2;
                }
            }
        }

        if ($found_prohibited_word) {
            $_SESSION['error'] = "Your ad contains prohibited content ('{$found_prohibited_word}'). Please remove it and try again.";
            header("Location: {$_SERVER['HTTP_REFERER']}");
            exit();
        }
        
        $addcategory = 'property';
        $name = isset($_POST['name']) ? validate_string($_POST['name']): '';
        $property_ad_Land_size = isset($_POST['property_ad_Land_size']) ? validate_string($_POST['property_ad_Land_size']): '';
        $product_price = isset($_POST['product_price']) ? validate_string($_POST['product_price']): '';
        $distric = isset($_POST['distric']) ? validate_string($_POST['distric']): '';
        $roomcount = isset($_POST['roomcount']) ? validate_string($_POST['roomcount']): '';
        $bathroomcount = isset($_POST['bathroomcount']) ? validate_string($_POST['bathroomcount']): '';
        $kitchencount = isset($_POST['kitchencount']) ? validate_string($_POST['kitchencount']): '';
        $number_of_floors = isset($_POST['number_of_floors']) ? validate_string($_POST['number_of_floors']): '';
        $property_ad_Property_Size = isset($_POST['property_ad_Property_Size']) ? validate_string($_POST['property_ad_Property_Size']): '';
        $google_map_lat = isset($_POST['google_map_lat']) ? mysqli_real_escape_string($conn, $_POST['google_map_lat']) : NULL;
        $google_map_lng = isset($_POST['google_map_lng']) ? mysqli_real_escape_string($conn, $_POST['google_map_lng']) : NULL;
        $google_map_address = isset($_POST['google_map_address']) ? mysqli_real_escape_string($conn, $_POST['google_map_address']) : NULL;
        $google_map_place_name = isset($_POST['google_map_place_name']) ? mysqli_real_escape_string($conn, $_POST['google_map_place_name']) : NULL;        
        $property_ad_nearest_town = isset($_POST['property_ad_nearest_town']) ? validate_string($_POST['property_ad_nearest_town']): '';
        $Address = isset($_POST['Address']) ? validate_string($_POST['Address']): '';
        $manual_facilities_raw = $_POST['manual_facilities'] ?? ''; 
        $manual_facilities_raw = is_array($manual_facilities_raw) ? implode(',', $manual_facilities_raw) : $manual_facilities_raw;
        $mannual_facilities_last = array_filter(array_map('trim', explode(',', $manual_facilities_raw)));
        $auto_facilities = $_POST['auto_facilities'] ?? [];
        $auto_facilities_last = array_map('trim', $auto_facilities);
        $other_detail = isset($_POST['other_detail']) ? validate_string($_POST['other_detail']): '';
        $other_detail = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $other_detail); 
        $other_detail = mb_convert_encoding($other_detail, "UTF-8", "auto");
        $phones = $_POST['phones'] ?? [];
        $display_hidden = $_POST['display_hidden'] ?? [];
        
        $valid_phones = [];
        $valid_display = [];
        
        foreach ($phones as $index => $phone) {
            $phone = trim($phone);
            if (!empty($phone)) {
                $valid_phones[] = $phone;
                
                // Get display status from hidden inputs
                $display_status = isset($display_hidden[$index]) ? $display_hidden[$index] : '1';
                $valid_display[] = $display_status;
            }
        }
        
        // Convert to comma-separated strings
        $phones_string = implode(',', $valid_phones);
        $display_string = implode(',', $valid_display);
        $selected_duration = isset($_POST['date_of_exp']) ? validate_string($_POST['date_of_exp']) : 'two_month';   
        $pricing = [
            'one_week'   => 400.00,
            'two_week'   => 600.00,
            'one_month'  => 800.00,
            'two_month'  => 1400.00,
        ];
        
        if (!isset($pricing[$selected_duration])) {
            throw new InvalidArgumentException("Invalid duration selected");
        }
        
        $price = $pricing[$selected_duration];
        $daysMap = ['one_week' => 7, 'two_week' => 14, 'one_month' => 30, 'two_month' => 60];
        $expirationDate = date("Y-m-d", strtotime("+" . $daysMap[$selected_duration] . " days"));

        // Process additional images
        $imagePaths = [];
        $hashes = [];
        
        $tempImagesDir = "../admin/assets/uploads/temp_uploads/property/add_images/";
        
        // Process removed images
        $removedImages = $_POST['removed_images'] ?? [];
        $removedImages = array_unique($removedImages);
        $removedHashes = [];
        
        foreach ($removedImages as $removedPath) {
            if (file_exists($removedPath)) {
                $removedHashes[] = md5_file($removedPath);
                unlink($removedPath);
            }
        }
        
        // Include remaining existing images (not removed)
        $existingImages = $_POST['existing_images'] ?? [];
        $existingImages = array_unique($existingImages);
        
        foreach ($existingImages as $path) {
            if (file_exists($path)) {
                $hash = md5_file($path);
                if (!in_array($hash, $removedHashes) && !in_array($hash, $hashes)) {
                    $imagePaths[] = $path;
                    $hashes[] = $hash;
                }
            }
        }
        
        // Handle new uploads (NO size/type/count checks on PHP)
        if (!empty($_FILES['images']['tmp_name'][0])) {
        
            foreach ($_FILES['images']['tmp_name'] as $key => $tmpName) {
        
                if ($_FILES['images']['error'][$key] === UPLOAD_ERR_OK) {
        
                    $hash = md5_file($tmpName);
        
                    // Skip duplicates
                    if (in_array($hash, $hashes)) {
                        continue;
                    }
        
                    // Upload (JS already checks type & size)
                    $uploadedPath = secure_upload(
                        $tmpName,
                        $tempImagesDir
                    );
        
                    if ($uploadedPath) {
        
                        // Resize uploaded image
                        $resizedImageData = resizeImage($uploadedPath);
        
                        if ($resizedImageData !== false) {
                            file_put_contents($uploadedPath, $resizedImageData);
                        }
        
                        $imagePaths[] = $uploadedPath;
                        $hashes[] = $hash;
                    }
                }
            }
        }
        
        // Final clean list
        $imagePaths = array_values(array_unique($imagePaths));
    
            // Store in session for payment processing
            $_SESSION['pending_property'] = [
                'name' => $name,
                'property_ad_Land_size' => $property_ad_Land_size,
                'adnamecategory' =>$addcategory,
                'product_price' => $product_price,
                'distric' => $distric,
                'auto_facilities_last' => $auto_facilities_last,
                'mannual_facilities_last' => $mannual_facilities_last,
                'roomcount' => $roomcount,
                'kitchencount' => $kitchencount,
                'number_of_floors' => $number_of_floors,
                'bathroomcount' => $bathroomcount,
                'property_ad_Property_Size' => $property_ad_Property_Size,
                'property_ad_nearest_town' => $property_ad_nearest_town,
                'google_map_lat' => $google_map_lat,
                'google_map_lng' => $google_map_lng,
                'google_map_address' => $google_map_address,
                'google_map_place_name' => $google_map_place_name,
                'Address' => $Address,
                'other_detail' => $other_detail,
                'images' => $imagePaths,
                'publisher_id' => $publisher_id,
                'expirationDate' => $expirationDate,
                'price' => $price,
                'phones' => $phones_string,          
                'phone_display' => $display_string, 
                'subaddcategory' => 'House For Rent Ad'
            ];
    
              // Count the number of ads published by this publisher
            $query = "SELECT COUNT(*) as total FROM property WHERE publisher_id = ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("i", $publisher_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();
            $adcount = $row['total'];
            
            // Decide whether to redirect to payment or success page
            if ($adcount >= 10) {
                header("Location: payment.php?addcategory=" . urlencode($addcategory));
        
            } else {
                header("Location: houseforrent_payment_success.php?status=success");
            }
            exit();

            $processingId = 'proc_' . uniqid() . '_' . time();
    
    // Store processing info
    $_SESSION['processing'][$processingId] = [
        'status' => 'processing',
        'adcount' => $adcount,
        'redirect_to' => ($adcount >= 10) ? 'payment.php' : 'houseforrent_payment_success.php',
        'addcategory' => $addcategory,
        'created_at' => time(),
        'expires_at' => time() + 300 // 5 minutes
    ];
    
    // Determine redirect URL
    $redirectUrl = ($adcount >= 10) 
        ? "payment.php?addcategory=" . urlencode($addcategory) . "&processing_id=" . $processingId
        : "houseforrent_payment_success.php?status=success&processing_id=" . $processingId;
    
    // For AJAX requests, return JSON
    if ($isAjax) {
        header('Content-Type: application/json');
        echo json_encode([
            'status' => 'success',
            'message' => 'Ad submitted successfully',
            'redirect' => $redirectUrl,
            'processing_id' => $processingId,
            'requires_payment' => ($adcount >= 10)
        ]);
        exit();
    } else {
        // Traditional form submission
        header("Location: " . $redirectUrl);
        exit();
    }
    
        } catch (Exception $e) {
    $_SESSION['error'] = $e->getMessage();

    $_SESSION['old_input'] = $_POST;

    // Redirect back to the form page
    header("Location: " . $_SERVER['HTTP_REFERER']); // or manually to the form page
    exit();
}
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['propertyhouserentupdateService'])) {

    try {
         $text_fields = [
            $_POST['name'] ?? '',
            $_POST['property_ad_Land_size'] ?? '',
            $_POST['product_price'] ?? '',
            $_POST['property_ad_Property_Size'] ?? '',
            $_POST['property_ad_nearest_town'] ?? '',
            $_POST['Address'] ?? '',
            $_POST['other_detail'] ?? ''
        
        ];

        $found_prohibited_word = '';
        foreach ($text_fields as $field) {
            foreach ($prohibited_words as $badword) {
                if (stripos($field, $badword) !== false) {
                    $found_prohibited_word = $badword;
                    break 2;
                }
            }
        }

        if ($found_prohibited_word) {
            $_SESSION['error'] = "Your ad contains prohibited content ('{$found_prohibited_word}'). Please remove it and try again.";
            header("Location: {$_SERVER['HTTP_REFERER']}");
            exit();
        }
        
        $conn->begin_transaction();
        $serviceId = isset($_POST['property_ad_id']) ? validate_int($_POST['property_ad_id']) : 0;
        $status = isset($_POST['status']) ? '1' : '0';
        $phones = $_POST['phones'] ?? [];
        $display_hidden = $_POST['display_hidden'] ?? [];
        
        $valid_phones = [];
        $valid_display = [];
        
        foreach ($phones as $index => $phone) {
            $phone = trim($phone);
            if (!empty($phone)) {
                $valid_phones[] = $phone;
                
                // Get display status from hidden inputs
                $display_status = isset($display_hidden[$index]) ? $display_hidden[$index] : '1';
                $valid_display[] = $display_status;
            }
        }
        
        // Convert to comma-separated strings
        $phones_string = implode(',', $valid_phones);
        $display_string = implode(',', $valid_display);
        $name = isset($_POST['name']) ? validate_string($_POST['name']): '';
        $property_ad_Land_Size = isset($_POST['property_ad_Land_Size']) ? validate_string($_POST['property_ad_Land_Size']): '';
        $product_price = isset($_POST['product_price']) ? validate_string($_POST['product_price']): '';
        $distric = isset($_POST['distric']) ? validate_string($_POST['distric']): '';
        $roomcount = isset($_POST['roomcount']) ? validate_string($_POST['roomcount']): '';
        $kitchencount = isset($_POST['kitchencount']) ? validate_string($_POST['kitchencount']): '';
        $bathroomcount = isset($_POST['bathroomcount']) ? validate_string($_POST['bathroomcount']): '';
        $numberoffloor = isset($_POST['numberoffloor']) ? validate_string($_POST['numberoffloor']): '';
        $property_ad_Property_Size = isset($_POST['property_ad_Property_Size']) ? validate_string($_POST['property_ad_Property_Size']): '';
        $google_map_lat = isset($_POST['google_map_lat']) ? mysqli_real_escape_string($conn, $_POST['google_map_lat']) : NULL;
        $google_map_lng = isset($_POST['google_map_lng']) ? mysqli_real_escape_string($conn, $_POST['google_map_lng']) : NULL;
        $google_map_address = isset($_POST['google_map_address']) ? mysqli_real_escape_string($conn, $_POST['google_map_address']) : NULL;
        $google_map_place_name = isset($_POST['google_map_place_name']) ? mysqli_real_escape_string($conn, $_POST['google_map_place_name']) : NULL;
        $property_ad_nearest_town = isset($_POST['property_ad_nearest_town']) ? validate_string($_POST['property_ad_nearest_town']): '';
         $Address = isset($_POST['Address']) ? validate_string($_POST['Address']): '';

        $manual_facilities_raw = $_POST['manual_facilities'] ?? ($_POST['mannual_facilities'] ?? ''); // tolerate both keys
        if (is_array($manual_facilities_raw)) {
            $manual_arr = $manual_facilities_raw;
        } else {
            $manual_arr = array_filter(array_map('trim', explode(',', (string)$manual_facilities_raw)));
        }
        $mannual_facilities_last_inserting = implode(',', array_filter(array_map('trim', (array)$manual_arr)));

        $auto_facilities = $_POST['auto_facilities'] ?? [];
        if (is_string($auto_facilities)) {
            $auto_facilities = array_filter(array_map('trim', explode(',', $auto_facilities)));
        } else {
            $auto_facilities = array_map('trim', (array)$auto_facilities);
        }
        $auto_facilities_last_inserting = implode(',', array_filter($auto_facilities));

        $other_detail = isset($_POST['other_detail']) ? validate_string($_POST['other_detail']): '';
        $other_detail = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $other_detail); 
        $other_detail = mb_convert_encoding($other_detail, "UTF-8", "auto");
// ...existing code...

        // Fetch existing images from database
        $existingImageArray = [];
        $stmtFetch = $conn->prepare("SELECT property_ad_images FROM property WHERE property_ad_id = ?");
        $stmtFetch->bind_param("i", $serviceId);
        $stmtFetch->execute();
        $result = $stmtFetch->get_result();
        if ($row = $result->fetch_assoc()) {
            $existingImageArray = !empty($row['property_ad_images']) ? explode(',', $row['property_ad_images']) : [];
        }
        $stmtFetch->close();
        
        // Handle Additional Images
        $removedImages = json_decode($_POST['removedImages'] ?? '[]', true);
        $removedImages = is_array($removedImages) ? $removedImages : [];
        
        foreach ($removedImages as $removedImg) {
            $fullPath = "../admin/" . ltrim($removedImg, '/');
            if (file_exists($fullPath)) @unlink($fullPath);
        }
        
        $remainingImages = array_diff($existingImageArray, $removedImages);
        $uploadedImages = [];
        
        if (!empty($_FILES['fileImg']['tmp_name'][0])) {
            $allowedMime = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png'];
            $uploadDir = "../admin/assets/uploads/property/add_images/";
            $watermarkPath = 'watermark.png'; 
        
            foreach ($_FILES['fileImg']['tmp_name'] as $i => $tmpPath) {
                if (!empty($tmpPath)) {
                    // Upload image
                    $path = secure_upload_update($tmpPath, $uploadDir, $allowedMime);
                   
                    // Resize image and get image data
                    $resizedImageData = resizeImage($path, 800, 75);
                    
                    // Save the resized image back to the same path
                    file_put_contents($path, $resizedImageData);
                   
                    // Add watermark after resizing
                    add_image_watermark($path, $watermarkPath);
                    $uploadedImages[] = str_replace("../admin/", "../admin/", $path);
                }
            }
        }
        
        $finalImages = array_merge($remainingImages, $uploadedImages);
        $finalImagesString = implode(',', $finalImages);

        // =====================
        // Update property table
        // =====================
        $stmt1 = $conn->prepare("UPDATE property SET 
            name=?, price=?, district=?, property_ad_Land_size=?, property_ad_Property_Size=?, google_map_lat=?, google_map_lng=?, google_map_address=?, google_map_place_name=?,
            status=?, property_ad_nearest_town=?, property_ad_address=?, property_ad_images=?, roomcount=?, bathroomcount=?, numberoffloor=?,
            kitchencount=?, mannual_facilities=?, auto_facilities=?, property_ad_other_detail=? WHERE property_ad_id =?");

        $stmt1->bind_param("ssssssssssssssssssssi", 
            $name, $product_price, $distric, $property_ad_Land_Size, $property_ad_Property_Size, $google_map_lat, $google_map_lng, $google_map_address, $google_map_place_name,
            $status, $property_ad_nearest_town, $Address, $finalImagesString, $roomcount, $bathroomcount, $numberoffloor,
            $kitchencount, $mannual_facilities_last_inserting, $auto_facilities_last_inserting, $other_detail, $serviceId
        );
        $stmt1->execute();
        $stmt1->close();

        $stmt2 = $conn->prepare("UPDATE addpublisher SET phones = ?, phone_display = ? WHERE publisher_id = ?");

        $stmt2->bind_param("ssi", $phones_string, $display_string, $publisher_id);
        $stmt2->execute();
        $stmt2->close();

        // Generate slug
        $slug = generateSlug($name, $distric);
        $slug = makeUniqueSlug($slug, $conn);

        
        $stmt3 = $conn->prepare("UPDATE allads SET slug = ? WHERE each_category_id = ? AND category_code = 'property'");
        
        $stmt3->bind_param("si", $slug, $serviceId);
        $stmt3->execute();
        $stmt3->close();


        $conn->commit();
        redirect($admin_panel_url, "House For Rent Advertisment Updated Successfully");
    } catch (Exception $e) {
        $_SESSION['error'] = $e->getMessage();
        $_SESSION['old_input'] = $_POST;
        header("Location: " . $_SERVER['HTTP_REFERER']);
        exit();
    }
}

//annex for rent addition

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['annexforrent_ad_category']) && !isset($_POST['propertyannexupdateService'])) {

    try {
        
        validate_csrf();
         $text_fields = [
            $_POST['name'] ?? '',
            $_POST['property_ad_Land_size'] ?? '',
            $_POST['product_price'] ?? '',
            $_POST['property_ad_Property_Size'] ?? '',
            $_POST['property_ad_nearest_town'] ?? '',
            $_POST['Address'] ?? '',
            $_POST['other_detail'] ?? ''
        
        ];

        $found_prohibited_word = '';
        foreach ($text_fields as $field) {
            foreach ($prohibited_words as $badword) {
                if (stripos($field, $badword) !== false) {
                    $found_prohibited_word = $badword;
                    break 2;
                }
            }
        }

        if ($found_prohibited_word) {
            $_SESSION['error'] = "Your ad contains prohibited content ('{$found_prohibited_word}'). Please remove it and try again.";
            header("Location: {$_SERVER['HTTP_REFERER']}");
            exit();
        }
        
        $addcategory = 'property';
        $name = isset($_POST['name']) ? validate_string($_POST['name']): '';
        $property_ad_Land_size = isset($_POST['property_ad_Land_size']) ? validate_string($_POST['property_ad_Land_size']): '';
        $product_price = isset($_POST['product_price']) ? validate_string($_POST['product_price']): '';
        $distric = isset($_POST['distric']) ? validate_string($_POST['distric']): '';
        $roomcount = isset($_POST['roomcount']) ? validate_string($_POST['roomcount']): '';
        $bathroomcount = isset($_POST['bathroomcount']) ? validate_string($_POST['bathroomcount']): '';
        $kitchencount = isset($_POST['kitchencount']) ? validate_string($_POST['kitchencount']): '';
        $number_of_floors = isset($_POST['number_of_floors']) ? validate_string($_POST['number_of_floors']): '';
        $property_ad_Property_Size = isset($_POST['property_ad_Property_Size']) ? validate_string($_POST['property_ad_Property_Size']): '';
        $google_map_lat = isset($_POST['google_map_lat']) ? mysqli_real_escape_string($conn, $_POST['google_map_lat']) : NULL;
        $google_map_lng = isset($_POST['google_map_lng']) ? mysqli_real_escape_string($conn, $_POST['google_map_lng']) : NULL;
        $google_map_address = isset($_POST['google_map_address']) ? mysqli_real_escape_string($conn, $_POST['google_map_address']) : NULL;
        $google_map_place_name = isset($_POST['google_map_place_name']) ? mysqli_real_escape_string($conn, $_POST['google_map_place_name']) : NULL;        
        $property_ad_nearest_town = isset($_POST['property_ad_nearest_town']) ? validate_string($_POST['property_ad_nearest_town']): '';
        $Address = isset($_POST['Address']) ? validate_string($_POST['Address']): '';
        $manual_facilities_raw = $_POST['manual_facilities'] ?? ''; 
        $manual_facilities_raw = is_array($manual_facilities_raw) ? implode(',', $manual_facilities_raw) : $manual_facilities_raw;
        $mannual_facilities_last = array_filter(array_map('trim', explode(',', $manual_facilities_raw)));
        $auto_facilities = $_POST['auto_facilities'] ?? [];
        $auto_facilities_last = array_map('trim', $auto_facilities);
        $other_detail = isset($_POST['other_detail']) ? validate_string($_POST['other_detail']): '';
        $other_detail = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $other_detail); 
        $other_detail = mb_convert_encoding($other_detail, "UTF-8", "auto");
        $phones = $_POST['phones'] ?? [];
        $display_hidden = $_POST['display_hidden'] ?? [];
        
        $valid_phones = [];
        $valid_display = [];
        
        foreach ($phones as $index => $phone) {
            $phone = trim($phone);
            if (!empty($phone)) {
                $valid_phones[] = $phone;
                
                // Get display status from hidden inputs
                $display_status = isset($display_hidden[$index]) ? $display_hidden[$index] : '1';
                $valid_display[] = $display_status;
            }
        }
        
        // Convert to comma-separated strings
        $phones_string = implode(',', $valid_phones);
        $display_string = implode(',', $valid_display);
        $selected_duration = isset($_POST['date_of_exp']) ? validate_string($_POST['date_of_exp']) : 'two_month';   
        $pricing = [
            'one_week'   => 400.00,
            'two_week'   => 600.00,
            'one_month'  => 800.00,
            'two_month'  => 1400.00,
        ];
        
        if (!isset($pricing[$selected_duration])) {
            throw new InvalidArgumentException("Invalid duration selected");
        }
        
        $price = $pricing[$selected_duration];
        $daysMap = ['one_week' => 7, 'two_week' => 14, 'one_month' => 30, 'two_month' => 60];
        $expirationDate = date("Y-m-d", strtotime("+" . $daysMap[$selected_duration] . " days"));

        // Process additional images
        $imagePaths = [];
        $hashes = [];
        
        $tempImagesDir = "../admin/assets/uploads/temp_uploads/property/add_images/";
        
        // Process removed images
        $removedImages = $_POST['removed_images'] ?? [];
        $removedImages = array_unique($removedImages);
        $removedHashes = [];
        
        foreach ($removedImages as $removedPath) {
            if (file_exists($removedPath)) {
                $removedHashes[] = md5_file($removedPath);
                unlink($removedPath);
            }
        }
        
        // Include remaining existing images (not removed)
        $existingImages = $_POST['existing_images'] ?? [];
        $existingImages = array_unique($existingImages);
        
        foreach ($existingImages as $path) {
            if (file_exists($path)) {
                $hash = md5_file($path);
                if (!in_array($hash, $removedHashes) && !in_array($hash, $hashes)) {
                    $imagePaths[] = $path;
                    $hashes[] = $hash;
                }
            }
        }
        
        // Handle new uploads (NO size/type/count checks on PHP)
        if (!empty($_FILES['images']['tmp_name'][0])) {
        
            foreach ($_FILES['images']['tmp_name'] as $key => $tmpName) {
        
                if ($_FILES['images']['error'][$key] === UPLOAD_ERR_OK) {
        
                    $hash = md5_file($tmpName);
        
                    // Skip duplicates
                    if (in_array($hash, $hashes)) {
                        continue;
                    }
        
                    // Upload (JS already checks type & size)
                    $uploadedPath = secure_upload(
                        $tmpName,
                        $tempImagesDir
                    );
        
                    if ($uploadedPath) {
        
                        // Resize uploaded image
                        $resizedImageData = resizeImage($uploadedPath);
        
                        if ($resizedImageData !== false) {
                            file_put_contents($uploadedPath, $resizedImageData);
                        }
        
                        $imagePaths[] = $uploadedPath;
                        $hashes[] = $hash;
                    }
                }
            }
        }
        
        // Final clean list
        $imagePaths = array_values(array_unique($imagePaths));
    
    
            // Store in session for payment processing
            $_SESSION['pending_property'] = [
                'name' => $name,
                'property_ad_Land_size' => $property_ad_Land_size,
                'adnamecategory' =>$addcategory,
                'product_price' => $product_price,
                'distric' => $distric,
                'auto_facilities_last' => $auto_facilities_last,
                'mannual_facilities_last' => $mannual_facilities_last,
                'roomcount' => $roomcount,
                'kitchencount' => $kitchencount,
                'bathroomcount' => $bathroomcount,
                'number_of_floors' => $number_of_floors,
                'property_ad_Property_Size' => $property_ad_Property_Size,
                'property_ad_nearest_town' => $property_ad_nearest_town,
                'google_map_lat' => $google_map_lat,
                'google_map_lng' => $google_map_lng,
                'google_map_address' => $google_map_address,
                'google_map_place_name' => $google_map_place_name,
                'Address' => $Address,
                'other_detail' => $other_detail,
                'images' => $imagePaths,
                'publisher_id' => $publisher_id,
                'expirationDate' => $expirationDate,
                'price' => $price,
                'phones' => $phones_string,          
                'phone_display' => $display_string, 
                'subaddcategory' => 'Annex For Rent Ad'
            ];
    
              // Count the number of ads published by this publisher
            $query = "SELECT COUNT(*) as total FROM property WHERE publisher_id = ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("i", $publisher_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();
            $adcount = $row['total'];
            
            // Decide whether to redirect to payment or success page
            if ($adcount >= 10) {
                header("Location: payment.php?addcategory=" . urlencode($addcategory));
        
            } else {
                header("Location: annexforrent_payment_success.php?status=success");
            }
            exit();

            $processingId = 'proc_' . uniqid() . '_' . time();
    
    // Store processing info
    $_SESSION['processing'][$processingId] = [
        'status' => 'processing',
        'adcount' => $adcount,
        'redirect_to' => ($adcount >= 10) ? 'payment.php' : 'annexforrent_payment_success.php',
        'addcategory' => $addcategory,
        'created_at' => time(),
        'expires_at' => time() + 300 // 5 minutes
    ];
    
    // Determine redirect URL
    $redirectUrl = ($adcount >= 10) 
        ? "payment.php?addcategory=" . urlencode($addcategory) . "&processing_id=" . $processingId
        : "annexforrent_payment_success.php?status=success&processing_id=" . $processingId;
    
    // For AJAX requests, return JSON
    if ($isAjax) {
        header('Content-Type: application/json');
        echo json_encode([
            'status' => 'success',
            'message' => 'Ad submitted successfully',
            'redirect' => $redirectUrl,
            'processing_id' => $processingId,
            'requires_payment' => ($adcount >= 10)
        ]);
        exit();
    } else {
        // Traditional form submission
        header("Location: " . $redirectUrl);
        exit();
    }
    
        } catch (Exception $e) {
    $_SESSION['error'] = $e->getMessage();

    $_SESSION['old_input'] = $_POST;

    // Redirect back to the form page
    header("Location: " . $_SERVER['HTTP_REFERER']); // or manually to the form page
    exit();
}
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['propertyannexupdateService'])) {

    try {
         $text_fields = [
            $_POST['name'] ?? '',
            $_POST['property_ad_Land_size'] ?? '',
            $_POST['product_price'] ?? '',
            $_POST['property_ad_Property_Size'] ?? '',
            $_POST['property_ad_nearest_town'] ?? '',
            $_POST['Address'] ?? '',
            $_POST['other_detail'] ?? ''
        
        ];

        $found_prohibited_word = '';
        foreach ($text_fields as $field) {
            foreach ($prohibited_words as $badword) {
                if (stripos($field, $badword) !== false) {
                    $found_prohibited_word = $badword;
                    break 2;
                }
            }
        }

        if ($found_prohibited_word) {
            $_SESSION['error'] = "Your ad contains prohibited content ('{$found_prohibited_word}'). Please remove it and try again.";
            header("Location: {$_SERVER['HTTP_REFERER']}");
            exit();
        }
        
        $conn->begin_transaction();
        $serviceId = isset($_POST['property_ad_id']) ? validate_int($_POST['property_ad_id']) : 0;
        $status = isset($_POST['status']) ? '1' : '0';
        $phones = $_POST['phones'] ?? [];
        $display_hidden = $_POST['display_hidden'] ?? [];
        
        $valid_phones = [];
        $valid_display = [];
        
        foreach ($phones as $index => $phone) {
            $phone = trim($phone);
            if (!empty($phone)) {
                $valid_phones[] = $phone;
                
                // Get display status from hidden inputs
                $display_status = isset($display_hidden[$index]) ? $display_hidden[$index] : '1';
                $valid_display[] = $display_status;
            }
        }
        
        // Convert to comma-separated strings
        $phones_string = implode(',', $valid_phones);
        $display_string = implode(',', $valid_display);
        $name = isset($_POST['name']) ? validate_string($_POST['name']): '';
        $property_ad_Land_Size = isset($_POST['property_ad_Land_Size']) ? validate_string($_POST['property_ad_Land_Size']): '';
        $product_price = isset($_POST['product_price']) ? validate_string($_POST['product_price']): '';
        $distric = isset($_POST['distric']) ? validate_string($_POST['distric']): '';
        $roomcount = isset($_POST['roomcount']) ? validate_string($_POST['roomcount']): '';
        $kitchencount = isset($_POST['kitchencount']) ? validate_string($_POST['kitchencount']): '';
        $number_of_floors = isset($_POST['number_of_floors']) ? validate_string($_POST['number_of_floors']): '';
        $property_ad_Property_Size = isset($_POST['property_ad_Property_Size']) ? validate_string($_POST['property_ad_Property_Size']): '';
        $google_map_lat = isset($_POST['google_map_lat']) ? mysqli_real_escape_string($conn, $_POST['google_map_lat']) : NULL;
        $google_map_lng = isset($_POST['google_map_lng']) ? mysqli_real_escape_string($conn, $_POST['google_map_lng']) : NULL;
        $google_map_address = isset($_POST['google_map_address']) ? mysqli_real_escape_string($conn, $_POST['google_map_address']) : NULL;
        $google_map_place_name = isset($_POST['google_map_place_name']) ? mysqli_real_escape_string($conn, $_POST['google_map_place_name']) : NULL;        
        $property_ad_nearest_town = isset($_POST['property_ad_nearest_town']) ? validate_string($_POST['property_ad_nearest_town']): '';
        $Address = isset($_POST['Address']) ? validate_string($_POST['Address']): '';
        $manual_facilities_raw = $_POST['manual_facilities'] ?? ''; 
        $manual_facilities_raw = is_array($manual_facilities_raw) ? implode(',', $manual_facilities_raw) : $manual_facilities_raw;
        $mannual_facilities_last = array_filter(array_map('trim', explode(',', $manual_facilities_raw)));
        $mannual_facilities_last_inserting = implode(',', $mannual_facilities_last ?? []);

       $auto_facilities = $_POST['auto_facilities'] ?? [];
        // Convert string to array if needed
        if (is_string($auto_facilities)) {
            $auto_facilities = array_filter(array_map('trim', explode(',', $auto_facilities)));
        } else {
            $auto_facilities = array_map('trim', (array)$auto_facilities);
        }
        
        $auto_facilities_last = $auto_facilities;
        $auto_facilities_last_inserting = implode(',', $auto_facilities_last ?? []);

        $other_detail = isset($_POST['other_detail']) ? validate_string($_POST['other_detail']): '';
        $other_detail = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $other_detail); 
        $other_detail = mb_convert_encoding($other_detail, "UTF-8", "auto");

        // Fetch existing images from database
        $existingImageArray = [];
        $stmtFetch = $conn->prepare("SELECT property_ad_images FROM property WHERE property_ad_id = ?");
        $stmtFetch->bind_param("i", $serviceId);
        $stmtFetch->execute();
        $result = $stmtFetch->get_result();
        if ($row = $result->fetch_assoc()) {
            $existingImageArray = !empty($row['property_ad_images']) ? explode(',', $row['property_ad_images']) : [];
        }
        $stmtFetch->close();
        
        // Handle Additional Images
        $removedImages = json_decode($_POST['removedImages'] ?? '[]', true);
        $removedImages = is_array($removedImages) ? $removedImages : [];
        
        foreach ($removedImages as $removedImg) {
            $fullPath = "../admin/" . ltrim($removedImg, '/');
            if (file_exists($fullPath)) @unlink($fullPath);
        }
        
        $remainingImages = array_diff($existingImageArray, $removedImages);
        $uploadedImages = [];
        
        if (!empty($_FILES['fileImg']['tmp_name'][0])) {
            $allowedMime = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png'];
            $uploadDir = "../admin/assets/uploads/property/add_images/";
            $watermarkPath = 'watermark.png'; 
        
            foreach ($_FILES['fileImg']['tmp_name'] as $i => $tmpPath) {
                if (!empty($tmpPath)) {
                    // Upload image
                    $path = secure_upload_update($tmpPath, $uploadDir, $allowedMime);
                   
                    // Resize image and get image data
                    $resizedImageData = resizeImage($path, 800, 75);
                    
                    // Save the resized image back to the same path
                    file_put_contents($path, $resizedImageData);
                   
                    // Add watermark after resizing
                    add_image_watermark($path, $watermarkPath);
                    $uploadedImages[] = str_replace("../admin/", "../admin/", $path);
                }
            }
        }
        
        $finalImages = array_merge($remainingImages, $uploadedImages);
        $finalImagesString = implode(',', $finalImages);

        // =====================
        // Update property table
        // =====================
        $stmt1 = $conn->prepare("UPDATE property SET 
            name=?, price=?, district=?, property_ad_Land_size=?, property_ad_Property_Size=?, google_map_lat=?, google_map_lng=?, google_map_address=?, google_map_place_name=?,
            status=?, property_ad_nearest_town=?, property_ad_address=?, property_ad_images=?, roomcount=?, numberoffloor=?,
            kitchencount=?, mannual_facilities=?, auto_facilities=?, property_ad_other_detail=? WHERE property_ad_id =?");

        $stmt1->bind_param("sssssssssssssssssssi", 
            $name, $product_price, $distric, $property_ad_Land_Size, $property_ad_Property_Size, $google_map_lat, $google_map_lng, $google_map_address, $google_map_place_name,
            $status, $property_ad_nearest_town, $Address, $finalImagesString, $roomcount, $number_of_floors,
            $kitchencount, $mannual_facilities_last_inserting, $auto_facilities_last_inserting, $other_detail, $serviceId
        );
        $stmt1->execute();
        $stmt1->close();

        $stmt2 = $conn->prepare("UPDATE addpublisher SET phones = ?, phone_display = ? WHERE publisher_id = ?");

        $stmt2->bind_param("ssi", $phones_string, $display_string, $publisher_id);
        $stmt2->execute();
        $stmt2->close();

        // Generate slug
        $slug = generateSlug($name, $distric);
        $slug = makeUniqueSlug($slug, $conn);

        
        $stmt3 = $conn->prepare("UPDATE allads SET slug = ? WHERE each_category_id = ? AND category_code = 'property'");
        
        $stmt3->bind_param("si", $slug, $serviceId);
        $stmt3->execute();
        $stmt3->close();

        $conn->commit();
        redirect($admin_panel_url, "Annex For Rent Ad Updated Successfully.");
    } catch (Exception $e) {
        $_SESSION['error'] = $e->getMessage();
        $_SESSION['old_input'] = $_POST;
        header("Location: " . $_SERVER['HTTP_REFERER']);
        exit();
    }
}

//apartmentforsale addition

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['apartmentforsale_ad_category']) && !isset($_POST['propertyapartmentupdateService'])) {

    try {
        
        validate_csrf();
         $text_fields = [
            $_POST['name'] ?? '',
            $_POST['product_price'] ?? '',
            $_POST['Address'] ?? '',
            $_POST['property_ad_Property_Size'] ?? '',
            $_POST['property_ad_nearest_town'] ?? '',
            $_POST['other_detail'] ?? ''
        
        ];

        $found_prohibited_word = '';
        foreach ($text_fields as $field) {
            foreach ($prohibited_words as $badword) {
                if (stripos($field, $badword) !== false) {
                    $found_prohibited_word = $badword;
                    break 2;
                }
            }
        }

        if ($found_prohibited_word) {
            $_SESSION['error'] = "Your ad contains prohibited content ('{$found_prohibited_word}'). Please remove it and try again.";
            header("Location: {$_SERVER['HTTP_REFERER']}");
            exit();
        }
        
        $addcategory = 'property';
        $name = isset($_POST['name']) ? validate_string($_POST['name']): '';
        $product_price = isset($_POST['product_price']) ? validate_string($_POST['product_price']): '';
        $distric = isset($_POST['distric']) ? validate_string($_POST['distric']): '';
        $roomcount = isset($_POST['roomcount']) ? validate_string($_POST['roomcount']): '';
        $bathroomcount = isset($_POST['bathroomcount']) ? validate_string($_POST['bathroomcount']): '';
        $property_ad_Property_Size = isset($_POST['property_ad_Property_Size']) ? validate_string($_POST['property_ad_Property_Size']): '';
        $google_map_lat = isset($_POST['google_map_lat']) ? mysqli_real_escape_string($conn, $_POST['google_map_lat']) : NULL;
        $google_map_lng = isset($_POST['google_map_lng']) ? mysqli_real_escape_string($conn, $_POST['google_map_lng']) : NULL;
        $google_map_address = isset($_POST['google_map_address']) ? mysqli_real_escape_string($conn, $_POST['google_map_address']) : NULL;
        $google_map_place_name = isset($_POST['google_map_place_name']) ? mysqli_real_escape_string($conn, $_POST['google_map_place_name']) : NULL;
        $property_ad_nearest_town = isset($_POST['property_ad_nearest_town']) ? validate_string($_POST['property_ad_nearest_town']): '';
        $Address = isset($_POST['Address']) ? validate_string($_POST['Address']): '';
        $manual_facilities_raw = $_POST['manual_facilities'] ?? ''; 
        $manual_facilities_raw = is_array($manual_facilities_raw) ? implode(',', $manual_facilities_raw) : $manual_facilities_raw;
        $mannual_facilities_last = array_filter(array_map('trim', explode(',', $manual_facilities_raw)));
        $auto_facilities = $_POST['auto_facilities'] ?? [];
        $auto_facilities_last = array_map('trim', $auto_facilities);
        $other_detail = isset($_POST['other_detail']) ? validate_string($_POST['other_detail']): '';
        $other_detail = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $other_detail); 
        $other_detail = mb_convert_encoding($other_detail, "UTF-8", "auto");
        $phones = $_POST['phones'] ?? [];
        $display_hidden = $_POST['display_hidden'] ?? [];
        
        $valid_phones = [];
        $valid_display = [];
        
        foreach ($phones as $index => $phone) {
            $phone = trim($phone);
            if (!empty($phone)) {
                $valid_phones[] = $phone;
                
                // Get display status from hidden inputs
                $display_status = isset($display_hidden[$index]) ? $display_hidden[$index] : '1';
                $valid_display[] = $display_status;
            }
        }
        
        // Convert to comma-separated strings
        $phones_string = implode(',', $valid_phones);
        $display_string = implode(',', $valid_display);
        $selected_duration = isset($_POST['date_of_exp']) ? validate_string($_POST['date_of_exp']) : 'two_month';   
        $pricing = [
            'one_week'   => 400.00,
            'two_week'   => 600.00,
            'one_month'  => 800.00,
            'two_month'  => 1400.00,
        ];
        
        if (!isset($pricing[$selected_duration])) {
            throw new InvalidArgumentException("Invalid duration selected");
        }
        
        $price = $pricing[$selected_duration];
        $daysMap = ['one_week' => 7, 'two_week' => 14, 'one_month' => 30, 'two_month' => 60];
        $expirationDate = date("Y-m-d", strtotime("+" . $daysMap[$selected_duration] . " days"));

        // Process additional images
        $imagePaths = [];
        $hashes = [];
        
        $tempImagesDir = "../admin/assets/uploads/temp_uploads/property/add_images/";
        
        // Process removed images
        $removedImages = $_POST['removed_images'] ?? [];
        $removedImages = array_unique($removedImages);
        $removedHashes = [];
        
        foreach ($removedImages as $removedPath) {
            if (file_exists($removedPath)) {
                $removedHashes[] = md5_file($removedPath);
                unlink($removedPath);
            }
        }
        
        // Include remaining existing images (not removed)
        $existingImages = $_POST['existing_images'] ?? [];
        $existingImages = array_unique($existingImages);
        
        foreach ($existingImages as $path) {
            if (file_exists($path)) {
                $hash = md5_file($path);
                if (!in_array($hash, $removedHashes) && !in_array($hash, $hashes)) {
                    $imagePaths[] = $path;
                    $hashes[] = $hash;
                }
            }
        }
        
        // Handle new uploads (NO size/type/count checks on PHP)
        if (!empty($_FILES['images']['tmp_name'][0])) {
        
            foreach ($_FILES['images']['tmp_name'] as $key => $tmpName) {
        
                if ($_FILES['images']['error'][$key] === UPLOAD_ERR_OK) {
        
                    $hash = md5_file($tmpName);
        
                    // Skip duplicates
                    if (in_array($hash, $hashes)) {
                        continue;
                    }
        
                    // Upload (JS already checks type & size)
                    $uploadedPath = secure_upload(
                        $tmpName,
                        $tempImagesDir
                    );
        
                    if ($uploadedPath) {
        
                        // Resize uploaded image
                        $resizedImageData = resizeImage($uploadedPath);
        
                        if ($resizedImageData !== false) {
                            file_put_contents($uploadedPath, $resizedImageData);
                        }
        
                        $imagePaths[] = $uploadedPath;
                        $hashes[] = $hash;
                    }
                }
            }
        }
        
        // Final clean list
        $imagePaths = array_values(array_unique($imagePaths));
    
    
            // Store in session for payment processing
            $_SESSION['pending_property'] = [
                'name' => $name,
                'adnamecategory' =>$addcategory,
                'product_price' => $product_price,
                'distric' => $distric,
                'auto_facilities_last' => $auto_facilities_last,
                'mannual_facilities_last' => $mannual_facilities_last,
                'roomcount' => $roomcount,
                'bathroomcount' => $bathroomcount,
                'property_ad_Property_Size' => $property_ad_Property_Size,
                'property_ad_nearest_town' => $property_ad_nearest_town,
                'google_map_lat' => $google_map_lat,
                'google_map_lng' => $google_map_lng,
                'google_map_address' => $google_map_address,
                'google_map_place_name' => $google_map_place_name,
                'Address' => $Address,
                'other_detail' => $other_detail,
                'images' => $imagePaths,
                'publisher_id' => $publisher_id,
                'expirationDate' => $expirationDate,
                'price' => $price,
                'phones' => $phones_string,          
                'phone_display' => $display_string, 
                'subaddcategory' => 'Apartment For Sale Ad'
            ];
    
              // Count the number of ads published by this publisher
            $query = "SELECT COUNT(*) as total FROM property WHERE publisher_id = ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("i", $publisher_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();
            $adcount = $row['total'];
            
            // Decide whether to redirect to payment or success page
            if ($adcount >= 10) {
                header("Location: payment.php?addcategory=" . urlencode($addcategory));
        
            } else {
                header("Location: apartmentforsale_payment_success.php?status=success");
            }
            exit();

            $processingId = 'proc_' . uniqid() . '_' . time();
    
    // Store processing info
    $_SESSION['processing'][$processingId] = [
        'status' => 'processing',
        'adcount' => $adcount,
        'redirect_to' => ($adcount >= 10) ? 'payment.php' : 'apartmentforsale_payment_success.php',
        'addcategory' => $addcategory,
        'created_at' => time(),
        'expires_at' => time() + 300 // 5 minutes
    ];
    
    // Determine redirect URL
    $redirectUrl = ($adcount >= 10) 
        ? "payment.php?addcategory=" . urlencode($addcategory) . "&processing_id=" . $processingId
        : "apartmentforsale_payment_success.php?status=success&processing_id=" . $processingId;
    
    // For AJAX requests, return JSON
    if ($isAjax) {
        header('Content-Type: application/json');
        echo json_encode([
            'status' => 'success',
            'message' => 'Ad submitted successfully',
            'redirect' => $redirectUrl,
            'processing_id' => $processingId,
            'requires_payment' => ($adcount >= 10)
        ]);
        exit();
    } else {
        // Traditional form submission
        header("Location: " . $redirectUrl);
        exit();
    }
    
        } catch (Exception $e) {
    $_SESSION['error'] = $e->getMessage();

    $_SESSION['old_input'] = $_POST;

    // Redirect back to the form page
    header("Location: " . $_SERVER['HTTP_REFERER']); // or manually to the form page
    exit();
}
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['propertyapartmentupdateService'])) {

    try {
         $text_fields = [
            $_POST['name'] ?? '',
            $_POST['product_price'] ?? '',
            $_POST['Address'] ?? '',
            $_POST['property_ad_Property_Size'] ?? '',
            $_POST['property_ad_nearest_town'] ?? '',
            $_POST['other_detail'] ?? ''
        
        ];

        $found_prohibited_word = '';
        foreach ($text_fields as $field) {
            foreach ($prohibited_words as $badword) {
                if (stripos($field, $badword) !== false) {
                    $found_prohibited_word = $badword;
                    break 2;
                }
            }
        }

        if ($found_prohibited_word) {
            $_SESSION['error'] = "Your ad contains prohibited content ('{$found_prohibited_word}'). Please remove it and try again.";
            header("Location: {$_SERVER['HTTP_REFERER']}");
            exit();
        }
        
        $conn->begin_transaction();
        $serviceId = isset($_POST['property_ad_id']) ? validate_int($_POST['property_ad_id']) : 0;
        $status = isset($_POST['status']) ? '1' : '0';
        $phones = $_POST['phones'] ?? [];
        $display_hidden = $_POST['display_hidden'] ?? [];
        
        $valid_phones = [];
        $valid_display = [];
        
        foreach ($phones as $index => $phone) {
            $phone = trim($phone);
            if (!empty($phone)) {
                $valid_phones[] = $phone;
                
                // Get display status from hidden inputs
                $display_status = isset($display_hidden[$index]) ? $display_hidden[$index] : '1';
                $valid_display[] = $display_status;
            }
        }
        
        // Convert to comma-separated strings
        $phones_string = implode(',', $valid_phones);
        $display_string = implode(',', $valid_display);
        $name = isset($_POST['name']) ? validate_string($_POST['name']): '';
        $product_price = isset($_POST['product_price']) ? validate_string($_POST['product_price']): '';
        $distric = isset($_POST['distric']) ? validate_string($_POST['distric']): '';
        $roomcount = isset($_POST['roomcount']) ? validate_string($_POST['roomcount']): '';
        $bathroomcount = isset($_POST['bathroomcount']) ? validate_string($_POST['bathroomcount']): '';
        $property_ad_Property_Size = isset($_POST['property_ad_Property_Size']) ? validate_string($_POST['property_ad_Property_Size']): '';
        $google_map_lat = isset($_POST['google_map_lat']) ? mysqli_real_escape_string($conn, $_POST['google_map_lat']) : NULL;
        $google_map_lng = isset($_POST['google_map_lng']) ? mysqli_real_escape_string($conn, $_POST['google_map_lng']) : NULL;
        $google_map_address = isset($_POST['google_map_address']) ? mysqli_real_escape_string($conn, $_POST['google_map_address']) : NULL;
        $google_map_place_name = isset($_POST['google_map_place_name']) ? mysqli_real_escape_string($conn, $_POST['google_map_place_name']) : NULL;
        $property_ad_nearest_town = isset($_POST['property_ad_nearest_town']) ? validate_string($_POST['property_ad_nearest_town']): '';
         $Address = isset($_POST['Address']) ? validate_string($_POST['Address']): '';

        $manual_facilities_raw = $_POST['manual_facilities'] ?? ($_POST['mannual_facilities'] ?? ''); // tolerate both keys
        if (is_array($manual_facilities_raw)) {
            $manual_arr = $manual_facilities_raw;
        } else {
            $manual_arr = array_filter(array_map('trim', explode(',', (string)$manual_facilities_raw)));
        }
        $mannual_facilities_last_inserting = implode(',', array_filter(array_map('trim', (array)$manual_arr)));

        $auto_facilities = $_POST['auto_facilities'] ?? [];
        if (is_string($auto_facilities)) {
            $auto_facilities = array_filter(array_map('trim', explode(',', $auto_facilities)));
        } else {
            $auto_facilities = array_map('trim', (array)$auto_facilities);
        }
        $auto_facilities_last_inserting = implode(',', array_filter($auto_facilities));

        $other_detail = isset($_POST['other_detail']) ? validate_string($_POST['other_detail']): '';
        $other_detail = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $other_detail); 
        $other_detail = mb_convert_encoding($other_detail, "UTF-8", "auto");
// ...existing code...

        // Fetch existing images from database
        $existingImageArray = [];
        $stmtFetch = $conn->prepare("SELECT property_ad_images FROM property WHERE property_ad_id = ?");
        $stmtFetch->bind_param("i", $serviceId);
        $stmtFetch->execute();
        $result = $stmtFetch->get_result();
        if ($row = $result->fetch_assoc()) {
            $existingImageArray = !empty($row['property_ad_images']) ? explode(',', $row['property_ad_images']) : [];
        }
        $stmtFetch->close();
        
        // Handle Additional Images
        $removedImages = json_decode($_POST['removedImages'] ?? '[]', true);
        $removedImages = is_array($removedImages) ? $removedImages : [];
        
        foreach ($removedImages as $removedImg) {
            $fullPath = "../admin/" . ltrim($removedImg, '/');
            if (file_exists($fullPath)) @unlink($fullPath);
        }
        
        $remainingImages = array_diff($existingImageArray, $removedImages);
        $uploadedImages = [];
        
        if (!empty($_FILES['fileImg']['tmp_name'][0])) {
            $allowedMime = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png'];
            $uploadDir = "../admin/assets/uploads/property/add_images/";
            $watermarkPath = 'watermark.png'; 
        
            foreach ($_FILES['fileImg']['tmp_name'] as $i => $tmpPath) {
                if (!empty($tmpPath)) {
                    // Upload image
                    $path = secure_upload_update($tmpPath, $uploadDir, $allowedMime);
                   
                    // Resize image and get image data
                    $resizedImageData = resizeImage($path, 800, 75);
                    
                    // Save the resized image back to the same path
                    file_put_contents($path, $resizedImageData);
                   
                    // Add watermark after resizing
                    add_image_watermark($path, $watermarkPath);
                    $uploadedImages[] = str_replace("../admin/", "../admin/", $path);
                }
            }
        }
        
        $finalImages = array_merge($remainingImages, $uploadedImages);
        $finalImagesString = implode(',', $finalImages);

        // =====================
        // Update property table
        // =====================
        $stmt1 = $conn->prepare("UPDATE property SET 
            name=?, price=?, district=?, property_ad_Land_size=?, property_ad_Property_Size=?, google_map_lat=?, google_map_lng=?, google_map_address=?, google_map_place_name=?,
            status=?, property_ad_nearest_town=?, property_ad_address=?, property_ad_images=?, roomcount=?, bathroomcount=?,
            kitchencount=?, mannual_facilities=?, auto_facilities=?, property_ad_other_detail=? WHERE property_ad_id =?");

        $stmt1->bind_param("sssssssssssssssssssi", 
            $name, $product_price, $distric, $property_ad_Land_Size, $property_ad_Property_Size, $google_map_lat, $google_map_lng, $google_map_address, $google_map_place_name,
            $status, $property_ad_nearest_town, $Address, $finalImagesString, $roomcount, $bathroomcount,
            $kitchencount, $mannual_facilities_last_inserting, $auto_facilities_last_inserting, $other_detail, $serviceId
        );
        $stmt1->execute();
        $stmt1->close();

        $stmt2 = $conn->prepare("UPDATE addpublisher SET phones = ?, phone_display = ? WHERE publisher_id = ?");

        $stmt2->bind_param("ssi", $phones_string, $display_string, $publisher_id);
        $stmt2->execute();
        $stmt2->close();

        // Generate slug
        $slug = generateSlug($name, $distric);
        $slug = makeUniqueSlug($slug, $conn);

        
        $stmt3 = $conn->prepare("UPDATE allads SET slug = ? WHERE each_category_id = ? AND category_code = 'property'");
        
        $stmt3->bind_param("si", $slug, $serviceId);
        $stmt3->execute();
        $stmt3->close();

        $conn->commit();
        redirect($admin_panel_url, "Apartment For Sale Ad Updated Successfully.");
    } catch (Exception $e) {
        $_SESSION['error'] = $e->getMessage();
        $_SESSION['old_input'] = $_POST;
        header("Location: " . $_SERVER['HTTP_REFERER']);
        exit();
    }
}


//apartmentforrent addition

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['apartmentforrent_ad_category']) && !isset($_POST['propertyapartmentrentupdateService'])) {

    try {
        
        validate_csrf();
         $text_fields = [
            $_POST['name'] ?? '',
            $_POST['product_price'] ?? '',
            $_POST['Address'] ?? '',
            $_POST['property_ad_Property_Size'] ?? '',
            $_POST['property_ad_nearest_town'] ?? '',
            $_POST['other_detail'] ?? ''
        
        ];

        $found_prohibited_word = '';
        foreach ($text_fields as $field) {
            foreach ($prohibited_words as $badword) {
                if (stripos($field, $badword) !== false) {
                    $found_prohibited_word = $badword;
                    break 2;
                }
            }
        }

        if ($found_prohibited_word) {
            $_SESSION['error'] = "Your ad contains prohibited content ('{$found_prohibited_word}'). Please remove it and try again.";
            header("Location: {$_SERVER['HTTP_REFERER']}");
            exit();
        }
        
        $addcategory = 'property';
        $name = isset($_POST['name']) ? validate_string($_POST['name']): '';
        $product_price = isset($_POST['product_price']) ? validate_string($_POST['product_price']): '';
        $distric = isset($_POST['distric']) ? validate_string($_POST['distric']): '';
        $roomcount = isset($_POST['roomcount']) ? validate_string($_POST['roomcount']): '';
        $bathroomcount = isset($_POST['bathroomcount']) ? validate_string($_POST['bathroomcount']): '';
        $property_ad_Property_Size = isset($_POST['property_ad_Property_Size']) ? validate_string($_POST['property_ad_Property_Size']): '';
        $google_map_lat = isset($_POST['google_map_lat']) ? mysqli_real_escape_string($conn, $_POST['google_map_lat']) : NULL;
        $google_map_lng = isset($_POST['google_map_lng']) ? mysqli_real_escape_string($conn, $_POST['google_map_lng']) : NULL;
        $google_map_address = isset($_POST['google_map_address']) ? mysqli_real_escape_string($conn, $_POST['google_map_address']) : NULL;
        $google_map_place_name = isset($_POST['google_map_place_name']) ? mysqli_real_escape_string($conn, $_POST['google_map_place_name']) : NULL;
        $property_ad_nearest_town = isset($_POST['property_ad_nearest_town']) ? validate_string($_POST['property_ad_nearest_town']): '';
        $Address = isset($_POST['Address']) ? validate_string($_POST['Address']): '';
        $manual_facilities_raw = $_POST['manual_facilities'] ?? ''; 
        $manual_facilities_raw = is_array($manual_facilities_raw) ? implode(',', $manual_facilities_raw) : $manual_facilities_raw;
        $mannual_facilities_last = array_filter(array_map('trim', explode(',', $manual_facilities_raw)));
        $auto_facilities = $_POST['auto_facilities'] ?? [];
        $auto_facilities_last = array_map('trim', $auto_facilities);
        $other_detail = isset($_POST['other_detail']) ? validate_string($_POST['other_detail']): '';
        $other_detail = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $other_detail); 
        $other_detail = mb_convert_encoding($other_detail, "UTF-8", "auto");
        $phones = $_POST['phones'] ?? [];
        $display_hidden = $_POST['display_hidden'] ?? [];
        
        $valid_phones = [];
        $valid_display = [];
        
        foreach ($phones as $index => $phone) {
            $phone = trim($phone);
            if (!empty($phone)) {
                $valid_phones[] = $phone;
                
                // Get display status from hidden inputs
                $display_status = isset($display_hidden[$index]) ? $display_hidden[$index] : '1';
                $valid_display[] = $display_status;
            }
        }
        
        // Convert to comma-separated strings
        $phones_string = implode(',', $valid_phones);
        $display_string = implode(',', $valid_display);
        $selected_duration = isset($_POST['date_of_exp']) ? validate_string($_POST['date_of_exp']) : 'two_month';   
        $pricing = [
            'one_week'   => 400.00,
            'two_week'   => 600.00,
            'one_month'  => 800.00,
            'two_month'  => 1400.00,
        ];
        
        if (!isset($pricing[$selected_duration])) {
            throw new InvalidArgumentException("Invalid duration selected");
        }
        
        $price = $pricing[$selected_duration];
        $daysMap = ['one_week' => 7, 'two_week' => 14, 'one_month' => 30, 'two_month' => 60];
        $expirationDate = date("Y-m-d", strtotime("+" . $daysMap[$selected_duration] . " days"));

        $imagePaths = [];
        $hashes = [];
        
        $tempImagesDir = "../admin/assets/uploads/temp_uploads/property/add_images/";
        
        // Process removed images
        $removedImages = $_POST['removed_images'] ?? [];
        $removedImages = array_unique($removedImages);
        $removedHashes = [];
        
        foreach ($removedImages as $removedPath) {
            if (file_exists($removedPath)) {
                $removedHashes[] = md5_file($removedPath);
                unlink($removedPath);
            }
        }
        
        // Include remaining existing images (not removed)
        $existingImages = $_POST['existing_images'] ?? [];
        $existingImages = array_unique($existingImages);
        
        foreach ($existingImages as $path) {
            if (file_exists($path)) {
                $hash = md5_file($path);
                if (!in_array($hash, $removedHashes) && !in_array($hash, $hashes)) {
                    $imagePaths[] = $path;
                    $hashes[] = $hash;
                }
            }
        }
        
        // Handle new uploads (NO size/type/count checks on PHP)
        if (!empty($_FILES['images']['tmp_name'][0])) {
        
            foreach ($_FILES['images']['tmp_name'] as $key => $tmpName) {
        
                if ($_FILES['images']['error'][$key] === UPLOAD_ERR_OK) {
        
                    $hash = md5_file($tmpName);
        
                    // Skip duplicates
                    if (in_array($hash, $hashes)) {
                        continue;
                    }
        
                    // Upload (JS already checks type & size)
                    $uploadedPath = secure_upload(
                        $tmpName,
                        $tempImagesDir
                    );
        
                    if ($uploadedPath) {
        
                        // Resize uploaded image
                        $resizedImageData = resizeImage($uploadedPath);
        
                        if ($resizedImageData !== false) {
                            file_put_contents($uploadedPath, $resizedImageData);
                        }
        
                        $imagePaths[] = $uploadedPath;
                        $hashes[] = $hash;
                    }
                }
            }
        }
        
        // Final clean list
        $imagePaths = array_values(array_unique($imagePaths));
    
    
            // Store in session for payment processing
            $_SESSION['pending_property'] = [
                'name' => $name,
                'adnamecategory' =>$addcategory,
                'product_price' => $product_price,
                'distric' => $distric,
                'auto_facilities_last' => $auto_facilities_last,
                'mannual_facilities_last' => $mannual_facilities_last,
                'roomcount' => $roomcount,
                'bathroomcount' => $bathroomcount,
                'property_ad_Property_Size' => $property_ad_Property_Size,
                'property_ad_nearest_town' => $property_ad_nearest_town,
                'google_map_lat' => $google_map_lat,
                'google_map_lng' => $google_map_lng,
                'google_map_address' => $google_map_address,
                'google_map_place_name' => $google_map_place_name,
                'Address' => $Address,
                'other_detail' => $other_detail,
                'images' => $imagePaths,
                'publisher_id' => $publisher_id,
                'expirationDate' => $expirationDate,
                'price' => $price,
                'phones' => $phones_string,          
                'phone_display' => $display_string, 
                'subaddcategory' => 'Apartment For Rent Ad'
            ];
    
              // Count the number of ads published by this publisher
            $query = "SELECT COUNT(*) as total FROM property WHERE publisher_id = ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("i", $publisher_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();
            $adcount = $row['total'];
            
            // Decide whether to redirect to payment or success page
            if ($adcount >= 10) {
                header("Location: payment.php?addcategory=" . urlencode($addcategory));
        
            } else {
                header("Location: apartmentforrent_payment_success.php?status=success");
            }
            exit();

        $processingId = 'proc_' . uniqid() . '_' . time();
    
    // Store processing info
    $_SESSION['processing'][$processingId] = [
        'status' => 'processing',
        'adcount' => $adcount,
        'redirect_to' => ($adcount >= 10) ? 'payment.php' : 'apartmentforrent_payment_success.php',
        'addcategory' => $addcategory,
        'created_at' => time(),
        'expires_at' => time() + 300 // 5 minutes
    ];
    
    // Determine redirect URL
    $redirectUrl = ($adcount >= 10) 
        ? "payment.php?addcategory=" . urlencode($addcategory) . "&processing_id=" . $processingId
        : "apartmentforrent_payment_success.php?status=success&processing_id=" . $processingId;
    
    // For AJAX requests, return JSON
    if ($isAjax) {
        header('Content-Type: application/json');
        echo json_encode([
            'status' => 'success',
            'message' => 'Ad submitted successfully',
            'redirect' => $redirectUrl,
            'processing_id' => $processingId,
            'requires_payment' => ($adcount >= 10)
        ]);
        exit();
    } else {
        // Traditional form submission
        header("Location: " . $redirectUrl);
        exit();
    }
    
        } catch (Exception $e) {
    $_SESSION['error'] = $e->getMessage();

    $_SESSION['old_input'] = $_POST;

    // Redirect back to the form page
    header("Location: " . $_SERVER['HTTP_REFERER']); // or manually to the form page
    exit();
}
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['propertyapartmentrentupdateService'])) {

    try {
         $text_fields = [
            $_POST['name'] ?? '',
            $_POST['product_price'] ?? '',
            $_POST['Address'] ?? '',
            $_POST['property_ad_Property_Size'] ?? '',
            $_POST['property_ad_nearest_town'] ?? '',
            $_POST['other_detail'] ?? ''
        
        ];

        $found_prohibited_word = '';
        foreach ($text_fields as $field) {
            foreach ($prohibited_words as $badword) {
                if (stripos($field, $badword) !== false) {
                    $found_prohibited_word = $badword;
                    break 2;
                }
            }
        }

        if ($found_prohibited_word) {
            $_SESSION['error'] = "Your ad contains prohibited content ('{$found_prohibited_word}'). Please remove it and try again.";
            header("Location: {$_SERVER['HTTP_REFERER']}");
            exit();
        }
        
        $conn->begin_transaction();
        $serviceId = isset($_POST['property_ad_id']) ? validate_int($_POST['property_ad_id']) : 0;
        $status = isset($_POST['status']) ? '1' : '0';
        $phones = $_POST['phones'] ?? [];
        $display_hidden = $_POST['display_hidden'] ?? [];
        
        $valid_phones = [];
        $valid_display = [];
        
        foreach ($phones as $index => $phone) {
            $phone = trim($phone);
            if (!empty($phone)) {
                $valid_phones[] = $phone;
                
                // Get display status from hidden inputs
                $display_status = isset($display_hidden[$index]) ? $display_hidden[$index] : '1';
                $valid_display[] = $display_status;
            }
        }
        
        // Convert to comma-separated strings
        $phones_string = implode(',', $valid_phones);
        $display_string = implode(',', $valid_display);
        $name = isset($_POST['name']) ? validate_string($_POST['name']): '';
        $product_price = isset($_POST['product_price']) ? validate_string($_POST['product_price']): '';
        $distric = isset($_POST['distric']) ? validate_string($_POST['distric']): '';
        $roomcount = isset($_POST['roomcount']) ? validate_string($_POST['roomcount']): '';
        $bathroomcount = isset($_POST['bathroomcount']) ? validate_string($_POST['bathroomcount']): '';
        $property_ad_Property_Size = isset($_POST['property_ad_Property_Size']) ? validate_string($_POST['property_ad_Property_Size']): '';
        $google_map_lat = isset($_POST['google_map_lat']) ? mysqli_real_escape_string($conn, $_POST['google_map_lat']) : NULL;
        $google_map_lng = isset($_POST['google_map_lng']) ? mysqli_real_escape_string($conn, $_POST['google_map_lng']) : NULL;
        $google_map_address = isset($_POST['google_map_address']) ? mysqli_real_escape_string($conn, $_POST['google_map_address']) : NULL;
        $google_map_place_name = isset($_POST['google_map_place_name']) ? mysqli_real_escape_string($conn, $_POST['google_map_place_name']) : NULL;
        $property_ad_nearest_town = isset($_POST['property_ad_nearest_town']) ? validate_string($_POST['property_ad_nearest_town']): '';
        $Address = isset($_POST['Address']) ? validate_string($_POST['Address']): '';

        $manual_facilities_raw = $_POST['manual_facilities'] ?? ($_POST['mannual_facilities'] ?? ''); // tolerate both keys
        if (is_array($manual_facilities_raw)) {
            $manual_arr = $manual_facilities_raw;
        } else {
            $manual_arr = array_filter(array_map('trim', explode(',', (string)$manual_facilities_raw)));
        }
        $mannual_facilities_last_inserting = implode(',', array_filter(array_map('trim', (array)$manual_arr)));

        $auto_facilities = $_POST['auto_facilities'] ?? [];
        if (is_string($auto_facilities)) {
            $auto_facilities = array_filter(array_map('trim', explode(',', $auto_facilities)));
        } else {
            $auto_facilities = array_map('trim', (array)$auto_facilities);
        }
        $auto_facilities_last_inserting = implode(',', array_filter($auto_facilities));

        $other_detail = isset($_POST['other_detail']) ? validate_string($_POST['other_detail']): '';
        $other_detail = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $other_detail); 
        $other_detail = mb_convert_encoding($other_detail, "UTF-8", "auto");
// ...existing code...

        // Fetch existing images from database
        $existingImageArray = [];
        $stmtFetch = $conn->prepare("SELECT property_ad_images FROM property WHERE property_ad_id = ?");
        $stmtFetch->bind_param("i", $serviceId);
        $stmtFetch->execute();
        $result = $stmtFetch->get_result();
        if ($row = $result->fetch_assoc()) {
            $existingImageArray = !empty($row['property_ad_images']) ? explode(',', $row['property_ad_images']) : [];
        }
        $stmtFetch->close();
        
        // Handle Additional Images
        $removedImages = json_decode($_POST['removedImages'] ?? '[]', true);
        $removedImages = is_array($removedImages) ? $removedImages : [];
        
        foreach ($removedImages as $removedImg) {
            $fullPath = "../admin/" . ltrim($removedImg, '/');
            if (file_exists($fullPath)) @unlink($fullPath);
        }
        
        $remainingImages = array_diff($existingImageArray, $removedImages);
        $uploadedImages = [];
        
        if (!empty($_FILES['fileImg']['tmp_name'][0])) {
            $allowedMime = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png'];
            $uploadDir = "../admin/assets/uploads/property/add_images/";
            $watermarkPath = 'watermark.png'; 
        
            foreach ($_FILES['fileImg']['tmp_name'] as $i => $tmpPath) {
                if (!empty($tmpPath)) {
                    // Upload image
                    $path = secure_upload_update($tmpPath, $uploadDir, $allowedMime);
                   
                    // Resize image and get image data
                    $resizedImageData = resizeImage($path, 800, 75);
                    
                    // Save the resized image back to the same path
                    file_put_contents($path, $resizedImageData);
                   
                    // Add watermark after resizing
                    add_image_watermark($path, $watermarkPath);
                    $uploadedImages[] = str_replace("../admin/", "../admin/", $path);
                }
            }
        }
        
        $finalImages = array_merge($remainingImages, $uploadedImages);
        $finalImagesString = implode(',', $finalImages);
        // =====================
        // Update property table
        // =====================
        $stmt1 = $conn->prepare("UPDATE property SET 
            name=?, price=?, district=?, property_ad_Property_Size=?, google_map_lat=?, google_map_lng=?, google_map_address=?, google_map_place_name=?,
            status=?, property_ad_nearest_town=?, property_ad_address=?, property_ad_images=?, roomcount=?, bathroomcount=?,
            mannual_facilities=?, auto_facilities=?, property_ad_other_detail=? WHERE property_ad_id =?");

        $stmt1->bind_param("sssssssssssssssssi", 
            $name, $product_price, $distric, $property_ad_Property_Size, $google_map_lat, $google_map_lng, $google_map_address, $google_map_place_name,
            $status, $property_ad_nearest_town, $Address, $finalImagesString, $roomcount, $bathroomcount,
            $mannual_facilities_last_inserting, $auto_facilities_last_inserting, $other_detail, $serviceId
        );
        $stmt1->execute();
        $stmt1->close();

        $stmt2 = $conn->prepare("UPDATE addpublisher SET phones = ?, phone_display = ? WHERE publisher_id = ?");

        $stmt2->bind_param("ssi", $phones_string, $display_string, $publisher_id);
        $stmt2->execute();
        $stmt2->close();

        // Generate slug
        $slug = generateSlug($name, $distric);
        $slug = makeUniqueSlug($slug, $conn);

        
        $stmt3 = $conn->prepare("UPDATE allads SET slug = ? WHERE each_category_id = ? AND category_code = 'property'");
        
        $stmt3->bind_param("si", $slug, $serviceId);
        $stmt3->execute();
        $stmt3->close();

        $conn->commit();
        redirect($admin_panel_url, "Apartment Rent Ad Updated Successfully.");
    } catch (Exception $e) {
        $_SESSION['error'] = $e->getMessage();
        $_SESSION['old_input'] = $_POST;
        header("Location: " . $_SERVER['HTTP_REFERER']);
        exit();
    }
}

//Tourism for rent addition

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['Tourismforrent_ad_category']) && !isset($_POST['propertytourismupdateService'])) {

    try {
        
        validate_csrf();
         $text_fields = [
            $_POST['name'] ?? '',
            $_POST['product_price'] ?? '',
            $_POST['Address'] ?? '',
            $_POST['property_ad_Property_Size'] ?? '',
            $_POST['property_ad_nearest_town'] ?? '',
            $_POST['other_detail'] ?? ''
        
        ];

        $found_prohibited_word = '';
        foreach ($text_fields as $field) {
            foreach ($prohibited_words as $badword) {
                if (stripos($field, $badword) !== false) {
                    $found_prohibited_word = $badword;
                    break 2;
                }
            }
        }

        if ($found_prohibited_word) {
            $_SESSION['error'] = "Your ad contains prohibited content ('{$found_prohibited_word}'). Please remove it and try again.";
            header("Location: {$_SERVER['HTTP_REFERER']}");
            exit();
        }
        
        $addcategory = 'Tourismfor_rent';
        $name = isset($_POST['name']) ? validate_string($_POST['name']): '';
        $property_ad_Land_size = isset($_POST['property_ad_Land_size']) ? validate_string($_POST['property_ad_Land_size']): '';
        $product_price = isset($_POST['product_price']) ? validate_string($_POST['product_price']): '';
        $distric = isset($_POST['distric']) ? validate_string($_POST['distric']): '';
        $roomcount = isset($_POST['roomcount']) ? validate_string($_POST['roomcount']): '';
        $bathroomcount = isset($_POST['bathroomcount']) ? validate_string($_POST['bathroomcount']): '';
        $kitchencount = isset($_POST['kitchencount']) ? validate_string($_POST['kitchencount']): '';
        $property_ad_Property_Size = isset($_POST['property_ad_Property_Size']) ? validate_string($_POST['property_ad_Property_Size']): '';
        $google_map_lat = isset($_POST['google_map_lat']) ? mysqli_real_escape_string($conn, $_POST['google_map_lat']) : NULL;
        $google_map_lng = isset($_POST['google_map_lng']) ? mysqli_real_escape_string($conn, $_POST['google_map_lng']) : NULL;
        $google_map_address = isset($_POST['google_map_address']) ? mysqli_real_escape_string($conn, $_POST['google_map_address']) : NULL;
        $google_map_place_name = isset($_POST['google_map_place_name']) ? mysqli_real_escape_string($conn, $_POST['google_map_place_name']) : NULL;        
        $property_ad_nearest_town = isset($_POST['property_ad_nearest_town']) ? validate_string($_POST['property_ad_nearest_town']): '';
        $Address = isset($_POST['Address']) ? validate_string($_POST['Address']): '';
        $manual_facilities_raw = $_POST['manual_facilities'] ?? ''; 
        $manual_facilities_raw = is_array($manual_facilities_raw) ? implode(',', $manual_facilities_raw) : $manual_facilities_raw;
        $mannual_facilities_last = array_filter(array_map('trim', explode(',', $manual_facilities_raw)));
        $auto_facilities = $_POST['auto_facilities'] ?? [];
        $auto_facilities_last = array_map('trim', $auto_facilities);
        $other_detail = isset($_POST['other_detail']) ? validate_string($_POST['other_detail']): '';
        $other_detail = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $other_detail); 
        $other_detail = mb_convert_encoding($other_detail, "UTF-8", "auto");
        $phones = $_POST['phones'] ?? [];
        $display_hidden = $_POST['display_hidden'] ?? [];
        
        $valid_phones = [];
        $valid_display = [];
        
        foreach ($phones as $index => $phone) {
            $phone = trim($phone);
            if (!empty($phone)) {
                $valid_phones[] = $phone;
                
                // Get display status from hidden inputs
                $display_status = isset($display_hidden[$index]) ? $display_hidden[$index] : '1';
                $valid_display[] = $display_status;
            }
        }
        
        // Convert to comma-separated strings
        $phones_string = implode(',', $valid_phones);
        $display_string = implode(',', $valid_display);
        $selected_duration = isset($_POST['date_of_exp']) ? validate_string($_POST['date_of_exp']) : 'two_month';   
        $pricing = [
            'one_week'   => 400.00,
            'two_week'   => 600.00,
            'one_month'  => 800.00,
            'two_month'  => 1400.00,
        ];
        
        if (!isset($pricing[$selected_duration])) {
            throw new InvalidArgumentException("Invalid duration selected");
        }
        
        $price = $pricing[$selected_duration];
        $daysMap = ['one_week' => 7, 'two_week' => 14, 'one_month' => 30, 'two_month' => 60];
        $expirationDate = date("Y-m-d", strtotime("+" . $daysMap[$selected_duration] . " days"));

        // Process additional images
        $imagePaths = [];
        $hashes = [];
        
        $tempImagesDir = "../admin/assets/uploads/temp_uploads/property/add_images/";
        
        // Process removed images
        $removedImages = $_POST['removed_images'] ?? [];
        $removedImages = array_unique($removedImages);
        $removedHashes = [];
        
        foreach ($removedImages as $removedPath) {
            if (file_exists($removedPath)) {
                $removedHashes[] = md5_file($removedPath);
                unlink($removedPath);
            }
        }
        
        // Include remaining existing images (not removed)
        $existingImages = $_POST['existing_images'] ?? [];
        $existingImages = array_unique($existingImages);
        
        foreach ($existingImages as $path) {
            if (file_exists($path)) {
                $hash = md5_file($path);
                if (!in_array($hash, $removedHashes) && !in_array($hash, $hashes)) {
                    $imagePaths[] = $path;
                    $hashes[] = $hash;
                }
            }
        }
        
        // Handle new uploads (NO size/type/count checks on PHP)
        if (!empty($_FILES['images']['tmp_name'][0])) {
        
            foreach ($_FILES['images']['tmp_name'] as $key => $tmpName) {
        
                if ($_FILES['images']['error'][$key] === UPLOAD_ERR_OK) {
        
                    $hash = md5_file($tmpName);
        
                    // Skip duplicates
                    if (in_array($hash, $hashes)) {
                        continue;
                    }
        
                    // Upload (JS already checks type & size)
                    $uploadedPath = secure_upload(
                        $tmpName,
                        $tempImagesDir
                    );
        
                    if ($uploadedPath) {
        
                        // Resize uploaded image
                        $resizedImageData = resizeImage($uploadedPath);
        
                        if ($resizedImageData !== false) {
                            file_put_contents($uploadedPath, $resizedImageData);
                        }
        
                        $imagePaths[] = $uploadedPath;
                        $hashes[] = $hash;
                    }
                }
            }
        }
        
        // Final clean list
        $imagePaths = array_values(array_unique($imagePaths));
    
    
            // Store in session for payment processing
            $_SESSION['pending_property'] = [
                'name' => $name,
                'property_ad_Land_size' => $property_ad_Land_size,
                'adnamecategory' =>$addcategory,
                'product_price' => $product_price,
                'distric' => $distric,
                'auto_facilities_last' => $auto_facilities_last,
                'mannual_facilities_last' => $mannual_facilities_last,
                'roomcount' => $roomcount,
                'kitchencount' => $kitchencount,
                'bathroomcount' => $bathroomcount,
                'property_ad_Property_Size' => $property_ad_Property_Size,
                'property_ad_nearest_town' => $property_ad_nearest_town,
                'google_map_lat' => $google_map_lat,
                'google_map_lng' => $google_map_lng,
                'google_map_address' => $google_map_address,
                'google_map_place_name' => $google_map_place_name,
                'Address' => $Address,
                'other_detail' => $other_detail,
                'images' => $imagePaths,
                'publisher_id' => $publisher_id,
                'expirationDate' => $expirationDate,
                'price' => $price,
                'phones' => $phones_string,          
                'phone_display' => $display_string, 
                'subaddcategory' => 'Tourismforsale_rent Ad'
            ];
    
              // Count the number of ads published by this publisher
            $query = "SELECT COUNT(*) as total FROM property WHERE publisher_id = ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("i", $publisher_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();
            $adcount = $row['total'];
            
            // Decide whether to redirect to payment or success page
            if ($adcount >= 10) {
                header("Location: payment.php?addcategory=" . urlencode($addcategory));
        
            } else {
                header("Location: Tourismforrent_payment_success.php?status=success");
            }
            exit();

    $processingId = 'proc_' . uniqid() . '_' . time();
    
    // Store processing info
    $_SESSION['processing'][$processingId] = [
        'status' => 'processing',
        'adcount' => $adcount,
        'redirect_to' => ($adcount >= 10) ? 'payment.php' : 'Tourismforrent_payment_success.php',
        'addcategory' => $addcategory,
        'created_at' => time(),
        'expires_at' => time() + 300 // 5 minutes
    ];
    
    // Determine redirect URL
    $redirectUrl = ($adcount >= 10) 
        ? "payment.php?addcategory=" . urlencode($addcategory) . "&processing_id=" . $processingId
        : "Tourismforrent_payment_success.php?status=success&processing_id=" . $processingId;
    
    // For AJAX requests, return JSON
    if ($isAjax) {
        header('Content-Type: application/json');
        echo json_encode([
            'status' => 'success',
            'message' => 'Ad submitted successfully',
            'redirect' => $redirectUrl,
            'processing_id' => $processingId,
            'requires_payment' => ($adcount >= 10)
        ]);
        exit();
    } else {
        // Traditional form submission
        header("Location: " . $redirectUrl);
        exit();
    }
    
        } catch (Exception $e) {
    $_SESSION['error'] = $e->getMessage();

    $_SESSION['old_input'] = $_POST;

    // Redirect back to the form page
    header("Location: " . $_SERVER['HTTP_REFERER']); // or manually to the form page
    exit();
}
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['propertytourismupdateService'])) {

    try {
         $text_fields = [
            $_POST['name'] ?? '',
            $_POST['product_price'] ?? '',
            $_POST['Address'] ?? '',
            $_POST['property_ad_Property_Size'] ?? '',
            $_POST['property_ad_nearest_town'] ?? '',
            $_POST['other_detail'] ?? ''
        
        ];

        $found_prohibited_word = '';
        foreach ($text_fields as $field) {
            foreach ($prohibited_words as $badword) {
                if (stripos($field, $badword) !== false) {
                    $found_prohibited_word = $badword;
                    break 2;
                }
            }
        }

        if ($found_prohibited_word) {
            $_SESSION['error'] = "Your ad contains prohibited content ('{$found_prohibited_word}'). Please remove it and try again.";
            header("Location: {$_SERVER['HTTP_REFERER']}");
            exit();
        }
        
        $conn->begin_transaction();
        $serviceId = isset($_POST['property_ad_id']) ? validate_int($_POST['property_ad_id']) : 0;
        $status = isset($_POST['status']) ? '1' : '0';
        $phones = $_POST['phones'] ?? [];
        $display_hidden = $_POST['display_hidden'] ?? [];
        
        $valid_phones = [];
        $valid_display = [];
        
        foreach ($phones as $index => $phone) {
            $phone = trim($phone);
            if (!empty($phone)) {
                $valid_phones[] = $phone;
                
                // Get display status from hidden inputs
                $display_status = isset($display_hidden[$index]) ? $display_hidden[$index] : '1';
                $valid_display[] = $display_status;
            }
        }
        
        // Convert to comma-separated strings
        $phones_string = implode(',', $valid_phones);
        $display_string = implode(',', $valid_display);
        $name = isset($_POST['name']) ? validate_string($_POST['name']): '';
        $property_ad_Land_Size = isset($_POST['property_ad_Land_Size']) ? validate_string($_POST['property_ad_Land_Size']): '';
        $product_price = isset($_POST['product_price']) ? validate_string($_POST['product_price']): '';
        $distric = isset($_POST['distric']) ? validate_string($_POST['distric']): '';
        $roomcount = isset($_POST['roomcount']) ? validate_string($_POST['roomcount']): '';
        $kitchencount = isset($_POST['kitchencount']) ? validate_string($_POST['kitchencount']): '';
        $property_ad_Property_Size = isset($_POST['property_ad_Property_Size']) ? validate_string($_POST['property_ad_Property_Size']): '';
        $google_map_link = isset($_POST['google_map_link']) ? validate_url($_POST['google_map_link']): '';
        $property_ad_nearest_town = isset($_POST['property_ad_nearest_town']) ? validate_string($_POST['property_ad_nearest_town']): '';
        $Address = isset($_POST['Address']) ? validate_string($_POST['Address']): '';
        $manual_facilities_raw = $_POST['mannual_facilities'] ?? ''; 
        $manual_facilities_raw = is_array($manual_facilities_raw) ? implode(',', $manual_facilities_raw) : $manual_facilities_raw;
        $mannual_facilities_last = array_filter(array_map('trim', explode(',', $manual_facilities_raw)));
        $mannual_facilities_last_inserting = implode(',', $mannual_facilities_last ?? []);

       $auto_facilities = $_POST['auto_facilities'] ?? [];
        // Convert string to array if needed
        if (is_string($auto_facilities)) {
            $auto_facilities = array_filter(array_map('trim', explode(',', $auto_facilities)));
        } else {
            $auto_facilities = array_map('trim', (array)$auto_facilities);
        }
        
        $auto_facilities_last = $auto_facilities;
        $auto_facilities_last_inserting = implode(',', $auto_facilities_last ?? []);

        $other_detail = isset($_POST['other_detail']) ? validate_string($_POST['other_detail']): '';
        $other_detail = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $other_detail); 
        $other_detail = mb_convert_encoding($other_detail, "UTF-8", "auto");

        // Fetch existing images from database
        $existingImageArray = [];
        $stmtFetch = $conn->prepare("SELECT property_ad_images FROM property WHERE property_ad_id = ?");
        $stmtFetch->bind_param("i", $serviceId);
        $stmtFetch->execute();
        $result = $stmtFetch->get_result();
        if ($row = $result->fetch_assoc()) {
            $existingImageArray = !empty($row['property_ad_images']) ? explode(',', $row['property_ad_images']) : [];
        }
        $stmtFetch->close();
        
        // Handle Additional Images
        $removedImages = json_decode($_POST['removedImages'] ?? '[]', true);
        $removedImages = is_array($removedImages) ? $removedImages : [];
        
        foreach ($removedImages as $removedImg) {
            $fullPath = "../admin/" . ltrim($removedImg, '/');
            if (file_exists($fullPath)) @unlink($fullPath);
        }
        
        $remainingImages = array_diff($existingImageArray, $removedImages);
        $uploadedImages = [];
        
        if (!empty($_FILES['fileImg']['tmp_name'][0])) {
            $allowedMime = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png'];
            $uploadDir = "../admin/assets/uploads/property/add_images/";
            $watermarkPath = 'watermark.png'; 
        
            foreach ($_FILES['fileImg']['tmp_name'] as $i => $tmpPath) {
                if (!empty($tmpPath)) {
                    // Upload image
                    $path = secure_upload_update($tmpPath, $uploadDir, $allowedMime);
                   
                    // Resize image and get image data
                    $resizedImageData = resizeImage($path, 800, 75);
                    
                    // Save the resized image back to the same path
                    file_put_contents($path, $resizedImageData);
                   
                    // Add watermark after resizing
                    add_image_watermark($path, $watermarkPath);
                    $uploadedImages[] = str_replace("../admin/", "../admin/", $path);
                }
            }
        }
        
        $finalImages = array_merge($remainingImages, $uploadedImages);
        $finalImagesString = implode(',', $finalImages);

        // =====================
        // Update property table
        // =====================
        $stmt1 = $conn->prepare("UPDATE property SET 
            name=?, price=?, district=?, property_ad_Land_size=?, property_ad_Property_Size=?, google_map=?,
            status=?, property_ad_nearest_town=?, property_ad_address=?, property_ad_images=?, roomcount=?,
            kitchencount=?, mannual_facilities=?, auto_facilities=?, property_ad_other_detail=? WHERE property_ad_id =?");

        $stmt1->bind_param("sssssssssssssssi", 
            $name, $product_price, $distric, $property_ad_Land_Size, $property_ad_Property_Size, $google_map_link,
            $status, $property_ad_nearest_town, $Address, $finalImagesString, $roomcount,
            $kitchencount, $mannual_facilities_last_inserting, $auto_facilities_last_inserting, $other_detail, $serviceId
        );
        $stmt1->execute();
        $stmt1->close();

        $stmt2 = $conn->prepare("UPDATE addpublisher SET phones = ?, phone_display = ? WHERE publisher_id = ?");

        $stmt2->bind_param("ssi", $phones_string, $display_string, $publisher_id);
        $stmt2->execute();
        $stmt2->close();

        // Generate slug
        $slug = generateSlug($name, $distric);
        $slug = makeUniqueSlug($slug, $conn);

        
        $stmt3 = $conn->prepare("UPDATE allads SET slug = ? WHERE each_category_id = ? AND category_code = 'property'");
        
        $stmt3->bind_param("si", $slug, $serviceId);
        $stmt3->execute();
        $stmt3->close();

        $conn->commit();
        redirect($admin_panel_url, "Tourism ad updated successfully.");
    } catch (Exception $e) {
        $_SESSION['error'] = $e->getMessage();
        $_SESSION['old_input'] = $_POST;
        header("Location: " . $_SERVER['HTTP_REFERER']);
        exit();
    }
}


//EventHall&BanquetHall for rent addition

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['EventHall&BanquetHallforRent_ad_category']) && !isset($_POST['propertyEventHall&BanquetHallforRentupdateService'])) {

    try {
        
        validate_csrf();
         $text_fields = [
            $_POST['name'] ?? '',
            $_POST['product_price'] ?? '',
            $_POST['Address'] ?? '',
            $_POST['property_ad_Property_Size'] ?? '',
            $_POST['property_ad_nearest_town'] ?? '',
            $_POST['other_detail'] ?? ''
        
        ];

        $found_prohibited_word = '';
        foreach ($text_fields as $field) {
            foreach ($prohibited_words as $badword) {
                if (stripos($field, $badword) !== false) {
                    $found_prohibited_word = $badword;
                    break 2;
                }
            }
        }

        if ($found_prohibited_word) {
            $_SESSION['error'] = "Your ad contains prohibited content ('{$found_prohibited_word}'). Please remove it and try again.";
            header("Location: {$_SERVER['HTTP_REFERER']}");
            exit();
        }
        
        $addcategory = 'EventHall&BanquetHallfor_rent';
        $name = isset($_POST['name']) ? validate_string($_POST['name']): '';
        $property_ad_Land_size = isset($_POST['property_ad_Land_size']) ? validate_string($_POST['property_ad_Land_size']): '';
        $product_price = isset($_POST['product_price']) ? validate_string($_POST['product_price']): '';
        $distric = isset($_POST['distric']) ? validate_string($_POST['distric']): '';
        $roomcount = isset($_POST['roomcount']) ? validate_string($_POST['roomcount']): '';
        $bathroomcount = isset($_POST['bathroomcount']) ? validate_string($_POST['bathroomcount']): '';
        $kitchencount = isset($_POST['kitchencount']) ? validate_string($_POST['kitchencount']): '';
        $property_ad_Property_Size = isset($_POST['property_ad_Property_Size']) ? validate_string($_POST['property_ad_Property_Size']): '';
        $google_map_lat = isset($_POST['google_map_lat']) ? mysqli_real_escape_string($conn, $_POST['google_map_lat']) : NULL;
        $google_map_lng = isset($_POST['google_map_lng']) ? mysqli_real_escape_string($conn, $_POST['google_map_lng']) : NULL;
        $google_map_address = isset($_POST['google_map_address']) ? mysqli_real_escape_string($conn, $_POST['google_map_address']) : NULL;
        $google_map_place_name = isset($_POST['google_map_place_name']) ? mysqli_real_escape_string($conn, $_POST['google_map_place_name']) : NULL;        
        $property_ad_nearest_town = isset($_POST['property_ad_nearest_town']) ? validate_string($_POST['property_ad_nearest_town']): '';
        $Address = isset($_POST['Address']) ? validate_string($_POST['Address']): '';
        $manual_facilities_raw = $_POST['manual_facilities'] ?? ''; 
        $manual_facilities_raw = is_array($manual_facilities_raw) ? implode(',', $manual_facilities_raw) : $manual_facilities_raw;
        $mannual_facilities_last = array_filter(array_map('trim', explode(',', $manual_facilities_raw)));
        $auto_facilities = $_POST['auto_facilities'] ?? [];
        $auto_facilities_last = array_map('trim', $auto_facilities);
        $other_detail = isset($_POST['other_detail']) ? validate_string($_POST['other_detail']): '';
        $other_detail = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $other_detail); 
        $other_detail = mb_convert_encoding($other_detail, "UTF-8", "auto");
        $phones = $_POST['phones'] ?? [];
        $display_hidden = $_POST['display_hidden'] ?? [];
        
        $valid_phones = [];
        $valid_display = [];
        
        foreach ($phones as $index => $phone) {
            $phone = trim($phone);
            if (!empty($phone)) {
                $valid_phones[] = $phone;
                
                // Get display status from hidden inputs
                $display_status = isset($display_hidden[$index]) ? $display_hidden[$index] : '1';
                $valid_display[] = $display_status;
            }
        }
        
        // Convert to comma-separated strings
        $phones_string = implode(',', $valid_phones);
        $display_string = implode(',', $valid_display);
        $selected_duration = isset($_POST['date_of_exp']) ? validate_string($_POST['date_of_exp']) : 'two_month';   
        $pricing = [
            'one_week'   => 400.00,
            'two_week'   => 600.00,
            'one_month'  => 800.00,
            'two_month'  => 1400.00,
        ];
        
        if (!isset($pricing[$selected_duration])) {
            throw new InvalidArgumentException("Invalid duration selected");
        }
        
        $price = $pricing[$selected_duration];
        $daysMap = ['one_week' => 7, 'two_week' => 14, 'one_month' => 30, 'two_month' => 60];
        $expirationDate = date("Y-m-d", strtotime("+" . $daysMap[$selected_duration] . " days"));

        // Process additional images
        $imagePaths = [];
        $hashes = [];
        
        $tempImagesDir = "../admin/assets/uploads/temp_uploads/property/add_images/";
        
        // Process removed images
        $removedImages = $_POST['removed_images'] ?? [];
        $removedImages = array_unique($removedImages);
        $removedHashes = [];
        
        foreach ($removedImages as $removedPath) {
            if (file_exists($removedPath)) {
                $removedHashes[] = md5_file($removedPath);
                unlink($removedPath);
            }
        }
        
        // Include remaining existing images (not removed)
        $existingImages = $_POST['existing_images'] ?? [];
        $existingImages = array_unique($existingImages);
        
        foreach ($existingImages as $path) {
            if (file_exists($path)) {
                $hash = md5_file($path);
                if (!in_array($hash, $removedHashes) && !in_array($hash, $hashes)) {
                    $imagePaths[] = $path;
                    $hashes[] = $hash;
                }
            }
        }
        
        // Handle new uploads (NO size/type/count checks on PHP)
        if (!empty($_FILES['images']['tmp_name'][0])) {
        
            foreach ($_FILES['images']['tmp_name'] as $key => $tmpName) {
        
                if ($_FILES['images']['error'][$key] === UPLOAD_ERR_OK) {
        
                    $hash = md5_file($tmpName);
        
                    // Skip duplicates
                    if (in_array($hash, $hashes)) {
                        continue;
                    }
        
                    // Upload (JS already checks type & size)
                    $uploadedPath = secure_upload(
                        $tmpName,
                        $tempImagesDir
                    );
        
                    if ($uploadedPath) {
        
                        // Resize uploaded image
                        $resizedImageData = resizeImage($uploadedPath);
        
                        if ($resizedImageData !== false) {
                            file_put_contents($uploadedPath, $resizedImageData);
                        }
        
                        $imagePaths[] = $uploadedPath;
                        $hashes[] = $hash;
                    }
                }
            }
        }
        
        // Final clean list
        $imagePaths = array_values(array_unique($imagePaths));
    
    
            // Store in session for payment processing
            $_SESSION['pending_property'] = [
                'name' => $name,
                'property_ad_Land_size' => $property_ad_Land_size,
                'adnamecategory' =>$addcategory,
                'product_price' => $product_price,
                'distric' => $distric,
                'auto_facilities_last' => $auto_facilities_last,
                'mannual_facilities_last' => $mannual_facilities_last,
                'roomcount' => $roomcount,
                'kitchencount' => $kitchencount,
                'bathroomcount' => $bathroomcount,
                'property_ad_Property_Size' => $property_ad_Property_Size,
                'property_ad_nearest_town' => $property_ad_nearest_town,
                'google_map_lat' => $google_map_lat,
                'google_map_lng' => $google_map_lng,
                'google_map_address' => $google_map_address,
                'google_map_place_name' => $google_map_place_name,
                'Address' => $Address,
                'other_detail' => $other_detail,
                'images' => $imagePaths,
                'publisher_id' => $publisher_id,
                'expirationDate' => $expirationDate,
                'price' => $price,
                'phones' => $phones_string,          
                'phone_display' => $display_string, 
                'addcategory' => 'EventHall&BanquetHallforsale_rent'
            ];
    
              // Count the number of ads published by this publisher
            $query = "SELECT COUNT(*) as total FROM property WHERE publisher_id = ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("i", $publisher_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();
            $adcount = $row['total'];
            
            // Decide whether to redirect to payment or success page
            if ($adcount >= 10) {
                header("Location: payment.php?addcategory=" . urlencode($addcategory));
        
            } else {
                header("Location: BanquetHallforRent_ad_category_payment_success.php?status=success");
            }
            exit();

    $processingId = 'proc_' . uniqid() . '_' . time();
    
    // Store processing info
    $_SESSION['processing'][$processingId] = [
        'status' => 'processing',
        'adcount' => $adcount,
        'redirect_to' => ($adcount >= 10) ? 'payment.php' : 'BanquetHallforRent_ad_category_payment_success.php',
        'addcategory' => $addcategory,
        'created_at' => time(),
        'expires_at' => time() + 300 // 5 minutes
    ];
    
    // Determine redirect URL
    $redirectUrl = ($adcount >= 10) 
        ? "payment.php?addcategory=" . urlencode($addcategory) . "&processing_id=" . $processingId
        : "BanquetHallforRent_ad_category_payment_success.php?status=success&processing_id=" . $processingId;
    
    // For AJAX requests, return JSON
    if ($isAjax) {
        header('Content-Type: application/json');
        echo json_encode([
            'status' => 'success',
            'message' => 'Ad submitted successfully',
            'redirect' => $redirectUrl,
            'processing_id' => $processingId,
            'requires_payment' => ($adcount >= 10)
        ]);
        exit();
    } else {
        // Traditional form submission
        header("Location: " . $redirectUrl);
        exit();
    }
    
        } catch (Exception $e) {
    $_SESSION['error'] = $e->getMessage();

    $_SESSION['old_input'] = $_POST;

    // Redirect back to the form page
    header("Location: " . $_SERVER['HTTP_REFERER']); // or manually to the form page
    exit();
}
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['propertyEventHall&BanquetHallforRentupdateService'])) {

    try {
         $text_fields = [
            $_POST['name'] ?? '',
            $_POST['product_price'] ?? '',
            $_POST['Address'] ?? '',
            $_POST['property_ad_Property_Size'] ?? '',
            $_POST['property_ad_nearest_town'] ?? '',
            $_POST['other_detail'] ?? ''
        
        ];

        $found_prohibited_word = '';
        foreach ($text_fields as $field) {
            foreach ($prohibited_words as $badword) {
                if (stripos($field, $badword) !== false) {
                    $found_prohibited_word = $badword;
                    break 2;
                }
            }
        }

        if ($found_prohibited_word) {
            $_SESSION['error'] = "Your ad contains prohibited content ('{$found_prohibited_word}'). Please remove it and try again.";
            header("Location: {$_SERVER['HTTP_REFERER']}");
            exit();
        }
        
        $conn->begin_transaction();
        $serviceId = isset($_POST['property_ad_id']) ? validate_int($_POST['property_ad_id']) : 0;
        $status = isset($_POST['status']) ? '1' : '0';
        $phones = $_POST['phones'] ?? [];
        $display_hidden = $_POST['display_hidden'] ?? [];
        
        $valid_phones = [];
        $valid_display = [];
        
        foreach ($phones as $index => $phone) {
            $phone = trim($phone);
            if (!empty($phone)) {
                $valid_phones[] = $phone;
                
                // Get display status from hidden inputs
                $display_status = isset($display_hidden[$index]) ? $display_hidden[$index] : '1';
                $valid_display[] = $display_status;
            }
        }
        
        // Convert to comma-separated strings
        $phones_string = implode(',', $valid_phones);
        $display_string = implode(',', $valid_display);
        $name = isset($_POST['name']) ? validate_string($_POST['name']): '';
        $property_ad_Land_Size = isset($_POST['property_ad_Land_Size']) ? validate_string($_POST['property_ad_Land_Size']): '';
        $product_price = isset($_POST['product_price']) ? validate_string($_POST['product_price']): '';
        $distric = isset($_POST['distric']) ? validate_string($_POST['distric']): '';
        $roomcount = isset($_POST['roomcount']) ? validate_string($_POST['roomcount']): '';
        $kitchencount = isset($_POST['kitchencount']) ? validate_string($_POST['kitchencount']): '';
        $property_ad_Property_Size = isset($_POST['property_ad_Property_Size']) ? validate_string($_POST['property_ad_Property_Size']): '';
        $google_map_link = isset($_POST['google_map_link']) ? validate_url($_POST['google_map_link']): '';
        $property_ad_nearest_town = isset($_POST['property_ad_nearest_town']) ? validate_string($_POST['property_ad_nearest_town']): '';
        $Address = isset($_POST['Address']) ? validate_string($_POST['Address']): '';
        $manual_facilities_raw = $_POST['mannual_facilities'] ?? ''; 
        $manual_facilities_raw = is_array($manual_facilities_raw) ? implode(',', $manual_facilities_raw) : $manual_facilities_raw;
        $mannual_facilities_last = array_filter(array_map('trim', explode(',', $manual_facilities_raw)));
        $mannual_facilities_last_inserting = implode(',', $mannual_facilities_last ?? []);

       $auto_facilities = $_POST['auto_facilities'] ?? [];
        // Convert string to array if needed
        if (is_string($auto_facilities)) {
            $auto_facilities = array_filter(array_map('trim', explode(',', $auto_facilities)));
        } else {
            $auto_facilities = array_map('trim', (array)$auto_facilities);
        }
        
        $auto_facilities_last = $auto_facilities;
        $auto_facilities_last_inserting = implode(',', $auto_facilities_last ?? []);

        $other_detail = isset($_POST['other_detail']) ? validate_string($_POST['other_detail']): '';
        $other_detail = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $other_detail); 
        $other_detail = mb_convert_encoding($other_detail, "UTF-8", "auto");

        // Fetch existing images from database
        $existingImageArray = [];
        $stmtFetch = $conn->prepare("SELECT property_ad_images FROM property WHERE property_ad_id = ?");
        $stmtFetch->bind_param("i", $serviceId);
        $stmtFetch->execute();
        $result = $stmtFetch->get_result();
        if ($row = $result->fetch_assoc()) {
            $existingImageArray = !empty($row['property_ad_images']) ? explode(',', $row['property_ad_images']) : [];
        }
        $stmtFetch->close();
        
        // Handle Additional Images
        $removedImages = json_decode($_POST['removedImages'] ?? '[]', true);
        $removedImages = is_array($removedImages) ? $removedImages : [];
        
        foreach ($removedImages as $removedImg) {
            $fullPath = "../admin/" . ltrim($removedImg, '/');
            if (file_exists($fullPath)) @unlink($fullPath);
        }
        
        $remainingImages = array_diff($existingImageArray, $removedImages);
        $uploadedImages = [];
        
        if (!empty($_FILES['fileImg']['tmp_name'][0])) {
            $allowedMime = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png'];
            $uploadDir = "../admin/assets/uploads/property/add_images/";
            $watermarkPath = 'watermark.png'; 
        
            foreach ($_FILES['fileImg']['tmp_name'] as $i => $tmpPath) {
                if (!empty($tmpPath)) {
                    // Upload image
                    $path = secure_upload_update($tmpPath, $uploadDir, $allowedMime);
                   
                    // Resize image and get image data
                    $resizedImageData = resizeImage($path, 800, 75);
                    
                    // Save the resized image back to the same path
                    file_put_contents($path, $resizedImageData);
                   
                    // Add watermark after resizing
                    add_image_watermark($path, $watermarkPath);
                    $uploadedImages[] = str_replace("../admin/", "../admin/", $path);
                }
            }
        }
        
        $finalImages = array_merge($remainingImages, $uploadedImages);
        $finalImagesString = implode(',', $finalImages);

        // =====================
        // Update property table
        // =====================
        $stmt1 = $conn->prepare("UPDATE property SET 
            name=?, price=?, district=?, property_ad_Land_size=?, property_ad_Property_Size=?, google_map=?,
            status=?, property_ad_nearest_town=?, property_ad_address=?, property_ad_images=?, roomcount=?,
            kitchencount=?, mannual_facilities=?, auto_facilities=?, property_ad_other_detail=? WHERE property_ad_id =?");

        $stmt1->bind_param("sssssssssssssssi", 
            $name, $product_price, $distric, $property_ad_Land_Size, $property_ad_Property_Size, $google_map_link,
            $status, $property_ad_nearest_town, $Address, $finalImagesString, $roomcount,
            $kitchencount, $mannual_facilities_last_inserting, $auto_facilities_last_inserting, $other_detail, $serviceId
        );
        $stmt1->execute();
        $stmt1->close();

        $stmt2 = $conn->prepare("UPDATE addpublisher SET phones = ?, phone_display = ? WHERE publisher_id = ?");

        $stmt2->bind_param("ssi", $phones_string, $display_string, $publisher_id);
        $stmt2->execute();
        $stmt2->close();

        // Generate slug
        $slug = generateSlug($name, $distric);
        $slug = makeUniqueSlug($slug, $conn);

        
        $stmt3 = $conn->prepare("UPDATE allads SET slug = ? WHERE each_category_id = ? AND category_code = 'property'");
        
        $stmt3->bind_param("si", $slug, $serviceId);
        $stmt3->execute();
        $stmt3->close();

        $conn->commit();
        redirect($admin_panel_url, "EventHall & BanquetHallforRent ad updated successfully.");
    } catch (Exception $e) {
        $_SESSION['error'] = $e->getMessage();
        $_SESSION['old_input'] = $_POST;
        header("Location: " . $_SERVER['HTTP_REFERER']);
        exit();
    }
}


//landforsale addition

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['landforsale_ad_category']) && !isset($_POST['propertylandsaleupdateService'])) {

    try {
        
        validate_csrf();
         $text_fields = [
            $_POST['name'] ?? '',
            $_POST['product_price'] ?? '',
            $_POST['Address'] ?? '',
            $_POST['property_ad_Land_size'] ?? '',
            $_POST['property_ad_nearest_town'] ?? '',
            $_POST['other_detail'] ?? ''
        
        ];

        $found_prohibited_word = '';
        foreach ($text_fields as $field) {
            foreach ($prohibited_words as $badword) {
                if (stripos($field, $badword) !== false) {
                    $found_prohibited_word = $badword;
                    break 2;
                }
            }
        }

        if ($found_prohibited_word) {
            $_SESSION['error'] = "Your ad contains prohibited content ('{$found_prohibited_word}'). Please remove it and try again.";
            header("Location: {$_SERVER['HTTP_REFERER']}");
            exit();
        }
        
        $addcategory = 'property';
        $name = isset($_POST['name']) ? validate_string($_POST['name']): '';
        $property_ad_Land_size = isset($_POST['property_ad_Land_size']) ? validate_string($_POST['property_ad_Land_size']): '';
        $product_price = isset($_POST['product_price']) ? validate_string($_POST['product_price']): '';
        $distric = isset($_POST['distric']) ? validate_string($_POST['distric']): '';
        $google_map_lat = isset($_POST['google_map_lat']) ? mysqli_real_escape_string($conn, $_POST['google_map_lat']) : NULL;
        $google_map_lng = isset($_POST['google_map_lng']) ? mysqli_real_escape_string($conn, $_POST['google_map_lng']) : NULL;
        $google_map_address = isset($_POST['google_map_address']) ? mysqli_real_escape_string($conn, $_POST['google_map_address']) : NULL;
        $google_map_place_name = isset($_POST['google_map_place_name']) ? mysqli_real_escape_string($conn, $_POST['google_map_place_name']) : NULL;
        $property_ad_nearest_town = isset($_POST['property_ad_nearest_town']) ? validate_string($_POST['property_ad_nearest_town']): '';
        $manual_facilities_raw = $_POST['manual_facilities'] ?? ''; 
        $manual_facilities_raw = is_array($manual_facilities_raw) ? implode(',', $manual_facilities_raw) : $manual_facilities_raw;
        $mannual_facilities_last = array_filter(array_map('trim', explode(',', $manual_facilities_raw)));
        $auto_facilities = $_POST['auto_facilities'] ?? [];
        $auto_facilities_last = array_map('trim', $auto_facilities);
        $other_detail = isset($_POST['other_detail']) ? validate_string($_POST['other_detail']): '';
        $other_detail = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $other_detail); 
        $other_detail = mb_convert_encoding($other_detail, "UTF-8", "auto");
        $phones = $_POST['phones'] ?? [];
        $display_hidden = $_POST['display_hidden'] ?? [];
        
        $valid_phones = [];
        $valid_display = [];
        
        foreach ($phones as $index => $phone) {
            $phone = trim($phone);
            if (!empty($phone)) {
                $valid_phones[] = $phone;
                
                // Get display status from hidden inputs
                $display_status = isset($display_hidden[$index]) ? $display_hidden[$index] : '1';
                $valid_display[] = $display_status;
            }
        }
        
        // Convert to comma-separated strings
        $phones_string = implode(',', $valid_phones);
        $display_string = implode(',', $valid_display);
        $selected_duration = isset($_POST['date_of_exp']) ? validate_string($_POST['date_of_exp']) : 'two_month';   
        $pricing = [
            'one_week'   => 400.00,
            'two_week'   => 600.00,
            'one_month'  => 800.00,
            'two_month'  => 1400.00,
        ];
        
        if (!isset($pricing[$selected_duration])) {
            throw new InvalidArgumentException("Invalid duration selected");
        }
        
        $price = $pricing[$selected_duration];
        $daysMap = ['one_week' => 7, 'two_week' => 14, 'one_month' => 30, 'two_month' => 60];
        $expirationDate = date("Y-m-d", strtotime("+" . $daysMap[$selected_duration] . " days"));

        $imagePaths = [];
        $hashes = [];
        
        $tempImagesDir = "../admin/assets/uploads/temp_uploads/property/add_images/";
        
        // Process removed images
        $removedImages = $_POST['removed_images'] ?? [];
        $removedImages = array_unique($removedImages);
        $removedHashes = [];
        
        foreach ($removedImages as $removedPath) {
            if (file_exists($removedPath)) {
                $removedHashes[] = md5_file($removedPath);
                unlink($removedPath);
            }
        }
        
        // Include remaining existing images (not removed)
        $existingImages = $_POST['existing_images'] ?? [];
        $existingImages = array_unique($existingImages);
        
        foreach ($existingImages as $path) {
            if (file_exists($path)) {
                $hash = md5_file($path);
                if (!in_array($hash, $removedHashes) && !in_array($hash, $hashes)) {
                    $imagePaths[] = $path;
                    $hashes[] = $hash;
                }
            }
        }
        
        // Handle new uploads (NO size/type/count checks on PHP)
        if (!empty($_FILES['images']['tmp_name'][0])) {
        
            foreach ($_FILES['images']['tmp_name'] as $key => $tmpName) {
        
                if ($_FILES['images']['error'][$key] === UPLOAD_ERR_OK) {
        
                    $hash = md5_file($tmpName);
        
                    // Skip duplicates
                    if (in_array($hash, $hashes)) {
                        continue;
                    }
        
                    // Upload (JS already checks type & size)
                    $uploadedPath = secure_upload(
                        $tmpName,
                        $tempImagesDir
                    );
        
                    if ($uploadedPath) {
        
                        // Resize uploaded image
                        $resizedImageData = resizeImage($uploadedPath);
        
                        if ($resizedImageData !== false) {
                            file_put_contents($uploadedPath, $resizedImageData);
                        }
        
                        $imagePaths[] = $uploadedPath;
                        $hashes[] = $hash;
                    }
                }
            }
        }
        
        // Final clean list
        $imagePaths = array_values(array_unique($imagePaths));

    
    
            // Store in session for payment processing
            $_SESSION['pending_property'] = [
                'name' => $name,
                'property_ad_Land_size' => $property_ad_Land_size,
                'adnamecategory' =>$addcategory,
                'product_price' => $product_price,
                'distric' => $distric,
                'auto_facilities_last' => $auto_facilities_last,
                'mannual_facilities_last' => $mannual_facilities_last,
                'property_ad_nearest_town' => $property_ad_nearest_town,
                'google_map_lat' => $google_map_lat,
                'google_map_lng' => $google_map_lng,
                'google_map_address' => $google_map_address,
                'google_map_place_name' => $google_map_place_name,
                'other_detail' => $other_detail,
                'images' => $imagePaths,
                'publisher_id' => $publisher_id,
                'expirationDate' => $expirationDate,
                'price' => $price,
                'phones' => $phones_string,          
                'phone_display' => $display_string,  
                'subaddcategory' => 'Land For Sale Ad'
            ];
    
              // Count the number of ads published by this publisher
            $query = "SELECT COUNT(*) as total FROM property WHERE publisher_id = ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("i", $publisher_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();
            $adcount = $row['total'];
            
            // Decide whether to redirect to payment or success page
            if ($adcount >= 10) {
                header("Location: payment.php?addcategory=" . urlencode($addcategory));
        
            } else {
                header("Location: landforsale_payment_success.php?status=success");
            }
            exit();

    $processingId = 'proc_' . uniqid() . '_' . time();
    
    // Store processing info
    $_SESSION['processing'][$processingId] = [
        'status' => 'processing',
        'adcount' => $adcount,
        'redirect_to' => ($adcount >= 10) ? 'payment.php' : 'landforsale_payment_success.php',
        'addcategory' => $addcategory,
        'created_at' => time(),
        'expires_at' => time() + 300 // 5 minutes
    ];
    
    // Determine redirect URL
    $redirectUrl = ($adcount >= 10) 
        ? "payment.php?addcategory=" . urlencode($addcategory) . "&processing_id=" . $processingId
        : "landforsale_payment_success.php?status=success&processing_id=" . $processingId;
    
    // For AJAX requests, return JSON
    if ($isAjax) {
        header('Content-Type: application/json');
        echo json_encode([
            'status' => 'success',
            'message' => 'Ad submitted successfully',
            'redirect' => $redirectUrl,
            'processing_id' => $processingId,
            'requires_payment' => ($adcount >= 10)
        ]);
        exit();
    } else {
        // Traditional form submission
        header("Location: " . $redirectUrl);
        exit();
    }
    
        } catch (Exception $e) {
    $_SESSION['error'] = $e->getMessage();

    $_SESSION['old_input'] = $_POST;

    // Redirect back to the form page
    header("Location: " . $_SERVER['HTTP_REFERER']); // or manually to the form page
    exit();
}
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['propertylandsaleupdateService'])) {

    try {
         $text_fields = [
            $_POST['name'] ?? '',
            $_POST['product_price'] ?? '',
            $_POST['Address'] ?? '',
            $_POST['property_ad_Land_size'] ?? '',
            $_POST['property_ad_nearest_town'] ?? '',
            $_POST['other_detail'] ?? ''
        
        ];

        $found_prohibited_word = '';
        foreach ($text_fields as $field) {
            foreach ($prohibited_words as $badword) {
                if (stripos($field, $badword) !== false) {
                    $found_prohibited_word = $badword;
                    break 2;
                }
            }
        }

        if ($found_prohibited_word) {
            $_SESSION['error'] = "Your ad contains prohibited content ('{$found_prohibited_word}'). Please remove it and try again.";
            header("Location: {$_SERVER['HTTP_REFERER']}");
            exit();
        }
        
        $conn->begin_transaction();
        $serviceId = isset($_POST['property_ad_id']) ? validate_int($_POST['property_ad_id']) : 0;
        $status = isset($_POST['status']) ? '1' : '0';
        $phones = $_POST['phones'] ?? [];
        $display_hidden = $_POST['display_hidden'] ?? [];
        
        $valid_phones = [];
        $valid_display = [];
        
        foreach ($phones as $index => $phone) {
            $phone = trim($phone);
            if (!empty($phone)) {
                $valid_phones[] = $phone;
                
                // Get display status from hidden inputs
                $display_status = isset($display_hidden[$index]) ? $display_hidden[$index] : '1';
                $valid_display[] = $display_status;
            }
        }
        
        // Convert to comma-separated strings
        $phones_string = implode(',', $valid_phones);
        $display_string = implode(',', $valid_display);
        $name = isset($_POST['name']) ? validate_string($_POST['name']): '';
        $property_ad_Land_size = isset($_POST['property_ad_Land_size']) ? validate_string($_POST['property_ad_Land_size']): '';
        $product_price = isset($_POST['product_price']) ? validate_string($_POST['product_price']): '';
        $distric = isset($_POST['distric']) ? validate_string($_POST['distric']): '';
        $property_ad_Property_Size = isset($_POST['property_ad_Property_Size']) ? validate_string($_POST['property_ad_Property_Size']): '';
        $google_map_lat = isset($_POST['google_map_lat']) ? mysqli_real_escape_string($conn, $_POST['google_map_lat']) : NULL;
        $google_map_lng = isset($_POST['google_map_lng']) ? mysqli_real_escape_string($conn, $_POST['google_map_lng']) : NULL;
        $google_map_address = isset($_POST['google_map_address']) ? mysqli_real_escape_string($conn, $_POST['google_map_address']) : NULL;
        $google_map_place_name = isset($_POST['google_map_place_name']) ? mysqli_real_escape_string($conn, $_POST['google_map_place_name']) : NULL;
        $property_ad_nearest_town = isset($_POST['property_ad_nearest_town']) ? validate_string($_POST['property_ad_nearest_town']): '';

        $manual_facilities_raw = $_POST['manual_facilities'] ?? ($_POST['mannual_facilities'] ?? ''); // tolerate both keys
        if (is_array($manual_facilities_raw)) {
            $manual_arr = $manual_facilities_raw;
        } else {
            $manual_arr = array_filter(array_map('trim', explode(',', (string)$manual_facilities_raw)));
        }
        $mannual_facilities_last_inserting = implode(',', array_filter(array_map('trim', (array)$manual_arr)));

        $auto_facilities = $_POST['auto_facilities'] ?? [];
        if (is_string($auto_facilities)) {
            $auto_facilities = array_filter(array_map('trim', explode(',', $auto_facilities)));
        } else {
            $auto_facilities = array_map('trim', (array)$auto_facilities);
        }
        $auto_facilities_last_inserting = implode(',', array_filter($auto_facilities));

        $other_detail = isset($_POST['other_detail']) ? validate_string($_POST['other_detail']): '';
        $other_detail = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $other_detail); 
        $other_detail = mb_convert_encoding($other_detail, "UTF-8", "auto");
        // Fetch existing images from database
        $existingImageArray = [];
        $stmtFetch = $conn->prepare("SELECT property_ad_images FROM property WHERE property_ad_id = ?");
        $stmtFetch->bind_param("i", $serviceId);
        $stmtFetch->execute();
        $result = $stmtFetch->get_result();
        if ($row = $result->fetch_assoc()) {
            $existingImageArray = !empty($row['property_ad_images']) ? explode(',', $row['property_ad_images']) : [];
        }
        $stmtFetch->close();
        
        // Handle Additional Images
        $removedImages = json_decode($_POST['removedImages'] ?? '[]', true);
        $removedImages = is_array($removedImages) ? $removedImages : [];
        
        foreach ($removedImages as $removedImg) {
            $fullPath = "../admin/" . ltrim($removedImg, '/');
            if (file_exists($fullPath)) @unlink($fullPath);
        }
        
        $remainingImages = array_diff($existingImageArray, $removedImages);
        $uploadedImages = [];
        
        if (!empty($_FILES['fileImg']['tmp_name'][0])) {
            $allowedMime = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png'];
            $uploadDir = "../admin/assets/uploads/property/add_images/";
            $watermarkPath = 'watermark.png'; 
        
            foreach ($_FILES['fileImg']['tmp_name'] as $i => $tmpPath) {
                if (!empty($tmpPath)) {
                    // Upload image
                    $path = secure_upload_update($tmpPath, $uploadDir, $allowedMime);
                   
                    // Resize image and get image data
                    $resizedImageData = resizeImage($path, 800, 75);
                    
                    // Save the resized image back to the same path
                    file_put_contents($path, $resizedImageData);
                   
                    // Add watermark after resizing
                    add_image_watermark($path, $watermarkPath);
                    $uploadedImages[] = str_replace("../admin/", "../admin/", $path);
                }
            }
        }
        
        $finalImages = array_merge($remainingImages, $uploadedImages);
        $finalImagesString = implode(',', $finalImages);

        // =====================
        // Update property table
        // =====================
        $stmt1 = $conn->prepare("UPDATE property SET 
            name=?, price=?, district=?, property_ad_Land_size=?, google_map_lat=?, google_map_lng=?, google_map_address=?, google_map_place_name=?,
            status=?, property_ad_nearest_town=?, property_ad_images=?,
            mannual_facilities=?, auto_facilities=?, property_ad_other_detail=? WHERE property_ad_id =?");

        $stmt1->bind_param("ssssssssssssssi", 
            $name, $product_price, $distric, $property_ad_Land_size, $google_map_lat, $google_map_lng, $google_map_address, $google_map_place_name,
            $status, $property_ad_nearest_town, $finalImagesString,
            $mannual_facilities_last_inserting, $auto_facilities_last_inserting, $other_detail, $serviceId
        );
        $stmt1->execute();
        $stmt1->close();

        $stmt2 = $conn->prepare("UPDATE addpublisher SET phones = ?, phone_display = ? WHERE publisher_id = ?");

        $stmt2->bind_param("ssi", $phones_string, $display_string, $publisher_id);
        $stmt2->execute();
        $stmt2->close();

        // Generate slug
        $slug = generateSlug($name, $distric);
        $slug = makeUniqueSlug($slug, $conn);

        
        $stmt3 = $conn->prepare("UPDATE allads SET slug = ? WHERE each_category_id = ? AND category_code = 'property'");
        
        $stmt3->bind_param("si", $slug, $serviceId);
        $stmt3->execute();
        $stmt3->close();

        $conn->commit();
        redirect($admin_panel_url, "Land For Sale Ad Updated Successfully.");
    } catch (Exception $e) {
        $_SESSION['error'] = $e->getMessage();
        $_SESSION['old_input'] = $_POST;
        header("Location: " . $_SERVER['HTTP_REFERER']);
        exit();
    }
}



//landforrent addition

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['landforrent_ad_category']) && !isset($_POST['propertylandrentupdateService'])) {

    try {
        
        validate_csrf();
         $text_fields = [
            $_POST['name'] ?? '',
            $_POST['product_price'] ?? '',
            $_POST['Address'] ?? '',
            $_POST['property_ad_Land_size'] ?? '',
            $_POST['property_ad_nearest_town'] ?? '',
            $_POST['other_detail'] ?? ''
        
        ];

        $found_prohibited_word = '';
        foreach ($text_fields as $field) {
            foreach ($prohibited_words as $badword) {
                if (stripos($field, $badword) !== false) {
                    $found_prohibited_word = $badword;
                    break 2;
                }
            }
        }

        if ($found_prohibited_word) {
            $_SESSION['error'] = "Your ad contains prohibited content ('{$found_prohibited_word}'). Please remove it and try again.";
            header("Location: {$_SERVER['HTTP_REFERER']}");
            exit();
        }
        
        $addcategory = 'property';
        $name = isset($_POST['name']) ? validate_string($_POST['name']): '';
        $property_ad_Land_size = isset($_POST['property_ad_Land_size']) ? validate_string($_POST['property_ad_Land_size']): '';
        $product_price = isset($_POST['product_price']) ? validate_string($_POST['product_price']): '';
        $distric = isset($_POST['distric']) ? validate_string($_POST['distric']): '';
        $google_map_lat = isset($_POST['google_map_lat']) ? mysqli_real_escape_string($conn, $_POST['google_map_lat']) : NULL;
        $google_map_lng = isset($_POST['google_map_lng']) ? mysqli_real_escape_string($conn, $_POST['google_map_lng']) : NULL;
        $google_map_address = isset($_POST['google_map_address']) ? mysqli_real_escape_string($conn, $_POST['google_map_address']) : NULL;
        $google_map_place_name = isset($_POST['google_map_place_name']) ? mysqli_real_escape_string($conn, $_POST['google_map_place_name']) : NULL;
        $property_ad_nearest_town = isset($_POST['property_ad_nearest_town']) ? validate_string($_POST['property_ad_nearest_town']): '';
        $manual_facilities_raw = $_POST['manual_facilities'] ?? ''; 
        $manual_facilities_raw = is_array($manual_facilities_raw) ? implode(',', $manual_facilities_raw) : $manual_facilities_raw;
        $mannual_facilities_last = array_filter(array_map('trim', explode(',', $manual_facilities_raw)));
        $auto_facilities = $_POST['auto_facilities'] ?? [];
        $auto_facilities_last = array_map('trim', $auto_facilities);
        $other_detail = isset($_POST['other_detail']) ? validate_string($_POST['other_detail']): '';
        $other_detail = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $other_detail); 
        $other_detail = mb_convert_encoding($other_detail, "UTF-8", "auto");
        $phones = $_POST['phones'] ?? [];
        $display_hidden = $_POST['display_hidden'] ?? [];
        
        $valid_phones = [];
        $valid_display = [];
        
        foreach ($phones as $index => $phone) {
            $phone = trim($phone);
            if (!empty($phone)) {
                $valid_phones[] = $phone;
                
                // Get display status from hidden inputs
                $display_status = isset($display_hidden[$index]) ? $display_hidden[$index] : '1';
                $valid_display[] = $display_status;
            }
        }
        
        // Convert to comma-separated strings
        $phones_string = implode(',', $valid_phones);
        $display_string = implode(',', $valid_display);
        $selected_duration = isset($_POST['date_of_exp']) ? validate_string($_POST['date_of_exp']) : 'two_month';   
        $pricing = [
            'one_week'   => 400.00,
            'two_week'   => 600.00,
            'one_month'  => 800.00,
            'two_month'  => 1400.00,
        ];
        
        if (!isset($pricing[$selected_duration])) {
            throw new InvalidArgumentException("Invalid duration selected");
        }
        
        $price = $pricing[$selected_duration];
        $daysMap = ['one_week' => 7, 'two_week' => 14, 'one_month' => 30, 'two_month' => 60];
        $expirationDate = date("Y-m-d", strtotime("+" . $daysMap[$selected_duration] . " days"));

        $imagePaths = [];
        $hashes = [];
        
        $tempImagesDir = "../admin/assets/uploads/temp_uploads/property/add_images/";
        
        // Process removed images
        $removedImages = $_POST['removed_images'] ?? [];
        $removedImages = array_unique($removedImages);
        $removedHashes = [];
        
        foreach ($removedImages as $removedPath) {
            if (file_exists($removedPath)) {
                $removedHashes[] = md5_file($removedPath);
                unlink($removedPath);
            }
        }
        
        // Include remaining existing images (not removed)
        $existingImages = $_POST['existing_images'] ?? [];
        $existingImages = array_unique($existingImages);
        
        foreach ($existingImages as $path) {
            if (file_exists($path)) {
                $hash = md5_file($path);
                if (!in_array($hash, $removedHashes) && !in_array($hash, $hashes)) {
                    $imagePaths[] = $path;
                    $hashes[] = $hash;
                }
            }
        }
        
        // Handle new uploads (NO size/type/count checks on PHP)
        if (!empty($_FILES['images']['tmp_name'][0])) {
        
            foreach ($_FILES['images']['tmp_name'] as $key => $tmpName) {
        
                if ($_FILES['images']['error'][$key] === UPLOAD_ERR_OK) {
        
                    $hash = md5_file($tmpName);
        
                    // Skip duplicates
                    if (in_array($hash, $hashes)) {
                        continue;
                    }
        
                    // Upload (JS already checks type & size)
                    $uploadedPath = secure_upload(
                        $tmpName,
                        $tempImagesDir
                    );
        
                    if ($uploadedPath) {
        
                        // Resize uploaded image
                        $resizedImageData = resizeImage($uploadedPath);
        
                        if ($resizedImageData !== false) {
                            file_put_contents($uploadedPath, $resizedImageData);
                        }
        
                        $imagePaths[] = $uploadedPath;
                        $hashes[] = $hash;
                    }
                }
            }
        }
        
        // Final clean list
        $imagePaths = array_values(array_unique($imagePaths));
    
    
            // Store in session for payment processing
            $_SESSION['pending_property'] = [
                'name' => $name,
                'property_ad_Land_size' => $property_ad_Land_size,
                'adnamecategory' =>$addcategory,
                'product_price' => $product_price,
                'distric' => $distric,
                'auto_facilities_last' => $auto_facilities_last,
                'mannual_facilities_last' => $mannual_facilities_last,
                'property_ad_nearest_town' => $property_ad_nearest_town,
                'google_map_lat' => $google_map_lat,
                'google_map_lng' => $google_map_lng,
                'google_map_address' => $google_map_address,
                'google_map_place_name' => $google_map_place_name,
                'other_detail' => $other_detail,
                'images' => $imagePaths,
                'publisher_id' => $publisher_id,
                'expirationDate' => $expirationDate,
                'price' => $price,
                'phones' => $phones_string,          
                'phone_display' => $display_string, 
                'subaddcategory' => 'Land For Rent Ad'
            ];
    
              // Count the number of ads published by this publisher
            $query = "SELECT COUNT(*) as total FROM property WHERE publisher_id = ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("i", $publisher_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();
            $adcount = $row['total'];
            
            // Decide whether to redirect to payment or success page
            if ($adcount >= 10) {
                header("Location: payment.php?addcategory=" . urlencode($addcategory));
        
            } else {
                header("Location: landforrent_payment_success.php?status=success");
            }
            exit();

            $processingId = 'proc_' . uniqid() . '_' . time();
    
    // Store processing info
    $_SESSION['processing'][$processingId] = [
        'status' => 'processing',
        'adcount' => $adcount,
        'redirect_to' => ($adcount >= 10) ? 'payment.php' : 'landforrent_payment_success.php',
        'addcategory' => $addcategory,
        'created_at' => time(),
        'expires_at' => time() + 300 // 5 minutes
    ];
    
    // Determine redirect URL
    $redirectUrl = ($adcount >= 10) 
        ? "payment.php?addcategory=" . urlencode($addcategory) . "&processing_id=" . $processingId
        : "landforrent_payment_success.php?status=success&processing_id=" . $processingId;
    
    // For AJAX requests, return JSON
    if ($isAjax) {
        header('Content-Type: application/json');
        echo json_encode([
            'status' => 'success',
            'message' => 'Ad submitted successfully',
            'redirect' => $redirectUrl,
            'processing_id' => $processingId,
            'requires_payment' => ($adcount >= 10)
        ]);
        exit();
    } else {
        // Traditional form submission
        header("Location: " . $redirectUrl);
        exit();
    }
    
        } catch (Exception $e) {
    $_SESSION['error'] = $e->getMessage();

    $_SESSION['old_input'] = $_POST;

    // Redirect back to the form page
    header("Location: " . $_SERVER['HTTP_REFERER']); // or manually to the form page
    exit();
}
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['propertylandrentupdateService'])) {

    try {
         $text_fields = [
            $_POST['name'] ?? '',
            $_POST['product_price'] ?? '',
            $_POST['Address'] ?? '',
            $_POST['property_ad_Land_size'] ?? '',
            $_POST['property_ad_nearest_town'] ?? '',
            $_POST['other_detail'] ?? ''
        
        ];

        $found_prohibited_word = '';
        foreach ($text_fields as $field) {
            foreach ($prohibited_words as $badword) {
                if (stripos($field, $badword) !== false) {
                    $found_prohibited_word = $badword;
                    break 2;
                }
            }
        }

        if ($found_prohibited_word) {
            $_SESSION['error'] = "Your ad contains prohibited content ('{$found_prohibited_word}'). Please remove it and try again.";
            header("Location: {$_SERVER['HTTP_REFERER']}");
            exit();
        }
        
        $conn->begin_transaction();
        $serviceId = isset($_POST['property_ad_id']) ? validate_int($_POST['property_ad_id']) : 0;
        $status = isset($_POST['status']) ? '1' : '0';
        $phones = $_POST['phones'] ?? [];
        $display_hidden = $_POST['display_hidden'] ?? [];
        
        $valid_phones = [];
        $valid_display = [];
        
        foreach ($phones as $index => $phone) {
            $phone = trim($phone);
            if (!empty($phone)) {
                $valid_phones[] = $phone;
                
                // Get display status from hidden inputs
                $display_status = isset($display_hidden[$index]) ? $display_hidden[$index] : '1';
                $valid_display[] = $display_status;
            }
        }
        
        // Convert to comma-separated strings
        $phones_string = implode(',', $valid_phones);
        $display_string = implode(',', $valid_display);
        $name = isset($_POST['name']) ? validate_string($_POST['name']): '';
        $property_ad_Land_size = isset($_POST['property_ad_Land_size']) ? validate_string($_POST['property_ad_Land_size']): '';
        $product_price = isset($_POST['product_price']) ? validate_string($_POST['product_price']): '';
        $distric = isset($_POST['distric']) ? validate_string($_POST['distric']): '';
        $property_ad_Property_Size = isset($_POST['property_ad_Property_Size']) ? validate_string($_POST['property_ad_Property_Size']): '';
        $google_map_lat = isset($_POST['google_map_lat']) ? mysqli_real_escape_string($conn, $_POST['google_map_lat']) : NULL;
        $google_map_lng = isset($_POST['google_map_lng']) ? mysqli_real_escape_string($conn, $_POST['google_map_lng']) : NULL;
        $google_map_address = isset($_POST['google_map_address']) ? mysqli_real_escape_string($conn, $_POST['google_map_address']) : NULL;
        $google_map_place_name = isset($_POST['google_map_place_name']) ? mysqli_real_escape_string($conn, $_POST['google_map_place_name']) : NULL;
        $property_ad_nearest_town = isset($_POST['property_ad_nearest_town']) ? validate_string($_POST['property_ad_nearest_town']): '';

        $manual_facilities_raw = $_POST['manual_facilities'] ?? ($_POST['mannual_facilities'] ?? ''); // tolerate both keys
        if (is_array($manual_facilities_raw)) {
            $manual_arr = $manual_facilities_raw;
        } else {
            $manual_arr = array_filter(array_map('trim', explode(',', (string)$manual_facilities_raw)));
        }
        $mannual_facilities_last_inserting = implode(',', array_filter(array_map('trim', (array)$manual_arr)));

        $auto_facilities = $_POST['auto_facilities'] ?? [];
        if (is_string($auto_facilities)) {
            $auto_facilities = array_filter(array_map('trim', explode(',', $auto_facilities)));
        } else {
            $auto_facilities = array_map('trim', (array)$auto_facilities);
        }
        $auto_facilities_last_inserting = implode(',', array_filter($auto_facilities));

        $other_detail = isset($_POST['other_detail']) ? validate_string($_POST['other_detail']): '';
        $other_detail = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $other_detail); 
        $other_detail = mb_convert_encoding($other_detail, "UTF-8", "auto");
// ...existing code...

        // Fetch existing images from database
        $existingImageArray = [];
        $stmtFetch = $conn->prepare("SELECT property_ad_images FROM property WHERE property_ad_id = ?");
        $stmtFetch->bind_param("i", $serviceId);
        $stmtFetch->execute();
        $result = $stmtFetch->get_result();
        if ($row = $result->fetch_assoc()) {
            $existingImageArray = !empty($row['property_ad_images']) ? explode(',', $row['property_ad_images']) : [];
        }
        $stmtFetch->close();
        
        // Handle Additional Images
        $removedImages = json_decode($_POST['removedImages'] ?? '[]', true);
        $removedImages = is_array($removedImages) ? $removedImages : [];
        
        foreach ($removedImages as $removedImg) {
            $fullPath = "../admin/" . ltrim($removedImg, '/');
            if (file_exists($fullPath)) @unlink($fullPath);
        }
        
        $remainingImages = array_diff($existingImageArray, $removedImages);
        $uploadedImages = [];
        
        if (!empty($_FILES['fileImg']['tmp_name'][0])) {
            $allowedMime = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png'];
            $uploadDir = "../admin/assets/uploads/property/add_images/";
            $watermarkPath = 'watermark.png'; 
        
            foreach ($_FILES['fileImg']['tmp_name'] as $i => $tmpPath) {
                if (!empty($tmpPath)) {
                    // Upload image
                    $path = secure_upload_update($tmpPath, $uploadDir, $allowedMime);
                   
                    // Resize image and get image data
                    $resizedImageData = resizeImage($path, 800, 75);
                    
                    // Save the resized image back to the same path
                    file_put_contents($path, $resizedImageData);
                   
                    // Add watermark after resizing
                    add_image_watermark($path, $watermarkPath);
                    $uploadedImages[] = str_replace("../admin/", "../admin/", $path);
                }
            }
        }
        
        $finalImages = array_merge($remainingImages, $uploadedImages);
        $finalImagesString = implode(',', $finalImages);

        // =====================
        // Update property table
        // =====================
        $stmt1 = $conn->prepare("UPDATE property SET 
            name=?, price=?, district=?, property_ad_Land_size=?, google_map_lat=?, google_map_lng=?, google_map_address=?, google_map_place_name=?,
            status=?, property_ad_nearest_town=?, property_ad_images=?,
            mannual_facilities=?, auto_facilities=?, property_ad_other_detail=? WHERE property_ad_id =?");

        $stmt1->bind_param("ssssssssssssssi", 
            $name, $product_price, $distric, $property_ad_Land_size, $google_map_lat, $google_map_lng, $google_map_address, $google_map_place_name,
            $status, $property_ad_nearest_town, $finalImagesString,
            $mannual_facilities_last_inserting, $auto_facilities_last_inserting, $other_detail, $serviceId
        );
        $stmt1->execute();
        $stmt1->close();

        $stmt2 = $conn->prepare("UPDATE addpublisher SET phones = ?, phone_display = ? WHERE publisher_id = ?");

        $stmt2->bind_param("ssi", $phones_string, $display_string, $publisher_id);
        $stmt2->execute();
        $stmt2->close();

        // Generate slug
        $slug = generateSlug($name, $distric);
        $slug = makeUniqueSlug($slug, $conn);

        
        $stmt3 = $conn->prepare("UPDATE allads SET slug = ? WHERE each_category_id = ? AND category_code = 'property'");
        
        $stmt3->bind_param("si", $slug, $serviceId);
        $stmt3->execute();
        $stmt3->close();

        $conn->commit();
        redirect($admin_panel_url, "Land Rent Ad Updated Successfully.");
    } catch (Exception $e) {
        $_SESSION['error'] = $e->getMessage();
        $_SESSION['old_input'] = $_POST;
        header("Location: " . $_SERVER['HTTP_REFERER']);
        exit();
    }
}



//Commercialbuildingforsale addition

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['Commercialbuildingforsale_ad_category']) && !isset($_POST['propertyCommercialbuildingforsaleupdateService'])) {

    try {
        
        validate_csrf();
         $text_fields = [
            $_POST['name'] ?? '',
            $_POST['product_price'] ?? '',
            $_POST['Address'] ?? '',
            $_POST['property_ad_Land_size'] ?? '',
            $_POST['property_ad_Property_Size'] ?? '',
            $_POST['property_ad_nearest_town'] ?? '',
            $_POST['other_detail'] ?? ''
        
        ];

        $found_prohibited_word = '';
        foreach ($text_fields as $field) {
            foreach ($prohibited_words as $badword) {
                if (stripos($field, $badword) !== false) {
                    $found_prohibited_word = $badword;
                    break 2;
                }
            }
        }

        if ($found_prohibited_word) {
            $_SESSION['error'] = "Your ad contains prohibited content ('{$found_prohibited_word}'). Please remove it and try again.";
            header("Location: {$_SERVER['HTTP_REFERER']}");
            exit();
        }
        
        $addcategory = 'property';
        $name = isset($_POST['name']) ? validate_string($_POST['name']): '';
        $property_ad_Land_Size = isset($_POST['property_ad_Land_Size']) ? validate_string($_POST['property_ad_Land_Size']): '';
        $product_price = isset($_POST['product_price']) ? validate_string($_POST['product_price']): '';
        $distric = isset($_POST['distric']) ? validate_string($_POST['distric']): '';
        $number_of_floors = isset($_POST['number_of_floors']) ? validate_string($_POST['number_of_floors']): '';
        $property_ad_Property_Size = isset($_POST['property_ad_Property_Size']) ? validate_string($_POST['property_ad_Property_Size']): '';
        $google_map_lat = isset($_POST['google_map_lat']) ? mysqli_real_escape_string($conn, $_POST['google_map_lat']) : NULL;
        $google_map_lng = isset($_POST['google_map_lng']) ? mysqli_real_escape_string($conn, $_POST['google_map_lng']) : NULL;
        $google_map_address = isset($_POST['google_map_address']) ? mysqli_real_escape_string($conn, $_POST['google_map_address']) : NULL;
        $google_map_place_name = isset($_POST['google_map_place_name']) ? mysqli_real_escape_string($conn, $_POST['google_map_place_name']) : NULL;
        $property_ad_nearest_town = isset($_POST['property_ad_nearest_town']) ? validate_string($_POST['property_ad_nearest_town']): '';
        $Address = isset($_POST['Address']) ? validate_string($_POST['Address']): '';
        $manual_facilities_raw = $_POST['manual_facilities'] ?? ''; 
        $manual_facilities_raw = is_array($manual_facilities_raw) ? implode(',', $manual_facilities_raw) : $manual_facilities_raw;
        $mannual_facilities_last = array_filter(array_map('trim', explode(',', $manual_facilities_raw)));
        $auto_facilities = $_POST['auto_facilities'] ?? [];
        $auto_facilities_last = array_map('trim', $auto_facilities);
        $other_detail = isset($_POST['other_detail']) ? validate_string($_POST['other_detail']): '';
        $other_detail = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $other_detail); 
        $other_detail = mb_convert_encoding($other_detail, "UTF-8", "auto");
        $phones = $_POST['phones'] ?? [];
        $display_hidden = $_POST['display_hidden'] ?? [];
        
        $valid_phones = [];
        $valid_display = [];
        
        foreach ($phones as $index => $phone) {
            $phone = trim($phone);
            if (!empty($phone)) {
                $valid_phones[] = $phone;
                
                // Get display status from hidden inputs
                $display_status = isset($display_hidden[$index]) ? $display_hidden[$index] : '1';
                $valid_display[] = $display_status;
            }
        }
        
        // Convert to comma-separated strings
        $phones_string = implode(',', $valid_phones);
        $display_string = implode(',', $valid_display);
        $selected_duration = isset($_POST['date_of_exp']) ? validate_string($_POST['date_of_exp']) : 'two_month';   
        $pricing = [
            'one_week'   => 400.00,
            'two_week'   => 600.00,
            'one_month'  => 800.00,
            'two_month'  => 1400.00,
        ];
        
        if (!isset($pricing[$selected_duration])) {
            throw new InvalidArgumentException("Invalid duration selected");
        }
        
        $price = $pricing[$selected_duration];
        $daysMap = ['one_week' => 7, 'two_week' => 14, 'one_month' => 30, 'two_month' => 60];
        $expirationDate = date("Y-m-d", strtotime("+" . $daysMap[$selected_duration] . " days"));

        // Process additional images
        $imagePaths = [];
        $hashes = [];
        
        $tempImagesDir = "../admin/assets/uploads/temp_uploads/property/add_images/";
        
        // Process removed images
        $removedImages = $_POST['removed_images'] ?? [];
        $removedImages = array_unique($removedImages);
        $removedHashes = [];
        
        foreach ($removedImages as $removedPath) {
            if (file_exists($removedPath)) {
                $removedHashes[] = md5_file($removedPath);
                unlink($removedPath);
            }
        }
        
        // Include remaining existing images (not removed)
        $existingImages = $_POST['existing_images'] ?? [];
        $existingImages = array_unique($existingImages);
        
        foreach ($existingImages as $path) {
            if (file_exists($path)) {
                $hash = md5_file($path);
                if (!in_array($hash, $removedHashes) && !in_array($hash, $hashes)) {
                    $imagePaths[] = $path;
                    $hashes[] = $hash;
                }
            }
        }
        
        // Handle new uploads (NO size/type/count checks on PHP)
        if (!empty($_FILES['images']['tmp_name'][0])) {
        
            foreach ($_FILES['images']['tmp_name'] as $key => $tmpName) {
        
                if ($_FILES['images']['error'][$key] === UPLOAD_ERR_OK) {
        
                    $hash = md5_file($tmpName);
        
                    // Skip duplicates
                    if (in_array($hash, $hashes)) {
                        continue;
                    }
        
                    // Upload (JS already checks type & size)
                    $uploadedPath = secure_upload(
                        $tmpName,
                        $tempImagesDir
                    );
        
                    if ($uploadedPath) {
        
                        // Resize uploaded image
                        $resizedImageData = resizeImage($uploadedPath);
        
                        if ($resizedImageData !== false) {
                            file_put_contents($uploadedPath, $resizedImageData);
                        }
        
                        $imagePaths[] = $uploadedPath;
                        $hashes[] = $hash;
                    }
                }
            }
        }
        
        // Final clean list
        $imagePaths = array_values(array_unique($imagePaths));
    
    
            // Store in session for payment processing
            $_SESSION['pending_property'] = [
                'name' => $name,
                'property_ad_Land_Size' => $property_ad_Land_Size,
                'adnamecategory' =>$addcategory,
                'product_price' => $product_price,
                'distric' => $distric,
                'auto_facilities_last' => $auto_facilities_last,
                'mannual_facilities_last' => $mannual_facilities_last,
                'number_of_floors' => $number_of_floors,
                'property_ad_Property_Size' => $property_ad_Property_Size,
                'property_ad_nearest_town' => $property_ad_nearest_town,
                'google_map_lat' => $google_map_lat,
                'google_map_lng' => $google_map_lng,
                'google_map_address' => $google_map_address,
                'google_map_place_name' => $google_map_place_name,
                'Address' => $Address,
                'other_detail' => $other_detail,
                'images' => $imagePaths,
                'publisher_id' => $publisher_id,
                'expirationDate' => $expirationDate,
                'price' => $price,
                'phones' => $phones_string,          
                'phone_display' => $display_string, 
                'subaddcategory' => 'Commercial Building For Sale Ad'
            ];
    
              // Count the number of ads published by this publisher
            $query = "SELECT COUNT(*) as total FROM property WHERE publisher_id = ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("i", $publisher_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();
            $adcount = $row['total'];
            
            // Decide whether to redirect to payment or success page
            if ($adcount >= 10) {
                header("Location: payment.php?addcategory=" . urlencode($addcategory));
        
            } else {
                header("Location: Commercialbuildingforsale_payment_success.php?status=success");
            }
            exit();

            $processingId = 'proc_' . uniqid() . '_' . time();
    
    // Store processing info
    $_SESSION['processing'][$processingId] = [
        'status' => 'processing',
        'adcount' => $adcount,
        'redirect_to' => ($adcount >= 10) ? 'payment.php' : 'Commercialbuildingforsale_payment_success.php',
        'addcategory' => $addcategory,
        'created_at' => time(),
        'expires_at' => time() + 300 // 5 minutes
    ];
    
    // Determine redirect URL
    $redirectUrl = ($adcount >= 10) 
        ? "payment.php?addcategory=" . urlencode($addcategory) . "&processing_id=" . $processingId
        : "Commercialbuildingforsale_payment_success.php?status=success&processing_id=" . $processingId;
    
    // For AJAX requests, return JSON
    if ($isAjax) {
        header('Content-Type: application/json');
        echo json_encode([
            'status' => 'success',
            'message' => 'Ad submitted successfully',
            'redirect' => $redirectUrl,
            'processing_id' => $processingId,
            'requires_payment' => ($adcount >= 10)
        ]);
        exit();
    } else {
        // Traditional form submission
        header("Location: " . $redirectUrl);
        exit();
    }
    
        } catch (Exception $e) {
    $_SESSION['error'] = $e->getMessage();

    $_SESSION['old_input'] = $_POST;

    // Redirect back to the form page
    header("Location: " . $_SERVER['HTTP_REFERER']); // or manually to the form page
    exit();
}
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['propertyCommercialbuildingforsaleupdateService'])) {

    try {
         $text_fields = [
            $_POST['name'] ?? '',
            $_POST['product_price'] ?? '',
            $_POST['Address'] ?? '',
            $_POST['property_ad_Land_size'] ?? '',
            $_POST['property_ad_Property_Size'] ?? '',
            $_POST['property_ad_nearest_town'] ?? '',
            $_POST['other_detail'] ?? ''
        
        ];

        $found_prohibited_word = '';
        foreach ($text_fields as $field) {
            foreach ($prohibited_words as $badword) {
                if (stripos($field, $badword) !== false) {
                    $found_prohibited_word = $badword;
                    break 2;
                }
            }
        }

        if ($found_prohibited_word) {
            $_SESSION['error'] = "Your ad contains prohibited content ('{$found_prohibited_word}'). Please remove it and try again.";
            header("Location: {$_SERVER['HTTP_REFERER']}");
            exit();
        }
        
        $conn->begin_transaction();
        $serviceId = isset($_POST['property_ad_id']) ? validate_int($_POST['property_ad_id']) : 0;
        $status = isset($_POST['status']) ? '1' : '0';
        $phones = $_POST['phones'] ?? [];
        $display_hidden = $_POST['display_hidden'] ?? [];
        
        $valid_phones = [];
        $valid_display = [];
        
        foreach ($phones as $index => $phone) {
            $phone = trim($phone);
            if (!empty($phone)) {
                $valid_phones[] = $phone;
                
                // Get display status from hidden inputs
                $display_status = isset($display_hidden[$index]) ? $display_hidden[$index] : '1';
                $valid_display[] = $display_status;
            }
        }
        
        // Convert to comma-separated strings
        $phones_string = implode(',', $valid_phones);
        $display_string = implode(',', $valid_display);
        $name = isset($_POST['name']) ? validate_string($_POST['name']): '';
        $property_ad_Land_Size = isset($_POST['property_ad_Land_Size']) ? validate_string($_POST['property_ad_Land_Size']): '';
        $product_price = isset($_POST['product_price']) ? validate_string($_POST['product_price']): '';
        $distric = isset($_POST['distric']) ? validate_string($_POST['distric']): '';
        $numberoffloor = isset($_POST['numberoffloor']) ? validate_string($_POST['numberoffloor']): '';
        $property_ad_Property_Size = isset($_POST['property_ad_Property_Size']) ? validate_string($_POST['property_ad_Property_Size']): '';
        $google_map_lat = isset($_POST['google_map_lat']) ? mysqli_real_escape_string($conn, $_POST['google_map_lat']) : NULL;
        $google_map_lng = isset($_POST['google_map_lng']) ? mysqli_real_escape_string($conn, $_POST['google_map_lng']) : NULL;
        $google_map_address = isset($_POST['google_map_address']) ? mysqli_real_escape_string($conn, $_POST['google_map_address']) : NULL;
        $google_map_place_name = isset($_POST['google_map_place_name']) ? mysqli_real_escape_string($conn, $_POST['google_map_place_name']) : NULL;
        $property_ad_nearest_town = isset($_POST['property_ad_nearest_town']) ? validate_string($_POST['property_ad_nearest_town']): '';
         $Address = isset($_POST['Address']) ? validate_string($_POST['Address']): '';

        $manual_facilities_raw = $_POST['manual_facilities'] ?? ($_POST['mannual_facilities'] ?? ''); // tolerate both keys
        if (is_array($manual_facilities_raw)) {
            $manual_arr = $manual_facilities_raw;
        } else {
            $manual_arr = array_filter(array_map('trim', explode(',', (string)$manual_facilities_raw)));
        }
        $mannual_facilities_last_inserting = implode(',', array_filter(array_map('trim', (array)$manual_arr)));

        $auto_facilities = $_POST['auto_facilities'] ?? [];
        if (is_string($auto_facilities)) {
            $auto_facilities = array_filter(array_map('trim', explode(',', $auto_facilities)));
        } else {
            $auto_facilities = array_map('trim', (array)$auto_facilities);
        }
        $auto_facilities_last_inserting = implode(',', array_filter($auto_facilities));

        $other_detail = isset($_POST['other_detail']) ? validate_string($_POST['other_detail']): '';
        $other_detail = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $other_detail); 
        $other_detail = mb_convert_encoding($other_detail, "UTF-8", "auto");
// ...existing code...

        // Fetch existing images from database
        $existingImageArray = [];
        $stmtFetch = $conn->prepare("SELECT property_ad_images FROM property WHERE property_ad_id = ?");
        $stmtFetch->bind_param("i", $serviceId);
        $stmtFetch->execute();
        $result = $stmtFetch->get_result();
        if ($row = $result->fetch_assoc()) {
            $existingImageArray = !empty($row['property_ad_images']) ? explode(',', $row['property_ad_images']) : [];
        }
        $stmtFetch->close();
        
        // Handle Additional Images
        $removedImages = json_decode($_POST['removedImages'] ?? '[]', true);
        $removedImages = is_array($removedImages) ? $removedImages : [];
        
        foreach ($removedImages as $removedImg) {
            $fullPath = "../admin/" . ltrim($removedImg, '/');
            if (file_exists($fullPath)) @unlink($fullPath);
        }
        
        $remainingImages = array_diff($existingImageArray, $removedImages);
        $uploadedImages = [];
        
        if (!empty($_FILES['fileImg']['tmp_name'][0])) {
            $allowedMime = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png'];
            $uploadDir = "../admin/assets/uploads/property/add_images/";
            $watermarkPath = 'watermark.png'; 
        
            foreach ($_FILES['fileImg']['tmp_name'] as $i => $tmpPath) {
                if (!empty($tmpPath)) {
                    // Upload image
                    $path = secure_upload_update($tmpPath, $uploadDir, $allowedMime);
                   
                    // Resize image and get image data
                    $resizedImageData = resizeImage($path, 800, 75);
                    
                    // Save the resized image back to the same path
                    file_put_contents($path, $resizedImageData);
                   
                    // Add watermark after resizing
                    add_image_watermark($path, $watermarkPath);
                    $uploadedImages[] = str_replace("../admin/", "../admin/", $path);
                }
            }
        }
        
        $finalImages = array_merge($remainingImages, $uploadedImages);
        $finalImagesString = implode(',', $finalImages);
        // =====================
        // Update property table
        // =====================
        $stmt1 = $conn->prepare("UPDATE property SET 
            name=?, price=?, district=?, property_ad_land_size=?, property_ad_Property_Size=?, google_map_lat=?, google_map_lng=?, google_map_address=?, google_map_place_name=?,
            status=?, property_ad_nearest_town=?, property_ad_address=?, property_ad_images=?, 
            numberoffloor=?, mannual_facilities=?, auto_facilities=?, property_ad_other_detail=? WHERE property_ad_id =?");

        $stmt1->bind_param("sssssssssssssssssi", 
            $name, $product_price, $distric, $property_ad_Land_Size, $property_ad_Property_Size, $google_map_lat, $google_map_lng, $google_map_address, $google_map_place_name,
            $status, $property_ad_nearest_town, $Address, $finalImagesString,
            $numberoffloor, $mannual_facilities_last_inserting, $auto_facilities_last_inserting, $other_detail, $serviceId
        );
        $stmt1->execute();
        $stmt1->close();

        $stmt2 = $conn->prepare("UPDATE addpublisher SET phones = ?, phone_display = ? WHERE publisher_id = ?");

        $stmt2->bind_param("ssi", $phones_string, $display_string, $publisher_id);
        $stmt2->execute();
        $stmt2->close();

        // Generate slug
        $slug = generateSlug($name, $distric);
        $slug = makeUniqueSlug($slug, $conn);

        
        $stmt3 = $conn->prepare("UPDATE allads SET slug = ? WHERE each_category_id = ? AND category_code = 'property'");
        
        $stmt3->bind_param("si", $slug, $serviceId);
        $stmt3->execute();
        $stmt3->close();

        $conn->commit();
        redirect($admin_panel_url, "Commercial Building For Sale Ad Updated Successfully.");
    } catch (Exception $e) {
        $_SESSION['error'] = $e->getMessage();
        $_SESSION['old_input'] = $_POST;
        header("Location: " . $_SERVER['HTTP_REFERER']);
        exit();
    }
}





//Commercialbuildingforrent addition

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['Commercialbuildingforrent_ad_category']) && !isset($_POST['propertyCommercialbuildingforrentupdateService'])) {

    try {
        
        validate_csrf();
         $text_fields = [
            $_POST['name'] ?? '',
            $_POST['product_price'] ?? '',
            $_POST['Address'] ?? '',
            $_POST['property_ad_Land_Size'] ?? '',
            $_POST['property_ad_Property_Size'] ?? '',
            $_POST['property_ad_nearest_town'] ?? '',
            $_POST['other_detail'] ?? ''
        
        ];

        $found_prohibited_word = '';
        foreach ($text_fields as $field) {
            foreach ($prohibited_words as $badword) {
                if (stripos($field, $badword) !== false) {
                    $found_prohibited_word = $badword;
                    break 2;
                }
            }
        }

        if ($found_prohibited_word) {
            $_SESSION['error'] = "Your ad contains prohibited content ('{$found_prohibited_word}'). Please remove it and try again.";
            header("Location: {$_SERVER['HTTP_REFERER']}");
            exit();
        }
        
        $addcategory = 'property';
        $name = isset($_POST['name']) ? validate_string($_POST['name']): '';
        $property_ad_Land_Size = isset($_POST['property_ad_Land_Size']) ? validate_string($_POST['property_ad_Land_Size']): '';
        $product_price = isset($_POST['product_price']) ? validate_string($_POST['product_price']): '';
        $distric = isset($_POST['distric']) ? validate_string($_POST['distric']): '';
        $numberoffloor = isset($_POST['number_of_floors']) ? validate_string($_POST['number_of_floors']): '';
        $property_ad_Property_Size = isset($_POST['property_ad_Property_Size']) ? validate_string($_POST['property_ad_Property_Size']): '';
        $google_map_lat = isset($_POST['google_map_lat']) ? mysqli_real_escape_string($conn, $_POST['google_map_lat']) : NULL;
        $google_map_lng = isset($_POST['google_map_lng']) ? mysqli_real_escape_string($conn, $_POST['google_map_lng']) : NULL;
        $google_map_address = isset($_POST['google_map_address']) ? mysqli_real_escape_string($conn, $_POST['google_map_address']) : NULL;
        $google_map_place_name = isset($_POST['google_map_place_name']) ? mysqli_real_escape_string($conn, $_POST['google_map_place_name']) : NULL;
        $property_ad_nearest_town = isset($_POST['property_ad_nearest_town']) ? validate_string($_POST['property_ad_nearest_town']): '';
        $Address = isset($_POST['Address']) ? validate_string($_POST['Address']): '';
        $manual_facilities_raw = $_POST['manual_facilities'] ?? ''; 
        $manual_facilities_raw = is_array($manual_facilities_raw) ? implode(',', $manual_facilities_raw) : $manual_facilities_raw;
        $mannual_facilities_last = array_filter(array_map('trim', explode(',', $manual_facilities_raw)));
        $auto_facilities = $_POST['auto_facilities'] ?? [];
        $auto_facilities_last = array_map('trim', $auto_facilities);
        $other_detail = isset($_POST['other_detail']) ? validate_string($_POST['other_detail']): '';
        $other_detail = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $other_detail); 
        $other_detail = mb_convert_encoding($other_detail, "UTF-8", "auto");
        $phones = $_POST['phones'] ?? [];
        $display_hidden = $_POST['display_hidden'] ?? [];
        
        $valid_phones = [];
        $valid_display = [];
        
        foreach ($phones as $index => $phone) {
            $phone = trim($phone);
            if (!empty($phone)) {
                $valid_phones[] = $phone;
                
                // Get display status from hidden inputs
                $display_status = isset($display_hidden[$index]) ? $display_hidden[$index] : '1';
                $valid_display[] = $display_status;
            }
        }
        
        // Convert to comma-separated strings
        $phones_string = implode(',', $valid_phones);
        $display_string = implode(',', $valid_display);
        $selected_duration = isset($_POST['date_of_exp']) ? validate_string($_POST['date_of_exp']) : 'two_month';   
        $pricing = [
            'one_week'   => 400.00,
            'two_week'   => 600.00,
            'one_month'  => 800.00,
            'two_month'  => 1400.00,
        ];
        
        if (!isset($pricing[$selected_duration])) {
            throw new InvalidArgumentException("Invalid duration selected");
        }
        
        $price = $pricing[$selected_duration];
        $daysMap = ['one_week' => 7, 'two_week' => 14, 'one_month' => 30, 'two_month' => 60];
        $expirationDate = date("Y-m-d", strtotime("+" . $daysMap[$selected_duration] . " days"));

        $imagePaths = [];
        $hashes = [];
        
        $tempImagesDir = "../admin/assets/uploads/temp_uploads/property/add_images/";
        
        // Process removed images
        $removedImages = $_POST['removed_images'] ?? [];
        $removedImages = array_unique($removedImages);
        $removedHashes = [];
        
        foreach ($removedImages as $removedPath) {
            if (file_exists($removedPath)) {
                $removedHashes[] = md5_file($removedPath);
                unlink($removedPath);
            }
        }
        
        // Include remaining existing images (not removed)
        $existingImages = $_POST['existing_images'] ?? [];
        $existingImages = array_unique($existingImages);
        
        foreach ($existingImages as $path) {
            if (file_exists($path)) {
                $hash = md5_file($path);
                if (!in_array($hash, $removedHashes) && !in_array($hash, $hashes)) {
                    $imagePaths[] = $path;
                    $hashes[] = $hash;
                }
            }
        }
        
        // Handle new uploads (NO size/type/count checks on PHP)
        if (!empty($_FILES['images']['tmp_name'][0])) {
        
            foreach ($_FILES['images']['tmp_name'] as $key => $tmpName) {
        
                if ($_FILES['images']['error'][$key] === UPLOAD_ERR_OK) {
        
                    $hash = md5_file($tmpName);
        
                    // Skip duplicates
                    if (in_array($hash, $hashes)) {
                        continue;
                    }
        
                    // Upload (JS already checks type & size)
                    $uploadedPath = secure_upload(
                        $tmpName,
                        $tempImagesDir
                    );
        
                    if ($uploadedPath) {
        
                        // Resize uploaded image
                        $resizedImageData = resizeImage($uploadedPath);
        
                        if ($resizedImageData !== false) {
                            file_put_contents($uploadedPath, $resizedImageData);
                        }
        
                        $imagePaths[] = $uploadedPath;
                        $hashes[] = $hash;
                    }
                }
            }
        }
        
        // Final clean list
        $imagePaths = array_values(array_unique($imagePaths));
    
    
            // Store in session for payment processing
            $_SESSION['pending_property'] = [
                'name' => $name,
                'property_ad_Land_Size' => $property_ad_Land_Size,
                'adnamecategory' =>$addcategory,
                'product_price' => $product_price,
                'distric' => $distric,
                'auto_facilities_last' => $auto_facilities_last,
                'mannual_facilities_last' => $mannual_facilities_last,
                'numberoffloor' => $numberoffloor,
                'property_ad_Property_Size' => $property_ad_Property_Size,
                'property_ad_nearest_town' => $property_ad_nearest_town,
                'google_map_lat' => $google_map_lat,
                'google_map_lng' => $google_map_lng,
                'google_map_address' => $google_map_address,
                'google_map_place_name' => $google_map_place_name,
                'Address' => $Address,
                'other_detail' => $other_detail,
                'images' => $imagePaths,
                'publisher_id' => $publisher_id,
                'expirationDate' => $expirationDate,
                'price' => $price,
                'phones' => $phones_string,          
                'phone_display' => $display_string, 
                'subaddcategory' => 'Commercial Building For Rent Ad'
            ];
    
              // Count the number of ads published by this publisher
            $query = "SELECT COUNT(*) as total FROM property WHERE publisher_id = ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("i", $publisher_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();
            $adcount = $row['total'];
            
            // Decide whether to redirect to payment or success page
            if ($adcount >= 10) {
                header("Location: payment.php?addcategory=" . urlencode($addcategory));
        
            } else {
                header("Location: Commercialbuildingforrent_payment_success.php?status=success");
            }
            exit();

            $processingId = 'proc_' . uniqid() . '_' . time();
    
    // Store processing info
    $_SESSION['processing'][$processingId] = [
        'status' => 'processing',
        'adcount' => $adcount,
        'redirect_to' => ($adcount >= 10) ? 'payment.php' : 'Commercialbuildingforrent_payment_success.php',
        'addcategory' => $addcategory,
        'created_at' => time(),
        'expires_at' => time() + 300 // 5 minutes
    ];
    
    // Determine redirect URL
    $redirectUrl = ($adcount >= 10) 
        ? "payment.php?addcategory=" . urlencode($addcategory) . "&processing_id=" . $processingId
        : "Commercialbuildingforrent_payment_success.php?status=success&processing_id=" . $processingId;
    
    // For AJAX requests, return JSON
    if ($isAjax) {
        header('Content-Type: application/json');
        echo json_encode([
            'status' => 'success',
            'message' => 'Ad submitted successfully',
            'redirect' => $redirectUrl,
            'processing_id' => $processingId,
            'requires_payment' => ($adcount >= 10)
        ]);
        exit();
    } else {
        // Traditional form submission
        header("Location: " . $redirectUrl);
        exit();
    }
    
        } catch (Exception $e) {
    $_SESSION['error'] = $e->getMessage();

    $_SESSION['old_input'] = $_POST;

    // Redirect back to the form page
    header("Location: " . $_SERVER['HTTP_REFERER']); // or manually to the form page
    exit();
}
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['propertyCommercialbuildingforrentupdateService'])) {

    try {
         $text_fields = [
            $_POST['name'] ?? '',
            $_POST['product_price'] ?? '',
            $_POST['Address'] ?? '',
            $_POST['property_ad_Land_Size'] ?? '',
            $_POST['property_ad_Property_Size'] ?? '',
            $_POST['property_ad_nearest_town'] ?? '',
            $_POST['other_detail'] ?? ''
        
        ];

        $found_prohibited_word = '';
        foreach ($text_fields as $field) {
            foreach ($prohibited_words as $badword) {
                if (stripos($field, $badword) !== false) {
                    $found_prohibited_word = $badword;
                    break 2;
                }
            }
        }

        if ($found_prohibited_word) {
            $_SESSION['error'] = "Your ad contains prohibited content ('{$found_prohibited_word}'). Please remove it and try again.";
            header("Location: {$_SERVER['HTTP_REFERER']}");
            exit();
        }
        
        $conn->begin_transaction();
        $serviceId = isset($_POST['property_ad_id']) ? validate_int($_POST['property_ad_id']) : 0;
        $status = isset($_POST['status']) ? '1' : '0';
        $phones = $_POST['phones'] ?? [];
        $display_hidden = $_POST['display_hidden'] ?? [];
        
        $valid_phones = [];
        $valid_display = [];
        
        foreach ($phones as $index => $phone) {
            $phone = trim($phone);
            if (!empty($phone)) {
                $valid_phones[] = $phone;
                
                // Get display status from hidden inputs
                $display_status = isset($display_hidden[$index]) ? $display_hidden[$index] : '1';
                $valid_display[] = $display_status;
            }
        }
        
        // Convert to comma-separated strings
        $phones_string = implode(',', $valid_phones);
        $display_string = implode(',', $valid_display);
        $name = isset($_POST['name']) ? validate_string($_POST['name']): '';
        $property_ad_Land_Size = isset($_POST['property_ad_Land_Size']) ? validate_string($_POST['property_ad_Land_Size']): '';
        $product_price = isset($_POST['product_price']) ? validate_string($_POST['product_price']): '';
        $distric = isset($_POST['distric']) ? validate_string($_POST['distric']): '';
        $numberoffloor = isset($_POST['numberoffloor']) ? validate_string($_POST['numberoffloor']): '';
        $property_ad_Property_Size = isset($_POST['property_ad_Property_Size']) ? validate_string($_POST['property_ad_Property_Size']): '';
        $google_map_lat = isset($_POST['google_map_lat']) ? mysqli_real_escape_string($conn, $_POST['google_map_lat']) : NULL;
        $google_map_lng = isset($_POST['google_map_lng']) ? mysqli_real_escape_string($conn, $_POST['google_map_lng']) : NULL;
        $google_map_address = isset($_POST['google_map_address']) ? mysqli_real_escape_string($conn, $_POST['google_map_address']) : NULL;
        $google_map_place_name = isset($_POST['google_map_place_name']) ? mysqli_real_escape_string($conn, $_POST['google_map_place_name']) : NULL;
        $property_ad_nearest_town = isset($_POST['property_ad_nearest_town']) ? validate_string($_POST['property_ad_nearest_town']): '';
         $Address = isset($_POST['Address']) ? validate_string($_POST['Address']): '';

        $manual_facilities_raw = $_POST['manual_facilities'] ?? ($_POST['mannual_facilities'] ?? ''); // tolerate both keys
        if (is_array($manual_facilities_raw)) {
            $manual_arr = $manual_facilities_raw;
        } else {
            $manual_arr = array_filter(array_map('trim', explode(',', (string)$manual_facilities_raw)));
        }
        $mannual_facilities_last_inserting = implode(',', array_filter(array_map('trim', (array)$manual_arr)));

        $auto_facilities = $_POST['auto_facilities'] ?? [];
        if (is_string($auto_facilities)) {
            $auto_facilities = array_filter(array_map('trim', explode(',', $auto_facilities)));
        } else {
            $auto_facilities = array_map('trim', (array)$auto_facilities);
        }
        $auto_facilities_last_inserting = implode(',', array_filter($auto_facilities));

        $other_detail = isset($_POST['other_detail']) ? validate_string($_POST['other_detail']): '';
        $other_detail = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $other_detail); 
        $other_detail = mb_convert_encoding($other_detail, "UTF-8", "auto");
// ...existing code...

        // Fetch existing images from database
        $existingImageArray = [];
        $stmtFetch = $conn->prepare("SELECT property_ad_images FROM property WHERE property_ad_id = ?");
        $stmtFetch->bind_param("i", $serviceId);
        $stmtFetch->execute();
        $result = $stmtFetch->get_result();
        if ($row = $result->fetch_assoc()) {
            $existingImageArray = !empty($row['property_ad_images']) ? explode(',', $row['property_ad_images']) : [];
        }
        $stmtFetch->close();
        
        // Handle Additional Images
        $removedImages = json_decode($_POST['removedImages'] ?? '[]', true);
        $removedImages = is_array($removedImages) ? $removedImages : [];
        
        foreach ($removedImages as $removedImg) {
            $fullPath = "../admin/" . ltrim($removedImg, '/');
            if (file_exists($fullPath)) @unlink($fullPath);
        }
        
        $remainingImages = array_diff($existingImageArray, $removedImages);
        $uploadedImages = [];
        
        if (!empty($_FILES['fileImg']['tmp_name'][0])) {
            $allowedMime = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png'];
            $uploadDir = "../admin/assets/uploads/property/add_images/";
            $watermarkPath = 'watermark.png'; 
        
            foreach ($_FILES['fileImg']['tmp_name'] as $i => $tmpPath) {
                if (!empty($tmpPath)) {
                    // Upload image
                    $path = secure_upload_update($tmpPath, $uploadDir, $allowedMime);
                   
                    // Resize image and get image data
                    $resizedImageData = resizeImage($path, 800, 75);
                    
                    // Save the resized image back to the same path
                    file_put_contents($path, $resizedImageData);
                   
                    // Add watermark after resizing
                    add_image_watermark($path, $watermarkPath);
                    $uploadedImages[] = str_replace("../admin/", "../admin/", $path);
                }
            }
        }
        
        $finalImages = array_merge($remainingImages, $uploadedImages);
        $finalImagesString = implode(',', $finalImages);

        // =====================
        // Update property table
        // =====================
        $stmt1 = $conn->prepare("UPDATE property SET 
            name=?, price=?, district=?, property_ad_land_size=?, property_ad_Property_Size=?, google_map_lat=?, google_map_lng=?, google_map_address=?, google_map_place_name=?,
            status=?, property_ad_nearest_town=?, property_ad_address=?, property_ad_images=?,
            numberoffloor=?, mannual_facilities=?, auto_facilities=?, property_ad_other_detail=? WHERE property_ad_id =?");

        $stmt1->bind_param("sssssssssssssssssi", 
            $name, $product_price, $distric, $property_ad_Land_Size, $property_ad_Property_Size, $google_map_lat, $google_map_lng, $google_map_address, $google_map_place_name,
            $status, $property_ad_nearest_town, $Address, $finalImagesString,
            $numberoffloor, $mannual_facilities_last_inserting, $auto_facilities_last_inserting, $other_detail, $serviceId
        );
        $stmt1->execute();
        $stmt1->close();

        $stmt2 = $conn->prepare("UPDATE addpublisher SET phones = ?, phone_display = ? WHERE publisher_id = ?");

        $stmt2->bind_param("ssi", $phones_string, $display_string, $publisher_id);
        $stmt2->execute();
        $stmt2->close();

        // Generate slug
        $slug = generateSlug($name, $distric);
        $slug = makeUniqueSlug($slug, $conn);

        
        $stmt3 = $conn->prepare("UPDATE allads SET slug = ? WHERE each_category_id = ? AND category_code = 'property'");
        
        $stmt3->bind_param("si", $slug, $serviceId);
        $stmt3->execute();
        $stmt3->close();

        $conn->commit();
        redirect($admin_panel_url, "Commercial Building Rent Ad Updated Successfully.");
    } catch (Exception $e) {
        $_SESSION['error'] = $e->getMessage();
        $_SESSION['old_input'] = $_POST;
        header("Location: " . $_SERVER['HTTP_REFERER']);
        exit();
    }
}


if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['plantationforsale_ad_category']) && !isset($_POST['propertyplantationforsaleupdateService'])) {

    try {
        
        validate_csrf();
         $text_fields = [
            $_POST['name'] ?? '',
            $_POST['product_price'] ?? '',
            $_POST['Address'] ?? '',
            $_POST['property_ad_Land_size'] ?? '',
            $_POST['property_ad_nearest_town'] ?? '',
            $_POST['other_detail'] ?? ''
        
        ];

        $found_prohibited_word = '';
        foreach ($text_fields as $field) {
            foreach ($prohibited_words as $badword) {
                if (stripos($field, $badword) !== false) {
                    $found_prohibited_word = $badword;
                    break 2;
                }
            }
        }

        if ($found_prohibited_word) {
            $_SESSION['error'] = "Your ad contains prohibited content ('{$found_prohibited_word}'). Please remove it and try again.";
            header("Location: {$_SERVER['HTTP_REFERER']}");
            exit();
        }
        
        $addcategory = 'plantationfor_sale';
        $name = isset($_POST['name']) ? validate_string($_POST['name']): '';
        $property_ad_Land_size = isset($_POST['property_ad_Land_size']) ? validate_string($_POST['property_ad_Land_size']): '';
        $product_price = isset($_POST['product_price']) ? validate_string($_POST['product_price']): '';
        $distric = isset($_POST['distric']) ? validate_string($_POST['distric']): '';
        $roomcount = isset($_POST['roomcount']) ? validate_string($_POST['roomcount']): '';
        $kitchencount = isset($_POST['kitchencount']) ? validate_string($_POST['kitchencount']): '';
        $bathroomcount = isset($_POST['bathroomcount']) ? validate_string($_POST['bathroomcount']): '';
        $property_ad_Property_Size = isset($_POST['property_ad_Property_Size']) ? validate_string($_POST['property_ad_Property_Size']): '';
        $google_map_lat = isset($_POST['google_map_lat']) ? mysqli_real_escape_string($conn, $_POST['google_map_lat']) : NULL;
        $google_map_lng = isset($_POST['google_map_lng']) ? mysqli_real_escape_string($conn, $_POST['google_map_lng']) : NULL;
        $google_map_address = isset($_POST['google_map_address']) ? mysqli_real_escape_string($conn, $_POST['google_map_address']) : NULL;
        $google_map_place_name = isset($_POST['google_map_place_name']) ? mysqli_real_escape_string($conn, $_POST['google_map_place_name']) : NULL;
        $property_ad_nearest_town = isset($_POST['property_ad_nearest_town']) ? validate_string($_POST['property_ad_nearest_town']): '';
        $Address = isset($_POST['Address']) ? validate_string($_POST['Address']): '';
        $manual_facilities_raw = $_POST['manual_facilities'] ?? ''; 
        $manual_facilities_raw = is_array($manual_facilities_raw) ? implode(',', $manual_facilities_raw) : $manual_facilities_raw;
        $mannual_facilities_last = array_filter(array_map('trim', explode(',', $manual_facilities_raw)));
        $auto_facilities = $_POST['auto_facilities'] ?? [];
        $auto_facilities_last = array_map('trim', $auto_facilities);
        $other_detail = isset($_POST['other_detail']) ? validate_string($_POST['other_detail']): '';
        $other_detail = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $other_detail); 
        $other_detail = mb_convert_encoding($other_detail, "UTF-8", "auto");
        $phones = $_POST['phones'] ?? [];
        $display_hidden = $_POST['display_hidden'] ?? [];
        
        $valid_phones = [];
        $valid_display = [];
        
        foreach ($phones as $index => $phone) {
            $phone = trim($phone);
            if (!empty($phone)) {
                $valid_phones[] = $phone;
                
                // Get display status from hidden inputs
                $display_status = isset($display_hidden[$index]) ? $display_hidden[$index] : '1';
                $valid_display[] = $display_status;
            }
        }
        
        // Convert to comma-separated strings
        $phones_string = implode(',', $valid_phones);
        $display_string = implode(',', $valid_display);
        $selected_duration = isset($_POST['date_of_exp']) ? validate_string($_POST['date_of_exp']) : 'two_month';   
        $pricing = [
            'one_week'   => 400.00,
            'two_week'   => 600.00,
            'one_month'  => 800.00,
            'two_month'  => 1400.00,
        ];
        
        if (!isset($pricing[$selected_duration])) {
            throw new InvalidArgumentException("Invalid duration selected");
        }
        
        $price = $pricing[$selected_duration];
        $daysMap = ['one_week' => 7, 'two_week' => 14, 'one_month' => 30, 'two_month' => 60];
        $expirationDate = date("Y-m-d", strtotime("+" . $daysMap[$selected_duration] . " days"));

        // Process additional images
        $imagePaths = [];
        $hashes = [];
        
        $tempImagesDir = "../admin/assets/uploads/temp_uploads/property/add_images/";
        
        // Process removed images
        $removedImages = $_POST['removed_images'] ?? [];
        $removedImages = array_unique($removedImages);
        $removedHashes = [];
        
        foreach ($removedImages as $removedPath) {
            if (file_exists($removedPath)) {
                $removedHashes[] = md5_file($removedPath);
                unlink($removedPath);
            }
        }
        
        // Include remaining existing images (not removed)
        $existingImages = $_POST['existing_images'] ?? [];
        $existingImages = array_unique($existingImages);
        
        foreach ($existingImages as $path) {
            if (file_exists($path)) {
                $hash = md5_file($path);
                if (!in_array($hash, $removedHashes) && !in_array($hash, $hashes)) {
                    $imagePaths[] = $path;
                    $hashes[] = $hash;
                }
            }
        }
        
        // Handle new uploads (NO size/type/count checks on PHP)
        if (!empty($_FILES['images']['tmp_name'][0])) {
        
            foreach ($_FILES['images']['tmp_name'] as $key => $tmpName) {
        
                if ($_FILES['images']['error'][$key] === UPLOAD_ERR_OK) {
        
                    $hash = md5_file($tmpName);
        
                    // Skip duplicates
                    if (in_array($hash, $hashes)) {
                        continue;
                    }
        
                    // Upload (JS already checks type & size)
                    $uploadedPath = secure_upload(
                        $tmpName,
                        $tempImagesDir
                    );
        
                    if ($uploadedPath) {
        
                        // Resize uploaded image
                        $resizedImageData = resizeImage($uploadedPath);
        
                        if ($resizedImageData !== false) {
                            file_put_contents($uploadedPath, $resizedImageData);
                        }
        
                        $imagePaths[] = $uploadedPath;
                        $hashes[] = $hash;
                    }
                }
            }
        }
        
        // Final clean list
        $imagePaths = array_values(array_unique($imagePaths));
    
    
            // Store in session for payment processing
            $_SESSION['pending_property'] = [
                'name' => $name,
                'property_ad_Land_size' => $property_ad_Land_size,
                'adnamecategory' =>$addcategory,
                'product_price' => $product_price,
                'distric' => $distric,
                'auto_facilities_last' => $auto_facilities_last,
                'mannual_facilities_last' => $mannual_facilities_last,
                'roomcount' => $roomcount,
                'bathroomcount' => $bathroomcount,
                'kitchencount' => $kitchencount,
                'property_ad_Property_Size' => $property_ad_Property_Size,
                'property_ad_nearest_town' => $property_ad_nearest_town,
                'google_map_lat' => $google_map_lat,
                'google_map_lng' => $google_map_lng,
                'google_map_address' => $google_map_address,
                'google_map_place_name' => $google_map_place_name,
                'Address' => $Address,
                'other_detail' => $other_detail,
                'images' => $imagePaths,
                'publisher_id' => $publisher_id,
                'expirationDate' => $expirationDate,
                'price' => $price,
                'phones' => $phones_string,          
                'phone_display' => $display_string, 
                'addcategory' => 'plantationforsale_rent'
            ];
    
              // Count the number of ads published by this publisher
            $query = "SELECT COUNT(*) as total FROM property WHERE publisher_id = ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("i", $publisher_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();
            $adcount = $row['total'];
            
            // Decide whether to redirect to payment or success page
            if ($adcount >= 10) {
                header("Location: payment.php?addcategory=" . urlencode($addcategory));
        
            } else {
                header("Location: plantationforsale_payment_success.php?status=success");
            }
            exit();

            $processingId = 'proc_' . uniqid() . '_' . time();
    
    // Store processing info
    $_SESSION['processing'][$processingId] = [
        'status' => 'processing',
        'adcount' => $adcount,
        'redirect_to' => ($adcount >= 10) ? 'payment.php' : 'plantationforsale_payment_success.php',
        'addcategory' => $addcategory,
        'created_at' => time(),
        'expires_at' => time() + 300 // 5 minutes
    ];
    
    // Determine redirect URL
    $redirectUrl = ($adcount >= 10) 
        ? "payment.php?addcategory=" . urlencode($addcategory) . "&processing_id=" . $processingId
        : "plantationforsale_payment_success.php?status=success&processing_id=" . $processingId;
    
    // For AJAX requests, return JSON
    if ($isAjax) {
        header('Content-Type: application/json');
        echo json_encode([
            'status' => 'success',
            'message' => 'Ad submitted successfully',
            'redirect' => $redirectUrl,
            'processing_id' => $processingId,
            'requires_payment' => ($adcount >= 10)
        ]);
        exit();
    } else {
        // Traditional form submission
        header("Location: " . $redirectUrl);
        exit();
    }
    
        } catch (Exception $e) {
    $_SESSION['error'] = $e->getMessage();

    $_SESSION['old_input'] = $_POST;

    // Redirect back to the form page
    header("Location: " . $_SERVER['HTTP_REFERER']); // or manually to the form page
    exit();
}
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['propertyplantationforsaleupdateService'])) {

    try {
        $text_fields = [
            $_POST['name'] ?? '',
            $_POST['Part_or_Accessory_Type'] ?? '',
            $_POST['brand'] ?? '',
            $_POST['product_price'] ?? '',

            $_POST['Estate/plantationforsale_sparepart_ad_nearest_town'] ?? '',
            $_POST['Address'] ?? '',
            $_POST['condition'] ?? '',
            $_POST['colour'] ?? '',
            $_POST['other_detail'] ?? ''
        ];

        $found_prohibited_word = '';
        foreach ($text_fields as $field) {
            foreach ($prohibited_words as $badword) {
                if (stripos($field, $badword) !== false) {
                    $found_prohibited_word = $badword;
                    break 2;
                }
            }
        }

        if ($found_prohibited_word) {
            $_SESSION['error'] = "Your ad contains prohibited content ('{$found_prohibited_word}'). Please remove it and try again.";
            header("Location: {$_SERVER['HTTP_REFERER']}");
            exit();
        }
        
        $conn->begin_transaction();
        $serviceId = isset($_POST['property_ad_id']) ? validate_int($_POST['property_ad_id']) : 0;
        $status = isset($_POST['status']) ? '1' : '0';
        $phones = $_POST['phones'] ?? [];
        $display_hidden = $_POST['display_hidden'] ?? [];
        
        $valid_phones = [];
        $valid_display = [];
        
        foreach ($phones as $index => $phone) {
            $phone = trim($phone);
            if (!empty($phone)) {
                $valid_phones[] = $phone;
                
                // Get display status from hidden inputs
                $display_status = isset($display_hidden[$index]) ? $display_hidden[$index] : '1';
                $valid_display[] = $display_status;
            }
        }
        
        // Convert to comma-separated strings
        $phones_string = implode(',', $valid_phones);
        $display_string = implode(',', $valid_display);
        $name = isset($_POST['name']) ? validate_string($_POST['name']): '';
        $property_ad_Land_Size = isset($_POST['property_ad_Land_Size']) ? validate_string($_POST['property_ad_Land_Size']): '';
        $product_price = isset($_POST['product_price']) ? validate_string($_POST['product_price']): '';
        $distric = isset($_POST['distric']) ? validate_string($_POST['distric']): '';
        $roomcount = isset($_POST['roomcount']) ? validate_string($_POST['roomcount']): '';
        $kitchencount = isset($_POST['kitchencount']) ? validate_string($_POST['kitchencount']): '';
        $bathroomcount = isset($_POST['bathroomcount']) ? validate_string($_POST['bathroomcount']): '';
        $property_ad_Property_Size = isset($_POST['property_ad_Property_Size']) ? validate_string($_POST['property_ad_Property_Size']): '';
        $google_map_lat = isset($_POST['google_map_lat']) ? mysqli_real_escape_string($conn, $_POST['google_map_lat']) : NULL;
        $google_map_lng = isset($_POST['google_map_lng']) ? mysqli_real_escape_string($conn, $_POST['google_map_lng']) : NULL;
        $google_map_address = isset($_POST['google_map_address']) ? mysqli_real_escape_string($conn, $_POST['google_map_address']) : NULL;
        $google_map_place_name = isset($_POST['google_map_place_name']) ? mysqli_real_escape_string($conn, $_POST['google_map_place_name']) : NULL;
        $property_ad_nearest_town = isset($_POST['property_ad_nearest_town']) ? validate_string($_POST['property_ad_nearest_town']): '';
         $Address = isset($_POST['Address']) ? validate_string($_POST['Address']): '';

        $manual_facilities_raw = $_POST['manual_facilities'] ?? ($_POST['mannual_facilities'] ?? ''); // tolerate both keys
        if (is_array($manual_facilities_raw)) {
            $manual_arr = $manual_facilities_raw;
        } else {
            $manual_arr = array_filter(array_map('trim', explode(',', (string)$manual_facilities_raw)));
        }
        $mannual_facilities_last_inserting = implode(',', array_filter(array_map('trim', (array)$manual_arr)));

        $auto_facilities = $_POST['auto_facilities'] ?? [];
        if (is_string($auto_facilities)) {
            $auto_facilities = array_filter(array_map('trim', explode(',', $auto_facilities)));
        } else {
            $auto_facilities = array_map('trim', (array)$auto_facilities);
        }
        $auto_facilities_last_inserting = implode(',', array_filter($auto_facilities));

        $other_detail = isset($_POST['other_detail']) ? validate_string($_POST['other_detail']): '';
        $other_detail = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $other_detail); 
        $other_detail = mb_convert_encoding($other_detail, "UTF-8", "auto");
// ...existing code...

        // Fetch existing images from database
        $existingImageArray = [];
        $stmtFetch = $conn->prepare("SELECT property_ad_images FROM property WHERE property_ad_id = ?");
        $stmtFetch->bind_param("i", $serviceId);
        $stmtFetch->execute();
        $result = $stmtFetch->get_result();
        if ($row = $result->fetch_assoc()) {
            $existingImageArray = !empty($row['property_ad_images']) ? explode(',', $row['property_ad_images']) : [];
        }
        $stmtFetch->close();
        
        // Handle Additional Images
        $removedImages = json_decode($_POST['removedImages'] ?? '[]', true);
        $removedImages = is_array($removedImages) ? $removedImages : [];
        
        foreach ($removedImages as $removedImg) {
            $fullPath = "../admin/" . ltrim($removedImg, '/');
            if (file_exists($fullPath)) @unlink($fullPath);
        }
        
        $remainingImages = array_diff($existingImageArray, $removedImages);
        $uploadedImages = [];
        
        if (!empty($_FILES['fileImg']['tmp_name'][0])) {
            $allowedMime = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png'];
            $uploadDir = "../admin/assets/uploads/property/add_images/";
            $watermarkPath = 'watermark.png'; 
        
            foreach ($_FILES['fileImg']['tmp_name'] as $i => $tmpPath) {
                if (!empty($tmpPath)) {
                    // Upload image
                    $path = secure_upload_update($tmpPath, $uploadDir, $allowedMime);
                   
                    // Resize image and get image data
                    $resizedImageData = resizeImage($path, 800, 75);
                    
                    // Save the resized image back to the same path
                    file_put_contents($path, $resizedImageData);
                   
                    // Add watermark after resizing
                    add_image_watermark($path, $watermarkPath);
                    $uploadedImages[] = str_replace("../admin/", "../admin/", $path);
                }
            }
        }
        
        $finalImages = array_merge($remainingImages, $uploadedImages);
        $finalImagesString = implode(',', $finalImages);

        // =====================
        // Update property table
        // =====================
        $stmt1 = $conn->prepare("UPDATE property SET 
            name=?, price=?, district=?, property_ad_Land_size=?, property_ad_Property_Size=?, google_map_lat=?, google_map_lng=?, google_map_address=?, google_map_place_name=?,
            status=?, property_ad_nearest_town=?, property_ad_address=?, property_ad_images=?, roomcount=?, bathroomcount=?,
            kitchencount=?, mannual_facilities=?, auto_facilities=?, property_ad_other_detail=? WHERE property_ad_id =?");

        $stmt1->bind_param("sssssssssssssssssssi", 
            $name, $product_price, $distric, $property_ad_Land_Size, $property_ad_Property_Size, $google_map_lat, $google_map_lng, $google_map_address, $google_map_place_name,
            $status, $property_ad_nearest_town, $Address, $finalImagesString, $roomcount, $bathroomcount,
            $kitchencount, $mannual_facilities_last_inserting, $auto_facilities_last_inserting, $other_detail, $serviceId
        );
        $stmt1->execute();
        $stmt1->close();

        $stmt2 = $conn->prepare("UPDATE addpublisher SET phones = ?, phone_display = ? WHERE publisher_id = ?");

        $stmt2->bind_param("ssi", $phones_string, $display_string, $publisher_id);
        $stmt2->execute();
        $stmt2->close();

        // Generate slug
        $slug = generateSlug($name, $distric);
        $slug = makeUniqueSlug($slug, $conn);

        
        $stmt3 = $conn->prepare("UPDATE allads SET slug = ? WHERE each_category_id = ? AND category_code = 'property'");
        
        $stmt3->bind_param("si", $slug, $serviceId);
        $stmt3->execute();
        $stmt3->close();

        $conn->commit();
        redirect($admin_panel_url, "plantationforsale ad updated successfully.");
    } catch (Exception $e) {
        $_SESSION['error'] = $e->getMessage();
        $_SESSION['old_input'] = $_POST;
        header("Location: " . $_SERVER['HTTP_REFERER']);
        exit();
    }
}





//handle property add

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['property_ad_category']) && !isset($_POST['propertyupdateService'])) {
 try {
    validate_csrf();

  $text_fields = [
            $_POST['name'] ?? '',
            $_POST['product_price'] ?? '',

            $_POST['property_ad_nearest_town'] ?? '',
            $_POST['Address'] ?? '',
            $_POST['property_ad_Property_Size'] ?? '',
            $_POST['property_ad_Land_size'] ?? '',
            $_POST['other_detail'] ?? ''
        
        ];

        $found_prohibited_word = '';
        foreach ($text_fields as $field) {
            foreach ($prohibited_words as $badword) {
                if (stripos($field, $badword) !== false) {
                    $found_prohibited_word = $badword;
                    break 2;
                }
            }
        }

        if ($found_prohibited_word) {
            $_SESSION['error'] = "Your ad contains prohibited content ('{$found_prohibited_word}'). Please remove it and try again.";
            header("Location: {$_SERVER['HTTP_REFERER']}");
            exit();
        }
validate_csrf();
$property_ad_category = isset($_POST['property_ad_category']) ? validate_string($_POST['property_ad_category']) : '';
$product_price = isset($_POST['product_price']) ? validate_string($_POST['product_price']): '';
$name = isset($_POST['name']) ? validate_string($_POST['name']): '';
$addcategory = 'property';
$property_ad_Land_size = isset($_POST['property_ad_Land_size']) ? validate_string($_POST['property_ad_Land_size']): '';
$property_ad_Property_Size = isset($_POST['property_ad_Property_Size']) ? validate_string($_POST['property_ad_Property_Size']): '';
$distric= isset($_POST['distric']) ? validate_string($_POST['distric']): '';
$google_map_link = isset($_POST['google_map_link']) ? validate_url($_POST['google_map_link']): '';
$property_ad_nearest_town = isset($_POST['property_ad_nearest_town']) ? validate_string($_POST['property_ad_nearest_town']): '';
$Address = isset($_POST['Address']) ? validate_string($_POST['Address']): '';
$other_detail = isset($_POST['other_detail']) ? validate_string($_POST['other_detail']): ''; 
$other_detail = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $other_detail); // Fix escaped new lines
$other_detail = mb_convert_encoding($other_detail, "UTF-8", "auto");
$phones = $_POST['phones'] ?? [];
        $display_hidden = $_POST['display_hidden'] ?? [];
        
        $valid_phones = [];
        $valid_display = [];
        
        foreach ($phones as $index => $phone) {
            $phone = trim($phone);
            if (!empty($phone)) {
                $valid_phones[] = $phone;
                
                // Get display status from hidden inputs
                $display_status = isset($display_hidden[$index]) ? $display_hidden[$index] : '1';
                $valid_display[] = $display_status;
            }
        }
        
        // Convert to comma-separated strings
        $phones_string = implode(',', $valid_phones);
        $display_string = implode(',', $valid_display);
$selected_duration = isset($_POST['date_of_exp']) ? validate_string($_POST['date_of_exp']) : 'two_month';

// Pricing logic
        $pricing = [
            'one_week'   => 400.00,
            'two_week'   => 600.00,
            'one_month'  => 800.00,
            'two_month'  => 1400.00,
        ];
        if (!isset($pricing[$selected_duration])) {
            throw new InvalidArgumentException("Invalid duration selected");
        }
        
        $price = $pricing[$selected_duration];
        $daysMap = ['one_week' => 7, 'two_week' => 14, 'one_month' => 30, 'two_month' => 60];
        $expirationDate = date("Y-m-d", strtotime("+" . $daysMap[$selected_duration] . " days"));

        $tempThumbDir = "../admin/assets/uploads/temp_uploads/property/thumbnail/";
    
        if (!empty($_FILES['thumbnailImage']['tmp_name'])) {
            // Create directory if it doesn't exist
            if (!file_exists($tempThumbDir)) {
                mkdir($tempThumbDir, 0755, true);
            }
        
            // Delete previous thumbnail if exists
            if (!empty($_SESSION['pending_property']['thumbnailImage'])) {
                $previousPath = $_SESSION['pending_property']['thumbnailImage'];
                $fullPath = __DIR__ . '/' . $previousPath;
                if (file_exists($fullPath)) {
                    unlink($fullPath);
                }
            }
        
            // Validate file size
            if ($_FILES['thumbnailImage']['size'] > 2 * 1024 * 1024) {
                throw new Exception('Thumbnail image must be less than 2MB.');
            }
        
            // Upload new image
            $thumbnailImage = secure_upload(
                $_FILES['thumbnailImage']['tmp_name'],
                $tempThumbDir,
                [
                    'jpg' => 'image/jpeg',
                    'png' => 'image/png',
                    'jpeg' => 'image/jpeg'
                ]
            );
          $violation = checkImageForProhibitedContent($thumbnailImage);
        if ($violation) {
          unlink($thumbnailImage);
          throw new Exception("Thumbnail image contains prohibited content: {$violation}");
        }
        $_SESSION['pending_property']['thumbnailImage'] = str_replace('../', '', $thumbnailImage);
        }

        // Process additional images
        $imagePaths = [];
        $hashes = [];
        
        $tempImagesDir = "../admin/assets/uploads/temp_uploads/property/add_images/";
        
        // Process removed images
        $removedImages = $_POST['removed_images'] ?? [];
        $removedImages = array_unique($removedImages);
        $removedHashes = [];
        
        foreach ($removedImages as $removedPath) {
            if (file_exists($removedPath)) {
                $removedHashes[] = md5_file($removedPath);
                unlink($removedPath);
            }
        }
        
        // Include remaining existing images (not removed)
        $existingImages = $_POST['existing_images'] ?? [];
        $existingImages = array_unique($existingImages);
        
        foreach ($existingImages as $path) {
            if (file_exists($path)) {
                $hash = md5_file($path);
                if (!in_array($hash, $removedHashes) && !in_array($hash, $hashes)) {
                    $imagePaths[] = $path;
                    $hashes[] = $hash;
                }
            }
        }
        
        // Handle new uploads (NO size/type/count checks on PHP)
        if (!empty($_FILES['images']['tmp_name'][0])) {
        
            foreach ($_FILES['images']['tmp_name'] as $key => $tmpName) {
        
                if ($_FILES['images']['error'][$key] === UPLOAD_ERR_OK) {
        
                    $hash = md5_file($tmpName);
        
                    // Skip duplicates
                    if (in_array($hash, $hashes)) {
                        continue;
                    }
        
                    // Upload (JS already checks type & size)
                    $uploadedPath = secure_upload(
                        $tmpName,
                        $tempImagesDir
                    );
        
                    if ($uploadedPath) {
        
                        // Resize uploaded image
                        $resizedImageData = resizeImage($uploadedPath);
        
                        if ($resizedImageData !== false) {
                            file_put_contents($uploadedPath, $resizedImageData);
                        }
        
                        $imagePaths[] = $uploadedPath;
                        $hashes[] = $hash;
                    }
                }
            }
        }
        
        // Final clean list
        $imagePaths = array_values(array_unique($imagePaths));

$_SESSION['pending_property'] = [
    'property_ad_category' => $property_ad_category,
    'property_ad_Land_size' => $property_ad_Land_size,
    'property_ad_Property_Size' => $property_ad_Property_Size,
    'distric' => $distric,
    'name' => $name,
    'google_map_lat' => $google_map_lat,
    'google_map_lng' => $google_map_lng,
    'google_map_address' => $google_map_address,
    'google_map_place_name' => $google_map_place_name,
    'property_ad_nearest_town' => $property_ad_nearest_town,
    'Address' => $Address,
    'other_detail' => $other_detail,
    'product_price' => $product_price,
    'price' => $price,
    'phones' => $phones_string,          
    'phone_display' => $display_string, 
    'expirationDate' => $expirationDate,
    'publisher_id' => $publisher_id,
    'thumbnailImage' => $thumbnailImage ?? ($_SESSION['pending_property']['thumbnailImage'] ?? null),
    'images' => $imagePaths,
    'addcategory' => $addcategory,
    ];
    
    // Count the number of ads published by this publisher
    $query = "SELECT COUNT(*) as total FROM property WHERE publisher_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $publisher_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $adcount = $row['total'];
    
    // Decide whether to redirect to payment or success page
    if ($adcount >= 10) {
        header("Location: payment.php?addcategory=" . urlencode($addcategory));
    } else {
        header("Location: property_payment_success.php?status=success");
    }
exit();

$processingId = 'proc_' . uniqid() . '_' . time();
    
    // Store processing info
    $_SESSION['processing'][$processingId] = [
        'status' => 'processing',
        'adcount' => $adcount,
        'redirect_to' => ($adcount >= 10) ? 'payment.php' : 'property_payment_success.php',
        'addcategory' => $addcategory,
        'created_at' => time(),
        'expires_at' => time() + 300 // 5 minutes
    ];
    
    // Determine redirect URL
    $redirectUrl = ($adcount >= 10) 
        ? "payment.php?addcategory=" . urlencode($addcategory) . "&processing_id=" . $processingId
        : "property_payment_success.php?status=success&processing_id=" . $processingId;
    
    // For AJAX requests, return JSON
    if ($isAjax) {
        header('Content-Type: application/json');
        echo json_encode([
            'status' => 'success',
            'message' => 'Ad submitted successfully',
            'redirect' => $redirectUrl,
            'processing_id' => $processingId,
            'requires_payment' => ($adcount >= 10)
        ]);
        exit();
    } else {
        // Traditional form submission
        header("Location: " . $redirectUrl);
        exit();
    }

} catch (Exception $e) {
    $_SESSION['error'] = $e->getMessage();

    // Save previous input values
    $_SESSION['old_input'] = $_POST;

    // Redirect back to the form page
    header("Location: " . $_SERVER['HTTP_REFERER']); // or manually to the form page
    exit();
}
}
/**
* Handle property update
*/


if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['propertyupdateService'])) {
    try {
         $text_fields = [
            $_POST['name'] ?? '',
            $_POST['product_price'] ?? '',

            $_POST['property_ad_nearest_town'] ?? '',
            $_POST['Address'] ?? '',
            $_POST['property_ad_Property_Size'] ?? '',
            $_POST['property_ad_Land_Size'] ?? '',
            $_POST['other_detail'] ?? ''
        
        ];

        $found_prohibited_word = '';
        foreach ($text_fields as $field) {
            foreach ($prohibited_words as $badword) {
                if (stripos($field, $badword) !== false) {
                    $found_prohibited_word = $badword;
                    break 2;
                }
            }
        }

        if ($found_prohibited_word) {
            $_SESSION['error'] = "Your ad contains prohibited content ('{$found_prohibited_word}'). Please remove it and try again.";
            header("Location: {$_SERVER['HTTP_REFERER']}");
            exit();
        }
        $conn->begin_transaction();
        $serviceId = isset($_POST['property_ad_id']) ? validate_int($_POST['property_ad_id']) : 0;
        $property_ad_category = isset($_POST['property_ad_category']) ? validate_string($_POST['property_ad_category']) : '';
        $name = isset($_POST['name']) ? validate_string($_POST['name']) : '';
        $property_ad_Land_size = isset($_POST['property_ad_Land_Size']) ? validate_string($_POST['property_ad_Land_Size']) : '';
        $property_ad_Property_Size = isset($_POST['property_ad_Property_Size']) ? validate_string($_POST['property_ad_Property_Size']) : '';
        $product_price = isset($_POST['product_price']) ? validate_string($_POST['product_price']) : '';
        $distric = isset($_POST['distric']) ? validate_string($_POST['distric']) : '';
        $google_map_link = isset($_POST['google_map_link']) ? validate_url($_POST['google_map_link']) : '';
        $property_ad_nearest_town = isset($_POST['property_ad_nearest_town']) ? validate_string($_POST['property_ad_nearest_town']) : '';
        $Address = isset($_POST['Address']) ? validate_string($_POST['Address']) : '';
        $status = isset($_POST['status']) ? '1' : '0';
        $phones = $_POST['phones'] ?? [];
        $display_hidden = $_POST['display_hidden'] ?? [];
        
        $valid_phones = [];
        $valid_display = [];
        
        foreach ($phones as $index => $phone) {
            $phone = trim($phone);
            if (!empty($phone)) {
                $valid_phones[] = $phone;
                
                // Get display status from hidden inputs
                $display_status = isset($display_hidden[$index]) ? $display_hidden[$index] : '1';
                $valid_display[] = $display_status;
            }
        }
        
        // Convert to comma-separated strings
        $phones_string = implode(',', $valid_phones);
        $display_string = implode(',', $valid_display);

        $other_detail = isset($_POST['other_detail']) ? validate_string($_POST['other_detail']) : '';
        $other_detail = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $other_detail);
        $other_detail = mb_convert_encoding($other_detail, "UTF-8", "auto");

        // Fetch existing images from database
        $existingImageArray = [];
        $stmtFetch = $conn->prepare("SELECT property_ad_images FROM property WHERE property_ad_id = ?");
        $stmtFetch->bind_param("i", $serviceId);
        $stmtFetch->execute();
        $result = $stmtFetch->get_result();
        if ($row = $result->fetch_assoc()) {
            $existingImageArray = !empty($row['property_ad_images']) ? explode(',', $row['property_ad_images']) : [];
        }
        $stmtFetch->close();
        
        // Handle Additional Images
        $removedImages = json_decode($_POST['removedImages'] ?? '[]', true);
        $removedImages = is_array($removedImages) ? $removedImages : [];
        
        foreach ($removedImages as $removedImg) {
            $fullPath = "../admin/" . ltrim($removedImg, '/');
            if (file_exists($fullPath)) @unlink($fullPath);
        }
        
        $remainingImages = array_diff($existingImageArray, $removedImages);
        $uploadedImages = [];
        
        if (!empty($_FILES['fileImg']['tmp_name'][0])) {
            $allowedMime = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png'];
            $uploadDir = "../admin/assets/uploads/property/add_images/";
            $watermarkPath = 'watermark.png'; 
        
            foreach ($_FILES['fileImg']['tmp_name'] as $i => $tmpPath) {
                if (!empty($tmpPath)) {
                    // Upload image
                    $path = secure_upload_update($tmpPath, $uploadDir, $allowedMime);
                   
                    // Resize image and get image data
                    $resizedImageData = resizeImage($path, 800, 75);
                    
                    // Save the resized image back to the same path
                    file_put_contents($path, $resizedImageData);
                   
                    // Add watermark after resizing
                    add_image_watermark($path, $watermarkPath);
                    $uploadedImages[] = str_replace("../admin/", "../admin/", $path);
                }
            }
        }
        
        $finalImages = array_merge($remainingImages, $uploadedImages);
        $finalImagesString = implode(',', $finalImages);

        // =====================
        // Update property table
        // =====================
        $stmt1 = $conn->prepare("UPDATE property SET 
            property_ad_category=?, name=?, district=?, google_map=?, property_ad_Land_size=?, property_ad_Property_Size=?, price=?, property_ad_nearest_town=?, property_ad_address=?,
            status=?, property_ad_other_detail=?, property_ad_thumnail_image=?, property_ad_images=? 
            WHERE property_ad_id=?");

        $stmt1->bind_param("sssssssssssssi", 
            $property_ad_category, $name, $distric, $google_map_link, $property_ad_Land_size, $property_ad_Property_Size, $product_price, $property_ad_nearest_town, $Address, 
       $status, $other_detail, $finalthumbnailImage, $finalImagesString, $serviceId
    );
        $stmt1->execute();
        $stmt1->close();

        $stmt2 = $conn->prepare("UPDATE addpublisher SET phones = ?, phone_display = ? WHERE publisher_id = ?");

        $stmt2->bind_param("ssi", $phones_string, $display_string, $publisher_id);
        $stmt2->execute();
        $stmt2->close();

        // =====================
        // Update allads table
        // =====================
        $stmt2 = $conn->prepare("UPDATE allads SET name=?, price=?, status=? WHERE each_category_id=? AND category_code='property'");
        $stmt2->bind_param("ssii", $name, $product_price, $status, $serviceId);
        $stmt2->execute();
        $stmt2->close();

        // Generate slug
        $slug = generateSlug($name, $distric);
        $slug = makeUniqueSlug($slug, $conn);

        
        $stmt3 = $conn->prepare("UPDATE allads SET slug = ? WHERE each_category_id = ? AND category_code = 'property'");
        
        $stmt3->bind_param("si", $slug, $serviceId);
        $stmt3->execute();
        $stmt3->close();

        $conn->commit();
        redirect($admin_panel_url, "Property ad updated successfully.");
    } catch (Exception $e) {
    $_SESSION['error'] = $e->getMessage();
    $_SESSION['old_input'] = $_POST;
    header("Location: " . $_SERVER['HTTP_REFERER']); // or manually to the form page
    exit();
 }
}

//service handle

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['service_advertisment_category']) && !isset($_POST['serviceupdateService'])) {
   try {
    validate_csrf();
         $text_fields = [
            $_POST['name'] ?? '',
            $_POST['product_price'] ?? '',
            $_POST['Address'] ?? '',
            $_POST['service_ad_nearest_town'] ?? '',
            $_POST['other_detail'] ?? ''
        
        ];

        $found_prohibited_word = '';
        foreach ($text_fields as $field) {
            foreach ($prohibited_words as $badword) {
                if (stripos($field, $badword) !== false) {
                    $found_prohibited_word = $badword;
                    break 2;
                }
            }
        }

        if ($found_prohibited_word) {
            $_SESSION['error'] = "Your ad contains prohibited content ('{$found_prohibited_word}'). Please remove it and try again.";
            header("Location: {$_SERVER['HTTP_REFERER']}");
            exit();
        }
    
    $service_ad_category = isset($_POST['service_ad_category']) ? validate_string($_POST['service_ad_category']) : '';
    $name = isset($_POST['name']) ? validate_string($_POST['name']) : '';
    $product_price = isset($_POST['product_price']) ? validate_string($_POST['product_price']) : ''; 
    $product_price = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $product_price); // Fix escaped new lines
    $product_price = mb_convert_encoding($product_price, "UTF-8", "auto");    
    $Contact_number = isset($_POST['Contact_number']) ? validate_string($_POST['Contact_number']) : '';
    $addcategory = 'service';
    $distric= isset($_POST['distric']) ?validate_string($_POST['distric']) : '';
    $google_map_lat = isset($_POST['google_map_lat']) ? mysqli_real_escape_string($conn, $_POST['google_map_lat']) : NULL;
    $google_map_lng = isset($_POST['google_map_lng']) ? mysqli_real_escape_string($conn, $_POST['google_map_lng']) : NULL;
    $google_map_address = isset($_POST['google_map_address']) ? mysqli_real_escape_string($conn, $_POST['google_map_address']) : NULL;
    $google_map_place_name = isset($_POST['google_map_place_name']) ? mysqli_real_escape_string($conn, $_POST['google_map_place_name']) : NULL;
    $service_ad_nearest_town = isset($_POST['service_ad_nearest_town']) ? validate_string($_POST['service_ad_nearest_town']) : '';
    $Address = isset($_POST['Address']) ? validate_string($_POST['Address']) : '';
    $other_detail = isset($_POST['other_detail']) ? validate_string($_POST['other_detail']) : ''; 
    $other_detail = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $other_detail); // Fix escaped new lines
    $other_detail = mb_convert_encoding($other_detail, "UTF-8", "auto");   
    $phones = $_POST['phones'] ?? [];
        $display_hidden = $_POST['display_hidden'] ?? [];
        
        $valid_phones = [];
        $valid_display = [];
        
        foreach ($phones as $index => $phone) {
            $phone = trim($phone);
            if (!empty($phone)) {
                $valid_phones[] = $phone;
                
                // Get display status from hidden inputs
                $display_status = isset($display_hidden[$index]) ? $display_hidden[$index] : '1';
                $valid_display[] = $display_status;
            }
        }
        
        // Convert to comma-separated strings
        $phones_string = implode(',', $valid_phones);
        $display_string = implode(',', $valid_display); 
    $selected_duration = isset($_POST['date_of_exp']) ? validate_string($_POST['date_of_exp']) : 'two_month';
    
    // Pricing logic
         $pricing = [
            'one_week'   => 400.00,
            'two_week'   => 600.00,
            'one_month'  => 800.00,
            'two_month'  => 1400.00,
        ];
    if (!isset($pricing[$selected_duration])) {
            throw new InvalidArgumentException("Invalid duration selected");
        }
        
        $price = $pricing[$selected_duration];
        $daysMap = ['one_week' => 7, 'two_week' => 14, 'one_month' => 30, 'two_month' => 60];
        $expirationDate = date("Y-m-d", strtotime("+" . $daysMap[$selected_duration] . " days"));
    
        $tempThumbDir = "../admin/assets/uploads/temp_uploads/service/thumbnail/";
    
        if (!empty($_FILES['thumbnailImage']['tmp_name'])) {
            // Create directory if it doesn't exist
            if (!file_exists($tempThumbDir)) {
                mkdir($tempThumbDir, 0755, true);
            }
        
            // Delete previous thumbnail if exists
            if (!empty($_SESSION['pending_service']['thumbnailImage'])) {
                $previousPath = $_SESSION['pending_service']['thumbnailImage'];
                $fullPath = __DIR__ . '/' . $previousPath;
                if (file_exists($fullPath)) {
                    unlink($fullPath);
                }
            }
        
            // Validate file size
            if ($_FILES['thumbnailImage']['size'] > 2 * 1024 * 1024) {
                throw new Exception('Thumbnail image must be less than 2MB.');
            }
        
            // Upload new image
            $thumbnailImage = secure_upload(
                $_FILES['thumbnailImage']['tmp_name'],
                $tempThumbDir,
                [
                    'jpg' => 'image/jpeg',
                    'png' => 'image/png',
                    'jpeg' => 'image/jpeg'
                ]
            );
        $violation = checkImageForProhibitedContent($thumbnailImage);
        if ($violation) {
          unlink($thumbnailImage);
          throw new Exception("Thumbnail image contains prohibited content: {$violation}");
        }
        $_SESSION['pending_service']['thumbnailImage'] = str_replace('../', '', $thumbnailImage);
        }

        $imagePaths = [];
        $hashes = [];
        
        $tempImagesDir = "../admin/assets/uploads/temp_uploads/service/add_images/";
        
        // Process removed images
        $removedImages = $_POST['removed_images'] ?? [];
        $removedImages = array_unique($removedImages);
        $removedHashes = [];
        
        foreach ($removedImages as $removedPath) {
            if (file_exists($removedPath)) {
                $removedHashes[] = md5_file($removedPath);
                unlink($removedPath);
            }
        }
        
        // Include remaining existing images (not removed)
        $existingImages = $_POST['existing_images'] ?? [];
        $existingImages = array_unique($existingImages);
        
        foreach ($existingImages as $path) {
            if (file_exists($path)) {
                $hash = md5_file($path);
                if (!in_array($hash, $removedHashes) && !in_array($hash, $hashes)) {
                    $imagePaths[] = $path;
                    $hashes[] = $hash;
                }
            }
        }
        
        // Handle new uploads (NO size/type/count checks on PHP)
        if (!empty($_FILES['images']['tmp_name'][0])) {
        
            foreach ($_FILES['images']['tmp_name'] as $key => $tmpName) {
        
                if ($_FILES['images']['error'][$key] === UPLOAD_ERR_OK) {
        
                    $hash = md5_file($tmpName);
        
                    // Skip duplicates
                    if (in_array($hash, $hashes)) {
                        continue;
                    }
        
                    // Upload (JS already checks type & size)
                    $uploadedPath = secure_upload(
                        $tmpName,
                        $tempImagesDir
                    );
        
                    if ($uploadedPath) {
        
                        // Resize uploaded image
                        $resizedImageData = resizeImage($uploadedPath);
        
                        if ($resizedImageData !== false) {
                            file_put_contents($uploadedPath, $resizedImageData);
                        }
        
                        $imagePaths[] = $uploadedPath;
                        $hashes[] = $hash;
                    }
                }
            }
        }
        
        // Final clean list
        $imagePaths = array_values(array_unique($imagePaths));
    
    $_SESSION['pending_service'] = [
        'service_ad_category' => $service_ad_category,
        'name' => $name,
        'product_price' => $product_price,
        'Contact_number' => $Contact_number,
        'service_ad_nearest_town' => $service_ad_nearest_town,
        'Address' => $Address,
        'adnamecategory' =>$addcategory,
        'distric' => $distric,
        'google_map_lat' => $google_map_lat,
        'google_map_lng' => $google_map_lng,
        'google_map_address' => $google_map_address,
        'google_map_place_name' => $google_map_place_name,
        'other_detail' => $other_detail,
        'price' => $price,
        'phones' => $phones_string,          
        'phone_display' => $display_string, 
        'expirationDate' => $expirationDate,
        'publisher_id' => $publisher_id,
        'thumbnailImage' => $thumbnailImage ?? ($_SESSION['pending_service']['thumbnailImage'] ?? null),
        'images' => $imagePaths,
        'subaddcategory' => 'Service Advertisement',
    ];
    
    // Count the number of ads published by this publisher
    $query = "SELECT COUNT(*) as total FROM service WHERE publisher_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $publisher_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $adcount = $row['total'];
    
    // Decide whether to redirect to payment or success page
    if ($adcount >= 10) {
        header("Location: payment.php?addcategory=" . urlencode($addcategory));
    } else {
        header("Location: service_payment_success.php?status=success");
    }
    exit();
    
    $processingId = 'proc_' . uniqid() . '_' . time();
    
    // Store processing info
    $_SESSION['processing'][$processingId] = [
        'status' => 'processing',
        'adcount' => $adcount,
        'redirect_to' => ($adcount >= 10) ? 'payment.php' : 'service_payment_success.php',
        'addcategory' => $addcategory,
        'created_at' => time(),
        'expires_at' => time() + 300 // 5 minutes
    ];
    
    // Determine redirect URL
    $redirectUrl = ($adcount >= 10) 
        ? "payment.php?addcategory=" . urlencode($addcategory) . "&processing_id=" . $processingId
        : "service_payment_success.php?status=success&processing_id=" . $processingId;
    
    // For AJAX requests, return JSON
    if ($isAjax) {
        header('Content-Type: application/json');
        echo json_encode([
            'status' => 'success',
            'message' => 'Ad submitted successfully',
            'redirect' => $redirectUrl,
            'processing_id' => $processingId,
            'requires_payment' => ($adcount >= 10)
        ]);
        exit();
    } else {
        // Traditional form submission
        header("Location: " . $redirectUrl);
        exit();
    }

    } catch (Exception $e) {
    $_SESSION['error'] = $e->getMessage();
    $_SESSION['old_input'] = $_POST;
    header("Location: " . $_SERVER['HTTP_REFERER']); // or manually to the form page
    exit();
}
}
    
    /**
    * Handle service update
    */
        
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['serviceupdateService'])) {
    try {
         $text_fields = [
            $_POST['name'] ?? '',
            $_POST['product_price'] ?? '',
            $_POST['Address'] ?? '',
            $_POST['service_ad_nearest_town'] ?? '',
            $_POST['other_detail'] ?? ''
        
        ];

        $found_prohibited_word = '';
        foreach ($text_fields as $field) {
            foreach ($prohibited_words as $badword) {
                if (stripos($field, $badword) !== false) {
                    $found_prohibited_word = $badword;
                    break 2;
                }
            }
        }

        if ($found_prohibited_word) {
            $_SESSION['error'] = "Your ad contains prohibited content ('{$found_prohibited_word}'). Please remove it and try again.";
            header("Location: {$_SERVER['HTTP_REFERER']}");
            exit();
        }
        $conn->begin_transaction();
        $serviceId =  isset($_POST['service_ad_id']) ? validate_int($_POST['service_ad_id']) : 0;
        $service_ad_category =  isset($_POST['service_ad_category']) ? validate_string($_POST['service_ad_category']) : '';
        $name =  isset($_POST['name']) ? validate_string($_POST['name']) : '';       
        $product_price = isset($_POST['product_price']) ? validate_string($_POST['product_price']) : ''; 
        $product_price = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $product_price); // Fix escaped new lines
        $product_price = mb_convert_encoding($product_price, "UTF-8", "auto");    
        $Contact_numbers =  isset($_POST['Contact_numbers']) ? validate_string($_POST['Contact_numbers']) : '';
        $distric =  isset($_POST['distric']) ? validate_string($_POST['distric']) : '';
        $google_map_lat = isset($_POST['google_map_lat']) ? mysqli_real_escape_string($conn, $_POST['google_map_lat']) : NULL;
        $google_map_lng = isset($_POST['google_map_lng']) ? mysqli_real_escape_string($conn, $_POST['google_map_lng']) : NULL;
        $google_map_address = isset($_POST['google_map_address']) ? mysqli_real_escape_string($conn, $_POST['google_map_address']) : NULL;
        $google_map_place_name = isset($_POST['google_map_place_name']) ? mysqli_real_escape_string($conn, $_POST['google_map_place_name']) : NULL;
        $service_ad_nearest_town =  isset($_POST['service_ad_nearest_town']) ? validate_string($_POST['service_ad_nearest_town']) : '';
        $Address =  isset($_POST['Address']) ? validate_string($_POST['Address']) : '';
        $status = isset($_POST['status']) ? '1' : '0';
        $phones = $_POST['phones'] ?? [];
        $display_hidden = $_POST['display_hidden'] ?? [];
        
        $valid_phones = [];
        $valid_display = [];
        
        foreach ($phones as $index => $phone) {
            $phone = trim($phone);
            if (!empty($phone)) {
                $valid_phones[] = $phone;
                
                // Get display status from hidden inputs
                $display_status = isset($display_hidden[$index]) ? $display_hidden[$index] : '1';
                $valid_display[] = $display_status;
            }
        }
        
        // Convert to comma-separated strings
        $phones_string = implode(',', $valid_phones);
        $display_string = implode(',', $valid_display);

        $other_detail =  isset($_POST['other_detail']) ? validate_string($_POST['other_detail']) : '';
        $other_detail = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $other_detail);
        $other_detail = mb_convert_encoding($other_detail, "UTF-8", "auto");

        // Fetch existing images from database
        $existingImageArray = [];
        $stmtFetch = $conn->prepare("SELECT service_ad_images FROM service WHERE service_ad_id = ?");
        $stmtFetch->bind_param("i", $serviceId);
        $stmtFetch->execute();
        $result = $stmtFetch->get_result();
        if ($row = $result->fetch_assoc()) {
            $existingImageArray = !empty($row['service_ad_images']) ? explode(',', $row['service_ad_images']) : [];
        }
        $stmtFetch->close();
        
        // Handle Additional Images
        $removedImages = json_decode($_POST['removedImages'] ?? '[]', true);
        $removedImages = is_array($removedImages) ? $removedImages : [];
        
        foreach ($removedImages as $removedImg) {
            $fullPath = "../admin/" . ltrim($removedImg, '/');
            if (file_exists($fullPath)) @unlink($fullPath);
        }
        
        $remainingImages = array_diff($existingImageArray, $removedImages);
        $uploadedImages = [];
        
        if (!empty($_FILES['fileImg']['tmp_name'][0])) {
            $allowedMime = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png'];
            $uploadDir = "../admin/assets/uploads/service/add_images/";
            $watermarkPath = 'watermark.png'; 
        
            foreach ($_FILES['fileImg']['tmp_name'] as $i => $tmpPath) {
                if (!empty($tmpPath)) {
                    // Upload image
                    $path = secure_upload_update($tmpPath, $uploadDir, $allowedMime);
                   
                    // Resize image and get image data
                    $resizedImageData = resizeImage($path, 800, 75);
                    
                    // Save the resized image back to the same path
                    file_put_contents($path, $resizedImageData);
                   
                    // Add watermark after resizing
                    add_image_watermark($path, $watermarkPath);
                    $uploadedImages[] = str_replace("../admin/", "../admin/", $path);
                }
            }
        }
        
        $finalImages = array_merge($remainingImages, $uploadedImages);
        $finalImagesString = implode(',', $finalImages);

        // =====================
        // Update service table
        // =====================
        $stmt1 = $conn->prepare("UPDATE service SET 
            service_ad_category=?, name=?, district=?, google_map_lat=?, google_map_lng=?, google_map_address=?, google_map_place_name=?, price=?, service_ad_Contact_number=?, service_ad_nearest_town=?, service_ad_address=?,
            status=?, service_ad_other_detail=?, service_ad_thumnail_image=?, service_ad_images=? 
            WHERE service_ad_id=?");

        $stmt1->bind_param("sssssssssssssssi", 
          $service_ad_category, $name, $distric, $google_map_lat, $google_map_lng, $google_map_address, $google_map_place_name, $product_price, $Contact_numbers, $service_ad_nearest_town, $Address, 
           $status, $other_detail, $finalthumbnailImage, $finalImagesString, $serviceId
        );
        $stmt1->execute();
        $stmt1->close();

        $stmt2 = $conn->prepare("UPDATE addpublisher SET phones = ?, phone_display = ? WHERE publisher_id = ?");

        $stmt2->bind_param("ssi", $phones_string, $display_string, $publisher_id);
        $stmt2->execute();
        $stmt2->close();

        // Generate slug
        $slug = generateSlug($name, $distric);
        $slug = makeUniqueSlug($slug, $conn);

        
        $stmt3 = $conn->prepare("UPDATE allads SET slug = ? WHERE each_category_id = ? AND category_code = 'service'");
        
        $stmt3->bind_param("si", $slug, $serviceId);
        $stmt3->execute();
        $stmt3->close();

        $conn->commit();
        redirect($admin_panel_url, "Service Ad Updated Successfully.");
    }catch (Exception $e) {
    $_SESSION['error'] = $e->getMessage();

    // Save previous input values
    $_SESSION['old_input'] = $_POST;

    // Redirect back to the form page
    header("Location: " . $_SERVER['HTTP_REFERER']); // or manually to the form page
    exit();
}
}    
    //Handle accessories


if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['accessory_ad_category']) && !isset($_POST['accessoryupdateaccessory'])) {
     try {
        validate_csrf();

          $text_fields = [
            $_POST['name'] ?? '',
            $_POST['product_price'] ?? '',
            $_POST['accessory_ad_nearest_town'] ?? '',
            $_POST['Address'] ?? '',
            $_POST['accessory_ad_brand'] ?? '',
            $_POST['other_detail'] ?? ''
        
        ];

        $found_prohibited_word = '';
        foreach ($text_fields as $field) {
            foreach ($prohibited_words as $badword) {
                if (stripos($field, $badword) !== false) {
                    $found_prohibited_word = $badword;
                    break 2;
                }
            }
        }

        if ($found_prohibited_word) {
            $_SESSION['error'] = "Your ad contains prohibited content ('{$found_prohibited_word}'). Please remove it and try again.";
            header("Location: {$_SERVER['HTTP_REFERER']}");
            exit();
        }

        $accessory_ad_category = isset($_POST['accessory_ad_category']) ? validate_string($_POST['accessory_ad_category']) : '';
        $name = isset($_POST['name']) ? validate_string($_POST['name']) :'';
        $product_price = isset($_POST['product_price']) ? validate_string($_POST['product_price']) :'';
        if(isset($_POST['accessory_ad_brand']) && $_POST['accessory_ad_brand'] == 'other_brand'){
            $accessory_ad_brand = isset($_POST['accessory_ad_brand']) ? validate_string($_POST['accessory_ad_brand']): '';
        } else {
            $accessory_ad_brand = isset($_POST['accessory_ad_brand']) ? validate_string($_POST['accessory_ad_brand']): '';
        }
        $addcategory = 'accessory';
        $distric= isset($_POST['distric']) ? validate_string($_POST['distric']) :'';
        $google_map_lat = isset($_POST['google_map_lat']) ? mysqli_real_escape_string($conn, $_POST['google_map_lat']) : NULL;
        $google_map_lng = isset($_POST['google_map_lng']) ? mysqli_real_escape_string($conn, $_POST['google_map_lng']) : NULL;
        $google_map_address = isset($_POST['google_map_address']) ? mysqli_real_escape_string($conn, $_POST['google_map_address']) : NULL;
        $google_map_place_name = isset($_POST['google_map_place_name']) ? mysqli_real_escape_string($conn, $_POST['google_map_place_name']) : NULL;
        $accessory_ad_nearest_town = isset($_POST['accessory_ad_nearest_town']) ? validate_string($_POST['accessory_ad_nearest_town']) :'';
        $Address = isset($_POST['Address']) ? validate_string($_POST['Address']) :'';
        $other_detail = isset($_POST['other_detail']) ? validate_string($_POST['other_detail']) :''; 
        $other_detail = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $other_detail); // Fix escaped new lines
        $other_detail = mb_convert_encoding($other_detail, "UTF-8", "auto");    
        $phones = $_POST['phones'] ?? [];
        $display_hidden = $_POST['display_hidden'] ?? [];
        
        $valid_phones = [];
        $valid_display = [];
        
        foreach ($phones as $index => $phone) {
            $phone = trim($phone);
            if (!empty($phone)) {
                $valid_phones[] = $phone;
                
                // Get display status from hidden inputs
                $display_status = isset($display_hidden[$index]) ? $display_hidden[$index] : '1';
                $valid_display[] = $display_status;
            }
        }
        
        // Convert to comma-separated strings
        $phones_string = implode(',', $valid_phones);
        $display_string = implode(',', $valid_display);
        $selected_duration = isset($_POST['date_of_exp']) ? validate_string($_POST['date_of_exp']) : 'two_month';
        $pricing = [
            'one_week'   => 400.00,
            'two_week'   => 600.00,
            'one_month'  => 800.00,
            'two_month'  => 1400.00,
        ];
        
        if (!isset($pricing[$selected_duration])) {
            throw new InvalidArgumentException("Invalid duration selected");
        }
        
        $price = $pricing[$selected_duration];
        $daysMap = ['one_week' => 7, 'two_week' => 14, 'one_month' => 30, 'two_month' => 60];
        $expirationDate = date("Y-m-d", strtotime("+" . $daysMap[$selected_duration] . " days"));

        // Process additional images
        $imagePaths = [];
        $hashes = [];
        
        $tempImagesDir = "../admin/assets/uploads/temp_uploads/accessory/add_images/";
        
        // Process removed images
        $removedImages = $_POST['removed_images'] ?? [];
        $removedImages = array_unique($removedImages);
        $removedHashes = [];
        
        foreach ($removedImages as $removedPath) {
            if (file_exists($removedPath)) {
                $removedHashes[] = md5_file($removedPath);
                unlink($removedPath);
            }
        }
        
        // Include remaining existing images (not removed)
        $existingImages = $_POST['existing_images'] ?? [];
        $existingImages = array_unique($existingImages);
        
        foreach ($existingImages as $path) {
            if (file_exists($path)) {
                $hash = md5_file($path);
                if (!in_array($hash, $removedHashes) && !in_array($hash, $hashes)) {
                    $imagePaths[] = $path;
                    $hashes[] = $hash;
                }
            }
        }
        
        // Handle new uploads (NO size/type/count checks on PHP)
        if (!empty($_FILES['images']['tmp_name'][0])) {
        
            foreach ($_FILES['images']['tmp_name'] as $key => $tmpName) {
        
                if ($_FILES['images']['error'][$key] === UPLOAD_ERR_OK) {
        
                    $hash = md5_file($tmpName);
        
                    // Skip duplicates
                    if (in_array($hash, $hashes)) {
                        continue;
                    }
        
                    // Upload (JS already checks type & size)
                    $uploadedPath = secure_upload(
                        $tmpName,
                        $tempImagesDir
                    );
        
                    if ($uploadedPath) {
        
                        // Resize uploaded image
                        $resizedImageData = resizeImage($uploadedPath);
        
                        if ($resizedImageData !== false) {
                            file_put_contents($uploadedPath, $resizedImageData);
                        }
        
                        $imagePaths[] = $uploadedPath;
                        $hashes[] = $hash;
                    }
                }
            }
        }
        
        // Final clean list
        $imagePaths = array_values(array_unique($imagePaths));
        
        $_SESSION['pending_accessory'] = [
            'accessory_ad_category' => $accessory_ad_category,
            'name' => $name,
            'accessory_ad_brand' => $accessory_ad_brand,
            'accessory_ad_nearest_town' => $accessory_ad_nearest_town,
            'Address' => $Address,
            'distric' => $distric,
            'google_map_lat' => $google_map_lat,
            'google_map_lng' => $google_map_lng,
            'google_map_address' => $google_map_address,
            'google_map_place_name' => $google_map_place_name,
            'other_detail' => $other_detail,
            'price' => $price,
            'phones' => $phones_string,          
            'phone_display' => $display_string, 
            'product_price' => $product_price,
            'expirationDate' => $expirationDate,
            'publisher_id' => $publisher_id,
            'thumbnailImage' => $thumbnailImage ?? ($_SESSION['pending_accessory']['thumbnailImage'] ?? null),
            'images' => $imagePaths,
            'subaddcategory' => 'Accessory Advertisement',
    ];
    

    // Count the number of ads published by this publisher
    $query = "SELECT COUNT(*) as total FROM accessory WHERE publisher_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $publisher_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $adcount = $row['total'];
    
    // Decide whether to redirect to payment or success page
    if ($adcount >= 10) {
        header("Location: payment.php?addcategory=" . urlencode($addcategory));
    } else {
        header("Location: accessory_payment_success.php?status=success");
    }
exit();

$processingId = 'proc_' . uniqid() . '_' . time();
    
    // Store processing info
    $_SESSION['processing'][$processingId] = [
        'status' => 'processing',
        'adcount' => $adcount,
        'redirect_to' => ($adcount >= 10) ? 'payment.php' : 'accessory_payment_success.php',
        'addcategory' => $addcategory,
        'created_at' => time(),
        'expires_at' => time() + 300 // 5 minutes
    ];
    
    // Determine redirect URL
    $redirectUrl = ($adcount >= 10) 
        ? "payment.php?addcategory=" . urlencode($addcategory) . "&processing_id=" . $processingId
        : "accessory_payment_success.php?status=success&processing_id=" . $processingId;
    
    // For AJAX requests, return JSON
    if ($isAjax) {
        header('Content-Type: application/json');
        echo json_encode([
            'status' => 'success',
            'message' => 'Ad submitted successfully',
            'redirect' => $redirectUrl,
            'processing_id' => $processingId,
            'requires_payment' => ($adcount >= 10)
        ]);
        exit();
    } else {
        // Traditional form submission
        header("Location: " . $redirectUrl);
        exit();
    }

     
 } catch (Exception $e) {
    $_SESSION['error'] = $e->getMessage();

    // Save previous input values
    $_SESSION['old_input'] = $_POST;

    // Redirect back to the form page
    header("Location: " . $_SERVER['HTTP_REFERER']); // or manually to the form page
    exit();
}
}
        
        /**
        * Handle accessory update
        */
        
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['accessoryupdateaccessory'])) {
    try {
          $text_fields = [
            $_POST['name'] ?? '',
            $_POST['product_price'] ?? '',
            $_POST['accessory_ad_nearest_town'] ?? '',
            $_POST['Address'] ?? '',
            $_POST['accessory_ad_brand'] ?? '',
            $_POST['other_detail'] ?? ''
        
        ];

        $found_prohibited_word = '';
        foreach ($text_fields as $field) {
            foreach ($prohibited_words as $badword) {
                if (stripos($field, $badword) !== false) {
                    $found_prohibited_word = $badword;
                    break 2;
                }
            }
        }

        if ($found_prohibited_word) {
            $_SESSION['error'] = "Your ad contains prohibited content ('{$found_prohibited_word}'). Please remove it and try again.";
            header("Location: {$_SERVER['HTTP_REFERER']}");
            exit();
        }

        $conn->begin_transaction();
        $serviceId = isset($_POST['accessory_ad_id']) ? validate_int($_POST['accessory_ad_id']) :0;
        $accessory_ad_category = isset($_POST['accessory_ad_category']) ? validate_string($_POST['accessory_ad_category']) :'';
        $name = isset($_POST['name']) ? validate_string($_POST['name']) :'';
        $product_price = isset($_POST['product_price']) ? validate_string($_POST['product_price']) :'';
        if(isset($_POST['accessory_ad_brand']) && $_POST['accessory_ad_brand'] == 'other_brand'){
            $accessory_ad_brand = isset($_POST['accessory_ad_brand']) ? validate_string($_POST['accessory_ad_brand']): '';
        } else {
            $accessory_ad_brand = isset($_POST['accessory_ad_brand']) ? validate_string($_POST['accessory_ad_brand']): '';
        }
        $distric = isset($_POST['distric']) ? validate_string($_POST['distric']) :'';
        $google_map_lat = isset($_POST['google_map_lat']) ? mysqli_real_escape_string($conn, $_POST['google_map_lat']) : NULL;
        $google_map_lng = isset($_POST['google_map_lng']) ? mysqli_real_escape_string($conn, $_POST['google_map_lng']) : NULL;
        $google_map_address = isset($_POST['google_map_address']) ? mysqli_real_escape_string($conn, $_POST['google_map_address']) : NULL;
        $google_map_place_name = isset($_POST['google_map_place_name']) ? mysqli_real_escape_string($conn, $_POST['google_map_place_name']) : NULL;
        $accessory_ad_nearest_town = isset($_POST['accessory_ad_nearest_town']) ? validate_string($_POST['accessory_ad_nearest_town']) :'';
        $Address = isset($_POST['Address']) ? validate_string($_POST['Address']) :'';
        $status = isset($_POST['status']) ? '1' : '0';
        $phones = $_POST['phones'] ?? [];
        $display_hidden = $_POST['display_hidden'] ?? [];
        
        $valid_phones = [];
        $valid_display = [];
        
        foreach ($phones as $index => $phone) {
            $phone = trim($phone);
            if (!empty($phone)) {
                $valid_phones[] = $phone;
                
                // Get display status from hidden inputs
                $display_status = isset($display_hidden[$index]) ? $display_hidden[$index] : '1';
                $valid_display[] = $display_status;
            }
        }
        
        // Convert to comma-separated strings
        $phones_string = implode(',', $valid_phones);
        $display_string = implode(',', $valid_display);
        $other_detail = isset($_POST['other_detail']) ? validate_string($_POST['other_detail']) :'';
        $other_detail = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $other_detail);
        $other_detail = mb_convert_encoding($other_detail, "UTF-8", "auto");

        // Fetch existing images from database
        $existingImageArray = [];
        $stmtFetch = $conn->prepare("SELECT accessory_ad_images FROM accessory WHERE accessory_ad_id = ?");
        $stmtFetch->bind_param("i", $serviceId);
        $stmtFetch->execute();
        $result = $stmtFetch->get_result();
        if ($row = $result->fetch_assoc()) {
            $existingImageArray = !empty($row['accessory_ad_images']) ? explode(',', $row['accessory_ad_images']) : [];
        }
        $stmtFetch->close();
        
        // Handle Additional Images
        $removedImages = json_decode($_POST['removedImages'] ?? '[]', true);
        $removedImages = is_array($removedImages) ? $removedImages : [];
        
        foreach ($removedImages as $removedImg) {
            $fullPath = "../admin/" . ltrim($removedImg, '/');
            if (file_exists($fullPath)) @unlink($fullPath);
        }
        
        $remainingImages = array_diff($existingImageArray, $removedImages);
        $uploadedImages = [];
        
        if (!empty($_FILES['fileImg']['tmp_name'][0])) {
            $allowedMime = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png'];
            $uploadDir = "../admin/assets/uploads/accessory/add_images/";
            $watermarkPath = 'watermark.png'; 
        
            foreach ($_FILES['fileImg']['tmp_name'] as $i => $tmpPath) {
                if (!empty($tmpPath)) {
                    // Upload image
                    $path = secure_upload_update($tmpPath, $uploadDir, $allowedMime);
                   
                    // Resize image and get image data
                    $resizedImageData = resizeImage($path, 800, 75);
                    
                    // Save the resized image back to the same path
                    file_put_contents($path, $resizedImageData);
                   
                    // Add watermark after resizing
                    add_image_watermark($path, $watermarkPath);
                    $uploadedImages[] = str_replace("../admin/", "../admin/", $path);
                }
            }
        }
        
        $finalImages = array_merge($remainingImages, $uploadedImages);
        $finalImagesString = implode(',', $finalImages);

        // =====================
        // Update accessory table
        // =====================
        $stmt1 = $conn->prepare("UPDATE accessory SET 
                accessory_ad_category=?, name=?, district=?, google_map_lat=?, google_map_lng=?, google_map_address=?, google_map_place_name=?, price=?, accessory_ad_brand=?, accessory_ad_nearest_town=?, accessory_ad_address=?,
                status=?, accessory_ad_other_detail=?, accessory_ad_thumnail_image=?, accessory_ad_images=? 
                WHERE accessory_ad_id=?");

        $stmt1->bind_param("sssssssssssssssi", 
            $accessory_ad_category, $name, $distric, $google_map_lat, $google_map_lng, $google_map_address, $google_map_place_name, $product_price, $accessory_ad_brand, $accessory_ad_nearest_town, $Address, 
               $status, $other_detail, $finalthumbnailImage, $finalImagesString, $serviceId
            );
        $stmt1->execute();
        $stmt1->close();

        $stmt2 = $conn->prepare("UPDATE addpublisher SET phones = ?, phone_display = ? WHERE publisher_id = ?");

        $stmt2->bind_param("ssi", $phones_string, $display_string, $publisher_id);
        $stmt2->execute();
        $stmt2->close();

        // Generate slug
        $slug = generateSlug($name, $distric);
        $slug = makeUniqueSlug($slug, $conn);

        
        $stmt3 = $conn->prepare("UPDATE allads SET slug = ? WHERE each_category_id = ? AND category_code = 'accessory'");
        
        $stmt3->bind_param("si", $slug, $serviceId);
        $stmt3->execute();
        $stmt3->close();

        $conn->commit();
        redirect($admin_panel_url, "Accessory Ad Updated Successfully.");
    } catch (Exception $e) {
    $_SESSION['error'] = $e->getMessage();

    // Save previous input values
    $_SESSION['old_input'] = $_POST;

    // Redirect back to the form page
    header("Location: " . $_SERVER['HTTP_REFERER']); // or manually to the form page
    exit();
}
}
        
//handle fashoin
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['fashion_ad_category']) && !isset($_POST['fashionupdatefashion'])) {
    try {
            validate_csrf();
            
            $text_fields = [
            $_POST['name'] ?? '',
            $_POST['product_price'] ?? '',
            $_POST['fashion_ad_nearest_town'] ?? '',
            $_POST['Address'] ?? '',
            $_POST['fashion_ad_brand'] ?? '',
            $_POST['other_detail'] ?? ''
        
        ];

        $found_prohibited_word = '';
        foreach ($text_fields as $field) {
            foreach ($prohibited_words as $badword) {
                if (stripos($field, $badword) !== false) {
                    $found_prohibited_word = $badword;
                    break 2;
                }
            }
        }

        if ($found_prohibited_word) {
            $_SESSION['error'] = "Your ad contains prohibited content ('{$found_prohibited_word}'). Please remove it and try again.";
            header("Location: {$_SERVER['HTTP_REFERER']}");
            exit();
        }

            $fashion_ad_category = isset($_POST['fashion_ad_category']) ? validate_string($_POST['fashion_ad_category']) : '';
            $name = isset($_POST['name']) ? validate_string($_POST['name']) :'';
            $product_price = isset($_POST['product_price']) ? validate_string($_POST['product_price']) :'';
            $fashion_ad_brand = isset($_POST['fashion_ad_brand']) ? validate_string($_POST['fashion_ad_brand']) :'';
            $addcategory = 'fashion';
            $distric=isset($_POST['distric']) ? validate_string($_POST['distric']) :'';
            $google_map_lat = isset($_POST['google_map_lat']) ? mysqli_real_escape_string($conn, $_POST['google_map_lat']) : NULL;
            $google_map_lng = isset($_POST['google_map_lng']) ? mysqli_real_escape_string($conn, $_POST['google_map_lng']) : NULL;
            $google_map_address = isset($_POST['google_map_address']) ? mysqli_real_escape_string($conn, $_POST['google_map_address']) : NULL;
            $google_map_place_name = isset($_POST['google_map_place_name']) ? mysqli_real_escape_string($conn, $_POST['google_map_place_name']) : NULL;
            $fashion_ad_nearest_town = isset($_POST['fashion_ad_nearest_town']) ? validate_string($_POST['fashion_ad_nearest_town']) :'';
            $Address = isset($_POST['Address']) ? validate_string($_POST['Address']) :'';
            $other_detail = isset($_POST['other_detail']) ? validate_string($_POST['other_detail']) :''; 
            $other_detail = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $other_detail); // Fix escaped new lines
            $other_detail = mb_convert_encoding($other_detail, "UTF-8", "auto");
            $phones = $_POST['phones'] ?? [];
            $display_hidden = $_POST['display_hidden'] ?? [];
            
            $valid_phones = [];
            $valid_display = [];
            
            foreach ($phones as $index => $phone) {
                $phone = trim($phone);
                if (!empty($phone)) {
                    $valid_phones[] = $phone;
                    
                    // Get display status from hidden inputs
                    $display_status = isset($display_hidden[$index]) ? $display_hidden[$index] : '1';
                    $valid_display[] = $display_status;
                }
            }
            
            // Convert to comma-separated strings
            $phones_string = implode(',', $valid_phones);
            $display_string = implode(',', $valid_display);
            $selected_duration = isset($_POST['date_of_exp']) ? validate_string($_POST['date_of_exp']) : 'two_month';
           $pricing = [
            'one_week'   => 400.00,
            'two_week'   => 600.00,
            'one_month'  => 800.00,
            'two_month'  => 1400.00,
        ];
        
        if (!isset($pricing[$selected_duration])) {
            throw new InvalidArgumentException("Invalid duration selected");
        }
        
        $price = $pricing[$selected_duration];
        $daysMap = ['one_week' => 7, 'two_week' => 14, 'one_month' => 30, 'two_month' => 60];
        $expirationDate = date("Y-m-d", strtotime("+" . $daysMap[$selected_duration] . " days"));

        $imagePaths = [];
        $hashes = [];
        
        $tempImagesDir = "../admin/assets/uploads/temp_uploads/fashion/add_images/";
        
        // Process removed images
        $removedImages = $_POST['removed_images'] ?? [];
        $removedImages = array_unique($removedImages);
        $removedHashes = [];
        
        foreach ($removedImages as $removedPath) {
            if (file_exists($removedPath)) {
                $removedHashes[] = md5_file($removedPath);
                unlink($removedPath);
            }
        }
        
        // Include remaining existing images (not removed)
        $existingImages = $_POST['existing_images'] ?? [];
        $existingImages = array_unique($existingImages);
        
        foreach ($existingImages as $path) {
            if (file_exists($path)) {
                $hash = md5_file($path);
                if (!in_array($hash, $removedHashes) && !in_array($hash, $hashes)) {
                    $imagePaths[] = $path;
                    $hashes[] = $hash;
                }
            }
        }
        
        // Handle new uploads (NO size/type/count checks on PHP)
        if (!empty($_FILES['images']['tmp_name'][0])) {
        
            foreach ($_FILES['images']['tmp_name'] as $key => $tmpName) {
        
                if ($_FILES['images']['error'][$key] === UPLOAD_ERR_OK) {
        
                    $hash = md5_file($tmpName);
        
                    // Skip duplicates
                    if (in_array($hash, $hashes)) {
                        continue;
                    }
        
                    // Upload (JS already checks type & size)
                    $uploadedPath = secure_upload(
                        $tmpName,
                        $tempImagesDir
                    );
        
                    if ($uploadedPath) {
        
                        // Resize uploaded image
                        $resizedImageData = resizeImage($uploadedPath);
        
                        if ($resizedImageData !== false) {
                            file_put_contents($uploadedPath, $resizedImageData);
                        }
        
                        $imagePaths[] = $uploadedPath;
                        $hashes[] = $hash;
                    }
                }
            }
        }
        
        // Final clean list
        $imagePaths = array_values(array_unique($imagePaths));
            
            $_SESSION['pending_fashion'] = [
                'fashion_ad_category' => $fashion_ad_category,
                'name' => $name,
                'fashion_ad_brand' => $fashion_ad_brand,
                'fashion_ad_nearest_town' => $fashion_ad_nearest_town,
                'Address' => $Address,
                'distric' => $distric,
                'google_map_lat' => $google_map_lat,
                'google_map_lng' => $google_map_lng,
                'google_map_address' => $google_map_address,
                'google_map_place_name' => $google_map_place_name,
                'other_detail' => $other_detail,
                'price' => $price,
                'phones' => $phones_string,          
                'phone_display' => $display_string, 
                'product_price' => $product_price,
                'expirationDate' => $expirationDate,
                'publisher_id' => $publisher_id,
                'thumbnailImage' => $thumbnailImage ?? ($_SESSION['pending_fashion']['thumbnailImage'] ?? null),
                'images' => $imagePaths,
              'subaddcategory' => 'Fashion Advertisement',
    ];
    
        error_log("Pending fashion Data Before Redirect: " . print_r($_SESSION['pending_fashion'], true));
        header("Location: payment.php?addcategory=" . urldecode($addcategory));
        // Count the number of ads published by this publisher
        $query = "SELECT COUNT(*) as total FROM fashion WHERE publisher_id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("i", $publisher_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $adcount = $row['total'];
        
        // Decide whether to redirect to payment or success page
        if ($adcount >= 10) {
            header("Location: payment.php?addcategory=" . urlencode($addcategory));
        } else {
            header("Location: fashion_payment_success.php?status=success");
        }  
        exit(); 


        $processingId = 'proc_' . uniqid() . '_' . time();
    
    // Store processing info
    $_SESSION['processing'][$processingId] = [
        'status' => 'processing',
        'adcount' => $adcount,
        'redirect_to' => ($adcount >= 10) ? 'payment.php' : 'fashion_payment_success.php',
        'addcategory' => $addcategory,
        'created_at' => time(),
        'expires_at' => time() + 300 // 5 minutes
    ];
    
    // Determine redirect URL
    $redirectUrl = ($adcount >= 10) 
        ? "payment.php?addcategory=" . urlencode($addcategory) . "&processing_id=" . $processingId
        : "fashion_payment_success.php?status=success&processing_id=" . $processingId;
    
    // For AJAX requests, return JSON
    if ($isAjax) {
        header('Content-Type: application/json');
        echo json_encode([
            'status' => 'success',
            'message' => 'Ad submitted successfully',
            'redirect' => $redirectUrl,
            'processing_id' => $processingId,
            'requires_payment' => ($adcount >= 10)
        ]);
        exit();
    } else {
        // Traditional form submission
        header("Location: " . $redirectUrl);
        exit();
    }

    } catch (Exception $e) {
    $_SESSION['error'] = $e->getMessage();

    // Save previous input values
    $_SESSION['old_input'] = $_POST;

    // Redirect back to the form page
    header("Location: " . $_SERVER['HTTP_REFERER']); // or manually to the form page
    exit();
}
}
            
            /**
            * Handle fashion update
            */           
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['fashionupdatefashion'])) {
    try {
        $text_fields = [
            $_POST['name'] ?? '',
            $_POST['product_price'] ?? '',
            $_POST['fashion_ad_nearest_town'] ?? '',
            $_POST['Address'] ?? '',
            $_POST['fashion_ad_brand'] ?? '',
            $_POST['other_detail'] ?? ''
        
        ];

        $found_prohibited_word = '';
        foreach ($text_fields as $field) {
            foreach ($prohibited_words as $badword) {
                if (stripos($field, $badword) !== false) {
                    $found_prohibited_word = $badword;
                    break 2;
                }
            }
        }

        if ($found_prohibited_word) {
            $_SESSION['error'] = "Your ad contains prohibited content ('{$found_prohibited_word}'). Please remove it and try again.";
            header("Location: {$_SERVER['HTTP_REFERER']}");
            exit();
        }
     $conn->begin_transaction();

     $serviceId = isset($_POST['fashion_ad_id']) ? validate_int($_POST['fashion_ad_id']) : 0;
     $fashion_ad_category = isset($_POST['fashion_ad_category']) ? validate_string($_POST['fashion_ad_category']) :'';
     $name = isset($_POST['name']) ? validate_string($_POST['name']) : '';
     $fashion_ad_brand = isset($_POST['fashion_ad_brand']) ? validate_string($_POST['fashion_ad_brand']) : '';
     $product_price = isset($_POST['product_price']) ? validate_string($_POST['product_price']) : '';
     $distric = isset($_POST['distric']) ? validate_string($_POST['distric']) : '';
     $google_map_lat = isset($_POST['google_map_lat']) ? mysqli_real_escape_string($conn, $_POST['google_map_lat']) : NULL;
     $google_map_lng = isset($_POST['google_map_lng']) ? mysqli_real_escape_string($conn, $_POST['google_map_lng']) : NULL;
     $google_map_address = isset($_POST['google_map_address']) ? mysqli_real_escape_string($conn, $_POST['google_map_address']) : NULL;
     $google_map_place_name = isset($_POST['google_map_place_name']) ? mysqli_real_escape_string($conn, $_POST['google_map_place_name']) : NULL;
     $Address = isset($_POST['Address']) ? validate_string($_POST['Address']) : '';
     $fashion_ad_nearest_town = isset($_POST['fashion_ad_nearest_town']) ? validate_string($_POST['fashion_ad_nearest_town']) : '';
     $status = isset($_POST['status']) ? '1' : '0';
     $phones = $_POST['phones'] ?? [];
        $display_hidden = $_POST['display_hidden'] ?? [];
        
        $valid_phones = [];
        $valid_display = [];
        
        foreach ($phones as $index => $phone) {
            $phone = trim($phone);
            if (!empty($phone)) {
                $valid_phones[] = $phone;
                
                // Get display status from hidden inputs
                $display_status = isset($display_hidden[$index]) ? $display_hidden[$index] : '1';
                $valid_display[] = $display_status;
            }
        }
        
        // Convert to comma-separated strings
        $phones_string = implode(',', $valid_phones);
        $display_string = implode(',', $valid_display);
     $other_detail = isset($_POST['other_detail']) ? validate_string($_POST['other_detail']) : '';
     $other_detail = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $other_detail);
     $other_detail = mb_convert_encoding($other_detail, "UTF-8", "auto");
        // Fetch existing images from database
        $existingImageArray = [];
        $stmtFetch = $conn->prepare("SELECT fashion_ad_images FROM fashion WHERE fashion_ad_id = ?");
        $stmtFetch->bind_param("i", $serviceId);
        $stmtFetch->execute();
        $result = $stmtFetch->get_result();
        if ($row = $result->fetch_assoc()) {
            $existingImageArray = !empty($row['fashion_ad_images']) ? explode(',', $row['fashion_ad_images']) : [];
        }
        $stmtFetch->close();
        
        // Handle Additional Images
        $removedImages = json_decode($_POST['removedImages'] ?? '[]', true);
        $removedImages = is_array($removedImages) ? $removedImages : [];
        
        foreach ($removedImages as $removedImg) {
            $fullPath = "../admin/" . ltrim($removedImg, '/');
            if (file_exists($fullPath)) @unlink($fullPath);
        }
        
        $remainingImages = array_diff($existingImageArray, $removedImages);
        $uploadedImages = [];
        
        if (!empty($_FILES['fileImg']['tmp_name'][0])) {
            $allowedMime = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png'];
            $uploadDir = "../admin/assets/uploads/fashion/add_images/";
            $watermarkPath = 'watermark.png'; 
        
            foreach ($_FILES['fileImg']['tmp_name'] as $i => $tmpPath) {
                if (!empty($tmpPath)) {
                    // Upload image
                    $path = secure_upload_update($tmpPath, $uploadDir, $allowedMime);
                   
                    // Resize image and get image data
                    $resizedImageData = resizeImage($path, 800, 75);
                    
                    // Save the resized image back to the same path
                    file_put_contents($path, $resizedImageData);
                   
                    // Add watermark after resizing
                    add_image_watermark($path, $watermarkPath);
                    $uploadedImages[] = str_replace("../admin/", "../admin/", $path);
                }
            }
        }
        
        $finalImages = array_merge($remainingImages, $uploadedImages);
        $finalImagesString = implode(',', $finalImages);

        // =====================
        // Update fashion table
        // =====================
        $stmt1 = $conn->prepare("UPDATE fashion SET 
                    fashion_ad_category=?, name=?, district=?, google_map_lat=?, google_map_lng=?, google_map_address=?, google_map_place_name=?, price=?, fashion_ad_brand=?, fashion_ad_nearest_town=?, fashion_ad_address=?,
                    status=?, fashion_ad_other_detail=?, fashion_ad_thumnail_image=?, fashion_ad_images=? 
                    WHERE fashion_ad_id=?");

        $stmt1->bind_param("sssssssssssssssi", 
           $fashion_ad_category, $name, $distric, $google_map_lat, $google_map_lng, $google_map_address, $google_map_place_name, $product_price, $fashion_ad_brand, $fashion_ad_nearest_town, $Address, 
                   $status, $other_detail, $finalthumbnailImage, $finalImagesString, $serviceId
                );
        $stmt1->execute();
        $stmt1->close();

        $stmt2 = $conn->prepare("UPDATE addpublisher SET phones = ?, phone_display = ? WHERE publisher_id = ?");

        $stmt2->bind_param("ssi", $phones_string, $display_string, $publisher_id);
        $stmt2->execute();
        $stmt2->close();

        // Generate slug
        $slug = generateSlug($name, $distric);
        $slug = makeUniqueSlug($slug, $conn);

        
        $stmt3 = $conn->prepare("UPDATE allads SET slug = ? WHERE each_category_id = ? AND category_code = 'fashion'");
        
        $stmt3->bind_param("si", $slug, $serviceId);
        $stmt3->execute();
        $stmt3->close();

        $conn->commit();
        redirect($admin_panel_url, "Fashion Ad Updated Successfully.");
    } catch (Exception $e) {
    $_SESSION['error'] = $e->getMessage();

    // Save previous input values
    $_SESSION['old_input'] = $_POST;

    // Redirect back to the form page
    header("Location: " . $_SERVER['HTTP_REFERER']); // or manually to the form page
    exit();
}
}
            
        
     
       //handle electric
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['electric_ad_category_submit']) && !isset($_POST['electricupdateelectric'])) {
    try {
    validate_csrf();
    $text_fields = [
            $_POST['name'] ?? '',
            $_POST['product_price'] ?? '',

            $_POST['electric_ad_nearest_town'] ?? '',
            $_POST['Address'] ?? '',
            $_POST['electric_ad_brand'] ?? '',
            $_POST['condition'] ?? '',
            $_POST['other_detail'] ?? ''
        
        ];

        $found_prohibited_word = '';
        foreach ($text_fields as $field) {
            foreach ($prohibited_words as $badword) {
                if (stripos($field, $badword) !== false) {
                    $found_prohibited_word = $badword;
                    break 2;
                }
            }
        }

        if ($found_prohibited_word) {
            $_SESSION['error'] = "Your ad contains prohibited content ('{$found_prohibited_word}'). Please remove it and try again.";
            header("Location: {$_SERVER['HTTP_REFERER']}");
            exit();
        }
    $electric_ad_category = isset($_POST['electric_ad_category']) ? validate_string($_POST['electric_ad_category']) : '';
    $name = isset($_POST['name']) ? validate_string($_POST['name']) :'';
    $product_price = isset($_POST['product_price']) ? validate_string($_POST['product_price']) :'';
    $condition = isset($_POST['condition']) ? validate_string($_POST['condition']) :'';
    $brand = $_POST['electric_ad_brand'] ?? '';
    $other_brand = $_POST['other_brand'] ?? '';
    
    // If "Other" is selected, use the manually entered brand name
    if ($brand === 'Other' && !empty($other_brand)) {
        $brand_to_save = trim($other_brand);
    } else {
        $brand_to_save = $brand;
    }
    $addcategory = 'electric';
    $distric= isset($_POST['distric']) ? validate_string($_POST['distric']) :'';
    $google_map_lat = isset($_POST['google_map_lat']) ? mysqli_real_escape_string($conn, $_POST['google_map_lat']) : NULL;
    $google_map_lng = isset($_POST['google_map_lng']) ? mysqli_real_escape_string($conn, $_POST['google_map_lng']) : NULL;
    $google_map_address = isset($_POST['google_map_address']) ? mysqli_real_escape_string($conn, $_POST['google_map_address']) : NULL;
    $google_map_place_name = isset($_POST['google_map_place_name']) ? mysqli_real_escape_string($conn, $_POST['google_map_place_name']) : NULL;
    $electric_ad_nearest_town = isset($_POST['electric_ad_nearest_town']) ? validate_string($_POST['electric_ad_nearest_town']) :'';
    $Address = isset($_POST['Address']) ? validate_string($_POST['Address']) :'';
    $other_detail = isset($_POST['other_detail']) ? validate_string($_POST['other_detail']) :''; 
    $other_detail = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $other_detail); // Fix escaped new lines
    $other_detail = mb_convert_encoding($other_detail, "UTF-8", "auto");    
    $phones = $_POST['phones'] ?? [];
        $display_hidden = $_POST['display_hidden'] ?? [];
        
        $valid_phones = [];
        $valid_display = [];
        
        foreach ($phones as $index => $phone) {
            $phone = trim($phone);
            if (!empty($phone)) {
                $valid_phones[] = $phone;
                
                // Get display status from hidden inputs
                $display_status = isset($display_hidden[$index]) ? $display_hidden[$index] : '1';
                $valid_display[] = $display_status;
            }
        }
        
        // Convert to comma-separated strings
        $phones_string = implode(',', $valid_phones);
        $display_string = implode(',', $valid_display);
    $selected_duration = isset($_POST['date_of_exp']) ? validate_string($_POST['date_of_exp']) : 'two_month';
     $pricing = [
            'one_week'   => 400.00,
            'two_week'   => 600.00,
            'one_month'  => 800.00,
            'two_month'  => 1400.00,
        ];
        
        if (!isset($pricing[$selected_duration])) {
            throw new InvalidArgumentException("Invalid duration selected");
        }
        
        $price = $pricing[$selected_duration];
        $daysMap = ['one_week' => 7, 'two_week' => 14, 'one_month' => 30, 'two_month' => 60];
        $expirationDate = date("Y-m-d", strtotime("+" . $daysMap[$selected_duration] . " days"));

        // Process additional images
        $imagePaths = [];
        $hashes = [];
        
        $tempImagesDir = "../admin/assets/uploads/temp_uploads/electric/add_images/";
        
        // Process removed images
        $removedImages = $_POST['removed_images'] ?? [];
        $removedImages = array_unique($removedImages);
        $removedHashes = [];
        
        foreach ($removedImages as $removedPath) {
            if (file_exists($removedPath)) {
                $removedHashes[] = md5_file($removedPath);
                unlink($removedPath);
            }
        }
        
        // Include remaining existing images (not removed)
        $existingImages = $_POST['existing_images'] ?? [];
        $existingImages = array_unique($existingImages);
        
        foreach ($existingImages as $path) {
            if (file_exists($path)) {
                $hash = md5_file($path);
                if (!in_array($hash, $removedHashes) && !in_array($hash, $hashes)) {
                    $imagePaths[] = $path;
                    $hashes[] = $hash;
                }
            }
        }
        
        // Handle new uploads (NO size/type/count checks on PHP)
        if (!empty($_FILES['images']['tmp_name'][0])) {
        
            foreach ($_FILES['images']['tmp_name'] as $key => $tmpName) {
        
                if ($_FILES['images']['error'][$key] === UPLOAD_ERR_OK) {
        
                    $hash = md5_file($tmpName);
        
                    // Skip duplicates
                    if (in_array($hash, $hashes)) {
                        continue;
                    }
        
                    // Upload (JS already checks type & size)
                    $uploadedPath = secure_upload(
                        $tmpName,
                        $tempImagesDir
                    );
        
                    if ($uploadedPath) {
        
                        // Resize uploaded image
                        $resizedImageData = resizeImage($uploadedPath);
        
                        if ($resizedImageData !== false) {
                            file_put_contents($uploadedPath, $resizedImageData);
                        }
        
                        $imagePaths[] = $uploadedPath;
                        $hashes[] = $hash;
                    }
                }
            }
        }
        
        // Final clean list
        $imagePaths = array_values(array_unique($imagePaths));
    
    $_SESSION['pending_electric'] = [
        'electric_ad_category' => $electric_ad_category,
        'name' => $name,
        'electric_ad_brand' => $brand_to_save,
        'electric_ad_nearest_town' => $electric_ad_nearest_town,
        'Address' => $Address,
        'condition' => $condition,
        'distric' => $distric,
        'google_map_lat' => $google_map_lat,
        'google_map_lng' => $google_map_lng,
        'google_map_address' => $google_map_address,
        'google_map_place_name' => $google_map_place_name,
        'other_detail' => $other_detail,
        'price' => $price, 
        'phones' => $phones_string,          
        'phone_display' => $display_string, 
        'product_price' => $product_price,
        'expirationDate' => $expirationDate,
        'publisher_id' => $publisher_id,
        'thumbnailImage' => $thumbnailImage ?? ($_SESSION['pending_electric']['thumbnailImage'] ?? null),
        'images' => $imagePaths,
        'subaddcategory' => 'Electronic Advertisement',
    ];
    
    // Count the number of ads published by this publisher
    $query = "SELECT COUNT(*) as total FROM electric WHERE publisher_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $publisher_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $adcount = $row['total'];
    
    // Decide whether to redirect to payment or success page
    if ($adcount >= 10) {
        header("Location: payment.php?addcategory=" . urlencode($addcategory));
    } else {
        header("Location: electric_payment_success.php?status=success");
    }
    exit();

    $processingId = 'proc_' . uniqid() . '_' . time();
    
    // Store processing info
    $_SESSION['processing'][$processingId] = [
        'status' => 'processing',
        'adcount' => $adcount,
        'redirect_to' => ($adcount >= 10) ? 'payment.php' : 'electric_payment_success.php',
        'addcategory' => $addcategory,
        'created_at' => time(),
        'expires_at' => time() + 300 // 5 minutes
    ];
    
    // Determine redirect URL
    $redirectUrl = ($adcount >= 10) 
        ? "payment.php?addcategory=" . urlencode($addcategory) . "&processing_id=" . $processingId
        : "electric_payment_success.php?status=success&processing_id=" . $processingId;
    
    // For AJAX requests, return JSON
    if ($isAjax) {
        header('Content-Type: application/json');
        echo json_encode([
            'status' => 'success',
            'message' => 'Ad submitted successfully',
            'redirect' => $redirectUrl,
            'processing_id' => $processingId,
            'requires_payment' => ($adcount >= 10)
        ]);
        exit();
    } else {
        // Traditional form submission
        header("Location: " . $redirectUrl);
        exit();
    }

    } catch (Exception $e) {
    $_SESSION['error'] = $e->getMessage();

    // Save previous input values
    $_SESSION['old_input'] = $_POST;

    // Redirect back to the form page
    header("Location: " . $_SERVER['HTTP_REFERER']); // or manually to the form page
    exit();
}
}
    
    /**
    * update electric
    */
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['electricupdateelectric'])) {
    try {
           $text_fields = [
            $_POST['name'] ?? '',
            $_POST['product_price'] ?? '',

            $_POST['electric_ad_nearest_town'] ?? '',
            $_POST['Address'] ?? '',
            $_POST['electric_ad_brand'] ?? '',
            $_POST['condition'] ?? '',
            $_POST['other_detail'] ?? ''
        
        ];

        $found_prohibited_word = '';
        foreach ($text_fields as $field) {
            foreach ($prohibited_words as $badword) {
                if (stripos($field, $badword) !== false) {
                    $found_prohibited_word = $badword;
                    break 2;
                }
            }
        }

        if ($found_prohibited_word) {
            $_SESSION['error'] = "Your ad contains prohibited content ('{$found_prohibited_word}'). Please remove it and try again.";
            header("Location: {$_SERVER['HTTP_REFERER']}");
            exit();
        }
        $conn->begin_transaction();
        $serviceId = isset($_POST['electric_ad_id']) ? validate_int($_POST['electric_ad_id']) : 0;
        $electric_ad_category = isset($_POST['electric_ad_category']) ? validate_string($_POST['electric_ad_category']) :'';
        $name = isset($_POST['name']) ? validate_string($_POST['name']) :'';    
        $condition = isset($_POST['condition']) ? validate_string($_POST['condition']) :'';
    
        $brand = $_POST['electric_ad_brand'] ?? '';
        $other_brand = $_POST['other_brand'] ?? '';
        
        // If "Other" is selected, use the manually entered brand name
        if ($brand === 'Other' && !empty($other_brand)) {
            $brand_to_save = trim($other_brand);
        } else {
            $brand_to_save = $brand;
        }
        $product_price = isset($_POST['product_price']) ? validate_string($_POST['product_price']) :'';
        $distric = isset($_POST['distric']) ? validate_string($_POST['distric']) :'';
        $google_map_lat = isset($_POST['google_map_lat']) ? mysqli_real_escape_string($conn, $_POST['google_map_lat']) : NULL;
        $google_map_lng = isset($_POST['google_map_lng']) ? mysqli_real_escape_string($conn, $_POST['google_map_lng']) : NULL;
        $google_map_address = isset($_POST['google_map_address']) ? mysqli_real_escape_string($conn, $_POST['google_map_address']) : NULL;
        $google_map_place_name = isset($_POST['google_map_place_name']) ? mysqli_real_escape_string($conn, $_POST['google_map_place_name']) : NULL;
        $electric_ad_nearest_town = isset($_POST['electric_ad_nearest_town']) ? validate_string($_POST['electric_ad_nearest_town']) :'';
        $Address = isset($_POST['Address']) ? validate_string($_POST['Address']) :'';
        $status = isset($_POST['status']) ? '1' : '0';
        $phones = $_POST['phones'] ?? [];
        $display_hidden = $_POST['display_hidden'] ?? [];
        
        $valid_phones = [];
        $valid_display = [];
        
        foreach ($phones as $index => $phone) {
            $phone = trim($phone);
            if (!empty($phone)) {
                $valid_phones[] = $phone;
                
                // Get display status from hidden inputs
                $display_status = isset($display_hidden[$index]) ? $display_hidden[$index] : '1';
                $valid_display[] = $display_status;
            }
        }
        
        // Convert to comma-separated strings
        $phones_string = implode(',', $valid_phones);
        $display_string = implode(',', $valid_display);

        $other_detail =  isset($_POST['other_detail']) ? validate_string($_POST['other_detail']) :'';
        $other_detail = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $other_detail);
        $other_detail = mb_convert_encoding($other_detail, "UTF-8", "auto");

        // Fetch existing images from database
        $existingImageArray = [];
        $stmtFetch = $conn->prepare("SELECT electric_ad_images FROM electric WHERE electric_ad_id = ?");
        $stmtFetch->bind_param("i", $serviceId);
        $stmtFetch->execute();
        $result = $stmtFetch->get_result();
        if ($row = $result->fetch_assoc()) {
            $existingImageArray = !empty($row['electric_ad_images']) ? explode(',', $row['electric_ad_images']) : [];
        }
        $stmtFetch->close();
        
        // Handle Additional Images
        $removedImages = json_decode($_POST['removedImages'] ?? '[]', true);
        $removedImages = is_array($removedImages) ? $removedImages : [];
        
        foreach ($removedImages as $removedImg) {
            $fullPath = "../admin/" . ltrim($removedImg, '/');
            if (file_exists($fullPath)) @unlink($fullPath);
        }
        
        $remainingImages = array_diff($existingImageArray, $removedImages);
        $uploadedImages = [];
        
        if (!empty($_FILES['fileImg']['tmp_name'][0])) {
            $allowedMime = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png'];
            $uploadDir = "../admin/assets/uploads/electric/add_images/";
            $watermarkPath = 'watermark.png'; 
        
            foreach ($_FILES['fileImg']['tmp_name'] as $i => $tmpPath) {
                if (!empty($tmpPath)) {
                    // Upload image
                    $path = secure_upload_update($tmpPath, $uploadDir, $allowedMime);
                   
                    // Resize image and get image data
                    $resizedImageData = resizeImage($path, 800, 75);
                    
                    // Save the resized image back to the same path
                    file_put_contents($path, $resizedImageData);
                   
                    // Add watermark after resizing
                    add_image_watermark($path, $watermarkPath);
                    $uploadedImages[] = str_replace("../admin/", "../admin/", $path);
                }
            }
        }
        
        $finalImages = array_merge($remainingImages, $uploadedImages);
        $finalImagesString = implode(',', $finalImages);

        // =====================
        // Update electric table
        // =====================
        $stmt1 = $conn->prepare("UPDATE electric SET 
                   electric_ad_category=?, name=?, district=?, electric_ad_condition=?, google_map_lat=?, google_map_lng=?, google_map_address=?, google_map_place_name=?, price=?, electric_ad_brand=?, electric_ad_nearest_town=?, electric_ad_address=?,
                   status=?, electric_ad_other_detail=?, electric_ad_thumnail_image=?, electric_ad_images=? 
                   WHERE electric_ad_id=?");

        $stmt1->bind_param("ssssssssssssssssi", 
           $electric_ad_category, $name, $distric, $condition, $google_map_lat, $google_map_lng, $google_map_address, $google_map_place_name, $product_price, $brand_to_save, $electric_ad_nearest_town, $Address, 
           $status, $other_detail, $finalthumbnailImage, $finalImagesString, $serviceId
        );
        $stmt1->execute();
        $stmt1->close();

        $stmt2 = $conn->prepare("UPDATE addpublisher SET phones = ?, phone_display = ? WHERE publisher_id = ?");

        $stmt2->bind_param("ssi", $phones_string, $display_string, $publisher_id);
        $stmt2->execute();
        $stmt2->close();

        // Generate slug
        $slug = generateSlug($name, $distric);
        $slug = makeUniqueSlug($slug, $conn);

        
        $stmt3 = $conn->prepare("UPDATE allads SET slug = ? WHERE each_category_id = ? AND category_code = 'electric'");
        
        $stmt3->bind_param("si", $slug, $serviceId);
        $stmt3->execute();
        $stmt3->close();

        $conn->commit();
        redirect($admin_panel_url, "Electronic Ad Updated Successfully.");
    }catch (Exception $e) {
    $_SESSION['error'] = $e->getMessage();

    // Save previous input values
    $_SESSION['old_input'] = $_POST;

    // Redirect back to the form page
    header("Location: " . $_SERVER['HTTP_REFERER']); // or manually to the form page
    exit();
}
}
   
        
        

    //handle entertainment
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['entertainment_ad_category_submit']) && !isset($_POST['entertainmentupdateentertainment'])) {
     try {
    validate_csrf();    
    $text_fields = [
        $_POST['name'] ?? '',
        $_POST['product_price'] ?? '',
        $_POST['entertainment_ad_nearest_town'] ?? '',
        $_POST['Address'] ?? '',
        $_POST['entertainment_ad_brand'] ?? '',
        $_POST['other_detail'] ?? ''
    
    ];
    $found_prohibited_word = '';
    foreach ($text_fields as $field) {
        foreach ($prohibited_words as $badword) {
            if (stripos($field, $badword) !== false) {
                $found_prohibited_word = $badword;
                break 2;
            }
        }
    }
    if ($found_prohibited_word) {
        $_SESSION['error'] = "Your ad contains prohibited content ('{$found_prohibited_word}'). Please remove it and try again.";
        header("Location: {$_SERVER['HTTP_REFERER']}");
        exit();
    }  
    $entertainment_ad_category = isset($_POST['entertainment_ad_category']) ? validate_string($_POST['entertainment_ad_category']) : '';
    $name = isset($_POST['name']) ? validate_string($_POST['name']) : '';
    $product_price = isset($_POST['product_price']) ? validate_string($_POST['product_price']) : '';
    $brand = $_POST['entertainment_ad_brand'] ?? '';
    $other_brand = $_POST['other_brand'] ?? '';
    
    // If "Other" is selected, use the manually entered brand name
    if ($brand === 'Other' && !empty($other_brand)) {
        $brand_to_save = trim($other_brand);
    } else {
        $brand_to_save = $brand;
    }
    $addcategory = 'entertainment';
    $distric=  isset($_POST['distric']) ? validate_string($_POST['distric']) : '';
    $google_map_lat = isset($_POST['google_map_lat']) ? mysqli_real_escape_string($conn, $_POST['google_map_lat']) : NULL;
    $google_map_lng = isset($_POST['google_map_lng']) ? mysqli_real_escape_string($conn, $_POST['google_map_lng']) : NULL;
    $google_map_address = isset($_POST['google_map_address']) ? mysqli_real_escape_string($conn, $_POST['google_map_address']) : NULL;
    $google_map_place_name = isset($_POST['google_map_place_name']) ? mysqli_real_escape_string($conn, $_POST['google_map_place_name']) : NULL;
    $entertainment_ad_nearest_town = isset($_POST['entertainment_ad_nearest_town']) ? validate_string($_POST['entertainment_ad_nearest_town']) : '';
    $Address = isset($_POST['Address']) ? validate_string($_POST['Address']) : '';
    $other_detail = isset($_POST['other_detail']) ? validate_string($_POST['other_detail']) : ''; 
    $other_detail = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $other_detail); // Fix escaped new lines
    $other_detail = mb_convert_encoding($other_detail, "UTF-8", "auto");    
    $phones = $_POST['phones'] ?? [];
        $display_hidden = $_POST['display_hidden'] ?? [];
        
        $valid_phones = [];
        $valid_display = [];
        
        foreach ($phones as $index => $phone) {
            $phone = trim($phone);
            if (!empty($phone)) {
                $valid_phones[] = $phone;
                
                // Get display status from hidden inputs
                $display_status = isset($display_hidden[$index]) ? $display_hidden[$index] : '1';
                $valid_display[] = $display_status;
            }
        }
        
        // Convert to comma-separated strings
        $phones_string = implode(',', $valid_phones);
        $display_string = implode(',', $valid_display);
    $selected_duration = isset($_POST['date_of_exp']) ? validate_string($_POST['date_of_exp']) : 'two_month';
    
    // Pricing logic
        $pricing = [
            'one_week'   => 400.00,
            'two_week'   => 600.00,
            'one_month'  => 800.00,
            'two_month'  => 1400.00,
        ];
    if (!isset($pricing[$selected_duration])) {
        throw new InvalidArgumentException("Invalid duration selected");
    }
    
    $price = $pricing[$selected_duration];
    $daysMap = ['one_week' => 7, 'two_week' => 14, 'one_month' => 30, 'two_month' => 60];
    $expirationDate = date("Y-m-d", strtotime("+" . $daysMap[$selected_duration] . " days"));

        $tempThumbDir = "../admin/assets/uploads/temp_uploads/entertainment/thumbnail/";
    
        if (!empty($_FILES['thumbnailImage']['tmp_name'])) {
            // Create directory if it doesn't exist
            if (!file_exists($tempThumbDir)) {
                mkdir($tempThumbDir, 0755, true);
            }
        
            // Delete previous thumbnail if exists
            if (!empty($_SESSION['pending_entertainment']['thumbnailImage'])) {
                $previousPath = $_SESSION['pending_entertainment']['thumbnailImage'];
                $fullPath = __DIR__ . '/' . $previousPath;
                if (file_exists($fullPath)) {
                    unlink($fullPath);
                }
            }
        
            // Validate file size
            if ($_FILES['thumbnailImage']['size'] > 2 * 1024 * 1024) {
                throw new Exception('Thumbnail image must be less than 2MB.');
            }
        
            // Upload new image
            $thumbnailImage = secure_upload(
                $_FILES['thumbnailImage']['tmp_name'],
                $tempThumbDir,
                [
                    'jpg' => 'image/jpeg',
                    'png' => 'image/png',
                    'jpeg' => 'image/jpeg'
                ]
            );
        $violation = checkImageForProhibitedContent($thumbnailImage);
        if ($violation) {
          unlink($thumbnailImage);
          throw new Exception("Thumbnail image contains prohibited content: {$violation}");
        }
        $_SESSION['pending_entertainment']['thumbnailImage'] = str_replace('../', '', $thumbnailImage);
        }

        // Process additional images
        $imagePaths = [];
        $hashes = [];
        
        $tempImagesDir = "../admin/assets/uploads/temp_uploads/entertainment/add_images/";
        
        // Process removed images
        $removedImages = $_POST['removed_images'] ?? [];
        $removedImages = array_unique($removedImages);
        $removedHashes = [];
        
        foreach ($removedImages as $removedPath) {
            if (file_exists($removedPath)) {
                $removedHashes[] = md5_file($removedPath);
                unlink($removedPath);
            }
        }
        
        // Include remaining existing images (not removed)
        $existingImages = $_POST['existing_images'] ?? [];
        $existingImages = array_unique($existingImages);
        
        foreach ($existingImages as $path) {
            if (file_exists($path)) {
                $hash = md5_file($path);
                if (!in_array($hash, $removedHashes) && !in_array($hash, $hashes)) {
                    $imagePaths[] = $path;
                    $hashes[] = $hash;
                }
            }
        }
        
        // Handle new uploads (NO size/type/count checks on PHP)
        if (!empty($_FILES['images']['tmp_name'][0])) {
        
            foreach ($_FILES['images']['tmp_name'] as $key => $tmpName) {
        
                if ($_FILES['images']['error'][$key] === UPLOAD_ERR_OK) {
        
                    $hash = md5_file($tmpName);
        
                    // Skip duplicates
                    if (in_array($hash, $hashes)) {
                        continue;
                    }
        
                    // Upload (JS already checks type & size)
                    $uploadedPath = secure_upload(
                        $tmpName,
                        $tempImagesDir
                    );
        
                    if ($uploadedPath) {
        
                        // Resize uploaded image
                        $resizedImageData = resizeImage($uploadedPath);
        
                        if ($resizedImageData !== false) {
                            file_put_contents($uploadedPath, $resizedImageData);
                        }
        
                        $imagePaths[] = $uploadedPath;
                        $hashes[] = $hash;
                    }
                }
            }
        }
        
        // Final clean list
        $imagePaths = array_values(array_unique($imagePaths));
    
    $_SESSION['pending_entertainment'] = [
        'entertainment_ad_category' => $entertainment_ad_category,
        'name' => $name,
        'entertainment_ad_brand' => $brand_to_save,
        'entertainment_ad_nearest_town' => $entertainment_ad_nearest_town,
        'Address' => $Address,
        'distric' => $distric,
        'google_map_lat' => $google_map_lat,
        'google_map_lng' => $google_map_lng,
        'google_map_address' => $google_map_address,
        'google_map_place_name' => $google_map_place_name,
        'other_detail' => $other_detail,
        'price' => $price,
        'phones' => $phones_string,          
        'phone_display' => $display_string, 
        'product_price' => $product_price,
        'expirationDate' => $expirationDate,
        'publisher_id' => $publisher_id,
        'thumbnailImage' => $thumbnailImage ?? ($_SESSION['pending_entertainment']['thumbnailImage'] ?? null),
        'images' => $imagePaths,
        'subaddcategory' => 'Entertainment Advertisement',
    ];
    

    // Count the number of ads published by this publisher
    $query = "SELECT COUNT(*) as total FROM entertainment WHERE publisher_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $publisher_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $adcount = $row['total'];
    
    // Decide whether to redirect to payment or success page
    if ($adcount >= 10) {
        header("Location: payment.php?addcategory=" . urlencode($addcategory));
    } else {
        header("Location: entertainment_payment_success.php?status=success");
    }
    exit();


    $processingId = 'proc_' . uniqid() . '_' . time();
    
    // Store processing info
    $_SESSION['processing'][$processingId] = [
        'status' => 'processing',
        'adcount' => $adcount,
        'redirect_to' => ($adcount >= 10) ? 'payment.php' : 'entertainment_payment_success.php',
        'addcategory' => $addcategory,
        'created_at' => time(),
        'expires_at' => time() + 300 // 5 minutes
    ];
    
    // Determine redirect URL
    $redirectUrl = ($adcount >= 10) 
        ? "payment.php?addcategory=" . urlencode($addcategory) . "&processing_id=" . $processingId
        : "entertainment_payment_success.php?status=success&processing_id=" . $processingId;
    
    // For AJAX requests, return JSON
    if ($isAjax) {
        header('Content-Type: application/json');
        echo json_encode([
            'status' => 'success',
            'message' => 'Ad submitted successfully',
            'redirect' => $redirectUrl,
            'processing_id' => $processingId,
            'requires_payment' => ($adcount >= 10)
        ]);
        exit();
    } else {
        // Traditional form submission
        header("Location: " . $redirectUrl);
        exit();
    }
    
    } catch (Exception $e) {
    $_SESSION['error'] = $e->getMessage();

    // Save previous input values
    $_SESSION['old_input'] = $_POST;

    // Redirect back to the form page
    header("Location: " . $_SERVER['HTTP_REFERER']); // or manually to the form page
    exit();
}
}
    
    /**
    * Handle entertainment update
    */
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['entertainmentupdateentertainment'])) {
    try {
        $text_fields = [
        $_POST['name'] ?? '',
        $_POST['product_price'] ?? '',
        $_POST['entertainment_ad_nearest_town'] ?? '',
        $_POST['Address'] ?? '',
        $_POST['entertainment_ad_brand'] ?? '',
        $_POST['other_detail'] ?? ''
    
    ];
    $found_prohibited_word = '';
    foreach ($text_fields as $field) {
        foreach ($prohibited_words as $badword) {
            if (stripos($field, $badword) !== false) {
                $found_prohibited_word = $badword;
                break 2;
            }
        }
    }
    if ($found_prohibited_word) {
        $_SESSION['error'] = "Your ad contains prohibited content ('{$found_prohibited_word}'). Please remove it and try again.";
        header("Location: {$_SERVER['HTTP_REFERER']}");
        exit();
    } 
        $conn->begin_transaction();
        $serviceId = isset($_POST['entertainment_ad_id']) ? validate_int($_POST['entertainment_ad_id']) : 0;
        $entertainment_ad_category = isset($_POST['entertainment_ad_category']) ? validate_string($_POST['entertainment_ad_category']) :'';
        $name = isset($_POST['name']) ? validate_string($_POST['name']) :'';    
        $brand = $_POST['entertainment_ad_brand'] ?? '';
        $other_brand = $_POST['other_brand'] ?? '';
        
        // If "Other" is selected, use the manually entered brand name
        if ($brand === 'Other' && !empty($other_brand)) {
            $brand_to_save = trim($other_brand);
        } else {
            $brand_to_save = $brand;
        }
        $product_price = isset($_POST['product_price']) ? validate_string($_POST['product_price']) :'';
        $distric = isset($_POST['distric']) ? validate_string($_POST['distric']) :'';
        $google_map_lat = isset($_POST['google_map_lat']) ? mysqli_real_escape_string($conn, $_POST['google_map_lat']) : NULL;
        $google_map_lng = isset($_POST['google_map_lng']) ? mysqli_real_escape_string($conn, $_POST['google_map_lng']) : NULL;
        $google_map_address = isset($_POST['google_map_address']) ? mysqli_real_escape_string($conn, $_POST['google_map_address']) : NULL;
        $google_map_place_name = isset($_POST['google_map_place_name']) ? mysqli_real_escape_string($conn, $_POST['google_map_place_name']) : NULL;
        $entertainment_ad_nearest_town = isset($_POST['entertainment_ad_nearest_town']) ? validate_string($_POST['entertainment_ad_nearest_town']) :'';
        $Address = isset($_POST['Address']) ? validate_string($_POST['Address']) :'';
        $status = isset($_POST['status']) ? '1' : '0';
        $phones = $_POST['phones'] ?? [];
        $display_hidden = $_POST['display_hidden'] ?? [];
        
        $valid_phones = [];
        $valid_display = [];
        
        foreach ($phones as $index => $phone) {
            $phone = trim($phone);
            if (!empty($phone)) {
                $valid_phones[] = $phone;
                
                // Get display status from hidden inputs
                $display_status = isset($display_hidden[$index]) ? $display_hidden[$index] : '1';
                $valid_display[] = $display_status;
            }
        }
        
        // Convert to comma-separated strings
        $phones_string = implode(',', $valid_phones);
        $display_string = implode(',', $valid_display);
        $other_detail = isset($_POST['other_detail']) ? validate_string($_POST['other_detail']) :'';
        $other_detail = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $other_detail);
        $other_detail = mb_convert_encoding($other_detail, "UTF-8", "auto");

        // Fetch existing images from database
        $existingImageArray = [];
        $stmtFetch = $conn->prepare("SELECT entertainment_ad_images FROM entertainment WHERE entertainment_ad_id = ?");
        $stmtFetch->bind_param("i", $serviceId);
        $stmtFetch->execute();
        $result = $stmtFetch->get_result();
        if ($row = $result->fetch_assoc()) {
            $existingImageArray = !empty($row['entertainment_ad_images']) ? explode(',', $row['entertainment_ad_images']) : [];
        }
        $stmtFetch->close();
        
        // Handle Additional Images
        $removedImages = json_decode($_POST['removedImages'] ?? '[]', true);
        $removedImages = is_array($removedImages) ? $removedImages : [];
        
        foreach ($removedImages as $removedImg) {
            $fullPath = "../admin/" . ltrim($removedImg, '/');
            if (file_exists($fullPath)) @unlink($fullPath);
        }
        
        $remainingImages = array_diff($existingImageArray, $removedImages);
        $uploadedImages = [];
        
        if (!empty($_FILES['fileImg']['tmp_name'][0])) {
            $allowedMime = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png'];
            $uploadDir = "../admin/assets/uploads/entertainment/add_images/";
            $watermarkPath = 'watermark.png'; 
        
            foreach ($_FILES['fileImg']['tmp_name'] as $i => $tmpPath) {
                if (!empty($tmpPath)) {
                    // Upload image
                    $path = secure_upload_update($tmpPath, $uploadDir, $allowedMime);
                   
                    // Resize image and get image data
                    $resizedImageData = resizeImage($path, 800, 75);
                    
                    // Save the resized image back to the same path
                    file_put_contents($path, $resizedImageData);
                   
                    // Add watermark after resizing
                    add_image_watermark($path, $watermarkPath);
                    $uploadedImages[] = str_replace("../admin/", "../admin/", $path);
                }
            }
        }
        
        $finalImages = array_merge($remainingImages, $uploadedImages);
        $finalImagesString = implode(',', $finalImages);
        // =====================
        // Update entertainment table
        // =====================
        $stmt1 = $conn->prepare("UPDATE entertainment SET 
                   entertainment_ad_category=?, name=?, district=?, google_map_lat=?, google_map_lng=?, google_map_address=?, google_map_place_name=?, price=?, entertainment_ad_brand=?, entertainment_ad_nearest_town=?, entertainment_ad_address=?,
            status=?, entertainment_ad_other_detail=?, entertainment_ad_thumnail_image=?, entertainment_ad_images=? 
            WHERE entertainment_ad_id=?");

        $stmt1->bind_param("sssssssssssssssi", 
            $entertainment_ad_category, $name, $distric, $google_map_lat, $google_map_lng, $google_map_address, $google_map_place_name, $product_price, $brand_to_save, $entertainment_ad_nearest_town, $Address, 
           $status, $other_detail, $finalthumbnailImage, $finalImagesString, $serviceId
        );
        $stmt1->execute();
        $stmt1->close();

        $stmt2 = $conn->prepare("UPDATE addpublisher SET phones = ?, phone_display = ? WHERE publisher_id = ?");

        $stmt2->bind_param("ssi", $phones_string, $display_string, $publisher_id);
        $stmt2->execute();
        $stmt2->close();

        // Generate slug
        $slug = generateSlug($name, $distric);
        $slug = makeUniqueSlug($slug, $conn);

        
        $stmt3 = $conn->prepare("UPDATE allads SET slug = ? WHERE each_category_id = ? AND category_code = 'entertainment'");
        
        $stmt3->bind_param("si", $slug, $serviceId);
        $stmt3->execute();
        $stmt3->close();

        $conn->commit();
        redirect($admin_panel_url, "Entertainment Ad Updated Successfully.");
    } catch (Exception $e) {
    $_SESSION['error'] = $e->getMessage();

    // Save previous input values
    $_SESSION['old_input'] = $_POST;

    // Redirect back to the form page
    header("Location: " . $_SERVER['HTTP_REFERER']); // or manually to the form page
    exit();
}
} 



/**
 * Handle job addition
 */
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['job_ad_category_ad']) && !isset($_POST['jobupdatejob'])) {
    
        try {
    // Get form values for job addition
    validate_csrf();
    $text_fields = [
        $_POST['name'] ?? '',
        $_POST['Contact_No'] ?? '',
        $_POST['vacancy_for'] ?? '',
        $_POST['applicationurl'] ?? '',
        $_POST['Salary'] ?? '',
        $_POST['job_ad_nearest_town'] ?? '',
        $_POST['Address'] ?? '',
        $_POST['Deadlines'] ?? '',
        $_POST['Required_working_experience'] ?? '',
        $_POST['Required_education_limit'] ?? '',
        $_POST['other_detail'] ?? ''
    
    ];
    $found_prohibited_word = '';
    foreach ($text_fields as $field) {
        foreach ($prohibited_words as $badword) {
            if (stripos($field, $badword) !== false) {
                $found_prohibited_word = $badword;
                break 2;
            }
        }
    }
    if ($found_prohibited_word) {
        $_SESSION['error'] = "Your ad contains prohibited content ('{$found_prohibited_word}'). Please remove it and try again.";
        header("Location: {$_SERVER['HTTP_REFERER']}");
        exit();
    } 
    $job_ad_category = isset($_POST['job_ad_category']) ? validate_string($_POST['job_ad_category']) : '';
    $name = isset($_POST['name']) ? validate_string($_POST['name']):'';
    $Contact_No = isset($_POST['Contact_No']) ? validate_string($_POST['Contact_No']):'';
    $addcategory = 'job';
    $vacancy_for = isset($_POST['vacancy_for']) ? validate_string($_POST['vacancy_for']):'';
    $applicationurl = isset($_POST['applicationurl']) ? validate_string($_POST['applicationurl']):'';
    $Salary = isset($_POST['Salary']) ? validate_string($_POST['Salary']):'';
    $distric= isset($_POST['distric']) ? validate_string($_POST['distric']):'';
    $google_map_lat = isset($_POST['google_map_lat']) ? mysqli_real_escape_string($conn, $_POST['google_map_lat']) : NULL;
    $google_map_lng = isset($_POST['google_map_lng']) ? mysqli_real_escape_string($conn, $_POST['google_map_lng']) : NULL;
    $google_map_address = isset($_POST['google_map_address']) ? mysqli_real_escape_string($conn, $_POST['google_map_address']) : NULL;
    $google_map_place_name = isset($_POST['google_map_place_name']) ? mysqli_real_escape_string($conn, $_POST['google_map_place_name']) : NULL;
    $job_ad_nearest_town = isset($_POST['job_ad_nearest_town']) ? validate_string($_POST['job_ad_nearest_town']):'';
    $Address = isset($_POST['Address']) ? validate_string($_POST['Address']): 0;
    $Deadlines = isset($_POST['Deadlines']) ? validate_string($_POST['Deadlines']):'';
    $Required_working_experience = isset($_POST['Required_working_experience']) ? validate_string($_POST['Required_working_experience']):'';
    $Required_working_experience = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $Required_working_experience); // Fix escaped new lines
    $Required_working_experience = mb_convert_encoding($Required_working_experience, "UTF-8", "auto");
    $Required_education_limit = isset($_POST['Required_education_limit']) ? validate_string($_POST['Required_education_limit']):'';
    $Required_education_limit = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $Required_education_limit); // Fix escaped new lines
    $Required_education_limit = mb_convert_encoding($Required_education_limit, "UTF-8", "auto");
    $other_detail = isset($_POST['other_detail']) ? validate_string($_POST['other_detail']):''; 
    $other_detail = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $other_detail); // Fix escaped new lines
    $other_detail = mb_convert_encoding($other_detail, "UTF-8", "auto");
    $valid_phones = [];
        $valid_display = [];
        
        foreach ($phones as $index => $phone) {
            $phone = trim($phone);
            if (!empty($phone)) {
                $valid_phones[] = $phone;
                
                // Get display status from hidden inputs
                $display_status = isset($display_hidden[$index]) ? $display_hidden[$index] : '1';
                $valid_display[] = $display_status;
            }
        }
        
        // Convert to comma-separated strings
        $phones_string = implode(',', $valid_phones);
        $display_string = implode(',', $valid_display);
        $selected_duration = isset($_POST['date_of_exp']) ? validate_string($_POST['date_of_exp']) : 'two_month';   
        $pricing = [
            'one_week'   => 400.00,
            'two_week'   => 600.00,
            'one_month'  => 800.00,
            'two_month'  => 1400.00,
        ];
        
        if (!isset($pricing[$selected_duration])) {
            throw new InvalidArgumentException("Invalid duration selected");
        }
        
        $price = $pricing[$selected_duration];
        $daysMap = ['one_week' => 7, 'two_week' => 14, 'one_month' => 30, 'two_month' => 60];
        $expirationDate = date("Y-m-d", strtotime("+" . $daysMap[$selected_duration] . " days"));

        // Process additional images
        $imagePaths = [];
        $hashes = [];
        
        $tempImagesDir = "../admin/assets/uploads/temp_uploads/job/add_images/";
        
        // Process removed images
        $removedImages = $_POST['removed_images'] ?? [];
        $removedImages = array_unique($removedImages);
        $removedHashes = [];
        
        foreach ($removedImages as $removedPath) {
            if (file_exists($removedPath)) {
                $removedHashes[] = md5_file($removedPath);
                unlink($removedPath);
            }
        }
        
        // Include remaining existing images (not removed)
        $existingImages = $_POST['existing_images'] ?? [];
        $existingImages = array_unique($existingImages);
        
        foreach ($existingImages as $path) {
            if (file_exists($path)) {
                $hash = md5_file($path);
                if (!in_array($hash, $removedHashes) && !in_array($hash, $hashes)) {
                    $imagePaths[] = $path;
                    $hashes[] = $hash;
                }
            }
        }
        
        // Handle new uploads (NO size/type/count checks on PHP)
        if (!empty($_FILES['images']['tmp_name'][0])) {
        
            foreach ($_FILES['images']['tmp_name'] as $key => $tmpName) {
        
                if ($_FILES['images']['error'][$key] === UPLOAD_ERR_OK) {
        
                    $hash = md5_file($tmpName);
        
                    // Skip duplicates
                    if (in_array($hash, $hashes)) {
                        continue;
                    }
        
                    // Upload (JS already checks type & size)
                    $uploadedPath = secure_upload(
                        $tmpName,
                        $tempImagesDir
                    );
        
                    if ($uploadedPath) {
        
                        // Resize uploaded image
                        $resizedImageData = resizeImage($uploadedPath);
        
                        if ($resizedImageData !== false) {
                            file_put_contents($uploadedPath, $resizedImageData);
                        }
        
                        $imagePaths[] = $uploadedPath;
                        $hashes[] = $hash;
                    }
                }
            }
        }
        
        // Final clean list
        $imagePaths = array_values(array_unique($imagePaths));

  
    $_SESSION['pending_job'] = [
        'job_ad_category' => $job_ad_category,        
        'job_ad_nearest_town' => $job_ad_nearest_town,
        'name' => $name,
        'Salary' => $Salary,
        'applicationurl' => $applicationurl,
        'vacancy_for' => $vacancy_for,
        'Address' => $Address,
        'Contact_No' => $Contact_No,
        'distric' => $distric,
        'google_map_lat' => $google_map_lat,
        'google_map_lng' => $google_map_lng,
        'google_map_address' => $google_map_address,
        'google_map_place_name' => $google_map_place_name,
        'Deadlines' => $Deadlines,
        'Required_working_experience' => $Required_working_experience,
        'Required_education_limit' => $Required_education_limit,
        'images' => $imagePaths,
        'colour' => $colour,
        'price' => $price,
        'phones' => $phones_string,          
        'phone_display' => $display_string, 
        'other_detail' => $other_detail,
        'publisher_id' => $publisher_id,
        'expirationDate' => $expirationDate, // Calculated expiration date
        'subaddcategory' => 'Job Advertisement',
    ];
    
    // Count the number of ads published by this publisher
    $query = "SELECT COUNT(*) as total FROM job WHERE publisher_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $publisher_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $adcount = $row['total'];
    
    // Decide whether to redirect to payment or success page
    if ($adcount >= 10) {
        header("Location: payment.php?addcategory=" . urlencode($addcategory));
    } else {
        header("Location: job_payment_success.php?status=success");
    }
    exit();  


    $processingId = 'proc_' . uniqid() . '_' . time();
    
    // Store processing info
    $_SESSION['processing'][$processingId] = [
        'status' => 'processing',
        'adcount' => $adcount,
        'redirect_to' => ($adcount >= 10) ? 'payment.php' : 'job_payment_success.php',
        'addcategory' => $addcategory,
        'created_at' => time(),
        'expires_at' => time() + 300 // 5 minutes
    ];
    
    // Determine redirect URL
    $redirectUrl = ($adcount >= 10) 
        ? "payment.php?addcategory=" . urlencode($addcategory) . "&processing_id=" . $processingId
        : "job_payment_success.php?status=success&processing_id=" . $processingId;
    
    // For AJAX requests, return JSON
    if ($isAjax) {
        header('Content-Type: application/json');
        echo json_encode([
            'status' => 'success',
            'message' => 'Ad submitted successfully',
            'redirect' => $redirectUrl,
            'processing_id' => $processingId,
            'requires_payment' => ($adcount >= 10)
        ]);
        exit();
    } else {
        // Traditional form submission
        header("Location: " . $redirectUrl);
        exit();
    }

} catch (Exception $e) {
    $_SESSION['error'] = $e->getMessage();

    // Save previous input values
    $_SESSION['old_input'] = $_POST;

    // Redirect back to the form page
    header("Location: " . $_SERVER['HTTP_REFERER']); // or manually to the form page
    exit();
}
}
/**
 * Handle job update
*/

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['jobupdatejob'])) {
    try {
        $text_fields = [
        $_POST['name'] ?? '',
        $_POST['Contact_No'] ?? '',
        $_POST['vacancy_for'] ?? '',
        $_POST['applicationurl'] ?? '',
        $_POST['Salary'] ?? '',
        $_POST['job_ad_nearest_town'] ?? '',
        $_POST['Address'] ?? '',
        $_POST['Deadlines'] ?? '',
        $_POST['Required_working_experience'] ?? '',
        $_POST['Required_education_limit'] ?? '',
        $_POST['other_detail'] ?? ''
    
    ];
    $found_prohibited_word = '';
    foreach ($text_fields as $field) {
        foreach ($prohibited_words as $badword) {
            if (stripos($field, $badword) !== false) {
                $found_prohibited_word = $badword;
                break 2;
            }
        }
    }
    if ($found_prohibited_word) {
        $_SESSION['error'] = "Your ad contains prohibited content ('{$found_prohibited_word}'). Please remove it and try again.";
        header("Location: {$_SERVER['HTTP_REFERER']}");
        exit();
    } 
        $conn->begin_transaction();
        $serviceId = isset($_POST['job_ad_id']) ? validate_int($_POST['job_ad_id']) : 0;
        $job_ad_category = isset($_POST['job_ad_category']) ? validate_string($_POST['job_ad_category']) :'';
        $name = isset($_POST['name']) ? validate_string($_POST['name']) :'';    
        $Contact_No = isset($_POST['Contact_No']) ? validate_string($_POST['Contact_No']) :'';
        $vacancy_for = isset($_POST['vname']) ? validate_string($_POST['vname']) :'';
        $applicationurl = isset($_POST['applicationurl']) ? validate_string($_POST['applicationurl']) :'';
        $Salary = isset($_POST['Salary']) ? validate_string($_POST['Salary']) :'';
        $Deadlines = isset($_POST['Deadlines']) ? validate_string($_POST['Deadlines']) : '';
        $Required_working_experience = isset($_POST['Required_working_experience']) ? validate_string($_POST['Required_working_experience']) :'';
        $Required_working_experience = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $Required_working_experience); // Fix escaped new lines
        $Required_working_experience = mb_convert_encoding($Required_working_experience, "UTF-8", "auto");
        $Required_education_limit = isset($_POST['Required_education_limit']) ? validate_string($_POST['Required_education_limit']) :'';
        $Required_education_limit = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $Required_education_limit); // Fix escaped new lines
        $Required_education_limit = mb_convert_encoding($Required_education_limit, "UTF-8", "auto");
        $distric = isset($_POST['distric']) ? validate_string($_POST['distric']) :'';
        $google_map_link = isset($_POST['google_map_link']) ? validate_url($_POST['google_map_link']) :'';
        $job_ad_nearest_town = isset($_POST['job_ad_nearest_town']) ? validate_string($_POST['job_ad_nearest_town']) :'';
        $Address = isset($_POST['Address']) ? validate_string($_POST['Address']) :'';
        $status = isset($_POST['status']) ? '1' : '0';
        $phones = $_POST['phones'] ?? [];
        $display_hidden = $_POST['display_hidden'] ?? [];
        
        $valid_phones = [];
        $valid_display = [];
        
        foreach ($phones as $index => $phone) {
            $phone = trim($phone);
            if (!empty($phone)) {
                $valid_phones[] = $phone;
                
                // Get display status from hidden inputs
                $display_status = isset($display_hidden[$index]) ? $display_hidden[$index] : '1';
                $valid_display[] = $display_status;
            }
        }
        
        // Convert to comma-separated strings
        $phones_string = implode(',', $valid_phones);
        $display_string = implode(',', $valid_display);

        $other_detail = isset($_POST['other_detail']) ? validate_string($_POST['other_detail']) :'';
        $other_detail = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $other_detail);
        $other_detail = mb_convert_encoding($other_detail, "UTF-8", "auto");

        // Fetch existing images from database
        $existingImageArray = [];
        $stmtFetch = $conn->prepare("SELECT job_ad_images FROM job WHERE job_ad_id = ?");
        $stmtFetch->bind_param("i", $serviceId);
        $stmtFetch->execute();
        $result = $stmtFetch->get_result();
        if ($row = $result->fetch_assoc()) {
            $existingImageArray = !empty($row['job_ad_images']) ? explode(',', $row['job_ad_images']) : [];
        }
        $stmtFetch->close();
        
        // Handle Additional Images
        $removedImages = json_decode($_POST['removedImages'] ?? '[]', true);
        $removedImages = is_array($removedImages) ? $removedImages : [];
        
        foreach ($removedImages as $removedImg) {
            $fullPath = "../admin/" . ltrim($removedImg, '/');
            if (file_exists($fullPath)) @unlink($fullPath);
        }
        
        $remainingImages = array_diff($existingImageArray, $removedImages);
        $uploadedImages = [];
        
        if (!empty($_FILES['fileImg']['tmp_name'][0])) {
            $allowedMime = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png'];
            $uploadDir = "../admin/assets/uploads/job/add_images/";
            $watermarkPath = 'watermark.png'; 
        
            foreach ($_FILES['fileImg']['tmp_name'] as $i => $tmpPath) {
                if (!empty($tmpPath)) {
                    // Upload image
                    $path = secure_upload_update($tmpPath, $uploadDir, $allowedMime);
                   
                    // Resize image and get image data
                    $resizedImageData = resizeImage($path, 800, 75);
                    
                    // Save the resized image back to the same path
                    file_put_contents($path, $resizedImageData);
                   
                    // Add watermark after resizing
                    add_image_watermark($path, $watermarkPath);
                    $uploadedImages[] = str_replace("../admin/", "../admin/", $path);
                }
            }
        }
        
        $finalImages = array_merge($remainingImages, $uploadedImages);
        $finalImagesString = implode(',', $finalImages);


        // =====================
        // Update job table
        // =====================
        $stmt1 = $conn->prepare("UPDATE job SET 
               job_ad_category=?, name=?, job_ad_vacancy=?, price=?, job_ad_Contact_No=?, applicationurl=?, district=?, google_map=?, job_ad_nearest_town=?, job_ad_address=?,
                job_ad_deadline=?, job_ad_Required_work_experience=?, job_ad_Required_education=?, status=?, job_ad_other_detail=?, job_ad_images=? 
                WHERE job_ad_id=?");

        $stmt1->bind_param("ssssssssssssssssi", 
        $job_ad_category, $name, $vacancy_for, $Salary, $Contact_No, $applicationurl, $distric, $google_map_link, $job_ad_nearest_town, $Address, $Deadlines, $Required_working_experience,
         $Required_education_limit,
         $status, $other_detail, $finalImagesString, $serviceId
     );
        $stmt1->execute();
        $stmt1->close();

        $stmt2 = $conn->prepare("UPDATE addpublisher SET phones = ?, phone_display = ? WHERE publisher_id = ?");

        $stmt2->bind_param("ssi", $phones_string, $display_string, $publisher_id);
        $stmt2->execute();
        $stmt2->close();

        // Generate slug
        $slug = generateSlug($name, $distric);
        $slug = makeUniqueSlug($slug, $conn);

        
        $stmt3 = $conn->prepare("UPDATE allads SET slug = ? WHERE each_category_id = ? AND category_code = 'job'");
        
        $stmt3->bind_param("si", $slug, $serviceId);
        $stmt3->execute();
        $stmt3->close();


        $conn->commit();
        redirect($admin_panel_url, "Job Ad Updated Successfully.");
    }catch (Exception $e) {
    $_SESSION['error'] = $e->getMessage();

    // Save previous input values
    $_SESSION['old_input'] = $_POST;

    // Redirect back to the form page
    header("Location: " . $_SERVER['HTTP_REFERER']); // or manually to the form page
    exit();
}
}

//handle education add

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['education_ad_category']) && !isset($_POST['educationupdateService'])) {
      try {
    validate_csrf();  
    $text_fields = [
        $_POST['product_price'] ?? '',
        $_POST['subject'] ?? '',
        $_POST['education_ad_nearest_town'] ?? '',
        $_POST['name'] ?? '',
        $_POST['Address'] ?? '',
        $_POST['other_detail'] ?? ''
    
    ];
    $found_prohibited_word = '';
    foreach ($text_fields as $field) {
        foreach ($prohibited_words as $badword) {
            if (stripos($field, $badword) !== false) {
                $found_prohibited_word = $badword;
                break 2;
            }
        }
    }
    if ($found_prohibited_word) {
        $_SESSION['error'] = "Your ad contains prohibited content ('{$found_prohibited_word}'). Please remove it and try again.";
        header("Location: {$_SERVER['HTTP_REFERER']}");
        exit();
    }   
    $education_ad_category = isset($_POST['education_ad_category']) ? validate_string($_POST['education_ad_category']) : '';
    $product_price = isset($_POST['product_price']) ? validate_string($_POST['product_price']) :'';
    $addcategory = 'education';
    $subject = isset($_POST['subject']) ? validate_string($_POST['subject']) :'';
    $name = isset($_POST['name']) ? validate_string($_POST['name']) :'';
    $distric=  isset($_POST['distric']) ? validate_string($_POST['distric']) :'';
    $google_map_lat = isset($_POST['google_map_lat']) ? mysqli_real_escape_string($conn, $_POST['google_map_lat']) : NULL;
    $google_map_lng = isset($_POST['google_map_lng']) ? mysqli_real_escape_string($conn, $_POST['google_map_lng']) : NULL;
    $google_map_address = isset($_POST['google_map_address']) ? mysqli_real_escape_string($conn, $_POST['google_map_address']) : NULL;
    $google_map_place_name = isset($_POST['google_map_place_name']) ? mysqli_real_escape_string($conn, $_POST['google_map_place_name']) : NULL;
    $education_ad_nearest_town = isset($_POST['education_ad_nearest_town']) ? validate_string($_POST['education_ad_nearest_town']) :'';
    $Address = isset($_POST['Address']) ? validate_string($_POST['Address']) :'';
    $other_detail = isset($_POST['other_detail']) ? validate_string($_POST['other_detail']) :''; 
    $other_detail = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $other_detail); // Fix escaped new lines
    $other_detail = mb_convert_encoding($other_detail, "UTF-8", "auto");
    $phones = $_POST['phones'] ?? [];
        $display_hidden = $_POST['display_hidden'] ?? [];
        
        $valid_phones = [];
        $valid_display = [];
        
        foreach ($phones as $index => $phone) {
            $phone = trim($phone);
            if (!empty($phone)) {
                $valid_phones[] = $phone;
                
                // Get display status from hidden inputs
                $display_status = isset($display_hidden[$index]) ? $display_hidden[$index] : '1';
                $valid_display[] = $display_status;
            }
        }
        
        // Convert to comma-separated strings
        $phones_string = implode(',', $valid_phones);
        $display_string = implode(',', $valid_display);
    $selected_duration = isset($_POST['date_of_exp']) ? validate_string($_POST['date_of_exp']) : 'two_month';
    
    // Pricing logic
        $pricing = [
            'one_week'   => 400.00,
            'two_week'   => 600.00,
            'one_month'  => 800.00,
            'two_month'  => 1400.00,
        ];
    if (!isset($pricing[$selected_duration])) {
        throw new InvalidArgumentException("Invalid duration selected");
    }
    
    $price = $pricing[$selected_duration];
    $daysMap = ['one_week' => 7, 'two_week' => 14, 'one_month' => 30, 'two_month' => 60];
    $expirationDate = date("Y-m-d", strtotime("+" . $daysMap[$selected_duration] . " days"));

    $tempThumbDir = "../admin/assets/uploads/temp_uploads/education/thumbnail/";
    
        if (!empty($_FILES['thumbnailImage']['tmp_name'])) {
            // Create directory if it doesn't exist
            if (!file_exists($tempThumbDir)) {
                mkdir($tempThumbDir, 0755, true);
            }
        
            // Delete previous thumbnail if exists
            if (!empty($_SESSION['pending_education']['thumbnailImage'])) {
                $previousPath = $_SESSION['pending_education']['thumbnailImage'];
                $fullPath = __DIR__ . '/' . $previousPath;
                if (file_exists($fullPath)) {
                    unlink($fullPath);
                }
            }
        
            // Validate file size
            if ($_FILES['thumbnailImage']['size'] > 2 * 1024 * 1024) {
                throw new Exception('Thumbnail image must be less than 2MB.');
            }
        
            // Upload new image
            $thumbnailImage = secure_upload(
                $_FILES['thumbnailImage']['tmp_name'],
                $tempThumbDir,
                [
                    'jpg' => 'image/jpeg',
                    'png' => 'image/png',
                    'jpeg' => 'image/jpeg'
                ]
            );
        $violation = checkImageForProhibitedContent($thumbnailImage);
        if ($violation) {
          unlink($thumbnailImage);
          throw new Exception("Thumbnail image contains prohibited content: {$violation}");
        }
        $_SESSION['pending_education']['thumbnailImage'] = str_replace('../', '', $thumbnailImage);
        }
        // Process additional images
        $imagePaths = [];
        $hashes = [];
        
        $tempImagesDir = "../admin/assets/uploads/temp_uploads/education/add_images/";
        
        // Process removed images
        $removedImages = $_POST['removed_images'] ?? [];
        $removedImages = array_unique($removedImages);
        $removedHashes = [];
        
        foreach ($removedImages as $removedPath) {
            if (file_exists($removedPath)) {
                $removedHashes[] = md5_file($removedPath);
                unlink($removedPath);
            }
        }
        
        // Include remaining existing images (not removed)
        $existingImages = $_POST['existing_images'] ?? [];
        $existingImages = array_unique($existingImages);
        
        foreach ($existingImages as $path) {
            if (file_exists($path)) {
                $hash = md5_file($path);
                if (!in_array($hash, $removedHashes) && !in_array($hash, $hashes)) {
                    $imagePaths[] = $path;
                    $hashes[] = $hash;
                }
            }
        }
        
        // Handle new uploads (NO size/type/count checks on PHP)
        if (!empty($_FILES['images']['tmp_name'][0])) {
        
            foreach ($_FILES['images']['tmp_name'] as $key => $tmpName) {
        
                if ($_FILES['images']['error'][$key] === UPLOAD_ERR_OK) {
        
                    $hash = md5_file($tmpName);
        
                    // Skip duplicates
                    if (in_array($hash, $hashes)) {
                        continue;
                    }
        
                    // Upload (JS already checks type & size)
                    $uploadedPath = secure_upload(
                        $tmpName,
                        $tempImagesDir
                    );
        
                    if ($uploadedPath) {
        
                        // Resize uploaded image
                        $resizedImageData = resizeImage($uploadedPath);
        
                        if ($resizedImageData !== false) {
                            file_put_contents($uploadedPath, $resizedImageData);
                        }
        
                        $imagePaths[] = $uploadedPath;
                        $hashes[] = $hash;
                    }
                }
            }
        }
        
        // Final clean list
        $imagePaths = array_values(array_unique($imagePaths));

    $_SESSION['pending_education'] = [
        'education_ad_category' => $education_ad_category,
        'subject' => $subject,
        'name' => $name,
        'education_ad_nearest_town' => $education_ad_nearest_town,
        'Address' => $Address,
        'distric' => $distric,
        'google_map_lat' => $google_map_lat,
        'google_map_lng' => $google_map_lng,
        'google_map_address' => $google_map_address,
        'google_map_place_name' => $google_map_place_name,
        'other_detail' => $other_detail,
        'price' => $price,
        'phones' => $phones_string,          
        'phone_display' => $display_string, 
        'product_price' => $product_price,
        'expirationDate' => $expirationDate,
        'publisher_id' => $publisher_id,
        'thumbnailImage' => $thumbnailImage ?? ($_SESSION['pending_education']['thumbnailImage'] ?? null),
        'images' => $imagePaths,
        'subaddcategory' => 'Education Advertisement',
    ];
    
    // Count the number of ads published by this publisher
    $query = "SELECT COUNT(*) as total FROM education WHERE publisher_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $publisher_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $adcount = $row['total'];
    
    // Decide whether to redirect to payment or success page
    if ($adcount >= 10) {
        header("Location: payment.php?addcategory=" . urlencode($addcategory));
    } else {
        header("Location: education_payment_success.php?status=success");
    }
    exit();


    $processingId = 'proc_' . uniqid() . '_' . time();
    
    // Store processing info
    $_SESSION['processing'][$processingId] = [
        'status' => 'processing',
        'adcount' => $adcount,
        'redirect_to' => ($adcount >= 10) ? 'payment.php' : 'education_payment_success.php',
        'addcategory' => $addcategory,
        'created_at' => time(),
        'expires_at' => time() + 300 // 5 minutes
    ];
    
    // Determine redirect URL
    $redirectUrl = ($adcount >= 10) 
        ? "payment.php?addcategory=" . urlencode($addcategory) . "&processing_id=" . $processingId
        : "education_payment_success.php?status=success&processing_id=" . $processingId;
    
    // For AJAX requests, return JSON
    if ($isAjax) {
        header('Content-Type: application/json');
        echo json_encode([
            'status' => 'success',
            'message' => 'Ad submitted successfully',
            'redirect' => $redirectUrl,
            'processing_id' => $processingId,
            'requires_payment' => ($adcount >= 10)
        ]);
        exit();
    } else {
        // Traditional form submission
        header("Location: " . $redirectUrl);
        exit();
    }

    } catch (Exception $e) {
    $_SESSION['error'] = $e->getMessage();

    // Save previous input values
    $_SESSION['old_input'] = $_POST;

    // Redirect back to the form page
    header("Location: " . $_SERVER['HTTP_REFERER']); // or manually to the form page
    exit();
}
}
    
    /**
    * Handle education update
    */

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['educationupdateService'])) {
    try {
    $text_fields = [
        $_POST['product_price'] ?? '',
        $_POST['subject'] ?? '',
        $_POST['education_ad_nearest_town'] ?? '',
        $_POST['Address'] ?? '',
        $_POST['other_detail'] ?? ''
    
    ];
    $found_prohibited_word = '';
    foreach ($text_fields as $field) {
        foreach ($prohibited_words as $badword) {
            if (stripos($field, $badword) !== false) {
                $found_prohibited_word = $badword;
                break 2;
            }
        }
    }
    if ($found_prohibited_word) {
        $_SESSION['error'] = "Your ad contains prohibited content ('{$found_prohibited_word}'). Please remove it and try again.";
        header("Location: {$_SERVER['HTTP_REFERER']}");
        exit();
    }  
        $conn->begin_transaction();
        $serviceId = isset($_POST['education_ad_id']) ? validate_int($_POST['education_ad_id']): 0;
        $education_ad_category = isset($_POST['education_ad_category']) ? validate_string($_POST['education_ad_category']):'';
        $product_price = isset($_POST['product_price']) ? validate_string($_POST['product_price']):'';
        $subject = isset($_POST['subject']) ? validate_string($_POST['subject']):'';
        $name = isset($_POST['name']) ? validate_string($_POST['name']):'';
        $distric = isset($_POST['distric']) ? validate_string($_POST['distric']):'';
        $google_map_lat = isset($_POST['google_map_lat']) ? mysqli_real_escape_string($conn, $_POST['google_map_lat']) : NULL;
        $google_map_lng = isset($_POST['google_map_lng']) ? mysqli_real_escape_string($conn, $_POST['google_map_lng']) : NULL;
        $google_map_address = isset($_POST['google_map_address']) ? mysqli_real_escape_string($conn, $_POST['google_map_address']) : NULL;
        $google_map_place_name = isset($_POST['google_map_place_name']) ? mysqli_real_escape_string($conn, $_POST['google_map_place_name']) : NULL;
        $education_ad_nearest_town = isset($_POST['education_ad_nearest_town']) ? validate_string($_POST['education_ad_nearest_town']):'';
        $Address = isset($_POST['Address']) ? validate_string($_POST['Address']):'';
        $status = isset($_POST['status']) ? '1' : '0';
        $phones = $_POST['phones'] ?? [];
        $display_hidden = $_POST['display_hidden'] ?? [];
        
        $valid_phones = [];
        $valid_display = [];
        
        foreach ($phones as $index => $phone) {
            $phone = trim($phone);
            if (!empty($phone)) {
                $valid_phones[] = $phone;
                
                // Get display status from hidden inputs
                $display_status = isset($display_hidden[$index]) ? $display_hidden[$index] : '1';
                $valid_display[] = $display_status;
            }
        }
        
        // Convert to comma-separated strings
        $phones_string = implode(',', $valid_phones);
        $display_string = implode(',', $valid_display);

        $other_detail =  isset($_POST['other_detail']) ? validate_string($_POST['other_detail']):'';
        $other_detail = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $other_detail);
        $other_detail = mb_convert_encoding($other_detail, "UTF-8", "auto");

        // Fetch existing images from database
        $existingImageArray = [];
        $stmtFetch = $conn->prepare("SELECT education_ad_images FROM education WHERE education_ad_id = ?");
        $stmtFetch->bind_param("i", $serviceId);
        $stmtFetch->execute();
        $result = $stmtFetch->get_result();
        if ($row = $result->fetch_assoc()) {
            $existingImageArray = !empty($row['education_ad_images']) ? explode(',', $row['education_ad_images']) : [];
        }
        $stmtFetch->close();
        
        // Handle Additional Images
        $removedImages = json_decode($_POST['removedImages'] ?? '[]', true);
        $removedImages = is_array($removedImages) ? $removedImages : [];
        
        foreach ($removedImages as $removedImg) {
            $fullPath = "../admin/" . ltrim($removedImg, '/');
            if (file_exists($fullPath)) @unlink($fullPath);
        }
        
        $remainingImages = array_diff($existingImageArray, $removedImages);
        $uploadedImages = [];
        
        if (!empty($_FILES['fileImg']['tmp_name'][0])) {
            $allowedMime = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png'];
            $uploadDir = "../admin/assets/uploads/education/add_images/";
            $watermarkPath = 'watermark.png'; 
        
            foreach ($_FILES['fileImg']['tmp_name'] as $i => $tmpPath) {
                if (!empty($tmpPath)) {
                    // Upload image
                    $path = secure_upload_update($tmpPath, $uploadDir, $allowedMime);
                   
                    // Resize image and get image data
                    $resizedImageData = resizeImage($path, 800, 75);
                    
                    // Save the resized image back to the same path
                    file_put_contents($path, $resizedImageData);
                   
                    // Add watermark after resizing
                    add_image_watermark($path, $watermarkPath);
                    $uploadedImages[] = str_replace("../admin/", "../admin/", $path);
                }
            }
        }
        
        $finalImages = array_merge($remainingImages, $uploadedImages);
        $finalImagesString = implode(',', $finalImages);

        // =====================
        // Update education table
        // =====================
        $stmt1 = $conn->prepare("UPDATE education SET 
           education_ad_category=?, name=?, education_ad_subject=?, price=?, district=?, google_map_lat=?, google_map_lng=?, google_map_address=?, google_map_place_name=?, education_ad_nearest_town=?, education_ad_address=?,
            status=?, education_ad_other_detail=?, education_ad_thumnail_image=?, education_ad_images=? 
            WHERE education_ad_id=?");

        $stmt1->bind_param("sssssssssssssssi", 
           $education_ad_category, $name, $subject, $product_price, $distric, $google_map_lat, $google_map_lng, $google_map_address, $google_map_place_name, $education_ad_nearest_town, $Address, 
           $status, $other_detail, $finalthumbnailImage, $finalImagesString, $serviceId
        );
        $stmt1->execute();
        $stmt1->close();

        $stmt2 = $conn->prepare("UPDATE addpublisher SET phones = ?, phone_display = ? WHERE publisher_id = ?");

        $stmt2->bind_param("ssi", $phones_string, $display_string, $publisher_id);
        $stmt2->execute();
        $stmt2->close();

        // Generate slug
        $slug = generateSlug($name, $distric);
        $slug = makeUniqueSlug($slug, $conn);

        
        $stmt3 = $conn->prepare("UPDATE allads SET slug = ? WHERE each_category_id = ? AND category_code = 'education'");
        
        $stmt3->bind_param("si", $slug, $serviceId);
        $stmt3->execute();
        $stmt3->close();

        $conn->commit();
        redirect($admin_panel_url, "Education Ad Updated Successfully.");
    } catch (Exception $e) {
    $_SESSION['error'] = $e->getMessage();

    // Save previous input values
    $_SESSION['old_input'] = $_POST;

    // Redirect back to the form page
    header("Location: " . $_SERVER['HTTP_REFERER']); // or manually to the form page
    exit();
}
}

//handle agriculture
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['agriculture_ad_category']) && !isset($_POST['agricultureupdateagriculture'])) {
    try {
    validate_csrf();    
        $text_fields = [
        $_POST['product_price'] ?? '',
        $_POST['agriculture_ad_brand'] ?? '',
        $_POST['agriculture_ad_nearest_town'] ?? '',
        $_POST['Address'] ?? '',
        $_POST['other_detail'] ?? ''
    
    ];
    $found_prohibited_word = '';
    foreach ($text_fields as $field) {
        foreach ($prohibited_words as $badword) {
            if (stripos($field, $badword) !== false) {
                $found_prohibited_word = $badword;
                break 2;
            }
        }
    }
    if ($found_prohibited_word) {
        $_SESSION['error'] = "Your ad contains prohibited content ('{$found_prohibited_word}'). Please remove it and try again.";
        header("Location: {$_SERVER['HTTP_REFERER']}");
        exit();
    }  
    $agriculture_ad_categories = isset($_POST['agriculture_ad_categories']) ? validate_string($_POST['agriculture_ad_categories']) : '';
    $name =  isset($_POST['name']) ? validate_string($_POST['name']) :'';
    $product_price =  isset($_POST['product_price']) ? validate_string($_POST['product_price']) :'';
    $agriculture_ad_brand =  isset($_POST['agriculture_ad_brand']) ? validate_string($_POST['agriculture_ad_brand']) :'';
    $addcategory = 'agriculture';
    $distric= isset($_POST['distric']) ? validate_string($_POST['distric']) :'';
    $google_map_lat = isset($_POST['google_map_lat']) ? mysqli_real_escape_string($conn, $_POST['google_map_lat']) : NULL;
    $google_map_lng = isset($_POST['google_map_lng']) ? mysqli_real_escape_string($conn, $_POST['google_map_lng']) : NULL;
    $google_map_address = isset($_POST['google_map_address']) ? mysqli_real_escape_string($conn, $_POST['google_map_address']) : NULL;
    $google_map_place_name = isset($_POST['google_map_place_name']) ? mysqli_real_escape_string($conn, $_POST['google_map_place_name']) : NULL;
    $agriculture_ad_nearest_town =  isset($_POST['agriculture_ad_nearest_town']) ? validate_string($_POST['agriculture_ad_nearest_town']) :'';
    $Address =  isset($_POST['Address']) ? validate_string($_POST['Address']) :'';
    $other_detail =  isset($_POST['other_detail']) ? validate_string($_POST['other_detail']) :''; 
    $other_detail = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $other_detail); 
    $other_detail = mb_convert_encoding($other_detail, "UTF-8", "auto");    
    $phones = $_POST['phones'] ?? [];
        $display_hidden = $_POST['display_hidden'] ?? [];
        
        $valid_phones = [];
        $valid_display = [];
        
        foreach ($phones as $index => $phone) {
            $phone = trim($phone);
            if (!empty($phone)) {
                $valid_phones[] = $phone;
                
                // Get display status from hidden inputs
                $display_status = isset($display_hidden[$index]) ? $display_hidden[$index] : '1';
                $valid_display[] = $display_status;
            }
        }
        
        // Convert to comma-separated strings
        $phones_string = implode(',', $valid_phones);
        $display_string = implode(',', $valid_display);
    $selected_duration = isset($_POST['date_of_exp']) ? validate_string($_POST['date_of_exp']) : 'two_month';
    
    // Pricing logic
        $pricing = [
            'one_week'   => 400.00,
            'two_week'   => 600.00,
            'one_month'  => 800.00,
            'two_month'  => 1400.00,
        ];
          if (!isset($pricing[$selected_duration])) {
            throw new InvalidArgumentException("Invalid duration selected");
        }
        
        $price = $pricing[$selected_duration];
        $daysMap = ['one_week' => 7, 'two_week' => 14, 'one_month' => 30, 'two_month' => 60];
        $expirationDate = date("Y-m-d", strtotime("+" . $daysMap[$selected_duration] . " days"));

$tempThumbDir = "../admin/assets/uploads/temp_uploads/agriculture/thumbnail/";
    
        if (!empty($_FILES['thumbnailImage']['tmp_name'])) {
            // Create directory if it doesn't exist
            if (!file_exists($tempThumbDir)) {
                mkdir($tempThumbDir, 0755, true);
            }
        
            // Delete previous thumbnail if exists
            if (!empty($_SESSION['pending_agriculture']['thumbnailImage'])) {
                $previousPath = $_SESSION['pending_agriculture']['thumbnailImage'];
                $fullPath = __DIR__ . '/' . $previousPath;
                if (file_exists($fullPath)) {
                    unlink($fullPath);
                }
            }
        
            // Validate file size
            if ($_FILES['thumbnailImage']['size'] > 2 * 1024 * 1024) {
                throw new Exception('Thumbnail image must be less than 2MB.');
            }
        
            // Upload new image
            $thumbnailImage = secure_upload(
                $_FILES['thumbnailImage']['tmp_name'],
                $tempThumbDir,
                [
                    'jpg' => 'image/jpeg',
                    'png' => 'image/png',
                    'jpeg' => 'image/jpeg'
                ]
            );
        $violation = checkImageForProhibitedContent($thumbnailImage);
        if ($violation) {
          unlink($thumbnailImage);
          throw new Exception("Thumbnail image contains prohibited content: {$violation}");
        }
        $_SESSION['pending_agriculture']['thumbnailImage'] = str_replace('../', '', $thumbnailImage);
        }

        // Process additional images
        $imagePaths = [];
        $hashes = [];
        
        $tempImagesDir = "../admin/assets/uploads/temp_uploads/agriculture/add_images/";
        
        // Process removed images
        $removedImages = $_POST['removed_images'] ?? [];
        $removedImages = array_unique($removedImages);
        $removedHashes = [];
        
        foreach ($removedImages as $removedPath) {
            if (file_exists($removedPath)) {
                $removedHashes[] = md5_file($removedPath);
                unlink($removedPath);
            }
        }
        
        // Include remaining existing images (not removed)
        $existingImages = $_POST['existing_images'] ?? [];
        $existingImages = array_unique($existingImages);
        
        foreach ($existingImages as $path) {
            if (file_exists($path)) {
                $hash = md5_file($path);
                if (!in_array($hash, $removedHashes) && !in_array($hash, $hashes)) {
                    $imagePaths[] = $path;
                    $hashes[] = $hash;
                }
            }
        }
        
        // Handle new uploads (NO size/type/count checks on PHP)
        if (!empty($_FILES['images']['tmp_name'][0])) {
        
            foreach ($_FILES['images']['tmp_name'] as $key => $tmpName) {
        
                if ($_FILES['images']['error'][$key] === UPLOAD_ERR_OK) {
        
                    $hash = md5_file($tmpName);
        
                    // Skip duplicates
                    if (in_array($hash, $hashes)) {
                        continue;
                    }
        
                    // Upload (JS already checks type & size)
                    $uploadedPath = secure_upload(
                        $tmpName,
                        $tempImagesDir
                    );
        
                    if ($uploadedPath) {
        
                        // Resize uploaded image
                        $resizedImageData = resizeImage($uploadedPath);
        
                        if ($resizedImageData !== false) {
                            file_put_contents($uploadedPath, $resizedImageData);
                        }
        
                        $imagePaths[] = $uploadedPath;
                        $hashes[] = $hash;
                    }
                }
            }
        }
        
        // Final clean list
        $imagePaths = array_values(array_unique($imagePaths));
    
    $_SESSION['pending_agriculture'] = [
        'agriculture_ad_categories' => $agriculture_ad_categories,
        'name' => $name,
        'agriculture_ad_brand' => $agriculture_ad_brand,
        'agriculture_ad_nearest_town' => $agriculture_ad_nearest_town,
        'Address' => $Address,
        'distric' => $distric,
        'google_map_lat' => $google_map_lat,
        'google_map_lng' => $google_map_lng,
        'google_map_address' => $google_map_address,
        'google_map_place_name' => $google_map_place_name,
        'other_detail' => $other_detail,
        'price' => $price,
        'phones' => $phones_string,          
        'phone_display' => $display_string, 
        'product_price' => $product_price,        
        'expirationDate' => $expirationDate,
        'publisher_id' => $publisher_id,
        'thumbnailImage' => $thumbnailImage ?? ($_SESSION['pending_agriculture']['thumbnailImage'] ?? null),
        'images' => $imagePaths,
        'subaddcategory' => 'Agriculture Advertisement',
    ];
    
    // Count the number of ads published by this publisher
    $query = "SELECT COUNT(*) as total FROM agriculture WHERE publisher_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $publisher_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $adcount = $row['total'];
    
    // Decide whether to redirect to payment or success page
    if ($adcount >= 10) {
        header("Location: payment.php?addcategory=" . urlencode($addcategory));
    } else {
        header("Location: agriculture_payment_success.php?status=success");
    }
    exit();


    $processingId = 'proc_' . uniqid() . '_' . time();
    
    // Store processing info
    $_SESSION['processing'][$processingId] = [
        'status' => 'processing',
        'adcount' => $adcount,
        'redirect_to' => ($adcount >= 10) ? 'payment.php' : 'agriculture_payment_success.php',
        'addcategory' => $addcategory,
        'created_at' => time(),
        'expires_at' => time() + 300 // 5 minutes
    ];
    
    // Determine redirect URL
    $redirectUrl = ($adcount >= 10) 
        ? "payment.php?addcategory=" . urlencode($addcategory) . "&processing_id=" . $processingId
        : "agriculture_payment_success.php?status=success&processing_id=" . $processingId;
    
    // For AJAX requests, return JSON
    if ($isAjax) {
        header('Content-Type: application/json');
        echo json_encode([
            'status' => 'success',
            'message' => 'Ad submitted successfully',
            'redirect' => $redirectUrl,
            'processing_id' => $processingId,
            'requires_payment' => ($adcount >= 10)
        ]);
        exit();
    } else {
        // Traditional form submission
        header("Location: " . $redirectUrl);
        exit();
    }

    } catch (Exception $e) {
    $_SESSION['error'] = $e->getMessage();

    // Save previous input values
    $_SESSION['old_input'] = $_POST;

    // Redirect back to the form page
    header("Location: " . $_SERVER['HTTP_REFERER']); // or manually to the form page
    exit();
}
}
    
    /**
    * Handle agriculture update
    */
    
    
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['agricultureupdateagriculture'])) {
    try {
          $text_fields = [
        $_POST['product_price'] ?? '',
        $_POST['agriculture_ad_brand'] ?? '',
        $_POST['agriculture_ad_nearest_town'] ?? '',
        $_POST['Address'] ?? '',
        $_POST['other_detail'] ?? ''
    
    ];
    $found_prohibited_word = '';
    foreach ($text_fields as $field) {
        foreach ($prohibited_words as $badword) {
            if (stripos($field, $badword) !== false) {
                $found_prohibited_word = $badword;
                break 2;
            }
        }
    }
    if ($found_prohibited_word) {
        $_SESSION['error'] = "Your ad contains prohibited content ('{$found_prohibited_word}'). Please remove it and try again.";
        header("Location: {$_SERVER['HTTP_REFERER']}");
        exit();
    }  
        $conn->begin_transaction();
        $serviceId =  isset($_POST['agriculture_ad_id']) ? validate_int($_POST['agriculture_ad_id']) : 0;
        $agriculture_ad_category =  isset($_POST['agriculture_ad_category']) ? validate_string($_POST['agriculture_ad_category']) :'';
        $product_price =  isset($_POST['product_price']) ? validate_string($_POST['product_price']) :'';
        $name =  isset($_POST['name']) ? validate_string($_POST['name']) :'';
        $agriculture_ad_brand =  isset($_POST['agriculture_ad_brand']) ? validate_string($_POST['agriculture_ad_brand']) :'';
        $distric =  isset($_POST['distric']) ? validate_string($_POST['distric']) :'';
        $google_map_lat = isset($_POST['google_map_lat']) ? mysqli_real_escape_string($conn, $_POST['google_map_lat']) : NULL;
        $google_map_lng = isset($_POST['google_map_lng']) ? mysqli_real_escape_string($conn, $_POST['google_map_lng']) : NULL;
        $google_map_address = isset($_POST['google_map_address']) ? mysqli_real_escape_string($conn, $_POST['google_map_address']) : NULL;
        $google_map_place_name = isset($_POST['google_map_place_name']) ? mysqli_real_escape_string($conn, $_POST['google_map_place_name']) : NULL;        
        $agriculture_ad_nearest_town =  isset($_POST['agriculture_ad_nearest_town']) ? validate_string($_POST['agriculture_ad_nearest_town']) :'';
        $Address =  isset($_POST['Address']) ? validate_string($_POST['Address']) :'';
        $status = isset($_POST['status']) ? '1' : '0';
        $phones = $_POST['phones'] ?? [];
        $display_hidden = $_POST['display_hidden'] ?? [];
        
        $valid_phones = [];
        $valid_display = [];
        
        foreach ($phones as $index => $phone) {
            $phone = trim($phone);
            if (!empty($phone)) {
                $valid_phones[] = $phone;
                
                // Get display status from hidden inputs
                $display_status = isset($display_hidden[$index]) ? $display_hidden[$index] : '1';
                $valid_display[] = $display_status;
            }
        }
        
        // Convert to comma-separated strings
        $phones_string = implode(',', $valid_phones);
        $display_string = implode(',', $valid_display);

        $other_detail = isset($_POST['other_detail']) ? validate_string($_POST['other_detail']) :'';
        $other_detail = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $other_detail);
        $other_detail = mb_convert_encoding($other_detail, "UTF-8", "auto");

        // Fetch existing images from database
        $existingImageArray = [];
        $stmtFetch = $conn->prepare("SELECT agriculture_ad_images FROM agriculture WHERE agriculture_ad_id = ?");
        $stmtFetch->bind_param("i", $serviceId);
        $stmtFetch->execute();
        $result = $stmtFetch->get_result();
        if ($row = $result->fetch_assoc()) {
            $existingImageArray = !empty($row['agriculture_ad_images']) ? explode(',', $row['agriculture_ad_images']) : [];
        }
        $stmtFetch->close();
        
        // Handle Additional Images
        $removedImages = json_decode($_POST['removedImages'] ?? '[]', true);
        $removedImages = is_array($removedImages) ? $removedImages : [];
        
        foreach ($removedImages as $removedImg) {
            $fullPath = "../admin/" . ltrim($removedImg, '/');
            if (file_exists($fullPath)) @unlink($fullPath);
        }
        
        $remainingImages = array_diff($existingImageArray, $removedImages);
        $uploadedImages = [];
        
        if (!empty($_FILES['fileImg']['tmp_name'][0])) {
            $allowedMime = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png'];
            $uploadDir = "../admin/assets/uploads/agriculture/add_images/";
            $watermarkPath = 'watermark.png'; 
        
            foreach ($_FILES['fileImg']['tmp_name'] as $i => $tmpPath) {
                if (!empty($tmpPath)) {
                    // Upload image
                    $path = secure_upload_update($tmpPath, $uploadDir, $allowedMime);
                   
                    // Resize image and get image data
                    $resizedImageData = resizeImage($path, 800, 75);
                    
                    // Save the resized image back to the same path
                    file_put_contents($path, $resizedImageData);
                   
                    // Add watermark after resizing
                    add_image_watermark($path, $watermarkPath);
                    $uploadedImages[] = str_replace("../admin/", "../admin/", $path);
                }
            }
        }
        
        $finalImages = array_merge($remainingImages, $uploadedImages);
        $finalImagesString = implode(',', $finalImages);
        // =====================
        // Update agriculture table
        // =====================
        $stmt1 = $conn->prepare("UPDATE agriculture SET 
           agriculture_ad_category=?, name=?, price=?, district=?, google_map_lat=?, google_map_lng=?, google_map_address=?, google_map_place_name=?, agriculture_ad_brand=?, agriculture_ad_nearest_town=?, agriculture_ad_address=?,
            status=?, agriculture_ad_other_detail=?, agriculture_ad_thumnail_image=?, agriculture_ad_images=? 
            WHERE agriculture_ad_id=?");

        $stmt1->bind_param("sssssssssssssssi", 
           $agriculture_ad_category, $name, $product_price, $distric, $google_map_lat, $google_map_lng, $google_map_address, $google_map_place_name, $agriculture_ad_brand, $agriculture_ad_nearest_town, $Address, 
           $status, $other_detail, $finalthumbnailImage, $finalImagesString, $serviceId
        );
        $stmt1->execute();
        $stmt1->close();

        $stmt2 = $conn->prepare("UPDATE addpublisher SET phones = ?, phone_display = ? WHERE publisher_id = ?");

        $stmt2->bind_param("ssi", $phones_string, $display_string, $publisher_id);
        $stmt2->execute();
        $stmt2->close();

        // Generate slug
        $slug = generateSlug($name, $distric);
        $slug = makeUniqueSlug($slug, $conn);

        
        $stmt3 = $conn->prepare("UPDATE allads SET slug = ? WHERE each_category_id = ? AND category_code = 'agriculture'");
        
        $stmt3->bind_param("si", $slug, $serviceId);
        $stmt3->execute();
        $stmt3->close();

        $conn->commit();
        redirect($admin_panel_url, "Agriculture Ad Updated Successfully.");
    } catch (Exception $e) {
    $_SESSION['error'] = $e->getMessage();

    // Save previous input values
    $_SESSION['old_input'] = $_POST;

    // Redirect back to the form page
    header("Location: " . $_SERVER['HTTP_REFERER']); // or manually to the form page
    exit();
}
}


    //handle other
if ($_SERVER["REQUEST_METHOD"] === "POST" && !isset($_POST['otherupdateother'])) {
    try {
    validate_csrf();    
    $text_fields = [
        $_POST['name'] ?? '',
        $_POST['product_price'] ?? '',
        $_POST['other_ad_nearest_town'] ?? '',
        $_POST['Address'] ?? '',
        $_POST['other_detail'] ?? ''
    
    ];
    $found_prohibited_word = '';
    foreach ($text_fields as $field) {
        foreach ($prohibited_words as $badword) {
            if (stripos($field, $badword) !== false) {
                $found_prohibited_word = $badword;
                break 2;
            }
        }
    }
    if ($found_prohibited_word) {
        $_SESSION['error'] = "Your ad contains prohibited content ('{$found_prohibited_word}'). Please remove it and try again.";
        header("Location: {$_SERVER['HTTP_REFERER']}");
        exit();
    }  
    $name = isset($_POST['name']) ? validate_string($_POST['name']) :'';
    $product_price = isset($_POST['product_price']) ? validate_string($_POST['product_price']) :'';
    $addcategory = 'other';
    $distric= isset($_POST['distric']) ? validate_string($_POST['distric']) :'';
    $google_map_lat = isset($_POST['google_map_lat']) ? mysqli_real_escape_string($conn, $_POST['google_map_lat']) : NULL;
    $google_map_lng = isset($_POST['google_map_lng']) ? mysqli_real_escape_string($conn, $_POST['google_map_lng']) : NULL;
    $google_map_address = isset($_POST['google_map_address']) ? mysqli_real_escape_string($conn, $_POST['google_map_address']) : NULL;
    $google_map_place_name = isset($_POST['google_map_place_name']) ? mysqli_real_escape_string($conn, $_POST['google_map_place_name']) : NULL;        
    $other_ad_nearest_town = isset($_POST['other_ad_nearest_town']) ? validate_string($_POST['other_ad_nearest_town']) :'';
    $Address = isset($_POST['Address']) ? validate_string($_POST['Address']) :'';
    $other_detail = isset($_POST['other_detail']) ? validate_string($_POST['other_detail']) :''; 
    $other_detail = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $other_detail); // Fix escaped new lines
    $other_detail = mb_convert_encoding($other_detail, "UTF-8", "auto");   
    $phones = $_POST['phones'] ?? [];
        $display_hidden = $_POST['display_hidden'] ?? [];
        
        $valid_phones = [];
        $valid_display = [];
        
        foreach ($phones as $index => $phone) {
            $phone = trim($phone);
            if (!empty($phone)) {
                $valid_phones[] = $phone;
                
                // Get display status from hidden inputs
                $display_status = isset($display_hidden[$index]) ? $display_hidden[$index] : '1';
                $valid_display[] = $display_status;
            }
        }
        
        // Convert to comma-separated strings
        $phones_string = implode(',', $valid_phones);
        $display_string = implode(',', $valid_display); 
    $selected_duration = isset($_POST['date_of_exp']) ? validate_string($_POST['date_of_exp']) : 'two_month';
    
    // Pricing logic
        $pricing = [
            'one_week'   => 400.00,
            'two_week'   => 600.00,
            'one_month'  => 800.00,
            'two_month'  => 1400.00,
        ];
           if (!isset($pricing[$selected_duration])) {
            throw new InvalidArgumentException("Invalid duration selected");
        }
        
        $price = $pricing[$selected_duration];
        $daysMap = ['one_week' => 7, 'two_week' => 14, 'one_month' => 30, 'two_month' => 60];
        $expirationDate = date("Y-m-d", strtotime("+" . $daysMap[$selected_duration] . " days"));

    
 $tempThumbDir = "../admin/assets/uploads/temp_uploads/other/thumbnail/";
    
if (!empty($_FILES['thumbnailImage']['tmp_name'])) {
    // Create directory if it doesn't exist
    if (!file_exists($tempThumbDir)) {
        mkdir($tempThumbDir, 0755, true);
    }

    // Delete previous thumbnail if exists
    if (!empty($_SESSION['pending_other']['thumbnailImage'])) {
        $previousPath = $_SESSION['pending_other']['thumbnailImage'];
        $fullPath = __DIR__ . '/' . $previousPath;
        if (file_exists($fullPath)) {
            unlink($fullPath);
        }
    }

    $maxSize = 2 * 1024 * 1024; // 2MB
    $tmpFilePath = $_FILES['thumbnailImage']['tmp_name'];
    $fileSize = $_FILES['thumbnailImage']['size'];
    
    // If file is over 2MB, compress it automatically
    if ($fileSize > $maxSize) {
        $tmpFilePath = compressImage($tmpFilePath, $maxSize);
        
        if (!$tmpFilePath) {
            throw new Exception('Failed to compress thumbnail image. Please try a smaller image.');
        }
    }

    // Upload the image (original or compressed)
    $thumbnailImage = secure_upload(
        $tmpFilePath,
        $tempThumbDir,
        [
            'jpg' => 'image/jpeg',
            'png' => 'image/png',
            'jpeg' => 'image/jpeg'
        ]
    );
    
    $violation = checkImageForProhibitedContent($thumbnailImage);
    if ($violation) {
        unlink($thumbnailImage);
        throw new Exception("Thumbnail image contains prohibited content: {$violation}");
    }
    
    $_SESSION['pending_other']['thumbnailImage'] = str_replace('../', '', $thumbnailImage);
}

/**
 * Compress image to target file size
 * @param string $sourcePath - Path to original image
 * @param int $maxSize - Maximum file size in bytes
 * @return string|false - Path to compressed image or false on failure
 */
function compressImage($sourcePath, $maxSize) {
    // Get image info
    $imageInfo = @getimagesize($sourcePath);
    if (!$imageInfo) {
        return false;
    }
    
    $mimeType = $imageInfo['mime'];
    $width = $imageInfo[0];
    $height = $imageInfo[1];
    
    // Create image resource based on type
    switch ($mimeType) {
        case 'image/jpeg':
        case 'image/jpg':
            $sourceImage = @imagecreatefromjpeg($sourcePath);
            break;
        case 'image/png':
            $sourceImage = @imagecreatefrompng($sourcePath);
            break;
        case 'image/gif':
            $sourceImage = @imagecreatefromgif($sourcePath);
            break;
        default:
            return false;
    }
    
    if (!$sourceImage) {
        return false;
    }
    
    // Start with quality 90 and reduce until size is acceptable
    $quality = 90;
    $tempPath = sys_get_temp_dir() . '/' . uniqid('compressed_thumb_') . '.jpg';
    $attempt = 0;
    $maxAttempts = 20;
    
    do {
        // Create compressed version
        imagejpeg($sourceImage, $tempPath, $quality);
        
        $currentSize = filesize($tempPath);
        
        // If size is acceptable, break
        if ($currentSize <= $maxSize) {
            break;
        }
        
        // Reduce quality for next iteration
        $quality -= 5;
        $attempt++;
        
        // If quality too low, try resizing dimensions
        if ($quality < 50 && $attempt < $maxAttempts) {
            // Calculate new dimensions (reduce by 15%)
            $newWidth = (int)($width * 0.85);
            $newHeight = (int)($height * 0.85);
            
            // Don't go below minimum dimensions
            if ($newWidth < 400 || $newHeight < 300) {
                break;
            }
            
            // Create resized image
            $resizedImage = imagecreatetruecolor($newWidth, $newHeight);
            
            // Preserve transparency for PNG
            imagealphablending($resizedImage, false);
            imagesavealpha($resizedImage, true);
            
            // High quality resampling
            imagecopyresampled(
                $resizedImage, $sourceImage,
                0, 0, 0, 0,
                $newWidth, $newHeight,
                $width, $height
            );
            
            // Replace source with resized
            imagedestroy($sourceImage);
            $sourceImage = $resizedImage;
            $width = $newWidth;
            $height = $newHeight;
            
            // Reset quality after resizing
            $quality = 85;
        }
        
        // Safety check to prevent infinite loop
        if ($attempt >= $maxAttempts) {
            break;
        }
        
    } while ($currentSize > $maxSize && $quality >= 40);
    
    // Clean up
    imagedestroy($sourceImage);
    
    // Check final size
    $finalSize = filesize($tempPath);
    if ($finalSize > $maxSize) {
        @unlink($tempPath);
        return false;
    }
    
    return $tempPath;
}
        // Process additional images
        $imagePaths = [];
        $hashes = [];
        
        $tempImagesDir = "../admin/assets/uploads/temp_uploads/other/add_images/";
        
        // Process removed images
        $removedImages = $_POST['removed_images'] ?? [];
        $removedImages = array_unique($removedImages);
        $removedHashes = [];
        
        foreach ($removedImages as $removedPath) {
            if (file_exists($removedPath)) {
                $removedHashes[] = md5_file($removedPath);
                unlink($removedPath);
            }
        }
        
        // Include remaining existing images (not removed)
        $existingImages = $_POST['existing_images'] ?? [];
        $existingImages = array_unique($existingImages);
        
        foreach ($existingImages as $path) {
            if (file_exists($path)) {
                $hash = md5_file($path);
                if (!in_array($hash, $removedHashes) && !in_array($hash, $hashes)) {
                    $imagePaths[] = $path;
                    $hashes[] = $hash;
                }
            }
        }
        
        // Handle new uploads (NO size/type/count checks on PHP)
        if (!empty($_FILES['images']['tmp_name'][0])) {
        
            foreach ($_FILES['images']['tmp_name'] as $key => $tmpName) {
        
                if ($_FILES['images']['error'][$key] === UPLOAD_ERR_OK) {
        
                    $hash = md5_file($tmpName);
        
                    // Skip duplicates
                    if (in_array($hash, $hashes)) {
                        continue;
                    }
        
                    // Upload (JS already checks type & size)
                    $uploadedPath = secure_upload(
                        $tmpName,
                        $tempImagesDir
                    );
        
                    if ($uploadedPath) {
        
                        // Resize uploaded image
                        $resizedImageData = resizeImage($uploadedPath);
        
                        if ($resizedImageData !== false) {
                            file_put_contents($uploadedPath, $resizedImageData);
                        }
        
                        $imagePaths[] = $uploadedPath;
                        $hashes[] = $hash;
                    }
                }
            }
        }
        
        // Final clean list
        $imagePaths = array_values(array_unique($imagePaths));
    
    $_SESSION['pending_other'] = [
        'name' => $name,
        'other_ad_nearest_town' => $other_ad_nearest_town,
        'Address' => $Address,
        'distric' => $distric,
        'google_map_lat' => $google_map_lat,
        'google_map_lng' => $google_map_lng,
        'google_map_address' => $google_map_address,
        'google_map_place_name' => $google_map_place_name,
        'other_detail' => $other_detail,
        'price' => $price,
        'phones' => $phones_string,          
        'phone_display' => $display_string, 
        'product_price' => $product_price,        
        'expirationDate' => $expirationDate,
        'publisher_id' => $publisher_id,
        'thumbnailImage' => $thumbnailImage ?? ($_SESSION['pending_other']['thumbnailImage'] ?? null),
        'images' => $imagePaths,
        'subaddcategory' => 'Other Category Advertisement',
    ];
    
    // Count the number of ads published by this publisher
    $query = "SELECT COUNT(*) as total FROM other WHERE publisher_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $publisher_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $adcount = $row['total'];
    
    // Decide whether to redirect to payment or success page
    if ($adcount >= 10) {
        header("Location: payment.php?addcategory=" . urlencode($addcategory));
    } else {
        header("Location: other_payment_success.php?status=success");
    }
    exit();

    $processingId = 'proc_' . uniqid() . '_' . time();
    
    // Store processing info
    $_SESSION['processing'][$processingId] = [
        'status' => 'processing',
        'adcount' => $adcount,
        'redirect_to' => ($adcount >= 10) ? 'payment.php' : 'other_payment_success.php',
        'addcategory' => $addcategory,
        'created_at' => time(),
        'expires_at' => time() + 300 // 5 minutes
    ];
    
    // Determine redirect URL
    $redirectUrl = ($adcount >= 10) 
        ? "payment.php?addcategory=" . urlencode($addcategory) . "&processing_id=" . $processingId
        : "other_payment_success.php?status=success&processing_id=" . $processingId;
    
    // For AJAX requests, return JSON
    if ($isAjax) {
        header('Content-Type: application/json');
        echo json_encode([
            'status' => 'success',
            'message' => 'Ad submitted successfully',
            'redirect' => $redirectUrl,
            'processing_id' => $processingId,
            'requires_payment' => ($adcount >= 10)
        ]);
        exit();
    } else {
        // Traditional form submission
        header("Location: " . $redirectUrl);
        exit();
    }


    } catch (Exception $e) {
    $_SESSION['error'] = $e->getMessage();

    // Save previous input values
    $_SESSION['old_input'] = $_POST;

    // Redirect back to the form page
    header("Location: " . $_SERVER['HTTP_REFERER']); // or manually to the form page
    exit();
}
}
    
    /**
    * Handle other update
    */
    
    
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['otherupdateother'])) {
    try {
   $text_fields = [
        $_POST['name'] ?? '',
        $_POST['product_price'] ?? '',
        $_POST['other_ad_nearest_town'] ?? '',
        $_POST['Address'] ?? '',
        $_POST['other_detail'] ?? ''
    
    ];
    $found_prohibited_word = '';
    foreach ($text_fields as $field) {
        foreach ($prohibited_words as $badword) {
            if (stripos($field, $badword) !== false) {
                $found_prohibited_word = $badword;
                break 2;
            }
        }
    }
    if ($found_prohibited_word) {
        $_SESSION['error'] = "Your ad contains prohibited content ('{$found_prohibited_word}'). Please remove it and try again.";
        header("Location: {$_SERVER['HTTP_REFERER']}");
        exit();
    } 
        $conn->begin_transaction();

    $otherId = isset($_POST['other_ad_id']) ? validate_string($_POST['other_ad_id']): 0;
    $name = isset($_POST['name']) ? validate_string($_POST['name']):'';
    $product_price = isset($_POST['product_price']) ? validate_string($_POST['product_price']):'';
    $addcategory = 'other';
    $distric= isset($_POST['distric']) ? validate_string($_POST['distric']):'';
    $google_map_lat = isset($_POST['google_map_lat']) ? mysqli_real_escape_string($conn, $_POST['google_map_lat']) : NULL;
    $google_map_lng = isset($_POST['google_map_lng']) ? mysqli_real_escape_string($conn, $_POST['google_map_lng']) : NULL;
    $google_map_address = isset($_POST['google_map_address']) ? mysqli_real_escape_string($conn, $_POST['google_map_address']) : NULL;
    $google_map_place_name = isset($_POST['google_map_place_name']) ? mysqli_real_escape_string($conn, $_POST['google_map_place_name']) : NULL;        
    $other_ad_nearest_town = isset($_POST['other_ad_nearest_town']) ? validate_string($_POST['other_ad_nearest_town']):'';
    $Address = isset($_POST['Address']) ? validate_string($_POST['Address']):'';
    $status = isset($_POST['status']) ? '1' : '0';
    $phones = $_POST['phones'] ?? [];
        $display_hidden = $_POST['display_hidden'] ?? [];
        
        $valid_phones = [];
        $valid_display = [];
        
        foreach ($phones as $index => $phone) {
            $phone = trim($phone);
            if (!empty($phone)) {
                $valid_phones[] = $phone;
                
                // Get display status from hidden inputs
                $display_status = isset($display_hidden[$index]) ? $display_hidden[$index] : '1';
                $valid_display[] = $display_status;
            }
        }
        
        // Convert to comma-separated strings
        $phones_string = implode(',', $valid_phones);
        $display_string = implode(',', $valid_display);
    $other_detail = isset($_POST['other_detail']) ? validate_string($_POST['other_detail']):'';    
    $other_detail = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $other_detail);    
    $other_detail = mb_convert_encoding($other_detail, "UTF-8", "auto");

         // Fetch existing images from database
        $existingImageArray = [];
        $stmtFetch = $conn->prepare("SELECT other_ad_images FROM other WHERE other_ad_id = ?");
        $stmtFetch->bind_param("i", $otherId);
        $stmtFetch->execute();
        $result = $stmtFetch->get_result();
        if ($row = $result->fetch_assoc()) {
            $existingImageArray = !empty($row['other_ad_images']) ? explode(',', $row['other_ad_images']) : [];
        }
        $stmtFetch->close();
        
        // Handle Additional Images
        $removedImages = json_decode($_POST['removedImages'] ?? '[]', true);
        $removedImages = is_array($removedImages) ? $removedImages : [];
        
        foreach ($removedImages as $removedImg) {
            $fullPath = "../admin/" . ltrim($removedImg, '/');
            if (file_exists($fullPath)) @unlink($fullPath);
        }
        
        $remainingImages = array_diff($existingImageArray, $removedImages);
        $uploadedImages = [];
        
        if (!empty($_FILES['fileImg']['tmp_name'][0])) {
            $allowedMime = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png'];
            $uploadDir = "../admin/assets/uploads/other/add_images/";
            $watermarkPath = 'watermark.png'; 
        
            foreach ($_FILES['fileImg']['tmp_name'] as $i => $tmpPath) {
                if (!empty($tmpPath)) {
                    // Upload image
                    $path = secure_upload_update($tmpPath, $uploadDir, $allowedMime);
                   
                    // Resize image and get image data
                    $resizedImageData = resizeImage($path, 800, 75);
                    
                    // Save the resized image back to the same path
                    file_put_contents($path, $resizedImageData);
                   
                    // Add watermark after resizing
                    add_image_watermark($path, $watermarkPath);
                    $uploadedImages[] = str_replace("../admin/", "../admin/", $path);
                }
            }
        }
        
        $finalImages = array_merge($remainingImages, $uploadedImages);
        $finalImagesString = implode(',', $finalImages);

        // =====================
        // Update other table
        // =====================
        $stmt1 = $conn->prepare("UPDATE other SET 
            name=?, price=?, district=?, google_map_lat=?, google_map_lng=?, google_map_address=?, google_map_place_name=?, other_ad_nearest_town=?, other_ad_address=?,
            status=?, other_ad_other_detail=?, other_ad_thumnail_image=?, other_ad_images=? 
            WHERE other_ad_id=?");

        $stmt1->bind_param("sssssssssssssi", 
             $name, $product_price, $distric, $google_map_lat, $google_map_lng, $google_map_address, $google_map_place_name, $other_ad_nearest_town, $Address, 
           $status, $other_detail, $finalthumbnailImage, $finalImagesString, $otherId
        );
        $stmt1->execute();
        $stmt1->close();

        $stmt2 = $conn->prepare("UPDATE addpublisher SET phones = ?, phone_display = ? WHERE publisher_id = ?");

        $stmt2->bind_param("ssi", $phones_string, $display_string, $publisher_id);
        $stmt2->execute();
        $stmt2->close();

        // Generate slug
        $slug = generateSlug($name, $distric);
        $slug = makeUniqueSlug($slug, $conn);

        
        $stmt3 = $conn->prepare("UPDATE allads SET slug = ? WHERE each_category_id = ? AND category_code = 'other'");
        
        $stmt3->bind_param("si", $slug, $otherId);
        $stmt3->execute();
        $stmt3->close();

        $conn->commit();
        redirect($admin_panel_url, "Other Ad Updated Successfully.");
    } catch (Exception $e) {
    $_SESSION['error'] = $e->getMessage();

    // Save previous input values
    $_SESSION['old_input'] = $_POST;

    // Redirect back to the form page
    header("Location: " . $_SERVER['HTTP_REFERER']); // or manually to the form page
    exit();
}
}



      ?>
        

