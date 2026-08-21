<?php 
$db_server = "localhost";
$db_user = "root";
$db_password = "";

// Create a connection
$conn = new mysqli($db_server, $db_user, $db_password);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database if it doesn't exist
$sql = "CREATE DATABASE IF NOT EXISTS userdata";
if ($conn->query($sql) == FALSE) {
    die("Error creating database: " . $conn->error);
}

// Select the database
$db_name = "userdata";
$conn = new mysqli($db_server, $db_user, $db_password, $db_name);

// SQL statement to create the user table
$sql = "CREATE TABLE IF NOT EXISTS user (
    user_id INT PRIMARY KEY AUTO_INCREMENT,
    user_name VARCHAR(128) NOT NULL,
    date_of_birth DATE NOT NULL,
    gender VARCHAR(10) NOT NULL,
    school_finish_year INT NOT NULL,
    school VARCHAR(100) NOT NULL,
    course VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    mobile VARCHAR(15) NOT NULL,
    user_password VARCHAR(255) NOT NULL,
    user_image VARCHAR(255) NULL,
    user_address VARCHAR(255) NULL,
    user_type VARCHAR(10) NULL,
    postal_code VARCHAR(10) NULL,
    time_created DATETIME DEFAULT CURRENT_TIMESTAMP
)";

// Execute the query and check for errors
if ($conn->query($sql) === FALSE) {
    die("Error creating 'user' table: " . $conn->error);
}

// SQL statement to create the bankcard_info table
$sql = "CREATE TABLE IF NOT EXISTS bankcard_info (
    card_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT UNIQUE,
    bankcard_number VARCHAR(255),
    bankcard_name VARCHAR(128),
    bankcard_date VARCHAR(10),
    bankcard_ccv VARCHAR(4),
    FOREIGN KEY (user_id) REFERENCES user(user_id) ON DELETE CASCADE
)";

// Execute the query and check for errors
if ($conn->query($sql) === FALSE) {
    die("Error creating 'bankcard_info' table: " . $conn->error);
}

// SQL statement to create the product_table table
$sql = "CREATE TABLE IF NOT EXISTS product_table (
    product_id INT AUTO_INCREMENT PRIMARY KEY,
    product_name VARCHAR(255) NOT NULL,
    product_description TEXT,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    category_name VARCHAR(255) NOT NULL,
    product_image VARCHAR(255),
    user_id INT NULL,
    FOREIGN KEY (user_id) REFERENCES user(user_id) ON DELETE CASCADE
)";

// Execute the query and check for errors
if ($conn->query($sql) === FALSE) {
    die("Error creating 'product_table' table: " . $conn->error);
}

// Insert product data into product_table
$products = [
    ['SP SHIRT', 'used one year', 1, 10.00, 'CLOTHES', 'images/cloth1.jpeg'],
    ['SP SHIRT 2', 'used two years', 2, 20.00, 'CLOTHES', 'images/cloth2.jpg'],
    ['English', 'used two years', 2, 30.00, 'BOOKS', 'images/book1.png'],
    ['Physics', 'used two years', 2, 40.00, 'BOOKS', 'images/book2.png'],
    ['Chemistry', 'last year', 2, 50.00, 'BOOKS', 'images/book3.png'],
    ['Soldering', 'last year', 2, 100.00, 'TECHS', 'images/tech1.jpg']
];

foreach ($products as $product) {
    $product_name = $product[0];
    $product_description = $product[1];
    $quantity = $product[2];
    $price = $product[3];
    $category_name = $product[4];
    $product_image = $product[5];

    // Check if the product already exists
    $check_sql = "SELECT * FROM product_table WHERE product_name = ? AND product_description = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("ss", $product_name, $product_description);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();

    if ($check_result->num_rows == 0) {
        // Product does not exist, insert new record
        $insert_sql = "INSERT INTO product_table (product_name, product_description, quantity, price, category_name, product_image) VALUES (?, ?, ?, ?, ?, ?)";
        $insert_stmt = $conn->prepare($insert_sql);
        $insert_stmt->bind_param("ssidss", $product_name, $product_description, $quantity, $price, $category_name, $product_image);

        if ($insert_stmt->execute() === FALSE) {
            die("Error inserting product: " . $insert_stmt->error);
        }
    }

    $check_stmt->close();
}

// Create 'cart_user' table
$sql = "CREATE TABLE IF NOT EXISTS cart_user (
    cart_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    FOREIGN KEY (user_id) REFERENCES user(user_id)
)";
if ($conn->query($sql) === FALSE) {
    die("Error creating 'cart_user' table: " . $conn->error);
}

// SQL statement to create the product_user table
$sql = "CREATE TABLE IF NOT EXISTS product_user (
    cart_id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    user_id INT NOT NULL,
    FOREIGN KEY (product_id) REFERENCES product_table(product_id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES user(user_id) ON DELETE CASCADE
)";

// Execute the query and check for errors
if ($conn->query($sql) === FALSE) {
    die("Error creating 'product_user' table: " . $conn->error);
}

// Create 'transaction' table
$sql = "CREATE TABLE IF NOT EXISTS transaction_table (
    transaction_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    cart_id INT,
    total_quantity INT NOT NULL,
    total_price DECIMAL(10,2) NOT NULL,
    transaction_time DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES user(user_id),
    FOREIGN KEY (cart_id) REFERENCES cart_user(cart_id)
)";
if ($conn->query($sql) === FALSE) {
    die("Error creating 'transaction' table: " . $conn->error);
}

// Create 'cart' table
$sql = "CREATE TABLE IF NOT EXISTS cart (
    cart_id INT,
    product_id INT,
    user_id INT,
    quantity INT NOT NULL,
    totalprice DECIMAL(7,2) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (cart_id, product_id),
    FOREIGN KEY (user_id) REFERENCES user(user_id),
    FOREIGN KEY (product_id) REFERENCES product_table(product_id),
    FOREIGN KEY (cart_id) REFERENCES cart_user(cart_id)
)";
if ($conn->query($sql) === FALSE) {
    die("Error creating 'cart' table: " . $conn->error);
}

// Test user data insertion
$user_name = "Test User";
$date_of_birth = "2000-01-01";
$gender = "male";
$school_finish_year = 2020;
$school = "School of Business";
$course = "Business";
$email = "testuser@example.com";
$mobile = "90000000";
$user_password = password_hash("changeme123", PASSWORD_DEFAULT); //hash passwords

$stmt = $conn->prepare("SELECT user_id FROM user WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows == 0) {
    // User does not exist, insert new record
    $stmt->close();
    $stmt = $conn->prepare("INSERT INTO user (user_name, date_of_birth, gender, school_finish_year, school, course, email, mobile, user_password) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssssss", $user_name, $date_of_birth, $gender, $school_finish_year, $school, $course, $email, $mobile, $user_password);

    if ($stmt->execute()) {
      //  echo "New record created successfully";
    } else {
      //  echo "Error: " .
       $stmt->error;
    }
} else {
    //echo "User already exists. Skipping insertion.";
}

?>