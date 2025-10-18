<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "login_database";

$conn = mysqli_connect($host, $user, $pass, $dbname);
//$conn = mysqli_connect("localhost", "root", "", "login_database");


if (!$conn){
    die("Connection failed: ". mysqli_connect_error());
}
?>