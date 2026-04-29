<?php

require 'vendor/autoload.php';
include "koneksi.php";

use PhpOffice\PhpSpreadsheet\IOFactory;

if(isset($_FILES['file'])){

    $file = $_FILES['file']['tmp_name'];
    $nama_file = $_FILES['file']['name'];

    $spreadsheet = IOFactory::load($file);
    $sheet = $spreadsheet->getActiveSheet()->toArray();

    $total = 0;

    foreach($sheet as $key => $row){

        if($key == 0) continue;

        $nopol = $row[0];
        $nosin = $row[1];
        $noka = $row[2];
        $tipe = $row[3];
        $leasing = $row[4];
        $cabang = $row[5];
        $owd = $row[6];
        $tahun_warna = $row[7];

        $tgl_input = date("Y-m-d");

/// 🔥 HAPUS SEMUA DATA LAMA
        /// 🔥 HAPUS SEMUA DATA LAMA (PINDAH KE ATAS)
        mysqli_query($conn, "TRUNCATE TABLE barang");

        foreach($sheet as $key => $row){

            if($key == 0) continue;

            $nopol = $row[0];
            $nosin = $row[1];
            $noka = $row[2];
            $tipe = $row[3];
            $leasing = $row[4];
            $cabang = $row[5];
            $owd = $row[6];
            $tahun_warna = $row[7];

            $tgl_input = date("Y-m-d");

            mysqli_query($conn,"
                INSERT INTO barang
                (nopol,nosin,noka,tipe,leasing,cabang,owd,tahun_warna,tgl_input)
                VALUES
                ('$nopol','$nosin','$noka','$tipe','$leasing','$cabang','$owd','$tahun_warna','$tgl_input')
            ");

            $total++;
        }
        // mysqli_query($conn, "TRUNCATE TABLE barang");
        // mysqli_query($conn,"
        //     INSERT INTO barang
        //     (nopol,nosin,noka,tipe,leasing,cabang,owd,tahun_warna,tgl_input)
        //     VALUES
        //     ('$nopol','$nosin','$noka','$tipe','$leasing','$cabang','$owd','$tahun_warna','$tgl_input')
        // ");

        // $total++;
    }

    /// SIMPAN HISTORY
    mysqli_query($conn,"
        INSERT INTO upload_history
        (nama_file,total_data,tanggal_upload)
        VALUES
        ('$nama_file','$total',NOW())
    ");

    echo json_encode([
        "success"=>true
    ]);

}