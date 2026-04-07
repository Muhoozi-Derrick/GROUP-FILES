<?php
// Initialize feedback message variable
$message = "";
$message_class = "";

// ii. Properly use PHP variables and $_POST to retrieve form data
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieving data from the POST array
    $email = $_POST['email'];
    $password = $_POST['password'];

    // iii. Use conditional logic to validate login credentials
    // For this assignment, we are using hardcoded credentials as an example
    if ($email === "student@example.com" && $password === "password123") {
        // iv. Display appropriate feedback messages
        $message = "Login successful! Welcome back.";
        $message_class = "success";
    } else {
        // iv. Display appropriate feedback messages
        $message = "Invalid login. Please check your email and password.";
        $message_class = "error";
    }
}
?>