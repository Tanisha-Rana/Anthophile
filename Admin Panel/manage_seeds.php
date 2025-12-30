<?php

include_once('header.php');
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Seeds — Anthophile Admin</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background: #f7f9fc;
      font-family: "Poppins", sans-serif;
    }

    .page-title {
      font-weight: 700;
      color: #2b5e2b;
      margin-top: 30px;
      margin-bottom: 25px;
      text-align: center;
    }

    .table-card {
      background: #ffffff;
      border-radius: 16px;
      padding: 20px;
      box-shadow: 0 4px 18px rgba(0, 0, 0, 0.08);
    }

    th {
      background: #2b5e2b !important;
      color: #fff !important;
      font-weight: 600;
    }

    td img {
      width: 55px;
      height: 55px;
      border-radius: 8px;
      object-fit: cover;
    }

    .btn-edit {
      background: #2b5e2b;
      color: #fff;
      padding: 5px 12px;
      border-radius: 8px;
    }

    .btn-delete {
      background: #c82333;
      color: #fff;
      padding: 5px 12px;
      border-radius: 8px;
    }
  </style>
</head>

<body>

  <div class="container">

    <h2 class="page-title">Manage Seeds</h2>

    <div class="table-card">

      <table class="table table-bordered table-striped text-center align-middle">
        <thead>
          <tr>
            <th>Seed ID</th>
            <th>Category</th>
            <th>Name</th>
            <th>Description</th>
            <th>Price (₹)</th>
            <th>Quantity</th>
            <th>Seed Image</th>
            <th>Status</th>
            <th>Created At</th>
            <th>Action</th>
          </tr>
        </thead>

        <tbody>
<?php
foreach($mng_seeds as $value){
?>          <tr>
            <td><?php echo $value->seed_id?></td>
            <td><?php echo $value->category_id?></td>
            <td><?php echo $value->name?></td>
            <td><?php echo $value->description?></td>
            <td><?php echo $value->price?></td>
            <td><?php echo $value->quantity?></td>
            <td><img src="assets/images/seeds/<?php echo $value->seed_image?>" alt=""></td>
            <td><?php echo $value->status?></td>
            <td><?php echo $value->created_at?></td>
            <td>
        <a href="edit_seeds?edit_seed=<?php echo $value->seed_id?>" class="btn btn-danger">Edit</a>
				<a href="delete?del_seed=<?php echo $value->seed_id?>" class="btn btn-danger">Delete</a>
            </td>
          </tr>

        <?php
}
        ?>  
            

        </tbody>
      </table>

    </div>

  </div>

</body>
</html>
