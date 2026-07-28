<?php
require __DIR__ . '/../../vendor/autoload.php';

class SocialMediaManager {
    private $conn;
    private $baseUrl;
    private $pageId;
    private $igUserId;
    private $pageAccessToken;
    
    public function __construct($conn, $baseUrl) {
        $this->conn = $conn;
        $this->baseUrl = $baseUrl;
        
        // Hardcode your credentials
        $this->pageId = '797091753495118';
        $this->igUserId = '17841475275783131';
        $this->pageAccessToken = 'EAArU43u1uRwBPiqXke0w1Yc0SbqUBnD97EmalFft1JpGmDBp2hcq2baXRX1iAROBEEl6ChIdsVRc5Ytx7LZCZBinT9R76qZBgRtjyIP32CDdpTpDcqCS8tvjg7bxHUlYYd0AGAOkz311043AEKaDA5yZBMrTJ2phQDHs0QZCvnFmo60ZCqSfCiF9d030CTqqNXSkSRY4TX';
        
        if (empty($this->pageAccessToken)) {
            throw new Exception('Page access token is missing');
        }
    }
    
    public function postFeaturedAd($category, $itemId) {
        $results = [
            'success' => false,
            'message' => '',
            'fb_post_id' => null,
            'ig_media_id' => null,
            'errors' => []
        ];

        try {
            error_log("Starting postFeaturedAd for {$category} ID {$itemId}");

            // Get ad details
            $adData = $this->getAdDetails($category, $itemId);
            if (!$adData) {
                $results['message'] = 'Ad not found in database';
                $results['errors'][] = "No record found for {$category}_ad_id = {$itemId}";
                return $results;
            }

            // Build message
            $message = "⭕ New Featured Ad!\n\n";
            $message .= !empty($adData['category']) && $adData['category'] === 'vehicle'
               ? (!empty($adData['advertisement_name']) ? $adData['advertisement_name'] : 'N/A')
               : (!empty($adData['name'])
               ? $adData['name']
               : (!empty($adData['education_ad_category']) ? $adData['education_ad_category'] : 'N/A'));

            $message .= "\n\n";
            $message .= "District: " . ($adData['district'] ?? 'N/A') . "\n\n";
            $message .= "Nearest Town: " . ($adData[$category . '_ad_nearest_town'] ?? 'N/A') . "\n\n";
            $message .= "Price: " . ($adData['price'] ?? 'N/A') . "\n\n";

            $encodedId = base64_encode($itemId);
            $linkUrl = "View full details: https://www.adwire.lk/php/view_ad.php?category={$category}&{$category}_ad_id=" . urlencode($itemId);


            // Get and validate image files
            $imageResult = $this->getAllImageFiles($adData, $category);
            if (!$imageResult['success']) {
                $results['message'] = $imageResult['message'];
                $results['errors'] = $imageResult['errors'];
                return $results;
            }
            
            $imagePaths = $imageResult['files'];
            if (empty($imagePaths)) {
                $results['message'] = 'No valid images found';
                $results['errors'][] = 'Image validation returned empty array';
                return $results;
            }

            error_log("Found " . count($imagePaths) . " valid images");

            // Upload images to Facebook using direct cURL
            $mediaFbids = [];
            foreach ($imagePaths as $index => $filePath) {
                try {
                    error_log("Uploading image " . ($index + 1) . ": $filePath");
                    
                    $uploadUrl = "https://graph.facebook.com/v19.0/{$this->pageId}/photos";
                    
                    $postData = [
                        'access_token' => $this->pageAccessToken,
                        'published' => 'false'
                    ];

                    // Add file using CURLFile
                    $postData['source'] = new CURLFile($filePath);

                    $ch = curl_init();
                    curl_setopt($ch, CURLOPT_URL, $uploadUrl);
                    curl_setopt($ch, CURLOPT_POST, true);
                    curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

                    $uploadResult = curl_exec($ch);
                    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

                    if (curl_errno($ch)) {
                        throw new Exception('cURL Error: ' . curl_error($ch));
                    }

                    curl_close($ch);

                    $response = json_decode($uploadResult, true);
                    
                    if (isset($response['id'])) {
                        $mediaFbids[] = ['media_fbid' => $response['id']];
                        error_log("Successfully uploaded image " . ($index + 1) . " (FBID: {$response['id']})");
                    } else {
                        error_log("No FBID returned for image: $filePath. Response: " . $uploadResult);
                        $results['errors'][] = "No FBID returned: " . basename($filePath) . " - " . ($response['error']['message'] ?? 'Unknown error');
                    }
                } catch(Exception $e) {
                    error_log("Failed to upload image $filePath: " . $e->getMessage());
                    $results['errors'][] = "Image upload failed: " . basename($filePath) . " - " . $e->getMessage();
                }
            }

            if (empty($mediaFbids)) {
                $results['message'] = 'No images successfully uploaded to Facebook';
                $results['errors'][] = 'All image uploads failed. Check error logs for details.';
                return $results;
            }

            error_log("Uploading completed. " . count($mediaFbids) . " images ready for post.");

            // Create Facebook post with gallery using direct cURL
            error_log("Creating Facebook post with " . count($mediaFbids) . " images");
            
            $postUrl = "https://graph.facebook.com/v19.0/{$this->pageId}/feed";
            
            // Prepare attached media array
            $attachedMedia = [];
            foreach ($mediaFbids as $media) {
                $attachedMedia[] = json_encode($media);
            }
            
            $postData = [
                'message' => $message . "\n" . $linkUrl,
                'access_token' => $this->pageAccessToken,
                'attached_media' => '[' . implode(',', $attachedMedia) . ']'
            ];

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $postUrl);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($postData));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

            $postResult = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

            if (curl_errno($ch)) {
                throw new Exception('cURL Error: ' . curl_error($ch));
            }

            curl_close($ch);

            $response = json_decode($postResult, true);
            
            if (isset($response['id'])) {
                $results['fb_post_id'] = $response['id'];
                $results['success'] = true;
                $results['message'] = 'Successfully posted to Facebook with ' . count($mediaFbids) . ' images';
                error_log("Facebook gallery post created successfully with ID: " . $results['fb_post_id']);
            } else {
                $results['message'] = 'Post creation failed: ' . ($response['error']['message'] ?? 'Unknown error');
                $results['errors'][] = 'Facebook returned error: ' . ($response['error']['message'] ?? 'Unknown error');
                error_log("Facebook post failed: " . $postResult);
            }

        } catch(Exception $e) {
            $results['message'] = 'Unexpected error: ' . $e->getMessage();
            $results['errors'][] = $e->getMessage();
            error_log('postFeaturedAd exception: ' . $e->getMessage() . "\n" . $e->getTraceAsString());
        }

        return $results;
    }
    
    private function getAdDetails($category, $itemId) {
        try {
            $query = "SELECT * FROM $category WHERE {$category}_ad_id = ?";
            $stmt = $this->conn->prepare($query);
            
            if (!$stmt) {
                error_log('Prepare failed for getAdDetails: ' . $this->conn->error);
                return null;
            }
            
            $stmt->bind_param('i', $itemId);
            if (!$stmt->execute()) {
                error_log('Execute failed for getAdDetails: ' . $stmt->error);
                return null;
            }
            
            $result = $stmt->get_result();
            $data = $result->fetch_assoc();
            
            if ($data) {
                error_log("Ad details found for {$category} ID {$itemId}");
            } else {
                error_log("No ad details found for {$category} ID {$itemId}");
            }
            
            return $data;
        } catch(Exception $e) {
            error_log('getAdDetails exception: ' . $e->getMessage());
            return null;
        }
    }
    
    private function getAllImageFiles($adData, $category) {
        $result = [
            'success' => false,
            'message' => '',
            'files' => [],
            'errors' => []
        ];
        
        $imageField = $category . '_ad_images';
        error_log("Looking for image field: $imageField");
        
        if (!isset($adData[$imageField]) || empty($adData[$imageField])) {
            $result['message'] = "No images field found or empty: $imageField";
            $result['errors'][] = "Database field '$imageField' is empty or missing";
            error_log($result['message']);
            return $result;
        }
        
        $imagesString = $adData[$imageField];
        error_log("Images field value: $imagesString");
        
        $images = explode(',', $imagesString);
        $validFiles = [];
        
        error_log("Processing " . count($images) . " image entries");
        
        foreach ($images as $index => $image) {
            $image = trim($image);
            if (empty($image)) {
                error_log("Skipping empty image at index $index");
                continue;
            }
            
            error_log("Processing image $index: $image");
            
            // Try multiple path resolution strategies
            $pathsToTry = [
                $image, // Original path (might be absolute)
                __DIR__ . '/' . $image, // Relative to this file
                __DIR__ . '/../../' . $image, // Up two directories
                $_SERVER['DOCUMENT_ROOT'] . '/' . ltrim($image, '/'), // From web root
            ];
            
            $filePath = null;
            foreach ($pathsToTry as $tryPath) {
                $resolved = realpath($tryPath);
                if ($resolved && file_exists($resolved) && is_readable($resolved)) {
                    $filePath = $resolved;
                    error_log("Successfully resolved path: $tryPath -> $resolved");
                    break;
                }
            }
            
            if ($filePath) {
                // Validate it's actually an image
                $imageInfo = @getimagesize($filePath);
                if ($imageInfo !== false) {
                    $validFiles[] = $filePath;
                    error_log("Valid image found (" . $imageInfo['mime'] . "): " . basename($filePath));
                } else {
                    $errorMsg = "File exists but is not a valid image: $image";
                    error_log($errorMsg);
                    $result['errors'][] = $errorMsg;
                }
            } else {
                $errorMsg = "Image not found or not readable: $image";
                error_log($errorMsg);
                $result['errors'][] = $errorMsg;
            }
        }
        
        if (empty($validFiles)) {
            $result['message'] = 'No valid image files found';
            $result['errors'][] = 'All image paths failed to resolve or are not valid images';
            error_log($result['message']);
            return $result;
        }
        
        $result['success'] = true;
        $result['files'] = $validFiles;
        $result['message'] = 'Found ' . count($validFiles) . ' valid images';
        error_log($result['message']);
        
        return $result;
    }
}