<!DOCTYPE html>
<html lang="en">
<title>Seller Dashboard</title>
<style>
body {
    background-color: #f5f6fa;
}
.main {
    margin-left: 260px;
    padding: 20px;
}
.card-box {
    color: #fff;
    border-radius: 10px;
    padding: 15px;
    transition: 0.3s;
    cursor: pointer;
}
.blue { background: #0d6efd; }
.green { background: #198754; }
.orange { background: #fd7e14; }
.purple { background: #6f42c1; }
.red { background: #dc3545; }

.table-box {
    background: #fff;
    border-radius: 10px;
    padding: 15px;
}
.card-box:hover {
    transform: translateY(-5px) scale(1.02);
    box-shadow: 0 10px 20px rgba(0,0,0,0.2);
}

</style>

<?php include('sidebars/seller.php'); ?>
<!-- Main Content -->
<div class="main">

    <!-- Topbar -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4>Seller Dashboard</h4>
        <input type="text" class="form-control w-25" placeholder="Search...">
    </div>

    <!-- Cards -->
    <div class="row g-3 mb-4">

        <div class="col-md-2">
            <div class="card-box blue">
                <h5>42</h5>
                <small>Total Products</small>
            </div>
        </div>

        <div class="col-md-2">
            <div class="card-box green">
                <h5>128</h5>
                <small>Total Orders</small>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card-box orange">
                <h5>TZS 3,450,000</h5>
                <small>Total Earnings</small>
            </div>
        </div>

        <div class="col-md-2">
            <div class="card-box purple">
                <h5>4.8</h5>
                <small>Rating</small>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card-box red">
                <h5>18</h5>
                <small>Low Stock Items</small>
            </div>
        </div>

    </div>

    <!-- Tables -->
    <div class="row g-3">

        <!-- Recent Orders -->
        <div class="col-md-6">
            <div class="table-box">
                <h6>Recent Orders</h6>
                <table class="table">
                    <tr>
                        <th>Order</th>
                        <th>Product</th>
                        <th>Status</th>
                    </tr>
                    <tr>
                        <td>#001</td>
                        <td>Kanga</td>
                        <td><span class="badge bg-success">Delivered</span></td>
                    </tr>
                    <tr>
                        <td>#003</td>
                        <td>Necklace</td>
                        <td><span class="badge bg-warning">Pending</span></td>
                    </tr>
                </table>
            </div>
        </div>

        <!-- Top Products -->
        <div class="col-md-3">
            <div class="table-box">
                <h6>Top Products</h6>
                <ul class="list-group">
                    <li class="list-group-item">Laptop - 5 Soldout</li>
                    <li class="list-group-item">kanga - 12 -soldout </li>
                    <li class="list-group-item">Bags - 29 soldout</li>
                </ul>
            </div>
        </div>

        <!-- Earnings -->
        <div class="col-md-3">
            <div class="table-box">
                <h6>Earnings</h6>
                <p>Total Sales: <b>TZS 980,000</b></p>
                <p>Fees: <b>TZS 49,000</b></p>
                <p class="text-success">Your Earnings: <b>TZS 931,000</b></p>
            </div>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
</html>