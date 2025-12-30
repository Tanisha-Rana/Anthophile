<?php
include_once('header.php');


$obj = new model();

/* fetch categories for dropdown */
$categories = $obj->select('categories');
?>

?>

<div class="container mt-4" style="margin-left:260px;">

    <div class="card shadow p-4 mx-auto" style="max-width: 450px;">
        <h3 class="text-center mb-4 text-success">Add Seeds</h3>

        <form method="POST" enctype="multipart/form-data" action="">

            <!-- CATEGORY DROPDOWN -->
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

            <!-- Seed Name -->
            <div class="mb-3">
                <label class="form-label">Seed Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>

            <!-- Description -->
            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="3"></textarea>
            </div>

            <!-- Price -->
            <div class="mb-3">
                <label class="form-label">Price (₹)</label>
                <input type="number" step="0.01" name="price" class="form-control" required>
            </div>

            <!-- Quantity -->
            <div class="mb-3">
                <label class="form-label">Quantity</label>
                <input type="number" name="quantity" class="form-control" required>
            </div>

            <!-- Image -->
            <div class="mb-3">
                <label class="form-label">Seed Image</label>
                <input type="file" name="seed_image" class="form-control">
            </div>

            <!-- Status -->
            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-control">
                    <option value="1">Active</option>
                    <option value="0">Inactive</option>
                </select>
            </div>

            <button type="submit" class="btn btn-success w-100" name="submit">Add Seeds</button>

        </form>
    </div>

</div>

<?php
include_once('footer.php');
?>
