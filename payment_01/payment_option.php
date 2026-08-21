<?php
session_start();
include('../login_register/config.php');

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$user_id = $_SESSION['user_id'];

// Retrieve user data
$user_sql = "SELECT * FROM user WHERE user_id=?";
$user_stmt = $conn->prepare($user_sql);
$user_stmt->bind_param("i", $user_id);
$user_stmt->execute();
$user_data = $user_stmt->get_result()->fetch_assoc();
$user_stmt->close();

// Retrieve bank card data
$bank_sql = "SELECT * FROM bankcard_info WHERE user_id=?";
$bank_stmt = $conn->prepare($bank_sql);
$bank_stmt->bind_param("i", $user_id);
$bank_stmt->execute();
$bank_result = $bank_stmt->get_result();
$bank_data = $bank_result ? $bank_result->fetch_assoc() : null;
$bank_stmt->close();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['confirm'])) {
    // Retrieve form data
    $bankcard_number = $_POST['bankcard_number'];
    $bankcard_name = $_POST['bankcard_name'];
    $bankcard_date = $_POST['bankcard_date'];
    $bankcard_ccv = $_POST['bankcard_ccv'];
    $hashed_ccv = password_hash($bankcard_ccv, PASSWORD_DEFAULT); // Hashing CCV
    $user_id = $_SESSION['user_id']; // Assuming user_id is stored in session

    // Check if the bank card already exists for the user
    $stmt = $conn->prepare("SELECT card_id FROM bankcard_info WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows == 0) {
        // Bank card does not exist, insert new record
        $stmt->close();
        $stmt = $conn->prepare("INSERT INTO bankcard_info (user_id, bankcard_number, bankcard_name, bankcard_date, bankcard_ccv) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("issss", $user_id, $bankcard_number, $bankcard_name, $bankcard_date, $hashed_ccv);
        
        if ($stmt->execute()) {
            echo "Bank card data inserted successfully.";
            header('Location: ../payment_01/payment_option.php');
        } else {
            echo "Error inserting bank card data: " . $stmt->error;
        }
    } else {
        // Bank card already exists, update the existing record
        $stmt->close();
        $stmt = $conn->prepare("UPDATE bankcard_info SET bankcard_number = ?, bankcard_name = ?, bankcard_date = ?, bankcard_ccv = ? WHERE user_id = ?");
        $stmt->bind_param("ssssi", $bankcard_number, $bankcard_name, $bankcard_date, $hashed_ccv, $user_id);
        
        if ($stmt->execute()) {
            echo "Bank card data updated successfully.";
        } else {
            echo "Error updating bank card data: " . $stmt->error;
        }
    }

    // Close the statement and connection
    $stmt->close();
    // $conn->close();
} else {
    // Fetch existing card details if available
    $user_id = $_SESSION['user_id']; // Assuming user_id is stored in session
    $stmt = $conn->prepare("SELECT bankcard_number, bankcard_name, bankcard_date, bankcard_ccv FROM bankcard_info WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->bind_result($bankcard_number, $bankcard_name, $bankcard_date, $bankcard_ccv);
    $stmt->fetch();
    $stmt->close();
}


if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete'])) {
    // Handle delete request
    $card_id = $_POST['card_id'];

    // Delete card details
    $stmt = $conn->prepare("DELETE FROM bankcard_info WHERE user_id=? AND card_id=?");
    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }
    $stmt->bind_param("ii", $user_id, $card_id);

    if ($stmt->execute()) {
        echo "Bank card data deleted successfully.";
        header("Location: ../payment_01/payment_option.php");
        exit();
    } else {
        echo "Error deleting bank card data: " . $stmt->error;
    }

    // Close the statement
    $stmt->close();
}

//$conn->close();



if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete'])) {
    // Handle delete request
    $card_id = $_POST['card_id'];

    // Delete card details except card_id and user_id
    $stmt = $conn->prepare("DELETE FROM bankcard_info WHERE user_id=? AND card_id=?");
    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }
    $stmt->bind_param("ii", $user_id, $card_id);

    if ($stmt->execute()) {
        echo "Bank card data deleted successfully.";
        header("Location: ../payment_01/payment_option.php");
        exit();
    } else {
        echo "Error deleting bank card data: " . $stmt->error;
    }

    // Close the statement
    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Method</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="profile.css">
    <link rel="stylesheet" href="payment_option.css">
    <script>
        function navigateToPersonalInfo() {
            window.location.href = "../profile_01/profile_main.php"; 
        }
    </script>
</head>
<body>
    <header class="header" id="header">
        <nav class="nav container">
            <a href="../marketplace_01/index.php" class="nav__logo">UniCycle</a>
            <div class="d-flex justify-content-right align-items-center py-2">
                <i class='bi-moon change-theme' id="theme-button"></i>
                <form action="../login_register/logout.php" method="post" style="margin: 0;">
                    <button type="submit" class="sign_out">Sign out</button>
                </form>
            </div>
        </nav>
    </header>
    <main class="main">
        <div class="row mt-5 mx-3">
            <div class="col-3">
                <div class="row mt-4 mycard">
                    <div class="col-12 text-center">
                        <img id="profileImage" src="<?php echo isset($user_data['user_image']) ? $user_data['user_image'] : 'payment_01/images_01/default_profile.png'; ?>" class="rounded-circle img-fluid mt-4 mb-3" alt="default profile" />
                        <p id="pf_name" class="profile-text"> <?php echo $user_data['user_name']?> </p>
                        <p id="pf_mail" class="profile-text"> <?php echo $user_data['email']?> </p>
                    </div>   
                </div>
                <div class="row justify-content-center mt-4">
                    <nav class="col-12 side-nav d-flex flex-column align-items-left">
                        <a href="#" onclick="navigateToPersonalInfo()"><span title="Personal Info">Personal info</span></a>
                        <a href="#" class="payment-option-link" onclick="loadContent('payment_option.php'); setActive(this);"><span title="Payment Option">Payment Option</span></a>
                        <a><span title="Personal Info">Personal info</span></a>
                        <a><span title="Personal Info">Personal info</span></a>
                    </nav>   
                </div>
            </div> 
            <div class="col-9">
                <div class="payment-container mt-4">
                    <h3 class="mb-3">Select Payment Method</h3>
                    <div class="card-list">
                        <div class="card-list-title">Credit / Debit Card</div>
                    </div>
                    <div>
                        <table class="card-list-table">
                            <thead>
                                <tr>
                                    <th>Card Number</th>
                                    <th>Expiry Date</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody id="card-list-body">
                                <?php if(isset($bank_data['bankcard_number'])) { ?>
                                    <tr>
                                        <td><?php echo $bank_data['bankcard_number']; ?></td>
                                        <td>Expires <?php echo $bank_data['bankcard_date']; ?></td>
                                        <td>
                                            <form method="post" action="payment_option.php">
                                                <input type="hidden" name="card_id" value="<?php echo $bank_data['card_id']; ?>">
                                                <button type="submit" name="delete" class="delete-btn">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php } else { ?>
                                    <tr>
                                        <td colspan="3">No card information available.</td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                    <button id="add-card-btn">Add Card<i class="bi-plus-lg mx-2"></i></button>
                </div>
                <div id="card-form-container" class="card-form-container">
                    <h3 class="mt-5">Add a new card</h3>
                    <form id="card-form" action="payment_option.php" method="post" class="container mt-4">
                        <div class="row">
                            <div class="col-12">
                                <label class="form-label" for="card-number">Card number</label>
                                <input type="text" class="form-control" name="bankcard_number" placeholder="Card Number" id="bankcard_number" maxlength="19" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="bankcard_name">Name on card</label>
                                <input type="text" class="form-control" name="bankcard_name" placeholder="Name on card" id="bankcard_name" required>
                            </div>
                            <div class="row mb-3">
                                <div class="col-lg-6 col-md-12" style="padding-right: 15px">
                                    <label class="form-label" for="bankcard_date">Expiration (MM/YY)</label>
                                    <input type="text" class="form-control" name="bankcard_date" placeholder="Expiration (MM/YY)" id="bankcard_date" maxlength="5" required>
                                </div>
                                <div class="col-lg-6 col-md-12" style="padding-left: 15px">
                                    <label class="form-label" for="bankcard_ccv">CVV</label>
                                    <input type="text" class="form-control" name="bankcard_ccv" placeholder="CVV" id="bankcard_ccv" maxlength="3" required>
                                </div>
                            </div>
                        </div>
                        <div class="row justify-content-center align-items-center btn_container mt-3">
                            <div class="col-lg-6 col-md-12 p-2">
                                <button id="cancel_btn" type="button">Cancel</button>
                            </div>
                            <div class="col-lg-6 col-md-12 p-2">
                                <input id="sub_btn" type="submit" name="confirm">
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>
    <script src="profile.js"></script>
    <script src="payment_option.js"></script>
</body>
</html>
