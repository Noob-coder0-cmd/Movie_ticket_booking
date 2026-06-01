<?php
include "db.php";

$message = "";

if(isset($_POST['add'])){

    $name = $_POST['name'];
    $location = $_POST['location'];

    $sql = "INSERT INTO theatre(name,location)
            VALUES('$name','$location')";

    if(mysqli_query($conn,$sql)){
        $message = "Theatre Added Successfully";
    } else {
        $message = "Error";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Theatre</title>
</head>
<body>

<h2>Add Theatre</h2>

<p style="color:green;">
<?php echo $message; ?>
</p>

<form method="POST">

<input type="text" name="name"
placeholder="Theatre Name" required><br><br>

<input type="text" name="location"
placeholder="Location" required><br><br>

<button type="submit" name="add">
Add Theatre
</button>

</form>

</body>
</html>