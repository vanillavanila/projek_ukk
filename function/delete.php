<?php

    session_start();

    if (!isset($_SESSION['login'])) {
    header("Location:../login.php");
    exit();
    }


    $konek = mysqli_connect("localhost","root","","project_ukk");

    if($konek == false){
        die("koneksi gagal");
    }

    if(isset($_GET['id'])){
        $data = $_GET['id'];

        $query = mysqli_query($konek, "DELETE FROM galeri WHERE id = $data");

        header("Location:../galeri/library.php");
    }

?>