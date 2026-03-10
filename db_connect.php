<?php

define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root');      
define('DB_PASSWORD', '');          
define('DB_NAME', 'employee_db');   
/**
 * Creates and returns a database connection
 * 
 * @return mysqli Returns a mysqli connection object
 */
function getDBConnection() {
    $connection = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);
    
    if ($connection === false) {
        die("ERROR: Could not connect to database. " . mysqli_connect_error());
    }
    
    mysqli_set_charset($connection, "utf8mb4");
    
    return $connection;
}

function closeDBConnection($connection) {
    mysqli_close($connection);
}
?>
