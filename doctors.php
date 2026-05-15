<?php
    $class="navv";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shine Dental</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <!--Bootstrap Icons-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- AOS CSS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <!-- Main CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <!--Start Navbar -->
    <?php 
    include_once 'includes/navbar.php'; 
    ?>
    <!--End Navbar-->
    <!--start header photo-->
        <header data-aos="fade-in" class="position-relative">
            <img src="assets/images/doctors/o1.jpg" class="w-100 object-fit-cover" style="height:60vh">
            <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark opacity-50"></div>
            <div class="position-absolute top-0 start-0 w-100 h-100 d-flex flex-column justify-content-center align-items-center text-center">
                <p data-aos="fade-up" class="text-white fw-bold fs-1 mb-4">Meet Our Doctors</p>
                <p data-aos="fade-up" class="text-white fs-5 fw-light w-50 mx-auto mt-3">Expert Dental Care You Can Trust</p>
            </div>
        </header>
        <!--end header photo-->


        <!--Start doctors Card -->
        <div class="container py-5" >
            <div class="row justify-content-center g-4" >
                <?php
                    require_once "functions/connect.php";
                    $selectDoctor = "SELECT * FROM doctors";
                    $query = $conn->query($selectDoctor);
                    while($row = $query->fetch_assoc()) {
                ?>
                <div class="col-md-5"data-aos="fade-up">
                    <div class="card border-0 shadow-lg text-center doctor-card overflow-hidden">
                        <img src="assets/images/doctors/<?= $row['img'] ?>" class="w-100"style="height:320px; object-fit:cover;"alt="Doctor">
                        <div class="card-body p-4">
                            <h4 class="fw-bold mb-1"><?= $row['name'] ?></h4>
                            <p class="text-info-emphasis fw-semibold mb-3"> <?= $row['specialization'] ?></p>
                            <div class="mb-3">
                                <span class="badge bg-light text-dark border px-3 py-2">
                                    🏆 <?= $row['exYears'] ?>
                                </span>
                            </div>
                            <p class="text-muted small mb-4"><?= $row['description'] ?></p>
                            <a href="auth/login.php"class="btn btn-info text-white fw-bold px-4" id="bookBtn">
                                Book Appointment
                            </a>
                        </div>
                    </div>
                </div>
                <?php
                    }
                ?>
            </div>
        </div>
        <!--End doctors cards-->

        <!--Start Footer-->
        <?php 
        include_once 'includes/footer.php'; 
        ?>
        <!--End Footer-->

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
        AOS.refresh();
    </script>

</body>

</html>