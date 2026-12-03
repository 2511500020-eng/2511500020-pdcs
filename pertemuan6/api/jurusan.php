
<?php

require_once "../config.php";
require_once "../helpers/response.php";

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':

        $q = "SELECT id, kode_jurusan, nama_jurusan, fakultas
              FROM jurusan
              ORDER BY id ASC";

        $r = mysqli_query($koneksi, $q);

        if (!$r) {
            sendResponse(false, "Query gagal: " . mysqli_error($koneksi), null, 500);
        }

        $data = [];

        while ($row = mysqli_fetch_assoc($r)) {
            $data[] = $row;
        }

        sendResponse(true, "berhasil", $data, 200);

        break;

    default:
        sendResponse(false, "method tidak diijinkan", null, 405);
        break;
}

?>
