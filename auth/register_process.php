<?php

session_start();

include "../config/db.php";

// Ambil data dari form
$username = mysqli_real_escape_string($conn, $_POST["reg_username"]);
$password = mysqli_real_escape_string($conn, $_POST["reg_password"]);
$confirm_password = mysqli_real_escape_string($conn, $_POST["confirm_password"]);

// Validasi password
if ($password !== $confirm_password) {
    header("Location: ../login.php?register=failed&reason=confirm");
    exit();
}

// Cek username sudah ada atau belum
$check_sql = "SELECT * FROM user WHERE username = '$username'";
$check_result = $conn->query($check_sql);

if ($check_result->num_rows > 0) {

    header("Location: ../login.php?register=failed&reason=exists");
    exit();

}

// Simpan user baru
$insert_sql = "
    INSERT INTO user
    (username, password)
    VALUES
    ('$username', '$password')
";

if ($conn->query($insert_sql)) {

    header("Location: ../login.php?register=success");
    exit();

} else {

    header("Location: ../login.php?register=failed&reason=error");
    exit();

}

$conn->close();

?>