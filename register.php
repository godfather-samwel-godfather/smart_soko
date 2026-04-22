<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account - Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
    body {
        background-color: #f8f9fa;
        min-height: 100vh;
        display: flex;
        flex-direction: column;
    }

    .main-card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        overflow: hidden;
    }

    .brand-section {
        background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);
        color: white;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        padding: 3rem;
    }

    /* Hii itasogeza heading juu zaidi kama ulivyoomba mwanzo */
    .register-title {
        margin-top: -10px;
    }

    .registration-page-content {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        padding: 2rem 0;
    }

    .footer {
        background: #2F4F4F;
        width: 100%;
    }
    .nav-link:hover{
        background-color: white;
        color: black;
      }
    
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-info w-100">
      <div class="container-fluid">
        <img src="images/logo.png" alt="An image of logo" class="d-inline-block align-text-top" height="100">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
          aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
            <li class="nav-item">
              <a class="nav-link" href="home.php">Home</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="abou_us.php">About us</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="register.php">Register</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="login.php">Login</a>
            </li>
          </ul>
        </div>
      </div>
    </nav>

    <main class="registration-page-content">
    <div class="container ">
        <div class="row justify-content-center">
            <div class="col-12 col-lg-10">
                <div class="card main-card">
                    <div class="row g-0">
                        <div class="col-md-5 d-none d-md-flex brand-section">
                            <i class="bi bi-person-plus-fill mb-2" style="font-size: 5rem;"></i>
                            <h2 class="fw-bold">Welcome!</h2>
                            <p class="text-center">Join our marketplace today and start managing your business or
                                shopping with ease.</p>
                        </div>

                        <div class="col-md-7 p-4 p-md-5 bg-white">
                            <h3 class="mb-2 fw-bold text-dark register-title">Register</h3>

                            <form id="registrationForm">
                                <div class="row g-2">
                                <div class="mb-2 col-12">
                                    <label class="form-label text-secondary small fw-bold">Category</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0"><i
                                                class="bi bi-briefcase"></i></span>
                                        <select id="userCategory" name="userCategory" class="form-select bg-light border-start-0" onchange="toggleField()" required>
                                            <option value="" disabled selected>-- Select Category --</option>
                                            <option value="customer">Customer</option>
                                            <option value="seller">Seller</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="mb-1 col-12 col-md-6">
                                    <label class="form-label text-secondary small fw-bold">Full Name</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0"><i
                                                class="bi bi-person"></i></span>
                                        <input type="text" name="fullName" id="fullName"
                                            class="form-control bg-light border-start-0" placeholder=""
                                            required>
                                    </div>
                                </div>
                               
                                <div class="mb-1 col-12 col-md-6">
                                    <label class="form-label text-secondary small fw-bold">Phone Number</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0"><i class="bi bi-telephone"></i></span>
                                        <input type="text" name="phoneNumber" id="phoneNumber"class="form-control bg-light border-start-0" placeholder="" required>
                                    </div>
                                </div>

                                 <div class="mb-1 col-12 col-md-6">
                                    <label class="form-label text-secondary small fw-bold">Email </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0"><i
                                                class="bi bi-envelope"></i></span>
                                        <input type="email" name="email" id="email"
                                            class="form-control bg-light border-start-0" placeholder=""
                                            required>
                                    </div>
                                </div>

                                <div class="mb-1 col-12 col-md-6" id="locationField">
                                    <label class="form-label text-secondary small fw-bold">Business Location</label>
                                    <div class="input-group">
                                       <span class="input-group-text bg-light border-end-0"><i class="bi bi-geo-alt"></i></span>
                                       <input type="text" name="businessLocation" id="businessLocation" class="form-control bg-light border-start-0" placeholder="" required>
                                    </div>
                                </div>

                                <div class="mb-1 col-12 col-md-6" id="shopField">
                                   <label class="form-label text-secondary small fw-bold">Business/Shop Name</label>
                                   <div class="input-group">
                                      <span class="input-group-text bg-light border-end-0"><i class="bi bi-bag-check"></i></span>
                                      <input type="text" name="businessName" id="businessName" class="form-control bg-light border-start-0" placeholder="" required>
                                   </div>
                                </div>

                                <div class="mb-1 col-12 col-md-6" id="addressField">
                                    <label class="form-label text-secondary small fw-bold">Shipping address</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0"><i
                                                class="bi bi-house"></i></span>
                                        <textarea name="shippingddress" class="form-control bg-light border-start-0" rows="2"
                                            placeholder="" required></textarea>
                                    </div>
                                </div>

                                <div class="mb-1 col-12 col-md-6" id="typeField">
                                   <label class="form-label text-secondary small fw-bold">Business Type</label>
                                   <div class="input-group">
                                      <span class="input-group-text bg-light border-end-0"><i class="bi bi-bag-check"></i></span>
                                      <input type="text" name="businessType" id="businessType" class="form-control bg-light border-start-0" placeholder="" required>
                                   </div>
                                </div>

                                <div class="mb-1 col-12 col-md-6">
                                    <label class="form-label text-secondary small fw-bold">Region</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0"><i
                                                class="bi bi-map"></i></span>
                                        <select name="region" class="form-select bg-light border-start-0" required>
                                            <option value="" selected disabled>select region...</option>
                                            <option value="Arusha">Arusha</option>
                                            <option value="Dar es Salaam">Dar es Salaam</option>   
                                        </select>
                                    </div>
                                </div>
                                 <div class="mb-1 col-12 col-md-6" id="profileField">
                                    <label class="form-label text-secondary small fw-bold">Profile Picture</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0"><i
                                                class="bi bi-person"></i></span>
                                        <input type="file" name="profilePicture" id="profilePicture"
                                            class="form-control bg-light border-start-0" placeholder=""
                                            required>
                                    </div>
                                </div>

                                <div class="mb-1 col-12 col-md-6">
                                    <label class="form-label text-secondary small fw-bold">Password</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0"><i
                                                class="bi bi-shield-lock"></i></span>
                                        <input type="password" name="password" id="password"
                                            class="form-control bg-light border-start-0"
                                            placeholder="" required>
                                    </div>
                                </div>

                                  <div class="mb-1 col-12 col-md-6">
                                    <label class="form-label text-secondary small fw-bold">Confirm Password</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0"><i
                                                class="bi bi-shield-lock"></i></span>
                                        <input type="password" name="password" id="password"
                                            class="form-control bg-light border-start-0"
                                            placeholder="" required>
                                    </div>
                                </div>

                                <div class="col-12">
                                <button type="button"
                                    class="btn btn-primary w-100 py-2 mt-2 shadow-sm fw-bold">
                                    Register <i class="bi bi-arrow-right-circle-fill ms-1"></i>
                                </button>
                                </div>
                                </div>
                            </form>

                            <div class="mt-4 text-center" style="padding-top: 40px;">
                                <p class="text-muted small">Already have an account? <a href="login.php"
                                        class="text-decoration-none fw-bold">Login here</a></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </main>

    <script>
        function toggleField() {
            let userCategory = document.querySelector('#userCategory').value;
            let locationInput = document.querySelector('#locationField');
            let shopInput = document.querySelector('#shopField');
            let addressInput = document.querySelector('#addressField');
            let typeInput = document.querySelector('#typeField');
            let profileInput = document.querySelector('#profileField');

            if (userCategory === 'customer') {
                locationInput.style.display = '';
                shopInput.style.display = 'none';
                addressInput.style.display = '';
                typeInput.style.display = 'none';
                profileInput.style.display = '';

            } else if (userCategory === 'seller') {
                locationInput.style.display = 'none';
                shopInput.style.display = '';
                addressInput.style.display = 'none';
                typeInput.style.display = '';
                profileInput.style.display = '';
            }
        }
    </script>

    <div class="footer p-3 text-center">
      <div class="container">
        <div class="row g-3 align-items-start">
          <div class="col-md-4 text-md-start">
            <h4 class="text-white text-uppercase mb-2">Contact Us</h4>
            <p class="mb-1 text-white"><i class="bi bi-telephone me-2"></i>+255 265 8730</p>
            <p class="mb-1 text-white"><i class="bi bi-envelope me-2"></i>email@gmail.com</p>
            <p class="mb-0 text-white"><i class="bi bi-geo-alt me-2"></i>Location in Tanzania</p>
          </div>

          <div class="col-md-4">
            <h4 class="text-white text-uppercase mb-2">Quick Links</h4>
            <ul class="list-unstyled d-flex flex-column gap-2 mb-0">
              <li><a href="home.php" class="text-decoration-none text-white">Home</a></li>
              <li><a href="about_us.php" class="text-decoration-none text-white">About Us</a></li>
              <li><a href="register.php" class="text-decoration-none text-white">Register</a></li>
              <li><a href="login.php" class="text-decoration-none text-white">Login</a></li>
            </ul>
          </div>
        </div>

        <p class="mt-4 mb-0 py-2 text-white">@2026 All rights reserved</p>
      </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
