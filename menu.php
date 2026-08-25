<?php
include 'db.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>VSV Restaurant | Menu</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins',sans-serif;
}

body{

background:#fff8f0;

}

/* NAVBAR */

.navbar{

background:#111;
padding:15px 0;

}

.logo-box{

width:55px;
height:55px;
background:#ffc107;
border-radius:50%;
display:flex;
align-items:center;
justify-content:center;
font-size:28px;

}

.navbar-brand h3{

margin:0;

}

.nav-link{

color:white!important;
margin-left:15px;
font-weight:500;

}

.nav-link:hover{

color:#ffc107!important;

}

/* HERO */

.menu-banner{

background:linear-gradient(rgba(0,0,0,.6),rgba(0,0,0,.6)),
url("https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?w=1600");

background-size:cover;
background-position:center;
padding:150px 0 100px;

}

.menu-banner h1{

font-size:60px;
font-weight:bold;

}

.menu-banner p{

font-size:22px;

}

/* SEARCH */

.search-box{

margin-top:-30px;

}

#searchFood{

height:60px;
border-radius:40px;
font-size:18px;
padding-left:25px;
border:2px solid #ffc107;

}

#searchFood:focus{

box-shadow:0 0 10px rgba(255,193,7,.4);

}

/* CATEGORY */

.category-title{

margin:70px 0 30px;

}

.category-title h2{

font-weight:bold;
color:#222;

}

.category-title hr{

width:90px;
height:4px;
background:#ffc107;
opacity:1;
border:none;

}

/* CARD */

.food-card{

border:none;
border-radius:18px;
overflow:hidden;
box-shadow:0 8px 20px rgba(0,0,0,.1);
transition:.4s;
height:100%;

}

.food-card:hover{

transform:translateY(-8px);

}

.food-img{

height:220px;
width:100%;
object-fit:cover;

}

.food-card .card-body{

display:flex;
flex-direction:column;

}

.food-card h4{

font-weight:bold;

}

.food-card p{

color:#666;
font-size:15px;

}

.food-card h5{

color:#e67e22;
font-weight:bold;

}

.food-card .btn{

margin-top:auto;
border-radius:30px;

}

</style>

</head>

<body>

<!-- NAVBAR -->

<nav class="navbar navbar-expand-lg navbar-dark">

<div class="container">

<a class="navbar-brand d-flex align-items-center" href="index.php">

<div class="logo-box">
👩🏻‍🍳
</div>

<div class="ms-3">

<h3 class="text-warning fw-bold">
VSV
</h3>

<small class="text-light">
Premium Restaurant
</small>

</div>

</a>

<button class="navbar-toggler"
data-bs-toggle="collapse"
data-bs-target="#nav">

<span class="navbar-toggler-icon"></span>

</button>

<div class="collapse navbar-collapse" id="nav">

<ul class="navbar-nav ms-auto">

<li class="nav-item">
<a class="nav-link active" href="index.php">
Home
</a>
</li>

<li class="nav-item">
<a class="nav-link active" href="index.php">
About
</a>
</li>

<li class="nav-item">
<a class="nav-link" href="menu.php">
Menu
</a>
</li>

<li class="nav-item">
<a class="nav-link" href="booking.php">
Book Table
</a>
</li>


<li class="nav-item ms-3">

<a href="admin.php"
class="btn btn-warning">

Admin

</a>

</li>

</ul>

</div>

</div>

</nav>

<!-- HERO -->

<section class="menu-banner text-center text-white">

<div class="container">

<h1>
🍽 Our Delicious Menu
</h1>

<p>

Fresh Ingredients • Premium Taste • Best Quality

</p>

</div>

</section>

<!-- MENU -->

<section class="py-5">

<div class="container">

<div class="text-center mb-5">

<h5 class="text-warning fw-bold">

OUR SPECIAL MENU

</h5>

<h2 class="display-5 fw-bold">

Choose Your Favourite Food

</h2>

<p class="text-muted">

Freshly Prepared Every Day

</p>

</div>

<div class="row justify-content-center search-box mb-5">

<div class="col-lg-6">

<input
type="text"
id="searchFood"
class="form-control"
placeholder="🔍 Search Pizza, Burger, Pasta...">

</div>

</div>
<!-- ================= STARTERS ================= -->

<div class="category-title">
    <h2>🥟 Starters & Snacks</h2>
    <hr>
</div>

<div class="row g-4">

    <div class="col-lg-3 col-md-6 food-item">
        <div class="card food-card">
            <img src="https://images.unsplash.com/photo-1601050690597-df0568f70950?auto=format&fit=crop&w=700&q=80" class="food-img">
            <div class="card-body">
                <h4>Samosa</h4>
                <p>Crispy potato samosa served with mint chutney.</p>
                <div class="text-warning fs-5">★★★★★</div>
                <h5>₹25</h5>
                <a href="order.php?food=Samosa" class="btn btn-warning w-100">
                    🛒 Order Now
                </a>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 food-item">
        <div class="card food-card">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSbU4Uk5o4A3mvL--R4Ok6jFzeI0SkJOhn5Ky_LP8uTZA&s=10" class="food-img">
            <div class="card-body">
                <h4>French Fries</h4>
                <p>Golden crispy fries with tomato ketchup.</p>
                <div class="text-warning fs-5">★★★★★</div>
                <h5>₹99</h5>
                <a href="order.php?food=French Fries" class="btn btn-warning w-100">
                    🛒 Order Now
                </a>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 food-item">
        <div class="card food-card">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSmIilU_w0FZ6QK5cFoLSEh0GKonncc1X2XBUuI2GvaqQ&s=10" class="food-img">
            <div class="card-body">
                <h4>Garlic Bread</h4>
                <p>Fresh garlic bread topped with herbs & butter.</p>
                <div class="text-warning fs-5">★★★★★</div>
                <h5>₹149</h5>
                <a href="order.php?food=Garlic Bread" class="btn btn-warning w-100">
                    🛒 Order Now
                </a>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 food-item">
        <div class="card food-card">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcT8cQweH9wFYgo5ZfO_7FRXeZA5DWV_3xqpgH8bZ4ReTA&s=10" class="food-img">
            <div class="card-body">
                <h4>Spring Rolls</h4>
                <p>Crunchy vegetable spring rolls served hot.</p>
                <div class="text-warning fs-5">★★★★★</div>
                <h5>₹189</h5>
                <a href="order.php?food=Spring Rolls" class="btn btn-warning w-100">
                    🛒 Order Now
                </a>
            </div>
        </div>
    </div>

</div>

<!-- ================= PIZZA ================= -->

<div class="category-title mt-5">
    <h2>🍕 Pizza</h2>
    <hr>
</div>

<div class="row g-4">

    <div class="col-lg-4 col-md-6 food-item">
        <div class="card food-card">
            <img src="https://www.foodandwine.com/thmb/7BpSJWDh1s-2M2ooRPHoy07apq4=/1500x0/filters:no_upscale():max_bytes(150000):strip_icc()/mozzarella-pizza-margherita-FT-RECIPE0621-11fa41ceb1a5465d9036a23da87dd3d4.jpg" class="food-img">
            <div class="card-body">
                <h4>Margherita Pizza</h4>
                <p>Classic pizza with mozzarella cheese & basil.</p>
                <div class="text-warning fs-5">★★★★★</div>
                <h5>₹249</h5>
                <a href="order.php?food=Margherita Pizza" class="btn btn-warning w-100">
                    🛒 Order Now
                </a>
            </div>
        </div>
    </div>

    <div class="col-lg-4 col-md-6 food-item">
        <div class="card food-card">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSa1mn92chRjtcPFVqpgQZCzhJ22OniH82M3jMoywN_Dg&s=10" class="food-img">
            <div class="card-body">
                <h4>Cheese Pizza</h4>
                <p>Loaded with extra mozzarella cheese.</p>
                <div class="text-warning fs-5">★★★★★</div>
                <h5>₹329</h5>
                <a href="order.php?food=Cheese Pizza" class="btn btn-warning w-100">
                    🛒 Order Now
                </a>
            </div>
        </div>
    </div>

    <div class="col-lg-4 col-md-6 food-item">
        <div class="card food-card">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ-Q7a9w-sEbEkDriXGMGPsa_fq_0U6sBbkR96L8GpMPA&s=10" class="food-img">
            <div class="card-body">
                <h4>Farmhouse Pizza</h4>
                <p>Loaded with onion, capsicum, tomato & mushroom.</p>
                <div class="text-warning fs-5">★★★★★</div>
                <h5>₹379</h5>
                <a href="order.php?food=Farmhouse Pizza" class="btn btn-warning w-100">
                    🛒 Order Now
                </a>
            </div>
        </div>
    </div>
</div>
<!-- ================= BURGERS ================= -->

<div class="category-title mt-5">
    <h2>🍔 Burgers</h2>
    <hr>
</div>

<div class="row g-4">

    <div class="col-lg-3 col-md-6 food-item">
        <div class="card food-card">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSihXUqWEPEZwLabMmikWXcBni4HUtYhTb5psqG7ffexQ&s=10" class="food-img">
            <div class="card-body">
                <h4>Veg Burger</h4>
                <p>Fresh veggie patty with lettuce & cheese.</p>
                <div class="text-warning fs-5">★★★★★</div>
                <h5>₹199</h5>
                <a href="order.php?food=Veg Burger" class="btn btn-warning w-100">
                    🛒 Order Now
                </a>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 food-item">
        <div class="card food-card">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSOSaOybXw5TSWwWdBSUFmlYQFRi6KMFdrRHf4QLzgWnA&s=10" class="food-img">
            <div class="card-body">
                <h4>Cheese Burger</h4>
                <p>Juicy burger with melted cheese.</p>
                <div class="text-warning fs-5">★★★★★</div>
                <h5>₹249</h5>
                <a href="order.php?food=Cheese Burger" class="btn btn-warning w-100">
                    🛒 Order Now
                </a>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 food-item">
        <div class="card food-card">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSYXVdmsRx8bA0rxdo_ox8WZhEKlQXBeTTI-cFnz-li2Q&s=10" class="food-img">
            <div class="card-body">
                <h4>Paneer Burger</h4>
                <p>Paneer tikka burger with spicy sauce.</p>
                <div class="text-warning fs-5">★★★★★</div>
                <h5>₹279</h5>
                <a href="order.php?food=Paneer Burger" class="btn btn-warning w-100">
                    🛒 Order Now
                </a>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 food-item">
        <div class="card food-card">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTutwZdo8c6QMcpVlNSo5LzfWpiz_CaaVktZ_zYZlu2hA&s=10" class="food-img">
            <div class="card-body">
                <h4>Double Burger</h4>
                <p>Double patty burger with extra cheese.</p>
                <div class="text-warning fs-5">★★★★★</div>
                <h5>₹349</h5>
                <a href="order.php?food=Double Burger" class="btn btn-warning w-100">
                    🛒 Order Now
                </a>
            </div>
        </div>
    </div>

</div>

<!-- ================= PASTA ================= -->

<div class="category-title mt-5">
    <h2>🍝 Pasta</h2>
    <hr>
</div>

<div class="row g-4">

    <div class="col-lg-4 col-md-6 food-item">
        <div class="card food-card">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRgnHcMBvNSU_hOZLL8r_RCg_QSXKhWlr4sdmVmkdSDjg&s=10" class="food-img">
            <div class="card-body">
                <h4>White Sauce Pasta</h4>
                <p>Creamy white sauce pasta with herbs.</p>
                <div class="text-warning fs-5">★★★★★</div>
                <h5>₹299</h5>
                <a href="order.php?food=White Sauce Pasta" class="btn btn-warning w-100">
                    🛒 Order Now
                </a>
            </div>
        </div>
    </div>

    <div class="col-lg-4 col-md-6 food-item">
        <div class="card food-card">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTiDEIBil3yvmO3A3eiUEHcIL3iZCc4KevpgKYZYMSRcw&s=10" class="food-img">
            <div class="card-body">
                <h4>Red Sauce Pasta</h4>
                <p>Italian tomato sauce pasta with cheese.</p>
                <div class="text-warning fs-5">★★★★★</div>
                <h5>₹289</h5>
                <a href="order.php?food=Red Sauce Pasta" class="btn btn-warning w-100">
                    🛒 Order Now
                </a>
            </div>
        </div>
    </div>

    <div class="col-lg-4 col-md-6 food-item">
        <div class="card food-card">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSWRTK5uR7pA2ZEEuiunelcuiTweCejEFSR9jHPyDF8Uw&s= 10" class="food-img">
            <div class="card-body">
                <h4>Cheese Pasta</h4>
                <p>Loaded with creamy cheese and herbs.</p>
                <div class="text-warning fs-5">★★★★★</div>
                <h5>₹349</h5>
                <a href="order.php?food=Cheese Pasta" class="btn btn-warning w-100">
                    🛒 Order Now
                </a>
            </div>
        </div>
    </div>

</div>

<!-- ================= CHINESE ================= -->

<div class="category-title mt-5">
    <h2>🍜 Chinese</h2>
    <hr>
</div>

<div class="row g-4">

    <div class="col-lg-4 col-md-6 food-item">
        <div class="card food-card">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTbuZNd2LNfCnWG67suw3qzVUxq5uHOAR4l2lDHVnsGFshdhpMKoYwLuLA&s=10" class="food-img">
            <div class="card-body">
                <h4>Hakka Noodles</h4>
                <p>Spicy Hakka noodles with vegetables.</p>
                <div class="text-warning fs-5">★★★★★</div>
                <h5>₹229</h5>
                <a href="order.php?food=Hakka Noodles" class="btn btn-warning w-100">
                    🛒 Order Now
                </a>
            </div>
        </div>
    </div>

    <div class="col-lg-4 col-md-6 food-item">
        <div class="card food-card">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQPlbj0JOAhLEG3laV7pExU4PzNv06CXTu5mmfQO5fUTA&s=10" class="food-img">
            <div class="card-body">
                <h4>Fried Rice</h4>
                <p>Veg fried rice with Chinese spices.</p>
                <div class="text-warning fs-5">★★★★★</div>
                <h5>₹249</h5>
                <a href="order.php?food=Fried Rice" class="btn btn-warning w-100">
                    🛒 Order Now
                </a>
            </div>
        </div>
    </div>

    <div class="col-lg-4 col-md-6 food-item">
        <div class="card food-card">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQuR383Bm3FRCd6Pm7-yRSEh0F2lFUCqDHBgHwMglS6Cw&s=10" class="food-img">
            <div class="card-body">
                <h4>Manchurian</h4>
                <p>Hot & spicy veg Manchurian gravy.</p>
                <div class="text-warning fs-5">★★★★★</div>
                <h5>₹269</h5>
                <a href="order.php?food=Manchurian" class="btn btn-warning w-100">
                    🛒 Order Now
                </a>
            </div>
        </div>
    </div>

</div>
<!-- ================= MAIN COURSE ================= -->

<div class="category-title mt-5">
    <h2>🍛 Main Course</h2>
    <hr>
</div>

<div class="row g-4">

    <!-- Paneer Butter Masala -->
    <div class="col-lg-3 col-md-6 food-item">
        <div class="card food-card">
            <img src="https://images.unsplash.com/photo-1631452180519-c014fe946bc7?w=800" class="food-img">
            <div class="card-body">
                <h4>Paneer Butter Masala</h4>
                <p>Soft paneer cubes cooked in rich buttery gravy.</p>
                <div class="text-warning fs-5">★★★★★</div>
                <h5>₹349</h5>
                <a href="order.php?food=Paneer Butter Masala" class="btn btn-warning w-100">
                    🛒 Order Now
                </a>
            </div>
        </div>
    </div>

    <!-- Shahi Paneer -->
    <div class="col-lg-3 col-md-6 food-item">
        <div class="card food-card">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSETCTX83x9DuGmp7CxgCa19Q5AFmThZ8iB-5lZLK25PQ&s=10" class="food-img">
            <div class="card-body">
                <h4>Shahi Paneer</h4>
                <p>Royal creamy paneer curry with rich spices.</p>
                <div class="text-warning fs-5">★★★★★</div>
                <h5>₹369</h5>
                <a href="order.php?food=Shahi Paneer" class="btn btn-warning w-100">
                    🛒 Order Now
                </a>
            </div>
        </div>
    </div>

    <!-- Veg Kolhapuri -->
    <div class="col-lg-3 col-md-6 food-item">
        <div class="card food-card">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcR6PlGNeEUck5e_YBiTCOqDw8pnte_ykjfgVfRGaqwWwQ&s=10" class="food-img">
            <div class="card-body">
                <h4>Veg Kolhapuri</h4>
                <p>Spicy mixed vegetable curry with Indian spices.</p>
                <div class="text-warning fs-5">★★★★★</div>
                <h5>₹329</h5>
                <a href="order.php?food=Veg Kolhapuri" class="btn btn-warning w-100">
                    🛒 Order Now
                </a>
            </div>
        </div>
    </div>

    <!-- Dal Tadka -->
    <div class="col-lg-3 col-md-6 food-item">
        <div class="card food-card">
            <img src ="https://myfoodstory.com/wp-content/uploads/2025/11/Dal-Tadka-1-2.jpg" class="food-img">
            <div class="card-body">
                <h4>Dal Tadka</h4>
                <p>Yellow dal tempered with butter and garlic.</p>
                <div class="text-warning fs-5">★★★★★</div>
                <h5>₹249</h5>
                <a href="order.php?food=Dal Tadka" class="btn btn-warning w-100">
                    🛒 Order Now
                </a>
            </div>
        </div>
    </div>

</div>

<!-- ================= RICE ================= -->

<div class="category-title mt-5">
    <h2>🍚 Rice</h2>
    <hr>
</div>

<div class="row g-4">

    <div class="col-lg-4 col-md-6 food-item">
        <div class="card food-card">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSj22-TLBBmDCmL4fdTyqTALjac_5gHK5vfNBDquWiKhtlCD7ULsAfXw14&s=10" class="food-img">
            <div class="card-body">
                <h4>Veg Biryani</h4>
                <p>Hyderabadi style aromatic vegetable biryani.</p>
                <div class="text-warning fs-5">★★★★★</div>
                <h5>₹299</h5>
                <a href="order.php?food=Veg Biryani" class="btn btn-warning w-100">
                    🛒 Order Now
                </a>
            </div>
        </div>
    </div>

    <div class="col-lg-4 col-md-6 food-item">
        <div class="card food-card">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRTGa48zKqCnlIMzILmzKkCKvZ3uLEXjxUKszJd-mu5KQ&s=10" class="food-img">
            <div class="card-body">
                <h4>Jeera Rice</h4>
                <p>Steamed basmati rice tempered with cumin.</p>
                <div class="text-warning fs-5">★★★★★</div>
                <h5>₹169</h5>
                <a href="order.php?food=Jeera Rice" class="btn btn-warning w-100">
                    🛒 Order Now
                </a>
            </div>
        </div>
    </div>

    <div class="col-lg-4 col-md-6 food-item">
        <div class="card food-card">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRN6ysOlqnWOkhKxihP2ZLUpCrpz7EsShsKgfm6k03m0g&s=10" class="food-img">
            <div class="card-body">
                <h4>Steam Rice</h4>
                <p>Freshly cooked premium basmati rice.</p>
                <div class="text-warning fs-5">★★★★★</div>
                <h5>₹129</h5>
                <a href="order.php?food=Steam Rice" class="btn btn-warning w-100">
                    🛒 Order Now
                </a>
            </div>
        </div>
    </div>

</div>

<!-- ================= INDIAN BREADS ================= -->

<div class="category-title mt-5">
    <h2>🍞 Indian Breads</h2>
    <hr>
</div>

<div class="row g-4">

    <div class="col-lg-3 col-md-6 food-item">
        <div class="card food-card">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRXWXiTeM-42DChBQbh-k5uwUdfrdL0UtXYYjk1f_FAog&s=10" class="food-img">
            <div class="card-body">
                <h4>Butter Naan</h4>
                <p>Soft tandoori naan brushed with butter.</p>
                <div class="text-warning fs-5">★★★★★</div>
                <h5>₹60</h5>
                <a href="order.php?food=Butter Naan" class="btn btn-warning w-100">
                    🛒 Order Now
                </a>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 food-item">
        <div class="card food-card">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQX-rYi0IN_X1d0YfFs-GnZrQDYrhjvQmqSesUiL5JFLQ&s=10" class="food-img">
            <div class="card-body">
                <h4>Garlic Naan</h4>
                <p>Garlic flavored naan baked in clay oven.</p>
                <div class="text-warning fs-5">★★★★★</div>
                <h5>₹80</h5>
                <a href="order.php?food=Garlic Naan" class="btn btn-warning w-100">
                    🛒 Order Now
                </a>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 food-item">
        <div class="card food-card">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTVFkdiGmtUZFOYzTtHza6-NAFqLW5MijTCQG6fOsAhmg&s=10" class="food-img">
            <div class="card-body">
                <h4>Tandoori Roti</h4>
                <p>Healthy whole wheat tandoori roti.</p>
                <div class="text-warning fs-5">★★★★★</div>
                <h5>₹30</h5>
                <a href="order.php?food=Tandoori Roti" class="btn btn-warning w-100">
                    🛒 Order Now
                </a>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 food-item">
        <div class="card food-card">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ-JUkP-6LHnaX6J8MCT6ASl_9hCiHxiPPtUJk3Ks0Org&s=10" class="food-img">
            <div class="card-body">
                <h4>Lachha Paratha</h4>
                <p>Layered crispy paratha served hot.</p>
                <div class="text-warning fs-5">★★★★★</div>
                <h5>₹70</h5>
                <a href="order.php?food=Lachha Paratha" class="btn btn-warning w-100">
                    🛒 Order Now
                </a>
            </div>
        </div>
    </div>

</div>
<!-- ================= DESSERTS ================= -->

<div class="category-title mt-5">
    <h2>🍰 Desserts</h2>
    <hr>
</div>

<div class="row g-4">

<div class="col-lg-3 col-md-6 food-item">
<div class="card food-card">
<img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRx6yzqojK-W__xbEXOzh-oOHnqkh5zW1jXVKoWJghkng&s=10" class="food-img">
<div class="card-body">
<h4>Chocolate Cake</h4>
<p>Rich chocolate cake with creamy frosting.</p>
<div class="text-warning fs-5">★★★★★</div>
<h5>₹199</h5>
<a href="order.php?food=Chocolate Cake" class="btn btn-warning w-100">🛒 Order Now</a>
</div>
</div>
</div>

<div class="col-lg-3 col-md-6 food-item">
<div class="card food-card">
<img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQwRvJSxR21FvaCFl1W6dPp-lMfZkRKVpks5vSedfmL2g&s=10" class="food-img">
<div class="card-body">
<h4>Brownie</h4>
<p>Hot chocolate brownie with ice cream.</p>
<div class="text-warning fs-5">★★★★★</div>
<h5>₹179</h5>
<a href="order.php?food=Brownie" class="btn btn-warning w-100">🛒 Order Now</a>
</div>
</div>
</div>

<div class="col-lg-3 col-md-6 food-item">
<div class="card food-card">
<img src="https://images.unsplash.com/photo-1488477181946-6428a0291777?w=800" class="food-img">
<div class="card-body">
<h4>Ice Cream</h4>
<p>Vanilla, Chocolate & Strawberry scoops.</p>
<div class="text-warning fs-5">★★★★★</div>
<h5>₹149</h5>
<a href="order.php?food=Ice Cream" class="btn btn-warning w-100">🛒 Order Now</a>
</div>
</div>
</div>

<div class="col-lg-3 col-md-6 food-item">
<div class="card food-card">
<img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTEl_tIvaDYl5QqEG0hOWeEJAuGHPt2TgebQqVcxHBzqA&s=10" class="food-img">
<div class="card-body">
<h4>Gulab Jamun</h4>
<p>Soft & juicy Indian sweet.</p>
<div class="text-warning fs-5">★★★★★</div>
<h5>₹99</h5>
<a href="order.php?food=Gulab Jamun" class="btn btn-warning w-100">🛒 Order Now</a>
</div>
</div>
</div>

</div>

<!-- ================= BEVERAGES ================= -->

<div class="category-title mt-5">
<h2>🥤 Beverages</h2>
<hr>
</div>

<div class="row g-4">

<div class="col-lg-3 col-md-6 food-item">
<div class="card food-card">
<img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRGT8zNi7kPENKNMiSugZWOafxGyEXDY0DgH5T7Z7NnsQ&s=10" class="food-img">
<div class="card-body">
<h4>Cold Coffee</h4>
<p>Refreshing chilled coffee with ice cream.</p>
<div class="text-warning fs-5">★★★★★</div>
<h5>₹180</h5>
<a href="order.php?food=Cold Coffee" class="btn btn-warning w-100">🛒 Order Now</a>
</div>
</div>
</div>

<div class="col-lg-3 col-md-6 food-item">
<div class="card food-card">
<img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ-Kni6n-TYMfj6Bgg3-vGyJU953z9Av_nXJqwpT_8G0w&s=10" class="food-img">
<div class="card-body">
<h4>Mango Shake</h4>
<p>Fresh Alphonso mango milkshake.</p>
<div class="text-warning fs-5">★★★★★</div>
<h5>₹160</h5>
<a href="order.php?food=Mango Shake" class="btn btn-warning w-100">🛒 Order Now</a>
</div>
</div>
</div>

<div class="col-lg-3 col-md-6 food-item">
<div class="card food-card">
<img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSoDy74lr7OE5BaOejbovXwcaXUnFkxd1rwm-0qoo3TR2R4_ZyOV0-c91g&s=10" class="food-img">
<div class="card-body">
<h4>Fresh Lime</h4>
<p>Fresh lime soda with mint leaves.</p>
<div class="text-warning fs-5">★★★★★</div>
<h5>₹99</h5>
<a href="order.php?food=Fresh Lime" class="btn btn-warning w-100">🛒 Order Now</a>
</div>
</div>
</div>

<div class="col-lg-3 col-md-6 food-item">
<div class="card food-card">
<img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcT9ivw_dKfVtea8Nh3Qhp6kheInT_q713Mwqvm_dnCkiA&s=10" class="food-img">
<div class="card-body">
<h4>Orange Juice</h4>
<p>100% fresh orange juice.</p>
<div class="text-warning fs-5">★★★★★</div>
<h5>₹120</h5>
<a href="order.php?food=Orange Juice" class="btn btn-warning w-100">🛒 Order Now</a>
</div>
</div>
</div>

</div>

</div>
</section>
<div class="container mt-5">

<div class="category-title">
<h2>🍽 Newly Added Foods</h2>
<hr>
</div>

<div class="row g-4">

<?php

$result=mysqli_query($conn,"SELECT * FROM food_menu");

while($row=mysqli_fetch_assoc($result))
{

?>

<div class="col-lg-3 col-md-6 food-item">

<div class="card food-card">

<img src="food_images/<?php echo $row['image']; ?>" class="food-img">

<div class="card-body">

<h4><?php echo $row['food_name']; ?></h4>

<p><?php echo $row['description']; ?></p>

<div class="text-warning fs-5">
★★★★★
</div>

<h5>₹<?php echo $row['price']; ?></h5>

<a href="order.php?id=<?php echo $row['id']; ?>" class="btn btn-warning w-100">

🛒 Order Now

</a>

</div>

</div>

</div>

<?php

}

?>

</div>

</div>

<footer class="bg-dark text-white text-center py-4 mt-5">

<h4 class="text-warning">🍽 VSV Restaurant</h4>

<p>Fresh Food • Great Taste • Premium Experience</p>

<p class="mb-0">
© 2026 VSV Restaurant | All Rights Reserved
</p>

</footer>

<script>

const search=document.getElementById("searchFood");

search.addEventListener("keyup",function(){

let value=this.value.toLowerCase();

let foods=document.querySelectorAll(".food-item");

foods.forEach(function(food){

let text=food.innerText.toLowerCase();

if(text.indexOf(value)>-1){

food.style.display="block";

}else{

food.style.display="none";

}

});

});

</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
