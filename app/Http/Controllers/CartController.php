<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        $cartItems = Cart::with('product')
            ->where('user_id', Auth::id())
            ->get();


        $subTotal = $cartItems->sum(function ($item) {
            return $item->quantity * $item->product->harga;
        });

        $ongkir = $subTotal * 0.1;

        $grandTotal = $subTotal + $ongkir;

        // Kirim ke view
        return view('pages.cart', [
            'cartItems' => $cartItems,
            'subTotal' => $subTotal,
            'ongkir' => $ongkir,
            'grandTotal' => $grandTotal,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if (!auth()->check()) {
            return response()->json([
                'success' => false,
                'message' => '⚠️ Silakan login dulu untuk menambahkan produk ke keranjang.'
            ], 401); // 401 Unauthorized
        }

        // kalau sudah login → simpan ke tabel cart
        \DB::table('carts')->insert([
            'user_id' => auth()->id(),
            'product_id' => $request->product_id,
            'quantity' => $request->quantity,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => '✅ Produk berhasil dimasukkan ke keranjang!'
        ]);
    }



    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $cart = Cart::findOrFail($id);
        $cart->quantity = $request->quantity;
        $cart->save();

        return response()->json(['success' => true]);
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $cartItem = Cart::findOrFail($id);
        $cartItem->delete();

        $cartItems = Cart::with('product')->where('user_id', auth()->id())->get();
        $total = $cartItems->sum(function ($item) {
            return $item->quantity * $item->product->harga;
        });

        return view('pages.cart', [
            'cartItems' => $cartItems,
            'total' => $total
        ])
            ->with('success', 'Item berhasil dihapus dari keranjang');
    }


}
