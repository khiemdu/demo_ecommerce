<?php include 'header.php'; ?>
<?php
include 'config/database.php';
session_start();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    if (!$email || !$password) {
        $error = 'Please enter complete information.';
    } else {
        $stmt = $conn->prepare('SELECT * FROM users WHERE email = :email');
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($user && password_verify($password, $user['password'])) {
            // Đăng nhập thành công
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_role'] = $user['role'];
            if ($user['role'] === 'admin') {
                header('Location: admin.php');
            } else {
                header('Location: index.php');
            }
            exit;
        } else {
            $error = 'Incorrect email or password!';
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
          <li class="breadcrumb-item active" aria-current="page"><i class="bi bi-box-arrow-in-right me-1" style="color:#357a38"></i>Login</li>
        </ol>
      </nav>
    </div>
  </div>
  <!--end breadcrumb-->


  <!--start product details-->
  <section class="section-padding">
    <div class="container">

      <div class="row">
        <div class="col-12 col-lg-6 col-xl-5 col-xxl-4 mx-auto">
          <div class="card rounded-4 shadow-sm border-0" style="background:linear-gradient(90deg,#e8f5e9 0%,#f1f8e9 100%);">
            <div class="card-body p-4">
              <div class="text-center mb-3">
                <img src="assets/images/icons/bonsai.png" alt="Bonsai" style="width:70px;height:70px;object-fit:contain;filter: drop-shadow(0 2px 6px #357a3840);">
              </div>
              <h4 class="mb-0 fw-bold text-center d-flex align-items-center justify-content-center gap-2" style="color:#357a38;text-shadow:0 1px 0 #fff">
                <i class="bi bi-flower1"></i> Bonsai Garden Login
                <span class="badge rounded-pill ms-2" style="background:#357a38;color:#fff;font-size:1rem;"><i class="bi bi-tree me-1"></i>Welcome</span>
              </h4>
              <hr style="border-color:#357a38;">
              <?php if ($error): ?>
                <div class="alert alert-danger d-flex align-items-center gap-2 rounded-3" style="background:#ffcdd2;color:#b71c1c;">
                  <i class="bi bi-exclamation-triangle-fill"></i> <?= $error ?>
                </div>
              <?php endif; ?>
              <form method="post">
                <div class="row g-4">
                  <div class="col-12">
                    <label for="exampleEmail" class="form-label"><i class="bi bi-envelope me-2" style="color:#357a38"></i>Login Email</label>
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
                    <a href="javascript:;" class="text-content btn bg-light rounded-3 w-100 d-flex align-items-center justify-content-center gap-2 shadow-sm">
                      <i class="bi bi-tree" style="color:#357a38"></i> Forgot password?
                    </a>
                  </div>
                  <div class="col-12">
                    <hr class="my-0" style="border-color:#357a38;">
                  </div>
                  <div class="col-12">
                    <button type="submit" class="btn rounded-3 btn-success btn-ecomm w-100 d-flex align-items-center justify-content-center gap-2 shadow" style="background:#357a38;color:#fff;">
                      <i class="bi bi-box-arrow-in-right"></i> Login
                    </button>
                  </div>
                  <div class="col-12 text-center">
                    <p class="mb-0 rounded-3 w-100 d-flex align-items-center justify-content-center gap-2">
                      <i class="bi bi-person-plus-fill" style="color:#357a38"></i> Don't have an account?
                      <a href="authentication-register.php" style="color:#357a38;font-weight:bold"><i class="bi bi-flower1"></i> Register Bonsai</a>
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