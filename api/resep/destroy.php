<?php

header('Content-Type: application/json');

include('helper.php');

if($_SERVER["REQUEST_METHOD"] == 'DELETE') {
    include("../../connect.php");
    
    if(isset($_GET['id'])){
        if($_GET['id'] != "") {
            $id = $_GET['id'];

            $cari_id = $connect->query("SELECT * FROM resep WHERE id='$id'");
            $resep = $cari_id->fetch_assoc();

            if($resep != NULL) {
                $delete = $connect->query("DELETE FROM resep WHERE id='$id'");
            
                $api = response_json(200, 'Berhasil menghapus data resep');
            }
            else{
                $api = response_json(404, 'Gagal mengahpus data resep. resep tidak ditemukan');
            }
        }
        else{
            $api = response_json(400, 'Gagal menghapus data resep. Id tidak boleh kosong');
        }
    }
    else {
        $api = response_json(400, 'Gagal menghapus data resep. Id belum dimasukkan');
    }
}

else {
     $api = response_json(405, 'Method tidak diizinkan');
}

echo json_encode($api);

?>