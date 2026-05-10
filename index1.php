<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Facebook page</title>
</head>
<style>
    *{
        margin: 0;
        padding: 0;
    }
    .main-container{
        background-color: gray;
        
        width: 100%;
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
    }
     .Sign{
        background-color: White;
        
        width: 350px;
        height: 350px;
        padding: 20px;
        border-radius: 4px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 1);
        }
        .Up{
            text-align: left;
            font-family: Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;
        }
        .par{
            text-align: left;
            font-family: Arial, Helvetica, sans-serif;
            margin-bottom: 10px;
        }
        .input-box{
            display: flex;
            gap: 5px;
             width: auto;
            font-family: 'Courier New', Courier, monospace;
        }
        #email{
            width: 100%;
            margin-top: 10px;
            font-family: 'Courier New', Courier, monospace;
        }
        #Remail{
            width: 100%;
            margin-top: 10px;
        }
        #Npass{
            width: 100%;
            margin-top: 10px;
        }
        .birthday{
            margin-top: 10px;
        }
        .birthday label{
            font-size: 18px;
            margin-bottom: 5px;
            display: block;
        }
        .birthday select{
            width:32%;
            height: 32px;
            padding: 4px;
            margin-top: 4px;
        }
        .gender{
            margin-top: 10px;
            
        }
        label{
            margin-right: 20px;
            margin-left: 20px;
            cursor: pointer;

        }
        label input{
            margin-right: 5px;
        }
        #paragraph{
            margin-top: 10px;
            font-size: small;
            font-family: Arial, Helvetica, sans-serif;
        }
        button{
            width: 40%;
            height: 10%;
            margin-top: 8px;
            background-color: green;
            cursor: pointer;
            border: none;
            border-radius: 3px;
            font-size: large;
            font-family: Arial, Helvetica, sans-serif;
        }
        button:hover{
            background-color: red;
        }


        
</style>
<body>
    <form action="USE.php" method="POST">
    <div class="main-container">
        <div class="Sign">
            <h1 class="Up">Sign Up</h1>
            <p class="par">It's free and always will be.</p>
            <div class="input-box">
            <input type="text" placeholder="First name" name="fname">
            <input type="text" placeholder="Last name" name="lname"></div>
            <input type="email" placeholder="Your Email" id="email" name="email">
            <input type="email" placeholder="Re-enter Email" id="Remail" name="remail">
            <input type="password" placeholder="New password" id="Npass" name="pass">
            <div class="birthday">
            <label >Birthday:</label>
            <select name="Month">
                <option>Month</option>
                <option>Jan</option>
                <option>Feb</option>
                <option>March</option>
                <option>April</option>
                <option>May</option>
                
            </select>
            <select name="Day">
                <option>Month</option>
                <option>1</option>
                <option>2</option>
                <option>3</option>
                <option>4</option>
                <option>5</option>
                <option>6</option>
                <option>7</option>
                <option>8</option>
            </select>
            <select name="Year">
                <option>Year</option>
                <option>2026</option>
                <option>2025</option>
                <option>2024</option>
                <option>2023</option>
                <option>2022</option>
                <option>2021</option>
                <option>2020</option>
            </select></div> 
            <div class="gender">
                <div class="gender-option">
            <label><input type="radio" name="gender" value="Female">Female</label>
<label><input type="radio" name="gender" value="Male">Male</label>
            <p id="paragraph">By clicking Signup,you agree to our Terms and that you<br> have read our Data Use Policy,including our Cookie Use. </p>
            <button type="submit" name="sb">Sign Up</button>
        </div>
    </div>

 </form>   
</body>
</html>