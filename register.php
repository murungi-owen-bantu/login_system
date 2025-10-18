<?php
include("config.php");

if($_SERVER["REQUEST_METHOD"]=="POST"){
    $username = $_POST["username"];
    $email = $_POST["email"];
    $password  = password_hash($_POST["password"],PASSWORD_DEFAULT);

    $check_email = "select * from users where email='$email'";
    $result = mysqli_query($conn,$check_email);

    if(mysqli_num_rows($result)>0) {
        echo "Email already exists!";
    }else {
        $query = "insert into users(username,email,password) values('$username','$email','$password')";
        if(mysqli_query($conn,$query)){
            echo "Registration successfull! <a href =  'index.html'>Login now</a>";

        }else{
            echo "Error: " . mysqli_error($conn);
        }
    }
}
?>