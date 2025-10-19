<?php
session_start();
require_once "config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];

    $sql = "SELECT * FROM users WHERE username=?";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row["password"])) {
            $_SESSION["user_id"] = $row["id"];
            $_SESSION["username"] = $row["username"];
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Invalid password.";
        }
    } else {
        $error = "No user found.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login | Mattress Stock System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #4e73df, #1cc88a);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Segoe UI', sans-serif;
        }
        .login-card {
            background: rgba(255,255,255,0.95);
            border-radius: 15px;
            box-shadow: 0px 6px 20px rgba(0,0,0,0.2);
            width: 380px;
            padding: 30px;
            animation: fadeIn 0.6s ease-in-out;
        }
        .login-card h3 {
            font-weight: bold;
            color: #4e73df;
            text-align: center;
            margin-bottom: 20px;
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
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <div class="login-card">
        <h3><i class="fa-solid fa-bed"></i> Mattress Stock System</h3>
        <p class="text-center text-muted">Please login to continue</p>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger text-center"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3 input-group">
                <span class="input-icon"><i class="fa fa-user"></i></span>
                <input type="text" name="username" class="form-control" placeholder="Enter your username" required>
            </div>
            <div class="mb-3 input-group">
                <span class="input-icon"><i class="fa fa-lock"></i></span>
                <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
            </div>
            <button type="submit" class="btn btn-primary w-100 btn-custom">
                <i class="fa fa-sign-in-alt"></i> Login
            </button>
        </form>
    </div>
</body>
</html>
