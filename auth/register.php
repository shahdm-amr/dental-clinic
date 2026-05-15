<?php
    session_start();
    include_once '../functions/connect.php';
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $email = trim($_POST['email']);
        $password = trim($_POST['password']);
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO patients(email,password) VALUES(?,?)");
        $stmt->bind_param('ss', $email, $hashedPassword);
        if ($stmt->execute()) {
            header('location: login.php');
            exit();
        }
    }
    ?>
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <!--Bootstrap Icons-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- AOS CSS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <!-- Main CSS -->
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="bg-light">
    <div class="container min-vh-100 d-flex align-items-center justify-content-center">
        <div class="row shadow-lg rounded-4 overflow-hidden w-100" style="max-width: 900px;">
            <!--Left Side (Info)-->
            <div class="col-lg-6 d-none d-lg-flex flex-column justify-content-center text-white p-5"
                style="background: linear-gradient(135deg, #0d6efd, #20c997);" data-aos="fade-right">
                <h2 class="fw-bold">Welcome to Our Clinic</h2>
                <p class="mt-3">Book your appointment easily and manage your visits online.</p>
            </div>
            <!--Right Side (Form)-->
            <div class="col-lg-6 bg-white p-5" data-aos="fade-left">
                <h3 class="text-center mb-2 fw-bold text-primary">Create Account</h3>
                <p class="text-center text-muted mb-4">
                    Register to continue your booking
                </p>
                <?php if(isset($error)) { ?>
                    <div class="alert alert-danger">
                        <?= $error ?>
                    </div>
                <?php }; ?>
                <form method="POST">
                    <!--Email-->
                    <div class="mb-3">
                        <label class="form-label">Email Address</label>
                        <div class="input-group">
                            <span class="input-group-text bg-primary text-white">
                                <i class="bi bi-envelope-fill"></i>
                            </span>
                            <input type="email" name="email" class="form-control" placeholder="Enter your email"style="box-shadow:none;" required>
                        </div>
                    </div>
                    <!--Password-->
                    <div class="mb-4">
                        <label class="form-label">Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-primary text-white">
                                <i class="bi bi-lock-fill"></i>
                            </span>
                            <input type="password" name="password" class="form-control"placeholder="Enter your password" style="box-shadow:none;" required>
                        </div>
                    </div>
                    <!--Button-->
                    <button class="btn btn-primary w-100 py-2 fw-bold" style="border-radius: 10px;">
                        <i class="bi bi-person-plus-fill"></i>
                        Register
                    </button>
                </form>
                <p class="text-center mt-3">Already have an account?
                    <a href="Login.php" class="text-primary fw-bold">Login</a>
                </p>
            </div>
        </div>
    </div>
    <!-- Bootstrap JS -->
    <script src="../assets/js/bootstrap.bundle.min.js"></script>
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