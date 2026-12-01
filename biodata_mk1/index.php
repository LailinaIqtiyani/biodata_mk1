<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <title>Borang Biodata Pelajar</title>
</head>
<body>
    <h2>Borang Biodata Pelajar</h2>
    <form action="proses.php" method="POST">
        <label>Nama Penuh:</label><br>
        <input type="text" name="nama" required><br><br>

        <label>No. Matrik:</label><br>
        <input type="text" name="matrik" required><br><br>

        <label>Program:</label><br>
        <input type="text" name="program" required><br><br>

        <label>No. Telefon:</label><br>
        <input type="text" name="telefon" required><br><br>

        <button type="submit">Hantar</button>
    </form>
</body>
</html>