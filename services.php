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
            <img src="assets/images/hero/s3.jpg" class="w-100 object-fit-cover" style="height:60vh">
            <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark opacity-50"></div>
            <div class="position-absolute top-0 start-0 w-100 h-100 d-flex flex-column justify-content-center align-items-center text-center">
                <p data-aos="fade-up" class="text-white fw-bold fs-1 mb-4">Professional Dental Care Services</p>
                <p data-aos="fade-up" class="text-white fs-5 fw-light w-50 mx-auto mt-3">We are committed to providing the best dental treatments for a healthy and confident smile.</p>
                <div class="d-flex " data-aos="fade-up">
                    <a href="auth/login.php" class="btn btn-outline-light fw-bold" >Book Appointment</a>
                </div>
            </div>
        </header>
        <!--end header photo-->

        <!--Services cards-->
        <section class="py-5" data-aos="fade-up">
            <div class="container">
                <div class="text-center mb-5">
                    <h2 class="fw-bold text-info-emphasis" >Our Services</h2>
                </div>
                <div class="row g-4">
                    <?php
                    require_once "functions/connect.php";
                    $selectSer = "SELECT * FROM services";
                    $query = $conn->query($selectSer);
                    while($row = $query->fetch_assoc()) {
                    ?>
                    <div class="col-md-4" data-aos="fade-up">
                        <div class="card service-card h-100 text-center shadow border-0">
                            <img src="assets/images/serv/<?= $row['img'] ?>"class="card-img-top service-img"alt="service">
                            <div class="card-body">
                                <h5 class="card-title"><?= $row['name'] ?></h5>
                                <p class="card-text text-muted"><?= $row['description'] ?></p>
                                <div class="d-flex justify-content-center" data-aos="zoom-in">
                                    <a href="auth/login.php" class="btn btn-outline-success fw-bold">Book Now</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php
                    }
                    ?>
                </div>
            </div>
        </section>
        <!--End Services cards-->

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
    </script>

</body>

</html>