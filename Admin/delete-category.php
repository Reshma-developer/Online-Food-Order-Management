<?php
include("../config/connection.php");



if(isset($_GET['id'])) {
    
    $id = $_GET['id'];

   
    if(isset($_GET['image_name'])) {
        
        $image_name = $_GET['image_name'];

        if($image_name != "") {
            $path = "../images/category/".$image_name;

            if(file_exists($path)) {
                $remove = unlink($path); 

                if($remove == false) {
                    $_SESSION['remove'] = "<div class='error'>Failed to delete category image.</div>";
                    header("Location: http://localhost/online-order/admin/manage-category.php");
                    exit(); 
                }
            } else {
                $_SESSION['remove'] = "<div class='error'>Category image not found.</div>";
                header("Location: http://localhost/online-order/admin/manage-category.php");
                exit(); 
            }
        }
    }
    
    $sql = "DELETE FROM `tbl_category` WHERE id='$id'";
    $result = mysqli_query($conn, $sql);

    if($result == true) {
        $_SESSION['delete'] = "<div class='success'>Category deleted successfully.</div>";
        header("Location: http://localhost/online-order/admin/manage-category.php");
        exit();
    } else {
        $_SESSION['delete'] = "<div class='error'>Failed to delete category. Please try again.</div>";
        header("Location: http://localhost/online-order/admin/manage-category.php");
        exit(); 
    }
} else {
    $_SESSION['delete'] = "<div class='error'>No category ID provided.</div>";
    header("Location: http://localhost/online-order/admin/manage-category.php");
    exit();
}
?>
