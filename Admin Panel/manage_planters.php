<?php
include_once('header.php');
?>
<div class="container mt-5">
  <div class="row">

    <!-- Sidebar Left -->
    <div class="col-md-3"></div>

    <!-- Planter Table Right -->
    <div class="col-md-9">

      <h3 class="mb-3 text-success">Manage Planters</h3>

      <div class="card shadow-lg p-4">
        <table class="table table-bordered table-hover text-center">
          <thead class="table-dark">
            <tr>
              <th>Planter ID</th>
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
       foreach($mng_planters as $value){
       ?>
            <tr>
              <td><?php echo $value->planter_id?></td>
              <td><?php echo $value->category_id?></td>
              <td><?php echo $value->name?></td>
              <td><?php echo $value->description?></td>
              <td><?php echo $value->price?></td>
              <td><?php echo $value->quantity?></td>
              <td><img  width="50px" src="assets/images/planters/<?php echo $value->planter_image?>"></td>
              <td><<?php echo $value-> status ?></td>
              <td><?php echo $value->created_at?></td>
              <td>
<a href="edit_planters?edit_planters=<?php echo $value->planter_id; ?>" class="btn btn-primary">Edit</a>
				<a href="delete?del_planter=<?php echo $value->planter_id?>" class="btn btn-danger">Delete</a>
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
