<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register Admin - Museum Sejarah Nasional</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

  <style>
    body {
      margin: 0;
      padding: 0;
      background: url('<?php echo e(asset('images/museumm.jpeg')); ?>') no-repeat center center fixed;
      background-size: cover;
      font-family: 'Segoe UI', sans-serif;
      position: relative;
    }

    /* DARK OVERLAY */
    body::before {
      content: "";
      position: fixed;
      inset: 0;
      background: rgba(0, 0, 0, 0.55);
      backdrop-filter: blur(3px);
      z-index: -1;
    }

    /* NAVBAR GLASS */
    .navbar-glass {
      width: 100%;
      padding: 12px 40px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      position: fixed;
      top: 0;
      left: 0;
      z-index: 20;

      background: rgba(255, 255, 255, 0.12);
      border-bottom: 1px solid rgba(255, 255, 255, 0.25);
      backdrop-filter: blur(22px);

      box-shadow: 0 6px 20px rgba(0, 0, 0, 0.35);
    }

    .navbar-title {
      color: #fff;
      font-size: 1.25rem;
      font-weight: 700;
      letter-spacing: 0.6px;
    }

    .navbar-glass i {
      color: white; /* Icon museum putih */
      font-size: 1.8rem;
      margin-right: 10px;
    }

    /* REGISTER WRAPPER */
    .register-wrapper {
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      padding-top: 60px;
    }

    /* FORM GLASS */
    .form-card {
      background: rgba(255, 255, 255, 0.15);
      padding: 32px;
      border-radius: 20px;
      width: 100%;
      max-width: 420px;

      backdrop-filter: blur(18px);
      border: 1px solid rgba(255, 255, 255, 0.3);
      box-shadow:
        0 10px 28px rgba(0, 0, 0, 0.4),
        inset 0 0 25px rgba(255, 255, 255, 0.15);

      animation: fadeIn 0.9s ease forwards;
    }

    .form-card h4 {
      font-weight: 800;
      color: white;
      text-align: center;
      margin-bottom: 22px;
    }

    /* INPUT */
    label {
      color: white;
      font-weight: 600;
    }

    .form-control {
      background: rgba(255, 255, 255, 0.3);
      border: 1px solid rgba(255, 255, 255, 0.5);
      color: #fff;
      border-radius: 12px;
      height: 45px;
      transition: .25s;
    }

    .form-control:focus {
      background: rgba(255, 255, 255, 0.6);
      border-color: #f4d48f;
      box-shadow: 0 0 0 2px rgba(255, 212, 0, 0.5);
      color: #000;
    }

    /* BUTTON GOLD */
    .btn-gold {
      background: linear-gradient(135deg, #d4a056, #f1c37a);
      border: none;
      color: #2c2b2b;
      font-weight: 700;
      border-radius: 10px;
      padding: 10px;
      transition: .25s ease;
    }

    .btn-gold:hover {
      background: linear-gradient(135deg, #ffdd8c, #f1c37a);
      transform: scale(1.04);
      box-shadow: 0 8px 18px rgba(255, 215, 0, 0.4);
    }

    .form-card small,
    .form-card a {
      color: white !important;
    }

    @keyframes fadeIn {
      0% {
        opacity: 0;
        transform: translateY(25px);
      }

      100% {
        opacity: 1;
        transform: translateY(0);
      }
    }
  </style>
</head>

<body>

  <!-- NAVBAR -->
  <div class="navbar-glass">
    <div class="d-flex align-items-center">
      <i class="fa-solid fa-landmark"></i>
      <span class="navbar-title">Register Admin — Sistem Museum</span>
    </div>
  </div>

  <!-- REGISTER FORM -->
  <div class="register-wrapper">
    <div class="form-card">

      <h4>Register Admin</h4>

      <?php if(session('error')): ?>
      <div class="alert alert-danger text-center"><?php echo e(session('error')); ?></div>
      <?php endif; ?>

      <form method="POST" action="<?php echo e(url('/register')); ?>">
        <?php echo csrf_field(); ?>

        <div class="mb-3">
          <label for="nama">Nama</label>
          <input type="text" name="nama" class="form-control" id="nama" required>
        </div>

        <div class="mb-3">
          <label for="email">Email Admin</label>
          <input type="email" name="email" class="form-control" id="email" required>
        </div>

        <div class="mb-3">
          <label for="password">Password</label>
          <input type="password" name="password" class="form-control" id="password" required>
        </div>

        <button type="submit" class="btn btn-gold w-100 mt-2">Daftar</button>

        <div class="text-center mt-3">
          <small>Sudah punya akun?
            <a href="<?php echo e(route('admin.login')); ?>"><u>Login di sini</u></a>
          </small>
        </div>
      </form>

    </div>
  </div>

</body>

</html>
<?php /**PATH C:\laragon\www\barang-museum terbaru 2025\barang-museum\resources\views/auth/register.blade.php ENDPATH**/ ?>