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
            <img src="assets/images/hero/d1.jpg" class="w-100 vh-100 object-fit-cover">
            <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark opacity-50"></div>
            <div class="position-absolute top-0 start-0 w-100 h-100 d-flex flex-column justify-content-center align-items-center text-center">
                <p data-aos="fade-up" class="text-white fw-bold fs-1 mb-4">Healthy smiles starts here<br>Professional dental care <br> For you and your family.</p>
                <div class="d-flex gap-3" data-aos="zoom-in">
                    <div data-aos="fade-up">
                        <a href="doctors.php"  class="btn fw-bold" style="background-color:lightseagreen;">
                        View Doctors
                        </a>
                    </div>
                    <div data-aos="fade-up">
                        <a href="auth/login.php" class="btn btn-outline-light fw-bold" >
                        Book Appointment
                        </a>
                    </div>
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
                    $count = 0;
                    while($row = $query->fetch_assoc()) {
                        if ($count == 3) break;
                    ?>
                    <div class="col-md-4" data-aos="fade-up">
                        <div class="card service-card h-100 text-center shadow border-0">
                            <img src="assets/images/serv/<?= $row['img'] ?>"class="card-img-top service-img"alt="service">
                            <div class="card-body">
                                <h5 class="card-title"><?= $row['name'] ?></h5>
                                <p class="card-text text-muted"><?= $row['description'] ?></p>
                            </div>
                        </div>
                    </div>
                    <?php
                    $count++;
                    }
                    ?>
                </div>
                <!-- VIEW BUTTON -->
                    <div class="text-center mt-4" data-aos="fade-up"> 
                        <a href="services.php" class="btn btn-lg fw-bold" style="background-color:lightseagreen;"> View All Services </a> 
                    </div>
            </div>
        </section>
        <!--End Services cards-->

        <!--Start why us-->
        <section class="py-5 bg-light" >
            <div class="container">
            <!-- Title -->
                <div class="text-center mb-5">
                    <h2 class="fw-bold text-info-emphasis">Why Choose Us</h2>
                    <p class="text-muted">We care about your smile and comfort.</p>
                </div>
                <!-- Content -->
                <div class="row align-items-center">
                    <!-- Image -->
                    <div class="col-lg-6 mb-4"  data-aos="fade-right">
                        <img src="assets/images/hero/d2.jpg" class="img-fluid rounded-4 shadow"alt="Dental Clinic">
                    </div>
                    <!-- Text -->
                    <div class="col-lg-6" data-aos="fade-left">
                        <div class="mb-4 d-flex align-items-start">
                            <i class="bi bi-check-circle-fill text-info fs-4 me-3"></i>
                            <div>
                                <h5 class="fw-bold">Experienced Dentists</h5>
                                <p class="text-muted mb-0">Our professional team provides high-quality dental care for all patients.</p>
                            </div>
                        </div>
                        <div class="mb-4 d-flex align-items-start">
                            <i class="bi bi-check-circle-fill text-info fs-4 me-3"></i>
                            <div>
                                <h5 class="fw-bold">Modern Equipment</h5>
                                <p class="text-muted mb-0">We use advanced technology to ensure safe and effective treatment.</p>
                            </div>
                        </div>
                        <div class="mb-4 d-flex align-items-start">
                            <i class="bi bi-check-circle-fill text-info fs-4 me-3"></i>
                            <div>
                                <h5 class="fw-bold">Easy Online Booking</h5>
                                <p class="text-muted mb-0">Book your appointment quickly and easily through our website.</p>
                            </div>
                        </div>
                        <div class="mb-4 d-flex align-items-start">
                            <i class="bi bi-check-circle-fill text-info fs-4 me-3"></i>
                            <div>
                                <h5 class="fw-bold">Comfortable Environment</h5>
                                <p class="text-muted mb-0">We create a relaxing and friendly atmosphere for every patient.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--End why us-->

        <!--Start Reviews-->
        <section class="testimonials py-5">
            <div class="container">
                <h2 class="text-center mb-5 fw-bold title-color">What Our Clients Say</h2>
                <div id="testimonialCarousel" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner" data-aos="fade-up"data-aos-duration="1200">
                        <!-- Review 1 -->
                        <div class="carousel-item active">
                            <div class="testimonial-card">
                                <h4>Sarah Ali</h4>
                                <p>“Amazing service and very friendly doctors. I felt comfortable during the whole treatment.”</p>
                            </div>
                        </div>
                        <!-- Review 2 -->
                        <div class="carousel-item">
                            <div class="testimonial-card">
                                <h4>Omar Walid</h4>
                                <p>“The clinic is super clean and professional. Highly recommended!”</p>
                            </div>
                        </div>
                        <!-- Review 3 -->
                        <div class="carousel-item">
                            <div class="testimonial-card">
                                <h4>Menna Mohamed</h4>
                                <p>“Best dental experience ever! Thank you Shine Dental.”</p>
                            </div>
                        </div>
                        <!-- Review 4 -->
                        <div class="carousel-item">
                            <div class="testimonial-card">
                                <h4>Rawan Hany</h4>
                                <p>“Very professional team and excellent service.The results exceeded my expectations.”</p>
                            </div>
                        </div>
                        <!-- Review 5 -->
                        <div class="carousel-item">
                            <div class="testimonial-card">
                                <h4>Khaled Nagy</h4>
                                <p>“The doctors were extremely patient and caring.I finally feel confident with my smile.”</p>
                            </div>
                        </div>
                        <!-- Review 6 -->
                        <div class="carousel-item">
                            <div class="testimonial-card">
                                <h4>Aya Marwan</h4>
                                <p>“Beautiful clinic atmosphere and amazing staff.Everything was smooth and comfortable.”</p>
                            </div>
                        </div>
                        <!-- Review 7 -->
                        <div class="carousel-item">
                            <div class="testimonial-card">
                                <h4>Moaz Ziad</h4>
                                <p>“Highly recommended! Fast booking process and outstanding dental care.”</p>
                            </div>
                        </div>
                    </div>
                    <!-- buttons -->
                    <button class="carousel-control-prev" type="button" data-bs-target="#testimonialCarousel"data-bs-slide="prev">
                        <span class="carousel-control-prev-icon custom-icon"></span>
                    </button>
                    <button class="carousel-control-next"type="button"data-bs-target="#testimonialCarousel"data-bs-slide="next">
                        <span class="carousel-control-next-icon custom-icon"></span>
                    </button>
                </div>
            </div>
        </section>
        <!--End Reviews-->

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
    <?php if(isset($_GET['login'])) { ?>
    <script>
    window.onload = function(){
        let modal = new bootstrap.Modal(document.getElementById('loginModal'));
        modal.show();
    }
    </script>
    <?php } ?>
</body>
</html>