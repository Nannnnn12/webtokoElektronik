@extends('layouts.store')

@section('title', 'Detail Buku')

@section('content')
    <!-- Checkout Page -->
    <main class="w-full min-h-screen bg-gray-50 dark:bg-gray-900 pt-24 pb-16">
        <div class="max-w-7xl mx-auto px-6 grid lg:grid-cols-3 gap-12">

            <div class="lg:col-span-2 bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-8">
                <form action="{{ route('orders.store') }}" method="post">
                    @csrf

                    {{-- Kirimkan cart_item_ids sebagai input hidden agar controller tahu item mana yang dipesan --}}
                    @foreach ($cartItems as $item)
                        <input type="hidden" name="cart_item_ids[]" value="{{ $item->id }}">
                    @endforeach

                    <h1 class="text-3xl font-bold text-gray-800 dark:text-gray-100 mb-8">Checkout 🛍️</h1>
                    <div class="mb-6">
                        <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4">Data Pembeli</h2>
                        <div class="grid md:grid-cols-2 gap-6">
                            <div class="flex flex-col">
                                <input type="text" placeholder="Nama Lengkap" name="nama" value="{{ old('nama') }}"
                                    class="w-full p-3 rounded-xl border dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                                @error('nama')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="flex flex-col">
                                <input type="email" placeholder="Email" name="email" value="{{ old('email') }}"
                                    class="w-full p-3 rounded-xl border dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                                @error('email')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="flex flex-col w-full">
                                <input type="text" placeholder="No. Telepon" name="nomor_telepon"
                                    value="{{ old('nomor_telepon') }}"
                                    class="w-full p-3 rounded-xl border dark:border-gray-700 dark:bg-gray-900 dark:text-white md:col-span-2">
                                @error('nomor_telepon')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mb-6">
                        <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4">Alamat Pengiriman</h2>
                        <textarea placeholder="Alamat Lengkap" rows="4" name="alamat"
                            class="w-full p-3 rounded-xl border dark:border-gray-700 dark:bg-gray-900 dark:text-white">{{ old('alamat') }}</textarea>
                        @error('alamat')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-6">
                        <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4">Note</h2>
                        <textarea placeholder="Ketik Disini" rows="4" name="notes"
                            class="w-full p-3 rounded-xl border dark:border-gray-700 dark:bg-gray-900 dark:text-white">{{ old('notes') }}</textarea>
                        @error('notes')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-6">
                        <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4">Metode Pembayaran</h2>
                        <div class="space-y-3">
                            <label class="flex items-center space-x-3 cursor-pointer">
                                <input type="radio" name="payment_method" value="transfer_bank"
                                    class="w-5 h-5 text-orange-500"
                                    {{ old('payment_method') == 'transfer_bank' ? 'checked' : '' }}>
                                <span class="text-gray-700 dark:text-gray-300">Transfer Bank</span>
                            </label>
                            <label class="flex items-center space-x-3 cursor-pointer">
                                <input type="radio" name="payment_method" value="e_wallet" class="w-5 h-5 text-orange-500"
                                    {{ old('payment_method') == 'e_wallet' ? 'checked' : '' }}>
                                <span class="text-gray-700 dark:text-gray-300">E-Wallet (OVO, GoPay, Dana)</span>
                            </label>
                            <label class="flex items-center space-x-3 cursor-pointer">
                                <input type="radio" name="payment_method" value="cod" class="w-5 h-5 text-orange-500"
                                    {{ old('payment_method') == 'cod' ? 'checked' : '' }}>
                                <span class="text-gray-700 dark:text-gray-300">COD (Bayar di Tempat)</span>
                            </label>
                        </div>
                        @error('payment_method')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <button type="submit"
                        class="w-full px-6 py-3 rounded-xl bg-orange-500 text-white font-semibold shadow hover:bg-orange-600 transition">
                        Checkout
                    </button>

                </form>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6 h-fit">
                <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100 mb-6">Ringkasan Belanja</h2>

                @foreach ($cartItems as $item)
                    <div class="flex justify-between mb-3 text-gray-700 dark:text-gray-300">
                        <div class="flex space-x-2">
                            <span>{{ $item->product->nama }}</span>
                            <span>( {{ $item->quantity }} )</span>
                        </div>
                        <span>Rp {{ number_format($item->product->harga * $item->quantity) }}</span>
                    </div>
                @endforeach

                <div class="border-t border-gray-300 dark:border-gray-700 my-4"></div>

                <div class="flex justify-between text-lg font-semibold text-gray-800 dark:text-gray-100 mb-2">
                    <span>Subtotal</span>
                    <span>Rp {{ number_format($subTotal) }}</span>
                </div>
                <div class="flex justify-between text-lg font-semibold text-gray-800 dark:text-gray-100 mb-6">
                    <span>Ongkir</span>
                    <span>Rp {{ number_format($ongkir) }}</span>
                </div>
                <div class="border-t border-gray-300 dark:border-gray-700 my-4"></div>
                <div class="flex justify-between text-lg font-bold text-gray-800 dark:text-gray-100 mb-6">
                    <span>Total</span>
                    <span>Rp {{ number_format($grandTotal) }}</span>
                </div>

            </div>
        </div>
    </main>
@endsection
