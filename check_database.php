<?php
// Database connection details
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'company_dashboard';

// Create connection
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "Connected successfully\n";

// Check work_sessions table
$sql = "SHOW TABLES LIKE 'work_sessions'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "work_sessions table exists\n";
    
    // Check columns in work_sessions table
    $sql = "SHOW COLUMNS FROM work_sessions";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        echo "Columns in work_sessions table:\n";
        while($row = $result->fetch_assoc()) {
            echo "- " . $row["Field"] . " (" . $row["Type"] . ")\n";
        }
    } else {
        echo "No columns found in work_sessions table\n";
    }
} else {
    echo "work_sessions table does not exist\n";
}

$conn->close();
?> 