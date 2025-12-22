<?php
session_start();
if (!isset($_SESSION['name'])) {
    header("location:login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Admin Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Admin Panel</a>

            <div>
                <a class="btn btn-outline-primary mx-2" href="student_data.php">Students</a>
                <a class="btn btn-outline-primary mx-2" href="employee_data.php">Employees</a>
                <a class="btn btn-danger mx-2" href="logout.php">Logout</a>
            </div>
        </div>
    </nav>

    <!-- <div class="container mt-5">
        <h2>Welcome <?php  //echo $_SESSION['role']; 
                    ?></h2>
        <p>Select Students or Employees from the navbar to view details.</p>
    </div> -->
</body>

</html>