<?php 

    include_once('config.php');

?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family: Arial, sans-serif;
}

body{
    padding-top:130px; 
}

.navbar{
    background:#1f2937;
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:15px 50px;

    position:fixed;
    top:0;
    left:0;
    width:100%;
    z-index:1000;
    box-shadow:0 2px 10px rgba(0,0,0,0.2);
}
.logo{
    color:white;
    font-size:28px;
    font-weight:bold;
}

.nav-links{
    list-style:none;
    display:flex;
    gap:30px;
}

.nav-links a{
    text-decoration:none;
    color:white;
    font-size:16px;
    transition:0.3s;
}

.nav-links a:hover{
    color:#fbbf24;
}

.btn-book{
    background:#fbbf24;
    color:#1f2937;
    padding:10px 20px;
    border-radius:5px;
    text-decoration:none;
    font-weight:bold;
}

.btn-book:hover{
    background:#f59e0b;
}

#hotel-name{
    color:#bbbd51;
    font-size:24px;
    font-weight:bold;
    padding-right:100px;
}
/*Hero Section*/
.hero{
    position: relative;
    width: 100%;
    height: 100vh;
    overflow: hidden;
}

.hero img{
    width: 100%;
    height: 100%;
    object-fit: cover;

    opacity: 0;
    animation: fadeIn 2s ease-in-out forwards;
}


.hero::before{
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.55);
    z-index: 1;
}



.hero-text{
    font-family: "Times New Roman", serif;
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);

    text-align: center;
    color: white;

    opacity: 0;
    animation: fadeInUp 2s ease-in-out 0.5s forwards;
     z-index: 2;
}

.hero-text h1{
    font-family: "Times New Roman", serif;
    font-size: 75px;
    margin-bottom: 10px;
    text-shadow: 2px 2px 10px rgba(0,0,0,0.7);
    color:#bbbd51;
}

.hero-text p{
    font-family: "Times New Roman", serif;
    font-size: 50px;
    text-shadow: 2px 2px 10px rgba(0,0,0,0.7);
}

#Rreth-nesh{
    font-size: 24px;
    margin-top: 20px;
    text-shadow: 1px 1px 5px rgba(0,0,0,0.5);
}

@keyframes fadeIn{
    from{
        opacity: 0;
    }
    to{
        opacity: 1;
    }
}

@keyframes fadeInUp{
    from{
        opacity: 0;
        transform: translate(-50%, -40%);
    }
    to{
        opacity: 1;
        transform: translate(-50%, -50%);
    }
}

/*dhomat*/
.container{
    display: flex;
    justify-content: center;
    gap: 30px;
    padding: 80px 50px;
    background color: #f5f5f5;

}

.hotel-box{
    background: white;
    width: 320px;
    padding: 30px;
    border-radius: 12px;
    text-align: center;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    transition: 0.3s;
    background: #4f88eb;
}
.hotel-box:hover{
    transform: translateY(-10px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    background: #fbbf24;
}
.hotel-box h3{
    margin-bottom:10px;
}

.hotel-box h4{
    color:#28a745;
    margin:15px 0;
}

.btn{
    display:inline-block;
    padding:10px 20px;
    background:#007bff;
    color:white;
    text-decoration:none;
    border-radius:5px;
}

.btn:hover{
    background:#0056b3;
}

/*Footer*/
.footer {
    background-color: #1f2937;
    color: white;
    text-align: center;
    padding: 30px 20px;
}

.footer h3 {
    margin-bottom: 10px;
    font-size: 24px;
}

.footer p {
    margin: 5px 0;
}

.social-links a {
    color: #fbbf24;
    text-decoration: none;
    margin: 0 8px;
}

.social-links a:hover {
    text-decoration: underline;
}

.copyright {
    margin-top: 15px;
    font-size: 14px;
    color: #d1d5db;
}

</style>
</head>

<body>
    <nav class="navbar">
     <div>   <img src="Photo/Hp.png" alt="Hotel Logo" class="logo" height="100px" width="100px"> 
    <p id="hotel-name">Hotel Peja</p></div>   
  
    <ul class="nav-links">
        <li><a href="home.php">Ballina</a></li>
        <li><a href="Dhomat.php">Dhomat</a></li>
        <li><a href="Restaurant.php">Restaurant</a></li>
        <li><a href="Spa.php">Spa</a></li>
        <li><a href="Rrethnesh.php">Rreth Nesh</a></li>
        <li><a href="Kontakti.php">Kontakti</a></li>
    </ul>

    <a href="rezervo.php" class="btn-book">Rezervo Tani</a>
</nav>

<div class="hero"> 
    <img src="Photo/Hotel.jpg" alt="Hotel Image" style="width:100%; height:1000px;">
     <div class="hero-text">
        <h1>Welcome to Hotel Peja</h1>
        <p>Luxury, Comfort & Hospitality</p>
        <p id = "Rreth-nesh">Mirë se vini në Hotel Peja, vendi ku komoditeti,
         mikpritja dhe cilësia bashkohen për t’ju ofruar një përvojë të paharrueshme.
        I vendosur në zemër të Pejës, hoteli ynë ofron ambiente moderne,
        shërbim profesional dhe një atmosferë të ngrohtë për udhëtarët e biznesit dhe turistët.
         Qëllimi ynë është të sigurojmë rehati dhe kënaqësi për çdo mysafir, duke e bërë qëndrimin tuaj sa më të këndshëm dhe relaksues.</p>
    </div>
</div>

<div class="container">

    <div class="hotel-box">
        <h3>Dhoma 1</h3>
        <img src="Photo/Room.jpg" alt="Room Image" style="width:100%; height:200px; border-radius:8px;">
        <p>Komoditet dhe mikpritje në zemër të qytetit.</p>
        <h4>€45 / Natë</h4>
        <a href="rezervo.php" class="btn">Learn More</a>
    </div>

    <div class="hotel-box">
        <h3>Dhoma 2</h3>
        <img src="Photo/Room1.jpg" alt="Room Image" style="width:100%; height:200px; border-radius:8px;">
        <p>Shërbim premium dhe pamje mahnitëse.</p>
        <h4>€70 / Natë</h4>
        <a href="rezervo.php" class="btn">Learn More</a>
    </div>

    <div class="hotel-box">
        <h3>Dhoma 3</h3>
        <img src="Photo/Room2.jpg" alt="Room Image" style="width:100%; height:200px; border-radius:8px;">
        <p>Qetësi dhe rehati për pushimet tuaja.</p>
        <h4>€55 / Natë</h4>
        <a href="rezervo.php" class="btn">Learn More</a>
    </div>

    <div class="hotel-box">
        <h3>Dhoma 4</h3>
        <img src="Photo/Room3.jpg" alt="Room Image" style="width:100%; height:200px; border-radius:8px;">
        <p>Elegancë dhe luks për çdo mysafir.</p>
        <h4>€80 / Natë</h4>
        <a href="rezervo.php" class="btn">Learn More</a>
    </div>

    <div class="hotel-box">
        <h3>Dhoma 5</h3>
        <img src="Photo/Room4.jpg" alt="Room Image" style="width:100%; height:200px; border-radius:8px;">
        <p>Vendndodhje perfekte për udhëtime biznesi.</p>
        <h4>€60 / Natë</h4>
        <a href="rezervo.php" class="btn">Learn More</a>
    </div>

    <div class="hotel-box">
        <h3>Dhoma 6</h3>
        <img src="Photo/Room5.jpg" alt="Room Image" style="width:100%; height:200px; border-radius:8px;">
        <p>Pamje të bukura dhe ambient relaksues.</p>
        <h4>€90 / Natë</h4>
        <a href="rezervo.php" class="btn">Learn More</a>
    </div>

</div>

<footer class="footer">
    <div class="container">
        <div class="footer-content">
            <h3>Hotel Peja</h3>
            <p>Komoditet, mikpritje dhe shërbim cilësor në zemër të Pejës.</p>

            <div class="contact-info">
                <p>📍 Pejë, Kosovë</p>
                <p>📞 +383 XX XXX XXX</p>
                <p>✉️ hotelpeja@gmail.com</p>
            </div>

            <div class="social-links">
                <a href="#">Facebook</a> |
                <a href="#">Instagram</a> |
                <a href="#">TikTok</a>
            </div>

            <p class="copyright">
                &copy; 2026 Hotel Peja. Të gjitha të drejtat e rezervuara.
            </p>
        </div>
    </div>
</footer>
 

<?php include 'footer.php';?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>