<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>    
</head>
<body>
    <main>
        <header class="w-60 bg-gray-900 fixed" style="height: 100vh;" id="sidebar">
            <button class="text-white text-5xl ms-3 cursor-pointer" id="humburger-menu">
                =   
            </button>
            <nav class="p-5">
                <ul class="text-white flex flex-col gap-20 text-center">
                    <li><a href="galeri.php">Home</a></li>
                    <li><a href="library.php">Liberary</a></li>
                    <li><a href="../function/upload.php">Upload</a></li>
                    <li><a href="../function/log-out.php">Log-out</a></li>
                </ul>
            </nav>
        </header>
    </main>
</body>
</html>