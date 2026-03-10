<?php

require_once 'db_connect.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: index.php');
    exit();
}

$employee_id = $_GET['id'];

$conn = getDBConnection();


$sql = "DELETE FROM employees WHERE employee_id = ?";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, 'i', $employee_id);

if (mysqli_stmt_execute($stmt)) {
    header('Location: index.php?message=deleted');
    exit();
} else {
    echo '<div class="message error">Error deleting record: ' . mysqli_error($conn) . '</div>';
    echo '<a href="index.php" class="btn btn-back">Back to Employee List</a>';
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
?>
