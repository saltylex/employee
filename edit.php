<?php

require_once 'db_connect.php';

$message = '';  
$employee = null; 

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: index.php');
    exit();
}

$employee_id = $_GET['id'];

$conn = getDBConnection();

$sql = "SELECT employee_name, email, department_id FROM employees WHERE employee_id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 'i', $employee_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) == 1) {
    $employee = mysqli_fetch_assoc($result);
} else {
    mysqli_close($conn);
    header('Location: index.php');
    exit();
}

mysqli_stmt_close($stmt);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $employee_name = trim($_POST['employee_name']);
    $email = trim($_POST['email']);
    $department_id = $_POST['department_id'];
    
    if (empty($employee_name) || empty($email) || empty($department_id)) {
        $message = '<div class="message error">All fields are required!</div>';
    } else {
        /**
         * UPDATE Query:
         * Updates employee record in the database
         * WHERE clause ensures we only update the specific employee
         */
        $update_sql = "UPDATE employees 
                        SET employee_name = ?, email = ?, department_id = ? 
                        WHERE employee_id = ?";
        
        $update_stmt = mysqli_prepare($conn, $update_sql);
        
        mysqli_stmt_bind_param($update_stmt, 'ssii', $employee_name, $email, $department_id, $employee_id);
        
        if (mysqli_stmt_execute($update_stmt)) {
            header('Location: index.php?message=updated');
            exit();
        } else {
            $message = '<div class="message error">Error: ' . mysqli_error($conn) . '</div>';
        }
        
        mysqli_stmt_close($update_stmt);
    }
}

mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Employee - Employee Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Edit Employee</h1>
            <p>Update employee details below</p>
        </header>
        
        <main>
            <div class="form-container">
                <?php echo $message; ?>
                
                <form action="edit.php?id=<?php echo $employee_id; ?>" method="POST">
                    <div class="form-group">
                        <label for="employee_name">Employee Name</label>
                        <input type="text" 
                               id="employee_name" 
                               name="employee_name" 
                               value="<?php echo htmlspecialchars($employee['employee_name']); ?>"
                               required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" 
                               id="email" 
                               name="email" 
                               value="<?php echo htmlspecialchars($employee['email']); ?>"
                               required>
                    </div>
                    
                    <div class="form-group">
                        <label for="department_id">Department</label>
                        <select id="department_id" name="department_id" required>
                            <option value="">-- Select Department --</option>
                            <?php
                            $conn = getDBConnection();
                            
                            $dept_sql = "SELECT department_id, department_name 
                                         FROM departments 
                                         ORDER BY department_name";
                            
                            $dept_result = mysqli_query($conn, $dept_sql);
                            
                            while ($dept = mysqli_fetch_assoc($dept_result)) {
                                $selected = ($dept['department_id'] == $employee['department_id']) ? 'selected' : '';
                                echo '<option value="' . $dept['department_id'] . '" ' . $selected . '>';
                                echo htmlspecialchars($dept['department_name']);
                                echo '</option>';
                            }
                            
                            mysqli_close($conn);
                            ?>
                        </select>
                    </div>
                    
                    <div class="form-buttons">
                        <button type="submit" class="btn btn-submit">Update Employee</button>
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
