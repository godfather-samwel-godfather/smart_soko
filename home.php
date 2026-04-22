<!DOCTYPE html>
<html lang="en">
<title>Home</title>
<style>
   body {
    background-color: #f8f9fa;
   }

   .iso{
    width: 100%;
    max-width: 600px;
    height: auto;
    display: block;
    margin-inline: auto;
   }

   .img-box{
    position:relative;
    overflow:hidden;
   }
   .img-box:hover{
    transform:scale(1.1);
   }


  .how-work-image {
    width: 100%;       /* Inajaza upana wa card */
    height: 200px;     /* Urefu ambao picha zote zitashirikiana (unaweza kubadili namba hii) */
    object-fit: cover; /* Inafanya picha ijae bila kupanuka vibaya (crop) */
  }

  /* Kwa ajili ya picha ndogo za duara (achievements) kuzuia zisionekane vibaya */
  .rounded-circle img {
    object-fit: cover;
    width: 100%;
    height: 100%;
  }

  .footer{
    background: #2F4F4F;

  }

  .hero-section {
    padding: 1.5rem 0;
  }

  .home-card {
    transition: transform 0.25s ease, box-shadow 0.25s ease;
  }

  .home-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 24px rgba(0, 0, 0, 0.12) !important;
  }

  @media (max-width: 767px) {
    .hero-section h1 {
      font-size: 2rem;
      line-height: 1.3;
      text-align: center;
    }

    .hero-section p {
      text-align: center;
    }
  }

  
  
  .hover-text:hover{
    transform:scale(1.1);
    color:black;
    display:inline-block;
  }

  .img-fluid:hover{
    transform:scale(1.2);
  }



</style>

<?php include('shared/navbar.html'); ?>
<div class="container">
    <!--second child -->
    <div class="row align-items-center hero-section g-4">
      <div class="col-12 col-md-6">
          <h1 class="  hover-text display-5 fw-bold mb-3">jukwaa letu La<br>kimataifa kwa <br>Wauzaji Wa<br>Kitanzania</h1>
          <p class="lead mb-4">Discover a powerful multi-vendor e-commerce<br>
            platform designed for Tanzania’s growth.<br>
            Effortlessly manage your inventory and analyze<br>
            market trends with advanced charts.<br>
            Get an unlimited product catalog and connect<br>
            with customers through integrated real-time messaging.<br>
            Join our community and scale your business globally.</p>
      </div>

      <div class="  img-box col-12 col-md-6">
          <img src="./images/iso.jpg" class="iso img-fluid" alt="Marketplace illustration">
      </div>
    </div>


    <!--third child -->
    <h1 class="text-center mt-4 mb-3 text-uppercase fw-bold">See how it works</h1>
    <div class="row justify-content-center g-3 px-2 bg-white py-3 rounded">
      <div class="col-12 col-sm-6 col-lg-4">
        <div class="card border-0 shadow-sm h-100 home-card">
          <div class="card-body text-center p-4">
            <div class="text-primary fs-1 mb-2"><i class="fa-solid fa-list-check"></i></div>
            <img src="./images/product1.jpg" class="rounded-3 how-work-image mb-3" alt="List your products">
            <h5 class="card-title fw-bold">List Your Products</h5>
            <p class="card-text text-muted small mb-0">Add products, images and prices in minutes.</p>
          </div>
        </div>
      </div>

      <div class="col-12 col-sm-6 col-lg-4">
        <div class="card border-0 shadow-sm h-100 home-card">
          <div class="card-body text-center p-4">
            <div class="text-primary fs-1 mb-2"><i class="fa-solid fa-chart-line"></i></div>
            <img src="./images/market.jpg" class="rounded-3 how-work-image mb-3" alt="Analyze market trends">
            <h5 class="card-title fw-bold" >Analyze Market Trends</h5>
            <p class="card-text text-muted small mb-0">Track demand and improve your strategy.</p>
          </div>
        </div>
      </div>

      <div class="col-12 col-sm-6 col-lg-4">
        <div class="card border-0 shadow-sm h-100 home-card">
          <div class="card-body text-center p-4">
            <div class="text-primary fs-1 mb-2"><i class="fa-solid fa-comments"></i></div>
            <img src="./images/chart.jpg" class="rounded-3 how-work-image mb-3" alt="Chat with seller">
            <h5 class="card-title fw-bold">Chat with Seller</h5>
            <p class="card-text text-muted small mb-0">Talk directly with buyers and sellers.</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Mafanikio ya Wauzaji -->
    <div class="container my-5 py-5 px-2">
      <h1 class="text-center text-dark fw-bold mb-2" style="letter-spacing: .5px;">Satisfactory Seller Achievement</h1>
      <p class="text-center text-dark-50 mb-4">Beauty results, stronger sales, and growing businesses.</p>

      <div class="row g-3">
        <div class="col-12 col-md-6 col-lg-4">
          <div class="card border-0 shadow-sm h-100 home-card">
            <div class="card-body">
              <div class="d-flex align-items-center gap-2 mb-2">
                <div class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center"
                  style="width:42px;height:42px;">
                  <img src="./images/card1.jpg" class="img-fluid rounded-circle" width="150" height="150" alt="image">
                </div>
                <div class="fw-bold">Godfather samwel Godfather</div>
              </div>
              <p class="mb-0">“It helps me reach customers faster and manage my inventory easily.”</p>
            </div>
          </div>
        </div>

        <div class="col-12 col-md-6 col-lg-4">
          <div class="card border-0 shadow-sm h-100 home-card">
            <div class="card-body">
              <div class="d-flex align-items-center gap-2 mb-2">
                <div class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center"
                  style="width:42px;height:42px;">
                  <img src="./images/card2.jpg" class="img-fluid rounded-circle" width="150" height="150" alt="image">
                </div>
                <div class="fw-bold">Amina Bahati Kalonge</div>
              </div>
              <p class="mb-0">“The market insights are great. I can price products smarter.”</p>
            </div>
          </div>
        </div>

        <div class="col-12 col-md-6 col-lg-4">
          <div class="card border-0 shadow-sm h-100 home-card">
            <div class="card-body">
              <div class="d-flex align-items-center gap-2 mb-2">
                <div class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center"
                  style="width:42px;height:42px;">
                  <img src="./images/card1.jpg" class="img-fluid rounded-circle" width="150" height="150" alt="image">
                </div>
                <div class="fw-bold">Daniel kenzo Lwangwa</div>
              </div>
              <p class="mb-0">“Customer chat makes it easier to close deals quickly.”</p>
            </div>
          </div>
        </div>
      </div>
    </div>
</div>

<?php include('shared/footer.html'); ?>
</html>
