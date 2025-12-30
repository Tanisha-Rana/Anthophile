<?php 
include_once('header.php'); 
$obj = new model();
$mng_offers = $obj->select('offers'); 
?>

<style>
body{
    background-color:#f1f8e9;
    font-family:"Poppins",sans-serif;
}
.page-title{
    text-align:center;
    margin-top:30px;
    font-weight:600;
    color:#2e7d32;
}
.offer-banner{
    width:100%;
    height:280px;
    border-radius:15px;
    object-fit:cover;
    margin-top:20px;
    box-shadow:0 4px 12px rgba(0,0,0,.2);
}
.offer-card{
    background:#ffffff;
    border-radius:18px;
    overflow:hidden;
    border:1px solid #c8e6c9;
    position:relative;
    transition:.3s;
    height:100%;
}
.offer-card:hover{
    transform:translateY(-6px);
    box-shadow:0 18px 38px rgba(0,0,0,.14);
}
.offer-img{
    height:240px;
    width:100%;
    object-fit:cover;
}

/* ❤️ Favourite */
.fav-icon{
    position:absolute;
    top:14px;
    right:14px;
    background:#ffffff;
    width:38px;
    height:38px;
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    color:#dc2626;
    font-size:18px;
    text-decoration:none;
    box-shadow:0 4px 12px rgba(0,0,0,.2);
    transition:.25s;
}
.fav-icon:hover{
    background:#dc2626;
    color:#ffffff;
    transform:scale(1.15);
}

.offer-badge{
    background:#e53935;
    color:#ffffff;
    padding:6px 14px;
    border-radius:20px;
    font-size:13px;
    font-weight:600;
    display:inline-block;
    margin-bottom:8px;
}

.offer-desc{
    font-size:14px;
    color:#616161;
    margin-bottom:8px;
}

/* Buttons */
.btn-view,.btn-buy{
    width:100%;
    padding:10px 0;
    border-radius:10px;
    font-weight:600;
    text-decoration:none;
    display:block;
    text-align:center;
    transition:.25s;
}
.btn-view{
    background:#e8f5e9;
    color:#2e7d32;
    margin-bottom:8px;
}
.btn-view:hover{
    background:#c8e6c9;
}
.btn-buy{
    background:linear-gradient(135deg,#2e7d32,#1b5e20);
    color:#ffffff;
}
.btn-buy:hover{
    background:linear-gradient(135deg,#1b5e20,#14532d);
    box-shadow:0 8px 18px rgba(46,125,50,.35);
}
</style>

<h2 class="page-title">✨ Festival Special Offers ✨</h2>

<div class="container">
    <img src="images/Screenshot 2024-11-15 053456.png" class="offer-banner">
</div>

<div class="container mt-4 mb-5">
    <div class="row g-4">

        <?php foreach($mng_offers as $o){ ?>
        <div class="col-md-3 col-sm-6">
            <div class="offer-card">

                <!-- ❤️ Favourite -->
                <a href="add_to_favourite?offer_id=<?= $o->offer_id ?>" 
                   class="fav-icon" title="Add to Favourites">
                    ♥
                </a>

                <!-- Image -->
                <img src="../Admin Panel/assets/images/offers/<?= $o->offer_image ?>" 
                     class="offer-img">

                <div class="p-3 text-center">

                    <!-- Discount -->
                    <span class="offer-badge">
                        <?= $o->discount_percent ?>% OFF
                    </span>

                    <!-- Title -->
                    <h5 class="fw-bold text-success"><?= $o->title ?></h5>

                    <!-- Description -->
                    <p class="offer-desc">
                        <?= substr($o->description,0,70) ?>...
                    </p>

                    <!-- Dates -->
                    <small class="text-muted d-block mb-2">
                        <?= $o->start_date ?> – <?= $o->end_date ?>
                    </small>

                    <!-- View -->
                    <a href="offer_details?offer_id=<?= $o->offer_id ?>" 
                       class="btn-view">
                        View Offer
                    </a>

                    <!-- Grab -->
                    <a href="apply_offer?offer_id=<?= $o->offer_id ?>" 
                       class="btn-buy">
                        Grab Offer →
                    </a>

                </div>
            </div>
        </div>
        <?php } ?>

    </div>
</div>

<?php include_once('footer.php'); ?>
