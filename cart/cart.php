<?php
session_start();
include('../login_register/config.php');

// Ensure the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login_register/login_register.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Add to Cart functionality
if (isset($_POST['action']) && $_POST['action'] == 'add') {
    $product_id = intval($_POST['product_id']);
    $quantity = intval($_POST['quantity']); // Get the specified quantity

    // Check if the user already has a cart
    $sql = "SELECT cart_id FROM cart_user WHERE user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // If the user has a cart, get the cart_id
        $cart_user = $result->fetch_assoc();
        $cart_id = $cart_user['cart_id'];
    } else {
        // If the user doesn't have a cart, create one
        $sql = "INSERT INTO cart_user (user_id) VALUES (?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('i', $user_id);
        $stmt->execute();
        $cart_id = $stmt->insert_id;
    }

    // Check if the product is already in the cart
    $sql = "SELECT * FROM cart WHERE user_id = ? AND product_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('ii', $user_id, $product_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // If the product is already in the cart, update the quantity and total price
        $sql = "UPDATE cart SET quantity = quantity + ?, totalprice = totalprice + (SELECT price * ? FROM product_table WHERE product_id = ?) WHERE user_id = ? AND product_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('iiiii', $quantity, $quantity, $product_id, $user_id, $product_id);
        $stmt->execute();
    } else {
        // If the product is not in the cart, insert it
        $sql = "INSERT INTO cart (cart_id, product_id, user_id, quantity, totalprice) 
                SELECT ?, ?, ?, ?, price * ? FROM product_table WHERE product_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('iiiii', $cart_id, $product_id, $user_id, $quantity, $quantity, $product_id);
        $stmt->execute();
    }

    // Redirect to cart page
    header('Location: cart.php');
    exit();
}

// Handle Checkout
if (isset($_POST['action']) && $_POST['action'] == 'checkout') {
    // Check if the user has bank account information
    $sql = "SELECT * FROM bankcard_info WHERE user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // User has bank account information, proceed to success page and insert transaction
        $sql = "SELECT * FROM cart WHERE user_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('i', $user_id);
        $stmt->execute();
        $cart_items = $stmt->get_result();

        $total_quantity = 0;
        $total_price = 0;

        while ($item = $cart_items->fetch_assoc()) {
            $total_quantity += $item['quantity'];
            $total_price += $item['totalprice'];
        }

        // Insert transaction into transaction table
        $sql = "INSERT INTO transaction_table (user_id, cart_id, total_quantity, total_price) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('iiid', $user_id, $cart_id, $total_quantity, $total_price);
        $stmt->execute();

        header('Location: ../success/success.php');
        exit();
    } else {
        // No bank account information, redirect to payment option page
        header('Location: ../payment_01/payment_option.php');
        exit();
    }
}

// Fetch Cart Items
$sql = "SELECT product_table.product_name, product_table.product_image, cart.quantity, cart.totalprice 
        FROM cart 
        JOIN product_table ON cart.product_id = product_table.product_id 
        WHERE cart.user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $user_id);
$stmt->execute();
$cart_items = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Cart</title>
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
    <!-- Cart -->
    <section class="cart-container container">
        <a href="index.php" class="back-homepage">
            <i class="bx bx-chevron-left"></i>
            <span>Back To Home</span>
        </a>
        <h2 class="cart-s-title">Shopping Cart</h2>
        <div class="cart-box">
            <div class="cart-data">
                <table>
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Quantity</th>
                            <th>Total Price</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($item = $cart_items->fetch_assoc()): ?>
                            <tr>
                                <td>
                                    <img src="../post/<?php echo htmlspecialchars($item['product_image']); ?>" alt="<?php echo htmlspecialchars($item['product_name']); ?>" style="width:50px;height:auto;">
                                    <?php echo htmlspecialchars($item['product_name']); ?>
                                </td>
                                <td><?php echo htmlspecialchars($item['quantity']); ?></td>
                                <td>$<?php echo htmlspecialchars($item['totalprice']); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            <div class="cart-t">
                <?php
                // Calculate total price
                $sql = "SELECT SUM(totalprice) AS total FROM cart WHERE user_id = ?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param('i', $user_id);
                $stmt->execute();
                $total_result = $stmt->get_result();
                $total = $total_result->fetch_assoc()['total'];
                ?>
                <div id="cartTotal">Total: $<?php echo $total; ?></div>
                <form action="cart.php" method="post">
                    <input type="hidden" name="action" value="checkout">
                    <button type="submit" class="checkout-btn">Checkout</button>
                </form>
            </div>
        </div>
    </section>
    <!-- Link To JS -->
    <script src="js/main.js"></script>
    <script src="js/cart.js"></script>
</body>
</html>
