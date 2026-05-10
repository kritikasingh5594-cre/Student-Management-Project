<?php
$con = mysqli_connect('localhost','root','','education');
if($_SERVER["REQUEST_METHOD"]=="POST"){
    $Education=$_POST['email'];
    $password=$_POST['pass'];
    $query = "INSERT INTO edu (Education_Email,Password ) VALUES ('$Education','$password')";
    $execute = mysqli_query($con, $query);

    if($execute){
        echo "Signup successful!";
    } else {
        echo "Error: " . mysqli_error($con);
    }
}
?>