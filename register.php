<?php
$heading = 'Register Page';
include 'header.php';
include 'navbar.php';
include 'db.php';


$error = "";

if (isset($_POST['register'])) {
    $fullname  = $_POST['fullname'];
    $email     = $_POST['email'];
    $password  = $_POST['password'];
    $phone     = $_POST['phone'];
    $city      = $_POST['city'];
    $tourType  = $_POST['tour_type'];
    $travelers = $_POST['travelers'];

    // Save directly (no PHP validation here, only JS handles it)
    $sql = "INSERT INTO users (fullname, email, password, phone, city, tour_type, travelers) 
            VALUES ('$fullname', '$email', '$password', '$phone', '$city', '$tourType', '$travelers')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Registration successful!'); window.location='login.php';</script>";
        exit();
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}
?>

<style>
  body { background: #f8f9fa; }
  .register-card {
    max-width: 550px;
    margin: 50px auto;
    padding: 30px;
    border-radius: 15px;
    background: #fff;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
  }
  .error-msg {
    color: red;
    font-size: 0.9rem;
    display: none;
  }
</style>
</head>
<body>
  <div class="container">
    <div class="register-card">
      <h3 class="text-center mb-4">Create Account for Local Tours</h3>

      <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
      <?php endif; ?>

      <form id="registerForm" method="POST">
        <div class="mb-3">
          <label class="form-label">Full Name</label>
          <input type="text" class="form-control" name="fullname" required>
          <div class="error-msg">Full name is required</div>
        </div>

        <div class="mb-3">
          <label class="form-label">Email Address</label>
          <input type="email" class="form-control" name="email" required>
          <div class="error-msg">Please enter a valid email</div>
        </div>

        <div class="mb-3">
          <label class="form-label">Password</label>
          <input type="password" class="form-control" name="password" required>
          <div class="error-msg">Password must be at least 6 characters</div>
        </div>

        <div class="mb-3">
          <label class="form-label">Phone Number</label>
          <input type="text" class="form-control" name="phone" required>
          <div class="error-msg">Phone number must be exactly 11 digits</div>
        </div>

        <div class="mb-3">
          <label class="form-label">City / Address</label>
          <input type="text" class="form-control" name="city" required>
          <div class="error-msg">City is required</div>
        </div>

        <div class="mb-3">
          <label class="form-label">Preferred Tour Type</label>
          <select class="form-select" name="tour_type" required>
            <option value="">-- Select Tour Type --</option>
            <option value="Adventure">Adventure</option>
            <option value="Historical">Historical</option>
            <option value="Cultural">Cultural</option>
            <option value="Relaxation">Relaxation</option>
          </select>
          <div class="error-msg">Please select a tour type</div>
        </div>

        <div class="mb-3">
          <label class="form-label">Number of Travelers</label>
          <input type="number" class="form-control" name="travelers" min="1" required>
          <div class="error-msg">Enter number of travelers</div>
        </div>

        <button type="submit" name="register" class="btn btn-primary w-100">Register</button>
      </form>
    </div>
  </div>

  <script>
    document.getElementById("registerForm").addEventListener("submit", function(e) {
      let valid = true;

      // Full name
      const fullname = this.fullname.value.trim();
      if (fullname === "") {
        showError(this.fullname, "Full name is required");
        valid = false;
      } else {
        hideError(this.fullname);
      }

      // Email
      const email = this.email.value.trim();
      const emailPattern = /^[^ ]+@[^ ]+\.[a-z]{2,3}$/;
      if (!email.match(emailPattern)) {
        showError(this.email, "Please enter a valid email");
        valid = false;
      } else {
        hideError(this.email);
      }

      // Password
      const password = this.password.value;
      if (password.length < 6) {
        showError(this.password, "Password must be at least 6 characters");
        valid = false;
      } else {
        hideError(this.password);
      }

      // Phone
      const phone = this.phone.value.trim();
      const phonePattern = /^[0-9]{11}$/;
      if (!phone.match(phonePattern)) {
        showError(this.phone, "Phone number must be exactly 11 digits");
        valid = false;
      } else {
        hideError(this.phone);
      }

      // City
      if (this.city.value.trim() === "") {
        showError(this.city, "City is required");
        valid = false;
      } else {
        hideError(this.city);
      }

      // Tour type
      if (this.tour_type.value === "") {
        showError(this.tour_type, "Please select a tour type");
        valid = false;
      } else {
        hideError(this.tour_type);
      }

      // Travelers
      if (this.travelers.value < 1 || this.travelers.value === "") {
        showError(this.travelers, "Enter number of travelers");
        valid = false;
      } else {
        hideError(this.travelers);
      }

      if (!valid) {
        e.preventDefault();
      }
    });

    function showError(input, message) {
      const errorDiv = input.parentElement.querySelector(".error-msg");
      errorDiv.innerText = message;
      errorDiv.style.display = "block";
      input.classList.add("is-invalid");
    }

    function hideError(input) {
      const errorDiv = input.parentElement.querySelector(".error-msg");
      errorDiv.style.display = "none";
      input.classList.remove("is-invalid");
    }
  </script>
</body>
</html>

<?php include 'footer.php'; ?>