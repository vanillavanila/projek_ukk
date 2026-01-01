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

    if(isset($_POST['upload'])){

        $id_user = $_SESSION['id_user'];

        $foto = $_FILES['foto']['name'];
        $keterangan = $_POST['keterangan'];
        $deskripsi = $_POST['deskripsi'];
        $status = $_POST['status'];

        $tmp = $_FILES['foto']['tmp_name'];
        $error = $_FILES['foto']['error'];

        $ekstensiFoto = explode('.', $foto);
        $ekstensiFoto = end($ekstensiFoto);

        $namaFoto = uniqid() . '.' . $ekstensiFoto;

        move_uploaded_file($tmp,'../server_galeri/' . $namaFoto);

        $query = "INSERT INTO galeri (id_user, foto, keterangan, deskripsi, status)
        VALUES ($id_user, '$namaFoto','$keterangan','$deskripsi','$status')";
        mysqli_query($konek,$query);
         echo '
    <script>
        alert("foto berhasil diupload");
        window.location.href="../galeri/library.php";
    </script>
    ';
    exit();
}

mysqli_close($konek);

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
        <form action="upload.php" method="post" enctype="multipart/form-data" class="flex flex-col gap-2 bg-gray-800 text-white p-15 rounded-md shadow-2xl p-20">
            <h2 class="font-bold text-2xl text-center">Upload Foto</h2>
            <hr>
            <br>
            <label class="font-bold text-lg">Foto</label>
            <input type="file" name="foto" class="w-75 h-15 mt-2 cursor-pointer rounded-md outline-none bg-gray-100 text-center text-black" required>
            <label class="font-bold text-lg">Keterangan</label>
            <input type="text" name="keterangan" class="w-75 h-15 rounded-md outline-none bg-gray-100 text-center text-black" placeholder="keterangan" required>
            <label class="font-bold text-lg">Deskripsi</label>
            <input type="text" name="deskripsi" class="w-75 h-15 rounded-md outline-none bg-gray-100 text-center text-black" placeholder="deskripsi" required>
            <label class="font-bold text-lg">Satus</label>
            <select name="status" id="status" required>
                <option value="#" disabled>Pilih Status Foto</option>
                <option value="enable" class="text-blue-400">Enable</option>
                <option value="disable" class="text-blue-400">Disable</option>
            </select>
            <div class="button flex gap-5 mt-3">
                <button type="submit" name="upload" class="bg-blue-500 p-2 w-40 rounded-lg cursor-pointer hover:bg-indigo-600">Upload</button>
                <button type="reset" class="bg-red-500 p-2 w-30 rounded-lg cursor-pointer hover:bg-indigo-900">Batal</button>
            </div>
        </form>
    </div>
</body>
</html>