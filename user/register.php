<?php

    $konek = mysqli_connect("localhost","root","","project_ukk");

    if($konek == false){
        die("koneksi gagal");
    }

    if(isset($_POST['register'])){

        $username = mysqli_real_escape_string($konek, $_POST['username']);
        $email = mysqli_real_escape_string($konek, $_POST['email']);
        $password = mysqli_real_escape_string($konek, $_POST['password']);

        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        $cek_user = "SELECT * FROM user WHERE email = '$email' ";
        $hasil = mysqli_query($konek,$cek_user);

        if(mysqli_num_rows($hasil) > 0){
            echo "
                <script>
                    alert('email sudah digunakan')
                </script>
            ";
        }else{  
            $query ="INSERT INTO user (username,email,password) 
            VALUES ('$username','$email','$password_hash')";
            $cek = mysqli_query($konek, $query);

            if($hasil == true){
                echo "<script>
                    alert('anda berhasil membuat akun')
                    window.location.href='login.php'
                </script>";
            }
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
<body style="width:100%; height:100vh;" class="bg-gray-800">
    <div class="form-register w-screen h-160 flex justify-center items-center" style="position: fixed;">
        <form action="register.php" method="post" class="flex flex-col gap-2 bg-gray-800 text-white p-15 rounded-md shadow-2xl p-20">
            <h2 class="font-bold text-2xl text-center">Form Register</h2>
            <hr>
            <br>
            <label class="font-bold text-lg">Username</label>
            <input type="text" name="username" class="w-75 h-15 rounded-md outline-none bg-gray-100 text-center text-black" placeholder="username" required>
            <label class="font-bold text-lg">Email</label>
            <input type="email" name="email" class="w-75 h-15 rounded-md outline-none bg-gray-100 text-center text-black" placeholder="email" required>
            <label class="font-bold text-lg">Password</label>
            <input type="password" name="password" class="w-75 h-15 rounded-md outline-none bg-gray-100 text-center text-black" placeholder="password" required>
            <div class="button flex gap-5 mt-3">
                <button type="submit" name="register" class="bg-blue-500 p-2 w-40 rounded-lg cursor-pointer hover:bg-indigo-600">Register</button>
                <button type="reset" class="bg-red-500 p-2 w-30 rounded-lg cursor-pointer hover:bg-indigo-900">Batal</button>
            </div>
            <a href="login.php" class="text-center underline text-blue-600">sudah punya akun</a>
        </form>
    </div>
</body>
</html>