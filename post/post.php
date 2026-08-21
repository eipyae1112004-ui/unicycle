<?php
session_start();
include('../login_register/config.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login_register/login_register.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch product details based on the product ID
$sql = "SELECT user_id FROM user WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user_id = $result->fetch_assoc();


// Check if the form has been submitted
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['post'])) {
    // Get the form data
    $product_name = $_POST['product'];
    $price = $_POST['price'];
    $description = $_POST['description'];
    $quantity = $_POST['quantity'];
    $category_name = $_POST['category'];    


    // Handle the file upload
    if (isset($_FILES['fileInput']) && $_FILES['fileInput']['error'] == 0) {
        $file_name = $_FILES['fileInput']['name'];
        $file_tmp = $_FILES['fileInput']['tmp_name'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        $extensions = array("jpeg", "jpg", "png");

        if (in_array($file_ext, $extensions) === false) {
            die("File extension not allowed, please choose a JPEG or PNG file.");
        }

        $file_new_name = uniqid() . '.' . $file_ext;
        $file_destination = "images/" . $file_new_name;

        // Ensure the uploads directory exists
        if (!is_dir("images/")) {
            mkdir("images/", 0777, true);
        }

        if (move_uploaded_file($file_tmp, $file_destination)) {
            // Insert the data into the database
            $sql = "INSERT INTO product_table (product_name, product_description, quantity, price, category_name, product_image, user_id) VALUES (?, ?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssidssi", $product_name, $description, $quantity, $price, $category_name, $file_destination, $user_id);

            if ($stmt->execute()) {
                
                echo "<script>alert('New product added successfully');</script>";
                header("Location: ../shopping/index.php");
                
            } else {
                echo "<script>alert('Error: " . $stmt->error . "');</script>";
            }
        } else {
            //die("Failed to move uploaded file.");
        }
    } else {
        echo "<script>alert('Failed to move uploaded file. Pls fill out required field<333.');</script>";
    }
} else {
    // Display the form 
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Post</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <link href="css/edit_pf_Style" rel="stylesheet" />
    <style>
        /*=============== GOOGLE FONTS ===============*/
        @import url("https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap");

        /*=============== VARIABLES CSS ===============*/
        :root {
          --header-height: 3.5rem;
          --first-hue: 199;
          --sat: 92%;
          --lig: 56%;
          --second-hue: 219;
          --first-color: hsl(var(--first-hue), var(--sat), var(--lig));
          --first-color-alt: hsl(var(--first-hue), var(--sat), 68%); /* -4% */
          --title-color: hsl(var(--second-hue), 15%, 95%);
          --text-color: hsl(var(--second-hue), 8%, 75%);
          --text-color-light: hsl(var(--second-hue), 4%, 55%);
          --body-color: hsl(var(--second-hue), 48%, 8%);
          --container-color: hsl(var(--second-hue), 32%, 12%);

          --body-font: 'Poppins', sans-serif;
          --biggest-font-size: 1.75rem;
          --h1-font-size: 1.5rem;
          --h2-font-size: 1.25rem;
          --h3-font-size: 1rem;
          --normal-font-size: .938rem;
          --small-font-size: .813rem;
          --smaller-font-size: .75rem;
          --tiny-font-size: .625rem;

          --font-medium: 500;
          --font-semibold: 600;

          --z-tooltip: 10;
          --z-fixed: 100;
          --z-modal: 1000;
        }

        @media screen and (min-width: 968px) {
          :root {
            --biggest-font-size: 2.5rem;
            --h1-font-size: 2.25rem;
            --h2-font-size: 1.5rem;
            --h3-font-size: 1.25rem;
            --normal-font-size: 1rem;
            --small-font-size: .875rem;
            --smaller-font-size: .813rem;
          }
        }

        * {
          box-sizing: border-box;
          padding: 0;
          margin: 0;
        }

        html {
          scroll-behavior: smooth;
        }
        body,
        button,
        input,
        textarea {
          font-family: var(--body-font);
          font-size: var(--normal-font-size);
        }

        body {
          background-color: var(--body-color);
          color: var(--text-color);
          transition: .4s; /* for light mode animation */
        }

        .container {
          margin-left: 1rem;
          margin-right: 1rem;
        }

        .grid {
          display: grid;
          gap: 1.25rem;
        }

        .main {
          overflow: hidden;
        }

        .section {
          padding: 4.5rem 0 1rem;
        }

        .section__title, 
        .section__subtitle {
          text-align: center;
        }

        .section__title {
          font-size: var(--h2-font-size);
          color: var(--first-color);
          margin-bottom: 2rem;
        }

        .section__subtitle {
          display: block;
          font-size: var(--smaller-font-size);
          color: var(--text-color-light);
        }
        
        .work__container {
            padding-top: 1rem;
            margin-left: auto;
            margin-right: auto;
            width: 500px;
        }

        .work__filters {
            display: flex;
            justify-content: center;
            align-items: center;
            column-gap: 0.75rem;
            margin-bottom: 2rem;
        }

        .work__item {
            cursor: pointer;
            color: var(--title-color);
            padding: 0.25rem 0.75rem;
            font-weight: var(--font-medium);
            border-radius: 0.5rem;
        }

        .work__card {
            background-color: var(--container-color);
            padding: 1rem;
            border-radius: 1rem;
            width: 250px;
        }

        .work__img {
            border-radius: 1rem;
            margin-bottom: .75rem;
            width: 150px;
            height: 150px;
        }

        .work__title {
            font-size: var(--normal-font-size);
            font-weight: var(--font-medium);
            margin-bottom: .25rem;
            text-align: center;
        }

        .work__button {
            width: max-content;
            color: var(--first-color);
            font-size: var(--small-font-size);
            display: flex;
            align-items: center;
            column-gap: 0.25rem;
        }

        .work__button:hover .work__icon {
            transform: translateX(.25rem);
        }

        .work__icon {
            font-size: 1rem;
            transition: .4s;
        }

        .work__modal {
            position: fixed;
            inset: 0;
            background-color: hsla(var(--second-hue), 28%, 16%, 0.7);
            padding: 2rem 1rem;
            display: grid;
            place-items: center;
            transition: 0.4s;
            z-index: var(--z-model);
        }

        .work__modal-content {
            position: relative;
            background-color: var(--body-color);
            padding: 4.5rem 1.5rem 2.5rem;
            border-radius: 1.5rem;
            width: 200px;
        }
        button {
            cursor: pointer;
            border: none;
            outline: none;
        }
        .button {
            width: 100px;
            text-align: center;
            display: inline-block;
            color: var(--first-color);
            border-radius: 0.5rem;
            font-weight: var(--font-medium);
            transition: 0.4s;
            text-decoration: none;
            gap: 1rem;
        }
        .home__buttons {
            margin-left: 125px;
        }
        #fileButton, #cameraButton,#cameraButton i,#fileButton i{
            border-radius: 30px;
            color: var(--body-color);
            margin-right: 0px;
            font-size: 25px;
        }
        
        #profileImage {
            width: 250px;
            height: 250px;
            object-fit: cover;
            display: block;
            margin-left: auto;
            margin-right: auto;
        }
        #videoPreview{
            width: 320px;
            height: 240px;
            border: 1px solid #ccc;
            margin-top: 10px;
        }
        .form-control{
            margin-bottom: 1em;
        }
    </style>
</head>
<body>
    <div class="work__container container grid"> 
        <div class="work__modal">
            <div class="work__modal-content" style="width: 500px;">
                <form action="post.php" method="POST" enctype="multipart/form-data">
                    <div class="row align-items-center">
                        <div>
                            <img id="profileImage" src="images/default_profile.png" class="img-fluid work__img" alt="default profile"  />
                        </div>
                        <div class="home__buttons">
                            <input type="file" id="fileInput" name="fileInput" class="form-control d-none" accept="image/*">
                            <i class='bx bx-camera button' id="cameraButton" style="color: floralwhite"></i>
                            <i class='bx bx-image-add button' id="fileButton" style="color: floralwhite"></i>
                        </div>
                    </div>
                    <input type="text" class="form-control" name="product" id="product" placeholder="Product name" required>
                    <input type="text" class="form-control" name="price" id="price" placeholder="Price" required>
                    <input type="text" class="form-control" name="quantity" id="quantity" placeholder="Quantity" required>
                    
                    <textarea class="form-control" id="description" row="2" name="description" placeholder="Description"></textarea>
                <div >
                        <select id="category" name="category" class="form-select">
                            <option value="CLOTHES">CLOTHES</option>
                            <option value="BOOKS">BOOKS</option>
                            <option value="TECHS">TECHS</option>
                        </select>
                </div>

                    <div class="home__buttons">
                        <a href="../shopping/index.php" class="button" style="margin-right: 10px">Cancel</a>
                        <button type="submit" class="button" name="post">Post</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- Link To JS -->
    <script src="camera.js"></script>
</body>
</html>
