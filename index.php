<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sistem Informasi Penjualan Supermarket</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- MDB CSS -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.2/mdb.min.css" rel="stylesheet"/>

  <!-- Font Awesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

  <style>
    /* Background Gradient Pink */
    body {
      background: linear-gradient(135deg, #ffd6ec, #ff99cc);
      height: 100vh;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    /* Card utama */
    .card-custom {
      border-radius: 1.5rem;
      padding: 40px 30px;
      background: #ffffff;
      border: none;
      box-shadow: 0 15px 40px rgba(255,105,180,0.25);
      transition: all 0.3s ease;
    }

    .card-custom:hover {
      transform: translateY(-5px);
      box-shadow: 0 20px 45px rgba(255,20,147,0.35);
    }

    /* Judul */
    .title-text {
      font-weight: 700;
      color: #cc0066;
      letter-spacing: 0.5px;
      font-size: 2rem;
    }

    .subtitle-text {
      color: #e60073;
      font-size: 1rem;
      font-weight: 500;
    }

    /* Tombol login */
    .btn-pink {
      background: linear-gradient(45deg, #ff66b2, #ff3385);
      border: none;
      padding: 12px;
      border-radius: 12px;
      font-size: 1.1rem;
      font-weight: 600;
      color: white;
      transition: all 0.3s ease;
    }

    .btn-pink:hover {
      transform: translateY(-3px);
      box-shadow: 0 8px 20px rgba(255,20,147,0.35);
    }

    /* Icon */
    .icon-main {
      color: #ff3385;
    }

    /* Demo akun */
    .demo-info {
      margin-top:15px;
      background: rgba(255,105,180,0.15);
      padding:15px;
      border-radius:15px;
      color:#99004d;
      font-size:14px;
      text-align:center;
      font-weight:500;
    }

    .form-label {
      font-weight: 500;
      color: #b30059;
    }

    .form-control {
      border-radius: 10px;
    }

    .form-control:focus {
      border-color: #ff66b2;
      box-shadow: 0 0 8px rgba(255,105,180,0.3);
      outline: none;
    }
  </style>
</head>
<body>

<section class="vh-100 d-flex justify-content-center align-items-center">
  <div class="card shadow-lg card-custom col-11 col-sm-9 col-md-7 col-lg-5">

    <div class="card-body">

      <!-- Logo & judul -->
      <div class="text-center mb-4">
        <i class="fas fa-cash-register fa-3x mb-3 icon-main"></i>
        <h2 class="title-text mb-0">Sistem Informasi</h2>
        <h5 class="subtitle-text">Penjualan Supermarket</h5>
      </div>

      <!-- Form login -->
      <form action="login.php" method="post">

        <!-- Username -->
        <div class="form-outline mb-4">
          <input type="text" id="username" name="username" class="form-control form-control-lg" required />
          <label class="form-label" for="username">Username</label>
        </div>

        <!-- Password -->
        <div class="form-outline mb-4">
          <input type="password" id="password" name="password" class="form-control form-control-lg" required />
          <label class="form-label" for="password">Password</label>
        </div>

        <!-- Tombol Login -->
        <button class="btn btn-pink w-100 mb-3" type="submit">
          Login
        </button>
      </form>

      <!-- Demo akun -->
      <div class="demo-info">
        <b>Akun Demo :</b><br>
        Admin : <b>melasti</b> | Password : <b>1234</b><br>
        Kasir : <b>made</b> | Password : <b>5678</b>
      </div>

    </div>

  </div>
</section>

<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.2/mdb.min.js"></script>

</body>
</html>
