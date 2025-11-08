<?php
include_once 'db.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["submit"])) {
        if (empty($_POST["usernameOrEmail"])) {
            $usernameOrEmailErr = "Username or Email is required";
        } else {
            $usernameOrEmail = trim($_POST["usernameOrEmail"]);
        }

        if (empty($_POST["password"])) {
            $passwordErr = "Password is required";
        } else {
            $password = $_POST["password"];
        }

        if (empty($usernameOrEmailErr) && empty($passwordErr)) {
            $sql = "SELECT * FROM admins WHERE user_uid = '$usernameOrEmail' OR user_email = '$usernameOrEmail'";
            $result = mysqli_query($conn, $sql);

            if (mysqli_num_rows($result) == 1) {
                $row = mysqli_fetch_assoc($result);
                if (password_verify($password, $row['user_pwd'])) {
                    $_SESSION['admin_logged_in'] = $row['user_uid'];
                    header("Location: admin.php");
                } else {
                    $passwordErr = "Invalid password.";
                    header("Location: admin.php?&usernameOrEmailErr=$usernameOrEmailErr&passwordErr=$passwordErr");
                }
            } else {
                $usernameOrEmailErr = "No user found with that username or email.";
                header("Location: admin.php?&usernameOrEmailErr=$usernameOrEmailErr&passwordErr=$passwordErr");
            }
        } else {
            header("Location: admin.php?&usernameOrEmailErr=$usernameOrEmailErr&passwordErr=$passwordErr");
        }
    }
}

mysqli_close($conn);