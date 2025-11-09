<?php
if (ob_get_level()) {
    ob_end_clean();
}
header_remove();

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "pgweb8";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

$sql = "SELECT * FROM data_kecamatan";
$result = $conn->query($sql);

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="data_kecamatan.csv"');

$output = fopen('php://output', 'w');
fputcsv($output, array('ID', 'Kecamatan', 'Longitude', 'Latitude', 'Luas (km²)', 'Jumlah Penduduk'));

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        fputcsv($output, $row);
    }
}
fclose($output);
$conn->close();
exit;
?>