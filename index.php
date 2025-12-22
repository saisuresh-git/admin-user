<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>College Portal</title>
    <style>
    body {
        height: 100vh;
        background:
            /* linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), */
            url("assets/au_logo.png");
        /* background-size: cover; */
        background-position: center;
        background-repeat: no-repeat;
        background-size: 90%;

        display: flex;
        justify-content: center;
        align-items: center;
    }

    .container {
        background: #fff;
        width: 420px;
        padding: 30px;
        border-radius: 15px;
        text-align: center;
        box-shadow: 0 10px 30px rgba(0, 0, 0, .2);
    }

    .logo {
        font-size: 40px;
        font-weight: bold;
        color: #2575fc;
    }

    .subtitle {
        margin: 10px 0 25px;
        color: #555;
    }

    .btn {
        display: block;
        text-decoration: none;
        background: #2575fc;
        color: #fff;
        padding: 12px;
        margin: 10px 0;
        border-radius: 8px;
        font-size: 18px;
    }

    .btn:hover {
        background: #1a5ad9;
    }

    .login {
        background: #6a11cb;
    }
    </style>
</head>

<body>

    <div class="container">
        <div class="logo">🎓 College Portal</div>
        <div class="subtitle">Admin • Employee • Student</div>

        <a href="login.php" class="btn login">Login</a>

        <a href="emp_register.php" class="btn">Register as Employee</a>
        <a href="student_register.php" class="btn">Register as Student</a>
    </div>

</body>

</html>