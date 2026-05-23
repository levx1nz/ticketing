<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
    <body class="bg-slate-50">
        <nav class="bg-white shadow-md p-4 flex justify-center gap-4">
        <a href="/" class="px-4 py-2 rounded-lg hover:bg-blue-500 hover:text-white transition">Home</a>
        <a href="/profil" class="px-4 py-2 rounded-lg hover:bg-blue-500 hover:text-white transition">Profil</a>
        <a href="/katalog" class="px-4 py-2 bg-blue-600 text-white rounded-lg">Katalog</a>
        <a href="/bantuan" class="px-4 py-2 rounded-lg hover:bg-blue-500 hover:text-white transition">Bantuan</a>
        </nav>

        <div class="container mx-auto mt-10 p-4">
            <h1 class="text-3xl font-bold text-center mb-8">AmikomEventHub</h1>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white p-6 rounded-xl shadow hover:shadow-xl transition transform hover:-translate-y-1">
                    <div class="h-32 bg-indigo-100 rounded-lg mb-4"></div>
                    <h2 class="font-bold text-xl">Workshop Laravel</h2>
                    <p class="text-gray-600 text-sm mt-2">Belajar backend dengan framework terpopuler.</p>
                    <button class="mt-4 w-full bg-indigo-600 text-white py-2 rounded-md">Detail Event</button>
                </div>
                <div class="bg-white p-6 rounded-xl shadow hover:shadow-xl transition transform hover:-translate-y-1">
                    <div class="h-32 bg-indigo-100 rounded-lg mb-4"></div>
                    <h2 class="font-bold text-xl">Workshop Laravel</h2>
                    <p class="text-gray-600 text-sm mt-2">Belajar backend dengan framework terpopuler.</p>
                    <button class="mt-4 w-full bg-indigo-600 text-white py-2 rounded-md">Detail Event</button>
                </div>
                <div class="bg-white p-6 rounded-xl shadow hover:shadow-xl transition transform hover:-translate-y-1">
                    <div class="h-32 bg-indigo-100 rounded-lg mb-4"></div>
                    <h2 class="font-bold text-xl">Workshop Laravel</h2>
                    <p class="text-gray-600 text-sm mt-2">Belajar backend dengan framework terpopuler.</p>
                    <button class="mt-4 w-full bg-indigo-600 text-white py-2 rounded-md">Detail Event</button>
                </div>
                </div>
        </div>
    </body>
</html>