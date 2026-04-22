<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
  <title>Seller Dashboard</title>
  <style>
    body {
      overflow-x: hidden;
      background: #f5f6fa;
    }

    #dashboardSidebar {
      width: 260px;
      height: 100vh;
      position: fixed;
      top: 0;
      left: 0;
      background: #2f3e4d;
      box-shadow: 2px 0 10px rgba(0,0,0,0.5);
    }

    .sidebar-header {
      padding: 20px;
      border-bottom: 1px solid #333;
      text-align: center;
    }

    #dashboardSidebar .nav-link {
      color: #bbb;
      border-radius: 10px;
      margin-bottom: 8px;
      padding: 12px 15px;
      transition: 0.3s;
      display: flex;
      align-items: center;
    }

    #dashboardSidebar .nav-link i {
      margin-right: 10px;
    }

    #dashboardSidebar .nav-link:hover {
      background: rgba(220, 38, 38, 0.15);
      color: #fff;
      transform: translateX(5px);
    }

    #dashboardSidebar .nav-link.active {
      background: var(--sidebar-accent);
      color: #fff;
    }

    .dashboard-content {
      margin-left: 260px;
    }

    .topbar {
      position: fixed;
      top: 0;
      z-index: 1000;
      width: 90%;
    }

    .search-box {
      max-width: 300px;
    }

    .profile-box {
      cursor: pointer;
    }

    @media (max-width: 991.98px) {
      #dashboardSidebar {
        position: relative;
        height: auto;
        width: 100%;
      }
    }
  
  </style>
</head>
<body>

<div id="dashboardSidebar" class="text-white">
  <div class="sidebar-header">
    <img src="images/logo.png" alt="logo" width="100" height="100" class="rounded float-left ">
  </div>
  <ul class="nav flex-column p-3">

    <li class="nav-item">
      <a class="nav-link active" href="customer_dashboard.php"><i class="bi bi-speedometer2"></i>Dashboard</a>
    </li>

    <li class="nav-item">
      <a class="nav-link" href="customer_make.php"><i class="bi bi-box-seam"></i>My Orders</a>
    </li>

    <li class="nav-item">
      <a class="nav-link" href="wishinglist.php"><i class="bi bi-heart-fill">Wishinglist</i></a>
    </li>
    <li class="nav-item">
      <a class="nav-link" href="cart.php"><i class="bi bi-cart3"></i>Cart</a>
    </li>
    <li class="nav-item">
      <a class="nav-link" href="Message.php"><i class="bi bi-envelope"></i>Message</a>
    </li>
    <li class="nav-item">
      <a class="nav-link" href="notification.php"><i class="bi bi-bell-fill"></i>Notification</a>
    </li>
    <li class="nav-item">
      <a class="nav-link" href="customer_profile_management.php"><i class="bi bi-people"></i>Profile Management</a>
    </li>
    <li class="nav-item">
      <a class="nav-link text-danger" href="login.php"><i class="bi bi-box-arrow-right"></i>Logout</a>
    </li>
  
  </ul>
</div>

<div class="dashboard-content">
  <header class="topbar bg-white border-bottom px-3 py-2">
    <div class="row g-2 align-items-center w-100 m-0">

      <div class="col-12 col-lg-4 d-flex align-items-center gap-2">
        <button id="sidebarToggle" class="btn btn-outline-secondary btn-sm" type="button">
          <i class="bi bi-list"></i>
        </button>
        <h5 id="topbarTitle" class="mb-0 fw-bold fs-5">Customer Dashboard</h5>
      </div>

      <div class="col-12 col-lg-8">
        <div class="d-flex align-items-center justify-content-lg-end gap-2 flex-wrap flex-lg-nowrap">

          <div class="input-group search-box">
            <form class="form-inline my-2 me-2 my-lg-0 d-flex">
              <button class="btn btn-outline-primary my-2 my-sm-0" type="submit">Search</button>
              <input class="form-control mr-sm-2" type="search" placeholder="Search product , Categories , users ..." aria-label="Search">
            </form>
          </div>

          <button class="btn btn-outline-primary border me-2 position-relative">
            <i class="bi bi-bell"></i>
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">3</span>
          </button>

          <button class="btn btn-outline-primary border me-2 position-relative">
            <i class="bi bi-chat-dots"></i>
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">2</span>
          </button>

          <div class="d-flex align-items-center gap-2  me-5 border rounded px-2 py-1 bg-white profile-box">
            <img id="topbarAvatar" src="../images/card2.jpg" class="rounded-circle " width="30" height="30">
            <div class="small">
              <div id="topbarUser" class="fw-semibold">User</div>
              <div id="topbarUserRole" class="text-muted">Customer</div>
            </div>
          </div>

        </div>
      </div>
    </div>
  </header>
</div>

</body>
</html>