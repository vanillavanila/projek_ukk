<?php

    session_start();

    if (!isset($_SESSION['login'])) {
    header("Location:../login.php");
    exit();
    }


    $konek = mysqli_connect("localhost","root","","project_ukk");

    if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = mysqli_query($konek, "SELECT *  FROM galeri WHERE id='$id'");
    }

    if(isset($_POST['update'])){
        $id = $_POST['id'];
        $foto_lama = $_POST['foto_lama'];
        $keterangan = $_POST['keterangan'];
        $deskripsi = $_POST['deskripsi'];

        if($_FILES['foto']['error'] == 0){
        $foto = $_FILES['foto']['name'];
        $tmp = $_FILES['foto']['tmp_name'];

        $ekstensiFoto = explode('.', $foto);
        $ekstensiFoto = end($ekstensiFoto);

        $namaFoto = uniqid() . '.' . $ekstensiFoto;

        move_uploaded_file($tmp,'../server_galeri/' . $namaFoto);

        $update = mysqli_query($konek, "UPDATE `galeri` SET
        `foto`='$namaFoto',`keterangan`='$keterangan',`deskripsi`='$deskripsi'
        WHERE id = $id");
        }else{
        $update = mysqli_query($konek, "UPDATE `galeri` SET
        `foto`='$foto_lama',`keterangan`='$keterangan',`deskripsi`='$deskripsi'
        WHERE id = $id");
        }

        echo "
        <script>
            alert('Data berhasil diupdate');
            window.location.href='../galeri/library.php';
        </script>
        ";
        exit();
    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body style="width:100%; height:100vh;" class="bg-gray-800">
    <div class="form-register w-screen h-160 flex justify-center items-center" style="position: fixed;">
        <form action="update.php" method="post" enctype="multipart/form-data" class="flex flex-col gap-2 bg-gray-800 text-white p-15 rounded-md shadow-2xl p-20">
            <h2 class="font-bold text-2xl text-center">Update File</h2>
            <hr>
            <br>
           <?php while($baru = mysqli_fetch_array($query)): ?>
            <input type="hidden" name="id" value="<?= $baru['id'] ?>">
            <input type="hidden" name="foto_lama" value="<?= $baru['foto'] ?>">

            <label class="font-bold text-lg">Foto</label>
            <input type="file" name="foto" class="w-75 h-15 mt-2 cursor-pointer rounded-md outline-none bg-gray-100 text-center text-black">

            <label class="font-bold text-lg">Keterangan</label>
            <input type="text" name="keterangan" class="w-75 h-15 rounded-md outline-none bg-gray-100 text-center text-black" placeholder="deskripsi" value="<?= $baru['keterangan'] ?>">
            
            <label class="font-bold text-lg">Deskripsi</label>
            <input type="text" name="deskripsi" class="w-75 h-15 rounded-md outline-none bg-gray-100 text-center text-black" placeholder="keteranagn" value="<?= $baru['deskripsi'] ?>">

            <div class="button flex gap-5 mt-3">
                <button type="submit" name="update" class="bg-blue-500 p-2 w-40 rounded-lg cursor-pointer hover:bg-indigo-600">Update</button>
                <button type="reset" class="bg-red-500 p-2 w-30 rounded-lg cursor-pointer hover:bg-indigo-900">Batal</button>
            </div>
            <?php
                endwhile;
            ?>
        </form>
    </div>
</body>
</html>