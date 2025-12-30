<?php
include_once('header.php');
?>
<div class="container mt-5">
  <div class="row">

    <!-- Sidebar Left -->
    <div class="col-md-3"></div>

    <!-- Plants Table Right -->
    <div class="col-md-9">

      <h3 class="mb-3 text-success">Manage Plants</h3>

      <div class="card shadow-lg p-4">
        <table class="table table-bordered table-hover text-center">
          <thead class="table-dark">
            <tr>
              <th>Plant ID</th>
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
      foreach($mng_plants as $value){
      ?>
            <tr>
              <td><?php echo $value->plant_id?></td>
              <td><?php echo $value->category_id?></td>
              <td><?php echo $value->name?></td>
              <td><?php echo $value->description?></td>
              <td><?php echo $value->price?></td>
              <td><?php echo $value->quantity?></td>
              <td><img src="assets\images\plants\<?php echo $value->plant_image?>" class="img-fluid rounded"></td>
              <td><?php echo $value->status?></td>
              <td><?php echo $value->created_at?></td>
              <td>
                
                      				<a href="edit_plant?edit=<?php echo $value->plant_id?>" class="btn btn-primary">Edit</a>

				<a href="delete_plants?del_plant=<?php echo $value->plant_id?>" class="btn btn-danger">Delete</a>

              </td>
            </tr>

          <?php
      }
          ?>

      

          </tbody>
        </table>
      </div>

    </div>

  </div>
</div>
