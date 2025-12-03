<?php
include 'koneksi.php';
header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true);

if (isset($input['suhu']) && isset($input['kelembapan'])) {
    $suhu = $input['suhu'];
    $kelembapan = $input['kelembapan'];
    
    $status = 'normal';
    if ($kelembapan < 40) $status = 'kering';
    else if ($kelembapan >= 70) $status = 'basah';

    $stmt = $conn->prepare("INSERT INTO sensor_logs (suhu, kelembapan, status) VALUES (?, ?, ?)");
    $stmt->bind_param("dis", $suhu, $kelembapan, $status);
    $stmt->execute();

    $query = $conn->query("SELECT * FROM pump_control WHERE id=1");
    $control = $query->fetch_assoc();

    $command = "OFF";
    if ($control['mode'] == 'manual') {
        $command = ($control['state'] == 'on') ? "ON" : "OFF";
    } else {
        if ($kelembapan < 40) $command = "ON";
        else $command = "OFF";
    }

    echo json_encode(["message" => "OK", "pump_command" => $command]);
} else {
    echo json_encode(["message" => "Invalid Data"]);
}
?>