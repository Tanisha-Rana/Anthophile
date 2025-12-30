<?php include_once('header.php'); ?>

<style>
    .form-card {
        max-width: 600px;
        margin: 80px auto; /* space above the form */
        padding: 25px;
        border-radius: 15px;
        box-shadow: 0px 4px 15px rgba(0,0,0,0.1);
    }
    .form-title {
        font-weight: 700;
        color: #2d7a32;
        text-align: center;
        margin-bottom: 20px;
    }
</style>

<div class="form-card bg-white">
    <h3 class="form-title">Add New Category</h3>

    <form action="" method="post">

        <!-- category_id (hidden) -->
        <input type="hidden" name="category_id">

        <!-- category_name -->
        <div class="mb-3">
            <label class="form-label fw-bold">Category Name</label>
            <input type="text" name="category_name" class="form-control" placeholder="Enter Category Name" required>
        </div>

        <!-- status -->
        <div class="mb-3">
            <label class="form-label fw-bold">Status</label>
            <select name="status" class="form-select" required>
                <option value="1">Active</option>
                <option value="0">Inactive</option>
            </select>
        </div>

        <!-- created_at (readonly auto time) -->
        <div class="mb-3">
            <label class="form-label fw-bold">Created At</label>
            <input type="text" name="created_at" class="form-control" value="<?php echo date('Y-m-d H:i:s'); ?>" readonly>
        </div>

        <!-- submit -->
        <button type="submit" class="btn btn-success w-100 fw-bold" name="submit">Add Category</button>
    </form>
</div>
