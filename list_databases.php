<?php
// Database connection details
$host = 'localhost';
$username = 'root';
$password = '';

// Create connection without specifying a database
$conn = new mysqli($host, $username, $password);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "Connected successfully\n";

// Get the list of databases
$sql = "SHOW DATABASES";
$result = $conn->query($sql);

if (!$result) {
    echo "Error: " . $conn->error . "\n";
} else {
    if ($result->num_rows > 0) {
        echo "Available databases:\n";
        while($row = $result->fetch_assoc()) {
            echo "- " . $row["Database"] . "\n";
        }
    } else {
        echo "No databases found\n";
    }
}

$conn->close();
?> 