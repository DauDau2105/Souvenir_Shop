
<?php
// Display PHP errors for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
// Ensure no whitespace or output before this block!
session_start();

include 'config/database.php';
if (!isset($conn) || !($conn instanceof PDO)) {
    echo '<div style="color:red;padding:20px;">Cannot connect to the database. Please check the file again.
 <b>config/database.php</b> or database information.</div>';
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = $_POST['email'];
  $password = $_POST['password'];
  if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $login_error = "Invalid email format.";
  } else {
    try {
      $stmt = $conn->prepare("SELECT id, name, email, password, role FROM users WHERE email = :email");
      $stmt->bindParam(':email', $email);
      $stmt->execute();
      $user = $stmt->fetch(PDO::FETCH_ASSOC);
      if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['role'] = $user['role'];
        if ($user['role'] === 'admin') {
          header("Location: admin/index.php");
          exit();
        } else {
          header("Location: index.php?login=1");
          exit();
        }
      } else {
        $login_error = "Invalid email or password.";
      }
    } catch(PDOException $e) {
      $login_error = "Connection failed: " . $e->getMessage();
    }
    $conn = null;
  }
}


if (isset($_SESSION['user_id']) && isset($_SESSION['role'])) {
    if ($_SESSION['role'] === 'admin' && $_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Location: admin/index.php');
        exit();
    } elseif ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Location: index.php');
        exit();
    }
}

if (!isset($_SESSION['user_id'])) {
    include 'header.php';
    ?>
    <div class="page-content">
      <div class="py-4 border-bottom">
        <div class="container">
          <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
              <li class="breadcrumb-item"><a href="javascript:;">Home</a></li>
              <li class="breadcrumb-item"><a href="javascript:;">Authentication</a></li>
              <li class="breadcrumb-item active" aria-current="page">Login</li>
            </ol>
          </nav>
        </div>
      </div>
      <section class="section-padding">
        <div class="container">
          <div class="row">
            <div class="col-12 col-lg-6 col-xl-5 col-xxl-5 mx-auto">
              <div class="card rounded-0">
                <div class="card-body p-4">
                  <h4 class="mb-0 fw-bold text-center">Login</h4>
                  <hr>
                  <?php if (isset($login_error)) { echo '<div class="alert alert-danger">' . $login_error . '</div>'; } ?>
                  <form method="post" action="authentication-login.php">
                    <div class="row g-4">
                      <div class="col-12">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control rounded-0" id="email" name="email" required>
                      </div>
                      <div class="col-12">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control rounded-0" id="password" name="password" required>
                      </div>
                      <div class="col-12">
                        <a href="javascript:;" class="text-content btn bg-light rounded-0 w-100">
                          <i class="bi bi-lock me-2"></i>Forgot Password
                        </a>
                      </div>
                      <div class="col-12">
                        <hr class="my-0">
                      </div>
                      <div class="col-12">
                        <button type="submit" class="btn btn-dark rounded-0 btn-ecomm w-100">Login</button>
                      </div>
                      <div class="col-12 text-center">
                        <p class="mb-0 rounded-0 w-100">Don't have an account? <a href="authentication-register.php" class="text-danger">Sign Up</a></p>
                      </div>
                    </div>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
    </div>
    <?php 
    include 'footer.php'; 
}

