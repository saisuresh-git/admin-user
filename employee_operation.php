<?php include 'conn.php';
if (isset($_GET['deleteid'])) {
    $id = $_GET['deleteid'];
    $sql = "DELETE  FROM users WHERE id=$id";
    $result = mysqli_query($conn, $sql);
    if ($result) {
        header("Location: student_data.php"); // 👈 redirect
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
if (isset($_GET['updateid'])) {
    $id = $_GET['updateid'];
    $sql = "SELECT * FROM users WHERE id =  $id";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);
    $name = $row['name'];
    $email = $row['email'];
    $role = $row['role'];
    $branch = $row['branch'];
    $collegename = $row['college_name'];
    $password = $row['pass'];
}


if (isset($_POST['submit'])) {

    $student_name = $_POST['studentname'];
    $student_email = $_POST['studentemail'];
    $student_role = $_POST['role'];
    $student_branch = $_POST['branch'];
    $student_collegename = $_POST['collegename'];
    $student_password = $_POST['password'];

    // Clean SQL (no spaces inside '')
    // $sql = "INSERT INTO users (name,email,role,branch,college_name,pass) 
    //         VALUES ('$student_name', '$student_email', '$student_role', 
    //                 '$student_branch', '$student_collegename', '$student_password')";
    // echo "$student_name";

    $sql = "UPDATE  users SET name= '$student_name',email='$student_email',role='$student_role',branch='$student_branch',college_name='$student_collegename',pass='$student_password'   WHERE id=$id";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        header("location:student_data.php");
        echo "Data updated  Successfully";

        exit();
    } else {
        echo "Data Not Updated: " . mysqli_error($conn);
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
            padding: 25px;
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
            padding: 7px;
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

        <h2>Student Registration</h2>

        <form method="POST">

            <div class="input-group">
                <label>Student Name</label>
                <input type="text" name="studentname" required value="<?php echo $name; ?>">
            </div>

            <div class="input-group">
                <label>Email</label>
                <input type="email" name="studentemail" required value="<?php echo $email; ?>">
            </div>

            <div class="input-group">
                <label>Role</label>
                <select name="role" required value="<?php echo $role; ?>">
                    <option value="">Select Role</option>
                    <option value="student" <?php if ($role == 'student') echo 'selected'; ?>>student</option>
                    <option disabled value="employee">employee</option>
                    <option disabled value="admin">admin</option>
                    < </select>
            </div>

            <div class="input-group">
                <label>Branch</label>
                <select name="branch" required>
                    <option value="">-- Select Branch --</option>
                    <option value="CSE" <?php if ($branch == 'CSE') echo 'selected'; ?>>CSE</option>
                    <option value="ECE" <?php if ($branch == 'ECE') echo 'selected'; ?>>ECE</option>
                    <option value="EEE" <?php if ($branch == 'EEE') echo 'selected'; ?>>EEE</option>
                    <option value="Mechanical" <?php if ($branch == 'Mechanical') echo 'selected'; ?>>Mechanical
                    </option>
                    <option value="Civil" <?php if ($branch == 'Civil') echo 'selected'; ?>>Civil</option>
                </select>
            </div>


            <div class="input-group">
                <label>College Name</label>
                <input type="text" name="collegename" required value="<?php echo $collegename; ?>">
            </div>

            <div class="input-group">
                <label>Password</label>
                <input type="text" name="password" required value="<?php echo $password; ?>">
            </div>

            <button class="btn" type="submit" name="submit">Register</button>
        </form>
    </div>

</body>

</html>