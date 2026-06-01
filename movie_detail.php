<?php
include "db.php";

if(!isset($_GET['movie_id'])){
    echo "Invalid Request";
    exit();
}

$movie_id = $_GET['movie_id'];

/* movie info */
$movie_sql = "SELECT * FROM movies WHERE movie_id = '$movie_id'";
$movie_res = mysqli_query($conn, $movie_sql);
$movie = mysqli_fetch_assoc($movie_res);

if(!$movie){
    echo "Movie not found";
    exit();
}

/* cast */
$actor_sql = "SELECT a.name
              FROM movie_actor ma
              JOIN actors a ON ma.actor_id = a.actor_id
              WHERE ma.movie_id = '$movie_id'";

$actor_res = mysqli_query($conn, $actor_sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title><?= $movie['title']; ?> | Details</title>

    <style>
        body{
            margin:0;
            font-family:Segoe UI;
            background:linear-gradient(135deg,#0f172a,#1e293b);
            color:white;
        }

        .container{
            max-width:900px;
            margin:auto;
            padding:25px;
        }

        .card{
            background:#111827;
            padding:25px;
            border-radius:16px;
            box-shadow:0 15px 40px rgba(0,0,0,0.4);
        }

        .movie-box{
            display:flex;
            gap:25px;
            align-items:flex-start;
        }

        .poster{
            width:220px;
            height:320px;
            object-fit:cover;
            border-radius:12px;
            box-shadow:0 10px 25px rgba(0,0,0,0.6);
        }

        h1{
            margin:0;
            color:#facc15;
        }

        .info{
            margin-top:10px;
            color:#cbd5e1;
            line-height:1.8;
        }

        .badge{
            display:inline-block;
            margin-top:15px;
            padding:8px 14px;
            background:linear-gradient(90deg,#22c55e,#16a34a);
            border-radius:8px;
            font-weight:bold;
            font-size:13px;
        }

        .section{
            margin-top:25px;
        }

        .cast{
            background:#1f2937;
            padding:10px 12px;
            margin:6px 0;
            border-radius:8px;
            color:#e5e7eb;
        }

        .back{
            position:fixed;
            top:15px;
            left:15px;
            background:#ef4444;
            padding:8px 12px;
            border-radius:8px;
            color:white;
            text-decoration:none;
        }
    </style>
</head>

<body>

<a class="back" href="customer_dashboard.php">⬅ Back</a>

<div class="container">

    <div class="card">

        <div class="movie-box">

            <!-- Poster -->
            <img class="poster"
                 src="<?php echo '/Movie_ticket_booking/' . $movie['poster']; ?>"
                 onerror="this.src='https://via.placeholder.com/220x320'"
                 alt="poster">

            <div>

                <h1><?= $movie['title']; ?></h1>

                <div class="info">
                    🎭 Genre: <?= $movie['genre']; ?><br>
                    🌐 Language: <?= $movie['language']; ?>
                </div>

                <!-- ONLY BADGE -->
                <div class="badge">
                    🎬 Available for Booking
                </div>

            </div>

        </div>

        <!-- CAST -->
        <div class="section">
            <h3>🎭 Cast</h3>

            <?php while($actor = mysqli_fetch_assoc($actor_res)){ ?>
                <div class="cast">
                    <?= $actor['name']; ?>
                </div>
            <?php } ?>

        </div>

    </div>

</div>

</body>
</html>