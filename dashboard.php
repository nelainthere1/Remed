<?php
session_start();
include 'koneksi.php';

if(!isset($_SESSION['user_id']))
    header("Location: login.php");

include 'navbar.php';

$q_all = mysqli_query($conn, "SELECT COUNT(*) as c FROM monitoring");
$q_aman = mysqli_query($conn, "SELECT COUNT(*) as c FROM monitoring WHERE status_banjir='Aman'");
$q_waspada = mysqli_query($conn, "SELECT COUNT(*) as c FROM monitoring WHERE status_banjir='Waspada'");
$q_bahaya = mysqli_query($conn, "SELECT COUNT(*) as c FROM monitoring WHERE status_banjir='Bahaya'");

$latest = mysqli_query($conn, "SELECT * FROM monitoring ORDER BY waktu_pengukuran DESC LIMIT 1");
?>

<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="assets/style.css">
</head>

<body>

<div class="container">

    <h2>Dashboard Monitoring</h2>

    <!-- CARD DASHBOARD -->
    <div class="dashboard-cards">

        <div class="card total">
            <h3>Total</h3>
            <p><?= mysqli_fetch_assoc($q_all)['c']; ?></p>
        </div>

        <div class="card aman">
            <h3>Aman</h3>
            <p><?= mysqli_fetch_assoc($q_aman)['c']; ?></p>
        </div>

        <div class="card waspada">
            <h3>Waspada</h3>
            <p><?= mysqli_fetch_assoc($q_waspada)['c']; ?></p>
        </div>

        <div class="card bahaya">
            <h3>Bahaya</h3>
            <p><?= mysqli_fetch_assoc($q_bahaya)['c']; ?></p>
        </div>

    </div>

    <!-- DATA TERBARU -->
    <h3>Data Monitoring Terbaru</h3>

    <?php if($row = mysqli_fetch_assoc($latest)): ?>

        <div class="latest-data">

            <p>
                <strong>Lokasi Sungai:</strong>
                <?= $row['lokasi_sungai']; ?>
            </p>

            <p>
                <strong>Tinggi Air:</strong>
                <?= $row['tinggi_air']; ?> cm
            </p>

            <p>
                <strong>Status:</strong>
                <?= $row['status_banjir']; ?>
            </p>

        </div>

    <?php else: ?>

        <p>Belum ada data monitoring.</p>

    <?php endif; ?>

</div>

<?php include 'footer.php'; ?>

</body>
</html>