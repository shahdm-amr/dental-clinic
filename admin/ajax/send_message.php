<?php
    include_once '../../functions/connect.php';
    $name    = $_POST['name'];
    $email   = $_POST['email'];
    $phone   = $_POST['phone'];
    $message = $_POST['message'];
    $stmt = $conn->prepare("
        INSERT INTO messages (name, email, phone, message) 
        VALUES (?, ?, ?, ?)
    ");
    $stmt->bind_param("ssss", $name, $email, $phone, $message);
    if ($stmt->execute()) {
        echo 'success';
    } else {
        echo 'error';
    }