<?php
session_start();
include('config.php');

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Check if the register button is clicked
    if (isset($_POST['register_btn'])) {
        $user_name = $_POST['user_name'];
        $date_of_birth = $_POST['dob'];
        $gender = $_POST['gender'];
        $school_finish_year = $_POST['school_finish_year'];
        $school = $_POST['school'];
        $course = $_POST['course'];
        $email = $_POST['email'];
        $mobile = $_POST['mobile'];
        $user_password = password_hash($_POST['user_password'], PASSWORD_DEFAULT);

        
        // Insert user into the database
        $sql = "INSERT INTO user (user_name, date_of_birth, gender, school_finish_year, school, course, email, mobile, user_password) 
                VALUES ('$user_name', '$date_of_birth', '$gender', '$school_finish_year', '$school', '$course', '$email', '$mobile', '$user_password')";
        
        if ($conn->query($sql) === TRUE) {
            echo "New record created successfully";
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    }

    // Check if the sign-in button is clicked
    if (isset($_POST['sign_in'])) {
        $email = $_POST['email'];
        $password = $_POST['password'];

        // Retrieve user from the database
        $sql = "SELECT * FROM user WHERE email='$email'";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            // Verify password
            if (password_verify($password, $row['user_password'])) {
                $_SESSION['user_id'] = $row['user_id'];
                echo "Login successful. Welcome, " . $row['user_name'];
                header('Location: ../marketplace_01/index.php');
            } else {
                echo "Invalid password.";
            }
        } else {
            echo "No user found with this email.";
        }

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            // Verify password
            if (password_verify($password, $row['user_password'])) {
                echo "Login successful. Welcome, " . $row['user_name'];
                header('Location: ../marketplace_01/index.php');
            } else {
                echo "Invalid password.";
            }
        } else {
            echo "No user found with this email.";
        }
    }
}
//$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="newcss.css">
    <title>UniCycle LogIn Page | Register Page</title>
</head>
<body>
    <div class="container" id="container">
        <div class="form-container sign-up">
            <form action="login_register.php" method="post">
                <!-- Step1 -->
                <div id="form1" class="form-step active">
                    <h1>Create Account</h1><!-- comment -->
                    <h2 style="padding:30px 0">Course Details</h2>
                    <select id="school" name="school" required>
                        <option value="" disabled selected>School</option>
                        <option value="School of Business">School of Business</option>
                        <option value="School of Computing">School of Computing</option>
                        <option value="School of Electrical &amp; Electronic Engineering">School of Electrical &amp; Electronic Engineering</option>
                        <option value="School of Mechanical and Aeronautical Engineering">School of Mechanical and Aeronautical Engineering</option>
                    </select>
                    <select id="course" name="course" required>
                        <option value="" disabled selected>Course</option>
                        <option value="Computer Engineering">Computer Engineering</option>
                        <option value="Electrical & Electronic Engineering">Electrical & Electronic Engineering</option>
                        <option value="Engineering with Business">Engineering with Business</option>
                        <option value="Common Engineering Programme">Common Engineering Programme</option>
                    </select>
                    <select id="year" name="school_finish_year" required>
                        <option value="" disabled selected>Year</option>
                        <?php
                            for ($year = 1967; $year <= 2028; $year++) {
                                echo "<option value='$year'>$year</option>";
                            }
                        ?>
                    </select>
                    <button id="nextButton">NEXT</button>
                </div>
                <!-- Step2 -->
                <div id="form2" class="form-step">
                    <h1>Create Account</h1><!-- comment -->
                    <h2 style="padding:30px 0">Fill In Your Details</h2>
                    <input type="text" id="fullName" placeholder="Name" name="user_name" required>
                    <input type="date" id="dob" name="dob" placeholder="Date Of Birth" required>
                    <select id="gender" name="gender" required>
                        <option value="" disabled selected>Gender</option>
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                    </select>
                    <button id="nextButton1">NEXT</button>
                </div>
                <!-- Final Step -->
                <div id="form3" class="form-step">
                    <h1>Create Account</h1><!-- comment -->
                    <h2 style="padding:30px 0">Contact Details</h2>
                    <input type="email" id="contactEmail" name ="email" placeholder="Email/iChat" required>
                    <input type="text" id="mobileNumber" name ="mobile" placeholder="Mobile Number" required>
                    <input type="password" id="contactPassword" name ="user_password" placeholder="Password" required>
                    <button id="nextButton2" name="register_btn">SUBMIT</button>
                </div>
            </form>
        </div>
        <div class="form-container sign-in">
            <form action="login_register.php" method="post">
                <h1>Sign In</h1><!-- comment -->
                <div class="social-icons">
                    <a href="#" class="icon">
                        <i class="fa-brands fa-google-plus-g"></i>
                    </a>
                    <a href="#" class="icon">
                        <i class="fa-brands fa-facebook-f"></i>
                    </a>
                    <a href="#" class="icon">
                        <i class="fa-brands fa-github"></i>
                    </a>
                    <a href="#" class="icon">
                        <i class="fa-brands fa-linkedin-in"></i>
                    </a>
                </div>
                <span>or use your email password</span>
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <a href="#">Forget Your Password?</a>
                <button type="submit" name="sign_in">Sign In</button>
            </form>
        </div>
        <div class="toggle-container">
            <div class="toggle">
                <div class="toggle-panel toggle-left">
                    <h1>Welcome Back!</h1>
                    <p>Enter your password details to use all of site features</p>
                    <button class="hidden" id="login">Sign In</button>
                </div>
                <div class="toggle-panel toggle-right">
                    <h1>Hello, Friend!</h1>
                    <p>Register with your personal details to use all of site features</p>
                    <button class="hidden" id="register">Sign Up</button>
                </div>
            </div>
        </div>
    </div>
    <script src="login_register.js"></script>
</body>
</html>
