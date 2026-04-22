<!DOCTYPE html>
<html lang="en">
<title>Customer Orders</title>

<style>
:root {
    --primary-blue: #1e3a8a;
    --bg-light: #f1f5f9;
}

body {
    background-color: var(--bg-light);
    font-family: 'Inter', 'Segoe UI', sans-serif;
}

.main-container {
    padding: 150px 15px;
    max-width: 1200px;
    margin: 0 auto;
}

.custom-card {
    border: none;
    border-radius: 15px;
    box-shadow: 0 4px 25px rgba(0, 0, 0, 0.05);
    background: white;
}

.section-title {
    color: #1e293b;
    font-weight: 800;
    border-left: 5px solid var(--primary-blue);
    padding-left: 15px;
    text-transform: uppercase;
}

.status-badge {
    padding: 6px 14px;
    border-radius: 50px;
    font-size: 0.75rem;
    font-weight: 700;
    display: inline-block;
}

.status-delivered {
    background-color: #d1fae5;
    color: #065f46;
    border: 1px solid #a7f3d0;
}

.status-pending {
    background-color: #fef3c7;
    color: #92400e;
    border: 1px solid #fde68a;
}

.table thead th {
    background-color: #f8fafc;
    color: #64748b;
    text-transform: uppercase;
    font-size: 0.75rem;
    letter-spacing: 0.5px;
    padding: 18px;
    border-bottom: 2px solid #edf2f7;
}

.customer-info-box {
    display: flex;
    align-items: center;
    gap: 12px;
}

.avatar-circle {
    width: 38px;
    height: 38px;
    background-color: #e2e8f0;
    color: #475569;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
}

.btn-action {
    font-size: 0.85rem;
    font-weight: 600;
    transition: 0.2s;
}

.btn-action:hover {
    transform: translateY(-2px);
}
</style>
<?php include('sidebars/seller.php'); ?>
<div class="main-container">

    <div class="mb-5 d-flex justify-content-between align-items-end">
        <div>
            <h1 class="section-title mb-1">Customer Orders</h1>
            <p class="text-muted mb-0">Track and manage all incoming sales from your shop.</p>
        </div>
        <div class="text-end">
            <button class="btn btn-primary rounded-pill px-4 shadow-sm fw-bold">
                <i class="fa fa-file-export me-2"></i> Export CSV
            </button>
        </div>
    </div>

    <div class="card custom-card">
        <div class="card-header bg-white p-4 border-0 d-flex justify-content-between align-items-center">
            <h5 class="fw-bold mb-0"><i class="fa fa-list-ul text-primary me-2"></i>Recent Orders List</h5>
            <div class="input-group w-25">
                <span class="input-group-text bg-light border-0"><i class="fa fa-search text-muted"></i></span>
                <input type="text" class="form-control bg-light border-0" placeholder="Search Order ID...">
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">product picture</th>
                        <th>Customer Details</th>
                        <th>Ordered Product</th>
                        <th>Order Date</th>
                        <th>Total Amount</th>
                        <th>Status</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="ps-4 fw-bold text-muted"><img src="" alt="product picture"></td>
                        <td>
                            <div class="customer-info-box">
                                <div class="avatar-circle">JM</div>
                                <div>
                                    <div class="fw-bold text-dark">Juma Massawe</div>
                                    <small class="text-muted">Dar es Salaam, TZ</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="fw-medium">Smart Watch S8</div>
                            <small class="text-primary fw-bold">Quantity: 01</small>
                        </td>
                        <td>April 04, 2026</td>
                        <td><span class="fw-bold text-dark">TZS 85,000</span></td>
                        <td>
                            <span class="status-badge status-delivered">
                                <i class="fa fa-check-circle me-1"></i> Delivered
                            </span>
                        </td>

                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-2">
                                <button class="btn btn-sm btn-outline-primary rounded-pill px-3 btn-action">
                                    <i class="fa fa-edit me-1"></i> Edit
                                </button>
                                <button class="btn btn-sm btn-outline-danger rounded-pill px-3 btn-action">
                                    <i class="fa fa-trash me-1"></i> Delete
                                </button>
                            </div>
                        </td>
                    </tr>

                    <tr>
                        <td class="ps-4 fw-bold text-muted"><img src="" alt="product image"></td>
                        <td>
                            <div class="customer-info-box">
                                <div class="avatar-circle bg-info text-white">SK</div>
                                <div>
                                    <div class="fw-bold text-dark">Sarah Kimario</div>
                                    <small class="text-muted">Arusha, TZ</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="fw-medium">Wireless Earbuds Pro</div>
                            <small class="text-primary fw-bold">Quantity: 02</small>
                        </td>
                        <td>April 03, 2026</td>
                        <td><span class="fw-bold text-dark">TZS 110,000</span></td>
                        <td>
                            <span class="status-badge status-pending">
                                <i class="fa fa-clock me-1"></i> Pending
                            </span>
                        </td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-2">
                                <button class="btn btn-sm btn-outline-primary rounded-pill px-3 btn-action">
                                    <i class="fa fa-edit me-1"></i> Edit
                                </button>
                                <button class="btn btn-sm btn-outline-danger rounded-pill px-3 btn-action">
                                    <i class="fa fa-trash me-1"></i> Delete
                                </button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="card-footer bg-white border-0 p-4">
            <nav aria-label="Order pagination">
                <ul class="pagination pagination-sm justify-content-center mb-0">
                    <li class="page-item disabled">
                        <a class="page-link border-0 bg-light rounded-start px-3" href="#">Previous</a>
                    </li>
                    <li class="page-item active"><a class="page-link border-0 px-3" href="#">1</a></li>
                    <li class="page-item"><a class="page-link border-0 px-3" href="#">2</a></li>
                    <li class="page-item">
                        <a class="page-link border-0 bg-light rounded-end px-3" href="#">Next</a>
                    </li>
                </ul>
            </nav>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>