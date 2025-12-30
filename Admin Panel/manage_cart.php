<?php
include_once('header.php');
?>

<div class="container mt-4">
    <h3 class="mb-3 text-center">Manage Cart</h3>

    <table class="table table-bordered table-striped text-center">
        <thead class="table-dark">
            <tr>
                <th>Cart ID</th>
                <th>Customer ID</th>
                <th>Category id</th>
                <th>Plant name</th>
                <th>plant image</th>
                <th>price</th>
                <th>Quantity</th>
                <th>Added At</th>
            </tr>
        </thead>

        <tbody>
    <?php
    foreach($mng_cart as $value){
    ?>
            <tr>
                <td><?php echo $value->cart_id?></td>
                <td><?php echo $value->customer_id?></td>
                <td><?php echo $value->category_id?></td>
                <td><?php echo $value->plant_name?></td>
                <td><?php echo $value->plant_image?></td>
                <td><?php echo $value->price?></td>
                  <td><?php echo $value->quantity?></td>
                    <td><?php echo $value->created_at?></td>
         </tr>
           <?php
           }?>
        </tbody>
    </table>
</div>


