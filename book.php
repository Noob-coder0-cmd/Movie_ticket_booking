<?php
include "db.php";

$seat_id = $_GET['seat_id'];
$show_id = $_GET['show_id'];

// check if already booked
$check = mysqli_query($conn,
"SELECT * FROM bookings WHERE seat_id='$seat_id' AND show_id='$show_id'");

if(mysqli_num_rows($check) > 0){
    echo "<h2>❌ Seat Already Booked!</h2>";
    echo "<a href='view_seats.php?show_id=$show_id'>Go Back</a>";
    exit;
}

// insert booking
mysqli_query($conn,
"INSERT INTO bookings(seat_id, show_id)
VALUES('$seat_id','$show_id')");

echo "<h2>🎉 Booking Successful!</h2>";
echo "<a href='view_seats.php?show_id=$show_id'>Back</a>";
?>