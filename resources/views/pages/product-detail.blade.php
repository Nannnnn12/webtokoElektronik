@extends('layouts.store')

@section('title', 'Detail Buku')

@section('content')
    <main class="w-full min-h-screen bg-gray-50 dark:bg-gray-900 flex items-center">
        <div class="max-w-7xl mx-auto px-6 py-12 grid lg:grid-cols-2 gap-12 w-full">

            <div class="space-y-6 flex flex-col justify-center">
                <div class="overflow-hidden rounded-2xl shadow-lg">
                    <img src="{{ asset($product->cover) }}" alt="Laptop Gaming"
                        class="w-full h-auto object-cover hover:scale-105 transition duration-500">
                </div>

                <div class="flex space-x-4 justify-center">
                    <img src="{{ asset($product->cover) }}"
                        class="w-32 h-20 rounded-xl cursor-pointer hover:scale-105 transition duration-300" alt="thumb">
                    <img src="{{ asset($product->cover) }}"
                        class="w-32 h-20 rounded-xl cursor-pointer hover:scale-105 transition duration-300" alt="thumb">
                    <img src="{{ asset($product->cover) }}"
                        class="w-32 h-20 rounded-xl cursor-pointer hover:scale-105 transition duration-300" alt="thumb">
                </div>
            </div>

            <div class="flex flex-col justify-center">
                <h1 class="text-4xl font-bold text-gray-800 dark:text-gray-100 mb-6">{{ $product->nama }}</h1>
                <span class="text-4xl font-extrabold text-orange-500 mb-8">Rp {{ $product->harga }}</span>

                <div class="flex space-x-6 mb-12">
                    <button id="btnBuyNow" class="bg-orange-500 text-white px-4 py-2 rounded-lg">
                        🛒 Beli Sekarang
                    </button>
                    <button id="btnCart"
                        class="px-8 py-4 rounded-2xl border-2 border-orange-500 text-orange-500 font-semibold text-lg hover:bg-orange-50 dark:hover:bg-gray-800 transition">
                        ➕ Tambah ke Keranjang
                    </button>
                </div>

                <div id="popup"
                    class="fixed bottom-0 left-0 right-0 bg-gray-800 rounded-t-2xl shadow-lg p-6 z-50 hidden transform translate-y-full transition-transform duration-300">
                    <input type="hidden" id="productId" value="{{ $product->id }}">

                    <div class="flex items-center space-x-4">
                        <img src="{{ asset($product->cover) }}" class="w-16 h-16 rounded-lg">
                        <div>
                            <h2 class="text-lg text-white font-semibold">{{ $product->nama }}</h2>
                            <p class="text-orange-500 font-bold">Rp {{ $product->harga }}</p>
                        </div>

                    </div>

                    <hr class="my-4 border-gray-600">

                    <div class="flex items-center justify-between">
                        <span class="text-gray-300">Jumlah</span>
                        <div class="flex items-center space-x-3">
                            <input type="hidden" id="productId" value="{{ $product->id }}">
                            <button id="decreaseQty" class="w-8 h-8 bg-gray-200 rounded-full">−</button>
                            <span id="qtyDisplay" class="text-lg text-white font-semibold">1</span>
                            <button id="increaseQty" class="w-8 h-8 bg-gray-200 rounded-full">+</button>
                        </div>
                    </div>

                    <button id="confirmBtn"
                        class="w-full bg-orange-500 text-white py-3 rounded-xl text-lg font-semibold mt-6">
                        Checkout
                    </button>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-8">
                    <p class="text-lg text-gray-600 dark:text-gray-300 mb-8 prose max-w-none leading-relaxed">
                        {!! $product->description !!}
                    </p>
                    <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100 mb-4">Spesifikasi Produk</h2>
                    <ul class="space-y-2 text-gray-600 dark:text-gray-300 text-lg">
                        <li>✔️ Prosesor: Intel Core i7 Gen 13</li>
                        <li>✔️ RAM: 16GB DDR5</li>
                        <li>✔️ Storage: SSD 1TB</li>
                        <li>✔️ GPU: NVIDIA RTX 4060</li>
                        <li>✔️ Layar: 15.6" FHD 144Hz</li>
                    </ul>
                </div>
            </div>
        </div>
    </main>
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const popup = document.getElementById("popup");
            const btnCart = document.getElementById("btnCart");
            const btnBuyNow = document.getElementById("btnBuyNow");
            const confirmBtn = document.getElementById("confirmBtn");

            const decreaseQty = document.getElementById("decreaseQty");
            const increaseQty = document.getElementById("increaseQty");
            const qtyDisplay = document.getElementById("qtyDisplay");
            const productId = document.getElementById("productId").value;

            let qty = 1;
            let action = ""; 

            // fungsi buka popup
            function openPopup(mode) {
                action = mode;
                confirmBtn.textContent = mode === "cart" ? "Masukkan Keranjang" : "Checkout";
                popup.classList.remove("hidden");
                setTimeout(() => popup.classList.remove("translate-y-full"), 10);
            }

            // tombol buka popup
            btnCart.addEventListener("click", () => openPopup("cart"));
            btnBuyNow.addEventListener("click", () => openPopup("checkout"));

            // ubah qty
            decreaseQty.addEventListener("click", () => {
                if (qty > 1) qty--;
                qtyDisplay.textContent = qty;
            });

            increaseQty.addEventListener("click", () => {
                qty++;
                qtyDisplay.textContent = qty;
            });

            // konfirmasi
            confirmBtn.addEventListener("click", () => {
                const data = {
                    product_id: productId,
                    quantity: qty,
                };

                if (action === "cart") {
                    fetch("/cart", {
                            method: "POST",
                            headers: {
                                "Content-Type": "application/json",
                                "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]')
                                    .content
                            },
                            body: JSON.stringify({
                                product_id: productId,
                                quantity: qty
                            })
                        })
                        .then(res => res.json())
                        .then(data => {
                            if (!data.success) {
                                alert(data.message); // kalau belum login → muncul peringatan
                                window.location.href = "/login"; // redirect ke login
                            } else {
                                alert(data.message); // sukses tambah keranjang
                            }
                        })
                        .catch(err => console.error(err));
                } else if (action === "checkout") {
                    window.location.href = "/checkout";
                }

                // tutup popup
                popup.classList.add("translate-y-full");
                setTimeout(() => popup.classList.add("hidden"), 300);
            });
        });
    </script>



@endsection
