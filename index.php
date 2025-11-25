<?php
include 'header.php';
include 'navbar.php';

// Login check
$isLoggedIn = isset($_SESSION['name']); 
?>

<style>
  body {
    background-color: #f8f9fa;
  }
  .tour-card {
    border-radius: 15px;
    box-shadow: 0px 4px 8px rgba(0,0,0,0.1);
    transition: transform 0.2s ease-in-out;
  }
  .tour-card:hover {
    transform: translateY(-5px);
  }
  .btn-book {
    border-radius: 25px;
    font-weight: bold;
  }
</style>
</head>
<body>
  <div class="container py-5">
    <h1 class="text-center mb-4">Local Tours</h1>
    <div class="row g-4">

      <!-- Tour 1 -->
      <div class="col-md-4">
        <div class="card tour-card p-3">
          <h4>Lahore Fort Tour</h4>
          <p>Explore the historic Lahore Fort with guided tours and cultural insights.</p>
          <p><strong>Price:</strong> 1000</p>
          <a href="<?php echo $isLoggedIn ? '#' : 'login.php'; ?>" 
             class="btn btn-primary btn-book" 
             onclick="return handleBooking()">Book Now</a>
        </div>
      </div>

      <!-- Tour 2 -->
      <div class="col-md-4">
        <div class="card tour-card p-3">
          <h4>Hunza Valley Adventure</h4>
          <p>Discover the breathtaking landscapes of Hunza with adventure activities.</p>
          <p><strong>Price:</strong> 1500</p>
          <a href="<?php echo $isLoggedIn ? '#' : 'login.php'; ?>" 
             class="btn btn-primary btn-book" 
             onclick="return handleBooking()">Book Now</a>
        </div>
      </div>

      <!-- Tour 3 -->
      <div class="col-md-4">
        <div class="card tour-card p-3">
          <h4>Karachi City Tour</h4>
          <p>Experience Karachi’s culture, food, and attractions with a local guide.</p>
          <p><strong>Price:</strong> 2000</p>
          <a href="<?php echo $isLoggedIn ? '#' : 'login.php'; ?>" 
             class="btn btn-primary btn-book" 
             onclick="return handleBooking()">Book Now</a>
        </div>
      </div>

    </div>
  </div>

  <script>
    // JavaScript function for booking
    function handleBooking() {
      <?php if ($isLoggedIn): ?>
        alert("🎉 You have successfully booked your tour!");
        return false; // stop redirect
      <?php else: ?>
        return true; // go to login.php
      <?php endif; ?>
    }
  </script>

</body>
</html>

<div style="margin-top: 200px;"></div>    
<?php include 'footer.php'; ?>
