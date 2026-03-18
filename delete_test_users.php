<?php

require 'include/db.php';

$sql = "DELETE FROM users WHERE role = 'user'";
if (mysqli_query($conn, $sql)) {
    header('Location: /ridewithstyle/admin/dashboard/users.php?deleted');
} else {
    echo "Error: " . $sql . "<br>" . mysqli_error($conn);
}