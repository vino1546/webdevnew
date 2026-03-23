<?php
session_start();
include "connection1.php";

$message ="";

if(isset($_POST['login'])){

    $username = trim($_POST['username']);
    $userpassword = trim($_POST['password']);

    $sql = "SELECT * FROM users WHERE username='$username' AND password='$userpassword'";

    $result = mysqli_query($db, $sql);

    if(mysqli_num_rows($result) == 1){

        $_SESSION['username'] = $username;

        header("Location: home1.php"); 
        exit();
    } else {
        $message = "Invalid username or password";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">\
<link rel="icon" type="image/jpeg" href="ppp.jpeg">
<meta charset="UTF-8">
<link href="media.css" rel="stylesheet">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>login</title>

<style>
    
body{
    background:#f4f6f9;
    font-family:Arial;
    display:flex;
    justify-content:center;
    align-items:center;
    height:900px;
    background-image: url('Untitled design.png');
    background-size: cover;
    overflow: hidden;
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
    margin-top:15px;
    margin-left:10px;
    background:#3498db;
    color:white;
    border:none;
    border-radius:4px;
    cursor:pointer;
   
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
.ti{
    text-decoration:none;
    color:white;
    margin-top:1px;
    padding:3px;
    font-size:14px;
}
</style>

<body>
<h1 class="welcome">WELCOME TO SEAFOOD</h1>

<div class="box">
<h1>Login</h1>
<p class="error"><?php echo $message; ?></p>
<form method="POST">
<label>username</label>
<input type="username" name="username" placeholder="username"  >
<label>Password</label>
<input type="password" name="password" placeholder="your password">

<button type="submit" name="login" class="btn">
    <b>LOGIN</b>
</button>

<a href="registerpage.php">don't have account? please register</a>
</div>



</body>
</html>
