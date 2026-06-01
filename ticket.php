<?php
include "db.php";

$ticket_id = $_GET['ticket_id'];

/* safety check */
if(!isset($ticket_id)){
    die("Invalid Ticket ID");
}

/* FINAL QUERY (ALL CORRECT FIELDS) */
$query = "
SELECT 
    b.seat_id,
    t.total_payment,
    t.payment_type,
    m.title AS movie_name,
    th.name AS theatre_name
FROM bookings b
JOIN transactions t ON b.booking_id = t.ticket_id
JOIN shows s ON b.show_id = s.show_id
JOIN movies m ON s.movie_id = m.movie_id
JOIN theatre th ON s.theatre_id = th.theatre_id
WHERE b.booking_id = '$ticket_id'
";

$result = mysqli_query($conn, $query);

if(!$result){
    die("Query Error: " . mysqli_error($conn));
}

$data = mysqli_fetch_assoc($result);

if(!$data){
    die("Ticket not found!");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Movie Ticket</title>
</head>

<body style="background: linear-gradient(135deg, #141e30, #243b55);
             font-family: 'Segoe UI', sans-serif;">

<h2 style="text-align:center;color:white;margin-top:20px;">
    🎟 Your Movie Ticket
</h2>

<div style="
    max-width:420px;
    margin:30px auto;
    background:#fff;
    border-radius:18px;
    overflow:hidden;
    box-shadow:0 20px 50px rgba(0,0,0,0.5);
    position:relative;
">

    <!-- Top Banner -->
    <div style="
        background: linear-gradient(90deg, #ff416c, #ff4b2b);
        color:white;
        padding:18px;
        text-align:center;
    ">
        <h2 style="margin:0;">🎬 CINEMA PASS</h2>
        <small>Entry Ticket</small>
    </div>

    <!-- Body -->
    <div style="padding:25px;">

        <p style="font-size:18px;margin:8px 0;">
            🎬 <b>Movie:</b> <?= $data['movie_name']; ?>
        </p>

        <p style="font-size:18px;margin:8px 0;">
            🏢 <b>Theatre:</b> <?= $data['theatre_name']; ?>
        </p>

        <p style="font-size:18px;margin:8px 0;">
            💺 <b>Seat:</b> 
            <span style="background:#222;color:#fff;
                         padding:4px 10px;border-radius:6px;">
                <?= $data['seat_id']; ?>
            </span>
        </p>

        <p style="font-size:18px;margin:8px 0;">
            💰 <b>Paid:</b> ৳<?= $data['total_payment']; ?>
        </p>

        <p style="font-size:18px;margin:8px 0;">
            💳 <b>Payment:</b> <?= ucfirst($data['payment_type']); ?>
        </p>

        <hr style="border:1px dashed #ccc;margin:20px 0;">

        <p style="text-align:center;
                  font-size:20px;
                  color:green;
                  font-weight:bold;">
            ✅ CONFIRMED
        </p>

    </div>

    <!-- Bottom perforation style -->
    <div style="
        background:#f5f5f5;
        padding:12px;
        text-align:center;
        font-size:12px;
        letter-spacing:2px;
    ">
        🎟 PRESENT THIS TICKET AT ENTRY 🎟
    </div>

</div>

</body></html>