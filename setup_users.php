<?php
/**
 * Setup Default Users
 * Run this file to insert default users with proper password hashes
 */
require_once 'config/database.php';

echo "<h2>Setup Default Users</h2>";

$users = [
    [
        'name' => 'Admin User',
        'email' => 'admin@salon.com',
        'password' => 'admin123',
        'phone' => '0300-1234567',
        'role' => 'admin'
    ],
    [
        'name' => 'Receptionist',
        'email' => 'receptionist@salon.com',
        'password' => 'recep123',
        'phone' => '0300-2345678',
        'role' => 'receptionist'
    ],
    [
        'name' => 'Stylist',
        'email' => 'stylist@salon.com',
        'password' => 'stylist123',
        'phone' => '0300-3456789',
        'role' => 'stylist'
    ]
];

$db = getDB();

foreach ($users as $user) {
    // Check if user exists
    $existing = $db->fetchOne("SELECT id FROM users WHERE email = ?", [$user['email']]);
    
    if ($existing) {
        // Update password if exists
        $hashedPassword = password_hash($user['password'], HASH_ALGO, ['cost' => HASH_COST]);
        $db->execute(
            "UPDATE users SET password = ? WHERE email = ?",
            [$hashedPassword, $user['email']]
        );
        echo "<p style='color: orange;'>Updated password for: {$user['email']} (Password: {$user['password']})</p>";
    } else {
        // Insert new user
        $hashedPassword = password_hash($user['password'], HASH_ALGO, ['cost' => HASH_COST]);
        $db->execute(
            "INSERT INTO users (name, email, password, phone, role, is_active) VALUES (?, ?, ?, ?, ?, 1)",
            [
                $user['name'],
                $user['email'],
                $hashedPassword,
                $user['phone'],
                $user['role']
            ]
        );
        echo "<p style='color: green;'>Created user: {$user['email']} (Password: {$user['password']})</p>";
    }
}

echo "<p><strong>Setup complete!</strong></p>";
echo "<p><a href='login.php'>Go to Login Page</a></p>";
