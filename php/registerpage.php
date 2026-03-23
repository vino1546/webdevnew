<?php
include "connection1.php";

if(isset($_POST['register'])){
    $username = $_POST['username'];
    $email = $_POST['email'];
    $userpassword = $_POST['password'];

    $sql ="INSERT INTO users (username, email, password) 
           VALUES ('$username','$email','$userpassword')";

    if(mysqli_query($db,$sql)){
        header("Location: login_page.php");
        exit();
    } else {
        echo "Failed to register";
    }
}
?>
?>
<!DOCTYPE html>
<html lang="en">
 <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
 <link  rel="icon" type="image/x-icon" href="ppp.jpeg">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="media.css" rel="stylesheet">
    <title>Register Page</title>
    
</head>
<body>
    <h1 class="welcome">WELCOME TO SEAFOOD</h1>
<div class="box">
    <h1>register page</h1>
    <form method="POST">
        <label>Email</label>
        <input type="email" name = "email" placeholder="your@gmail.com">

        <label>username</label>
        <input type="text" name = "username" placeholder="your name">

        <label> pasword</label>
        <input type="password" name ="password" placeholder="your password">

        <button class="btn" type="submit" name="register"><b>submit</b></button>

        <a href="login_page.php">have a acoount? please login</a>

    </form>
</div>

<style>

.ti{
    text-decoration:none;
    color:white;
}
.welcome{
    position: relative;
    bottom:300px;
    left:240px;
    color:white;
    font-size:50px;
    animation:slide 0.6s ease;
    font-family:'Poppins',sans-serif;
}
body{
    background:#f4f6f9;
    font-family:Arial;
    display:flex;
    justify-content:center;
    align-items:center;
    height:900px;
    background-image: url('Untitled design.png');
    background-size: cover;
    overflow:hidden;
}

.box{
    position: relative;
    right:260px;
    background:white;
    padding:30px;
    width:400px;
    border-radius:10px;
    box-shadow:0px 0px 10px rgba(0,0,0,0.1);
    animation:slide 0.6s ease;
    font-family:'Poppins',sans-serif;
}

h1{
    text-align:center;
    margin-bottom:20px;
}

label{
    display:block;
    margin-top:10px;
}

input{
    width:100%;
    padding:8px;
    margin-top:5px;
    border:1px solid #ccc;
    border-radius:5px;
}

.btn{
     width:100%;
    padding:10px;
    margin-top:10px;
    margin-left:10px;
    background:#3498db;
    color:white;
    border:none;
    border-radius:4px;
    cursor:pointer;
    font-size:16px;
   
}

.btn:hover{
    background:#2980b9;
}

a{
    display:block;
    text-align:center;
    margin-top:10px;
    text-decoration:none;
}

.error{
    color:red;
    text-align:center;
}

@keyframes slide{
    from{
        transform:translateY(-40px);
        opacity:0;
    }
    to{
        transform:translateY(0);
        opacity:1;
    }
}

.welcome{
    position: relative;
    bottom:300px;
    left:240px;
    color:white;
    font-size:50px;
    animation:slide 0.6s ease;
    font-family:'Poppins',sans-serif;
}
</style>
</body>
</html>