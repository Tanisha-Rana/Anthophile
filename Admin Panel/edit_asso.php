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
        <h2 class="text-center text-success mb-4">Update Accessory</h2>

        <div class="card shadow border-0">
            <div class="card-body">

                <form method="POST" enctype="multipart/form-data">

                    <!-- Category -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Category</label>
                       <select class="form-control" name="category_id">
										<option value="">Select categories</option>
										<?php
										foreach($categories as $data)
										{
											if($data->category_id==$fetch->category_id)
											{
										?>
											<option value="<?php echo $data->category_id?>" selected>
															<?php echo $data->category_name?>
											</option>
										<?php
											}
											else
											{
											?>
											<option value="<?php echo $data->category_id?>">
															<?php echo $data->category_name?>
											</option>
										<?php		
											}
										}
										?>
									</select>
                    </div>

                    <!-- Name -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Accessory Name</label>
                        <input type="text" name="name"value="<?php echo $fetch->name; ?>" class="form-control" required>
                    </div>

                    <!-- Description -->
                    <div class="mb-3">
                <label class="form-label">Description</label>
<textarea class="form-control" name="description"><?php echo $fetch->description; ?></textarea>
            </div

                    <!-- Price -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Price (₹)</label>
                        <input type="number" step="0.01" name="price" value="<?php echo $fetch->price; ?>"class="form-control" required>
                    </div>

                    <!-- Quantity -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Quantity</label>
                        <input type="number" name="quantity"value="<?php echo $fetch->quantity; ?>" class="form-control" required>
                    </div>

                    <!-- Image -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Accessory Image</label>
                        <input type="file" name="accessory_image" class="form-control" required>
                                        <img  src="assets/images/accessories/<?php echo $fetch->accessory_image; ?>"width="80px" >

                    </div>
                    <?php
$status=$fetch->status;
								?>
            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-control">
                      <option value="1" <?php if($status=="1") echo "selected"; ?>>
                    Active
                </option>
                <option value="0" <?php if($status=="0") echo "selected"; ?>>
                    Inactive
                </option>
                </select>
            </div>
                    <!-- Button -->
                    <button type="submit" name="Update" class="btn btn-success w-100">
                        Update Accessory
                    </button>

                </form>

            </div>
        </div>
    </div>
</div>

