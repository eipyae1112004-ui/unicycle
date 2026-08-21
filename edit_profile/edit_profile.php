<?php
session_start();
include('../login_register/config.php');

// Get the user_id from the session
$user_id = $_SESSION['user_id'];

// Retrieve user data
$sql = "SELECT * FROM user WHERE user_id='$user_id'";
$result = $conn->query($sql);
$user_data = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update'])) {
    $user_name = htmlspecialchars(trim($_POST['user_name']));
    $date_of_birth = htmlspecialchars(trim($_POST['date_of_birth']));
    $gender = htmlspecialchars(trim($_POST['gender']));
    $school_finish_year = htmlspecialchars(trim($_POST['school_finish_year']));
    $school = htmlspecialchars(trim($_POST['school']));
    $course = htmlspecialchars(trim($_POST['course']));
    $email = htmlspecialchars(trim($_POST['email']));
    $mobile = htmlspecialchars(trim($_POST['mobile']));
    $user_type = htmlspecialchars(trim($_POST['user_type']));
    $address = htmlspecialchars(trim($_POST['address']));
    $postal_code = htmlspecialchars(trim($_POST['postal_code']));

    $image = NULL;

    if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] == UPLOAD_ERR_OK) {
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
        if (in_array($_FILES['profile_image']['type'], $allowed_types)) {
            $image = 'images/' . basename($_FILES['profile_image']['name']);
            move_uploaded_file($_FILES['profile_image']['tmp_name'], $image);
        } else {
            echo "Invalid file type.";
            exit;
        }
    }

    $update_fields = [
        "user_name='$user_name'",
        "date_of_birth='$date_of_birth'",
        "gender='$gender'",
        "school='$school'",
        "course='$course'",
        "mobile='$mobile'",
        "user_type='$user_type'",
        "user_address='$address'",
        "postal_code='$postal_code'"
    ];

    if ($image) {
        $update_fields[] = "user_image='$image'";
    }

    $sql = "UPDATE user SET " . implode(', ', $update_fields) . " WHERE user_id='$user_id'";

    if ($conn->query($sql) === TRUE) {
        if(isset($_POST['update']))
        header('Location: ../profile_01/profile_main.php');
      //  echo "Profile updated successfully";
    } else {
        echo "Error updating profile: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="edit_pf_Style.css">
</head>
<body>
    <div class="main-container">
        <div class="sidebar">
            <h2 style="color: white; margin-left: 20px; margin-bottom: 25px">Edit Profile</h2>
            <div class="bookmark personal_info active" data-category="personal" aria-label="Personal Info">Personal Info</div>
            <div class="bookmark school-details" data-category="school" aria-label="School Details">School Details</div>
            <div class="bookmark contact_info" data-category="contact" aria-label="Contact Info">Contact Info</div>
        </div>
        <div class="col" style="margin-left: 25px; margin-right: 25px;">
            <div class="content">
                <form id="edit-profile-form" method="post" action="edit_profile.php" enctype="multipart/form-data">
                    <div class="form-section active" id="personal">
                        <h4>Personal Info</h4>
                        <div class="row align-items-center">
                        <div class="col-4">
                                <img id="profileImage" src="<?php echo isset($user_data['user_image']) && !empty($user_data['user_image']) ? '../' . $user_data['user_image'] : 'images_01/default_profile.png'; ?>" class="rounded-circle img-fluid" alt="default profile"/>
                            </div>
                            <div class="col-8">
                                <p>Clear frontal face photos are important to let other users identify who you are.</p>
                                <input type="file" id="fileInput" name="profile_image" class="form-control d-none" accept="image/*">
                                <button id="fileButton" class="btn" type="button"><i class="bi bi-file-earmark-image"> </i>photo</button>
                                <button id="cameraButton" class="btn" type="button"><i class="bi bi-camera-fill">  </i>camera</button>
                            </div>
                        </div>
                        <div class="mb-1">
                            <label for="user_name" class="form-label">Name:</label>
                            <input type="text" id="user_name" name="user_name" class="form-control" required maxlength="30" value="<?php echo isset($user_data['user_name']) ? $user_data['user_name'] : ''; ?>">
                        </div>
                        <div class="mb-1">
                            <label for="gender" class="form-label">Gender:</label>
                            <select id="gender" name="gender" class="form-select">
                                <option value="male" <?php echo (isset($user_data['gender']) && $user_data['gender'] == 'MALE') ? 'selected' : ''; ?>>Male</option>
                                <option value="female" <?php echo (isset($user_data['gender']) && $user_data['gender'] == 'FEMALE') ? 'selected' : ''; ?>>Female</option>
                                <option value="other" <?php echo (isset($user_data['gender']) && $user_data['gender'] == 'other') ? 'selected' : ''; ?>>Other</option>
                            </select>
                        </div>
                        <div class="mb-1">
                            <label for="birthday" class="form-label">Date of Birth:</label>
                            <input type="date" id="birthday" name="date_of_birth" class="form-control" value="<?php echo isset($user_data['date_of_birth']) ? $user_data['date_of_birth'] : ''; ?>">
                        </div>
                    </div>
                    <div class="form-section" id="school">
                        <h4>School Details</h4>
                        <div class="mb-3">
                            <label for="school" class="form-label">School:</label>
                            <select id="schools_editpf" name="school" class="form-select">
                                <!-- Add your school options here -->
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="course" class="form-label">Course:</label>
                            <select id="courses_editpf" name="course" class="form-select">
                                <!-- Add your course options here -->
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="user_type" class="form-label">You are</label>
                            <select id="user_type" name="user_type" class="form-select">
                                <option value="student" <?php echo (isset($user_data['user_type']) && $user_data['user_type'] == 'student') ? 'selected' : ''; ?>>Student</option>
                                <option value="alumni" <?php echo (isset($user_data['user_type']) && $user_data['user_type'] == 'alumni') ? 'selected' : ''; ?>>Alumni</option>
                            </select>
                        </div>
                        <div class="mb-3" id="student_year_container" style="display:none;">
                            <label for="student_year" class="form-label">Year of Study:</label>
                            <select id="student_year" name="school_finish_year" class="form-select">
                                <option value="1" <?php echo (isset($user_data['school_finish_year']) && $user_data['school_finish_year'] == '1') ? 'selected' : ''; ?>>Year 1</option>
                                <option value="2" <?php echo (isset($user_data['school_finish_year']) && $user_data['school_finish_year'] == '2') ? 'selected' : ''; ?>>Year 2</option>
                                <option value="3" <?php echo (isset($user_data['school_finish_year']) && $user_data['school_finish_year'] == '3') ? 'selected' : ''; ?>>Year 3</option>
                            </select>
                        </div>
                        <div class="mb-3" id="alumni_year_container" style="display:none;">
                            <label for="alumni_year" class="form-label">Year Graduated</label>
                            <select id="alumni_year" name="school_finish_year" class="form-select">
                                <!-- Add your year options here -->
                            </select>
                        </div>
                    </div>
                    <div class="form-section" id="contact">
                        <h4>Contact Info</h4>
                        <div class="mb-3">
                            <label for="phone_number" class="form-label">Phone Number</label>
                            <div class="input-group">
                                <span class="input-group-text" id="country-code">+65</span>
                                <input type="text" id="phone_number" name="mobile" class="form-control" maxlength="8" required value="<?php echo isset($user_data['mobile']) ? $user_data['mobile'] : ''; ?>">
                            </div>
                            <div id="phone_number_error" class="text-danger mt-2"></div>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" id="email" name="email" class="form-control" required value="<?php echo isset($user_data['email']) ? $user_data['email'] : ''; ?>">
                        </div>
                        <div class="mb-3">
                            <label for="postal_code" class="form-label">Postal Code</label>
                            <input type="text" id="postal_code" name="postal_code" class="form-control" maxlength="6" value="<?php echo isset($user_data['postal_code']) ? $user_data['postal_code'] : ''; ?>">
                            <div id="postal_code_error" class="text-danger mt-2"></div>
                        </div>
                        <div class="mb-3">
                            <label for="address" class="form-label">Address:</label>
                            <textarea id="address" name="address" class="form-control" rows="2" value="<?php echo isset($user_data['user_address']) ? $user_data['user_address'] : ''; ?>"><?php echo isset($user_data['user_address']) ? $user_data['user_address'] : ''; ?></textarea>
                            <div id="address_error" class="text-danger mt-2"></div>
                        </div>
                    </div>
                    
                    <div>
                        <button id="saveBtn" class="btn btn-primary" type="submit" name="update">Save Changes</button>
                    </div>
                                 <script>
                        const preselectedSchool = "<?php echo isset($user_data['school']) ? $user_data['school'] : ''; ?>";
                        const preselectedCourse = "<?php echo isset($user_data['course']) ? $user_data['course'] : ''; ?>";
                    </script>
                </form>  
            </div>
        </div>
    </div>
    <script src="edit_pf_javascript.js"></script>
</body>
</html>