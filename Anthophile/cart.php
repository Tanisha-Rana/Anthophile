<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Anthophile | Shopping Cart</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

<style>
body{
    margin:0;
    font-family:'Poppins',sans-serif;
    background:#f1f8e9;
}

.container{
    width:95%;
    max-width:1200px;
    margin:30px auto;
    display:flex;
    gap:20px;
}

/* LEFT CART */
.cart-left{
    flex:3;
    background:#fff;
    border-radius:8px;
    padding:20px;
}

.address-box{
    border:1px solid #c5e1a5;
    padding:15px;
    border-radius:6px;
    margin-bottom:20px;
    background:#f9fff5;
}

.address-box h4{
    margin:0 0 5px;
    color:#2e7d32;
}

.cart-item{
    display:flex;
    gap:15px;
    border-bottom:1px solid #e0e0e0;
    padding:15px 0;
    align-items:center;
}

.cart-item img{
    width:100px;
    height:100px;
    object-fit:cover;
    border-radius:6px;
}

.item-details{
    flex:1;
}

.item-details h5{
    margin:0;
    font-size:16px;
}

.item-details p{
    margin:5px 0;
    font-size:14px;
    color:#555;
}

/* QTY */
.qty{
    display:flex;
    gap:10px;
    align-items:center;
    margin-top:8px;
}

.qty button{
    width:30px;
    height:30px;
    border:1px solid #ccc;
    background:#fff;
    border-radius:4px;
    cursor:pointer;
    font-size:18px;
}

.qty span{
    min-width:30px;
    text-align:center;
    font-weight:600;
}

/* ACTIONS */
.actions{
    margin-top:8px;
    font-size:14px;
}

.actions button{
    background:none;
    border:none;
    color:#2e7d32;
    cursor:pointer;
    margin-right:15px;
    font-weight:600;
}

.actions button:hover{
    text-decoration:underline;
}

.price{
    font-weight:600;
    color:#1b5e20;
    min-width:80px;
    text-align:right;
}

/* SAVE FOR LATER */
.saved-box{
    margin-top:25px;
}

.saved-box h4{
    color:#2e7d32;
    margin-bottom:10px;
}

/* RIGHT PRICE BOX */
.cart-right{
    flex:1.2;
    background:#fff;
    border-radius:8px;
    padding:20px;
    height:fit-content;
}

.cart-right h4{
    margin-bottom:15px;
    color:#2e7d32;
}

.price-row{
    display:flex;
    justify-content:space-between;
    margin-bottom:10px;
    font-size:14px;
}

.price-row.total{
    font-weight:600;
    font-size:16px;
    border-top:1px dashed #ccc;
    padding-top:10px;
}

.place-order{
    margin-top:20px;
    width:100%;
    padding:12px;
    background:#2e7d32;
    color:#fff;
    border:none;
    font-size:16px;
    border-radius:6px;
    cursor:pointer;
}

.place-order:hover{
    background:#1b5e20;
}

@media(max-width:900px){
    .container{
        flex-direction:column;
    }
}
</style>
</head>

<body>

<div class="container">

<!-- LEFT -->
<div class="cart-left">

    <!-- Address -->
    <div class="address-box">
        <h4>Deliver to</h4>
        <p>
            <b>Tanisha Rana</b><br>
            Ahmedabad, Gujarat – 380001<br>
            📞 +91 98765 43210
        </p>
    </div>

    <!-- CART ITEMS -->
    <div id="cart-items">

        <!-- Item 1 -->
        <div class="cart-item">
            <img src="https://images.unsplash.com/photo-1501004318641-b39e6451bec6">
            <div class="item-details">
                <h5>Peace Lily Indoor Plant</h5>
                <p>6 inch pot</p>

                <div class="qty">
                    <button onclick="changeQty(this,-1)">−</button>
                    <span class="qty-value">1</span>
                    <button onclick="changeQty(this,1)">+</button>
                </div>

                <div class="actions">
                    <button onclick="saveForLater(this)">SAVE FOR LATER</button>
                    <button onclick="removeItem(this)">REMOVE</button>
                </div>
            </div>
            <div class="price" data-price="499">₹499</div>
        </div>

        <!-- Item 2 -->
        <div class="cart-item">
            <img src="https://images.unsplash.com/photo-1587300003388-59208cc962cb">
            <div class="item-details">
                <h5>Snake Plant</h5>
                <p>Air Purifying Plant</p>

                <div class="qty">
                    <button onclick="changeQty(this,-1)">−</button>
                    <span class="qty-value">2</span>
                    <button onclick="changeQty(this,1)">+</button>
                </div>

                <div class="actions">
                    <button onclick="saveForLater(this)">SAVE FOR LATER</button>
                    <button onclick="removeItem(this)">REMOVE</button>
                </div>
            </div>
            <div class="price" data-price="399">₹798</div>
        </div>

    </div>

    <!-- SAVE FOR LATER SECTION -->
    <div class="saved-box">
        <h4>Saved For Later</h4>
        <div id="saved-items"></div>
    </div>

</div>

<!-- RIGHT -->
<div class="cart-right">
    <h4>Price Details</h4>

    <div class="price-row">
        <span>Total Amount</span>
        <span id="total">₹1,297</span>
    </div>

    <button class="place-order">PLACE ORDER</button>
</div>

</div>

<script>
function changeQty(btn, change){
    let qtySpan = btn.parentElement.querySelector(".qty-value");
    let qty = parseInt(qtySpan.innerText);
    qty += change;
    if(qty < 1) return;
    qtySpan.innerText = qty;
    updatePrices();
}

function updatePrices(){
    let total = 0;
    document.querySelectorAll("#cart-items .cart-item").forEach(item=>{
        let qty = parseInt(item.querySelector(".qty-value").innerText);
        let priceEl = item.querySelector(".price");
        let unit = parseInt(priceEl.dataset.price);
        let itemTotal = qty * unit;
        priceEl.innerText = "₹" + itemTotal;
        total += itemTotal;
    });
    document.getElementById("total").innerText = "₹" + total;
}

function removeItem(btn){
    let item = btn.closest(".cart-item");
    item.remove();
    updatePrices();
}

function saveForLater(btn){
    let item = btn.closest(".cart-item");
    document.getElementById("saved-items").appendChild(item);
    updatePrices();
}
</script>

</body>
</html>
