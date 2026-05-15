<?php
session_start();
include_once '../functions/connect.php';
header('Content-Type: application/json'); 

$patient_id  = $_SESSION['patient_id'];
$doctor_id   = $_POST['doctor_id'];
$service_id  = $_POST['service_id'];
$date        = $_POST['date'];
$time        = $_POST['time'];
$notes       = $_POST['notes'];
$patient_name = $_POST['patient_name'];
$phone       = $_POST['phone'];

// 1. check if the date is booked
$check = $conn->prepare("
    SELECT id FROM appointments 
    WHERE doctor_id = ? AND appointment_date = ? AND appointment_time = ?
");
$check->bind_param("iss", $doctor_id, $date, $time);
$check->execute();
$result = $check->get_result();

if ($result->num_rows > 0) {
    echo json_encode(['status' => 'error', 'message' => 'الميعاد ده محجوز بالفعل']);
    exit();
}

// 2. insert the appointment
$stmt = $conn->prepare("
    INSERT INTO appointments 
    (patient_id, service_id, doctor_id, appointment_date, appointment_time, notes, patient_name, phone)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?)
");
$stmt->bind_param("iiisssss", $patient_id, $service_id, $doctor_id, $date, $time, $notes, $patient_name, $phone);

if ($stmt->execute()) {
    $info = $conn->prepare("
        SELECT doctors.name AS doctor_name, services.name AS service_name
        FROM doctors, services
        WHERE doctors.id = ? AND services.id = ?
    ");
    $info->bind_param("ii", $doctor_id, $service_id);
    $info->execute();
    $row = $info->get_result()->fetch_assoc();

    echo json_encode([
        'status' => 'success',
        'data'   => [
            'service_name'     => $row['service_name'],
            'doctor_name'      => $row['doctor_name'],
            'appointment_date' => $date . ' ' . $time,
            'patient_name'     => $patient_name,
            'phone'            => $phone,
        ]
    ]);
} else {
    echo json_encode(['status' => 'error', 'message' => ' Booking Failed , Please Try Again ']);
}
?>