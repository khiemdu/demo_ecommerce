<?php include 'header.php'; ?>


  <!--start page content-->
  <div class="page-content">

    <!--start breadcrumb-->
    <div class="py-4 border-bottom" style="background: linear-gradient(90deg, #e8f5e9 0%, #c8e6c9 100%);">
      <div class="container">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="index.php"><i class="bi bi-house-door-fill me-1" style="color:#357a38"></i>Home</a></li>
            <li class="breadcrumb-item"><a href="account-profile.php"><i class="bi bi-person-circle me-1" style="color:#357a38"></i>Account</a></li>
            <li class="breadcrumb-item active" aria-current="page"><i class="bi bi-flower1 me-1" style="color:#357a38"></i>Profile</li>
          </ol>
        </nav>
      </div>
    </div>
    <!--end breadcrumb-->

    <!--start product details-->
    <section class="section-padding">
      <div class="container">
        <div class="d-flex align-items-center px-3 py-3 border mb-4 shadow-sm" style="background: linear-gradient(90deg, #e8f5e9 0%, #c8e6c9 100%); border-radius: 18px;">
          <div class="text-start d-flex align-items-center gap-3">
            <img src="assets/images/icons/bonsai.png" alt="Bonsai" style="width:48px;height:48px;object-fit:contain;filter: drop-shadow(0 2px 6px #357a3840);">
            <h4 class="mb-0 h4 fw-bold d-flex align-items-center gap-2" style="color:#357a38;text-shadow:0 1px 0 #fff"><i class="bi bi-flower1"></i> Bonsai Account Profile</h4>
            <span class="badge rounded-pill" style="background:#357a38;color:#fff;font-size:1rem;"><i class="bi bi-tree me-1"></i>Bonsai Member</span>
          </div>
        </div>
        <div class="btn btn-success btn-ecomm d-xl-none position-fixed top-50 start-0 translate-middle-y shadow" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbarFilter" style="background:#357a38;"><span><i class="bi bi-flower1 me-2"></i>Bonsai Account</span></div>
        <div class="row">
          <div class="col-12 col-xl-3 filter-column">
            <nav class="navbar navbar-expand-xl flex-wrap p-0">
              <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasNavbarFilter" aria-labelledby="offcanvasNavbarFilterLabel">
                <div class="offcanvas-header">
                  <h5 class="offcanvas-title mb-0 fw-bold text-uppercase" id="offcanvasNavbarFilterLabel">Account</h5>
                  <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                </div>
                <div class="offcanvas-body account-menu">
                  <div class="list-group w-100 rounded-0">
                    <a href="account-dashboard.html" class="list-group-item"><i class="bi bi-house-door me-2" style="color:#357a38"></i>Dashboard</a>
                    <a href="account-orders.html" class="list-group-item"><i class="bi bi-basket3 me-2" style="color:#357a38"></i>My Orders</a>
                    <a href="account-profile.html" class="list-group-item active"><i class="bi bi-flower1 me-2" style="color:#357a38"></i>Profile</a>
                    <a href="account-edit-profile.html" class="list-group-item"><i class="bi bi-pencil me-2" style="color:#357a38"></i>Edit Profile</a>
                    <a href="account-saved-address.html" class="list-group-item"><i class="bi bi-pin-map me-2" style="color:#357a38"></i>Saved Address</a>
                    <a href="wishlist.html" class="list-group-item"><i class="bi bi-suit-heart me-2" style="color:#357a38"></i>Wishlist</a>
                    <a href="logout.php" class="list-group-item"><i class="bi bi-power me-2" style="color:#357a38"></i>Logout</a>
                  </div>
                </div>
              </div>
            </nav>
          </div>
          <div class="col-12 col-xl-9">
            <div class="card rounded-4 shadow-sm border-0" style="background:linear-gradient(90deg,#e8f5e9 0%,#f1f8e9 100%);">
              <div class="card-body p-lg-5">
                <h5 class="mb-0 fw-bold d-flex align-items-center gap-2" style="color:#357a38"><i class="bi bi-flower1"></i> Profile Details</h5>
                <hr style="border-color:#357a38;">
                <div class="table-responsive">
                  <table class="table table-striped table-borderless" style="background:transparent;">
                    <tbody>
                      <tr>
                        <td><i class="bi bi-person me-2" style="color:#357a38"></i>Full Name</td>
                        <td><span class="fw-bold" style="color:#357a38;">John Doe</span></td>
                      </tr>
                      <tr>
                        <td><i class="bi bi-telephone me-2" style="color:#357a38"></i>Mobile Number</td>
                        <td><span class="fw-bold" style="color:#357a38;">+99-85XXXXXXXX</span></td>
                      </tr>
                      <tr>
                        <td><i class="bi bi-envelope me-2" style="color:#357a38"></i>Email</td>
                        <td><span class="fw-bold" style="color:#357a38;">name@example.com</span></td>
                      </tr>
                      <tr>
                        <td><i class="bi bi-gender-ambiguous me-2" style="color:#357a38"></i>Gender</td>
                        <td><span class="fw-bold" style="color:#357a38;">Male</span></td>
                      </tr>
                      <tr>
                        <td><i class="bi bi-calendar-date me-2" style="color:#357a38"></i>Date of Birth</td>
                        <td><span class="fw-bold" style="color:#357a38;">10/03/1993</span></td>
                      </tr>
                      <tr>
                        <td><i class="bi bi-geo-alt me-2" style="color:#357a38"></i>Location</td>
                        <td><span class="fw-bold" style="color:#357a38;">United Kingdom</span></td>
                      </tr>
                    </tbody>
                  </table>
                </div>
                <div class="">
                  <button type="button" class="btn btn-outline-success btn-ecomm px-5 d-flex align-items-center gap-2" style="border-color:#357a38;color:#357a38;"><i class="bi bi-pencil"></i> Edit</button>
                </div>
              </div>
            </div>
          </div>
        </div><!--end row-->
      </div>
    </section>
    <!--start product details-->


    <!-- filter Modal -->
    <div class="modal" id="FilterOrders" tabindex="-1">
      <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content rounded-4 shadow" style="border-color:#357a38;background:linear-gradient(90deg,#e8f5e9 0%,#c8e6c9 100%);">
          <div class="modal-header" style="background:linear-gradient(90deg,#e8f5e9 0%,#c8e6c9 100%);border-radius:18px 18px 0 0;">
            <h5 class="modal-title fw-bold d-flex align-items-center gap-2" style="color:#357a38"><i class="bi bi-flower1"></i> Filter Bonsai Orders</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <h6 class="mb-3 fw-bold d-flex align-items-center gap-2" style="color:#357a38"><i class="bi bi-basket3"></i> Order Status <span class="ms-2"><i class="bi bi-tree-fill" style="color:#357a38"></i></span></h6>
            <div class="status-radio d-flex flex-column gap-2" style="font-size:1.08rem;">
              <div class="form-check">
                <input class="form-check-input" type="radio" name="flexRadioDefault" id="flexRadioDefault1" checked>
                <label class="form-check-label d-flex align-items-center gap-1" for="flexRadioDefault1">
                  <i class="bi bi-list-check" style="color:#357a38"></i> <span style="color:#357a38;font-weight:600;">All Bonsai Orders</span>
                </label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="radio" name="flexRadioDefault" id="flexRadioDefault2">
                <label class="form-check-label d-flex align-items-center gap-1" for="flexRadioDefault2">
                  <i class="bi bi-truck" style="color:#357a38"></i> <span style="color:#357a38;font-weight:600;">Shipping</span>
                </label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="radio" name="flexRadioDefault" id="flexRadioDefault3">
                <label class="form-check-label d-flex align-items-center gap-1" for="flexRadioDefault3">
                  <i class="bi bi-check2-circle" style="color:#357a38"></i> <span style="color:#357a38;font-weight:600;">Delivered</span>
                </label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="radio" name="flexRadioDefault" id="flexRadioDefault4">
                <label class="form-check-label d-flex align-items-center gap-1" for="flexRadioDefault4">
                  <i class="bi bi-x-octagon" style="color:#357a38"></i> <span style="color:#357a38;font-weight:600;">Cancelled</span>
                </label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="radio" name="flexRadioDefault" id="flexRadioDefault5">
                <label class="form-check-label d-flex align-items-center gap-1" for="flexRadioDefault5">
                  <i class="bi bi-arrow-counterclockwise" style="color:#357a38"></i> <span style="color:#357a38;font-weight:600;">Returned</span>
                </label>
              </div>
            </div>
            <hr>
            <h6 class="mb-3 fw-bold d-flex align-items-center gap-2" style="color:#357a38"><i class="bi bi-calendar-date"></i> Time <span class="ms-2"><i class="bi bi-flower1" style="color:#357a38"></i></span></h6>
            <div class="status-radio d-flex flex-column gap-2" style="font-size:1.08rem;">
              <div class="form-check">
                <input class="form-check-input" type="radio" name="flexRadioTime" id="flexRadioDefault6" checked>
                <label class="form-check-label d-flex align-items-center gap-1" for="flexRadioDefault6">
                  <i class="bi bi-clock-history" style="color:#357a38"></i> <span style="color:#357a38;font-weight:600;">Anytime</span>
                </label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="radio" name="flexRadioTime" id="flexRadioDefault7">
                <label class="form-check-label d-flex align-items-center gap-1" for="flexRadioDefault7">
                  <i class="bi bi-calendar2-week" style="color:#357a38"></i> <span style="color:#357a38;font-weight:600;">Last 30 days</span>
                </label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="radio" name="flexRadioTime" id="flexRadioDefault8">
                <label class="form-check-label d-flex align-items-center gap-1" for="flexRadioDefault8">
                  <i class="bi bi-calendar2-month" style="color:#357a38"></i> <span style="color:#357a38;font-weight:600;">Last 6 months</span>
                </label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="radio" name="flexRadioTime" id="flexRadioDefault9">
                <label class="form-check-label d-flex align-items-center gap-1" for="flexRadioDefault9">
                  <i class="bi bi-calendar2" style="color:#357a38"></i> <span style="color:#357a38;font-weight:600;">Last year</span>
                </label>
              </div>
            </div>

          </div>
          <div class="modal-footer" style="background:linear-gradient(90deg,#e8f5e9 0%,#c8e6c9 100%);border-radius:0 0 18px 18px;">
            <div class="d-flex align-items-center gap-3 w-100">
              <button type="button" class="btn btn-outline-success btn-ecomm w-50" style="border-color:#357a38;color:#357a38;"><i class="bi bi-eraser me-1"></i>Clear Filters</button>
              <button type="button" class="btn btn-success btn-ecomm w-50" style="background:#357a38;color:#fff;"><i class="bi bi-check2-circle me-1"></i>Apply</button>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- end Filters Modal -->


  </div>
  <!--end page content-->


<?php
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    session_start();
    session_unset();
    session_destroy();
    header('Location: authentication-login.php');
    exit;
}
?>
<?php include 'footer.php'; ?>