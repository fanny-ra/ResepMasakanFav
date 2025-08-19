<?php
header('Content-Type: application/json'); //untuk memberitahukan ke browser kalau ini tuh json

include('helper.php');

if($_SERVER["REQUEST_METHOD"] == 'GET') {
    include("../../connect.php");

    $read = $connect->query("SELECT * FROM resep");
    $result = $read->fetch_all(MYSQLI_ASSOC);

    $api = response_json(200, 'Berhasil mengambil data resep', $result);
} else {
    $api = response_json(405, 'Method tidak diizinkan');
}

echo json_encode($api);
?>