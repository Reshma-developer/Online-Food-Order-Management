<?php
// session_start(); // Start the session

include("../config/connection.php");

if (isset($_GET['id']) && isset($_GET['image_name'])) {
    $id = $_GET['id'];
    $image_name = $_GET['image_name'];

    if ($image_name != "") {
        $path = "../images/food/" . $image_name;

        $remove = unlink($path);

        if ($remove == false) {
            $_SESSION['upload'] = "<div class='error'>Failed to remove image file.</div>";
            header("Location: http://localhost/online-order/admin/manage-category.php");
            die();
        }
    }

        // Close the inner if statement here

        $sql = "DELETE FROM tbl_food WHERE id=$id";
        $result = mysqli_query($conn, $sql);

        if ($result == true) {
            $_SESSION['delete'] = "<div class='success'>Food deleted successfully.</div>";
            header("Location: http://localhost/online-order/admin/manage-food.php");
            exit();
        } 
        else {
            $_SESSION['delete'] = "<div class='error'>Failed to delete Food. Please try again.</div>";
            header("Location: http://localhost/online-order/admin/manage-food.php");
            exit();
        }
    } 
    else {
        
        $_SESSION['unauthorize'] = "<div class='error'>Unauthorized Access.</div>";
        header("Location: http://localhost/online-order/admin/manage-food.php");
        exit();
    }
?>