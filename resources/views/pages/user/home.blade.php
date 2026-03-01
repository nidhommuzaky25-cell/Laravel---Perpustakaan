<x-user.layout>
    <x-slot:title>Home</x-slot:title>

    <x-slot:styles>
        <style>
            .hero-section {
                background-image: url('perpustakaan.jpeg');
                background-size: cover;
                background-position: center;
                background-repeat: no-repeat;
                width: 100%;
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
            }
        </style>
    </x-slot:styles>

    <x-slot:hero>
        <section class="hero-section">
            <div class="bg-white/80 p-6 rounded-lg flex flex-col md:flex-row justify-between items-center gap-8 lg:gap-24 max-w-5xl w-full mx-4">
                <div class="hidden md:block md:w-fit md:rounded md:overflow-hidden">
                    <img src="deathnote.jpeg" alt="Open Book" class="w-32 md:w-48 lg:w-70 object-contain">
                </div>
                <div class="flex flex-col items-center gap-2 md:items-start text-center md:text-left">
                    <h1 class="font-semibold text-xl md:text-2xl lg:text-3xl">WELCOME TO LIBRARY APP</h1>
                    <p class="text-sm md:text-base">Choose the best books you want to read in here.</p>
                    <button class="px-4 py-2 mt-3 bg-gray-800 rounded text-sm font-medium text-white hover:bg-gray-700 transition">
                        Check Our Books
                    </button>
                </div>
            </div>
        </section>
    </x-slot:hero>

    {{-- Konten utama --}}
    <section class="py-12 bg-gray-50" id="books">   
        <div class="max-w-6xl mx-auto px-4">
            <h2 class="text-2xl font-bold mb-6">Buku Terbaru</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
                <div class="bg-white shadow rounded-lg p-4 transform transition duration-300 hover:-translate-y-2 hover:shadow-xl">
                    <img src="tokrev.jpeg" class="w-full h-85 object-cover rounded" alt="Buku 1">
                    <h3 class="mt-3 font-semibold">Tokyo Revengers</h3>
                    <p class="text-sm text-gray-600">Ken Wakui</p>
                </div>
                <div class="bg-white shadow rounded-lg p-4 transform transition duration-300 hover:-translate-y-2 hover:shadow-xl">
                    <img src="sololeveling.jpeg" class="w-full h-85 object-cover rounded" alt="Buku 2">
                    <h3 class="mt-3 font-semibold">Solo Leveling</h3>
                    <p class="text-sm text-gray-600">Chugong</p>
                </div>
                <div class="bg-white shadow rounded-lg p-4 transform transition duration-300 hover:-translate-y-2 hover:shadow-xl">
                    <img src="blackclover.jpeg" class="w-full h-85 object-cover rounded" alt="Buku 3">
                    <h3 class="mt-3 font-semibold">Black Clover</h3>
                    <p class="text-sm text-gray-600">Yuki Tabata</p>
                </div>
                <div class="bg-white shadow rounded-lg p-4 transform transition duration-300 hover:-translate-y-2 hover:shadow-xl">
                    <img src="Naruto.jpeg" class="w-full h-85 object-cover rounded" alt="Buku 4">
                    <h3 class="mt-3 font-semibold">Naruto</h3>
                    <p class="text-sm text-gray-600">Masashi Kishimoto</p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-12 bg-white" id="categories">
        <div class="max-w-6xl mx-auto px-4">
            <h2 class="text-2xl font-bold mb-6">Kategori Buku</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <div class="bg-gray-100 p-6 shadow rounded-lg text-center transform transition duration-300 hover:scale-105 hover:bg-gray-200">
                    <p class="font-semibold">Fiksi</p>
                </div>
                <div class="bg-gray-100 p-6 shadow rounded-lg text-center transform transition duration-300 hover:scale-105 hover:bg-gray-200">
                    <p class="font-semibold">Non-Fiksi</p>
                </div>
                <div class="bg-gray-100 p-6 shadow rounded-lg text-center transform transition duration-300 hover:scale-105 hover:bg-gray-200">
                    <p class="font-semibold">Sejarah</p>
                </div>
                <div class="bg-gray-100 p-6 shadow rounded-lg text-center transform transition duration-300 hover:scale-105 hover:bg-gray-200">
                    <p class="font-semibold">Teknologi</p>
                </div>
            </div>
        </div>
    </section>

    <x-slot:scripts>
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const navButton = document.getElementById('navButton');
                const navMenu = document.getElementById('navMenu');
                navButton.addEventListener('click', () => {
                    navMenu.classList.toggle('hidden');
                    navMenu.classList.toggle('flex');
                });
            });
        </script>
    </x-slot:scripts>
</x-user.layout>
