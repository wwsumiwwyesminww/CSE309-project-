<!----Shahida Yesmin Sumi, ID:2110727, Section-03---->

<?php
// Database connection
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "safehom_ai";

$conn = new mysqli($host, $user, $pass, $dbname);

header('Content-Type: application/json');

if ($conn->connect_error) {
    die(json_encode(["success" => false, "error" => $conn->connect_error]));
}

// Get JSON input
$data = json_decode(file_get_contents("php://input"), true);


if ($data) {

    $location = $conn->real_escape_string($data['location']);
    $phone = $conn->real_escape_string($data['phone']);
    $service = $conn->real_escape_string($data['service']);
    $serviceType = $conn->real_escape_string($data['serviceType']);
    $description = $conn->real_escape_string($data['description']);
    $time = $conn->real_escape_string($data['time']);
    $room = $conn->real_escape_string($data['room']);
    $guidance = $conn->real_escape_string($data['safetyGuidance']);

    //severity
    if ($service === "Fire") {
        $severity = $conn->real_escape_string($data['fireSeverity']);
    } 
    elseif ($service === "Helping hand/ Maid"){
        $severity = $conn->real_escape_string($data['severity'] ?? 'Low');;
    }
    else {
        $severity = $conn->real_escape_string($data['severity'] ?? 'Medium');
    }

    // provider
    $providerSql = "SELECT * FROM providers WHERE service = '$service' ORDER BY RAND() LIMIT 1";
    $providerResult = $conn->query($providerSql);

    if ($providerResult && $providerResult->num_rows > 0) {
        $provider = $providerResult->fetch_assoc();
        $providerId = $provider['id'];
    } else {
        $providerId = null;
    }
    
   

    // Decide priority based on serviceType + severity

     if ($severity === "High") {
        $priority = "High";
    } elseif ($severity === "Medium") {
        $priority = "Medium";
    } else {
        $priority = "Low";
    }

    // Status default
    $status = "Pending";

    
    
    // insert
    $sql = "INSERT INTO requests 
    (location, phone, service, serviceType, description, time, room, severity, priority, status, providerId, guidance)
    VALUES 
    ('$location', '$phone', '$service', '$serviceType', '$description', '$time', '$room', '$severity', '$priority', '$status', " 
    . ($providerId !== null ? "'$providerId'" : "NULL") . 
    ", '$guidance')";

    if ($conn->query($sql) === TRUE) {
        echo json_encode(["success" => true, "id" => $conn->insert_id]);
    } else {
        echo json_encode(["success" => false, "error" => $conn->error]);
    }

} else {
    echo json_encode(["success" => false, "error" => "Invalid JSON"]);
}



$conn->close();
?>



