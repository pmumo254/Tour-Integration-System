<?php
// Simple script to check existing users in your database
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Database Users Check</h1>";

try {
    // Include database connection
    require_once __DIR__ . '/includes/db.php';
    echo "<p style='color: green;'>✓ Database connection successful</p>";
    
    // Check what tables exist
    echo "<h3>Available Tables:</h3>";
    $stmt = $pdo->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    if (empty($tables)) {
        echo "<p style='color: red;'>✗ No tables found in database</p>";
    } else {
        echo "<ul>";
        foreach ($tables as $table) {
            echo "<li>{$table}</li>";
        }
        echo "</ul>";
    }
    
    // Check if users table exists and show users
    if (in_array('users', $tables)) {
        echo "<h3>Users in Database:</h3>";
        $stmt = $pdo->query("SELECT id, full_name, email, is_admin, created_at FROM users");
        $users = $stmt->fetchAll();
        
        if (count($users) > 0) {
            echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
            echo "<tr><th>ID</th><th>Name</th><th>Email</th><th>Admin</th><th>Created</th></tr>";
            foreach ($users as $user) {
                echo "<tr>";
                echo "<td>{$user['id']}</td>";
                echo "<td>{$user['full_name']}</td>";
                echo "<td>{$user['email']}</td>";
                echo "<td>" . ($user['is_admin'] ? 'Yes' : 'No') . "</td>";
                echo "<td>{$user['created_at']}</td>";
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "<p style='color: orange;'>⚠ No users found in users table</p>";
        }
        
        // Test password verification for first user
        if (count($users) > 0) {
            echo "<h3>Password Test:</h3>";
            $firstUser = $users[0];
            echo "<p>Testing password verification for user: {$firstUser['email']}</p>";
            
            // Check if password_hash field exists
            $stmt = $pdo->query("DESCRIBE users");
            $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
            
            if (in_array('password_hash', $columns)) {
                echo "<p style='color: green;'>✓ password_hash column exists</p>";
                
                // Get the actual password hash
                $stmt = $pdo->prepare("SELECT password_hash FROM users WHERE id = ?");
                $stmt->execute([$firstUser['id']]);
                $hash = $stmt->fetchColumn();
                
                if ($hash) {
                    echo "<p>Password hash found: " . substr($hash, 0, 20) . "...</p>";
                    
                    // Test with a sample password
                    if (password_verify('test123', $hash)) {
                        echo "<p style='color: green;'>✓ Password 'test123' matches this user</p>";
                    } else {
                        echo "<p style='color: orange;'>⚠ Password 'test123' does not match</p>";
                    }
                } else {
                    echo "<p style='color: red;'>✗ No password hash found for this user</p>";
                }
            } else {
                echo "<p style='color: red;'>✗ password_hash column not found</p>";
                echo "<p>Available columns: " . implode(', ', $columns) . "</p>";
            }
        }
        
    } else {
        echo "<p style='color: red;'>✗ Users table not found</p>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Error: " . htmlspecialchars($e->getMessage()) . "</p>";
}

echo "<hr>";
echo "<h3>Next Steps:</h3>";
echo "<p>1. Check if your users table has the correct structure</p>";
echo "<p>2. Ensure users have password_hash values</p>";
echo "<p>3. Test login with existing user credentials</p>";
echo "<p><a href='login.php'>Go to Login</a> | <a href='admin_login.php'>Go to Admin Login</a></p>";
?>
