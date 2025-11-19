<?php
include 'koneksi.php';
header('Content-Type: application/json; charset=utf-8');

$input = json_decode(file_get_contents('php://input'), true);

if (is_array($input) && isset($input['suhu']) && isset($input['kelembapan'])) {
    $suhu = (float)$input['suhu'];
    $kelembapan = (int)$input['kelembapan'];
    
    $status_tanah = 'normal';
    if ($kelembapan < 40) $status_tanah = 'kering';
    else if ($kelembapan >= 70) $status_tanah = 'basah';

    $stmt = $conn->prepare("INSERT INTO sensor_logs (suhu, kelembapan, status) VALUES (?, ?, ?)");
    if ($stmt) {
        $stmt->bind_param("dis", $suhu, $kelembapan, $status_tanah);
        $ok = $stmt->execute();
    } else {
        $ok = false;
    }

    // Ambil status kontrol (jika ada)
    $control = null;
    $q = $conn->query("SELECT * FROM pump_control WHERE id=1");
    if ($q) $control = $q->fetch_assoc();

    $command = "OFF";
    if ($control && isset($control['mode']) && $control['mode'] == 'manual') {
        $command = (isset($control['state']) && $control['state'] == 'on') ? "ON" : "OFF";
    } else {
        if ($kelembapan < 40) $command = "ON";
        else $command = "OFF";
    }

    if ($ok) {
        echo json_encode(["message" => "Data Saved", "pump_command" => $command], JSON_UNESCAPED_UNICODE);
    } else {
        echo json_encode(["message" => "DB Error"], JSON_UNESCAPED_UNICODE);
    }
} else {
    echo json_encode(["message" => "Invalid Data"], JSON_UNESCAPED_UNICODE);
}
?>