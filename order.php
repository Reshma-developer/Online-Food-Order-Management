<?php
session_start();

include('partials-front/menu.php');

if (isset($_GET['food_id'])) {
    $food_id = $_GET['food_id'];

    // Assuming $conn is your database connection
    $sql = "SELECT * FROM tbl_food WHERE id=$food_id";

    $result = mysqli_query($conn, $sql);
    $count = mysqli_num_rows($result);

    if ($count == 1) {
        $row2 = mysqli_fetch_assoc($result);
        $title = $row2['title'];
        $price = $row2['price'];
        $image_name = $row2['image_name'];
    } else {
        header('location: ' . "#");
        exit; // Exiting script to prevent further execution
    }

} else {
    header('location: ' . "#");
    exit; // Exiting script to prevent further execution
}
?>

<!-- FOOD SEARCH Section Starts Here -->
<section class="food-search">
    <div class="container">
        <h2 class="text-center text-white">Fill this form to confirm your order.</h2>
        <form action="" method="POST" class="order">
            <fieldset>
                <legend>Selected Food</legend>
                <div class="food-menu-img">
                    <?php
                    if ($image_name == "") {
                        echo "<div class='error'>Image Not Available.</div>";
                    } else {
                        ?>
                        <img src="images/food/<?php echo htmlspecialchars($image_name); ?>" alt="<?php echo $title; ?>"
                            class="img-responsive img-curve">
                        <?php
                    }
                    ?>
                </div>
                <div class="food-menu-desc">
                    <h3>
                        <?php echo $title; ?>
                    </h3>
                    <input type="hidden" name="food" value="<?php echo $title; ?>">
                    <p class="food-price">$ <?php echo $price; ?></p>
                    <input type="hidden" name="price" value="<?php echo $price; ?>">
                    <div class="order-label">Quantity</div>
                    <input type="number" name="qty" class="input-responsive" value="1" required>
                </div>
            </fieldset>
            <fieldset>
                <legend>Delivery Details</legend>
                <div class="order-label">Full Name</div>
                <input type="text" name="full_name" placeholder="E.g. Aaru Maharnavar" class="input-responsive"
                    required>
                <div class="order-label">Phone Number</div>
                <input type="tel" name="contact" placeholder="E.g. 9843562356" class="input-responsive" required>
                <div class="order-label">Email</div>
                <input type="email" name="email" placeholder="E.g. aaru@gmail.com" class="input-responsive" required>
                <div class="order-label">Address</div>
                <textarea name="address" rows="10" placeholder="E.g. Street, City, Country" class="input-responsive"
                    required></textarea>
                <input type="submit" name="submit" value="Confirm Order" class="btn btn-primary">
            </fieldset>
        </form>
    </div>
</section>
<!-- FOOD SEARCH Section Ends Here -->

<?php

if (isset($_POST['submit'])) {
    // Assuming $conn is your database connection
    $food = $_POST['food'];
    $price = $_POST['price'];
    $qty = $_POST['qty'];
    $total = $price * $qty;
    $order_date = date("Y-m-d h:i:sa");
    $status = 'Ordered';
    $customer_name = $_POST['full_name'];
    $customer_contact = $_POST['contact'];
    $customer_email = $_POST['email'];
    $customer_address = $_POST['address'];

    $sql2 = "INSERT INTO `tbl_order`(`food`, `price`, `qty`, `total`, `order_date`, `status`, `customer_name`, `customer_contact`, `customer_email`, `customer_address`) VALUES ('$food','$price','$qty','$total','$order_date','$status','$customer_name','$customer_contact','$customer_email','$customer_address')";

    $result2 = mysqli_query($conn, $sql2);

    if ($result2==true) {
        // Correcting the session variable name
        $_SESSION['order'] = "<div class='success text-center'>Food Order Successfully.</div>";
        header('location: index.php');
        exit;
    } else {
        // Correcting the session variable name
        $_SESSION['order'] = "<div class='error text-center'>Failed to Order.</div>";
        header('location: index.php');
        exit;
    }
}
?>
<?php
include('partials-front/footer.php');
?>
