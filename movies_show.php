<?php
include "db.php";

$sql = "SELECT 
            shows.show_id,
            movies.title,
            theatre.name,
            shows.show_date,
            shows.start_time,
            shows.end_time
        FROM shows
        JOIN movies ON shows.movie_id = movies.movie_id
        JOIN theatre ON shows.theatre_id = theatre.theatre_id";

$result = mysqli_query($conn, $sql);
?>

<h2>🎬 Available Shows</h2>

<table border="1" cellpadding="10">

<tr>
    <th>Movie</th>
    <th>Theatre</th>
    <th>Date</th>
    <th>Time</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<tr>
    <td><?php echo $row['title']; ?></td>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['show_date']; ?></td>
    <td>
        <?php echo $row['start_time']; ?> - 
        <?php echo $row['end_time']; ?>
    </td>
</tr>

<?php } ?>

</table>