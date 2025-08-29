<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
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
     */ // Validasi input form
    public function store(Request $request)
    {

        $cartItems = Cart::with('product')
            ->where('user_id', Auth::id())
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang kosong');
        }

        $subTotal = $cartItems->sum(fn($item) => $item->quantity * $item->product->harga);
        $ongkir = $subTotal * 0.1;
        $grandTotal = $subTotal + $ongkir;

        $validated = $request->validate([
            'nama' => 'required|string',
            'email' => 'required|email',
            'nomor_telepon' => 'required|string',
            'alamat' => 'required|string',
            'payment_method' => 'required|string',
            'notes' => 'nullable|max:300'
        ]);
        $order = Order::create([
            'user_id' => Auth::id(),
            'nama' => $validated['nama'],
            'email' => $validated['email'],
            'nomor_telepon' => $validated['nomor_telepon'],
            'alamat' => $validated['alamat'],
            'notes' => $validated['notes'] ?? null,
            'payment_method' => $validated['payment_method'],
            'total' => $grandTotal, // dummy total
            'status' => 'pending',
        ]);
        if ($order) {
            Cart::where('user_id', Auth::id())->delete();
            return redirect()->route('success')->with('success', 'Pesanan berhasil dibuat!');
        } else {
            return 'Gagal menyimpan order';
        }
    }





    /**
     * Display the specified resource.
     */

    public function showCheckoutForm()
    {
        $cartItems = Cart::with('product')
            ->where('user_id', Auth::id())
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang kosong');
        }

        $subTotal = $cartItems->sum(fn($item) => $item->quantity * $item->product->harga);
        $ongkir = $subTotal * 0.1;
        $grandTotal = $subTotal + $ongkir;

        return view('pages.checkout', [
            'cartItems' => $cartItems,
            'subTotal' => $subTotal,
            'ongkir' => $ongkir,
            'grandTotal' => $grandTotal,
        ]);
    }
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
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
