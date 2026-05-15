<?php
    session_start();
    include_once '../functions/connect.php';
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $email = trim($_POST['email']);
        $password = trim($_POST['password']);
        $stmt = $conn->prepare("SELECT * FROM patients WHERE email = ?");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            $patient = $result->fetch_assoc();
            if (password_verify($password, $patient['password'])) {
                $_SESSION['patient_id'] = $patient['id'];
                $_SESSION['patient_name'] = $patient['name'];
                header('location: ../booking.php');
                exit();
            } else {
                $error = 'Wrong password';
            }
        } else {
            $error = 'Email does not exist';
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
<body class="login-page">
    <div class="container min-vh-100 d-flex align-items-center justify-content-center">
        <!-- Left Side -->
        <div class="login-info d-none d-lg-flex" data-aos="fade-right">
            <div>
                <div class="logo-icon">
                    <i class="bi bi-heart-pulse-fill"></i>
                </div>
                <h1>Shine Dental</h1>
                <p>Healthy smiles start here. Book your dental appointment easily and manage your visits online.
                </p>
            </div>
        </div>
        <!-- Right Side -->
        <div class="login-form-side" data-aos="fade-left">
            <div class="login-card">
                <h2>Welcome Back</h2>
                <p class="text-muted mb-4">
                    Login to continue your booking
                </p>
                <?php if(isset($error)){ ?>
                    <div class="alert alert-danger">
                        <?=$error?>
                    </div>
                <?php }; ?>
                <form method="POST">
                    <!-- Email -->
                    <div class="mb-3">
                        <label class="form-label">Email Address</label>
                        <div class="input-group custom-input">
                            <span class="input-group-text">
                                <i class="bi bi-envelope-fill"></i>
                            </span>
                            <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
                        </div>
                    </div>
                    <!-- Password -->
                    <div class="mb-4">
                        <label class="form-label">Password</label>
                        <div class="input-group custom-input">
                            <span class="input-group-text">
                                <i class="bi bi-lock-fill"></i>
                            </span>
                            <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
                        </div>
                    </div>
                    <!-- Button -->
                    <button class="btn login-btn w-100">
                        <i class="bi bi-box-arrow-in-right"></i>
                        Login
                    </button>
                </form>
                <p class="register-text">Don't have an account?
                    <a href="register.php">Register</a>
                </p>
            </div>
        </div>
    </div>
    <!-- Bootstrap JS -->
    <script src="../assets/js/bootstrap.bundle.min.js"></script>
    <!--Main JS-->
    <script src="../assets/js/main.js"></script>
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