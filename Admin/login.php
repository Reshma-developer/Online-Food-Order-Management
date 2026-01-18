<?php
session_start(); // Start the session

include('../config/connection.php');

if(isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn,$_POST['username']);

    $raw_password=md5($_POST['password']);
    $password = mysqli_real_escape_string($conn,$_POST['password']);

    // Use prepared statements to prevent SQL injection
    $sql = "SELECT * FROM tbl_admin WHERE username=? AND password=?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ss", $username, $password);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if($result && mysqli_num_rows($result) == 1) {
        $_SESSION['login'] = "<div class='success'>Login Successfully.</div>";
        $_SESSION['user'] = $username;
        header('Location: index.php'); // Redirect to index.php
  // Make sure to exit after redirection
    } else {
        $_SESSION['login'] = "<div class='error text-center'>Invalid username or password.</div>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login-Food Order System</title>
    <link rel="stylesheet" href="../css/admin.css">
</head>
<body>
    <div class="login">
        <h1 class="text-center">Login</h1>
        <br/><br/>
        
        <?php
        if(isset($_SESSION['login'])) {
            echo $_SESSION['login'];
            unset($_SESSION['login']);
        }
        ?>
        <br/><br/>

        <form action="" method="POST" class="text-center">
            Username:
            <input type="text" name="username" placeholder="Enter Username"><br/><br/>

            Password:
            <input type="password" name="password" placeholder="Enter Password"><br/><br/>

            <input type="submit" name="login" value="Login" class="btn-primary">
            <br/><br/>
        </form>
        <p>Created By-<a href="http://www.abc.com">xyz</a></p>
    </div>
</body>
</html>
