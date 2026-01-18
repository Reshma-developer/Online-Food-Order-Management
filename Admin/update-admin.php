<?php
include('partials/menu.php');
?>

<div class="main-containt">
    <div class="wrapper">
        <h1>Update Admin</h1>
        <br/><br/>
        <?php
        // Establish database connection
        $conn = mysqli_connect("localhost", "root", "", "food-order") or die("Connection Failed");

        $id = $_GET['id'];

        $sql = "SELECT * FROM tbl_admin WHERE id=$id";

        $result = mysqli_query($conn, $sql);

        if ($result == true) {
            $count = mysqli_num_rows($result);

            if ($count == 1) {
                $row = mysqli_fetch_assoc($result);

                $full_name = $row['full_name'];
                $username = $row['username'];
            } else {
                header("Location: http://localhost/food-order/admin/manage-admin.php");
                exit; // Add exit after header redirect
            }
        }
        ?>


        <form action="" method="POST">
            <input type="hidden" name="id" value="<?php echo $id; ?>">
            <table class="tbl-30">
                <tr>
                    <td>Full Name:</td>
                    <td><input type="text" name="full_name" placeholder="Enter Your Name" value="<?php echo $full_name; ?>"></td>
                </tr>
                <tr>
                    <td>Username:</td>
                    <td><input type="text" name="username" placeholder="Enter Your Username" value="<?php echo $username; ?>"></td>
                </tr>

                <tr>
                    <td colspan="2">
                        <input type="submit" name="submit" value="Update Admin" class="btn-secondary">
                    </td>
                </tr>
            </table>
        </form>
    </div>
</div>

<?php
if(isset($_POST['submit']))
{
    session_start();
    $id=$_POST['id'];
    $full_name=$_POST['full_name'];
    $username=$_POST['username'];

    $sql = "UPDATE `tbl_admin` SET `full_name`='$full_name', `username`='$username' WHERE id='$id'";

    $result=mysqli_query($conn,$sql);

    if($result==true)
    {
        $_SESSION['update']="<div class='success'>Admin Update Successfully.</div>";
        header("Location: http://localhost/online-order/admin/manage-admin.php");
        exit;
    }
    else{
        $_SESSION['update']="<div class='error'> Failed Admin Update.</div>";
        header("Location: http://localhost/online-order/admin/manage-admin.php");
        exit;
    }
}
?>

<?php
include('partials/footer.php');
?>
