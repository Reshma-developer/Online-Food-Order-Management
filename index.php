<?php
include('partials-front/menu.php');

// SQL query to fetch featured foods
$sql2 = "SELECT * FROM tbl_food WHERE active='Yes' AND featured='Yes' LIMIT 6";
$result2 = mysqli_query($conn, $sql2);

?>

<!-- Food Search Section Starts Here -->
<section class="food-search text-center">
    <div class="container">
        <form action="food-search.php" method="POST">
            <input type="search" name="search" placeholder="Search for Food.." required>
            <input type="submit" name="submit" value="Search" class="btn btn-primary">
        </form>
    </div>
</section>
<!-- Food Search Section Ends Here -->
<?php
if(isset($_SESSION['order']))
{
    echo $_SESSION['order'];
    unset($_SESSION['order']);
}
?>

<!-- Categories Section Starts Here -->
<section class="categories">
    <div class="container">
        <h2 class="text-center">Explore Foods</h2>
        <?php
        // Assuming $conn is the database connection object

        $sql = "SELECT * FROM tbl_category WHERE active='Yes' AND featured='Yes' LIMIT 3";
        $result = mysqli_query($conn, $sql);

        if ($result && mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $id = $row['id'];
                $title = $row['title'];
                $image_name = $row['image_name'];
        ?>
                <a href="<?php ; ?>category-foods.php?category_id=<?php echo $id; ?>">
                    <div class="box-3 float-container">
                        <?php if ($image_name != "") { ?>
                            <img src="images/category/<?php echo htmlspecialchars($image_name); ?>" alt="<?php echo htmlspecialchars($title); ?>" class="img-responsive img-curve">
                        <?php } else { ?>
                            <div class='error'>Image Not Available</div>
                        <?php } ?>
                        <h3 class="float-text text-white">
                            <?php echo htmlspecialchars($title); ?>
                        </h3>
                    </div>
                </a>
        <?php
            }
        } else {
            echo "<div class='error'>No categories added.</div>";
        }
        ?>
        <div class="clearfix"></div>
    </div>
</section>

<!-- Categories Section Ends Here -->

<!-- Food Menu Section Starts Here -->
<section class="food-menu">
    <div class="container">
        <h2 class="text-center">Food Menu</h2>

        <?php
        if (mysqli_num_rows($result2) > 0) {
            while ($row = mysqli_fetch_assoc($result2)) {
                $id = $row['id']; // Assuming you have an 'id' field in your database table
                $title = $row['title'];
                $price = $row['price'];
                $description = $row['description'];
                $image_name = $row['image_name'];
                ?>
                <div class="food-menu-box">
                    <div class="food-menu-img">
                        <?php
                        if ($image_name == "") {
                            echo "<div class='error'>Image Not Available.</div>";
                        } else {
                            ?>
                            <img src="images/food/<?php echo htmlspecialchars($image_name); ?>"
                                alt="<?php echo htmlspecialchars($title); ?>" class="img-responsive img-curve">
                            <?php
                        }
                        ?>
                    </div>
                    <div class="food-menu-desc">
                        <h4>
                            <?php echo htmlspecialchars($title); ?>
                        </h4>
                        <p class="food-price">$<?php echo htmlspecialchars($price); ?></p>
                        <p class="food-detail"><?php echo htmlspecialchars($description); ?></p>
                        <br>
                        <a href="order.php?food_id=<?php echo $id;?>" class="btn btn-primary">Order Now</a>
                    </div>
                </div>
                <?php
            }
        } else {
            echo "<div class='error'>Food Not Available.</div>";
        }
        ?>
        <div class="clearfix"></div>
    </div>
    <p class="text-center">
        <a href="#">See All Foods</a>
    </p>
</section>

<!-- Food Menu Section Ends Here -->

<?php
include('partials-front/footer.php');
?>