<?php
    session_start();
    include_once '../functions/connect.php';
    if (!isset($_SESSION['admin_id'])) { header('location: /dentalClinic/auth/admin_login.php'); exit(); }
    $id     = $_POST['id'];
    $status = $_POST['status'];
    $stmt = $conn->prepare("UPDATE appointments SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $id);
    $stmt->execute();
    // Go back to the page you submitted from
    header('location: ' . $_SERVER['HTTP_REFERER']);
    exit();