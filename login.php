<?php
session_start();
include('config.php');

if ($_SERVER["REQUEST_METHOD"]=="POST"){
    $email = $_POST["email"];
    $password = $_POST["password"];

    $query = "select*from users where email='$email'";
    $result = mysqli_query($conn,$query);

    if(mysqli_num_rows($result)==1) {
        $user = mysqli_fetch_assoc($result);

        if(password_verify($password,$user['password'])){
            $_SESSION['username'] = $user['username'];
            header("Location: home.php");
            exit();
        }else{
            echo "Invalid password!";
        }
    }else{
        echo "Email not found!";
    }
}
?>