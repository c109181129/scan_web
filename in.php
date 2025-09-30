<?php
header('Content-Type: application/json');
include '../includes/db.php';

$sql = "SELECT plate_number, timestamp, image FROM vehicle_logs ORDER BY timestamp DESC LIMIT 15";
$result = $conn->query($sql);

$plates = [];
while ($row = $result->fetch_assoc()) {
  $plates[] = [
    'plate' => $row['plate_number'],
    'timestamp' => $row['timestamp'],
    'image' => $row['image'] ?: 'default.jpg'
  ];
}

echo json_encode($plates);
?>