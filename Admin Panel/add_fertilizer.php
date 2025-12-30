<?php
include_once('header.php');
$obj = new model();

/* fetch categories for dropdown */
$categories = $obj->select('categories');
?>

<div class="container mt-5">
  <div class="row">
    <!-- Sidebar Space -->
    <div class="col-md-3"></div>

    <div class="col-md-9">
      <div class="card shadow-lg p-4">
        <h3 class="mb-4 text-primary">Add Fertilizer</h3>

        <form method="post" enctype="multipart/form-data">

          <div class="row">

            <div class="col-md-6 mb-3">
              <label class="form-label">Fertilizer ID</label>
              <input type="text" class="form-control" name="fertilizer_id">
            </div>

            <!-- ✅ CATEGORY DROPDOWN -->
            <div class="col-md-6 mb-3">
              <label class="form-label fw-semibold">Category</label>
              <select name="category_id" class="form-select" required>
                <option value="">-- Select Category --</option>
                <?php foreach ($categories as $c) { ?>
                  <option value="<?php echo $c->category_id; ?>">
                    <?php echo $c->category_name; ?>
                  </option>
                <?php } ?>
              </select>
            </div>

            <div class="col-md-6 mb-3">
              <label class="form-label">Name</label>
              <input type="text" class="form-control" name="name">
            </div>

            <div class="col-md-6 mb-3">
              <label class="form-label">Price</label>
              <input type="number" class="form-control" name="price">
            </div>

            <div class="col-md-12 mb-3">
              <label class="form-label">Description</label>
              <textarea class="form-control" name="description"></textarea>
            </div>

            <div class="col-md-6 mb-3">
              <label class="form-label">Quantity</label>
              <input type="number" class="form-control" name="quantity">
            </div>

            <div class="col-md-6 mb-3">
              <label class="form-label">Fertilizer Image</label>
              <input type="file" class="form-control" name="fertilizer_image">
            </div>

            <div class="col-md-6 mb-3">
              <label class="form-label">Status</label>
              <select class="form-select" name="status">
                <option value="1">Active</option>
                <option value="0">Inactive</option>
              </select>
            </div>

            <div class="col-md-6 mb-3">
              <label class="form-label">Created At</label>
              <input type="date" class="form-control" name="created_at">
            </div>

          </div>

          <button type="submit" class="btn btn-primary px-4" name="submit">
            Submit
          </button>

        </form>
      </div>
    </div>
  </div>
</div>
