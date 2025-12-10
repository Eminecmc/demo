 
<?php
session_start();
?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"/>
 <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
  <div class="container">

    <!-- Brand -->
    <a class="navbar-brand fw-bold" href="#">
      <img src="https://cdn-icons-png.flaticon.com/512/1828/1828673.png" 
           width="28" class="me-2">
      Udemy/Uber
    </a>

    <!-- Mobile Menu -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Menu -->
    <div class="collapse navbar-collapse" id="navbarNav">

      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">

        <li class="nav-item">
          <a class="nav-link active" href="/public/dashboard.php">Eğitimlerim</a>
        </li>


        <li class="nav-item">
          <a class="nav-link" href="/public/index.php">Kurs Listesi</a>
        </li>

        <?php if (trim($_SESSION['user']['role']) === 'instructor'): ?>
<li class="nav-item dropdown">
    <a class="nav-link position-relative" href="#" id="notifDropdown" role="button" data-bs-toggle="dropdown">
        🔔
        <span class="badge bg-danger position-absolute top-0 start-100 translate-middle" id="notifCount" ></span>
    </a>
     <ul class="dropdown-menu dropdown-menu-end p-0" id="notifMenu" style="width:300px;">
        <div id="notifList"></div>
    </ul>
</li>


<!-- <li class="nav-item dropdown me-3">
    <a class="nav-link position-relative" href="#" id="notifDropdown" role="button" data-bs-toggle="dropdown">
        <i class="bi bi-bell fs-4"></i>
        <span id="notifCount" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger d-none">
            0
        </span>
    </a>

    <ul class="dropdown-menu dropdown-menu-end p-0" id="notifMenu" style="width:300px;">
        <li class="dropdown-header bg-dark text-light">Bildirimler</li>
        <div id="notifList"></div>
    </ul>
</li> -->




<?php endif; ?>

        <li class="nav-item">
          <button id="logout" class="btn btn-outline-danger ms-3">
            <div id="userInfo"></div> - Logout
          </button>
        </li>

      </ul>
    </div>

  </div>
</nav>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>