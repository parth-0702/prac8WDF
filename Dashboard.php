<?php
include 'dbconnection.php';

$sql = "SELECT * FROM events ORDER BY created_at DESC LIMIT 5";
$result = $conn->query($sql);

echo "<h1>Dashboard - Latest 5 Events</h1>";
while ($row = $result->fetch_assoc()) {
    echo "<div style='border:1px solid #ccc; margin:10px; padding:10px'>";
    echo "<h2>" . $row['event_name'] . "</h2>";
    echo "<p>" . $row['event_desc'] . "</p>";
    echo "</div>";
}

$conn->close();
?>
