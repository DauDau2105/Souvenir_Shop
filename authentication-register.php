<?php
session_start();

$register_success = false;
$register_error = '';

if (isset($_SESSION['register_success'])) {
    $register_success = true;
    unset($_SESSION['register_success']);
}

if (isset($_SESSION['register_error'])) {
    $register_error = $_SESSION['register_error'];
    unset($_SESSION['register_error']);
}

$old_name = isset($_SESSION['old_name']) ? $_SESSION['old_name'] : '';
$old_email = isset($_SESSION['old_email']) ? $_SESSION['old_email'] : '';
$old_phone = isset($_SESSION['old_phone']) ? $_SESSION['old_phone'] : '';

unset($_SESSION['old_name']);
unset($_SESSION['old_email']);
unset($_SESSION['old_phone']);
?>
<?php include 'header.php'; ?>
<div class="page-content">
  <div class="py-4 border-bottom">
    <div class="container">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
          <li class="breadcrumb-item"><a href="javascript:;">Home</a></li>
          <li class="breadcrumb-item"><a href="javascript:;">Authentication</a></li>
          <li class="breadcrumb-item active" aria-current="page">Register</li>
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
              <h4 class="mb-0 fw-bold text-center">Register an Account</h4>
              <hr>
              <?php if ($register_success): ?>
                <div class="alert alert-success">Registration successful! <a href="authentication-login.php">Login</a></div>
              <?php elseif ($register_error): ?>
                <div class="alert alert-danger"><?php echo $register_error; ?></div>
              <?php endif; ?>
              <form method="post" action="register-process.php">
                <div class="row g-4">
                  <div class="col-12">
                    <label for="name" class="form-label">Full Name</label>
                    <input type="text" class="form-control rounded-0" id="name" name="name" required value="<?php echo htmlspecialchars($old_name); ?>" oninvalid="this.setCustomValidity('Please enter your full name')" oninput="this.setCustomValidity('')">
                  </div>
                  <div class="col-12">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control rounded-0" id="email" name="email" required value="<?php echo htmlspecialchars($old_email); ?>" oninvalid="this.setCustomValidity('Please enter a valid email address')" oninput="this.setCustomValidity('')">
                  </div>
                  <div class="col-12">
                    <label for="phone" class="form-label">Phone Number</label>
                    <input type="text" class="form-control rounded-0" id="phone" name="phone" required value="<?php echo htmlspecialchars($old_phone); ?>" oninvalid="this.setCustomValidity('Please enter your phone number')" oninput="this.setCustomValidity('')">
                  </div>
                  <div class="col-12">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-group">
                      <input type="password" class="form-control rounded-0" id="password" name="password" required autocomplete="off" oninvalid="this.setCustomValidity('Please enter your password')" oninput="this.setCustomValidity('')">
                      <button class="btn btn-outline-secondary rounded-0" type="button" id="togglePasswordBtn">
                        <i class="bi bi-eye-slash" id="togglePasswordIcon"></i>
                      </button>
                      <button class="btn btn-outline-secondary dropdown-toggle rounded-0" type="button" data-bs-toggle="dropdown" aria-expanded="false" id="passwordSuggestBtn">
                        <i class="bi bi-key"></i>
                      </button>
                      <ul class="dropdown-menu dropdown-menu-end rounded-0 p-2 shadow-sm" style="width: 280px; z-index: 1050;">
                        <li><a class="dropdown-item py-2" href="javascript:;" onclick="chooseCustomPassword()">
                           <i class="bi bi-keyboard me-2"></i>Type my own password
                        </a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item py-2" href="javascript:;" onclick="generateStrongPassword()">
                           <i class="bi bi-shield-lock me-2"></i>Use strong password
                           <div id="strongPasswordPreview" class="text-muted small mt-1" style="word-break: break-all;"></div>
                        </a></li>
                      </ul>
                    </div>
                    <!-- Password Strength Indicator -->
                    <div class="progress mt-2 rounded-0" style="height: 5px; display: none;" id="passwordStrengthContainer">
                      <div class="progress-bar" role="progressbar" id="passwordStrengthBar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    <small id="passwordStrengthText" class="text-muted" style="display: none;">Strength: <strong id="passwordStrengthValue">0</strong>/100</small>
                    
                    <!-- Password Entropy Indicator -->
                    <div class="progress mt-2 rounded-0" style="height: 5px; display: none;" id="passwordEntropyContainer">
                      <div class="progress-bar bg-info" role="progressbar" id="passwordEntropyBar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    <small id="passwordEntropyText" class="text-muted" style="display: none;">Entropy Score: <strong id="passwordEntropyValue">0</strong></small>

                    <!-- AI Score Indicator -->
                    <div class="progress mt-2 rounded-0" style="height: 5px; display: none;" id="passwordAIContainer">
                      <div class="progress-bar bg-purple" role="progressbar" id="passwordAIBar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    <small id="passwordAIText" class="text-muted" style="display: none;">AI Score: <strong id="passwordAIValue">0</strong>/100</small>
                  </div>
                  <div class="col-12">
                    <button type="submit" class="btn btn-dark rounded-0 btn-ecomm w-100">REGISTER</button>
                  </div>
                  <div class="col-12 text-center">
                    <p class="mb-0 rounded-0 w-100">Already have an account? <a href="authentication-login.php" class="text-danger">Login</a></p>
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
<?php include 'footer.php'; ?>
<script src="assets/js/password-strength.js?v=<?php echo time(); ?>"></script>
