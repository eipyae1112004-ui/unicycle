<?php
session_start();
include('../login_register/config.php');

// Get the product ID from the URL
$product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Fetch product details based on the product ID
$sql = "SELECT product_name, product_description, quantity, price, category_name, product_image FROM product_table WHERE product_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $product_id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>UniCycle - <?php echo htmlspecialchars($product['product_name']); ?></title>
    <!-- Link To CSS -->
    <link rel="stylesheet" href="style.css" />
    <!-- Box Icons -->
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet" />
</head>
<body>
    <!-- Header -->
    <header>
        <!-- Nav -->
        <div class="nav container">
            <!-- Menu Icon -->
            <i class="bx bx-menu" id="menu-icon"></i>
            <!-- Logo -->
            <a href="index.php" class="logo">UniCycle</a>
            <!-- Navbar -->
            <div class="navbar">
                <a href="index.php#products" class="nav-link">All</a>
                <a href="index.php#products" class="nav-link">Books</a>
                <a href="#" class="nav-link">Techs</a>
                <a href="#" class="nav-link">Clothes</a>
            </div>
            <!-- Cart-Icon -->
            <a href="cart.php">
                <i class="bx bx-shopping-bag" id="cart-icon" data-quantity="0"></i>
            </a>
        </div>
    </header>
    <!-- Item Description -->
    <section class="item-description container">
        <?php if ($product): ?>
            <div class="product-detail">
                <img src="../post/<?php echo htmlspecialchars($product['product_image']); ?>" alt="<?php echo htmlspecialchars($product['product_name']); ?>" style="width:300px;height:auto;">
                <h1><?php echo htmlspecialchars($product['product_name']); ?></h1>
                <p><?php echo htmlspecialchars($product['product_description']); ?></p>
                <p>Quantity: <?php echo htmlspecialchars($product['quantity']); ?></p>
                <p>Price: $<?php echo htmlspecialchars($product['price']); ?></p>
                <p>Category: <?php echo htmlspecialchars($product['category_name']); ?></p>
                <form action="../cart/cart.php" method="post">
                    <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
                    <input type="hidden" name="action" value="add">
                    <button type="submit" name="add" class="btn">Add to Cart</button>
                </form>
            </div>
        <?php else: ?>
            <p>Product not found.</p>
        <?php endif; ?>
    </section>
    <!-- Footer -->
    <div class="footer" id="footer">
        <div class="footer-c container">
            <div class="footer-box">
                <h2>UniCycle</h2>
                <div class="social">
                    <a href="#"><i class="bx bxl-instagram"></i></a>
                    <a href="#"><i class="bx bxl-facebook"></i></a>
                    <a href="#"><i class="bx bxl-whatsapp"></i></a>
                </div>
            </div>
            <div class="footer-box">
                <h3>Help</h3>
                <a href="#">Contact Us</a>
                <a href="#">Faq</a>
                <a href="#">Shipment</a>
                <a href="#">Payment</a>
                <a href="#">Track Your Order</a>
                <a href="#">Return Your Order</a>
            </div>
            <div class="footer-box">
                <h3>Legal Info</h3>
                <a href="#">Privacy Policy</a>
                <a href="#">Terms & Condition</a>
                <a href="#">Return Policy</a>
                <a href="#">Comunity</a>
                <a href="#">Get Card</a>
            </div>
        </div>
        <p class="copyright container">&#169 UniCycle By 2023 SP students</p>
    </div>
</body>
</html>
