<?php
include_once('header.php');

if(!isset($_SESSION['customer_id']))
{
    header("location:login");
    exit;
}

$customer_id = $_SESSION['customer_id'];

$obj = new model();
$where = array("customer_id" => $customer_id);
$run = $obj->select_where('customers', $where);

if($run->num_rows == 1)
{
    $fetch = $run->fetch_object();
}
else
{
    echo "<script>alert('User not found');</script>";
}
?>


    <!-- Contact Section Begin -->
    <section class="contact spad">
    <div class="container">
        <div class="row">
            <div class="offset-lg-2 col-lg-8">

                <h3 align="center" class="mb-5">Edit Profile</h3>

                <form action="" method="post">

                    <div class="col-lg-12 m-2">
                        <input type="text" name="full_name" class="form-control"
                               value="<?php echo $fetch->full_name; ?>" required>
                    </div>

                    <div class="col-lg-12 m-2">
                        <input type="email" name="email" class="form-control"
                               value="<?php echo $fetch->email; ?>" required>
                    </div>

                    <div class="col-lg-12 m-2">
                        <input type="text" name="phone" class="form-control"
                               value="<?php echo $fetch->phone; ?>" required>
                    </div>

                    <div class="col-lg-12 m-2">
                        <input type="text" name="address" class="form-control"
                               value="<?php echo $fetch->address; ?>" required>
                    </div>

                    <div class="col-lg-12 text-center mt-4">
                        <button type="submit" name="save" class="site-btn">
                            Save Changes
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</section>

    <!-- Contact Section End -->