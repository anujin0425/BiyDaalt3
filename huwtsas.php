<?php
require_once 'config.php';

// Handle add to cart
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_to_cart'])) {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit();
    }
    
    $product_id = $_POST['product_id'];
    $user_id = $_SESSION['user_id'];
    
    // Check if product already in cart
    $stmt = $conn->prepare("SELECT id, quantity FROM cart WHERE user_id = ? AND product_id = ?");
    $stmt->bind_param("ii", $user_id, $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        // Update quantity
        $row = $result->fetch_assoc();
        $new_quantity = $row['quantity'] + 1;
        $stmt = $conn->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
        $stmt->bind_param("ii", $new_quantity, $row['id']);
        $stmt->execute();
    } else {
        // Insert new item
        $stmt = $conn->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, 1)");
        $stmt->bind_param("ii", $user_id, $product_id);
        $stmt->execute();
    }
    
    header('Location: huwtsas.php');
    exit();
}

// Get products
$result = $conn->query("SELECT * FROM products WHERE category = 'huwtsas'");

$user_count = getUserCount($conn);
$cart_count = getCartCount($conn);
?>
<!DOCTYPE html>
<html lang="mn">
<head>
    <title>Хувцас - Online Shop</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        .card-img-top {
            height: 300px;          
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
    <header>
        <nav class="navbar navbar-expand-lg navbar-light bg-light">
            <div class="container-fluid">
                <a class="navbar-brand fw-bold" href="#" style="font-size: 2rem;">Шилдэг загваруud</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                    <ul class="navbar-nav">
                        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                        <li class="nav-item"><a class="nav-link active" href="huwtsas.php" style="text-decoration: underline;">Хувцас</a></li>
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
                            <li class="nav-item"><a class="nav-link" href="logout.php">Гарах</a></li>
                        <?php else: ?>
                            <li class="nav-item"><a class="nav-link" href="login.php">Нэвтрэх</a></li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </nav>
    </header>
    
    <div class="album py-5 bg-body-tertiary">
        <div class="container">
            <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-3">
                <?php while ($product = $result->fetch_assoc()): ?>
                <div class="col">
                    <div class="card shadow-sm">
                        <img src="<?php echo htmlspecialchars($product['image']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($product['name']); ?>">
                        <div class="card-body">
                            <p class="card-text">
                                <?php echo htmlspecialchars($product['description']); ?>
                                <strong><?php echo number_format($product['price']); ?>₮</strong>
                            </p>
                            <form method="POST" action="">
                                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                <button type="submit" name="add_to_cart" class="btn btn-primary w-100">
                                    🛒 Сагсанд нэмэх
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>

    <footer>
        <p>Манайхыг сонгосонд баярлалаа. © 2025 Online Shop | Нийт хэрэглэгчид: <?php echo $user_count; ?></p>
    </footer>
</body>
</html>