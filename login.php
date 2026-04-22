<!DOCTYPE html>
<html lang="en">
<title>Secure Login</title>
<style>
    
body {
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    background-color: #f8f9fa;
}

.login-card {
    border: none;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    padding: 2rem;
}

.login-card h4 {
    margin-top: 0px;
    padding-top:20px;
}

.icon-circle {
    width: 60px;
    height: 60px;
    background-color: #0d6efd;
    color: white;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 0.2rem;
}

.footer{
    background: #2F4F4F;
    
}

.login-page-content {
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 2rem 0;
}

@media (max-width: 576px) {
    .login-page-content {
        align-items: flex-start;
        padding: 1.25rem 0;
    }

    .login-card {
        padding: 1.25rem;
        margin-top: 0.5rem;
    }
}

</style>




<?php include('shared/navbar.html'); ?>



<main class="login-page-content">
<div class="container">
    <div class="row justify-content-center w-100">
        <div class="col-11 col-sm-8 col-md-6 col-lg-4">
            <div class="card col-12 login-card">
                <div class="text-center mb-4">
                    <div class="icon-circle">
                        <i class="bi bi-lock-fill fs-3"></i>
                    </div>
                    <h4 class="fw-bold text-center mb-4"> SECURE LOGIN</h4>
                </div>

                <form action="login_process.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Email</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0"><i
                                    class="bi bi-envelope text-primary"></i></span>
                            <input type="email" name="email" class="form-control border-start-0" placeholder=""
                                required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0"><i
                                    class="bi bi-key text-primary"></i></span>
                            <input type="password" name="password" class="form-control border-start-0" placeholder=""
                                required>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="rememberMe">
                            <label class="form-check-label small text-muted" for="rememberMe">
                                Remember me
                            </label>
                        </div>
                        <a href="forgot_password.php" class="text-decoration-none small fw-bold">Forgot password?</a>
                    </div>

                    <button class="btn btn-primary w-100 py-2 fw-bold shadow-sm">
                        LOGIN <i class="bi bi-box-arrow-in-right ms-1"></i>
                    </button>
                </form>

                <div class="mt-4 text-center">
                    <span class="text-muted small">Don't have an account?</span>
                    <a href="register.php" class="text-decoration-none small fw-bold">Register here</a>
                </div>
            </div>
        </div>
    </div>
</div>
</main>

<?php include('shared/footer.html'); ?>
</html>