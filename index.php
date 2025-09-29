<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Blog Ni Luh Gede Yasningsih</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">

        <h1>🌿 Blog Data Pribadi</h1>
        <div class="profile">
            <p><strong>Nama:</strong> Ni Luh Gede Yasningsih</p>
            <p><strong>Umur:</strong> Gak Ada Yang Tahu</p>
            <p><strong>Pekerjaan:</strong> Pedagang Kantin dan Mahasiswa</p>
            <p><strong>Moto Hidup:</strong> Gapapa Sendiri Dulu Ntar Juga Terbiasa.</p>
        </div>

        <hr>

        <h2>💬 Pesan Interaktif</h2>
        <form action="insert.php" method="POST">
            <input type="text" name="nama" placeholder="Nama Kamu" required>
            <textarea name="pesan" placeholder="Tulis pesanmu di sini..." required></textarea>
            <button type="submit">Kirim Pesan</button>
        </form>

        <div class="messages">
            <h3>Pesan dari Pengunjung:</h3>
            <?php
            $result = $conn->query("SELECT * FROM pesan ORDER BY id DESC");
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<div class='msg'><strong>".$row['nama']."</strong>: ".$row['pesan']."</div>";
                }
            } else {
                echo "<p>Belum ada pesan, jadi yang pertama!</p>";
            }
            ?>
        </div>
    </div>
</body>
</html>
