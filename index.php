<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Home - Mattress Stock System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <style>
    body { 
      font-family: 'Segoe UI', Arial, sans-serif; 
      margin:0; padding:0; 
      background:#f8f9fa;
      color:#333;
    }
    .hero {
      background: linear-gradient(to right, #007bff, #0056b3);
      color:white;
      padding:80px 20px;
      text-align:center;
    }
    .hero h1 {
      font-size:48px;
      font-weight:700;
      margin-bottom:15px;
    }
    .hero p {
      font-size:20px;
      opacity:0.9;
    }
    .container-section {
      max-width:1100px;
      margin:50px auto;
      display:flex;
      flex-wrap:wrap;
      justify-content:center;
      gap:30px;
    }
    .card-custom {
      flex:1 1 250px;
      background:white;
      padding:30px;
      border-radius:15px;
      box-shadow:0 6px 15px rgba(0,0,0,0.1);
      text-align:center;
      transition: all 0.3s ease;
    }
    .card-custom:hover {
      transform: translateY(-10px);
      box-shadow:0 12px 25px rgba(0,0,0,0.2);
    }
    .card-custom i {
      font-size:40px;
      color:#007bff;
      margin-bottom:15px;
    }
    .card-custom h3 {
      font-size:22px;
      font-weight:600;
      margin-bottom:10px;
    }
    .card-custom p {
      font-size:15px;
      color:#666;
      margin-bottom:15px;
    }
    .card-custom a {
      display:inline-block;
      padding:10px 20px;
      background:#007bff;
      color:white;
      border-radius:8px;
      font-weight:500;
      text-decoration:none;
      transition: background 0.3s ease;
    }
    .card-custom a:hover {
      background:#0056b3;
    }
    .footer {
      margin-top:60px;
      padding:20px;
      background:#007bff;
      color:white;
      text-align:center;
    }
    .footer p {
      margin:0;
      font-size:14px;
      opacity:0.9;
    }
  </style>
</head>
<body>
  <!-- Hero Section -->
  <div class="hero">
    <h1><i class="fa-solid fa-bed"></i> Mattress Stock Management</h1>
    <p>Smart, simple, and professional inventory tracking</p>
  </div>

  <!-- Cards Section -->
  <div class="container-section">
    <?php if (isset($_SESSION["username"])): ?>
      <div class="card-custom">
        <i class="fa-solid fa-user"></i>
        <h3>Welcome</h3>
        <p><?php echo htmlspecialchars($_SESSION["username"]); ?></p>
        <a href="dashboard.php"><i class="fa-solid fa-chart-line"></i> Dashboard</a>
      </div>
      <div class="card-custom">
        <i class="fa-solid fa-right-from-bracket"></i>
        <h3>Logout</h3>
        <p>End your session securely</p>
        <a href="logout.php"><i class="fa-solid fa-lock"></i> Logout</a>
      </div>
    <?php else: ?>
      <div class="card-custom">
        <i class="fa-solid fa-right-to-bracket"></i>
        <h3>Login</h3>
        <p>Access your account securely</p>
        <a href="login.php"><i class="fa-solid fa-key"></i> Login</a>
      </div>
      <div class="card-custom">
        <i class="fa-solid fa-user-plus"></i>
        <h3>Sign Up</h3>
        <p>Create your account in minutes</p>
        <a href="signup.php"><i class="fa-solid fa-pen"></i> Sign Up</a>
      </div>
    <?php endif; ?>
  </div>

  <!-- Footer -->
  <div class="footer">
    <p>© <?php echo date("Y"); ?> Mattress Stock System | Developed by Kelvin</p>
  </div>
</body>
</html>
