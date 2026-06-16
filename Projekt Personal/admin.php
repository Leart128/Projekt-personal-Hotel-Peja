<?php
session_start();

if (isset($_POST['password'])) {
    if ($_POST['password'] === 'hotel2026') {
        $_SESSION['admin'] = true;
    } else {
        $gabim = true;
    }
}

if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: admin.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <title>Admin — Hotel Peja</title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; font-family:Arial,sans-serif; }
        body { background:#f3f4f6; }

        /* LOGIN */
        .login-wrap { display:flex; justify-content:center; align-items:center; height:100vh; }
        .login-box { background:white; padding:50px 40px; border-radius:12px; box-shadow:0 4px 20px rgba(0,0,0,0.1); width:360px; text-align:center; }
        .login-box h2 { font-size:24px; color:#1f2937; margin-bottom:5px; }
        .login-box p { color:#9ca3af; margin-bottom:30px; font-size:14px; }
        .login-box input { width:100%; padding:12px; border:1px solid #ddd; border-radius:8px; font-size:15px; margin-bottom:15px; }
        .login-box button { width:100%; padding:12px; background:#1f2937; color:white; border:none; border-radius:8px; font-size:15px; cursor:pointer; }
        .gabim-msg { background:#fee2e2; color:#dc2626; padding:10px; border-radius:6px; margin-bottom:15px; font-size:14px; }

        /* PANEL */
        .header { background:#1f2937; color:white; padding:18px 30px; display:flex; justify-content:space-between; align-items:center; }
        .header h1 { font-size:20px; }
        .logout { background:#dc2626; color:white; padding:8px 16px; border-radius:6px; text-decoration:none; font-size:14px; }

        .content { padding:30px; }

        /* STATS */
        .stats { display:flex; gap:20px; margin-bottom:30px; flex-wrap:wrap; }
        .stat { background:white; padding:25px; border-radius:10px; flex:1; min-width:150px; text-align:center; box-shadow:0 2px 8px rgba(0,0,0,0.06); }
        .stat .num { font-size:36px; font-weight:bold; color:#1f2937; }
        .stat .lbl { color:#9ca3af; font-size:13px; margin-top:5px; }

        /* TABLE */
        table { width:100%; border-collapse:collapse; background:white; border-radius:10px; overflow:hidden; box-shadow:0 2px 8px rgba(0,0,0,0.06); }
        thead { background:#1f2937; color:white; }
        th { padding:14px 16px; text-align:left; font-size:13px; }
        td { padding:13px 16px; font-size:14px; color:#374151; border-bottom:1px solid #f3f4f6; }
        tr:last-child td { border-bottom:none; }
        tr:hover td { background:#f9fafb; }

        .badge { padding:4px 12px; border-radius:20px; font-size:12px; font-weight:bold; }
        .aktive { background:#fef3c7; color:#d97706; }
        .ardhshme { background:#dcfce7; color:#16a34a; }
        .kaluar { background:#f3f4f6; color:#6b7280; }

        .empty { text-align:center; padding:50px; color:#9ca3af; }
    </style>
</head>
<body>

<?php if (!isset($_SESSION['admin'])): ?>

<div class="login-wrap">
    <div class="login-box">
       
        <h2>Hotel Peja</h2>
        <p>Admin Panel</p>
        <?php if (isset($gabim)): ?>
            <div class="gabim-msg">⚠️ Password i gabuar!</div>
        <?php endif; ?>
        <form method="POST">
            <input type="password" name="password" placeholder="Password..." autofocus required>
            <button type="submit">Hyr</button>
        </form>
    </div>
</div>

<?php else: ?>

<?php
include_once('config.php');

$total     = $conn->query("SELECT COUNT(*) FROM rezervimet")->fetchColumn();
$sot       = $conn->query("SELECT COUNT(*) FROM rezervimet WHERE data_hyrjes <= CURDATE() AND data_daljes >= CURDATE()")->fetchColumn();
$ardhshme  = $conn->query("SELECT COUNT(*) FROM rezervimet WHERE data_hyrjes > CURDATE()")->fetchColumn();
$te_ardhura = $conn->query("SELECT COALESCE(SUM(d.cmimi * DATEDIFF(r.data_daljes, r.data_hyrjes)),0) FROM rezervimet r JOIN dhomat d ON r.dhoma_id = d.id")->fetchColumn();

$rezervimet = $conn->query("
    SELECT r.*, d.emri as dhoma, d.cmimi,
           DATEDIFF(r.data_daljes, r.data_hyrjes) as netet,
           (d.cmimi * DATEDIFF(r.data_daljes, r.data_hyrjes)) as totali
    FROM rezervimet r
    JOIN dhomat d ON r.dhoma_id = d.id
    ORDER BY r.krijuar_me DESC
")->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="header">
    <h1> Hotel Peja — Rezervimet</h1>


    <a href="admin.php?logout=1" class="logout">Dil</a>
</div>

<div class="content">

    <div class="stats">
        <div class="stat">
            <div class="num"><?= $total ?></div>
            <div class="lbl">Gjithsej</div>
        </div>
     
        <div class="stat">
            <div class="num" style="color:#16a34a"><?= $ardhshme ?></div>
            <div class="lbl">Të Ardhshme</div>
        </div>
        <div class="stat">
            <div class="num" style="color:#2563eb">€<?= number_format($te_ardhura, 0) ?></div>
            <div class="lbl">Të Ardhura</div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Emri</th>
                <th>Email</th>
                <th>Telefoni</th>
                <th>Dhoma</th>
                <th>Hyrja</th>
                <th>Dalja</th>
                <th>Netët</th>
                <th>Totali</th>
                <th>Statusi</th>
            </tr>
        </thead>
        <tbody>
        <?php if (empty($rezervimet)): ?>
            <tr><td colspan="10" class="empty">Nuk ka rezervime ende.</td></tr>
        <?php else: ?>
            <?php foreach ($rezervimet as $r):
                $sot_date = date('Y-m-d');
                if ($r['data_hyrjes'] <= $sot_date && $r['data_daljes'] >= $sot_date)
                    $badge = '<span class="badge aktive">🟡 Sot</span>';
                elseif ($r['data_hyrjes'] > $sot_date)
                    $badge = '<span class="badge ardhshme">🟢 E Ardhshme</span>';
                else
                    $badge = '<span class="badge kaluar">⚫ E Kaluar</span>';
            ?>
            <tr>
                <td><?= $r['id'] ?></td>
                <td><strong><?= htmlspecialchars($r['emri_mbiemri']) ?></strong></td>
                <td><?= htmlspecialchars($r['email']) ?></td>
                <td><?= htmlspecialchars($r['telefoni']) ?></td>
                <td><?= htmlspecialchars($r['dhoma']) ?></td>
                <td><?= date('d.m.Y', strtotime($r['data_hyrjes'])) ?></td>
                <td><?= date('d.m.Y', strtotime($r['data_daljes'])) ?></td>
                <td><?= $r['netet'] ?> natë</td>
                <td><strong>€<?= number_format($r['totali'], 2) ?></strong></td>
                <td><?= $badge ?></td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>

</div>

<?php endif; ?>
</body>
</html>