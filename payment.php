<?php
session_start();
include "db.php";

if(!isset($_SESSION['user_id'])){
    die("Login required");
}

$cust_id = $_SESSION['user_id'];

$seat_id = $_POST['seat_id'];
$show_id = $_POST['show_id'];
$total_payment = $_POST['amount'];
$payment_type = "cash";

// 1. Insert booking
mysqli_query($conn,
"INSERT INTO bookings(seat_id, show_id)
VALUES('$seat_id','$show_id')");

// get booking id
$ticket_id = mysqli_insert_id($conn);

// 2. Insert transaction (IMPORTANT: add status)
mysqli_query($conn,
"INSERT INTO transactions(cust_id, total_payment, payment_type, ticket_id, status)
VALUES('$cust_id','$total_payment','$payment_type','$ticket_id','success')");

echo "<h2>🎉 Payment Successful!</h2>";
echo "<p>Transaction Completed</p>";
echo "<a href='customer_dashboard.php'>Go Home</a>";
?>