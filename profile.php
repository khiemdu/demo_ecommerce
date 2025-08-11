<?php include 'header.php'; ?>
<style>
  body.profile-bg {
    background: linear-gradient(120deg, #e8f5e9 60%, #b9f6ca 100%);
    min-height: 100vh;
    position: relative;
    overflow-x: hidden;
  }
  body.profile-bg::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0; bottom: 0;
    background: url('assets/images/icons/leaf.png') repeat 0 0, linear-gradient(120deg, #e8f5e9 60%, #b9f6ca 100%);
    opacity: 0.06;
    z-index: 0;
    pointer-events: none;
  }
  .bonsai-floating-leaf {
    position: absolute;
    z-index: 2;
    opacity: 0.18;
    pointer-events: none;
    animation: floatLeaf 7s infinite linear alternate;
  }
  .bonsai-floating-leaf.leaf1 { left: -32px; top: 40px; width: 48px; animation-delay: 0s; }
  .bonsai-floating-leaf.leaf2 { right: -28px; top: 120px; width: 36px; animation-delay: 2s; }
  .bonsai-floating-leaf.leaf3 { left: 50%; bottom: -30px; width: 60px; transform: translateX(-50%); animation-delay: 4s; }
  @keyframes floatLeaf {
    0% { transform: translateY(0) rotate(-8deg); }
    100% { transform: translateY(-18px) rotate(8deg); }
  }
  .bonsai-profile-card {
    background: #fff;
    border-radius: 32px;
    box-shadow: 0 8px 32px 0 rgba(53,122,56,0.15);
    border: 1.5px solid #e0f2f1;
    padding: 56px 36px 40px 36px;
    margin-top: 32px;
    margin-bottom: 32px;
    position: relative;
    overflow: hidden;
    transition: box-shadow 0.2s;
  }
  .bonsai-profile-ribbon {
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 38px;
    background: linear-gradient(90deg,#43a047 60%,#66bb6a 100%);
    border-top-left-radius: 32px;
    border-top-right-radius: 32px;
    z-index: 3;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 1.15rem;
    font-weight: 600;
    letter-spacing: 1px;
    box-shadow: 0 2px 8px 0 rgba(53,122,56,0.08);
  }
  .bonsai-profile-card:hover {
    box-shadow: 0 16px 48px 0 rgba(53,122,56,0.22);
  }
  .bonsai-profile-divider {
    width: 60px;
    height: 4px;
    background: linear-gradient(90deg,#43a047 60%,#66bb6a 100%);
    border-radius: 2px;
    margin: 18px auto 24px auto;
  }
  .bonsai-profile-btn {
    background: linear-gradient(90deg,#357a38 60%,#66bb6a 100%);
    color: #fff;
    border: none;
    font-weight: 700;
    letter-spacing: 1px;
    box-shadow: 0 2px 8px 0 rgba(53,122,56,0.10);
    transition: background 0.2s, box-shadow 0.2s;
  }
  .bonsai-profile-btn:hover, .bonsai-profile-btn:focus {
    background: linear-gradient(90deg,#2e7031 60%,#43a047 100%);
    color: #fff;
    box-shadow: 0 4px 16px 0 rgba(53,122,56,0.18);
  }
  .bonsai-profile-card input:focus {
    border-color: #43a047;
    box-shadow: 0 0 0 0.15rem #b9f6ca55;
  }
  .bonsai-leaf {
    position: absolute;
    top: -18px;
    right: -18px;
    width: 64px;
    opacity: 0.13;
    z-index: 0;
  }
</style>
<script>document.body.classList.add('profile-bg');</script>
<div class="container">
  <div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
      <div class="bonsai-profile-card position-relative">
        <div class="mx-auto mb-3 position-relative" style="width:124px; height:124px;">
          <div style="position:absolute; inset:0; border-radius:50%; background:linear-gradient(135deg,#43a047 0%,#b9f6ca 100%); z-index:1; border:0; box-shadow:0 4px 18px #b9f6ca55;"></div>
          <div style="position:absolute; inset:8px; border-radius:50%; background:#e8f5e9; z-index:2; display:flex; align-items:center; justify-content:center;">
            <img src="assets/images/icons/profile.webp" alt="Profile" style="width: 88px; height: 88px; object-fit: cover; border-radius:50%; position:relative; z-index:2; border:2.5px solid #43a047; box-shadow:0 1px 8px #b9f6ca33;">
            <i class="bi bi-person-fill" style="position:absolute; left:50%; top:50%; transform:translate(-50%,-50%); font-size:2.7rem; color:#43a047; opacity:0.22; z-index:3;"></i>
            <i class="bi bi-flower1" style="position:absolute; right:10px; bottom:10px; font-size:1.3rem; color:#66bb6a; opacity:0.7; z-index:4;"></i>
          </div>
        </div>
        <img src="assets/images/icons/leaf.png" class="bonsai-floating-leaf leaf1" alt="Leaf decorative">
        <img src="assets/images/icons/leaf.png" class="bonsai-floating-leaf leaf2" alt="Leaf decorative">
        <img src="assets/images/icons/leaf.png" class="bonsai-floating-leaf leaf3" alt="Leaf decorative">
        <div class="bonsai-profile-ribbon"><i class="bi bi-flower1 me-2"></i>Profile Center</div>
        <h3 class="fw-bold mb-1 d-flex align-items-center justify-content-center gap-2" style="color:#357a38; position:relative; z-index:1;">
          <i class="bi bi-person-circle me-1" style="font-size:2rem;"></i>
          Your Profile
        </h3>
        <div class="text-center mb-2" style="color:#388e3c; font-size:1.1rem; font-weight:500; letter-spacing:1px;">Welcome to your Bonsai account</div>
        <div class="bonsai-profile-divider"></div>
        <p class="text-muted mb-4 text-center" style="position:relative; z-index:1;">Manage your profile information to keep your account secure</p>
        <form style="position:relative; z-index:1;">
          <div class="mb-3">
            <label class="form-label fw-bold" for="profileName">Full Name</label>
            <input type="text" class="form-control rounded-pill shadow-sm" id="profileName" placeholder="Enter your full name">
          </div>
          <div class="mb-3">
            <label class="form-label fw-bold" for="profileEmail">Email</label>
            <input type="email" class="form-control rounded-pill shadow-sm" id="profileEmail" placeholder="Enter your email">
          </div>
          <div class="mb-3">
            <label class="form-label fw-bold" for="profilePhone">Phone Number</label>
            <input type="text" class="form-control rounded-pill shadow-sm" id="profilePhone" placeholder="Enter your phone number">
          </div>
          <div class="mb-3">
            <label class="form-label fw-bold" for="profileAddress">Address</label>
            <input type="text" class="form-control rounded-pill shadow-sm" id="profileAddress" placeholder="Enter your address">
          </div>
          <div class="mb-4">
            <label class="form-label fw-bold" for="profilePassword">New Password</label>
            <input type="password" class="form-control rounded-pill shadow-sm" id="profilePassword" placeholder="Change password (optional)">
          </div>
          <div class="d-grid">
            <button type="submit" class="btn btn-lg rounded-pill fw-bold bonsai-profile-btn">Update Profile</button>
          </div>
        </form>
        <img src="assets/images/icons/leaf.png" class="bonsai-leaf" alt="Leaf decorative">
      </div>
    </div>
  </div>
</div>

<!-- Bonsai Collection & Service Section -->
<div class="container mb-5" style="max-width:1000px;">
  <div class="row mt-4">
    <div class="col-12">
      <h4 class="fw-bold mb-3" style="font-size:1.5rem;">Bonsai Collection</h4>
      <div class="row text-center align-items-end mb-4">
        <div class="col-6 col-md-3 mb-3">
          <div style="background:#fff; border-radius:8px; height:120px; display:flex; align-items:center; justify-content:center; border:2px solid #43a047; overflow:hidden;">
            <img src="assets/images/bonsai1.jpg" alt="Ulmus" style="width:100%; height:100%; object-fit:cover;">
          </div>
          <div class="fw-semibold mt-2">Ulmus</div>
        </div>
        <div class="col-6 col-md-3 mb-3">
          <div style="background:#fff; border-radius:8px; height:120px; display:flex; align-items:center; justify-content:center; border:2px solid #43a047; overflow:hidden;">
            <img src="assets/images/bonsai2.jpg" alt="Pinus spp" style="width:100%; height:100%; object-fit:cover;">
          </div>
          <div class="fw-semibold mt-2">Pinus spp</div>
        </div>
        <div class="col-6 col-md-3 mb-3">
          <div style="background:#fff; border-radius:8px; height:120px; display:flex; align-items:center; justify-content:center; border:2px solid #43a047; overflow:hidden;">
            <img src="assets/images/bonsai3.jpg" alt="Ficus Benjamina" style="width:100%; height:100%; object-fit:cover;">
          </div>
          <div class="fw-semibold mt-2">Ficus Benjamina</div>
        </div>
        <div class="col-6 col-md-3 mb-3">
          <div style="background:#fff; border-radius:8px; height:120px; display:flex; align-items:center; justify-content:center; border:2px solid #43a047; overflow:hidden;">
            <img src="assets/images/bonsai4.jpg" alt="Podocarpus macrophyllus" style="width:100%; height:100%; object-fit:cover;">
          </div>
          <div class="fw-semibold mt-2">Podocarpus macrophyllus</div>
        </div>
      </div>
    </div>
    <div class="col-12 mt-2">
      <h5 class="fw-bold mb-2" style="font-size:1.2rem;">Service</h5>
      <ul class="ps-3" style="font-size:1rem;">
        <li>Take care of bonsai periodically</li>
        <li>Create professional bonsai shapes</li>
        <li>Bonsai trees for sale on request</li>
      </ul>
    </div>
  </div>
</div>
<script>document.addEventListener('DOMContentLoaded',function(){window.scrollTo(0,0);});</script>
<?php include 'footer.php'; ?>
