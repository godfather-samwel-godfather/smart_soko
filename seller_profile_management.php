<!DOCTYPE html>
<html lang="en">
<title>Profile Management</title>

<style>
:root {
    --primary-blue: #1e3a8a;
    --bg-light: #f1f5f9;
}

body {
    background-color: var(--bg-light);
    font-family: 'Inter', 'Segoe UI', sans-serif;
}

.container-fluid {
    padding: 110px;
    padding-right:15px;
    max-width: 1100px;
    margin: 0 auto;
}

.custom-card {
    border: none;
    border-radius: 15px;
    box-shadow: 0 4px 25px rgba(0, 0, 0, 0.05);
    background: white;
    margin-bottom: 1.5rem;
}

.profile-img-container {
    position: relative;
    width: 130px;
    height: 130px;
    margin: 0 auto;
}

.profile-user-img {
    width: 130px;
    height: 130px;
    object-fit: cover;
    border: 4px solid #fff;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
}

.upload-btn {
    position: absolute;
    bottom: 5px;
    right: 5px;
    background: var(--primary-blue);
    color: white;
    border-radius: 50%;
    width: 35px;
    height: 35px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 2px solid white;
    cursor: pointer;
}

.form-label {
    font-weight: 600;
    color: #475569;
    font-size: 0.9rem;
}

.form-control:focus,
.form-select:focus {
    border-color: var(--primary-blue);
    box-shadow: 0 0 0 0.2rem rgba(30, 58, 138, 0.1);
}

.btn-primary {
    background-color: var(--primary-blue);
    border-color: var(--primary-blue);
}
</style>
<?php include('sidebars/seller.php'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-4">
            <div class="card custom-card text-center p-4">
                <div class="profile-img-container mb-3">
                    <img src="https://via.placeholder.com/150" class="profile-user-img rounded-circle"
                        alt="User profile picture">
                    <label for="file-upload" class="upload-btn">
                        <i class="bi bi-camera-fill"></i>
                    </label>
                    <input id="file-upload" type="file" style="display:none;" />
                </div>

                <h5 class="fw-bold mb-0">Juma Massawe</h5>
                <p class="text-muted small mb-3">massawe.electronics@sokotrend.com</p>

                <div class="badge bg-success-subtle text-success px-3 py-2 rounded-pill mb-3">
                    <i class="bi bi-patch-check-fill me-1"></i> Verified Seller
                </div>

                <hr class="text-muted opacity-25">

                <div class="text-start small px-2">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Account Status:</span>
                        <span class="fw-bold text-dark">Active</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Member Since:</span>
                        <span class="fw-bold text-dark">Jan 2026</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <form action="#" method="POST">

                <div class="card custom-card">
                    <div class="card-header bg-white p-4 border-0">
                        <h5 class="fw-bold mb-0"><i class="bi bi-person-circle text-primary me-2"></i>Personal
                            Information</h5>
                    </div>
                    <div class="card-body p-4 pt-0">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Full Name</label>
                                <input type="text" class="form-control" placeholder="">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Phone Number</label>
                                <input type="text" class="form-control" placeholder="">
                            </div>
                            <div class="col-md-12">
                                <label class="form-label">Email Address</label>
                                <input type="email" class="form-control" value="massawe.electronics@sokotrend.com"
                                    disabled>
                                <small class="text-muted"><i class="bi bi-info-circle me-1"></i>Email cannot be changed
                                    for security reasons.</small>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label">Profile Picture</label>
                                <input type="file" class="form-control">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card custom-card">
                    <div class="card-header bg-white p-4 border-0">
                        <h5 class="fw-bold mb-0"><i class="bi bi-shop text-primary me-2"></i>Shop Details</h5>
                    </div>
                    <div class="card-body p-4 pt-0">
                        <div class="row g-3">
                            <div class="col-md-12">
                                <label class="form-label">Official Shop Name</label>
                                <input type="text" class="form-control" placeholder="">
                            </div>
                            <div class="col-md-12">
                                <label class="form-label">Region</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="bi bi-geo-alt"></i></span>
                                    <select name="region" class="form-select" required>
                                        <option value="" selected disabled>Select region...</option>
                                        <option value="Arusha">Arusha</option>
                                        <option value="Dar es Salaam">Dar es Salaam</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Business Location</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="bi bi-pin-map"></i></span>
                                    <input type="text" class="form-control" value="">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Business Type</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-briefcase"></i></span>
                                    <input type="text" class="form-control" placeholder="" aria-label="Business Type">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Business Type</label>

                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-3 mb-5">
                    <button type="button" class="btn btn-outline-secondary px-4 rounded-pill fw-bold">Discard
                        Changes</button>
                    <button type="submit" class="btn btn-primary px-5 rounded-pill fw-bold shadow-sm">
                        <i class="bi bi-check2-circle me-2"></i>Save Profile
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>