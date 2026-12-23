<?php

session_start();

include "db.php";

$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {



    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if (empty($email) || empty($password)) {
        $errors[] = "All fields are required.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email.";
    }

    if (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters.";
    }

    if (count($errors) == 0) {
        $safeEmail = mysqli_real_escape_string($conn, $email);
        $sql = "SELECT * FROM users WHERE email = '$safeEmail'";
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) == 1) {
            $user = mysqli_fetch_assoc($result);

            if (password_verify($password, $user["password"])) {
             // header("Location: index.html?login=success");
            session_regenerate_id(true);
            $_SESSION["user_id"] = $user["id"];
            $_SESSION["user_name"] = $user["full_name"];
            echo "success";
            exit();
            } else {
                $errors[] = "Wrong password.";
            }
        } else {
            $errors[] = "No account found with this email.";
        }
    }

    // foreach ($errors as $error) {
    //     echo "<p>$error</p>";
    // }
    if (count($errors) > 0) {
    // header("Location: signin.html?error=" . urlencode($errors[0]));
    echo $errors[0];
    exit();
}
}

?>