<?php
include 'koneksi.php';
header('Content-Type: application/json; charset=utf-8');

$action = isset($_GET['action']) ? $_GET['action'] : '';

if ($action == 'get_latest') {
    // Data Terakhir
    $sensor = null;
    $q = $conn->query("SELECT * FROM sensor_logs ORDER BY id DESC LIMIT 1");
    if ($q) $sensor = $q->fetch_assoc();
    
    // Data Grafik & Tabel (20 Terakhir agar grafik bagus)
    $history = [];
    $historyQ = $conn->query("SELECT * FROM sensor_logs ORDER BY id DESC LIMIT 20");
    if ($historyQ) {
        while($r = $historyQ->fetch_assoc()) $history[] = $r;
    }
    
    // Status Kontrol
    $control = null;
    $cQ = $conn->query("SELECT * FROM pump_control WHERE id=1");
    if ($cQ) $control = $cQ->fetch_assoc();
    
    // Tentukan status pompa untuk UI (fallback false jika data tidak ada)
    $pumpStatus = false;
    if ($control && isset($control['mode']) && $control['mode'] == 'manual') {
        $pumpStatus = (isset($control['state']) && $control['state'] == 'on');
    } else {
        $pumpStatus = ($sensor && isset($sensor['kelembapan']) && $sensor['kelembapan'] < 40);
    }

    echo json_encode([
        "sensor" => $sensor,
        "history" => array_reverse($history), // Balik urutan agar grafik dari kiri ke kanan
        "control" => $control,
        "pump_is_on" => $pumpStatus
    ], JSON_UNESCAPED_UNICODE);

} elseif ($action == 'toggle_mode') {
    $mode = isset($_POST['mode']) ? $_POST['mode'] : null;
    if ($mode === null) {
        echo json_encode(["success" => false, "error" => "mode required"]);
        exit;
    }
    $stmt = $conn->prepare("UPDATE pump_control SET mode=? WHERE id=1");
    $stmt->bind_param('s', $mode);
    $ok = $stmt->execute();
    echo json_encode(["success" => (bool)$ok]);

} elseif ($action == 'toggle_pump') {
    $state = isset($_POST['state']) ? $_POST['state'] : null;
    if ($state === null) {
        echo json_encode(["success" => false, "error" => "state required"]);
        exit;
    }
    $stmt = $conn->prepare("UPDATE pump_control SET state=? WHERE id=1");
    $stmt->bind_param('s', $state);
    $ok = $stmt->execute();
    echo json_encode(["success" => (bool)$ok]);
}
?>