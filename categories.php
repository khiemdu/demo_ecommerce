<?php include 'header.php'; ?>

<!--start page content-->
<div class="page-content">


   <!--start breadcrumb-->
   <div class="py-4 border-bottom">
    <div class="container">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0"> 
          <li class="breadcrumb-item"><a href="javascript:;">Home</a></li>
          <li class="breadcrumb-item"><a href="javascript:;">Shop</a></li>
          <li class="breadcrumb-item active" aria-current="page">Shop With Grid</li>
        </ol>
      </nav>
    </div>
   </div>
   <!--end breadcrumb-->


   <!--start product grid-->
   <section class="py-4">
    <h5 class="mb-0 fw-bold d-none">Product Grid</h5>
    <div class="container">
      <div class="btn btn-dark btn-ecomm d-xl-none position-fixed top-50 start-0 translate-middle-y"  data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbarFilter"><span><i class="bi bi-funnel me-1"></i> Filters</span></div>
       <div class="row">
          <div class="col-12 col-xl-3 filter-column">
              <nav class="navbar navbar-expand-xl flex-wrap p-0">
                <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasNavbarFilter" aria-labelledby="offcanvasNavbarFilterLabel">
                  <div class="offcanvas-header">
                    <h5 class="offcanvas-title mb-0 fw-bold text-uppercase" id="offcanvasNavbarFilterLabel" style="color:#357a38;"><i class="bi bi-flower1 me-2"></i>Bonsai Filters</h5>
                    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                  </div>
                  <div class="offcanvas-body">
                    <div class="filter-sidebar">
                      <div class="card rounded-0">
                        <div class="card-header d-none d-xl-block bg-transparent">
                            <h5 class="mb-0 fw-bold" style="color:#357a38;"><i class="bi bi-flower1 me-2"></i>Bonsai Filters</h5>
                        </div>
                        <div class="card-body">
                          <h6 class="p-1 fw-bold bg-light">Categories</h6>
                            <div class="categories">
                             <div class="categories-wrapper height-1 p-1">
                              <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="" id="chekCate1">
                                <label class="form-check-label" for="chekCate1">
                                  <i class="bi bi-flower1 me-1 text-success"></i><span>Bonsai Ficus</span><span class="product-number">(120)</span>
                                </label>
                              </div>
                              <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="" id="chekCate2">
                                <label class="form-check-label" for="chekCate2">
                                  <i class="bi bi-flower1 me-1 text-success"></i><span>Juniper Bonsai</span><span class="product-number">(85)</span>
                                </label>
                              </div>
                              <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="" id="chekCate3">
                                <label class="form-check-label" for="chekCate3">
                                  <i class="bi bi-flower1 me-1 text-success"></i><span>Pine Bonsai</span><span class="product-number">(60)</span>
                                </label>
                              </div>
                              <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="" id="chekCate4">
                                <label class="form-check-label" for="chekCate4">
                                  <i class="bi bi-flower1 me-1 text-success"></i><span>Maple Bonsai</span><span class="product-number">(42)</span>
                                </label>
                              </div>
                              <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="" id="chekCate5">
                                <label class="form-check-label" for="chekCate5">
                                  <i class="bi bi-flower1 me-1 text-success"></i><span>Olive Bonsai</span><span class="product-number">(33)</span>
                                </label>
                              </div>
                              <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="" id="chekCate6">
                                <label class="form-check-label" for="chekCate6">
                                  <i class="bi bi-flower1 me-1 text-success"></i><span>Azalea Bonsai</span><span class="product-number">(27)</span>
                                </label>
                              </div>
                              <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="" id="chekCate7">
                                <label class="form-check-label" for="chekCate7">
                                  <i class="bi bi-flower1 me-1 text-success"></i><span>Elm Bonsai</span><span class="product-number">(19)</span>
                                </label>
                              </div>
                              <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="" id="chekCate8">
                                <label class="form-check-label" for="chekCate8">
                                  <i class="bi bi-flower1 me-1 text-success"></i><span>Boxwood Bonsai</span><span class="product-number">(15)</span>
                                </label>
                              </div>
                              <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="" id="chekCate9">
                                <label class="form-check-label" for="chekCate9">
                                  <i class="bi bi-flower1 me-1 text-success"></i><span>Cherry Blossom Bonsai</span><span class="product-number">(12)</span>
                                </label>
                              </div>
                              <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="" id="chekCate10">
                                <label class="form-check-label" for="chekCate10">
                                  <i class="bi bi-flower1 me-1 text-success"></i><span>Jade Bonsai</span><span class="product-number">(10)</span>
                                </label>
                              </div>
                             </div>
                          </div>
                          <hr>
                          <div class="brands">
                            <h6 class="p-1 fw-bold bg-light">Bonsai Brands</h6>
                             <div class="brands-wrapper height-1 p-1">
                              <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="" id="chekBrand1">
                                <label class="form-check-label" for="chekBrand1">
                                  <i class="bi bi-tree-fill me-1 text-success"></i><span>GreenLeaf Nursery</span><span class="product-number">(40)</span>
                                </label>
                              </div>
                              <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="" id="chekBrand2">
                                <label class="form-check-label" for="chekBrand2">
                                  <i class="bi bi-tree-fill me-1 text-success"></i><span>Bonsai World</span><span class="product-number">(32)</span>
                                </label>
                              </div>
                              <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="" id="chekBrand3">
                                <label class="form-check-label" for="chekBrand3">
                                  <i class="bi bi-tree-fill me-1 text-success"></i><span>Zen Garden</span><span class="product-number">(28)</span>
                                </label>
                              </div>
                              <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="" id="chekBrand4">
                                <label class="form-check-label" for="chekBrand4">
                                  <i class="bi bi-tree-fill me-1 text-success"></i><span>MiniTree Studio</span><span class="product-number">(21)</span>
                                </label>
                              </div>
                              <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="" id="chekBrand5">
                                <label class="form-check-label" for="chekBrand5">
                                  <i class="bi bi-tree-fill me-1 text-success"></i><span>Nature's Art</span><span class="product-number">(17)</span>
                                </label>
                              </div>
                             </div>
                          </div>
                          <hr>
                          <div class="Price">
                            <h6 class="p-1 fw-bold bg-light" style="color:#357a38;"><i class="bi bi-cash-coin me-1"></i>Price</h6>
                             <div class="Price-wrapper p-1">
                              <div class="input-group">
                                <input type="text" class="form-control rounded-0" placeholder="$10">
                                <span class="input-group-text bg-section-1 border-0">-</span>
                                <input type="text" class="form-control rounded-0" placeholder="$10000">
                                <button type="button" class="btn btn-outline-dark rounded-0 ms-2"><i class="bi bi-chevron-right"></i></button>
                              </div>
                             </div>
                           </div>
                           <hr>
                           <div class="colors">
                            <h6 class="p-1 fw-bold bg-light" style="color:#357a38;"><i class="bi bi-palette2 me-1"></i>Pot Colors</h6>
                             <div class="color-wrapper height-1 p-1">
                              <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="" id="chekColor1">
                                <label class="form-check-label" for="chekColor1">
                                  <i class="bi bi-circle-fill me-1 text-danger"></i><span>Red</span><span class="product-number">(845)</span>
                                </label>
                               </div>
                               <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="" id="chekColor2">
                                <label class="form-check-label" for="chekColor2">
                                  <i class="bi bi-circle-fill me-1 text-primary"></i><span>Blue</span><span class="product-number">(257)</span>
                                </label>
                               </div>
                               <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="" id="chekColor3">
                                <label class="form-check-label" for="chekColor3">
                                  <i class="bi bi-circle-fill me-1 text-warning"></i><span>Yellow</span><span class="product-number">(968)</span>
                                </label>
                               </div>
                               <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="" id="chekColor4">
                                <label class="form-check-label" for="chekColor4">
                                  <i class="bi bi-circle-fill me-1 text-success"></i><span>Green</span><span class="product-number">(478)</span>
                                </label>
                               </div>
                               <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="" id="chekColor5">
                                <label class="form-check-label" for="chekColor5">
                                  <i class="bi bi-circle-fill me-1 text-info"></i><span>Skyblue</span><span class="product-number">(256)</span>
                                </label>
                               </div>
                               <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="" id="chekColor6">
                                <label class="form-check-label" for="chekColor6">
                                  <i class="bi bi-circle-fill me-1 text-dark"></i><span>Black</span><span class="product-number">(124)</span>
                                </label>
                               </div>
                               <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="" id="chekColor7">
                                <label class="form-check-label" for="chekColor7">
                                  <i class="bi bi-circle-fill me-1 text-purple"></i><span>Purple</span><span class="product-number">(897)</span>
                                </label>
                               </div>
                               <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="" id="chekColor8">
                                <label class="form-check-label" for="chekColor8">
                                  <i class="bi bi-circle-fill me-1 text-orange"></i><span>Orange</span><span class="product-number">(68)</span>
                                </label>
                               </div>
                               <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="" id="chekColor9">
                                <label class="form-check-label" for="chekColor9">
                                  <i class="bi bi-circle-fill me-1 text-cyane"></i><span>Cyane</span><span class="product-number">(784)</span>
                                </label>
                               </div>
                               <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="" id="chekColor10">
                                <label class="form-check-label" for="chekColor10">
                                  <i class="bi bi-circle-fill me-1 text-brown"></i><span>Brown</span><span class="product-number">(532)</span>
                                </label>
                               </div>
                               <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="" id="chekColor11">
                                <label class="form-check-label" for="chekColor11">
                                  <i class="bi bi-circle-fill me-1 text-ten"></i><span>Ten</span><span class="product-number">(532)</span>
                                </label>
                               </div>
                               <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="" id="chekColor12">
                                <label class="form-check-label" for="chekColor12">
                                  <i class="bi bi-circle-fill me-1 text-pink"></i><span>Pink</span><span class="product-number">(452)</span>
                                </label>
                               </div>
                             </div>
                           </div>
                           <hr>
                           <div class="discount">
                            <h6 class="p-1 fw-bold bg-light" style="color:#357a38;"><i class="bi bi-percent me-1"></i>Discount Range</h6>
                             <div class="discount-wrapper p-1">
                              <div class="form-check">
                                <input class="form-check-input" name="exampleRadios" type="radio" value="option1" id="chekDisc1">
                                <label class="form-check-label" for="chekDisc1">
                                  10% and Above
                                </label>
                              </div>
                              <div class="form-check">
                                <input class="form-check-input" name="exampleRadios" type="radio" value="option2" id="chekDisc2">
                                <label class="form-check-label" for="chekDisc2">
                                  20% and Above
                                </label>
                              </div>
                              <div class="form-check">
                                <input class="form-check-input" name="exampleRadios" type="radio" value="option3" id="chekDisc3">
                                <label class="form-check-label" for="chekDisc3">
                                  30% and Above
                                </label>
                              </div>
                              <div class="form-check">
                                <input class="form-check-input" name="exampleRadios" type="radio" value="option4" id="chekDisc4">
                                <label class="form-check-label" for="chekDisc4">
                                  40% and Above
                                </label>
                              </div>
                              <div class="form-check">
                                <input class="form-check-input" name="exampleRadios" type="radio" value="option5" id="chekDisc5">
                                <label class="form-check-label" for="chekDisc5">
                                  50% and Above
                                </label>
                              </div>
                              <div class="form-check">
                                <input class="form-check-input" name="exampleRadios" type="radio" value="option6" id="chekDisc6">
                                <label class="form-check-label" for="chekDisc6">
                                  60% and Above
                                </label>
                              </div>
                              <div class="form-check">
                                <input class="form-check-input" name="exampleRadios" type="radio" value="option7" id="chekDisc7">
                                <label class="form-check-label" for="chekDisc7">
                                  70% and Above
                                </label>
                              </div>
                              <div class="form-check">
                                <input class="form-check-input" name="exampleRadios" type="radio" value="option8" id="chekDisc8">
                                <label class="form-check-label" for="chekDisc8">
                                  80% and Above
                                </label>
                              </div>
                              </div>
                            </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
            </nav>
          </div>
          <div class="col-12 col-xl-9">
            <div class="shop-right-sidebar">
              <div class="card rounded-0">
                <div class="card-body p-2">
                  <div class="d-flex align-items-center justify-content-between bg-light p-2">
                     <div class="product-count">657 Items Found</div>
                     <div class="view-type hstack gap-2 d-none d-xl-flex">
                      <p class="mb-0">Grid</p>
                      <div>
                        <a href="shop-grid.html" class="grid-type-3 d-flex gap-1">
                          <span></span>
                          <span></span>
                          <span></span>
                        </a>
                      </div>
                      <div>
                        <a href="shop-grid-type-4.html" class="grid-type-3 d-flex gap-1 active">
                        <span></span>
                        <span></span>
                        <span></span>
                        <span></span>
                        </a>
                      </div>
                   </div>
                     <form>
                      <div class="input-group">
                        <span class="input-group-text bg-transparent rounded-0 border-0">Sort By</span>
                        <select class="form-select rounded-0">
                          <option selected>Whats'New</option>
                          <option value="1">Popularity</option>
                          <option value="2">Better Discount</option>
                          <option value="3">Price : Hight to Low</option>
                          <option value="4">Price : Low to Hight</option>
                          <option value="5">Custom Rating</option>
                        </select>
                      </div>
                    </form> 
                  </div>
                </div>
              </div>

              <div class="product-grid mt-4">
                <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
                  <div class="col">
                    <div class="card border-0 rounded-4 shadow-sm" style="background:linear-gradient(90deg,#e8f5e9 0%,#f1f8e9 100%);">
                      <div class="position-relative overflow-hidden rounded-4">
                        <div class="product-options d-flex align-items-center justify-content-center gap-2 mx-auto position-absolute bottom-0 start-0 end-0">
                          <a href="javascript:;" class="btn btn-outline-success btn-sm rounded-circle" style="border-color:#357a38;"><i class="bi bi-heart"></i></a>
                          <a href="javascript:;" class="btn btn-success btn-sm rounded-circle" style="background:#357a38;color:#fff;"><i class="bi bi-basket3"></i></a>
                          <a href="javascript:;" class="btn btn-outline-success btn-sm rounded-circle" style="border-color:#357a38;"><i class="bi bi-zoom-in"></i></a>
                        </div>
                        <a href="javascript:;">
                          <img src="assets/images/featured-products/01.webp" class="card-img-top rounded-top-4" alt="Ficus Bonsai">
                        </a>
                      </div>
                      <div class="card-body border-top rounded-bottom-4" style="background:rgba(255,255,255,0.95);">
                        <h5 class="mb-0 fw-bold product-short-title" style="color:#357a38;"><i class="bi bi-flower1 me-1"></i>Ficus Bonsai</h5>
                        <p class="mb-0 product-short-name">Elegant Indoor Bonsai</p>
                        <div class="product-price d-flex align-items-center gap-2 mt-2">
                          <div class="h6 fw-bold" style="color:#357a38;">$120</div>
                          <div class="h6 fw-light text-muted text-decoration-line-through">$180</div>
                          <div class="h6 fw-bold" style="color:#388e3c;">(33% off)</div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="col">
                    <div class="card border-0 rounded-4 shadow-sm" style="background:linear-gradient(90deg,#e8f5e9 0%,#f1f8e9 100%);">
                      <div class="position-relative overflow-hidden rounded-4">
                        <div class="product-options d-flex align-items-center justify-content-center gap-2 mx-auto position-absolute bottom-0 start-0 end-0">
                          <a href="javascript:;" class="btn btn-outline-success btn-sm rounded-circle" style="border-color:#357a38;"><i class="bi bi-heart"></i></a>
                          <a href="javascript:;" class="btn btn-success btn-sm rounded-circle" style="background:#357a38;color:#fff;"><i class="bi bi-basket3"></i></a>
                          <a href="javascript:;" class="btn btn-outline-success btn-sm rounded-circle" style="border-color:#357a38;"><i class="bi bi-zoom-in"></i></a>
                        </div>
                        <a href="javascript:;">
                          <img src="assets/images/featured-products/02.webp" class="card-img-top rounded-top-4" alt="Juniper Bonsai">
                        </a>
                      </div>
                      <div class="card-body border-top rounded-bottom-4" style="background:rgba(255,255,255,0.95);">
                        <h5 class="mb-0 fw-bold product-short-title" style="color:#357a38;"><i class="bi bi-flower1 me-1"></i>Juniper Bonsai</h5>
                        <p class="mb-0 product-short-name">Classic Outdoor Bonsai</p>
                        <div class="product-price d-flex align-items-center gap-2 mt-2">
                          <div class="h6 fw-bold" style="color:#357a38;">$95</div>
                          <div class="h6 fw-light text-muted text-decoration-line-through">$140</div>
                          <div class="h6 fw-bold" style="color:#388e3c;">(32% off)</div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="col">
                    <div class="card border shadow-none">
                      <div class="position-relative overflow-hidden">
                        <div class="product-options d-flex align-items-center justify-content-center gap-2 mx-auto position-absolute bottom-0 start-0 end-0">
                          <a href="javascript:;"><i class="bi bi-heart"></i></a>
                          <a href="javascript:;"><i class="bi bi-basket3"></i></a>
                          <a href="javascript:;"><i class="bi bi-zoom-in"></i></a>
                        </div>
                        <a href="javascript:;">
                          <img src="assets/images/featured-products/03.webp" class="card-img-top" alt="...">
                        </a>
                      </div>
                      <div class="card-body border-top">
                        <h5 class="mb-0 fw-bold product-short-title" style="color:#357a38;"><i class="bi bi-flower1 me-1"></i>Pine Bonsai</h5>
                        <p class="mb-0 product-short-name">Evergreen Bonsai Tree</p>
                        <div class="product-price d-flex align-items-center gap-2 mt-2">
                          <div class="h6 fw-bold" style="color:#357a38;">$110</div>
                          <div class="h6 fw-light text-muted text-decoration-line-through">$160</div>
                          <div class="h6 fw-bold" style="color:#357a38;">(31% off)</div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="col">
                    <div class="card border shadow-none">
                      <div class="position-relative overflow-hidden">
                        <div class="product-options d-flex align-items-center justify-content-center gap-2 mx-auto position-absolute bottom-0 start-0 end-0">
                          <a href="javascript:;"><i class="bi bi-heart"></i></a>
                          <a href="javascript:;"><i class="bi bi-basket3"></i></a>
                          <a href="javascript:;"><i class="bi bi-zoom-in"></i></a>
                        </div>
                        <a href="javascript:;">
                          <img src="assets/images/featured-products/04.webp" class="card-img-top" alt="...">
                        </a>
                      </div>
                      <div class="card-body border-top">
                        <h5 class="mb-0 fw-bold product-short-title" style="color:#357a38;"><i class="bi bi-flower1 me-1"></i>Maple Bonsai</h5>
                        <p class="mb-0 product-short-name">Red Leaf Maple Bonsai</p>
                        <div class="product-price d-flex align-items-center gap-2 mt-2">
                          <div class="h6 fw-bold" style="color:#357a38;">$130</div>
                          <div class="h6 fw-light text-muted text-decoration-line-through">$200</div>
                          <div class="h6 fw-bold" style="color:#357a38;">(35% off)</div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="col">
                    <div class="card border shadow-none">
                      <div class="position-relative overflow-hidden">
                        <div class="product-options d-flex align-items-center justify-content-center gap-2 mx-auto position-absolute bottom-0 start-0 end-0">
                          <a href="javascript:;"><i class="bi bi-heart"></i></a>
                          <a href="javascript:;"><i class="bi bi-basket3"></i></a>
                          <a href="javascript:;"><i class="bi bi-zoom-in"></i></a>
                        </div>
                        <a href="javascript:;">
                          <img src="assets/images/featured-products/05.webp" class="card-img-top" alt="...">
                        </a>
                      </div>
                      <div class="card-body border-top">
                        <h5 class="mb-0 fw-bold product-short-title" style="color:#357a38;"><i class="bi bi-flower1 me-1"></i>Olive Bonsai</h5>
                        <p class="mb-0 product-short-name">Mediterranean Olive Tree</p>
                        <div class="product-price d-flex align-items-center gap-2 mt-2">
                          <div class="h6 fw-bold" style="color:#357a38;">$140</div>
                          <div class="h6 fw-light text-muted text-decoration-line-through">$210</div>
                          <div class="h6 fw-bold" style="color:#357a38;">(33% off)</div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="col">
                    <div class="card border shadow-none">
                      <div class="position-relative overflow-hidden">
                        <div class="product-options d-flex align-items-center justify-content-center gap-2 mx-auto position-absolute bottom-0 start-0 end-0">
                          <a href="javascript:;"><i class="bi bi-heart"></i></a>
                          <a href="javascript:;"><i class="bi bi-basket3"></i></a>
                          <a href="javascript:;"><i class="bi bi-zoom-in"></i></a>
                        </div>
                        <a href="javascript:;">
                          <img src="assets/images/featured-products/06.webp" class="card-img-top" alt="...">
                        </a>
                      </div>
                      <div class="card-body border-top">
                        <h5 class="mb-0 fw-bold product-short-title" style="color:#357a38;"><i class="bi bi-flower1 me-1"></i>Azalea Bonsai</h5>
                        <p class="mb-0 product-short-name">Blooming Azalea Bonsai</p>
                        <div class="product-price d-flex align-items-center gap-2 mt-2">
                          <div class="h6 fw-bold" style="color:#357a38;">$125</div>
                          <div class="h6 fw-light text-muted text-decoration-line-through">$180</div>
                          <div class="h6 fw-bold" style="color:#357a38;">(31% off)</div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="col">
                    <div class="card border shadow-none">
                      <div class="position-relative overflow-hidden">
                        <div class="product-options d-flex align-items-center justify-content-center gap-2 mx-auto position-absolute bottom-0 start-0 end-0">
                          <a href="javascript:;"><i class="bi bi-heart"></i></a>
                          <a href="javascript:;"><i class="bi bi-basket3"></i></a>
                          <a href="javascript:;"><i class="bi bi-zoom-in"></i></a>
                        </div>
                        <a href="javascript:;">
                          <img src="assets/images/featured-products/07.webp" class="card-img-top" alt="...">
                        </a>
                      </div>
                      <div class="card-body border-top">
                        <h5 class="mb-0 fw-bold product-short-title" style="color:#357a38;"><i class="bi bi-flower1 me-1"></i>Elm Bonsai</h5>
                        <p class="mb-0 product-short-name">Chinese Elm Bonsai</p>
                        <div class="product-price d-flex align-items-center gap-2 mt-2">
                          <div class="h6 fw-bold" style="color:#357a38;">$105</div>
                          <div class="h6 fw-light text-muted text-decoration-line-through">$150</div>
                          <div class="h6 fw-bold" style="color:#357a38;">(30% off)</div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="col">
                    <div class="card border shadow-none">
                      <div class="position-relative overflow-hidden">
                        <div class="product-options d-flex align-items-center justify-content-center gap-2 mx-auto position-absolute bottom-0 start-0 end-0">
                          <a href="javascript:;"><i class="bi bi-heart"></i></a>
                          <a href="javascript:;"><i class="bi bi-basket3"></i></a>
                          <a href="javascript:;"><i class="bi bi-zoom-in"></i></a>
                        </div>
                        <a href="javascript:;">
                          <img src="assets/images/featured-products/08.webp" class="card-img-top" alt="...">
                        </a>
                      </div>
                      <div class="card-body border-top">
                        <h5 class="mb-0 fw-bold product-short-title" style="color:#357a38;"><i class="bi bi-flower1 me-1"></i>Boxwood Bonsai</h5>
                        <p class="mb-0 product-short-name">Compact Boxwood Bonsai</p>
                        <div class="product-price d-flex align-items-center gap-2 mt-2">
                          <div class="h6 fw-bold" style="color:#357a38;">$90</div>
                          <div class="h6 fw-light text-muted text-decoration-line-through">$130</div>
                          <div class="h6 fw-bold" style="color:#357a38;">(31% off)</div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="col">
                    <div class="card border shadow-none">
                      <div class="position-relative overflow-hidden">
                        <div class="product-options d-flex align-items-center justify-content-center gap-2 mx-auto position-absolute bottom-0 start-0 end-0">
                          <a href="javascript:;"><i class="bi bi-heart"></i></a>
                          <a href="javascript:;"><i class="bi bi-basket3"></i></a>
                          <a href="javascript:;"><i class="bi bi-zoom-in"></i></a>
                        </div>
                        <a href="javascript:;">
                          <img src="assets/images/new-arrival/01.webp" class="card-img-top" alt="...">
                        </a>
                      </div>
                      <div class="card-body border-top">
                        <h5 class="mb-0 fw-bold product-short-title" style="color:#357a38;"><i class="bi bi-flower1 me-1"></i>Cherry Blossom Bonsai</h5>
                        <p class="mb-0 product-short-name">Sakura Flower Bonsai</p>
                        <div class="product-price d-flex align-items-center gap-2 mt-2">
                          <div class="h6 fw-bold" style="color:#357a38;">$150</div>
                          <div class="h6 fw-light text-muted text-decoration-line-through">$220</div>
                          <div class="h6 fw-bold" style="color:#357a38;">(32% off)</div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="col">
                    <div class="card border shadow-none">
                      <div class="position-relative overflow-hidden">
                        <div class="product-options d-flex align-items-center justify-content-center gap-2 mx-auto position-absolute bottom-0 start-0 end-0">
                          <a href="javascript:;"><i class="bi bi-heart"></i></a>
                          <a href="javascript:;"><i class="bi bi-basket3"></i></a>
                          <a href="javascript:;"><i class="bi bi-zoom-in"></i></a>
                        </div>
                        <a href="javascript:;">
                          <img src="assets/images/new-arrival/02.webp" class="card-img-top" alt="...">
                        </a>
                      </div>
                      <div class="card-body border-top">
                        <h5 class="mb-0 fw-bold product-short-title" style="color:#357a38;"><i class="bi bi-flower1 me-1"></i>Jade Bonsai</h5>
                        <p class="mb-0 product-short-name">Lucky Jade Plant Bonsai</p>
                        <div class="product-price d-flex align-items-center gap-2 mt-2">
                          <div class="h6 fw-bold" style="color:#357a38;">$80</div>
                          <div class="h6 fw-light text-muted text-decoration-line-through">$120</div>
                          <div class="h6 fw-bold" style="color:#357a38;">(33% off)</div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="col">
                    <div class="card border shadow-none">
                      <div class="position-relative overflow-hidden">
                        <div class="product-options d-flex align-items-center justify-content-center gap-2 mx-auto position-absolute bottom-0 start-0 end-0">
                          <a href="javascript:;"><i class="bi bi-heart"></i></a>
                          <a href="javascript:;"><i class="bi bi-basket3"></i></a>
                          <a href="javascript:;"><i class="bi bi-zoom-in"></i></a>
                        </div>
                        <a href="javascript:;">
                          <img src="assets/images/new-arrival/05.webp" class="card-img-top" alt="...">
                        </a>
                      </div>
                      <div class="card-body border-top">
                        <h5 class="mb-0 fw-bold product-short-title">Syndrona</h5>
                        <p class="mb-0 product-short-name">Color Printed Kurta</p>
                        <div class="product-price d-flex align-items-center gap-2 mt-2">
                          <div class="h6 fw-bold">$458</div>
                          <div class="h6 fw-light text-muted text-decoration-line-through">$2089</div>
                          <div class="h6 fw-bold text-danger">(70% off)</div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="col">
                    <div class="card border shadow-none">
                      <div class="position-relative overflow-hidden">
                        <div class="product-options d-flex align-items-center justify-content-center gap-2 mx-auto position-absolute bottom-0 start-0 end-0">
                          <a href="javascript:;"><i class="bi bi-heart"></i></a>
                          <a href="javascript:;"><i class="bi bi-basket3"></i></a>
                          <a href="javascript:;"><i class="bi bi-zoom-in"></i></a>
                        </div>
                        <a href="javascript:;">
                          <img src="assets/images/new-arrival/04.webp" class="card-img-top" alt="...">
                        </a>
                      </div>
                      <div class="card-body border-top">
                        <h5 class="mb-0 fw-bold product-short-title">Syndrona</h5>
                        <p class="mb-0 product-short-name">Color Printed Kurta</p>
                        <div class="product-price d-flex align-items-center gap-2 mt-2">
                          <div class="h6 fw-bold">$458</div>
                          <div class="h6 fw-light text-muted text-decoration-line-through">$2089</div>
                          <div class="h6 fw-bold text-danger">(70% off)</div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="col">
                    <div class="card border shadow-none">
                      <div class="position-relative overflow-hidden">
                        <div class="product-options d-flex align-items-center justify-content-center gap-2 mx-auto position-absolute bottom-0 start-0 end-0">
                          <a href="javascript:;"><i class="bi bi-heart"></i></a>
                          <a href="javascript:;"><i class="bi bi-basket3"></i></a>
                          <a href="javascript:;"><i class="bi bi-zoom-in"></i></a>
                        </div>
                        <a href="javascript:;">
                          <img src="assets/images/new-arrival/06.webp" class="card-img-top" alt="...">
                        </a>
                      </div>
                      <div class="card-body border-top">
                        <h5 class="mb-0 fw-bold product-short-title">Syndrona</h5>
                        <p class="mb-0 product-short-name">Color Printed Kurta</p>
                        <div class="product-price d-flex align-items-center gap-2 mt-2">
                          <div class="h6 fw-bold">$458</div>
                          <div class="h6 fw-light text-muted text-decoration-line-through">$2089</div>
                          <div class="h6 fw-bold text-danger">(70% off)</div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="col">
                    <div class="card border shadow-none">
                      <div class="position-relative overflow-hidden">
                        <div class="product-options d-flex align-items-center justify-content-center gap-2 mx-auto position-absolute bottom-0 start-0 end-0">
                          <a href="javascript:;"><i class="bi bi-heart"></i></a>
                          <a href="javascript:;"><i class="bi bi-basket3"></i></a>
                          <a href="javascript:;"><i class="bi bi-zoom-in"></i></a>
                        </div>
                        <a href="javascript:;">
                          <img src="assets/images/new-arrival/07.webp" class="card-img-top" alt="...">
                        </a>
                      </div>
                      <div class="card-body border-top">
                        <h5 class="mb-0 fw-bold product-short-title">Syndrona</h5>
                        <p class="mb-0 product-short-name">Color Printed Kurta</p>
                        <div class="product-price d-flex align-items-center gap-2 mt-2">
                          <div class="h6 fw-bold">$458</div>
                          <div class="h6 fw-light text-muted text-decoration-line-through">$2089</div>
                          <div class="h6 fw-bold text-danger">(70% off)</div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="col">
                    <div class="card border shadow-none">
                      <div class="position-relative overflow-hidden">
                        <div class="product-options d-flex align-items-center justify-content-center gap-2 mx-auto position-absolute bottom-0 start-0 end-0">
                          <a href="javascript:;"><i class="bi bi-heart"></i></a>
                          <a href="javascript:;"><i class="bi bi-basket3"></i></a>
                          <a href="javascript:;"><i class="bi bi-zoom-in"></i></a>
                        </div>
                        <a href="javascript:;">
                          <img src="assets/images/new-arrival/08.webp" class="card-img-top" alt="...">
                        </a>
                      </div>
                      <div class="card-body border-top">
                        <h5 class="mb-0 fw-bold product-short-title">Syndrona</h5>
                        <p class="mb-0 product-short-name">Color Printed Kurta</p>
                        <div class="product-price d-flex align-items-center gap-2 mt-2">
                          <div class="h6 fw-bold">$458</div>
                          <div class="h6 fw-light text-muted text-decoration-line-through">$2089</div>
                          <div class="h6 fw-bold text-danger">(70% off)</div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="col">
                    <div class="card border shadow-none">
                      <div class="position-relative overflow-hidden">
                        <div class="product-options d-flex align-items-center justify-content-center gap-2 mx-auto position-absolute bottom-0 start-0 end-0">
                          <a href="javascript:;"><i class="bi bi-heart"></i></a>
                          <a href="javascript:;"><i class="bi bi-basket3"></i></a>
                          <a href="javascript:;"><i class="bi bi-zoom-in"></i></a>
                        </div>
                        <a href="javascript:;">
                          <img src="assets/images/best-sellar/01.webp" class="card-img-top" alt="...">
                        </a>
                      </div>
                      <div class="card-body border-top">
                        <h6 class="mb-0 fw-bold product-short-title" style="color:#357a38;"><i class="bi bi-flower1 me-1"></i>Miniature Bonsai Set</h6>
                        <p class="mb-0 product-short-name">Assorted Mini Bonsai Collection</p>
                        <div class="product-price d-flex align-items-center gap-2 mt-2">
                          <div class="h6 fw-bold" style="color:#357a38;">$210</div>
                          <div class="h6 fw-light text-muted text-decoration-line-through">$300</div>
                          <div class="h6 fw-bold" style="color:#357a38;">(30% off)</div>
                        </div>
                      </div>
                    </div>
                  </div>


              </div><!--end row-->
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