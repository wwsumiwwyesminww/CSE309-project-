<!-------Nusrat Jahan Sumaya, ID:2110096, section 03-->

<?php
$conn = new mysqli("localhost", "root", "", "safehom_ai");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$id = intval($_POST['id']);

// Option 1: Update status
$sql = "UPDATE requests SET status='Cancelled' WHERE id=$id";

if ($conn->query($sql)) {
    echo "<script>alert('Request Cancelled'); window.location.href='request_form.html';</script>";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>