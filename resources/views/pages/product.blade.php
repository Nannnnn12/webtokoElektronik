@extends('layouts.store')

@section('title', 'Detail Buku')

@section('content')
    <main class="pt-24 pb-16 bg-gray-50 dark:bg-gray-900">
        <div class="px-6">

            <div class="flex flex-col justify-between items-center mb-8 gap-4">
                <h1 class="text-3xl font-bold text-gray-800 dark:text-gray-100">Daftar Produk</h1>

                <div class="w-full md:w-80 relative">
                    <input type="text" placeholder="Cari produk..."
                        class="w-full px-4 py-2 rounded-2xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-200 focus:ring-2 focus:ring-orange-500 focus:outline-none transition" />
                </div>
            </div>

            <div class="flex items-center justify-center my-5 gap-5">
                @foreach ($categories as $category)
                    <button class="bg-gray-700 rounded-lg font-semibold p-4 text-white hover:bg-gray-400 transition transform hover:-translate-y-1 duration-300">{{$category->nama}}</button>
                @endforeach

            </div>

            <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-4">
                @forelse ($products as $product)
                    <div
                        class="bg-white dark:bg-gray-800 rounded-2xl overflow-hidden shadow-md hover:shadow-xl transition transform hover:-translate-y-1 hover:scale-100 duration-300">
                        <div class="overflow-hidden">
                            <img src="{{ asset('images/download.webp') }}" alt="Laptop Gaming"
                                class="w-full h-56 object-cover hover:scale-100 transition duration-500">
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-2">{{ $product->nama }}
                            </h3>
                            <p class="text-gray-600 dark:text-gray-300 mb-4">{{ $product->description }}</p>
                            <div class="flex items-center justify-between">
                                <span class="text-lg font-bold text-orange-500">Rp. {{ $product->harga }}</span>
                                <a href="{{ route('products.show', $product) }}"
                                    class="px-4 py-2 rounded-xl bg-orange-500 text-white font-medium hover:bg-orange-600 transition">
                                    Beli
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <p>Belum Ada Produk</p>
                @endforelse

            </div>
        </div>
    </main>
@endsection
