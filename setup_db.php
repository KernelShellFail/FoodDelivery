<?php
require_once 'config/db.php';

$sql = file_get_contents('sql/schema.sql');

try {
    $pdo->exec($sql);
    echo "Database and tables created successfully.";
} catch (PDOException $e) {
    echo "Error creating database: " . $e->getMessage();
}
?>