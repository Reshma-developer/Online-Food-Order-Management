<?php
include('partials/menu.php');

if (isset($_POST['submit'])) {
    // Include database connection and start session
include("../config/connection.php");
    session_start();

    // Get form data
    $id = $_POST['id'];
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    // Validate form data
    if ($new_password != $confirm_password) {
        $_SESSION['pwd-not-match'] = "<div class='error'>New passwords did not match.</div>";
        header("Location: manage-admin.php");
        exit;
    }

    // Encrypt passwords
    $current_password =($current_password);
    $new_password = ($new_password);


    // Check if old password matches
    $sql = "SELECT * FROM tbl_admin WHERE id=$id AND password='$current_password'";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        $count = mysqli_num_rows($result);

        if ($count == 1) {
            // Update password
            $sql2 = "UPDATE tbl_admin SET password='$new_password' WHERE id=$id";
            $result2 = mysqli_query($conn, $sql2);

            if ($result2) {
                $_SESSION['change-pwd'] = "<div class='success'>Password changed successfully.</div>";
                header("Location: manage-admin.php");
                exit;
            } else {
                $_SESSION['change-pwd'] = "<div class='error'>Failed to change password.</div>";
                header("Location: manage-admin.php");
                exit;
            }
        } else {
            $_SESSION['pwd-not-match'] = "<div class='error'>Current password is incorrect.</div>";
            header("Location: manage-admin.php");
            exit;
        }
    } else {
        $_SESSION['db-error'] = "<div class='error'>Database error.</div>";
        header("Location: manage-admin.php");
        exit;
    }
}

?>

<div class="main-content">
    <div class="wrapper">
        <h1>Change Password</h1>

        <br /><br />

        <?php
        if (isset($_GET['id'])) {
            $id = $_GET['id'];
        }
        ?>

        <form action="" method="POST">
            <table class="tbl-30">
                <tr>
                    <td>Old Password:</td>
                    <td><input type="password" name="current_password" placeholder=" Current password"></td>
                </tr>
                <tr>
                    <td>New Password:</td>
                    <td><input type="password" name="new_password" placeholder="New password"></td>
                </tr>
                <tr>
                    <td>Confirm Password:</td>
                    <td><input type="password" name="confirm_password" placeholder="Confirm password"></td>
                </tr>
                <tr>
                    <td colspan="2">
                        <input type="hidden" name="id" value="<?php echo $id; ?>">
                        <input type="submit" name="submit" value="Change password" class="btn-secondary">
                    </td>
                </tr>
            </table>
        </form>
    </div>
</div>

<?php
include('partials/footer.php');
?>
