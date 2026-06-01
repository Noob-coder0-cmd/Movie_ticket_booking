<?php
include "db.php";

$message = "";

if(isset($_POST['add_movie'])){

    $title = $_POST['title'];
    $genre = $_POST['genre'];
    $language = $_POST['language'];

    $sql = "INSERT INTO movies(title, genre, language)
            VALUES('$title', '$genre', '$language')";

    if(mysqli_query($conn, $sql)){
        $message = "Movie Added Successfully";
    } else {
        $message = "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Movie</title>
</head>
<body>

<h2>Add Movie</h2>

<p style="color:green;">
    <?php echo $message; ?>
</p>

<form method="POST">

    <input type="text" name="title" placeholder="Movie Title" required><br><br>

    <input type="text" name="genre" placeholder="Genre" required><br><br>

    <input type="text" name="language" placeholder="Language" required><br><br>

    <button type="submit" name="add_movie">Add Movie</button>

</form>

<br>
<a href="admin_dashboard.php">Back</a>

</body>
</html>