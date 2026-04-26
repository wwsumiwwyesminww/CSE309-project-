<!----Shahida Yesmin Sumi, ID:2110727, Section-03---->


<?php
$conn = new mysqli("localhost", "root", "", "safehom_ai");

// Get requests sorted by priority
$sql = "SELECT * FROM requests 
ORDER BY 
  CASE WHEN priority='High' THEN 1 ELSE 2 END,
  id DESC";

$result = $conn->query($sql);
?>

<script>
  const role = localStorage.getItem("role");
  if (role !== "admin") {
    window.location.href = "login.html";
  }
</script>

<!DOCTYPE html>
<html>
<head>
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="admin.css">
  <style>
    body { font-family: Arial; background:#f4f7f8; }
    .container { width: 90%; margin:auto; }
    .card {
      background:white;
      padding:15px;
      margin:10px 0;
      border-radius:8px;
      box-shadow:0 2px 5px rgba(0,0,0,0.1);
    }
    .high { border-left: 6px solid red; }
    .low { border-left: 6px solid green; }
    .status { font-weight:bold; }
    button { padding:5px 10px; margin-top:5px; }
  </style>
</head>
<body>

<!-- NAVBAR -->
<div class="navbar">
    <div class="logo">Safehome-AI</div>

    <div class="nav-right">
        <a href="home.html"><button class="pay">Home</button></a>
        <a href="allServices.html">All Services</a>
        <a href="login.html" onclick="logout()">Logout</a>
        <a href="login.html">Register</a>
        <span>🛒</span>
    </div>
</div>

<div class="container">
  <h2>🛠 Admin Dashboard</h2>

  <?php while($row = $result->fetch_assoc()) { ?>
    <div class="card <?= $row['priority']=='High' ? 'high' : 'low' ?>">
      
      <p><strong>ID:</strong> <?= $row['id'] ?></p>
      <p><strong>Service:</strong> <?= $row['service'] ?></p>
      <p><strong>Location:</strong> <?= $row['location'] ?></p>
      <p><strong>Priority:</strong> <?= $row['priority']=='High' ? '🔴 Emergency' : '🟢 Regular' ?></p>

      <p class="status">
        Status: 
        <?php 
          if ($row['status']=="Pending") echo "⏳ Pending";
          elseif ($row['status']=="Assigned") echo "🚚 Assigned";
          elseif ($row['status']=="Completed") echo "✅ Completed";
          elseif ($row['status']=="Cancelled") echo "❌ Cancelled";
        ?>
      </p>

      <!-- Status buttons -->
      <?php if ($row['status'] != "Completed" && $row['status'] != "Cancelled") { ?>
      <form method="POST" action="/SAFEHOM-AI/update_status.php">
      <input type="hidden" name="id" value="<?= $row['id'] ?>">
    
      <button name="status" value="Assigned">Assign</button>
      <button name="status" value="Completed">Complete</button>
      </form>
      <?php } ?>

    </div>
  <?php } ?>

</div>

</body>
</html>