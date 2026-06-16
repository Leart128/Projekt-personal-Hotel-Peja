<?php 

    include_once('config.php');
    
?>
<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dhomat</title>
    <style>
.container{
    display:flex;
    flex-wrap:wrap;
    gap:20px;
    justify-content:center;
}

.hotel-box{
    width:300px;
    padding:20px;
    background:#fff;
    border-radius:10px;
    box-shadow:0 2px 10px rgba(0,0,0,0.1);
    text-align:center;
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
    </style>
</head>
<body>

<div class="container">

    <div class="hotel-box">
        <h3>Dhoma 1</h3>
        <p>Komoditet dhe mikpritje në zemër të qytetit.</p>
        <h4>€45 / Natë</h4>
        <a href="#" class="btn">Learn More</a>
    </div>

    <div class="hotel-box">
        <h3>Dhoma 2</h3>
        <p>Shërbim premium dhe pamje mahnitëse.</p>
        <h4>€70 / Natë</h4>
        <a href="#" class="btn">Learn More</a>
    </div>

    <div class="hotel-box">
        <h3>Dhoma 3</h3>
        <p>Qetësi dhe rehati për pushimet tuaja.</p>
        <h4>€55 / Natë</h4>
        <a href="#" class="btn">Learn More</a>
    </div>

    <div class="hotel-box">
        <h3>Dhoma 4</h3>
        <p>Elegancë dhe luks për çdo mysafir.</p>
        <h4>€80 / Natë</h4>
        <a href="#" class="btn">Learn More</a>
    </div>

    <div class="hotel-box">
        <h3>Dhoma 5</h3>
        <p>Vendndodhje perfekte për udhëtime biznesi.</p>
        <h4>€60 / Natë</h4>
        <a href="#" class="btn">Learn More</a>
    </div>

    <div class="hotel-box">
        <h3>Dhoma 6</h3>
        <p>Pamje të bukura dhe ambient relaksues.</p>
        <h4>€90 / Natë</h4>
        <a href="#" class="btn">Learn More</a>
    </div>

</div>
</body>
</html>