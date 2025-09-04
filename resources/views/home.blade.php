<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PEROMVACK - Kelompok 1</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-900">

    <!-- Header -->
    <header class="bg-blue-600 text-white py-6 shadow-md">
        <div class="container mx-auto text-center">
            <h1 class="text-3xl font-bold">PEROMVACK</h1>
            <p class="text-lg">Kelompok 1</p>
        </div>
    </header>

    <!-- Main Content -->
    <main class="container mx-auto p-6">
        <!-- Welcome Card -->
        <div class="bg-white p-8 rounded-2xl shadow-lg text-center mb-8">
            <h2 class="text-2xl font-semibold mb-2">Halo, {{ $name }} 👋</h2>
            <p class="text-gray-600">Selamat datang di website kelompok <span class="font-bold">PEROMVACK</span>.</p>
            <p class="text-gray-500 mt-2">Kami adalah kelompok 1 yang sedang belajar membuat project Laravel & PHP bareng-bareng 💻</p>
        </div>

        <!-- Info Kelompok -->
        <div class="bg-white p-8 rounded-2xl shadow-lg">
            <h3 class="text-xl font-bold mb-4 text-blue-600">Keterangan Kelompok</h3>
            <p class="mb-4 text-gray-700">Nama Kelompok: <span class="font-semibold">PEROMVACK</span></p>
            <p class="mb-6 text-gray-700">Nomor Kelompok: <span class="font-semibold">1</span></p>

            <!-- Daftar Anggota -->
            <h3 class="text-xl font-bold mb-4 text-blue-600">Daftar Anggota</h3>
            <ul class="space-y-3">
                <li class="p-3 bg-gray-100 rounded-lg shadow-sm">1. Ramdan</li>
                <li class="p-3 bg-gray-100 rounded-lg shadow-sm">2. [Isi Nama Anggota 2]</li>
                <li class="p-3 bg-gray-100 rounded-lg shadow-sm">3. [Isi Nama Anggota 3]</li>
                <li class="p-3 bg-gray-100 rounded-lg shadow-sm">4. [Isi Nama Anggota 4]</li>
                <li class="p-3 bg-gray-100 rounded-lg shadow-sm">5. [Isi Nama Anggota 5]</li>
            </ul>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-blue-600 text-white py-4 mt-10 text-center">
        <p>&copy; {{ date('Y') }} PEROMVACK - Kelompok 1</p>
    </footer>

</body>
</html>
