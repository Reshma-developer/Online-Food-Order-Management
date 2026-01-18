<?php
 // Start the session if not already started

if (!isset($_SESSION['user'])) {
    $_SESSION['no-login-message'] = "<div class='error text-center'>Login to access Admin Panel.</div>";
    header('Location: login.php');
    exit; // Make sure to exit after redirection
}
?>
