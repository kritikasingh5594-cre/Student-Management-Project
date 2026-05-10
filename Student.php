<?php
error_reporting(0);
session_start();
session_destroy();
if($_SESSION['message'])
    {
        $message=$_SESSION['message'];
        echo"<script type='text/javascript'>
        alert('$message');
        </script>";
    }
$host="localhost";
$user="root";
$password="";
$db="schoolproject";

$data=mysqli_connect($host,$user,$password,$db);
$sql="SELECT * FROM teacher";
$result=mysqli_query($data,$sql);



?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student management system</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
</head>
<body>
    <nav>
        <label class="logo">W-School</label>
        <ul>
            <li><a href="">Home</a></li>
            <li><a href="">contact</a></li>
            <li><a href="">Admission</a></li>
            <li><a href="login.php" class="btn btn-success">Login</a></li>
        </ul>
    </nav>
    <div class="section1">
        <label class="image_tech">We teach student with care</label>
        <img class="main_img" src="school.png" alt="Schoolimage">
    </div>
    <div class="container">
        <div class="row">
            <div class="col-md-4">
<img class="welcome_img" src="school.png" alt="school">
            </div>
            <div class="col-md-8">
<h1>Welcome to W-School</h1>
<p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Sunt beatae iusto praesentium eos, perspiciatis, pariatur odit dolorem eligendi eaque quis minima. Exercitationem vitae, temporibus eum incidunt repudiandae rem aut laboriosam.</P>

            </div>

        </div>
    </div>
    <center><h1>Our Teacher</h1></center>
    <div class="container">
        <div class="row">
            <?php
            while($info=$result->fetch_assoc())
                {
?>
            <div class="col-md-4">
                <img class="teacher" src="<?php echo "{$info['image']}" ?>" alt="Image">
                <h3><?php echo "{$info['name']}" ?></h3>
                <h5><?php echo "{$info['description']}" ?></h5>
            </div>
            <?php
             }
            ?>
             </div>
         </div>
     <center><h1>Our Courses</h1></center>
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <img class="teacher" src="web_development.png" alt="Image">
                <p>Teacher</p>
            </div>
            <div class="col-md-4">
                <img class="teacher" src="graphic_design.png" alt="Image">
                <p>Teacher</p>
            </div>
            <div class="col-md-4">
                <img class="teacher" src="digital_marketing.png" alt="Image">
                <p>Teacher</p>
            </div>
        </div>
        
    </div>
    <center><h1 class="abm">Admission form </h1></center>
    <div align="center" class="admission_form">
        <form action="data_check.php" method="POST">
            <div class="adm_int">
            <label class="label">Name</label>
            <input class="input" type="text" name="name">
            </div>
            <div class="adm_int">
            <label class="label">Email</label>
            <input class="input" type="email" name="email">
            </div>
            <div class="adm_int">
            <label class="label">Phone</label>
            <input class="input" type="number" name="phone">
            </div>
            <div class="adm_int">
            <label class="label">Message</label>
            <textarea class="input_txt" name="message"></textarea>
            </div>
            
            <div class="adm_int">
                <input class="btn btn-primary" id="submit" type="submit" value="apply"  name="apply">
            </div>
        </form>

    </div>
    <footer>
        <h3 class="footer_text">All @copyright reserved by web technology</h3>
    </footer>
    
</body>
</html>