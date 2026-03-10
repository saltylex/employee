<?php

require_once 'db_connect.php';

$message = '';  

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $employee_name = trim($_POST['employee_name']);
    $email = trim($_POST['email']);
    $department_id = $_POST['department_id'];
    
    if (empty($employee_name) || empty($email) || empty($department_id)) {
        $message = '<div class="message error">All fields are required!</div>';
    } else {
        $conn = getDBConnection();
        
        
        $sql = "INSERT INTO employees (employee_name, email, department_id) 
                VALUES (?, ?, ?)";
        
        $stmt = mysqli_prepare($conn, $sql);
        
        mysqli_stmt_bind_param($stmt, 'ssi', $employee_name, $email, $department_id);
        
        if (mysqli_stmt_execute($stmt)) {
            header('Location: index.php?message=added');
            exit();
        } else {
            $message = '<div class="message error">Error: ' . mysqli_error($conn) . '</div>';
        }
        
        mysqli_stmt_close($stmt);
        mysqli_close($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Employee - Employee Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Add New Employee</h1>
            <p>Fill in the employee details below</p>
        </header>
        
        <main>
            <div class="form-container">
                <!-- Display message if any -->
                <?php echo $message; ?>
                
                <!-- Employee Form -->
                <form action="add.php" method="POST">
                    <div class="form-group">
                        <label for="employee_name">Employee Name</label>
                        <input type="text" 
                               id="employee_name" 
                               name="employee_name" 
                               placeholder="Enter employee name"
                               required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" 
                               id="email" 
                               name="email" 
                               placeholder="Enter email address"
                               required>
                    </div>
                    
                    <div class="form-group">
                        <label for="department_id">Department</label>
                        <select id="department_id" name="department_id" required>
                            <option value="">-- Select Department --</option>
                            <?php
                            // Fetch departments for dropdown
                            $conn = getDBConnection();
                            
                            $dept_sql = "SELECT department_id, department_name 
                                         FROM departments 
                                         ORDER BY department_name";
                            
                            $dept_result = mysqli_query($conn, $dept_sql);
                            
                            // Loop through departments and create options
                            while ($dept = mysqli_fetch_assoc($dept_result)) {
                                echo '<option value="' . $dept['department_id'] . '">';
                                echo htmlspecialchars($dept['department_name']);
                                echo '</option>';
                            }
                            
                            mysqli_close($conn);
                            ?>
                        </select>
                    </div>
                    
                    <div class="form-buttons">
                        <button type="submit" class="btn btn-submit">Add Employee</button>
                        <a href="index.php" class="btn btn-back">Cancel</a>
                    </div>
                </form>
            </div>
        </main>
        
        <footer>
            <p>Employee Management System &copy; <?php echo date('Y'); ?></p>
        </footer>
    </div>
</body>
</html>
