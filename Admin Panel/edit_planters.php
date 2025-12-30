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
    <h3 class="form-title">Edit Planter</h3>

    <form action="" method="post" enctype="multipart/form-data">

        <!-- planter_id (hidden) -->
        <input type="hidden" name="planter_id" value="<?php echo $fetch->planter_id; ?>">

        <!-- category_id -->
        <div class="mb-3">
            <label class="form-label fw-semibold">Category</label>
            <select class="form-control" name="category_id">
                <option value="">Select Category</option>
                <?php
                foreach ($categories as $data) {
                    if ($data->category_id == $fetch->category_id) {
                ?>
                        <option value="<?php echo $data->category_id; ?>" selected>
                            <?php echo $data->category_name; ?>
                        </option>
                <?php } else { ?>
                        <option value="<?php echo $data->category_id; ?>">
                            <?php echo $data->category_name; ?>
                        </option>
                <?php
                    }
                }
                ?>
            </select>
        </div>

        <!-- name -->
        <div class="mb-3">
            <label class="form-label fw-bold">Planter Name</label>
            <input type="text" name="name" class="form-control"
                   value="<?php echo $fetch->name; ?>">
        </div>

        <!-- description -->
        <div class="mb-3">
            <label class="form-label fw-bold">Description</label>
            <textarea class="form-control" name="description"><?php echo $fetch->description; ?></textarea>
        </div>

        <!-- price -->
        <div class="mb-3">
            <label class="form-label fw-bold">Price</label>
            <input type="number" name="price" class="form-control"
                   value="<?php echo $fetch->price; ?>" required>
        </div>

        <!-- quantity -->
        <div class="mb-3">
            <label class="form-label fw-bold">Quantity</label>
            <input type="number" name="quantity" class="form-control"
                   value="<?php echo $fetch->quantity; ?>" required>
        </div>

        <!-- planter_image -->
        <div class="mb-3">
            <label class="form-label fw-bold">Planter Image</label>
            <input type="file" name="planter_image" class="form-control">
            <img src="assets/images/planters/<?php echo $fetch->planter_image; ?>" width="80px">
        </div>

        <!-- status -->
        <?php $status = $fetch->status; ?>
        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-control">
                <option value="1" <?php if ($status == "1") echo "selected"; ?>>Active</option>
                <option value="0" <?php if ($status == "0") echo "selected"; ?>>Inactive</option>
            </select>
        </div>

        <!-- created_at -->
        <div class="mb-3">
            <label class="form-label fw-bold">Created At</label>
            <input type="text" name="created_at" class="form-control"
                   value="<?php echo $fetch->created_at; ?>" readonly>
        </div>

        <!-- submit -->
        <button type="submit" class="btn btn-success w-100 fw-bold" name="update">
            Edit Planter
        </button>

    </form>
</div>
