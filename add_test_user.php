<?php
// Script to add a test user to your existing database
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Add Test User</h1>";

try {
    // Include database connection
    require_once __DIR__ . '/includes/db.php';
    echo "<p style='color: green;'>✓ Database connection successful</p>";
    
    // Check if users table exists
    $stmt = $pdo->query("SHOW TABLES LIKE 'users'");
    if (!$stmt->fetch()) {
        echo "<p style='color: red;'>✗ Users table not found</p>";
        exit;
    }
    
    // Check table structure
    echo "<h3>Users Table Structure:</h3>";
    $stmt = $pdo->query("DESCRIBE users");
    $columns = $stmt->fetchAll();
    
    echo "<table border='1' style='border-collapse: collapse;'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th></tr>";
    foreach ($columns as $col) {
        echo "<tr>";
        echo "<td>{$col['Field']}</td>";
        echo "<td>{$col['Type']}</td>";
        echo "<td>{$col['Null']}</td>";
        echo "<td>{$col['Key']}</td>";
        echo "<td>{$col['Default']}</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    // Check if test user already exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute(['test@example.com']);
    
    if ($stmt->fetch()) {
        echo "<p style='color: orange;'>⚠ Test user already exists</p>";
    } else {
        echo "<h3>Creating Test User...</h3>";
        
        // Create test user with password 'test123'
        $hash = password_hash('test123', PASSWORD_DEFAULT);
        
        // Prepare insert statement based on available columns
        $stmt = $pdo->prepare("INSERT INTO users (full_name, email, password_hash, phone, is_admin) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute(['Test User', 'test@example.com', $hash, '+254700000000', 0]);
        
        echo "<p style='color: green;'>✓ Test user created successfully!</p>";
        echo "<p><strong>Email:</strong> test@example.com</p>";
        echo "<p><strong>Password:</strong> test123</p>";
    }
    
    // Check if admin user exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute(['admin@safari.local']);
    
    if (!$stmt->fetch()) {
        echo "<h3>Creating Admin User...</h3>";
        
        $hash = password_hash('admin@tours', PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (full_name, email, password_hash, phone, is_admin) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute(['Administrator', 'admin@safari.local', $hash, NULL, 1]);
        
        echo "<p style='color: green;'>✓ Admin user created successfully!</p>";
        echo "<p><strong>Username:</strong> admin</p>";
        echo "<p><strong>Password:</strong> admin@tours</p>";
    } else {
        echo "<p style='color: green;'>✓ Admin user already exists</p>";
    }
    
    echo "<hr>";
    echo "<h3>Test Credentials:</h3>";
    echo "<p><strong>Admin Login:</strong> username: admin, password: admin@tours</p>";
    echo "<p><strong>User Login:</strong> email: test@example.com, password: test123</p>";
    echo "<p><a href='admin_login.php'>Go to Admin Login</a> | <a href='login.php'>Go to User Login</a></p>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Error: " . htmlspecialchars($e->getMessage()) . "</p>";
    
    // Show more details about the error
    if ($e instanceof PDOException) {
        echo "<p><strong>SQL State:</strong> " . $e->getCode() . "</p>";
        echo "<p><strong>Error Info:</strong></p>";
        print_r($e->errorInfo);
    }
}
?>
