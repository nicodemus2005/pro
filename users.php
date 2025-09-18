<?php
require_once 'conf.php';

// Connect to DB
$host = 'localhost';
$user = 'root';
$pass = '1234'; // or your actual password if set
$db   = 'task_app'; // or 'task_app'? Check your DB name!

$mysqli = new mysqli($host, $user, $pass, $db);
$mysqli = new mysqli($host, $user, $pass, $db);


if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

// Query all users in ascending order by name
$result = $mysqli->query("SELECT name, email FROM users ORDER BY name ASC");

if ($result->num_rows > 0) {
    echo "<h2>Registered Users</h2>";
    echo "<ol>"; // ordered list = numbered
    while ($row = $result->fetch_assoc()) {
        echo "<li>{$row['name']} ({$row['email']})</li>";
    }
    echo "</ol>";
} else {
    echo "No users have signed up yet.";
}

$mysqli->close();
?>