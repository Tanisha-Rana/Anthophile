<?php include_once('header.php'); ?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Offers — Anthophile Admin</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#f7f9fc;
    font-family:"Poppins",sans-serif;
}

.page-title{
    text-align:center;
    font-weight:700;
    color:#2b5e2b;
    margin:30px 0;
}

.table-card{
    background:#fff;
    border-radius:16px;
    padding:20px;
    box-shadow:0 4px 18px rgba(0,0,0,0.08);
}

th{
    background:#2b5e2b !important;
    color:#fff !important;
}

td img{
    width:60px;
    height:60px;
    border-radius:8px;
    object-fit:cover;
}

.btn-edit{
    background:#2b5e2b;
    color:#fff;
    padding:6px 14px;
    border-radius:8px;
    text-decoration:none;
    font-size:14px;
}

.btn-delete{
    background:#c82333;
    color:#fff;
    padding:6px 14px;
    border-radius:8px;
    text-decoration:none;
    font-size:14px;
}

.btn-edit:hover,
.btn-delete:hover{
    opacity:0.9;
    color:#fff;
}
</style>
</head>

<body>

<div class="container">

    <h2 class="page-title">Manage Offers</h2>

    <div class="table-card">

        <table class="table table-bordered table-striped align-middle text-center">
            <thead>
                <tr>
                    <th>Offer ID</th>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Discount (%)</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                    <th>Image</th>
                    <th>Status</th>
                    <th>Created At</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
            <?php foreach($mng_offers as $value){ ?>
                <tr>
                    <td><?php echo $value->offer_id; ?></td>
                    <td><?php echo $value->title; ?></td>
                    <td><?php echo $value->description; ?></td>
                    <td><?php echo $value->discount_percent; ?>%</td>
                    <td><?php echo $value->start_date; ?></td>
                    <td><?php echo $value->end_date; ?></td>

                    <td>
                        <img src="assets/images/offers/<?php echo $value->offer_image; ?>" alt="offer">
                    </td>

                    <td><?php echo $value->status; ?></td>
                    <td><?php echo $value->created_at; ?></td>

                    <td>
                               <a href="edit_offers?edit_offer=<?php echo $value->offer_id?>" class="btn btn-danger">Edit</a>


                        <a href="delete?del_offer=<?php echo $value->offer_id; ?>"
                           class="btn-delete"
                           onclick="return confirm('Are you sure you want to delete this offer?')">
                           Delete
                        </a>
                    </td>
                </tr>
            <?php } ?>
            </tbody>

        </table>

    </div>

</div>

</body>
</html>
