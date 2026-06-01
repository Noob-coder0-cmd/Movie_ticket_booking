<?php
session_start();
include "db.php";

if(!isset($_SESSION['user_id'])){
    die("Login required");
}

$cust_id = $_SESSION['user_id'];

$trans_no = $_POST['trans_no']; // my_payment.php থেকে আসবে

/* 1. get transaction */
$trans = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM transactions WHERE trans_no='$trans_no'")
);

if(!$trans){
    die("Transaction not found");
}

/* 2. mark transaction as success */
mysqli_query($conn,
"UPDATE transactions 
 SET status='success' 
 WHERE trans_no='$trans_no'");

/* 3. update booking status using ticket_id */
$ticket_id = $trans['ticket_id'];

mysqli_query($conn,
"UPDATE bookings 
 SET status='booked' 
 WHERE booking_id='$ticket_id'");

/* 4. redirect to ticket page */
header("Location: ticket.php?ticket_id=".$ticket_id);
exit();
?>