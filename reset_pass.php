<?php
session_start();
require 'conn.php';

// Check token
if (!isset($_GET['token'])) {
    die("Invalid request");
}

$token = mysqli_real_escape_string($conn, $_GET['token']);



// Validate token
$sql = "SELECT id FROM users 
        WHERE verify_token='$token'
        AND expire_time > NOW()";

$res = mysqli_query($conn, $sql);

if (mysqli_num_rows($res) === 0) {
    die("Invalid or expired token.");
}

$user = mysqli_fetch_assoc($res);
$user_id = $user['id'];

// Handle form submit
if (isset($_POST['submit'])) {

    $new_pass = mysqli_real_escape_string($conn, $_POST['new_password']);

    // Update DB
    $update_sql = "UPDATE users SET 
                        pass='$new_pass',
                        verify_token=NULL,
                        expire_time=NULL  
                   WHERE id='$user_id'
                   LIMIT 1";

    if (mysqli_query($conn, $update_sql)) {
        $_SESSION['status'] = "Password updated successfully!";
        header("Location: login.php");
        exit();
    } else {
        die("Database Error: " . mysqli_error($conn));
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password</title>

    <style>
    body {
        font-family: Arial, sans-serif;
        background: linear-gradient(120deg, #6a11cb, #2575fc);
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .form-container {
        background: #fff;
        padding: 30px;
        width: 420px;
        border-radius: 12px;
        box-shadow: 0px 4px 18px rgba(0, 0, 0, 0.2);
    }

    .form-container h2 {
        text-align: center;
        margin-bottom: 20px;
        color: #333;
        font-size: 28px;
    }

    .input-group {
        margin-bottom: 18px;
    }

    .input-group label {
        font-weight: bold;
        display: block;
        margin-bottom: 6px;
        color: #444;
    }

    .input-group input {
        width: 100%;
        padding: 10px;
        height: 38px;
        border: 1px solid #ccc;
        border-radius: 8px;
        font-size: 16px;
    }

    .btn {
        width: 100%;
        background: #2575fc;
        color: #fff;
        padding: 12px;
        border: none;
        border-radius: 8px;
        font-size: 18px;
        cursor: pointer;
    }

    .btn:hover {
        background: #1a5ad9;
    }
    </style>
</head>

<body>

    <div class="form-container">
        <h2>Reset Password</h2>

        <form method="POST">
            <div class="input-group">
                <label>New Password</label>
                <input type="password" name="new_password" required>
            </div>

            <button class="btn" type="submit" name="submit">Update Password</button>
        </form>
    </div>

</body>

</html>