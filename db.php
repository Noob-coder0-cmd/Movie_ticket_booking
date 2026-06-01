<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "movie_ticket"
);

if(!$conn){
    die("Connection Failed");
}

?>