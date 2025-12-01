<?php
require_once 'config.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Validation
    if (empty($username) || empty($email) || empty($password)) {
        $error = 'Бүх талбарыг бөглөнө үү!';
    } elseif ($password !== $confirm_password) {
        $error = 'Нууц үг таарахгүй байна!';
    } elseif (strlen($password) < 6) {
        $error = 'Нууц үг хамгийн багадаа 6 тэмдэгт байх ёстой!';
    } else {
        // Check if username or email already exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $error = 'Хэрэглэгчийн нэр эсвэл имэйл аль хэдийн бүртгэгдсэн байна!';
        } else {
            // Hash password and insert user
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $username, $email, $hashed_password);
            
            if ($stmt->execute()) {
                $success = 'Амжилттай бүртгэгдлээ! Нэвтрэх хэсэгт очно уу.';
            } else {
                $error = 'Бүртгэл үүсгэхэд алдаа гарлаа!';
            }
        }
    }
}

$user_count = getUserCount($conn);
?>
<!DOCTYPE html>
<html lang="mn">
<head>
    <title>Бүртгүүлэх - Online Shop</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .register-container {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .register-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            padding: 40px;
            max-width: 450px;
            width: 100%;
        }
        .register-card h2 {
            color: #667eea;
            margin-bottom: 30px;
            text-align: center;
        }
        footer {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: auto;
        }
    </style>
</head>
<body>
    <div class="register-container">
        <div class="register-card">
            <h2>Бүртгүүлэх</h2>
            
            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="mb-3">
                    <label for="username" class="form-label">Хэрэглэгчийн нэр</label>
                    <input type="text" class="form-control" id="username" name="username" required>
                </div>
                
                <div class="mb-3">
                    <label for="email" class="form-label">Имэйл хаяг</label>
                    <input type="email" class="form-control" id="email" name="email" required>
                </div>
                
                <div class="mb-3">
                    <label for="password" class="form-label">Нууц үг</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>
                
                <div class="mb-3">
                    <label for="confirm_password" class="form-label">Нууц үг давтах</label>
                    <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                </div>
                
                <button type="submit" class="btn btn-primary w-100">Бүртгүүлэх</button>
                
                <div class="text-center mt-3">
                    <p>Аль хэдийн бүртгэлтэй юу? <a href="login.php">Нэвтрэх</a></p>
                </div>
            </form>
        </div>
    </div>
    
    <footer>
        <p>Манайхыг сонгосонд баярлалаа. © 2025 Online Shop | Нийт хэрэглэгчид: <?php echo $user_count; ?></p>
    </footer>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>