<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Input Data Diri</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container mt-5 form-container">
    <div class="card shadow p-4">
        <h3 class="text-center mb-4">Hasil Input Data Diri</h3>

        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $nik = htmlspecialchars($_POST['nik']);
            $nama = htmlspecialchars($_POST['nama']);
            $ttl = htmlspecialchars($_POST['ttl']);
            $golongan = htmlspecialchars($_POST['golongan']);

            echo "<ul class='list-group'>";
            echo "<li class='list-group-item'><strong>NIK:</strong> $nik</li>";
            echo "<li class='list-group-item'><strong>Nama Lengkap:</strong> $nama</li>";
            echo "<li class='list-group-item'><strong>Tempat & Tanggal Lahir:</strong> $ttl</li>";
            echo "<li class='list-group-item'><strong>Golongan Darah:</strong> $golongan</li>";
            echo "</ul>";
        } else {
            echo "<div class='alert alert-warning'>Tidak ada data yang dikirim.</div>";
        }
        ?>

        <div class="text-center mt-4">
            <a href="form.php" class="btn btn-secondary">Kembali ke Form</a>
        </div>
    </div>
</div>

</body>
</html>
