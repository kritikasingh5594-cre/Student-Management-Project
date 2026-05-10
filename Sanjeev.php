<?php
$conn = mysqli_connect("localhost", "root", "", "libary");

if(!$conn){
    die("Connection failed: " . mysqli_connect_error());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HTML Form with PHP</title>
</head>
<body>
    <h2>Student Information Form</h2>
    <form method="POST">
        <label>Name:</label>
        <input type="text" name="username" placeholder="Enter your name" required><br><br>
        <label>Father's Name:</label>
        <input type="text" name="fathername" placeholder="Enter your father name" required><br><br>
        <label>Mobile Number:</label>
        <input type="number" name="mobile" placeholder="Enter your number" required><br><br>
        <label>Email Address:</label>
        <input type="email" name="email" placeholder="Enter your email" required><br><br>
        <label>Address:<label>
            <textarea name="address" placeholder="Enter your address" required></textarea><br><br>
            <label>Category:</label>
            <select name="category" required>
                <option value="">Select Category</option>
                <option value="General">General</option>
                <option value="OBC">OBC</option>
                <option value="SC">SC</option>
                <option value="ST">ST</option>
</select><br><br>
<label>Enrollment Number:</label>
<input type="text" name="enrollment" placeholder="Enter your enrollment number" required><br><br>
<button type="submit">Submit</button>
</form>
<?php
if($_SERVER["REQUEST_METHOD"]=="POST"){

    $name = $_POST['username'];
    $fathername = $_POST['fathername'];
    $mobile = $_POST['mobile'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $category = $_POST['category'];
    $enrollment = $_POST['enrollment'];

    $sql = "INSERT INTO student (Name, `Father's Name`, `Mobile Number`, `Email Address`, `Address`, Category, `Enrollment Number`)
            VALUES ('$name', '$fathername', '$mobile', '$email', '$address', '$category', '$enrollment')";

    if(mysqli_query($conn, $sql)){
        echo "<h3>Data Inserted Successfully!</h3>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>    
</body>
</html>