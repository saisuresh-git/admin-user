<?php
session_start();
include 'conn.php';

if (isset($_POST['submit'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $role = $_POST['role'];

    // STUDENT LOGIN
    if ($role == 'student') {
        $sql = "SELECT * FROM users WHERE role='student' AND email='$email' AND pass='$password'  ";
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);
            $_SESSION['role'] = 'student';
            $_SESSION['name'] = $row['name'];
            header("Location: user_dash.php");
            exit();
        }
    }

    // EMPLOYEE LOGIN
    if ($role == 'employee') {
        $sql = "SELECT * FROM employees WHERE    role='employee' AND emp_email='$email' AND emp_pass='$password' ";
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);
            $_SESSION['role'] = 'employee';
            $_SESSION['name'] = $row['emp_name'];
            header("Location: emp_dash.php");
            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }
            // echo "Connected successfully";
        }
    }

    // ADMIN LOGIN
    if ($role == 'admin') {
        $sql = "SELECT * FROM users WHERE  role='admin' AND  email='$email' AND pass='$password'  ";
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);
            $_SESSION['role'] = 'admin';
            $_SESSION['name'] = $row['name'];
            header("Location: admin_dash.php");
            exit();
        }
    }

    // If nothing matched
    //  echo "<script>alert('Invalid Email or Password');</script>";
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    // echo "Connected successfully";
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

        <h2>Login </h2>

        <form method="POST">

            <div class="input-group">
                <label>Role</label>
                <select name="role" required>
                    <option value="">-- Select Role --</option>
                    <option value="admin">admin</option>
                    <option value="student">student</option>
                    <option value="employee">employee</option>

                </select>
            </div>

            <div class="input-group">
                <label>Email</label>
                <input type="email" name="email" required>
            </div>



            <div class="input-group">
                <label>Password</label>
                <input type="text" name="password" required>
            </div>

            <button class="btn" type="submit" name="submit">Login</button>
        </form>
        <p class="register-text">
            Don't have an account? <a href="student_register.php">Register Now</a>
        </p>
        <p><a href="forgot_pass.php">forgot password</a></p>
    </div>

</body>

</html>