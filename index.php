<?php

require_once 'db_connect.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Employee Management System</h1>
            <p>Manage employees and their departments</p>
        </header>
        
        <main>
            <div class="action-bar">
                <h2>Employee List</h2>
                <a href="add.php" class="btn btn-primary">+ Add New Employee</a>
            </div>
            
            <?php
            $conn = getDBConnection();
            
            
            $sql = "SELECT e.employee_id, e.employee_name, e.email, d.department_name 
                    FROM employees e
                    INNER JOIN departments d ON e.department_id = d.department_id
                    ORDER BY e.employee_id";
            
            $result = mysqli_query($conn, $sql);
            
            if (!$result) {
                echo '<div class="message error">Error: ' . mysqli_error($conn) . '</div>';
            }
            ?>
            
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Employee Name</th>
                            <th>Email</th>
                            <th>Department</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if (mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                echo '<tr>';
                                echo '<td>' . htmlspecialchars($row['employee_id']) . '</td>';
                                echo '<td>' . htmlspecialchars($row['employee_name']) . '</td>';
                                echo '<td>' . htmlspecialchars($row['email']) . '</td>';
                                echo '<td>' . htmlspecialchars($row['department_name']) . '</td>';
                                echo '<td>';
                                echo '<div class="action-buttons">';
                                echo '<a href="edit.php?id=' . $row['employee_id'] . '" class="btn btn-edit">Edit</a>';
                                echo '<a href="delete.php?id=' . $row['employee_id'] . '" class="btn btn-delete" onclick="return confirm(\'Are you sure you want to delete this employee?\')">Delete</a>';
                                echo '</div>';
                                echo '</td>';
                                echo '</tr>';
                            }
                        } else {
                            echo '<tr>';
                            echo '<td colspan="5">';
                            echo '<div class="empty-state">';
                            echo '<p>No employees found. Click "Add New Employee" to get started!</p>';
                            echo '</div>';
                            echo '</td>';
                            echo '</tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </main>
        
        <footer>
            <p>Employee Management System &copy; <?php echo date('Y'); ?></p>
        </footer>
    </div>
    
    <?php
    mysqli_close($conn);
    ?>
</body>
</html>
