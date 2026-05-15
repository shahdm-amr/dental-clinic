<?php
    session_start();
    include_once '../functions/connect.php';
    if (!isset($_SESSION['admin_id'])) {
        header('location: auth/admin_login.php');
        exit();
    }
    // Simple Statistics
    $total_appointments = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM appointments"))['total'];
    $pending            = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM appointments WHERE status='pending'"))['total'];
    $total_messages     = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM messages"))['total'];
    $unread_messages    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM messages WHERE is_read=0"))['total'];

    // Last 5 Appointments
    $recent = mysqli_query($conn, "
        SELECT appointments.*, doctors.name AS doctor_name, services.name AS service_name
        FROM appointments
        JOIN doctors ON appointments.doctor_id = doctors.id
        JOIN services ON appointments.service_id = services.id
        ORDER BY appointment_date DESC LIMIT 5
    ");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="/dentalClinic/assets/css/bootstrap.min.css">
    <!--Bootstrap Icons-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- AOS CSS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
</head>
<body class="bg-light">
    <!--Navbar-->
    <nav class="navbar navbar-expand-lg navbar-dark bg-success shadow-sm" data-aos="fade-down" >
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">🦷 Shine Dental — Admin</a>
            <div class="d-flex gap-2">
                <a href="index.php" class="btn btn-light btn-sm rounded-pill">Dashboard</a>
                <a href="appointment.php" class="btn btn-outline-light btn-sm rounded-pill">Appointments</a>
                <a href="message.php" class="btn btn-outline-light btn-sm rounded-pill">
                    Messages
                    <?php if ($unread_messages > 0){ ?>
                        <span class="badge bg-danger"><?= $unread_messages ?></span>
                    <?php }; ?>
                </a>
                <a href="/dentalClinic/admin/auth/admin_logout.php" class="btn btn-danger btn-sm rounded-pill">Logout</a>
            </div>
        </div>
    </nav>
    <div class="container py-5">
        <h4 class="fw-bold mb-4">Welcome, <?= $_SESSION['admin_name'] ?> 👋</h4>
        <!-- Start Cards -->
        <div class="row g-4 mb-5">
            <div class="col-md-3" data-aos="zoom-in">
                <div class="card border-0 shadow-sm rounded-4 text-center p-4">
                    <i class="bi bi-calendar-check fs-1 text-success"></i>
                    <h2 class="fw-bold mt-2"><?= $total_appointments ?></h2>
                    <p class="text-muted mb-0">Total Appointments</p>
                </div>
            </div>
            <div class="col-md-3" data-aos="zoom-in">
                <div class="card border-0 shadow-sm rounded-4 text-center p-4">
                    <i class="bi bi-hourglass-split fs-1 text-warning"></i>
                    <h2 class="fw-bold mt-2"><?= $pending ?></h2>
                    <p class="text-muted mb-0">Pending</p>
                </div>
            </div>
            <div class="col-md-3" data-aos="zoom-in">
                <div class="card border-0 shadow-sm rounded-4 text-center p-4">
                    <i class="bi bi-envelope fs-1 text-info"></i>
                    <h2 class="fw-bold mt-2"><?= $total_messages ?></h2>
                    <p class="text-muted mb-0">Total Messages</p>
                </div>
            </div>
            <div class="col-md-3" data-aos="zoom-in">
                <div class="card border-0 shadow-sm rounded-4 text-center p-4">
                    <i class="bi bi-envelope-exclamation fs-1 text-danger"></i>
                    <h2 class="fw-bold mt-2"><?= $unread_messages ?></h2>
                    <p class="text-muted mb-0">Unread Messages</p>
                </div>
            </div>
        </div>
        <!-- Recent Appointments -->
        <div class="card border-0 shadow-sm rounded-4" >
            <div class="card-body p-4" data-aos="fade-up">
                <h5 class="fw-bold mb-3">Recent Appointments</h5>
                <div class="table-responsive" data-aos="fade-left">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Patient</th>
                                <th>Service</th>
                                <th>Doctor</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = mysqli_fetch_assoc($recent)){ ?>
                            <tr>
                                <td><?= $row['patient_name'] ?></td>
                                <td><?= $row['service_name'] ?></td>
                                <td><?= $row['doctor_name'] ?></td>
                                <td><?= $row['appointment_date'] ?></td>
                                <td>
                                    <span class="badge bg-warning text-dark"><?= $row['status'] ?></span>
                                </td>
                                <td>
                                    <!--Change Status -->
                                    <form method="POST" action="update_status.php" class="d-flex gap-1">
                                        <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                        <select name="status" class="form-select form-select-sm" style="width:120px">
                                            <option value="pending"   <?= $row['status']=='pending'   ? 'selected':'' ?>>Pending</option>
                                            <option value="confirmed" <?= $row['status']=='confirmed' ? 'selected':'' ?>>Confirmed</option>
                                            <option value="cancelled" <?= $row['status']=='cancelled' ? 'selected':'' ?>>Cancelled</option>
                                        </select>
                                        <button class="btn btn-sm btn-success">Save</button>
                                    </form>
                                </td>
                            </tr>
                            <?php } ?>
                            </tbody>
                        </table>
                    </div>
                    <a href="appointment.php" class="btn btn-outline-success btn-sm rounded-pill mt-2">View All</a>
                </div>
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