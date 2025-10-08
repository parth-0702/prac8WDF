<?php
include 'dbconnection.php';

$sql = "SELECT * FROM events ORDER BY created_at DESC";
$result = $conn->query($sql);

echo "<h1>All Events</h1>";
while ($row = $result->fetch_assoc()) {
    echo "<div style='border:1px solid #ccc; margin:10px; padding:10px'>";
    echo "<h2>" . $row['event_name'] . "</h2>";
    echo "<p>" . $row['event_desc'] . "</p>";
    echo "<a href='update_event.php?id=" . $row['id'] . "'>Edit</a>";
    echo "</div>";
}

$conn->close();
?>
