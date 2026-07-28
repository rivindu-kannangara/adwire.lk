<hr>
<?php
// Get publisher details
$publisherdetail = $conn->prepare("SELECT * FROM addpublisher WHERE publisher_id = ?");
$publisherdetail->bind_param("i", $publisher_id);
$publisherdetail->execute();
$result = $publisherdetail->get_result();
$publisher = $result->fetch_assoc();

// Get publisher details
$publisher_name = $publisher['publisher_name'] ?? '';
$main_phone = $publisher['publisher_phone_number'] ?? ''; // Main phone - CANNOT change
$publisher_email = $publisher['publisher_email'] ?? '';

// Get additional phone numbers from 'phones' column
$publisher_phones_string = $publisher['phones'] ?? ''; // Additional phones
$publisher_phones_display = $publisher['phone_display'] ?? ''; // Display preferences

$additional_phones = [];
$display_status = [];

// Check if phones column has data
if (!empty($publisher_phones_string)) {
    // Split comma-separated additional phones
    $additional_phones = array_map('trim', explode(',', $publisher_phones_string));
    
    // Get display preferences for additional phones
    // Use strlen() instead of empty() to check for "0" values
    if (isset($publisher_phones_display) && strlen($publisher_phones_display) > 0) {
        // Split and ensure we have the correct number of items
        $display_status = array_map('trim', explode(',', $publisher_phones_display));
        
        // Ensure array length matches additional_phones
        if (count($display_status) < count($additional_phones)) {
            // Fill missing values with '1' (default show)
            $display_status = array_pad($display_status, count($additional_phones), '1');
        }
    }
}
?>

<style>
.phone-item {
    display: flex;
    gap: 10px;
    margin-bottom: 8px;
    align-items: center;
}

.phone-field {
    flex: 1;
    padding: 8px;
    border: 1px solid #ddd;
    border-radius: 3px;
}

.phone-field-readonly {
    flex: 1;
    padding: 8px;
    border: 1px solid #ddd;
    border-radius: 3px;
    background-color: #f8f9fa;
    color: #666;
}

.show-check {
    display: flex;
    align-items: center;
    gap: 5px;
    font-size: 13px;
}

.del-btn {
    background: #dc3545;
    color: white;
    border: none;
    width: 30px;
    height: 30px;
    border-radius: 3px;
    cursor: pointer;
}

.add-btn {
    background: #007bff;
    color: white;
    border: 5px;
    border: none;
    padding: 8px 15px;
    border-radius: 3px;
    cursor: pointer;
    margin-top: 10px;
}

.main-phone-label {
    font-size: 12px;
    color: #666;
    margin-bottom: 5px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.main-phone-badge {
    background: #28a745;
    color: white;
    padding: 2px 8px;
    border-radius: 12px;
    font-size: 11px;
}

.dark .phone_number{
    color: #f4f4f4ff;
}
.additional-phone-badge {
    background: #17a2b8;
    color: white;
    padding: 2px 8px;
    border-radius: 12px;
    font-size: 11px;
}

.debug-info {
    background: #f0f0f0;
    padding: 5px;
    margin: 5px 0;
    font-size: 11px;
    font-family: monospace;
}
</style>

<!-- Display publisher info -->
<div class="card-header">
    <label for="meta_keyword">Publisher Name</label>
    <p name="date" id="date"><?php echo ($publisher_name); ?></p>
</div>

<div class="card-header">
    <label for="meta_keyword">Publisher Email</label>
    <p name="date" id="date"><?php echo ($publisher_email); ?></p>
</div>

<!-- Display phone numbers -->
<div class="card-header">
    <div class="phone_number" style="margin-bottom: 10px; font-weight: bold;">Phone Numbers</div>
    
    <!-- MAIN PHONE (READ ONLY) -->
    <?php if (!empty($main_phone)): ?>
    <div class="main-phone-label">
        <span class="phone_number">Main Phone Number</span>
        <span class="main-phone-badge">Cannot be changed</span>
    </div>
    <div class="phone-item">
        <input type="text" 
               class="phone-field-readonly"
               value="<?php echo ($main_phone); ?>"
               readonly
               disabled>
        
        <div class="show-check">
            <input type="checkbox" checked disabled>
            <span class="phone_number">Show (Always)</span>
            <input type="hidden" name="main_phone" value="<?php echo ($main_phone); ?>">
        </div>
        
        <!-- No remove button for main phone -->
    </div>
    <?php endif; ?>
    
    <!-- ADDITIONAL PHONES -->
    <?php if (!empty($additional_phones)): ?>
    <div class="main-phone-label" style="margin-top: 15px;">
        <span class="phone_number">Additional Phone Numbers</span>
        <span class="additional-phone-badge">Optional</span>
    </div>
    <?php endif; ?>
    
    <div id="phoneList">
        <?php foreach ($additional_phones as $index => $phone): ?>
        <?php
            // Get the display value from database
            $db_value = isset($display_status[$index]) ? $display_status[$index] : '1';
            
            // Check if it should be checked (only if value is exactly '1')
            $is_checked = ($db_value == '1');
            
            // DEBUG: Show what's happening
            echo "<!-- DEBUG Phone $index: db_value='$db_value', is_checked=" . ($is_checked ? 'true' : 'false') . " -->";
        ?>
        <div class="phone-item">
            <input type="tel" 
              name="phones[]" 
              value="<?php echo ($phone); ?>"
              class="phone-field"
              placeholder="07XXXXXXXX"
              pattern="^0[1-9][0-9]{8}$"
              maxlength="10"
              title="Enter a valid 10-digit Sri Lankan phone number starting with 0">
            
            <div class="show-check">
                <input type="checkbox" 
                       name="display_phone[]" 
                       value="1" 
                       <?php echo $is_checked ? 'checked' : ''; ?>
                       data-original-value="<?php echo ($db_value); ?>"
                       onchange="updateHiddenInput(this)">
                <span class="phone_number">Show</span>
                <input type="hidden" name="display_hidden[]" value="<?php echo ($db_value); ?>">

            </div>
            
            <button type="button" onclick="removePhone(this)" class="del-btn">×</button>
        </div>
        <?php endforeach; ?>
    </div>
    
    <button type="button" onclick="addPhone()" class="add-btn">+ Add Additional Phone</button>
    
    <?php if (empty($additional_phones) && !empty($main_phone)): ?>
    <div style="font-size: 12px; color: #666; margin-top: 10px;">
        <i>You can add additional phone numbers if needed</i>
    </div>
    <?php endif; ?>
</div>

<hr>

<script>
function addPhone() {
    const list = document.getElementById('phoneList');
    const item = document.createElement('div');
    item.className = 'phone-item';
    item.innerHTML = `
        <input type="text" name="phones[]" class="phone-field" placeholder="Additional phone number">
        <div class="show-check">
            <input type="checkbox" name="display_phone[]" value="1" checked onchange="updateHiddenInput(this)">
            Show
            <input type="hidden" name="display_hidden[]" value="1">
        </div>
        <button type="button" onclick="removePhone(this)" class="del-btn">×</button>
    `;
    list.appendChild(item);
}

function removePhone(button) {
    if (confirm('Remove this phone number?')) {
        const item = button.closest('.phone-item');
        item.remove();
    }
}

function updateHiddenInput(checkbox) {
    const showCheckDiv = checkbox.closest('.show-check');
    const hiddenInput = showCheckDiv.querySelector('input[type="hidden"]');
    
    if (hiddenInput) {
        hiddenInput.value = checkbox.checked ? '1' : '0';
        console.log('Updated hidden input to:', hiddenInput.value);
    } else {
        console.error('Hidden input not found!');
    }
}

// Initialize for existing checkboxes
document.addEventListener('DOMContentLoaded', function() {
    console.log('=== Initializing phone checkboxes ===');
    
    document.querySelectorAll('input[name="display_phone[]"]').forEach((checkbox, idx) => {
        const showCheckDiv = checkbox.closest('.show-check');
        const hiddenInput = showCheckDiv.querySelector('input[type="hidden"]');
        
        if (hiddenInput) {
            const dbValue = hiddenInput.value;
            const originalValue = checkbox.getAttribute('data-original-value');
            
            console.log(`Checkbox ${idx}:`);
            console.log('  - Hidden input value:', dbValue);
            console.log('  - Original DB value:', originalValue);
            console.log('  - Checkbox checked:', checkbox.checked);
            
            // Force set based on hidden input value
            checkbox.checked = (dbValue === '1');
            
            console.log('  - After force set:', checkbox.checked);
        }
    });
    
    // Debug: Log all hidden inputs on page load
    const allHiddenInputs = document.querySelectorAll('input[name="display_hidden[]"]');
    console.log('Total hidden inputs found:', allHiddenInputs.length);
    allHiddenInputs.forEach((input, index) => {
        console.log(`Hidden input ${index}: value="${input.value}"`);
    });
});
</script>