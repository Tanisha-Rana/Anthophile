<?php 
include_once('header.php'); 
$obj = new model();
$mng_fertilizer = $obj->select('fertilizers');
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
    .fert-card {
        background: #ffffff;
        border-radius: 18px;
        overflow: hidden;
        border: 1px solid #c8e6c9;
        position: relative;
        transition: all 0.3s ease;
    }
    .fert-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 18px 38px rgba(0,0,0,0.14);
    }
    .fert-img {
        width: 100%;
        height: 260px;
        object-fit: cover;
    }

    .price-new {
        color: #2e7d32;
        font-weight: 700;
        font-size: 1.1rem;
        display: block;
        margin: 10px 0;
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
        text-decoration: none;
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

    .fert-desc {
        font-size: 14px;
        color: #616161;
        margin-bottom: 10px;
    }
</style>

<h2 class="page-title">🌱 Organic Fertilizers</h2>

<div class="container mt-4 mb-5">
    <div class="row g-4">

        <?php foreach($mng_fertilizer as $p) { ?>
        
        <div class="col-md-3 col-sm-6">
            <div class="fert-card">

                <!-- ❤️ Favourite -->
                <a href="add_to_favourite?fertilizer_id=<?php echo $p->fertilizer_id; ?>" 
                   class="fav-icon" title="Add to Favourites">
                    ♥
                </a>

                <!-- Image -->
                <img src="../Admin Panel/assets/images/fertilizer/<?php echo $p->fertilizer_image; ?>" 
                     class="fert-img">

                <div class="p-3 text-center">

                    <!-- Name -->
                    <h5 class="fw-bold"><?php echo $p->name; ?></h5>

                    <!-- Description -->
                    <p class="fert-desc">
                        <?php echo substr($p->description, 0, 70); ?>...
                    </p>

                    <!-- Price -->
                    <span class="price-new">₹<?php echo $p->price; ?></span>

                    <!-- View Details -->
                    <a href="fertilizer_details?fertilizer_id=<?php echo $p->fertilizer_id; ?>" 
                       class="btn-view">
                        View Details
                    </a>

                    <!-- Add to Cart -->
                    <a href="cart?fertilizer_id=<?php echo $p->fertilizer_id; ?>" 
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
