<?php
session_start();
include('../login_register/config.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login_register/login_register.php");
    exit();
}
// Get the user_id from the session
$user_id = $_SESSION['user_id'];

// Retrieve user data
$sql = "SELECT * FROM user WHERE user_id='$user_id'";
$result = $conn->query($sql);
$user_data = $result->fetch_assoc();


//$conn->close();
?>

<!DOCTYPE html>
<!--
Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
Click nbfs://nbhost/SystemFileSystem/Templates/Project/PHP/PHPProject.php to edit this template
-->
<html>
    <head>
        <meta charset="UTF-8">
        <title></title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css">
        <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
        <link rel="stylesheet" href="profile.css">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
        
        <script>
            function navigateToEditProfile() {
                window.location.href = "../edit_profile/edit_profile.php";
            }
//            function setActive(element) {
//            var items = document.querySelectorAll('.side-nav a');
//            items.forEach(function(item) {
//                item.classList.remove('active');
//            });
//            element.classList.add('active');
//        }
            function navigateToPaymentOption() {
                window.location.href = "../payment_01/payment_option.php";
            }
        </script>
    </head>
    <body>
        <header class="header" id="header">
            <nav class="nav container">
                <a href="../marketplace_01/index.php" class="nav__logo" style="font-size:25px; font-weight: bold">UniCycle</a>
                <div class="d-flex justify-content-right align-items-center py-2">
                    <i class='bx bx-moon change-theme' id="theme-button"></i>
                    <form action="../login_register/logout.php" method="post" style="margin: 0;">
                    <button type="submit" class="sign_out">Sign out</button>
                </form>
                </div>
            </nav>
        </header>
        <main class="main" style="padding-bottom: 20px;">
        <div class="row mt-5 mx-3">
            <div class="col-3">
                <div class="row mt-4 mycard">
                    <div class="col-12 text-center">
                        <img id="profileImage" src="../images/default_profile.png" class="rounded-circle img-fluid mt-4 mb-3"  />
                        <p id="pf_name" class="profile-text"><?php echo $user_data['user_name']; ?></p>
                        <p id="pf_mail" class="profile-text"><?php echo $user_data['email']; ?></p>
                    </div>   
                </div>
                <div class="row justify-content-center mt-4">
                    <nav class="col-12 side-nav d-flex flex-column align-items-left">
                        <a href="#" class="personal-info-link"><span title="Personal Info">Personal info</span></a>
                            <a href="#" onclick="navigateToPaymentOption()"><span title="Payment Option">Payment Option</span></a>
                            <a><span title="Personal Info">Personal info</span></a>
                            <a><span title="Personal Info">Personal info</span></a>
                    </nav>   
                </div>
            </div> 
            <div class="col-9">
                <div class="row second-container mt-4">
        <div class="d-flex justify-content-between align-items-center personal_info">
            <h3 class="my-4">Personal Info</h3>
            <button class="edit_pf" onclick="navigateToEditProfile()">Edit Profile</button>
        </div>
        <div class="container container-pf">
            <div class="row">
                <div class="col-lg-4 col-md-6">
                    <div class="card card-custom pb-3 px-3 pt-1">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5>Name</h5>
                            <i class="bi-person-circle"></i>
                        </div>
                        <p><?php echo $user_data['user_name']; ?></p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="card card-custom pb-3 px-3 pt-1">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5>Gender</h5>
                            <div>
                                <i class="bi-gender-male"></i>
                                <i class="bi-gender-female"></i>
                            </div>   
                        </div>
                        <p><?php echo $user_data['gender']; ?></p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="card card-custom pb-3 px-3 pt-1">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5>Date of Birth</h5>
                            <i class="bi-calendar2-week"></i>
                        </div>
                        <p><?php echo $user_data['date_of_birth']; ?></p>
                    </div>
                </div>
            </div>
                <div class="row">
                    <div class="col-lg-6 col-md-12">
                        <div class="card card-custom pb-3 px-3 pt-1">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5>School</h5>
                                <i class="bi-grid-3x3-gap-fill"></i>
                            </div>
                            <p><?php echo $user_data['school']; ?></p>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-12">
                        <div class="card card-custom pb-3 px-3 pt-1">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5>Course</h5>
                                <i class="bi-stop-fill"></i>
                            </div>
                            <p><?php echo $user_data['course']; ?></p>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-6 col-md-12">
                        <div class="card card-custom pb-3 px-3 pt-1">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5>You are</h5>
                                <i class="bi-patch-question-fill"></i>
                            </div>
                            <p><?php echo $user_data['user_type']; ?></p>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-12">
                        <div class="card card-custom pb-3 px-3 pt-1">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5>Year of Study</h5>
                                <i class="bi-book-half"></i>
                            </div>
                            <p><?php echo $user_data['school_finish_year']; ?></p>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-6 col-md-12">
                        <div class="card card-custom pb-3 px-3 pt-1">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5>Phone number</h5>
                                <i class="bi-telephone"></i>
                            </div>
                            <p><?php echo $user_data['mobile']; ?></p>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-12">
                        <div class="card card-custom pb-3 px-3 pt-1">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5>Email</h5>
                                <i class="bi-envelope"></i>
                            </div>
                            <p><?php echo $user_data['email']; ?></p>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-6 col-md-12">
                        <div class="card card-custom pb-3 px-3 pt-1">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5>Postal code</h5>
                                <i class="bi-geo-alt-fill"></i>
                            </div>
                            <p><?php echo $user_data['postal_code']; ?></p>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-12">
                        <div class="card card-custom pb-3 px-3 pt-1">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5>Address</h5>
                                <i class="bi-globe2"></i>
                            </div>
                            <p><?php echo $user_data['user_address']; ?></p>
                        </div>
                    </div>
                </div>
            </div>
            </div>
            </div>
        </div>
        </div>
        </main>   
        <script src="profile.js"></script>
    </body>
</html>
