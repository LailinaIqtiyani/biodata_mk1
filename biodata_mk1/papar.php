<?php
session_start();
?>
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <title>Paparan Biodata Pelajar</title>
</head>
<body>
    <h2>Maklumat Biodata Pelajar</h2>

    <?php if (isset($_SESSION['nama'])): ?>
        <p><strong>Nama Penuh:</strong> <?php echo $_SESSION['nama']; ?></p>
        <p><strong>No. Matrik:</strong> <?php echo $_SESSION['matrik']; ?></p>
        <p><strong>Program:</strong> <?php echo $_SESSION['program']; ?></p>
        <p><strong>No. Telefon:</strong> <?php echo $_SESSION['telefon']; ?></p>
    <?php else: ?>
        <p>Tiada data dijumpai.</p>
    <?php endif; ?>

    <br>
    <a href="index.php">Isi Semula Borang</a>
</body>
</html>