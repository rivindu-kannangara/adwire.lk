               <!-- Similar Products -->
    <center><h2 class="similar-products-title">      
       <img 
               src="../<?php echo !empty($rowData['profileimage']) 
                   ? htmlspecialchars($rowData['profileimage'], ENT_QUOTES, 'UTF-8') 
                   : 'images/default-profile.png'; ?>" 
               alt="Profile Image" 
               class="profileimage"
               onerror="
                 this.onerror=null;
                 this.src='<?php echo !empty($rowData['profileimage']) 
                     ? htmlspecialchars($rowData['profileimage'], ENT_QUOTES, 'UTF-8') 
                     : '../images/default-profile.png'; ?>';
                 this.onerror=function(){
                     this.src='../images/default-profile.png';
                 };
               "> More ads from<a href="#" onclick="event.preventDefault(); submitPublisherForm(<?= (int)$rowData['publisher_id'] ?>);">
                
            <?= htmlspecialchars($rowData['publisher_name']); ?>
              </a>
              <form id="publisherForm" action="publisherads.php" method="post" style="display:none;">
                <input type="hidden" name="publisher_id" id="publisherIdInput">
              </form>
              <script>
                function submitPublisherForm(publisherId) {
                  document.getElementById('publisherIdInput').value = publisherId;
                  document.getElementById('publisherForm').submit();
                }
              </script></h2></center>
    <div class="container swiper" id="contaier">
                    <div class="slide-container-publisher">
                            <div class="cards-wrapper swiper-wrapper">
                                    <?php
                                            $publisherId = (int)$rowData['publisher_id']; 
                                            
                                            $serviceQuery = "SELECT o.*, 
                                                ta.top_ad_end_date, 
                                                fa.featured_ad_end_date, 
                                                ua.urgent_ad_end_date
                                            FROM $mgcategory o
                                            LEFT JOIN top_ad ta 
                                                ON o.{$mgcategory}_ad_id = ta.each_category_id 
                                                AND ta.top_ad_end_date >= NOW()
                                                AND ta.category = '$mgcategory'
                                            LEFT JOIN featured_ad fa 
                                                ON o.{$mgcategory}_ad_id = fa.each_category_id 
                                                AND fa.featured_ad_end_date >= NOW()
                                                AND fa.category = '$mgcategory'
                                            LEFT JOIN urgent_ad ua 
                                                ON o.{$mgcategory}_ad_id = ua.each_category_id 
                                                AND ua.urgent_ad_end_date >= NOW()
                                                AND ua.category = '$mgcategory'
                                            WHERE o.status = '0' 
                                            AND o.publisher_id = $publisherId  
                                            ORDER BY 
                                                CASE 
                                                    WHEN ta.top_ad_end_date IS NOT NULL 
                                                      OR fa.featured_ad_end_date IS NOT NULL 
                                                      OR ua.urgent_ad_end_date IS NOT NULL
                                                    THEN 0 
                                                    ELSE 1 
                                                END,
                                                o.date_insert DESC";
                            
                                             $result = mysqli_query($conn, $serviceQuery);
                                             $each_category_id = $mgcategory. '_ad_id';
                                            
                                             if($result) {
                                                 if(mysqli_num_rows($result) > 0) {
                                                     foreach($result as $row) {
                            
                                            $mainImage = !empty($row[$mgcategory . '_ad_thumnail_image']) ? $row[ $mgcategory . '_ad_thumnail_image'] : 'images/default.jpg';
                                            $profileImage = !empty($row['profile_image']) ? $row['profile_image'] : 'images/profile/default.jpg';
                                            $name = $row['name'] ;
                                            $district = $row['district'];                    
                                            $price = $row['price'];
                                            $ad_nearest_town = $row[$mgcategory . '_ad_nearest_town'];

                                    ?>

                <?php
                  
                     $thumbnailPath = 'assets/images/no-img.jpg';
                     
                     $rawPath = '';
                     if (!empty($row[ $mgcategory . '_ad_thumnail_image'])) {
                         $rawPath = $row[$mgcategory . '_ad_thumnail_image'];
                     } elseif (!empty($row[$mgcategory . '_ad_images'])) {
                         $rawPath = $row[$mgcategory . '_ad_images'];
                     }
                     
                     if ($rawPath !== '') {
                         $decoded = json_decode($rawPath, true);
                         if (json_last_error() === JSON_ERROR_NONE && is_array($decoded) && !empty($decoded[0])) {
                             $rawPath = trim($decoded[0]);
                         } else {
                             $parts = explode(',', $rawPath);
                             if (!empty($parts[0])) $rawPath = trim($parts[0]);
                         }
                     
                         while (strpos($rawPath, '../') === 0) {
                             $rawPath = substr($rawPath, 3);
                         }
                     
                         $rawPath = preg_replace('#^\./+#', '', $rawPath);
                     
                         if (stripos($rawPath, 'http://') === 0 || stripos($rawPath, 'https://') === 0) {
                             $thumbnailPath = $rawPath;
                         }
                         elseif (stripos($rawPath, 'admin/') === 0 || stripos($rawPath, 'assets/') === 0) {
                             $thumbnailPath = $rawPath;
                         } else {
                             $thumbnailPath = 'assets/uploads/' . ltrim($rawPath, '/');
                         }
                     }
                ?>

                                    <div class="cards swiper-slide">
                                        <div class="image-box">
                                            <img src="<?= $thumbnailPath; ?>">

                                        </div>
                                        <div class="profile-details">
                                           
                                            <div class="name-job">
                                            <h4 class="name" title="<?php echo $name; ?>"> 
                                                <?php echo mb_strimwidth($name, 0, 30, '...'); ?> 
                                            </h4>
                                            <h4 class="name" Lkr="<?php echo htmlspecialchars($price); ?>"> 
                                                <?php echo mb_strimwidth($price, 0, 30, '...', 'UTF-8'); ?> 
                                            </h4>
                                                <h4 class="name"><?php echo $ad_nearest_town; ?>,<?php echo $district; ?></h4>
                                                    <?php
                                                       $each_id = intval($row[$mgcategory . '_ad_id']);
                                                       
                                                       $cat_code = $mgcategory;   // default fallback
                                                       $category = $mgcategory;   // default fallback
                                                       $slug = '';
                                                       
                                                       // Get data from allads
                                                       $sqlA = "SELECT category, category_code, slug 
                                                                FROM allads 
                                                                WHERE each_category_id = $each_id 
                                                                AND category_code = '$mgcategory' 
                                                                LIMIT 1";
                                                       
                                                       $resA = mysqli_query($conn, $sqlA);
                                                       
                                                       if ($resA && mysqli_num_rows($resA) > 0) {
                                                           $a = mysqli_fetch_assoc($resA);
                                                       
                                                           if (!empty($a['category_code'])) $cat_code = strtolower($a['category_code']);
                                                           if (!empty($a['category'])) $category = strtolower($a['category']);
                                                           if (!empty($a['slug'])) $slug = $a['slug'];
                                                       }
                                                       
                                                       // Decide URL (SEO first, fallback old system)
                                                       if (!empty($slug)) {
                                                           $viewUrl = "view_ad.php?slug=" . urlencode($slug);
                                                       } else {
                                                           $viewUrl = "view_ad.php?" . rawurlencode($cat_code) . "_ad_id=" . rawurlencode($each_id)
                                                                    . "&category=" . rawurlencode($category)
                                                                    . "&category_code=" . rawurlencode($cat_code);
                                                       }
                                                       ?>
                                                       
                                                       <h4 class="job">
                                                           <a href="<?= htmlspecialchars($viewUrl); ?>">Read more</a>
                                                       </h4>

                                                <div class="promo-icons">
                                                  <?php
                                                    // Check for active top ad promotion
                                                    if (!empty($row['top_ad_end_date']) && strtotime($row['top_ad_end_date']) >= time()) {
                                                        echo '<span class="badge bg-primary" id="toppro" title="Top Ad"><i class="fas fa-arrow-up"></i> Top</span> ';
                                                    }
                                                    
                                                    // Check for active featured ad promotion
                                                    if (!empty($row['featured_ad_end_date']) && strtotime($row['featured_ad_end_date']) >= time()) {
                                                        echo '<span class="badge bg-warning text-dark" id="featuredpro" title="Featured Ad"><i class="fas fa-star"></i> Featured</span> ';
                                                    }
                                                    
                                                    // Check for active urgent ad promotion
                                                    if (!empty($row['urgent_ad_end_date']) && strtotime($row['urgent_ad_end_date']) >= time()) {
                                                        echo '<span class="badge bg-danger" id="urgentpro" title="Urgent Ad"><i class="fas fa-bolt"></i> Urgent</span> ';
                                                    }
                                                  ?>
                                                </div>
                                                
                                            </div>
                                        </div>
                                    </div>
                                    <?php
                                            }
                                            } else {
                                                echo '<div class="no-records"><h5>No Record Found</h5></div>';
                                            }
                                        } else {
                                            echo '<div class="error"><h5>Something Went Wrong!</h5></div>';
                                        }
                                    ?>
                            </div>
                    </div>
    
                 <!-- Add navigation buttons if needed -->
                <div class="swiper-button-next swiper-navBtn" id="next-publisher"></div>
                <div class="swiper-button-prev swiper-navBtn" id="prev-publisher"></div>
                <div class="swiper-pagination"></div>
      
    </div>
        <!-- Similar Products -->
    <center><h2 class="similar-products-title" id="suggestedtopic">Suggested Listings</h2></center>
     
    <div class="container swiper" id="contaier">
                    <div class="slide-container">
                            <div class="cards-wrapper swiper-wrapper">
                                    <?php
                                            $publisherId = (int)$rowData['publisher_id']; 
                                            
                                            $serviceQuery = "SELECT o.*, 
                                                ta.top_ad_end_date, 
                                                fa.featured_ad_end_date, 
                                                ua.urgent_ad_end_date
                                            FROM $mgcategory o
                                            LEFT JOIN top_ad ta 
                                                ON o.{$mgcategory}_ad_id = ta.each_category_id 
                                                AND ta.top_ad_end_date >= NOW()
                                                AND ta.category = '$mgcategory'
                                            LEFT JOIN featured_ad fa 
                                                ON o.{$mgcategory}_ad_id = fa.each_category_id 
                                                AND fa.featured_ad_end_date >= NOW()
                                                AND fa.category = '$mgcategory'
                                            LEFT JOIN urgent_ad ua 
                                                ON o.{$mgcategory}_ad_id = ua.each_category_id 
                                                AND ua.urgent_ad_end_date >= NOW()
                                                AND ua.category = '$mgcategory'
                                            WHERE o.status = '0' 
                                            ORDER BY 
                                                CASE 
                                                    WHEN ta.top_ad_end_date IS NOT NULL 
                                                      OR fa.featured_ad_end_date IS NOT NULL 
                                                      OR ua.urgent_ad_end_date IS NOT NULL
                                                    THEN 0 
                                                    ELSE 1 
                                                END,
                                                o.date_insert DESC";
                            
                                             $result = mysqli_query($conn, $serviceQuery);
                                             $each_category_id = $mgcategory. '_ad_id';
                                            
                                             if($result) {
                                                 if(mysqli_num_rows($result) > 0) {
                                                     foreach($result as $row) {
                            
                                            $mainImage = !empty($row[$mgcategory . '_ad_thumnail_image']) ? $row[ $mgcategory . '_ad_thumnail_image'] : 'images/default.jpg';
                                            $name = $row['name'] ;
                                            $district = $row['district'];                    
                                            $price = $row['price'];
                                            $ad_nearest_town = $row[$mgcategory . '_ad_nearest_town'];
                                    ?>

                   <?php
                  
                     $thumbnailPath = 'assets/images/no-img.jpg';
                     
                     $rawPath = '';
                     if (!empty($row[ $mgcategory . '_ad_thumnail_image'])) {
                         $rawPath = $row[$mgcategory . '_ad_thumnail_image'];
                     } elseif (!empty($row[$mgcategory . '_ad_images'])) {
                         $rawPath = $row[$mgcategory . '_ad_images'];
                     }
                     
                     if ($rawPath !== '') {
                         $decoded = json_decode($rawPath, true);
                         if (json_last_error() === JSON_ERROR_NONE && is_array($decoded) && !empty($decoded[0])) {
                             $rawPath = trim($decoded[0]);
                         } else {
                             $parts = explode(',', $rawPath);
                             if (!empty($parts[0])) $rawPath = trim($parts[0]);
                         }
                     
                         while (strpos($rawPath, '../') === 0) {
                             $rawPath = substr($rawPath, 3);
                         }
                     
                         $rawPath = preg_replace('#^\./+#', '', $rawPath);
                     
                         if (stripos($rawPath, 'http://') === 0 || stripos($rawPath, 'https://') === 0) {
                             $thumbnailPath = $rawPath;
                         }
                         elseif (stripos($rawPath, 'admin/') === 0 || stripos($rawPath, 'assets/') === 0) {
                             $thumbnailPath = $rawPath;
                         } else {
                             $thumbnailPath = 'assets/uploads/' . ltrim($rawPath, '/');
                         }
                     }
                ?>

                                    <div class="cards swiper-slide">
                                        <div class="image-box">
                                           <img src="<?= $thumbnailPath; ?>">
                                        </div>
                                        <div class="profile-details">
                                           
                                            <div class="name-job">
                                                <h4 class="name" title="<?php echo $name; ?>"> 
                                                    <?php echo mb_strimwidth($name, 0, 30, '...'); ?> 
                                                </h4>
                                                <h4 class="name" Lkr="<?php echo htmlspecialchars($price); ?>"> 
                                                    <?php echo mb_strimwidth($price, 0, 30, '...', 'UTF-8'); ?> 
                                                </h4>
                                                <h4 class="name"><?php echo $ad_nearest_town; ?>,<?php echo $district; ?></h4>
                                                   <?php
                                                      $each_id = intval($row[$mgcategory . '_ad_id']);
                                                      
                                                      $cat_code = $mgcategory;   // default fallback
                                                      $category = $mgcategory;   // default fallback
                                                      $slug = '';
                                                      
                                                      // Get data from allads
                                                      $sqlA = "SELECT category, category_code, slug 
                                                               FROM allads 
                                                               WHERE each_category_id = $each_id 
                                                               AND category_code = '$mgcategory' 
                                                               LIMIT 1";
                                                      
                                                      $resA = mysqli_query($conn, $sqlA);
                                                      
                                                      if ($resA && mysqli_num_rows($resA) > 0) {
                                                          $a = mysqli_fetch_assoc($resA);
                                                      
                                                          if (!empty($a['category_code'])) $cat_code = strtolower($a['category_code']);
                                                          if (!empty($a['category'])) $category = strtolower($a['category']);
                                                          if (!empty($a['slug'])) $slug = $a['slug'];
                                                      }
                                                      
                                                      // Decide URL (SEO first, fallback old system)
                                                      if (!empty($slug)) {
                                                          $viewUrl = "view_ad.php?slug=" . urlencode($slug);
                                                      } else {
                                                          $viewUrl = "view_ad.php?" . rawurlencode($cat_code) . "_ad_id=" . rawurlencode($each_id)
                                                                   . "&category=" . rawurlencode($category)
                                                                   . "&category_code=" . rawurlencode($cat_code);
                                                      }
                                                      ?>
                                                      
                                                      <h4 class="job">
                                                          <a href="<?= htmlspecialchars($viewUrl); ?>">Read more</a>
                                                      </h4>

                                                <div class="promo-icons">
                                                  <?php
                                                    // Check for active top ad promotion
                                                    if (!empty($row['top_ad_end_date']) && strtotime($row['top_ad_end_date']) >= time()) {
                                                        echo '<span class="badge bg-primary" id="toppro" title="Top Ad"><i class="fas fa-arrow-up"></i> Top</span> ';
                                                    }
                                                    
                                                    // Check for active featured ad promotion
                                                    if (!empty($row['featured_ad_end_date']) && strtotime($row['featured_ad_end_date']) >= time()) {
                                                        echo '<span class="badge bg-warning text-dark" id="featuredpro" title="Featured Ad"><i class="fas fa-star"></i> Featured</span> ';
                                                    }
                                                    
                                                    // Check for active urgent ad promotion
                                                    if (!empty($row['urgent_ad_end_date']) && strtotime($row['urgent_ad_end_date']) >= time()) {
                                                        echo '<span class="badge bg-danger" id="urgentpro" title="Urgent Ad"><i class="fas fa-bolt"></i> Urgent</span> ';
                                                    }
                                                  ?>
                                                </div>
                                                
                                            </div>
                                        </div>
                                    </div>
                                    <?php
                                            }
                                            } else {
                                                echo '<div class="no-records"><h5>No Record Found</h5></div>';
                                            }
                                        } else {
                                            echo '<div class="error"><h5>Something Went Wrong!</h5></div>';
                                        }
                                    ?>
                            </div>
                    </div>
    
                 <!-- Add navigation buttons if needed -->
                   <div class="swiper-button-next swiper-navBtn" id="next"></div>
                   <div class="swiper-button-prev swiper-navBtn" id="prev"></div>
                   <div class="swiper-pagination"></div>
      
    </div>