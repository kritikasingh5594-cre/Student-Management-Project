<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login page</title>
</head>
<style>
    *{
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: Arial, sans-serif;
    }
    body{
        min-height: 100vh;
        display: flex;
         justify-content: center;
        align-items: center;
       background: linear-gradient(to bottom,#fceabb,#f8b500);

    }
    .login-container{
        background: #fff;
        width: 320px;
        padding: 30px 25px;
        border-radius: 12px;
        text-align: center;
        box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    
    }
    .login-container img{
        width: 120px;
        margin-bottom: 15px;
    }
    .login-container h2{
        margin-bottom: 20px;
        font-weight: bold;
    }
    .input-box{
        width: 100%;
        padding: 12px;
        margin-bottom: 15px;
        border-radius: 8px;
        border: none;
        background: #f0f0f0;
        outline: none;
        font-size: 14px;

    }
    .login-btn{
        width: 100%;
        padding: 12px;
        background: #f8e6b0;
        border: none;
        border-radius: 8px;
        font-weight: bold;
        cursor: pointer;
        font-size: 15px;

    }
    .login-btn:hover{
        background: white;
    }
    .forget{
        margin-top: 15px;
        font-size: 13px;
    }
    .forget a{
        text-decoration: none;
        color:#d4a017;
    }
       .line{
        margin-top: 20px;
        height: 1px;
        background: #999;
       }
</style>
<body>
    <form action="USE1.php" method="POST">
    <div class="login-container">
        <img src="graduation_1-cap-vector-608055-4250879901-removebg-preview.png" alt="Graduation">
        <h2>Student Login</h2>
        <input type="email" class="input-box" name="email" placeholder="Edu Email ID">
        <input type="password" class="input-box" name="pass"  placeholder="password">
        <button class="login-btn">Log In</button>
        <div class="forget">
            <a href="#">Forget password</a>

        </div>
        <div class="line">

        </div>

    </div>
  </form>  
</body>
</html>