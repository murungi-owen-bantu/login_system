<?php
$host = "localhost";
$user = "root";
$pass = "";

// 1️⃣ Connect to MySQL (no database yet)
$conn = mysqli_connect($host, $user, $pass);

if (!$conn) {
    die("❌ Connection failed: " . mysqli_connect_error());
}

// 2️⃣ Create the database if it doesn’t exist
$dbname = "login_db";
$sql = "CREATE DATABASE IF NOT EXISTS $dbname";
if (mysqli_query($conn, $sql)) {
    echo "✅ Database '$dbname' created or already exists.<br>";
} else {
    die("❌ Error creating database: " . mysqli_error($conn));
}

// 3️⃣ Select the database
mysqli_select_db($conn, $dbname);

// 4️⃣ Create the users table if not exists
$table = "create table if not exists users(
user_id int auto_increment primary key,
username varchar(50) not null,
email varchar(90) not null unique,
password varchar(60) not null
)";
if (mysqli_query($conn, $table)) {
    echo "✅ Table 'users' created or already exists.<br>";
} else {
    die("❌ Error creating table: " . mysqli_error($conn));
}

// 5️⃣ Done
echo "<br>🎉 Setup complete! You can now <a href='index.html'>go to the login page</a>.";

mysqli_close($conn);
?>
