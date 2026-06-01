<?php
session_start();
include "db.php";

/* show_id */
$show_id = $_GET['show_id'] ?? $_POST['show_id'] ?? 0;

if($show_id == 0){
    die("❌ Show ID missing!");
}

/* all seats */
$seats = [];
$res = mysqli_query($conn, "SELECT seat_id FROM seats WHERE show_id='$show_id'");
while($row = mysqli_fetch_assoc($res)){
    $seats[] = $row['seat_id'];
}

/* booked seats */
$booked = [];
$res2 = mysqli_query($conn, "SELECT seat_id FROM bookings WHERE show_id='$show_id' AND status='booked'");
while($row = mysqli_fetch_assoc($res2)){
    $booked[] = $row['seat_id'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Select Seat</title>
</head>

<body style="background:linear-gradient(135deg,#1c1c1c,#2c3e50);
             font-family:Segoe UI;color:white;">

<h2 style="text-align:center;margin-top:20px;">
🎬 Select Your Seat
</h2>

<!-- SCREEN -->
<div style="text-align:center;margin:20px;">
    <div style="
        width:60%;
        margin:auto;
        padding:10px;
        background:#ddd;
        color:#000;
        border-radius:10px;
        font-weight:bold;
    ">
        SCREEN THIS SIDE 🎬
    </div>
</div>

<!-- SEATS GRID -->
<div style="
    max-width:900px;
    margin:auto;
    display:flex;
    flex-wrap:wrap;
    justify-content:center;
    gap:8px;
">

<?php foreach($seats as $seat){ ?>

    <?php if(in_array($seat, $booked)){ ?>

        <!-- BOOKED -->
        <div style="
            width:45px;
            height:45px;
            background:red;
            color:white;
            display:flex;
            align-items:center;
            justify-content:center;
            border-radius:8px;
            font-size:12px;
            font-weight:bold;
            opacity:0.8;
        ">
            <?= $seat ?>
        </div>

    <?php } else { ?>

        <!-- AVAILABLE -->
        <form method="POST" action="view_seats.php">
            <input type="hidden" name="selected_seat" value="<?= $seat ?>">
            <input type="hidden" name="show_id" value="<?= $show_id ?>">

            <button type="submit" style="
                width:45px;
                height:45px;
                background:#00c853;
                border:none;
                color:white;
                border-radius:8px;
                cursor:pointer;
                font-weight:bold;
            ">
                <?= $seat ?>
            </button>
        </form>

    <?php } ?>

<?php } ?>

</div>

<hr style="margin:30px;opacity:0.3;">

<?php if(isset($_POST['selected_seat'])){ ?>
<div style="text-align:center;">

    <h3>Selected Seat: <?= $_POST['selected_seat'] ?></h3>

    <form method="POST" action="reserve.php">
        <input type="hidden" name="seat_id" value="<?= $_POST['selected_seat'] ?>">
        <input type="hidden" name="show_id" value="<?= $show_id ?>">
        <input type="hidden" name="amount" value="300">

        <button style="
            background:#ff4b2b;
            color:white;
            padding:12px 25px;
            border:none;
            border-radius:10px;
            font-size:16px;
            cursor:pointer;
        ">
            Confirm Booking 🎟
        </button>
    </form>

</div>
<?php } ?>

</body>
</html>