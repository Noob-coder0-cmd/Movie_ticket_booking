<?php
include "db.php";

$message = "";

if(isset($_POST['add_actor'])){

    $name = $_POST['name'];

    $sql = "INSERT INTO actors(name)
            VALUES('$name')";

    if(mysqli_query($conn, $sql)){
        $message = "Actor Added Successfully";
    } else {
        $message = "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Actor</title>
</head>
<body>

<h2>Add Actor</h2>

<p style="color:green;">
    <?php echo $message; ?>
</p>

<form method="POST">

    <input type="text" name="name" placeholder="Actor Name" required><br><br>

    <button type="submit" name="add_actor">Add Actor</button>

</form>

<br>
<a href="admin_dashboard.php">Back</a>

</body>
</html>