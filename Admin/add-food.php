<?php
include('partials/menu.php');
?>
<div class="main-containt">
    <div class="wrapper">
        <h1>Add Food</h1>
        <br /><br />

        
        <?php
        if(isset($_SESSION['upload']))
        {
            echo $_SESSION['upload'];
            unset($_SESSION['upload']);
        }
        ?>
        <form action="" method="POST" enctype="multipart/form-data">
            <table class="tbl-30">
                <tr>
                    <td>Title:</td>
                    <td><input type="text" name="title" placeholder="Title Of Food"></td>
                </tr>
                <tr>
                    <td>Description:</td>
                    <td><textarea name="description" cols="30" rows="5" placeholder="Description Of Food"></textarea>
                    </td>
                </tr>
                <tr>
                    <td>Price:</td>
                    <td><input type="text" name="price"></td>
                </tr>
                <tr>
                    <td>Select Image:</td>
                    <td><input type="file" name="image" placeholder="Select Image"></td>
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
                                    $id = $row['id'];
                                    $title = $row['title'];
                                    $image_name = $row['image_name'];
                                    ?>
                                    <option value="<?php echo $id; ?>"><?php echo $title; ?></option>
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
                        <input type="radio" name="featured" value="Yes">Yes
                        <input type="radio" name="featured" value="No">NO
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
                        <input type="submit" name="submit" value="Add Food" class="btn-secondary">
                    </td>
                </tr>
            </table>
        </form>

        <?php
        if(isset($_POST['submit']))
        {
            $title=$_POST['title'];
            $description=$_POST['description'];
            $price=$_POST['price'];
            $category=$_POST['category'];
            $featured = isset($_POST['featured']) ? $_POST['featured'] : "No";
            $active = isset($_POST['active']) ? $_POST['active'] : "No";

            if(isset($_FILES['image']['name']))
            {
                $image_name=$_FILES['image']['name'];
                if($image_name!="")
                {
                    $ext = pathinfo($image_name, PATHINFO_EXTENSION);
                    $image_name="Food-Name-".rand(0000,9999).".".$ext;
                    $src=$_FILES['image']['tmp_name'];
                    $dst="../images/food/".$image_name;
                    $upload=move_uploaded_file($src,$dst);

                    if($upload==false)
                    {
                        $_SESSION['upload'] = "<div class='error'>Failed to upload image.</div>";
                        header("Location: http://localhost/online-order/admin/add-food.php");
                        exit();
                    }
                }
            }
            else{
                $image_name="";
            }

            $sql2="INSERT INTO `tbl_food`(`title`, `description`, `price`, `image_name`, `category_id`, `featured`, `active`) 
            VALUES ('$title','$description','$price','$image_name','$category','$featured','$active')";
            $result2=mysqli_query($conn,$sql2);

            if($result2==true)
            {
                $_SESSION['add'] = "<div class='success'>Food Added Successfully.</div>";
                header("Location: http://localhost/online-order/admin/manage-food.php");
                exit(); 
            } else {
                $_SESSION['add'] = "<div class='error'>Failed to Add Food.</div>";
                header("Location: http://localhost/online-order/admin/manage-food.php");
                exit(); 
            }
        }
        ?>
    </div>
</div>
<?php
include('partials/footer.php');
?>
