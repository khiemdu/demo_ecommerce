<?php include 'header.php'; ?>

<!--end top header-->


<!--start page content-->
<div class="page-content">


  <!--start breadcrumb-->
  <div class="py-4 border-bottom">
    <div class="container">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
          <li class="breadcrumb-item"><a href="javascript:;"><i class="bi bi-house-door-fill me-1" style="color:#357a38"></i>Home</a></li>
          <li class="breadcrumb-item"><a href="javascript:;"><i class="bi bi-flower1 me-1" style="color:#357a38"></i>Bonsai Shop</a></li>
          <li class="breadcrumb-item active" aria-current="page"><i class="bi bi-basket me-1" style="color:#357a38"></i>Cart</li>
        </ol>
      </nav>
    </div>
  </div>
  <!--end breadcrumb-->


  <!--start product details-->
  <section class="section-padding">
    <div class="container">
      <div class="d-flex align-items-center px-3 py-3 border mb-4 shadow-sm" style="background: linear-gradient(90deg, #e8f5e9 0%, #c8e6c9 100%); border-radius: 18px; border-color: #357a38 !important;">
        <div class="text-start d-flex align-items-center gap-3">
          <img src="assets/images/icons/bonsai.png" alt="Bonsai" style="width:48px;height:48px;object-fit:contain;filter: drop-shadow(0 2px 6px #357a3840);">
          <h4 class="mb-0 h4 fw-bold d-flex align-items-center gap-2" style="color:#357a38;text-shadow:0 1px 0 #fff"><i class="bi bi-basket"></i> Bonsai Cart <span class="badge rounded-pill ms-2" style="background:#357a38;color:#fff;font-size:1rem;"><i class="bi bi-tree me-1"></i>8 items</span></h4>
        </div>
        <div class="ms-auto">
          <button type="button" class="btn btn-success btn-ecomm d-flex align-items-center gap-2 shadow-sm" style="border-color:#357a38;color:#fff;background:#357a38;">
            <i class="bi bi-arrow-left"></i>Continue Shopping
          </button>
        </div>
      </div>
      <div class="row g-4">
        <div class="col-12 col-xl-8">

          <div class="card rounded-4 shadow-sm mb-3 border-0" style="background:linear-gradient(90deg,#e8f5e9 0%,#f1f8e9 100%);">
            <div class="card-body">
              <div class="d-flex flex-column flex-lg-row gap-3">
                <div class="product-img">
                  <img src="assets/images/featured-products/01.webp" width="150" alt="">
                </div>
                <div class="product-info flex-grow-1">
                  <h5 class="fw-bold mb-0">Miniature Bonsai Maple</h5>
                  <div class="product-price d-flex align-items-center gap-2 mt-3">
                    <div class="h6 fw-bold">$120</div>
                    <div class="h6 fw-light text-muted text-decoration-line-through">$180</div>
                    <div class="h6 fw-bold text-danger">(33% off)</div>
                  </div>
                  <div class="mt-3 hstack gap-2">
                    <button type="button" class="btn btn-sm btn-light border rounded-0" data-bs-toggle="modal" data-bs-target="#SizeModal">Pot Size : M</button>
                    <button type="button" class="btn btn-sm btn-light border rounded-0" data-bs-toggle="modal" data-bs-target="#QtyModal">Qty : 1</button>
                  </div>
                </div>
                <div class="d-none d-lg-block vr"></div>
                <div class="d-grid gap-2 align-self-start align-self-lg-center">
                  <button type="button" class="btn btn-success btn-ecomm d-flex align-items-center gap-2 rounded-3 shadow-sm" style="background:#357a38;color:#fff;"><i class="bi bi-x-lg"></i>Remove</button>
                  <button type="button" class="btn btn-outline-success btn-ecomm d-flex align-items-center gap-2 rounded-3 shadow-sm" style="border-color:#357a38;color:#357a38;"><i class="bi bi-flower1"></i>Move to Wishlist</button>
                </div>
              </div>
            </div>
          </div>

          <div class="card rounded-4 shadow-sm mb-3 border-0" style="background:linear-gradient(90deg,#e8f5e9 0%,#f1f8e9 100%);">
            <div class="card-body">
              <div class="d-flex flex-column flex-lg-row gap-3">
                <div class="product-img">
                  <img src="assets/images/featured-products/02.webp" width="150" alt="">
                </div>
                <div class="product-info flex-grow-1">
                  <h5 class="fw-bold mb-0">Classic Juniper Bonsai</h5>
                  <div class="product-price d-flex align-items-center gap-2 mt-3">
                    <div class="h6 fw-bold">$95</div>
                    <div class="h6 fw-light text-muted text-decoration-line-through">$140</div>
                    <div class="h6 fw-bold text-danger">(32% off)</div>
                  </div>
                  <div class="mt-3 hstack gap-2">
                    <button type="button" class="btn btn-sm btn-light border rounded-0" data-bs-toggle="modal" data-bs-target="#SizeModal">Pot Size : S</button>
                    <button type="button" class="btn btn-sm btn-light border rounded-0" data-bs-toggle="modal" data-bs-target="#QtyModal">Qty : 1</button>
                  </div>
                </div>
                <div class="d-none d-lg-block vr"></div>
                <div class="d-grid gap-2 align-self-start align-self-lg-center">
                  <button type="button" class="btn btn-success btn-ecomm d-flex align-items-center gap-2 rounded-3 shadow-sm" style="background:#357a38;color:#fff;"><i class="bi bi-x-lg me-2"></i>Remove</button>
                  <button type="button" class="btn btn-outline-success btn-ecomm d-flex align-items-center gap-2 rounded-3 shadow-sm" style="border-color:#357a38;color:#357a38;"><i class="bi bi-flower1"></i>Move to Wishlist</button>
                </div>
              </div>
            </div>
          </div>

          <div class="card rounded-4 shadow-sm mb-3 border-0" style="background:linear-gradient(90deg,#e8f5e9 0%,#f1f8e9 100%);">
            <div class="card-body">
              <div class="d-flex flex-column flex-lg-row gap-3">
                <div class="product-img">
                  <img src="assets/images/featured-products/03.webp" width="150" alt="">
                </div>
                <div class="product-info flex-grow-1">
                  <h5 class="fw-bold mb-0">Ficus Microcarpa Bonsai</h5>
                  <div class="product-price d-flex align-items-center gap-2 mt-3">
                    <div class="h6 fw-bold">$110</div>
                    <div class="h6 fw-light text-muted text-decoration-line-through">$160</div>
                    <div class="h6 fw-bold text-danger">(31% off)</div>
                  </div>
                  <div class="mt-3 hstack gap-2">
                    <button type="button" class="btn btn-sm btn-light border rounded-0" data-bs-toggle="modal" data-bs-target="#SizeModal">Pot Size : L</button>
                    <button type="button" class="btn btn-sm btn-light border rounded-0" data-bs-toggle="modal" data-bs-target="#QtyModal">Qty : 1</button>
                  </div>
                </div>
                <div class="d-none d-lg-block vr"></div>
                <div class="d-grid gap-2 align-self-start align-self-lg-center">
                  <button type="button" class="btn btn-ecomm"><i class="bi bi-x-lg me-2"></i>Remove</button>
                  <button type="button" class="btn dark btn-ecomm"><i class="bi bi-suit-heart me-2"></i>Move to Wishlist</button>
                </div>
              </div>
            </div>
          </div>

          <div class="card rounded-4 shadow-sm mb-3 border-0" style="background:linear-gradient(90deg,#e8f5e9 0%,#f1f8e9 100%);">
            <div class="card-body">
              <div class="d-flex flex-column flex-lg-row gap-3">
                <div class="product-img">
                  <img src="assets/images/featured-products/07.webp" width="150" alt="">
                </div>
                <div class="product-info flex-grow-1">
                  <h5 class="fw-bold mb-0">Chinese Elm Bonsai</h5>
                  <div class="product-price d-flex align-items-center gap-2 mt-3">
                    <div class="h6 fw-bold">$130</div>
                    <div class="h6 fw-light text-muted text-decoration-line-through">$200</div>
                    <div class="h6 fw-bold text-danger">(35% off)</div>
                  </div>
                  <div class="mt-3 hstack gap-2">
                    <button type="button" class="btn btn-sm btn-light border rounded-0" data-bs-toggle="modal" data-bs-target="#SizeModal">Pot Size : XL</button>
                    <button type="button" class="btn btn-sm btn-light border rounded-0" data-bs-toggle="modal" data-bs-target="#QtyModal">Qty : 1</button>
                  </div>
                </div>
                <div class="d-none d-lg-block vr"></div>
                <div class="d-grid gap-2 align-self-start align-self-lg-center">
                  <button type="button" class="btn btn-ecomm"><i class="bi bi-x-lg me-2"></i>Remove</button>
                  <button type="button" class="btn dark btn-ecomm"><i class="bi bi-suit-heart me-2"></i>Move to Wishlist</button>
                </div>
              </div>
            </div>
          </div>

          <div class="card rounded-4 shadow-sm mb-0 border-0" style="background:linear-gradient(90deg,#e8f5e9 0%,#f1f8e9 100%);">
            <div class="card-body">
              <div class="d-flex flex-column flex-lg-row gap-3">
                <div class="product-img">
                  <img src="assets/images/featured-products/05.webp" width="150" alt="">
                </div>
                <div class="product-info flex-grow-1">
                  <h5 class="fw-bold mb-0">Bonsai Pine Tree</h5>
                  <div class="product-price d-flex align-items-center gap-2 mt-3">
                    <div class="h6 fw-bold">$150</div>
                    <div class="h6 fw-light text-muted text-decoration-line-through">$220</div>
                    <div class="h6 fw-bold text-danger">(32% off)</div>
                  </div>
                  <div class="mt-3 hstack gap-2">
                    <button type="button" class="btn btn-sm btn-light border rounded-0" data-bs-toggle="modal" data-bs-target="#SizeModal">Pot Size : XXL</button>
                    <button type="button" class="btn btn-sm btn-light border rounded-0" data-bs-toggle="modal" data-bs-target="#QtyModal">Qty : 1</button>
                  </div>
                </div>
                <div class="d-none d-lg-block vr"></div>
                <div class="d-grid gap-2 align-self-start align-self-lg-center">
                  <button type="button" class="btn btn-ecomm"><i class="bi bi-x-lg me-2"></i>Remove</button>
                  <button type="button" class="btn dark btn-ecomm"><i class="bi bi-suit-heart me-2"></i>Move to Wishlist</button>
                </div>
              </div>
            </div>
          </div>

        </div>
        <div class="col-12 col-xl-4">
          <div class="card rounded-4 shadow-sm mb-3 border-0" style="background:linear-gradient(90deg,#e8f5e9 0%,#c8e6c9 100%);">
            <div class="card-body">
              <h5 class="fw-bold mb-4 d-flex align-items-center gap-2" style="color:#357a38"><i class="bi bi-receipt"></i> Order Summary</h5>
              <div class="hstack align-items-center justify-content-between">
                <p class="mb-0 d-flex align-items-center gap-2"><i class="bi bi-bag"></i>Bag Total</p>
                <p class="mb-0">$599.00</p>
              </div>
              <hr>
              <div class="hstack align-items-center justify-content-between">
                <p class="mb-0 d-flex align-items-center gap-2"><i class="bi bi-tag"></i>Bag Discount</p>
                <p class="mb-0 text-success">- $178.00</p>
              </div>
              <hr>
              <div class="hstack align-items-center justify-content-between">
                <p class="mb-0 d-flex align-items-center gap-2"><i class="bi bi-truck"></i>Delivery</p>
                <p class="mb-0">$29.00</p>
              </div>
              <hr>
              <div class="hstack align-items-center justify-content-between fw-bold text-content">
                <p class="mb-0 d-flex align-items-center gap-2"><i class="bi bi-cash-coin"></i>Total Amount</p>
                <p class="mb-0">$393.00</p>
              </div>
              <div class="d-grid mt-4">
                <button type="button" class="btn btn-ecomm py-3 px-5 d-flex align-items-center gap-2" style="background:#357a38;color:#fff;"><i class="bi bi-bag-check"></i>Place Order</button>
              </div>
            </div>
          </div>
          <div class="card rounded-4 shadow-sm border-0" style="background:linear-gradient(90deg,#e8f5e9 0%,#c8e6c9 100%);">
            <div class="card-body">
              <h5 class="fw-bold mb-4 d-flex align-items-center gap-2" style="color:#357a38"><i class="bi bi-ticket"></i> Apply Coupon</h5>
              <div class="input-group">
                <input type="text" class="form-control rounded-0" placeholder="Enter coupon code">
                <button class="btn btn-ecomm rounded-0 d-flex align-items-center gap-2" type="button" style="background:#357a38;color:#fff;"><i class="bi bi-check2-circle"></i>Apply</button>
              </div>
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
</div>
</div>
<div class="offcanvas-footer p-3 border-top">
  <div class="d-grid">
    <button type="button" class="btn btn-lg btn-dark btn-ecomm px-5 py-3">Checkout</button>
  </div>
</div>

</div>
<!--end cat-->


<!--start size modal-->
<div class="modal" id="SizeModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content rounded-4 shadow border-0" style="background:linear-gradient(90deg,#e8f5e9 0%,#f1f8e9 100%);">
      <div class="modal-body">
        <div class="d-flex gap-3 align-items-center">
          <div class="product-img">
            <img src="assets/images/featured-products/01.webp" width="80" alt="Bonsai Maple">
          </div>
          <div class="product-info flex-grow-1">
            <h6 class="fw-bold mb-0" style="color:#357a38;"><i class="bi bi-flower1 me-1"></i>Miniature Bonsai Maple</h6>
            <div class="product-price d-flex align-items-center gap-2 mt-2">
              <div class="h6 fw-bold" style="color:#357a38;">$120</div>
              <div class="h6 fw-light text-muted text-decoration-line-through">$180</div>
              <div class="h6 fw-bold text-success">(33% off)</div>
            </div>
          </div>
          <div class="">
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
        </div>
        <hr style="border-color:#357a38;">
        <div class="size-chart mt-4">
          <h5 class="fw-bold mb-4" style="color:#357a38;"><i class="bi bi-rulers me-2"></i>Select Pot Size</h5>
          <div class="d-flex align-items-center gap-3 flex-wrap">
            <div class="">
              <button type="button" class="btn btn-outline-success rounded-3" style="border-color:#357a38;color:#357a38;">XS</button>
            </div>
            <div class="">
              <button type="button" class="btn btn-outline-success rounded-3" style="border-color:#357a38;color:#357a38;">S</button>
            </div>
            <div class="">
              <button type="button" class="btn btn-outline-success rounded-3" style="border-color:#357a38;color:#357a38;">M</button>
            </div>
            <div class="">
              <button type="button" class="btn btn-outline-success rounded-3" style="border-color:#357a38;color:#357a38;">L</button>
            </div>
            <div class="">
              <button type="button" class="btn btn-outline-success rounded-3" style="border-color:#357a38;color:#357a38;">XL</button>
            </div>
            <div class="">
              <button type="button">XXL</button>
            </div>
            <div class="">
              <button type="button">3XL</button>
            </div>
            <div class="">
              <button type="button">4XL</button>
            </div>
            <div class="">
              <button type="button">5XL</button>
            </div>
            <div class="">
              <button type="button">6XL</button>
            </div>
            <div class="">
              <button type="button">7XL</button>
            </div>
            <div class="">
              <button type="button">8XL</button>
            </div>
          </div>
        </div>

        <div class="d-grid mt-4">
          <button type="button" class="btn btn-dark btn-ecomm">Done</button>
        </div>

      </div>
    </div>
  </div>
</div>
<!--end size modal-->


<!--start qty modal-->
<div class="modal" id="QtyModal" tabindex="-1">
  <div class="modal-dialog modal-sm modal-dialog-centered">
    <div class="modal-content rounded-0">
      <div class="modal-body">
        <div class="d-flex align-items-center justify-content-between">
          <div class="">
            <h5 class="fw-bold mb-0">Select Quantity</h5>
          </div>
          <div class="">
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
        </div>
        <hr>
        <div class="size-chart">
          <div class="d-flex align-items-center gap-3 flex-wrap">
            <div class="">
              <button type="button">1</button>
            </div>
            <div class="">
              <button type="button">2</button>
            </div>
            <div class="">
              <button type="button">3</button>
            </div>
            <div class="">
              <button type="button">4</button>
            </div>
            <div class="">
              <button type="button">5</button>
            </div>
            <div class="">
              <button type="button">6</button>
            </div>
            <div class="">
              <button type="button">7</button>
            </div>
            <div class="">
              <button type="button">8</button>
            </div>
            <div class="">
              <button type="button">9</button>
            </div>
            <div class="">
              <button type="button">10</button>
            </div>
            <div class="">
              <button type="button">11</button>
            </div>
            <div class="">
              <button type="button">12</button>
            </div>
          </div>
        </div>

        <div class="d-grid mt-4">
          <button type="button" class="btn btn-dark btn-ecomm">Done</button>
        </div>

      </div>
    </div>
  </div>
</div>
<!--end qty modal-->



<!--Start Back To Top Button-->
<a href="javaScript:;" class="back-to-top"><i class="bi bi-arrow-up"></i></a>
<!--End Back To Top Button-->


<!-- JavaScript files -->
<script src="assets/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/jquery.min.js"></script>
<script src="assets/plugins/slick/slick.min.js"></script>
<script src="assets/js/main.js"></script>
<script src="assets/js/loader.js"></script>


</body>

</html>