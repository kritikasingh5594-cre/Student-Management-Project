<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form 1</title>
</head>
<body>
    <h2>contact us<h2>
        <form action="process.php"method="POST">
            <label for="name">Name:</lable><br>
            <input type="text"id="name" name="name" required><br>
            <lable for="email">Email:</lable><br>
            <input type="email" id="email" name="email" required><br>
            <label for="message">Message:</label><br>
        <textarea id="message" name="message" row="5" cols="30" reqired><textarea><br><br>
        <input type="submit" value="Submit">
</form>



    
</body>
</html>