<?php
// di atas utk mastiin session sudah dimulai, agar bisa simpan history
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$page = $_GET['page'] ?? 'count';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Konversi Suhu</title>
    <link rel="stylesheet" href="style.php">
</head>
<body>

    <div class="nav">
        <a href="?page=count">Konverter</a>
        <a href="?page=history">History</a>
    </div>

    <?php
        if ($page == 'history') {
            require_once 'history.php';
        } else {
            require_once 'count.php';
        }
    ?>

</body>
</html>