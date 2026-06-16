<?php include_once('config.php'); ?>
<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <title>Rezervo Dhomën</title>
    <style>
        body { font-family: Arial;  background: #f5f5f5; }
        .form-box { background: white; max-width: 500px; margin: auto; padding: 40px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        h2 { color: #1f2937; margin-bottom: 20px; }
        label { display: block; margin-top: 15px; font-weight: bold; }
        input, select { width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ccc; border-radius: 5px; }
        .btn-submit { margin-top: 25px; width: 100%; padding: 12px; background: #fbbf24; border: none; border-radius: 5px; font-size: 16px; font-weight: bold; cursor: pointer; }
        .btn-submit:hover { background: #f59e0b; }
        .mesazh { padding: 15px; border-radius: 8px; margin-bottom: 20px; }
        .sukses { background: #d4edda; color: #155724; }
        .gabim { background: #f8d7da; color: #721c24; }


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
/*footer*/
.footer {
    background-color: #1f2937;
    color: white;
    text-align: center;
    padding: 30px 20px;
    width: 100%;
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

<div class="form-box">
    <h2>Rezervo Dhomën</h2>

    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $emri      = htmlspecialchars($_POST['emri']);
        $email     = htmlspecialchars($_POST['email']);
        $telefoni  = htmlspecialchars($_POST['telefoni']);
        $dhoma_id  = intval($_POST['dhoma_id']);
        $data_hyr  = $_POST['data_hyrjes'];
        $data_dal  = $_POST['data_daljes'];

        if ($data_dal <= $data_hyr) {
            echo '<div class="mesazh gabim">Data e daljes duhet të jetë pas datës së hyrjes!</div>';
        } else {
         
            $check = $conn->prepare("SELECT * FROM rezervimet 
                WHERE dhoma_id = ? AND NOT (data_daljes <= ? OR data_hyrjes >= ?)");
            $check->execute([$dhoma_id, $data_hyr, $data_dal]);

            if ($check->rowCount() > 0) {
                echo '<div class="mesazh gabim">Dhoma është e zënë në datat e zgjedhura. Zgjidhni data tjera!</div>';
            } else {
                $stmt = $conn->prepare("INSERT INTO rezervimet 
                    (emri_mbiemri, email, telefoni, dhoma_id, data_hyrjes, data_daljes) 
                    VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->execute([$emri, $email, $telefoni, $dhoma_id, $data_hyr, $data_dal]);
                echo '<div class="mesazh sukses">✅ Rezervimi u krye me sukses! Do t\'ju kontaktojmë së shpejti.</div>';
            }
        }
    }

    // Nxirr dhomat nga DB
    $dhomat = $conn->query("SELECT * FROM dhomat WHERE statusi = 'e lire'")->fetchAll(PDO::FETCH_ASSOC);
    ?>

    <form method="POST">
        <label>Emri dhe Mbiemri</label>
        <input type="text" name="emri" required placeholder="p.sh. Artan Gashi">

        <label>Email</label>
        <input type="email" name="email" required placeholder="email@shembull.com">

        <label>Telefoni</label>
        <input type="text" name="telefoni" required placeholder="+383 44 000 000">

        <label>Zgjidh Dhomën</label>
        <select name="dhoma_id" required>
            <option value="">-- Zgjidh --</option>
            <?php foreach ($dhomat as $d): ?>
                <option value="<?= $d['id'] ?>">
                    <?= $d['emri'] ?> — €<?= $d['cmimi'] ?>/natë
                </option>
            <?php endforeach; ?>
        </select>

        <label>Data e Hyrjes</label>
        <input type="date" name="data_hyrjes" required min="<?= date('Y-m-d') ?>">

        <label>Data e Daljes</label>
        <input type="date" name="data_daljes" required min="<?= date('Y-m-d') ?>">

        <button type="submit" class="btn-submit">Rezervo Tani</button>
    </form>
</div>


<footer class="footer" style="margin:0;>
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