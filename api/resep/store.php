<?php

header('Content-Type: application/json');
header('Acces-Control-Allow-Methods: POST');

include('helper.php');

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    include("../../connect.php");

    $form_data = json_decode(file_get_contents("php://input"));
        if($form_data != NULL){
            if($form_data->judul != "" && $form_data->bahan != "" && $form_data->langkah != "") {
                $judul = $form_data->judul;
                $bahan = $form_data->bahan;
                $langkah = $form_data->langkah;
            
                $store = $connect->query("INSERT INTO resep (judul, bahan, langkah) VALUES ('$judul', '$bahan', '$langkah')");
            
                $api = response_json(200, 'Berhasil menambah data resep');
            }
            else {
                $api = response_json(400, 'Gagal menambah data resep. Formulir tidak lengkap');
            }
        }
        else {
            $api = response_json(400, 'Gagal menambah data resep. Formulir belum diinput');
        }
}
else {
    $api = response_json(405, 'Method tidak diizinkan');
}

echo json_encode($api);

?>