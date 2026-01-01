<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Responsive Navbar</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body>
<header class="shadow-md bg-white">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex justify-between items-center h-20">

            <!-- Logo -->
            <div class="flex items-center gap-3">
                <img src="./aset/ice.jpg" class="w-14 rounded-lg" alt="">
                <span class="font-bold text-red-700 text-lg">SOFTWARE FOTO</span>
            </div>

            <!-- Hamburger (Mobile) -->
            <button id="hamburger" class="lg:hidden">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5M12 17.25h8.25" />
                </svg>
            </button>

            <!-- Menu Desktop -->
            <div class="hidden lg:flex items-center gap-6">
                <!-- Search -->
                <div class="flex items-center bg-gray-200 px-3 rounded-lg">
                    <input type="text" placeholder="Search..."
                        class="bg-transparent outline-none px-2 py-2">
                        <button class="cursor-pointer"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                        <path fill-rule="evenodd" d="M10.5 3.75a6.75 6.75 0 1 0 0 13.5 6.75 6.75 0 0 0 0-13.5ZM2.25 10.5a8.25 8.25 0 1 1 14.59 5.28l4.69 4.69a.75.75 0 1 1-1.06 1.06l-4.69-4.69A8.25 8.25 0 0 1 2.25 10.5Z" clip-rule="evenodd" />
                        </svg>
                        </button>
                </div>
                <a href="#" class="font-bold text-blue-500 hover:underline">Home</a>
                <a href="#" id="open-modalLogin" class="font-bold text-blue-500 hover:underline">About</a>
                <a href="./user/login.php" class="bg-blue-600 text-white px-4 py-2 rounded-lg font-bold">Login</a>
                <a href="./user/register.php" class="bg-red-600 text-white px-4 py-2 rounded-lg font-bold">Sign Up</a>
            </div>
        </div>
    </div>

    <!-- Menu Mobile -->
    <div id="mobile-menu" class="hidden lg:hidden bg-white border-t">
        <div class="flex flex-col gap-4 p-4">
            <div class="flex justify-between bg-gray-200 px-3 py-2 items-center rounded-lg">
                <input type="text" placeholder="Search..."
                    class="bg-transparent outline-none px-2 py-2">
                    <button class="cursor-pointer flex flex-end"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                    <path fill-rule="evenodd" d="M10.5 3.75a6.75 6.75 0 1 0 0 13.5 6.75 6.75 0 0 0 0-13.5ZM2.25 10.5a8.25 8.25 0 1 1 14.59 5.28l4.69 4.69a.75.75 0 1 1-1.06 1.06l-4.69-4.69A8.25 8.25 0 0 1 2.25 10.5Z" clip-rule="evenodd" />
                    </svg>
                    </button>
            </div>
            <a href="#" class="font-bold text-blue-500">Home</a>
            <a href="#" class="font-bold text-blue-500">About</a>
            <a href="#" class="font-bold text-blue-500">Kontak</a>
            <a href="#" class="bg-blue-600 text-white text-center py-2 rounded-lg font-bold">Login</a>
            <a href="#" class="bg-red-600 text-white text-center py-2 rounded-lg font-bold">Sign Up</a>
        </div>
    </div>
</header>

<script>

const hamburger = document.getElementById('hamburger')
const mobileMenu = document.getElementById('mobile-menu')

hamburger.addEventListener('click', () => {
    mobileMenu.classList.toggle('hidden')
})

// const openModalLogin = document.getElementById('open-modalLogin')
// const modalLogin = document.getElementById('modal-login')
// const closeModalLogin = document.getElementById('closeModal-login')
  
// openModalLogin.addEventListener('mouseover', () => {
//     modalLogin.show()
// })

// closeModalLogin.addEventListener('click', () =>{
//     modalLogin.closest()
// })


// const openModalSign = document.getElementById('open-modal-sign')
// const modalSign = document.getElementById('modal-sign')
// const closeModalSign = document.getElementById('close-modal-sign')

// openModalSign.addEventListener('click', () => {
//     modalSign.showModal()
// })

// closeModalSign.addEventListener('click', () => {
//     modalSign.close()
// })

</script>

</body>
</html>
