<?php
include 'dbconnection.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $name = $conn->real_escape_string($_POST['event_name']);
        $desc = $conn->real_escape_string($_POST['event_desc']);

        $sql = "UPDATE events SET event_name='$name', event_desc='$desc' WHERE id=$id";
        if ($conn->query($sql) === TRUE) {
            echo "Event Updated! <a href='view_events.php'>Back</a>";
        } else {
            echo "Error: " . $conn->error;
        }
    } else {
        $res = $conn->query("SELECT * FROM events WHERE id=$id");
        $row = $res->fetch_assoc();
        ?>
        <form method="POST">
            <input type="text" name="event_name" value="<?php echo $row['event_name']; ?>" required>
            <textarea name="event_desc"><?php echo $row['event_desc']; ?></textarea>
            <button type="submit">Update</button>
        </form>
        <?php
    }
}
$conn->close();
?>

