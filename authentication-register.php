<?php include 'header.php'; ?>
<?php
include 'config/database.php';
$success = $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $address = trim($_POST['address'] ?? '');
    $role = 'user';

    // Kiểm tra dữ liệu
    if (!$name || !$email || !$phone || !$password) {
        $error = 'Please enter all required information.';
    } else {
        // Kiểm tra email đã tồn tại chưa
        $stmt = $conn->prepare('SELECT id FROM users WHERE email = :email');
        $stmt->execute(['email' => $email]);
        if ($stmt->fetch()) {
            $error = 'Email already exists!';
        } else {
            // Mã hóa mật khẩu
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare('INSERT INTO users (name, email, phone, password, role, address) VALUES (:name, :email, :phone, :password, :role, :address)');
            $result = $stmt->execute([
                'name' => $name,
                'email' => $email,
                'phone' => $phone,
                'password' => $hashed_password,
                'role' => $role,
                'address' => $address
            ]);
            if ($result) {
                $success = 'Registration successful!';
            } else {
                $error = 'Registration failed. Please try again.';
            }
        }
    }
}
?>

<!--end top header-->


<!--start page content-->
<div class="page-content">


  <!--start breadcrumb-->
  <div class="py-4 border-bottom" style="background: linear-gradient(90deg, #e8f5e9 0%, #c8e6c9 100%);">
    <div class="container">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
          <li class="breadcrumb-item"><a href="index.php"><i class="bi bi-house-door-fill me-1" style="color:#357a38"></i>Home</a></li>
          <li class="breadcrumb-item"><a href="#"><i class="bi bi-shield-lock me-1" style="color:#357a38"></i>Authentication</a></li>
          <li class="breadcrumb-item active" aria-current="page"><i class="bi bi-person-plus-fill me-1" style="color:#357a38"></i>Register</li>
        </ol>
      </nav>
    </div>
  </div>
  <!--end breadcrumb-->


  <!--start product details-->
  <section class="section-padding">
    <div class="container">

      <div class="row">
        <div class="col-12 col-lg-6 col-xl-5 col-xxl-5 mx-auto">
          <div class="card rounded-4 shadow-sm border-0" style="background:linear-gradient(90deg,#e8f5e9 0%,#f1f8e9 100%);">
            <div class="card-body p-4">
              <div class="text-center mb-3">
                <img src="assets/images/icons/bonsai.png" alt="Bonsai" style="width:70px;height:70px;object-fit:contain;filter: drop-shadow(0 2px 6px #357a3840);">
              </div>
              <h4 class="mb-0 fw-bold text-center d-flex align-items-center justify-content-center gap-2" style="color:#357a38;text-shadow:0 1px 0 #fff">
                <i class="bi bi-flower1"></i> Bonsai Garden Registration
                <span class="badge rounded-pill ms-2" style="background:#357a38;color:#fff;font-size:1rem;"><i class="bi bi-tree me-1"></i>Join Us</span>
              </h4>
              <hr style="border-color:#357a38;">
              <?php if ($error): ?>
                <div class="alert alert-danger d-flex align-items-center gap-2 rounded-3" style="background:#ffcdd2;color:#b71c1c;">
                  <i class="bi bi-exclamation-triangle-fill"></i> <?= $error ?>
                </div>
              <?php elseif ($success): ?>
                <div class="alert alert-success d-flex align-items-center gap-2 rounded-3" style="background:#c8e6c9;color:#357a38;">
                  <i class="bi bi-check-circle-fill"></i> <?= $success ?>
                </div>
              <?php endif; ?>

              <form method="post">
                <div class="row g-4">
                  <div class="col-12">
                    <label for="exampleName" class="form-label"><i class="bi bi-person me-2" style="color:#357a38"></i>Name</label>
                    <div class="input-group rounded-3 shadow-sm">
                      <span class="input-group-text bg-white border-end-0 rounded-start-3"><i class="bi bi-person" style="color:#357a38"></i></span>
                      <input type="text" class="form-control border-start-0 rounded-end-3" id="exampleName" name="name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
                    </div>
                  </div>
                  <div class="col-12">
                    <label for="exampleMobile" class="form-label"><i class="bi bi-telephone me-2" style="color:#357a38"></i>Mobile</label>
                    <div class="input-group rounded-3 shadow-sm">
                      <span class="input-group-text bg-white border-end-0 rounded-start-3"><i class="bi bi-telephone" style="color:#357a38"></i></span>
                      <input type="text" class="form-control border-start-0 rounded-end-3" id="exampleMobile" name="phone" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>" required>
                    </div>
                  </div>
                  <div class="col-12">
                    <label for="exampleEmail" class="form-label"><i class="bi bi-envelope me-2" style="color:#357a38"></i>Email ID</label>
                    <div class="input-group rounded-3 shadow-sm">
                      <span class="input-group-text bg-white border-end-0 rounded-start-3"><i class="bi bi-envelope" style="color:#357a38"></i></span>
                      <input type="email" class="form-control border-start-0 rounded-end-3" id="exampleEmail" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                    </div>
                  </div>
                  <div class="col-12">
                    <label for="examplePassword" class="form-label"><i class="bi bi-lock me-2" style="color:#357a38"></i>Password</label>
                    <div class="input-group rounded-3 shadow-sm">
                      <span class="input-group-text bg-white border-end-0 rounded-start-3"><i class="bi bi-lock" style="color:#357a38"></i></span>
                      <input type="password" class="form-control border-start-0 rounded-end-3" id="examplePassword" name="password" required>
                    </div>
                  </div>
                  <div class="col-12">
                    <label for="exampleAddress" class="form-label"><i class="bi bi-geo-alt me-2" style="color:#357a38"></i>Address</label>
                    <div class="input-group rounded-3 shadow-sm">
                      <span class="input-group-text bg-white border-end-0 rounded-start-3"><i class="bi bi-geo-alt" style="color:#357a38"></i></span>
                      <input type="text" class="form-control border-start-0 rounded-end-3" id="exampleAddress" name="address" value="<?= htmlspecialchars($_POST['address'] ?? '') ?>">
                    </div>
                  </div>
                  <div class="col-12">
                    <div class="form-check d-flex align-items-center gap-2">
                      <input class="form-check-input" type="checkbox" value="1" id="flexCheckDefault" required>
                      <label class="form-check-label d-flex align-items-center gap-1" for="flexCheckDefault">
                        <i class="bi bi-file-earmark-check" style="color:#357a38"></i> I agree to Terms and Conditions
                      </label>
                    </div>
                  </div>
                  <div class="col-12">
                    <hr class="my-0" style="border-color:#357a38;">
                  </div>
                  <div class="col-12">
                    <button type="submit" class="btn rounded-3 btn-success btn-ecomm w-100 d-flex align-items-center justify-content-center gap-2 shadow" style="background:#357a38;color:#fff;">
                      <i class="bi bi-person-plus-fill"></i> Sign Up
                    </button>
                  </div>
                  <div class="col-12 text-center">
                    <p class="mb-0 rounded-3 w-100 d-flex align-items-center justify-content-center gap-2">
                      <i class="bi bi-box-arrow-in-right" style="color:#357a38"></i> Already have an account?
                      <a href="authentication-login.php" style="color:#357a38;font-weight:bold"><i class="bi bi-flower1"></i> Sign In</a>
                    </p>
                  </div>
                </div><!---end row-->
              </form>
            </div>
          </div>
        </div>
      </div><!--end row-->

    </div>
  </section>
  <!--start product details-->


</div>
<!--end page content-->

<?php include 'footer.php'; ?>