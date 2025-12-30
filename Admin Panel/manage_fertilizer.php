<?php
include_once('header.php');
?>
<div class="container mt-5">
  <div class="row">

    <!-- Sidebar (Left) -->
    <div class="col-md-3"></div>

    <!-- Manage Fertilizer Table (Right) -->
    <div class="col-md-9">
      <h3 class="mb-3 text-success">Manage Fertilizers</h3>

     
        <table class="table table-bordered table-hover text-center">
          <thead class="table-dark">
            <tr>
              <th>Fertilizer ID</th>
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
foreach($mng_fertilizer as $value){
?>
            <tr>
              <td><?php echo $value->fertilizer_id?></td>
              <td><?php echo $value->category_id?></td>
              <td><?php  echo $value->name?></td>
              <td><?php echo $value->description?></td>
              <td><?php echo $value->price?></td>
              <td><?php echo $value->quantity?></td>
              <td> <img width="100px" src="assets/images/Fertilizer/<?php echo $value->fertilizer_image?>"/></td>
              <td><?php echo $value->status?></td>
              <td><?php echo $value->created_at?></td>
              <td>
                  			<a href="edit_fertilizer?edit_fer=<?php echo $value->fertilizer_id?>" class="btn btn-danger">Edit</a>

  			<a href="delete?del_fert=<?php echo $value->fertilizer_id?>" class="btn btn-danger">Delete</a>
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
