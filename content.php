<!doctype html>
<html>
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  </head>
  <style>
    @media(max-width:700px){
        /* main{
            display: flex;
            flex-direction: column;
            gap: 200px;
        } */
        .hero-section{
            display: flex;
            flex-direction: column;
            padding: 2em;
            position: absolute;
        }
        .hero-img{
            width: 80%;
            display: flex;
            justify-content: center;
            height: 40%;
            border-radius: 50px;
        }
        .gambar-container{
            margin-top: 200px;
            margin-bottom: 50px;
        }
    }
    .gambar-container{
        position: relative;
        overflow: hidden;
        top: 50px;
    }
    .gambar{
        animation: gambar 20s linear infinite;
        transition: 0.5s ease;
    }
    @keyframes gambar{
        0%{
            transform: translateX(100%);
        }
        100%{
            transform: translateX(-100%);
        }
    }
  </style>
  <body class="bg-gray-50">
    <main class="flex flex-col">
        <section class="bg-white flex justify-center mt-20 h-110">
            <div class="hero-section md:w-150 flex gap-10">
                <div class="text flex flex-col w-full" style="line-height:1.5;">
                    <h2 class="text-3xl font-bold">Selamat Datang di Aplikasi Galeri Foto</h2>
                    <br>
                    <small>
                        Lorem ipsum dolor sit amet consectetur, adipisicing elit.
                        Lorem ipsum dolor sit amet consectetur adipisicing elit.
                        Id ea aliquid pariatur iure,
                        eum quibusdam nulla tempore molestias quisquam adipisci tempora!
                    </small>
                    <br>
                    <button class="w-35 bg-red-800 text-white font-bold p-3 rounded-md shadow-md cursor-pointer">Get Start --></button>
                </div>
                <div class="img w-full">
                    <model-viewer 
                    src="car-2721.glb"
                    camera-controls
                    auto-rotate
                    style="width: 300px; height: 200px;">
                    </model-viewer>
                </div>
            </div>
        </section>   
        <section class="gambar-container md:h-140" style="display: flex; justify-content:center; width:100%;">
            <div class="container flex items-center shadow-md max-w-5xl h-50 p-4">
                <div class="gambar flex  gap-10 justify-around items-center p-5">
                    <img src="./aset/kopi.jpg" alt="" class="w-45 h-40 rounded-md">
                    <img src="./aset/labu.jpg" alt="" class="w-45 h-40 rounded-md">
                    <img src="./aset/pokemon.jpg" alt="" class="w-45 h-40 rounded-md">
                    <img src="./aset/rumah.jpg" alt="" class="w-45 h-40 rounded-md">
                    <img src="./aset/kucing.jpg" alt="" class="w-45 h-40 rounded-md">
                </div>
            </div>
        </section>
    </main>
  </body>
<script type="module" src="https://ajax.googleapis.com/ajax/libs/model-viewer/4.0.0/model-viewer.min.js"></script>
</html>