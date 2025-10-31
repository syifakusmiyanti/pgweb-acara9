<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "pgweb8";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

$id = $_GET['id'];
$sql = "SELECT * FROM data_kecamatan WHERE id=$id";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Kecamatan</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #0b0f0c;
            color: #e0f2e9;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            animation: fadeIn 0.8s ease-in-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .container {
            background: rgba(15, 25, 15, 0.95);
            border: 1px solid #004d26;
            border-radius: 15px;
            padding: 30px 40px;
            width: 340px;
            box-shadow: 0 0 25px #003d1e;
            text-align: center;
        }
        h2 {
            color: #00ff7f;
            text-shadow: 0 0 8px #00ff7f;
            margin-bottom: 25px;
        }
        input[type=text], input[type=number] {
            width: 100%;
            padding: 10px;
            margin: 8px 0 14px 0;
            border: none;
            border-radius: 8px;
            background-color: #111;
            color: #90ee90;
            border: 1px solid #004d26;
            box-shadow: inset 0 0 5px #004d26;
            outline: none;
            transition: 0.2s;
        }
        input[type=text]:focus, input[type=number]:focus {
            border: 1px solid #00ff7f;
            box-shadow: 0 0 10px #00ff7f;
        }
        input[type=submit] {
            background-color: #006400;
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
            font-size: 14px;
            transition: all 0.3s ease;
        }
        input[type=submit]:hover {
            background-color: #00a651;
            color: #000;
            box-shadow: 0 0 20px #00ff7f;
        }
        a {
            display: inline-block;
            margin-top: 15px;
            color: #00ff7f;
            text-decoration: none;
            transition: 0.2s;
        }
        a:hover {
            color: #fff;
            text-shadow: 0 0 10px #00ff7f;
        }
        label {
            float: left;
            font-size: 13px;
            color: #9cf0b7;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>✏️ Edit Data Kecamatan</h2>
        <form action="update.php" method="post">
            <input type="hidden" name="id" value="<?= $row['id']; ?>">

            <label>Kecamatan:</label>
            <input type="text" name="kecamatan" value="<?= $row['kecamatan']; ?>" required>

            <label>Longitude:</label>
            <input type="text" name="longitude" value="<?= $row['longitude']; ?>" required>

            <label>Latitude:</label>
            <input type="text" name="latitude" value="<?= $row['latitude']; ?>" required>

            <label>Luas (km²):</label>
            <input type="number" step="0.01" name="luas" value="<?= $row['luas']; ?>" required>

            <label>Jumlah Penduduk:</label>
            <input type="number" name="jumlah_penduduk" value="<?= $row['jumlah_penduduk']; ?>" required>

            <input type="submit" value="💾 Simpan Perubahan">
        </form>
        <a href="index.php">← Kembali ke Daftar Kecamatan</a>
    </div>
</body>
</html>
