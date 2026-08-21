<?php

include('config.php');

    if(isset($_POST['register_btn']))
       {
         $name=$_POST['name'];
         $dob=$_POST['date_of_birth'];
         $gender=$_POST['gender'];
         $year=$_POST['year'];
         $school=$_POST['school'];
         $course=$_POST['course'];
         $email=$_POST['email'];
         $mobile=$_POST['mobile'];
         $password=$_POST['password'];

         $check_email_qurry = "SELECT email from user WHERE email='$email' LIMIT 1";
         $check_email_query_run = mysqli_query($con, $check_email_query);

         if(mysql_num_rows($check_email_query_run)){
                $_SESSION['status'] = "Email already existed";
                header('Location: index_02.php');
         }else{
                $query = "INSERT INTO user(name,date_of_birth,gender,year,school,course,email,mobile,password) VALUES('$name','$dob','$gender','$year','$school','$course','$email','$mobile','$password')";
                $query_run=mysqli_query($con, $query);
                if($query_run){
                $_SESSION['status'] = "Register Successful";
                header('Location: index_02.php');
                }else{
                    $_SESSION['status'] = "Register failed";
                header('Location: index_02.php');
                }
         }

        }
            ?>