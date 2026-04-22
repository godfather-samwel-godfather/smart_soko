<!DOCTYPE html>
<html lang="sw">
<title>SokoTrend - Contact Us</title>
<style>
body {
    background: linear-gradient(135deg, #eef2f7 0%, #d1d9e6 100%);
    min-height: 100vh;
    font-family: 'Segoe UI', Roboto, sans-serif;
    overflow-x: hidden;
}

.custom-card {
    border: none;
    border-radius: 20px;
    background: #ffffff;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
    transition: all 0.3s ease-in-out;
    height: 100%;
}

.custom-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
}

.header-card {

    padding: 30px;
    margin-bottom: 20px;
    text-align: center;
}

.yellow-card {
    background-color: #ffeb3b!important;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 40px;
    text-align: center;
}

.yellow-card h1 {
    font-weight: 800;
    color: #000;
    font-size: clamp(1.8rem, 5vw, 2.8rem);

}

.form-control {
    border: 1px solid #eee;
    padding: 12px;
    border-radius: 10px;
    background-color: #f9f9f9;
}

.form-control:focus {
    border-color: #ffeb3b;
    box-shadow: 0 0 0 3px rgba(255, 235, 59, 0.25);
}

.btn-submit {
    background: #000;
    color: #fff;
    padding: 14px;
    font-weight: bold;
    border-radius: 12px;
    width: 100%;
    transition: 0.3s;
}

.btn-submit:hover {
    background: #333;
    color: #ffeb3b;
}

.social-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 8px 0;
    font-weight: 500;
}

.main-wrapper {
    padding: 0 15px;
}

@media (min-width: 992px) {
    .main-wrapper {
        padding: 0 60px;
    }
}
 .footer{
    background: #2F4F4F;

  }
  .hover-lift:hover{
    transition:transform 0.3s ease,text-shadow 0.3s ease;
  }
  .head-hover:hover{
    transform:scale(1.1);
    color:black;
    display:inline-block;
  }
</style>



<?php include('shared/navbar.html'); ?>
    <div class="container-fluid main-wrapper">
        <div class="row mb-4 my-4">
            <div class="col-12">
                <div class="card custom-card header-card">
                    <h1 class=" head-hover fw-bold text-uppercase mb-3">Contact Us</h1>
                    <p class="text-muted fs-5 mx-auto lead" style="max-width: 800px;">
                        Tunafurahi kusikia kutoka kwako! Jaza fomu hapa chini na timu ya <strong> Smart Soko</strong>
                        itawasiliana nawe haraka iwezekanavyo.
                    </p>
                </div>
            </div>
        </div>

        <div class="row g-4 my-4 ">
            <div class="col-12 col-lg-5 mb-4">
                <div class="card custom-card yellow-card">
                    <i class="bi bi- lightning-charge-fill display-1 mb-3 text-dark"></i>
                    <h1 class="head-hover" >Let's work together</h1>
                    <p class="mt-3">Elevate your business through the Smart Soko System.</p>
                </div>
            </div>

            <div class="col-12 col-lg-7 my-4">
                <div class="card custom-card p-4 p-md-5">
                    <form action="#" method="POST">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Full name</label>
                                <input type="text" class="form-control" placeholder="" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Email</label>
                                <input type="email" class="form-control" placeholder="" required>
                            </div>
                        </div>
                        <div class="mb-3 ">
                            <label class="form-label fw-bold">Subject</label>
                            <input type="text" class="form-control" placeholder="" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold">Message</label>
                            <textarea class="form-control" rows="4" placeholder="" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">SEND YOUR MESSAGE <i
                                class="bi bi-send-fill ms-2"></i></button>
                    </form>
                </div>
            </div>

            <div class="col-12 col-md-6 col-lg-6">
                <div class="card custom-card p-4">
                    <h5 class="fw-bold border-bottom pb-3 mb-3">
                        <i class="bi bi-info-circle-fill text-warning me-2"></i>Contact Us
                    </h5>
                    <div class="row g-3">
                        <div class="col-12">
                            <p class="mb-2"><i class="bi bi-geo-alt-fill fs-1 text-danger me-2"></i> Dar es Salaam, Tanzania
                            </p>
                            <p class="mb-2"><i class="bi bi-envelope-fill fs-1 text-primary me-2"></i> info@sokotrend.com</p>
                            <p class="mb-0"><i class="bi bi-telephone-fill fs-1 text-success me-2"></i> +255 700 000 000</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6 col-lg-6">
                <div class="card custom-card p-4">
                    <h5 class="fw-bold border-bottom pb-3 mb-3">
                        <i class="bi bi-share-fill text-warning me-2"></i>Follow Us
                    </h5>
                    <div class="row">
                        <div class="col-6 col-sm-3 col-md-6 col-xl-3 social-item"><i
                                class="bi bi-facebook fs-1 text-primary"></i> Facebook</div>
                        <div class="col-6 col-sm-3 col-md-6 col-xl-3 social-item"><i
                                class="bi bi-instagram fs-1 text-danger"></i> Instagram</div>
                        <div class="col-6 col-sm-3 col-md-6 col-xl-3 social-item"><i
                                class="bi bi-youtube fs-1 text-danger"></i> YouTube</div>
                        <div class="col-6 col-sm-3 col-md-6 col-xl-3 social-item"><i
                                class="bi bi-whatsapp fs-1 text-success"></i> WhatsApp</div>
                    </div>
                </div>
            </div>
        </div>
    </div>


<?php include('shared/footer.html'); ?>
</html>