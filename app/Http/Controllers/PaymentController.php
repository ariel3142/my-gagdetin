<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    public function checkout()
    {
        $cart = session()->get('cart', []);
        $totalBayar = 0;
        foreach ($cart as $item) {
            $totalBayar += $item['price'] * $item['quantity'];
        }

        return view('landing.checkout', compact('cart', 'totalBayar'));
    }

    public function process(Request $request)
    {
        $cart = session()->get('cart', []);

        if (!$cart || count($cart) == 0) {
            return redirect()->back()->with('error', 'Keranjang belanja kosong.');
        }

        $request->validate([
            'method' => 'required|in:cash,transfer',
            'proof' => 'nullable|file|mimes:jpg,png,jpeg|max:2048'
        ]);

        $paymentMethod = $request->input('method');
        
        // Generate nomor order unik
        $orderNumber = 'ORD-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));

        $proofPath = null;
        if ($paymentMethod == 'transfer' && $request->hasFile('proof')) {
            $proofPath = $request->file('proof')->store('uploads/payments', 'public');
        }

        // Simpan semua item dalam cart sebagai payment
        foreach ($cart as $item) {
            $totalPrice = $item['price'] * $item['quantity'];

            Payment::create([
                'order_number' => $orderNumber,
                'user_id'      => Auth::id(),
                'product_id'   => $item['id'],
                'quantity'     => $item['quantity'],
                'total_price'  => $totalPrice,
                'method'       => $paymentMethod,
                'status'       => $paymentMethod == 'cash' ? 'verified' : 'pending',
                'proof'        => $proofPath,
            ]);
        }

        // Kosongkan cart setelah checkout
        session()->forget('cart');

        // Redirect ke halaman nota
        return redirect()->route('payment.invoice', $orderNumber);
    }

    // Tampilkan nota/invoice
    public function invoice($orderNumber)
    {
        $payments = Payment::with(['product', 'user'])
                           ->where('order_number', $orderNumber)
                           ->where('user_id', Auth::id())
                           ->get();

        if ($payments->isEmpty()) {
            abort(404, 'Invoice tidak ditemukan');
        }

        $grandTotal = $payments->sum('total_price');
        $firstPayment = $payments->first();

        return view('landing.invoice', compact('payments', 'grandTotal', 'orderNumber', 'firstPayment'));
    }

    // ================= ADMIN =================

    public function index()
    {
        $payments = Payment::with(['user', 'product'])->latest()->get();
        return view('admin.payments.index', compact('payments'));
    }

    public function verify(Payment $payment)
    {
        $payment->update(['status' => 'verified']);
        return back()->with('success', 'Pembayaran berhasil diverifikasi');
    }

    public function destroy(Payment $payment)
    {
        $payment->delete();
        return back()->with('success', 'Data pembayaran dihapus');
    }
}