<script>
document.addEventListener("DOMContentLoaded", function () {
    const priceMapping = {
        "one_week": 400,
        "two_week": 600,
        "one_month": 800,
        "two_month": 1400
    };

    document.getElementById("date_of_exp").addEventListener("change", function () {
        document.getElementById("selected_price").value = priceMapping[this.value];
    });
});
</script>
                <div class="form-group">

<div class="col-md-12">
    <label for="meta_keyword">Select Duration</label>
    <select name="date_of_exp" id="date_of_exp" class="form-control" required>
        <option value="one_week">One week price (LKR 400.00)</option>
        <option value="two_week">Two week price (LKR 600.00)</option>
        <option value="one_month">One month price (LKR 800.00)</option>
        <option value="two_month">Two month price (LKR 1400.00)</option>
    </select>   
</div></div>