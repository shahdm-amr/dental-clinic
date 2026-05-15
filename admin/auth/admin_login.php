<?php
    session_start();
    include_once '../../functions/connect.php';
    if (isset($_SESSION['admin_id'])) {
        header('Location: /dentalClinic/admin/index.php');
        exit();
    }
    $error = '';
    if (isset($_SESSION['login_error'])) {
        $error = $_SESSION['login_error'];
        unset($_SESSION['login_error']);
    }
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $username = trim($_POST['username']);
        $password = trim($_POST['password']);
        $stmt = $conn->prepare("SELECT * FROM admins WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $admin = $result->fetch_assoc();
        if ($admin && $admin['password'] === md5($password)) {
            $_SESSION['admin_id']   = $admin['id'];
            $_SESSION['admin_name'] = $admin['username'];
            header('Location: /dentalClinic/admin/index.php');
        } else {
            $_SESSION['login_error'] = 'Wrong username or password';
            header('Location: /dentalClinic/admin/auth/admin_login.php');
        }
        exit();
    }
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="/dentalClinic/assets/css/bootstrap.min.css">
    <!--Bootstrap Icons-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- AOS CSS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center" style="min-height:100vh;background: linear-gradient(135deg, #e6fffb, #f3fff4);">
    <div class="card border-0 shadow-lg rounded-4 overflow-hidden" style="width: 390px;" data-aos="fade-up">
        <!-- Header -->
        <div class="text-center text-white p-4" style="background: linear-gradient(135deg, lightseagreen, #2e8b57);">
            <div class="bg-white rounded-circle d-inline-flex align-items-center justify-content-center shadow" style="width:75px; height:75px; font-size:34px; color:lightseagreen;">
                <i class="bi bi-shield-lock-fill"></i>
            </div>
            <h3 class="fw-bold mt-3 mb-1">Admin Panel</h3>
            <p class="small opacity-75 mb-0">Shine Dental Clinic</p>
        </div>
        <!-- Body -->
        <div class="card-body p-4">
            <?php if ($error){ ?>
                <div class="alert alert-danger rounded-3 text-center py-2"><?= $error ?></div>
            <?php } ?>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label fw-semibold text-secondary">Username</label>
                    <div class="input-group shadow-sm">
                        <span class="input-group-text bg-white border-end-0">
                            <i class="bi bi-person-fill" style="color:lightseagreen;"></i>
                        </span>
                        <input type="text" name="username" class="form-control border-start-0 py-2" placeholder="Enter username" required>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-semibold text-secondary">Password</label>
                    <div class="input-group shadow-sm">
                        <span class="input-group-text bg-white border-end-0">
                            <i class="bi bi-lock-fill" style="color:#2e8b57;"></i>
                        </span>
                        <input type="password" name="password" class="form-control border-start-0 py-2" placeholder="Enter password" required>
                    </div>
                </div>
                <!-- Button -->
                <button class="btn w-100 py-2 fw-bold text-white rounded-3 shadow" style="background: linear-gradient(135deg, lightseagreen, #2e8b57); border:none; transition:0.3s;">
                    <i class="bi bi-box-arrow-in-right me-2"></i>
                    Login
                </button>
            </form>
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