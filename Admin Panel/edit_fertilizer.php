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
              <input type="text" class="form-control" name="fertilizer_id" value="<?php echo $fetch->fertilizer_id?>">
            </div>

            <!-- ✅ CATEGORY DROPDOWN -->
            <div class="col-md-6 mb-3">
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

            <div class="col-md-6 mb-3">
              <label class="form-label">Name</label>
              <input type="text" class="form-control" name="name" value="<?php echo $fetch->name; ?>">
            </div>

            <div class="col-md-6 mb-3">
              <label class="form-label">Price</label>
              <input type="number" class="form-control" name="price" value="<?php echo $fetch->price; ?>">
            </div>

            <div class="col-md-12 mb-3">
              <label class="form-label">Description</label>
<textarea class="form-control" name="description"><?php echo $fetch->description; ?></textarea>
            </div>

            <div class="col-md-6 mb-3">
              <label class="form-label">Quantity</label>
              <input type="number" class="form-control" name="quantity" value="<?php echo $fetch->quantity; ?>">
            </div>

            <div class="col-md-6 mb-3">
<input type="file" class="form-control" name="fertilizer_image">
<img  src="assets/images/fertilizer/<?php echo $fetch->fertilizer_image; ?>"width="80px" >

            </div>

              <?php
								$status=$fetch->status;
								?>
            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-control">
                      <option value="1" <?php if($status=="1") echo "selected"; ?>?>
                    Active
                </option>
                <option value="0" <?php if($status=="0") echo "selected"; ?>>
                    Inactive
                </option>
                </select>
            </div>

          

          </div>

       <button type="submit" name="Update" class="btn btn-success">
  Update Category
</button>

        </form>
      </div>
    </div>
  </div>
</div>