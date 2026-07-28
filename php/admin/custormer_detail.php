<?php
    $adcount = 0;
    if (isset($publisher_id)) {
        $stmt = $conn->prepare("SELECT COUNT(*) as total FROM $category WHERE publisher_id = ?");
        $stmt->bind_param("i", $publisher_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $adcount = (int)$row['total'];
    }
?>

  <?php if ($adcount < 10): ?>
      <div class="alert alert-success mb-3">
          You can post this ad-free.
      </div>
  <?php else: ?>
       <?php include('price.php'); ?>
  <?php endif; ?>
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

// Get additional phone numbers array
$additional_phones = [];
$display_status = [];

// Check if phones column has data
if (!empty($publisher_phones_string)) {
    // Split comma-separated additional phones
    $additional_phones = array_map('trim', explode(',', $publisher_phones_string));
    
    // Get display preferences for additional phones
    if (!empty($publisher_phones_display)) {
        $display_status = explode(',', $publisher_phones_display);
    } else {
        // Default all additional phones to "show"
        $display_status = array_fill(0, count($additional_phones), '1');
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
    border: none;
    padding: 8px 15px;
    border-radius: 3px;
    border-radius: 5px;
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

.dark .phone_number{
    color: #ece8e8ff;
}

.main-phone-badge {
    background: #28a745;
    color: white;
    padding: 2px 8px;
    border-radius: 12px;
    font-size: 11px;
}

.additional-phone-badge {
    background: #17a2b8;
    color: white;
    padding: 2px 8px;
    border-radius: 12px;
    font-size: 11px;
}
</style>

<!-- Display publisher info -->
<div class="card-header">
    <label  for="meta_keyword">Publisher Name</label>
    <p name="date" id="date"><?php echo ($publisher_name); ?></p>
</div>

<div class="card-header">
    <label for="meta_keyword">Publisher Email</label>
    <p name="date" id="date"><?php echo ($publisher_email); ?></p>
</div>

<!-- Display phone numbers -->
<div class="card-header">
    <lable for="meta_keyword" class="phone_number">Phone Numbers</lable>
    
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
        <div class="phone-item">
            <input type="tel" 
              name="phones[]" 
              value="<?php echo htmlspecialchars($phone ?? '', ENT_QUOTES, 'UTF-8'); ?>"
              class="phone-field"
              placeholder="07X XXX XXXX"
              pattern="^0[1-9][0-9]{8}$"
              maxlength="10"
              title="Enter a valid 10-digit Sri Lankan phone number starting with 0">
            
            <div class="show-check">
                <input type="checkbox" 
                       name="display_phone[]" 
                       value="1" 
                       <?php echo isset($display_status[$index]) && $display_status[$index] == '1' ? 'checked' : ''; ?>
                       onchange="updateHiddenInput(this)">
                <span class="phone_number">Show</span>
                <input type="hidden" name="display_hidden[]" 
                       value="<?php echo isset($display_status[$index]) ? $display_status[$index] : '1'; ?>">
            </div>
            
            <button type="button" onclick="removePhone(this)" class="del-btn">×</button>
        </div>
        <?php endforeach; ?>
    </div>
    
    <button type="button"  onclick="addPhone()" class="add-btn">+ Add Additional Phone</button>
    
    <?php if (empty($additional_phones) && !empty($main_phone)): ?>
    <div style="font-size: 12px; color: #666; margin-top: 10px;">
        <i>You can add additional phone numbers if needed</i>
    </div>
    <?php endif; ?>
</div>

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
    const hiddenInput = checkbox.nextElementSibling.nextElementSibling;
    hiddenInput.value = checkbox.checked ? '1' : '0';
}

// Initialize for existing checkboxes
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('input[name="display_phone[]"]').forEach(checkbox => {
        // Set initial state
        const hiddenInput = checkbox.nextElementSibling.nextElementSibling;
        checkbox.checked = hiddenInput.value === '1';
        
        // Add change event
        checkbox.addEventListener('change', function() {
            updateHiddenInput(this);
        });
    });
});
</script>