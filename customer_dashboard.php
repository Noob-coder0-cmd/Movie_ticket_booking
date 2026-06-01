<?php
session_start();
include "db.php";

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != "customer"){
    header("Location: login.php");
    exit();
}

/* today date */
$today = date("Y-m-d");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Customer Dashboard</title>

    <style>
        body{
            margin:0;
            font-family:Segoe UI;
            background:#0f172a;
            color:#fff;
        }

        .navbar{
            background:#111827;
            padding:15px 25px;
            display:flex;
            justify-content:space-between;
            align-items:center;
        }

        .navbar h2{
            margin:0;
            color:#facc15;
        }

        .container{
            padding:20px;
        }

        .grid{
            display:flex;
            flex-wrap:wrap;
            gap:20px;
        }

        .card{
            width:320px;
            background:#1e293b;
            padding:15px;
            border-radius:12px;
        }

        .card:hover{
            transform:scale(1.02);
            background:#273449;
        }

        .show-box{
            background:#0f172a;
            padding:10px;
            border-radius:8px;
            margin-top:8px;
        }

        .btn{
            display:inline-block;
            margin-top:8px;
            padding:8px 12px;
            background:#22c55e;
            color:white;
            border-radius:6px;
            text-decoration:none;
        }

        .show-btn{
            display:inline-block;
            margin-top:6px;
            padding:5px 10px;
            background:#38bdf8;
            color:#000;
            border-radius:6px;
            text-decoration:none;
            font-size:12px;
        }

        .badge-ok{
            background:#22c55e;
            padding:4px 8px;
            border-radius:6px;
            font-size:11px;
            display:inline-block;
            margin-top:5px;
        }

        .badge-no{
            background:red;
            padding:4px 8px;
            border-radius:6px;
            font-size:11px;
            display:inline-block;
            margin-top:5px;
        }

        .logout{
            color:#f87171;
            text-decoration:none;
        }
    </style>
</head>

<body>

<div class="navbar">
    <h2>🍿 MovieHub</h2>
    <a class="logout" href="logout.php">Logout</a>
</div>

<div class="container">

    <h3>🎬 Movies & Shows</h3>

    <div class="grid">

    <?php
    $movies = mysqli_query($conn, "SELECT * FROM movies");

    while($movie = mysqli_fetch_assoc($movies)){
        $movie_id = $movie['movie_id'];
    ?>

        <div class="card">

            <h3>🎥 <?= $movie['title'] ?></h3>

            <p>🎭 <?= $movie['genre'] ?></p>
            <p>🌐 <?= $movie['language'] ?></p>

            <a class="btn" href="movie_detail.php?movie_id=<?= $movie_id ?>">
                View Details
            </a>

            <hr style="opacity:0.3;margin:10px 0;">

            <b style="color:#facc15;">🎟 Shows</b>

            <?php
            $shows = mysqli_query($conn,
            "SELECT s.*, t.name AS theatre_name
             FROM shows s
             JOIN theatre t ON s.theatre_id = t.theatre_id
             WHERE s.movie_id='$movie_id'");

            while($show = mysqli_fetch_assoc($shows)){

                /* expired check */
                $status = ($show['show_date'] < $today) ? "expired" : "active";
            ?>

                <div class="show-box">

                    🏛 <b><?= $show['theatre_name'] ?></b><br>

                    📅 <?= $show['show_date'] ?><br>

                    ⏰ <?= $show['start_time'] ?> - <?= $show['end_time'] ?><br>

                    <?php if($status == "expired"){ ?>

                        <span class="badge-no">
                            ❌ Not Available
                        </span>

                    <?php } else { ?>

                        <span class="badge-ok">
                            ✅ Available
                        </span>

                        <br>

                        <a class="show-btn"
                           href="view_seats.php?show_id=<?= $show['show_id'] ?>">
                            🎟 Book Seat
                        </a>

                    <?php } ?>

                </div>

            <?php } ?>

        </div>

    <?php } ?>

    </div>

</div>

</body>
</html>