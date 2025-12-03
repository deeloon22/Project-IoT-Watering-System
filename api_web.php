<?php
include 'koneksi.php';
header('Content-Type: application/json');

$action = isset($_GET['action']) ? $_GET['action'] : '';

if ($action == 'get_latest') {
    $sensor = $conn->query("SELECT * FROM sensor_logs ORDER BY id DESC LIMIT 1")->fetch_assoc();
    
    $historyQ = $conn->query("SELECT * FROM sensor_logs ORDER BY id DESC LIMIT 20");
    $history = [];
    while($r = $historyQ->fetch_assoc()) $history[] = $r;
    
    $control = $conn->query("SELECT * FROM pump_control WHERE id=1")->fetch_assoc();
    
    $pumpStatus = false;
    if ($control['mode'] == 'manual') {
        $pumpStatus = ($control['state'] == 'on');
    } else {
        $pumpStatus = ($sensor && $sensor['kelembapan'] < 40);
    }

    echo json_encode([
        "sensor" => $sensor,
        "history" => array_reverse($history),
        "control" => $control,
        "pump_is_on" => $pumpStatus
    ]);

} elseif ($action == 'toggle_mode') {
    $mode = $_POST['mode']; 
    $conn->query("UPDATE pump_control SET mode='$mode' WHERE id=1");
    echo json_encode(["success" => true]);

} elseif ($action == 'toggle_pump') {
    $state = $_POST['state']; 
    $conn->query("UPDATE pump_control SET state='$state' WHERE id=1");
    echo json_encode(["success" => true]);
}
?>