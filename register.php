<?php
include "db.php";

$msg = "";
$error = "";

if(isset($_POST['register'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = md5($_POST['password']);
    $role = "customer";

    $check = mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");

    if(mysqli_num_rows($check) > 0){
        $error = "Email already exists!";
    } else {

        $sql = "INSERT INTO users(name,email,password,role)
                VALUES('$name','$email','$password','$role')";

        if(mysqli_query($conn,$sql)){
            $msg = "Registration Successful! Please login.";
        } else {
            $error = "Something went wrong!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>

<style>
body{
    margin:0;
    padding:0;
    font-family: Arial;
    background: linear-gradient(135deg,#141e30,#243b55);
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}

.box{
    background: rgba(255,255,255,0.1);
    padding:40px;
    border-radius:15px;
    width:340px;
    box-shadow:0 10px 25px rgba(0,0,0,0.5);
    backdrop-filter: blur(10px);
    color:white;
    text-align:center;
}

h2{
    margin-bottom:20px;
}

input{
    width:100%;
    padding:12px;
    margin:10px 0;
    border:none;
    border-radius:8px;
    outline:none;
}

button{
    width:100%;
    padding:12px;
    border:none;
    border-radius:8px;
    background:#00c6ff;
    color:white;
    font-size:16px;
    cursor:pointer;
}

button:hover{
    background:#0072ff;
}

a{
    color:#00c6ff;
    text-decoration:none;
    display:block;
    margin-top:10px;
}

.msg{
    color:#00ff99;
    margin-bottom:10px;
}

.error{
    color:#ff4d4d;
    margin-bottom:10px;
}
</style>

</head>

<body>

<div class="box">

    <h2>🎬 Create Account</h2>

    <?php if($msg != "") echo "<p class='msg'>$msg</p>"; ?>
    <?php if($error != "") echo "<p class='error'>$error</p>"; ?>

    <form method="POST">

        <input type="text" name="name" placeholder="Full Name" required>

        <input type="email" name="email" placeholder="Email" required>

        <input type="password" name="password" placeholder="Password" required>

        <button type="submit" name="register">Register</button>

    </form>

    <a href="login.php">Already have account? Login</a>

</div>

</body>
</html>