<?php
include_once('header.php');
?>
<div class="container mt-5">
  <div class="row">

    <!-- Sidebar Left -->
    <div class="col-md-3"></div>

    <!-- Table Right Side -->
    <div class="col-md-9">

      <h3 class="mb-3 text-success">Manage Gifts</h3>

      <div class="card shadow-lg p-4">
        <table class="table table-bordered table-hover text-center">
          <thead class="table-dark">
            <tr>
              <th>Gift ID</th>
              <th>Category ID</th>
              <th>Name</th>
              <th>Description</th>
              <th>Price</th>
              <th>Quantity</th>
              <th>Image</th>
              <th>Status</th>
              <th>Created At</th>
              <th>Actions</th>
            </tr>
          </thead>

          <tbody>

          
            <?php
            foreach($mng_gifts as $value){
              ?>
            
            
            <tr>
              <td><?php echo $value->gift_id?></td>
              <td><?php echo $value->category_id?></td>
              <td><?php echo $value->name?></td>
              <td><?php echo $value->description?></td>
              <td><?php echo $value->price?></td>
              <td><?php echo $value->quantity?></td>
              <td><img src="assets\images\gifts\<?php echo $value->gift_image?>" class="img-fluid rounded"></td>
              <td><?php echo $value->status?></td>
              <td><?php echo $value->created_at?></td>
              <td>
<a href="edit_gifts?edit_gift=<?php echo $value->gift_id;?>" class="btn btn-primary">Edit</a>		
		<a href="delete?del_gift=<?php echo $value->gift_id?>" class="btn btn-danger">Delete</a>
              </td>
            </tr>
<?php
}?>
          </tbody>
        </table>
      </div>

    </div>
  </div>
</div>
