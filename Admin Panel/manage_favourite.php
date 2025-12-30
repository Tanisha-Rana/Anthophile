<?php
include_once('header.php');
?>

<div class="container-fluid">
    <div class="row">

        <!-- RIGHT SIDE CONTENT -->
        <div class="col-md-10 ms-auto p-4">

            <h3 class="mb-3 text-center">Manage Favourite Products</h3>

            <table class="table table-bordered table-striped text-center">
                <thead class="table-dark">
                    <tr>
                        <th>Favourite ID</th>
                        <th>Customer ID</th>
                        <th>Product Type</th>
                        <th>Product ID</th>
                        <th>Added At</th>
                    </tr>
                </thead>

                <tbody>

                 

                 
<?php
foreach($mng_frtv as $value){
?>
                    <tr>
                        <td><?php echo $value->favourite_id?></td>
                        <td><?php echo $value->customer_id?></td>
                        <td><?php echo $value->product_type?></td>
                        <td><?php echo $value->product_id?></td>
                        <td><?php echo $value->added_at?></td>
                        <a href="delete?del_fav=<?php echo $value->favourite_id?>" class="btn btn-danger">Delete</a>

                    </tr>
<?php
}
?>
                </tbody>
            </table>

        </div>

    </div>
</div>

