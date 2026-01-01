<?php

    session_start();

    $konek = mysqli_connect("localhost","root","","project_ukk");

    if($konek == false){
        die("koneksi gagal");
    }

    if (isset($_POST['login'])) {

    $email    = mysqli_real_escape_string($konek, $_POST['email']);
    $password = $_POST['password'];

    $login = "SELECT * FROM `user` WHERE email = '$email'";
    $query = mysqli_query($konek, $login);

    if (mysqli_num_rows($query) > 0) {

        $data = mysqli_fetch_assoc($query);

        // CEK PASSWORD HASH
        if (password_verify($password, $data['password'])) {

            $_SESSION['login'] = true;
            $_SESSION['id_user']    = $data['id_user'];
            $_SESSION['email'] = $data['email'];

            echo "
            <script>
                alert('Selamat, login berhasil');
                window.location.href='../galeri/galeri.php';
            </script>
            ";

        } else {
           $eror_password = "password salah";
        }

    } else {
       $eror_email = "Email belum terdaftar";
    }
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
<body style="display: flex; justify-content:center; align-items:center; width:100%; height:100vh;" class="bg-gray-800">
    <div class="form-register w-screen h-100 flex justify-center items-center">
        <form action="login.php" method="post" class="flex flex-col gap-2 bg-gray-800 text-white p-15 rounded-md shadow-2xl">
             <h2 class="font-bold text-2xl text-center">Form Login</h2>
            <hr>
            <br>
            <label class="font-bold text-lg">Email</label>
            <input type="email" name="email" class="w-75 h-15 rounded-md outline-none bg-gray-100 text-center text-black" placeholder="email" required>
            <?php
                if(!empty($eror_email)):
            ?>
            <p class="text-red-500"><?= $eror_email ?></p>
            <?php endif; ?>
            <label class="font-bold text-lg">Password</label>
            <input type="password" name="password" class="w-75 h-15 rounded-md outline-none bg-gray-100 text-center text-black" placeholder="password" required>
             <?php
                if(!empty($eror_password)):
            ?>
            <p class="text-red-500"><?= $eror_password ?></p>
            <?php endif; ?>
            <div class="button flex gap-5 mt-3">
                <button type="submit" name="login" class="bg-blue-500 p-2 w-40 rounded-lg cursor-pointer hover:bg-indigo-600">Login</button>
                <button type="reset" class="bg-red-500 p-2 w-30 rounded-lg cursor-pointer hover:bg-indigo-900">Batal</button>
            </div>
            <a href="register.php" class="text-center underline text-blue-600">belum punya akun?</a>
        </form>
    </div>
</body>
</html>