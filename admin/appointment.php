<?php
    session_start();
    include_once '../functions/connect.php';
    if (!isset($_SESSION['admin_id'])) { 
        header('location: /dentalClinic/auth/admin_login.php'); exit(); 
    }
    $appointments = mysqli_query($conn, "
        SELECT appointments.*, doctors.name AS doctor_name, services.name AS service_name
        FROM appointments
        JOIN doctors ON appointments.doctor_id = doctors.id
        JOIN services ON appointments.service_id = services.id
        ORDER BY appointment_date DESC
    ");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Appointments</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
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
                <a href="message.php" class="btn btn-outline-light btn-sm rounded-pill">Messages</a>
                <a href="/dentalClinic/admin/auth/admin_logout.php" class="btn btn-danger btn-sm rounded-pill">Logout</a>
            </div>
        </div>
    </nav>
    <div class="container py-5">
        <h4 class="fw-bold mb-4">All Appointments</h4>
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <div class="table-responsive" data-aos="fade-left">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>#</th><th>Patient</th><th>Phone</th>
                                <th>Service</th><th>Doctor</th>
                                <th>Date</th><th>Time</th>
                                <th>Status</th><th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php while($row = mysqli_fetch_assoc($appointments)){ ?>
                            <tr>
                                <td><?= $row['id'] ?></td>
                                <td><?= $row['patient_name'] ?></td>
                                <td><?= $row['phone'] ?></td>
                                <td><?= $row['service_name'] ?></td>
                                <td><?= $row['doctor_name'] ?></td>
                                <td><?= $row['appointment_date'] ?></td>
                                <td><?= $row['appointment_time'] ?></td>
                                <td>
                                    <?php
                                    $badge = match($row['status']) {
                                        'confirmed' => 'bg-success',
                                        'cancelled' => 'bg-danger',
                                        default     => 'bg-warning text-dark'
                                    };
                                    ?>
                                    <span class="badge <?= $badge ?>"><?= $row['status'] ?></span>
                                </td>
                                <td>
                                    <form method="POST" action="update_status.php" class="d-flex gap-1">
                                        <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                        <select name="status" class="form-select form-select-sm" style="width:120px">
                                            <option value="pending"   <?= $row['status']=='pending'   ? 'selected':'' ?>>Pending</option>
                                            <option value="confirmed" <?= $row['status']=='confirmed' ? 'selected':'' ?>>Confirmed</option>
                                            <option value="cancelled" <?= $row['status']=='cancelled' ? 'selected':'' ?>>Cancelled</option>
                                        </select>
                                        <button class="btn btn-sm btn-success">✓</button>
                                    </form>
                                </td>
                            </tr>
                        <?php } ?>
                        </tbody>
                    </table>
                </div>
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