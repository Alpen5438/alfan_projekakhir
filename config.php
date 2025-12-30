<?php

// Buat Koneksi
$koneksi = mysqli_connect("localhost","root","","db_sekolah");

// Cek Koneksi
// if (mysqli_connect_errno()){
//     echo "Koneksi Gagal Ke Database";
// } else{
//     echo "Berhasil Koneksi";
// }

// Main Url
$main_url = "http://localhost/sekolah/";

function uploadimg($url){
    $namaFile = $_FILES['image']['name'];
    $ukuran   = $_FILES['image']['size'];
    $error    = $_FILES['image']['error'];
    $tmp      = $_FILES['image']['tmp_name'];

    // cek file yang diupload
    $validExtension = ['jpg', 'jpeg', 'png'];
    $fileExtension = explode('.', $namaFile);
    $fileExtension =strtolower(end($fileExtension));

    if (!in_array($fileExtension, $validExtension)) {
        header ("location:" . $url . '?msg=notimage');
        die;
    }

    // cek ukuran gambar
    if ($ukuran > 1000000) {
        header("location:" . $url . '?msg=oversize');
        die;
    }

    // generate nama file gambar
    if ($url == 'profile-sekolah.php') {
        $namaFilebaru = rand(0, 50) . '-bgLogin.' . $fileExtension;
    } else {
        $namaFilebaru = rand(10, 100) . '.' . $namaFile;
    }
    

    //upload gambar
    move_uploaded_file($tmp, "../asset/image/" . $namaFilebaru);
    return $namaFilebaru;

}

?>