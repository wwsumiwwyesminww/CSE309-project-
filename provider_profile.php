<!-------Nusrat Jahan Sumaya, ID:2110096, section 03-->

<?php
$conn = new mysqli("localhost", "root", "", "safehom_ai");

$id = $_GET['id'];

// Fetch provider
$providerQuery = "SELECT * FROM providers WHERE id = '$id'";
$providerResult = $conn->query($providerQuery);
$provider = $providerResult->fetch_assoc();

// Fetch reviews
$reviewQuery = "SELECT * FROM reviews WHERE providerId = '$id'";
$reviews = $conn->query($reviewQuery);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Provider Profile</title>
    <style>
        body {
        font-family: Arial, sans-serif;
        background: #f5f5f5;
        margin: 0;
    }

    /* NAVBAR */
    .navbar {
        background: #1e2a38;
        color: white;
        padding: 14px 25px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 3px 10px rgba(0,0,0,0.2);
    }

    .navbar .logo {
        font-weight: bold;
        font-size: 18px;
    }

    .nav-right {
        display: flex;
        gap: 18px;
        align-items: center;
    }

    .nav-right a {
        color: white;
        text-decoration: none;
        padding: 6px 10px;
        border-radius: 6px;
        font-size: 14px;
    }

    .nav-right a:hover {
        background: rgba(255,255,255,0.15);
    }

    /* CARD */
    .card {
        max-width: 600px;
        margin: 30px auto;
        background: white;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }

    .card img {
        border-radius: 50%;
        margin-top: 10px;
    }

    .review {
        border-top: 1px solid #ddd;
        padding: 10px 0;
    }

    h2, h3 {
        margin-bottom: 10px;
    }

    </style>
    <script>
    function logout() {
        localStorage.removeItem("role");
    }
  </script>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
    <div class="logo">Safehome-AI</div>

    <div class="nav-right">
        <a href="home.html">Home</a>
        <a href="allServices.html">All Services</a>
        <a href="login.html" onclick="logout()">Logout</a>
        <a href="login.html">Register</a>
        <span>🛒</span>
    </div>
</div>

<div class="card">
    <h2>👨‍🔧 <?= $provider['name'] ?></h2>

    <p style="color:green;">✔ Verified & Trusted Provider</p>

    <img src="<?= $provider['image'] ?>" width="100" style="border-radius:50%;">

    <p><strong>Contact:</strong> <?= $provider['contact'] ?></p>
    <p><strong>Experience:</strong> <?= $provider['experience'] ?></p>

    <?php
    $avgQuery = "SELECT AVG(rating) as avgRating, COUNT(*) as total FROM reviews WHERE providerId = '$id'";
    $avgResult = $conn->query($avgQuery);
    $avgData = $avgResult->fetch_assoc();

    $avgRating = round($avgData['avgRating'], 1);
    $totalReviews = $avgData['total'];
    ?>

    <p>
        <strong>Rating:</strong> ⭐ <?= $avgRating ?: 0 ?> / 5 (<?= $totalReviews ?> reviews)
    </p>

    <h3>💬 Customer Reviews</h3>

    <?php while ($row = $reviews->fetch_assoc()) { ?>
        <div class="review">
            <strong><?= $row['customerName'] ?></strong> ⭐ <?= $row['rating'] ?>/5
            <p><?= $row['comment'] ?></p>
        </div>
    <?php } ?>
</div>

</body>
</html>