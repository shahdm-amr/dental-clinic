<?php
    $class="colored";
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

    <!--Start Contact-->
        <section class="py-5 bg-light mt-5 mb-5" >
            <div class="container">
            <!-- Title -->
                <div class="text-center mb-5">
                    <h2 class="fw-bold text-info-emphasis">Contact Us</h2>
                    <p class="text-muted">Feel free to contact us for appointments, questions, or dental consultations.</p>
                </div>
                <!-- Content -->
                <div class="row align-items-center">
                    <!-- Info -->
                    <div class="col-md-5 mb-4"  data-aos="fade-right">
                        <h4 class="fw-bold mb-4">Get In Touch</h4>  
                        <p class="mb-3">
                            <i class="bi bi-telephone-fill text-info me-2"></i>+20 100 000 0000
                        </p>
                        <p class="mb-3">
                            <i class="bi bi-envelope-fill text-info me-2"></i>shineDental@gmail.com
                        </p>
                        <p class="mb-3">
                            <i class="bi bi-geo-alt-fill text-info me-2"></i>Giza, Egypt
                        </p>
                        <p class="mb-3">
                            <i class="bi bi-clock-fill text-info me-2"></i>Sat - Thu | 10 AM - 10 PM
                        </p>
                    </div>
                    <!-- Contact Form -->
                    <div class="col-md-7" data-aos="fade-left">
                        <div class="bg-white p-4 shadow-sm rounded-4">
                            <h4 class="fw-bold mb-4">Send Message</h4>
                            <form>
                                <div class="mb-3">
                                    <input type="text" name="name" class="form-control" placeholder="Your Name">
                                </div>
                                <div class="mb-3">
                                    <input type="email" name="email" class="form-control" placeholder="Your Email">
                                </div>
                                <div class="mb-3">
                                    <input type="text" name="phone" class="form-control" placeholder="Phone Number">
                                </div>
                                <div class="mb-3">
                                    <textarea name="message" class="form-control" rows="5" placeholder="Your Message"></textarea>
                                </div>
                                <button class="btn text-white fw-bold w-100" style="background-color:lightseagreen;">Send Message</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--End contact-->

        <!--Start Footer-->
        <?php 
        include_once 'includes/footer.php'; 
        ?>
        <!--End Footer-->

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <!-- Bootstrap JS -->
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <!-- AOS JS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 1000,
            once: true
        });
        AOS.refresh();
    </script>
    <script>
    $(document).ready(function () {
        $('form').on('submit', function (e) {
            e.preventDefault();
            let form = $(this);
            let formHTML = form.prop('outerHTML'); // save the original form
            $.ajax({
                url: '/dentalClinic/admin/ajax/send_message.php',
                type: 'POST',
                data: form.serialize(),
                success: function (response) {
                    if (response.trim() === 'success') {
                        form.html(`
                            <div class="text-center py-4">
                                <i class="bi bi-check-circle-fill text-success fs-1"></i>
                                <h5 class="mt-3 fw-bold">Message Sent!</h5>
                                <p class="text-muted">We'll get back to you soon.</p>
                                <button class="btn btn-outline-success mt-3 rounded-3" id="sendAnother">
                                    <i class="bi bi-arrow-counterclockwise me-2"></i>Send Another Message
                                </button>
                            </div>
                        `);
                        // send another message
                        $(document).on('click', '#sendAnother', function () {
                            form.prop('outerHTML', formHTML); 
                            $('form').closest('.bg-white').html(formHTML);
                        });
                    } else {
                        alert('Something went wrong, try again.');
                    }
                }
            });
        });
    });
    </script>
</body>
</html>