<?php
include_once('header.php');
$obj = new model();

/* fetch categories for dropdown */
$categories = $obj->select('categories');
?>


<style>
    .form-card {
        max-width: 700px;
        margin: 80px auto;
        padding: 30px;
        background: #fff;
        border-radius: 15px;
        box-shadow: 0px 4px 15px rgba(0,0,0,0.1);
    }
    .form-title {
        font-weight: 700;
        color: #2d7a32;
        text-align: center;
        margin-bottom: 25px;
    }
</style>

<div class="form-card">
    <h3 class="form-title">Add New Planter</h3>

    <form action="" method="post" enctype="multipart/form-data">

        <!-- planter_id (hidden) -->
        <input type="hidden" name="planter_id">

        <!-- category_id -->
        <div class="mb-3">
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

        <!-- name -->
        <div class="mb-3">
            <label class="form-label fw-bold">Planter Name</label>
            <input type="text" name="name" class="form-control" placeholder="Enter Planter Name" required>
        </div>

        <!-- description -->
        <div class="mb-3">
            <label class="form-label fw-bold">Description</label>
            <textarea name="description" class="form-control" rows="3" placeholder="Enter Description" required></textarea>
        </div>

        <!-- price -->
        <div class="mb-3">
            <label class="form-label fw-bold">Price</label>
            <input type="number" name="price" class="form-control" placeholder="Enter Price" required>
        </div>

        <!-- quantity -->
        <div class="mb-3">
            <label class="form-label fw-bold">Quantity</label>
            <input type="number" name="quantity" class="form-control" placeholder="Enter Quantity" required>
        </div>

        <!-- planter_image -->
        <div class="mb-3">
            <label class="form-label fw-bold">Planter Image</label>
            <input type="file" name="planter_image" class="form-control" required>
        </div>

        <!-- status -->
        <div class="mb-3">
            <label class="form-label fw-bold">Status</label>
            <select name="status" class="form-select" required>
                <option value="1">Active</option>
                <option value="0">Inactive</option>
            </select>
        </div>

        <!-- created_at -->
        <div class="mb-3">
            <label class="form-label fw-bold">Created At</label>
            <input type="text" name="created_at" class="form-control"
                   value="<?php echo date('Y-m-d H:i:s'); ?>" readonly>
        </div>

        <!-- submit -->
        <button type="submit"name="submit" class="btn btn-success w-100 fw-bold">Add Planter</button>
    </form>
</div>
