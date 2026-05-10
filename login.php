<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login form </title>
<link rel="stylesheet" href="style.css">
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous"></script>
</head>
<body background="school.png" class="body_deg">
   <center>
    <div class="form_deg">
        <center class="title_deg">Login Form
            <h4><?php
            error_reporting(0);
            session_start();
            session_destroy();
echo $_SESSION['loginMessage'];

            ?>
        </h4>
        </center>
        <form action="login_check.php" method="POST" class="login_form">
<div>
    <label class="label_deg">Username</label>
    <input type="text" name="username">
</div>
<div>
    <label class="label_deg">Password</label>
    <input type="Password" name="password">
</div>
<div>
    <input class="btn btn-primary" type="submit" name="submit" value="Login">
</div>
        </form>
    </div>
   </center>
</body>
</html>