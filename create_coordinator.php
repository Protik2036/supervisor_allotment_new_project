<?php
include 'db.php';

$name  = 'Coordinator';
$email = 'coordinator@gmail.com';
$plain = '1234';

$hash = password_hash($plain, PASSWORD_DEFAULT);

$sql = "INSERT IGNORE INTO coordinators (name, email, password)
        VALUES ('$name', '$email', '$hash')";

if (mysqli_query($conn, $sql)) {
    echo "Coordinator created (or already exists).<br>Email: $email<br>Password: $plain<br><br>";
    echo "<a href='coordinator_login.php'>Go to Coordinator Login</a>";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
