<?php
include("./config.php");
session_start();

$error = null;
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['username']) && isset($_POST['password'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];    
    try {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :username");
        $stmt->bindParam(':username', $username);
        $stmt->execute();       
        if ($stmt->rowCount() > 0) {
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_name'] = $user['username'];
                
                if (isset($_POST['remember'])) {
                    $token = bin2hex(random_bytes(32));
                    $expire = time() + 30 * 24 * 60 * 60;
                    
                    $updateStmt = $pdo->prepare("UPDATE users SET remember_token = :token WHERE id = :id");
                    $updateStmt->execute(['token' => $token, 'id' => $user['id']]);
                    
                    setcookie('remember_token', $token, $expire, "/");
                }                
                header("Location: projet.php");
                exit();
            } else {
                $error = "Incorrect username or password";
            }
        } else {
            $error = "Incorrect username or password";
        }
    } catch (PDOException $e) {
        $error = "Connection error: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login | Project</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #3b3b98, #6dd5ed);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px;
        }

        .login-container {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
            max-width: 400px;
            width: 100%;
            color: #fff;
        }

        .login-container h2 {
            font-weight: 700;
        }

        .form-label {
            color: #f1f1f1;
        }

        .form-control {
            background-color: rgba(255,255,255,0.1);
            border: none;
            border-radius: 10px;
            color: #fff;
        }

        .form-control:focus {
            background-color: rgba(255,255,255,0.2);
            box-shadow: 0 0 0 0.2rem rgba(255,255,255,0.25);
        }

        .btn-primary {
            background: #4e54c8;
            border: none;
            font-weight: bold;
        }

        .btn-primary:hover {
            background: #3743a3;
        }

        .form-check-label {
            color: #e0e0e0;
        }

        .register-link {
            color: #fff;
            text-decoration: underline;
        }

        .alert {
            background-color: rgba(255, 0, 0, 0.2);
            border: none;
            color: #fff;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h2 class="text-center mb-4">Welcome Back 👋</h2>

        <?php if ($error): ?>
            <div class="alert alert-danger text-center"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>


        <form method="POST" action="login.php">
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" class="form-control" id="username" name="username" placeholder="e.g. john doe" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label d-flex justify-content-between">
                    <span>Password</span>
                    <a href="#" class="text-light" style="font-size: 0.9em;">Forgot?</a>
                </label>
                <input type="password" class="form-control" id="password" name="password" placeholder="********" required>
            </div>
            <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input" id="remember" name="remember">
                <label class="form-check-label" for="remember">Keep me logged in</label>
            </div>
            <button type="submit" class="btn btn-primary w-100">Login Now</button>
        </form>

        <p class="text-center mt-4">
            Not a member yet? <a href="register.php" class="register-link">Register</a>
        </p>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://kit.fontawesome.com/yourkitid.js" crossorigin="anonymous"></script>
</body>
</html>
