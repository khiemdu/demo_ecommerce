<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Upload Image</title>
  <link rel="stylesheet" href="assets/css/bootstrap.min.css">
  <style>
    body { background: #e8f5e9; }
    .upload-card {
      max-width: 400px;
      margin: 60px auto;
      background: #fff;
      border-radius: 18px;
      box-shadow: 0 4px 24px 0 rgba(53,122,56,0.13);
      padding: 36px 28px 28px 28px;
      border: 1.5px solid #b9f6ca;
    }
    .upload-card h3 {
      color: #357a38;
      font-weight: bold;
      margin-bottom: 18px;
    }
    .preview-img {
      width: 120px;
      height: 120px;
      object-fit: cover;
      border-radius: 12px;
      border: 2px solid #43a047;
      margin-bottom: 18px;
      display: none;
    }
    .btn-upload {
      background: linear-gradient(90deg,#357a38 60%,#66bb6a 100%);
      color: #fff;
      font-weight: 600;
      border-radius: 50px;
      padding: 10px 32px;
      border: none;
      margin-top: 12px;
    }
    .btn-upload:hover { background: linear-gradient(90deg,#2e7031 60%,#43a047 100%); }
  </style>
</head>
<body>
  <div class="upload-card text-center">
    <h3>Upload Your Image</h3>
    <img id="preview" class="preview-img" alt="Preview">
    <form method="post" enctype="multipart/form-data">
      <input type="file" name="image" id="imageInput" accept="image/*" class="form-control mb-3" required>
      <button type="submit" class="btn btn-upload">Upload</button>
    </form>
    <div id="msg" class="mt-3"></div>
  </div>
  <script>
    const imageInput = document.getElementById('imageInput');
    const preview = document.getElementById('preview');
    imageInput.addEventListener('change', function(e) {
      const file = e.target.files[0];
      if (file) {
        preview.src = URL.createObjectURL(file);
        preview.style.display = 'block';
      } else {
        preview.style.display = 'none';
      }
    });
  </script>
</body>
</html>
