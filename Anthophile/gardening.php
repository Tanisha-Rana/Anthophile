<?php include_once('header.php'); ?>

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
    .garden-card {
        background: #ffffff;
        border-radius: 15px;
        overflow: hidden;
        border: 1px solid #c8e6c9;
        box-shadow: 0 4px 10px rgba(0,0,0,0.08);
        transition: 0.3s;
    }
    .garden-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 6px 15px rgba(0,0,0,0.15);
    }
    .garden-img {
        height: 230px;
        width: 100%;
        object-fit: cover;
    }
    .price-old {
        text-decoration: line-through;
        color: #757575;
        font-size: 14px;
    }
    .price-new {
        color: #2e7d32;
        font-size: 18px;
        font-weight: 600;
    }
    .btn-add {
        background-color: #4caf50;
        border: none;
        color: white;
        width: 100%;
        padding: 8px;
        font-weight: 500;
        border-radius: 30px;
        transition: 0.3s;
    }
    .btn-add:hover {
        background-color: #2e7d32;
    }
</style>

<h2 class="page-title">🌱 Gardening Tools & Accessories</h2>

<div class="container mt-4 mb-5">
    <div class="row g-4">

  


  

      

        <!-- ITEM 6 -->
        <div class="col-md-3 col-sm-6">
            <div class="garden-card">
                <img src="images/tool6.jpg" class="garden-img">

                <div class="p-3">
                    <h5 class="fw-bold">Garden Gloves</h5>

                    <p class="mb-1">
                        <span class="price-old">₹199</span>
                        <span class="price-new">₹99</span>
                    </p>

                    <button class="btn-add">Add to Cart</button>
                </div>
            </div>
        </div>

    </div>
</div>

<?php include_once('footer.php'); ?>
