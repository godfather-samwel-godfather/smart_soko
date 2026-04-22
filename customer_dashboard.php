<!DOCTYPE html>
<html lang="en">
<title>Customer Dashboard</title>

<style>
body {
    background: #f4f6fb;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

/* Sidebar */
.sidebar {
    height: 100vh;
    background: #0f172a;
    color: white;
    position: fixed;
    width: 250px;
    padding-top: 20px;
    z-index: 1000;
}

.sidebar a {
    display: block;
    padding: 12px 20px;
    color: #cbd5e1;
    text-decoration: none;
    border-radius: 8px;
    margin: 5px 15px;
    transition: 0.3s;
}

.sidebar a:hover {
    background: #2563eb;
    color: white;
    transform: translateX(5px);
}

/* Main Content */
.main {
    margin-left: 250px;
    padding: 30px;
}

/* Stats Cards */
.card-stat {
    border: none;
    border-radius: 15px;
    color: white;
    display: flex;
    align-items: center;
    justify-content: space-between;
    transition: 0.3s;
    cursor: pointer;
}

.card-stat:hover {
    transform: translateY(-8px);
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
}

.stat-icon {
    font-size: 2.5rem;
    opacity: 0.3;
}

.bg-total {
    background: linear-gradient(45deg, #4e73df, #224abe);
}

.bg-delivered {
    background: linear-gradient(45deg, #1cc88a, #13855c);
}

.bg-pending {
    background: linear-gradient(45deg, #f6c23e, #dda20a);
}

.bg-canceled {
    background: linear-gradient(45deg, #e74a3b, #be2617);
}

/* Recent Orders Table Hover */
.table tbody tr {
    transition: all 0.2s;
    cursor: pointer;
}

.table tbody tr:hover {
    background-color: #f8fafc;
    transform: scale(1.01);
}

/* Shopping Cart Hover Effects */
.cart-container {
    transition: all 0.3s ease;
}

.cart-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 10px;
    border-bottom: 1px solid #eee;
    transition: all 0.3s ease;
    border-radius: 10px;
}

.cart-item:hover {
    background-color: #f1f5f9;
    padding-left: 18px;
}

.qty button {
    border: 1px solid #ddd;
    background: white;
    width: 28px;
    height: 28px;
    font-size: 14px;
    border-radius: 6px;
    transition: 0.2s;
}

.qty button:hover {
    background: #2563eb;
    color: white;
    border-color: #2563eb;
}

.qty span {
    margin: 0 10px;
    font-weight: bold;
}

/* Wishlist Hover Effects */
.product-card {
    border: 1px solid transparent;
    background: #fff;
    padding: 15px;
    border-radius: 12px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
    position: relative;
    transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
}

.product-card:hover {
    transform: scale(1.05);
    box-shadow: 0 12px 24px rgba(0, 0, 0, 0.1);
    border-color: #2563eb;
    z-index: 5;
}

.heart-icon {
    position: absolute;
    top: 10px;
    right: 10px;
    cursor: pointer;
    color: #ccc;
    font-size: 1.2rem;
    z-index: 10;
    transition: 0.2s;
}

.heart-icon:hover {
    transform: scale(1.2);
}

.heart-active {
    color: #e74a3b !important;
}

.btn-add-cart {
    font-size: 0.8rem;
    border-radius: 8px;
    margin-top: 10px;
    width: 100%;
    background-color: #2563eb;
    border: none;
    transition: 0.3s;
}

.btn-add-cart:hover {
    background-color: #1d4ed8;
    letter-spacing: 0.5px;
}

/* Generic Card Hover */
.hover-elevate {
    transition: all 0.3s ease;
}

.hover-elevate:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08) !important;
}

/* Responsive Sidebar */
@media (max-width: 992px) {
    .main {
        margin-left: 0;
    }

    .sidebar {
        width: 100%;
        height: auto;
        position: relative;
    }
}

</style>

<?php include('sidebars/customer.php'); ?>
<div class="container-fluid p-0">
        <div class="col-lg-10 main">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="d-flex align-items-center">
                    <i class="bi bi-bell fs-5 me-4" style="cursor:pointer"></i>
                    <i class="bi bi-cart-fill fs-5 me-4 position-relative" style="cursor:pointer">
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                            style="font-size: 0.5rem;">2</span>
                    </i>
                    <div class="fw-bold bg-white p-2 px-3 rounded-3 shadow-sm">
                        Sarah <i class="bi bi-chevron-down ms-1 small"></i>
                    </div>
                </div>
            </div>

            <h4 class="fw-bold mb-4">Welcome back, Godfather 👋</h4>

            <div class="row g-3">
                <div class="col-md-3">
                    <div class="card p-3 pb-0 card-stat bg-total shadow-sm">
                        <div>
                            <h6 class="mb-1">Total Orders</h6>
                            <h3>24</h3>
                        </div>
                        <i class="bi bi-layers stat-icon"></i>
                        <a href="#" class="text-primary small me-5 text-white">View All<i
                                class="bi bi-chevron-right ms-1" style="font-size:0.7rem;"></i></a>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card p-3 card-stat bg-delivered shadow-sm">
                        <div>
                            <h6 class="mb-1">Delivered</h6>
                            <h3>18</h3>
                        </div>
                        <i class="bi bi-check-circle stat-icon"></i>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card p-3 card-stat bg-pending shadow-sm">
                        <div>
                            <h6 class="mb-1">Pending</h6>
                            <h3>3</h3>
                        </div>
                        <i class="bi bi-clock stat-icon"></i>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card p-3 card-stat bg-canceled shadow-sm">
                        <div>
                            <h6 class="mb-1">Canceled</h6>
                            <h3>2</h3>
                        </div>
                        <i class="bi bi-x-circle stat-icon"></i>
                    </div>
                </div>
            </div>

            <div class="row mt-4 g-3">

                <div class="col-lg-8">
                    <div class="card p-4 shadow-sm border-0 mb-4 hover-elevate">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="fw-bold mb-0">Recent Orders</h5>
                            <a href="#" class="btn btn-sm btn-link text-decoration-none fw-bold p-0">
                                View All Orders<i class="bi bi-chevron-right ms-1"></i>
                            </a>
                        </div>

                        <div class="table-responsive">
                            <table class="table align-middle border-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="border-0 rounded-start">Order ID</th>
                                        <th class="border-0">Date</th>
                                        <th class="border-0">Items</th>
                                        <th class="border-0">Status</th>
                                        <th class="border-0">Total</th>
                                        <th class="border-0 text-center rounded-end">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="fw-bold">#1001</td>
                                        <td>12 Oct 2023</td>
                                        <td>
                                            <div class="d-flex">
                                                <img src="https://via.placeholder.com/40" class="rounded border me-1"
                                                    title="Product 1">
                                                <img src="https://via.placeholder.com/40" class="rounded border"
                                                    title="Product 2">
                                            </div>
                                        </td>
                                        <td><span class="badge bg-success bg-opacity-75">Delivered</span></td>
                                        <td class="fw-bold">TZS 150,000</td>
                                        <td class="text-center">
                                            <button
                                                class="btn btn-sm btn-outline-primary rounded-pill px-3">View</button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">#1002</td>
                                        <td>14 Oct 2023</td>
                                        <td><img src="https://via.placeholder.com/40" class="rounded border"
                                                title="Product 3"></td>
                                        <td><span class="badge bg-warning text-dark bg-opacity-75">Pending</span></td>
                                        <td class="fw-bold">TZS 80,000</td>
                                        <td class="text-center">
                                            <button
                                                class="btn btn-sm btn-outline-primary rounded-pill px-3">View</button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="card p-4 shadow-sm border-0 hover-elevate">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="fw-bold mb-0">Shopping Cart</h5>
                            <button class="btn btn-sm btn-outline-primary rounded-pill">View Full Cart</button>
                        </div>

                        <div class="cart-container">
                            <div class="cart-item">
                                <div class="d-flex align-items-center">
                                    <img src="https://via.placeholder.com/50" class="me-3 rounded shadow-sm">
                                    <div>
                                        <h6 class="mb-0 fw-bold">Running Shoes</h6>
                                        <small class="text-muted">Sportswear</small>
                                    </div>
                                </div>
                                <div class="qty">
                                    <button onclick="changeQty(this,-1)">-</button>
                                    <span>1</span>
                                    <button onclick="changeQty(this,1)">+</button>
                                </div>
                            </div>

                            <div class="cart-item">
                                <div class="d-flex align-items-center">
                                    <img src="https://via.placeholder.com/50" class="me-3 rounded shadow-sm">
                                    <div>
                                        <h6 class="mb-0 fw-bold">Modern Backpack</h6>
                                        <small class="text-muted">Accessories</small>
                                    </div>
                                </div>
                                <div class="qty">
                                    <button onclick="changeQty(this,-1)">-</button>
                                    <span>1</span>
                                    <button onclick="changeQty(this,1)">+</button>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-4 p-3 bg-light rounded-3">
                            <h6 class="fw-bold mb-0 text-dark">Total Amount:</h6>
                            <div class="text-end">
                                <h5 class="fw-bold text-primary mb-0">TZS 155,000</h5>
                                <button class="btn btn-primary px-4 mt-2 rounded-pill shadow-sm">Checkout Now</button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card p-4 shadow-sm border-0 hover-elevate" style="min-height: 100%;">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5 class="fw-bold mb-0">My Wishlist</h5>
                            <a href="#" class="text-primary small text-decoration-none">View All<i
                                    class="bi bi-chevron-right ms-1" style="font-size:0.7rem;"></i></a>
                        </div>

                        <div class="row g-3">
                            <div class="col-6">
                                <div class="product-card text-center">
                                    <i class="bi bi-heart heart-icon"></i>
                                    <img src="https://via.placeholder.com/80" class="img-fluid rounded mb-3 shadow-sm">
                                    <h6 class="text-truncate small fw-bold">Headphones</h6>
                                    <p class="text-primary small fw-bold mb-2">TZS 45k</p>
                                    <button class="btn btn-primary btn-add-cart"><i class="bi bi-cart-plus"></i>
                                        Add</button>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="product-card  text-center">
                                    <i class="bi bi-heart-fill heart-icon heart-active"></i>
                                    <img src="https://via.placeholder.com/80" class="img-fluid rounded mb-3 shadow-sm">
                                    <h6 class="text-truncate small fw-bold">Smart Watch</h6>
                                    <p class="text-primary small fw-bold mb-2">TZS 120k</p>
                                    <button class="btn btn-primary  btn-add-cart"><i class="bi bi-cart-plus"></i>
                                        Add</button>
                                      
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="product-card text-center">
                                    <i class="bi bi-heart heart-icon"></i>
                                    <img src="https://via.placeholder.com/80" class="img-fluid rounded mb-3 shadow-sm">
                                    <h6 class="text-truncate small fw-bold">Sunglasses</h6>
                                    <p class="text-primary small fw-bold mb-2">TZS 15k</p>
                                    <button class="btn btn-primary btn-add-cart"><i class="bi bi-cart-plus"></i>
                                        Add</button>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="product-card text-center">
                                    <i class="bi bi-heart heart-icon"></i>
                                    <img src="https://via.placeholder.com/80" class="img-fluid rounded mb-3 shadow-sm">
                                    <h6 class="text-truncate small fw-bold">sumsung Galaxy j7</h6>
                                    <p class="text-primary small fw-bold mb-2">TZS 25k</p>
                                    <button class="btn btn-primary btn-add-cart"><i class="bi bi-cart-plus"></i>
                                        Add to cart</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<script>
// Quantity change function
function changeQty(btn, change) {
    const span = btn.parentElement.querySelector('span');
    let currentQty = parseInt(span.innerText);
    currentQty += change;
    if (currentQty < 1) currentQty = 1;
    span.innerText = currentQty;
}

// Wishlist toggle
document.querySelectorAll(".heart-icon").forEach(icon => {
    icon.addEventListener("click", () => {
        icon.classList.toggle("bi-heart");
        icon.classList.toggle("bi-heart-fill");
        icon.classList.toggle("heart-active");
    });
});

// Add to cart feedback
document.querySelectorAll(".btn-add-cart").forEach(btn => {
    btn.addEventListener("click", function() {
        const originalText = this.innerHTML;
        this.innerHTML = '<i class="bi bi-check-lg"></i> Added';
        this.classList.replace('btn-primary', 'btn-success');

        setTimeout(() => {
            this.innerHTML = originalText;
            this.classList.replace('btn-success', 'btn-primary');
        }, 1500);
    });
});
</script>

</body>

</html>