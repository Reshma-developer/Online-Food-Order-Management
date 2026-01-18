<?php
include('partials-front/menu.php');
?>

<!-- Categories Section Starts Here -->
<section class="categories">
    <div class="container">
        <h2 class="text-center">Explore Foods</h2>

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

                <a href="<?php ; ?>category-foods.php?category_id=<?php echo $id; ?>">
                    <div class="box-3 float-container">
                        <?php
                        // Check if $image_name is empty
                        if ($image_name == "" || !file_exists("images/category/$image_name")) {
                            // If $image_name is empty or image file doesn't exist, display an error message
                            echo "<div class='error'>Image not Found.</div>";
                        } else {
                            // If $image_name is not empty and image file exists, display the image
                            ?>
                            <img src="images/category/<?php echo $image_name; ?>" alt="<?php echo $title; ?>"
                                class="img-responsive img-curve">
                            <?php
                        }
                        ?>

                        <h3 class="float-text text-white">
                            <?php echo $title; ?>
                        </h3>
                    </div>
                </a>

                <?php
            }
        } else {
            echo "<div class='error'>Category not found.</div>";
        }
        ?>

        <div class="clearfix"></div>
    </div>
</section>
<!-- Categories Section Ends Here -->

<?php
include('partials-front/footer.php');
?>
