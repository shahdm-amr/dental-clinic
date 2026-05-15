<?php
    session_start();
    session_destroy();
    header('location: /dentalClinic/admin/auth/admin_login.php');
    exit();