<?php include('includes/header.php'); ?>

<div class="row">
    <div class="col-md-12">
        <div class="card">
         <div class="card-header">
         <h4>product detail
                <a href="filter.php" class="btn btn-danger float-end">Back</a>
            </h4>
         </div>
        </div>
        <div class="card-body">

        <?= alertMessage(); ?>` 1
        <form action="code.php" method="POST" enctype="multipart/form-data">
    <div class="mb-3">
        <label for="category">Category</label>
        <select name="category" id="category" class="form-control" required>
            <option value="filters">filter</option>
            <option value="adult">Adult</option>
        </select>
    </div>

    <div class="mb-3">
        <label for="name">Service Name</label>
        <input type="text" name="name" id="name" class="form-control" required>
    </div>

    <div class="mb-3">
        <label for="small_description">Small Description</label>
        <textarea name="small_description" id="small_description" required class="form-control" rows="3"></textarea>
    </div>

    <div class="mb-3">
        <label for="long_description">Long Description</label>
        <textarea name="long_description" id="long_description" required class="form-control" rows="3"></textarea>
    </div>

    <div class="mb-3">
        <label for="image">Image</label>
        <input type="file" name="image" id="image" class="form-control">
    </div>

    <h5>SEO Tags</h5>
    <div class="mb-3">
        <label for="meta_title">Meta Title</label>
        <input type="text" name="meta_title" id="meta_title" class="form-control">
    </div>

    <div class="mb-3">
        <label for="meta_description">Meta Description</label>
        <input type="text" name="meta_description" id="meta_description" class="form-control">
    </div>

    <div class="mb-3">
        <label for="meta_keyword">Meta Keyword</label>
        <textarea name="meta_keyword" id="meta_keyword" class="form-control" rows="3"></textarea>
    </div>

    <div class="mb-3">
        <label for="status">Status (Checked=Hidden, Unchecked=Visible)</label><br>
        <input type="checkbox" name="status" id="status" style="width:30px; height:30px;">
    </div>

    <div class="mb-3 text-end">
        <button type="submit" name="saveService" class="btn btn-primary">Save product</button>
    </div>
</form>
        </div>
    </div>
</div>

<?php include('includes/footer.php'); ?>