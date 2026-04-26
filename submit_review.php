<!-------Nusrat Jahan Sumaya, ID:2110096, section 03-->

<?php
$conn = new mysqli("localhost", "root", "", "safehom_ai");

$name = $_POST['name'];
$rating = intval($_POST['rating']);
$comment = $_POST['comment'];
$providerId = $_POST['providerId'];

// Insert review
$sql = "INSERT INTO reviews (providerId, customerName, rating, comment)
        VALUES ('$providerId', '$name', $rating, '$comment')";

if ($conn->query($sql)) {

    // Update average rating in providers table
    $avgSql = "SELECT AVG(rating) as avgRating, COUNT(*) as total 
               FROM reviews WHERE providerId='$providerId'";
    $result = $conn->query($avgSql);
    $row = $result->fetch_assoc();

    $avg = round($row['avgRating'], 1);
    $total = $row['total'];

    $update = "UPDATE providers 
               SET rating='$avg', totalReviews='$total' 
               WHERE id='$providerId'";
    $conn->query($update);

    echo "<script>alert('Review submitted!'); window.location.href='request_form.html';</script>";

} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>