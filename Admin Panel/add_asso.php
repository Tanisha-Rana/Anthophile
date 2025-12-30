<?php
include_once('header.php');
$obj = new model();

// fetch categories for dropdown
$categories = $obj->select('categories');

// form submit

?>

<style>
    .content-wrapper {
        margin-left: 260px;
        padding: 25px;
    }
</style>

<div class="content-wrapper">
    <div class="container mt-4">
        <h2 class="text-center text-success mb-4">➕ Add Accessory</h2>

        <div class="card shadow border-0">
            <div class="card-body">

                <form method="POST" enctype="multipart/form-data">

                    <!-- Category -->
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

                    <!-- Name -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Accessory Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>

                    <!-- Description -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Description</label>
                        <textarea name="description" class="form-control" rows="3"></textarea>
                    </div>

                    <!-- Price -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Price (₹)</label>
                        <input type="number" step="0.01" name="price" class="form-control" required>
                    </div>

                    <!-- Quantity -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Quantity</label>
                        <input type="number" name="quantity" class="form-control" required>
                    </div>

                    <!-- Image -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Accessory Image</label>
                        <input type="file" name="accessory_image" class="form-control" required>
                    </div>

                    <!-- Status -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Status</label>
                        <select name="status" class="form-select">
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>

                    <!-- Button -->
                    <button type="submit" name="add_accessory" class="btn btn-success w-100">
                        Add Accessory
                    </button>

                </form>

            </div>
        </div>
    </div>
</div>

