<?php
include_once('header.php');
$mng = new model();

/* assume controller se data aa raha hai */
$mng_plants     = array_slice($mng_plants, 0, 4);
$mng_planters   = array_slice($mng_planters, 0, 4);
$mng_fertilizer = array_slice($mng_fertilizer, 0, 4);
$mng_gifts      = array_slice($mng_gifts, 0, 4);
$mng_seeds      = array_slice($mng_seeds, 0, 4);
$mng_offers     = array_slice($mng_offers, 0, 4);
?>

<!-- 🌿 HERO -->
<section class="hero-section position-relative">
    <img src="images/Screenshot 2024-11-15 032843.png" class="hero-img">
    <div class="hero-content position-absolute top-50 start-50 translate-middle text-center">
        <h1>Welcome to Anthophile</h1>
        <p>Happiness is availing great offers on Anthophile App!</p>
    </div>
</section>

<!-- ================= OFFERS ================= -->
<div class="container mt-5">
<div class="row g-4">
<?php foreach($mng_offers as $o){ ?>
<div class="col-md-3 col-sm-6">
    <div class="plant-card offer-card position-relative">

     <a href="add_to_favourite" class="fav-icon">♥</a>
        <img src="../Admin Panel/assets/images/offers/<?= $o->offer_image ?>" class="plant-img">

        <span class="offer-badge"><?= $o->discount_percent ?>% OFF</span>

        <div class="p-3 text-center">
            <h5><?= $o->title ?></h5>
            <p class="small"><?= substr($o->description,0,60) ?>...</p>

            <a href="offer_details?offer_id=<?= $o->offer_id ?>" class="btn-add-cart">
                View Offer
            </a>
        </div>
    </div>
</div>
<?php } ?>
</div>
</div>

<!-- ================= PLANTS ================= -->
<div class="container mt-5">
<h3 class="section-title">🌱 Plants</h3>
<div class="row g-4">

<?php foreach($mng_plants as $p){ ?>
<div class="col-md-3 col-sm-6">
    <div class="plant-card position-relative">

        <a href="add_to_favourite?type=plant&id=<?= $p->plant_id ?>" class="fav-icon">♥</a>

        <img src="../Admin Panel/assets/images/plants/<?= $p->plant_image ?>" class="plant-img">

        <div class="p-3 text-center">
            <h5><?= $p->name ?></h5>
            <span class="price-new">₹<?= $p->price ?></span>

            <a href="view_plant_details?plant_id=<?= $p->plant_id ?>" class="btn-add-cart">
                View Details
            </a>

            <a href="add_to_cart?type=plant&id=<?= $p->plant_id ?>" class="btn-add-cart mt-2">
                Add to Cart
            </a>
        </div>
    </div>
</div>
<?php } ?>

</div>
</div>

<!-- ================= PLANTERS ================= -->
<div class="container mt-5">
<h3 class="section-title">🪴 Planters</h3>
<div class="row g-4">

<?php foreach($mng_planters as $p){ ?>
<div class="col-md-3 col-sm-6">
    <div class="plant-card position-relative">

        <a href="add_to_favourite?type=planter&id=<?= $p->planter_id ?>" class="fav-icon">♥</a>

        <img src="../Admin Panel/assets/images/planters/<?= $p->planter_image ?>" class="plant-img">

        <div class="p-3 text-center">
            <h5><?= $p->name ?></h5>
            <span class="price-new">₹<?= $p->price ?></span>

            <a href="planter_details?planter_id=<?= $p->planter_id ?>" class="btn-add-cart">
                View Details
            </a>

            <a href="add_to_cart?type=planter&id=<?= $p->planter_id ?>" class="btn-add-cart mt-2">
                Add to Cart
            </a>
        </div>
    </div>
</div>
<?php } ?>

</div>
</div>

<!-- ================= FERTILIZERS ================= -->
<div class="container mt-5">
<h3 class="section-title">🌿 Fertilizers</h3>
<div class="row g-4">

<?php foreach($mng_fertilizer as $f){ ?>
<div class="col-md-3 col-sm-6">
    <div class="plant-card position-relative">

        <a href="add_to_favourite?type=fertilizer&id=<?= $f->fertilizer_id ?>" class="fav-icon">♥</a>

        <img src="../Admin Panel/assets/images/fertilizer/<?= $f->fertilizer_image ?>" class="plant-img">

        <div class="p-3 text-center">
            <h5><?= $f->name ?></h5>
            <span class="price-new">₹<?= $f->price ?></span>

            <a href="fertilizer_details?fertilizer_id=<?= $f->fertilizer_id ?>" class="btn-add-cart">
                View Details
            </a>

            <a href="add_to_cart?type=fertilizer&id=<?= $f->fertilizer_id ?>" class="btn-add-cart mt-2">
                Add to Cart
            </a>
        </div>
    </div>
</div>
<?php } ?>

</div>
</div>

<!-- ================= GIFTS ================= -->
<div class="container mt-5">
<h3 class="section-title">🎁 Gifts</h3>
<div class="row g-4">

<?php foreach($mng_gifts as $g){ ?>
<div class="col-md-3 col-sm-6">
    <div class="plant-card position-relative">

        <a href="add_to_favourite" class="fav-icon">♥</a>

        <img src="../Admin Panel/assets/images/gifts/<?= $g->gift_image ?>" class="plant-img">

        <div class="p-3 text-center">
            <h5><?= $g->name ?></h5>
            <span class="price-new">₹<?= $g->price ?></span>

            <a href="gift_details?gift_id=<?= $g->gift_id ?>" class="btn-add-cart">
                View Details
            </a>

            <a href="add_to_cart?type=gift&id=<?= $g->gift_id ?>" class="btn-add-cart mt-2">
                Add to Cart
            </a>
        </div>
    </div>
</div>
<?php } ?>

</div>
</div>

<!-- ================= SEEDS ================= -->
<div class="container mt-5 mb-5">
<h3 class="section-title">🌾 Seeds</h3>
<div class="row g-4">

<?php foreach($mng_seeds as $s){ ?>
<div class="col-md-3 col-sm-6">
    <div class="plant-card position-relative">

        <a href="add_to_favourite?type=seed&id=<?= $s->seed_id ?>" class="fav-icon">♥</a>

        <img src="../Admin Panel/assets/images/seeds/<?= $s->seed_image ?>" class="plant-img">

        <div class="p-3 text-center">
            <h5><?= $s->name ?></h5>
            <span class="price-new">₹<?= $s->price ?></span>

            <a href="seed_details?seed_id=<?= $s->seed_id ?>" class="btn-add-cart">
                View Details
            </a>

            <a href="add_to_cart?type=seed&id=<?= $s->seed_id ?>" class="btn-add-cart mt-2">
                Add to Cart
            </a>
        </div>
    </div>
</div>
<?php } ?>

</div>
</div>

<?php include_once('footer.php'); ?>

<!-- ================= CSS ================= -->
<style>
body{background:#f1f8e9;font-family:Poppins,sans-serif}
.hero-section{height:70vh;overflow:hidden}
.hero-img{width:100%;height:100%;object-fit:cover;filter:brightness(70%)}
.hero-content h1{color:#fff;font-size:2.8rem}
.hero-content p{color:#e8f5e9}

.section-title{color:#2e7d32;font-weight:600;margin-bottom:20px}

.plant-card{
    background:#fff;border-radius:18px;overflow:hidden;
    border:1px solid #e5e7eb;transition:.3s
}
.plant-card:hover{
    transform:translateY(-6px);
    box-shadow:0 18px 38px rgba(0,0,0,.14)
}
.plant-img{width:100%;height:260px;object-fit:cover}
.price-new{color:#2e7d32;font-weight:700}

.btn-add-cart{
    display:block;background:linear-gradient(135deg,#2e7d32,#1b5e20);
    color:#fff;padding:10px;border-radius:10px;
    text-decoration:none;margin-top:6px
}

.fav-icon{
    position:absolute;top:15px;right:15px;
    width:38px;height:38px;background:#fff;
    border-radius:50%;display:flex;
    align-items:center;justify-content:center;
    color:#dc2626;font-size:18px;
    text-decoration:none;box-shadow:0 4px 10px rgba(0,0,0,.2)
}
.fav-icon:hover{
    background:#dc2626;color:#fff;transform:scale(1.1)
}

.offer-badge{
    position:absolute;top:15px;left:15px;
    background:#dc2626;color:#fff;
    padding:6px 12px;border-radius:20px
}
</style>
