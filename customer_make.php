<!DOCTYPE html>
<html lang="en">
    <title>Orders</title>

    <style>
    body {
        background: #f5f6fa;
    }


    
    .blue { background: #0d6efd; }
    .green { background: #198754; }
    .orange { background: #fd7e14; }
    .purple { background: #6f42c1; }
    .red { background: #dc3545; }
    .yellow{background: #E3C800}
    .card-box{
    color: black;
    border-radius: 10px;
    padding: 15px;
    transition: 0.3s;
    cursor: pointer;
    }   

    .order-card {
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.06);
        padding: 12px;
        margin-bottom: 10px;
    }

    .card-box:hover{
    transform:translateY(-3px);
    box=shadow:0 6px 18px rgba(0,0,0,0.15)!important;
}


    /* Image */
    .img-fluid {
        width: 80px;
        height: 60px;
        object-fit: cover;
        border-radius: 8px;
    }

    /* Status */
    .status {
        font-size: 12px;
        padding: 4px 10px;
        border-radius: 20px;
    }

    .shipped {
        background: #d1e7dd;
        color: #0f5132;
    }

    .pending {
        background: #fff3cd;
        color: #856404;
    }

    .delivered {
        background: #d4edda;
        color: #155724;
    }

    .cancelled {
        background: #f8d7da;
        color: #842029;
    }

    /* Header labels */
    .labels {
        font-size: 12px;
        font-weight: 600;
        color: #6c757d;
        text-transform: uppercase;
        margin-bottom: 6px;
    }

    /* Progress */
    .progress {
        height: 6px;
    }

    /* Mobile spacing */
    @media(max-width:768px) {
        .labels {
            display: none;
            /* hide labels on mobile for clean UI */
        }

        .order-card .row>div {
            margin-bottom: 8px;
        }
    }
    </style>



<?php include('sidebars/customer.php'); ?>


    <div class="container py-3 pt-5">

        <div class="p-4 pt-5">
            <div class="row g-3 mb-4">
                <div class="col-md-2">
                    <div class="card-box yellow text-center p-3 shadow-sm border-0 summary-card">
                        <h6>Total Orders</h6>
                        <h4>12</h4>
                    </div>
                </div>

                <div class="col-md-2">
                    <div class="card-box orange text-center p-3 shadow-sm border-0 summary-card">
                        <h6>Pending</h6>
                        <h4 class="text-black">3</h4>
                    </div>
                </div>

                <div class="col-md-2">
                    <div class="card-box green text-center p-3 shadow-sm border-0 summary-card">
                        <h6>Shipped</h6>
                        <h4 class="text-black">2</h4>
                    </div>
                </div>

                <div class="col-md-2">
                    <div class="card-box blue text-center p-3 shadow-sm border-0 summary-card">
                        <h6>Delivered</h6>
                        <h4 class="text-black">5</h4>
                    </div>
                </div>

                <div class="col-md-2">
                    <div class="card-box red text-center p-3 shadow-sm border-0 summary-card">
                        <h6>Cancelled</h6>
                        <h4 class="text-black">2</h4>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="card-box purple text-center p-3 shadow-sm border-0 summary-card">
                        <h6>Return</h6>
                        <h4 class="text-black">2</h4>
                    </div>
                </div>

                <h5 class="mb-3 pt-5">My Orders</h5>

                <!-- LABEL ROW -->
                <div class="card order-card mb-0">
                    <div class="row text-center text-md-start labels">
                        <div class="col-md-1">Image</div>
                        <div class="col-md-2">Product Name</div>
                        <div class="col-md-1">Price</div>
                        <div class="col-md-2">Status</div>
                        <div class="col-md-2">Order Date</div>
                        <div class="col-md-2">Progress</div>
                        <div class="col-md-2">Actions</div>
                    </div>
                </div>


                <!-- ORDER CARD -->
                <div class="card order-card mt-0">

                    <div class="row align-items-center text-center text-md-start">

                        <!-- IMAGE -->
                        <div class="col-3 col-md-1">
                            <img src="images/whitenike.jpg" class="img-fluid" >
                        </div>

                        <!-- PRODUCT -->
                        <div class="col-9 col-md-2">
                            <i class="bi bi-box-seam"></i> Nike Air Shoes<br>
                            <small class="text-muted">Qty: 2</small>
                        </div>

                        <!-- PRICE -->
                        <div class="col-4 col-md-1">
                            <strong>Tzs12000</strong>
                        </div>

                        <!-- STATUS -->
                        <div class="col-4 col-md-2">
                            <span class="status shipped">
                                <i class="bi bi-truck"></i> Shipped
                            </span>
                        </div>

                        <!-- ORDER DATE -->
                        <div class="col-4 col-md-2">
                            <i class="bi bi-calendar"></i> <small>12 Apr 2026</small>
                        </div>

                        <!-- PROGRESS -->
                        <div class="col-md-2 d-none d-md-block">
                            <div class="progress">
                                <div class="progress-bar" style="width:70%"></div>
                            </div>
                        </div>

                        <!-- ACTIONS -->
                        <div class="col-12 col-md-2 text-md-end mt-2 mt-md-0">

                            <button class="btn btn-sm btn-primary" title="Track Order">
                                Track
                            </button>

                            <button class="btn btn-sm btn-outline-secondary" title="View Details">
                                View
                            </button>

                            <button class="btn btn-sm btn-outline-danger" title="Cancel Order">
                                Cancel
                            </button>

                        </div>

                    </div>

                </div>


                <!-- PAGINATION -->
                <nav class="mt-3">
                    <ul class="pagination justify-content-center">

                        <li class="page-item disabled">
                            <a class="page-link">Prev</a>
                        </li>

                        <li class="page-item active">
                            <a class="page-link">1</a>
                        </li>

                        <li class="page-item">
                            <a class="page-link">2</a>
                        </li>

                        <li class="page-item">
                            <a class="page-link">Next</a>
                        </li>

                    </ul>
                </nav>

            </div>

            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>