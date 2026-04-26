<!----Shahida Yesmin Sumi, ID:2110727, section 03--->


<?php
$conn = new mysqli("localhost", "root", "", "safehom_ai");

$id = $_POST['id'];
$status = $_POST['status'];

$sql = "UPDATE requests SET status='$status' WHERE id=$id";

if ($conn->query($sql)) {
    header("Location: /SAFEHOM-AI/admin.php");
} else {
    echo "Error updating status";
}
?>