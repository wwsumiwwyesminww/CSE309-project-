<!----Shahida Yesmin Sumi, ID:2110727, Section-03---->

<?php
// Database connection
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "safehom_ai";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (!isset($_GET['id'])) {
    die("Request not found.");
}

$requestId = intval($_GET['id']);

$sql = "SELECT r.*, p.name AS providerName, p.contact AS providerContact, 
               p.profileLink AS providerLink, p.reachingTime AS providerTime
        FROM requests r
        LEFT JOIN providers p ON r.providerId = p.id
        WHERE r.id = $requestId";

$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $data = $result->fetch_assoc();
} else {
    die("Request not found.");
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Service Confirmation</title>
  <link rel="stylesheet" href="confirmation.css">
</head>
<body>

<!-- NAVBAR -->
<div class="navbar">
    <div class="logo">Safehome-AI</div>
    <script>
    function logout() {
        localStorage.removeItem("role");
    }
    </script>

    <div class="nav-right">
        <a href="home.html"><button class="pay">Home</button></a>
        <a href="allServices.html">All Services</a>
        <a href="login.html" onclick="logout()">Logout</a>
        <a href="login.html">Register</a>
        <span>🛒</span>
    </div>
</div>

  <div class="invoice-container">
    <h2>✅ Request confirmed! A verified provider will head to your location shortly.</h2>

    <section class="invoice-section">
      <h3>📋 Request Information</h3>
      <p><strong>Request ID:</strong> <?= htmlspecialchars($data['id']) ?></p>
      <p><strong>Location:</strong> <?= htmlspecialchars($data['location']) ?></p>
      <p><strong>Customer Contact:</strong> <?= htmlspecialchars($data['phone']) ?></p>
      <p><strong>Service Name:</strong> <?= htmlspecialchars($data['service']) ?></p>
      <p><strong>Service Type:</strong> <?= htmlspecialchars($data['serviceType']) ?></p>
      <p><strong>Preferred Time:</strong> <?= htmlspecialchars($data['time']) ?></p>
      <p><strong>Room/Area:</strong> <?= htmlspecialchars($data['room']) ?></p>
      <p><strong>Description:</strong> <?= htmlspecialchars($data['description']) ?></p>
    </section>

    <section class="invoice-section">
      <h3>👨‍🔧 Service Provider Information</h3>
      <p><strong>ID:</strong> <?= htmlspecialchars($data['providerId']) ?></p>
      <p><strong>Name:</strong> <?= htmlspecialchars($data['providerName']) ?></p>
      <p><strong>Contact:</strong> <?= htmlspecialchars($data['providerContact']) ?></p>
      <p><strong>Profile:</strong> <a href="/SAFEHOM-AI/provider_profile.php?id=<?= urlencode($data['providerId']) ?>">View Profile</a></p>
      <p><strong>Estimated Arrival:</strong> <?= htmlspecialchars($data['providerTime']) ?></p>
    </section>

    <section class="invoice-section">
      <h3>🔥 AI Severity Detection Result</h3>
      <p><strong>Severity:</strong> <?= htmlspecialchars($data['severity']) ?></p>
      <p><strong>Priority:</strong> <?= htmlspecialchars($data['priority']) ?></p>
      <div class="severity-scale">
        <span class="<?= $data['severity']=='Low'?'active':'' ?>">Low</span> |
        <span class="<?= $data['severity']=='Medium'?'active':'' ?>">Medium</span> |
        <span class="<?= $data['severity']=='High'?'active':'' ?>">High</span>
      </div>
    </section>

    <section class="invoice-section">
      <h3>⚠️ Emergency Safety Tips</h3>
      <p><?= nl2br(htmlspecialchars($data['guidance'])) ?></p>
      
      <?php if ($data['status'] != "Completed") { ?>
      <form method="POST" action="cancel_request.php">
      <input type="hidden" name="id" value="<?= $data['id'] ?>">
      <button style="background:red; color:white; padding:8px 15px;">
      ❌ Cancel Request
      </button>
      </form>
      <?php } ?>

      <?php if ($data['status'] == "Completed") { ?>
      <a href="review.php?providerId=<?= $data['providerId'] ?>">
      <button>⭐ Give Review</button>
      </a>
      <?php } ?>
    </section>
  </div>
</body>
</html>

