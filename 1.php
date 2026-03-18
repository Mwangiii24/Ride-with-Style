<?php

require_once 'include/db.php';

$firstname = 'admin';
$secondname = 'admin';
$email = 'admin@ridewithstyle.com';
$password = 'admin123';

$sql = "INSERT INTO users (firstname, secondname, email, user_password, role) VALUES (?, ?, ?, ?, ?)";
$role = 'admin';
$stmt = mysqli_stmt_init($conn);
if (!mysqli_stmt_prepare($stmt, $sql)) {
    header("location: ../404.php");
    exit();
}
$hashedPwd = password_hash($password, PASSWORD_DEFAULT);
mysqli_stmt_bind_param($stmt, "sssss", $firstname, $secondname, $email, $hashedPwd, $role);
mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);
header("location: ../index.php?signup=success");
exit();
?>