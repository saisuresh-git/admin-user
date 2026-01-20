<?php
include 'conn.php';
include 'admin_dash.php';


$sql = "SELECT * FROM employees WHERE role='employee'";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>

<head>
    <title>Student Data</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-5">
        <div class="d-flex justify-content-between">
            <h2>Employees List</h2>
            <a href="student_register.php?from=admin" class="btn btn-primary my-3">Add Employee</a>
        </div>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>S NO</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Department</th>
                    <th>College</th>
                    <th>Operation</th>

                </tr>
            </thead>
            <tbody>

                <?php
                $sn = 1;
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>
                <td>{$sn}</td>
                <td>{$row['emp_name']}</td>
                <td>{$row['emp_email']}</td>
                <td>{$row['department']}</td>
                <td>{$row['collegename']}</td>
                <td>
                    <a href='employee_operation.php?updateid={$row['emp_id']}' class='btn btn-primary btn-sm'>UPDATE</a>
                    <a href='employee_operation.php?deleteid={$row['emp_id']}' class='btn btn-danger btn-sm mx-2'>DELETE</a>
                </td>
            </tr>";
                    $sn++;
                }
                ?>

            </tbody>
        </table>

    </div>
</body>

</html>