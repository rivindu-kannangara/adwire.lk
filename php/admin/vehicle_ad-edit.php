<?php include('includes/header.php'); ?>
<?php 
include('sec.php');

$existingTags = [];
$sql = "SELECT tag_name FROM vehicle_facilities";
$result = $conn->query($sql);
while ($row = $result->fetch_assoc()) {
    $existingTags[] = $row['tag_name'];
}


// Validate ID parameter
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cat_id'])) {
    $_SESSION['cat_id'] = (int)$_POST['cat_id'];

    $paramResult = $_SESSION['cat_id'];

} else {
    header("Location: adminpanel.php");
    exit;
}

$table = 'vehicle';

if (!$paramResult || !is_numeric($paramResult)) {
    echo "<h5>Error: Invalid ID.</h5>";
    return false;
}

if (!$table) {
    echo "<h5>Error: No table selected.</h5>";
    return false;
}

// Secure table name (prevent SQL injection)
$table = mysqli_real_escape_string($conn, $table);

// Check if the table exists
$checkTableQuery = "SELECT * FROM vehicle ";
$checkTableResult = mysqli_query($conn, $checkTableQuery);

if (mysqli_num_rows($checkTableResult) == 0) {
    echo "<h5>Error: Table '$table' does not exist.</h5>";
    return false;
}

// Fetch data dynamically from the table
$service = getById($table, $paramResult);

if ($service) {
    if ($service['status'] == 200) {
        $existingImages = isset($service['data']['vehicle_ad_images']) && !empty($service['data']['vehicle_ad_images']) 
        ? explode(',', $service['data']['vehicle_ad_images']) 
        : [];

$auto_facilities = [];
$mannual_facilities = [];

if (!empty($service['data']['auto_facilities'])) {
    $auto_facilities = array_map('trim', explode(',', $service['data']['auto_facilities']));
}

if (!empty($service['data']['mannual_facilities'])) {
    $mannual_facilities = array_map('trim', explode(',', $service['data']['mannual_facilities']));
}


?>

<head>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/emojionearea/3.4.2/emojionearea.min.css"/>
<link rel="stylesheet" href="../../css/addsettings.css?v=<?php echo time(); ?>">
<title>Vehicle For Sell Advertisement Edit | Adwire.lk</title>

</head>

<?php include('includes/navbar.php'); 
$old_input = $_SESSION['old_input'] ?? [];
?>

<body>
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-car"></i> Vehicle For Sale Advertisement Edit</h1>
            <a href="adminpanel.php">
              <button class="back-btn">
                 Back To Dashboard<i class="fas fa-arrow-right"></i>
             </button>
            </a>
        </div>

        <div class="step-counter">
            Step <span class="current-step" id="current-step">1</span> of 3
        </div>

        <div class="stepper">
            <div class="progress-line" id="progress-line"></div>
            <div class="step active" id="step1-indicator">
                <div class="step-number">1</div>
                <div class="step-label">Basic Info & Images</div>
            </div>
            <div class="step" id="step2-indicator">
                <div class="step-number">2</div>
                <div class="step-label">Location</div>
            </div>
            <div class="step" id="step3-indicator">
                <div class="step-number">3</div>
                <div class="step-label">Facilities & Submit</div>
            </div>
        </div>

        <form id="vehicle-form" action="code.php" method="POST" enctype="multipart/form-data">
            
            <input type="hidden" name="vehicle_ad_id" value="<?= $service['data']['vehicle_ad_id']; ?>" required>
            <input type="hidden" name="table" value="<?= $table;?>" required>

            <!-- Step 1: Basic Information & Images -->
            <div class="step-content active" id="step1">
<div class="row">

 <div class="col-md-6">
        <div class="form-group">
            <label for="vehicle-name" class="required">Advertisement Name</label>
            <input type="text" name="name" id="vehicle-name" class="form-control" value="<?= $service['data']['name']; ?>" placeholder="Example: Toyota CHR...">
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group">

            <?php 
                $selected_vehicle_category = html_entity_decode($service['data']['vehicle_ad_category'] ?? ''); 
            
                // Sinhala → English map
                $si_to_en = [
                    "මෝටර් රථ" => "Car",
                    "ත්‍රිරෝද රථ" => "Three-Wheelers (Tuk-Tuks)",
                    "යතුරුපැදි සහ ස්කූටරය" => "Motorcycles and Scooters",
                    "වෑන් රථ" => "Van",
                    "SUV රථ" => "SUV",
                    "පිකප් රථ" => "Pickup",
                    "Minibus" => "Minibus",
                    "Minivan" => "Minivan",
                    "ට්‍රක් රථ" => "Truck",
                    "කෘෂිකාර්මික රථ" => "Agricultural Vehicle",
                    "ඉදිකිරීම් රථ" => "Construction Vehicle",
                    "ෆෝක්ලිෆ්ට් රථ" => "Forklift",
                    "ට්රේලරය" => "Trailer",
                    "බෝට්ටු" => "Boat",
                    "උප මාදිලි නාමය" => "Edition Of Vehicle",
                    "ATV" => "ATV",
                    "ගොල්ෆ් රථ" => "Golf Cart",
                    "කැරවාන්" => "Caravan",
                    "ට්‍රැක්ටරය" => "Tractor",
                    "වෙනත්"  => "Other"
                ];
            
                // Convert Sinhala → English if needed
                if (isset($si_to_en[$selected_vehicle_category])) {
                    $selected_vehicle_category = $si_to_en[$selected_vehicle_category];
                }
            ?>
        
            <label for="vehicle_ad_category" class="required">
                Select Vehicle Type
            </label>
        
            <select name="vehicle_ad_category" id="vehicle_ad_category" class="form-control" required>
                <option value="">Select Vehicle Type</option>
                <option value="Car" <?= $selected_vehicle_category == 'Car' ? 'selected' : '' ?>>Car</option>
                <option value="Three-Wheelers (Tuk-Tuks)" <?= $selected_vehicle_category == 'Three-Wheelers (Tuk-Tuks)' ? 'selected' : '' ?>>Three-Wheelers (Tuk-Tuks)</option>
                <option value="Motorcycles and Scooters" <?= $selected_vehicle_category == 'Motorcycles and Scooters' ? 'selected' : '' ?>>Motorcycles and Scooters</option>
                <option value="Van" <?= $selected_vehicle_category == 'Van' ? 'selected' : '' ?>>Van</option>
                <option value="SUV" <?= $selected_vehicle_category == 'SUV' ? 'selected' : '' ?>>SUV</option>
                <option value="Minibus" <?= $selected_vehicle_category == 'Minibus' ? 'selected' : '' ?>>Minibus</option>
                <option value="Minivan" <?= $selected_vehicle_category == 'Minivan' ? 'selected' : '' ?>>Minivan</option>
                <option value="Pickup" <?= $selected_vehicle_category == 'Pickup' ? 'selected' : '' ?>>Pickup</option>
                <option value="Truck" <?= $selected_vehicle_category == 'Truck' ? 'selected' : '' ?>>Truck</option>
                <option value="Lorry" <?= $selected_vehicle_category == 'Lorry' ? 'selected' : '' ?>>Lorry</option>
                <option value="Bus" <?= $selected_vehicle_category == 'Bus' ? 'selected' : '' ?>>Bus</option>
                <option value="Agricultural Vehicle" <?= $selected_vehicle_category == 'Agricultural Vehicle' ? 'selected' : '' ?>>Agricultural Vehicle</option>
                <option value="Tractor" <?= $selected_vehicle_category == 'Tractor' ? 'selected' : '' ?>>Tractor</option>
                <option value="Construction Vehicle" <?= $selected_vehicle_category == 'Construction Vehicle' ? 'selected' : '' ?>>Construction Vehicle</option>
                <option value="Forklift" <?= $selected_vehicle_category == 'Forklift' ? 'selected' : '' ?>>Forklift</option>
                <option value="Trailer" <?= $selected_vehicle_category == 'Trailer' ? 'selected' : '' ?>>Trailer</option>
                <option value="Boat" <?= $selected_vehicle_category == 'Boat' ? 'selected' : '' ?>>Boat</option>
                <option value="ATV" <?= $selected_vehicle_category == 'ATV' ? 'selected' : '' ?>>ATV</option>
                <option value="Golf Cart" <?= $selected_vehicle_category == 'Golf Cart' ? 'selected' : '' ?>>Golf Cart</option>
                <option value="Caravan" <?= $selected_vehicle_category == 'Caravan' ? 'selected' : '' ?>>Caravan</option>
                <option value="Other" <?= $selected_vehicle_category == 'Other' ? 'selected' : '' ?>>Other</option>
            </select>
        </div>
    </div>

</div>

<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label for="brand" class="required">Brand Name</label>
            
            <!-- Brand Dropdown -->
            <select name="brand" id="brand" class="form-control" data-live-search="true" required>
                <option value="">Select Brand</option>
            </select>
            <input type="text" name="other_brand" id="other_brand" class="form-control"
                   placeholder="Enter Brand Manually" 
                   value="<?php echo ($service['data']['vehicle_ad_brand'] ?? ''); ?>"
                   style="display:none;">
        </div>

        <!-- Hidden element to pass PHP brand value to JavaScript -->
        <span id="saved-brand-value" style="display:none;"><?php echo ($service['data']['vehicle_ad_brand'] ?? ''); ?></span>

        <script>
        (function() {
            const brandOptions = {
        "Car": [
        "Toyota", "Honda", "Nissan", "Suzuki", "Mazda", "Mitsubishi", "Subaru",
        "Daihatsu", "Isuzu", "Hyundai", "Kia", "Proton", "Perodua",
        "Micro", "DFSK", "Chery", "Geely", "Haval", "Great Wall", "BYD",
        "MG", "Wuling", "Jetour", "BAIC", "FAW", "JAC", "Dongfeng",
        "Maxus", "Zotye", "Forthing", "Leapmotor", "Neta", "Xpeng", "Zeekr",
        "Tesla", "VinFast",

        "Mercedes-Benz", "BMW", "Audi", "Volkswagen", "Skoda", "SEAT",
        "Porsche", "Mini", "Smart", "Volvo", "Jaguar", "Land Rover",
        "Lexus", "Infiniti", "Acura", "Genesis",

        "Ford", "Chevrolet", "Jeep", "Dodge", "Chrysler", "Cadillac",
        "Lincoln", "GMC", "Buick",

        "Peugeot", "Renault", "Citroen", "Fiat", "Alfa Romeo",
        "Opel", "Dacia",

        "Mahindra", "Tata", "Ashok Leyland",

        "Bentley", "Rolls-Royce", "Ferrari", "Lamborghini",
        "Maserati", "Aston Martin", "McLaren"
    ],

    "Motorcycles and Scooters": [
        "Honda", "Yamaha", "Suzuki", "Bajaj", "TVS", "Hero",
        "Royal Enfield", "KTM", "Kawasaki", "Benelli",
        "CFMoto", "Aprilia", "Vespa", "Piaggio",
        "KTM", "Ducati", "Harley-Davidson", "BMW Motorrad",
        "Triumph", "Indian", "MV Agusta", "Moto Guzzi",
        "Keeway", "Zontes", "Loncin", "Lifan",
        "NIU", "Super Soco", "Yadea", "Ather"
    ],

    "Three-Wheelers (Tuk-Tuks)": [
        "Bajaj",
        "TVS King",
        "Piaggio Ape",
        "Mahindra",
        "Mahindra Treo",
        "Atul",
        "Kinetic"
    ],

    "Van": [
        "Toyota", "Nissan", "Mitsubishi", "Suzuki",
        "Hyundai", "Kia", "Mazda",
        "Micro", "DFSK", "Maxus", "Foton",
        "JAC", "BAIC", "Dongfeng"
    ],

    "SUV": [
        "Toyota", "Nissan", "Honda", "Mitsubishi",
        "Suzuki", "Mazda", "Subaru",
        "Hyundai", "Kia", "Ford",
        "Jeep", "Land Rover", "Volvo",
        "Mercedes-Benz", "BMW", "Audi",
        "Lexus", "Tesla", "BYD",
        "MG", "Haval", "Great Wall",
        "Mahindra", "DFSK", "Chery",
        "Geely", "Jetour"
    ],

    "Cab": [
        "Toyota", "Nissan", "Honda", "Suzuki",
        "Hyundai", "Kia", "Mazda",
        "Mitsubishi", "BYD", "MG",
        "Tesla", "Micro", "DFSK"
    ],

    "Pickup": [
        "Toyota", "Nissan", "Mitsubishi",
        "Mazda", "Ford", "Isuzu",
        "Mahindra", "Tata",
        "JAC", "Foton",
        "Great Wall"
    ],

    "Minibus": [
        "Toyota", "Nissan", "Hyundai",
        "Kia", "Foton", "Micro",
        "DFSK", "JAC", "Maxus",
        "Ashok Leyland"
    ],

    "Minivan": [
        "Toyota", "Nissan", "Suzuki",
        "Hyundai", "Kia", "Mazda",
        "Micro", "DFSK"
    ],

    "Truck": [
        "Isuzu", "Hino", "Mitsubishi Fuso",
        "Tata", "Ashok Leyland",
        "Foton", "JAC", "FAW",
        "Dongfeng", "Howo",
        "Sinotruk", "Shaanxi",
        "CAMC", "Eicher",
        "Mahindra"
    ],

    "Lorry": [
        "Isuzu", "Hino", "Mitsubishi Fuso",
        "Tata", "Ashok Leyland",
        "Foton", "JAC", "FAW",
        "Dongfeng", "Howo",
        "Sinotruk", "Shaanxi",
        "CAMC", "Eicher",
        "Mahindra"
    ],

    "Bus": [
        "Ashok Leyland",
        "Tata",
        "Hino",
        "Isuzu",
        "Mitsubishi Fuso",
        "Hyundai",
        "Yutong",
        "King Long",
        "Golden Dragon",
        "Foton",
        "JAC",
        "Dongfeng"
    ],

    "Agricultural Vehicle": [
        "Kubota",
        "Yanmar",
        "Mahindra",
        "Sonalika",
        "John Deere",
        "New Holland",
        "Massey Ferguson",
        "Swaraj",
        "Escorts"
    ],

    "Tractor": [
        "Mahindra",
        "Kubota",
        "Yanmar",
        "John Deere",
        "New Holland",
        "Sonalika",
        "Massey Ferguson",
        "Swaraj",
        "Escorts"
    ],

    "Construction Vehicle": [
        "JCB",
        "Caterpillar",
        "Komatsu",
        "Hitachi",
        "Volvo CE",
        "Sany",
        "Doosan",
        "Hyundai",
        "Kobelco",
        "XCMG",
        "LiuGong",
        "Zoomlion",
        "Case"
    ],

    "Forklift": [
        "Toyota",
        "Nissan",
        "Hyundai",
        "Mitsubishi",
        "Komatsu",
        "Heli",
        "Hangcha",
        "Doosan",
        "TCM",
        "Tailift"
    ],

    "Boat": [
        "Yamaha",
        "Suzuki Marine",
        "Honda Marine",
        "Mercury",
        "Tohatsu",
        "Evinrude"
    ],

    "ATV": [
        "Polaris",
        "CFMoto",
        "Honda",
        "Yamaha",
        "Suzuki",
        "Kawasaki",
        "Can-Am"
    ],

    "Trailer": [
        "Custom",
        "Fuso",
        "Tata"
    ],

    "Golf Cart": [
        "Yamaha",
        "Club Car",
        "EZ-GO",
        "Star EV"
    ],

    "Caravan": [
        "Bailey",
        "Swift",
        "Adria",
        "Custom"
        
    ],
                "Other": ["Other"]
            };
        
            // Function to populate brand dropdown
            function populateBrands(category, selectedBrand = '') {
                const brandDropdown = document.getElementById('brand');
                
                if (!brandDropdown) {
                    console.error('Brand dropdown not found');
                    return;
                }
                
                // Reset options
                brandDropdown.innerHTML = '<option value="">Select Brand</option>';
        
                // Load category-specific brands
                if (brandOptions[category]) {
                    brandOptions[category].forEach(brand => {
                        const isSelected = brand === selectedBrand ? 'selected' : '';
                        brandDropdown.innerHTML += `<option value="${brand}" ${isSelected}>${brand}</option>`;
                    });
                }
        
                // Add "Other" option
                const isOtherSelected = selectedBrand === 'Other' ? 'selected' : '';
                brandDropdown.innerHTML += `<option value="Other" ${isOtherSelected}>Other</option>`;
        
                // Refresh bootstrap-select if available
                if (typeof $ !== 'undefined' && typeof $.fn.selectpicker !== 'undefined') {
                    $('#brand').selectpicker('destroy');
                    $('#brand').selectpicker({
                        liveSearch: true,
                        style: 'form-control'
                    });
                    $('#brand').selectpicker('refresh');
                }
        
                // Show/hide other brand input based on selection
                const otherBrandInput = document.getElementById('other_brand');
                if (otherBrandInput) {
                    if (selectedBrand === 'Other') {
                        otherBrandInput.style.display = 'block';
                        otherBrandInput.required = true;
                    } else {
                        otherBrandInput.style.display = 'none';
                        otherBrandInput.required = false;
                    }
                }
            }
        
            // Initialize when DOM is ready
            function initializeBrandDropdown() {
                const categoryDropdown = document.getElementById('vehicle_ad_category');
                const brandDropdown = document.getElementById('brand');
                const otherBrandInput = document.getElementById('other_brand');
                
                if (!categoryDropdown || !brandDropdown) {
                    console.error('Required elements not found');
                    return;
                }
        
                console.log('Initializing brand dropdown...');
                
                // Get saved values from hidden span element
                const savedCategory = categoryDropdown.value;
                const savedBrandElement = document.getElementById('saved-brand-value');
                const savedBrand = savedBrandElement ? savedBrandElement.textContent.trim() : '';
                
                console.log('Saved category:', savedCategory);
                console.log('Saved brand:', savedBrand);
        
                // Load brands if category is already selected (for edit form)
                if (savedCategory && savedBrand) {
                    populateBrands(savedCategory, savedBrand);
                } else if (savedCategory) {
                    populateBrands(savedCategory);
                }
                
                // Initialize bootstrap-select AFTER populating brands
                if (typeof $ !== 'undefined' && typeof $.fn.selectpicker !== 'undefined') {
                    $('#brand').selectpicker({
                        liveSearch: true,
                        style: 'form-control'
                    });
                    // Refresh to show the selected value
                    $('#brand').selectpicker('refresh');
                }
        
                // Category change event
                categoryDropdown.addEventListener('change', function() {
                    console.log('Category changed to:', this.value);
                    populateBrands(this.value);
                });
        
                // Brand change event
                brandDropdown.addEventListener('change', function() {
                    console.log('Brand changed to:', this.value);
                    if (otherBrandInput) {
                        if (this.value === 'Other') {
                            otherBrandInput.style.display = 'block';
                            otherBrandInput.required = true;
                        } else {
                            otherBrandInput.style.display = 'none';
                            otherBrandInput.required = false;
                            otherBrandInput.value = '';
                        }
                    }
                });
            }
        
            // Wait for DOM to be fully loaded
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initializeBrandDropdown);
            } else {
                // DOM already loaded
                initializeBrandDropdown();
            }
        })();
        </script>
    </div>


                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="" class="required">Vehicle Model </label>
                            <input type="text" name="model" placeholder="Example: Axio, Caravan, Pulsar 150, RE (4-stroke), FZ-S" id="model" value="<?= $service['data']['model']; ?>" class="form-control" required>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                           <label for="rooms">Edition Name</label>
                            <input type="text" id="Vehicle_Edition" placeholder="Example: RS / ST / R-Line / AMG / M Sport" name="Vehicle_Edition" class="form-control" placeholder="Example: RS / ST / R-Line / AMG / M Sport" id="Vehicle_Edition" value="<?= $service['data']['Vehicle_Edition']; ?>">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <?php $selected_Fuel_Type = html_entity_decode($service['data']['Fuel_Type'] ?? ''); ?>
                             
                                                     <?php
                                                         $si_to_en = [
                                                          "පෙට්‍රල්" => "Petrol",
                                                          "ඩීසල්" => "Diesel",
                                                          "දෙමුහුන්" => "Hybrid",
                                                          "ප්ලග්-ඉන් හයිබ්‍රිඩ්" => "Plug-in Hybrid",
                                                          "විද්‍යුත්" => "Electric",
                                                          "CNG ඉන්ධන" => "CNG",
                                                         ];
                                                         
                                                         // Convert Sinhala to English if found
                                                         if (isset($si_to_en[$selected_Fuel_Type])) {
                                                             $selected_Fuel_Type = $si_to_en[$selected_Fuel_Type];
                                                         }
                                                     ?>
                             <label for="Fuel_Type" class="required">Select Engine Fuel </label>
                             <select name="Fuel_Type" id="Fuel_Type" class="form-control" required>
                                 <option value="">Select Engine Fuel</option>
                                 <option value="Petrol" <?= $selected_Fuel_Type == 'Petrol' ? 'selected' : '' ?>>Petrol</option>
                                 <option value="Diesel" <?= $selected_Fuel_Type == 'Diesel' ? 'selected' : '' ?>>Diesel</option>
                                 <option value="Hybrid" <?= $selected_Fuel_Type == 'Hybrid' ? 'selected' : '' ?>>Hybrid</option>
                                 <option value="Plug-in Hybrid" <?= $selected_Fuel_Type == 'Plug-in Hybrid' ? 'selected' : '' ?>>Plug-in Hybrid</option>
                                 <option value="Electric" <?= $selected_Fuel_Type == 'Electric' ? 'selected' : '' ?>>Electric</option>
                                 <option value="CNG" <?= $selected_Fuel_Type == 'CNG' ? 'selected' : '' ?>>CNG</option>
                           
                             </select>
                        </div>
                    </div>
                </div> 

                <div class="row">

                    <div class="col-md-6">
                            <div class="form-group" class="required">
                                <label for="" class="required">Manufacture Year </label>
                                <input type="text" name="manufactured_year" placeholder="Example : 2025" id="manufactured_year" class="form-control" value="<?= $service['data']['vehicle_ad_manufactured_year']; ?>">
                            </div>
                    </div>
    
                    <div class="col-md-6">
                            <div class="form-group">
                                <?php $selected_Condition = html_entity_decode($service['data']['vehicle_ad_condition'] ?? ''); ?>
                                    <?php
                                        $si_to_en = [
                                         "පාවිච්චි කරන ලද" => "Used",
                                         "අලුත්" => "Brand New",
                                         "යළි සැකසූ" => "Reconditioned",
                                        ];
                                        
                                        // Convert Sinhala to English if found
                                        if (isset($si_to_en[$selected_Condition])) {
                                            $selected_Condition = $si_to_en[$selected_Condition];
                                        }
                                    ?>
                                 <label for="Fuel_Type" class="required">Select Condition </label>
                                 <select name="condition" id="condition" class="form-control" required>
                                     <option value="">Select Condition</option>
                                     <option value="Used" <?= $selected_Condition == 'Used' ? 'selected' : '' ?>>Used</option>
                                     <option value="Brand New" <?= $selected_Condition == 'Brand New' ? 'selected' : '' ?>>Brand New</option>
                                     <option value="Reconditioned" <?= $selected_Condition == 'Reconditioned' ? 'selected' : '' ?>>Reconditioned</option>
                                 </select>
                            </div>
                    </div> 
                </div> 

               <div class="row">
                        <div class="col-md-6">
                            <div class="form-group" class="required">
                                <?php $selected_transmission = html_entity_decode($service['data']['vehicle_ad_transmission'] ?? ''); ?>
            
                                   <?php
                                       $si_to_en = [
                                        "ස්වයංක්රීය ගියර්" => "Auto",
                                        "කායික ගියර්" => "Manual ",
                                        "ටිප්ටොනික්" => "Tiptronic",
                                       ];
                                       
                                       // Convert Sinhala to English if found
                                       if (isset($si_to_en[$selected_transmission])) {
                                           $selected_transmission = $si_to_en[$selected_transmission];
                                       }
                                   ?>
                                 <label for="Fuel_Type" class="required">Select Transmission </label>
                                    <select name="transmission" id="transmission" class="form-control" required>
                                        <option value="">Select Transmission</option>
                                        <option value="Auto " <?= $selected_transmission == 'Auto' ? 'selected' : '' ?>>Auto </option>
                                        <option value="Manual " <?= $selected_transmission == 'Manual' ? 'selected' : '' ?>>Manual </option>
                                        <option value="Tiptronic" <?= $selected_transmission == 'Tiptronic' ? 'selected' : '' ?>>Tiptronic</option>
                                     </select> 
                            </div>
                        </div>
          

                        <div class="col-md-6">
                            <div class="form-group" class="required">
                                 <label for="" class="required">Engine Capasity  </label>
                                 <input type="text" name="engine_capasity" placeholder="Example: 155cc"  id="engine_capasity" class="form-control" value="<?= $service['data']['vehicle_ad_engine_capasity']; ?>" required>
                            </div>
                        </div>
                 </div>
      
                <div class="row">
                        <div class="col-md-6">
                             <div class="form-group" class="required">
                                <label for="meta_keyword">Mileage driven </label>
                                <input type="text" name="Mileages" id="Mileages" placeholder="Example: 100km" class="form-control" value="<?= $service['data']['vehicle_ad_milages']; ?>" required>
                             </div>
                         </div>
     
                         <div class="col-md-6">
                             <div class="form-group" class="required">
                                 <label for="price" class="required">Price</label>
                                 <input type="text" id="price" name="product_price" placeholder="Example: 10 000000.00" class="form-control" value="<?= $service['data']['price']; ?>" placeholder="Example: 10 Million">
                             </div>
                         </div>          
                </div>
                
                <div class="row">

                   <div class="col-md-12">
                          <?php include 'editformimage.php'; ?>
                        </div>
                  
                </div>


                <div class="btn-group">
                    <div></div>
                    <button type="button" class="btn btn-next" id="firstnext" onclick="nextStep(2)">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>

            <!-- Step 2: Location -->
            <div class="step-content" id="step2">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <?php $selected_distric = html_entity_decode($service['data']['district'] ?? ''); ?>
                             
                                                     <?php
                                                         $si_to_en = [
                                                          "යාපනය" => "Jaffna",
                                                          "කිලිනොච්චි" => "Kilinochchi",
                                                          "මන්නාරම" => "Mannar",
                                                          "මුලතිව්" => "Mullaitivu",
                                                          "වවුනියාව" => "Vavuniya",
                                                          "පුත්තලම" => "Puttalam",
                                                          "කුරුණෑගල" => "Kurunegala",
                                                          "ගම්පහ" => "Gampaha",
                                                          "කොළඹ" => "Colombo",
                                                          "කළුතර" => "Kalutara",
                                                          "අනුරාධපුර" => "Anuradhapura",
                                                          "පොළොන්නරුව" => "Polonnaruwa",
                                                          "මාතලේ" => "Matale",
                                                          "මහනුවර" => "Kandy",
                                                          "නුවරඑළිය" => "Nuwara Eliya",
                                                          "කෑගල්ල" => "Kegalle",
                                                          "රත්නපුර" => "Ratnapura",
                                                          "ත්‍රිකුණාමලය" => "Trincomalee",
                                                          "මඩකලපුව" => "Batticaloa",
                                                          "අම්පාර" => "Ampara",
                                                          "බදුල්ල" => "Badulla",
                                                          "මොණරාගල" => "Monaragala",
                                                          "හම්බන්තොට" => "Hambantota",
                                                          "මාතර" => "Matara",
                                                          "ගාල්ල" => "Galle",
                             
                                                         ];
                                                         
                                                         // Convert Sinhala to English if found
                                                         if (isset($si_to_en[$selected_distric])) {
                                                             $selected_distric = $si_to_en[$selected_distric];
                                                         }
                                                     ?>
                             <label for="distric" class="required">Select District </label>
                             <select name="distric" id="distric" class="form-control" required>
                                 <option value="">Select District</option>
                                 <option value="Ampara" <?= $selected_distric == 'Ampara' ? 'selected' : '' ?>>Ampara</option>
                                 <option value="Anuradhapura" <?= $selected_distric == 'Anuradhapura' ? 'selected' : '' ?>>Anuradhapura</option>
                                 <option value="Badulla" <?= $selected_distric == 'Badulla' ? 'selected' : '' ?>>Badulla</option>
                                 <option value="Batticaloa" <?= $selected_distric == 'Batticaloa' ? 'selected' : '' ?>>Batticaloa</option>
                                 <option value="Colombo" <?= $selected_distric == 'Colombo' ? 'selected' : '' ?>>Colombo</option>
                                 <option value="Galle" <?= $selected_distric == 'Galle' ? 'selected' : '' ?>>Galle</option>
                                 <option value="Gampaha" <?= $selected_distric == 'Gampaha' ? 'selected' : '' ?>>Gampaha</option>
                                 <option value="Hambantota" <?= $selected_distric == 'Hambantota' ? 'selected' : '' ?>>Hambantota</option>
                                 <option value="Jaffna" <?= $selected_distric == 'Jaffna' ? 'selected' : '' ?>>Jaffna</option>
                                 <option value="Kalutara" <?= $selected_distric == 'Kalutara' ? 'selected' : '' ?>>Kalutara</option>
                                 <option value="Kandy" <?= $selected_distric == 'Kandy' ? 'selected' : '' ?>>Kandy</option>
                                 <option value="Kegalle" <?= $selected_distric == 'Kegalle' ? 'selected' : '' ?>>Kegalle</option>
                                 <option value="Kilinochchi" <?= $selected_distric == 'Kilinochchi' ? 'selected' : '' ?>>Kilinochchi</option>
                                 <option value="Kurunegala" <?= $selected_distric == 'Kurunegala' ? 'selected' : '' ?>>Kurunegala</option>
                                 <option value="Mannar" <?= $selected_distric == 'Mannar' ? 'selected' : '' ?>>Mannar</option>
                                 <option value="Matale" <?= $selected_distric == 'Matale' ? 'selected' : '' ?>>Matale</option>
                                 <option value="Matara" <?= $selected_distric == 'Matara' ? 'selected' : '' ?>>Matara</option>
                                 <option value="Monaragala" <?= $selected_distric == 'Monaragala' ? 'selected' : '' ?>>Monaragala</option>
                                 <option value="Mullaitivu" <?= $selected_distric == 'Mullaitivu' ? 'selected' : '' ?>>Mullaitivu</option>
                                 <option value="Nuwara Eliya" <?= $selected_distric == 'Nuwara Eliya' ? 'selected' : '' ?>>Nuwara Eliya</option>
                                 <option value="Polonnaruwa" <?= $selected_distric == 'Polonnaruwa' ? 'selected' : '' ?>>Polonnaruwa</option>
                                 <option value="Puttalam" <?= $selected_distric == 'Puttalam' ? 'selected' : '' ?>>Puttalam</option>
                                 <option value="Ratnapura" <?= $selected_distric == 'Ratnapura' ? 'selected' : '' ?>>Ratnapura</option>
                                 <option value="Trincomalee" <?= $selected_distric == 'Trincomalee' ? 'selected' : '' ?>>Trincomalee</option>
                                 <option value="Vavuniya" <?= $selected_distric == 'Vavuniya' ? 'selected' : '' ?>>Vavuniya</option>
                             </select>

                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="nearest-town" class="required">Nearest Town</label>
                            <input type="text" name="vehicle_ad_nearest_town" id="nearest-town" value="<?= $service['data']['vehicle_ad_nearest_town']; ?>" class="form-control" placeholder="Example: Colombo" required>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="address">Pickup Address</label>
                    <input type="text" id="address" name="Address" class="form-control" value="<?= $service['data']['vehicle_ad_address']; ?>" placeholder="Example: 123 Galle Road, Colombo 03">
                </div>

                <?php include('editgooglemap.php') ?>

                <div class="btn-group">
                    <button type="button" class="btn btn-prev" onclick="prevStep(1)"><i class="fas fa-arrow-left"></i> Go Back</button>
                    <button type="button" class="btn btn-next" onclick="nextStep(3)">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>

            <!-- Step 3: Facilities, Other Details & Submit -->
        <div class="step-content" id="step3">
          <div class="form-group">
              <label>Add Facilities</label>
              <div class="existing-tags-box">
                  <?php foreach ($existingTags as $tag): ?>
                      <label class="tag-checkbox">
                          <input type="checkbox"
                                 class="existing-tag"
                                 name="auto_facilities[]"
                                 value="<?= ($tag) ?>"
                                 <?= in_array($tag, $auto_facilities) ? 'checked' : '' ?>>
                          <?= ($tag) ?>
                      </label>
                  <?php endforeach; ?>
              </div>
          </div>
              
          <!-- Manual Tags -->
          <div class="form-group">
             <label>Add Custom Facilities</label>
            
                <div class="tag-input-box">
                    <div id="tag-container"></div>
            
                    <input type="hidden" id="manual_facilities_hidden" name="manual_facilities">
            
                    <input type="text" id="tag-input" placeholder="Type and press Enter">
            
                    <div style="display:flex; gap:8px; margin-top:8px;">
                        <button type="button" id="add-tag-btn">Add</button>
                    </div>
                </div>
            </div>
                
            <input type="hidden" name="tags" id="tags-hidden">

                <div class="form-group">
                    <label for="status">Status (Checked=Hidden, Unchecked=Visible)</label><br>
                    <input type="checkbox" name="status" id="status" style="width:30px; height:30px;"<?= $service['data']['status'] == 1 ? 'checked' : ''; ?>>
                </div>

                <!-- Other Details - Moved from Step 4 -->
                <div class="form-group">
                    <label for="description">Other Details</label>
                    <textarea id="description" name="other_detail" class="form-control" rows="6" placeholder="Describe your vehicle in detail..."><?=$service['data']['vehicle_ad_other_detail']; ?></textarea>
                </div>

                <div class="success-message" id="success-message">
                    <i class="fas fa-check-circle"></i> Your advertisement has been successfully updated!
                </div>

                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">

                <?php include('custormer_update_detail.php') ?>

                <div class="btn-group">
                    <button type="button" class="btn btn-prev" onclick="prevStep(2)"><i class="fas fa-arrow-left"></i> Go Back</button>
                    <button type="submit" name="vehicleupdateService" class="btn btn-submit">Update Advertisement <i class="fas fa-car"></i></button>
                </div>
            </div>
        </form>
    </div>

    <div class="loading-popup" id="loading-popup">
        <div class="loading-content">
            <div class="spinner"></div>
            <h3>Updating Your Advertisement</h3>
            <p>This may take up to 2 minutes. Please don't refresh or close the page.</p>
        </div>
    </div>

    <script>
        let currentStep = 1;
        const totalSteps = 3; 
        const tagInput = document.getElementById('tag-input');
        const imageInput = document.getElementById('images');
        const imagePreview = document.getElementById('image-preview');
        const currentStepElement = document.getElementById('current-step');
        const progressLine = document.getElementById('progress-line');
        const completedSteps = new Set();

        // Initialize the form
        document.addEventListener('DOMContentLoaded', function() {
            updateStepCounter();
            updateProgressLine();
            
            // Add tag on Enter key press
            tagInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    addTag(this.value);
                    this.value = '';
                }
            });
        });

        function scrollToTop() {
           window.scrollTo({
               top: 0,
               behavior: "smooth"
           });
        }

        document.addEventListener('DOMContentLoaded', function() {
        updateStepCounter();
        updateProgressLine();
        
        // Load existing manual facilities
        const mannualFacilitiesStr = '<?= implode(',', $mannual_facilities); ?>';
        if (mannualFacilitiesStr) {
            manualTags = mannualFacilitiesStr.split(',').map(t => t.trim()).filter(t => t);
            renderManualTags();
        }
        
        // Update hidden inputs with existing data
        updateHiddenInputs();
        
        // Add tag on Enter key press
        const tagInput = document.getElementById('tag-input');
        if (tagInput) {
            tagInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    let tag = this.value.trim();
                    if (tag !== "" && !manualTags.includes(tag)) {
                        manualTags.push(tag);
                        addManualTag(tag);
                        updateHiddenInputs();
                    }
                    this.value = '';
                }
            });
        }
    });

        // Navigation functions
        function nextStep(step) {
            if (validateStep(currentStep)) {
                completedSteps.add(currentStep);
                document.getElementById(`step${currentStep}-indicator`).classList.add('completed');
        
                document.getElementById(`step${currentStep}`).classList.remove('active');
                document.getElementById(`step${currentStep}-indicator`).classList.remove('active');
        
                currentStep = step;
        
                document.getElementById(`step${currentStep}`).classList.add('active');
                document.getElementById(`step${currentStep}-indicator`).classList.add('active');
        
                updateStepCounter();
                updateProgressLine();
        
                scrollToTop();
            }
        }

        function prevStep(step) {
            document.getElementById(`step${currentStep}`).classList.remove('active');
            document.getElementById(`step${currentStep}-indicator`).classList.remove('active');
        
            currentStep = step;
        
            document.getElementById(`step${currentStep}`).classList.add('active');
            document.getElementById(`step${currentStep}-indicator`).classList.add('active');
        
            updateStepCounter();
            updateProgressLine();
        
            scrollToTop();
        }

        function updateStepCounter() {
            currentStepElement.textContent = currentStep;
        }

        function updateProgressLine() {
            const stepWidth = 100 / (totalSteps - 1);
            const progressWidth = (currentStep - 1) * stepWidth;
            progressLine.style.width = `${progressWidth}%`;
        }

        // Form validation
function validateStep(step) {
    let isValid = true;
    
    if (step === 1) {
        const name = document.getElementById('vehicle-name').value;
        const vehicle_ad_category = document.getElementById('vehicle_ad_category').value;
        const brand = document.getElementById('brand').value;
        const model = document.getElementById('model').value;
        const Fuel_Type = document.getElementById('Fuel_Type').value;
        const manufactured_year = document.getElementById('manufactured_year').value;
        const condition = document.getElementById('condition').value;
        const transmission = document.getElementById('transmission').value;
        const engine_capasity = document.getElementById('engine_capasity').value;
        const price = document.getElementById('price').value;
        
        // Check if there are ANY images (existing OR new)
        const existingImageCount = document.querySelectorAll('#image-preview .existing-image').length;
        const newImageCount = document.querySelectorAll('#image-preview .new-image').length;
        const totalImages = existingImageCount + newImageCount;
        
        if (!name) {
            alert('Please enter an advertisement name');
            isValid = false;
        } else if (!vehicle_ad_category) {
            alert('Please select a vehicle category');
            isValid = false;
        }else if (!brand) {
            alert('Please enter a brand');
            isValid = false;
        }else if (!model) {
            alert('Please enter a model');
            isValid = false;
        }else if (!Fuel_Type) {
            alert('Please select a fuel type');
            isValid = false;
        }else if (!manufactured_year) {
            alert('Please enter a manufactured year');
            isValid = false;
        }else if (!condition) {
            alert('Please select a condition');
            isValid = false;
        }else if (!transmission) {
            alert('Please select a transmission');
            isValid = false;
        }else if (!engine_capasity) {
            alert('Please enter a engine capasity');
            isValid = false;
        }else if (!price) {
            alert('Please enter a price');
            isValid = false;
        } else if (totalImages === 0) {
            alert('Please upload at least one image');
            isValid = false;
        }
    } else if (step === 2) {
        const district = document.getElementById('distric').value;
        const town = document.getElementById('nearest-town').value;
        
        if (!district) {
            alert('Please select a district');
            isValid = false;
        } else if (!town) {
            alert('Please enter the nearest town');
            isValid = false;
        }
    }
    
    return isValid;
}

// Function to update the required attribute of the image input
function updateImageInputRequired() {
    const imageInput = document.getElementById('images');
    const existingImageCount = document.querySelectorAll('#image-preview .existing-image').length;
    const newImageCount = document.querySelectorAll('#image-preview .new-image').length;
    const totalImages = existingImageCount + newImageCount;
    
    // Only require images if there are NO existing images
    imageInput.required = (totalImages === 0);
}

// Call this on page load to set initial state
document.addEventListener('DOMContentLoaded', function() {
    updateImageInputRequired();
    updateInfoDisplay();
});

    //tag manage
    let manualTags = [];

    const input = document.getElementById("tag-input");
    const container = document.getElementById("tag-container");
    const addBtn = document.getElementById("add-tag-btn");
    const manualHidden = document.getElementById("manual_facilities_hidden");
    const tagsHidden = document.getElementById("tags-hidden");
    
    /* Add tag function */
    function addTag(tag) {
        tag = tag.trim();
        if (tag === "" || manualTags.includes(tag)) return;
    
        manualTags.push(tag);
        renderManualTags();
        updateHiddenInputs();
    }
    
    /* Enter key support */
    input.addEventListener("keypress", function (e) {
        if (e.key === "Enter") {
            e.preventDefault();
            addTag(input.value);
            input.value = "";
        }
    });
    
    /* 🔥 ADD BUTTON SUPPORT */
    addBtn.addEventListener("click", function () {
        addTag(input.value);
        input.value = "";
    });
    
    /* Render tags */
    function renderManualTags() {
        container.innerHTML = "";
        manualTags.forEach(tag => {
            const tagEl = document.createElement("div");
            tagEl.className = "tag";
            tagEl.innerHTML = `
                ${tag}
                <span class="remove" onclick="removeTag('${tag}')">&times;</span>
            `;
            container.appendChild(tagEl);
        });
    }
    
    /* Remove tag */
    function removeTag(tag) {
        manualTags = manualTags.filter(t => t !== tag);
        renderManualTags();
        updateHiddenInputs();
    }
    
    /* Update hidden inputs */
    function updateHiddenInputs() {
        manualHidden.value = manualTags.join(",");
        tagsHidden.value = manualTags.join(",");
    }
    
    /* Load existing tags (EDIT MODE) */
    document.addEventListener("DOMContentLoaded", () => {
        const existing = '<?= implode(",", $mannual_facilities ?? []) ?>';
        if (existing) {
            manualTags = existing.split(",").map(t => t.trim()).filter(Boolean);
            renderManualTags();
            updateHiddenInputs();
        }
    });

        // Form submission
        function submitForm(e) {
            if (!validateStep(currentStep)) return false;

            if (currentStep < totalSteps) {
                nextStep(currentStep + 1);
                return false;
            }

            const step3Required = document.querySelectorAll("#step3 [required]");
            for (let field of step3Required) {
                if (!field.value || field.value.trim() === "") {
                    alert("Please fill all required fields.");
                    field.focus();
                    return false;
                }
            }

            completedSteps.add(currentStep);
            document.getElementById(`step${currentStep}-indicator`).classList.add('completed');

            const loadingPopup = document.getElementById('loading-popup');
            loadingPopup.style.display = 'flex';

            const form = document.getElementById('vehicle-form');
            const hiddenInput = document.createElement('input');
            hiddenInput.type = 'hidden';
            hiddenInput.name = 'vehicleupdateService';
            hiddenInput.value = '1';
            form.appendChild(hiddenInput);

            const submitBtns = document.querySelectorAll('button[name="vehicleupdateService"]');
            submitBtns.forEach(btn => btn.disabled = true);

            form.submit();
            
            return true;
        }

        document.addEventListener('DOMContentLoaded', function() {
            updateStepCounter();
            updateProgressLine();
            
            const form = document.getElementById('vehicle-form');
            form.addEventListener('submit', function(e) {
                e.preventDefault();
            });
            
            const submitBtn = document.querySelector('button[name="vehicleupdateService"]');
            if (submitBtn) {
                submitBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    submitForm();
                });
            }
        });

        function resetForm() {
            document.getElementById('vehicle-form').reset();
            imagePreview.innerHTML = '';
            document.getElementById('success-message').style.display = 'none';
            
            completedSteps.clear();
            for (let i = 1; i <= totalSteps; i++) {
                document.getElementById(`step${i}-indicator`).classList.remove('completed');
            }
            
            document.getElementById(`step${currentStep}`).classList.remove('active');
            document.getElementById(`step${currentStep}-indicator`).classList.remove('active');
            
            currentStep = 1;
            
            document.getElementById(`step${currentStep}`).classList.add('active');
            document.getElementById(`step${currentStep}-indicator`).classList.add('active');
            
            updateStepCounter();
            updateProgressLine();
        }
    </script>

 <?php include('includes/footer.php'); ?>

<?php
    } else {
        echo "<h5>No data found.</h5>";
    }
} else {
    echo "<h5>Something went wrong.</h5>";
}

?>