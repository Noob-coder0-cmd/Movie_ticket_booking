<?php
include "db.php";

// fetch movies
$movies = mysqli_query($conn,"SELECT * FROM movies");

// fetch actors
$actors = mysqli_query($conn,"SELECT * FROM actors");

$message = "";

if(isset($_POST['link'])){

    $movie_id = $_POST['movie_id'];
    $actor_id = $_POST['actor_id'];

    // check duplicate (optional but good)
    $check = mysqli_query($conn,
    "SELECT * FROM movie_actor 
     WHERE movie_id='$movie_id' AND actor_id='$actor_id'");

    if(mysqli_num_rows($check) > 0){
        $message = "Already Linked!";
    } else {

        $sql = "INSERT INTO movie_actor(movie_id,actor_id)
                VALUES('$movie_id','$actor_id')";

        if(mysqli_query($conn,$sql)){
            $message = "Linked Successfully!";
        } else {
            $message = mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Link Movie & Actor</title>
</head>
<body>

<h2>🔗 Link Movie & Actor</h2>

<p style="color:green;">
<?php echo $message; ?>
</p>

<form method="POST">

<label>🎬 Select Movie</label><br>
<select name="movie_id" required>

<?php while($m = mysqli_fetch_assoc($movies)){ ?>
    <option value="<?php echo $m['movie_id']; ?>">
        <?php echo $m['title']; ?>
    </option>
<?php } ?>

</select>

<br><br>

<label>🎭 Select Actor</label><br>
<select name="actor_id" required>

<?php while($a = mysqli_fetch_assoc($actors)){ ?>
    <option value="<?php echo $a['actor_id']; ?>">
        <?php echo $a['name']; ?>
    </option>
<?php } ?>

</select>

<br><br>

<button type="submit" name="link">
🔗 Link
</button>

</form>

</body>
</html>