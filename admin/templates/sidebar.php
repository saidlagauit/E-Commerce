<div class="d-flex" style="min-height: 100vh;">
  <div class="d-flex flex-column flex-shrink-0 p-3 bg-dark text-white" style="width: 260px;">
    <a href="./dashboard.php" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none">
      <img src="<?php echo $img ?>logo.png" alt="" width="32" height="32" class="rounded-circle me-2">
      <span class="fs-4">Admin Panel</span>
    </a>
    <hr>
    <ul class="nav nav-pills flex-column mb-auto">
      <li class="nav-item">
        <a href="dashboard.php" class="nav-link text-white <?php echo $pageTitle == 'Dashboard' ? 'active' : ''; ?>" aria-current="page">
          <i class="fa-solid fa-gauge me-2" style="width: 20px;"></i>
          Dashboard
        </a>
      </li>
      <li>
        <a href="edit-customers.php" class="nav-link text-white <?php echo $pageTitle == 'Customers' ? 'active' : ''; ?>">
          <i class="fa-solid fa-users me-2" style="width: 20px;"></i>
          Customers
        </a>
      </li>
      <li>
        <a href="edit-orders.php" class="nav-link text-white <?php echo $pageTitle == 'Orders' ? 'active' : ''; ?>">
          <i class="fa-solid fa-box-open me-2" style="width: 20px;"></i>
          Orders
        </a>
      </li>
      <li>
        <a href="edit-products.php" class="nav-link text-white <?php echo $pageTitle == 'Products' ? 'active' : ''; ?>">
          <i class="fa-brands fa-product-hunt me-2" style="width: 20px;"></i>
          Products
        </a>
      </li>
      <li>
        <a href="#" class="nav-link text-white">
          <i class="fa-solid fa-address-book me-2" style="width: 20px;"></i>
          Contacts
        </a>
      </li>
      <li>
        <a href="#" class="nav-link text-white">
          <i class="fa-solid fa-user-gear me-2" style="width: 20px;"></i>
          Users
        </a>
      </li>
    </ul>
    <hr>
    <div class="dropdown">
      <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" id="dropdownUser1" data-bs-toggle="dropdown" aria-expanded="false">
        <img src="<?php echo $img ?>logo.png" alt="" width="32" height="32" class="rounded-circle me-2">
        <strong><?php echo $_SESSION['username'] ?></strong>
      </a>
      <ul class="dropdown-menu dropdown-menu-dark text-small shadow" aria-labelledby="dropdownUser1">
        <li><a class="dropdown-item" href="./edit-profile.php">Profile</a></li>
        <li><a class="dropdown-item" href="../" target="_blank">Visit Store</a></li>
        <li><hr class="dropdown-divider"></li>
        <li><a class="dropdown-item" href="./logout.php">Sign out</a></li>
      </ul>
    </div>
  </div>
  <div class="flex-grow-1 bg-light">
