<?php
include('partials/menu.php');


?>

<div class="main-containt">
    <div class="wrapper">
        <h1>Add Category</h1>
        <br /><br />
        <?php
        if (isset($_SESSION['add'])) {
            echo ($_SESSION['add']);
            unset($_SESSION['add']);
        }

        if (isset($_SESSION['upload'])) {
            echo ($_SESSION['upload']);
            unset($_SESSION['upload']);
        }
        ?>
        <br><br>

        <form action="" method="POST" enctype="multipart/form-data">
            <table class="tbl-30">
                <tr>
                    <td>Title:</td>
                    <td><input type="text" name="title" placeholder="Enter Title Name"></td>
                </tr>
                <tr>
                    <td>Select Image:</td>
                    <td><input type="file" name="image"></td>
                </tr>


                <tr>
                    <td>Featured:</td>
                    <td>
                        <input type="radio" name="featured" value="Yes">Yes
                        <input type="radio" name="featured" value="No">No
                    </td>
                </tr>

                <tr>
                    <td>Active:</td>
                    <td>
                        <input type="radio" name="active" value="Yes">Yes
                        <input type="radio" name="active" value="No">No
                    </td>
                </tr>

                <tr>
                    <td colspan="2">
                        <input type="submit" name="submit" value="Add Category" class="btn-secondary">
                    </td>
                </tr>
            </table>
        </form>

        <?php
        if (isset($_POST['submit'])) {

            if (!$conn) {
                die("Connection failed: " . mysqli_connect_error());
            }

            $title = $_POST['title'];
            $featured = isset($_POST['featured']) ? $_POST['featured'] : "No";
            $active = isset($_POST['active']) ? $_POST['active'] : "No";

            // print_r($_FILES[image]);
        
            if (isset($_FILES['image']['name'])) {
                $image_name = $_FILES['image']['name'];

                if ($image_name != "") {

                    


                    $ext = pathinfo($image_name, PATHINFO_EXTENSION); // Get the file extension
                    $image_name = "Food_category_" . rand(0000, 999) . '.' . $ext;

                    $source_path = $_FILES['image']['tmp_name'];
                    $destination_path = "../images/category/" . $image_name;

                    // Check if the file was successfully uploaded
                    if (move_uploaded_file($source_path, $destination_path)) {
                        // File upload successful
                        $_SESSION['upload'] = "<div class='success'>Image uploaded successfully.</div>";
                    } else {
                        // File upload failed
                        $_SESSION['upload'] = "<div class='error'>Failed to upload image.</div>";
                    }
                } else {
                    $image_name = ''; // If no file is uploaded, set image name to empty string
                }


                $sql = "INSERT INTO `tbl_category`(`title`, `image_name`, `featured`, `active`) VALUES ('$title','$image_name','$featured','$active')";

                $result = mysqli_query($conn, $sql);

                if ($result) {
                    $_SESSION['add'] = "<div class='success'>Category Added Successfully.</div>";

                    header("Location: http://localhost/online-order/admin/manage-category.php");
                    exit(); // Ensure that script stops executing after redirection
                } else {
                    $_SESSION['add'] = "<div class='error'>Failed to Add Category.</div>";
                    // Redirect to the add-category.php page
                    header("Location: http://localhost/online-order/admin/manage-category.php");
                    exit(); // Ensure that script stops executing after redirection
                }
            }
        }
        ?>
    </div>
</div>

<?php
include('partials/footer.php');
?>