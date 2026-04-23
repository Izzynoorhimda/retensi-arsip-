<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./vendor/bs/bs.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Dashboard</title>
    <link rel="icon" href="{{ asset('image/logo2.png') }}">
</head>
<body>

   <x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Panel Admin - Kelola Seluruh Arsip') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <h3 class="mb-4 font-bold text-lg text-blue-700">Daftar Arsip Masuk dari Seluruh User</h3>

                <table class="w-full border-collapse border border-gray-300 text-center">
                    <thead class="bg-gray-100 font-bold">
                        <tr>
                            <th class="border p-2">Nama Pengirim</th>
                            <th class="border p-2">Nama Arsip</th>
                            <th class="border p-2">Tanggal</th>
                            <th class="border p-2">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- Ini adalah 'pintu' untuk menampilkan data dari database --}}
                        @foreach ($semua_arsip as $item)
                        <tr class="hover:bg-gray-50">
                            <td class="border p-2 font-medium">{{ $item->user->name }}</td>
                            <td class="border p-2">{{ $item->nama_arsip }}</td>
                            <td class="border p-2">{{ $item->tgl_arsip }}</td>
                            <td class="border p-2 space-x-2">
                                <!-- Tombol Validasi -->
                                <button class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded text-sm transition">Validasi</button>
                                
                                <!-- Tombol Hapus -->
                                <button class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm transition">Hapus</button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                @if($semua_arsip->isEmpty())
                    <p class="text-center mt-4 text-gray-500 italic">Belum ada user yang upload file...</p>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>

</body>
</html>
