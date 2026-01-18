
<?php
include("../config/connection.php");
$id = $_GET['id'];

$sql = "DELETE FROM `tbl_admin` WHERE id='$id'";
$data = mysqli_query($conn, $sql);

if ($data) {
    $_SESSION['delete'] = "<div class='success'>Admin deleted successfully.</div>";

   header("Location: http://localhost/online-order/admin/manage-admin.php");
   
} else {
    $_SESSION['delete'] = "<div class='error'>No admin ID provided.</div>";


}
?>
