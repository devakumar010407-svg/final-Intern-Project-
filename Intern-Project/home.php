<?php include "navbar.php"; ?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="styles/style.css">
    <title>Intern Shop - Home</title>
</head>
<body>

<a href="index.php" class="sign">Login</a>
<div class="navbar">Intern Shop</div>

<div class="card" style="background-color :lightblue; font-family :'Poppins', sans-serif;box-shadow: 0px 10px 25px rgba(0, 0, 0, 0.3);border-radius : 20px;padding-top :10px;padding-bottom:20px; margin-top :2%;margin-left :2%;margin-right:2%;font-family: Arial, Helvetica, sans-serif;">
<div style=" background-color :#FFFFFF;color:black;border-radius :20px;box-shadow: 0px 10px 25px rgba(0, 0, 0, 0.3);padding :20px;">
<h2  >About Dream Yours</h2>
    <p>
        Dream Yours Infotech Consulting & Services is a technology-driven company
        focused on delivering innovative digital solutions to empower businesses.
        We provide end-to-end IT services under one platform.
    </p>
</div>
<br>
<hr>
<div  style="background-color :#FFFFFF ;color:black;border-radius :20px;box-shadow: 0px 10px 25px rgba(0, 0, 0, 0.3);padding :20px;">
    <h2>Our Vision</h2>

    <ul>
        <li>Deliver innovative digital solutions</li>
        <li>Empower businesses through technology</li>
        <li>Seamless tech integration</li>
        <li>Adapt to modern digital trends</li>
        <li>Create global impact</li>
    </ul>
</div>
    <br>
    <hr>
 <div  style="background-color :#FFFFFF ;color:black;border-radius :20px;box-shadow: 0px 10px 25px rgba(0, 0, 0, 0.3);padding :20px; transition: transform 0.3s ease">
    <h2>Why Choose Us</h2>

    <div >
        <div>✔ One Platform, Multiple Solutions</div>
        <div>✔ Custom Tailored Services</div>
        <div>✔ Experienced Technical Team</div>
        <div>✔ Proven Success & Client Trust</div>
        <div>✔ Award-Winning Company</div>
    </div>
</div>
<br>
<hr>
<div class="dii"  style="background-color :#FFFFFF ;color:black;border-radius :20px;box-shadow: 0px 10px 25px rgba(0, 0, 0, 0.3);padding :20px;">
<?php
$clients = 10;
$projects = 15;
$experience = 3;
?>
<h2>Our Stats</h2>
<ul>
    <li>👥 <?php echo $clients; ?>+ Happy Clients</li>
    <li>🏆 <?php echo $projects; ?>+ Projects</li>
    <li>💼 <?php echo $experience; ?>+ Years Experience</li>
</ul>
</div>






</div>

</body>
</html>
