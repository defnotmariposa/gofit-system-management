<?php
// fix_passwords.php
// RUN THIS ONCE to convert plain text passwords to hashes
require_once 'db_connect.php';

echo "<h1>Password Migration Tool</h1>";

try {
    // 1. Get all users
    $stmt = $pdo->query("SELECT id, name, password FROM users");
    $users = $stmt->fetchAll();

    foreach ($users as $user) {
        // Check if already hashed (simple check: length > 50 and starts with $)
        if (strlen($user['password']) > 50 && substr($user['password'], 0, 1) === '$') {
            echo "Skipping {$user['name']} (Already hashed)<br>";
            continue;
        }

        // Hash the password
        $newHash = password_hash($user['password'], PASSWORD_DEFAULT);

        // Update DB
        $update = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
        $update->execute([$newHash, $user['id']]);

        echo "Updated {$user['name']} <br>";
    }

    echo "<h2>Done! All passwords are now secure.</h2>";
    echo "<p>You can now login with 'password123' (or whatever they were).</p>";

} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>