<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Anthophile | My Wishlist</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

<style>
body{
    margin:0;
    font-family:'Poppins',sans-serif;
    background:#f1f8e9;
}

/* HEADER */
.wishlist-header{
    background:#ffffff;
    padding:18px 30px;
    font-size:20px;
    font-weight:600;
    border-bottom:1px solid #ddd;
}

/* CONTAINER */
.wishlist-container{
    width:90%;
    max-width:1100px;
    margin:20px auto;
    background:#ffffff;
    border-radius:6px;
    overflow:hidden;
}

/* ITEM ROW */
.wishlist-item{
    display:flex;
    gap:20px;
    padding:20px;
    border-bottom:1px solid #eee;
    align-items:flex-start;
}

/* IMAGE */
.wishlist-img{
    width:100px;
    height:120px;
    object-fit:cover;
    border-radius:4px;
    border:1px solid #ddd;
}

/* DETAILS */
.wishlist-details{
    flex:1;
}

.wishlist-title{
    font-size:16px;
    font-weight:500;
    color:#212121;
    margin-bottom:8px;
}

/* PRICE */
.price-row{
    display:flex;
    align-items:center;
    gap:10px;
    margin-top:6px;
}

.price{
    font-size:18px;
    font-weight:600;
    color:#1b5e20;
}
.old-price{
    text-decoration:line-through;
    color:#888;
    font-size:14px;
}
.discount{
    color:#388e3c;
    font-size:14px;
    font-weight:500;
}

/* ACTIONS */
.actions{
    margin-top:10px;
}
.actions a{
    font-size:14px;
    margin-right:20px;
    color:#2874f0;
    text-decoration:none;
    font-weight:500;
}

/* DELETE */
.delete{
    font-size:20px;
    color:#9e9e9e;
    cursor:pointer;
}
.delete:hover{
    color:#e53935;
}

/* RESPONSIVE */
@media(max-width:600px){
    .wishlist-item{
        flex-direction:column;
    }
    .wishlist-img{
        width:100%;
        height:200px;
    }
}
</style>
</head>

<body>

<!-- HEADER -->
<div class="wishlist-header">
    My Wishlist (4)
</div>

<!-- LIST -->
<div class="wishlist-container">

    <!-- ITEM 1 -->
    <div class="wishlist-item">
        <img src="https://images.unsplash.com/photo-1501004318641-b39e6451bec6" class="wishlist-img">
        <div class="wishlist-details">
            <div class="wishlist-title">Peace Lily Indoor Plant</div>
            <div class="price-row">
                <span class="price">₹499</span>
                <span class="old-price">₹699</span>
                <span class="discount">28% off</span>
            </div>
            <div class="actions">
                <a href="#">Move to Cart</a>
                <a href="#">View Details</a>
            </div>
        </div>
        <div class="delete">🗑</div>
    </div>

    <!-- ITEM 2 -->
    <div class="wishlist-item">
        <img src="https://images.unsplash.com/photo-1587300003388-59208cc962cb" class="wishlist-img">
        <div class="wishlist-details">
            <div class="wishlist-title">Snake Plant – Air Purifier</div>
            <div class="price-row">
                <span class="price">₹399</span>
                <span class="old-price">₹499</span>
                <span class="discount">20% off</span>
            </div>
            <div class="actions">
                <a href="#">Move to Cart</a>
                <a href="#">View Details</a>
            </div>
        </div>
        <div class="delete">🗑</div>
    </div>

    <!-- ITEM 3 -->
    <div class="wishlist-item">
        <img src="https://images.unsplash.com/photo-1524594150401-7f0eae3f9a1b" class="wishlist-img">
        <div class="wishlist-details">
            <div class="wishlist-title">Money Plant Golden</div>
            <div class="price-row">
                <span class="price">₹299</span>
            </div>
            <div class="actions">
                <a href="#">Move to Cart</a>
                <a href="#">View Details</a>
            </div>
        </div>
        <div class="delete">🗑</div>
    </div>

</div>

</body>
</html>
