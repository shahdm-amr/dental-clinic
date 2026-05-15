<?php
    session_start();
    header('Content-Type: application/json');
    include_once "../functions/connect.php";
    if (!isset($_SESSION['patient_id'])) {
        echo json_encode(['success' => false]);
        exit();
    }
    $appt_id    = intval($_GET['id'] ?? 0);
    $patient_id = $_SESSION['patient_id'];
    $stmt = $conn->prepare("SELECT a.*, p.name, p.phone FROM appointments a JOIN patients p ON a.patient_id = p.id WHERE a.id=? AND a.patient_id=?");
    $stmt->bind_param("ii", $appt_id, $patient_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $appt   = $result->fetch_assoc();
    $stmt->close();
    if ($appt) {
        echo json_encode(['success' => true, 'data' => $appt]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Not found.']);
    }
?>
