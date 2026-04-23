<?php
try {
    $pdo = new PDO('mysql:host=127.0.0.1;port=3306;dbname=habittrack', 'root', '');
    echo 'MySQL connection successful';
} catch(Exception $e) {
    echo 'MySQL connection failed: ' . $e->getMessage();
}
?>