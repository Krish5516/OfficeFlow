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

// Get column type for status
$sql = "SHOW COLUMNS FROM work_sessions LIKE 'status'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    echo "Status column type: " . $row["Type"] . "\n";
    
    // Update the enum values if needed
    if ($row["Type"] === "enum('active','completed')") {
        $sql = "ALTER TABLE work_sessions MODIFY COLUMN status ENUM('active','ended') NOT NULL DEFAULT 'active'";
        if ($conn->query($sql) === TRUE) {
            echo "Updated status enum values to 'active','ended'\n";
        } else {
            echo "Error updating status enum: " . $conn->error . "\n";
        }
    }
}

// Check all columns after update
$sql = "SHOW COLUMNS FROM work_sessions";
$result = $conn->query($sql);
echo "\nCurrent structure of work_sessions table:\n";
while($row = $result->fetch_assoc()) {
    echo "- " . $row["Field"] . " (" . $row["Type"] . ")\n";
}

$conn->close();
?> 