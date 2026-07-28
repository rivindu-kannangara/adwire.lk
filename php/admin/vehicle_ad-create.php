<?php include('includes/header.php'); 

include('sec.php');

$existingTags = [];
$sql = "SELECT tag_name FROM vehicle_facilities"; // Your table containing pre-existing tags
$result = $conn->query($sql);
while ($row = $result->fetch_assoc()) {
    $existingTags[] = $row['tag_name'];
}
$category = 'vehicle';
?>

<head>
<link rel="stylesheet" href="../../css/addsettings.css?v=<?php echo time(); ?>">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/emojionearea/3.4.2/emojionearea.min.css"/>
<title>Vehicle For Sale Advertisement | Adwire.lk</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/css/bootstrap-select.min.css">
</head>

<?php include('includes/navbar.php'); 
$old_input = $_SESSION['old_input'] ?? [];
?>

<body>
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-car"></i> Vehicle For Sale Advertisement</h1>
           <a href="categories.php">
             <button class="back-btn">
                Back to Categories <i class="fas fa-arrow-right"></i>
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

        <form id="Vehicle-form" action="code.php" method="POST" enctype="multipart/form-data">
            <!-- Step 1: Basic Information & Images -->
            <div class="step-content active" id="step1">
            
         <div class="row">  
            <div class="col-md-6">
                    <div class="form-group">
                        <label for="Vehicle-name" class="required">Advertisement Name</label>
                        <input type="text" name="name" id="ad_name" class="form-control" placeholder="Example: Toyota CHR..." value="<?php echo ($old_input['name'] ?? ''); ?>">
                    </div>
            </div>

                <div class="col-md-6">
                    <div class="form-group">
                    <label for="vehicle_ad_category" class="required"> Select Vehicle Type</label>
                 <select name="vehicle_ad_category" id="vehicle_ad_category" class="form-control" required>
                                <option value="">Select Vehicle Type</option>
                                <option value="Car" <?php if (($old_input['vehicle_ad_category'] ?? '') === 'Car') echo 'selected'; ?>>Car</option>
                                <option value="Three-Wheelers (Tuk-Tuks)" <?php if (($old_input['vehicle_ad_category'] ?? '') === 'Three-Wheelers (Tuk-Tuks)') echo 'selected'; ?>>Three-Wheelers (Tuk-Tuks)</option>
                                <option value="Motorcycles and Scooters" <?php if (($old_input['vehicle_ad_category'] ?? '') === 'Motorcycles and Scooters') echo 'selected'; ?>>Motorcycles and Scooters</option>
                                <option value="Van" <?php if (($old_input['vehicle_ad_category'] ?? '') === 'Van') echo 'selected'; ?>>Van</option>
                                <option value="SUV" <?php if (($old_input['vehicle_ad_category'] ?? '') === 'SUV') echo 'selected'; ?>>SUV</option>
                                <option value="Cab" <?php if (($old_input['vehicle_ad_category'] ?? '') === 'Cab') echo 'selected'; ?>>Cab</option>
                                <option value="Pickup" <?php if (($old_input['vehicle_ad_category'] ?? '') === 'Pickup') echo 'selected'; ?>>Pickup</option>
                                <option value="Minibus" <?php if (($old_input['vehicle_ad_category'] ?? '') === 'Minibus') echo 'selected'; ?>>Minibus</option>
                                <option value="Minivan" <?php if (($old_input['vehicle_ad_category'] ?? '') === 'Minivan') echo 'selected'; ?>>Minivan</option>
                                <option value="Truck" <?php if (($old_input['vehicle_ad_category'] ?? '') === 'Truck') echo 'selected'; ?>>Truck</option>
                                <option value="Lorry" <?php if (($old_input['vehicle_ad_category'] ?? '') === 'Lorry') echo 'selected'; ?>>Lorry</option>
                                <option value="Agricultural Vehicle" <?php if (($old_input['vehicle_ad_category'] ?? '') === 'Agricultural Vehicle') echo 'selected'; ?>>Agricultural Vehicle</option>
                                <option value="Tractor" <?php if (($old_input['vehicle_ad_category'] ?? '') === 'Tractor') echo 'selected'; ?>>Tractor</option>
                                <option value="Construction Vehicle" <?php if (($old_input['vehicle_ad_category'] ?? '') === 'Construction Vehicle') echo 'selected'; ?>>Construction Vehicle</option>
                                <option value="Forklift" <?php if (($old_input['vehicle_ad_category'] ?? '') === 'Forklift') echo 'selected'; ?>>Forklift</option>
                                <option value="Trailer" <?php if (($old_input['vehicle_ad_category'] ?? '') === 'Trailer') echo 'selected'; ?>>Trailer</option>
                                <option value="Boat" <?php if (($old_input['vehicle_ad_category'] ?? '') === 'Boat') echo 'selected'; ?>>Boat</option>
                                <option value="ATV" <?php if (($old_input['vehicle_ad_category'] ?? '') === 'ATV') echo 'selected'; ?>>ATV</option>
                                <option value="Golf Cart" <?php if (($old_input['vehicle_ad_category'] ?? '') === 'Golf Cart') echo 'selected'; ?>>Golf Cart</option>
                                <option value="Caravan" <?php if (($old_input['vehicle_ad_category'] ?? '') === 'Caravan') echo 'selected'; ?>>Caravan</option>
                                <option value="Bus" <?php if (($old_input['vehicle_ad_category'] ?? '') === 'Bus') echo 'selected'; ?>>Bus</option>
                                <option value="Other" <?php if (($old_input['vehicle_ad_category'] ?? '') === 'Other') echo 'selected'; ?>>Other</option>
                            </select>
                    </div>
                </div>

            </div>

                <div class="row">

                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="brand" class="required">Brand Name</label>
                            
                            <!-- Brand Dropdown -->
                            <select name="brand" id="brand" class="form-control" required>
                                <option value="">Select Brand</option>
                            </select>
                            <input type="text" name="other_brand_vehicle" id="other_brand" class="form-control"
                                   placeholder="Enter Brand Manually" 
                                   value="<?php echo ($old_input['other_brand'] ?? ''); ?>"
                                   style="display:none;">
                            
                            <!-- Hidden input to store saved brand value -->
                            <input type="hidden" id="saved_brand_value" value="<?php echo ($old_input['brand'] ?? ''); ?>">
                        </div>
                    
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
        const otherBrandInput = document.getElementById('other_brand');
        
        if (!brandDropdown) {
            return;
        }
        
        // Destroy bootstrap-select BEFORE changing options
        if (typeof $ !== 'undefined' && typeof $.fn.selectpicker !== 'undefined') {
            try { $('#brand').selectpicker('destroy'); } catch(e){}
        }
        
        // Reset options
        brandDropdown.innerHTML = '';
        
        // Track if we found the selected brand
        let brandFound = false;
        
        // Only show "Select Brand" placeholder if no brand is selected
        if (!selectedBrand || selectedBrand === '') {
            const placeholderOption = document.createElement('option');
            placeholderOption.value = '';
            placeholderOption.textContent = 'Select Brand';
            brandDropdown.appendChild(placeholderOption);
        }
    
        // Load category-specific brands
        if (brandOptions[category]) {
            brandOptions[category].forEach(brand => {
                const option = document.createElement('option');
                option.value = brand;
                option.textContent = brand;
                if (brand === selectedBrand) {
                    option.selected = true;
                    brandFound = true;
                }
                brandDropdown.appendChild(option);
            });
        }
    
        // If selected brand not in list and not "Other", add it as custom FIRST
        if (selectedBrand && selectedBrand !== '' && selectedBrand !== 'Other' && !brandFound) {
            const customOption = document.createElement('option');
            customOption.value = selectedBrand;
            customOption.textContent = selectedBrand;
            customOption.selected = true;
            brandDropdown.appendChild(customOption);
        }
    
        // Add "Other" option at the end
        const otherOption = document.createElement('option');
        otherOption.value = 'Other';
        otherOption.textContent = 'Other';
        if (selectedBrand === 'Other') {
            otherOption.selected = true;
        }
        brandDropdown.appendChild(otherOption);
    
        // Show/hide other brand input based on selection
        if (otherBrandInput) {
            if (selectedBrand === 'Other' || (selectedBrand && !brandOptions[category]?.includes(selectedBrand))) {
                otherBrandInput.style.display = 'block';
                otherBrandInput.required = true;
                if (selectedBrand !== 'Other') {
                    otherBrandInput.value = selectedBrand;
                }
            } else {
                otherBrandInput.style.display = 'none';
                otherBrandInput.required = false;
            }
        }
        
        // Re-initialize bootstrap-select AFTER options are added
        if (typeof $ !== 'undefined' && typeof $.fn.selectpicker !== 'undefined') {
            try {
                $('#brand').selectpicker({
                    liveSearch: true,
                    style: 'form-control'
                });
                
                // IMPORTANT: Set the value BEFORE refresh
                if (selectedBrand && selectedBrand !== '') {
                    $('#brand').selectpicker('val', selectedBrand);
                }
                
                $('#brand').selectpicker('refresh');
            } catch(e){
                console.error('Bootstrap-select error:', e);
            }
        } else {
            // If bootstrap-select is not available, set value directly
            if (selectedBrand && selectedBrand !== '') {
                brandDropdown.value = selectedBrand;
            }
        }
    }
    
    // Initialize when DOM is ready
    function initializeBrandDropdown() {
        const categoryDropdown = document.getElementById('vehicle_ad_category');
        const brandDropdown = document.getElementById('brand');
        const otherBrandInput = document.getElementById('other_brand');
        const savedBrandInput = document.getElementById('saved_brand_value');
        
        if (!categoryDropdown || !brandDropdown) {
            console.log('Dropdowns not found, retrying...');
            return;
        }
        
        // Get saved values
        const savedCategory = categoryDropdown.value;
        let savedBrand = savedBrandInput ? savedBrandInput.value.trim() : '';
        
        console.log('=== Brand Dropdown Debug ===');
        console.log('Saved Category:', savedCategory);
        console.log('Saved Brand:', savedBrand);
        console.log('Other Brand Input Value:', otherBrandInput ? otherBrandInput.value : 'N/A');
        
        // If savedBrand is empty, check if "Other" was selected
        if (!savedBrand || savedBrand === '') {
            const otherBrandValue = otherBrandInput ? otherBrandInput.value.trim() : '';
            if (otherBrandValue && otherBrandValue !== '') {
                savedBrand = 'Other';
                console.log('Detected "Other" brand selection');
            }
        }

        // CRITICAL: Load brands if category is already selected
        if (savedCategory && savedCategory !== '') {
            console.log('Populating brands for category:', savedCategory);
            
            // Populate brands immediately
            populateBrands(savedCategory, savedBrand);
            
            // Set the brand value again after a short delay for bootstrap-select
            setTimeout(function() {
                if (savedBrand && savedBrand !== '') {
                    console.log('Setting brand value to:', savedBrand);
                    brandDropdown.value = savedBrand;
                    
                    // Trigger change event to handle "Other" input visibility
                    const changeEvent = new Event('change');
                    brandDropdown.dispatchEvent(changeEvent);
                    
                    // Refresh bootstrap-select if it exists
                    if (typeof $ !== 'undefined' && typeof $.fn.selectpicker !== 'undefined') {
                        $('#brand').selectpicker('val', savedBrand);
                        $('#brand').selectpicker('refresh');
                        console.log('Bootstrap-select refreshed');
                    }
                    
                    console.log('Final brand dropdown value:', brandDropdown.value);
                }
            }, 150);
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

    // Multiple initialization attempts
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initializeBrandDropdown);
    } else {
        initializeBrandDropdown();
    }
    
    // Also try after delays to ensure bootstrap-select loads
    setTimeout(initializeBrandDropdown, 500);
    setTimeout(initializeBrandDropdown, 1000);
})();
</script>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="model" class="required">Vehicle Model</label>
                            <input type="text" name="model" id="model" class="form-control" placeholder="Example: Axio, Caravan, Pulsar 150, RE (4-stroke), FZ-S" id="vehicle_model" value="<?php echo ($old_input['model'] ?? ''); ?>">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="rooms">Edition Name</label>
                            <input type="text" id="Vehicle_Edition" name="Vehicle_Edition" class="form-control" placeholder="Example: RS / ST / R-Line / AMG / M Sport" id="Vehicle_Edition" value="<?php echo ($old_input['Vehicle_Edition'] ?? ''); ?>">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="Fuel_Type" class="required">Select Engine Fuel</label>
                            <select name="fuel_type" id="Fuel_Type" class="form-control" required>
                                <option value="">Select Engine Fuel Type</option>
                                <option value="Petrol" <?php if (($old_input['Fuel_Type'] ?? '') === 'Petrol') echo 'selected'; ?>>Petrol</option>
                                <option value="Diesel" <?php if (($old_input['Fuel_Type'] ?? '') === 'Diesel') echo 'selected'; ?>>Diesel</option>
                                <option value="Hybrid" <?php if (($old_input['Fuel_Type'] ?? '') === 'Hybrid') echo 'selected'; ?>>Hybrid</option>
                                <option value="Plug-in Hybrid" <?php if (($old_input['Fuel_Type'] ?? '') === 'Plug-in Hybrid') echo 'selected'; ?>>Plug-in Hybrid</option>
                                <option value="Electric" <?php if (($old_input['Fuel_Type'] ?? '') === 'Electric') echo 'selected'; ?>>Electric</option>
                                <option value="CNG" <?php if (($old_input['Fuel_Type'] ?? '') === 'CNG') echo 'selected'; ?>>CNG</option>
                            </select>
                        </div>
                    </div>
                </div> 

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group" class="required">
                            <label for="manufactured_year" class="required">Manufacture Year</label>
                            <input type="number" id="manufactured_year" name="manufactured_year" placeholder="Example : 2025" class="form-control" value="<?php echo ($old_input['manufactured_year'] ?? ''); ?>" id="manufactured_year">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="condition" class="required">Select Condition</label>
                           <select name="condition" id="condition" class="form-control" required>
                               <option value="">Select Condition</option>
                               <option value="Used" <?php if (($old_input['condition'] ?? '') === 'Used') echo 'selected'; ?>>Used</option>
                               <option value="Brand New" <?php if (($old_input['condition'] ?? '') === 'Brand New') echo 'selected'; ?>>Brand New</option>
                               <option value="Reconditioned" <?php if (($old_input['condition'] ?? '') === 'Reconditioned') echo 'selected'; ?>>Reconditioned</option>
                           </select>
                        </div>
                    </div>
                </div>

                <div class="row">

                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="transmission" class="required">Select Transmission</label>
                            <select name="transmission" id="transmission" class="form-control" required>
                                <option value="">Select Transmission</option>
                                <option value="Auto " <?php if (($old_input['transmission'] ?? '') === 'Auto ') echo 'selected'; ?>>Auto </option>
                                <option value="Manual " <?php if (($old_input['transmission'] ?? '') === 'Manual ') echo 'selected'; ?>>Manual </option>
                                <option value="Tiptronic" <?php if (($old_input['transmission'] ?? '') === 'Tiptronic') echo 'selected'; ?>>Tiptronic</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="land-size" class="required">Engine Capasity</label>
                            <input type="text" name="engine_capacity" id="engine_capacity" class="form-control" placeholder="Example: 155cc" value="<?php echo ($old_input['engine_capacity'] ?? ''); ?>">
                        </div>
                    </div> 
                </div>

              <div class="row">    
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="Vehicle-size">Mileage driven</label>
                            <input type="text" name="Mileages" id="Vehicle-size" class="form-control" placeholder="Example: 100km" value="<?php echo ($old_input['Mileages'] ?? ''); ?>">
                        </div>
                    </div>
               

                    <div class="col-md-6">
                        <div class="form-group" class="required">
                            <label for="price" class="required">Price</label>
                            <input type="text" id="price" name="product_price" class="form-control" placeholder="Example: 10 000000.00" value="<?php echo ($old_input['product_price'] ?? ''); ?>">
                        </div>
                    </div>     
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <?php include('formimage.php') ;?>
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
                            <label for="district" class="required">Select District</label>
                            <select id="district" name="distric" class="form-control" required>
                                <option value="">Select District</option>
                                <option value="Ampara" <?php if (($old_input['distric'] ?? '') === 'Ampara') echo 'selected'; ?>>Ampara</option>
                                <option value="Anuradhapura" <?php if (($old_input['distric'] ?? '') === 'Anuradhapura') echo 'selected'; ?>>Anuradhapura</option>
                                <option value="Badulla" <?php if (($old_input['distric'] ?? '') === 'Badulla') echo 'selected'; ?>>Badulla</option>
                                <option value="Batticaloa" <?php if (($old_input['distric'] ?? '') === 'Batticaloa') echo 'selected'; ?>>Batticaloa</option>
                                <option value="Colombo" <?php if (($old_input['distric'] ?? '') === 'Colombo') echo 'selected'; ?>>Colombo</option>
                                <option value="Galle" <?php if (($old_input['distric'] ?? '') === 'Galle') echo 'selected'; ?>>Galle</option>
                                <option value="Gampaha" <?php if (($old_input['distric'] ?? '') === 'Gampaha') echo 'selected'; ?>>Gampaha</option>
                                <option value="Hambantota" <?php if (($old_input['distric'] ?? '') === 'Hambantota') echo 'selected'; ?>>Hambantota</option>
                                <option value="Jaffna" <?php if (($old_input['distric'] ?? '') === 'Jaffna') echo 'selected'; ?>>Jaffna</option>
                                <option value="Kalutara" <?php if (($old_input['distric'] ?? '') === 'Kalutara') echo 'selected'; ?>>Kalutara</option>
                                <option value="Kandy" <?php if (($old_input['distric'] ?? '') === 'Kandy') echo 'selected'; ?>>Kandy</option>
                                <option value="Kegalle" <?php if (($old_input['distric'] ?? '') === 'Kegalle') echo 'selected'; ?>>Kegalle</option>
                                <option value="Kilinochchi" <?php if (($old_input['distric'] ?? '') === 'Kilinochchi') echo 'selected'; ?>>Kilinochchi</option>
                                <option value="Kurunegala" <?php if (($old_input['distric'] ?? '') === 'Kurunegala') echo 'selected'; ?>>Kurunegala</option>
                                <option value="Mannar" <?php if (($old_input['distric'] ?? '') === 'Mannar') echo 'selected'; ?>>Mannar</option>
                                <option value="Matale" <?php if (($old_input['distric'] ?? '') === 'Matale') echo 'selected'; ?>>Matale</option>
                                <option value="Matara" <?php if (($old_input['distric'] ?? '') === 'Matara') echo 'selected'; ?>>Matara</option>
                                <option value="Monaragala" <?php if (($old_input['distric'] ?? '') === 'Monaragala') echo 'selected'; ?>>Monaragala</option>
                                <option value="Mullaitivu" <?php if (($old_input['distric'] ?? '') === 'Mullaitivu') echo 'selected'; ?>>Mullaitivu</option>
                                <option value="Nuwara Eliya" <?php if (($old_input['distric'] ?? '') === 'Nuwara Eliya') echo 'selected'; ?>>Nuwara Eliya</option>
                                <option value="Polonnaruwa" <?php if (($old_input['distric'] ?? '') === 'Polonnaruwa') echo 'selected'; ?>>Polonnaruwa</option>
                                <option value="Puttalam" <?php if (($old_input['distric'] ?? '') === 'Puttalam') echo 'selected'; ?>>Puttalam</option>
                                <option value="Ratnapura" <?php if (($old_input['distric'] ?? '') === 'Ratnapura') echo 'selected'; ?>>Ratnapura</option>
                                <option value="Trincomalee" <?php if (($old_input['distric'] ?? '') === 'Trincomalee') echo 'selected'; ?>>Trincomalee</option>
                                <option value="Vavuniya" <?php if (($old_input['distric'] ?? '') === 'Vavuniya') echo 'selected'; ?>>Vavuniya</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="nearest-town" class="required">Nearest Town</label>
                            <input type="text" name="vehicle_ad_nearest_town" id="nearest-town" value="<?php echo ($old_input['Vehicle_ad_nearest_town'] ?? ''); ?>" class="form-control" placeholder="Example: Colombo" required>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="address">Pickup Address</label>
                    <input type="text" id="address" name="Address" class="form-control" value="<?php echo ($old_input['Address'] ?? ''); ?>" placeholder="Example: 123 Galle Road, Colombo 03">
                </div>

                <?php include('googlemap.php') ?>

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
                                       value="<?= ($tag) ?>">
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
            
                        <input type="hidden" id="manual_facilities_hidden" name="manual_facilities[]">
            
                        <input type="text" id="tag-input" placeholder="Type and press Enter">
                        <div style="display: flex; gap: 8px;">
                            <button type="button" id="add-tag-btn">Add</button>
                        </div>
                        <div id="tag-container"></div>
                    </div>
                </div>
                
                <input type="hidden" name="tags" id="tags-hidden">

                <!-- Other Details - Moved from Step 4 -->
                <div class="form-group">
                    <label for="description">Other Details</label>
                    <textarea id="description" name="other_detail" class="form-control" rows="6" placeholder="Describe more..."><?php echo ($old_input['other_detail'] ?? ''); ?></textarea>
                </div>

                <div class="success-message" id="success-message">
                    <i class="fas fa-check-circle"></i> Your advertisement has been successfully submitted!
                </div>
      
                <?php include('custormer_detail.php') ?>


                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">

                <div class="btn-group">
                    <button type="button" class="btn btn-prev" onclick="prevStep(2)"><i class="fas fa-arrow-left"></i> Go Back</button>
                    <button type="submit" name="vehicle_for_sale_ad_category" class="btn btn-submit">Submit Advertisement <i class="fas fa-car"></i></button>
                </div>
            </div>
        </form>
    </div>

    <div class="loading-popup" id="loading-popup">
        <div class="loading-content">
            <div class="spinner"></div>
            <h3>Processing Your Advertisement</h3>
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
                const ad_name = document.getElementById('ad_name').value;
                const vehicle_ad_category = document.getElementById('vehicle_ad_category').value;
                const brand = document.getElementById('brand').value;
                const model = document.getElementById('model').value;
                const Fuel_Type = document.getElementById('Fuel_Type').value;
                const manufactured_year = document.getElementById('manufactured_year').value;
                const condition = document.getElementById('condition').value;
                const transmission = document.getElementById('transmission').value;
                const engine_capacity = document.getElementById('engine_capacity').value;
                const price = document.getElementById('price').value;
                const images = document.getElementById('images').value;
                
                if (!vehicle_ad_category) {
                    alert('Please Select Vehicle Type');
                    isValid = false;
                } else if (!ad_name) {
                    alert('Please Enter Advertisment Name');
                    isValid = false;
                }else if (!brand) {
                    alert('Please Select Brand');
                    isValid = false;
                }else if (!model) {
                    alert('Please Enter Vehicle Model');
                    isValid = false;
                } else if (!Fuel_Type) {
                    alert('Please Select Engine Fuel');
                    isValid = false;
                } else if (!manufactured_year) {
                    alert('Please Enter Manufactured Year');
                    isValid = false;
                } else if (!condition) {
                    alert('Please Select Condition');
                    isValid = false;
                } else if (!transmission) {
                    alert('Please Select Transmission');
                    isValid = false;
                } else if (!engine_capacity) {
                    alert('Please Enter engine_capacity');
                    isValid = false;
                } else if (!price) {
                    alert('Please enter a price');
                    isValid = false;
                }else if (!images) {
                    alert('Please enter at least one image');
                    isValid = false;
                }
            } else if (step === 2) {
                const district = document.getElementById('district').value;
                const town = document.getElementById('nearest-town').value;
                
                if (!district) {
                    alert('Please select a district');
                    isValid = false;
                } else if (!town) {
                    alert('Please enter the Nearest Town');
                    isValid = false;
                }
            }
            
            return isValid;
        }

        // Tag management
        let manualTags = [];
        
        const input = document.getElementById("tag-input");
        const container = document.getElementById("tag-container");
        
        // Function to add a tag
        function addTagFromInput() {
            let tag = input.value.trim();
            
            if (tag !== "" && !manualTags.includes(tag)) {
                manualTags.push(tag);
                addManualTag(tag);
                input.value = "";
                updateHiddenInputs();
            }
        }
        
        // Handle both keypress (desktop) and input events
        input.addEventListener("keypress", function(e) {
            if (e.key === "Enter") {
                e.preventDefault();
                addTagFromInput();
            }
        });
        
        // Add a button for mobile users (recommended)
        // Or use blur event as fallback
        input.addEventListener("blur", function() {
            // Optional: auto-add tag when user taps away
            // Uncomment if you want this behavior:
            // addTagFromInput();
        });
        
        function addManualTag(tag) {
            const tagEl = document.createElement("div");
            tagEl.classList.add("tag");
            tagEl.innerHTML = `${tag} <span class="remove" onclick="removeManualTag('${tag}')">&times;</span>`;
            container.appendChild(tagEl);
        }
        
        function removeManualTag(tag) {
            manualTags = manualTags.filter(t => t !== tag);
            renderManualTags();
            updateHiddenInputs();
        }
        
        function renderManualTags() {
            container.innerHTML = "";
            manualTags.forEach(t => addManualTag(t));
        }
        
        function updateHiddenInputs() {
            let selectedTags = [];
        
            document.querySelectorAll(".existing-tag:checked").forEach(cb => {
                selectedTags.push(cb.value);
            });
        
            selectedTags = selectedTags.concat(manualTags);
        
            document.getElementById("tags-hidden").value = selectedTags.join(",");
            document.getElementById("manual_facilities_hidden").value = manualTags.join(",");
        }
        
        document.getElementById("add-tag-btn").addEventListener("click", addTagFromInput);
        
        document.querySelectorAll(".existing-tag").forEach(cb => {
            cb.addEventListener("change", updateHiddenInputs);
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

            const form = document.getElementById('Vehicle-form');
            const hiddenInput = document.createElement('input');
            hiddenInput.type = 'hidden';
            hiddenInput.name = 'vehicle_for_sale_ad_category';
            hiddenInput.value = '1';
            form.appendChild(hiddenInput);

            const submitBtns = document.querySelectorAll('button[name="vehicle_for_sale_ad_category"]');
            submitBtns.forEach(btn => btn.disabled = true);

            form.submit();
            
            return true;
        }

        document.addEventListener('DOMContentLoaded', function() {
            updateStepCounter();
            updateProgressLine();
            
            const form = document.getElementById('Vehicle-form');
            form.addEventListener('submit', function(e) {
                e.preventDefault();
            });
            
            const submitBtn = document.querySelector('button[name="vehicle_for_sale_ad_category"]');
            if (submitBtn) {
                submitBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    submitForm();
                });
            }
        });

        function resetForm() {
            document.getElementById('Vehicle-form').reset();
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