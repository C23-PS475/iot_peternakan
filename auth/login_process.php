<?php

session_start();

include "../config/db.php";

// Ambil data dari form
$username = mysqli_real_escape_string($conn, $_POST["username"]);
$password = mysqli_real_escape_string($conn, $_POST["password"]);

// Cek user
$sql = "SELECT * FROM user WHERE username='$username' AND password='$password'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {

    $_SESSION["login"] = true;
    $_SESSION["username"] = $username;

    header("Location: ../index.php");
    exit();

} else {

    header("Location: ../login.php?login=failed");
    exit();

}

$conn->close();

?>