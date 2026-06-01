<?php
include "db.php";

$message = "";

/*
|--------------------------------------------------------------------------
| FETCH MOVIES
|--------------------------------------------------------------------------
*/

$movies = mysqli_query($conn,"SELECT * FROM movies");

/*
|--------------------------------------------------------------------------
| FETCH THEATRES
|--------------------------------------------------------------------------
*/

$theatres = mysqli_query($conn,"SELECT * FROM theatre");

/*
|--------------------------------------------------------------------------
| ADD SHOW
|--------------------------------------------------------------------------
*/

if(isset($_POST['add_show'])){

    $movie_id = $_POST['movie_id'];
    $theatre_id = $_POST['theatre_id'];
    $show_date = $_POST['show_date'];
    $start_time = $_POST['start_time'];
    $end_time = $_POST['end_time'];

    /*
    |--------------------------------------------------------------------------
    | INSERT SHOW
    |--------------------------------------------------------------------------
    */

    $sql = "INSERT INTO shows(
                movie_id,
                theatre_id,
                show_date,
                start_time,
                end_time
            )

            VALUES(
                '$movie_id',
                '$theatre_id',
                '$show_date',
                '$start_time',
                '$end_time'
            )";

    if(mysqli_query($conn,$sql)){

        /*
        |--------------------------------------------------------------------------
        | GET LAST INSERTED SHOW ID
        |--------------------------------------------------------------------------
        */

        $show_id = mysqli_insert_id($conn);

        /*
        |--------------------------------------------------------------------------
        | AUTO SEAT GENERATION
        |--------------------------------------------------------------------------
        */

        $rows = ['A','B','C','D','E'];

        $seats_per_row = 10;

        for($i=0; $i<count($rows); $i++){

            for($j=1; $j<=$seats_per_row; $j++){

                $seat_number = $rows[$i] . $j;

                mysqli_query($conn,

                "INSERT INTO seats(
                    theatre_id,
                    show_id,
                    seat_number
                )

                VALUES(
                    '$theatre_id',
                    '$show_id',
                    '$seat_number'
                )");
            }
        }

        $message = "✅ Show Added Successfully + Seats Generated";

    } else {

        $message = "❌ Error: " . mysqli_error($conn);

    }
}
?>

<!DOCTYPE html>
<html>

<head>

    <title>Add Show</title>

    <style>

        body{
            margin:0;
            padding:0;
            background:#0f172a;
            font-family:Arial;
            color:white;
        }

        .container{
            width:90%;
            max-width:500px;
            margin:40px auto;
            background:#1e293b;
            padding:30px;
            border-radius:12px;
        }

        h2{
            color:#facc15;
            margin-bottom:20px;
        }

        label{
            display:block;
            margin-bottom:6px;
            font-weight:bold;
        }

        select,
        input{
            width:100%;
            padding:10px;
            border:none;
            border-radius:8px;
            margin-bottom:20px;
        }

        button{
            width:100%;
            padding:12px;
            background:#38bdf8;
            border:none;
            border-radius:8px;
            color:white;
            font-size:16px;
            cursor:pointer;
        }

        button:hover{
            background:#0ea5e9;
        }

        .message{
            margin-bottom:20px;
            color:#4ade80;
            font-weight:bold;
        }

    </style>

</head>

<body>

<div class="container">

    <h2>🎬 Add Show</h2>

    <div class="message">
        <?php echo $message; ?>
    </div>

    <form method="POST">

        <label>Select Movie</label>

        <select name="movie_id" required>

            <?php while($m = mysqli_fetch_assoc($movies)){ ?>

                <option value="<?php echo $m['movie_id']; ?>">

                    <?php echo $m['title']; ?>

                </option>

            <?php } ?>

        </select>

        <label>Select Theatre</label>

        <select name="theatre_id" required>

            <?php while($t = mysqli_fetch_assoc($theatres)){ ?>

                <option value="<?php echo $t['theatre_id']; ?>">

                    <?php echo $t['name']; ?>

                </option>

            <?php } ?>

        </select>

        <label>Show Date</label>

        <input type="date"
               name="show_date"
               required>

        <label>Start Time</label>

        <input type="time"
               name="start_time"
               step="60"
               required>

        <label>End Time</label>

        <input type="time"
               name="end_time"
               step="60"
               required>

        <button type="submit" name="add_show">

            ➕ Add Show

        </button>

    </form>

</div>

</body>
</html>