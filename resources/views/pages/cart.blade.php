@extends('layouts.store')

@section('title', 'Detail Buku')

@section('content')
    <main class="w-full min-h-screen bg-gray-50 dark:bg-gray-900 pt-24 pb-16">
        <div class="max-w-7xl mx-auto px-6 grid lg:grid-cols-3 gap-12">

            <div class="lg:col-span-2 space-y-6">
                <h1 class="text-3xl font-bold text-gray-800 dark:text-gray-100 mb-6">Keranjang Belanja 🛒</h1>

                @forelse ($cartItems as $item)
                    <div
                        class="flex items-center bg-white dark:bg-gray-800 rounded-2xl shadow-md p-4 hover:shadow-lg transition">
                        <img src="{{ asset('images/download.webp') }}" alt="Laptop"
                            class="w-28 h-20 rounded-lg object-cover">
                        <div class="ml-4 flex-1">
                            <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-100">{{ $item->product->nama }}
                            </h2>
                            <span class="text-orange-500 font-bold">Rp {{ number_format($item->product->harga) }}</span>
                        </div>
                        <div class="flex items-center space-x-3">

                            <div class="flex items-center space-x-2">
                                <button onclick="updateQuantity({{ $item->id }}, {{ $item->quantity - 1 }})"
                                    class="px-3 py-1 rounded-lg bg-gray-200 dark:bg-gray-700 hover:bg-gray-300 dark:hover:bg-gray-600">-</button>

                                <span id="qty-{{ $item->id }}"
                                    class="text-lg font-medium text-gray-800 dark:text-gray-100">
                                    {{ $item->quantity }}
                                </span>

                                <button onclick="updateQuantity({{ $item->id }}, {{ $item->quantity + 1 }})"
                                    class="px-3 py-1 rounded-lg bg-gray-200 dark:bg-gray-700 hover:bg-gray-300 dark:hover:bg-gray-600">+</button>
                            </div>

                            <form action="{{ route('cart.destroy', $item->id) }}" method="POST"
                                onsubmit="return confirm('Hapus item ini dari keranjang?')">
                                @csrf
                                @method('DELETE')
                                <button class="ml-4 text-red-500 hover:text-red-600">
                                    ✖
                                </button>

                            </form>
                        </div>
                    </div>
                @empty
                    <p>belum ada barang</p>
                @endforelse
            </div>
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6 h-fit mt-16">
                <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100 mb-6">Ringkasan Belanja</h2>

                <div class="flex justify-between text-gray-700 dark:text-gray-300 mb-3">
                    <span>Subtotal</span>
                    <span>Rp {{ number_format($subTotal) }}</span>
                </div>
                <div class="flex justify-between text-gray-700 dark:text-gray-300 mb-3">
                    <span>Ongkir</span>
                    <span>Rp {{ number_format($ongkir) }}</span>
                </div>
                <div class="border-t border-gray-300 dark:border-gray-700 my-4"></div>
                <div class="flex justify-between text-lg font-bold text-gray-800 dark:text-gray-100 mb-6">
                    <span>Total</span>
                    <span>Rp {{ number_format($grandTotal) }}</span>
                </div>

                <a href="{{ route('orders.showForm') }}">
                    <button
                        class="w-full px-6 py-3 rounded-xl bg-orange-500 text-white font-semibold text-lg shadow-md hover:bg-orange-600 transition">
                        Checkout ➜
                    </button>
                </a>
                </form>
            </div>


    </main>
    <script>
        function updateQuantity(cartId, newQty) {
            if (newQty <= 0) return; // cegah quantity 0 atau minus

            fetch(`/cart/${cartId}`, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        quantity: newQty
                    })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        // update qty di tampilan
                        document.getElementById(`qty-${cartId}`).innerText = newQty;
                    } else {
                        alert('Gagal update quantity');
                    }
                })
                .catch(err => console.error(err));
        }
    </script>

@endsection
