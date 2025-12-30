<?php include_once('header.php'); ?>
<div class="container-fluid">
    <div class="row">

        <!-- LEFT SIDEBAR -->
        <div class="col-md-2 bg-dark text-white min-vh-100 p-3">
            <h5 class="mb-3">Admin Panel</h5>
            <ul class="nav flex-column">
                <!-- sidebar links -->
            </ul>
        </div>

        <!-- RIGHT CONTENT AREA -->
        <div class="col-md-10 p-4">

            <h2 class="fw-bold text-success mb-4 text-center">
                Manage Categories
            </h2>

            <div class="table-responsive shadow-sm rounded">
                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-success">
                        <tr>
                            <th class="text-center">Category ID</th>
                            <th>Category Name</th>
                            <th>Status</th>
                            <th>Created At</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                    <?php foreach($mng_cate as $value) { ?>
                        <tr>
                            <td class="text-center"><?php echo $value->category_id; ?></td>
                            <td><?php echo $value->category_name; ?></td>
                            <td><?php echo $value->status; ?></td>
                            <td><?php echo $value->created_at; ?></td>

                            <td class="text-center">
                                <!-- ✏️ EDIT BUTTON -->
                                <a href="edit_categories?edit_cate=<?php echo $value->category_id; ?>" 
                                   class="btn btn-sm btn-primary me-1">
                                    Edit
                                </a>

                                <!-- 🗑 DELETE BUTTON -->
                                <a href="delete_category.php?del_cate=<?php echo $value->category_id; ?>" 
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('Are you sure you want to delete this category?')">
                                    Delete
                                </a>
                            </td>
                        </tr>
                    <?php } ?>
                    </tbody>

                </table>
            </div>

        </div>
    </div>
</div>
