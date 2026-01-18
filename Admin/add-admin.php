<?php
include('partials/menu.php');
?>

<div class="main-containt">
    <div class="wrapper">
        <h1>Add Admin</h1>
        <br/><br/>
        
        
        <?php
        if(isset($_SESSION['add']))
        {
            echo $_SESSION['add'];
            unset($_SESSION['add']);
        }
        ?>

        <form action="" method="POST">
            <table class="tbl-30">
                <tr>
                    <td>Full Name:</td>
                    <td><input type="text" name="full_name" placeholder="Enter Your Name"></td>
                </tr>
                <tr>
                    <td>Username:</td>
                    <td><input type="text" name="username" placeholder="Enter Your Username"></td>
                </tr>
                <tr>
                    <td>Password:</td>
                    <td><input type="password" name="password" placeholder="Your Password"></td>
                </tr>
                <tr>
                    <td colspan="2">
                        <input type="submit" name="submit" value="Add Admin" class="btn-secondary">
                    </td>
                </tr>
            </table>
        </form>
    </div>
</div>

<?php
include('partials/footer.php');

if(isset($_POST['submit'])) {
   
    if(!empty($_POST['full_name']) && !empty($_POST['username']) && !empty($_POST['password'])) {
        $full_name = $_POST['full_name'];
        $username = $_POST['username'];
        $password = $_POST['password'];

        $conn = mysqli_connect("localhost", "root", "", "food-order");

        if (!$conn) {
            die("Connection failed: " . mysqli_connect_error());
        }

        $sql = "INSERT INTO `tbl_admin` (full_name, username, password) VALUES ('$full_name', '$username', '$password')";

        if (mysqli_query($conn, $sql)) {
            session_start();
            $_SESSION['add'] = "Admin added successfully";
            header("Location: http://localhost/online-order/admin/manage-admin.php");
            exit();
        } else {
            echo "Failed: " . mysqli_error($conn);
        }

        mysqli_close($conn);
    } else {
        echo "Please fill all the fields";
    }
}
?>
