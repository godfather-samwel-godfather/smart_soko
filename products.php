<!DOCTYPE html>
<html lang="en">
<title>Products Management</title>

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
    padding: 40px 15px;
    max-width: 1200px;
    margin: 0 auto;
}

.custom-card {
    border: none;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    background: white;
    margin-bottom: 30px;
}

.section-title {
    color: #1e293b;
    font-weight: 800;
    letter-spacing: -0.5px;
    border-left: 5px solid var(--primary-blue);
    padding-left: 15px;
}

.form-label {
    font-size: 0.85rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: #64748b;
    margin-bottom: 8px;
}

.form-control,
.form-select {
    border: 1.5px solid #e2e8f0;
    padding: 12px;
    border-radius: 10px;
}

.product-img {
    width: 50px;
    height: 50px;
    object-fit: cover;
    border-radius: 10px;
}

.status-badge {
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
}

.btn-add {
    background-color: var(--primary-blue);
    border: none;
    padding: 12px 25px;
    border-radius: 10px;
    font-weight: 600;
}
</style>

<?php include('sidebars/seller.php'); ?>

<div class="container-fluid">

    <div class="mt-5">
        <h1 class="section-title text-uppercase mb-0"> Add New Product</h1>
        <p class="text-muted mt-2 mb-0">Inventory management and product listings.</p>
    </div>

    <div class="card custom-card">
        <div class="card-body p-4 p-md-5">
            <h4 class="fw-bold mb-4"><i class="bi bi-plus-circle text-primary me-2"></i>Add New Item</h4>
            <form>
                <div class="row g-4">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Product Name</label>
                        <input type="text" class="form-control" placeholder="Enter product name">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Price (TZS)</label>
                        <input type="number" class="form-control" placeholder="0.00">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Qty in Stock</label>
                        <input type="number" class="form-control" placeholder="1">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Category</label>
                        <select class="form-select">
                            <option selected disabled>Select Category</option>
                            <option>Electronics</option>
                            <option>Clothes & Fashion</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Product Brand</label>
                        <input type="text" class="form-control" placeholder="Brand name">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Upload Image</label>
                        <input type="file" class="form-control">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-bold">Full Description</label>
                        <textarea class="form-control" rows="4" placeholder="Describe features..."></textarea>
                    </div>
                    <div class="col-12 mt-4 text-end">
                        <button type="submit" class="btn btn-add btn-primary shadow">
                            SAVE PRODUCT
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card custom-card overflow-hidden">
        <div class="card-header bg-white p-4 border-0">
            <h5 class="fw-bold m-0"><i class="bi bi-list-ul me-2 text-primary"></i>My Product List</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th class="ps-4">Item</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Status</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex align-items-center">
                                <div class="bg-light me-3 rounded d-flex align-items-center justify-content-center"
                                    style="width:50px; height:50px;">
                                    <i class="bi bi-image text-muted"></i>
                                </div>
                                <div>
                                    <div class="fw-bold text-dark">Smart Watch S8</div>
                                    <small class="text-muted">ID: #ST-9920</small>
                                </div>
                            </div>
                        </td>
                        <td><span class="text-muted">Electronics</span></td>
                        <td><span class="fw-bold">TZS 85,000</span></td>
                        <td><span class="text-dark">15 Units</span></td>
                        <td>
                            <span class="status-badge bg-success-subtle text-success border border-success-subtle">
                                <i class="bi bi-record-fill me-1" style="font-size: 10px;"></i> Available
                            </span>
                        </td>
                        <td class="text-center">
                            <div class="btn-group">
                                <button class="btn btn-sm btn-light border me-2" title="Edit">
                                    <i class="bi bi-pencil-square text-primary"></i>
                                </button>
                                <button class="btn btn-sm btn-light border" title="Delete">
                                    <i class="bi bi-trash text-danger"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>