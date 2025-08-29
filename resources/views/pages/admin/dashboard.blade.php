@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
<div class="p-6 bg-gray-100 min-h-screen">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">Dashboard Admin</h1>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white shadow rounded-lg p-6">
            <h2 class="text-lg font-semibold text-gray-600">Total Pesanan</h2>
            <p class="text-2xl font-bold text-gray-900">0</p>
        </div>
        <div class="bg-white shadow rounded-lg p-6">
            <h2 class="text-lg font-semibold text-gray-600">Pesanan Pending</h2>
            <p class="text-2xl font-bold text-yellow-500">0</p>
        </div>
        <div class="bg-white shadow rounded-lg p-6">
            <h2 class="text-lg font-semibold text-gray-600">Pesanan Selesai</h2>
            <p class="text-2xl font-bold text-green-500">0</p>
        </div>
        <div class="bg-white shadow rounded-lg p-6">
            <h2 class="text-lg font-semibold text-gray-600">Total User</h2>
            <p class="text-2xl font-bold text-blue-500">0</p>
        </div>
        <div class="bg-white shadow rounded-lg p-6">
            <h2 class="text-lg font-semibold text-gray-600">Total Produk</h2>
            <p class="text-2xl font-bold text-purple-500">0</p>
        </div>
        <div class="bg-white shadow rounded-lg p-6">
            <h2 class="text-lg font-semibold text-gray-600">Total Revenue</h2>
            <p class="text-2xl font-bold text-red-500">Rp 0</p>
        </div>
    </div>

    <div class="mt-10 bg-white shadow rounded-lg p-6">
        <h2 class="text-xl font-bold text-gray-800 mb-4">Pesanan Terbaru</h2>
        <table class="w-full table-auto border-collapse">
            <thead>
                <tr class="bg-gray-100 text-gray-700">
                    <th class="px-4 py-2 border">ID</th>
                    <th class="px-4 py-2 border">Nama</th>
                    <th class="px-4 py-2 border">Total</th>
                    <th class="px-4 py-2 border">Status</th>
                    <th class="px-4 py-2 border">Tanggal</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td colspan="5" class="text-center py-4 text-gray-500">Belum ada data</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
