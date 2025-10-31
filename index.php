<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Data Kabupaten Sleman</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap');

        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 40px;
            background: linear-gradient(135deg, #0b1f12, #1f3a25, #264d31);
            color: #e6f3e6;
            min-height: 100vh;
            overflow-x: hidden;
            animation: fadeIn 0.8s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        header {
            text-align: center;
            margin-bottom: 25px;
        }

        h1 {
            font-size: 34px;
            color: #b2e0b2;
            text-shadow: 0 0 10px rgba(80, 160, 80, 0.4);
        }

        p.subtitle {
            color: #9dc59f;
            font-size: 15px;
            letter-spacing: 0.5px;
        }

        .button-bar {
            text-align: center;
            margin-bottom: 20px;
        }

        .btn {
            background: linear-gradient(135deg, #2e5939, #406f4b);
            color: #f0fff0;
            padding: 10px 20px;
            margin: 0 10px;
            border-radius: 25px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s ease;
            border: 1px solid #88c38c;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
        }

        .btn:hover {
            background: linear-gradient(135deg, #64a869, #8ed49b);
            color: #0b1f12;
            transform: translateY(-3px);
            box-shadow: 0 0 18px rgba(160, 230, 160, 0.4);
        }

        /* 🔍 Kotak Search */
        .search-container {
            text-align: center;
            margin-bottom: 25px;
        }

        .search-box {
            padding: 10px 15px;
            width: 40%;
            max-width: 400px;
            border-radius: 25px;
            border: 1px solid #7fb77e;
            background-color: rgba(255, 255, 255, 0.1);
            color: #e6f3e6;
            outline: none;
            transition: 0.3s ease;
        }

        .search-box:focus {
            background-color: rgba(255, 255, 255, 0.2);
            box-shadow: 0 0 10px rgba(100, 200, 120, 0.3);
        }

        .content {
            display: flex;
            justify-content: center;
        }

        table {
            border-collapse: collapse;
            width: 90%;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 6px 25px rgba(0, 0, 0, 0.3);
            backdrop-filter: blur(4px);
            transition: 0.3s ease;
        }

        th {
            background: linear-gradient(90deg, #2f6040, #3e7a52);
            color: #c9facc;
            padding: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-size: 13px;
        }

        td {
            padding: 10px;
            border-bottom: 1px solid rgba(120, 170, 130, 0.2);
            text-align: center;
            font-size: 14px;
        }

        tr:nth-child(even) {
            background-color: rgba(50, 80, 55, 0.25);
        }

        tr:hover {
            background-color: rgba(110, 180, 120, 0.25);
            box-shadow: 0 0 12px rgba(160, 230, 160, 0.3);
            transform: scale(1.01);
        }

        .edit,
        .hapus {
            text-decoration: none;
            padding: 6px 10px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 500;
            margin: 0 3px;
            transition: 0.3s;
        }

        .edit {
            background-color: #6fa87c;
            color: #0b1f12;
            border: 1px solid #a5e6b3;
        }

        .edit:hover {
            background-color: #8fd59f;
            box-shadow: 0 0 10px #a5e6b3;
        }

        .hapus {
            background-color: #a04e4e;
            color: #fff;
            border: 1px solid #ff7676;
        }

        .hapus:hover {
            background-color: #d9534f;
            box-shadow: 0 0 10px #ff7676;
        }

        footer {
            text-align: center;
            margin-top: 40px;
            color: #a5c9a2;
            font-size: 13px;
            letter-spacing: 0.5px;
        }

        /* 👦 Karakter Lucu */
        .character {
            position: fixed;
            bottom: 15px;
            right: 40px;
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, #d4ffdb, #9ad6a4);
            border-radius: 20px;
            box-shadow: 0 0 15px rgba(255, 255, 255, 0.2);
            animation: walk 2s infinite ease-in-out;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            cursor: pointer;
            z-index: 999;
        }

        .dialog {
            position: fixed;
            bottom: 90px;
            right: 80px;
            background: #e6f3e6;
            color: #0b1f12;
            padding: 8px 14px;
            border-radius: 15px;
            font-size: 13px;
            opacity: 0;
            transition: opacity 0.6s ease;
            pointer-events: none;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
        }

        @keyframes walk {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-10px);
            }
        }

        .show-dialog {
            opacity: 1;
        }
    </style>
</head>

<body>
    <header>
        <h1>📍 Data Kabupaten Sleman</h1>
        <p class="subtitle">Informasi Kecamatan di Wilayah Sleman, DIY</p>
    </header>

    <div class="button-bar">
        <a href="input/index.html" class="btn">+ Tambah Data</a>
        <a href="export_csv.php" class="btn">⬇️ Ekspor ke CSV</a>
    </div>

    <!-- 🔍 Kotak Search -->
    <div class="search-container">
        <input type="text" id="searchInput" onkeyup="searchTable()" placeholder="Cari kecamatan atau data lainnya..."
            class="search-box">
    </div>

    <div class="content">
        <?php
        $servername = "localhost";
        $username = "root";
        $password = "";
        $dbname = "pgweb8";

        $conn = new mysqli($servername, $username, $password, $dbname);
        if ($conn->connect_error) {
            die("<p style='color:red;'>Koneksi gagal: " . $conn->connect_error . "</p>");
        }

        $sql = "SELECT * FROM data_kecamatan";
        $result = $conn->query($sql);

        echo "<table id='dataTable'>
            <tr>
              <th>ID</th>
              <th>Kecamatan</th>
              <th>Longitude</th>
              <th>Latitude</th>
              <th>Luas (km²)</th>
              <th>Jumlah Penduduk</th>
              <th>Aksi</th>
            </tr>";

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                <td>" . $row['id'] . "</td>
                <td>" . $row['kecamatan'] . "</td>
                <td>" . $row['longitude'] . "</td>
                <td>" . $row['latitude'] . "</td>
                <td>" . $row['luas'] . "</td>
                <td>" . $row['jumlah_penduduk'] . "</td>
                <td>
                  <a class='edit' href='edit.php?id=" . $row['id'] . "'>Edit</a>
                  <a class='hapus' href='hapus.php?id=" . $row['id'] . "' onclick='return confirm(\"Yakin mau hapus data ini?\")'>Hapus</a>
                </td>
              </tr>";
            }
        } else {
            echo "<tr><td colspan='7'>Belum ada data yang tersedia.</td></tr>";
        }

        echo "</table>";
        $conn->close();
        ?>
    </div>

    <footer>🌿 Sistem Data Kecamatan Kabupaten Sleman — Punya Syifaaa </footer>

    <!-- 🧍‍♂️ Karakter Lucu -->
    <div class="character" id="character">🧍‍♂️</div>
    <div class="dialog" id="dialog">Haii 👋</div>

    <script>
        // 🔍 Fungsi Search
        function searchTable() {
            let input = document.getElementById("searchInput").value.toLowerCase();
            let rows = document.querySelectorAll("#dataTable tr:not(:first-child)");
            rows.forEach(row => {
                let text = row.innerText.toLowerCase();
                row.style.display = text.includes(input) ? "" : "none";
            });
        }

        // 🗣️ Karakter lucu dialog
        const dialog = document.getElementById("dialog");
        const character = document.getElementById("character");
        const messages = [
            "Haii 👋",
            "Selamat datang di Sleman~ 🌿",
            "Aku penjaga datanya nih 😎",
            "Lihat tabelnya? Rapi banget kan 💚",
            "Ketik buat cari data ya! 🔍",
            "Semangat coding ya! 💻✨"
        ];

        function showRandomDialog() {
            const msg = messages[Math.floor(Math.random() * messages.length)];
            dialog.textContent = msg;
            dialog.classList.add("show-dialog");
            setTimeout(() => dialog.classList.remove("show-dialog"), 3000);
        }

        setInterval(showRandomDialog, 5000);
        character.addEventListener("click", showRandomDialog);
    </script>
</body>

</html>