<?php
require_once 'config.php';

$user_count = getUserCount($conn);
$cart_count = getCartCount($conn);
?>
<!DOCTYPE html>
<html lang="mn">
<head>
    <title>Anu Online Shop</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        .carousel-item img {
            width: 100%;
            height: 400px;           
            object-fit: contain;       
        }
        .carousel-control-prev-icon,
        .carousel-control-next-icon {
            background-color: rgba(0, 0, 0, 0.6);  
            border-radius: 50%;                 
        }
        footer {
            text-align: center;
            font-family: 'Trebuchet MS', 'Lucida Sans Unicode', 'Lucida Grande', 'Lucida Sans', Arial, sans-serif;  
            margin-top: 100px;
        }
        .cart-badge {
            position: relative;
            top: -10px;
            left: -5px;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="#" style="font-size: 2rem;">Online shop</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link active" href="index.php" style="text-decoration: underline;">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="huwtsas.php">Хувцас</a></li>
                    <li class="nav-item"><a class="nav-link" href="makeup.php">Make-up</a></li>
                    <li class="nav-item"><a class="nav-link" href="bag.php">Цүнх</a></li>
                    <?php if (isLoggedIn()): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="cart.php">
                                🛒 Сагс 
                                <?php if ($cart_count > 0): ?>
                                    <span class="badge bg-danger cart-badge"><?php echo $cart_count; ?></span>
                                <?php endif; ?>
                            </a>
                        </li>
                        <li class="nav-item"><a class="nav-link" href="logout.php">Гарах (<?php echo $_SESSION['username']; ?>)</a></li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link" href="login.php">Нэвтрэх</a></li>
                        <li class="nav-item"><a class="nav-link" href="register.php">Бүртгүүлэх</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <div id="demo" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#demo" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#demo" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#demo" data-bs-slide-to="2"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <a href="huwtsas.php"><img src="download (12).jpg" alt="Хувцас" class="d-block"></a>
            </div>
            <div class="carousel-item">
                <a href="makeup.php"><img src="download (13).jpg" alt="Make-up" class="d-block"></a>
            </div>
            <div class="carousel-item">
                <a href="bag.php"><img src="download (11).jpg" alt="Цүнх" class="d-block"></a>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#demo" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#demo" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>

    <div class="container my-5">
        <div class="row text-center">
            <div class="col-md-6 d-flex justify-content-center align-items-center mb-4 mb-md-0">
                <img src="delivery.png" alt="Delivery" class="me-3" style="width: 50px; height: 50px;">
                <div>
                    <h5 class="fw-bold">Түргэн хүргэлтийн үйлчилгээ</h5>
                    <p class="text-muted mb-0">Захиалснаас хойш ердөө 24-48 цагийн дотор таны гарт!</p>
                </div>
            </div>
            <div class="col-md-6 d-flex justify-content-center align-items-center">
                <img src="payment.png" alt="Payment" class="me-3" style="width: 50px; height: 50px;">
                <div>
                    <h5 class="fw-bold">Төлбөрийн үйлчилгээ</h5>
                    <p class="text-muted mb-0">Онлайн банк, QPay, зээлийн бүх төрлийн апп-аар төлөх боломжтой!</p>
                </div>
            </div>
        </div>
    </div>

    <footer>
        <p>Манайхыг сонгосонд баярлалаа. © 2025 Online Shop | Нийт хэрэглэгчид: <?php echo $user_count; ?></p>
    </footer>
</body>
</html>