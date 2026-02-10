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
    
    // Table doesn't exist, let's create it
    $sql = "CREATE TABLE IF NOT EXISTS `work_sessions` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `user_id` int(11) NOT NULL,
        `start_time` datetime NOT NULL,
        `end_time` datetime DEFAULT NULL,
        `status` enum('active','ended') NOT NULL DEFAULT 'active',
        `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
        `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (`id`),
        KEY `user_id` (`user_id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    
    if ($conn->query($sql) === TRUE) {
        echo "Table work_sessions created successfully\n";
    } else {
        echo "Error creating table: " . $conn->error . "\n";
    }
}

$conn->close();
?> 