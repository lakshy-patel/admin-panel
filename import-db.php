<?php
/**
 * Database Import Script
 * Run this script to create the database tables
 */

// MySQL connection (no database selected yet)
$conn = new mysqli('localhost', 'root', '', '');

if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

// Read and execute SQL file
$sql = file_get_contents('database.sql');
$queries = array_filter(array_map('trim', explode(';', $sql)));

foreach ($queries as $query) {
    if (!empty($query)) {
        if (!$conn->query($query)) {
            die('Error executing query: ' . $conn->error . "\n\nQuery: " . $query);
        }
    }
}

echo "✓ Database imported successfully!\n";
echo "✓ Tables created: users, audit_logs\n";
echo "✓ Sample admin user created (username: admin, password: admin123)\n";

$conn->close();
?>
