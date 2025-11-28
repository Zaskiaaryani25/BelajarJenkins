<?php 
include 'koneksi.php'; 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CI/CD Test</title>
</head>
<body style="font-family: Arial; padding: 20px;">

    <h2>Testing CI/CD dengan Jenkins & GitHub</h2>
    <p>Jika halaman ini tampil, maka project berhasil dijalankan.</p>

    <h3>Status Koneksi Database:</h3>

    <?php 
        if ($koneksi) {
            echo "<p style='color: green;'>Koneksi ke database BERHASIL ✔</p>";
        } else {
            echo "<p style='color: red;'>Koneksi ke database GAGAL ✘</p>";
        }
    ?>

</body>
</html>
