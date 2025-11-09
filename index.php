<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Data Kabupaten Sleman</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap');

        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 40px;
            background: radial-gradient(circle at top, #0b1f12, #07140b, #000);
            color: #e6f3e6;
            min-height: 100vh;
            overflow-x: hidden;
        }

        header {
            text-align: center;
            margin-bottom: 25px;
        }

        h1 {
            font-size: 34px;
            color: #00ff99;
            text-shadow: 0 0 15px #00ff99, 0 0 30px #006644;
        }

        p.subtitle {
            color: #aef3c8;
        }

        .button-bar {
            text-align: center;
            margin-bottom: 20px;
        }

        .btn {
            background: linear-gradient(135deg, #00ff99, #00995c);
            color: #0b1f12;
            padding: 10px 20px;
            margin: 0 10px;
            border-radius: 25px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            border: none;
            box-shadow: 0 0 10px #00ff99, 0 0 30px #00995c;
            transition: all 0.3s ease;
        }

        .btn:hover {
            background: linear-gradient(135deg, #66ffaa, #00cc88);
            transform: scale(1.05);
            box-shadow: 0 0 25px #00ff99;
        }

        #searchBox {
            display: block;
            margin: 0 auto 20px auto;
            padding: 10px;
            width: 40%;
            border-radius: 20px;
            border: none;
            outline: none;
            text-align: center;
            font-size: 15px;
            background: rgba(255, 255, 255, 0.1);
            color: #aef3c8;
            box-shadow: 0 0 10px rgba(0, 255, 150, 0.4);
        }

        #map {
            height: 400px;
            width: 90%;
            margin: 20px auto;
            border-radius: 15px;
            display: none;
            box-shadow: 0 0 25px #00ff99;
            transition: opacity 0.5s ease;
            opacity: 0;
        }

        #map.show {
            display: block;
            opacity: 1;
        }

        table {
            border-collapse: collapse;
            width: 90%;
            background: rgba(0, 40, 20, 0.4);
            border-radius: 15px;
            backdrop-filter: blur(5px);
            color: #c8ffd7;
            margin: 20px auto;
            box-shadow: 0 0 15px rgba(0, 255, 100, 0.2);
        }

        th {
            background-color: rgba(0, 255, 150, 0.2);
            color: #9effb9;
            text-transform: uppercase;
            padding: 12px;
        }

        td {
            padding: 10px;
            text-align: center;
            border-bottom: 1px solid rgba(0, 255, 100, 0.1);
        }

        tr:hover {
            background-color: rgba(0, 255, 100, 0.1);
            box-shadow: 0 0 10px #00ff99;
        }

        tr.highlight {
            background-color: #00ff99 !important;
            color: #000 !important;
            font-weight: 600;
        }

        .edit,
        .hapus {
            text-decoration: none;
            padding: 6px 10px;
            border-radius: 6px;
            font-size: 12px;
        }

        .edit {
            background: #00cc66;
            color: #000;
        }

        .hapus {
            background: #cc0033;
            color: #fff;
        }

        footer {
            text-align: center;
            margin-top: 40px;
            color: #88ffaa;
            text-shadow: 0 0 10px #00ff99;
        }

        .leaflet-marker-icon.neon {
            filter: drop-shadow(0 0 10px #00ff99) drop-shadow(0 0 25px #00cc66);
        }
    </style>
</head>

<body>
    <header>
        <h1>Data Kabupaten di Yogyakarta</h1>
        <p class="subtitle">Informasi Kecamatan di Yogyakarta</p>
    </header>

    <div class="button-bar">
        <a href="input/index.html" class="btn">+ Tambah Data</a>
        <a href="export_csv.php" class="btn">⬇️ Ekspor ke CSV</a>
        <button class="btn" onclick="toggleMap()">🗺️ Tampilkan / Sembunyikan Peta</button>
    </div>

    <!-- 🔍 Fitur Pencarian -->
    <input type="text" id="searchBox" placeholder="🔍 Cari kecamatan...">

    <div id="map"></div>

    <?php
    $conn = new mysqli("localhost", "root", "", "pgweb8");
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

    $data = [];
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
            echo "<tr>
            <td>{$row['id']}</td>
            <td>{$row['kecamatan']}</td>
            <td>{$row['longitude']}</td>
            <td>{$row['latitude']}</td>
            <td>{$row['luas']}</td>
            <td>{$row['jumlah_penduduk']}</td>
            <td>
              <a class='edit' href='edit.php?id={$row['id']}'>Edit</a>
              <a class='hapus' href='hapus.php?id={$row['id']}' onclick='return confirm(\"Yakin mau hapus data ini?\")'>Hapus</a>
            </td>
          </tr>";
        }
    } else {
        echo "<tr><td colspan='7'>Belum ada data.</td></tr>";
    }
    echo "</table>";
    ?>

    <footer>🌿 Sistem Data Kecamatan di Yogyakarta — by Syifaaa 💚</footer>

    <script>
        const data = <?php echo json_encode($data); ?>;

        var map = L.map('map').setView([-7.75, 110.36], 11);
        L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
            attribution: '&copy; <a href="https://carto.com/">CARTO</a>'
        }).addTo(map);

        var neonIcon = L.icon({
            iconUrl: 'https://cdn-icons-png.flaticon.com/512/854/854866.png',
            iconSize: [36, 36],
            className: 'neon'
        });

        var markers = {};
        data.forEach(item => {
            if (item.latitude && item.longitude) {
                const marker = L.marker([item.latitude, item.longitude], { icon: neonIcon })
                    .addTo(map)
                    .bindPopup(`<b>${item.kecamatan}</b><br>Lat: ${item.latitude}<br>Lon: ${item.longitude}`);
                markers[item.kecamatan.toLowerCase()] = marker;
            }
        });

        // 🗺️ Fungsi tampil/sembunyi peta
        function toggleMap() {
            const mapDiv = document.getElementById('map');
            if (!mapDiv.classList.contains('show')) {
                mapDiv.classList.add('show');
                setTimeout(() => map.invalidateSize(), 300);
            } else {
                mapDiv.classList.remove('show');
                setTimeout(() => mapDiv.style.display = 'none', 500);
            }
        }

        // 🔍 Fungsi pencarian
        const searchBox = document.getElementById('searchBox');
        const table = document.getElementById('dataTable');

        searchBox.addEventListener('keyup', function () {
            const keyword = this.value.toLowerCase();
            let foundRow = null;

            for (let row of table.getElementsByTagName('tr')) {
                const cell = row.getElementsByTagName('td')[1];
                if (cell) {
                    const text = cell.textContent.toLowerCase();
                    if (text.includes(keyword) && keyword !== "") {
                        row.classList.add('highlight');
                        foundRow = text;
                    } else {
                        row.classList.remove('highlight');
                    }
                }
            }

            if (foundRow && markers[foundRow]) {
                const marker = markers[foundRow];
                map.setView(marker.getLatLng(), 13);
                marker.openPopup();
            }
        });
    </script>
</body>

</html>