   
<?php
$host = 'localhost';
$dbname = 'employees';
$username = 'root';
$password = '';

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password); 
    echo "<br>";
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>
 