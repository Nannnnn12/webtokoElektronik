@extends('layouts.store')

@section('title', 'Detail Buku')

@section('content')
    <main class="">
        <section
            class="bg-gradient-to-r from-orange-200 to-orange-600 h-[500px] dark:from-orange-600 dark:to-orange-700 text-white flex items-center">
            <div class="max-w-7xl mx-auto pt-5 px-6 text-center">
                <h2 class="text-4xl md:text-5xl font-bold mb-6">Belanja Elektronik Terbaru 🔌</h2>
                <p class="text-lg md:text-xl mb-8">
                    Dapatkan gadget, laptop, dan perlengkapan elektronik dengan harga terbaik dan garansi resmi.
                </p>
                <a href="{{route('products.productPage')}}"
                    class="px-8 py-3 rounded-2xl bg-white text-orange-600 font-semibold shadow-md hover:bg-gray-100 transition">
                    Belanja Sekarang
                </a>
            </div>
        </section>

        <section id="produk" class="py-20 bg-gray-50 dark:bg-gray-900">
            <div class="max-w-7xl mx-auto px-6">
                <h3 class="text-3xl font-bold text-center text-gray-800 dark:text-gray-100 mb-12">Produk Unggulan</h3>

                <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-3">

                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-md p-6 hover:shadow-lg transition">
                        <img src="{{ asset('images/download.webp') }}" alt="Laptop" class="rounded-xl mb-4 w-full">
                        <h4 class="text-xl font-semibold mb-2 text-gray-800 dark:text-gray-100">Laptop Gaming</h4>
                        <p class="text-gray-600 dark:text-gray-300 mb-4">
                            Performa tinggi dengan prosesor terbaru, cocok untuk gaming maupun kerja berat.
                        </p>
                        <span class="block text-lg font-bold text-orange-500 mb-3">Rp 15.000.000</span>
                        <a href="#"
                            class="px-4 py-2 w-full block text-center rounded-xl bg-orange-500 text-white font-medium hover:bg-orange-600 transition">
                            Beli Sekarang
                        </a>
                    </div>

                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-md p-6 hover:shadow-lg transition">
                        <img src="{{ asset('images/download.webp') }}" alt="Smartphone" class="rounded-xl mb-4 w-full">
                        <h4 class="text-xl font-semibold mb-2 text-gray-800 dark:text-gray-100">Smartphone 5G</h4>
                        <p class="text-gray-600 dark:text-gray-300 mb-4">
                            Smartphone terbaru dengan koneksi super cepat 5G dan kamera profesional.
                        </p>
                        <span class="block text-lg font-bold text-orange-500 mb-3">Rp 7.500.000</span>
                        <a href="#"
                            class="px-4 py-2 w-full block text-center rounded-xl bg-orange-500 text-white font-medium hover:bg-orange-600 transition">
                            Beli Sekarang
                        </a>
                    </div>

                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-md p-6 hover:shadow-lg transition">
                        <img src="{{ asset('images/download.webp') }}" alt="Smart TV" class="rounded-xl mb-4 w-full">
                        <h4 class="text-xl font-semibold mb-2 text-gray-800 dark:text-gray-100">Smart TV 4K</h4>
                        <p class="text-gray-600 dark:text-gray-300 mb-4">
                            Nikmati pengalaman menonton lebih jernih dengan layar besar dan resolusi 4K UHD.
                        </p>
                        <span class="block text-lg font-bold text-orange-500 mb-3">Rp 9.000.000</span>
                        <a href="#"
                            class="px-4 py-2 w-full block text-center rounded-xl bg-orange-500 text-white font-medium hover:bg-orange-600 transition">
                            Beli Sekarang
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </main>

@endsection
