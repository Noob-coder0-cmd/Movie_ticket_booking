<?php
include "db.php";

$sql = "SELECT 
            shows.show_id,
            movies.title AS movie_title,
            theatre.name AS theatre_name,
            shows.show_date,
            shows.start_time,
            shows.end_time
        FROM shows
        JOIN movies ON shows.movie_id = movies.movie_id
        JOIN theatre ON shows.theatre_id = theatre.theatre_id";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Shows</title>
</head>
<body>

<h2>🎬 All Shows</h2>

<table border="1" cellpadding="10">

<tr>
    <th>Movie</th>
    <th>Theatre</th>
    <th>Date</th>
    <th>Time</th>
    <th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<tr>
    <td><?= $row['movie_title'] ?></td>
    <td><?= $row['theatre_name'] ?></td>
    <td><?= $row['show_date'] ?></td>
    <td><?= $row['start_time'] ?> - <?= $row['end_time'] ?></td>

    <td>
        <a href="view_seats.php?show_id=<?= $row['show_id'] ?>">
            🎟 Book Now
        </a>
    </td>
</tr>

<?php } ?>

</table>

</body>
</html>