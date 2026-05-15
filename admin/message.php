<?php
    session_start();
    include_once '../functions/connect.php';
    if (!isset($_SESSION['admin_id'])) { header('location: auth/admin_login.php'); exit(); }
    // when page is opened mark all messages as read
    mysqli_query($conn, "UPDATE messages SET is_read = 1");
    $messages = mysqli_query($conn, "SELECT * FROM messages ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Messages</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="/dentalClinic/assets/css/bootstrap.min.css">
    <!--Bootstrap Icons-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- AOS CSS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-success shadow-sm"  data-aos="fade-down">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">🦷 Admin Panel</a>
            <div class="d-flex gap-2">
                <a href="index.php" class="btn btn-outline-light btn-sm rounded-pill">Dashboard</a>
                <a href="appointment.php" class="btn btn-outline-light btn-sm rounded-pill">Appointments</a>
                <a href="/dentalClinic/admin/auth/admin_logout.php" class="btn btn-danger btn-sm rounded-pill">Logout</a>
            </div>
        </div>
    </nav>
    <div class="container py-5">
        <h4 class="fw-bold mb-4" >Messages</h4>
        <div class="row g-3">
        <?php while($msg = mysqli_fetch_assoc($messages)){ ?>
            <div class="col-md-6"  data-aos="zoom-in">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="fw-bold mb-0"><?= $msg['name'] ?></h6>
                            <small class="text-muted"><?= date('d M Y, h:i A', strtotime($msg['created_at'])) ?></small>
                        </div>
                        <p class="text-muted small mb-1">
                            <i class="bi bi-envelope me-1"></i><?= $msg['email'] ?>
                        </p>
                        <p class="text-muted small mb-3">
                            <i class="bi bi-telephone me-1"></i><?= $msg['phone'] ?>
                        </p>
                        <p class="mb-0"><?= nl2br(htmlspecialchars($msg['message'])) ?></p>
                    </div>
                </div>
            </div>
        <?php } ?>
        </div>
    </div>
    <!--Bootstrap JS-->
    <script src="/dentalClinic/assets/js/bootstrap.bundle.min.js"></script>
    <!-- AOS JS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 1000,
            once: true,
            mirror: false
        });
    </script>
</body>
</html>