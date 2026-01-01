<?php 

    
    session_start();

    if (!isset($_SESSION['login'])) {
    header("Location:../login.php");
    exit();
    }


    $konek = mysqli_connect("localhost","root","","project_ukk");

    if(isset($_GET['id'])){
       $data = $_GET['id'];

    $query = "SELECT `status` FROM galeri WHERE id = '$data'";
    $result = mysqli_query($konek,$query);
    $ambil = mysqli_fetch_assoc($result);

    if($ambil['status'] == 'enable'){
        $statusBaru = 'enable';
    }else{
        $statusBaru = 'enable';
    }

    $queryUpdate = "UPDATE `galeri` SET `status` = '$statusBaru'  WHERE id = '$data'";
    $ubah = mysqli_query($konek,$queryUpdate);
    header("Location:../galeri/library.php");
    exit();
    }


?>