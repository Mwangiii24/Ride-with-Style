<?php
require 'include/db.php';
// Function to generate random data
function generateRandomString($length = 8)
{
    $characters = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $randomString = '';
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, strlen($characters) - 1)];
    }
    return $randomString;
}

// Generate and insert 100 users
for ($i = 1; $i <= 300; $i++) {
    $firstname = generateRandomString(6); // Adjust length as needed
    $lastname = generateRandomString(6); // Adjust length as needed
    $email = strtolower(generateRandomString(8)) . '@example.com'; // Adjust domain as needed
    $password = generateRandomString(10); // Adjust length as needed
    $role = 'user';
    $verified = 0;

    // Hash the password for storage
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $query = "INSERT INTO users (firstname, secondname, email, user_password, role, verified) VALUES ('$firstname', '$lastname', '$email', '$hashed_password', '$role', $verified)";
    $result = mysqli_query($conn, $query);

    if (!$result) {
        echo "Error inserting user $i: " . mysqli_error($conn) . "<br>";
    } else {
        header('Location: /ridewithstyle/admin/dashboard/users.php?added');
    }
}

// Close connection
mysqli_close($conn);
