<?php
// session_start();
include('partials/menu.php');

// Assuming you have established a database connection somewhere in your code

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "SELECT * FROM tbl_category WHERE id=$id";

    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_array($result);
        $title = $row['title'];
        $current_image = $row['image_name'];
        $featured = $row['featured'];
        $active = $row['active'];
    } else {
        $_SESSION['error'] = "Category not found";
        header("Location: http://localhost/online-order/admin/manage-category.php");
        exit();
    }
} else {
    $_SESSION['error'] = "Category ID not provided";
    header("Location: http://localhost/online-order/admin/manage-category.php");
    exit();
}
?>

<div class="main-content">
    <div class="wrapper">
        <h1>Update Category</h1>
        <br /><br />

        <form action="" method="POST" enctype="multipart/form-data">
            <table class="tbl-30">
                <tr>
                    <td>Title:</td>
                    <td><input type="text" name="title" value="<?php echo htmlspecialchars($title); ?>"></td>
                </tr>
                <tr>
                    <td>Current Image:</td>
                    <td>
                        <?php
                        if (!empty($current_image)) {
                            echo "<img src='../images/category/" . htmlspecialchars($current_image) . "' width='150px'>";
                        } else {
                            echo "<div class='error'>Image Not Added.</div>";
                        }
                        ?>
                    </td>
                </tr>
                <tr>
                    <td>New Image:</td>
                    <td><input type="file" name="image"></td>
                </tr>
                <tr>
                    <td>Featured:</td>
                    <td>
                        <input type="radio" name="featured" value="Yes" <?php if ($featured == "Yes") echo "checked"; ?>>
                        Yes
                        <input type="radio" name="featured" value="No" <?php if ($featured == "No") echo "checked"; ?>> No
                    </td>
                </tr>
                <tr>
                    <td>Active:</td>
                    <td>
                        <input type="radio" name="active" value="Yes" <?php if ($active == "Yes") echo "checked"; ?>> Yes
                        <input type="radio" name="active" value="No" <?php if ($active == "No") echo "checked"; ?>> No
                    </td>
                </tr>
                <tr>
                    <td>
                        <input type="hidden" name="current_image" value="<?php echo htmlspecialchars($current_image); ?>">
                        <input type="hidden" name="id" value="<?php echo htmlspecialchars($id); ?>">
                        <input type="submit" name="submit" value="Update Category" class="btn-secondary">
                    </td>
                </tr>
            </table>
        </form>
    </div>
</div>

<?php
include('partials/footer.php');

if (isset($_POST['submit'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $current_image = $_POST['current_image'];
    $featured = $_POST['featured'];
    $active = $_POST['active'];

    if (!empty($_FILES['image']['name'])) {
        $image_name = $_FILES['image']['name'];
        $image_tmp = $_FILES['image']['tmp_name'];
        
        // Check if the file is an image
        $check = getimagesize($image_tmp);
        if ($check === false) {
            $_SESSION['error'] = "Uploaded file is not an image.";
            header("Location: http://localhost/online-order/admin/manage-category.php");
            exit();
        }
        
        // Upload the new image
        $image_ext = pathinfo($image_name, PATHINFO_EXTENSION);
        $image_name = "Food_category_" . uniqid() . '.' . $image_ext;
        $image_dest = "../images/category/" . $image_name;
        if (!move_uploaded_file($image_tmp, $image_dest)) {
            $_SESSION['error'] = "Failed to upload image.";
            header("Location: http://localhost/online-order/admin/manage-category.php");
            exit();
        }
        
        // Remove the old image if exists
        if (!empty($current_image)) {
            $old_image_path = "../images/category/" . $current_image;
            if (file_exists($old_image_path) && is_writable($old_image_path)) {
                unlink($old_image_path);
            } else {
                $_SESSION['error'] = "Failed to remove old image.";
                header("Location: http://localhost/online-order/admin/manage-category.php");
                exit();
            }
        }
    } else {
        $image_name = $current_image;
    }

    // Update category in the database
    $sql2 = "UPDATE tbl_category SET title='$title', image_name='$image_name', featured='$featured', active='$active' WHERE id='$id'";
    if (mysqli_query($conn, $sql2)) {
        
        $_SESSION['update'] = "<div class='success'>Category updated successfully.</div>";        header("Location: http://localhost/online-order/admin/manage-category.php");
        exit();
    } else {
        $_SESSION['update'] = "<div class='error'>Failed to update category.</div>";
        header("Location: http://localhost/online-order/admin/manage-category.php");
        exit();
    }
}
?>
