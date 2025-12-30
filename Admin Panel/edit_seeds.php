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

            <!-- Seed Name -->
            <div class="mb-3">
                <label class="form-label">Seed Name</label>
                <input type="text" name="name"  value="<?php echo $fetch->name; ?>"class="form-control" required>
            </div>

            <!-- Description -->
            <div class="mb-3">
                <label class="form-label">Description</label>
            <textarea class="form-control" name="description"><?php echo $fetch->description; ?></textarea>
            </div>

            <!-- Price -->
            <div class="mb-3">
                <label class="form-label">Price (₹)</label>
                <input type="number" step="0.01" name="price"value="<?php echo $fetch->price; ?>" class="form-control" required>
            </div>

            <!-- Quantity -->
            <div class="mb-3">
                <label class="form-label">Quantity</label>
                <input type="number" name="quantity" class="form-control"value="<?php echo $fetch->quantity; ?>" required>
            </div>

            <!-- Image -->
            <div class="mb-3">
                <label class="form-label">Seed Image</label>
                <input type="file" name="seed_image" class="form-control">
                <img  src="assets/images/seeds/<?php echo $fetch->seed_image; ?>"width="80px" >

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

            <button type="submit" class="btn btn-success w-100" name="Update">Update</button>

        </form>
    </div>

</div>


