<?php
include('partials/menu.php');

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql2 = "SELECT * FROM tbl_food WHERE id=$id";
    $result2 = mysqli_query($conn, $sql2);
    $row2 = mysqli_fetch_assoc($result2);

    $title = $row2['title'];
    $description = $row2['description'];
    $price = $row2['price'];
    $current_image = $row2['image_name'];
    $current_category = $row2['category_id'];
    $featured = $row2['featured'];
    $active = $row2['active'];
} else {

    header("location:manage-food.php");
}


if (isset($_POST['submit'])) {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $category_id = $_POST['category'];
    $featured = isset($_POST['featured']) ? $_POST['featured'] : "No";
    $active = isset($_POST['active']) ? $_POST['active'] : "No";

    // Update food in the database
    $sql = "UPDATE tbl_food SET 
            title = '$title', 
            description = '$description', 
            price = $price, 
            category_id = $category_id, 
            featured = '$featured', 
            active = '$active' 
            WHERE id = $id";

    $result = mysqli_query($conn, $sql);

    if ($result) {
        $_SESSION['update'] = "<div class='success'>Food updated successfully.</div>";
        header("location:manage-food.php");
    } else {
        $_SESSION['update'] = "<div class='error'>Failed to update food.</div>";
    }
}
?>

<div class="main-containt">
    <div class="wrapper">
        <h1>Update Food</h1>
        <br /><br />

        <form action="" method="POST" enctype="multipart/form-data">
            <table class="tbl-30">
                <tr>
                    <td>Title:</td>
                    <td><input type="text" name="title" value="<?php echo $title; ?>"
                            placeholder="Food Title goes here."></td>
                </tr>
                <tr>
                    <td>Description:</td>
                    <td><textarea name="description" cols="30" rows="5"><?php echo $description; ?></textarea></td>
                </tr>
                <tr>
                    <td>Price:</td>
                    <td><input type="text" name="price" value="<?php echo $price; ?>"></td>
                </tr>

                <tr>
                    <td>Current Image:</td>
                    <td>
                        <?php
                        if ($current_image == "") {
                            echo "<div class='error'>Image Not Available.</div>";
                        } else {
                            echo "<img src='../images/food/" . htmlspecialchars($current_image) . "' width='150px'>";
                        }
                        ?>
                    </td>
                </tr>


                <tr>
                    <td>Select Image:</td>
                    <td><input type="file" name="image"></td>
                </tr>
                <tr>
                    <td>Category:</td>
                    <td>
                        <select name="category">
                            <?php
                            $sql = "SELECT * FROM tbl_category WHERE active='Yes'";
                            $result = mysqli_query($conn, $sql);
                            $count = mysqli_num_rows($result);

                            if ($count > 0) {
                                while ($row = mysqli_fetch_array($result)) {
                                    $category_id = $row['id'];
                                    $category_title = $row['title'];
                                    ?>
                                    <option <?php if ($current_category == $category_id)
                                        echo "selected"; ?>
                                        value="<?php echo $category_id; ?>">
                                        <?php echo $category_title; ?>
                                    </option>
                                    <?php
                                }
                            } else {
                                ?>
                                <option value="0">No Category Found</option>
                                <?php
                            }
                            ?>
                        </select>

                    </td>
                </tr>

                <tr>
                    <td>Featured:</td>
                    <td>
                        <input type="radio" name="featured" value="Yes" <?php if ($featured == "Yes")
                            echo "checked"; ?>>
                        Yes
                        <input type="radio" name="featured" value="No" <?php if ($featured == "No")
                            echo "checked"; ?>> No
                    </td>
                </tr>
                <tr>
                    <td>Active:</td>
                    <td>
                        <input type="radio" name="active" value="Yes" <?php if ($active == "Yes")
                            echo "checked"; ?>> Yes
                        <input type="radio" name="active" value="No" <?php if ($active == "No")
                            echo "checked"; ?>> No
                    </td>
                </tr>
                <tr>
                    <td colspan="2">
                        <input type="hidden" name="id" value="<?php echo htmlspecialchars($id); ?>">

                        <input type="hidden" name="current_image"
                            value="<?php echo htmlspecialchars($current_image); ?>">
                        <input type="submit" name="submit" value="Update Food" class="btn-secondary">
                    </td>
                </tr>
            </table>
        </form>

        <?php
        if (isset($_POST['submit'])) {
            $id = $_POST['id'];
            $title = $_POST['title'];
            $description = $_POST['description'];
            $price = $_POST['price'];
            $current_image = $_POST['current_image'];
            $category = $_POST['category'];
            $featured = $_POST['featured'];
            $active = $_POST['active'];

            if (isset($_FILES['image']['name'])) {
                $image_name = $_FILES['image']['name'];

                if ($image_name != "") {
                    $ext = pathinfo($image_name, PATHINFO_EXTENSION);
                    $image_name = "Food-Name" . rand(0000, 9999) . '.' . $ext;
                    $src_path = $_FILES['image']['tmp_name'];
                    $dest_path = "../images/food/" . $image_name;
                    $upload = move_uploaded_file($src_path, $dest_path);

                    if ($upload == false) {
                        $_SESSION['upload'] = "<div class='error'>Failed to upload new image.</div>";
                        header("Location: http://localhost/online-order/admin/manage-food.php");
                        die();
                    }

                    // Remove the current image if it exists
                    if ($current_image != "") {
                        $remove_path = "../images/food/" . $current_image;
                        $remove = unlink($remove_path);

                        if ($remove == false) {
                            $_SESSION['remove-failed'] = "<div class='error'>Failed to remove current image.</div>";
                            header("Location: http://localhost/online-order/admin/manage-food.php");
                            die();
                        }
                    }
                } else {
                    $image_name = $current_image;


                }
            } else {
                $image_name = $current_image;
            }

            // Update the food in the database
            $sql3 = "UPDATE tbl_food SET
            title='$title',
            description='$description',
            price=$price,
            image_name='$image_name',
            category_id='$category',
            featured='$featured',
            active='$active'
            WHERE id=$id";

            $result3 = mysqli_query($conn, $sql3);

            if ($result3 == true) {
                $_SESSION['update'] = "<div class='success'>Food Updated Successfully.</div>";
                header("Location: http://localhost/online-order/admin/manage-food.php");
                exit(); // Exit after redirection
            } else {
                $_SESSION['update'] = "<div class='error'>Failed to update Food.</div>";
                header("Location: http://localhost/online-order/admin/manage-food.php");
                die();
            }
        }
        ?>

    </div>
</div>

<?php include('partials/footer.php'); ?>