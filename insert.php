<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Website</title>
</head>
<body>
    <h1>Welcome to my classes</h1>
    <form action="insert.php" method="POST">
        Name: <input type="text"  name="name">
        Email: <input type="text" name="mail">
        Password: <input type="password" name="pass">
        <input type="submit" name="sb">
    </form>
  <?php
$con = mysqli_connect('localhost','root','','kritika');
if(isset($_POST['sb']))
    {
        $name=$_POST['name'];
        $email=$_POST['mail'];
        $password=$_POST['pass'];
$query= "INSERT INTO kriti(NAME,Email,Password)values('$name','$email','$password')";
$execute=mysqli_query($con,$query);
 }
  ?>  
</body>
</html>