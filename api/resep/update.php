<?php
header("Content-Type:application/json");

include("helper.php");

if ($_SERVER["REQUEST_METHOD"] == "PUT") {
    include("../../connect.php");

    if (isset($_GET["id"])) {
        if ($_GET['id'] != "") {
            $id = $_GET['id'];

            $search = $connect->query("SELECT * FROM resep WHERE id = '$id'");
            $resep = $search->fetch_assoc();

            if ($resep == null) {
                $api = response_json(404, "id tidak ditemui");
            } else {
                $input = json_decode(file_get_contents("php://input"));

                $judul = $input->judul;
                $bahan = $input->bahan;
                $langkah = $input->langkah;

                if ($judul == "" || $bahan == "" || $langkah == "") {
                    $api = response_json(400, "isi tidak boleh kosong");
                } else {
                    $update = $connect->query("UPDATE resep SET judul = '$judul', bahan = '$bahan', langkah ='$langkah' WHERE id = '$id'");
                    $api = response_json(200, "Data berhasil diubah");
                }
            }
        } else {
            $api = response_json(400, "Id tidak boleh kosong");
        }
    } else {
        $api = response_json(400, "Masukkan kolom id");
    }
} else {
    $api = response_json(405, "Method tidak diizinkan");
}

echo json_encode($api);