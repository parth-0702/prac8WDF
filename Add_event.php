<?php
include 'dbconnection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $conn->real_escape_string($_POST['event_name']);
    $desc = $conn->real_escape_string($_POST['event_desc']);

    $sql = "INSERT INTO events (event_name, event_desc) VALUES ('$name', '$desc')";
    if ($conn->query($sql) === TRUE) {
        echo "Event Added Successfully! <a href='index.html'>Go Back</a>";
    } else {
        echo "Error: " . $conn->error;
    }
}
$conn->close();
?>

