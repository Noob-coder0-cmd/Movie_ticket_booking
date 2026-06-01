<?php
include "db.php";

$result = mysqli_query($conn, "SELECT * FROM movies");
?>


<h2>🍿 Available Movies</h2>

<table border="1" cellpadding="10">

<tr>
    <th>Title</th>
    <th>Genre</th>
    <th>Language</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<tr>
    <td><?php echo $row['title']; ?></td>
    <td><?php echo $row['genre']; ?></td>
    <td><?php echo $row['language']; ?></td>
</tr>

<?php } ?>

</table>