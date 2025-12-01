<?php
require_once 'config.php';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// Handle remove from cart
if (isset($_GET['remove'])) {
    $cart_id = $_GET['remove'];
    $stmt = $conn->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $cart_id, $user_id);
    $stmt->execute();
    header('Location: cart.php');
    exit();
}

// Handle update quantity
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_cart'])) {
    $cart_id = $_POST['cart_id'];
    $quantity = max(1, intval($_POST['quantity']));
    
    $stmt = $conn->prepare("UPDATE cart SET quantity = ? WHERE id = ? AND user_id = ?");
    $stmt->bind_param("iii", $quantity, $cart_id, $user_id);
    $stmt->execute();
    header('Location: cart.php');
    exit();
}

// Handle checkout
if (isset($_POST['checkout'])) {
    // Clear cart
    $stmt = $conn->prepare("DELETE FROM cart WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    
    $success_message = "Захиалга амжилттай баталгаажлаа! Удахгүй холбогдох болно.";
}

// Get cart items
$stmt = $conn->prepare("
    SELECT c.id as cart_id, c.quantity, p.id, p.name, p.description, p.price, p.image 
    FROM cart c 
    JOIN products p ON c.product_id = p.id 
    WHERE c.user_id = ?
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$cart_items = [];
$total = 0;
while ($row = $result->fetch_assoc()) {
    $cart_items[] = $row;
    $total += $row['price'] * $row['quantity'];
}

$user_count = getUserCount($conn);
$cart_count = getCartCount($conn);
?>
<!DOCTYPE html>
<html lang="mn">
<head>
    <title>Сагс - Online Shop</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        .cart-item-img {
            width: 100px;
            height: 100px;
            object-fit: contain;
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
            <a class="navbar-brand fw-bold" href="#" style="font-size: 2rem;">🛒 Миний сагс</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="huwtsas.php">Хувцас</a></li>
                    <li class="nav-item"><a class="nav-link" href="makeup.php">Make-up</a></li>
                    <li class="nav-item"><a class="nav-link" href="bag.php">Цүнх</a></li>
                    <li class="nav-item">
                        <a class="nav-link active" href="cart.php" style="text-decoration: underline;">
                            🛒 Сагс 
                            <?php if ($cart_count > 0): ?>
                                <span class="badge bg-danger cart-badge"><?php echo $cart_count; ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="logout.php">Гарах</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container my-5">
        <?php if (isset($success_message)): ?>
            <div class="alert alert-success"><?php echo $success_message; ?></div>
        <?php endif; ?>

        <?php if (empty($cart_items)): ?>
            <div class="alert alert-info text-center">
                <h4>Таны сагс хоосон байна</h4>
                <p>Дэлгүүр үзэх <a href="index.php">энд дарна уу</a></p>
            </div>
        <?php else: ?>
            <div class="row">
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header">
                            <h5>Сагсан дахь бараанууд (<?php echo count($cart_items); ?>)</h5>
                        </div>
                        <div class="card-body">
                            <?php foreach ($cart_items as $item): ?>
                            <div class="row mb-3 pb-3 border-bottom">
                                <div class="col-md-2">
                                    <img src="<?php echo htmlspecialchars($item['image']); ?>" class="cart-item-img" alt="<?php echo htmlspecialchars($item['name']); ?>">
                                </div>
                                <div class="col-md-4">
                                    <h6><?php echo htmlspecialchars($item['name']); ?></h6>
                                    <p class="text-muted small"><?php echo htmlspecialchars(substr($item['description'], 0, 50)); ?>...</p>
                                </div>
                                <div class="col-md-2">
                                    <form method="POST" action="">
                                        <input type="hidden" name="cart_id" value="<?php echo $item['cart_id']; ?>">
                                        <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" min="1" class="form-control" style="width: 80px;">
                                        <button type="submit" name="update_cart" class="btn btn-sm btn-secondary mt-1">Шинэчлэх</button>
                                    </form>
                                </div>
                                <div class="col-md-2">
                                    <strong><?php echo number_format($item['price'] * $item['quantity']); ?>₮</strong>
                                </div>
                                <div class="col-md-2">
                                    <a href="?remove=<?php echo $item['cart_id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Устгах уу?')">Устгах</a>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-header">
                            <h5>Нийт дүн</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-2">
                                <span>Барааны үнэ:</span>
                                <strong><?php echo number_format($total); ?>₮</strong>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Хүргэлт:</span>
                                <strong>Үнэгүй</strong>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between mb-3">
                                <strong>Нийт:</strong>
                                <strong class="text-primary" style="font-size: 1.5rem;"><?php echo number_format($total); ?>₮</strong>
                            </div>
                            <form method="POST" action="">
                                <button type="submit" name="checkout" class="btn btn-success w-100" onclick="return confirm('Захиалга баталгаажуулах уу?')">
                                    Захиалга өгөх
                                </button>
                            </form>
                            <a href="index.php" class="btn btn-outline-primary w-100 mt-2">Үргэлжлүүлэн худалдан авах</a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <footer>
        <p>Манайхыг сонгосонд баярлалаа. © 2025 Online Shop | Нийт хэрэглэгчид: <?php echo $user_count; ?></p>
    </footer>
</body>
</html>