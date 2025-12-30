<?php
include_once('header.php');
?>

<div class="container-fluid">
    <div class="row">

        <!-- RIGHT SIDE CONTENT -->
        <div class="col-md-10 ms-auto p-4">

            <h3 class="mb-3 text-center">Manage Feedback</h3>

            <table class="table table-bordered table-striped text-center">
                <thead class="table-dark">
                    <tr>
                        <th>Feedback ID</th>
                        <th>Customer ID</th>
                        <th>Message</th>
                        <th>Rating</th>
                        <th>Created At</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    <?php
                    foreach ($mng_feedback as $value) {


                        ?>
                        <tr>
                            <td><?php echo $value->feedback_id?></td>
                            <td><?php echo $value->customer_id?></td>
                            <td><?php echo $value->message?></td>
                            <td><?php echo $value->rating?></td>
                            <td><?php echo $value->created_at?></td>
                            <td>
                                <button class="btn btn-info btn-sm">View</button>
                                <button class="btn btn-success btn-sm">Reply</button>
				<a href="delete?del_feed=<?php echo $value->feedback_id?>" class="btn btn-danger">Delete</a>
                            </td>
                        </tr>
                        <?php
                    } ?>
                </tbody>
            </table>

        </div>

    </div>
</div>