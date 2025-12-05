<?php

$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'vulnerable_db';

echo "<!DOCTYPE html>
<html>
<head>
    <title>Database Setup</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 50px auto; padding: 20px; }
        .success { color: green; background: #d4edda; padding: 10px; border-radius: 5px; margin: 10px 0; }
        .error { color: red; background: #f8d7da; padding: 10px; border-radius: 5px; margin: 10px 0; }
        .info { background: #d1ecf1; padding: 10px; border-radius: 5px; margin: 10px 0; }
        table { border-collapse: collapse; width: 100%; margin: 20px 0; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #667eea; color: white; }
    </style>
</head>
<body>
    <h1>Database Setup Script</h1>
";

// Connect to MySQL (without database selected)
$conn = new mysqli($host, $user, $pass);

if ($conn->connect_error) {
    echo "<div class='error'>Connection failed: " . $conn->connect_error . "</div>";
    echo "<p>Make sure XAMPP is running and MySQL is started.</p>";
    exit();
}

echo "<div class='success'>Connected to MySQL server</div>";

$sql = "CREATE DATABASE IF NOT EXISTS $dbname";
if ($conn->query($sql) === TRUE) {
    echo "<div class='success'>Database '$dbname' created successfully</div>";
} else {
    echo "<div class='error'>Error creating database: " . $conn->error . "</div>";
}

$conn->select_db($dbname);

$sql = "DROP TABLE IF EXISTS users";
$conn->query($sql);

$sql = "CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100),
    role VARCHAR(20) DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if ($conn->query($sql) === TRUE) {
    echo "<div class='success'>Table 'users' created successfully</div>";
} else {
    echo "<div class='error'>Error creating table: " . $conn->error . "</div>";
}

$users = [
    ['admin', 'super_secret_password_123', 'admin@example.com', 'admin'],
    ['john', 'password123', 'john@example.com', 'user'],
    ['alice', 'alice2023', 'alice@example.com', 'user'],
    ['bob', 'bobsecure', 'bob@example.com', 'user'],
    ['sarah', 'sarah456', 'sarah@example.com', 'moderator']
];

foreach ($users as $user) {
    $sql = "INSERT INTO users (username, password, email, role) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $user[0], $user[1], $user[2], $user[3]);
    $stmt->execute();
}

echo "<div class='success'>Sample users inserted</div>";

$sql = "DROP TABLE IF EXISTS secrets";
$conn->query($sql);

$sql = "CREATE TABLE secrets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    secret_name VARCHAR(100),
    secret_value TEXT,
    owner VARCHAR(50)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if ($conn->query($sql) === TRUE) {
    echo "<div class='success'>Table 'secrets' created successfully</div>";
}

$secrets = [
    ['API_KEY', 'sk-1234567890abcdef', 'admin'],
    ['DATABASE_PASSWORD', 'MyS3cr3tP@ssw0rd', 'admin'],
    ['CREDIT_CARD', '4532-1234-5678-9010', 'john'],
    ['SSN', '123-45-6789', 'alice']
];

foreach ($secrets as $secret) {
    $sql = "INSERT INTO secrets (secret_name, secret_value, owner) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $secret[0], $secret[1], $secret[2]);
    $stmt->execute();
}

echo "<div class='success'>Sample secrets inserted</div>";

$result = $conn->query("SELECT id, username, email, role FROM users");
echo "<h2>Users Created:</h2>";
echo "<table>";
echo "<tr><th>ID</th><th>Username</th><th>Email</th><th>Role</th></tr>";
while ($row = $result->fetch_assoc()) {
    echo "<tr><td>{$row['id']}</td><td>{$row['username']}</td><td>{$row['email']}</td><td>{$row['role']}</td></tr>";
}
echo "</table>";

$result = $conn->query("SELECT id, secret_name, owner FROM secrets");
echo "<h2>Secrets Table (Hidden Data):</h2>";
echo "<table>";
echo "<tr><th>ID</th><th>Secret Name</th><th>Owner</th></tr>";
while ($row = $result->fetch_assoc()) {
    echo "<tr><td>{$row['id']}</td><td>{$row['secret_name']}</td><td>{$row['owner']}</td></tr>";
}
echo "</table>";

echo "<div class='info'>
    <h3>Setup Complete!</h3>
    <p>You can now:</p>
    <ul>
        <li>Access the application at: <a href='index.html'>index.html</a></li>
        <li>Read the exploitation guide: <a href='EXPLOITATION_GUIDE.md'>EXPLOITATION_GUIDE.md</a></li>
        <li>Try SQL injection attacks!</li>
    </ul>
    <p><strong>Sample Login:</strong> admin / super_secret_password_123</p>
    <p><strong>SQL Injection Test:</strong> Username: <code>admin' --</code> (any password)</p>
</div>";

$conn->close();

echo "</body></html>";
?>
