<?php
require 'include/db.php';

function generateRandomString($length = 10) {
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $randomString = '';
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, strlen($characters) - 1)];
    }
    return $randomString;
}

// Function to generate random phone number
function generateRandomPhoneNumber() {
    $prefix = '7';
    $number = '';
    for ($i = 0; $i < 8; $i++) {
        $number .= rand(0, 9);
    }
    return $prefix . $number;
}

// Function to generate random amount
function generateRandomAmount() {
    return rand(70000, 300000);
}

// Function to generate random timestamp
function generateRandomTimestamp() {
    $year = 2024;
    $month = rand(1, 12);
    $day = rand(1, 28); // To avoid issues with February
    $hour = rand(0, 23);
    $minute = rand(0, 59);
    $second = rand(0, 59);

    return sprintf("%04d-%02d-%02d %02d:%02d:%02d", $year, $month, $day, $hour, $minute, $second);
}

// Generate and insert 100 transactions
for ($i = 1; $i <= 30; $i++) {
    $MerchantRequestID = generateRandomString(12); // Adjust length as needed
    $CheckoutRequestID = generateRandomString(12); // Adjust length as needed
    $ResultCode = rand(0, 1); // Example result code, adjust as needed
    $Amount = generateRandomAmount();
    $MpesaReceiptNumber = generateRandomString(10); // Adjust length as needed
    $PhoneNumber = generateRandomPhoneNumber();
    $created = generateRandomTimestamp(); // Generate random timestamp

    $query = "INSERT INTO transactions (MerchantRequestID, CheckoutRequestID, ResultCode, Amount, MpesaReceiptNumber, PhoneNumber, created) 
              VALUES ('$MerchantRequestID', '$CheckoutRequestID', '$ResultCode', '$Amount', '$MpesaReceiptNumber', '$PhoneNumber', '$created')";
    $result = mysqli_query($conn, $query);

    if (!$result) {
        echo "Error inserting transaction $i: " . mysqli_error($conn) . "<br>";
    } else {
        echo "Transaction $i inserted successfully<br>";
    }
}

// Close connection
mysqli_close($conn);