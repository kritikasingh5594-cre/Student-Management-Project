<?php
$con = mysqli_connect('localhost','root','','aman');

if(!$con){
    die("Connection failed: " . mysqli_connect_error());
}

if($_SERVER["REQUEST_METHOD"]=="POST"){
    $name = $_POST['fname'];
    $lastname = $_POST['lname'];
    $email = $_POST['email'];
    $remail = $_POST['remail'];
    $password = $_POST['pass'];
    $month = $_POST['Month'];  // Corrected
    $day = $_POST['Day'];      // Corrected
    $year = $_POST['Year'];    // Corrected
    $gender = $_POST['gender'];

    $query = "INSERT INTO amans(Name,Last_Name,Email,Remail,Password,Month,Day,Year,Gender) 
              VALUES('$name','$lastname','$email','$remail','$password','$month','$day','$year','$gender')";

    $execute = mysqli_query($con, $query);

    if($execute){
        echo "Signup successful!";
    } else {
        echo "Error: " . mysqli_error($con);
    }
}
?>