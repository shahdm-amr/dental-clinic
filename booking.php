<?php
    session_start();
    include_once 'functions/connect.php';
    if (!isset($_SESSION['patient_id'])) {
        header('location: auth/login.php');
        exit();
    }
    $services = mysqli_query($conn, "SELECT * FROM services");
    $patient_id = $_SESSION['patient_id'];
    $query = "SELECT appointments.*, doctors.name AS doctor_name, services.name AS service_name
    FROM appointments
    JOIN doctors ON appointments.doctor_id = doctors.id
    JOIN services ON appointments.service_id = services.id
    WHERE patient_id = $patient_id
    ORDER BY appointment_date DESC";
    $appointments = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Booking</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm py-3">
        <div class="container">
            <a class="navbar-brand fw-bold text-success fs-4" href="#">
                🦷 Shine Dental
            </a>
            <div class="d-flex align-items-center gap-2">
                <span class="text-muted small d-none d-md-block">
                    Welcome back 👋
                </span>
                <a href="index.php" class="btn btn-success btn-sm px-3 rounded-pill">
                    Home
                </a>
                <a href="auth/logout.php" class="btn btn-outline-danger btn-sm px-3 rounded-pill">
                    Logout
                </a>
            </div>
        </div>
    </nav>
    <!-- Main -->
    <div class="container py-5">
        <div class="row g-4">
            <!-- Booking Form -->
            <div class="col-lg-5">
                <div class="card border-0 shadow-lg rounded-4">
                    <div class="card-body p-4">
                        <h4 class="mb-1 fw-bold text-success">Book Appointment</h4>
                        <p class="text-muted small mb-4">Fill the form to schedule your visit</p>
                        <form id="bookingForm">
                            <!-- Name -->
                            <div class="mb-3">
                                <label class="form-label">Patient Name</label>
                                <input type="text" name="patient_name" class="form-control rounded-3 shadow-sm"placeholder="Enter your name" required>
                            </div>
                            <!-- Phone -->
                            <div class="mb-3">
                                <label class="form-label">Phone</label>
                                <input type="text" name="phone" class="form-control rounded-3 shadow-sm" placeholder="Enter your phone" required>
                            </div>
                            <!-- Service -->
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Service</label>
                                <select name="service_id" id="service" class="form-select rounded-3 shadow-sm">
                                    <option value="">Choose Service</option>
                                    <?php while($service = mysqli_fetch_assoc($services)) { ?>
                                        <option value="<?= $service['id'] ?>">
                                            <?= $service['name'] ?>
                                        </option>
                                    <?php }; ?>
                                </select>
                            </div>
                            <!-- Doctor -->
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Doctor</label>
                                <select name="doctor_id" id="doctor" class="form-select rounded-3 shadow-sm">
                                    <option value="">Choose Doctor</option>
                                </select>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold">Date</label>
                                    <input type="date" name="date" class="form-control rounded-3 shadow-sm">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold">Time</label>
                                    <input type="time" name="time" class="form-control rounded-3 shadow-sm">
                                </div>
                            </div>
                            <!-- Notes -->
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Notes</label>
                                <textarea name="notes" class="form-control rounded-3 shadow-sm" rows="3" placeholder="Any special notes..."></textarea>
                            </div>
                            <!-- Button -->
                            <button class="btn btn-success w-100 py-2 rounded-3 fw-bold shadow-sm">
                                Book Now
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            <!-- Appointments -->
            <div class="col-lg-7">
                <div class="card border-0 shadow-lg rounded-4">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h4 class="fw-bold text-success mb-0">My Appointments</h4>
                            <span class="badge bg-success-subtle text-success">
                                Live
                            </span>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Service</th>
                                        <th>Doctor</th>
                                        <th>Date</th>
                                        <th>Status</th>
                                        <th>Name</th>
                                        <th>Phone</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php while($appointment = mysqli_fetch_assoc($appointments)) { ?>
                                    <tr>
                                        <td class="fw-semibold">
                                            <?= $appointment['service_name'] ?>
                                        </td>
                                        <td>
                                            <?= $appointment['doctor_name'] ?>
                                        </td>
                                        <td>
                                            <?= $appointment['appointment_date'] ?>
                                        </td>
                                        <td>
                                            <span class="badge rounded-pill bg-warning text-dark px-3 py-2">
                                                <?= $appointment['status'] ?>
                                            </span>
                                        </td>
                                        <td><?= $appointment['patient_name'] ?></td>
                                        <td><?= $appointment['phone'] ?></td>
                                    </tr>
                                <?php }; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Jquery JS -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <!-- Bootstrap JS -->
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <!--Main JS-->
    <script src="assets/js/main.js"></script>
    <!-- AOS JS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 1000,
            once: true
        });
    </script>
    <script>
        // Date & Time
        $(document).ready(function () {
        const dateInput = $('input[name="date"]');
        const timeInput = $('input[name="time"]');
        // min date -> today
        const today = new Date().toISOString().split('T')[0];
        dateInput.attr('min', today);
        // time
        timeInput.attr('min', '10:00');
        timeInput.attr('max', '22:00');
        // check if the day is friday
        dateInput.on('change', function () {
            const selected = new Date(this.value);
            const day = selected.getDay(); 
            if (day === 5) { 
                alert('THe Clinic Does not  work on friday , Choose From Saturday To Thursday.');
                this.value = '';
            }
        });
        // select doctor based on service
        $('#service').on('change', function () {
            let service_id = $(this).val();
            $.ajax({
                url: '/dentalClinic/ajax/getDoctors.php',
                type: 'POST',
                data: { service_id: service_id },
                success: function (response) {
                    $('#doctor').html(response);
                }
            });
        });
        $('#bookingForm').on('submit', function (e) {
            e.preventDefault();
            // check the date before submit
            const selectedDate = new Date($('input[name="date"]').val());
            if (selectedDate.getDay() === 5) {
                alert('Te clinic does not work on friday');
                return;
            }
            $.ajax({
                url: '/dentalClinic/auth/bookAppointment.php',
                type: 'POST',
                data: $(this).serialize(),
                dataType: 'json',
                success: function (response) {
                    if (response.status === 'success') {
                        alert('Booked Successfully!');
                        //add new row without refresh
                        const newRow = `
                            <tr>
                                <td>${response.data.service_name}</td>
                                <td>${response.data.doctor_name}</td>
                                <td>${response.data.appointment_date}</td>
                                <td>
                                    <span class="badge rounded-pill bg-warning text-dark px-3 py-2">
                                        pending
                                    </span>
                                </td>
                                <td>${response.data.patient_name}</td>
                                <td>${response.data.phone}</td>
                            </tr>
                        `;
                        $('table tbody').prepend(newRow); // add in first row
                        $('#bookingForm')[0].reset();       // remove form 
                        $('#doctor').html('<option value="">Choose Doctor</option>'); // choose doctor 
                    } else {
                        alert(response.message);
                    }
                },
                error: function () {
                    alert('Something Happend , Please Try Again');
                }
            });
        });
    });
    </script>
</body>
</html>