<?php 
session_start();
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php">Local Tour Planner</a>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">

        <?php if (!isset($_SESSION['name'])): ?>
          <li class="nav-item">
            <a class="nav-link" href="register.php">Register</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="login.php">Login</a>
          </li>
        <?php else: ?>
          <li class="nav-item">
            <span class="nav-link text-light">
              👋 Welcome, <strong><?php echo htmlspecialchars($_SESSION['name']); ?></strong>
            </span>
          </li>
          <li class="nav-item">
            <a class="nav-link text-warning fw-bold" href="logout.php">Logout</a>
          </li>
        <?php endif; ?>

      </ul>
    </div>
  </div>
</nav>
