<?php
include 'conn.php';
include 'admin_dash.php';


$sql = "SELECT * FROM users WHERE role='student'";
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
            <h2>Student List</h2>
            <a href="student_register.php" class="btn btn-primary my-3">Add Students</a>
        </div>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>S NO</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Branch</th>
                    <th>College</th>
                    <th>Operations</th>

                </tr>
            </thead>
            <tbody>

                <?php
                $sn = 1;
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>
                <td>{$sn}</td>
                <td>{$row['name']}</td>
                <td>{$row['email']}</td>
                <td>{$row['branch']}</td>
                <td>{$row['college_name']}
                
                </td>

                <td>
                    <a href='student_operation.php?updateid={$row['id']}' class='btn btn-primary btn-sm'>UPDATE</a>
                    <a href='student_operation.php?deleteid={$row['id']}' class='btn btn-danger btn-sm mx-2'>DELETE</a>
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