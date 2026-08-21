<?php
session_start();
include('../login_register/config.php');

// Fetch distinct categories for the navbar
$category_sql = "SELECT DISTINCT category_name FROM product_table";
$category_result = $conn->query($category_sql);

// Handle category selection from URL parameter
$selected_category = isset($_GET['category']) ? $_GET['category'] : 'All';

// Prepare the SQL query based on selected category
if ($selected_category == 'All') {
    $sql = "SELECT product_id, product_name, product_description, quantity, price, category_name, product_image FROM product_table";
} else {
    $sql = "SELECT product_id, product_name, product_description, quantity, price, category_name, product_image FROM product_table WHERE category_name = ?";
}

$stmt = $conn->prepare($sql);
if ($selected_category != 'All') {
    $stmt->bind_param('s', $selected_category);
}
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>UniCycle</title>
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
            <a href="../marketplace_01/index.php" class="logo">UniCycle</a>
            <!-- Navbar -->
            <div class="navbar">
                <a href="index.php?category=All" class="nav-link">All</a>
                <?php
                if ($category_result->num_rows > 0) {
                    while($category_row = $category_result->fetch_assoc()) {
                        $category_name = $category_row['category_name'];
                        echo "<a href='index.php?category=" . urlencode($category_name) . "' class='nav-link'>" . htmlspecialchars($category_name) . "</a>";
                    }
                }
                ?>
            </div>
            
            <!-- Cart-Icon -->
            <a href="cart.php">
                <i class="bx bx-shopping-bag" id="cart-icon" data-quantity="0"></i>
            </a>
        </div>
    </header>
    <!-- Home -->
    <section class="home" id="home">
        <div class="home-img container">
            <img src="images/Picture1.png" alt="" style="height: 500px"/>
        </div>
    </section>
    <!-- Products -->
    <section class="products container" id="products">
        <!-- Heading -->
        <h2 class="heading">Discover Product</h2>
        <!-- Products Container -->
        <div class="product-container" id="productList">
            <?php
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<div class='product'>";
                    echo "<a href='item_description.php?id=" . $row["product_id"] . "'>";
                    echo "<img src='../post/" . htmlspecialchars($row["product_image"]) . "' alt='" . htmlspecialchars($row["product_name"]) . "' style='width:100px;height:auto;'>";
                    echo "<h3>" . htmlspecialchars($row["product_name"]) . "</h3>";
                    echo "<p>" . htmlspecialchars($row["product_description"]) . "</p>";
                    echo "<p>Quantity: " . htmlspecialchars($row["quantity"]) . "</p>";
                    echo "<p>Price: $" . htmlspecialchars($row["price"]) . "</p>";
                    echo "<p>Category: " . htmlspecialchars($row["category_name"]) . "</p>";
                    echo "</a>";
                    echo "</div>";
                }
            } else {
                echo "0 results";
            }
            $conn->close();
            ?>
        </div>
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
