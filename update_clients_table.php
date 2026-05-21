<?php
/**
 * Script to add password column to clients table
 * Run this once to update the database
 */
require_once 'config/database.php';

$db = getDB();

// Check if password column exists
$checkColumn = $db->fetchOne("SHOW COLUMNS FROM clients LIKE 'password'");

if (!$checkColumn) {
    $db->execute("ALTER TABLE clients ADD COLUMN password VARCHAR(255) NULL AFTER phone");
    echo "Password column added to clients table successfully!<br>";
} else {
    echo "Password column already exists in clients table.<br>";
}

// Create contact_messages table if not exists
$db->execute("CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    subject VARCHAR(255),
    message TEXT NOT NULL,
    status ENUM('new', 'read', 'replied') DEFAULT 'new',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

echo "Contact messages table created/verified successfully!<br>";
echo "<br>Database update complete! <a href='index.php'>Go to Home</a>";
