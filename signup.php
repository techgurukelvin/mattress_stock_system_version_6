<?php
require_once "config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $password = password_hash(trim($_POST["password"]), PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (username, password) VALUES (?, ?)";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param("ss", $username, $password);
    if ($stmt->execute()) {
        header("Location: login.php");
        exit();
    } else {
        $error = "⚠️ Username already exists.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Sign Up | Mattress Stock System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #1cc88a, #2c9faf);
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      font-family: 'Segoe UI', sans-serif;
    }
    .signup-card {
      background: rgba(255, 255, 255, 0.95);
      border-radius: 15px;
      box-shadow: 0px 6px 20px rgba(0,0,0,0.2);
      width: 400px;
      padding: 30px;
      animation: fadeIn 0.6s ease-in-out;
    }
    .signup-card h3 {
      font-weight: bold;
      color: #1cc88a;
      text-align: center;
      margin-bottom: 10px;
    }
    .form-control {
      border-radius: 30px;
      padding-left: 40px;
    }
    .input-icon {
      position: absolute;
      left: 15px;
      top: 10px;
      color: #6c757d;
    }
    .input-group {
      position: relative;
    }
    .btn-custom {
      border-radius: 30px;
      padding: 10px;
      font-weight: bold;
    }
    .login-link {
      margin-top: 15px;
      text-align: center;
    }
    .login-link a {
      color: #1cc88a;
      text-decoration: none;
      font-weight: 600;
    }
    .login-link a:hover {
      text-decoration: underline;
    }
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-20px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body>
  <div class="signup-card">
    <h3><i class="fa-solid fa-user-plus"></i> Create Account</h3>
    <p class="text-center text-muted">Join Mattress Stock System</p>

    <?php if (!empty($error)): ?>
      <div class="alert alert-danger text-center"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="post">
      <div class="mb-3 input-group">
        <span class="input-icon"><i class="fa fa-user"></i></span>
        <input type="text" name="username" class="form-control" placeholder="Choose a username" required>
      </div>
      <div class="mb-3 input-group">
        <span class="input-icon"><i class="fa fa-lock"></i></span>
        <input type="password" name="password" class="form-control" placeholder="Create a password" required>
      </div>
      <button type="submit" class="btn btn-success w-100 btn-custom">
        <i class="fa fa-user-check"></i> Sign Up
      </button>
    </form>

    <div class="login-link">
      <p>Already have an account? <a href="login.php">Login here</a></p>
    </div>
  </div>
</body>
</html>
