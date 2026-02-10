<?php
// Database connection details
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'employee_tracking';

// Create connection
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "Connected successfully to $database\n";

// Read SQL file
$sql = file_get_contents('application/sql/tasks.sql');

// Execute multi-query SQL
if ($conn->multi_query($sql)) {
    echo "Tasks tables created successfully\n";
    
    // Process results of multiple queries
    do {
        // Store first result set
        if ($result = $conn->store_result()) {
            $result->free();
        }
    } while ($conn->more_results() && $conn->next_result());
} else {
    echo "Error executing SQL: " . $conn->error . "\n";
}

$conn->close();
?> 