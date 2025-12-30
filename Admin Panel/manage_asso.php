<?php
include_once('header.php');
?>

<style>
.content-wrapper{
    margin-left:260px;   /* sidebar space */
    padding:20px;
}
.table img{
    border-radius:8px;
}
</style>

<div class="content-wrapper">

    <h3 class="mb-4 text-success fw-bold">Manage Accessories</h3>

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle text-center">

            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Category ID</th>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Price (₹)</th>
                    <th>Qty</th>
                    <th>Image</th>
                    <th>Status</th>
                    <th>Created At</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>

            <?php
       
                foreach($mng_assoo as $value){
            ?>
                <tr>
                    <td><?= $value->accessory_id ?></td>
                    <td><?= $value->category_id ?></td>
                    <td><?= $value->name ?></td>
                    <td><?= $value->description ?></td>
                    <td><?= $value->price ?></td>
                    <td><?= $value->quantity ?></td>

                                  <td> <img width="100px" src="assets/images/accessories/<?php echo $value->accessory_image?>"/></td>


                    <td>
                        <?php if($value->status == 1){ ?>
                            <span class="badge bg-success">Active</span>
                        <?php } else { ?>
                            <span class="badge bg-danger">Inactive</span>
                        <?php } ?>
                    </td>

                    <td><?= $value->created_at ?></td>

                    <td>
                                          			<a href="edit_asso?edit_aso=<?php echo $value->accessory_id?>" class="btn btn-danger">Edit</a>


                       				<a href="delete?del_asso=<?php echo $value->accessory_id?>" class="btn btn-danger">Delete</a>

                    </td>
                </tr>

            <?php
                }
            
            ?>
               
           

            </tbody>

        </table>
    </div>

</div>
