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

    $id_user = $_SESSION['id_user'];

    $limit = 3;
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $page = max($page, 1);

    $offset = ($page - 1) * $limit;

    $loop = mysqli_query($konek, "SELECT * FROM galeri WHERE id_user = $id_user LIMIT $limit OFFSET $offset");

    $total_data = mysqli_query(
    $konek,
    "SELECT COUNT(*) as total FROM galeri WHERE id_user = $id_user"
    );
    $total = mysqli_fetch_assoc($total_data)['total'];
    $total_page = ceil($total / $limit);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../css/global.css">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>    
</head>
<body>
<main class="flex h-screen w-screen overflow-hidden">
        <?php
            include 'sidebar.php';
        ?>
        <div class="container max-w-screen flex flex-col">
            <div class="head w-screen flex p-5 justify-between bg-gray-600 shadow-md">
                <h2 class="text-3xl font-bold text-white">Library</h2>
                <div class="seacrh-input me-5">
                    <input type="text" class="w-100  rounded bg-gray-100 p-2 outline-none" placeholder="Cari.....">
                    <button class="py-2 px-3 rounded-md font-bold bg-blue-500 text-white cursor-pointer">Cari</button>
                </div>
                  <div class="icon w-15 hover:bg-gray-400 bg-white flex justify-center rounded-xl p-2 cursor-pointer">
                    <img src="../waning-moon_12548.png" id="icon" width="30px">
                </div>
            </div>
            <div class="content mt-5 flex flex-col justify-center w-screen mx-auto md:ms-30 ms-0">
                <div class="text" style="line-height: 3;">
                    <h1 class="text-center text-3xl font-mono font-bold">Library User...</h1>
                    <p class="text-center">Lorem ipsum dolor sit amet consectetur adipisicing elit. Lorem ipsum dolor sit amet consectetur adipisicing elit.</p>
                </div>
                <div class="grid grid-cols-3 md:grid-cols-3 lg:grid-cols-3 gap-10 mx-auto mt-6 px-6">
                    <?php while($data = mysqli_fetch_assoc($loop)): ?>
                        
                        <div class="bg-white rounded-lg shadow p-3 flex flex-col items-center">
                            <img 
                    src="../server_galeri/<?= $data['foto']; ?>" 
                    class="w-32 h-32 object-cover rounded hover:scale-120 transition duration-300 cursor-pointer "
                    alt="foto kontent"
                    >
                    <p class="mt-2 font-semibold text-gray-800"><?= $data['keterangan']; ?></p>
                    <p class="text-sm text-gray-600 text-center"><?= $data['deskripsi']; ?></p>
                    <div class="button flex gap-5 mt-3">
                        <a href="../function/update.php?id=<?= $data['id'] ?>" class="bg-indigo-600 px-3 py-2 rounded-md cursor-pointer text-white hover:bg-gray-400">Update</a>
                        <a href="../function/delete.php?id=<?= $data['id'] ?>" class="bg-red-600 px-3 py-2 rounded-md cursor-pointer text-white hover:bg-gray-600">Delete</a>
                        <?php if($data['status'] == 'enable'): ?>
                        <a href="../function/ubah.status.php?id=<?= $data['id'] ?>" class="bg-blue-500 px-3 py-2 rounded-md cursor-pointer text-white hover:bg-gray-400"><?= $data['status'] ?></a>
                        <?php else: ?>
                        <a href="../function/ubah.status.php?id=<?= $data['id'] ?>" class="bg-red-900 px-3 py-2 rounded-md cursor-pointer text-white hover:bg-gray-600"><?= $data['status'] ?></a>
                        <?php endif; ?>
                    </div>
                    </div>
                    <?php endwhile; ?>
                </div>

                <div class="flex justify-center mt-8 gap-2">
                    <?php if($page > 1): ?>
                    <a href="?page=<?= $page - 1 ?>"
                    class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">
                    Prev
                </a>
                <?php endif; ?>
                
                    <?php for($i = 1; $i <= $total_page; $i++): ?>
                    <a href="?page=<?= $i ?>"
                    class="px-4 py-2 rounded 
                    <?= ($i == $page) ? 'bg-blue-500 text-white' : 'bg-gray-200 hover:bg-gray-300' ?>">
                    <?= $i ?>
                    </a>
                    <?php endfor; ?>

                    <?php if($page < $total_page): ?>
                    <a href="?page=<?= $page + 1 ?>"
                    class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">
                    Next
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>
     <script>
        var icon = document.getElementById('icon');

       icon.onclick = function () {
       document.body.classList.toggle('dark-mode');
       if(document.body.classList.contains('dark-mode')){
        icon.src="../sun_3073665.png"
       }else{
        icon.src="../waning-moon_12548.png"
       }
        }

    </script>
</body>
</html>