<?php
$heading='Login Page';
include'header.php';
include'navbar.php';
include'db.php';
?>

<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-lg-6 col-md-8">
      <div class="card shadow-sm border-0">
        <div class="card-header bg-primary text-white py-3">
          <h2 class="text-center mb-0">Login to Your Account</h2>
        </div>
        <div class="card-body p-4">
          <form method="post">
            <!-- Email Field -->
            <div class="mb-3">
              <label for="email" class="form-label">Email Address</label>
              <div class="input-group">
                <input type="email" class="form-control" id="email" placeholder="your@email.com" name="email" required>
              </div>
            </div>

            <!-- Password Field -->
            <div class="mb-4">
              <label for="password" class="form-label">Password</label>
              <div class="input-group">
                <input type="password" class="form-control" id="password" placeholder="Enter password" name="password" required>
              </div>
            </div>

            <!-- Login Button -->
            <div class="d-grid mb-3">
              <input type="submit" name="login" class="btn btn-primary btn-lg" value="Login">
            </div>

            <!-- Registration Link -->
            <div class="text-center">
              <p class="mb-0">Don't have an account? <a href="register.php" class="text-primary">Register here</a></p>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
<div style="margin-top: 150px;"></div>
<?php 
include 'footer.php';
?>

<?php
if (isset($_POST['login'])) { 
    $email    = $_POST['email'];
    $password = $_POST['password'];
   

        $sql = "SELECT * FROM users WHERE email='$email' AND password='$password'";
    
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $_SESSION['name'] = $row['fullname'];
         echo "<script>alert('Login successful!'); window.location='index.php';</script>";
        exit();
    } else {
        echo "<script>alert('Invalid email or password.'); window.location='login.php';</script>";
        exit();
    }
}
?>