<?php
include 'conn.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

$message = ""; // To store status messages

function send_password_reset($name, $email, $token)
{
    $mail = new PHPMailer(true);
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'saisureshvenum51@gmail.com';
    $mail->Password = 'kygvuaebthbsfvvb';
    $mail->SMTPSecure = 'tls';
    $mail->Port = 587;
    $mail->setFrom('saisureshvenum51@gmail.com', 'Admin');
    $mail->addAddress($email);
    $mail->Subject = 'Password Reset Link';
    $mail->Body = "Hello $name,\n\nClick the link below to reset your password:\n
http://localhost/admin-user/reset_pass.php?token=$token";
    $mail->send();
}

if (isset($_POST['submit'])) {
    $email = $_POST['email'];
    $token = md5(rand());
    date_default_timezone_set('Asia/Kolkata');
    $token_expires = date("Y-m-d H:i:s", time() + 600); // 10 min

    $sql = "SELECT * FROM users WHERE email='$email' LIMIT 1";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $name = $row['name'];
        $update = "UPDATE users 
                   SET verify_token='$token', expire_time='$token_expires' 
                   WHERE email='$email' LIMIT 1";
        if (mysqli_query($conn, $update)) {
            send_password_reset($name, $email, $token);
            $message = "We emailed your password reset link!";
            // exit();
        } else {

            $message = "Database Error!";
        }
    } else {
        $message = "Email not found!";
    }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration</title>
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

    /* SAME HEIGHT FOR INPUT & SELECT */
    .input-group input,
    .input-group select {
        width: 100%;
        padding: 10px;
        height: 38px;
        /* EXACT SAME HEIGHT */
        border: 1px solid #ccc;
        border-radius: 8px;
        font-size: 16px;
        box-sizing: border-box;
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
        transition: 0.3s;
    }

    .btn:hover {
        background: #1a5ad9;
    }
    </style>
</head>

<body>
    <div class="form-container">
        <h2>Enter Your Email</h2>
        <?php if (!empty($message)) echo "<p>$message</p>"; ?>

        <form method="POST">
            <div class="input-group"> <label>Email</label> <input type="email" name="email" required> </div> <button
                class="btn" type="submit" name="submit">Sent reset password email link</button>
        </form>
    </div>
</body>

</html>