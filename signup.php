<?php

include "db.php";

$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fullName = trim($_POST["fullName"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirmPassword = $_POST["confirmPassword"] ?? "";
    $terms = $_POST["terms"] ?? "";

    if (empty($fullName) || empty($email) ||
        empty($password) || empty($confirmPassword)) {
        $errors[] = "All fields are required.";
    }

    if (strlen($fullName) < 3) {
        $errors[] = "Name must be at least 3 characters.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email.";
    }

    if (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters.";
    }

    if ($password != $confirmPassword) {
        $errors[] = "Passwords do not match.";
    }

    if (empty($terms)) {
        $errors[] = "You must agree to the Terms & Conditions.";
    }

    // Check if email already exists
    if (count($errors) == 0) {
        $safeEmail = mysqli_real_escape_string($conn, $email);
        $checkSql = "SELECT id FROM users WHERE email = '$safeEmail'";
        $checkResult = mysqli_query($conn, $checkSql);

        if (mysqli_num_rows($checkResult) > 0) {
            $errors[] = "This email is already registered.";
        }
    }else {
        foreach ($errors as $error) {
            echo "<p>$error</p>";
        }
    }
}

?>