<?php
include_once('header.php');
?>

<div class="container-fluid">
    <div class="row">

        <!-- RIGHT SIDE CONTENT -->
        <div class="col-md-10 ms-auto p-4">

            <h3 class="mb-3 text-center">Manage Customers</h3>

            <table class="table table-bordered table-striped text-center">
                <thead class="table-dark">
                    <tr>
                        <th>Customer ID</th>
                        <th>Full Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Password</th>
                        <th>Address</th>
                        <th>Status</th>
                        <th>Created At</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                   

            <?php
            foreach($mng_customer as $value){

            
            ?>
                    <tr>
                        <td><?php echo $value->customer_id ?></td>
                        <td><?php echo $value->full_name?></td>
                        <td><?php echo $value->email?></td>
                        <td><?php echo $value->phone?></td>
                        <td><?php echo $value->password?></td>
                        <td><?php echo $value->address?></td>
                        <td><?php echo $value->status?></td>
                        <td><?php echo $value->created_at?></td>
                        <td>
                            <button class="btn btn-primary btn-sm">Update</button>
				<a href="delete?del_cust=<?php echo $value->customer_id?>" class="btn btn-danger">Delete</a>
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


