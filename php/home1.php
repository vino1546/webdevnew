<?php
session_start();
include "connection1.php";
if(!isset($_SESSION["username"])){
    header("Location:login_page.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
    <link class="icon" rel="icon" type="image/x-icon" href="ppp.jpeg">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>main menu</title>
</head>
<body>
    <nav>
        <h2>Seafood House</h2>
        <ul>
            <li><a href="#home">Home</a></li>
            <li><a href="#card">Seafood</a></li>
            <li><a href="#con">Contact</a></li>
            <li><a href="profile.php">Profile</a></li>
        </ul>
    </nav>

    <h1 id="home" class="menu">our menu</h1>
<div class="menu-con">

 <div class="card">
    <img src="lobster.jpg" alt="lobster">
    <p class="font">Lobster</p>
    <p class="price">Rp5.000.000</p>
 </div>

 <div class="card">
    <img src="kerang.jpeg" alt="kerang">
    <p class=font>kerang</p>
    <p class="price">Rp60.000</p>
 </div>

 <div class="card">
    <img src="cumi.jpeg" alt="cumi-cumi">
    <p class="font">cumi-cumi</p>
    <p class="price">Rp100.000</p>
 </div>
</div>

<div class="menu-con">
   <div class="card" >
    <img src="kepiting.jpg" alt="kepiting">
    <p class="font">kepiting</p>
    <p class="price">Rp350.000</p>
   </div>

   <div class="card" >
     <img src="udang.jpg" alt="udang">
    <p class="font">udang</p>
     <p class="price">Rp85.000</p>
   </div>

   <div class="card" >
    <img src="asam.jpg" alt="gurame asam manis">
    <p class="font">gurame asam manis</p>
    <p class="price">Rp75.000</p>
   </div>
</div>
</div>

<div class="menu-con">

   <div class="card">
    <img src="" alt="salmon">
    <p class="font">salmon</p>
    <p class="price">Rp150.000</p>
   </div>


   <div class="card">
   <img src="" alt="fish and chip">
    <p class="font">fish and chip</p>
   <p class="price">65.000</p>
   </div>

   <div class="card">
   <img src="" alt="nasi">
    <p class="font">nasi</p>
    <p class="price">Rp5.000</p>
   </div>
</div>
<?php
     if(isset($_SESSION["username"])){
                echo "<h1 class='welcome'> <b>welcome,</b>" .$_SESSION["username"]. "</h1>";
            }
    ?>
 <style>

.font{
   font-weight:bold;
   font-family: 'Poppins', sans-serif;
}
.welcome{
    position: relative;
    bottom:205%;
    text-align: center;
    font-size: 150px;
    color: white;
    font-family: 'Poppins', sans-serif;
    font-weight: bold;
    
}

.menu-con{
    display:flex;
    justify-content:center;
    gap:40px;
    margin-top:50px;
    flex-wrap:wrap;
   
}
.card{
    width:450px;
    background:white;
    border-radius:20px;
    padding:10px;
    margin:40px;
    text-align:center;
    box-shadow:0px 5px 15px rgba(0,0,0,0.3);
    position: relative;
    top:900px;
    

}

.card img{
    width:100%;
    height:300px;
    border-radius:20px;
}

.price{
    margin-top:10px;
    font-size:20px;
    font-weight:bold;
}

.menu{
    text-align:center;
    margin-top:80px;
    position:relative;
    top:877px;
    z-index:100;
    font-size:60px;
    color:black;
}
    
*{
    margin:0;
    padding:0;
    font-family:'Poppins', sans-serif;
    box-sizing:border-box;
    animation:slide 0.6s ease;
  
}

body{
    margin:0;
    padding:0;
    background-image: url('Untitled design.png');
    background-position: center;
    background-repeat: no-repeat;
    background-color:#f4f4f4;
    background-size: cover;
    height:690px;

}


nav{
    display:flex;
    justify-content:space-between;
    align-items:center;
    background:rgba(0, 0, 0, 0.8);
    color:white;
    padding: 15px 40px;
    position:sticky;
    top:0;
    animation:slide 0.6s ease;
}

nav ul{
    list-style:none;
    display:flex;
}

nav ul li{
    margin-right:20px;
}

nav ul li a{
    text-decoration:none;
    color:white;
}

nav ul li a:hover{  
    color:lightblue;
}

@keyframes slide {
    from{
        transform:translateY(-20px);
        opacity:0;
    }
    to{
        transform:translateY(0);
        opacity:1;
    }
}
@keyframes slide up {
    
  from{
        transform: translateY(40px);
        opacity: 0;
    }
    to{
        transform: translateY(0);
        opacity: 1;
    }
}
</style>
</body>
</html>