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
    
/* SPA Section */

.spa-section{
    padding:100px 8%;
    background:white;
}

.spa-container{
    display:flex;
    align-items:center;
    justify-content:center;
    gap:60px;
    flex-wrap:wrap;
}

.spa-content{
    flex:1;
    min-width:350px;
}

.spa-content h2{
    font-size:45px;
    color:#bbbd51;
    margin-bottom:20px;
    font-family:"Times New Roman", serif;
}

.spa-content p{
    font-size:18px;
    line-height:1.8;
    color:#555;
    margin-bottom:30px;
}

.spa-features{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:20px;
    margin-bottom:30px;
}

.spa-box{
    background:#f8f9fa;
    padding:25px;
    border-radius:15px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
    transition:0.3s;
}

.spa-box:hover{
    transform:translateY(-8px);
}

.spa-box h3{
    margin-bottom:10px;
    color:#1f2937;
}

.spa-box p{
    font-size:15px;
    margin:0;
}

.spa-image{
    flex:1;
    min-width:350px;
}

.spa-image img{
    width:100%;
    border-radius:20px;
    box-shadow:0 10px 25px rgba(0,0,0,0.2);
}

.spa-btn{
    display:inline-block;
    padding:14px 30px;
    background:#bbbd51;
    color:white;
    text-decoration:none;
    border-radius:8px;
    font-weight:bold;
    transition:0.3s;
}

.spa-btn:hover{
    background:#9fa13f;
}
  
/*footer*/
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
        <li><a href="RrethNesh.php">Rreth Nesh</a></li>
        <li><a href="Kontakti.php">Kontakti</a></li>
    </ul>

    <a href="rezervo.php" class="btn-book">Rezervo Tani</a>
</nav>

<div class="hero"> 
    <img src="Photo/Spa.jpg" alt="Hotel Image" style="width:100%; height:1000px;">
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



<section class="spa-section">
    <div class="spa-container">

        <div class="spa-content">
            <h2>Spa & Wellness</h2>
            <p>
                Relaksohuni dhe rigjeni energjinë tuaj në qendrën Spa të Hotel Peja.
                Ne ofrojmë ambiente moderne dhe trajtime profesionale që ju ndihmojnë
                të largoni stresin dhe të shijoni momente të veçanta qetësie.
            </p>

            <div class="spa-features">
                <div class="spa-box">
                    <h3>🧖 Sauna</h3>
                    <p>Ambient relaksues për detoksifikim dhe mirëqenie.</p>
                </div>

                <div class="spa-box">
                    <h3>💆 Masazhe Profesionale</h3>
                    <p>Trajtime relaksuese nga stafi ynë i specializuar.</p>
                </div>

                <div class="spa-box">
                    <h3>🏊 Pishinë</h3>
                    <p>Shijoni qetësinë dhe freskinë në pishinën tonë luksoze.</p>
                </div>
            </div>

            <a href="rezervo.php" class="spa-btn">Rezervo Trajtimin</a>
        </div>

        <div class="spa-image">
            <img src="Photo/spa.jpg" alt="Spa Hotel Peja">
        </div>

    </div>
</section>

    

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
</body>
</html>