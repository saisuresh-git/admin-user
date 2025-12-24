<h1>emp dashboard</h1>
<?php session_start();
if (!isset($_SESSION['name'])) {
    header("location:login.php");
    exit();
}
?>
<!-- hello -->
<h2>Welcome <?php echo $_SESSION['role'];
            ?></h2>
<p>This is the dashboard page. Only logged-in users can see this.</p>
<a href="logout.php">logout</a>