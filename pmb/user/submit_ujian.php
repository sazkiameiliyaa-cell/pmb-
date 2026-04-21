<?php
session_start();
include '../config/database.php';

$user_id = $_SESSION['user']['id'];
$total_soal = $_POST['total_soal'];
$benar = 0;

// Looping hitung benar/salah
for($i=1; $i<=$total_soal; $i++){
    $jawaban_user = $POST['jawaban'.$i];
    $id_soal = $POST['id_soal'.$i];

    $cek = mysqli_query($conn,"SELECT jawaban_benar FROM soal WHERE id='$id_soal'");
    $data = mysqli_fetch_assoc($cek);

    if($jawaban_user == $data['jawaban_benar']){
        $benar++;
    }

    // Simpan jawaban user
    mysqli_query($conn,"INSERT INTO jawaban_user (user_id, soal_id, jawaban_user) VALUES ('$user_id','$id_soal','$jawaban_user')");
}

// Hitung nilai
$nilai = ($benar / $total_soal) * 100;

// Simpan hasil test
mysqli_query($conn,"INSERT INTO hasil_test (user_id, nilai) VALUES ('$user_id','$nilai')");

// Update status lulus/tidak
$status = ($nilai >= 70) ? 'lulus' : 'tidak_lulus';
mysqli_query($conn,"UPDATE users SET status_test='$status' WHERE id='$user_id'");

// Redirect ke dashboard
header("Location: dashboard.php");
exit;
?>