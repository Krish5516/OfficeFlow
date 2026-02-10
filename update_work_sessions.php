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

// First, get the current columns
$sql = "SHOW COLUMNS FROM work_sessions";
$result = $conn->query($sql);
$columns = [];
while($row = $result->fetch_assoc()) {
    $columns[] = $row["Field"];
}

echo "Current columns: " . implode(", ", $columns) . "\n";

// Add missing status column
if (!in_array('status', $columns)) {
    $sql = "ALTER TABLE work_sessions ADD status enum('active','ended') NOT NULL DEFAULT 'active'";
    if ($conn->query($sql) === TRUE) {
        echo "Added status column\n";
    } else {
        echo "Error adding status column: " . $conn->error . "\n";
    }
}

// Add missing created_at column
if (!in_array('created_at', $columns)) {
    $sql = "ALTER TABLE work_sessions ADD created_at timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP";
    if ($conn->query($sql) === TRUE) {
        echo "Added created_at column\n";
    } else {
        echo "Error adding created_at column: " . $conn->error . "\n";
    }
}

// Check the final structure
$sql = "SHOW COLUMNS FROM work_sessions";
$result = $conn->query($sql);
echo "\nFinal structure of work_sessions table:\n";
while($row = $result->fetch_assoc()) {
    echo "- " . $row["Field"] . " (" . $row["Type"] . ")\n";
}

$conn->close();
?> 