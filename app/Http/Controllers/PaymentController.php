<?php

namespace App\Http\Controllers;

use App\Models\Rental;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PaymentController extends Controller
{
    public function upload(Request $request, Rental $rental)
    {
        // hanya pemilik pesanan, dan hanya sebelum diproses admin
        abort_unless($rental->user_id === auth()->id() && $rental->status === 'pending', 403);
        $request->validate(['bukti' => 'required|image|max:2048']);

        // disimpan di folder tertutup, tidak bisa dibuka sembarang orang
        $rental->forceFill(['payment_proof' => $request->file('bukti')->store('bukti', 'local')])->save();

        return back()->with('sukses', 'Bukti transfer terkirim.');
    }

    public function show(Rental $rental)
    {
        abort_unless(auth()->user()->is_admin || $rental->user_id === auth()->id(), 403);
        abort_unless($rental->payment_proof, 404);

        return Storage::disk('local')->response($rental->payment_proof);
    }
}
