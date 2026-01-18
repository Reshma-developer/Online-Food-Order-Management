<?php
// session_start();
$servername="localhost";
$username="root";
$password="";
$dbname="food_order";

$conn=mysqli_connect($servername,$username,$password,$dbname);
if($conn)
{
    // echo"Connection Ok";
}
else{
    echo"Connection Failed".mysqli_connect_error();
}
?>
