<?php include_once('header.php'); ?>

<?php $status = $fetch->status; ?>

<style>
    .form-card {
        max-width: 600px;
        margin: 80px auto;
        padding: 25px;
        border-radius: 15px;
        box-shadow: 0px 4px 15px rgba(0, 0, 0, 0.1);
    }

    .form-title {
        font-weight: 700;
        color: #2d7a32;
        text-align: center;
        margin-bottom: 20px;
    }
</style>

<div class="form-card bg-white">
    <h3 class="form-title">Update Category</h3>

    <form method="post">

        <!-- hidden category id -->
        <input type="hidden" name="category_id" value="<?php echo $fetch->category_id; ?>">

        <!-- category name -->
        <div class="mb-3">
            <label class="form-label fw-bold">Category Name</label>
            <input type="text" name="category_name" class="form-control" value="<?php echo $fetch->category_name; ?>"
                required>
        </div>

        <!-- status -->
        <div class="mb-3">
            <label class="form-label fw-bold">Status</label>
            <select name="status" class="form-select" required>
                <option value="1" <?php if ($status == "1")
                    echo "selected"; ?>>
                    Active
                </option>
                <option value="0" <?php if ($status == "0")
                    echo "selected"; ?>>
                    Inactive
                </option>
            </select>
        </div>

        <!-- created at -->
        <div class="mb-3">
            <label class="form-label fw-bold">Created At</label>
            <input type="text" class="form-control" value="<?php echo $fetch->created_at; ?>" readonly>
        </div>


        <button type="submit" name="Update" class="btn btn-success">
            Update Category
        </button>

    </form>
</div>