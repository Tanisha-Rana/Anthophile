<?php include_once('header.php'); ?>

<style>
    body {
        font-family: "Poppins", sans-serif;
        background-color: #f4f9f4;
    }
    .form-container {
        width: 60%;
        margin: 40px auto;
        background: #fff;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 0 12px rgba(0,0,0,0.1);
    }
    .form-title {
        font-size: 26px;
        text-align: center;
        margin-bottom: 20px;
        font-weight: 600;
        color: #2e7d32;
    }
</style>

<div class="form-container">
    <h2 class="form-title">Update Offer</h2>

    <form action="" method="post" enctype="multipart/form-data">

        <div class="form-group mb-3">
            <label><b>Offer Title</b></label>
            <input type="text" name="title" value=" <?php echo $fetch->title; ?>" class="form-control" placeholder="Enter offer title" required>
        </div>

        <div class="form-group mb-3">
            <label><b>Description</b></label>
<textarea class="form-control" name="description"><?php echo $fetch->description; ?></textarea>
        </div>

        <div class="form-group mb-3">
            <label><b>Discount (%)</b></label>
            <input type="number"value="<?php echo $fetch->discount_percent;?>" name="discount_percent"  class="form-control" placeholder="Enter discount %" required>
        </div>

        <div class="form-group mb-3">
            <label><b>Start Date</b></label>
            <input type="date" name="start_date" value="<?php echo $fetch->start_date; ?>" class="form-control" required>
        </div>

        <div class="form-group mb-3">
            <label><b>End Date</b></label>
            <input type="date" name="end_date" value="<?php echo $fetch->end_date; ?>" class="form-control" required>
        </div>

        <div class="form-group mb-3">
            <label><b>Offer Image</b></label>
            <input type="file" name="offer_image" class="form-control" required>
                            <img  src="assets/images/offers/<?php echo $fetch->offer_image; ?>"width="80px" >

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

        <button type="submit" name="Update" class="btn btn-success w-100">
          Update Offer
        </button>
    </form>
</div>

