@extends('layouts.store')

@section('title', 'Success')

@section('content')
    <main class="w-full min-h-screen flex items-center justify-center bg-gray-50 dark:bg-gray-900 px-6">
        <div class="bg-white dark:bg-gray-800 max-w-lg w-full rounded-2xl shadow-xl p-10 text-center">

            <div class="flex justify-center mb-6">
                <div class="w-20 h-20 rounded-full bg-green-100 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-green-600" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
            </div>

            <h1 class="text-3xl font-bold text-gray-800 dark:text-gray-100 mb-4">Pesanan Berhasil 🎉</h1>
            <p class="text-gray-600 dark:text-gray-300 mb-6">
                Terima kasih telah berbelanja di <span class="font-semibold">Toko Elektronik</span>.
                Pesananmu sedang diproses dan akan segera dikirim 📦.
            </p>

            <div class="bg-gray-50 dark:bg-gray-700 rounded-xl p-5 text-left mb-6">
                <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-3">Ringkasan Pesanan</h2>
                <div class="flex justify-between text-gray-700 dark:text-gray-300 mb-2">
                    <span>No. Order</span>
                    <span>#INV-2025-0001</span>
                </div>
                <div class="flex justify-between text-gray-700 dark:text-gray-300 mb-2">
                    <span>Total</span>
                    <span>Rp 30.100.000</span>
                </div>
                <div class="flex justify-between text-gray-700 dark:text-gray-300">
                    <span>Status</span>
                    <span class="text-green-600 font-semibold">Diproses</span>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{route('products.index')}}"
                    class="w-full sm:w-auto px-6 py-3 rounded-xl bg-orange-500 text-white font-semibold shadow hover:bg-orange-600 transition">
                    Kembali ke Beranda
                </a>
                <a href="/orders"
                    class="w-full sm:w-auto px-6 py-3 rounded-xl border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 font-semibold hover:bg-gray-100 dark:hover:bg-gray-700 transition">
                    Lihat Pesanan
                </a>
            </div>
        </div>
    </main>
@endsection
