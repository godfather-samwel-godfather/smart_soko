<!DOCTYPE html>
<html lang="en">
<title>About us SokoTrend</title>
<style>
.hero {
    background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)),
        url('images/cover.jpg');
    background-size: cover;
    background-position: center;
    color: white;
    padding: 100px 0;
    text-align: center;
}

.feature-box {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 10px;
    transition: 0.3s;
}

.feature-box:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
}


.cta {
    background: #198754;
    color: white;
    padding: 60px 0;
    text-align: center;
}

.footer{
    background: #2F4F4F;


  }
</style>

<!-- include navigation -->
<?php include('shared/navbar.html'); ?>


<!-- HERO -->
<section class="hero">
    <div class="container">
        <h1 class="display-4">About SokoTrend</h1>
        <p class="lead">Empowering Tanzanian traders through smart e-commerce</p>
        <a href="#" class="btn btn-warning btn-lg">Explore Products</a>
    </div>
</section>

<!-- WHO WE ARE -->
<section class="py-5 text-center">
    <div class="container">
        <h2>Who We Are</h2>
        <p>
            SokoTrend is a platform designed to help small businesses in Tanzania
            sell products online, reach more customers, and track trending products.
        </p>
    </div>
</section>

<!-- MISSION -->
<section class="bg-light py-5 text-center">
    <div class="container">
        <h2>Our Mission</h2>
        <p>
            To simplify online selling and help traders grow using data and technology.
        </p>
    </div>
</section>

<!-- FEATURES -->
<section class="py-5">
    <div class="container">
        <h2 class="text-center mb-4">What We Offer</h2>

        <div class="row g-4">

            <div class="col-md-3">
                <div class="feature-box text-center">
                    <i class="bi bi-box-seam fs-1 text-primary"></i>
                    <h5 class="mt-3">Product Management</h5>
                    <p>Manage and upload your products easily</p>
                </div>
            </div>

            <div class="col-md-3">
                <div class="feature-box text-center">
                    <i class="bi bi-search fs-1 text-success"></i>
                    <h5 class="mt-3">Product Search</h5>
                    <p>Customers find products quickly</p>
                </div>
            </div>

            <div class="col-md-3">
                <div class="feature-box text-center">
                    <i class="bi bi-graph-up-arrow fs-1 text-danger"></i>
                    <h5 class="mt-3">Trending Products</h5>
                    <p>See popular products in the market</p>
                </div>
            </div>

            <div class="col-md-3">
                <div class="feature-box text-center">
                    <i class="bi bi-chat-dots fs-1 text-warning"></i>
                    <h5 class="mt-3">Messaging</h5>
                    <p>Connect buyers and sellers directly</p>
                </div>
            </div>

        </div>
    </div>
</section>
<!-- CTA -->
<section class="cta">
    <div class="container">
        <h2>Start Selling Today</h2>
        <p>Join SokoTrend and grow your business</p>
        <a href="#" class="btn btn-light btn-lg">Get Started</a>
    </div>
</section>

<!-- include footer -->
<?php include('shared/footer.html'); ?>
</html>