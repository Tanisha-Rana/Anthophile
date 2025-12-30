<?php 
include_once('header.php');
$obj = new model();
$mng_seeds = $obj->select('seeds');
?>

<style>
    body {
        font-family: "Poppins", sans-serif;
        background-color: #f1f8e9;
    }
    .page-title {
        text-align: center;
        margin-top: 30px;
        font-weight: 600;
        color: #2e7d32;
    }
    .seed-card {
        background: #ffffff;
        border-radius: 18px;
        overflow: hidden;
        border: 1px solid #c8e6c9;
        position: relative;
        transition: all 0.3s ease;
    }
    .seed-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 18px 38px rgba(0,0,0,0.14);
    }
    .seed-img {
        width: 100%;
        height: 260px;
        object-fit: cover;
    }

    .price-old {
        text-decoration: line-through;
        color: #9e9e9e;
        font-size: 14px;
    }
    .price-new {
        color: #2e7d32;
        font-weight: 700;
        font-size: 1.1rem;
        display: block;
        margin-bottom: 12px;
    }

    /* ❤️ Favourite Icon */
    .fav-icon {
        position: absolute;
        top: 14px;
        right: 14px;
        background: #ffffff;
        width: 38px;
        height: 38px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #dc2626;
        font-size: 18px;
        cursor: pointer;
        box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        transition: 0.25s;
    }
    .fav-icon:hover {
        transform: scale(1.15);
        background: #dc2626;
        color: #ffffff;
    }

    /* Buttons */
    .btn-view,
    .btn-add {
        width: 100%;
        padding: 10px 0;
        border-radius: 10px;
        font-weight: 600;
        border: none;
        text-decoration: none;
        display: block;
        text-align: center;
        transition: 0.25s;
    }

    .btn-view {
        background: #e8f5e9;
        color: #2e7d32;
        margin-bottom: 8px;
    }

    .btn-view:hover {
        background: #c8e6c9;
    }

    .btn-add {
        background: linear-gradient(135deg, #2e7d32, #1b5e20);
        color: #ffffff;
    }

    .btn-add:hover {
        background: linear-gradient(135deg, #1b5e20, #14532d);
        box-shadow: 0 8px 18px rgba(46,125,50,0.35);
    }
</style>

<h2 class="page-title">🌾 Seeds Collection</h2>

<div class="container mt-4 mb-5">
    <div class="row g-4">

        <?php foreach($mng_seeds as $value) { ?>
        
        <div class="col-md-3 col-sm-6">
            <div class="seed-card">

                <!-- ❤️ Favourite -->
                <a href="add_to_favourite?seed_id=<?php echo $value->seed_id; ?>" 
                   class="fav-icon" title="Add to Favourites">
                    ♥
                </a>

                <!-- Image -->
                <img src="../Admin Panel/assets/images/seeds/<?php echo $value->seed_image; ?>" 
                     class="seed-img">

                <div class="p-3 text-center">

                    <!-- Name -->
                    <h5 class="fw-bold"><?php echo $value->name; ?></h5>

                    <!-- Price -->
                    <span class="price-old">₹<?php echo $value->price + 50; ?></span>
                    <span class="price-new">₹<?php echo $value->price; ?></span>

                    <!-- View Button -->
                    <a href="seed_details?seed_id=<?php echo $value->seed_id; ?>" 
                       class="btn-view">
                        View Details
                    </a>

                    <!-- Add to Cart -->
                    <a href="cart?seed_id=<?php echo $value->seed_id; ?>" 
                       class="btn-add">
                        Add to Cart
                    </a>

                </div>
            </div>
        </div>

        <?php } ?>

    </div>
</div>

<?php include_once('footer.php'); ?>
