<?php
session_start();
include "db.php";

if(!isset($_SESSION['user_id'])){
    die("Login required");
}

$cust_id = $_SESSION['user_id'];

$seat_id = $_POST['seat_id'];
$show_id = $_POST['show_id'];
$amount  = $_POST['amount'];

/* check already booked */
$check = mysqli_query($conn,
"SELECT * FROM bookings 
 WHERE seat_id='$seat_id' 
 AND show_id='$show_id' 
 AND status='booked'");

if(mysqli_num_rows($check) > 0){
    die("❌ Seat already booked!");
}

/* 1. booking pending */
mysqli_query($conn,
"INSERT INTO bookings(seat_id, show_id, status)
VALUES('$seat_id','$show_id','pending')");

$booking_id = mysqli_insert_id($conn);

/* 2. transaction pending */
mysqli_query($conn,
"INSERT INTO transactions(cust_id,total_payment,payment_type,ticket_id,status)
VALUES('$cust_id','$amount','cash','$booking_id','pending')");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Seat Reserved</title>
</head>

<body style="
    margin:0;
    font-family:Segoe UI;
    background:linear-gradient(135deg,#0f172a,#1e293b);
    color:white;
">

<div style="
    max-width:420px;
    margin:80px auto;
    background:#111827;
    padding:30px;
    border-radius:15px;
    text-align:center;
    box-shadow:0 15px 40px rgba(0,0,0,0.5);
">

    <!-- success icon -->
    <div style="font-size:60px;">🎟</div>

    <h2 style="color:#22c55e;margin:10px 0;">
        Seat Reserved ✔
    </h2>

    <p style="color:#cbd5e1;">
        Seat <b><?= $seat_id ?></b> successfully reserved
    </p>

    <p style="color:#facc15;">
        💰 Amount: ৳<?= $amount ?>
    </p>

    <div style="
        background:#22c55e;
        color:white;
        display:inline-block;
        padding:5px 10px;
        border-radius:6px;
        font-size:12px;
        margin:10px 0;
    ">
        PENDING PAYMENT
    </div>

    <br><br>

    <a href="my_payments.php" style="
        display:inline-block;
        padding:12px 18px;
        background:#facc15;
        color:black;
        text-decoration:none;
        border-radius:10px;
        font-weight:bold;
    ">
        💳 Go to Payment
    </a>

</div>

</body>
</html>